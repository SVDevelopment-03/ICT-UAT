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
            New Job Application
        </h2>

        <p style="text-align:center;">
            A new job application has been submitted
        </p>


        <!-- CTA Button -->
        <div style="text-align:center; margin-top:20px;">
            <a href="{{ $data['crm_url'] }}"
                style="
                background:#003E1E;
                color:#ffffff;
                padding:12px 25px;
                text-decoration:none;
                border-radius:5px;
                display:inline-block;
                font-weight:bold;
            ">
                View in Dashboard
            </a>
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