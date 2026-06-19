<?php require_once __DIR__ . '/../layouts/admin_header.php'; ?>

<div class="header-gradient d-flex justify-content-between align-items-center mb-4">
  <div>
    <h4 class="fw-bold mb-1" style="font-size:1.5rem"><i class="fas fa-user-edit me-2" style="color:#00B4D8"></i>Modifier l'employé</h4>
    <p class="mb-0 opacity-75 small">Mettez à jour les informations professionnelles ou le mot de passe de l'employé.</p>
  </div>
  <div class="d-flex gap-2">
    <a href="index.php?action=admin-employes" class="btn btn-sm fw-bold" style="background:rgba(255,255,255,.15);color:#fff;border-radius:12px;border:1px solid rgba(255,255,255,.2)">
      <i class="fas fa-arrow-left me-1"></i> Retour à la liste
    </a>
  </div>
</div>

<div class="card border-0 shadow-sm rounded-4">
  <div class="card-header bg-white border-bottom px-4 py-3 rounded-top-4">
    <span class="fw-bold text-dark"><i class="fas fa-user-tie me-2 text-primary"></i>Détails de l'employé</span>
  </div>
  <div class="card-body p-4">
    <form action="index.php?action=admin-update-employe" method="post">
      <input type="hidden" name="id" value="<?= (int)($employe['id'] ?? 0) ?>">
      <div class="row g-3">
        <div class="col-md-6">
          <label class="form-label fw-semibold">Nom <span class="text-danger">*</span></label>
          <input type="text" name="nom" class="form-control" value="<?= htmlspecialchars($employe['nom'] ?? '') ?>" required>
        </div>
        <div class="col-md-6">
          <label class="form-label fw-semibold">Prénom <span class="text-danger">*</span></label>
          <input type="text" name="prenom" class="form-control" value="<?= htmlspecialchars($employe['prenom'] ?? '') ?>" required>
        </div>
        <div class="col-md-6">
          <label class="form-label fw-semibold">Email <span class="text-danger">*</span></label>
          <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($employe['email'] ?? '') ?>" required>
        </div>
        <div class="col-md-6">
          <label class="form-label fw-semibold">Poste</label>
          <input type="text" name="poste" class="form-control" value="<?= htmlspecialchars($employe['poste'] ?? 'Employé') ?>">
        </div>
        <div class="col-md-6">
          <label class="form-label fw-semibold">Changer le mot de passe <span class="text-muted">(Laissez vide pour ne pas modifier)</span></label>
          <input type="password" name="password" class="form-control" placeholder="••••••••">
        </div>
        <div class="col-12 d-flex justify-content-end gap-2 pt-2">
          <a href="index.php?action=admin-employes" class="btn btn-outline-secondary">Annuler</a>
          <button type="submit" class="btn btn-primary px-4">
            <i class="fas fa-save me-2"></i> Enregistrer
          </button>
        </div>
      </div>
    </form>
  </div>
</div>

<?php require_once __DIR__ . '/../layouts/admin_footer.php'; ?>
