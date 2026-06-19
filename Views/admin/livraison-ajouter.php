<?php require_once __DIR__ . '/../layouts/admin_header.php'; ?>

<div class="header-gradient d-flex justify-content-between align-items-center mb-4">
  <div>
    <h4 class="fw-bold mb-1" style="font-size:1.5rem"><i class="fas fa-truck-loading me-2" style="color:#00B4D8"></i>Ajouter une livraison</h4>
    <p class="mb-0 opacity-75 small">Planifiez une nouvelle livraison ou collecte pour une commande.</p>
  </div>
  <div class="d-flex gap-2">
    <a href="index.php?action=admin-livraisons" class="btn btn-sm fw-bold" style="background:rgba(255,255,255,.15);color:#fff;border-radius:12px;border:1px solid rgba(255,255,255,.2)">
      <i class="fas fa-arrow-left me-1"></i> Retour à la liste
    </a>
  </div>
</div>

<div class="card border-0 shadow-sm rounded-4">
  <div class="card-header bg-white border-bottom px-4 py-3 rounded-top-4">
    <span class="fw-bold text-dark"><i class="fas fa-truck me-2 text-primary"></i>Planification</span>
  </div>
  <div class="card-body p-4">
    <form action="index.php?action=admin-save-livraison" method="post">
      <div class="row g-3">
        <div class="col-md-6">
          <label class="form-label fw-semibold">Client <span class="text-danger">*</span></label>
          <select name="id_client" class="form-select" required>
            <option value="">Sélectionnez un client...</option>
            <?php foreach ($clients as $client): ?>
              <option value="<?= (int)($client['id'] ?? 0) ?>">
                <?= htmlspecialchars(trim(($client['nom'] ?? '') . ' ' . ($client['prenom'] ?? ''))) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-6">
          <label class="form-label fw-semibold">Commande associée <span class="text-muted">(Optionnel)</span></label>
          <select name="id_commande" class="form-select">
            <option value="">Aucune commande (collecte simple)...</option>
            <?php foreach ($commandes as $cmd): ?>
              <option value="<?= (int)($cmd['id'] ?? 0) ?>">Commande #<?= str_pad($cmd['id'], 4, '0', STR_PAD_LEFT) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-6">
          <label class="form-label fw-semibold">Date de Collecte <span class="text-muted">(Si ramassage)</span></label>
          <input type="date" name="dateCollecte" class="form-control">
        </div>
        <div class="col-md-6">
          <label class="form-label fw-semibold">Date de Livraison <span class="text-muted">(Si retour)</span></label>
          <input type="date" name="dateLivraison" class="form-control">
        </div>
        <div class="col-md-6">
          <label class="form-label fw-semibold">Lieu de collecte</label>
          <input type="text" name="lieu_collection" class="form-control" placeholder="Adresse complète de ramassage">
        </div>
        <div class="col-md-6">
          <label class="form-label fw-semibold">Lieu de livraison</label>
          <input type="text" name="lieu_livraison" class="form-control" placeholder="Adresse complète de dépôt">
        </div>
        <div class="col-12 d-flex justify-content-end gap-2 pt-2">
          <a href="index.php?action=admin-livraisons" class="btn btn-outline-secondary">Annuler</a>
          <button type="submit" class="btn btn-primary px-4">
            <i class="fas fa-save me-2"></i> Enregistrer la tournée
          </button>
        </div>
      </div>
    </form>
  </div>
</div>

<?php require_once __DIR__ . '/../layouts/admin_footer.php'; ?>
