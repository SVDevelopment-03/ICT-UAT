<x-filament::widget>
    <x-filament::card>

        <style>
            .qa-wrapper {
                display: flex;
                flex-direction: column;
                gap: 12px;
            }

            .qa-header h2 {
                font-size: 18px;
                font-weight: 600;
                margin-bottom: 4px;
            }

            .qa-header p {
                font-size: 13px;
                color: #6b7280;
                margin: 0;
            }

            .qa-item {
                display: flex;
                justify-content: space-between;
                align-items: center;
                padding: 14px 18px;
                border-radius: 10px;
                text-decoration: none;
                transition: all 0.2s ease;
                border: 1px solid #e5e7eb;
                background-color: #ffffff;
            }

            .qa-item:hover {
                transform: translateY(-2px);
                box-shadow: 0 6px 18px rgba(0, 0, 0, 0.06);
            }

            .qa-label {
                font-weight: 500;
                font-size: 14px;
            }

            .qa-arrow {
                font-size: 18px;
                font-weight: 600;
                opacity: 0.6;
            }

            /* Module Colors */
            .qa-news {
                border-left: 4px solid #2563eb;
            }

            .qa-career {
                border-left: 4px solid #9333ea;
            }

            .qa-property {
                border-left: 4px solid #ea580c;
            }

            .qa-event {
                border-left: 4px solid #16a34a;
            }
        </style>

        <div class="qa-wrapper">

            <div class="qa-header">
                <h2>Quick Actions</h2>
                <p>Instantly create and manage your core modules</p>
            </div>

            @forelse ($this->getQuickActions() as $action)

            <a href="{{ $action['url'] }}"
                class="qa-item qa-{{ $action['type'] }}">

                <span class="qa-label">
                    {{ $action['label'] }}
                </span>

                <span class="qa-arrow">
                    →
                </span>

            </a>

            @empty

            <div style="font-size: 13px; color: #6b7280;">
                No available actions for your role.
            </div>

            @endforelse

        </div>

    </x-filament::card>
</x-filament::widget>