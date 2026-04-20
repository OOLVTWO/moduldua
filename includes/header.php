<!DOCTYPE html>
<html lang="id" data-theme="dark">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kalkulator Bilangan | PHP Project</title>
  <meta name="description" content="Kalkulator PHP sederhana untuk melakukan operasi matematika dasar dengan tampilan modern.">

  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <!-- Devicon — brand icons (PHP, Bootstrap, JS, CSS) -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/devicons/devicon@latest/devicon.min.css">
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Space+Mono:wght@400;700&family=Nunito:wght@400;600;700;800;900&display=swap" rel="stylesheet">
  <!-- Custom CSS -->
  <link href="assets/css/style.css" rel="stylesheet">

  <!-- Apply saved theme ASAP to avoid flash -->
  <script>
    (function () {
      const saved = localStorage.getItem('phpcalc-theme') || 'dark';
      document.documentElement.setAttribute('data-theme', saved);
    })();
  </script>
</head>
<body>

  <!-- Navbar -->
  <nav class="navbar navbar-custom px-4 py-3">
    <div class="container-fluid">
      <!-- Brand -->
      <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="index.php">
        <i class="bi bi-grid-3x3-gap-fill text-accent"></i>
        <span>PHP<span class="text-accent">Calc</span></span>
      </a>

      <!-- Right side: version badge + theme dropdown -->
      <div class="d-flex align-items-center gap-3">
        <span class="badge-version">v1.0</span>

        <!-- Theme Dropdown -->
        <div class="dropdown theme-dropdown">
          <button
            class="btn btn-theme-toggle dropdown-toggle"
            type="button"
            id="themeDropdown"
            data-bs-toggle="dropdown"
            aria-expanded="false"
            title="Ganti Tema"
          >
            <span class="theme-icon-wrap">
              <i class="bi bi-moon-stars-fill theme-icon-dark"></i>
              <i class="bi bi-sun-fill theme-icon-light"></i>
            </span>
            <span class="theme-label-text">Tema</span>
            <i class="bi bi-chevron-down theme-caret"></i>
          </button>
          <ul class="dropdown-menu dropdown-menu-end theme-menu" aria-labelledby="themeDropdown">
            <li class="theme-menu-header">
              <small><i class="bi bi-palette2 me-1"></i> Pilih Tampilan</small>
            </li>
            <li>
              <button class="theme-option" id="themeDark" onclick="setTheme('dark')">
                <span class="theme-option-icon dark-icon">
                  <i class="bi bi-moon-stars-fill"></i>
                </span>
                <span class="theme-option-info">
                  <span class="theme-option-name">Mode Gelap</span>
                  <span class="theme-option-desc">Nyaman di mata, hemat daya</span>
                </span>
                <i class="bi bi-check2 theme-check"></i>
              </button>
            </li>
            <li>
              <button class="theme-option" id="themeLight" onclick="setTheme('light')">
                <span class="theme-option-icon light-icon">
                  <i class="bi bi-sun-fill"></i>
                </span>
                <span class="theme-option-info">
                  <span class="theme-option-name">Mode Terang</span>
                  <span class="theme-option-desc">Jernih dan bersih</span>
                </span>
                <i class="bi bi-check2 theme-check"></i>
              </button>
            </li>
          </ul>
        </div>
      </div>
    </div>
  </nav>