<?php require_once __DIR__ . '/../layouts/admin_header.php'; ?>

<div class="header-gradient d-flex justify-content-between align-items-center mb-4">
  <div>
    <h4 class="fw-bold mb-1" style="font-size:1.5rem"><i class="fas fa-chart-line me-2" style="color:#00B4D8"></i>Rapports</h4>
    <p class="mb-0 opacity-75 small">Visualisez les performances et l'activité du service.</p>
  </div>
  <div class="d-flex gap-2">
    <a href="index.php?action=admin-rapports" class="btn btn-sm fw-bold" style="background:rgba(255,255,255,.15);color:#fff;border-radius:12px;border:1px solid rgba(255,255,255,.2)">
      <i class="fas fa-sync-alt me-1"></i> Actualiser
    </a>
  </div>
</div>

<!-- KPI -->
<div class="row g-3 mb-4">
  <div class="col-6 col-xl-3">
    <div class="card border-0 shadow-sm rounded-4">
      <div class="card-body">
        <div class="d-flex align-items-center justify-content-between mb-3">
          <span class="text-muted fw-semibold text-uppercase" style="font-size:.72rem;letter-spacing:.8px">Commandes</span>
          <div class="rounded-3 d-flex align-items-center justify-content-center" style="width:40px;height:40px;background:rgba(233,196,106,.18)">
            <i class="fas fa-clipboard-list" style="color:#E9C46A"></i>
          </div>
        </div>
        <div class="fw-bold mb-1" style="font-size:2rem;color:#0D1B2A"><?= (int) ($total_commandes ?? 0) ?></div>
        <div class="text-muted small">Commandes enregistrées</div>
      </div>
      <div class="card-footer border-0 rounded-bottom-4 p-0">
        <div class="rounded-bottom-4" style="height:4px;background:#E9C46A"></div>
      </div>
    </div>
  </div>
  <div class="col-6 col-xl-3">
    <div class="card border-0 shadow-sm rounded-4">
      <div class="card-body">
        <div class="d-flex align-items-center justify-content-between mb-3">
          <span class="text-muted fw-semibold text-uppercase" style="font-size:.72rem;letter-spacing:.8px">Revenu total</span>
          <div class="rounded-3 d-flex align-items-center justify-content-center" style="width:40px;height:40px;background:rgba(45,198,83,.12)">
            <i class="fas fa-money-bill-wave text-success"></i>
          </div>
        </div>
        <div class="fw-bold mb-1" style="font-size:2rem;color:#0D1B2A">
          <?= number_format((float) ($revenu_total ?? 0), 0, ',', ' ') ?> F
        </div>
        <div class="text-success small">Revenu généré</div>
      </div>
      <div class="card-footer border-0 rounded-bottom-4 p-0">
        <div class="rounded-bottom-4" style="height:4px;background:#2DC653"></div>
      </div>
    </div>
  </div>
</div>

<!-- Tableau rapports mensuels -->
<div class="card border-0 shadow-sm rounded-4">
  <div class="card-header bg-white border-bottom px-4 py-3 rounded-top-4">
    <span class="fw-bold text-dark"><i class="fas fa-chart-pie me-2 text-muted"></i>Rapports mensuels</span>
  </div>
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead class="table-light">
        <tr>
          <th class="px-4 text-muted fw-semibold text-uppercase" style="font-size:.7rem;letter-spacing:.8px">Mois</th>
          <th class="text-muted fw-semibold text-uppercase" style="font-size:.7rem;letter-spacing:.8px">Commandes</th>
          <th class="text-muted fw-semibold text-uppercase" style="font-size:.7rem;letter-spacing:.8px">Revenu</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($rapports)): ?>
          <tr><td colspan="3" class="text-center text-muted py-4"><em>Aucune donnée</em></td></tr>
        <?php else: ?>
          <?php foreach ($rapports as $rapport): ?>
            <tr>
              <td class="px-4"><?= htmlspecialchars($rapport['mois'] ?? '-') ?></td>
              <td class="fw-semibold"><?= htmlspecialchars($rapport['total'] ?? 0) ?></td>
              <td class="text-success fw-semibold"><?= number_format((float) ($rapport['montant'] ?? 0), 0, ',', ' ') ?> F</td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require_once __DIR__ . '/../layouts/admin_footer.php'; ?>
