<?php

namespace App\Http\Controllers\Api\Settings;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Inertia\Response;

class MessageController extends Controller
{
    /**
     * Display a listing of messages for the authenticated user
     */
    public function index(Request $request): Response
    {
        $user = Auth::user();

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
                    'user' => $otherUser,
                    'latest_message' => $latestMessage,
                    'unread_count' => $unreadCount,
                ];
            })
            ->values();

        return Inertia::render('Settings/Messages/Index', [
            'conversations' => $conversations,
        ]);
    }

    /**
     * Get conversation with a specific user
     */
    public function conversation(Request $request, $userId): Response
    {
        $user = Auth::user();
        $otherUser = User::findOrFail($userId);

        $messages = Message::with(['sender', 'recipient', 'replies.sender', 'replies.recipient'])
            ->betweenUsers($user->id, $userId)
            ->whereNull('parent_id')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        // Mark messages as read
        Message::where('recipient_id', $user->id)
            ->where('sender_id', $userId)
            ->unread()
            ->get()
            ->each->markAsRead();

        return Inertia::render('Settings/Messages/Conversation', [
            'other_user' => $otherUser,
            'messages' => $messages,
        ]);
    }

    /**
     * Store a newly created message
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'recipient_id' => 'required|exists:users,id',
            'subject' => 'nullable|string|max:255',
            'message' => 'required|string',
            'parent_id' => 'nullable|exists:messages,id',
            'appointment_id' => 'nullable|exists:appointments,id',
        ]);

        $message = Message::create([
            'sender_id' => Auth::id(),
            'recipient_id' => $validated['recipient_id'],
            'subject' => $validated['subject'] ?? null,
            'message' => $validated['message'],
            'parent_id' => $validated['parent_id'] ?? null,
            'appointment_id' => $validated['appointment_id'] ?? null,
        ]);

        return back()->with('success', 'Message envoyé avec succès');
    }

    /**
     * Get list of doctors for messaging
     */
    public function getDoctors()
    {
        $doctors = Doctor::with('user')->get()->map(function ($doctor) {
            return [
                'id' => $doctor->user->id,
                'name' => $doctor->full_name,
                'specialty' => $doctor->specialty,
                'email' => $doctor->user->email,
            ];
        });

        return response()->json($doctors);
    }

    /**
     * Mark message as read
     */
    public function markAsRead($id)
    {
        $message = Message::findOrFail($id);

        // Ensure user is the recipient
        if ($message->recipient_id !== Auth::id()) {
            abort(403, 'Unauthorized');
        }

        $message->markAsRead();

        return response()->json(['success' => true]);
    }

    /**
     * Get unread count
     */
    public function unreadCount()
    {
        $count = Message::where('recipient_id', Auth::id())
            ->unread()
            ->count();

        return response()->json(['count' => $count]);
    }
}
