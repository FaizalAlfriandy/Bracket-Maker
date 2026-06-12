<?php
// Simple PHP config & routing
$page_title = "BracketForge – Free Bracket Maker";
$current_year = date('Y');

// Handle simple PHP form or future backend here
$message = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'create_bracket') {
        $tournament_name = htmlspecialchars(trim($_POST['tournament_name'] ?? ''));
        $num_players    = intval($_POST['num_players'] ?? 4);
        // Pass data to JS via JSON
        $bracket_data = json_encode([
            'name'       => $tournament_name,
            'numPlayers' => $num_players,
            'createdAt'  => date('Y-m-d H:i:s'),
        ]);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?= $page_title ?></title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet" />

    <!-- Font Awesome (icons) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />

    <!-- Main CSS -->
    <link rel="stylesheet" href="css/style.css" />
</head>
<body>

<!-- ═══════════════════════════════════════════
     NAVBAR
═══════════════════════════════════════════ -->
<nav class="navbar" id="navbar">
    <div class="nav-container">
        <!-- Logo / Brand -->
        <a href="#hero" class="nav-brand">
            <span class="brand-icon">
                <i class="fas fa-trophy"></i>
            </span>
            <span class="brand-text">Bracket<span class="brand-accent">Forge</span></span>
        </a>

        <!-- Desktop Nav Links -->
        <ul class="nav-links" id="navLinks">
            <li><a href="#hero" class="nav-link active">Home</a></li>
            <li><a href="#features" class="nav-link">Fitur</a></li>
            <li><a href="#why-us" class="nav-link">Kenapa Kami</a></li>
            <li><a href="#maker" class="nav-link">Bracket Maker</a></li>
        </ul>

        <!-- CTA Button -->
        <a href="#maker" class="btn btn-nav">
            <i class="fas fa-bolt"></i> Buat Bracket
        </a>

        <!-- Hamburger -->
        <button class="hamburger" id="hamburger" aria-label="Toggle menu">
            <span></span><span></span><span></span>
        </button>
    </div>
</nav>

<!-- ═══════════════════════════════════════════
     HERO / LANDING PAGE
═══════════════════════════════════════════ -->
<section class="hero" id="hero">
    <div class="hero-bg-shapes">
        <div class="shape shape-1"></div>
        <div class="shape shape-2"></div>
        <div class="shape shape-3"></div>
    </div>

    <div class="container hero-content">
        <div class="hero-text">
            <span class="hero-eyebrow">
                <i class="fas fa-star"></i> Gratis · Cepat · Tanpa Login
            </span>
            <h1 class="hero-title">
                Buat Bracket<br />
                Turnamen<br />
                <span class="title-gradient">Dalam Detik</span>
            </h1>
            <p class="hero-desc">
                BracketForge membantu kamu membuat bracket turnamen single-elimination
                dengan mudah. Tambah peserta, atur pertandingan, dan pantau hasilnya
                langsung dari browser — tanpa perlu login atau database.
            </p>
            <div class="hero-actions">
                <a href="#maker" class="btn btn-primary btn-lg">
                    <i class="fas fa-trophy"></i> Make Your Bracket
                </a>
                <a href="#features" class="btn btn-ghost btn-lg">
                    Lihat Fitur <i class="fas fa-arrow-down"></i>
                </a>
            </div>

            <!-- Stats row -->
            <div class="hero-stats">
                <div class="stat">
                    <span class="stat-num">100%</span>
                    <span class="stat-label">Gratis</span>
                </div>
                <div class="stat-divider"></div>
                <div class="stat">
                    <span class="stat-num">32</span>
                    <span class="stat-label">Maks Peserta</span>
                </div>
                <div class="stat-divider"></div>
                <div class="stat">
                    <span class="stat-num">0</span>
                    <span class="stat-label">Perlu Login</span>
                </div>
            </div>
        </div>

        <!-- Hero visual: mini bracket preview -->
        <div class="hero-visual" aria-hidden="true">
            <div class="bracket-preview">
                <div class="preview-header">
                    <i class="fas fa-trophy"></i> Turnamen Contoh
                </div>
                <div class="preview-rounds">
                    <!-- Round 1 -->
                    <div class="preview-round">
                        <span class="round-label">Semifinal</span>
                        <div class="preview-match">
                            <div class="p-slot winner"><i class="fas fa-user-circle"></i> Tim Alpha <span class="score">3</span></div>
                            <div class="p-slot"><i class="fas fa-user-circle"></i> Tim Beta <span class="score">1</span></div>
                        </div>
                        <div class="preview-match">
                            <div class="p-slot winner"><i class="fas fa-user-circle"></i> Tim Gamma <span class="score">2</span></div>
                            <div class="p-slot"><i class="fas fa-user-circle"></i> Tim Delta <span class="score">0</span></div>
                        </div>
                    </div>
                    <!-- Connectors -->
                    <div class="preview-connectors">
                        <svg viewBox="0 0 40 120" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M0 30 H20 V90 H0" stroke="var(--accent)" stroke-width="2" fill="none"/>
                            <path d="M20 60 H40" stroke="var(--accent)" stroke-width="2"/>
                        </svg>
                    </div>
                    <!-- Final -->
                    <div class="preview-round">
                        <span class="round-label">Final</span>
                        <div class="preview-match final-match">
                            <div class="p-slot champ"><i class="fas fa-crown"></i> Tim Alpha</div>
                            <div class="p-slot"><i class="fas fa-user-circle"></i> Tim Gamma</div>
                        </div>
                    </div>
                </div>
                <div class="preview-badge"><i class="fas fa-circle-check"></i> Live Update</div>
            </div>
        </div>
    </div>

    <a href="#features" class="scroll-hint" aria-label="Scroll ke bawah">
        <i class="fas fa-chevron-down"></i>
    </a>
</section>

<!-- ═══════════════════════════════════════════
     FEATURES / KEGUNAAN
═══════════════════════════════════════════ -->
<section class="features" id="features">
    <div class="container">
        <div class="section-header">
            <span class="section-eyebrow">Fitur Unggulan</span>
            <h2 class="section-title">Semua yang Kamu Butuhkan</h2>
            <p class="section-desc">Dirancang untuk kemudahan, dari turnamen kecil hingga kompetisi besar.</p>
        </div>

        <div class="features-grid">

            <!-- Card 1 -->
            <div class="feature-card" data-aos="fade-up">
                <div class="feature-icon icon-blue">
                    <i class="fas fa-diagram-project"></i>
                </div>
                <h3>Buat Bracket Sendiri</h3>
                <div class="feature-divider"></div>
                <p>Tambahkan peserta, buat matchup kustom, dan atur setiap ronde dengan mudah. Rancang bracket sesuai kebutuhanmu dan pantau progresnya dari awal hingga akhir.</p>
                <ul class="feature-list">
                    <li><i class="fas fa-check"></i> Hingga 32 peserta</li>
                    <li><i class="fas fa-check"></i> Edit nama kapan saja</li>
                    <li><i class="fas fa-check"></i> Seeding otomatis</li>
                </ul>
            </div>

            <!-- Card 2 -->
            <div class="feature-card" data-aos="fade-up" data-aos-delay="100">
                <div class="feature-icon icon-orange">
                    <i class="fas fa-bolt"></i>
                </div>
                <h3>Update Skor Instan</h3>
                <div class="feature-divider"></div>
                <p>Perbarui skor pertandingan secara langsung. Pemenang otomatis maju ke ronde berikutnya tanpa perlu reload halaman — semua berjalan di browser.</p>
                <ul class="feature-list">
                    <li><i class="fas fa-check"></i> Klik untuk update skor</li>
                    <li><i class="fas fa-check"></i> Pemenang maju otomatis</li>
                    <li><i class="fas fa-check"></i> Undo / reset mudah</li>
                </ul>
            </div>

            <!-- Card 3 -->
            <div class="feature-card" data-aos="fade-up" data-aos-delay="200">
                <div class="feature-icon icon-green">
                    <i class="fas fa-desktop"></i>
                </div>
                <h3>Untuk Semua Layar</h3>
                <div class="feature-divider"></div>
                <p>Tampilkan dan bagikan bracket-mu di mana saja, di perangkat apa pun. Buka di desktop, tablet, atau HP — tampilan tetap bersih dan mudah diikuti.</p>
                <ul class="feature-list">
                    <li><i class="fas fa-check"></i> Responsive design</li>
                    <li><i class="fas fa-check"></i> Print-friendly</li>
                    <li><i class="fas fa-check"></i> Tampil jelas di proyektor</li>
                </ul>
            </div>

            <!-- Card 4 -->
            <div class="feature-card" data-aos="fade-up" data-aos-delay="300">
                <div class="feature-icon icon-purple">
                    <i class="fas fa-shuffle"></i>
                </div>
                <h3>Acak & Reset</h3>
                <div class="feature-divider"></div>
                <p>Gunakan fitur shuffle untuk mengacak posisi peserta secara adil. Reset bracket kapan saja untuk memulai turnamen baru tanpa kehilangan daftar peserta.</p>
                <ul class="feature-list">
                    <li><i class="fas fa-check"></i> Shuffle peserta</li>
                    <li><i class="fas fa-check"></i> Reset score only</li>
                    <li><i class="fas fa-check"></i> Full reset bracket</li>
                </ul>
            </div>

        </div>
    </div>
</section>

<!-- ═══════════════════════════════════════════
     WHY US
═══════════════════════════════════════════ -->
<section class="why-us" id="why-us">
    <div class="container">
        <div class="why-inner">
            <div class="why-text">
                <span class="section-eyebrow light">Mengapa BracketForge?</span>
                <h2 class="section-title">Mengapa Menggunakan<br/>Bracket Web Ini?</h2>
                <p class="why-lead">
                    Bracket bukan sekadar cara mengatur pertandingan — ia adalah jantung dari setiap event kompetitif.
                    Dengan BracketForge, membuat, melacak, dan menampilkan progres turnamen menjadi jauh lebih mudah.
                </p>

                <div class="why-list">
                    <div class="why-item">
                        <div class="why-icon"><i class="fas fa-rocket"></i></div>
                        <div class="why-content">
                            <h4>Pembuatan Bracket Instan</h4>
                            <p>Bangun bracket turnamen lengkap dalam hitungan detik. Pilih jumlah peserta, masukkan nama, dan bracket terstruktur langsung terbentuk — tanpa software rumit atau setup yang memakan waktu.</p>
                        </div>
                    </div>
                    <div class="why-item">
                        <div class="why-icon"><i class="fas fa-sliders"></i></div>
                        <div class="why-content">
                            <h4>Sepenuhnya Adaptif</h4>
                            <p>Setiap event punya ritmenya sendiri. Kustomisasi bracket dengan format single elimination, lacak menang/kalah, dan atur tie-breaker sesuai kebutuhanmu.</p>
                        </div>
                    </div>
                    <div class="why-item">
                        <div class="why-icon"><i class="fas fa-palette"></i></div>
                        <div class="why-content">
                            <h4>Desain Bersih & Profesional</h4>
                            <p>Bracket BracketForge dirancang agar mudah dibaca dan diikuti. Lupakan chart yang berantakan — turnamenmu akan tampil rapi, terorganisir, dan mudah dimengerti sekilas pandang.</p>
                        </div>
                    </div>
                    <div class="why-item">
                        <div class="why-icon"><i class="fas fa-gamepad"></i></div>
                        <div class="why-content">
                            <h4>Cocok untuk Aktivitas Apa Pun</h4>
                            <p>Baik itu esports, liga olahraga, kompetisi akademis, tantangan kantor, atau game casual — BracketForge beradaptasi sempurna dengan skala dan gaya event-mu.</p>
                        </div>
                    </div>
                    <div class="why-item">
                        <div class="why-icon"><i class="fas fa-lock-open"></i></div>
                        <div class="why-content">
                            <h4>Tidak perlu Login dan Akun</h4>
                            <p>Langsung pakai tanpa perlu daftar. Semua data disimpan sementara di browser — privasi terjaga, akses instan, tanpa kerumitan backend.</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="why-cta-box">
                <div class="cta-card">
                    <i class="fas fa-trophy cta-trophy"></i>
                    <h3>Siap Menggelar Turnamen?</h3>
                    <p>Coba BracketForge sekarang dan berikan struktur, kejelasan, serta keseruan yang layak untuk event-mu.</p>
                    <a href="#maker" class="btn btn-primary btn-lg full-width">
                        <i class="fas fa-plus-circle"></i> Buat Bracket Sekarang
                    </a>
                    <div class="cta-tags">
                        <span><i class="fas fa-check-circle"></i> 100% Gratis</span>
                        <span><i class="fas fa-check-circle"></i> Tanpa Login</span>
                        <span><i class="fas fa-check-circle"></i> Langsung Jalan</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ═══════════════════════════════════════════
     BRACKET MAKER APP
═══════════════════════════════════════════ -->
<section class="maker-section" id="maker">
    <div class="container">
        <div class="section-header">
            <span class="section-eyebrow">Bracket Maker</span>
            <h2 class="section-title">Buat Bracket Turnamenmu</h2>
            <p class="section-desc">Isi form di bawah, tambahkan peserta, lalu generate bracket-mu!</p>
        </div>

        <!-- Step 1: Setup Form -->
        <div class="maker-card" id="stepSetup">
            <div class="maker-steps">
                <div class="step active" data-step="1"><span>1</span> Setup</div>
                <div class="step-line"></div>
                <div class="step" data-step="2"><span>2</span> Peserta</div>
                <div class="step-line"></div>
                <div class="step" data-step="3"><span>3</span> Bracket</div>
            </div>

            <form id="bracketSetupForm" class="setup-form" method="POST" action="">
                <input type="hidden" name="action" value="create_bracket" />

                <div class="form-group">
                    <label for="tournamentName">Nama Turnamen <span class="required">*</span></label>
                    <input type="text" id="tournamentName" name="tournament_name"
                           placeholder="Contoh: Turnamen Badminton HUT RI 2025"
                           required maxlength="60" />
                    <span class="form-hint">Maks. 60 karakter</span>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="numPlayers">Jumlah Peserta <span class="required">*</span></label>
                        <select id="numPlayers" name="num_players">
                            <option value="4">4 Peserta</option>
                            <option value="8" selected>8 Peserta</option>
                            <option value="16">16 Peserta</option>
                            <option value="32">32 Peserta</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="tournamentType">Format</label>
                        <select id="tournamentType" name="tournament_type">
                            <option value="single">Single Elimination</option>
                        </select>
                    </div>
                </div>

                <button type="button" class="btn btn-primary btn-lg" id="goToPlayers">
                    Lanjut — Tambah Peserta <i class="fas fa-arrow-right"></i>
                </button>
            </form>
        </div>

        <!-- Step 2: Players Input -->
        <div class="maker-card hidden" id="stepPlayers">
            <div class="maker-steps">
                <div class="step done" data-step="1"><span><i class="fas fa-check"></i></span> Setup</div>
                <div class="step-line active"></div>
                <div class="step active" data-step="2"><span>2</span> Peserta</div>
                <div class="step-line"></div>
                <div class="step" data-step="3"><span>3</span> Bracket</div>
            </div>

            <div class="players-header">
                <h3 id="playersTitle">Masukkan Nama 8 Peserta</h3>
                <button type="button" class="btn btn-outline btn-sm" id="shuffleBtn">
                    <i class="fas fa-shuffle"></i> Acak Urutan
                </button>
            </div>

            <div class="players-grid" id="playersGrid">
                <!-- Generated by JS -->
            </div>

            <div class="maker-actions">
                <button type="button" class="btn btn-ghost" id="backToSetup">
                    <i class="fas fa-arrow-left"></i> Kembali
                </button>
                <button type="button" class="btn btn-primary btn-lg" id="generateBracket">
                    <i class="fas fa-diagram-project"></i> Generate Bracket!
                </button>
            </div>
        </div>

        <!-- Step 3: Bracket Display -->
        <div class="maker-card hidden" id="stepBracket">
            <div class="maker-steps">
                <div class="step done" data-step="1"><span><i class="fas fa-check"></i></span> Setup</div>
                <div class="step-line active"></div>
                <div class="step done" data-step="2"><span><i class="fas fa-check"></i></span> Peserta</div>
                <div class="step-line active"></div>
                <div class="step active" data-step="3"><span>3</span> Bracket</div>
            </div>

            <div class="bracket-toolbar">
                <div class="bracket-title-display">
                    <i class="fas fa-trophy"></i>
                    <span id="bracketTitleDisplay">Nama Turnamen</span>
                </div>
                <div class="toolbar-actions">
                    <button type="button" class="btn btn-outline btn-sm" id="resetScoresBtn">
                        <i class="fas fa-rotate-left"></i> Reset Skor
                    </button>
                    <button type="button" class="btn btn-outline btn-sm" id="newBracketBtn">
                        <i class="fas fa-plus"></i> Baru
                    </button>
                    <button type="button" class="btn btn-outline btn-sm" id="printBracketBtn">
                        <i class="fas fa-print"></i> Print
                    </button>
                </div>
            </div>

            <!-- Bracket Canvas -->
            <div class="bracket-scroll-container">
                <div class="bracket-canvas" id="bracketCanvas">
                    <!-- Generated by JS -->
                </div>
            </div>

            <!-- Champion display -->
            <div class="champion-box hidden" id="championBox">
                <div class="champion-inner">
                    <i class="fas fa-crown champion-crown"></i>
                    <h3>Juara Turnamen</h3>
                    <p class="champion-name" id="championName">—</p>
                    <p class="champion-tournament" id="championTournament"></p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ═══════════════════════════════════════════
     FOOTER
═══════════════════════════════════════════ -->
<footer class="footer">
    <div class="container footer-inner">
        <div class="footer-brand">
            <span class="brand-icon"><i class="fas fa-trophy"></i></span>
            <span class="brand-text">Bracket<span class="brand-accent">Forge</span></span>
        </div>
        <p class="footer-copy">
            &copy; <?= $current_year ?> BracketForge. Dibuat oleh M. Faizal Alfriandy
        </p>
        <p class="footer-note">Semua data bersifat sementara di browser.</p>
    </div>
</footer>

<!-- Pass PHP data to JS -->
<?php if (!empty($bracket_data)): ?>
<script>
    window.__PHP_BRACKET_DATA__ = <?= $bracket_data ?>;
</script>
<?php endif; ?>

<!-- Main JS -->
<script src="js/app.js"></script>
</body>
</html>
