<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Master Data Kategori - Analytics Pro</title>
    <!-- Phosphor Icons -->
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/input.css') }}">
    <style>
        .modal {
            display: none; 
            position: fixed; 
            z-index: 1000; 
            left: 0; top: 0; width: 100%; height: 100%; 
            background-color: rgba(0,0,0,0.5); 
            align-items: center; justify-content: center;
        }
        .modal.active { display: flex; }
        .modal-content {
            background-color: #fff; 
            padding: 2rem; 
            border-radius: 0.75rem; 
            width: 100%; max-width: 500px;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
        }
        .modal-header {
            display: flex; justify-content: space-between; align-items: center;
            margin-bottom: 1.5rem; border-bottom: 1px solid #e2e8f0; padding-bottom: 1rem;
        }
        .modal-header h2 { margin: 0; font-size: 1.25rem; color: #0f172a; }
        .close-btn { background: none; border: none; font-size: 1.5rem; cursor: pointer; color: #64748b; }
        .close-btn:hover { color: #0f172a; }
        
        .btn-warning { background: #f59e0b; color: #fff; border: 1px solid #d97706; }
        .btn-warning:hover { background: #d97706; }
        .btn-danger { background: #ef4444; color: #fff; border: 1px solid #dc2626; }
        .btn-danger:hover { background: #dc2626; }
        
        .action-group { display: flex; gap: 0.5rem; justify-content: flex-end; }
        .header-actions { display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem; }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="sidebar-header">
            <h2>Analytics Pro</h2>
            <p>MARKETING DASHBOARD</p>
        </div>
        
        <nav class="sidebar-nav">
            <a href="{{ route('dashboard') }}" class="nav-item">
                <i class="ph ph-squares-four"></i> Kembali ke Dashboard
            </a>
            <a href="#" class="nav-item active">
                <i class="ph ph-list-dashes"></i> Kategori Konten
            </a>
        </nav>
    </aside>

    <!-- Main Content -->
    <main class="main-content">
        <!-- Topbar -->
        <header class="topbar">
            <div class="search-bar"></div>
            <div class="topbar-actions">
                <div class="user-profile">
                    <img src="https://ui-avatars.com/api/?name=Admin+Pro&background=random" alt="User">
                </div>
            </div>
        </header>

        <div class="dashboard-container active" style="display:block;">
            <div class="page-header" style="align-items: flex-start; margin-bottom: 2rem; display: flex; flex-wrap: wrap; gap: 1rem;">
                <div style="flex: 1; min-width: 300px;">
                    <h1 style="font-size: 1.75rem; font-weight: 700; color: #0f172a; margin-bottom: 0.5rem; letter-spacing: -0.5px;">Master Data Kategori</h1>
                    <p style="color: #64748b; font-size: 0.95rem; line-height: 1.5;">Kelola daftar kategori konten untuk setiap platform media sosial.</p>
                </div>
                <div style="display: flex; gap: 0.75rem; align-items: flex-start;">
                    <a href="{{ route('dashboard') }}" class="btn" style="background: #ffffff; border: 1px solid #e2e8f0; color: #0f172a; font-weight: 600;"><i class="ph-bold ph-arrow-left" style="color: #64748b;"></i> Kembali ke Dashboard</a>
                </div>
            </div>

            @if(session('success'))
            <div style="background-color: #dcfce7; color: #166534; padding: 1rem; border-radius: 0.5rem; margin-bottom: 1.5rem; font-weight: 500; display: flex; align-items: center; gap: 0.5rem; border-left: 4px solid #16a34a; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
                <i class="ph-fill ph-check-circle" style="font-size: 1.25rem;"></i> {{ session('success') }}
            </div>
            @endif

            @if(session('error'))
            <div style="background-color: #fee2e2; color: #991b1b; padding: 1rem; border-radius: 0.5rem; margin-bottom: 1.5rem; font-weight: 500; display: flex; align-items: center; gap: 0.5rem; border-left: 4px solid #dc2626; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
                <i class="ph-fill ph-warning-circle" style="font-size: 1.25rem;"></i> {{ session('error') }}
            </div>
            @endif
            
            @if($errors->any())
            <div style="background-color: #fee2e2; color: #991b1b; padding: 1rem; border-radius: 0.5rem; margin-bottom: 1.5rem; font-weight: 500; display: flex; align-items: flex-start; gap: 0.5rem; border-left: 4px solid #dc2626; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
                <i class="ph-fill ph-warning-circle" style="font-size: 1.25rem; margin-top: 0.1rem;"></i> 
                <ul style="margin:0; padding-left: 1.5rem;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <!-- Tabel Daftar Kategori (Full Width) -->
            <div class="card" style="box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1); border-radius: 0.75rem; border: none; padding: 1.5rem;">
                <div class="header-actions">
                    <div class="card-title" style="margin: 0; font-size: 1.2rem;">Daftar Kategori Konten</div>
                    <button class="btn btn-primary" onclick="openModal('addModal')" style="display: flex; align-items: center; gap: 0.5rem;">
                        <i class="ph-bold ph-plus"></i> Tambah Kategori
                    </button>
                </div>
                <div style="overflow-x: auto;">
                    <table class="data-table" style="width: 100%; border-collapse: collapse;">
                        <thead>
                            <tr style="border-bottom: 2px solid #e2e8f0;">
                                <th style="width: 50px; padding: 1rem 0.5rem;">No</th>
                                <th style="padding: 1rem 0.5rem;">Nama Kategori</th>
                                <th style="padding: 1rem 0.5rem;">Platform</th>
                                <th style="padding: 1rem 0.5rem;">Tanggal Dibuat</th>
                                <th style="text-align: right; padding: 1rem 0.5rem;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($kategoris as $index => $kategori)
                            <tr style="border-bottom: 1px solid #f1f5f9;">
                                <td style="padding: 1rem 0.5rem; color: #64748b;">{{ $index + 1 }}</td>
                                <td style="font-weight: 600; color: #1e293b; padding: 1rem 0.5rem;">{{ $kategori->nama_kategori }}</td>
                                <td style="padding: 1rem 0.5rem;">
                                    @if($kategori->platform == 'facebook')
                                        <span style="color: #1877f2; font-weight: 600; display:flex; align-items:center; gap:4px;"><i class="ph-fill ph-facebook-logo"></i> Facebook</span>
                                    @elseif($kategori->platform == 'instagram')
                                        <span style="color: #e1306c; font-weight: 600; display:flex; align-items:center; gap:4px;"><i class="ph-fill ph-instagram-logo"></i> Instagram</span>
                                    @elseif($kategori->platform == 'tiktok')
                                        <span style="color: #000000; font-weight: 600; display:flex; align-items:center; gap:4px;"><i class="ph-fill ph-tiktok-logo"></i> TikTok</span>
                                    @elseif($kategori->platform == 'yt-live')
                                        <span style="color: #ff0000; font-weight: 600; display:flex; align-items:center; gap:4px;"><i class="ph-fill ph-youtube-logo"></i> YouTube Live</span>
                                    @elseif($kategori->platform == 'yt-video')
                                        <span style="color: #ff0000; font-weight: 600; display:flex; align-items:center; gap:4px;"><i class="ph-fill ph-youtube-logo"></i> YouTube Video</span>
                                    @elseif($kategori->platform == 'yt-shorts')
                                        <span style="color: #ff0000; font-weight: 600; display:flex; align-items:center; gap:4px;"><i class="ph-fill ph-youtube-logo"></i> YouTube Shorts</span>
                                    @else
                                        {{ ucfirst($kategori->platform) }}
                                    @endif
                                </td>
                                <td style="padding: 1rem 0.5rem; color: #64748b;">{{ $kategori->created_at->format('d M Y') }}</td>
                                <td style="text-align: right; padding: 1rem 0.5rem;">
                                    <div class="action-group">
                                        <button class="btn btn-warning" onclick="editKategori('{{ $kategori->id }}', '{{ $kategori->platform }}', '{{ $kategori->nama_kategori }}')" style="padding: 0.4rem 0.75rem; font-size: 0.85rem; display: flex; align-items: center; gap: 0.25rem; border-radius: 6px;">
                                            <i class="ph-bold ph-pencil-simple"></i> Edit
                                        </button>
                                        <form action="{{ route('kategori.destroy', $kategori->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Hapus Kategori: Apakah Anda yakin ingin menghapus kategori \'{{ $kategori->nama_kategori }}\'?\n\nCatatan: Kategori tidak dapat dihapus jika masih digunakan oleh data laporan.');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger" style="padding: 0.4rem 0.75rem; font-size: 0.85rem; display: flex; align-items: center; gap: 0.25rem; border-radius: 6px;">
                                                <i class="ph-bold ph-trash"></i> Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="5" style="text-align: center; color: #64748b; padding: 3rem;">Belum ada kategori yang ditambahkan. Silakan klik tombol "Tambah Kategori" di atas.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            
            <!-- Modal Tambah Kategori -->
            <div id="addModal" class="modal">
                <div class="modal-content">
                    <div class="modal-header">
                        <h2>Tambah Kategori Baru</h2>
                        <button type="button" class="close-btn" onclick="closeModal('addModal')"><i class="ph-bold ph-x"></i></button>
                    </div>
                    <form action="{{ route('kategori.store') }}" method="POST">
                        @csrf
                        <div class="form-group" style="margin-bottom: 1.5rem;">
                            <label style="font-weight: 600; color: #334155; margin-bottom: 0.5rem; display: block;">Pilih Platform</label>
                            <select name="platform" class="form-control" required style="width: 100%; padding: 0.75rem; border-radius: 0.5rem; border: 1px solid #cbd5e1;">
                                <option value="">-- Pilih Platform --</option>
                                <option value="facebook">Facebook</option>
                                <option value="instagram">Instagram</option>
                                <option value="tiktok">TikTok</option>
                                <option value="yt-live">YouTube Live</option>
                                <option value="yt-video">YouTube Video</option>
                                <option value="yt-shorts">YouTube Shorts</option>
                            </select>
                        </div>
                        <div class="form-group" style="margin-bottom: 1.5rem;">
                            <label style="font-weight: 600; color: #334155; margin-bottom: 0.5rem; display: block;">Nama Kategori</label>
                            <input type="text" name="nama_kategori" class="form-control" placeholder="Contoh: Edukasi, Promosi, dll" required style="width: 100%; padding: 0.75rem; border-radius: 0.5rem; border: 1px solid #cbd5e1;">
                        </div>
                        <div style="display: flex; gap: 1rem; margin-top: 2rem;">
                            <button type="button" class="btn" style="flex: 1; justify-content: center; background: #f1f5f9; color: #475569; font-weight: 600;" onclick="closeModal('addModal')">Batal</button>
                            <button type="submit" class="btn btn-primary" style="flex: 1; justify-content: center; display: flex; align-items: center; gap: 0.5rem;"><i class="ph-bold ph-floppy-disk"></i> Simpan Kategori</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Modal Edit Kategori -->
            <div id="editModal" class="modal">
                <div class="modal-content">
                    <div class="modal-header">
                        <h2>Edit Kategori</h2>
                        <button type="button" class="close-btn" onclick="closeModal('editModal')"><i class="ph-bold ph-x"></i></button>
                    </div>
                    <form id="editForm" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="form-group" style="margin-bottom: 1.5rem;">
                            <label style="font-weight: 600; color: #334155; margin-bottom: 0.5rem; display: block;">Platform</label>
                            <select name="platform" id="editPlatform" class="form-control" required style="width: 100%; padding: 0.75rem; border-radius: 0.5rem; border: 1px solid #cbd5e1;">
                                <option value="">-- Pilih Platform --</option>
                                <option value="facebook">Facebook</option>
                                <option value="instagram">Instagram</option>
                                <option value="tiktok">TikTok</option>
                                <option value="yt-live">YouTube Live</option>
                                <option value="yt-video">YouTube Video</option>
                                <option value="yt-shorts">YouTube Shorts</option>
                            </select>
                        </div>
                        <div class="form-group" style="margin-bottom: 1.5rem;">
                            <label style="font-weight: 600; color: #334155; margin-bottom: 0.5rem; display: block;">Nama Kategori</label>
                            <input type="text" name="nama_kategori" id="editNama" class="form-control" required style="width: 100%; padding: 0.75rem; border-radius: 0.5rem; border: 1px solid #cbd5e1;">
                        </div>
                        <div style="display: flex; gap: 1rem; margin-top: 2rem;">
                            <button type="button" class="btn" style="flex: 1; justify-content: center; background: #f1f5f9; color: #475569; font-weight: 600;" onclick="closeModal('editModal')">Batal</button>
                            <button type="submit" class="btn btn-warning" style="flex: 1; justify-content: center; display: flex; align-items: center; gap: 0.5rem; border-color: transparent;"><i class="ph-bold ph-pencil-simple"></i> Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>

            <script>
                function openModal(id) {
                    document.getElementById(id).classList.add('active');
                }
                function closeModal(id) {
                    document.getElementById(id).classList.remove('active');
                }
                function editKategori(id, platform, nama) {
                    var form = document.getElementById('editForm');
                    form.action = '/master/kategori/' + id;
                    document.getElementById('editPlatform').value = platform;
                    document.getElementById('editNama').value = nama;
                    openModal('editModal');
                }

                // Close modal if clicking outside
                window.onclick = function(event) {
                    if (event.target.classList.contains('modal')) {
                        event.target.classList.remove('active');
                    }
                }
            </script>

        </div>
    </main>
</body>
</html>
