<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesona Jawa Barat - Rekomendasi Wisata & Antrean</title>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- FontAwesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>

    <!-- Floating Glowing Background Blobs -->
    <div class="glowing-blob blob-1"></div>
    <div class="glowing-blob blob-2"></div>
    <div class="glowing-blob blob-3"></div>

    <div class="container">
        
        <!-- Navigation Bar -->
        <nav class="navbar">
            <div class="nav-brand" style="display: flex; align-items: center; gap: 10px;">
                <svg class="theme-logo" viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg" style="width: 32px; height: 32px; filter: drop-shadow(0 0 5px rgba(0, 242, 254, 0.4));">
                    <circle cx="50" cy="40" r="18" fill="url(#logo-grad-2)" opacity="0.8" />
                    <polygon points="15,80 48,32 80,80" fill="url(#logo-grad-1)" opacity="0.9" />
                    <polygon points="40,80 65,48 90,80" fill="url(#logo-grad-2)" opacity="0.6" />
                    <path d="M10,80 Q30,75 50,80 T90,80" fill="none" stroke="#00f2fe" stroke-width="4" stroke-linecap="round" />
                </svg>
                <span>PESONA JABAR</span>
            </div>
            <div class="user-profile">
                <div class="user-badge">
                    <i class="fa-solid fa-user-circle"></i> Login: <strong>{{ Auth::user()->name }}</strong> 
                    <span class="role {{ Auth::user()->role }}">{{ Auth::user()->role }}</span>
                </div>
                <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
                    @csrf
                    <button type="submit" class="btn-logout">
                        <i class="fa-solid fa-power-off"></i> Keluar
                    </button>
                </form>
            </div>
        </nav>

        <!-- Header Section -->
        <header>
            <div style="display: flex; justify-content: center; margin-bottom: 15px;">
                <svg class="theme-logo animated-logo" viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg" style="width: 80px; height: 80px;">
                    <defs>
                        <linearGradient id="logo-grad-1" x1="0%" y1="0%" x2="100%" y2="100%">
                            <stop offset="0%" stop-color="#00f2fe" />
                            <stop offset="100%" stop-color="#4facfe" />
                        </linearGradient>
                        <linearGradient id="logo-grad-2" x1="0%" y1="0%" x2="100%" y2="100%">
                            <stop offset="0%" stop-color="#f857a6" />
                            <stop offset="100%" stop-color="#ff5858" />
                        </linearGradient>
                    </defs>
                    <!-- Sun -->
                    <circle cx="50" cy="40" r="18" fill="url(#logo-grad-2)" opacity="0.8" />
                    <!-- Mountains -->
                    <polygon points="15,80 48,32 80,80" fill="url(#logo-grad-1)" opacity="0.9" />
                    <polygon points="40,80 65,48 90,80" fill="url(#logo-grad-2)" opacity="0.6" />
                    <!-- Wave / River -->
                    <path d="M10,80 Q30,75 50,80 T90,80" fill="none" stroke="#00f2fe" stroke-width="4" stroke-linecap="round" />
                </svg>
            </div>
            <h1 class="logo-title">PESONA JAWA BARAT</h1>
            <p class="subtitle">Aplikasi Rekomendasi Destinasi Berbasis Antrean (Queue) & Pencarian (Searching)</p>
            <span class="badge-sda">
                <i class="fa-solid fa-code-branch"></i> Tugas SDA: Linear Search, Bubble Sort, & FIFO Queue (SQLite)
            </span>
        </header>

        <!-- Status Alert & Notifikasi -->
        @if(session('success'))
            <div class="alert alert-success" id="success-alert">
                <span><i class="fa-solid fa-circle-check"></i> {{ session('success') }}</span>
                <button onclick="document.getElementById('success-alert').style.display='none'" style="background:none; border:none; color:inherit; cursor:pointer;"><i class="fa-solid fa-xmark"></i></button>
            </div>
        @endif

        @if(session('warning'))
            <div class="alert alert-warning" id="warning-alert">
                <span><i class="fa-solid fa-circle-exclamation"></i> {{ session('warning') }}</span>
                <button onclick="document.getElementById('warning-alert').style.display='none'" style="background:none; border:none; color:inherit; cursor:pointer;"><i class="fa-solid fa-xmark"></i></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-error" id="error-alert">
                <span><i class="fa-solid fa-circle-exclamation"></i> {{ session('error') }}</span>
                <button onclick="document.getElementById('error-alert').style.display='none'" style="background:none; border:none; color:inherit; cursor:pointer;"><i class="fa-solid fa-xmark"></i></button>
            </div>
        @endif

        <!-- Panel Transaksi E-Tiket Admin (Setelah ACC Dequeue) -->
        @if(session('processedItem'))
            @php $ticket = session('processedItem'); @endphp
            <div class="ticket-panel">
                <div class="ticket-header">
                    <span class="ticket-badge"><i class="fa-solid fa-qrcode"></i> ANTRIAN DI-ACC (TIKET TERBIT)</span>
                    <h3 style="margin-top: 10px; font-weight: 800; letter-spacing: 0.5px; color: var(--text-primary);">STRUK TIKET PARIWISATA</h3>
                </div>
                <div class="ticket-body">
                    <div class="ticket-info">
                        <span style="font-size: 0.75rem; color: var(--success-color); font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px;">Destinasi Kunjungan:</span>
                        <h2 class="ticket-destination-name">{{ $ticket['name'] }}</h2>
                        <p style="font-size: 0.95rem; color: var(--text-secondary); margin-bottom: 5px;">
                            <i class="fa-solid fa-location-dot" style="color: var(--primary-color);"></i> {{ $ticket['city'] }} &nbsp;|&nbsp; 
                            <i class="fa-solid fa-bookmark" style="color: var(--accent-color);"></i> {{ $ticket['category'] }} &nbsp;|&nbsp;
                            <i class="fa-solid fa-star" style="color: var(--star-color);"></i> {{ $ticket['rating'] }}
                        </p>
                        <p style="font-size: 0.82rem; color: var(--text-secondary); margin-top: 5px;">
                            👤 Pemesan: <strong style="color: var(--text-primary);">{{ $ticket['ordered_by'] }}</strong> &nbsp;|&nbsp;
                            📅 Waktu ACC: <strong>{{ $ticket['transaction_time'] }}</strong>
                        </p>
                    </div>
                    
                    <!-- CSS Barcode Simulation -->
                    <div class="ticket-barcode-wrapper">
                        <div class="barcode-lines"></div>
                        <span style="font-size: 0.65rem; color: var(--text-secondary); font-family: monospace; letter-spacing: 2px;">JBR-ACC-{{ $ticket['queue_id'] }}</span>
                    </div>

                    <div style="text-align: right; min-width: 160px;">
                        <span style="font-size: 0.75rem; color: var(--text-secondary); display: block;">Total Biaya Masuk:</span>
                        <h3 style="color: var(--success-color); font-size: 1.8rem; font-weight: 900; letter-spacing: -0.5px;">
                            Rp {{ number_format($ticket['price'], 0, ',', '.') }}
                        </h3>
                        <span style="font-size: 0.7rem; color: var(--text-secondary); display: block; margin-top: 5px;"><i class="fa-solid fa-print"></i> Status: APPROVED & AKTIF</span>
                    </div>
                </div>
            </div>
        @elseif($latestApproved)
            <!-- E-Tiket Aktif User (Tampil di dashboard user setelah di-ACC) -->
            <div class="ticket-panel" style="border-color: var(--primary-color); background: linear-gradient(135deg, rgba(0, 242, 254, 0.06) 0%, rgba(79, 172, 254, 0.03) 100%);">
                <div class="ticket-header">
                    <span class="ticket-badge" style="background: var(--primary-gradient); color: #03060f;"><i class="fa-solid fa-qrcode"></i> TIKET KUNJUNGAN AKTIF ANDA</span>
                    <h3 style="margin-top: 10px; font-weight: 800; letter-spacing: 0.5px; color: var(--text-primary);">STRUK TIKET PARIWISATA</h3>
                </div>
                <div class="ticket-body">
                    <div class="ticket-info">
                        <span style="font-size: 0.75rem; color: var(--primary-color); font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px;">Destinasi Kunjungan:</span>
                        <h2 class="ticket-destination-name" style="background: var(--primary-gradient); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">{{ $latestApproved->destination->name }}</h2>
                        <p style="font-size: 0.95rem; color: var(--text-secondary); margin-bottom: 5px;">
                            <i class="fa-solid fa-location-dot" style="color: var(--primary-color);"></i> {{ $latestApproved->destination->city }} &nbsp;|&nbsp; 
                            <i class="fa-solid fa-bookmark" style="color: var(--accent-color);"></i> {{ $latestApproved->destination->category }} &nbsp;|&nbsp;
                            <i class="fa-solid fa-star" style="color: var(--star-color);"></i> {{ $latestApproved->destination->rating }}
                        </p>
                        <p style="font-size: 0.82rem; color: var(--text-secondary); margin-top: 5px;">
                            👤 Pemesan: <strong style="color: var(--text-primary);">{{ $latestApproved->user_name }}</strong> &nbsp;|&nbsp;
                            📅 Waktu ACC: <strong>{{ $latestApproved->updated_at->format('d-m-Y H:i:s') }}</strong>
                        </p>
                    </div>
                    
                    <!-- CSS Barcode Simulation -->
                    <div class="ticket-barcode-wrapper">
                        <div class="barcode-lines"></div>
                        <span style="font-size: 0.65rem; color: var(--text-secondary); font-family: monospace; letter-spacing: 2px;">JBR-ACC-{{ $latestApproved->id }}</span>
                    </div>

                    <div style="text-align: right; min-width: 160px;">
                        <span style="font-size: 0.75rem; color: var(--text-secondary); display: block;">Total Biaya Masuk:</span>
                        <h3 style="color: var(--primary-color); font-size: 1.8rem; font-weight: 900; letter-spacing: -0.5px;">
                            Rp {{ number_format($latestApproved->destination->price, 0, ',', '.') }}
                        </h3>
                        <span style="font-size: 0.7rem; color: var(--text-secondary); display: block; margin-top: 5px;"><i class="fa-solid fa-print"></i> Status: APPROVED & AKTIF</span>
                    </div>
                </div>
            </div>
        @endif

        <!-- Bagian 1: Visualisasi Queue & Kontrol Transaksi -->
        <div class="panel queue-panel">
            <h2 class="panel-title">
                <i class="fa-solid fa-dharmachakra" style="color: var(--accent-color);"></i>
                Visualisasi Antrean Transaksi Karcis (Queue)
            </h2>

            <div class="queue-controls">
                @if(Auth::user()->role === 'admin')
                    <!-- Kontrol ACC / Reject untuk Admin (FIFO) -->
                    <form action="{{ route('tourism.accept') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn-dequeue" {{ $queueSize == 0 ? 'disabled' : '' }}>
                            <i class="fa-solid fa-check-circle"></i> Setujui (ACC)
                        </button>
                    </form>

                    <form action="{{ route('tourism.reject') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn-clear" {{ $queueSize == 0 ? 'disabled' : '' }} style="background: rgba(244, 63, 94, 0.08); border-color: rgba(244, 63, 94, 0.25); color: var(--danger-color);">
                            <i class="fa-solid fa-times-circle"></i> Tolak (Reject)
                        </button>
                    </form>

                    <form action="{{ route('tourism.clear') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn-clear" {{ $queueSize == 0 ? 'disabled' : '' }} style="background: rgba(255,255,255,0.02); border-color: var(--card-border); color: var(--text-secondary);">
                            <i class="fa-solid fa-trash-can"></i> Kosongkan
                        </button>
                    </form>
                @else
                    <!-- Tampilan Terkunci untuk User Biasa -->
                    <div style="background: rgba(255, 255, 255, 0.03); border: 1px solid var(--card-border); padding: 12px 20px; border-radius: 12px; font-size: 0.9rem; color: var(--text-secondary); display: flex; align-items: center; gap: 8px;">
                        <i class="fa-solid fa-lock" style="color: var(--accent-color);"></i>
                        Pemesanan Anda masuk ke antrean FIFO. Tunggu **Admin** menyetujui (ACC) pemesanan Anda.
                    </div>
                @endif

                <div class="queue-stats">
                    <span>Ukuran Antrean: <strong style="color: var(--accent-color);">{{ $queueSize }}</strong></span>
                    @if($frontItem)
                        <span>Berikutnya (Peek): <strong style="color: var(--primary-color);">{{ $frontItem['name'] }} ({{ $frontItem['ordered_by'] }})</strong></span>
                    @endif
                </div>
            </div>

            <!-- Visualizer Track -->
            <div class="queue-container-wrapper">
                @if($queueSize > 0)
                    <div class="queue-track">
                        @foreach($queueItems as $index => $item)
                            <div class="queue-node">
                                <div class="queue-node-index">Antrean #{{ $index + 1 }}</div>
                                <h4 class="queue-node-title">{{ $item['name'] }}</h4>
                                <p class="queue-node-city">{{ $item['city'] }}</p>
                                <p style="font-size: 0.65rem; color: var(--primary-color); font-weight: 600; margin-bottom: 8px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                    👤 {{ $item['user_name'] }}
                                </p>
                                
                                @if($index == 0)
                                    <span class="queue-pointer head">HEAD (FRONT)</span>
                                @elseif($index == $queueSize - 1)
                                    <span class="queue-pointer tail">TAIL (REAR)</span>
                                @else
                                    <span class="queue-pointer middle">IN QUEUE</span>
                                @endif
                            </div>

                            @if($index < $queueSize - 1)
                                <div class="queue-arrow">
                                    <i class="fa-solid fa-circle-arrow-right"></i>
                                </div>
                            @endif
                        @endforeach
                    </div>
                @else
                    <div class="queue-empty-state">
                        <i class="fa-solid fa-ticket-simple" style="font-size: 2rem; margin-bottom: 12px; display: block; color: var(--text-secondary); opacity: 0.5;"></i>
                        Antrean saat ini kosong. @if(Auth::user()->role === 'user') Silakan pilih destinasi di bawah dan lakukan pemesanan! @else Menunggu kiriman pesanan tiket dari pengunjung. @endif
                    </div>
                @endif
            </div>
        </div>

        <!-- Bagian 1.5: Riwayat Tiket & Pemesanan Saya (Hanya untuk User Biasa) -->
        @if(Auth::user()->role === 'user')
            <div class="panel">
                <h2 class="panel-title">
                    <i class="fa-solid fa-ticket" style="color: var(--primary-color);"></i>
                    Tiket & Pemesanan Saya
                </h2>
                <div class="table-bookings-wrapper">
                    @if(count($myBookings) > 0)
                        <table class="table-bookings">
                            <thead>
                                <tr>
                                    <th>Tanggal Pesan</th>
                                    <th>Destinasi Wisata</th>
                                    <th>Kota</th>
                                    <th>Harga Tiket</th>
                                    <th>Status Pemesanan</th>
                                    <th>Aksi Cetak</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($myBookings as $booking)
                                    <tr>
                                        <td>{{ $booking->created_at->format('d-m-Y H:i') }}</td>
                                        <td><strong>{{ $booking->destination ? $booking->destination->name : 'Wisata Dihapus' }}</strong></td>
                                        <td>{{ $booking->destination ? $booking->destination->city : '-' }}</td>
                                        <td>Rp {{ number_format($booking->destination ? $booking->destination->price : 0, 0, ',', '.') }}</td>
                                        <td>
                                            <span class="badge-status {{ $booking->status }}">{{ $booking->status }}</span>
                                        </td>
                                        <td>
                                            @if($booking->status === 'approved' && $booking->destination)
                                                <button class="btn-view-ticket" onclick="showETicket(
                                                    '{{ $booking->id }}',
                                                    '{{ addslashes($booking->destination->name) }}',
                                                    '{{ $booking->destination->city }}',
                                                    '{{ $booking->destination->category }}',
                                                    '{{ $booking->destination->rating }}',
                                                    '{{ $booking->destination->price }}',
                                                    '{{ $booking->user_name }}',
                                                    '{{ $booking->updated_at->format('d-m-Y H:i:s') }}'
                                                )">
                                                    <i class="fa-solid fa-qrcode"></i> Lihat E-Tiket
                                                </button>
                                            @elseif($booking->status === 'rejected')
                                                <span style="color: var(--danger-color); font-size: 0.85rem;"><i class="fa-solid fa-ban"></i> Pemesanan Ditolak</span>
                                            @else
                                                <span style="color: var(--star-color); font-size: 0.85rem;"><i class="fa-solid fa-spinner fa-spin"></i> Menunggu ACC</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <div style="text-align: center; padding: 40px; color: var(--text-secondary);">
                            <i class="fa-solid fa-receipt" style="font-size: 1.8rem; margin-bottom: 8px; display: block; opacity: 0.4;"></i>
                            Belum ada riwayat pemesanan tiket. Destinasi yang Anda pesan akan muncul di sini.
                        </div>
                    @endif
                </div>
            </div>
        @endif

        <!-- Bagian 1.7: Daftar Tiket yang Sudah Di-ACC (Approved) secara Global -->
        <div class="panel">
            <h2 class="panel-title">
                <i class="fa-solid fa-circle-check" style="color: var(--success-color);"></i>
                Daftar Tiket yang Sudah Di-ACC (Approved)
            </h2>
            <div class="table-bookings-wrapper">
                @if(count($approvedBookings) > 0)
                    <table class="table-bookings">
                        <thead>
                            <tr>
                                <th>Nama Tempat Wisata</th>
                                <th>Nama Pemesan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($approvedBookings as $approved)
                                <tr>
                                    <td><strong>{{ $approved->destination ? $approved->destination->name : 'Wisata Dihapus' }}</strong></td>
                                    <td>👤 {{ $approved->user_name }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <div style="text-align: center; padding: 30px; color: var(--text-secondary);">
                        <i class="fa-solid fa-hourglass-start" style="font-size: 1.8rem; margin-bottom: 8px; display: block; opacity: 0.4;"></i>
                        Belum ada transaksi tiket yang disetujui (ACC) oleh Admin.
                    </div>
                @endif
            </div>
        </div>

        <!-- Panel Kelola Admin CRUD (Hanya Terlihat Oleh Admin) -->
        @if(Auth::user()->role === 'admin')
            <div class="panel" style="border-color: rgba(248, 87, 166, 0.15); background: rgba(13, 18, 36, 0.6);">
                <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px;">
                    <h2 class="panel-title" style="margin-bottom: 0;">
                        <i class="fa-solid fa-folder-plus" style="color: var(--accent-color);"></i>
                        Manajemen Database Destinasi Wisata
                    </h2>
                    <button class="btn-add-wisata" onclick="openAddModal()">
                        <i class="fa-solid fa-plus-circle"></i> Tambah Wisata Baru
                    </button>
                </div>
                <p style="font-size: 0.85rem; color: var(--text-secondary); margin-top: 10px;">
                    Sebagai **Admin**, Anda memiliki hak penuh untuk menambah, memperbarui, dan menghapus destinasi pariwisata Jawa Barat dalam database SQLite.
                </p>
            </div>
        @endif

        <!-- Bagian 2: Fitur Searching (Pencarian) & Sorting (Pengurutan) -->
        <div class="panel">
            <h2 class="panel-title">
                <i class="fa-solid fa-sliders" style="color: var(--primary-color);"></i>
                Pencarian & Pengurutan Destinasi Wisata
            </h2>

            <form action="{{ route('tourism.index') }}" method="GET" class="search-form">
                <!-- Searching Fields -->
                <div class="search-input-group">
                    <input type="text" name="search" class="search-input" placeholder="Cari nama tempat, kota, atau deskripsi..." value="{{ $searchQuery }}">
                </div>
                
                <select name="category" class="category-select">
                    <option value="">Semua Kategori</option>
                    <option value="Nature" {{ $selectedCategory == 'Nature' ? 'selected' : '' }}>Nature (Alam)</option>
                    <option value="Adventure" {{ $selectedCategory == 'Adventure' ? 'selected' : '' }}>Adventure (Petualangan)</option>
                    <option value="Culture" {{ $selectedCategory == 'Culture' ? 'selected' : '' }}>Culture (Budaya)</option>
                    <option value="Culinary" {{ $selectedCategory == 'Culinary' ? 'selected' : '' }}>Culinary (Kuliner)</option>
                </select>

                <!-- Sorting Fields -->
                <select name="sort_by" class="sort-select">
                    <option value="">Tanpa Urutan (Default ID)</option>
                    <option value="price" {{ $sortBy == 'price' ? 'selected' : '' }}>Urutkan: Harga</option>
                    <option value="rating" {{ $sortBy == 'rating' ? 'selected' : '' }}>Urutkan: Rating</option>
                </select>

                <select name="sort_dir" class="sort-select" style="min-width: 100px;">
                    <option value="asc" {{ $sortDir == 'asc' ? 'selected' : '' }}>Menaik (ASC)</option>
                    <option value="desc" {{ $sortDir == 'desc' ? 'selected' : '' }}>Menurun (DESC)</option>
                </select>

                <button type="submit" class="btn-search">
                    <i class="fa-solid fa-filter"></i> Proses Data
                </button>

                @if($searchQuery || $selectedCategory || $sortBy)
                    <a href="{{ route('tourism.index') }}" style="display: flex; align-items: center; justify-content: center; text-decoration: none; background: rgba(255,255,255,0.03); border: 1px solid var(--card-border); color: var(--text-primary); padding: 15px 20px; border-radius: 14px; font-weight: 600; transition: all 0.3s;" onmouseover="this.style.background='rgba(255,255,255,0.08)'" onmouseout="this.style.background='rgba(255,255,255,0.03)'">
                        Reset
                    </a>
                @endif
            </form>

            <!-- Search HUD Stats (Konteks SDA) -->
            <div class="search-metrics">
                <div class="metric-item">
                    <span class="pulse-dot"></span> &nbsp;Searching: <strong>Linear Search Active</strong>
                </div>
                <div style="color: var(--card-border); font-size: 1.2rem;">|</div>
                <div class="metric-item">
                    <i class="fa-solid fa-database"></i> DB Size: <strong>{{ $totalData }} Wisata</strong>
                </div>
                <div style="color: var(--card-border); font-size: 1.2rem;">|</div>
                <div class="metric-item">
                    <i class="fa-solid fa-arrows-left-right"></i> Comparisons: <strong>{{ $searchComparisons }} Elemen</strong>
                </div>
                <div style="color: var(--card-border); font-size: 1.2rem;">|</div>
                <div class="metric-item">
                    <i class="fa-solid fa-stopwatch"></i> Search Time: <strong>{{ $searchTime }} ms</strong>
                </div>
            </div>

            <!-- Sorting HUD Stats (Konteks SDA) -->
            @if($isSorted)
                <div class="sort-metrics">
                    <div class="metric-item">
                        <i class="fa-solid fa-sort-amount-down" style="color: var(--accent-color);"></i> Sorting: <strong>Bubble Sort Active</strong>
                    </div>
                    <div style="color: rgba(255, 255, 255, 0.05); font-size: 1.2rem;">|</div>
                    <div class="metric-item">
                        <i class="fa-solid fa-arrows-rotate"></i> Comparisons: <strong>{{ $sortComparisons }} Iterasi</strong>
                    </div>
                    <div style="color: rgba(255, 255, 255, 0.05); font-size: 1.2rem;">|</div>
                    <div class="metric-item">
                        <i class="fa-solid fa-shuffle"></i> Swaps (Pertukaran): <strong>{{ $sortSwaps }} Kali</strong>
                    </div>
                    <div style="color: rgba(255, 255, 255, 0.05); font-size: 1.2rem;">|</div>
                    <div class="metric-item">
                        <i class="fa-solid fa-gauge-simple-high"></i> Sort Time: <strong>{{ $sortTime }} ms</strong>
                    </div>
                </div>
            @endif
        </div>

        <!-- Bagian 3: Grid Destinasi Rekomendasi -->
        <h2 style="font-size: 1.6rem; font-weight: 800; margin-bottom: 20px; display: flex; align-items: center; gap: 10px; letter-spacing: -0.3px;">
            <i class="fa-solid fa-route" style="color: var(--primary-color);"></i>
            Hasil Rekomendasi Wisata
        </h2>

        @if(count($destinations) > 0)
            <div class="destinations-grid">
                @foreach($destinations as $dest)
                    <div class="destination-card">
                        <div class="card-img-wrapper">
                            <img src="{{ $dest['image'] }}" alt="{{ $dest['name'] }}" class="card-img">
                            <span class="card-category">{{ $dest['category'] }}</span>
                        </div>
                        <div class="card-content">
                            <h3 class="card-title">{{ $dest['name'] }}</h3>
                            <div class="card-location">
                                <i class="fa-solid fa-location-dot" style="color: var(--secondary-color);"></i> {{ $dest['city'] }}
                            </div>
                            <p class="card-description">{{ $dest['description'] }}</p>
                            
                            <div class="card-footer">
                                <div class="card-price">
                                    <span style="font-size: 0.75rem; color: var(--text-secondary); display: block; font-weight: 400;">Harga Tiket:</span>
                                    Rp {{ number_format($dest['price'], 0, ',', '.') }}
                                </div>
                                <div class="card-rating">
                                    <i class="fa-solid fa-star"></i> {{ $dest['rating'] }}
                                </div>
                            </div>

                            @if(Auth::user()->role === 'user')
                                <!-- Form Enqueue untuk User -->
                                <form action="{{ route('tourism.enqueue') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="id" value="{{ $dest['id'] }}">
                                    <button type="submit" class="btn-enqueue">
                                        <i class="fa-solid fa-circle-plus"></i> Pesan Tiket (Enqueue)
                                    </button>
                                </form>
                            @elseif(Auth::user()->role === 'admin')
                                <!-- Aksi CRUD untuk Admin -->
                                <div class="card-admin-actions">
                                    <button class="btn-edit-wisata" onclick="openEditModal(
                                        '{{ $dest['id'] }}',
                                        '{{ addslashes($dest['name']) }}',
                                        '{{ addslashes($dest['city']) }}',
                                        '{{ $dest['category'] }}',
                                        '{{ $dest['rating'] }}',
                                        '{{ $dest['price'] }}',
                                        '{{ $dest['image'] }}',
                                        '{{ addslashes($dest['description']) }}'
                                    )">
                                        <i class="fa-solid fa-edit"></i> Edit
                                    </button>
                                    
                                    <form action="{{ route('destinations.destroy', $dest['id']) }}" method="POST" style="margin: 0;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus destinasi {{ addslashes($dest['name']) }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-delete-wisata">
                                            <i class="fa-solid fa-trash"></i> Hapus
                                        </button>
                                    </form>
                                </div>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="panel" style="text-align: center; padding: 60px; color: var(--text-secondary);">
                <i class="fa-solid fa-magnifying-glass-minus" style="font-size: 3rem; margin-bottom: 15px; color: var(--text-secondary); opacity: 0.5;"></i>
                <h3>Destinasi Wisata Tidak Ditemukan</h3>
                <p style="margin-top: 10px;">Coba gunakan kata kunci pencarian lain atau pilih kategori yang berbeda.</p>
            </div>
        @endif

    </div>

    <!-- MODAL TIKET USER (DAPAT DIBUKA OLEH USER UNTUK TIKET APPROVED) -->
    <div class="modal-overlay" id="ticketModal">
        <div class="modal-container" style="max-width: 600px; border: 1px dashed rgba(0, 255, 135, 0.4); padding: 0; background: #070b18;">
            <div class="ticket-panel" style="margin-bottom: 0; border: none;">
                <div class="ticket-header" style="position: relative;">
                    <button class="btn-close-modal" onclick="closeTicketModal()" style="position: absolute; right: 20px; top: 0px;">&times;</button>
                    <span class="ticket-badge"><i class="fa-solid fa-qrcode"></i> E-TIKET AKTIF DISETUJUI</span>
                    <h3 style="margin-top: 10px; font-weight: 800; letter-spacing: 0.5px; color: var(--text-primary);">STRUK TIKET PARIWISATA</h3>
                </div>
                <div class="ticket-body" style="padding: 15px 0;">
                    <div class="ticket-info">
                        <span style="font-size: 0.75rem; color: var(--success-color); font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px;">Destinasi Wisata:</span>
                        <h2 class="ticket-destination-name" id="t_name" style="margin: 3px 0; font-size: 1.5rem; background: var(--success-gradient); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">-</h2>
                        <p style="font-size: 0.9rem; color: var(--text-secondary); margin-bottom: 5px;">
                            <i class="fa-solid fa-location-dot" style="color: var(--primary-color);"></i> <span id="t_city">-</span> &nbsp;|&nbsp; 
                            <i class="fa-solid fa-bookmark" style="color: var(--accent-color);"></i> <span id="t_category">-</span> &nbsp;|&nbsp;
                            <i class="fa-solid fa-star" style="color: var(--star-color);"></i> <span id="t_rating">-</span>
                        </p>
                        <p style="font-size: 0.8rem; color: var(--text-secondary); margin-top: 5px;">
                            👤 Pemesan: <strong style="color: var(--text-primary);" id="t_ordered_by">-</strong> &nbsp;|&nbsp;
                            📅 Waktu ACC: <strong id="t_time">-</strong>
                        </p>
                    </div>
                    
                    <div class="ticket-barcode-wrapper" style="margin: 15px 0; align-self: center;">
                        <div class="barcode-lines"></div>
                        <span style="font-size: 0.65rem; color: var(--text-secondary); font-family: monospace; letter-spacing: 2px;" id="t_code">-</span>
                    </div>

                    <div style="text-align: right; min-width: 160px;">
                        <span style="font-size: 0.75rem; color: var(--text-secondary); display: block;">Biaya Masuk:</span>
                        <h3 style="color: var(--success-color); font-size: 1.6rem; font-weight: 900; letter-spacing: -0.5px;" id="t_price">
                            Rp 0
                        </h3>
                        <span style="font-size: 0.7rem; color: var(--text-secondary); display: block; margin-top: 5px;"><i class="fa-solid fa-print"></i> Status: Lunas & Valid</span>
                    </div>
                </div>
                <div style="margin-top: 15px; text-align: center; font-size: 0.75rem; color: var(--text-secondary); border-top: 1px dashed rgba(255, 255, 255, 0.08); padding-top: 10px;">
                    <i class="fa-solid fa-info-circle"></i> Tunjukkan e-tiket ini kepada petugas di loket masuk objek wisata.
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL CRUD: TAMBAH WISATA (ADMIN ONLY) -->
    @if(Auth::user()->role === 'admin')
        <div class="modal-overlay" id="addModal">
            <div class="modal-container">
                <div class="modal-header">
                    <h3 class="modal-title"><i class="fa-solid fa-circle-plus" style="color: var(--primary-color);"></i> Tambah Wisata Baru</h3>
                    <button class="btn-close-modal" onclick="closeAddModal()">&times;</button>
                </div>
                <form action="{{ route('destinations.store') }}" method="POST">
                    @csrf
                    <div class="modal-form-group">
                        <label>Nama Wisata</label>
                        <input type="text" name="name" required placeholder="Contoh: Kawah Putih">
                    </div>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                        <div class="modal-form-group">
                            <label>Kota / Kabupaten</label>
                            <input type="text" name="city" required placeholder="Contoh: Bandung">
                        </div>
                        <div class="modal-form-group">
                            <label>Kategori</label>
                            <select name="category" required>
                                <option value="Nature">Nature (Alam)</option>
                                <option value="Adventure">Adventure (Petualangan)</option>
                                <option value="Culture">Culture (Budaya)</option>
                                <option value="Culinary">Culinary (Kuliner)</option>
                            </select>
                        </div>
                    </div>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                        <div class="modal-form-group">
                            <label>Rating Awal (0 - 5)</label>
                            <input type="number" name="rating" required step="0.1" min="0" max="5" placeholder="Contoh: 4.5">
                        </div>
                        <div class="modal-form-group">
                            <label>Harga Tiket (Rupiah)</label>
                            <input type="number" name="price" required min="0" placeholder="Contoh: 25000">
                        </div>
                    </div>
                    <div class="modal-form-group">
                        <label>URL Gambar Unsplash (Opsional)</label>
                        <input type="url" name="image" placeholder="https://images.unsplash.com/...">
                    </div>
                    <div class="modal-form-group">
                        <label>Deskripsi Wisata</label>
                        <textarea name="description" rows="3" required placeholder="Tuliskan deskripsi singkat wisata tersebut..."></textarea>
                    </div>
                    <button type="submit" class="btn-submit-crud">Simpan Data Wisata</button>
                </form>
            </div>
        </div>

        <!-- MODAL CRUD: EDIT WISATA (ADMIN ONLY) -->
        <div class="modal-overlay" id="editModal">
            <div class="modal-container" style="border-color: rgba(251, 191, 36, 0.3);">
                <div class="modal-header">
                    <h3 class="modal-title"><i class="fa-solid fa-pen-to-square" style="color: var(--star-color);"></i> Edit Destinasi Wisata</h3>
                    <button class="btn-close-modal" onclick="closeEditModal()">&times;</button>
                </div>
                <form id="editForm" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-form-group">
                        <label>Nama Wisata</label>
                        <input type="text" name="name" id="edit_name" required>
                    </div>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                        <div class="modal-form-group">
                            <label>Kota / Kabupaten</label>
                            <input type="text" name="city" id="edit_city" required>
                        </div>
                        <div class="modal-form-group">
                            <label>Kategori</label>
                            <select name="category" id="edit_category" required>
                                <option value="Nature">Nature (Alam)</option>
                                <option value="Adventure">Adventure (Petualangan)</option>
                                <option value="Culture">Culture (Budaya)</option>
                                <option value="Culinary">Culinary (Kuliner)</option>
                            </select>
                        </div>
                    </div>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                        <div class="modal-form-group">
                            <label>Rating (0 - 5)</label>
                            <input type="number" name="rating" id="edit_rating" required step="0.1" min="0" max="5">
                        </div>
                        <div class="modal-form-group">
                            <label>Harga Tiket (Rupiah)</label>
                            <input type="number" name="price" id="edit_price" required min="0">
                        </div>
                    </div>
                    <div class="modal-form-group">
                        <label>URL Gambar</label>
                        <input type="url" name="image" id="edit_image">
                    </div>
                    <div class="modal-form-group">
                        <label>Deskripsi Wisata</label>
                        <textarea name="description" id="edit_description" rows="3" required></textarea>
                    </div>
                    <button type="submit" class="btn-submit-crud" style="background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);">Perbarui Data Wisata</button>
                </form>
            </div>
        </div>
    @endif

    <!-- JavaScript untuk menangani popup modal CRUD & Tiket -->
    <script>
        function openAddModal() {
            document.getElementById('addModal').style.display = 'flex';
        }
        
        function closeAddModal() {
            document.getElementById('addModal').style.display = 'none';
        }
        
        function openEditModal(id, name, city, category, rating, price, image, description) {
            const form = document.getElementById('editForm');
            form.action = `/destinations/${id}`;
            
            document.getElementById('edit_name').value = name;
            document.getElementById('edit_city').value = city;
            document.getElementById('edit_category').value = category;
            document.getElementById('edit_rating').value = rating;
            document.getElementById('edit_price').value = price;
            document.getElementById('edit_image').value = image;
            document.getElementById('edit_description').value = description;
            
            document.getElementById('editModal').style.display = 'flex';
        }
        
        function closeEditModal() {
            document.getElementById('editModal').style.display = 'none';
        }

        // Fungsionalitas E-Tiket User
        function showETicket(id, name, city, category, rating, price, ordered_by, time) {
            document.getElementById('t_name').innerText = name;
            document.getElementById('t_city').innerText = city;
            document.getElementById('t_category').innerText = category;
            document.getElementById('t_rating').innerText = rating;
            document.getElementById('t_ordered_by').innerText = ordered_by;
            document.getElementById('t_time').innerText = time;
            document.getElementById('t_code').innerText = 'JBR-APPROVED-' + id;
            
            // Format rupiah
            const formattedPrice = new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0, maximumFractionDigits: 0 }).format(price);
            document.getElementById('t_price').innerText = formattedPrice;

            document.getElementById('ticketModal').style.display = 'flex';
        }

        function closeTicketModal() {
            document.getElementById('ticketModal').style.display = 'none';
        }

        // Tutup modal jika user mengklik bagian luar kotak modal
        window.onclick = function(event) {
            const addModal = document.getElementById('addModal');
            const editModal = document.getElementById('editModal');
            const ticketModal = document.getElementById('ticketModal');
            
            if (event.target == addModal) {
                addModal.style.display = 'none';
            }
            if (event.target == editModal) {
                editModal.style.display = 'none';
            }
            if (event.target == ticketModal) {
                ticketModal.style.display = 'none';
            }
        }
    </script>

</body>
</html>
