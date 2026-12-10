<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Laundry Berkah')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --navy: #172d35;
            --green: #52796f;
            --green-light: #e9f1ed;
            --bg: #f6f7f5;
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
            position: fixed;
            top: 0;
            left: 0;
            width: 250px;
            height: 100vh;
            background: var(--navy);
            padding: 30px 20px;
            display: flex;
            flex-direction: column;
            z-index: 100;
            overflow-y: auto;
        }

        .brand {
            color: white;
            font: 800 16px 'Manrope', sans-serif;
            padding: 0 10px 38px;
            letter-spacing: .5px;
        }

        .brand small {
            display: block;
            color: #9eb4ae;
            font: 500 10px 'DM Sans', sans-serif;
            letter-spacing: 2px;
            margin-top: 5px;
        }

        .nav-label {
            color: #849b99;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.5px;
            padding: 0 12px;
            margin-bottom: 13px;
        }

        .menu {
            display: block;
            color: #b5c4c2;
            text-decoration: none;
            padding: 13px 14px;
            margin-bottom: 5px;
            border-radius: 9px;
            font-size: 13px;
            transition: .2s;
        }

        .menu:hover,
        .menu.active {
            background: #29464b;
            color: white;
        }

        .sidebar-bottom {
            margin-top: auto;
            border-top: 1px solid #385057;
            padding: 17px 13px;
            color: #a8bcba;
            font-size: 11px;
            line-height: 1.8;
        }

        /* MAIN CONTENT */
        .main {
            margin-left: 250px;
            padding: 32px 42px;
            min-height: 100vh;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .breadcrumb {
            color: var(--muted);
            font-size: 12px;
            margin-bottom: 8px;
        }

        h1, h2, h3 {
            font-family: 'Manrope', sans-serif;
        }

        h1 {
            font-size: 25px;
        }

        .subtitle {
            color: var(--muted);
            font-size: 13px;
            margin-top: 5px;
        }

        .profile {
            background: white;
            border: 1px solid var(--border);
            padding: 11px 15px;
            border-radius: 11px;
            font-size: 12px;
            font-weight: 700;
        }

        /* PANEL */
        .panel {
            background: white;
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 24px;
        }

        .panel-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            margin-bottom: 22px;
        }

        .panel-heading h2 {
            font-size: 16px;
        }

        .panel-heading p {
            color: var(--muted);
            font-size: 12px;
            margin-top: 5px;
        }

        /* BUTTON */
        .btn {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            gap: 7px;
            padding: 11px 16px;
            border: 0;
            border-radius: 9px;
            background: var(--green);
            color: white;
            text-decoration: none;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
        }

        .btn:hover {
            opacity: .9;
        }

        .btn-light {
            background: #edf2ef;
            color: #45675e;
        }

        .btn-danger {
            background: #fceaea;
            color: #b64e4e;
        }

        .btn-small {
            padding: 7px 10px;
            font-size: 11px;
        }

        /* FORM */
        .search {
            display: flex;
            gap: 9px;
            margin-bottom: 20px;
        }

        input,
        textarea {
            width: 100%;
            border: 1px solid #dfe6e2;
            border-radius: 9px;
            padding: 12px 13px;
            font: 13px 'DM Sans', sans-serif;
            outline: none;
            background: white;
        }

        input:focus,
        textarea:focus {
            border-color: var(--green);
            box-shadow: 0 0 0 3px #52796f15;
        }

        label {
            display: block;
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .form-group {
            margin-bottom: 19px;
        }

        textarea {
            min-height: 100px;
            resize: vertical;
        }

        /* TABLE */
        .table-wrap {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 650px;
        }

        th {
            text-align: left;
            padding: 14px 12px;
            color: #899597;
            font-size: 10px;
            letter-spacing: .7px;
            border-bottom: 1px solid var(--border);
        }

        td {
            padding: 15px 12px;
            font-size: 12px;
            border-bottom: 1px solid #f0f2f1;
        }

        tr:last-child td {
            border-bottom: none;
        }

        .customer-name {
            font-weight: 700;
        }

        .muted {
            color: var(--muted);
        }

        .actions {
            display: flex;
            gap: 6px;
        }

        /* ALERT */
        .alert {
            padding: 13px 16px;
            border-radius: 9px;
            margin-bottom: 18px;
            font-size: 12px;
        }

        .alert-success {
            background: #e7f4eb;
            color: #34734e;
        }

        .alert-error {
            background: #fceaea;
            color: #a84343;
        }

        .error-text {
            color: #c24141;
            font-size: 11px;
            margin-top: 6px;
        }

        .pagination {
            margin-top: 20px;
            font-size: 12px;
        }

        /* FOOTER */
        .footer {
            text-align: center;
            color: #a0aaa9;
            font-size: 10px;
            padding: 25px 0 5px;
        }

        /* RESPONSIVE */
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

            .nav-label,
            .sidebar-bottom {
                display: none;
            }

            .main {
                margin-left: 0;
                padding: 22px 15px;
            }

            .topbar {
                gap: 10px;
                align-items: flex-start;
            }

            .profile {
                display: none;
            }

            .panel {
                padding: 17px;
            }

            .panel-heading {
                align-items: flex-start;
                flex-direction: column;
            }

            .search {
                flex-wrap: wrap;
            }
        }
    </style>
