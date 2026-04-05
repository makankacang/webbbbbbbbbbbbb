<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard SIT - Marshall (Neon Mode)</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        /* 1. GLOBAL RESET & FONT */
        * { margin: 0; padding: 0; box-shadow: none; outline: none; }
        body { font-family: 'Segoe UI', Roboto, sans-serif; color: #e0f0f0; min-height: 100vh; overflow-x: hidden; background-color: #0a1114; }

        /* 2. BACKGROUND & OVERLAY */
        .full-bg {
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background-image: url("{{ asset('img/koke.jpg') }}"); 
            background-size: cover;
            background-position: center;
            z-index: -2;
            filter: blur(8px) brightness(0.7);
            transform: scale(1.1); /* Menghindari garis putih di pinggir saat blur */
        }
                
        .dark-overlay {
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background: linear-gradient(135deg, rgba(10, 17, 20, 0.95) 0%, rgba(10, 17, 20, 0.8) 100%); 
            z-index: -1;
        }

        /* 3. CONTENT WRAPPER */
        .content-wrapper { padding: 40px 20px; position: relative; z-index: 1; max-width: 1200px; }

        /* 4. HEADER */
        .dashboard-header { 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            margin-bottom: 40px; 
            padding-bottom: 20px;
            border-bottom: 1px solid rgba(0, 188, 212, 0.3);
        }
        .header-title-area { display: flex; align-items: center; gap: 15px; }
        
        .header-logo { 
            width: 50px; height: 50px; 
            background-image: url("{{ asset('img/logo-ar.jpg') }}");
            background-size: cover;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0, 188, 212, 0.5);
            border: 1px solid rgba(0, 188, 212, 0.5);
        }

        .logo-txt { font-weight: 800; font-size: 1.8rem; color: #00bcd4; text-shadow: 0 0 15px rgba(0, 188, 212, 0.6); letter-spacing: 1px; }

        /* 5. BUTTONS */
        .btn-neon { 
            background: #00bcd4; color: #0d1a1d; border: none; border-radius: 8px; 
            font-weight: bold; padding: 12px 25px; box-shadow: 0 0 20px rgba(0, 188, 212, 0.4); 
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .btn-neon:hover { background: #18d2eb; box-shadow: 0 0 30px rgba(0, 188, 212, 0.7); transform: translateY(-3px); color: #0d1a1d; }

        .btn-back-neon { 
            background: transparent; color: #e0f0f0; border: 2px solid rgba(0, 188, 212, 0.4);
            text-decoration: none; padding: 10px 20px; border-radius: 25px;
            font-size: 14px; font-weight: bold; display: flex; align-items: center; gap: 8px;
            transition: all 0.3s ease;
        }
        .btn-back-neon:hover { background: rgba(0, 188, 212, 0.1); color: #fff; border-color: #00bcd4; box-shadow: 0 0 15px rgba(0, 188, 212, 0.4); }

        /* 6. MAIN CONTENT CARD */
        .konten-utama { 
            background: rgba(13, 26, 29, 0.75); backdrop-filter: blur(20px); 
            border: 1px solid rgba(0, 188, 212, 0.25); border-radius: 20px; 
            padding: 30px; box-shadow: 0 20px 50px rgba(0,0,0,0.5); 
        }

        .judul-kolom-wrapper {
            display: flex; padding: 0 25px 15px 25px;
            border-bottom: 1px solid rgba(0, 188, 212, 0.2); margin-bottom: 20px;
        }
        .txt-judul-kolom {
            color: #00bcd4; font-weight: bold; text-transform: uppercase;
            font-size: 0.85rem; letter-spacing: 1.5px; opacity: 0.8;
        }

        .rekap-card { 
            background: rgba(255, 255, 255, 0.02); border: 1px solid rgba(0, 188, 212, 0.1);
            border-left: 4px solid #00bcd4; border-radius: 12px; padding: 18px 25px; 
            margin-bottom: 15px; display: flex; align-items: center; 
            transition: all 0.3s ease;
        }
        .rekap-card:hover { 
            background: rgba(0, 188, 212, 0.08); border-color: rgba(0, 188, 212, 0.4);
            transform: translateX(5px); box-shadow: 0 5px 15px rgba(0,0,0,0.3);
        }

        .data-link { 
            color: #fff; text-decoration: none; cursor: pointer;
            border-bottom: 1px dashed rgba(0, 188, 212, 0.4); transition: 0.3s;
        }
        .data-link:hover { color: #00bcd4; border-bottom: 1px solid #00bcd4; text-shadow: 0 0 8px rgba(0, 188, 212, 0.4); }

        .btn-delete-custom {
            color: #ff4d4d; border: 1px solid rgba(255, 77, 77, 0.2); background: transparent;
            width: 35px; height: 35px; border-radius: 8px; transition: all 0.3s; display: flex; align-items: center; justify-content: center;
        }
        .btn-delete-custom:hover { background: #ff4d4d; color: #fff; box-shadow: 0 0 15px rgba(255, 77, 77, 0.5); border-color: #ff4d4d; }

        /* 7. MODALS */
        .modal-content { 
            background: rgba(13, 26, 29, 0.95); border: 1px solid #00bcd4; 
            border-radius: 20px; color: #e0f0f0; backdrop-filter: blur(15px);
            box-shadow: 0 0 40px rgba(0, 188, 212, 0.2);
        }
        .form-control, .form-select { 
            background: rgba(255, 255, 255, 0.05) !important; border: 1px solid rgba(0, 188, 212, 0.2) !important; 
            color: #fff !important; border-radius: 12px; padding: 12px 15px;
        }
        .form-control:focus, .form-select:focus { 
            border-color: #00bcd4 !important; box-shadow: 0 0 15px rgba(0, 188, 212, 0.3) !important; 
        }

        .form-select option {
            background-color: #0d1a1d !important;
            color: #e0f0f0 !important;
        }

        .form-select option:hover,
        .form-select option:checked {
            background-color: #00bcd4 !important;
            color: #0d1a1d !important;
        }


        .text-neon-cyan { color: #00bcd4; text-shadow: 0 0 5px rgba(0, 188, 212, 0.3); }

        /* 8. UTILS */
        .loader { display: none; text-align: center; padding: 60px; }
        .spinner-border { width: 3rem; height: 3rem; }
    </style>
</head>
<body>

    <div class="full-bg"></div>
    <div class="dark-overlay"></div>

    <div class="content-wrapper container">
        
        <div class="dashboard-header">
            <div class="header-title-area">
                <div class="header-logo"></div> 
                <h2 class="m-0"><span class="logo-txt">MARSHALL</span></h2>
            </div>
            <a href="{{ route('login') }}" class="btn-back-neon">
                <i class="fas fa-sign-out-alt"></i> Keluar
            </a>
        </div>

        <div class="mb-4 d-flex justify-content-between align-items-center">
            <button type="button" class="btn-neon" onclick="bukaModalTambah()">
                <i class="fas fa-plus-circle me-2"></i> Tambah Data
            </button>
            <div id="nav-info" style="display:none;">
                <button class="btn-back-neon" onclick="loadMainTable()">
                    <i class="fas fa-chevron-left"></i> Kembali ke Daftar
                </button>
            </div>
        </div>

        <div class="konten-utama">
            <div id="main-loader" class="loader">
                <div class="spinner-border text-info" role="status"></div>
                <p class="mt-3 text-info fw-bold">Sinkronisasi Data...</p>
            </div>

            <div id="main-content-area">
                <div class="judul-kolom-wrapper d-none d-md-flex">
                    <div class="txt-judul-kolom" style="width: 30%;">Label Nama</div>
                    <div class="txt-judul-kolom" style="width: 20%;">Tipe</div>
                    <div class="txt-judul-kolom" style="flex-grow: 1;">Keterangan / Value</div>
                    <div class="txt-judul-kolom" style="width: 100px; text-align: right;">Opsi</div>
                </div>

                <div id="listRekapData">
                    @forelse($rekapData as $data)
                        <div class="rekap-card" data-id="{{ $data->_id }}">
                            <div class="col-nama fw-bold" style="width: 30%;">
                                <span class="data-link" onclick="loadObjectDetail('{{ $data->nama_data }}')">
                                    {{ $data->nama_data }}
                                </span>
                            </div>
                            
                            <div class="col-tipe" style="width: 20%; color: #00bcd4; font-size: 0.9rem;">
                                <span class="badge" style="background: rgba(0, 188, 212, 0.1); border: 1px solid #00bcd4;">{{ $data->tipe_data }}</span>
                            </div>
                            
                            <div class="col-detail" style="flex-grow: 1; color: rgba(224, 240, 240, 0.7); font-size: 0.95rem;">
                            @php
                                $detail = $data->detail;
                                if (is_string($detail)) {
                                    $decoded = json_decode($detail, true);
                                    if (json_last_error() === JSON_ERROR_NONE) $detail = $decoded;
                                }
                            @endphp

                            @if($data->tipe_data == 'Objek' || is_array($detail))
                                @if(is_array($detail) && count($detail) > 0)
                                    @foreach(array_slice($detail, 0, 3) as $k => $v)
                                        <span class="me-2" style="color:#00bcd4;">{{ $k }}</span>
                                        <span class="text-white me-3">{{ is_array($v) ? '{...}' : $v }}</span>
                                    @endforeach
                                    @if(count($detail) > 3)
                                        <span class="text-muted">+{{ count($detail) - 3 }} lagi</span>
                                    @endif
                                @else
                                    <span class="text-muted fst-italic">{ kosong }</span>
                                @endif
                            @else
                                <strong>{{ $detail ?? '-' }}</strong>
                            @endif
                            </div>
                            
                            <div style="width: 100px;" class="d-flex gap-2 justify-content-end">
                                <button class="btn btn-sm btn-outline-info border-0" onclick="persiapanEdit(this, '{{ $data->_id }}')" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <form action="{{ route('dashboard.destroy', $data->_id) }}" method="POST" onsubmit="return confirm('Hapus data ini selamanya?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-delete-custom" title="Hapus">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <div id="statusKosong" class="text-center py-5">
                            <i class="fas fa-database fa-3x text-muted mb-3 opacity-20"></i>
                            <p class="text-muted">Database kosong. Mulai dengan menambah data baru.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalPilihan" tabindex="-1" data-bs-backdrop="static">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header border-0 p-4">
                    <h5 class="modal-title fw-bold text-neon-cyan" id="titleModal1">Konfigurasi Data</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body px-4 pb-4">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Nama Data</label>
                        <input type="text" id="inputNamaData" class="form-control" placeholder="Contoh: Sensor_Suhu_01">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Tipe Data</label>
                        <select class="form-select" id="tipeData">
                            <option value="" selected disabled>-- Pilih Tipe --</option>
                            <option value="Objek">Objek (Kumpulan Data)</option>
                            <option value="String">String (Teks)</option>
                            <option value="Integer (Int)">Integer (Angka)</option>
                        </select>
                    </div>
                    <button type="button" class="btn-neon w-100 mt-2" onclick="lanjutKeDetail()">
                        Lanjut <i class="fas fa-arrow-right ms-2"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalDetail" tabindex="-1" data-bs-backdrop="static">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header border-0 p-4">
                    <h5 class="modal-title fw-bold text-neon-cyan" id="judulDetail">Detail Atribut</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body px-4 pb-4">
                    <form id="formSimpanRekap" action="{{ route('dashboard.store') }}" method="POST">
                        @csrf
                        <div id="methodContainer"></div> 
                        <input type="hidden" name="nama_data" id="hiddenNama">
                        <input type="hidden" name="tipe_data" id="hiddenTipe">
                        
                        <div id="wrapperInput1" class="mb-3">
                            <label class="form-label fw-bold" id="labelField1">Value / Isi Data</label>
                            <input type="text" name="value" class="form-control" id="inputField1" onkeypress="return filterInput(event)">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Key / Identitas</label>
                            <input type="text" name="key" class="form-control" id="inputField2" placeholder="Contoh: unique_key_01">
                        </div>

                        <div class="d-flex gap-2 mt-4">
                            <button type="button" class="btn btn-outline-secondary w-50 border-0" onclick="kembaliKeModal1()" style="border-radius:12px;">Kembali</button>
                            <button type="button" class="btn-neon w-50" onclick="prosesSimpanKeDatabase()">Simpan Data</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        let currentPath = "";
        const modal1 = new bootstrap.Modal(document.getElementById('modalPilihan'));
        const modal2 = new bootstrap.Modal(document.getElementById('modalDetail'));
        const mainContentArea = document.getElementById('main-content-area');
        const mainLoader = document.getElementById('main-loader');
        const navInfo = document.getElementById('nav-info');

        // --- NAVIGATION LOGIC ---
        function loadObjectDetail(nama) {
            currentPath = nama; // <-- simpan path aktif
            mainContentArea.style.opacity = '0.3';
            mainLoader.style.display = 'block';
            navInfo.style.display = 'block';
            window.history.pushState({}, '', `/dashboard/${nama}`);

            fetch(`/dashboard/content/${nama}`)
                .then(res => res.text())
                .then(html => {
                    mainLoader.style.display = 'none';
                    mainContentArea.innerHTML = html;
                    mainContentArea.style.opacity = '1';
                })
                .catch(err => {
                    console.error(err);
                    loadMainTable();
                });
        }

        function loadMainTable() {
            currentPath = "";
            window.location.href = "/dashboard";
        }

        // --- CRUD LOGIC ---
        function forceCleanup() {
            document.querySelectorAll('.modal-backdrop').forEach(el => el.remove());
            document.body.classList.remove('modal-open');
            document.body.style.paddingRight = '';
        }

        function bukaModalTambah() {
            document.getElementById('formSimpanRekap').action = "{{ route('dashboard.store') }}"; 

            document.getElementById('methodContainer').innerHTML = 
                `<input type="hidden" name="current_path" value="${currentPath}">`;
            document.getElementById('titleModal1').innerText = "Tambah Data Baru";
            resetForm();
            forceCleanup();
            modal1.show();
        }

        function resetForm() {
            document.getElementById('inputNamaData').value = "";
            document.getElementById('tipeData').value = "";
            document.getElementById('inputField1').value = "";
            document.getElementById('inputField2').value = "";
        }

        function filterInput(evt) {
            const tipe = document.getElementById('tipeData').value;
            if (tipe === "Integer (Int)") {
                var charCode = (evt.which) ? evt.which : evt.keyCode;
                if (charCode > 31 && (charCode < 48 || charCode > 57)) return false;
            }
            return true;
        }

        function lanjutKeDetail() {
            const nama = document.getElementById('inputNamaData').value;
            const tipe = document.getElementById('tipeData').value;
            
            if(!nama || !tipe) return alert("Lengkapi Nama dan Tipe Data!");

            document.getElementById('hiddenNama').value = nama;
            document.getElementById('hiddenTipe').value = tipe;

            const wrapper1 = document.getElementById('wrapperInput1');
            const inputField1 = document.getElementById('inputField1');

            if (tipe === "Objek") {
                wrapper1.style.display = "none";
            } else {
                wrapper1.style.display = "block";
                inputField1.placeholder = `Masukkan nilai ${tipe}...`;
            }

            modal1.hide();
            setTimeout(() => { forceCleanup(); modal2.show(); }, 400);
        }

        function kembaliKeModal1() {
            modal2.hide();
            setTimeout(() => { forceCleanup(); modal1.show(); }, 400);
        }

        function prosesSimpanKeDatabase() {
            const tipe = document.getElementById('tipeData').value;
            const val1 = document.getElementById('inputField1').value;
            const val2 = document.getElementById('inputField2').value;

            if(!val2 || (tipe !== "Objek" && !val1)) return alert("Harap isi semua detail!");

            const form = document.getElementById('formSimpanRekap');
            const formData = new FormData(form);

            fetch("{{ route('dashboard.store') }}", {
                method: 'POST',
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
                body: formData
            })
            .then(res => {
                if (res.redirected || res.ok) {
                    modal2.hide();
                    forceCleanup();
                    if (currentPath) {
                        loadObjectDetail(currentPath); // reload konten AJAX
                    } else {
                        window.location.href = "/dashboard";
                    }
                }
            })
            .catch(err => alert("Gagal menyimpan: " + err));
        }

        function persiapanEdit(btn, id) {
            const row = btn.closest('.rekap-card');
            const nama = row.querySelector('.data-link').innerText.trim();
            const tipe = row.querySelector('.col-tipe').innerText.trim();
            const detailText = row.querySelector('.col-detail').innerText.trim();

            document.getElementById('formSimpanRekap').action = "/dashboard/" + id;
            document.getElementById('methodContainer').innerHTML = '<input type="hidden" name="_method" value="PUT">';
            
            document.getElementById('inputNamaData').value = nama;
            document.getElementById('tipeData').value = tipe;

            if (tipe === "Objek") {
                document.getElementById('inputField2').value = detailText.replace('ID: ', '');
            } else {
                // Parsing format "Value (Key)"
                const parts = detailText.split(" (");
                document.getElementById('inputField1').value = parts[0];
                document.getElementById('inputField2').value = parts[1] ? parts[1].replace(')', '') : '';
            }

            forceCleanup();
            modal1.show();
        }
    </script>
</body>
</html>