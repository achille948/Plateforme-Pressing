<?php
$title = 'Tableau de bord';
require_once __DIR__ . '/../layouts/employe_header.php';
?>

<div class="row align-items-center mb-4">
  <div class="col">
    <h5 class="fw-bold mb-1" style="color:#0D1B2A">Bienvenue, <?= htmlspecialchars($user['nom'] . ' ' . $user['prenom']) ?></h5>
    <p class="text-muted mb-0 small">Voici le résumé de votre journée.</p>
  </div>
</div>

<!-- ── KPI CARDS ── -->
<div class="row g-3 mb-4">

  <div class="col-6 col-xl-3">
    <div class="kpi">
      <div class="d-flex justify-content-between align-items-start mb-3">
        <div>
          <div class="label">Tâches</div>
          <div class="value"><?= isset($total_taches) ? htmlspecialchars($total_taches) : '0' ?></div>
        </div>
        <div class="icon" style="background:rgba(0,180,216,.12)">
          <i class="fas fa-tasks" style="color:#00B4D8"></i>
        </div>
      </div>
      <div class="text-muted small"><i class="fas fa-tasks me-1"></i>Commandes assignées</div>
    </div>
  </div>

  <div class="col-6 col-xl-3">
    <div class="kpi">
      <div class="d-flex justify-content-between align-items-start mb-3">
        <div>
          <div class="label">Complétées</div>
          <?php $completees = isset($taches_completees) ? (int) $taches_completees : 0; $total = isset($total_taches) ? (int) $total_taches : 0; ?>
          <div class="value"><?= $completees ?></div>
        </div>
        <div class="icon" style="background:rgba(45,198,83,.12)">
          <i class="fas fa-check-circle text-success"></i>
        </div>
      </div>
      <div class="text-success small fw-semibold"><i class="fas fa-check me-1"></i><?= $total > 0 ? round(($completees / $total) * 100) : 0 ?>% réalisées</div>
    </div>
  </div>

  <div class="col-6 col-xl-3">
    <div class="kpi">
      <div class="d-flex justify-content-between align-items-start mb-3">
        <div>
          <div class="label">En cours</div>
          <?php $enAttente = isset($taches_en_attente) ? (int) $taches_en_attente : 0; ?>
          <div class="value"><?= $enAttente ?></div>
        </div>
        <div class="icon" style="background:rgba(244,162,97,.12)">
          <i class="fas fa-hourglass-half" style="color:#F4A261"></i>
        </div>
      </div>
      <div class="text-warning small fw-semibold"><i class="fas fa-clock me-1"></i>À faire / En cours</div>
    </div>
  </div>

  <div class="col-6 col-xl-3">
    <div class="kpi">
      <div class="d-flex justify-content-between align-items-start mb-3">
        <div>
          <div class="label">Ma note</div>
          <?php $note = ($total > 0) ? min(5, 3 + (($completees / $total) * 2)) : 0; ?>
          <div class="value"><?= number_format($note, 1, '.', '') ?>/5</div>
        </div>
        <div class="icon" style="background:rgba(0,180,216,.12)">
          <i class="fas fa-star" style="color:#E9C46A"></i>
        </div>
      </div>
      <div class="text-success small"><i class="fas fa-info-circle me-1"></i>Note auto-calculée</div>
    </div>
  </div>

</div>

