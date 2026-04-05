<div class="judul-kolom-wrapper">
    <div class="txt-judul-kolom" style="width: 40%;">Key</div>
    <div class="txt-judul-kolom" style="flex-grow: 1;">Value</div>
    <div class="txt-judul-kolom" style="width: 80px; text-align: right;">Tipe</div>
</div>

<div id="detailObject">
    <h4 class="text-neon-cyan mb-3">Isi dari: {{ $data->nama_data }}</h4>
    
    @php
        $detail = $data->detail ?? [];

        if (is_string($detail)) {
            $decoded = json_decode($detail, true);
            $detail = (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) 
                ? $decoded 
                : $detail; // tetap string kalau bukan JSON
        }
        if (is_object($detail)) {
            $detail = (array) $detail;
        }
    @endphp

    @if(is_array($detail) && count($detail) > 0)
        @foreach($detail as $key => $val)
        <div class="rekap-card">
            <div style="width: 40%;" class="fw-bold text-info">{{ $key }}</div>
            <div style="flex-grow: 1;">
                @if(is_array($val))
                    <span class="badge bg-info">Object</span>
                @else
                    {{ $val }}
                @endif
            </div>
            <div style="width: 80px; text-align: right;" class="text-muted-dark small">
                {{ is_numeric($val) ? 'Int' : 'String' }}
            </div>
        </div>
        @endforeach

    @elseif(is_array($detail) && count($detail) === 0)
        <div class="text-secondary text-center py-4">Objek masih kosong.</div>

    @else
        {{-- Tipe scalar: String atau Integer --}}
        <div class="rekap-card">
            <div style="width: 40%;" class="fw-bold text-info">{{ $data->nama_data }}</div>
            <div style="flex-grow: 1;">{{ $detail }}</div>
            <div style="width: 80px; text-align: right;" class="text-muted-dark small">
                {{ is_numeric($detail) ? 'Int' : 'String' }}
            </div>
        </div>
    @endif
</div>