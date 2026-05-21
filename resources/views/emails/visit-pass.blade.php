<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <title>Visit QR Pass</title>
    </head>
    <body style="font-family: Arial, sans-serif; background: #0f172a; color: #e2e8f0; padding: 24px;">
        <div style="max-width: 600px; margin: 0 auto; background: #111827; border-radius: 16px; padding: 24px;">
            <h1 style="margin: 0 0 12px; font-size: 20px;">Your Visit QR Pass</h1>
            <p style="margin: 0 0 16px; color: #94a3b8;">
                Present this QR pass at the gate. You can also share the visit code or token if needed.
            </p>
            <p style="margin: 0 0 8px;">
                <strong>Visit Code:</strong> {{ $visit->visit_code }}
            </p>
            <p style="margin: 0 0 16px;">
                <strong>Expected Time:</strong> {{ optional($visit->expected_time)->toDayDateTimeString() }}
            </p>
            @if ($qrBinary && $qrMime === 'image/png')
                <div style="margin: 16px 0; padding: 16px; background: #0b1220; border-radius: 12px; text-align: center;">
                    <img src="{{ $message->embedData($qrBinary, 'visit-qr.png', $qrMime) }}" alt="QR Code" style="width: 220px; height: 220px; background: #fff; padding: 8px; border-radius: 12px;" />
                </div>
            @else
                <p style="margin: 0 0 16px; color: #94a3b8;">
                    Your QR image could not be rendered inline. Use the visit code or token below.
                </p>
            @endif
            <p style="margin: 0; font-size: 12px; color: #94a3b8; word-break: break-all;">
                Token: {{ $token }}
            </p>
            <p style="margin: 16px 0 0; font-size: 12px; color: #64748b;">
                If you cannot view the QR image, show the visit code or token.
            </p>
        </div>
    </body>
</html>
