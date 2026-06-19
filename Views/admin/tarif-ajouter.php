<?php require_once __DIR__ . '/../layouts/admin_header.php'; ?>

<div class="header-gradient d-flex justify-content-between align-items-center mb-4">
  <div>
    <h4 class="fw-bold mb-1" style="font-size:1.5rem"><i class="fas fa-tag me-2" style="color:#00B4D8"></i>Ajouter un tarif/service</h4>
    <p class="mb-0 opacity-75 small">Créez un nouveau service avec son prix de base.</p>
  </div>
  <div class="d-flex gap-2">
    <a href="index.php?action=admin-tarifs" class="btn btn-sm fw-bold" style="background:rgba(255,255,255,.15);color:#fff;border-radius:12px;border:1px solid rgba(255,255,255,.2)">
      <i class="fas fa-arrow-left me-1"></i> Retour à la liste
    </a>
  </div>
</div>

<div class="card border-0 shadow-sm rounded-4">
  <div class="card-header bg-white border-bottom px-4 py-3 rounded-top-4">
    <span class="fw-bold text-dark"><i class="fas fa-tag me-2 text-primary"></i>Nouveau service</span>
  </div>
  <div class="card-body p-4">
    <form action="index.php?action=admin-save-tarif" method="post">
      <div class="row g-3">
        <div class="col-md-6">
          <label class="form-label fw-semibold">Nom du service <span class="text-danger">*</span></label>
          <input type="text" name="nom" class="form-control" placeholder="Ex: Lavage Express, Nettoyage à Sec" required>
        </div>
        <div class="col-md-6">
          <label class="form-label fw-semibold">Prix de base (F) <span class="text-danger">*</span></label>
          <input type="number" name="prix_base" class="form-control" placeholder="Ex: 1500" min="0" required>
        </div>
        <div class="col-md-6">
          <label class="form-label fw-semibold">Catégorie</label>
          <input type="text" name="categorie" class="form-control" placeholder="Ex: lavage, repassage, nettoyage">
        </div>
        <div class="col-md-6">
          <label class="form-label fw-semibold">Type</label>
          <input type="text" name="type" class="form-control" placeholder="Ex: service" value="service">
        </div>
        <div class="col-12">
          <label class="form-label fw-semibold">Description</label>
          <textarea name="description" class="form-control" rows="3" placeholder="Brève description du service rendu..."></textarea>
        </div>
        <div class="col-12 d-flex justify-content-end gap-2 pt-2">
          <a href="index.php?action=admin-tarifs" class="btn btn-outline-secondary">Annuler</a>
          <button type="submit" class="btn btn-primary px-4">
            <i class="fas fa-save me-2"></i> Enregistrer
          </button>
        </div>
      </div>
    </form>
  </div>
</div>

<?php require_once __DIR__ . '/../layouts/admin_footer.php'; ?>
