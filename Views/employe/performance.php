<?php require_once __DIR__ . '/../layouts/employe_header.php'; ?>

<div class="header-gradient d-flex justify-content-between align-items-center mb-4">
  <div>
    <h4 class="fw-bold mb-1" style="font-size:1.5rem"><i class="fas fa-chart-line me-2" style="color:#00B4D8"></i>Performance</h4>
    <p class="mb-0 opacity-75 small">Analyse de votre travail et des statuts des commandes traitées.</p>
  </div>
</div>

<div class="row g-3 mb-4">
  <?php
    $statusTotals = [];
    foreach ($performance as $entry) {
        $statusTotals[$entry['statut']] = (int) $entry['total'];
    }
    $total = array_sum($statusTotals);
  ?>
  <?php foreach ($statusTotals as $statut => $totalStatus): ?>
    <?php
      $label = htmlspecialchars($statut ?: 'Inconnu');
      
      $statusClass = 'status-en-attente';
      $iconColor = '#F4A261';
      $iconBg = 'rgba(244,162,97,.12)';
      if (stripos($statut, 'attente') !== false) {
        $statusClass = 'status-en-attente';
        $iconColor = '#F4A261';
        $iconBg = 'rgba(244,162,97,.12)';
      } elseif (stripos($statut, 'lavage') !== false) {
        $statusClass = 'status-en-lavage';
        $iconColor = '#006d8a';
        $iconBg = 'rgba(0,180,216,.12)';
      } elseif (stripos($statut, 'repassage') !== false) {
        $statusClass = 'status-en-repassage';
        $iconColor = '#5a1db5';
        $iconBg = 'rgba(90,29,181,.12)';
      } elseif (stripos($statut, 'prêt') !== false || stripos($statut, 'pret') !== false) {
        $statusClass = 'status-pret';
        $iconColor = '#1a7d3b';
        $iconBg = 'rgba(45,198,83,.12)';
      } elseif (stripos($statut, 'livré') !== false || stripos($statut, 'livre') !== false) {
        $statusClass = 'status-livre';
        $iconColor = '#1E3A5F';
        $iconBg = 'rgba(30,58,95,.1)';
      }
    ?>
    <div class="col-6 col-md-4">
      <div class="kpi">
        <div class="d-flex justify-content-between align-items-start mb-3">
          <div>
            <div class="label"><?= $label ?></div>
            <div class="value"><?= $totalStatus ?></div>
          </div>
          <div class="icon" style="background:<?= $iconBg ?>"><i class="fas fa-chart-line" style="color:<?= $iconColor ?>"></i></div>
        </div>
        <div class="text-muted small">Commandes de ce type</div>
      </div>
    </div>
  <?php endforeach; ?>
</div>

<div class="card border-0 shadow-sm rounded-4">
  <div class="card-header bg-white border-bottom px-4 py-3 rounded-top-4">
    <span class="fw-bold" style="color:#0D1B2A"><i class="fas fa-chart-bar me-2 text-muted"></i>Résumé</span>
  </div>
  <div class="card-body">
    <p class="mb-2 text-muted">Total de commandes traitées :</p>
    <h3 class="fw-bold"><?= $total ?></h3>
    <div class="progress" style="height:12px;border-radius:8px;">
      <div class="progress-bar bg-primary" role="progressbar" style="width:<?= $total ? 100 : 0 ?>%"></div>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/../layouts/employe_footer.php'; ?>
