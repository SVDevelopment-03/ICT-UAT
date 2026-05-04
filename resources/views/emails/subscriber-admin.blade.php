<!DOCTYPE html>
<html>

<body style="font-family:Arial; background:#f5f5f5; padding:20px;">

    <div style="max-width:600px; margin:auto; background:#ffffff; padding:30px; border-radius:8px;">

        <div style="text-align:center; margin-bottom:25px;">

            <img src="{{ getMediaUrl($settings->logo) }}" height="60">

        </div>

        <h2 style="text-align:center; color:#003E1E;">
            New Newsletter Subscription
        </h2>

        <p>A new user has subscribed:</p>

        <div style="
            background:#f4f8f6;
            border-left:4px solid #003E1E;
            padding:18px;
            margin:20px 0;
            border-radius:6px;
        ">
            <strong>Email:</strong> {{ $subscriber->email }}
        </div>

        <p style="font-size:14px;">
            This user is awaiting email verification.
        </p>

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