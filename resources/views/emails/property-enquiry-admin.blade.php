<!DOCTYPE html>
<html>

<body style="font-family:Arial, Helvetica, sans-serif; background:#f5f5f5; padding:20px;">

    <div style="max-width:600px; margin:auto; background:#ffffff; padding:30px; border-radius:8px;">

        <div style="text-align:center; margin-bottom:25px;">
            <img src="{{ getMediaUrl($settings->logo) }}" height="60">
        </div>

        <h2 style="text-align:center; color:#003E1E;">
            New Property Enquiry
        </h2>

        <p>
            A new enquiry has been submitted from the website.
        </p>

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
                {{ $enquiry->property->name ?? 'N/A' }}
            </p>

            <p style="margin:6px 0 0 0;">
                <strong>Name:</strong>
                {{ $enquiry->requester_name }}
            </p>

            <p style="margin:6px 0 0 0;">
                <strong>Email:</strong>
                {{ $enquiry->email }}
            </p>

            <p style="margin:6px 0 0 0;">
                <strong>Phone:</strong>
                {{ $enquiry->phone ?? 'N/A' }}
            </p>

            <p style="margin:6px 0 0 0;">
                <strong>Enquiry Type:</strong>
                {{ $enquiry->enquiry_type }}
            </p>

            <p style="margin:6px 0 0 0;">
                <strong>Subject:</strong>
                {{ $enquiry->subject }}
            </p>

            <p style="margin:10px 0 0 0;">
                <strong>Message:</strong>
            </p>

            <p style="margin:5px 0 0 0; color:#555;">
                {{ $enquiry->description }}
            </p>

        </div>

        <p>
            Submitted on:
            <strong>{{ $enquiry->created_at->format('d M Y') }}</strong>
        </p>

        <hr>

        <p style="text-align:center; font-size:12px; color:#aaa;">
            © {{ date('Y') }} {{ config('app.name') }}
        </p>

    </div>

</body>

</html>