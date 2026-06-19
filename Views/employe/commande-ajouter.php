<?php require_once __DIR__ . '/../layouts/employe_header.php'; ?>

<div class="header-gradient d-flex justify-content-between align-items-center mb-4">
  <div>
    <h4 class="fw-bold mb-1" style="font-size:1.5rem"><i class="fas fa-plus-circle me-2" style="color:#00B4D8"></i>Nouvelle commande</h4>
    <p class="mb-0 opacity-75 small">Démarrez le processus de prise de commande pour un client.</p>
  </div>
  <div class="d-flex gap-2">
    <a href="index.php?action=employe-commandes" class="btn btn-sm fw-bold" style="background:rgba(255,255,255,.15);color:#fff;border-radius:12px;border:1px solid rgba(255,255,255,.2)">
      <i class="fas fa-arrow-left me-1"></i> Retour
    </a>
  </div>
</div>

<div class="card border-0 shadow-sm rounded-4">
  <div class="card-header bg-white border-bottom px-4 py-3 rounded-top-4">
    <span class="fw-bold text-dark"><i class="fas fa-plus-circle me-2 text-primary"></i>Créer une commande</span>
  </div>
  <div class="card-body p-4">
    <form action="index.php?action=employe-save-commande" method="post">
      <div class="row g-3">
        <div class="col-md-6">
          <label class="form-label fw-semibold">Email client <span class="text-danger">*</span></label>
          <input type="email" name="email" class="form-control" placeholder="client@example.com" required>
          <div class="form-text">L'email doit correspondre à un client existant.</div>
        </div>
        <div class="col-md-6">
          <label class="form-label fw-semibold">Service <span class="text-danger">*</span></label>
          <select name="service_id" class="form-select" required>
            <option value="">Sélectionner un service</option>
            <?php foreach (($services ?? []) as $service): ?>
              <option value="<?= (int) $service['id'] ?>">
                <?= htmlspecialchars($service['nom'] ?? 'Service') ?>
                (<?= number_format((float) ($service['prix_base'] ?? 0), 0, ',', ' ') ?> F)
              </option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-12">
          <label class="form-label fw-semibold">Instructions / Détails</label>
          <textarea name="instructions" class="form-control" rows="4"
                    placeholder="Précisez les détails de la commande, les instructions particulières…"></textarea>
        </div>
        <div class="col-12 d-flex justify-content-end gap-2 pt-2">
          <a href="index.php?action=employe-commandes" class="btn btn-outline-secondary">Annuler</a>
          <button type="submit" class="btn btn-primary px-4">
            <i class="fas fa-arrow-right me-2"></i> Suivant
          </button>
        </div>
      </div>
    </form>
  </div>
</div>

<?php require_once __DIR__ . '/../layouts/employe_footer.php'; ?>
