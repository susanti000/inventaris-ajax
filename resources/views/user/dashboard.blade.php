<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>User Dashboard - Inventaris Barang</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
       <h1 class="text-3xl font-bold text-blue-600">RentGear Outdoor</h1>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-danger">Logout</button>
        </form>
    </div>

    <div class="row mb-3">
        <div class="col-md-4">
            <input type="text" id="search" class="form-control" placeholder="Cari nama atau kode barang... (Live)">
        </div>
        <div class="col-md-8 text-end text-muted pt-2">
            <span>Selamat datang, <strong>{{ auth()->user()->name }}</strong>! Silakan pilih alat outdoor yang ingin Anda sewa.</span>
        </div>
    </div>

    <!-- Weather widget -->
    <div class="card mb-4">
        <div class="card-body d-flex align-items-center">
            <div id="weather-widget" class="d-flex align-items-center">
                <div id="weather-icon" style="font-size:32px;margin-right:12px">⛅</div>
                <div>
                    <div id="weather-temp" class="h5 mb-0">--°C</div>
                    <div id="weather-desc" class="text-muted small">Memuat cuaca...</div>
                </div>
            </div>
            <div class="ms-auto text-muted small" id="weather-location">Lokasi: -</div>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-striped align-middle">
                <thead>
                    <tr>
                        <th>Kode Barang</th>
                        <th>Nama Barang</th>
                        <th>Stok</th>
                        <th>Harga</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody id="table-body">
                    </tbody>
            </table>
        </div>
    </div>
    
    <div class="card shadow-sm mt-4">
        <div class="card-body">
            <h5 class="mb-3">Riwayat Transaksi Sewa</h5>
            <table class="table table-bordered table-sm">
                <thead>
                    <tr>
                        <th>Kode Barang</th>
                        <th>Nama Barang</th>
                        <th>Jumlah</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                    </tr>
                </thead>
                <tbody>
                    @if(isset($riwayatSewa) && $riwayatSewa->count())
                        @foreach($riwayatSewa as $r)
                            <tr>
                                <td>{{ optional($r->barang)->kode_barang ?? '-' }}</td>
                                <td>{{ optional($r->barang)->nama_barang ?? '-' }}</td>
                                <td>{{ $r->jumlah_sewa }}</td>
                                <td>{{ ucfirst($r->status) }}</td>
                                <td>{{ $r->created_at ? $r->created_at->format('d-m-Y H:i') : '-' }}</td>
                            </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="5" class="text-center text-muted">Belum ada riwayat transaksi sewa.</td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    const tableBody = document.getElementById('table-body');
    const searchInput = document.getElementById('search');

    // Ambil Data via AJAX
    function loadData(keyword = '') {
        fetch(`{{ route('barang.data.user') }}?search=${keyword}`)
            .then(res => res.json())
            .then(response => {
                let html = '';
                if(response.data.length === 0) {
                    html = `<tr><td colspan="5" class="text-center">Data barang tidak ditemukan</td></tr>`;
                } else {
                    response.data.forEach(item => {
                        // Cek apakah stok masih ada atau sudah habis
                        let tombolSewa = item.stok > 0 
                            ? `<button onclick="sewaAlat(${item.id})" class="btn btn-sm btn-primary">Sewa Alat</button>`
                            : `<span class="badge bg-danger">Habis Disewa</span>`;

                        html += `
                            <tr>
                                <td>${item.kode_barang}</td>
                                <td>${item.nama_barang}</td>
                                <td><span class="badge bg-secondary">${item.stok}</span></td>
                                <td>Rp ${parseInt(item.harga).toLocaleString('id-ID')}</td>
                                <!-- Kolom Aksi Tombol Sewa -->
                                <td>${tombolSewa}</td>
                            </tr>
                        `;
                    });
                }
                tableBody.innerHTML = html;
            });
    }

    // Fungsi untuk memproses sewa alat outdoor via AJAX
    function sewaAlat(id) {
        if (confirm('Apakah Anda yakin ingin menyewa alat outdoor ini?')) {
            fetch(`/user/barang/${id}/sewa`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            })
            .then(res => res.json())
            .then(res => {
                if(res.status === 'success') {
                    alert(res.message);
                    loadData(searchInput.value); // Refresh tabel secara live tanpa reload halaman
                }
            })
            .catch(err => alert('Terjadi kesalahan pada sistem.'));
        }
    }

    // Pemicu Live Search saat mengetik
    searchInput.addEventListener('input', (e) => {
        loadData(e.target.value);
    });

    function weatherCodeToEmoji(code) {
        if (code === 0) return '☀️';
        if (code <= 3) return '🌤️';
        if (code <= 48) return '🌫️';
        if (code <= 67) return '🌦️';
        if (code <= 82) return '🌧️';
        if (code <= 95) return '⛈️';
        return '❓';
    }

    function weatherCodeToText(code) {
        if (code === 0) return 'Cerah';
        if (code === 1) return 'Cerah Berawan';
        if (code === 2) return 'Berawan';
        if (code === 3) return 'Berawan Tebal';
        if (code <= 48) return 'Kabut / Partikel';
        if (code <= 67) return 'Gerimis / Hujan Ringan';
        if (code <= 82) return 'Hujan';
        if (code <= 95) return 'Badai Petir';
        return 'Tidak diketahui';
    }

    async function fetchWeather(lat, lon) {
        try {
            const url = `https://api.open-meteo.com/v1/forecast?latitude=${lat}&longitude=${lon}&current_weather=true&timezone=auto`;
            const res = await fetch(url);
            const data = await res.json();
            if (data && data.current_weather) {
                const w = data.current_weather;
                const temp = Math.round(w.temperature);
                document.getElementById('weather-temp').textContent = temp + '°C';
                document.getElementById('weather-desc').textContent = weatherCodeToText(w.weathercode);
                document.getElementById('weather-icon').textContent = weatherCodeToEmoji(w.weathercode);
                document.getElementById('weather-location').textContent = `Lokasi: ${lat.toFixed(2)}, ${lon.toFixed(2)}`;
            } else {
                document.getElementById('weather-desc').textContent = 'Data cuaca tidak tersedia.';
            }
        } catch (e) {
            console.error('Weather fetch error', e);
            document.getElementById('weather-desc').textContent = 'Tidak dapat mengambil data cuaca.';
        }
    }

    function initWeather() {
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition((pos) => {
                const lat = pos.coords.latitude;
                const lon = pos.coords.longitude;
                fetchWeather(lat, lon);
            }, (err) => {
                // Fallback to Jakarta coordinates jika user menolak atau gagal
                fetchWeather(-6.200000, 106.816666);
            }, { timeout: 5000 });
        } else {
            // Jika tidak ada geolocation, gunakan koordinat default Jakarta
            fetchWeather(-6.200000, 106.816666);
        }
    }

    // Jalankan saat pertama kali halaman dibuka
    document.addEventListener('DOMContentLoaded', () => {
        loadData();
        initWeather();
    });
</script>
</body>
</html>