<?php require_once __DIR__ . '/../layouts/admin_header.php'; ?>

<div class="header-gradient d-flex justify-content-between align-items-center mb-4">
  <div>
    <h4 class="fw-bold mb-1" style="font-size:1.5rem"><i class="fas fa-chart-line me-2" style="color:#00B4D8"></i>Performances</h4>
    <p class="mb-0 opacity-75 small">Suivez les performances de vos employés.</p>
  </div>
</div>

<div class="card border-0 shadow-sm rounded-4">
  <div class="card-header bg-white border-bottom px-4 py-3 rounded-top-4 d-flex justify-content-between align-items-center">
    <span class="fw-bold text-dark"><i class="fas fa-list me-2 text-muted"></i>Performances Employés</span>
  </div>
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead class="table-light">
        <tr>
          <th class="px-4 text-muted fw-semibold text-uppercase" style="font-size:.7rem;letter-spacing:.8px">Employé</th>
          <th class="text-muted fw-semibold text-uppercase" style="font-size:.7rem;letter-spacing:.8px">Poste</th>
          <th class="text-muted fw-semibold text-uppercase" style="font-size:.7rem;letter-spacing:.8px">Assignées</th>
          <th class="text-muted fw-semibold text-uppercase" style="font-size:.7rem;letter-spacing:.8px">Terminées</th>
          <th class="text-muted fw-semibold text-uppercase" style="font-size:.7rem;letter-spacing:.8px">Taux d'achèvement</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($employes)): ?>
          <tr><td colspan="5" class="text-center text-muted py-4"><em>Aucune donnée</em></td></tr>
        <?php else: ?>
          <?php foreach ($employes as $emp): 
            $assignees = (int) $emp['assignees'];
            $terminees = (int) $emp['terminees'];
            $taux = $assignees > 0 ? round(($terminees / $assignees) * 100) : 0;
            $progressColor = $taux >= 80 ? 'bg-success' : ($taux >= 50 ? 'bg-warning' : 'bg-danger');
          ?>
            <tr>
              <td class="px-4">
                <div class="fw-semibold"><?= htmlspecialchars($emp['nom'] . ' ' . $emp['prenom']) ?></div>
              </td>
              <td class="text-muted small"><?= htmlspecialchars($emp['poste']) ?></td>
              <td class="text-muted small fw-bold"><?= $assignees ?></td>
              <td class="text-success small fw-bold"><?= $terminees ?></td>
              <td>
                <div class="d-flex align-items-center gap-2">
                  <div class="progress flex-grow-1" style="height:6px">
                    <div class="progress-bar <?= $progressColor ?>" style="width:<?= $taux ?>%"></div>
                  </div>
                  <span class="small fw-bold"><?= $taux ?>%</span>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require_once __DIR__ . '/../layouts/admin_footer.php'; ?>
