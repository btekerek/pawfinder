<div style="font-family: Arial, sans-serif; color: #333; line-height: 1.6;">
    <h2 style="color: #4f46e5;">New Contact Message</h2>

    <p><strong>From:</strong> {{ $senderName }}</p>
    <p><strong>Email:</strong> <a href="mailto:{{ $senderEmail }}">{{ $senderEmail }}</a></p>
    <p><strong>Subject:</strong> {{ $subject }}</p>

    <hr style="border: none; border-top: 1px solid #e5e7eb; margin: 20px 0;">

    <h3 style="color: #333;">Message:</h3>
    <p style="white-space: pre-wrap;">{{ $body }}</p>

    <hr style="border: none; border-top: 1px solid #e5e7eb; margin: 20px 0;">

    <p style="font-size: 12px; color: #999;">
        This message was sent from the PawFinder contact form.
    </p>
</div>
