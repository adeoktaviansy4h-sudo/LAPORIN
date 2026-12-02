{{-- Butuh variabel: $hitung (jumlah per status) --}}
<div class="row g-3">
    @foreach (\App\Models\Laporan::STATUS as $key => $info)
        <div class="col-6 col-md-4 col-xl-2">
            <div class="stat st-b-{{ $key }}">
                <div class="num">{{ $hitung[$key] ?? 0 }}</div>
                <div class="lbl">{{ $info['label'] }}</div>
            </div>
        </div>
    @endforeach
</div>
