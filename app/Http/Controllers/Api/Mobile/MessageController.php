<?php

namespace App\Http\Controllers\Api\Mobile;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    /**
     * @OA\Get(
     *     path="/api/mobile/v1/messages",
     *     summary="Get all conversations for authenticated patient",
     *     tags={"Messages"},
     *     security={{"sanctum":{}}},
     *
     *     @OA\Response(
     *         response=200,
     *         description="List of conversations",
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="data", type="array", @OA\Items(type="object"))
     *         )
     *     )
     * )
     */
    public function index(Request $request)
    {
        $user = $request->user();

        // Get conversations (grouped by other user)
        $conversations = Message::with(['sender', 'recipient'])
            ->where(function ($query) use ($user) {
                $query->where('sender_id', $user->id)
                    ->orWhere('recipient_id', $user->id);
            })
            ->whereNull('parent_id') // Only root messages
            ->orderBy('created_at', 'desc')
            ->get()
            ->groupBy(function ($message) use ($user) {
                return $message->sender_id === $user->id
                    ? $message->recipient_id
                    : $message->sender_id;
            })
            ->map(function ($messages) use ($user) {
                $latestMessage = $messages->first();
                $otherUser = $latestMessage->sender_id === $user->id
                    ? $latestMessage->recipient
                    : $latestMessage->sender;

                $unreadCount = Message::where('recipient_id', $user->id)
                    ->where('sender_id', $otherUser->id)
                    ->unread()
                    ->count();

                return [
                    'user' => [
                        'id' => $otherUser->id,
                        'name' => $otherUser->name,
                        'email' => $otherUser->email,
                    ],
                    'latest_message' => [
                        'id' => $latestMessage->id,
                        'message' => $latestMessage->message,
                        'subject' => $latestMessage->subject,
                        'created_at' => $latestMessage->created_at,
                        'is_read' => $latestMessage->is_read,
                    ],
                    'unread_count' => $unreadCount,
                ];
            })
            ->values();

        return response()->json([
            'success' => true,
            'data' => $conversations,
        ]);
    }

    /**
     * @OA\Get(
     *     path="/api/mobile/v1/messages/conversation/{userId}",
     *     summary="Get conversation with a specific user",
     *     tags={"Messages"},
     *     security={{"sanctum":{}}},
     *
     *     @OA\Parameter(
     *         name="userId",
     *         in="path",
     *         required=true,
     *
     *         @OA\Schema(type="integer")
     *     ),
     *
     *     @OA\Response(
     *         response=200,
     *         description="Conversation messages",
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="data", type="object")
     *         )
     *     )
     * )
     */
    public function conversation(Request $request, $userId)
    {
        $user = $request->user();
        $otherUser = User::findOrFail($userId);

        $messages = Message::with(['sender', 'recipient', 'replies.sender', 'replies.recipient'])
            ->betweenUsers($user->id, $userId)
            ->whereNull('parent_id')
            ->orderBy('created_at', 'asc') // ASC for chronological order in chat
            ->paginate(50);

        // Mark messages as read
        Message::where('recipient_id', $user->id)
            ->where('sender_id', $userId)
            ->unread()
            ->get()
            ->each->markAsRead();

        return response()->json([
            'success' => true,
            'data' => [
                'other_user' => [
                    'id' => $otherUser->id,
                    'name' => $otherUser->name,
                    'email' => $otherUser->email,
                ],
                'messages' => $messages,
            ],
        ]);
    }

    /**
     * @OA\Post(
     *     path="/api/mobile/v1/messages",
     *     summary="Send a new message",
     *     tags={"Messages"},
     *     security={{"sanctum":{}}},
     *
     *     @OA\RequestBody(
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="recipient_id", type="integer", example=2),
     *             @OA\Property(property="subject", type="string", example="Consultation question", nullable=true),
     *             @OA\Property(property="message", type="string", example="Bonjour docteur, j'ai une question..."),
     *             @OA\Property(property="parent_id", type="integer", nullable=true),
     *             @OA\Property(property="appointment_id", type="integer", nullable=true)
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=201,
     *         description="Message sent successfully",
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Message envoyé avec succès"),
     *             @OA\Property(property="data", type="object")
     *         )
     *     ),
     *
     *     @OA\Response(response=422, description="Validation error")
     * )
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'recipient_id' => 'required|exists:users,id',
            'subject' => 'nullable|string|max:255',
            'message' => 'required|string|max:5000',
            'parent_id' => 'nullable|exists:messages,id',
            'appointment_id' => 'nullable|exists:appointments,id',
        ]);

        $message = Message::create([
            'sender_id' => $request->user()->id,
            'recipient_id' => $validated['recipient_id'],
            'subject' => $validated['subject'] ?? null,
            'message' => $validated['message'],
            'parent_id' => $validated['parent_id'] ?? null,
            'appointment_id' => $validated['appointment_id'] ?? null,
        ]);

        $message->load(['sender', 'recipient']);

        return response()->json([
            'success' => true,
            'message' => __('mobile.message.sent'),
            'data' => $message,
        ], 201);
    }

    /**
     * @OA\Get(
     *     path="/api/mobile/v1/messages/doctors",
     *     summary="Get list of doctors available for messaging",
     *     tags={"Messages"},
     *     security={{"sanctum":{}}},
     *
     *     @OA\Response(
     *         response=200,
     *         description="List of doctors",
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="data", type="array", @OA\Items(type="object"))
     *         )
     *     )
     * )
     */
    public function getDoctors()
    {
        $doctors = Doctor::with('user', 'specialization')
            ->get()
            ->map(function ($doctor) {
                return [
                    'id' => $doctor->user->id,
                    'name' => $doctor->first_name.' '.$doctor->last_name,
                    'specialization' => $doctor->specialization?->name,
                    'email' => $doctor->user->email,
                ];
            });

        return response()->json([
            'success' => true,
            'data' => $doctors,
        ]);
    }

    /**
     * @OA\Post(
     *     path="/api/mobile/v1/messages/{id}/read",
     *     summary="Mark message as read",
     *     tags={"Messages"},
     *     security={{"sanctum":{}}},
     *
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *
     *         @OA\Schema(type="integer")
     *     ),
     *
     *     @OA\Response(
     *         response=200,
     *         description="Message marked as read",
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Message marqué comme lu")
     *         )
     *     )
     * )
     */
    public function markAsRead(Request $request, $id)
    {
        $message = Message::findOrFail($id);

        // Ensure user is the recipient
        if ($message->recipient_id !== $request->user()->id) {
            return response()->json([
                'success' => false,
                'message' => __('mobile.message.unauthorized'),
            ], 403);
        }

        $message->markAsRead();

        return response()->json([
            'success' => true,
            'message' => __('mobile.message.marked_read'),
        ]);
    }

    /**
     * @OA\Get(
     *     path="/api/mobile/v1/messages/unread-count",
     *     summary="Get count of unread messages",
     *     tags={"Messages"},
     *     security={{"sanctum":{}}},
     *
     *     @OA\Response(
     *         response=200,
     *         description="Unread messages count",
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="data", type="object",
     *                 @OA\Property(property="count", type="integer", example=5)
     *             )
     *         )
     *     )
     * )
     */
    public function unreadCount(Request $request)
    {
        $count = Message::where('recipient_id', $request->user()->id)
            ->unread()
            ->count();

        return response()->json([
            'success' => true,
            'data' => ['count' => $count],
        ]);
    }
}
