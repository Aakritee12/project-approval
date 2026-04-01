<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Project Update</title>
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
                            Project Decision
                        </p>
                    </td>
                </tr>

                {{-- Body --}}
                <tr>
                    <td style="padding:32px;">
                        <p style="margin:0 0 16px;font-size:14px;color:#374151;line-height:1.6;">
                            Hi <strong>{{ $project->user?->name ?? 'there' }}</strong>,
                        </p>
                        <p style="margin:0 0 20px;font-size:14px;color:#374151;line-height:1.6;">
                            Thank you for submitting your project. After review, we were unable to approve
                            <strong>{{ $project->title }}</strong> at this time.
                        </p>

                        {{-- Rejection Reason Box --}}
                        @if($reason)
                        <table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:24px;">
                            <tr>
                                <td style="background:#fee2e2;border-left:4px solid #dc2626;padding:14px 16px;border-radius:4px;">
                                    <p style="margin:0 0 6px;font-size:11px;font-weight:600;text-transform:uppercase;letter-spacing:0.06em;color:#991b1b;">
                                        Reason for Rejection
                                    </p>
                                    <p style="margin:0;font-size:14px;color:#991b1b;line-height:1.6;">
                                        {{ $reason }}
                                    </p>
                                </td>
                            </tr>
                        </table>
                        @endif

                        {{-- Project Info --}}
                        <table width="100%" cellpadding="0" cellspacing="0"
                            style="background:#f9fafb;border:1px solid #e5e7eb;border-radius:6px;margin-bottom:24px;">
                            <tr>
                                <td style="padding:16px 20px;">
                                    <p style="margin:0 0 4px;font-size:11px;font-weight:600;text-transform:uppercase;letter-spacing:0.06em;color:#6b7280;">
                                        Project Title
                                    </p>
                                    <p style="margin:0 0 12px;font-size:15px;font-weight:600;color:#1a1a2e;">
                                        {{ $project->title }}
                                    </p>
                                    <p style="margin:0 0 4px;font-size:11px;font-weight:600;text-transform:uppercase;letter-spacing:0.06em;color:#6b7280;">
                                        Decision Date
                                    </p>
                                    <p style="margin:0;font-size:14px;color:#374151;">
                                        {{ $rejectedAt }}
                                    </p>
                                </td>
                            </tr>
                        </table>

                        <p style="margin:0 0 24px;font-size:14px;color:#374151;line-height:1.6;">
                            You are welcome to revise your project addressing the feedback above and resubmit
                            for another review.
                        </p>

                        {{-- CTA Buttons --}}
                        <table cellpadding="0" cellspacing="0">
                            <tr>
                                <td style="padding-right:12px;">
                                    <a href="{{ $resubmitUrl }}"
                                       style="display:inline-block;background:#1a1a2e;color:#ffffff;padding:12px 24px;border-radius:6px;font-size:14px;font-weight:600;text-decoration:none;">
                                        Revise &amp; Resubmit
                                    </a>
                                </td>
                                <td>
                                    <a href="{{ $projectUrl }}"
                                       style="display:inline-block;background:#ffffff;color:#0f3460;padding:11px 24px;border-radius:6px;font-size:14px;font-weight:600;text-decoration:none;border:1px solid #0f3460;">
                                        View Project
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
                            This is an automated message from Project Approval.<br>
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
