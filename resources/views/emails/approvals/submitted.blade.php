<!DOCTYPE html>
<html>

<body style="font-family:Arial;background:#f5f5f5;padding:20px;">

    <div style="max-width:600px;margin:auto;background:#ffffff;padding:30px;border-radius:8px;">

        <div style="text-align:center;margin-bottom:25px;">
            <img src="{{ getMediaUrl($settings->logo) }}" height="60">
        </div>

        <h2 style="text-align:center;color:#003E1E;">
            {{ ucfirst($module) }} Approval Request
        </h2>

        <p>
            Hi <strong>{{ $notifiable->name }}</strong>,
        </p>

        <p>
            A new <strong>{{ ucfirst($module) }}</strong> has been submitted for approval.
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
                <strong>Title:</strong>
                {{ $record->title['en']
                ?? $record->name_en
                ?? $record->position
                ?? 'N/A' }}
            </p>

            <p style="margin:5px 0 0 0;">
                <strong>Status:</strong>
                Pending Approval
            </p>

        </div>

        <div style="text-align:center;margin:30px 0;">
            <a href="{{ $reviewUrl }}"
                style="
           background:#003E1E;
           color:#ffffff;
           padding:12px 24px;
           text-decoration:none;
           border-radius:6px;
           display:inline-block;
           font-size:14px;">
                Review {{ ucfirst($module) }}
            </a>
        </div>

        Thanks,<br>
        <strong>{{ config('app.name') }}</strong>

        <hr>

        <p style="text-align:center;font-size:12px;color:#aaa;">
            © {{ date('Y') }} {{ config('app.name') }}
        </p>

    </div>

</body>

</html>