<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Laundry Berkah</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --navy: #172d35;
            --green: #52796f;
            --green-light: #e9f1ed;
            --bg: #f6f7f5;
            --white: #ffffff;
            --text: #24343a;
            --muted: #849197;
            --border: #e9edeb;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--bg);
            color: var(--text);
        }

        /* SIDEBAR */
        .sidebar {
            width: 250px;
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            background: var(--navy);
            padding: 30px 20px;
            display: flex;
            flex-direction: column;
            z-index: 10;
            overflow-y: auto;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 10px 38px;
        }

        .brand-icon {
            width: 39px;
            height: 39px;
            border-radius: 12px;
            background: #52796f;
            display: grid;
            place-items: center;
            color: white;
            font-weight: 800;
            font-size: 18px;
        }

        .brand-name {
            color: white;
            font-family: 'Manrope', sans-serif;
            font-size: 16px;
            font-weight: 800;
            letter-spacing: .5px;
        }

        .brand-name span {
            display: block;
            font-size: 10px;
            color: #9eb4ae;
            font-weight: 500;
            letter-spacing: 2px;
            margin-top: 2px;
        }

        .nav-label {
            font-size: 10px;
            color: #849b99;
            font-weight: 700;
            letter-spacing: 1.5px;
            padding: 0 12px;
            margin: 5px 0 13px;
        }

        .menu {
            display: flex;
            align-items: center;
            gap: 13px;
            color: #b5c4c2;
            padding: 13px 14px;
            margin-bottom: 5px;
            text-decoration: none;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 500;
            transition: .2s;
        }

        .menu:hover,
        .menu.active {
            background: #29464b;
            color: white;
        }

        .menu.active {
            border-left: 3px solid #91b6a6;
        }

        .menu-icon {
            width: 19px;
            text-align: center;
            font-size: 16px;
        }

        .menu-disabled {
            display: flex;
            align-items: center;
            gap: 13px;
            color: #718582;
            padding: 13px 14px;
            margin-bottom: 5px;
            border-radius: 9px;
            font-size: 13px;
            cursor: not-allowed;
        }

        .sidebar-bottom {
            margin-top: auto;
            padding: 17px 13px;
            border-top: 1px solid #385057;
            color: #a8bcba;
            font-size: 11px;
            line-height: 1.8;
        }

        /* MAIN */
        .main {
            margin-left: 250px;
            padding: 32px 42px;
            max-width: 1700px;
            min-height: 100vh;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 35px;
        }

        .breadcrumb {
            color: var(--muted);
            font-size: 12px;
            margin-bottom: 8px;
        }

        .page-title {
            font-family: 'Manrope', sans-serif;
            font-size: 25px;
            font-weight: 800;
            letter-spacing: -.8px;
        }

        .page-subtitle {
            color: var(--muted);
            font-size: 13px;
            margin-top: 5px;
        }

        /* PROFILE */
        .profile {
            display: flex;
            align-items: center;
            gap: 12px;
            background: white;
            padding: 9px 14px;
            border: 1px solid var(--border);
            border-radius: 12px;
        }

        .avatar {
            width: 36px;
            height: 36px;
            display: grid;
            place-items: center;
            background: var(--green-light);
            color: var(--green);
            border-radius: 10px;
            font-weight: 700;
            font-size: 13px;
        }

        .profile-name {
            font-size: 12px;
            font-weight: 700;
        }

        .profile-role {
            font-size: 10px;
            color: var(--muted);
            margin-top: 3px;
        }

        /* WELCOME */
        .welcome {
            background: var(--navy);
            color: white;
            border-radius: 16px;
            padding: 27px 30px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 25px;
            overflow: hidden;
            position: relative;
        }

        .welcome h2 {
            font-family: 'Manrope', sans-serif;
            font-size: 20px;
            margin-bottom: 7px;
        }

        .welcome p {
            color: #b6c7c4;
            font-size: 12px;
        }

        .welcome-tag {
            color: #c1d7cd;
            font-size: 11px;
            border: 1px solid #54716e;
            border-radius: 30px;
            padding: 9px 15px;
        }

        /* SECTION */
        .section-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }

        .section-heading h3 {
            font-family: 'Manrope', sans-serif;
            font-size: 15px;
            font-weight: 800;
        }

        .section-heading p {
            font-size: 11px;
            color: var(--muted);
            margin-top: 4px;
        }

        /* STATISTICS */
        .stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 13px;
            padding: 20px;
            transition: .2s;
        }

        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 24px #172d350c;
        }

        .stat-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 18px;
        }

        .stat-label {
            color: #77858a;
            font-size: 12px;
            font-weight: 500;
        }

        .stat-icon {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            display: grid;
            place-items: center;
            background: var(--green-light);
            color: var(--green);
            font-size: 15px;
        }

        .stat-value {
            font-family: 'Manrope', sans-serif;
            font-size: 25px;
            font-weight: 800;
            letter-spacing: -.8px;
        }

        .stat-note {
            color: #9aa5a5;
            font-size: 10px;
            margin-top: 7px;
        }

        /* TABLE */
        .table-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 23px;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 650px;
        }

        th {
            text-align: left;
            font-size: 10px;
            color: #899597;
            font-weight: 700;
            letter-spacing: .7px;
            text-transform: uppercase;
            padding: 14px 12px;
            border-bottom: 1px solid var(--border);
        }

        td {
            padding: 16px 12px;
            border-bottom: 1px solid #f0f2f1;
            font-size: 12px;
        }

        tr:last-child td {
            border-bottom: none;
        }

        .customer {
            font-weight: 700;
            color: #33464a;
        }

        .transaction-code {
            color: var(--green);
            font-weight: 700;
        }

        .price {
            font-weight: 700;
        }

        .status {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 700;
            text-transform: capitalize;
        }

        .status.menunggu {
            background: #fff4df;
            color: #a87627;
        }

        .status.diproses {
            background: #e7f0ff;
            color: #4775b4;
        }

        .status.selesai {
            background: #e4f4eb;
            color: #39815a;
        }

        .status.diambil {
            background: #edf0f1;
            color: #596b70;
        }

        .status.dibatalkan {
            background: #fce9e9;
            color: #b64e4e;
        }

        .empty {
            text-align: center;
            color: #9aa5a5;
            padding: 35px;
        }

        /* FOOTER */
        .footer {
            text-align: center;
            color: #a0aaa9;
            font-size: 10px;
            padding: 25px 0 5px;
        }

        /* RESPONSIVE */
        @media(max-width: 1100px) {
            .stats {
                grid-template-columns: repeat(2, 1fr);
            }

            .main {
                padding: 28px 25px;
            }
        }

        @media(max-width: 700px) {
            .sidebar {
                position: static;
                width: 100%;
                height: auto;
                padding: 18px;
            }

            .brand {
                padding-bottom: 17px;
            }

            .sidebar .nav-label,
            .sidebar-bottom {
                display: none;
            }

            .sidebar nav {
                display: flex;
                overflow-x: auto;
                gap: 5px;
            }

            .menu,
            .menu-disabled {
                white-space: nowrap;
                margin: 0;
                padding: 10px;
            }

            .main {
                margin-left: 0;
                padding: 23px 16px;
            }

            .topbar {
                align-items: flex-start;
                gap: 15px;
            }

            .profile {
                padding: 7px;
            }

            .profile-info {
                display: none;
            }

            .welcome {
                padding: 22px;
            }

            .welcome-tag {
                display: none;
            }

            .stats {
                gap: 10px;
            }

            .stat-card {
                padding: 15px;
            }

            .stat-value {
                font-size: 21px;
            }
        }

        @media(max-width: 380px) {
            .stats {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

<aside class="sidebar">

    <div class="brand">
        <div class="brand-icon">B</div>

        <div class="brand-name">
            LAUNDRY BERKAH
            <span>LAUNDRY MANAGEMENT</span>
        </div>
    </div>

    <div class="nav-label">MENU UTAMA</div>

    <nav>

        <!-- DASHBOARD -->
        <a href="{{ route('dashboard') }}"
           class="menu {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <span class="menu-icon">⌂</span>
            Dashboard
        </a>

        <!-- PELANGGAN -->
        <a href="{{ route('pelanggan.index') }}"
           class="menu {{ request()->routeIs('pelanggan.*') ? 'active' : '' }}">
            <span class="menu-icon">♙</span>
            Pelanggan
        </a>

        <!-- MENU BELUM TERSEDIA -->
        <span class="menu-disabled" title="Fitur belum tersedia">
            <span class="menu-icon">▤</span>
            Layanan
        </span>

        <span class="menu-disabled" title="Fitur belum tersedia">
            <span class="menu-icon">▣</span>
            Transaksi
        </span>

        <span class="menu-disabled" title="Fitur belum tersedia">
            <span class="menu-icon">▧</span>
            Pembayaran
        </span>

        <span class="menu-disabled" title="Fitur belum tersedia">
            <span class="menu-icon">▥</span>
            Laporan
        </span>

    </nav>

    <div class="sidebar-bottom">
        Laundry Berkah<br>
        Sistem Informasi Manajemen<br>
        Versi 1.0.0
    </div>

</aside>

<main class="main">

    <!-- HEADER -->
    <header class="topbar">

        <div>
            <div class="breadcrumb">
                Laundry Berkah / Dashboard
            </div>

            <h1 class="page-title">Dashboard</h1>

            <p class="page-subtitle">
                Ringkasan aktivitas operasional laundry.
            </p>
        </div>

        <div class="profile">
            <div class="avatar">AD</div>

            <div class="profile-info">
                <div class="profile-name">Administrator</div>
                <div class="profile-role">Pengelola Laundry</div>
            </div>
        </div>

    </header>

    <!-- WELCOME -->
    <section class="welcome">

        <div>
            <h2>Selamat datang di Laundry Berkah</h2>

            <p>
                Kelola pesanan, pelanggan, dan operasional laundry
                dalam satu tempat.
            </p>
        </div>

        <div class="welcome-tag">
            Management System
        </div>

    </section>

    <!-- JUDUL RINGKASAN -->
    <div class="section-heading">

        <div>
            <h3>Ringkasan Bisnis</h3>

            <p>
                Informasi data operasional saat ini.
            </p>
        </div>

    </div>

    <!-- STATISTIK -->
    <section class="stats">

        <!-- TOTAL PELANGGAN -->
        <div class="stat-card">

            <div class="stat-top">
                <span class="stat-label">Total Pelanggan</span>
                <span class="stat-icon">♙</span>
            </div>

            <div class="stat-value">
                {{ number_format($jumlahPelanggan) }}
            </div>

            <div class="stat-note">
                Pelanggan terdaftar
            </div>

        </div>

        <!-- TOTAL TRANSAKSI -->
        <div class="stat-card">

            <div class="stat-top">
                <span class="stat-label">Total Transaksi</span>
                <span class="stat-icon">▤</span>
            </div>

            <div class="stat-value">
                {{ number_format($jumlahTransaksi) }}
            </div>

            <div class="stat-note">
                Seluruh pesanan tercatat
            </div>

        </div>

        <!-- PESANAN AKTIF -->
        <div class="stat-card">

            <div class="stat-top">
                <span class="stat-label">Pesanan Aktif</span>
                <span class="stat-icon">◷</span>
            </div>

            <div class="stat-value">
                {{ number_format($pesananAktif) }}
            </div>

            <div class="stat-note">
                Menunggu dan sedang diproses
            </div>

        </div>

        <!-- TOTAL PENDAPATAN -->
        <div class="stat-card">

            <div class="stat-top">
                <span class="stat-label">Total Pendapatan</span>
                <span class="stat-icon">Rp</span>
            </div>

            <div class="stat-value" style="font-size:20px">
                Rp {{ number_format((float) $totalPendapatan, 0, ',', '.') }}
            </div>

            <div class="stat-note">
                Pembayaran tercatat
            </div>

        </div>

    </section>

    <!-- TABEL TRANSAKSI -->
    <section class="table-card">

        <div class="section-heading">

            <div>
                <h3>Transaksi Terbaru</h3>

                <p>
                    Lima transaksi terakhir yang masuk ke sistem.
                </p>
            </div>

        </div>

        <div class="table-wrapper">

            <table>

                <thead>
                    <tr>
                        <th>Kode Transaksi</th>
                        <th>Nama Pelanggan</th>
                        <th>Tanggal Masuk</th>
                        <th>Total Harga</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($transaksiTerbaru as $transaksi)

                        <tr>

                            <td class="transaction-code">
                                {{ $transaksi->kode_transaksi }}
                            </td>

                            <td class="customer">
                                {{ $transaksi->pelanggan->nama_pelanggan }}
                            </td>

                            <td>
                                {{ $transaksi->tanggal_masuk->format('d/m/Y') }}
                            </td>

                            <td class="price">
                                Rp {{ number_format((float) $transaksi->total_harga, 0, ',', '.') }}
                            </td>

                            <td>
                                <span class="status {{ $transaksi->status }}">
                                    {{ $transaksi->status }}
                                </span>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="5" class="empty">
                                Belum ada transaksi yang tercatat.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </section>

    <!-- FOOTER -->
    <footer class="footer">
        © {{ date('Y') }} Laundry Berkah. All rights reserved.
    </footer>

</main>

</body>
</html>
