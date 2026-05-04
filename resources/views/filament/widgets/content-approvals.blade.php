<x-filament::widget>
    <x-filament::card>

        <style>
            .ca-wrapper {
                display: flex;
                flex-direction: column;
                gap: 16px;
            }

            .ca-title {
                font-size: 18px;
                font-weight: 600;
            }

            .ca-card {
                border: 1px solid #e5e7eb;
                border-radius: 12px;
                padding: 18px;
                background: #ffffff;
                display: flex;
                flex-direction: column;
                gap: 10px;
            }

            .ca-meta {
                font-size: 13px;
                color: #6b7280;
                line-height: 1.6;
            }

            .ca-review-btn {
                margin-top: 8px;
                background: #ea580c;
                color: white;
                text-align: center;
                padding: 10px;
                border-radius: 8px;
                text-decoration: none;
                font-weight: 500;
                transition: 0.2s ease;
            }

            .ca-review-btn:hover {
                background: #c2410c;
            }
        </style>

        <div class="ca-wrapper">

            <div class="ca-title">
                Content Approvals / Pending
            </div>

            @forelse ($this->getPendingItems() as $item)

            <div class="ca-card">

                <div>
                    <strong>{{ $item['module'] }}:</strong>
                    {{ $item['title'] }}
                </div>

                <div class="ca-meta">
                    <div><strong>Submitted By:</strong> {{ $item['submitted_by'] }}</div>
                    <div><strong>Submission Date:</strong> {{ $item['date'] }}</div>
                </div>

                <a href="{{ $item['review_url'] }}" class="ca-review-btn">
                    Review
                </a>

            </div>

            @empty

            <div style="font-size: 14px; color: #6b7280;">
                No approvals pending.
            </div>

            @endforelse

        </div>

    </x-filament::card>
</x-filament::widget>