<?php

namespace App\Notifications;

use App\Models\PatientDocument;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ExternalResultsUploaded extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(
        public PatientDocument $document,
        public string $partnerName,
        public string $partnerType
    ) {
        //
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $partnerTypeLabel = $this->getPartnerTypeLabel();

        return (new MailMessage)
            ->subject('Nouveaux résultats disponibles')
            ->greeting('Bonjour '.$notifiable->first_name.',')
            ->line("De nouveaux résultats ont été téléversés par {$this->partnerName} ({$partnerTypeLabel}).")
            ->line('**Titre du document:** '.$this->document->title)
            ->line('**Type:** '.$this->getDocumentTypeLabel())
            ->line('**Date:** '.$this->document->created_at->format('d/m/Y à H:i'))
            ->action('Consulter mes documents', url('/patient/documents'))
            ->line('Ces résultats sont disponibles dans votre espace patient et ont également été transmis à votre médecin traitant.')
            ->line('Toutes les données sont chiffrées pour votre sécurité (conformité RGPD).')
            ->salutation('Cordialement, L\'équipe du cabinet médical');
    }

    /**
     * Get the database representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'document_id' => $this->document->id,
            'document_title' => $this->document->title,
            'document_type' => $this->document->document_type,
            'partner_name' => $this->partnerName,
            'partner_type' => $this->partnerType,
            'uploaded_at' => $this->document->created_at->toIso8601String(),
            'message' => "Nouveaux résultats disponibles de {$this->partnerName}",
        ];
    }

    /**
     * Get partner type label in French
     */
    private function getPartnerTypeLabel(): string
    {
        return match ($this->partnerType) {
            'laboratory' => 'Laboratoire',
            'imaging_center' => 'Centre d\'imagerie',
            'pharmacy' => 'Pharmacie',
            'supplier' => 'Fournisseur',
            default => 'Partenaire externe',
        };
    }

    /**
     * Get document type label in French
     */
    private function getDocumentTypeLabel(): string
    {
        return match ($this->document->document_type) {
            'laboratory_result' => 'Résultat de laboratoire',
            'imaging_result' => 'Résultat d\'imagerie',
            'pathology_report' => 'Rapport de pathologie',
            'other' => 'Autre',
            default => $this->document->document_type,
        };
    }
}
