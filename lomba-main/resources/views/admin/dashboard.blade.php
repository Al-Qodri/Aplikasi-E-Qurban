<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD E-Kupon Kurban</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
        }

        .header {
            background: white;
            padding: 30px;
            border-radius: 20px;
            margin-bottom: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            text-align: center;
        }

        .header h1 {
            color: #667eea;
            font-size: 36px;
            margin-bottom: 10px;
        }

        .header p {
            color: #666;
            font-size: 16px;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            transition: transform 0.3s;
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        .stat-card h3 {
            color: #666;
            font-size: 14px;
            margin-bottom: 10px;
        }

        .stat-card .value {
            font-size: 32px;
            font-weight: bold;
            color: #667eea;
        }

        .main-card {
            background: white;
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #f0f0f0;
        }

        .card-header h2 {
            color: #333;
            font-size: 24px;
        }

        .btn {
            padding: 12px 25px;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
            transition: all 0.3s;
        }

        .btn-primary {
            background: #667eea;
            color: white;
        }

        .btn-primary:hover {
            background: #5568d3;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }

        .btn-success {
            background: #10b981;
            color: white;
            padding: 8px 15px;
        }

        .btn-success:hover {
            background: #059669;
        }

        .btn-warning {
            background: #f59e0b;
            color: white;
            padding: 8px 15px;
        }

        .btn-warning:hover {
            background: #d97706;
        }

        .btn-danger {
            background: #ef4444;
            color: white;
            padding: 8px 15px;
        }

        .btn-danger:hover {
            background: #dc2626;
        }

        .search-box {
            margin-bottom: 20px;
            position: relative;
        }

        .search-box input {
            width: 100%;
            padding: 15px 20px;
            border: 2px solid #e0e0e0;
            border-radius: 12px;
            font-size: 14px;
            transition: all 0.3s;
        }

        .search-box input:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .table-container {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table thead {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        table thead th {
            color: white;
            padding: 18px 15px;
            text-align: left;
            font-weight: 600;
            font-size: 14px;
        }

        table tbody td {
            padding: 18px 15px;
            border-bottom: 1px solid #e0e0e0;
            font-size: 14px;
        }

        table tbody tr:hover {
            background: #f8f9fa;
        }

        .badge {
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            display: inline-block;
        }

        .badge-success {
            background: #d1fae5;
            color: #065f46;
        }

        .badge-warning {
            background: #fef3c7;
            color: #92400e;
        }

        .badge-danger {
            background: #fee2e2;
            color: #991b1b;
        }

        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.6);
            z-index: 1000;
            align-items: center;
            justify-content: center;
            animation: fadeIn 0.3s;
        }

        .modal.active {
            display: flex;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        .modal-content {
            background: white;
            padding: 35px;
            border-radius: 20px;
            max-width: 600px;
            width: 90%;
            max-height: 90vh;
            overflow-y: auto;
            animation: slideUp 0.3s;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }

        @keyframes slideUp {
            from { transform: translateY(50px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            padding-bottom: 20px;
            border-bottom: 2px solid #f0f0f0;
        }

        .modal-header h2 {
            color: #333;
            font-size: 24px;
        }

        .close-btn {
            font-size: 32px;
            cursor: pointer;
            color: #999;
            line-height: 1;
            transition: all 0.3s;
        }

        .close-btn:hover {
            color: #333;
            transform: rotate(90deg);
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: 600;
            font-size: 14px;
        }

        .form-group input, 
        .form-group select, 
        .form-group textarea {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 14px;
            transition: all 0.3s;
            font-family: inherit;
        }

        .form-group input:focus, 
        .form-group select:focus, 
        .form-group textarea:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .form-actions {
            display: flex;
            gap: 10px;
            margin-top: 25px;
        }

        .form-actions button {
            flex: 1;
        }

        .btn-cancel {
            background: #6b7280;
            color: white;
        }

        .btn-cancel:hover {
            background: #4b5563;
        }

        .action-buttons {
            display: flex;
            gap: 8px;
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #999;
        }

        .empty-state svg {
            width: 80px;
            height: 80px;
            margin-bottom: 20px;
            opacity: 0.5;
        }

        @media (max-width: 768px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }

            .card-header {
                flex-direction: column;
                gap: 15px;
            }

            .action-buttons {
                flex-direction: column;
                width: 100%;
            }

            .action-buttons button {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🕌 E-Kupon Kurban</h1>
            <p>Sistem Manajemen Kupon Kurban Digital</p>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <h3>Total Kupon</h3>
                <div class="value" id="totalKupon">0</div>
            </div>
            <div class="stat-card">
                <h3>Kupon Aktif</h3>
                <div class="value" id="kuponAktif">0</div>
            </div>
            <div class="stat-card">
                <h3>Kupon Pending</h3>
                <div class="value" id="kuponPending">0</div>
            </div>
            <div class="stat-card">
                <h3>Total Dana</h3>
                <div class="value" id="totalDana">Rp 0</div>
            </div>
        </div>

        <div class="main-card">
            <div class="card-header">
                <h2>📋 Data Kupon Kurban</h2>
                <button class="btn btn-primary" onclick="openAddModal()">
                    ➕ Tambah Kupon
                </button>
            </div>

            <div class="search-box">
                <input type="text" id="searchInput" placeholder="🔍 Cari berdasarkan nama, no kupon, atau jenis hewan...">
            </div>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>No. Kupon</th>
                            <th>Nama Peserta</th>
                            <th>No. Telepon</th>
                            <th>Jenis Hewan</th>
                            <th>Harga</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="tableBody">
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="modal" id="kuponModal">
        <div class="modal-content">
            <div class="modal-header">
                <h2 id="modalTitle">Tambah Kupon Baru</h2>
                <span class="close-btn" onclick="closeModal()">&times;</span>
            </div>
            <form id="kuponForm">
                <input type="hidden" id="editIndex">
                
                <div class="form-group">
                    <label for="namaPeserta">Nama Peserta *</label>
                    <input type="text" id="namaPeserta" placeholder="Masukkan nama lengkap" required>
                </div>

                <div class="form-group">
                    <label for="noTelepon">No. Telepon *</label>
                    <input type="tel" id="noTelepon" placeholder="08xxxxxxxxxx" required>
                </div>

                <div class="form-group">
                    <label for="jenisHewan">Jenis Hewan *</label>
                    <select id="jenisHewan" required onchange="updateHarga()">
                        <option value="">Pilih jenis hewan</option>
                        <option value="Sapi (1/7)">Sapi (1/7 bagian)</option>
                        <option value="Kambing">Kambing</option>
                        <option value="Sapi Full">Sapi Full (1 ekor)</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="harga">Harga *</label>
                    <input type="number" id="harga" placeholder="Masukkan harga" required>
                </div>

                <div class="form-group">
                    <label for="alamat">Alamat</label>
                    <textarea id="alamat" rows="3" placeholder="Masukkan alamat lengkap"></textarea>
                </div>

                <div class="form-group">
                    <label for="status">Status Pembayaran *</label>
                    <select id="status" required>
                        <option value="Lunas">Lunas</option>
                        <option value="Pending">Pending</option>
                        <option value="Dibatalkan">Dibatalkan</option>
                    </select>
                </div>

                <div class="form-actions">
                    <button type="button" class="btn btn-cancel" onclick="closeModal()">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        let kuponData = [];
        let editMode = false;
        let editIndex = -1;

        const hargaList = {
            'Sapi (1/7)': 2800000,
            'Kambing': 2500000,
            'Sapi Full': 19600000
        };

        function generateKuponNumber() {
            const num = kuponData.length + 1;
            return `KRB-${String(num).padStart(4, '0')}`;
        }

        function updateHarga() {
            const jenisHewan = document.getElementById('jenisHewan').value;
            const hargaInput = document.getElementById('harga');
            if (jenisHewan && hargaList[jenisHewan]) {
                hargaInput.value = hargaList[jenisHewan];
            }
        }

        function openAddModal() {
            editMode = false;
            document.getElementById('modalTitle').textContent = 'Tambah Kupon Baru';
            document.getElementById('kuponForm').reset();
            document.getElementById('editIndex').value = '';
            document.getElementById('kuponModal').classList.add('active');
        }

        function closeModal() {
            document.getElementById('kuponModal').classList.remove('active');
        }

        function formatRupiah(angka) {
            return 'Rp ' + angka.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
        }

        function renderTable(data = kuponData) {
            const tbody = document.getElementById('tableBody');
            
            if (data.length === 0) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="7" style="text-align: center; padding: 60px 20px;">
                            <div class="empty-state">
                                <div style="font-size: 48px; margin-bottom: 15px;">📋</div>
                                <h3 style="color: #999; margin-bottom: 10px;">Belum Ada Data Kupon</h3>
                                <p style="color: #ccc;">Klik tombol "Tambah Kupon" untuk menambahkan data baru</p>
                            </div>
                        </td>
                    </tr>
                `;
                return;
            }

            tbody.innerHTML = data.map((kupon, index) => `
                <tr>
                    <td><strong>${kupon.noKupon}</strong></td>
                    <td>${kupon.nama}</td>
                    <td>${kupon.telepon}</td>
                    <td>${kupon.jenisHewan}</td>
                    <td>${formatRupiah(kupon.harga)}</td>
                    <td>
                        <span class="badge badge-${kupon.status === 'Lunas' ? 'success' : kupon.status === 'Pending' ? 'warning' : 'danger'}">
                            ${kupon.status}
                        </span>
                    </td>
                    <td>
                        <div class="action-buttons">
                            <button class="btn btn-warning" onclick="editKupon(${index})">Edit</button>
                            <button class="btn btn-danger" onclick="deleteKupon(${index})">Hapus</button>
                        </div>
                    </td>
                </tr>
            `).join('');

            updateStats();
        }

        function updateStats() {
            const total = kuponData.length;
            const aktif = kuponData.filter(k => k.status === 'Lunas').length;
            const pending = kuponData.filter(k => k.status === 'Pending').length;
            const totalDana = kuponData.filter(k => k.status === 'Lunas').reduce((sum, k) => sum + k.harga, 0);

            document.getElementById('totalKupon').textContent = total;
            document.getElementById('kuponAktif').textContent = aktif;
            document.getElementById('kuponPending').textContent = pending;
            document.getElementById('totalDana').textContent = formatRupiah(totalDana);
        }

        function editKupon(index) {
            editMode = true;
            editIndex = index;
            const kupon = kuponData[index];

            document.getElementById('modalTitle').textContent = 'Edit Kupon';
            document.getElementById('editIndex').value = index;
            document.getElementById('namaPeserta').value = kupon.nama;
            document.getElementById('noTelepon').value = kupon.telepon;
            document.getElementById('jenisHewan').value = kupon.jenisHewan;
            document.getElementById('harga').value = kupon.harga;
            document.getElementById('alamat').value = kupon.alamat;
            document.getElementById('status').value = kupon.status;

            document.getElementById('kuponModal').classList.add('active');
        }

        function deleteKupon(index) {
            if (confirm('Apakah Anda yakin ingin menghapus kupon ini?')) {
                kuponData.splice(index, 1);
                renderTable();
                
                const notification = document.createElement('div');
                notification.style.cssText = 'position: fixed; top: 20px; right: 20px; background: #ef4444; color: white; padding: 15px 25px; border-radius: 10px; box-shadow: 0 5px 20px rgba(0,0,0,0.3); z-index: 2000; animation: slideIn 0.3s;';
                notification.textContent = '✓ Kupon berhasil dihapus!';
                document.body.appendChild(notification);
                
                setTimeout(() => {
                    notification.remove();
                }, 3000);
            }
        }

        document.getElementById('kuponForm').addEventListener('submit', function(e) {
            e.preventDefault();

            const formData = {
                noKupon: editMode ? kuponData[editIndex].noKupon : generateKuponNumber(),
                nama: document.getElementById('namaPeserta').value,
                telepon: document.getElementById('noTelepon').value,
                jenisHewan: document.getElementById('jenisHewan').value,
                harga: parseInt(document.getElementById('harga').value),
                alamat: document.getElementById('alamat').value,
                status: document.getElementById('status').value
            };

            if (editMode) {
                kuponData[editIndex] = formData;
            } else {
                kuponData.push(formData);
            }

            renderTable();
            closeModal();

            const notification = document.createElement('div');
            notification.style.cssText = 'position: fixed; top: 20px; right: 20px; background: #10b981; color: white; padding: 15px 25px; border-radius: 10px; box-shadow: 0 5px 20px rgba(0,0,0,0.3); z-index: 2000; animation: slideIn 0.3s;';
            notification.textContent = editMode ? '✓ Kupon berhasil diupdate!' : '✓ Kupon berhasil ditambahkan!';
            document.body.appendChild(notification);
            
            setTimeout(() => {
                notification.remove();
            }, 3000);
        });

        document.getElementById('searchInput').addEventListener('input', function(e) {
            const searchTerm = e.target.value.toLowerCase();
            const filtered = kuponData.filter(kupon => 
                kupon.nama.toLowerCase().includes(searchTerm) ||
                kupon.noKupon.toLowerCase().includes(searchTerm) ||
                kupon.jenisHewan.toLowerCase().includes(searchTerm) ||
                kupon.telepon.includes(searchTerm)
            );
            renderTable(filtered);
        });

        window.onclick = function(event) {
            if (event.target === document.getElementById('kuponModal')) {
                closeModal();
            }
        }

        renderTable();
    </script>
</body>
</html>