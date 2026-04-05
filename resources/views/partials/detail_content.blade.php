<div class="judul-kolom-wrapper">
    <div class="txt-judul-kolom" style="width: 40%;">Key</div>
    <div class="txt-judul-kolom" style="flex-grow: 1;">Value</div>
    <div class="txt-judul-kolom" style="width: 80px; text-align: right;">Tipe</div>
</div>

<div id="detailObject">
    <h4 class="text-neon-cyan mb-3">Isi dari: {{ $data->nama_data }}</h4>
    
    @foreach($data->detail as $key => $val)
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
</div>