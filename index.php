<?php include 'includes/header.php'; ?>

<div class="hero-section">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-6 col-md-8 col-sm-11">

        <!-- Card Kalkulator Start -->
        <div class="calc-card">
          <div class="calc-header text-center">
            <div class="calc-icon mb-3">
              <i class="bi bi-calculator-fill"></i>
            </div>
            <h1 class="calc-title">KALKULATOR</h1>
            <p class="calc-subtitle">Hitung bilangan dengan mudah & cepat</p>
          </div>
        <!-- Card Kalkulator End -->


          <!-- Input Form -->
          <div class="calc-body">
            <form id="calcForm" method="GET" action="">

              <!-- Bilangan 1 -->
              <div class="input-group-custom mb-4">
                <label class="input-label">
                  <span class="label-number">①</span> Bilangan Pertama
                </label>
                <input type="number" name="bil1" id="bil1" class="input-field" 
                       placeholder="Masukkan angka..." step="any"
                       value="<?= isset($_GET['bil1']) ? htmlspecialchars($_GET['bil1']) : '' ?>">
              </div>

              <!-- Operator Selector -->
              <div class="operator-section mb-4">
                <label class="input-label">⚙️ Pilih Operasi</label>
                <div class="operator-grid">
                  <label class="op-btn <?= (!isset($_GET['op']) || $_GET['op'] == 'tambah') ? 'active' : '' ?>">
                    <input type="radio" name="op" value="tambah" 
                           <?= (!isset($_GET['op']) || $_GET['op'] == 'tambah') ? 'checked' : '' ?>>
                    <span class="op-symbol">+</span>
                    <span class="op-name">Tambah</span>
                  </label>
                  <label class="op-btn <?= (isset($_GET['op']) && $_GET['op'] == 'kurang') ? 'active' : '' ?>">
                    <input type="radio" name="op" value="kurang"
                           <?= (isset($_GET['op']) && $_GET['op'] == 'kurang') ? 'checked' : '' ?>>
                    <span class="op-symbol">−</span>
                    <span class="op-name">Kurang</span>
                  </label>
                  <label class="op-btn <?= (isset($_GET['op']) && $_GET['op'] == 'kali') ? 'active' : '' ?>">
                    <input type="radio" name="op" value="kali"
                           <?= (isset($_GET['op']) && $_GET['op'] == 'kali') ? 'checked' : '' ?>>
                    <span class="op-symbol">×</span>
                    <span class="op-name">Kali</span>
                  </label>
                  <label class="op-btn <?= (isset($_GET['op']) && $_GET['op'] == 'bagi') ? 'active' : '' ?>">
                    <input type="radio" name="op" value="bagi"
                           <?= (isset($_GET['op']) && $_GET['op'] == 'bagi') ? 'checked' : '' ?>>
                    <span class="op-symbol">÷</span>
                    <span class="op-name">Bagi</span>
                  </label>
                </div>
              </div>

              <!-- Bilangan 2 -->
              <div class="input-group-custom mb-4">
                <label class="input-label">
                  <span class="label-number">②</span> Bilangan Kedua
                </label>
                <input type="number" name="bil2" id="bil2" class="input-field"
                       placeholder="Masukkan angka..." step="any"
                       value="<?= isset($_GET['bil2']) ? htmlspecialchars($_GET['bil2']) : '' ?>">
              </div>

              <!-- Tombol Hitung -->
              <button type="submit" class="btn-hitung w-100">
                <i class="bi bi-lightning-charge-fill me-2"></i>
                HITUNG SEKARANG
              </button>

            </form>

            <!-- Hasil -->
            <?php if (isset($_GET['bil1']) && isset($_GET['bil2']) && $_GET['bil1'] !== '' && $_GET['bil2'] !== ''): ?>
              <?php include 'includes/hitung.php'; ?>
            <?php endif; ?>

            <!-- Tombol Reset -->
            <?php if (isset($_GET['bil1'])): ?>
            <a href="index.php" class="btn-reset w-100 mt-3 d-block text-center">
              <i class="bi bi-arrow-counterclockwise me-2"></i>Reset
            </a>
            <?php endif; ?>
          </div>
        </div>

        <!-- Info Cards
        <div class="row g-3 mt-2">
          <div class="col-4">
            <div class="info-chip text-center">
              <i class="bi bi-plus-circle"></i>
              <small>Penjumlahan</small>
            </div>
          </div>
          <div class="col-4">
            <div class="info-chip text-center">
              <i class="bi bi-dash-circle"></i>
              <small>Pengurangan</small>
            </div>
          </div>
          <div class="col-4">
            <div class="info-chip text-center">
              <i class="bi bi-x-circle"></i>
              <small>Perkalian</small>
            </div>
          </div>
        </div> -->

      </div>
    </div>
  </div>
</div>

<?php include 'includes/footer.php'; ?>