<!DOCTYPE html>
<html>

<body style="font-family:Arial; background:#f5f5f5; padding:20px;">

    <div style="max-width:600px; margin:auto; background:#ffffff; padding:30px; border-radius:8px;">

        <div style="text-align:center; margin-bottom:25px;">
            <img src="{{ getMediaUrl($settings->logo) }}" height="60">
        </div>

        <h2 style="text-align:center; color:#003E1E;">
            Confirm Your Subscription
        </h2>

        <p>
            Thank you for subscribing to our newsletter.
        </p>

        <p>
            Please confirm your email address by clicking the button below:
        </p>

        <div>

            <a href="{{ $verificationUrl }}"
                style="
                background:#003E1E;
                color:#ffffff;
                padding:12px 25px;
                text-decoration:none;
                border-radius:5px;
                display:inline-block;
                font-weight:bold;
            ">
                Confirm Subscription
            </a>

        </div>

        <p style="font-size:14px;">
            If you did not subscribe to our newsletter, you can safely ignore this email.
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