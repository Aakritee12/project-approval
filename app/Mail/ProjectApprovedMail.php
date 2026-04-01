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

class ProjectApprovedMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(
        public readonly Project $project
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            to: $this->project->user?->email ?? '',
            subject: "Your Project Has Been Approved — {$this->project->title}",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.project-approved',
            with: [
                'project'    => $this->project,
                'projectUrl' => url("/user/projects/{$this->project->id}"),
                'adminName'  => $this->project->approvedBy?->name ?? 'Admin',
                'approvedAt' => $this->project->approved_at?->format('F j, Y \a\t g:i A') ?? now()->format('F j, Y \a\t g:i A'),
            ],
        );
    }
}