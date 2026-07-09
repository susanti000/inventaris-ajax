<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin Dashboard - Inventaris</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="text-center fw-bold text-primary mb-1">RentGear Outdoor</h2>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-danger">Logout</button>
        </form>
    </div>

    <!-- Live Search & Tombol Tambah -->
    <div class="row mb-3">
        <div class="col-md-4">
            <input type="text" id="search" class="form-control" placeholder="Cari nama atau kode barang... (Live)">
        </div>
        <div class="col-md-8 text-end">
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#barangModal" onclick="clearForm()">+ Tambah Barang</button>
        </div>
    </div>

    <!-- Tabel Data -->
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
                    <!-- Data diisi via AJAX -->
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- MODAL FORM (CREATE / UPDATE) -->
<div class="modal fade" id="barangModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="barangForm">
                <input type="hidden" id="barang_id">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTitle">Tambah Barang</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label>Kode Barang</label>
                        <input type="text" id="kode_barang" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Nama Barang</label>
                        <input type="text" id="nama_barang" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Stok</label>
                        <input type="number" id="stok" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Harga</label>
                        <input type="number" id="harga" class="form-control" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    const tableBody = document.getElementById('table-body');
    const searchInput = document.getElementById('search');
    const barangForm = document.getElementById('barangForm');
    const barangModal = new bootstrap.Modal(document.getElementById('barangModal'));

    // 1. Ambil Data Pertama Kali & Live Search via AJAX Fetch
    function loadData(keyword = '') {
        fetch(`{{ route('barang.data') }}?search=${keyword}`)
            .then(res => res.json())
            .then(response => {
                let html = '';
                if(response.data.length === 0) {
                    html = `<tr><td colspan="5" class="text-center">Data tidak ditemukan</td></tr>`;
                } else {
                    response.data.forEach(item => {
                        html += `
                            <tr id="row-${item.id}">
                                <td>${item.kode_barang}</td>
                                <td>${item.nama_barang}</td>
                                <td>${item.stok}</td>
                                <td>Rp ${parseInt(item.harga).toLocaleString('id-ID')}</td>
                                <td>
                                    <button class="btn btn-sm btn-warning" onclick="editBarang(${item.id})">Edit</button>
                                    <button class="btn btn-sm btn-danger" onclick="deleteBarang(${item.id})">Hapus</button>
                                </td>
                            </tr>
                        `;
                    });
                }
                tableBody.innerHTML = html;
            });
    }

    // Pemicu Live Search saat mengetik tanpa reload halaman
    searchInput.addEventListener('input', (e) => {
        loadData(e.target.value);
    });

    // 2. Simpan Data (Create atau Update) via AJAX Fetch
    barangForm.addEventListener('submit', function(e) {
        e.preventDefault(); // Menahan form agar browser tidak refresh halaman

        const id = document.getElementById('barang_id').value;
        const url = id ? `/admin/barang/${id}/update` : `{{ route('barang.store') }}`;
        
        const payload = {
            kode_barang: document.getElementById('kode_barang').value,
            nama_barang: document.getElementById('nama_barang').value,
            stok: document.getElementById('stok').value,
            harga: document.getElementById('harga').value,
        };

        fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            },
            body: JSON.stringify(payload)
        })
        .then(res => res.json())
        .then(res => {
            if(res.status === 'success') {
                alert(res.message);
                barangModal.hide();
                loadData(); // Memperbarui baris tabel secara asinkronus
            }
        }).catch(err => alert('Terjadi kesalahan sistem/validasi!'));
    });

    // 3. Ambil data spesifik untuk dilempar ke Form Modal Edit
    function editBarang(id) {
        document.getElementById('modalTitle').innerText = "Edit Data Barang";
        fetch(`/admin/barang/${id}/edit`)
            .then(res => res.json())
            .then(data => {
                document.getElementById('barang_id').value = data.id;
                document.getElementById('kode_barang').value = data.kode_barang;
                document.getElementById('nama_barang').value = data.nama_barang;
                document.getElementById('stok').value = data.stok;
                document.getElementById('harga').value = data.harga;
                barangModal.show();
            });
    }

    // 4. Hapus Data via AJAX Fetch
    function deleteBarang(id) {
        if(confirm('Apakah Anda yakin ingin menghapus data ini?')) {
            fetch(`/admin/barang/${id}/delete`, {
                method: 'DELETE',
                headers: { 'X-CSRF-TOKEN': csrfToken }
            })
            .then(res => res.json())
            .then(res => {
                if(res.status === 'success') {
                    alert(res.message);
                    // DOM Manipulation langsung menghapus baris tabel secara real-time
                    document.getElementById(`row-${id}`).remove(); 
                }
            });
        }
    }

    function clearForm() {
        document.getElementById('barangForm').reset();
        document.getElementById('barang_id').value = '';
        document.getElementById('modalTitle').innerText = "Tambah Barang";
    }

    // Jalankan pemuatan data pertama kali saat halaman diakses
    document.addEventListener('DOMContentLoaded', () => loadData());
</script>
</body>
</html>