<!-- ── TÂCHES EN COURS ── -->
<div class="row g-3 mb-3">

  <div class="col-12 col-xl-8">
    <div class="card border-0 shadow-sm rounded-4">

      <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center px-4 py-3 rounded-top-4">
        <span class="fw-bold" style="color:#0D1B2A">
          <i class="fas fa-list me-2 text-muted"></i>Mes tâches du jour
        </span>
        <a href="index.php?action=employe-commandes" class="btn btn-sm btn-outline-secondary small">
          Voir tout <i class="fas fa-arrow-right ms-1"></i>
        </a>
      </div>

      <div class="table-responsive">
        <table class="table table-custom mb-0 no-dt">
          <thead>
            <tr>
              <th>N° Commande</th>
              <th>Type</th>
              <th>Progression</th>
              <th>Statut</th>
              <th class="text-end">Action</th>
            </tr>
          </thead>
          <tbody>
            <?php if (!empty($commandes) && is_array($commandes)): ?>
              <?php foreach ($commandes as $commande): ?>
                <?php
                  $status = trim((string) ($commande['statut'] ?? 'En attente'));
                  $progress = stripos($status, 'prêt') !== false || stripos($status, 'pret') !== false ? 100 : (stripos($status, 'en attente') !== false ? 40 : 75);
                  $barColor = stripos($status, 'prêt') !== false || stripos($status, 'pret') !== false ? '#2DC653' : (stripos($status, 'en attente') !== false ? '#F4A261' : '#00B4D8');
                  
                  $statusClass = 'status-en-attente';
                  if (stripos($status, 'attente') !== false) {
                    $statusClass = 'status-en-attente';
                  } elseif (stripos($status, 'lavage') !== false) {
                    $statusClass = 'status-en-lavage';
                  } elseif (stripos($status, 'repassage') !== false) {
                    $statusClass = 'status-en-repassage';
                  } elseif (stripos($status, 'prêt') !== false || stripos($status, 'pret') !== false) {
                    $statusClass = 'status-pret';
                  } elseif (stripos($status, 'livré') !== false || stripos($status, 'livre') !== false) {
                    $statusClass = 'status-livre';
                  }
                ?>
                <tr>
                  <td class="px-4"><code class="text-muted small"><?= htmlspecialchars($commande['numero'] ?? '—') ?></code></td>
                  <td class="text-muted small"><?= htmlspecialchars($commande['type'] ?? 'Service') ?> (<?= (int) ($commande['pieces'] ?? 0) ?> pièces)</td>
                  <td>
                    <div class="progress" style="height:5px">
                      <div class="progress-bar" role="progressbar" style="width:<?= $progress ?>%;background:<?= $barColor ?>"></div>
                    </div>
                  </td>
                  <td><span class="status-pill <?= $statusClass ?>"><?= htmlspecialchars($status) ?></span></td>
                  <td class="text-end"><a href="index.php?action=employe-commandes" class="btn btn-sm btn-ghost" style="color:#1E3A5F"><i class="fas fa-eye"></i></a></td>
                </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr><td colspan="5" class="text-center text-muted small py-4"><em>Aucune donnée</em></td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>

    </div>
  </div>

  <div class="col-12 col-xl-4 d-flex flex-column gap-3">

    <div class="card border-0 shadow-sm rounded-4">
      <div class="card-header bg-white border-bottom px-4 py-3 rounded-top-4">
        <span class="fw-bold small" style="color:#0D1B2A">
          <i class="fas fa-thumbs-up me-2 text-muted"></i>Performance
        </span>
      </div>
      <div class="card-body px-4 py-3">
        <?php
          $total = isset($total_taches) ? (int) $total_taches : 0;
          $completees = isset($taches_completees) ? (int) $taches_completees : 0;
          $enCours = isset($taches_en_attente) ? (int) $taches_en_attente : 0;
          $qualite  = $total > 0 ? round(($completees / $total) * 100) : 0;
          $productivite = $total > 0 ? min(100, round((($total - $enCours) / $total) * 100)) : 0;
          $ponctualite  = $total > 0 ? 100 : 0;
        ?>
        <div class="d-flex align-items-center justify-content-between mb-2">
          <span class="small text-muted">Tâches complétées</span>
          <strong class="small"><?= $qualite ?>%</strong>
        </div>
        <div class="progress mb-3" style="height:5px">
          <div class="progress-bar" role="progressbar" style="width:<?= $qualite ?>%;background:#2DC653"></div>
        </div>

        <div class="d-flex align-items-center justify-content-between mb-2">
          <span class="small text-muted">Productivité</span>
          <strong class="small"><?= $productivite ?>%</strong>
        </div>
        <div class="progress mb-3" style="height:5px">
          <div class="progress-bar" role="progressbar" style="width:<?= $productivite ?>%;background:#00B4D8"></div>
        </div>

        <div class="d-flex align-items-center justify-content-between mb-2">
          <span class="small text-muted">Taux global</span>
          <strong class="small"><?= $total ?> cmd<?= $total > 1 ? 's' : '' ?> assignées</strong>
        </div>
        <div class="progress" style="height:5px">
          <div class="progress-bar bg-success" role="progressbar" style="width:<?= $qualite ?>%"></div>
        </div>
      </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
      <div class="card-header bg-white border-bottom px-4 py-3 rounded-top-4">
        <span class="fw-bold small" style="color:#0D1B2A">
          <i class="fas fa-info-circle me-2 text-muted"></i>Résumé rapide
        </span>
      </div>
      <div class="card-body px-4 py-3 small">
        <div class="d-flex gap-2 mb-3">
          <i class="fas fa-check-circle text-success flex-shrink-0"></i>
          <div><?= $completees ?> tâche<?= $completees > 1 ? 's' : '' ?> complétée<?= $completees > 1 ? 's' : '' ?> sur <?= $total ?></div>
        </div>
        <div class="d-flex gap-2">
          <i class="fas fa-hourglass-half text-warning flex-shrink-0"></i>
          <div><?= $enCours ?> commande<?= $enCours > 1 ? 's' : '' ?> en attente de traitement</div>
        </div>
      </div>
    </div>

  </div>
</div>

<?php require_once __DIR__ . '/../layouts/employe_footer.php'; ?>

