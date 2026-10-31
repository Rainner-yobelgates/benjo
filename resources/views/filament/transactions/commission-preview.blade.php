<div style="display: grid; gap: 1rem; max-width: 42rem;">
    <div style="display: flex; justify-content: space-between; gap: 1rem; flex-wrap: wrap;">
        <span>Pendapatan Dasar</span>
        <strong>{{ \App\Support\Money::rupiah($grossAmount) }}</strong>
    </div>

    <div style="display: grid; gap: 0.875rem; padding-block: 1rem; border-block: 1px solid color-mix(in srgb, currentColor 15%, transparent);">
        @foreach ($participants as $participant)
            @php
                $percent = rtrim(rtrim(number_format((float) $participant->commission_percent, 2, ',', ''), '0'), ',');
                $isCustom = ($customPercents[$participant->id] ?? null) !== null;
                $amount = round($grossAmount * (float) $participant->commission_percent / 100, 2);
            @endphp
            <div style="display: flex; justify-content: space-between; align-items: center; gap: 0.5rem 1rem; flex-wrap: wrap;">
                <div>
                    <strong>{{ $participant->name }}</strong>
                    <div style="font-size: 0.875rem; opacity: 0.7;">
                        {{ $percent }}% {{ $isCustom ? '(custom)' : '(default)' }} &times; {{ \App\Support\Money::rupiah($grossAmount) }}
                    </div>
                </div>
                <strong style="white-space: nowrap;">{{ \App\Support\Money::rupiah($amount) }}</strong>
            </div>
        @endforeach
    </div>

    <div style="display: flex; justify-content: space-between; gap: 1rem; flex-wrap: wrap;">
        <strong>Total Komisi</strong>
        <strong>{{ \App\Support\Money::rupiah($total) }}</strong>
    </div>
</div>
