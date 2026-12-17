<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Talamau Press.id — Berani Menguji, Jujur Menyampaikan.</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Playfair+Display:wght@700;800&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="{{ asset('css/style.css') }}" />
</head>
<body>
  @php
    $navCategories = [
        ['label' => 'Beranda', 'value' => 'Semua'],
        ['label' => 'Info Tuahbasamo', 'value' => 'Info Tuahbasamo'],
        ['label' => 'Ekonomi', 'value' => 'Ekonomi'],
        ['label' => 'Hukum', 'value' => 'Hukum'],
        ['label' => 'Politik', 'value' => 'Politik'],
        ['label' => 'Sastra', 'value' => 'Sastra'],
        ['label' => 'Opini', 'value' => 'Opini'],
        ['label' => 'Tokoh', 'value' => 'Tokoh'],
    ];
    $rubrikFeatures = [
        'Politik',
        'Investigasi',
        'Hukum',
        'Ekonomi',
        'Lingkungan',
        'Humaniora',
        'Perspektif',
        'Sastra',
    ];
    $allFormCategories = [
        'Info Tuahbasamo',
        'Ekonomi',
        'Hukum',
        'Politik',
        'Sastra',
        'Opini',
        'Tokoh',
        'Investigasi',
        'Lingkungan',
        'Humaniora',
        'Perspektif',
    ];
    $defaultImage = 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=900&q=80';
    $tickerItems = $articles->take(3);
    if ($tickerItems->isEmpty()) {
        $tickerItems = $featured->take(3);
    }
  @endphp

  <!-- Top Bar -->
  <div class="topbar">
    <div class="container topbar-inner">
      <div class="topbar-left">
        <span id="live-date">Memuat tanggal...</span>
        <span class="divider">&bull;</span>
        <span>Pasaman Barat, Sumbar: <strong>29&deg;C Cerah Berawan</strong></span>
      </div>
      <div class="topbar-right" style="display:flex; align-items:center; gap:8px;">
        @if(auth()->check() && auth()->user()->role === 'admin')
          <button type="button" class="btn-admin-open" id="btn-open-admin" title="Kelola Berita">
            + Kelola Berita
          </button>
          <button type="button" class="btn-admin-open" id="btn-open-admin-account" style="background:#0284c7;" title="Kelola Akun Admin">
            Kelola Admin
          </button>
          <form action="{{ route('logout') }}" method="POST" style="display:inline;">
            @csrf
            <button type="submit" class="btn-admin-open" style="background:#334155;" title="Keluar">
              Logout
            </button>
          </form>
        @elseif(auth()->check())
          <form action="{{ route('logout') }}" method="POST" style="display:inline;">
            @csrf
            <button type="submit" class="btn-admin-open" style="background:#334155;" title="Keluar">
              Logout
            </button>
          </form>
        @else
          <a href="{{ route('login') }}" style="color:#cbd5e1; font-size:0.78rem; font-weight:500;">
            Login Admin
          </a>
        @endif
      </div>
    </div>
  </div>

  <!-- Header & Navbar -->
  <header class="site-header">
    <div class="container header-inner">
      <a href="{{ route('home') }}" class="brand" id="brand-home">
        <span class="brand-name">Talamau Press.id</span>
        <span class="brand-sub">Berani Menguji, Jujur Menyampaikan.</span>
      </a>
      <button type="button" class="btn-icon" id="btn-open-search" aria-label="Cari berita">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <circle cx="11" cy="11" r="8"></circle>
          <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
        </svg>
        <span>Cari</span>
      </button>
    </div>

    <!-- Menu Navigasi Utama -->
    <nav class="navbar" aria-label="Navigasi Utama">
      <div class="container nav-inner" id="category-nav">
        @foreach($navCategories as $nav)
          @php
            $isNavActive = $nav['value'] === 'Semua'
                ? in_array($category, ['Semua', 'Beranda'])
                : $category === $nav['value'];
          @endphp
          <a
            href="{{ $nav['value'] === 'Semua' ? route('home') : route('home', ['category' => $nav['value']]) }}"
            class="nav-link {{ $isNavActive ? 'active' : '' }}"
          >
            {{ $nav['label'] }}
          </a>
        @endforeach
      </div>
    </nav>

    <!-- Sub-bar Rubrik / Fitur -->
    <div class="rubrik-bar" aria-label="Rubrik dan Fitur">
      <div class="container rubrik-inner">
        <span class="rubrik-label">Rubrik &amp; Fitur:</span>
        @foreach($rubrikFeatures as $rubrik)
          <a
            href="{{ route('home', ['category' => $rubrik]) }}"
            class="rubrik-link {{ $category === $rubrik ? 'active' : '' }}"
          >
            {{ $rubrik }}
          </a>
        @endforeach
      </div>
    </div>
  </header>

  <!-- Breaking News Ticker -->
  <div class="ticker-bar">
    <div class="container ticker-inner">
      <span class="ticker-label">TERKINI</span>
      <div class="ticker-track">
        <div class="ticker-content" id="ticker-content">
          @if($tickerItems->isNotEmpty())
            {{ $tickerItems->pluck('title')->implode('  •  ') }}
          @else
            Selamat datang di Talamau Press.id — Berani Menguji, Jujur Menyampaikan.
          @endif
        </div>
      </div>
    </div>
  </div>

  <!-- Main Content -->
  <main class="container main-layout">
    <!-- Left Primary Column -->
    <div class="primary-col">
      <!-- Hero Headline (khusus Beranda tanpa pencarian) -->
      @if(in_array($category, ['Semua', 'Beranda']) && empty($search) && $featured->isNotEmpty())
        @php
          $heroMain = $featured->first();
          $heroSides = $featured->slice(1, 2);
        @endphp
        <section class="hero-section" id="hero-section">
          <article class="hero-main" data-article-id="{{ $heroMain->id }}">
            <img src="{{ $heroMain->image ?: $defaultImage }}" alt="{{ $heroMain->title }}" loading="lazy" />
            <div class="hero-main-body">
              <span class="cat-badge">{{ $heroMain->category }}</span>
              <h1>{{ $heroMain->title }}</h1>
              <p>{{ $heroMain->excerpt }}</p>
              <div class="meta">{{ $heroMain->author }} &bull; {{ $heroMain->created_at?->format('d M Y') }}</div>
            </div>
          </article>
          <div class="hero-side">
            @foreach($heroSides as $side)
              <article class="hero-side-card" data-article-id="{{ $side->id }}">
                <img src="{{ $side->image ?: $defaultImage }}" alt="{{ $side->title }}" loading="lazy" />
                <div class="hero-side-body">
                  <span class="cat-badge">{{ $side->category }}</span>
                  <h3>{{ $side->title }}</h3>
                  <div class="meta">{{ $side->created_at?->format('d M Y') }}</div>
                </div>
              </article>
            @endforeach
          </div>
        </section>
      @endif

      <!-- Latest News Grid -->
      <section class="news-section">
        <div class="section-header">
          <h2 id="feed-title">
            @if($search !== '')
              Hasil Pencarian: &ldquo;{{ $search }}&rdquo;
            @elseif(!in_array($category, ['Semua', 'Beranda']))
              Berita {{ $category }}
            @else
              Berita Terbaru
            @endif
          </h2>
          <span class="article-count" id="article-count">
            {{ $articles->count() }} artikel
            @if($search !== '' || !in_array($category, ['Semua', 'Beranda']))
              &bull; <a href="{{ route('home') }}" style="color: var(--primary-dark); font-weight: 600;">Reset</a>
            @endif
          </span>
        </div>
        <div class="news-grid" id="news-grid">
          @forelse($articles as $article)
            <article class="news-card" data-article-id="{{ $article->id }}">
              <img src="{{ $article->image ?: $defaultImage }}" alt="{{ $article->title }}" loading="lazy" />
              <div class="news-card-body">
                <span class="cat-badge">{{ $article->category }}</span>
                <h3>{{ $article->title }}</h3>
                <p>{{ $article->excerpt }}</p>
                <div class="meta">{{ $article->author }} &bull; {{ $article->created_at?->format('d M Y') }}</div>
              </div>
            </article>
          @empty
            <p style="color:#64748b; grid-column: 1 / -1;">
              @if($search !== '')
                Tidak ada berita yang cocok dengan kata kunci &ldquo;{{ $search }}&rdquo;.
              @elseif(!in_array($category, ['Semua', 'Beranda']))
                Belum ada berita di rubrik {{ $category }}.
              @elseif(auth()->check() && auth()->user()->role === 'admin')
                Belum ada berita yang sesuai. Klik <strong>+ Kelola Berita</strong> di kanan atas untuk menambahkan berita pertama.
              @else
                Belum ada berita yang tersedia saat ini.
              @endif
            </p>
          @endforelse
        </div>
      </section>

      <!-- Special Section: Sorotan Rubrik & Laporan Mendalam (khusus Beranda) -->
      @if(in_array($category, ['Semua', 'Beranda']) && empty($search))
        <section class="minang-section">
          <div class="section-header">
            <h2>Sorotan Rubrik Talamau Press.id</h2>
            <span class="tag-pill">Investigasi &amp; Perspektif</span>
          </div>
          <div class="minang-grid" id="minang-grid">
            @forelse($rubrikHighlights as $item)
              <article class="minang-card" data-article-id="{{ $item->id }}">
                <img src="{{ $item->image ?: $defaultImage }}" alt="{{ $item->title }}" loading="lazy" />
                <h4>{{ $item->title }}</h4>
              </article>
            @empty
              <p class="meta" style="grid-column: 1 / -1;">Belum ada liputan di rubrik Investigasi, Perspektif, Humaniora, Lingkungan, Sastra, atau Opini.</p>
            @endforelse
          </div>
        </section>
      @endif
    </div>

    <!-- Right Sidebar -->
    <aside class="sidebar">
      <div class="widget">
        <h3 class="widget-title">Terpopuler</h3>
        <div class="trending-list" id="trending-list">
          @forelse($trending as $index => $item)
            <div class="trending-item" data-article-id="{{ $item->id }}">
              <div class="trending-num">{{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}</div>
              <div>
                <h4>{{ $item->title }}</h4>
                <div class="meta">{{ $item->category }} &bull; {{ number_format($item->views) }} dibaca</div>
              </div>
            </div>
          @empty
            <p class="meta">Belum ada berita terpopuler.</p>
          @endforelse
        </div>
      </div>

      <div class="widget newsletter-widget">
        <h3 class="widget-title">Buletin Talamau Press.id</h3>
        <p>Dapatkan rangkuman berita pilihan, liputan investigasi, dan perspektif terbaru langsung ke email Anda.</p>
        <form id="newsletter-form">
          <input type="email" id="newsletter-email" placeholder="nama@email.com" required />
          <button type="submit" class="btn-primary">Langganan Gratis</button>
        </form>
      </div>

      <div class="widget info-widget">
        <h3 class="widget-title">Info Redaksi</h3>
        <p><strong>Talamau Press.id</strong></p>
        <p><em>Berani Menguji, Jujur Menyampaikan.</em></p>
        <p>Pasaman Barat, Sumatera Barat</p>
        <p>Email: redaksi@talamaupress.id</p>
      </div>
    </aside>
  </main>

  <!-- Footer -->
  <footer class="site-footer">
    <div class="container footer-inner">
      <div>
        <div class="brand-name footer-brand">Talamau Press.id</div>
        <p class="footer-desc">Portal berita digital independen — <strong>Berani Menguji, Jujur Menyampaikan.</strong> Menyajikan kabar akurat, jernih, dan mendalam untuk masyarakat.</p>
      </div>
      <div class="footer-links">
        <h4>Rubrik &amp; Fitur</h4>
        <ul>
          @foreach($rubrikFeatures as $rubrik)
            <li><a href="{{ route('home', ['category' => $rubrik]) }}">{{ $rubrik }}</a></li>
          @endforeach
        </ul>
      </div>
      <div class="footer-links">
        <h4>Redaksi</h4>
        <p><strong>Talamau Press.id</strong><br />Berani Menguji, Jujur Menyampaikan.<br />Pasaman Barat, Sumatera Barat<br />Email: redaksi@talamaupress.id</p>
      </div>
    </div>
    <div class="footer-bottom">
      <div class="container">
        &copy; 2026 Talamau Press.id. Seluruh hak cipta dilindungi.
        @guest
          <span class="divider">&bull;</span>
          <a href="{{ route('login') }}" style="color:#94a3b8;">Login Admin</a>
        @endguest
      </div>
    </div>
  </footer>

  <!-- Modal Baca Artikel -->
  <div class="modal-backdrop" id="article-modal" hidden>
    <div class="modal-card modal-article">
      <button type="button" class="modal-close" id="close-article-modal" aria-label="Tutup">&times;</button>
      <div id="article-modal-body"></div>
    </div>
  </div>

  <!-- Modal Pencarian -->
  <div class="modal-backdrop" id="search-modal" hidden>
    <div class="modal-card modal-search">
      <form action="{{ route('home') }}" method="GET" class="search-header">
        @if(!in_array($category, ['Semua', 'Beranda']))
          <input type="hidden" name="category" value="{{ $category }}" />
        @endif
        <input
          type="text"
          id="search-input"
          name="q"
          value="{{ $search }}"
          placeholder="Cari berita Talamau Press.id, politik, hukum, opini..."
        />
        <button type="submit" class="btn-primary" style="width: auto;">Cari</button>
        <button type="button" class="modal-close static" id="close-search-modal" aria-label="Tutup">&times;</button>
      </form>
      <div class="search-results" id="search-results"></div>
    </div>
  </div>

  <!-- Modal Admin / Kelola Berita -->
  @if(auth()->check() && auth()->user()->role === 'admin')
  @php
    $isAdminAccountError = $errors->hasAny(['current_password', 'name', 'email', 'password']);
  @endphp
  <div class="modal-backdrop" id="admin-modal" @if(!$errors->any() || $isAdminAccountError) hidden @endif>
    <div class="modal-card modal-admin">
      <button type="button" class="modal-close" id="close-admin-modal" aria-label="Tutup">&times;</button>
      <h2>Kelola Berita — Talamau Press.id</h2>
      <p class="admin-note">Berita yang ditambahkan di sini akan langsung tersimpan ke database MySQL <code>sunshine_news</code>.</p>

      @if($errors->any() && !$isAdminAccountError)
        <div style="background:#fee2e2; color:#991b1b; padding:12px 14px; border-radius:8px; margin-bottom:14px; font-size:0.86rem;">
          <strong>Terjadi kesalahan validasi:</strong>
          <ul style="margin:6px 0 0 18px;">
            @foreach($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      @php
        $isEditingOld = old('_method') === 'PUT' && old('editing_article_id');
      @endphp

      <div id="adm-edit-banner" class="edit-mode-banner" @if(!$isEditingOld) hidden @endif>
        <strong>Mode Edit Berita</strong> — Kosongkan input gambar jika tidak ingin mengganti gambar saat ini.
      </div>

      <form
        id="admin-form"
        class="admin-form"
        action="{{ $isEditingOld ? url('/articles/'.old('editing_article_id')) : route('articles.store') }}"
        method="POST"
        enctype="multipart/form-data"
      >
        @csrf
        <input type="hidden" name="_method" id="adm-method-input" value="PUT" @if(!$isEditingOld) disabled @endif />
        <input type="hidden" name="editing_article_id" id="adm-editing-id" value="{{ old('editing_article_id') }}" @if(!$isEditingOld) disabled @endif />
        <div class="form-row">
          <label>Judul Berita
            <input
              type="text"
              id="adm-title"
              name="title"
              value="{{ old('title') }}"
              required
              placeholder="Contoh: Liputan Khusus Kebijakan Publik Daerah"
            />
          </label>
        </div>
        <div class="form-row two-col">
          <label>Kategori / Rubrik
            <select id="adm-category" name="category" required>
              @foreach($allFormCategories as $opt)
                <option value="{{ $opt }}" @selected(old('category') === $opt)>{{ $opt }}</option>
              @endforeach
            </select>
          </label>
          <label>Nama Reporter
            <input
              type="text"
              id="adm-author"
              name="author"
              value="{{ old('author', 'Redaksi Talamau Press') }}"
              required
              placeholder="Redaksi Talamau Press"
            />
          </label>
        </div>
        <div class="form-row two-col">
          <label>Upload Gambar Lokal (opsional, maks. 2 MB: JPG/PNG/WebP)
            <input
              type="file"
              id="adm-image-file"
              name="image_file"
              accept="image/jpeg,image/png,image/webp"
            />
          </label>
          <label>Atau URL Gambar (opsional)
            <input
              type="url"
              id="adm-image-url"
              name="image_url"
              value="{{ old('image_url') }}"
              placeholder="https://images.unsplash.com/..."
            />
          </label>
        </div>
        <div class="form-row">
          <label>Ringkasan Singkat
            <textarea
              id="adm-excerpt"
              name="excerpt"
              rows="2"
              required
              placeholder="1-2 kalimat ringkasan untuk kartu berita"
            >{{ old('excerpt') }}</textarea>
          </label>
        </div>
        <div class="form-row">
          <label>Isi Lengkap Berita
            <textarea
              id="adm-content"
              name="content"
              rows="5"
              required
              placeholder="Tulis paragraf berita Anda di sini..."
            >{{ old('content') }}</textarea>
          </label>
        </div>
        <div class="form-row checkbox-row">
          <label>
            <input type="checkbox" id="adm-featured" name="featured" value="1" @checked(old('featured')) />
            Jadikan Headline Utama
          </label>
        </div>
        <div class="admin-actions">
          <button type="submit" class="btn-primary" id="adm-submit-btn">
            {{ $isEditingOld ? 'Simpan Perubahan' : 'Terbitkan Berita' }}
          </button>
          <button type="button" class="btn-secondary" id="adm-cancel-edit" @if(!$isEditingOld) hidden @endif>
            Batal Edit
          </button>
        </div>
      </form>

      <div class="admin-list-wrap">
        <h3>Daftar Berita Saat Ini</h3>
        <div id="admin-article-list" class="admin-article-list">
          @forelse($adminArticles as $item)
            <div class="admin-article-item">
              <div>
                <strong>{{ $item->title }}</strong>
                <div class="meta">{{ $item->category }} &bull; {{ $item->created_at?->format('d M Y') }}</div>
              </div>
              <div class="admin-item-actions">
                <button type="button" class="btn-edit" data-edit-id="{{ $item->id }}">Edit</button>
                <form
                  action="{{ route('articles.destroy', $item) }}"
                  method="POST"
                  onsubmit="return confirm('Yakin ingin menghapus berita ini?');"
                >
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn-danger">Hapus</button>
                </form>
              </div>
            </div>
          @empty
            <p class="meta">Belum ada berita tersimpan.</p>
          @endforelse
        </div>
      </div>
    </div>
  </div>

  <!-- Modal Kelola Admin (Ganti Password & Tambah Admin Baru) -->
  <div class="modal-backdrop" id="admin-account-modal" @if(!$isAdminAccountError) hidden @endif>
    <div class="modal-card modal-admin">
      <button type="button" class="modal-close" id="close-admin-account-modal" aria-label="Tutup">&times;</button>
      <h2>Kelola Akun Admin</h2>
      <p class="admin-note">
        Masuk sebagai <strong>{{ auth()->user()->name }}</strong> ({{ auth()->user()->email }}).
      </p>

      @if($errors->any() && $isAdminAccountError)
        <div style="background:#fee2e2; color:#991b1b; padding:12px 14px; border-radius:8px; margin-bottom:16px; font-size:0.86rem;">
          <strong>Terjadi kesalahan validasi:</strong>
          <ul style="margin:6px 0 0 18px;">
            @foreach($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <!-- Ganti Password Saya -->
      <div class="admin-panel-section">
        <h3>Ganti Password Saya</h3>
        <form action="{{ route('admin.password.update') }}" method="POST" class="admin-form">
          @csrf
          @method('PUT')
          <div class="form-row">
            <label>Password Saat Ini
              <input
                type="password"
                name="current_password"
                required
                autocomplete="current-password"
                placeholder="Masukkan password saat ini"
              />
            </label>
          </div>
          <div class="form-row two-col">
            <label>Password Baru (min. 8 karakter)
              <input
                type="password"
                name="password"
                required
                minlength="8"
                autocomplete="new-password"
                placeholder="Minimal 8 karakter"
              />
            </label>
            <label>Konfirmasi Password Baru
              <input
                type="password"
                name="password_confirmation"
                required
                minlength="8"
                autocomplete="new-password"
                placeholder="Ulangi password baru"
              />
            </label>
          </div>
          <div class="admin-actions">
            <button type="submit" class="btn-primary">Simpan Password Baru</button>
          </div>
        </form>
      </div>

      <!-- Tambah Admin Baru -->
      <div class="admin-panel-section">
        <h3>Tambah Admin Baru</h3>
        <form action="{{ route('admin.users.store') }}" method="POST" class="admin-form">
          @csrf
          <div class="form-row two-col">
            <label>Nama Lengkap
              <input
                type="text"
                name="name"
                value="{{ old('name') }}"
                required
                maxlength="100"
                placeholder="Contoh: Redaktur Talamau"
              />
            </label>
            <label>Email Admin
              <input
                type="email"
                name="email"
                value="{{ old('email') }}"
                required
                maxlength="255"
                placeholder="redaktur@talamaupress.id"
              />
            </label>
          </div>
          <div class="form-row two-col">
            <label>Password (min. 8 karakter)
              <input
                type="password"
                name="password"
                required
                minlength="8"
                autocomplete="new-password"
                placeholder="Minimal 8 karakter"
              />
            </label>
            <label>Konfirmasi Password
              <input
                type="password"
                name="password_confirmation"
                required
                minlength="8"
                autocomplete="new-password"
                placeholder="Ulangi password"
              />
            </label>
          </div>
          <div class="admin-actions">
            <button type="submit" class="btn-primary">Tambah Admin</button>
          </div>
        </form>
      </div>

      <!-- Daftar Akun Admin -->
      <div class="admin-panel-section">
        <h3>Daftar Akun Admin ({{ $adminUsers->count() }})</h3>
        <div class="admin-article-list">
          @forelse($adminUsers as $admin)
            <div class="admin-article-item">
              <div>
                <strong>{{ $admin->name }}</strong>
                @if($admin->id === auth()->id())
                  <span class="admin-self-badge">Aktif</span>
                @endif
                <div class="meta">{{ $admin->email }}</div>
              </div>
              <span class="cat-badge">Admin</span>
            </div>
          @empty
            <p class="meta">Belum ada akun admin terdaftar.</p>
          @endforelse
        </div>
      </div>
    </div>
  </div>
  @endif

  <!-- Toast Notification -->
  <div class="toast" id="toast" hidden></div>

  <script>
    const DEFAULT_IMAGE = @json($defaultImage);
    const articles = @json($articles);
    const featuredArticles = @json($featured);
    const trendingArticles = @json($trending);
    const highlightArticles = @json($rubrikHighlights);
    const adminArticles = @json($adminArticles);

    const articleMap = new Map();
    [...articles, ...featuredArticles, ...trendingArticles, ...highlightArticles, ...adminArticles].forEach(item => {
      if (item && item.id) {
        articleMap.set(Number(item.id), item);
      }
    });

    function escapeHtml(text) {
      const div = document.createElement('div');
      div.textContent = text ?? '';
      return div.innerHTML;
    }

    function formatDate(dateString) {
      if (!dateString) return '';
      const date = new Date(dateString);
      if (Number.isNaN(date.getTime())) return dateString;
      return date.toLocaleDateString('id-ID', {
        day: '2-digit',
        month: 'short',
        year: 'numeric'
      });
    }

    function showToast(message) {
      const toast = document.getElementById('toast');
      toast.textContent = message;
      toast.hidden = false;
      clearTimeout(window.__toastTimer);
      window.__toastTimer = setTimeout(() => {
        toast.hidden = true;
      }, 3000);
    }

    function updateClock() {
      const el = document.getElementById('live-date');
      const now = new Date();
      const formatted = now.toLocaleDateString('id-ID', {
        weekday: 'long',
        day: 'numeric',
        month: 'long',
        year: 'numeric'
      });
      const time = now.toLocaleTimeString('id-ID', {
        hour: '2-digit',
        minute: '2-digit'
      });
      el.textContent = `${formatted} | ${time} WIB`;
    }

    function openArticleModal(id) {
      const article = articleMap.get(Number(id));
      if (!article) return;

      const body = document.getElementById('article-modal-body');
      const imageUrl = article.image || DEFAULT_IMAGE;
      const dateLabel = formatDate(article.created_at);

      body.innerHTML = `
        <span class="cat-badge">${escapeHtml(article.category)}</span>
        <h1 class="article-full-title">${escapeHtml(article.title)}</h1>
        <div class="meta">Oleh <strong>${escapeHtml(article.author || 'Redaksi Talamau Press')}</strong> &bull; ${escapeHtml(dateLabel)}</div>
        <img class="article-full-img" src="${escapeHtml(imageUrl)}" alt="${escapeHtml(article.title)}" />
        <div class="article-full-body">${article.content || ''}</div>
        <div class="article-actions">
          <button type="button" class="btn-secondary" id="btn-copy-link">Salin Tautan Artikel</button>
        </div>
      `;

      document.getElementById('article-modal').hidden = false;

      document.getElementById('btn-copy-link').addEventListener('click', () => {
        const shareUrl = `${window.location.href.split('#')[0]}#berita-${article.id}`;
        navigator.clipboard?.writeText(shareUrl).catch(() => {});
        showToast('Tautan artikel berhasil disalin!');
      });
    }

    // Bind click handler on all article cards
    document.querySelectorAll('[data-article-id]').forEach(el => {
      el.addEventListener('click', () => {
        openArticleModal(Number(el.dataset.articleId));
      });
    });

    // Close Article Modal
    document.getElementById('close-article-modal').addEventListener('click', () => {
      document.getElementById('article-modal').hidden = true;
    });

    // Search Modal
    const searchModal = document.getElementById('search-modal');
    const searchInput = document.getElementById('search-input');
    const searchResults = document.getElementById('search-results');

    document.getElementById('btn-open-search').addEventListener('click', () => {
      searchModal.hidden = false;
      searchInput.focus();
    });

    document.getElementById('close-search-modal').addEventListener('click', () => {
      searchModal.hidden = true;
    });

    searchInput.addEventListener('input', () => {
      const q = searchInput.value.trim().toLowerCase();
      if (!q) {
        searchResults.innerHTML = '';
        return;
      }
      const matches = Array.from(articleMap.values()).filter(a =>
        (a.title || '').toLowerCase().includes(q) ||
        (a.excerpt || '').toLowerCase().includes(q) ||
        (a.category || '').toLowerCase().includes(q)
      );
      if (matches.length === 0) {
        searchResults.innerHTML = `<p class="meta">Tekan Enter untuk mencari &ldquo;${escapeHtml(q)}&rdquo; di seluruh database.</p>`;
        return;
      }
      searchResults.innerHTML = matches.map(a => `
        <div class="search-result-item" data-search-id="${a.id}">
          <span class="cat-badge">${escapeHtml(a.category)}</span>
          <h4>${escapeHtml(a.title)}</h4>
          <div class="meta">${escapeHtml(formatDate(a.created_at))}</div>
        </div>
      `).join('');

      searchResults.querySelectorAll('[data-search-id]').forEach(item => {
        item.addEventListener('click', () => {
          searchModal.hidden = true;
          openArticleModal(Number(item.dataset.searchId));
        });
      });
    });

    // Admin Modal & Edit Mode
    const adminModal = document.getElementById('admin-modal');
    const btnOpenAdmin = document.getElementById('btn-open-admin');
    const btnCloseAdmin = document.getElementById('close-admin-modal');
    const adminForm = document.getElementById('admin-form');
    const admMethodInput = document.getElementById('adm-method-input');
    const admEditingId = document.getElementById('adm-editing-id');
    const admEditBanner = document.getElementById('adm-edit-banner');
    const admSubmitBtn = document.getElementById('adm-submit-btn');
    const admCancelEdit = document.getElementById('adm-cancel-edit');
    const storeArticleUrl = @json(route('articles.store'));
    const updateArticleBaseUrl = @json(url('/articles'));

    function htmlToPlainText(html) {
      if (!html) return '';
      const temp = document.createElement('div');
      temp.innerHTML = html;
      const paragraphs = temp.querySelectorAll('p');
      if (paragraphs.length > 0) {
        return Array.from(paragraphs)
          .map(p => (p.textContent || '').trim())
          .filter(Boolean)
          .join('\n\n');
      }
      return (temp.textContent || '').trim();
    }

    function resetAdminFormToCreate() {
      if (!adminForm) return;
      adminForm.action = storeArticleUrl;
      adminForm.reset();

      const legacyOpt = document.querySelector('#adm-category option[data-legacy-category="1"]');
      if (legacyOpt) {
        legacyOpt.remove();
      }

      document.getElementById('adm-author').value = 'Redaksi Talamau Press';
      document.getElementById('adm-featured').checked = false;
      admMethodInput.disabled = true;
      admEditingId.disabled = true;
      admEditingId.value = '';
      admEditBanner.hidden = true;
      admSubmitBtn.textContent = 'Terbitkan Berita';
      admCancelEdit.hidden = true;
    }

    function enterEditMode(articleId) {
      const article = articleMap.get(Number(articleId));
      if (!article || !adminForm) return;

      const titleInput = document.getElementById('adm-title');
      const categorySelect = document.getElementById('adm-category');
      const authorInput = document.getElementById('adm-author');
      const imageFileInput = document.getElementById('adm-image-file');
      const imageUrlInput = document.getElementById('adm-image-url');
      const excerptInput = document.getElementById('adm-excerpt');
      const contentInput = document.getElementById('adm-content');
      const featuredInput = document.getElementById('adm-featured');

      const existingLegacyOpt = categorySelect.querySelector('option[data-legacy-category="1"]');
      if (existingLegacyOpt) {
        existingLegacyOpt.remove();
      }

      const hasCategoryOption = Array.from(categorySelect.options).some(opt => opt.value === article.category);
      if (!hasCategoryOption && article.category) {
        const tempOpt = document.createElement('option');
        tempOpt.value = article.category;
        tempOpt.textContent = article.category;
        tempOpt.dataset.legacyCategory = '1';
        categorySelect.appendChild(tempOpt);
      }

      titleInput.value = article.title || '';
      categorySelect.value = article.category || categorySelect.options[0]?.value || '';
      authorInput.value = article.author || 'Redaksi Talamau Press';
      imageFileInput.value = '';
      imageUrlInput.value = '';
      excerptInput.value = article.excerpt || '';
      contentInput.value = htmlToPlainText(article.content || '');
      featuredInput.checked = Boolean(article.featured);

      adminForm.action = `${updateArticleBaseUrl}/${article.id}`;
      admMethodInput.disabled = false;
      admEditingId.disabled = false;
      admEditingId.value = String(article.id);
      admEditBanner.hidden = false;
      admSubmitBtn.textContent = 'Simpan Perubahan';
      admCancelEdit.hidden = false;

      const modalCard = adminModal.querySelector('.modal-card');
      if (modalCard) {
        modalCard.scrollTo({ top: 0, behavior: 'smooth' });
      }
      titleInput.focus();
    }

    if (adminModal && btnOpenAdmin && btnCloseAdmin) {
      btnOpenAdmin.addEventListener('click', () => {
        adminModal.hidden = false;
      });
      btnCloseAdmin.addEventListener('click', () => {
        adminModal.hidden = true;
      });

      if (admCancelEdit) {
        admCancelEdit.addEventListener('click', () => {
          resetAdminFormToCreate();
        });
      }

      document.querySelectorAll('[data-edit-id]').forEach(btn => {
        btn.addEventListener('click', () => {
          enterEditMode(Number(btn.dataset.editId));
        });
      });
    }

    // Admin Account Modal (Ganti Password & Tambah Admin Baru)
    const adminAccountModal = document.getElementById('admin-account-modal');
    const btnOpenAdminAccount = document.getElementById('btn-open-admin-account');
    const btnCloseAdminAccount = document.getElementById('close-admin-account-modal');
    if (adminAccountModal && btnOpenAdminAccount && btnCloseAdminAccount) {
      btnOpenAdminAccount.addEventListener('click', () => {
        adminAccountModal.hidden = false;
      });
      btnCloseAdminAccount.addEventListener('click', () => {
        adminAccountModal.hidden = true;
      });
    }

    // Newsletter Form
    document.getElementById('newsletter-form').addEventListener('submit', e => {
      e.preventDefault();
      const email = document.getElementById('newsletter-email').value.trim();
      if (!email) return;
      e.target.reset();
      showToast(`Terima kasih! ${email} terdaftar di Buletin Talamau Press.id.`);
    });

    // Close modals when clicking backdrop
    document.querySelectorAll('.modal-backdrop').forEach(backdrop => {
      backdrop.addEventListener('click', e => {
        if (e.target === backdrop) {
          backdrop.hidden = true;
        }
      });
    });

    // Open article automatically if URL hash contains #berita-{id}
    if (window.location.hash.startsWith('#berita-')) {
      const hashId = Number(window.location.hash.replace('#berita-', ''));
      if (articleMap.has(hashId)) {
        openArticleModal(hashId);
      }
    }

    @if(session('success'))
      showToast(@json(session('success')));
    @endif

    updateClock();
    setInterval(updateClock, 30000);
  </script>
</body>
</html>
