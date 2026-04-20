<?php
/**
 * Logika perhitungan kalkulator
 * Dipanggil dari index.php saat form di-submit
 */

$bil1   = floatval($_GET['bil1']);
$bil2   = floatval($_GET['bil2']);
$op     = isset($_GET['op']) ? $_GET['op'] : 'tambah';
$hasil  = null;
$error  = null;
$opSimbol = '';
$opNama   = '';

// Operasi
include_once 'operations/operasi.php';
$result = hitungBilangan($bil1, $bil2, $op);

$hasil    = $result['hasil'];
$error    = $result['error'];
$opSimbol = $result['simbol'];
$opNama   = $result['nama'];

// Format angka (hilangkan trailing zero)
$formatHasil = ($hasil !== null) ? rtrim(rtrim(number_format($hasil, 10, '.', ','), '0'), '.') : null;
$formatBil1  = rtrim(rtrim(number_format($bil1, 10, '.', ','), '0'), '.');
$formatBil2  = rtrim(rtrim(number_format($bil2, 10, '.', ','), '0'), '.');
?>

<div class="hasil-section mt-4">
  <div class="hasil-divider">
    <span>HASIL</span>
  </div>

  <?php if ($error): ?>
    <!-- Error -->
    <div class="alert-custom alert-danger-custom">
      <i class="bi bi-exclamation-triangle-fill me-2"></i>
      <?= htmlspecialchars($error) ?>
    </div>

  <?php else: ?>
    <!-- Persamaan -->
    <div class="equation-box">
      <span class="eq-num"><?= $formatBil1 ?></span>
      <span class="eq-op"><?= $opSimbol ?></span>
      <span class="eq-num"><?= $formatBil2 ?></span>
      <span class="eq-op">=</span>
      <span class="eq-result"><?= $formatHasil ?></span>
    </div>

    <!-- Badge operasi -->
    <div class="text-center mt-2">
      <span class="op-badge">
        <i class="bi bi-check-circle-fill me-1"></i>
        <?= $opNama ?>
      </span>
    </div>

  <?php endif; ?>
</div>