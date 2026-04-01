<?php

declare(strict_types=1);

namespace App\Mail;

use App\Models\Project;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ProjectSubmittedMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(
        public readonly Project $project
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            to: $this->project->user?->email ?? '',
            subject: "Project Submitted — {$this->project->title}",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.project-submitted',
            with: [
                'project'     => $this->project,
                'projectUrl'  => url("/user/projects/{$this->project->id}"),
                'submittedAt' => $this->project->submitted_at?->format('F j, Y \a\t g:i A') ?? now()->format('F j, Y \a\t g:i A'),
            ],
        );
    }
}