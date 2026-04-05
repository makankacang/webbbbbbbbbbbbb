<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Explorer - {{ implode(' / ', $segments) }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background: #0a1114; color: #e0f0f0; font-family: 'Consolas', 'Monaco', monospace; padding: 40px; }
        .database-editor { 
            background: rgba(0, 0, 0, 0.4); 
            border: 1px solid #00bcd4; 
            border-radius: 12px; 
            padding: 30px; 
            box-shadow: 0 0 25px rgba(0, 188, 212, 0.1);
            position: relative;
        }
        .db-key { color: #569cd6; font-weight: bold; }
        .db-bracket { color: #ffd700; }
        .db-comment { color: #6a9955; font-style: italic; display: block; margin-bottom: 15px; }
        
        .breadcrumb-container { 
            margin-bottom: 25px; 
            display: flex; 
            align-items: center; 
            flex-wrap: wrap;
            background: rgba(0, 188, 212, 0.05);
            padding: 10px 20px;
            border-radius: 8px;
            border-left: 3px solid #00bcd4;
        }
        .breadcrumb-path { color: #00bcd4; text-decoration: none; transition: 0.3s; font-weight: 500; }
        .breadcrumb-path:hover { color: #fff; text-shadow: 0 0 8px #00bcd4; }
        .breadcrumb-sep { color: #444; margin: 0 10px; font-weight: bold; }

        .table-custom { color: #d4d4d4; margin-top: 20px; border-collapse: separate; border-spacing: 0 8px; }
        .table-custom tr { background: rgba(255, 255, 255, 0.02); transition: 0.3s; border-radius: 8px; }
        .table-custom tr:hover { background: rgba(0, 188, 212, 0.1); transform: scale(1.005); }
        .table-custom th { color: #00bcd4; border: none; padding: 15px; text-transform: uppercase; letter-spacing: 1px; font-size: 0.75rem; opacity: 0.8; }
        .table-custom td { border: none; padding: 12px 15px; vertical-align: middle; }

        .btn-object {
            color: #dcdcaa;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            padding: 4px 8px;
            border-radius: 4px;
            transition: 0.3s;
        }
        .btn-object:hover { background: rgba(220, 220, 170, 0.1); color: #fff; }
        
        .badge-type {
            font-size: 0.65rem; padding: 3px 8px; border-radius: 4px;
            background: rgba(0, 188, 212, 0.05); color: #00bcd4;
            border: 1px solid rgba(0, 188, 212, 0.2); text-transform: uppercase;
        }

        .val-string { color: #ce9178; }
        .val-number { color: #b5cea8; }
        .val-boolean { color: #569cd6; font-style: italic; }

        .back-link { color: #888; text-decoration: none; transition: 0.3s; display: inline-flex; align-items: center; }
        .back-link:hover { color: #00bcd4; }
        
        .empty-state { padding: 60px 0; border: 1px dashed rgba(0, 188, 212, 0.3); border-radius: 8px; margin-top: 20px; }

        .modal-content { background: #121c21; border: 1px solid #00bcd4; color: #fff; }
        .form-control, .form-select { background: #1a262b; border: 1px solid #333; color: #fff; }
        .form-control:focus { background: #1a262b; border-color: #00bcd4; color: #fff; box-shadow: none; }
    </style>
</head>
<body>
    <div class="container">
        @if(session('success'))
            <div class="alert alert-info border-0 bg-dark text-info mb-4" role="alert">
                <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
            </div>
        @endif

        <div class="d-flex justify-content-between align-items-center mb-1">
            <div class="breadcrumb-container flex-grow-1 me-3">
                <a href="{{ route('dashboard') }}" class="back-link me-2">
                    <i class="fas fa-database me-1"></i> Root
                </a>
                <span class="breadcrumb-sep">></span>
                
                @php $tempPath = ""; @endphp
                @foreach($segments as $segment)
                    @php 
                        $tempPath .= ($loop->first ? '' : '/') . $segment; 
                    @endphp
                    @if(!$loop->last)
                        <a href="{{ url('/dashboard/' . $tempPath) }}" class="breadcrumb-path">{{ $segment }}</a>
                        <span class="breadcrumb-sep">/</span>
                    @else
                        <span class="text-white fw-bold" style="text-shadow: 0 0 5px rgba(255,255,255,0.3);">{{ $segment }}</span>
                    @endif
                @endforeach
            </div>
            
            <button class="btn btn-outline-info" data-bs-toggle="modal" data-bs-target="#modalTambahData">
                <i class="fas fa-plus-circle me-2"></i>Tambah Data
            </button>
        </div>

        <div class="database-editor">
            <span class="db-comment">// Directory: {{ str_replace('/', ' > ', $path) }}</span>
            <span class="db-comment">// Level: {{ count($segments) }} depth</span>
            
            <table class="table table-custom w-100">
                <thead>
                    <tr>
                        <th width="35%">Key</th>
                        <th width="45%">Value Preview</th>
                        <th width="20%">Data Type</th>
                    </tr>
                </thead>
                <tbody>
                    @php 
                        $iterableData = (is_array($currentData) || is_object($currentData)) ? (array)$currentData : null;
                        $cleanPath = trim($path, '/');
                    @endphp

                    @if($iterableData && count($iterableData) > 0)
                        @foreach($iterableData as $key => $value)
                            @php 
                                $isObject = (is_array($value) || is_object($value));
                                $dataType = gettype($value);
                            @endphp
                            <tr>
                                <td>
                                    @if($isObject)
                                        <a href="{{ url('/dashboard/' . $cleanPath . '/' . $key) }}" class="btn-object">
                                            <i class="fas fa-folder text-warning me-2"></i>
                                            <span class="db-key">{{ $key }}</span>
                                        </a>
                                    @else
                                        <span class="db-key">
                                            <i class="fas fa-file-code me-2 opacity-50"></i>{{ $key }}
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    @if($isObject)
                                        <span class="db-bracket">{ Object Properties }</span>
                                    @elseif($dataType == 'string')
                                        <span class="val-string">"{{ $value }}"</span>
                                    @elseif($dataType == 'integer' || $dataType == 'double')
                                        <span class="val-number">{{ $value }}</span>
                                    @elseif($dataType == 'boolean')
                                        <span class="val-boolean">{{ $value ? 'true' : 'false' }}</span>
                                    @else
                                        <span class="text-secondary">{{ is_scalar($value) ? $value : 'Complex Data' }}</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge-type">{{ $isObject ? 'OBJECT' : strtoupper($dataType) }}</span>
                                </td>
                            </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="3" class="text-center empty-state">
                                @if(!is_array($currentData) && !is_object($currentData))
                                    <div class="db-comment mb-4">// Endpoint reached. Value:</div>
                                    <h2 class="val-string">"{{ $currentData }}"</h2>
                                    <p class="text-secondary mt-3">Tipe Data: {{ strtoupper(gettype($currentData)) }}</p>
                                @else
                                    <div class="db-comment mb-4">// Folder is empty</div>
                                    <i class="fas fa-folder-open fa-3x opacity-20 mb-3"></i>
                                    <p class="text-secondary">Tidak ada data di dalam path ini.</p>
                                @endif
                                <a href="{{ url()->previous() }}" class="btn btn-outline-info btn-sm mt-4 px-4">
                                    <i class="fas fa-level-up-alt me-2"></i> Kembali
                                </a>
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>

    <div class="modal fade" id="modalTambahData" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header border-secondary">
                    <h5 class="modal-title text-info"><i class="fas fa-plus-circle me-2"></i>Tambah ke Folder Ini</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('dashboard.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="current_path" value="{{ $cleanPath }}">

                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label text-secondary">Nama Key / Sub-Folder</label>
                            <input type="text" name="nama_data" class="form-control" placeholder="Contoh: username" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-secondary">Tipe Data</label>
                            <select name="tipe_data" id="tipeDataSelect" class="form-select">
                                <option value="String">String (Nilai Teks)</option>
                                <option value="Objek">Objek (Folder Baru)</option>
                            </select>
                        </div>
                        <div class="mb-3" id="valueInputGroup">
                            <label class="form-label text-secondary">Nilai (Value)</label>
                            <input type="text" name="value" class="form-control" placeholder="Isi nilai data...">
                        </div>
                        <div class="small text-warning">
                            <i class="fas fa-info-circle me-1"></i> Data akan disimpan di path: <br>
                            <code class="text-info">/{{ $path }}</code>
                        </div>
                    </div>
                    <div class="modal-footer border-secondary">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-info px-4">Simpan Data</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('tipeDataSelect').addEventListener('change', function() {
            const valueGroup = document.getElementById('valueInputGroup');
            const valueInput = valueGroup.querySelector('input');
            if (this.value === 'Objek') {
                valueGroup.style.display = 'none';
                valueInput.removeAttribute('required');
                valueInput.value = '';
            } else {
                valueGroup.style.display = 'block';
                valueInput.setAttribute('required', 'required');
            }
        });
    </script>
</body>
</html>