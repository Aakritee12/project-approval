<?php

declare(strict_types=1);

namespace App\Mail;

use App\Models\Project;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NewSubmissionAdminMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(
        public readonly Project $project,
        public readonly string $adminEmail
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            to: $this->adminEmail,
            subject: "New Project Submitted — {$this->project->title}",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.admin-new-submission',
            with: [
                'project'       => $this->project,
                'reviewUrl'     => url("/admin/projects/{$this->project->id}"),
                'submitterName' => $this->project->user?->name ?? 'Unknown',
                'submittedAt'   => $this->project->submitted_at?->format('F j, Y \a\t g:i A') ?? now()->format('F j, Y \a\t g:i A'),
            ],
        );
    }
}