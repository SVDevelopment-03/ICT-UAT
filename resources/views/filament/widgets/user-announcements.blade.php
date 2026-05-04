<x-filament::widget>
    <x-filament::card>

        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:16px;">
            <h2 style="font-size:18px; font-weight:600; color:#111827;">
                📢 Announcements
            </h2>
        </div>

        @forelse($this->getAnnouncements() as $announcement)

        <div style="
                background:#ffffff;
                border:1px solid #e5e7eb;
                border-radius:10px;
                padding:16px;
                margin-bottom:12px;
                box-shadow:0 1px 2px rgba(0,0,0,0.05);
                transition:all 0.2s ease;
            ">

            {{-- HEADER --}}
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:8px;">

                <h3 style="font-size:15px; font-weight:600; color:#111827;">
                    {{ $announcement->title }}
                </h3>

                {{-- Priority Badge --}}
                <span style="
                        font-size:11px;
                        padding:4px 8px;
                        border-radius:6px;
                        font-weight:500;
                        @if($announcement->priority == 'high')
                            background:#fee2e2; color:#dc2626;
                        @elseif($announcement->priority == 'normal')
                            background:#fef3c7; color:#d97706;
                        @else
                            background:#f3f4f6; color:#6b7280;
                        @endif
                    ">
                    {{ strtoupper($announcement->priority) }}
                </span>

            </div>

            {{-- CONTENT --}}
            <div style="font-size:13px; color:#4b5563; line-height:1.6;">
                {!! $announcement->content !!}
            </div>

            {{-- FOOTER --}}
            <div style="
                    margin-top:12px;
                    display:flex;
                    justify-content:space-between;
                    align-items:center;
                    border-top:1px solid #f3f4f6;
                    padding-top:10px;
                ">

                <span style="font-size:11px; color:#9ca3af;">
                    {{ $announcement->created_at->diffForHumans() }}
                </span>

                <button
                    wire:click="markAsRead({{ $announcement->id }})"
                    style="
                            font-size:12px;
                            font-weight:500;
                            color:#2563eb;
                            background:none;
                            border:none;
                            cursor:pointer;
                        "
                    onmouseover="this.style.textDecoration='underline'"
                    onmouseout="this.style.textDecoration='none'">
                    ✔ Mark as Read
                </button>

            </div>

        </div>

        @empty

        <div style="
                text-align:center;
                padding:30px 0;
                color:#9ca3af;
                font-size:14px;
            ">
            🎉 No new announcements
        </div>

        @endforelse

    </x-filament::card>
</x-filament::widget>