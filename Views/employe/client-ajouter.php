<?php require_once __DIR__ . '/../layouts/employe_header.php'; ?>

<div class="header-gradient d-flex justify-content-between align-items-center mb-4">
  <div>
    <h4 class="fw-bold mb-1" style="font-size:1.5rem"><i class="fas fa-user-plus me-2" style="color:#00B4D8"></i>Ajouter un client</h4>
    <p class="mb-0 opacity-75 small">Créez un nouveau client pour enregistrer une commande ou une collecte.</p>
  </div>
  <div class="d-flex gap-2">
    <a href="index.php?action=employe-clients" class="btn btn-sm fw-bold" style="background:rgba(255,255,255,.15);color:#fff;border-radius:12px;border:1px solid rgba(255,255,255,.2)">
      <i class="fas fa-arrow-left me-1"></i> Retour à la liste
    </a>
  </div>
</div>

<div class="card border-0 shadow-sm rounded-4">
  <div class="card-header bg-white border-bottom px-4 py-3 rounded-top-4">
    <span class="fw-bold text-dark"><i class="fas fa-user-plus me-2 text-primary"></i>Nouveau client</span>
  </div>
  <div class="card-body p-4">
    <form action="index.php?action=employe-save-client" method="post">
      <div class="row g-3">
        <div class="col-md-6">
          <label class="form-label fw-semibold">Nom <span class="text-danger">*</span></label>
          <input type="text" name="nom" class="form-control" placeholder="Nom du client" required>
        </div>
        <div class="col-md-6">
          <label class="form-label fw-semibold">Prénom <span class="text-danger">*</span></label>
          <input type="text" name="prenom" class="form-control" placeholder="Prénom du client" required>
        </div>
        <div class="col-md-6">
          <label class="form-label fw-semibold">Email <span class="text-danger">*</span></label>
          <input type="email" name="email" class="form-control" placeholder="client@example.com" required>
        </div>
        <div class="col-md-6">
          <label class="form-label fw-semibold">Mot de passe provisoire <span class="text-danger">*</span></label>
          <input type="password" name="password" class="form-control" placeholder="••••••••" required>
        </div>
        <div class="col-md-6">
          <label class="form-label fw-semibold">Téléphone</label>
          <input type="tel" name="telephone" class="form-control" placeholder="+229 00 00 00 00">
        </div>
        <div class="col-md-6">
          <label class="form-label fw-semibold">Quartier</label>
          <input type="text" name="quartier" class="form-control" placeholder="Quartier">
        </div>
        <div class="col-12">
          <label class="form-label fw-semibold">Adresse</label>
          <input type="text" name="adresse" class="form-control" placeholder="Adresse complète du client">
        </div>
        <div class="col-12 d-flex justify-content-end gap-2 pt-2">
          <a href="index.php?action=employe-clients" class="btn btn-outline-secondary">Annuler</a>
          <button type="submit" class="btn btn-primary px-4">
            <i class="fas fa-save me-2"></i> Enregistrer
          </button>
        </div>
      </div>
    </form>
  </div>
</div>

<?php require_once __DIR__ . '/../layouts/employe_footer.php'; ?>
