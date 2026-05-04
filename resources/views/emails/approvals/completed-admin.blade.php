<!DOCTYPE html>
<html>

<body style="font-family:Arial;background:#f5f5f5;padding:20px;">

    <div style="max-width:600px;margin:auto;background:#ffffff;padding:30px;border-radius:8px;">

        <div style="text-align:center;margin-bottom:25px;">
            <img src="{{ getMediaUrl($settings->logo) }}" height="60">
        </div>

        <h2 style="text-align:center;color:#003E1E;">
            {{ ucfirst($module) }} Approval Completed
        </h2>

        <p>
            Hi <strong>{{ $notifiable->name }}</strong>,
        </p>

        <p>
            The approval workflow for the following
            <strong>{{ ucfirst($module) }}</strong> has been completed.
        </p>

        <div style="
        background:#f4f8f6;
        border-left:4px solid {{ $status === 'approved' ? '#16a34a' : '#dc2626' }};
        padding:18px;
        margin:20px 0;
        border-radius:6px;
        font-size:15px;
        ">

            <p style="margin:0;">
                <strong>Module:</strong>
                {{ ucfirst($module) }}
            </p>

            <p style="margin:5px 0 0 0;">
                <strong>Status:</strong>
                <span style="color: {{ $status === 'approved' ? '#16a34a' : '#dc2626' }}">
                    {{ ucfirst($status) }}
                </span>
            </p>

        </div>

        <div style="text-align:center;margin:30px 0;">
            <a href="{{ $logsUrl }}"
                style="
               background:#003E1E;
               color:#ffffff;
               padding:12px 24px;
               text-decoration:none;
               border-radius:6px;
               display:inline-block;
               font-size:14px;">
                View Approval Logs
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