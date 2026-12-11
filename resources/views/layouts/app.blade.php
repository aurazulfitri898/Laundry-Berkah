<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Laundry Berkah')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --navy: #192f38;
            --navy-light: #25434b;
            --green: #52796f;
            --green-dark: #3e6258;
            --green-light: #eaf2ee;
            --bg: #f5f7f6;
            --white: #ffffff;
            --text: #26383d;
            --muted: #89989a;
            --border: #e8eeeb;
            --danger: #c65d5d;
            --shadow: 0 4px 20px rgba(28, 54, 59, .045);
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
            font-size: 14px;
            line-height: 1.6;
        }

        a {
            color: inherit;
        }

        /* SIDEBAR */

        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 255px;
            height: 100vh;
            background: var(--navy);
            padding: 30px 19px 20px;
            display: flex;
            flex-direction: column;
            z-index: 100;
            overflow-y: auto;
        }

        .brand {
            color: white;
            font: 800 19px 'Manrope', sans-serif;
            padding: 0 12px 40px;
            letter-spacing: .2px;
        }

        .brand small {
            display: block;
            color: #a4beb5;
            font: 600 10px 'DM Sans', sans-serif;
            letter-spacing: 2.4px;
            margin-top: 5px;
        }

        .nav-label {
            color: #829d9c;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1.8px;
            padding: 0 13px;
            margin-bottom: 12px;
        }

        .menu {
            display: flex;
            align-items: center;
            gap: 13px;
            color: #b8c9c6;
            text-decoration: none;
            padding: 13px 14px;
            margin-bottom: 6px;
            border-radius: 11px;
            font-size: 13px;
            font-weight: 600;
            transition: all .2s ease;
        }

        .menu-icon {
            width: 21px;
            text-align: center;
            font-size: 16px;
        }

        .menu:hover,
        .menu.active {
            background: var(--navy-light);
            color: white;
        }

        .menu.active {
            box-shadow: inset 3px 0 #8ab7a3;
        }

        .sidebar-bottom {
            margin-top: auto;
            border-top: 1px solid #385159;
            padding: 20px 13px 5px;
            color: #a8bcba;
            font-size: 11px;
            line-height: 2;
        }

        /* MAIN */

        .main {
            margin-left: 255px;
            padding: 35px 45px;
            min-height: 100vh;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            margin-bottom: 32px;
        }

        .breadcrumb {
            color: var(--muted);
            font-size: 12px;
            font-weight: 500;
            margin-bottom: 7px;
        }

        h1, h2, h3 {
            font-family: 'Manrope', sans-serif;
            color: var(--text);
            line-height: 1.4;
        }

        h1 {
            font-size: 27px;
            font-weight: 800;
            letter-spacing: -.7px;
        }

        h2 {
            font-size: 19px;
        }

        h3 {
            font-size: 15px;
        }

        .subtitle {
            color: var(--muted);
            font-size: 13px;
            margin-top: 5px;
        }

        .profile {
            background: white;
            border: 1px solid var(--border);
            padding: 11px 17px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 700;
            white-space: nowrap;
            box-shadow: var(--shadow);
        }

        /* PANEL / CARD */

        .panel {
            background: white;
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 25px;
            box-shadow: var(--shadow);
            margin-bottom: 22px;
        }

        .panel-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            margin-bottom: 22px;
        }

        .panel-heading h2 {
            font-size: 17px;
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
            padding: 11px 17px;
            border: 0;
            border-radius: 10px;
            background: var(--green);
            color: white;
            text-decoration: none;
            font-family: inherit;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            transition: all .2s ease;
        }

        .btn:hover {
            background: var(--green-dark);
            transform: translateY(-1px);
        }

        .btn-light {
            background: var(--green-light);
            color: var(--green-dark);
        }

        .btn-light:hover {
            background: #dceae2;
            color: var(--green-dark);
        }

        .btn-danger {
            background: #fff0ef;
            color: #b64e4e;
        }

        .btn-danger:hover {
            background: #f9dddd;
            color: #a53d3d;
        }

        .btn-small {
            padding: 7px 11px;
            font-size: 11px;
        }

        /* FORM */

        .search {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
        }

        input,
        textarea,
        select {
            width: 100%;
            border: 1px solid #e0e8e3;
            border-radius: 10px;
            padding: 12px 14px;
            font: 13px 'DM Sans', sans-serif;
            color: var(--text);
            outline: none;
            background: white;
            transition: .2s;
        }

        input:focus,
        textarea:focus,
        select:focus {
            border-color: var(--green);
            box-shadow: 0 0 0 3px #52796f18;
        }

        input::placeholder,
        textarea::placeholder {
            color: #aab5b2;
        }

        label {
            display: block;
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 8px;
            color: #43575a;
        }

        .form-group {
            margin-bottom: 19px;
        }

        textarea {
            min-height: 110px;
            resize: vertical;
        }

        /* TABLE */

        .table-wrap {
            width: 100%;
            overflow-x: auto;
            border-radius: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 650px;
        }

        th {
            text-align: left;
            padding: 15px 13px;
            color: #82918f;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: .8px;
            text-transform: uppercase;
            border-bottom: 1px solid var(--border);
            background: #fafcfb;
            white-space: nowrap;
        }

        td {
            padding: 16px 13px;
            font-size: 12px;
            border-bottom: 1px solid #edf1ef;
            vertical-align: middle;
        }

        tbody tr {
            transition: background .2s;
        }

        tbody tr:hover {
            background: #f8fbf9;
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
            align-items: center;
            gap: 7px;
            flex-wrap: wrap;
        }

        /* ALERT */

        .alert {
            padding: 14px 17px;
            border-radius: 11px;
            margin-bottom: 20px;
            font-size: 12px;
            border: 1px solid transparent;
        }

        .alert-success {
            background: #eaf6ed;
            color: #34734e;
            border-color: #d5ebdc;
        }

        .alert-error {
            background: #fff0ef;
            color: #a84343;
            border-color: #f5d9d7;
        }

        .error-text {
            color: #c24141;
            font-size: 11px;
            margin-top: 6px;
        }

        .pagination {
            margin-top: 22px;
            font-size: 12px;
        }

        /* REPORT AND STATISTICS */

        .main h2 {
            margin-bottom: 8px;
        }

        .main h3 {
            margin-bottom: 8px;
        }

        .main p {
            line-height: 1.7;
        }

        .main form {
            margin-bottom: 20px;
        }

        .main button:not(.btn) {
            font-family: inherit;
        }

        .main input[type="date"] {
            min-height: 46px;
        }

        .main input[type="submit"] {
            cursor: pointer;
        }

        .main ul {
            padding-left: 20px;
        }

        /* FOOTER */

        .footer {
            text-align: center;
            color: #a0aaa9;
            font-size: 11px;
            padding: 30px 0 8px;
        }

        /* RESPONSIVE */

        @media(max-width: 900px) {
            .main {
                padding: 28px 25px;
            }

            .sidebar {
                width: 220px;
            }

            .main {
                margin-left: 220px;
            }
        }

        @media(max-width: 700px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
                padding: 18px 15px;
            }

            .brand {
                padding: 0 8px 18px;
                font-size: 17px;
            }

            .nav-label,
            .sidebar-bottom {
                display: none;
            }

            .sidebar nav {
                display: flex;
                flex-wrap: wrap;
                gap: 5px;
            }

            .menu {
                padding: 10px 11px;
                margin: 0;
                font-size: 11px;
                gap: 6px;
            }

            .menu-icon {
                font-size: 13px;
                width: auto;
            }

            .main {
                margin-left: 0;
                padding: 23px 15px;
            }

            .topbar {
                gap: 10px;
                align-items: flex-start;
                margin-bottom: 23px;
            }

            h1 {
                font-size: 22px;
            }

            .profile {
                display: none;
            }

            .panel {
                padding: 17px;
                border-radius: 13px;
            }

            .panel-heading {
                align-items: flex-start;
                flex-direction: column;
            }

            .search {
                flex-wrap: wrap;
            }

            .footer {
                padding-top: 25px;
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

        <nav>
            <a href="{{ url('/dashboard') }}"
               class="menu {{ request()->is('dashboard') ? 'active' : '' }}">
                <span class="menu-icon">⌂</span>
                Dashboard
            </a>

            <a href="{{ url('/pelanggan') }}"
               class="menu {{ request()->is('pelanggan*') ? 'active' : '' }}">
                <span class="menu-icon">♙</span>
                Pelanggan
            </a>

            <a href="{{ route('layanan.index') }}"
               class="menu {{ request()->routeIs('layanan.*') ? 'active' : '' }}">
                <span class="menu-icon">✧</span>
                Layanan
            </a>

            <a href="{{ url('/transaksi') }}"
               class="menu {{ request()->is('transaksi*') ? 'active' : '' }}">
                <span class="menu-icon">▤</span>
                Transaksi
            </a>

            <a href="{{ url('/pembayaran') }}"
               class="menu {{ request()->is('pembayaran*') ? 'active' : '' }}">
                <span class="menu-icon">▣</span>
                Pembayaran
            </a>

            <a href="{{ url('/laporan') }}"
               class="menu {{ request()->is('laporan*') ? 'active' : '' }}">
                <span class="menu-icon">▥</span>
                Laporan
            </a>
        </nav>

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
                ✓ {{ session('success') }}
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
            &copy; {{ date('Y') }} Laundry Berkah. All rights reserved.
        </footer>

    </main>

</body>
</html>
