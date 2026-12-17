<!DOCTYPE html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <title>@yield('page-title', 'Dashboard') | Admin Ruang</title>
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/lineicons.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/materialdesignicons.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/main.css') }}" />
    <style>
      body {
        background-color: #f8f9fb;
      }

      /* Logo Brand Sidebar ala PlainAdmin */
      .sidebar-nav-wrapper .navbar-logo a {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        font-size: 20px;
        color: #1a2142;
      }
      .sidebar-nav-wrapper .navbar-logo .brand-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 34px;
        height: 34px;
        border-radius: 9px;
        background: #365cf5;
        color: #fff;
        font-size: 17px;
      }

      /* Logout Link */
      .sidebar-nav .nav-item .sidebar-logout {
        display: flex;
        align-items: center;
        width: 100%;
        padding: 10px 25px;
        color: #5d657b;
        font-size: 14px;
        font-weight: 500;
        text-align: left;
        text-decoration: none;
        transition: color 0.2s ease;
      }
      .sidebar-nav .nav-item .sidebar-logout:hover {
        color: #eb5757;
      }
      .sidebar-nav .nav-item .sidebar-logout .icon {
        margin-right: 12px;
        font-size: 18px;
      }

      /* Navbar Atas ala PlainAdmin */
      .header {
        background: #fff;
        border-bottom: 1px solid #efefef;
        padding: 16px 0;
      }
      .header .header-search {
        position: relative;
        width: 280px;
        margin-left: 16px;
      }
      .header .header-search input {
        width: 100%;
        height: 42px;
        padding: 0 16px 0 42px;
        border: 1px solid #efefef;
        border-radius: 8px;
        background: #f8f9fb;
        font-size: 13.5px;
        color: #1a2142;
        transition: all 0.2s ease;
      }
      .header .header-search input:focus {
        outline: none;
        background: #fff;
        border-color: #365cf5;
      }
      .header .header-search i {
        position: absolute;
        left: 15px;
        top: 50%;
        transform: translateY(-50%);
        color: #8a93a8;
        font-size: 15px;
      }
      .header-icon-btn {
        position: relative;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: #f8f9fb;
        border: 1px solid #efefef;
        color: #1a2142;
        text-decoration: none;
        transition: all 0.2s ease;
      }
      .header-icon-btn:hover {
        border-color: #365cf5;
        color: #365cf5;
      }
      .header-icon-btn .notif-dot {
        position: absolute;
        top: 8px;
        right: 9px;
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #eb5757;
      }
      .header-profile-box {
        display: flex;
        align-items: center;
        gap: 10px;
        text-decoration: none;
        padding-left: 6px;
      }
      .header-profile-avatar {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: rgba(54, 92, 245, 0.12);
        color: #365cf5;
        font-weight: 700;
        font-size: 15px;
      }
      .header-profile-info h6 {
        margin: 0;
        font-size: 13.5px;
        font-weight: 600;
        color: #1a2142;
      }
      .header-profile-info span {
        display: block;
        font-size: 11.5px;
        color: #8a93a8;
      }

      /* Global Card & Form Polish agar senada dengan Dashboard */
      .card-style {
        border: 1px solid #efefef !important;
        border-radius: 10px !important;
        box-shadow: 0 10px 30px rgba(26, 33, 66, 0.03) !important;
      }
      .title-wrapper h2 {
        color: #1a2142;
        font-size: 25px;
        font-weight: 700;
      }
      .dashboard-breadcrumb {
        color: #5d657b;
        font-size: 13.5px;
      }
      .dashboard-breadcrumb span.sep {
        padding: 0 6px;
        color: #8a93a8;
      }
      .dashboard-breadcrumb span.active {
        color: #365cf5;
        font-weight: 500;
      }
    </style>
  </head>
  <body>
    <aside class="sidebar-nav-wrapper">
      <div class="navbar-logo">
        <a href="{{ route('admin.dashboard') }}" class="fw-bold">
          <span class="brand-badge"><i class="lni lni-layers"></i></span>
          <span>Admin<span style="color: #365cf5;">Ruang    </span></span>
        </a>
      </div>
      <nav class="sidebar-nav" aria-label="Navigasi admin">
        <ul id="sidebar-menu-list">
          <li class="nav-item nav-item-has-children">
            <a href="#0" class="{{ request()->routeIs('admin.dashboard') ? '' : 'collapsed' }}" data-bs-toggle="collapse" data-bs-target="#admin-dashboard" aria-controls="admin-dashboard" aria-expanded="{{ request()->routeIs('admin.dashboard') ? 'true' : 'false' }}">
              <span class="icon"><i class="lni lni-dashboard"></i></span>
              <span class="text">Dashboard</span>
            </a>
            <ul id="admin-dashboard" class="collapse dropdown-nav {{ request()->routeIs('admin.dashboard') ? 'show' : '' }}">
              <li><a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">Ringkasan</a></li>
            </ul>
          </li>

          @php($salesOpen = request()->routeIs('admin.orders.*', 'admin.payments.*', 'admin.customers.*'))
          <li class="nav-item nav-item-has-children">
            <a href="#0" class="{{ $salesOpen ? '' : 'collapsed' }}" data-bs-toggle="collapse" data-bs-target="#admin-sales" aria-controls="admin-sales" aria-expanded="{{ $salesOpen ? 'true' : 'false' }}">
              <span class="icon"><i class="lni lni-cart"></i></span>
              <span class="text">Penjualan</span>
            </a>
            <ul id="admin-sales" class="collapse dropdown-nav {{ $salesOpen ? 'show' : '' }}">
              <li><a href="{{ route('admin.orders.index') }}" class="{{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">Pesanan</a></li>
              <li><a href="{{ route('admin.payments.index') }}" class="{{ request()->routeIs('admin.payments.*') ? 'active' : '' }}">Pembayaran</a></li>
              <li><a href="{{ route('admin.customers.index') }}" class="{{ request()->routeIs('admin.customers.*') ? 'active' : '' }}">Pelanggan</a></li>
            </ul>
          </li>

          @php($productsOpen = request()->routeIs('admin.products.*', 'admin.categories.*'))
          <li class="nav-item nav-item-has-children">
            <a href="#0" class="{{ $productsOpen ? '' : 'collapsed' }}" data-bs-toggle="collapse" data-bs-target="#admin-products" aria-controls="admin-products" aria-expanded="{{ $productsOpen ? 'true' : 'false' }}">
              <span class="icon"><i class="lni lni-package"></i></span>
              <span class="text">Produk &amp; Stok</span>
            </a>
            <ul id="admin-products" class="collapse dropdown-nav {{ $productsOpen ? 'show' : '' }}">
              <li><a href="{{ route('admin.products.index') }}" class="{{ request()->routeIs('admin.products.*') ? 'active' : '' }}">Produk</a></li>
              <li><a href="{{ route('admin.categories.index') }}" class="{{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">Kategori</a></li>
            </ul>
          </li>

          @php($contentOpen = request()->routeIs('admin.pages.*', 'admin.articles.*', 'admin.banners.*', 'admin.testimonials.*'))
          <li class="nav-item nav-item-has-children">
            <a href="#0" class="{{ $contentOpen ? '' : 'collapsed' }}" data-bs-toggle="collapse" data-bs-target="#admin-pages" aria-controls="admin-pages" aria-expanded="{{ $contentOpen ? 'true' : 'false' }}">
              <span class="icon"><i class="lni lni-files"></i></span>
              <span class="text">Halaman</span>
            </a>
            <ul id="admin-pages" class="collapse dropdown-nav {{ $contentOpen ? 'show' : '' }}">
              <li><a href="{{ route('admin.pages.index') }}" class="{{ request()->routeIs('admin.pages.*') ? 'active' : '' }}">Halaman Statis</a></li>
              <!-- <li><a href="{{ route('admin.articles.index') }}" class="{{ request()->routeIs('admin.articles.*') ? 'active' : '' }}">Artikel</a></li> -->
              <li><a href="{{ route('admin.banners.index') }}" class="{{ request()->routeIs('admin.banners.*') ? 'active' : '' }}">Banner</a></li>
              <li><a href="{{ route('admin.testimonials.index') }}" class="{{ request()->routeIs('admin.testimonials.*') ? 'active' : '' }}">Feedback &amp; Testimoni</a></li>
            </ul>
          </li>

          <li class="nav-item nav-item-has-children">
            <a href="#0" class="{{ request()->routeIs('admin.audit-logs.*') ? '' : 'collapsed' }}" data-bs-toggle="collapse" data-bs-target="#admin-audit" aria-controls="admin-audit" aria-expanded="{{ request()->routeIs('admin.audit-logs.*') ? 'true' : 'false' }}">
              <span class="icon"><i class="lni lni-shield"></i></span>
              <span class="text">Audit Log</span>
            </a>
            <ul id="admin-audit" class="collapse dropdown-nav {{ request()->routeIs('admin.audit-logs.*') ? 'show' : '' }}">
              <li><a href="{{ route('admin.audit-logs.index') }}" class="{{ request()->routeIs('admin.audit-logs.*') ? 'active' : '' }}">Aktivitas Sistem</a></li>
            </ul>
          </li>

          <li class="nav-item nav-item-has-children">
            <a href="#0" class="{{ request()->routeIs('admin.admins.*') ? '' : 'collapsed' }}" data-bs-toggle="collapse" data-bs-target="#admin-settings" aria-controls="admin-settings" aria-expanded="{{ request()->routeIs('admin.admins.*') ? 'true' : 'false' }}">
              <span class="icon"><i class="lni lni-cog"></i></span>
              <span class="text">Pengaturan</span>
            </a>
            <ul id="admin-settings" class="collapse dropdown-nav {{ request()->routeIs('admin.admins.*') ? 'show' : '' }}">
              <li><a href="{{ route('admin.admins.index') }}" class="{{ request()->routeIs('admin.admins.*') ? 'active' : '' }}">Admin</a></li>
            </ul>
          </li>

          @php($profileOpen = request()->routeIs('admin.profile*', 'admin.password*'))
          <li class="nav-item nav-item-has-children">
            <a href="#0" class="{{ $profileOpen ? '' : 'collapsed' }}" data-bs-toggle="collapse" data-bs-target="#admin-profile" aria-controls="admin-profile" aria-expanded="{{ $profileOpen ? 'true' : 'false' }}">
              <span class="icon"><i class="lni lni-user"></i></span>
              <span class="text">Profil</span>
            </a>
            <ul id="admin-profile" class="collapse dropdown-nav {{ $profileOpen ? 'show' : '' }}">
              <li><a href="{{ route('admin.profile') }}" class="{{ request()->routeIs('admin.profile*') ? 'active' : '' }}">Data Akun</a></li>
              <li><a href="{{ route('admin.password') }}" class="{{ request()->routeIs('admin.password*') ? 'active' : '' }}">Ubah Password</a></li>
            </ul>
          </li>

          <li class="nav-item mt-2">
            <form action="{{ route('admin.logout') }}" class="sidebar-logout" method="POST">
                @csrf
                <button type="submit" style="background: none; border: none; padding: 0; color: inherit; font: inherit; cursor: pointer; display: flex; align-items: center; width: 100%;">
                    <span class="icon"><i class="lni lni-exit"></i></span>
                    <span class="text">Lihat Toko / Keluar</span>
                </button>
            </form>
          </li>
        </ul>
      </nav>
    </aside>
    <div class="overlay"></div>

    <main class="main-wrapper">
      <header class="header">
        <div class="container-fluid">
          <div class="row align-items-center">
            <div class="col">
              <div class="header-left d-flex align-items-center">
                <div class="menu-toggle-btn">
                  <button id="menu-toggle" class="main-btn primary-btn btn-hover" type="button" style="border-radius: 8px; padding: 9px 16px;">
                    <i class="lni lni-chevron-left me-1"></i> Menu
                  </button>
                </div>
                <div class="header-search d-none d-md-block">
                  <i class="lni lni-search-alt"></i>
                  <input type="text" id="quick-sidebar-search" placeholder="Cari menu admin..." aria-label="Cari menu admin" />
                </div>
              </div>
            </div>
            <div class="col-auto">
              <div class="d-flex align-items-center gap-3">
                <a href="{{ route('admin.orders.index') }}" class="header-icon-btn" title="Pesanan Baru">
                  <i class="lni lni-alarm"></i>
                  <span class="notif-dot"></span>
                </a>
                <a href="{{ route('index') }}" target="_blank" class="header-icon-btn" title="Buka Toko Customer">
                  <img src="{{ asset('assets/images/icons/eye.svg') }}" alt="Buka Toko Customer" width="18" height="18" />
                </a>
                <a href="{{ route('admin.profile') }}" class="header-profile-box">
                  <div class="header-profile-avatar">BA</div>
                  <div class="header-profile-info d-none d-sm-block">
                    @auth
                        <h6>{{ auth()->user()->name }}</h6>
                        <span>
                            @if (auth()->user()->is_superadmin)
                                Superadmin
                            @else
                                Admin
                            @endif
                        </span>
                    @endauth

                  </div>
                </a>
              </div>
            </div>
          </div>
        </div>
      </header>

      <section class="section">
        <div class="container-fluid">
          @yield('content')
        </div>
      </section>
    </main>

    <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/js/main.js') }}"></script>
    <script>
      // Pencarian cepat menu sidebar
      document.getElementById('quick-sidebar-search')?.addEventListener('input', function (e) {
        const q = e.target.value.toLowerCase().trim();
        document.querySelectorAll('#sidebar-menu-list > li.nav-item').forEach((item) => {
          const text = item.innerText.toLowerCase();
          item.style.display = text.includes(q) ? '' : 'none';
        });
      });
    </script>
  </body>
</html>
