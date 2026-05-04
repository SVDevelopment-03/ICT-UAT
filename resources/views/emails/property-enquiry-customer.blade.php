<!DOCTYPE html>
<html>

<body style="font-family:Arial, Helvetica, sans-serif; background:#f5f5f5; padding:20px;">

    <div style="max-width:600px; margin:auto; background:#ffffff; padding:30px; border-radius:8px;">

        <!-- Logo -->
        <div style="text-align:center; margin-bottom:25px;">
            <img src="{{ getMediaUrl($settings->logo) }}" height="60">
        </div>

        <!-- Title -->
        <h2 style="text-align:center; color:#003E1E;">
            Enquiry Received ✅
        </h2>

        <p>
            Hi <strong>{{ $enquiry->requester_name }}</strong>,
        </p>

        <p>
            Thank you for contacting us regarding one of our properties.
            Your enquiry has been <strong>successfully received</strong>.
        </p>

        <p>
            Our property team will review your request and get back to you shortly.
        </p>

        <!-- Enquiry Summary -->
        <div style="
        background:#f4f8f6;
        border-left:4px solid #003E1E;
        padding:18px;
        margin:20px 0;
        border-radius:6px;
        font-size:15px;
    ">

            <p style="margin:0;">
                <strong>Property:</strong>
                {{ $enquiry->property->name ?? '' }}
            </p>

            <p style="margin:6px 0 0 0;">
                <strong>Enquiry Type:</strong>
                {{ $enquiry->enquiry_type }}
            </p>

            <p style="margin:6px 0 0 0;">
                <strong>Subject:</strong>
                {{ $enquiry->subject }}
            </p>

            <p style="margin:6px 0 0 0;">
                <strong>Submitted On:</strong>
                {{ $enquiry->created_at->format('d M Y') }}
            </p>

        </div>

        <!-- Message -->
        <p>
            If you have additional details or questions, feel free to reply to this email.
            We look forward to assisting you.
        </p>

        <br>

        Thanks,<br>
        <strong>Prime Spaces Team</strong>

        <hr>

        <p style="text-align:center; font-size:12px; color:#aaa;">
            © {{ date('Y') }} {{ config('app.name') }}
        </p>

    </div>

</body>

</html>