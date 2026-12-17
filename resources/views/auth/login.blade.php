<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login Admin — Talamau Press.id</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Playfair+Display:wght@700;800&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="{{ asset('css/style.css') }}" />
  <style>
    .auth-wrapper {
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      background: var(--bg);
    }
    .auth-main {
      flex: 1;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 40px 20px;
    }
    .auth-card {
      width: 100%;
      max-width: 420px;
      background: var(--surface);
      border: 1px solid var(--border);
      border-radius: 12px;
      padding: 32px 28px;
      box-shadow: 0 12px 30px rgba(15, 23, 42, 0.06);
    }
    .auth-header {
      text-align: center;
      margin-bottom: 24px;
    }
    .auth-header .brand {
      align-items: center;
      margin-bottom: 14px;
    }
    .auth-header h1 {
      font-family: 'Playfair Display', Georgia, serif;
      font-size: 1.45rem;
      margin-bottom: 6px;
    }
    .auth-header p {
      font-size: 0.86rem;
      color: var(--muted);
    }
    .auth-form .form-row {
      margin-bottom: 14px;
    }
    .auth-form label {
      display: block;
      font-size: 0.84rem;
      font-weight: 600;
      margin-bottom: 5px;
      color: var(--text);
    }
    .auth-form input[type="email"],
    .auth-form input[type="password"] {
      width: 100%;
      padding: 10px 12px;
      border: 1px solid var(--border);
      border-radius: 8px;
      font-family: inherit;
      font-size: 0.92rem;
      transition: border-color 0.15s ease;
    }
    .auth-form input[type="email"]:focus,
    .auth-form input[type="password"]:focus {
      outline: none;
      border-color: var(--primary);
    }
    .auth-alert {
      background: #fee2e2;
      color: #991b1b;
      padding: 10px 12px;
      border-radius: 8px;
      font-size: 0.84rem;
      margin-bottom: 16px;
    }
    .auth-footer {
      text-align: center;
      margin-top: 20px;
      padding-top: 16px;
      border-top: 1px solid var(--border);
      font-size: 0.84rem;
    }
    .auth-footer a {
      color: var(--primary-dark);
      font-weight: 600;
    }
    .auth-footer a:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>
  <div class="auth-wrapper">
    <div class="topbar">
      <div class="container topbar-inner">
        <div class="topbar-left">
          <span>Portal Redaksi <strong>Talamau Press.id</strong></span>
        </div>
        <div class="topbar-right">
          <a href="{{ route('home') }}" style="color:#fde68a; font-weight:600;">&larr; Kembali ke Beranda</a>
        </div>
      </div>
    </div>

    <main class="auth-main">
      <div class="auth-card">
        <div class="auth-header">
          <a href="{{ route('home') }}" class="brand">
            <span class="brand-name">Talamau Press.id</span>
            <span class="brand-sub">Berani Menguji, Jujur Menyampaikan.</span>
          </a>
          <h1>Login Redaksi</h1>
          <p>Masuk dengan akun admin untuk menerbitkan atau mengelola berita.</p>
        </div>

        @if($errors->any())
          <div class="auth-alert">
            {{ $errors->first() }}
          </div>
        @endif

        <form action="{{ route('login') }}" method="POST" class="auth-form">
          @csrf
          <div class="form-row">
            <label for="email">Email</label>
            <input
              type="email"
              id="email"
              name="email"
              value="{{ old('email') }}"
              required
              autofocus
              autocomplete="email"
              placeholder="admin@sunshine.local"
            />
          </div>

          <div class="form-row">
            <label for="password">Kata Sandi</label>
            <input
              type="password"
              id="password"
              name="password"
              required
              autocomplete="current-password"
              placeholder="Masukkan kata sandi"
            />
          </div>

          <div class="form-row checkbox-row">
            <label>
              <input type="checkbox" name="remember" value="1" @checked(old('remember')) />
              Ingat sesi saya
            </label>
          </div>

          <button type="submit" class="btn-primary">Masuk</button>
        </form>

        <div class="auth-footer">
          <a href="{{ route('home') }}">&larr; Kembali ke Portal Berita</a>
        </div>
      </div>
    </main>

    <footer class="site-footer" style="padding-top: 0;">
      <div class="footer-bottom">
        <div class="container">
          &copy; 2026 Talamau Press.id. Seluruh hak cipta dilindungi.
        </div>
      </div>
    </footer>
  </div>
</body>
</html>
