<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Project Submission</title>
</head>
<body style="margin:0;padding:0;background:#f4f6f9;font-family:Arial,Helvetica,sans-serif;">

<table width="100%" cellpadding="0" cellspacing="0" style="background:#f4f6f9;padding:32px 16px;">
    <tr>
        <td align="center">
            <table width="560" cellpadding="0" cellspacing="0" style="max-width:560px;width:100%;background:#ffffff;border:1px solid #e5e7eb;border-radius:6px;overflow:hidden;">

                {{-- Header --}}
                <tr>
                    <td style="background:#1a1a2e;padding:24px 32px;">
                        <p style="margin:0;font-size:18px;font-weight:700;color:#ffffff;letter-spacing:0.02em;">
                            Project Approval
                        </p>
                        <p style="margin:4px 0 0;font-size:13px;color:rgba(255,255,255,0.6);">
                            Admin Notification
                        </p>
                    </td>
                </tr>

                {{-- Alert banner --}}
                <tr>
                    <td style="background:#fef3c7;padding:14px 32px;border-bottom:1px solid #fcd34d;">
                        <p style="margin:0;font-size:14px;font-weight:600;color:#92400e;">
                            ⚡ &nbsp;A new project has been submitted for your review.
                        </p>
                    </td>
                </tr>

                {{-- Body --}}
                <tr>
                    <td style="padding:32px;">
                        <p style="margin:0 0 20px;font-size:14px;color:#374151;line-height:1.6;">
                            A new project submission is awaiting your approval. Please review it at your earliest convenience.
                        </p>

                        {{-- Project Info Box --}}
                        <table width="100%" cellpadding="0" cellspacing="0"
                            style="background:#f9fafb;border:1px solid #e5e7eb;border-radius:6px;margin-bottom:24px;">
                            <tr>
                                <td style="padding:16px 20px;">
                                    <p style="margin:0 0 4px;font-size:11px;font-weight:600;text-transform:uppercase;letter-spacing:0.06em;color:#6b7280;">
                                        Project Title
                                    </p>
                                    <p style="margin:0 0 14px;font-size:15px;font-weight:600;color:#1a1a2e;">
                                        {{ $project->title }}
                                    </p>

                                    <p style="margin:0 0 4px;font-size:11px;font-weight:600;text-transform:uppercase;letter-spacing:0.06em;color:#6b7280;">
                                        Submitted By
                                    </p>
                                    <p style="margin:0 0 14px;font-size:14px;color:#374151;">
                                        {{ $submitterName }}
                                        @if($project->user?->email)
                                            &lt;{{ $project->user->email }}&gt;
                                        @endif
                                    </p>

                                    <p style="margin:0 0 4px;font-size:11px;font-weight:600;text-transform:uppercase;letter-spacing:0.06em;color:#6b7280;">
                                        Submitted At
                                    </p>
                                    <p style="margin:0;font-size:14px;color:#374151;">
                                        {{ $submittedAt }}
                                    </p>
                                </td>
                            </tr>
                        </table>

                        {{-- Description preview --}}
                        @if($project->description)
                        <table width="100%" cellpadding="0" cellspacing="0"
                            style="background:#f9fafb;border:1px solid #e5e7eb;border-radius:6px;margin-bottom:24px;">
                            <tr>
                                <td style="padding:16px 20px;">
                                    <p style="margin:0 0 8px;font-size:11px;font-weight:600;text-transform:uppercase;letter-spacing:0.06em;color:#6b7280;">
                                        Description Preview
                                    </p>
                                    <p style="margin:0;font-size:14px;color:#374151;line-height:1.6;">
                                        {{ Str::limit($project->description, 200) }}
                                    </p>
                                </td>
                            </tr>
                        </table>
                        @endif

                        {{-- CTA --}}
                        <table cellpadding="0" cellspacing="0">
                            <tr>
                                <td>
                                    <a href="{{ $reviewUrl }}"
                                       style="display:inline-block;background:#1a1a2e;color:#ffffff;padding:12px 24px;border-radius:6px;font-size:14px;font-weight:600;text-decoration:none;">
                                        Review Project Now
                                    </a>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>

                {{-- Footer --}}
                <tr>
                    <td style="padding:16px 32px;border-top:1px solid #e5e7eb;">
                        <p style="margin:0;font-size:12px;color:#9ca3af;text-align:center;line-height:1.5;">
                            This is an automated admin notification from Project Approval.<br>
                            Please do not reply to this email.
                        </p>
                    </td>
                </tr>

            </table>
        </td>
    </tr>
</table>

</body>
</html>
