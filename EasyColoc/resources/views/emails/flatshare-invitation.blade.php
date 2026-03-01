<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Flatshare Invitation</title>
</head>
<body style="margin:0;padding:24px;background:#f8fafc;font-family:Arial,sans-serif;color:#0f172a;">
    <div style="max-width:560px;margin:0 auto;background:#ffffff;border:1px solid #e2e8f0;border-radius:10px;padding:24px;">
        <h1 style="margin:0 0 12px 0;font-size:20px;">You are invited to join a flatshare</h1>
        <p style="margin:0 0 10px 0;line-height:1.5;">
            <strong>{{ $inviterName }}</strong> invited you to join <strong>{{ $flatshareName }}</strong> on EasyColoc.
        </p>
        <p style="margin:0 0 20px 0;line-height:1.5;">
            Click the button below to accept the invitation.
        </p>
        <p style="margin:0 0 20px 0;">
            <a href="{{ $inviteLink }}" style="display:inline-block;background:#4f46e5;color:#ffffff;text-decoration:none;padding:10px 16px;border-radius:8px;">
                Accept invitation
            </a>
        </p>
        <p style="margin:0 0 6px 0;font-size:13px;color:#475569;">If the button doesn't work, open this link:</p>
        <p style="margin:0;font-size:13px;word-break:break-all;">
            <a href="{{ $inviteLink }}">{{ $inviteLink }}</a>
        </p>
    </div>
</body>
</html>
