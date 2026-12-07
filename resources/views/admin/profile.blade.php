@extends('layouts.admin')

@section('page-title', 'Data Akun & Profil Toko')

@section('content')
  <div class="title-wrapper pt-30 mb-20">
    <div class="row align-items-center">
      <div class="col-md-8">
        <h2>Profil &amp; Kontrol Toko</h2>
        <p class="text-muted mb-0">Informasi akses panel administrasi, status sistem, dan preferensi kerja lokal.</p>
      </div>
      <div class="col-md-4 text-md-end mt-2 mt-md-0">
        <div class="dashboard-breadcrumb">
          Dashboard <span class="sep">/</span> <span class="active">Profil</span>
        </div>
      </div>
    </div>
  </div>

  <div class="row">
    {{-- Kartu Identitas Admin --}}
    <div class="col-lg-4">
      <div class="card-style mb-30 text-center">
        <div class="mx-auto mb-3 d-flex align-items-center justify-content-center"
             style="width: 84px; height: 84px; border-radius: 50%; background: rgba(54, 92, 245, 0.12); color: #365cf5; font-size: 28px; font-weight: 700;">
          BA
        </div>
        <h5 class="mb-1" style="color: #1a2142; font-weight: 700;" id="display-admin-name">Admin Batik</h5>
        <p class="text-muted text-sm mb-3" id="display-admin-role">Super Administrator Toko</p>
        <span class="status-btn success-btn mb-4">Sesi Panel Aktif</span>

        <div class="border-top pt-3 text-start">
          <div class="d-flex justify-content-between py-2 border-bottom">
            <span class="text-muted text-sm">Mode Akses</span>
            <strong class="text-sm" style="color: #1a2142;">Direct Admin (Tanpa Login)</strong>
          </div>
          <div class="d-flex justify-content-between py-2 border-bottom">
            <span class="text-muted text-sm">Zona Waktu</span>
            <strong class="text-sm" style="color: #1a2142;">{{ config('app.timezone') }}</strong>
          </div>
          <div class="d-flex justify-content-between pt-2">
            <span class="text-muted text-sm">Waktu Server</span>
            <strong class="text-sm" style="color: #1a2142;">
    {{ now()->timezone('Asia/Jakarta')->format('d M Y, H:i') }}
