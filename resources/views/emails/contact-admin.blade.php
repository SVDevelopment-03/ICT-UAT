<!DOCTYPE html>
<html>

<body style="font-family:Arial, Helvetica, sans-serif; background:#f5f5f5; padding:20px;">

    <div style="max-width:600px; margin:auto; background:#ffffff; padding:30px; border-radius:8px;">

        <div style="text-align:center; margin-bottom:25px;">
            <img src="{{ getMediaUrl($settings->logo) }}" height="60">
        </div>

        <h2 style="text-align:center; color:#003E1E;">
            New Contact Enquiry
        </h2>

        <p>
            A new contact enquiry has been submitted from the website.
        </p>

        <div style="
            background:#f4f8f6;
            border-left:4px solid #003E1E;
            padding:18px;
            margin:20px 0;
            border-radius:6px;
            font-size:15px;
        ">

            <p><strong>Name:</strong> {{ $data['name'] }}</p>

            <p><strong>Email:</strong> {{ $data['email'] }}</p>

            <p><strong>Phone:</strong> {{ $data['phone'] ?? 'N/A' }}</p>

            <p style="margin-top:10px;"><strong>Message:</strong></p>

            <p style="color:#555;">
                {{ $data['message'] }}
            </p>

        </div>

        <p>
            Submitted on:
            <strong>{{ now()->format('d M Y') }}</strong>
        </p>

        <hr>

        <p style="text-align:center; font-size:12px; color:#aaa;">
            © {{ date('Y') }} {{ config('app.name') }}
        </p>

    </div>

</body>

</html>