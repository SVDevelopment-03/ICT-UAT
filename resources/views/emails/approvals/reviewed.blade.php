<!DOCTYPE html>
<html>

<body style="font-family:Arial;background:#f5f5f5;padding:20px;">

    <div style="max-width:600px;margin:auto;background:#ffffff;padding:30px;border-radius:8px;">

        <div style="text-align:center;margin-bottom:25px;">
            <img src="{{ getMediaUrl($settings->logo) }}" height="60">
        </div>

        <h2 style="text-align:center;color:#003E1E;">
            {{ ucfirst($module) }} {{ ucfirst($status) }}
        </h2>

        <p>
            Hi <strong>{{ $notifiable->name }}</strong>,
        </p>

        <p>
            Your <strong>{{ ucfirst($module) }}</strong> submission has been
            <strong style="color: {{ $status === 'approved' ? '#16a34a' : '#dc2626' }}">
                {{ ucfirst($status) }}
            </strong>.
        </p>

        <div style="
        background:#f4f8f6;
        border-left:4px solid {{ $status === 'approved' ? '#16a34a' : '#dc2626' }};
        padding:18px;
        margin:20px 0;
        border-radius:6px;
        font-size:15px;">

            <p style="margin:0;">
                <strong>Title:</strong>
                {{ $record->title['en']
                ?? $record->name_en
                ?? $record->position
                ?? 'N/A' }}
            </p>

            <p style="margin:5px 0 0 0;">
                <strong>Status:</strong>
                {{ ucfirst($status) }}
            </p>

            @if($remarks)
            <p style="margin:5px 0 0 0;">
                <strong>Remarks:</strong>
                {{ $remarks }}
            </p>
            @endif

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
                View {{ ucfirst($module) }}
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