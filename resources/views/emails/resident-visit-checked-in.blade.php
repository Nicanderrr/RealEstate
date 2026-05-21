<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <title>Visitor Check-In Alert</title>
    </head>
    <body style="font-family: Arial, sans-serif; background: #0f172a; color: #e2e8f0; padding: 24px;">
        <div style="max-width: 600px; margin: 0 auto; background: #111827; border-radius: 16px; padding: 24px;">
            <h1 style="margin: 0 0 12px; font-size: 20px;">Visitor Checked In</h1>
            <p style="margin: 0 0 16px; color: #94a3b8;">
                Security has checked in your visitor.
            </p>
            <p style="margin: 0 0 8px;">
                <strong>Visitor:</strong> {{ $visit->visitor?->name ?? 'N/A' }}
            </p>
            <p style="margin: 0 0 8px;">
                <strong>Visit Code:</strong> {{ $visit->visit_code }}
            </p>
            <p style="margin: 0;">
                <strong>Checked In At:</strong> {{ optional($visit->accessLog?->check_in)->toDayDateTimeString() ?? now()->toDayDateTimeString() }}
            </p>
        </div>
    </body>
</html>
