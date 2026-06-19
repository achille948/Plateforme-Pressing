<?php require_once __DIR__ . '/../layouts/admin_header.php'; ?>

<div class="header-gradient d-flex justify-content-between align-items-center mb-4">
  <div>
    <h4 class="fw-bold mb-1" style="font-size:1.5rem"><i class="fas fa-tags me-2" style="color:#00B4D8"></i>Tarifs &amp; services</h4>
    <p class="mb-0 opacity-75 small">Gérez les services et leurs tarifs appliqués aux commandes.</p>
  </div>
  <div class="d-flex gap-2">
    <a href="index.php?action=admin-tarif-ajouter" class="btn btn-sm fw-bold"
      style="background:rgba(45,198,83,.85);color:#fff;border-radius:12px;border:none;padding:9px 18px;text-decoration:none">
      <i class="fas fa-plus-circle me-1"></i> Nouveau tarif
    </a>
  </div>
</div>

<!-- KPI -->
<div class="row g-3 mb-4">
  <div class="col-6 col-xl-3">
    <div class="card border-0 shadow-sm rounded-4">
      <div class="card-body">
        <div class="d-flex align-items-center justify-content-between mb-3">
          <span class="text-muted fw-semibold text-uppercase" style="font-size:.72rem;letter-spacing:.8px">Total services</span>
          <div class="rounded-3 d-flex align-items-center justify-content-center" style="width:40px;height:40px;background:rgba(0,180,216,.12)">
            <i class="fas fa-tags" style="color:#00B4D8"></i>
          </div>
        </div>
        <div class="fw-bold mb-1" style="font-size:2rem;color:#0D1B2A"><?= count($tarifs) ?></div>
        <div class="text-muted small">Services actifs</div>
      </div>
      <div class="card-footer border-0 rounded-bottom-4 p-0">
        <div class="rounded-bottom-4" style="height:4px;background:#00B4D8"></div>
      </div>
    </div>
  </div>
</div>

<!-- Tableau -->
<div class="card border-0 shadow-sm rounded-4">
  <div class="card-header bg-white border-bottom px-4 py-3 rounded-top-4 d-flex justify-content-between align-items-center">
    <span class="fw-bold text-dark"><i class="fas fa-list me-2 text-muted"></i>Liste des services</span>
    <a href="#" class="btn btn-sm btn-outline-secondary">Exporter</a>
  </div>
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead class="table-light">
        <tr>
          <th class="px-4 text-muted fw-semibold text-uppercase" style="font-size:.7rem;letter-spacing:.8px">Service</th>
          <th class="text-muted fw-semibold text-uppercase" style="font-size:.7rem;letter-spacing:.8px">Tarif</th>
          <th class="text-muted fw-semibold text-uppercase" style="font-size:.7rem;letter-spacing:.8px">Description</th>
          <th></th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($tarifs)): ?>
          <tr><td colspan="4" class="text-center text-muted py-4"><em>Aucune donnée</em></td></tr>
        <?php else: ?>
          <?php foreach ($tarifs as $tarif): ?>
            <tr>
              <td class="px-4">
                <div class="fw-semibold"><?= htmlspecialchars($tarif['nom'] ?? 'Service inconnu') ?></div>
              </td>
              <td class="text-success fw-bold">
                <?= number_format((float) ($tarif['prix_base'] ?? $tarif['prix'] ?? 0), 0, ',', ' ') ?> F
              </td>
              <td class="text-muted small"><?= htmlspecialchars($tarif['description'] ?? '---') ?></td>
              <td>
                <div class="d-flex gap-2">
                  <a href="index.php?action=admin-modifier-tarif&id=<?= (int)($tarif['id'] ?? 0) ?>" class="btn btn-sm btn-outline-primary">
                    <i class="fas fa-edit me-1"></i> Modifier
                  </a>
                  <button type="button" class="btn btn-sm btn-outline-danger" onclick="supprimerTarif(this)">
                    <i class="fas fa-trash me-1"></i> Supprimer
                  </button>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<form id="deleteTarifForm" method="post" action="index.php?action=admin-delete-tarif" style="display: none;">
    <input type="hidden" name="id" id="delete_tarif_id">
</form>

<script>
function supprimerTarif(btn) {
  if (confirm('Voulez-vous vraiment supprimer ce service ?')) {
    var id = btn.getAttribute('data-tid') || btn.closest('tr').querySelector('.btn-outline-primary').getAttribute('href').split('id=')[1];
    document.getElementById('delete_tarif_id').value = id;
    document.getElementById('deleteTarifForm').submit();
  }
}
</script>

<?php require_once __DIR__ . '/../layouts/admin_footer.php'; ?>