</head>

<body>

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <div class="brand">
            LAUNDRY BERKAH
            <small>LAUNDRY MANAGEMENT</small>
        </div>

        <div class="nav-label">MENU UTAMA</div>

        <!-- DASHBOARD -->
        <a href="{{ url('/dashboard') }}"
           class="menu {{ request()->is('dashboard') ? 'active' : '' }}">
            Dashboard
        </a>

        <!-- PELANGGAN -->
        <a href="{{ url('/pelanggan') }}"
           class="menu {{ request()->is('pelanggan*') ? 'active' : '' }}">
            Pelanggan
        </a>

        <a href="{{ route('layanan.index') }}"
   class="menu {{ request()->routeIs('layanan.*') ? 'active' : '' }}">
    Layanan
</a>

        <!-- TRANSAKSI -->
        <a href="{{ url('/transaksi') }}"
           class="menu {{ request()->is('transaksi*') ? 'active' : '' }}">
            Transaksi
        </a>

        <!-- PEMBAYARAN -->
        <a href="{{ url('/pembayaran') }}"
           class="menu {{ request()->is('pembayaran*') ? 'active' : '' }}">
            Pembayaran
        </a>

        <!-- LAPORAN -->
        <a href="{{ url('/laporan') }}"
           class="menu {{ request()->is('laporan*') ? 'active' : '' }}">
            Laporan
        </a>

        <div class="sidebar-bottom">
            Laundry Berkah<br>
            Sistem Informasi Manajemen<br>
            Versi 1.0.0
        </div>

    </aside>

    <!-- MAIN CONTENT -->
    <main class="main">

        <header class="topbar">

            <div>
                <div class="breadcrumb">
                    Laundry Berkah / @yield('breadcrumb', 'Dashboard')
                </div>

                <h1>@yield('heading', 'Dashboard')</h1>

                <p class="subtitle">
                    @yield('subtitle', 'Sistem manajemen laundry.')
                </p>
            </div>

            <div class="profile">
                Administrator
            </div>

        </header>

        <!-- SUCCESS MESSAGE -->
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <!-- ERROR MESSAGE -->
        @if(session('error'))
            <div class="alert alert-error">
                {{ session('error') }}
            </div>
        @endif

        <!-- VALIDATION ERRORS -->
        @if($errors->any())
            <div class="alert alert-error">
                <strong>Terjadi kesalahan:</strong>

                <ul style="margin: 8px 0 0 18px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- PAGE CONTENT -->
        @yield('content')

        <!-- FOOTER -->
        <footer class="footer">
            © {{ date('Y') }} Laundry Berkah. All rights reserved.
        </footer>

    </main>

</body>
</html>
