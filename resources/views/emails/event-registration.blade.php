<!DOCTYPE html>
<html>

<body style="font-family:Arial; background:#f5f5f5; padding:20px;">

    <div style="max-width:600px; margin:auto; background:#ffffff; padding:30px; border-radius:8px;">

        <div style="text-align:center; margin-bottom:25px;">
            <img src="{{ getMediaUrl($settings->logo) }}" height="60">
        </div>

        <h2 style="text-align:center; color:#003E1E;">
            Registration Confirmed 🎉
        </h2>

        <p>
            Hi <strong>{{ $registration->name }}</strong>,
        </p>

        <p>
            We're pleased to inform you that your registration for the following event has been
            <strong>successfully confirmed</strong>.
        </p>
        <div style="
background:#f4f8f6;
border-left:4px solid #003E1E;
padding:18px;
margin:20px 0;
border-radius:6px;
font-size:15px;
">

            <p style="margin:0;"><strong>Event:</strong>
                {{ $registration->event->title['en'] ?? '' }}
            </p>

            <p style="margin:5px 0 0 0;"><strong>Date:</strong>
                {{ \Carbon\Carbon::parse($registration->event->event_date)->format('d M Y, h:i A') }}
            </p>

            <p style="margin:5px 0 0 0;"><strong>Venue:</strong>
                {{ $registration->event->location['en'] ?? '' }}
            </p>

        </div>

        <br>

        Thanks,<br>
        <strong>{{ config('app.name') }}</strong>

        <hr>

        <p style="text-align:center; font-size:12px; color:#aaa;">
            © {{ date('Y') }} {{ config('app.name') }}
        </p>

    </div>

</body>

</html>