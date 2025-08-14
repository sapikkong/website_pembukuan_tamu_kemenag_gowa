<?php
session_start();

$_SESSION['user_id'] = $_SESSION['user_id'] ?? null; 

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: login.php");
    exit;
}

include 'koneksi.php';

// Pastikan koneksi berhasil sebelum melanjutkan. Jika gagal, hentikan skrip.
if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// === MENGAMBIL DAFTAR TAMU ===
$query = "SELECT id, nomor_antrian, nama, alamat, telepon, tanggal, jam, tujuan FROM tamu ORDER BY id DESC";
$result = $conn->query($query);
$initial_guests = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];

// Tutup koneksi hanya setelah semua data diambil
$conn->close();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Sistem Pembukuan Tamu Kemenag Gowa</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* (CSS yang sudah ada) */
        :root { --primary: #28a745; --secondary: #2ecc71; --dark-primary: #1e7e34; }
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        body { background: linear-gradient(135deg, var(--primary), #20c997, var(--secondary), var(--primary)); min-height: 100vh; padding: 20px; color: #333; background-attachment: fixed; }
        .container { max-width: 1200px; margin: 0 auto; }
        header { text-align: center; padding: 20px; background: linear-gradient(to right, var(--primary), var(--secondary)); border-radius: 15px; box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2); margin-bottom: 30px; position: relative; overflow: hidden; color: white; border: 1px solid rgba(255, 255, 255, 0.2); }
        header::before { content: ""; position: absolute; top: 0; left: 0; right: 0; height: 5px; background: linear-gradient(to right, #ffc107, #ff9800); }
        header h1 { font-size: 2.2rem; margin-bottom: 5px; font-weight: 700; text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3); }
        header p { font-size: 1.1rem; opacity: 0.9; }
        .logo-container { display: flex; justify-content: center; align-items: center; margin-bottom: 15px; gap: 15px; }
        .logo { height: 90px; width: 90px; background: white; border-radius: 50%; padding: 10px; box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2); display: flex; align-items: center; justify-content: center; }
        .logo i { font-size: 50px; color: var(--primary); }
        .admin-controls { display: flex; justify-content: space-between; margin-bottom: 20px; background: rgba(255, 255, 255, 0.95); padding: 15px 20px; border-radius: 12px; box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15); gap: 15px; flex-wrap: wrap; }
        .search-box { flex: 1; min-width: 300px; position: relative; }
        .search-box input { width: 100%; padding: 12px 20px 12px 45px; border-radius: 50px; border: 2px solid #e0e0e0; font-size: 1rem; transition: all 0.3s ease; box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1); }
        .search-box input:focus { outline: none; border-color: var(--secondary); box-shadow: 0 3px 8px rgba(46, 204, 113, 0.3); }
        .search-box i { position: absolute; left: 20px; top: 50%; transform: translateY(-50%); color: #888; font-size: 18px; }
        .action-buttons { display: flex; gap: 12px; align-items: center; }
        .action-btn { padding: 12px 20px; border-radius: 50px; cursor: pointer; border: none; font-weight: 600; font-size: 1rem; display: flex; align-items: center; gap: 8px; transition: all 0.3s ease; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15); }
        .action-btn:hover { transform: translateY(-2px); box-shadow: 0 6px 12px rgba(0, 0, 0, 0.2); }
        .action-btn:active { transform: translateY(0); }
        .btn-refresh { background: linear-gradient(to right, var(--primary), var(--secondary)); color: white; }
        .btn-logout { background: linear-gradient(to right, #dc3545, #e74c3c); color: white; }
        .table-container { background: white; border-radius: 15px; overflow: hidden; box-shadow: 0 12px 30px rgba(0, 0, 0, 0.2); max-height: 600px; overflow-y: auto; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; }
        thead { position: sticky; top: 0; z-index: 10; }
        th { background: linear-gradient(to bottom, var(--primary), var(--dark-primary)); color: white; padding: 16px 20px; text-align: left; font-weight: 600; font-size: 1.05rem; text-shadow: 0 1px 2px rgba(0, 0, 0, 0.3); }
        td { padding: 14px 20px; border-bottom: 1px solid #eef2f7; font-size: 0.95rem; }
        tr:nth-child(even) { background-color: #f8fbff; }
        tr:hover { background-color: #eef7ff; }
        .btn-edit, .btn-delete { padding: 8px 15px; border-radius: 6px; cursor: pointer; border: none; font-weight: 500; font-size: 0.9rem; transition: all 0.2s ease; display: inline-flex; align-items: center; gap: 5px; }
        .btn-edit { background: linear-gradient(to right, #ffc107, #ff9800); color: #333; }
        .btn-delete { background: linear-gradient(to right, #dc3545, #e74c3c); color: white; margin-left: 8px; }
        .btn-edit:hover, .btn-delete:hover { transform: translateY(-2px); box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15); }
        .footer { text-align: center; margin-top: 30px; color: white; padding: 20px; font-size: 0.9rem; opacity: 0.9; }
        .loading, .empty-state { text-align: center; padding: 40px; color: #666; }
        .loading i, .empty-state i { font-size: 3rem; margin-bottom: 15px; color: #b0c4de; }
        .loading i { animation: spin 1.5s linear infinite; }
        @keyframes spin { 100% { transform: rotate(360deg); } }
        .notification { position: fixed; top: 20px; right: 20px; padding: 15px 25px; border-radius: 8px; color: white; font-weight: 500; box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2); z-index: 1050; transform: translateX(120%); transition: transform 0.4s ease; }
        .notification.show { transform: translateX(0); }
        .notification.success { background: linear-gradient(to right, #28a745, #2ecc71); }
        .notification.error { background: linear-gradient(to right, #dc3545, #e74c3c); }
        .modal-overlay { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.6); display: none; align-items: center; justify-content: center; z-index: 1000; }
        .modal-content { background: white; padding: 25px 30px; border-radius: 12px; width: 90%; max-width: 500px; box-shadow: 0 10px 30px rgba(0,0,0,0.3); position: relative; }
        .modal-header { display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #eee; padding-bottom: 15px; margin-bottom: 20px; }
        .modal-header h2 { color: var(--primary); font-size: 1.5rem; }
        .modal-close-btn { font-size: 1.8rem; color: #888; cursor: pointer; border: none; background: none; }
        .modal-body .form-group { margin-bottom: 15px; }
        .modal-body label { display: block; margin-bottom: 5px; font-weight: 500; color: #555; }
        .modal-body input, .modal-body textarea, .modal-body select { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 8px; font-size: 1rem; }
        .modal-footer { text-align: right; margin-top: 25px; padding-top: 15px; border-top: 1px solid #eee; }
        .modal-footer button { padding: 12px 25px; border-radius: 8px; border: none; cursor: pointer; font-weight: 600; }
        .btn-cancel { background-color: #f1f1f1; margin-right: 10px; }
        .btn-save { background: var(--primary); color: white; }
    </style>
</head>
<body>
    <div class="container">
        <header>
             <div class="logo-container">
                 <div class="logo"><i class="fas fa-landmark"></i></div>
                 <div>
                     <h1>Admin - Sistem Pembukuan Tamu</h1>
                     <p>Kantor Kementerian Agama Kabupaten Gowa</p>
                 </div>
            </div>
        </header>
        
        <div class="admin-controls">
            <div class="search-box">
                <i class="fas fa-search"></i>
                <input type="text" id="search-input" placeholder="Cari berdasarkan nama, nomor antrian...">
            </div>
            <div class="action-buttons">
                <button class="action-btn btn-refresh" onclick="loadGuests()">
                    <i class="fas fa-sync-alt"></i> Refresh Data
                </button>
                <button class="action-btn btn-logout" onclick="logout()">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </button>
            </div>
        </div>
        
        <div class="table-container">
            <table id="tamu-table">
                <thead>
                    <tr>
                        <th>No. Antrian</th>
                        <th>Nama Lengkap</th>
                        <th>Alamat</th>
                        <th>No. Telepon</th>
                        <th>Tanggal</th>
                        <th>Jam</th>
                        <th>Tujuan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody id="tamu-data">
                    <?php if (count($initial_guests) > 0): ?>
                        <?php foreach($initial_guests as $guest): ?>
                        <tr data-id="<?php echo htmlspecialchars($guest['id']); ?>">
                            <td><?php echo htmlspecialchars($guest['nomor_antrian']); ?></td>
                            <td><?php echo htmlspecialchars($guest['nama']); ?></td>
                            <td><?php echo htmlspecialchars($guest['alamat']); ?></td>
                            <td><?php echo htmlspecialchars($guest['telepon']); ?></td>
                            <td><?php echo htmlspecialchars($guest['tanggal']); ?></td>
                            <td><?php echo htmlspecialchars($guest['jam']); ?></td>
                            <td><?php echo htmlspecialchars($guest['tujuan']); ?></td>
                            <td>
                                <button class="btn-edit" onclick='openEditModal(<?php echo htmlspecialchars(json_encode($guest), ENT_QUOTES, 'UTF-8'); ?>)'>
                                    <i class="fas fa-edit"></i> Edit
                                </button>
                                <button class="btn-delete" onclick="deleteGuest(<?php echo $guest['id']; ?>)">
                                    <i class="fas fa-trash-alt"></i> Hapus
                                </button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="8" class="empty-state"><i class="fas fa-inbox"></i><p>Belum ada data tamu.</p></td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        
        <div class="footer">
            <p>© <?php echo date("Y"); ?> Kementerian Agama Kabupaten Gowa</p>
        </div>
    </div>

    <div id="editModal" class="modal-overlay">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Edit Data Tamu</h2>
                <button class="modal-close-btn" onclick="closeEditModal()">&times;</button>
            </div>
            <form id="editForm">
                <div class="modal-body">
                    <input type="hidden" id="edit-id" name="id">
                    
                    <div class="form-group">
                        <label for="edit-nama">Nama Lengkap</label>
                        <input type="text" id="edit-nama" name="nama" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="edit-alamat">Alamat</label>
                        <textarea id="edit-alamat" name="alamat" rows="3" required></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="edit-telepon">No. Telepon</label>
                        <input type="tel" id="edit-telepon" name="telepon" required>
                    </div>

                    <div class="form-group">
                        <label for="edit-tanggal">Tanggal</label>
                        <input type="date" id="edit-tanggal" name="tanggal" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="edit-jam">Jam</label>
                        <input type="time" id="edit-jam" name="jam" required>
                    </div>

                    <div class="form-group">
                        <label for="edit-tujuan">Tujuan</label>
                        <select id="edit-tujuan" name="tujuan" required>
                            <option value="Pelayanan Publik">Pelayanan Publik</option>
                            <option value="Rapat">Rapat</option>
                            <option value="Konsultasi">Konsultasi</option>
                            <option value="Kunjungan Kerja">Kunjungan Kerja</option>
                            <option value="Lainnya">Lainnya</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-cancel" onclick="closeEditModal()">Batal</button>
                    <button type="submit" class="btn-save">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
    
    <div id="notification" class="notification"></div>
    
    <script>
    function renderTable(guests) {
        const tableBody = document.getElementById('tamu-data');
        tableBody.innerHTML = '';
        if (!guests || guests.length === 0) {
            tableBody.innerHTML = `<tr><td colspan="8" class="empty-state"><i class="fas fa-inbox"></i><p>Tidak ada data.</p></td></tr>`;
            return;
        }
        guests.forEach(guest => {
            const row = document.createElement('tr');
            row.dataset.id = guest.id;
            const guestJson = JSON.stringify(guest).replace(/'/g, "&apos;");
            row.innerHTML = `
                <td>${guest.nomor_antrian}</td>
                <td>${guest.nama}</td>
                <td>${guest.alamat}</td>
                <td>${guest.telepon}</td>
                <td>${guest.tanggal}</td>
                <td>${guest.jam}</td>
                <td>${guest.tujuan}</td>
                <td>
                    <button class="btn-edit" onclick='openEditModal(${guestJson})'><i class="fas fa-edit"></i> Edit</button>
                    <button class="btn-delete" onclick="deleteGuest(${guest.id})"><i class="fas fa-trash-alt"></i> Hapus</button>
                </td>
            `;
            tableBody.appendChild(row);
        });
    }

    const editModal = document.getElementById('editModal');
    const editForm = document.getElementById('editForm');

    function openEditModal(guest) {
        document.getElementById('edit-id').value = guest.id;
        document.getElementById('edit-nama').value = guest.nama;
        document.getElementById('edit-alamat').value = guest.alamat;
        document.getElementById('edit-telepon').value = guest.telepon;
        document.getElementById('edit-tanggal').value = guest.tanggal;
        document.getElementById('edit-jam').value = guest.jam;
        document.getElementById('edit-tujuan').value = guest.tujuan;
        editModal.style.display = 'flex';
    }

    function closeEditModal() {
        editModal.style.display = 'none';
    }

    editForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        const formData = new FormData(editForm);
        const data = Object.fromEntries(formData.entries());

        try {
            const response = await fetch('api.php?action=update_guest', {
                method: 'POST',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify(data)
            });
            const result = await response.json();
            showNotification(result.message || result.error, result.success ? 'success' : 'error');
            if (result.success) {
                closeEditModal();
                loadGuests();
            }
        } catch (error) {
            showNotification('Terjadi kesalahan jaringan.', 'error');
        }
    });

    async function loadGuests() {
        const tableBody = document.getElementById('tamu-data');
        tableBody.innerHTML = `<tr><td colspan="8" class="loading"><i class="fas fa-spinner"></i><p>Memuat data...</p></td></tr>`;
        try {
            const response = await fetch('api.php?action=get_guests');
            const result = await response.json();
            if (result.success) { renderTable(result.data); } 
            else { showNotification(result.error, 'error'); }
        } catch (error) { showNotification('Kesalahan jaringan.', 'error'); }
    }

    let searchTimeout;
    document.getElementById('search-input').addEventListener('input', (e) => {
        clearTimeout(searchTimeout);
        const query = e.target.value;
        searchTimeout = setTimeout(() => {
            searchGuests(query);
        }, 300);
    });

    async function searchGuests(query) {
        let url = query ? `api.php?action=search_guests&query=${encodeURIComponent(query)}` : 'api.php?action=get_guests';
        try {
            const response = await fetch(url);
            const result = await response.json();
            if (result.success) { renderTable(result.data); }
        } catch (error) { showNotification('Kesalahan jaringan.', 'error'); }
    }

    async function deleteGuest(id) {
        if (confirm('Apakah Anda yakin ingin menghapus data ini?')) {
            try {
                const response = await fetch('api.php?action=delete_guest', {
                    method: 'POST',
                    headers: {'Content-Type': 'application/json'},
                    body: JSON.stringify({ id: id })
                });
                const result = await response.json();
                showNotification(result.message || result.error, result.success ? 'success' : 'error');
                if (result.success) { document.querySelector(`tr[data-id='${id}']`).remove(); }
            } catch(error) { showNotification('Kesalahan jaringan.', 'error'); }
        }
    }

    function logout() {
        if (confirm('Apakah Anda yakin ingin logout?')) { window.location.href = 'logout.php'; }
    }
    
    function showNotification(message, type) {
        const notification = document.getElementById('notification');
        notification.textContent = message;
        notification.className = `notification ${type} show`;
        setTimeout(() => notification.classList.remove('show'), 3000);
    }
    </script>
</body>
</html>