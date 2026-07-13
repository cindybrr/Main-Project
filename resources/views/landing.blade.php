<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Pengajuan Aset - PT Sistem Pengembang Manajemen</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: linear-gradient(135deg, #6B7FED 0%, #9D7FED 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .container {
            max-width: 1200px;
            width: 100%;
        }

        .header {
            text-align: center;
            color: white;
            margin-bottom: 50px;
            animation: fadeInDown 0.8s ease-out;
        }

        .company-logo {
            width: 120px;
            height: 120px;
            background: white;
            border-radius: 20px;
            margin: 0 auto 25px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3rem;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        }

        .header h1 {
            font-size: 2.8rem;
            font-weight: 700;
            margin-bottom: 15px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
        }

        .header .company-name {
            font-size: 1.5rem;
            font-weight: 600;
            color: #ffd700;
            margin-bottom: 10px;
            letter-spacing: 2px;
        }

        .header p {
            font-size: 1.1rem;
            opacity: 0.95;
            max-width: 700px;
            margin: 0 auto;
            line-height: 1.6;
        }

        .badge {
            display: inline-block;
            background: rgba(255, 215, 0, 0.2);
            color: #ffd700;
            padding: 8px 20px;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: 600;
            margin-top: 15px;
            border: 1px solid rgba(255, 215, 0, 0.3);
        }

        .cards-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 30px;
            margin-top: 40px;
        }

        .card {
            background: white;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            transition: all 0.3s ease;
            animation: fadeInUp 0.8s ease-out;
            position: relative;
            overflow: hidden;
        }

        .card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: linear-gradient(90deg, #6B7FED, #9D7FED);
        }

        .card:hover {
            transform: translateY(-10px);
            box-shadow: 0 30px 80px rgba(0,0,0,0.4);
        }

        .card-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #6B7FED 0%, #9D7FED 100%);
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 25px;
            font-size: 2.5rem;
            box-shadow: 0 5px 15px rgba(107, 127, 237, 0.3);
        }

        .card h2 {
            color: #6B7FED;
            font-size: 1.9rem;
            margin-bottom: 15px;
            font-weight: 700;
        }

        .card p {
            color: #555;
            line-height: 1.7;
            margin-bottom: 25px;
            font-size: 1.05rem;
        }

        .card ul {
            list-style: none;
            margin-bottom: 30px;
            color: #666;
        }

        .card ul li {
            padding: 8px 0;
            padding-left: 30px;
            position: relative;
            font-size: 0.95rem;
        }

        .card ul li::before {
            content: '';
            position: absolute;
            left: 0;
            color: #6B7FED;
            font-weight: bold;
            font-size: 1.2rem;
        }

        .btn {
            display: inline-block;
            padding: 16px 45px;
            background: linear-gradient(135deg, #6B7FED 0%, #9D7FED 100%);
            color: white;
            text-decoration: none;
            border-radius: 30px;
            font-weight: 600;
            font-size: 1.1rem;
            transition: all 0.3s ease;
            box-shadow: 0 5px 20px rgba(107, 127, 237, 0.4);
            text-align: center;
        }

        .btn:hover {
            transform: scale(1.05);
            box-shadow: 0 8px 30px rgba(107, 127, 237, 0.6);
        }

        .btn-secondary {
            background: white;
            color: #6B7FED;
            border: 2px solid #6B7FED;
        }

        .btn-secondary:hover {
            background: #6B7FED;
            color: white;
        }

        .features {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
            margin-top: 50px;
        }

        .feature {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(10px);
            padding: 30px;
            border-radius: 15px;
            color: white;
            text-align: center;
            animation: fadeIn 1s ease-out;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .feature-icon {
            font-size: 3rem;
            margin-bottom: 15px;
        }

        .feature h3 {
            font-size: 1.3rem;
            margin-bottom: 12px;
            font-weight: 600;
        }

        .feature p {
            opacity: 0.95;
            font-size: 1rem;
            line-height: 1.5;
        }

        .info-section {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            padding: 35px;
            border-radius: 20px;
            color: white;
            margin-top: 40px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            animation: fadeIn 1.2s ease-out;
        }

        .info-section h3 {
            font-size: 1.5rem;
            margin-bottom: 20px;
            color: #ffd700;
        }

        .info-section p {
            line-height: 1.8;
            opacity: 0.95;
            font-size: 1.05rem;
        }

        @keyframes fadeInDown {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }

        @media (max-width: 768px) {
            .header h1 {
                font-size: 2.2rem;
            }

            .header .company-name {
                font-size: 1.3rem;
            }

            .cards-container {
                grid-template-columns: 1fr;
            }

            .card {
                padding: 30px;
            }

            .features {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="company-logo"><i class="fas fa-building"></i></div>
            <div class="company-name">PT Sistem Pengembang Manajemen</div>
            <h1>Sistem Pengajuan Aset</h1>
            <p>Platform internal untuk mengajukan, melacak, dan mengelola aset perusahaan secara digital dan efisien</p>
            <span class="badge">Internal Use Only</span>
        </div>

        <div class="cards-container">
            <div class="card" style="animation-delay: 0.1s;">
                <div class="card-icon"><i class="fas fa-lock"></i></div>
                <h2>Login Karyawan</h2>
                <p>Akses sistem untuk mengajukan aset baru, melihat status pengajuan, dan mengelola aset yang sudah dimiliki.</p>
                <ul>
                    <li>Dashboard pengajuan pribadi</li>
                    <li>Tracking status real-time</li>
                    <li>Riwayat pengajuan lengkap</li>
                </ul>
                <a href="{{ route('login') }}" class="btn">Login Sekarang</a>
            </div>

            <div class="card" style="animation-delay: 0.2s;">
                <div class="card-icon"></div>
                <h2>Akun Dikelola Admin</h2>
                <p>Akun pengguna dibuat dan dikelola oleh Administrator sistem. Hubungi admin untuk mendapatkan akses ke sistem.</p>
                <ul>
                    <li>Pembuatan akun oleh admin</li>
                    <li>Penetapan role sesuai jabatan</li>
                    <li>Keamanan akses terjaga</li>
                </ul>
                <a href="{{ route('login') }}" class="btn btn-secondary">Login Sekarang</a>
            </div>
        </div>

        <div class="features">
            <div class="feature" style="animation-delay: 0.3s;">
                <div class="feature-icon"><i class="fas fa-clipboard-list"></i></div>
                <h3>Pengajuan Mudah</h3>
                <p>Form pengajuan yang simpel dan terstruktur untuk berbagai jenis aset</p>
            </div>

            <div class="feature" style="animation-delay: 0.4s;">
                <div class="feature-icon"><i class="fas fa-check-circle"></i></div>
                <h3>Approval Cepat</h3>
                <p>Sistem persetujuan bertingkat dengan notifikasi real-time</p>
            </div>

            <div class="feature" style="animation-delay: 0.5s;">
                <div class="feature-icon"><i class="fas fa-chart-bar"></i></div>
                <h3>Monitoring Status</h3>
                <p>Pantau progres pengajuan dari submission hingga approval</p>
            </div>

            <div class="feature" style="animation-delay: 0.6s;">
                <div class="feature-icon"><i class="fas fa-lock"></i></div>
                <h3>Data Aman</h3>
                <p>Keamanan data terjamin dengan enkripsi dan backup otomatis</p>
            </div>
        </div>

        <div class="info-section">
            <h3> Tentang Sistem</h3>
            <p>
                Sistem Pengajuan Aset PT Sistem Pengembang Manajemen dirancang khusus untuk mempermudah proses pengajuan dan pengelolaan aset perusahaan. 
                Dengan sistem ini, karyawan dapat mengajukan kebutuhan aset seperti laptop, peralatan kantor, kendaraan, dan aset lainnya 
                secara online tanpa perlu mengisi formulir manual. Semua proses approval, tracking, dan dokumentasi dilakukan secara digital 
                untuk meningkatkan efisiensi dan transparansi.
            </p>
        </div>
    </div>
</body>
</html>
