<?php require_once __DIR__ . '/../layouts/admin_header.php'; ?>

<div class="header-gradient d-flex justify-content-between align-items-center mb-4">
  <div>
    <h4 class="fw-bold mb-1" style="font-size:1.5rem"><i class="fas fa-truck me-2" style="color:#00B4D8"></i>Livraisons</h4>
    <p class="mb-0 opacity-75 small">Supervisez les livraisons en cours et les tournées.</p>
  </div>
  <div class="d-flex gap-2">
    <a href="index.php?action=admin-livraison-ajouter" class="btn btn-sm fw-bold" style="background:rgba(45,198,83,.85);color:#fff;border-radius:12px;border:none;padding:9px 18px">
      <i class="fas fa-plus-circle me-1"></i> Ajouter livraison
    </a>
  </div>
</div>

<!-- KPI -->
<?php
$completed = 0;
foreach ($livraisons as $item) {
    if (isset($item['statut']) && strtolower($item['statut']) === 'livrée') {
        $completed++;
    }
}
?>
<div class="row g-3 mb-4">
  <div class="col-6 col-xl-3">
    <div class="card border-0 shadow-sm rounded-4">
      <div class="card-body">
        <div class="d-flex align-items-center justify-content-between mb-3">
          <span class="text-muted fw-semibold text-uppercase" style="font-size:.72rem;letter-spacing:.8px">Planifiées</span>
          <div class="rounded-3 d-flex align-items-center justify-content-center" style="width:40px;height:40px;background:rgba(0,180,216,.12)">
            <i class="fas fa-calendar-alt" style="color:#00B4D8"></i>
          </div>
        </div>
        <div class="fw-bold mb-1" style="font-size:2rem;color:#0D1B2A"><?= count($livraisons) ?></div>
        <div class="text-muted small">Tournées prévues</div>
      </div>
      <div class="card-footer border-0 rounded-bottom-4 p-0">
        <div class="rounded-bottom-4" style="height:4px;background:#00B4D8"></div>
      </div>
    </div>
  </div>
  <div class="col-6 col-xl-3">
    <div class="card border-0 shadow-sm rounded-4">
      <div class="card-body">
        <div class="d-flex align-items-center justify-content-between mb-3">
          <span class="text-muted fw-semibold text-uppercase" style="font-size:.72rem;letter-spacing:.8px">Livrées</span>
          <div class="rounded-3 d-flex align-items-center justify-content-center" style="width:40px;height:40px;background:rgba(45,198,83,.12)">
            <i class="fas fa-check-circle text-success"></i>
          </div>
        </div>
        <div class="fw-bold mb-1" style="font-size:2rem;color:#0D1B2A"><?= $completed ?></div>
        <div class="text-success small">Livraisons terminées</div>
      </div>
      <div class="card-footer border-0 rounded-bottom-4 p-0">
        <div class="rounded-bottom-4" style="height:4px;background:#2DC653"></div>
      </div>
    </div>
  </div>
</div>

<!-- Tableau -->
<div class="card border-0 shadow-sm rounded-4">
  <div class="card-header bg-white border-bottom px-4 py-3 rounded-top-4">
    <span class="fw-bold text-dark"><i class="fas fa-truck-loading me-2 text-muted"></i>État des livraisons</span>
  </div>
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead class="table-light">
        <tr>
          <th class="px-4 text-muted fw-semibold text-uppercase" style="font-size:.7rem;letter-spacing:.8px">Commande</th>
          <th class="text-muted fw-semibold text-uppercase" style="font-size:.7rem;letter-spacing:.8px">Client</th>
          <th class="text-muted fw-semibold text-uppercase" style="font-size:.7rem;letter-spacing:.8px">Adresse</th>
          <th class="text-muted fw-semibold text-uppercase" style="font-size:.7rem;letter-spacing:.8px">Statut</th>
          <th class="text-muted fw-semibold text-uppercase" style="font-size:.7rem;letter-spacing:.8px">Date</th>
          <th class="text-muted fw-semibold text-uppercase" style="font-size:.7rem;letter-spacing:.8px">Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($livraisons)): ?>
          <tr><td colspan="6" class="text-center text-muted py-4"><em>Aucune donnée</em></td></tr>
        <?php else: ?>
          <?php foreach ($livraisons as $livraison): ?>
            <?php
              $commandeId = htmlspecialchars($livraison['commande_id'] ?? ($livraison['id_commande'] ?? '—'));
              $client     = htmlspecialchars(trim(($livraison['nom'] ?? '') . ' ' . ($livraison['prenom'] ?? '')) ?: '(Client non identifié)');
              
              $addrParts = [];
              if (!empty($livraison['lieu'])) $addrParts[] = $livraison['lieu'];
              elseif (!empty($livraison['adresse_livraison'])) {
                  $addrParts[] = $livraison['adresse_livraison'];
                  if (!empty($livraison['quartier_livraison'])) $addrParts[] = $livraison['quartier_livraison'];
              } elseif (!empty($livraison['res_adresse'])) {
                  $addrParts[] = $livraison['res_adresse'];
                  if (!empty($livraison['res_quartier'])) $addrParts[] = $livraison['res_quartier'];
              } elseif (!empty($livraison['adresse'])) {
                  $addrParts[] = $livraison['adresse'];
              }
              $adresse = !empty($addrParts) ? htmlspecialchars(implode(', ', $addrParts)) : '—';
              
              $statut     = htmlspecialchars($livraison['statut'] ?? '(Non renseigné)');
              if (!empty($livraison['dateCollecte'])) {
                  $date = date('d/m/Y', strtotime($livraison['dateCollecte']));
              } elseif (!empty($livraison['dateLivraison'])) {
                  $date = date('d/m/Y', strtotime($livraison['dateLivraison']));
              } else {
                  $date = '-';
              }
              $statLow     = strtolower($statut);
              $badgeClass  = $statLow === 'livrée' ? 'success' : ($statLow === 'en cours' ? 'warning' : 'secondary');
            ?>
            <tr>
              <td class="px-4"><strong><?= $commandeId ?></strong></td>
              <td class="text-muted small"><?= $client ?></td>
              <td class="text-muted small"><?= $adresse ?></td>
              <td>
                <span class="badge rounded-pill bg-<?= $badgeClass ?> bg-opacity-10 text-<?= $badgeClass ?> fw-semibold text-capitalize" style="font-size:.7rem">
                  <?= $statut ?>
                </span>
              </td>
              <td class="text-muted small"><?= $date ?></td>
              <td>
                <button type="button" class="btn btn-sm btn-outline-danger" title="Supprimer" onclick="supprimerLigne(this)">
                  <i class="fas fa-trash me-1"></i> Supprimer
                </button>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<script>
function supprimerLigne(btn) {
  if (confirm('Supprimer cet élément de la liste ?')) {
    const row = btn.closest('tr');
    if (row) row.remove();
  }
}
</script>

<?php require_once __DIR__ . '/../layouts/admin_footer.php'; ?>
