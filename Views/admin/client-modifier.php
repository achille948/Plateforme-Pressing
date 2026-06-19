<?php require_once __DIR__ . '/../layouts/admin_header.php'; ?>

<div class="header-gradient d-flex justify-content-between align-items-center mb-4">
  <div>
    <h4 class="fw-bold mb-1" style="font-size:1.5rem"><i class="fas fa-user-edit me-2" style="color:#00B4D8"></i>Modifier le client</h4>
    <p class="mb-0 opacity-75 small">Modifiez le profil du client et son état d'activité dans l'application.</p>
  </div>
  <div class="d-flex gap-2">
    <a href="index.php?action=admin-clients" class="btn btn-sm fw-bold" style="background:rgba(255,255,255,.15);color:#fff;border-radius:12px;border:1px solid rgba(255,255,255,.2)">
      <i class="fas fa-arrow-left me-1"></i> Retour à la liste
    </a>
  </div>
</div>

<div class="card border-0 shadow-sm rounded-4">
  <div class="card-header bg-white border-bottom px-4 py-3 rounded-top-4">
    <span class="fw-bold text-dark"><i class="fas fa-user me-2 text-primary"></i>Fiche Client</span>
  </div>
  <div class="card-body p-4">
    <form action="index.php?action=admin-update-client" method="post">
      <input type="hidden" name="id" value="<?= (int)($client['id'] ?? 0) ?>">
      <div class="row g-3">
        <div class="col-md-6">
          <label class="form-label fw-semibold">Nom <span class="text-danger">*</span></label>
          <input type="text" name="nom" class="form-control" value="<?= htmlspecialchars($client['nom'] ?? '') ?>" required>
        </div>
        <div class="col-md-6">
          <label class="form-label fw-semibold">Prénom <span class="text-danger">*</span></label>
          <input type="text" name="prenom" class="form-control" value="<?= htmlspecialchars($client['prenom'] ?? '') ?>" required>
        </div>
        <div class="col-md-6">
          <label class="form-label fw-semibold">Email <span class="text-danger">*</span></label>
          <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($client['email'] ?? '') ?>" required>
        </div>
        <div class="col-md-6">
          <label class="form-label fw-semibold">Quartier</label>
          <input type="text" name="quartier" class="form-control" value="<?= htmlspecialchars($client['quartier'] ?? '') ?>">
        </div>
        <div class="col-md-12">
          <label class="form-label fw-semibold">Adresse complète</label>
          <input type="text" name="adresse" class="form-control" value="<?= htmlspecialchars($client['adresse'] ?? '') ?>">
        </div>
        <div class="col-md-6">
          <label class="form-label fw-semibold">Statut du compte</label>
          <select name="role" class="form-select">
            <option value="Actif" <?= ($client['role'] ?? 'Actif') === 'Actif' ? 'selected' : '' ?>>Actif</option>
            <option value="Inactif" <?= ($client['role'] ?? '') === 'Inactif' ? 'selected' : '' ?>>Inactif</option>
          </select>
        </div>
        <div class="col-12 d-flex justify-content-end gap-2 pt-2">
          <a href="index.php?action=admin-clients" class="btn btn-outline-secondary">Annuler</a>
          <button type="submit" class="btn btn-primary px-4">
            <i class="fas fa-save me-2"></i> Enregistrer
          </button>
        </div>
      </div>
    </form>
  </div>
</div>

<?php require_once __DIR__ . '/../layouts/admin_footer.php'; ?>
