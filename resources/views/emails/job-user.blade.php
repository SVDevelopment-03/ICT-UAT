<!DOCTYPE html>
<html>

<body style="font-family:Arial; background:#f5f5f5; padding:20px;">

    <div style="max-width:600px; margin:auto; background:#ffffff; padding:30px; border-radius:8px;">

        <!-- Logo -->
        <div style="text-align:center; margin-bottom:25px;">
            <img src="{{ getMediaUrl($settings->logo) }}" height="60">
        </div>

        <!-- Title -->
        <h2 style="text-align:center; color:#003E1E;">
            Thank You for Applying
        </h2>

        <p>
            Hi {{ $data['name'] }},
        </p>

        <p>
            Your application has been received successfully. Our team will review it and get back to you soon.
        </p>

        <!-- Highlight Box -->
        <div style="
            background:#f4f8f6;
            border-left:4px solid #003E1E;
            padding:18px;
            margin:20px 0;
            border-radius:6px;
        ">
            <p style="margin:0;">
                ✔ Application submitted successfully
            </p>
        </div>



        <br>

        Best Regards,<br>
        <strong>{{ config('app.name') }}</strong>

        <hr>

        <p style="text-align:center; font-size:12px; color:#aaa;">
            © {{ date('Y') }} {{ config('app.name') }}
        </p>

    </div>

</body>

</html>