</strong>
          </div>
        </div>
      </div>

      {{-- Pintasan Cepat --}}
      <div class="card-style mb-30">
        <h6 class="mb-3" style="color: #1a2142; font-weight: 600;">Pintasan Administrasi</h6>
        <div class="d-grid gap-2">
          <a href="{{ route('admin.admins.index') }}" class="main-btn light-btn btn-hover text-start d-flex justify-content-between align-items-center">
            <span><i class="lni lni-users me-2"></i> Kelola Daftar Admin</span>
            <i class="lni lni-chevron-right"></i>
          </a>
          <a href="{{ route('admin.audit-logs.index') }}" class="main-btn light-btn btn-hover text-start d-flex justify-content-between align-items-center">
            <span><i class="lni lni-shield me-2"></i> Cek Audit Log Sistem</span>
            <i class="lni lni-chevron-right"></i>
          </a>
          <a href="{{ route('index') }}" target="_blank" class="main-btn primary-btn btn-hover text-start d-flex justify-content-between align-items-center">
            <span><i class="lni lni-store me-2"></i> Pratinjau Toko Customer</span>
            <i class="lni lni-arrow-top-right"></i>
          </a>
        </div>
      </div>
    </div>

    {{-- Kolom Kanan: Info Teknis & Catatan Kerja Admin --}}
    <div class="col-lg-8">
      <div class="card-style mb-30">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <h6 class="mb-0" style="color: #1a2142; font-weight: 600;">Informasi Lingkungan Aplikasi</h6>
          <span class="badge bg-primary-subtle text-primary">Laravel {{ app()->version() }}</span>
        </div>
        <div class="alert alert-light border mb-4" style="font-size: 13.5px; color: #5d657b;">
          <i class="lni lni-information me-1 text-primary"></i>
          Panel admin saat ini dikonfigurasi tanpa autentikasi login. Pastikan akses URL panel hanya dibuka di perangkat internal toko.
        </div>

        <div class="row g-3">
          <div class="col-sm-6">
            <div class="p-3 rounded border bg-light">
              <small class="text-muted d-block mb-1">Nama Aplikasi</small>
              <strong style="color: #1a2142;">{{ config('app.name', 'Batik Store') }}</strong>
            </div>
          </div>
          <div class="col-sm-6">
            <div class="p-3 rounded border bg-light">
              <small class="text-muted d-block mb-1">Environment</small>
              <strong style="color: #1a2142;">{{ strtoupper(app()->environment()) }}</strong>
            </div>
          </div>
          <div class="col-sm-6">
            <div class="p-3 rounded border bg-light">
              <small class="text-muted d-block mb-1">Versi PHP</small>
              <strong style="color: #1a2142;">PHP {{ PHP_VERSION }}</strong>
            </div>
          </div>
          <div class="col-sm-6">
            <div class="p-3 rounded border bg-light">
              <small class="text-muted d-block mb-1">Status Katalog</small>
              <strong class="text-success">Online &amp; Tersinkronisasi</strong>
            </div>
          </div>
        </div>
      </div>

      {{-- Preferensi Tampilan & Catatan Shift Lokal --}}
      <div class="card-style mb-30">
        <h6 class="mb-1" style="color: #1a2142; font-weight: 600;">Preferensi &amp; Catatan Kerja Perangkat Ini</h6>
        <p class="text-muted text-sm mb-3">Tersimpan otomatis di browser perangkat ini untuk memudahkan pergantian shift admin.</p>

        <div class="row">
          <div class="col-md-6">
            <div class="input-style-1">
              <label for="local-admin-name">Nama Petugas Shift</label>
              <input id="local-admin-name" type="text" placeholder="Contoh: Rina - Admin Pagi" />
            </div>
          </div>
          <div class="col-md-6">
            <div class="input-style-1">
              <label for="local-admin-role">Jabatan / Divisi</label>
              <input id="local-admin-role" type="text" placeholder="Contoh: Operasional & Stok" />
            </div>
          </div>
          <div class="col-12">
            <div class="input-style-1">
              <label for="local-admin-notes">Catatan / Pengingat Operasional</label>
              <textarea id="local-admin-notes" rows="3" placeholder="Tulis pengingat restok motif tertentu atau pesanan prioritas..."></textarea>
            </div>
          </div>
        </div>

        <div class="d-flex align-items-center gap-3">
          <button type="button" id="save-local-profile" class="main-btn primary-btn btn-hover">Simpan Catatan Lokal</button>
          <span id="save-local-feedback" class="text-success text-sm" style="display: none;">
            <i class="lni lni-checkmark-circle"></i> Tersimpan di browser!
          </span>
        </div>
      </div>
    </div>
  </div>

  <script>
    (() => {
      const nameInput = document.getElementById('local-admin-name');
      const roleInput = document.getElementById('local-admin-role');
      const notesInput = document.getElementById('local-admin-notes');
      const displayName = document.getElementById('display-admin-name');
      const displayRole = document.getElementById('display-admin-role');
      const feedback = document.getElementById('save-local-feedback');

      const saved = JSON.parse(localStorage.getItem('batik_admin_local_profile') || '{}');
      if (saved.name) {
        nameInput.value = saved.name;
        displayName.textContent = saved.name;
      }
      if (saved.role) {
        roleInput.value = saved.role;
        displayRole.textContent = saved.role;
      }
      if (saved.notes) {
        notesInput.value = saved.notes;
      }

      document.getElementById('save-local-profile')?.addEventListener('click', () => {
        const payload = {
          name: nameInput.value.trim() || 'Admin Batik',
          role: roleInput.value.trim() || 'Super Administrator Toko',
          notes: notesInput.value,
        };
        localStorage.setItem('batik_admin_local_profile', JSON.stringify(payload));
        displayName.textContent = payload.name;
        displayRole.textContent = payload.role;
        feedback.style.display = 'inline';
        setTimeout(() => { feedback.style.display = 'none'; }, 2500);
      });
    })();
  </script>
@endsection