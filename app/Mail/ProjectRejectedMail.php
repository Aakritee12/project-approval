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

class ProjectRejectedMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(
        public readonly Project $project
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            to: $this->project->user?->email ?? '',
            subject: "Project Update — {$this->project->title}",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.project-rejected',
            with: [
                'project'     => $this->project,
                'projectUrl'  => url("/user/projects/{$this->project->id}"),
                'resubmitUrl' => url("/user/projects/{$this->project->id}/edit"),
                'reason'      => $this->project->rejection_reason,
                'rejectedAt'  => $this->project->updated_at->format('F j, Y \a\t g:i A'),
            ],
        );
    }
}