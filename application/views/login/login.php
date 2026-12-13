<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title><?php echo $title; ?></title>
  <meta content="width=device-width, initial-scale=1" name="viewport">
  <?php if(!empty($site) && !empty($site->icon)): ?>
  <link rel="icon" type="image/png" href="<?php echo base_url('assets/upload/images/'.$site->icon); ?>">
  <?php endif; ?>
  <!-- Google Font: Inter -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap">
  <!-- Font Awesome 6 -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    :root {
      --brand: #e65540;
      --brand-hover: #c04232;
      --brand-light: #fde2dd;
      --gray-100: #f1f5f9;
      --gray-200: #e2e8f0;
      --gray-500: #64748b;
      --gray-700: #334155;
      --gray-800: #1a1a1a;
      --white: #ffffff;
      --radius: 16px;
      --shadow: 0 24px 48px -12px rgba(192, 66, 50, 0.35);
    }

    * { box-sizing: border-box; margin: 0; padding: 0; }

    body {
      font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 1.5rem 1rem;
      background: linear-gradient(135deg, #fdf0ee 0%, var(--brand-light) 45%, #fde8e3 100%);
      color: var(--gray-800);
    }

    .login-card {
      display: grid;
      grid-template-columns: 42% 58%;
      width: 100%;
      max-width: 920px;
      background: var(--white);
      border-radius: var(--radius);
      box-shadow: var(--shadow);
      overflow: hidden;
    }

    /* Panel brand (mengikuti warna logo T-Store) */
    .brand-panel {
      background: linear-gradient(160deg, var(--brand) 0%, var(--brand-hover) 100%);
      color: var(--white);
      padding: 2.5rem 2rem;
      display: flex;
      flex-direction: column;
      justify-content: center;
      gap: 1.25rem;
    }

    .brand-logo {
      display: flex;
      align-items: center;
      gap: 0.75rem;
      font-size: 1.5rem;
      font-weight: 800;
      letter-spacing: -0.01em;
    }

    .brand-logo .logo-icon {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      width: 3rem;
      height: 3rem;
      border-radius: 0.85rem;
      background: rgba(255, 255, 255, 0.18);
      font-size: 1.35rem;
      flex: 0 0 auto;
    }

    .brand-logo .logo-icon-img {
      width: 3rem;
      height: 3rem;
      object-fit: contain;
      border-radius: 0.85rem;
      background: rgba(255, 255, 255, 0.18);
      padding: 0.35rem;
      flex: 0 0 auto;
    }

    .brand-panel h1 {
      font-size: 1.65rem;
      font-weight: 800;
      line-height: 1.25;
    }

    .brand-panel > p {
      font-size: 0.95rem;
      line-height: 1.6;
      opacity: 0.92;
    }

    .brand-features {
      list-style: none;
      display: flex;
      flex-direction: column;
      gap: 0.7rem;
      font-size: 0.9rem;
      font-weight: 500;
    }

    .brand-features li {
      display: flex;
      align-items: center;
      gap: 0.65rem;
    }

    .brand-features i {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      width: 1.75rem;
      height: 1.75rem;
      border-radius: 50%;
      background: rgba(255, 255, 255, 0.18);
      font-size: 0.8rem;
      flex: 0 0 auto;
    }

    /* Panel form */
    .form-panel {
      padding: 2.5rem;
    }

    .form-panel h2 {
      font-size: 1.5rem;
      font-weight: 800;
      margin-bottom: 0.4rem;
    }

    .form-panel .form-subtitle {
      color: var(--gray-500);
      font-size: 0.92rem;
      margin-bottom: 1.5rem;
    }

    .alert {
      padding: 0.8rem 1rem;
      border-radius: 10px;
      font-size: 0.88rem;
      margin-bottom: 1rem;
      border: 1px solid transparent;
    }

    .alert p { margin: 0; }
    .alert-warning { background: #fef3c7; border-color: #fde68a; color: #92400e; }
    .alert-danger { background: #fee2e2; border-color: #fecaca; color: #991b1b; }
    .alert-success { background: #dcfce7; border-color: #bbf7d0; color: #166534; }

    .form-group {
      margin-bottom: 1.15rem;
    }

    .form-group label {
      display: block;
      font-size: 0.85rem;
      font-weight: 600;
      color: var(--gray-700);
      margin-bottom: 0.45rem;
    }

    .input-wrap {
      position: relative;
    }

    .input-wrap > i {
      position: absolute;
      left: 1rem;
      top: 50%;
      transform: translateY(-50%);
      color: var(--gray-500);
      font-size: 0.95rem;
      pointer-events: none;
    }

    .input-wrap .form-control {
      width: 100%;
      height: 48px;
      padding: 0 1rem 0 2.75rem;
      font-family: inherit;
      font-size: 1rem;
      color: var(--gray-800);
      background: #fafafa;
      border: 1px solid var(--gray-200);
      border-radius: 10px;
      transition: border-color 0.2s, box-shadow 0.2s, background 0.2s;
    }

    .input-wrap .form-control:focus {
      outline: none;
      background: var(--white);
      border-color: var(--brand);
      box-shadow: 0 0 0 3px var(--brand-light);
    }

    .remember-row {
      display: flex;
      align-items: center;
      gap: 0.5rem;
      margin-bottom: 1.4rem;
      font-size: 0.88rem;
      color: var(--gray-700);
      cursor: pointer;
    }

    .remember-row input {
      width: 1.05rem;
      height: 1.05rem;
      accent-color: var(--brand);
      cursor: pointer;
    }

    .btn-login {
      width: 100%;
      height: 50px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 0.6rem;
      font-family: inherit;
      font-size: 1rem;
      font-weight: 700;
      color: var(--white);
      background: var(--brand);
      border: none;
      border-radius: 10px;
      cursor: pointer;
      transition: background 0.2s, transform 0.15s;
    }

    .btn-login:hover {
      background: var(--brand-hover);
      transform: translateY(-1px);
    }

    .btn-login:active { transform: translateY(0); }

    .login-footer {
      margin-top: 1.5rem;
      text-align: center;
      font-size: 0.8rem;
      color: var(--gray-500);
    }

    /* Mobile: panel brand menyusut di atas form */
    @media (max-width: 768px) {
      .login-card { grid-template-columns: 1fr; max-width: 480px; }

      .brand-panel {
        padding: 1.5rem;
        gap: 0.85rem;
      }

      .brand-panel h1 { font-size: 1.25rem; }
      .brand-panel > p, .brand-features { display: none; }

      .form-panel { padding: 1.75rem 1.5rem; }
    }

    @media (max-width: 420px) {
      body { padding: 0.75rem; }
      .form-panel { padding: 1.5rem 1.25rem; }
      .form-panel h2 { font-size: 1.3rem; }
    }
  </style>
</head>
<body>
  <div class="login-card">
    <div class="brand-panel">
      <div class="brand-logo">
        <?php if(!empty($site) && !empty($site->icon)): ?>
        <img class="logo-icon-img" src="<?php echo base_url('assets/upload/images/'.$site->icon); ?>" alt="<?php echo !empty($site->namaweb) ? html_escape($site->namaweb) : 'T-Store'; ?>">
        <?php else: ?>
        <span class="logo-icon"><i class="fas fa-store"></i></span>
        <?php endif; ?>
        <span><?php echo !empty($site) && !empty($site->namaweb) ? html_escape($site->namaweb) : 'T-Store Singkawang'; ?></span>
      </div>
      <h1>Panel Administrator</h1>
      <p>Kelola toko, produk, transaksi, dan promosi T-Store dari satu tempat.</p>
      <ul class="brand-features">
        <li><i class="fas fa-box"></i> Kelola Produk &amp; Kategori</li>
        <li><i class="fas fa-cart-shopping"></i> Pantau Transaksi</li>
        <li><i class="fas fa-tags"></i> Atur Diskon &amp; Voucher</li>
      </ul>
    </div>

    <div class="form-panel">
      <h2>Masuk Admin</h2>
      <p class="form-subtitle">Masukkan username dan password Anda untuk melanjutkan.</p>

      <?php
        // Notifikasi error validasi
        echo validation_errors('<div class="alert alert-danger">','</div>');

        // Notifikasi gagal login
        if($this->session->flashdata('warning')){
          echo '<div class="alert alert-warning">';
          echo $this->session->flashdata('warning');
          echo '</div>';
        }
        // Notifikasi logout
        if($this->session->flashdata('sukses')){
          echo '<div class="alert alert-success">';
          echo $this->session->flashdata('sukses');
          echo '</div>';
        }
        // Form Open Login
        echo form_open(base_url('login'));
      ?>
        <div class="form-group">
          <label for="username">Username</label>
          <div class="input-wrap">
            <i class="fas fa-user"></i>
            <input type="text" class="form-control" id="username" name="username" placeholder="Username" autocomplete="username" required>
          </div>
        </div>
        <div class="form-group">
          <label for="password">Password</label>
          <div class="input-wrap">
            <i class="fas fa-lock"></i>
            <input type="password" class="form-control" id="password" name="password" placeholder="Password" autocomplete="current-password" required>
          </div>
        </div>

        <label class="remember-row">
          <input type="checkbox"> Ingatkan Saya
        </label>

        <button type="submit" class="btn-login"><i class="fas fa-right-to-bracket"></i> Masuk</button>
      <?php echo form_close(); ?>

      <p class="login-footer">&copy; <?php echo date('Y'); ?> T-Store Singkawang</p>
    </div>
  </div>
</body>
</html>
