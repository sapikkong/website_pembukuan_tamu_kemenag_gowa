<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Pembukuan Tamu - Kemenag Gowa</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #1e995b;
            --primary-dark: #157a48;
            --secondary: #1e5799;
            --light: #f0f8ff;
            --dark: #1a2e3a;
            --gray: #6c757d;
            --light-gray: #f8f9fa;
            --white: #ffffff;
            --shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            --transition: all 0.3s ease;
            --error: #e74c3c;
            --success: #2ecc71;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }
        
        body {
             background: linear-gradient(135deg, #19a147ff);
            background-size: cover;
            min-height: 100vh;
            padding: 20px;
            color: var(--dark);
            position: relative;
            overflow-x: hidden;
            background-repeat:no-repeat
        }
        
        body::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100" preserveAspectRatio="none"><path d="M0,0 L100,0 L100,100 Z" fill="rgba(255,255,255,0.1)"/></svg>');
            background-size: cover;
            opacity: 0.3;
            z-index: -1;
        }
        
        .container {
            max-width: 800px;
            margin: 0 auto;
            position: relative;
        }
        
        header {
            text-align: center;
            padding: 25px;
            background-color: var(--white);
            border-radius: 15px;
            box-shadow: var(--shadow);
            margin-bottom: 30px;
            position: relative;
            overflow: hidden;
            transition: var(--transition);
        }
        
        header::after {
            content: "";
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: linear-gradient(90deg, var(--primary), var(--secondary));
        }
        
        header:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        }
        
        header h1 {
            color: var(--secondary);
            margin-bottom: 10px;
            font-weight: 700;
            font-size: 2.2rem;
            position: relative;
            display: inline-block;
        }
        
        header h1::after {
            content: "";
            position: absolute;
            bottom: -5px;
            left: 50%;
            transform: translateX(-50%);
            width: 70px;
            height: 3px;
            background: var(--primary);
            border-radius: 3px;
        }
        
        .logo {
            height: 100px;
            margin-bottom: 15px;
            border-radius: 50%;
            background: var(--light);
            padding: 10px;
            border: 3px solid var(--primary);
            box-shadow: 0 0 15px rgba(30, 153, 91, 0.2);
            transition: var(--transition);
        }
        
        .logo:hover {
            transform: scale(1.05);
            box-shadow: 0 0 20px rgba(30, 153, 91, 0.3);
        }
        
        header p {
            color: var(--gray);
            font-size: 1.1rem;
            margin-top: 5px;
        }
        
        .form-container {
            background: var(--white);
            border-radius: 15px;
            padding: 30px;
            box-shadow: var(--shadow);
            transition: var(--transition);
            position: relative;
            overflow: hidden;
        }
        
        .form-container:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        }
        
        .form-container::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 5px;
            height: 100%;
            background: linear-gradient(to bottom, var(--primary), var(--secondary));
        }
        
        h2 {
            margin-bottom: 25px;
            color: var(--secondary);
            text-align: center;
            font-weight: 600;
            font-size: 1.8rem;
            position: relative;
            padding-bottom: 15px;
        }
        
        h2::after {
            content: "";
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 100px;
            height: 3px;
            background: var(--primary);
            border-radius: 3px;
        }
        
        .form-group {
            margin-bottom: 25px;
            position: relative;
        }
        
        label {
            display: block;
            margin-bottom: 10px;
            font-weight: 500;
            color: var(--dark);
            font-size: 1.05rem;
        }
        
        label i {
            color: var(--primary);
            margin-right: 8px;
            width: 20px;
        }
        
        input, textarea, select {
            width: 100%;
            padding: 14px 18px 14px 45px;
            border: 1px solid #ddd;
            border-radius: 10px;
            font-size: 16px;
            transition: var(--transition);
            background-color: var(--light-gray);
            color: var(--dark);
        }
        
        input:focus, textarea:focus, select:focus {
            border-color: var(--primary);
            outline: none;
            box-shadow: 0 0 0 3px rgba(30, 153, 91, 0.2);
            background-color: var(--white);
        }
        
        .input-icon {
            position: absolute;
            left: 15px;
            top: 40px;
            color: var(--primary);
            font-size: 18px;
        }
        
        button {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: var(--white);
            border: none;
            padding: 16px;
            font-size: 18px;
            border-radius: 10px;
            cursor: pointer;
            transition: var(--transition);
            font-weight: 600;
            width: 100%;
            box-shadow: 0 4px 10px rgba(30, 153, 91, 0.3);
            letter-spacing: 0.5px;
            position: relative;
            overflow: hidden;
        }
        
        button:hover {
            background: linear-gradient(135deg, var(--primary-dark), var(--primary));
            box-shadow: 0 6px 15px rgba(30, 153, 91, 0.4);
            transform: translateY(-3px);
        }
        
        button:active {
            transform: translateY(1px);
        }
        
        button::after {
            content: "";
            position: absolute;
            top: 50%;
            left: 50%;
            width: 5px;
            height: 5px;
            background: rgba(255, 255, 255, 0.5);
            opacity: 0;
            border-radius: 100%;
            transform: scale(1, 1) translate(-50%);
            transform-origin: 50% 50%;
        }
        
        button:focus:not(:active)::after {
            animation: ripple 1s ease-out;
        }
        
        @keyframes ripple {
            0% {
                transform: scale(0, 0);
                opacity: 0.5;
            }
            100% {
                transform: scale(20, 20);
                opacity: 0;
            }
        }
        
        .antrian-card {
            text-align: center;
            background: linear-gradient(135deg, var(--light), #e3f2fd);
            border-radius: 15px;
            padding: 30px;
            margin-top: 25px;
            border: 2px dashed var(--primary);
            display: none;
            transform: scale(0.95);
            animation: scaleIn 0.5s forwards;
            position: relative;
            overflow: hidden;
        }
        
        @keyframes scaleIn {
            to {
                transform: scale(1);
            }
        }
        
        .antrian-card::before {
            content: "";
            position: absolute;
            top: -50px;
            right: -50px;
            width: 150px;
            height: 150px;
            background: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><path fill="rgba(30, 153, 91, 0.1)" d="M28.1,76.4c-0.8,1.2-1.7,2.4-2.6,3.5c-1.9,2.3-4,4.4-6.2,6.4c-1.4,1.3-2.9,2.5-4.5,3.6c-1.5,1.1-3.1,2.1-4.8,3 c-1.6,0.9-3.3,1.7-5.1,2.4c-0.9,0.3-1.8,0.6-2.7,0.9c-0.9,0.3-1.9,0.5-2.8,0.7c-1.9,0.4-3.9,0.7-5.9,0.9v-20h20V76.4z"/></svg>');
            opacity: 0.2;
            z-index: 0;
        }
        
        .antrian-card h2 {
            color: var(--primary-dark);
            font-weight: 700;
            margin-bottom: 20px;
            position: relative;
            z-index: 1;
        }
        
        .nomor-antrian {
            font-size: 5rem;
            font-weight: 800;
            color: var(--secondary);
            margin: 25px 0;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.1);
            position: relative;
            z-index: 1;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        .antrian-info {
            font-size: 1.1rem;
            margin-bottom: 15px;
            color: var(--dark);
            position: relative;
            z-index: 1;
        }
        
        .antrian-card p {
            color: var(--gray);
            position: relative;
            z-index: 1;
        }
        
        .footer {
            text-align: center;
            margin-top: 40px;
            color: var(--white);
            padding: 20px;
            font-size: 1rem;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.3);
        }
        
        .footer p {
            margin: 5px 0;
        }
        
        .footer a {
            color: var(--light);
            text-decoration: none;
            transition: var(--transition);
        }
        
        .footer a:hover {
            color: var(--white);
            text-decoration: underline;
        }
        
        .success-animation {
            display: inline-block;
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: var(--light);
            position: relative;
            margin: 20px auto;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        
        .success-animation::before {
            content: "";
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(45deg);
            height: 40px;
            width: 20px;
            border-bottom: 5px solid var(--primary);
            border-right: 5px solid var(--primary);
            animation: checkmark 0.5s ease;
        }
        
        @keyframes checkmark {
            0% {
                height: 0;
                width: 0;
                opacity: 0;
            }
            50% {
                height: 0;
                width: 20px;
                opacity: 1;
            }
            100% {
                height: 40px;
                width: 20px;
                opacity: 1;
            }
        }
        
        .error-message {
            color: var(--error);
            font-size: 0.9rem;
            margin-top: 5px;
            display: none;
        }
        
        .loading {
            display: inline-block;
            width: 30px;
            height: 30px;
            border: 3px solid rgba(255,255,255,.3);
            border-radius: 50%;
            border-top-color: var(--white);
            animation: spin 1s ease-in-out infinite;
            margin-right: 10px;
            vertical-align: middle;
        }
        
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
        
        /* Responsive Design */
        @media (max-width: 768px) {
            .container {
                padding: 10px;
            }
            
            header {
                padding: 20px 15px;
            }
            
            header h1 {
                font-size: 1.8rem;
            }
            
            .logo {
                height: 80px;
            }
            
            .form-container {
                padding: 25px 20px;
            }
            
            h2 {
                font-size: 1.5rem;
            }
            
            .nomor-antrian {
                font-size: 4rem;
            }
            
            input, textarea, select {
                padding: 12px 15px 12px 40px;
            }
            
            .input-icon {
                top: 38px;
                font-size: 16px;
            }
        }
        
        @media (max-width: 480px) {
            body {
                padding: 10px;
            }
            
            .nomor-antrian {
                font-size: 3.2rem;
            }
            
            .success-animation {
                width: 60px;
                height: 60px;
            }
            
            .success-animation::before {
                height: 30px;
                width: 15px;
                border-width: 4px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <img src="data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSIxMDAiIGhlaWdodD0iMTAwIiB2aWV3Qm94PSIwIDAgMjQgMjQiIGZpbGw9IiMxZTk5NWIiPjxwYXRoIGQ9Ik0xMiAyQzYuNDggMiAyIDYuNDggMiAxMnM0LjQ4IDEwIDEwIDEwIDEwLTQuNDggMTAtMTBTMTcuNTIgMiAxMiAyeiIvPjxwYXRoIGQ9Ik0xNi41OSA3LjU4TDEwIDE0LjE3bC0yLjU5LTIuNTgtMS40MSAxLjQxIDQgNCA4LTh6IiBmaWxsPSIjZmZmIi8+PC9zdmc+" alt="Logo Kemenag Gowa" class="logo">
            <h1>Sistem Pembukuan Tamu</h1>
            <p>Kantor Kementerian Agama Kabupaten Gowa</p>
        </header>
        
        <div class="form-container">
            <h2><i class="fas fa-user-plus"></i> Form Pendaftaran Tamu</h2>
            <p style="text-align: center; margin-bottom: 20px; color: var(--gray);">Silakan isi data diri Anda dengan lengkap dan benar</p>
            
            <form id="form-tamu">
                <div class="form-group">
                    <label for="nama"><i class="fas fa-user"></i> Nama Lengkap</label>
                    <i class="fas fa-user input-icon"></i>
                    <input type="text" id="nama" name="nama" required placeholder="Masukkan nama lengkap">
                    <div class="error-message" id="nama-error"></div>
                </div>
                
                <div class="form-group">
                    <label for="alamat"><i class="fas fa-map-marker-alt"></i> Alamat</label>
                    <i class="fas fa-map-marker-alt input-icon"></i>
                    <textarea id="alamat" name="alamat" rows="3" required placeholder="Masukkan alamat lengkap"></textarea>
                    <div class="error-message" id="alamat-error"></div>
                </div>
                
                <div class="form-group">
                    <label for="telepon"><i class="fas fa-phone"></i> No. Telepon</label>
                    <i class="fas fa-phone input-icon"></i>
                    <input type="tel" id="telepon" name="telepon" required placeholder="Masukkan nomor telepon">
                    <div class="error-message" id="telepon-error"></div>
                </div>
                
                <div class="form-group">
                    <label for="tanggal"><i class="fas fa-calendar"></i> Tanggal Registrasi</label>
                    <i class="fas fa-calendar input-icon"></i>
                    <input type="date" id="tanggal" name="tanggal" required>
                    <div class="error-message" id="tanggal-error"></div>
                </div>
                
                <div class="form-group">
                    <label for="jam"><i class="fas fa-clock"></i> Jam Registrasi</label>
                    <i class="fas fa-clock input-icon"></i>
                    <input type="time" id="jam" name="jam" required>
                    <div class="error-message" id="jam-error"></div>
                </div>
                
                <div class="form-group">
                    <label for="tujuan"><i class="fas fa-bullseye"></i> Tujuan Kedatangan</label>
                    <i class="fas fa-bullseye input-icon"></i>
                    <select id="tujuan" name="tujuan" required>
                        <option value="">Pilih tujuan kedatangan</option>
                        <option value="Pelayanan Publik">Pelayanan Publik</option>
                        <option value="Rapat">Rapat</option>
                        <option value="Konsultasi">Konsultasi</option>
                        <option value="Kunjungan Kerja">Kunjungan Kerja</option>
                        <option value="Lainnya">Lainnya</option>
                    </select>
                    <div class="error-message" id="tujuan-error"></div>
                </div>
                
                <button type="submit" id="submit-btn">
                    <i class="fas fa-paper-plane"></i> Daftar & Dapatkan Nomor Antrian
                </button>
            </form>
            
            <div id="antrian-container" class="antrian-card">
                <div class="success-animation"></div>
                <h2>Pendaftaran Berhasil!</h2>
                <p class="antrian-info">Silakan simpan nomor antrian Anda</p>
                <div class="nomor-antrian" id="nomor-antrian">A-001</div>
                <p class="antrian-info">Terima kasih telah mendaftar sebagai tamu</p>
                <p>Kementerian Agama Kabupaten Gowa</p>
                <p style="margin-top: 20px; font-weight: 500;"><i class="fas fa-clock"></i> Waktu Registrasi: <span id="waktu-regis"></span></p>
            </div>
        </div>
        
        <div class="footer">
            <p>© 2025 Kementerian Agama Kabupaten Gowa</p>
            <p>Jl. Sungguminasa, Somba Opu, Kabupaten Gowa, Sulawesi Selatan</p>
            <p style="margin-top: 15px;">Telp: (0411) 123456 | Email: info@kemenaggowa.go.id</p>
        </div>
    </div>
    
    <script>
        // Set current date and time as default
        const now = new Date();
        const today = now.toISOString().split('T')[0];
        document.getElementById('tanggal').value = today;
        
        const hours = now.getHours().toString().padStart(2, '0');
        const minutes = now.getMinutes().toString().padStart(2, '0');
        document.getElementById('jam').value = `${hours}:${minutes}`;
        
        // Form submission
        document.getElementById('form-tamu').addEventListener('submit', async function(e) {
            e.preventDefault();
            
            // Get form values
            const nama = document.getElementById('nama').value.trim();
            const alamat = document.getElementById('alamat').value.trim();
            const telepon = document.getElementById('telepon').value.trim();
            const tanggal = document.getElementById('tanggal').value;
            const jam = document.getElementById('jam').value;
            const tujuan = document.getElementById('tujuan').value;
            
            // Reset previous errors
            resetErrorMessages();
            
            // Validate form
            let isValid = true;
            
            if (!nama) {
                showError('nama-error', 'Nama lengkap wajib diisi');
                isValid = false;
            }
            
            if (!alamat) {
                showError('alamat-error', 'Alamat wajib diisi');
                isValid = false;
            }
            
            if (!telepon) {
                showError('telepon-error', 'Nomor telepon wajib diisi');
                isValid = false;
            } else if (!/^[0-9]{10,13}$/.test(telepon)) {
                showError('telepon-error', 'Nomor telepon tidak valid (10-13 digit angka)');
                isValid = false;
            }
            
            if (!tanggal) {
                showError('tanggal-error', 'Tanggal wajib diisi');
                isValid = false;
            }
            
            if (!jam) {
                showError('jam-error', 'Jam wajib diisi');
                isValid = false;
            }
            
            if (!tujuan) {
                showError('tujuan-error', 'Tujuan wajib dipilih');
                isValid = false;
            }
            
            if (!isValid) return;
            
            // Disable button and show loading
            const submitBtn = document.getElementById('submit-btn');
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<div class="loading"></div> Mengirim data...';

            console.log(nama);
            console.log(alamat);
            console.log(telepon)
            console.log(tanggal);
            console.log(jam);
            console.log(tujuan);  
            try {
                // Send data to server
                const response = await fetch('save.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        nama: nama,
                        alamat: alamat,
                        telepon: telepon,
                        tanggal: tanggal,
                        jam: jam,
                        tujuan: tujuan
                    })
                });
                
                const data = await response.json();

                if (data.success) {
                    // Show queue number
                    document.getElementById('nomor-antrian').textContent = data.nomor_antrian;
                    document.getElementById('waktu-regis').textContent = `${tanggal} ${jam}`;
                    document.getElementById('antrian-container').style.display = 'block';
                    
                    // Scroll to queue number
                    document.getElementById('antrian-container').scrollIntoView({ behavior: 'smooth' });
                    
                    // Reset form
                    this.reset();
                    document.getElementById('tanggal').value = today;
                    document.getElementById('jam').value = `${hours}:${minutes}`;
                } else {
                    alert('Terjadi kesalahan: ' + data.error);
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Terjadi kesalahan saat mengirim data. Silakan coba lagi.');
            } finally {
                // Enable button and restore text
                submitBtn.disabled = false;
                submitBtn.innerHTML = '<i class="fas fa-paper-plane"></i> Daftar & Dapatkan Nomor Antrian';
            }
        });
        
        // Helper functions
        function showError(elementId, message) {
            const errorElement = document.getElementById(elementId);
            errorElement.textContent = message;
            errorElement.style.display = 'block';
        }
        
        function resetErrorMessages() {
            const errorElements = document.querySelectorAll('.error-message');
            errorElements.forEach(el => {
                el.textContent = '';
                el.style.display = 'none';
            });
        }
        
        // Add hover effect to all interactive elements
        const interactiveElements = document.querySelectorAll('input, textarea, select, button');
        interactiveElements.forEach(el => {
            el.addEventListener('mouseenter', () => {
                el.style.transform = 'translateY(-2px)';
                el.style.boxShadow = '0 6px 12px rgba(0, 0, 0, 0.15)';
            });
            
            el.addEventListener('mouseleave', () => {
                el.style.transform = '';
                el.style.boxShadow = '';
            });
        });
    </script>
</body>
</html>