<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PlantAI - Riwayat Deteksi</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="history-shell">
        <header class="site-header">
            <a class="brand" href="{{ route('home') }}">
                <img src="{{ asset('images/logo.png') }}" alt="PlantAI">
                <span>Plant<span>AI</span></span>
            </a>
            <nav class="main-nav" aria-label="Navigasi utama">
                <a href="{{ route('home') }}">Beranda</a>
                <a href="{{ route('upload', ['new' => 1]) }}">Deteksi</a>
                <a class="active" href="{{ route('history') }}">Riwayat</a>
                <a href="{{ route('disease.info') }}">Informasi Penyakit</a>
                <a href="{{ route('account') }}">Account</a>
            </nav>
        </header>

        <main class="history-content">
            <div class="history-heading">
                <div>
                    <h1>Riwayat Deteksi</h1>
                    <p>Lihat kembali hasil analisis tanaman yang sudah kamu simpan.</p>
                </div>
                <a class="history-back-link" href="{{ route('upload', ['new' => 1]) }}" aria-label="Kembali ke Deteksi" title="Kembali ke Deteksi">
                    <svg aria-hidden="true" viewBox="0 0 24 24" focusable="false">
                        <path d="M19 12H5m7 7-7-7 7-7" />
                    </svg>
                </a>
            </div>
            <form class="history-filters" method="GET" action="{{ route('history') }}">
                <h1>Filter Riwayat</h1>
                <label>
                    <span>Cari nama penyakit</span>
                    <input type="search" name="search" value="{{ $search }}" placeholder="Cari nama penyakit...">
                </label>
                <label>
                    <span>Rentang Tanggal</span>
                    <input type="date" name="date" value="{{ $date }}">
                </label>
                <label>
                    <span>Status Penyakit</span>
                    <select name="status">
                        <option value="">Semua Status</option>
                        @foreach($statuses as $statusOption)
                            <option value="{{ $statusOption }}" @selected($status === $statusOption)>{{ $statusOption }}</option>
                        @endforeach
                    </select>
                </label>
                <button type="submit">Terapkan</button>
            </form>

            <section class="history-table-card">
                <h2>Riwayat Deteksi</h2>
                @guest
                    <div class="history-guest-note">
                        <div class="history-guest-copy">
                            <strong>Belum masuk ke akun?</strong>
                            <span>Hasil deteksi yang disimpan akan muncul di sini setelah kamu masuk.</span>
                        </div>
                        <div class="history-guest-actions">
                            <a class="history-guest-login" href="{{ route('login') }}">Masuk</a>
                            <a class="history-guest-register" href="{{ route('register') }}">Daftar</a>
                        </div>
                    </div>
                @endguest
                <div class="history-table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Nama Penyakit</th>
                                <th>Confidence Score</th>
                                <th>Status Penyakit</th>
                                <th aria-label="Aksi"></th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($histories as $history)
                                <tr>
                                    <td>{{ $history->created_at->format('d/m/Y') }}</td>
                                    <td>{{ $history->disease_name }}</td>
                                    <td class="history-confidence">
                                        <span class="history-confidence-primary"><strong>EfficientNetB0:</strong> {{ (int) $history->confidence }}%</span>
                                        <span class="history-confidence-secondary"><strong>MobileNetV3:</strong> {{ $history->secondary_confidence !== null ? (int) $history->secondary_confidence . '%' : '-' }}</span>
                                    </td>
                                    <td><span class="history-status status-{{ \Illuminate\Support\Str::slug($history->status) }}">{{ $history->status }}</span></td>
                                    <td class="history-detail">
                                        <div class="history-actions">
                                            <a href="{{ route('history.download', $history) }}" class="history-download" aria-label="Unduh PDF riwayat {{ $history->disease_name }}" title="Unduh PDF">
                                                <svg aria-hidden="true" viewBox="0 0 24 24" focusable="false">
                                                    <path d="M12 3v11m0 0 4-4m-4 4-4-4M5 20h14" />
                                                </svg>
                                            </a>
                                            <form action="{{ route('history.delete', $history) }}" method="POST" onsubmit="return confirm('Hapus riwayat deteksi ini?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="history-delete" aria-label="Hapus riwayat {{ $history->disease_name }}" title="Hapus riwayat">
                                                    <svg aria-hidden="true" viewBox="0 0 24 24" focusable="false">
                                                        <path d="M4 7h16m-10 4v6m4-6v6M9 7V4h6v3m-9 0 1 13h10l1-13" />
                                                    </svg>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td class="empty-history" colspan="5">Belum ada riwayat deteksi.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </main>
        <div class="bottom-decoration" aria-hidden="true"><img src="{{ asset('images/latar-belakang-bawah.png') }}" alt=""></div>
    </div>
</body>
</html>
