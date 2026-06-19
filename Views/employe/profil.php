<?php require_once __DIR__ . '/../layouts/employe_header.php';

$sessionUser = $_SESSION['user'] ?? [];
$fullName = trim((($profil['prenom'] ?? $sessionUser['prenom'] ?? '') . ' ' . ($profil['nom'] ?? $sessionUser['nom'] ?? '')));
$fullName = $fullName !== '' ? $fullName : 'Employé';
$poste = htmlspecialchars($profil['poste'] ?? $sessionUser['poste'] ?? 'Employé');
$email = htmlspecialchars($profil['email'] ?? $sessionUser['email'] ?? 'Aucun email enregistré');
$telephone = htmlspecialchars($profil['telephone'] ?? $sessionUser['telephone'] ?? 'Aucun téléphone enregistré');
$dateEmbauche = !empty($profil['dateEmbauche']) ? date('d/m/Y', strtotime($profil['dateEmbauche'])) : 'Non renseignée';
$role = strtoupper(htmlspecialchars($sessionUser['role'] ?? 'Employé'));
?>

<!-- En-tête de page -->
<div class="header-gradient d-flex justify-content-between align-items-center mb-4">
  <div>
    <h4 class="fw-bold mb-1" style="font-size:1.5rem"><i class="fas fa-user-circle me-2" style="color:#00B4D8"></i>Profil employé</h4>
    <p class="mb-0 opacity-75 small">Gérez vos informations, votre contact, votre sécurité et vos performances.</p>
  </div>
  <div class="d-flex gap-2">
    <a href="index.php?action=employe-dashboard" class="btn btn-sm fw-bold btn-hover-scale" style="background:rgba(255,255,255,.15);color:#fff;border-radius:12px;border:1px solid rgba(255,255,255,.2); transition: all 0.3s ease;">
      <i class="fas fa-arrow-left me-1"></i> Retour
    </a>
    <a href="index.php?action=employe-commandes" class="btn btn-sm fw-bold btn-hover-scale" style="background:linear-gradient(135deg, #2DC653, #1F8E3C);color:#fff;border-radius:12px;border:none;padding:9px 18px; box-shadow: 0 4px 10px rgba(45,198,83,0.3); transition: all 0.3s ease;">
      <i class="fas fa-tasks me-1"></i> Mes tâches
    </a>
  </div>
</div>

<?php if (!empty($message)): ?>
  <div class="alert alert-<?= htmlspecialchars($message['type'] ?? 'info') ?> alert-dismissible fade show shadow-sm border-0 rounded-4" role="alert">
    <i class="fas fa-info-circle me-2"></i> <?= htmlspecialchars($message['message'] ?? '') ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
  </div>
<?php endif; ?>

<style>
  .card-premium {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
  }
  .card-premium:hover {
    transform: translateY(-5px);
    box-shadow: 0 1rem 3rem rgba(0,0,0,.1) !important;
  }
  .btn-hover-scale:hover {
    transform: scale(1.05);
  }
  .form-control-premium {
    background-color: #f8f9fa;
    border: 1px solid #e9ecef;
    border-radius: 12px;
    padding: 0.75rem 1rem;
    transition: all 0.3s ease;
  }
  .form-control-premium:focus {
    background-color: #fff;
    border-color: #00B4D8;
    box-shadow: 0 0 0 4px rgba(0, 180, 216, 0.1);
  }
  .glass-card {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.2);
  }
  .animate-fade-in {
    animation: fadeIn 0.6s ease-out forwards;
  }
  @keyframes fadeIn {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
  }
</style>

<div class="row g-4">
  <!-- Colonne profil -->
  <div class="col-lg-4 animate-fade-in" style="animation-delay: 0.1s;">

    <!-- Carte identité -->
    <div class="card card-premium border-0 shadow-sm rounded-4 p-4 text-center text-white mb-4 position-relative overflow-hidden" style="background:linear-gradient(135deg,#0D1B2A,#1E3A5F)">
      <div class="position-absolute" style="top:-50px;right:-50px;width:150px;height:150px;background:rgba(255,255,255,0.05);border-radius:50%;"></div>
      <div class="position-absolute" style="bottom:-30px;left:-30px;width:100px;height:100px;background:rgba(0,180,216,0.1);border-radius:50%;"></div>
      
      <div class="mb-3 position-relative d-inline-block z-1">
        <img src="<?= $root ?>/assets/images/machine.svg" alt="Photo de profil"
             class="rounded-circle border border-3 border-white shadow-lg"
             style="width:110px;height:110px;object-fit:cover;background:#fff;padding:5px;">
        <span class="position-absolute bottom-0 end-0 p-2 bg-success border border-2 border-white rounded-circle">
          <span class="visually-hidden">En ligne</span>
        </span>
      </div>
      <h4 class="fw-bold mb-1 z-1 position-relative"><?= $fullName ?></h4>
      <p class="mb-2 text-info fw-semibold z-1 position-relative"><?= $poste ?></p>
      <div class="d-flex justify-content-center gap-2 flex-wrap mb-3 z-1 position-relative">
        <span class="badge rounded-pill" style="background:rgba(45,198,83,0.2);color:#2DC653;border:1px solid rgba(45,198,83,0.3);padding:6px 12px;">
          <i class="fas fa-check-circle me-1"></i> Compte actif
        </span>
      </div>
      <div class="small text-light opacity-75 z-1 position-relative d-flex justify-content-between mb-1">
        <span>Profil complété</span>
        <span class="fw-bold text-white">92 %</span>
      </div>
      <div class="progress mt-1 z-1 position-relative rounded-pill" style="height:6px;background:rgba(255,255,255,.18)">
        <div class="progress-bar bg-info rounded-pill" style="width:92%"></div>
      </div>
    </div>

    <!-- Statistiques rapides -->
    <div class="card card-premium glass-card border-0 shadow-sm rounded-4 p-4 mb-4">
      <h6 class="fw-bold mb-3 text-dark d-flex align-items-center">
        <div class="rounded-circle bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center me-2" style="width:28px;height:28px;">
          <i class="fas fa-chart-pie small"></i>
        </div>
        Statistiques
      </h6>
      <div class="row g-3">
        <div class="col-6">
          <div class="p-3 rounded-4 bg-light border text-center transition" style="transition:all 0.3s;">
            <div class="text-muted small mb-1 fw-semibold">Tâches</div>
            <div class="fw-bold fs-4 text-dark"><?= $totalTasks ?? 0 ?></div>
          </div>
        </div>
        <div class="col-6">
          <div class="p-3 rounded-4 bg-success bg-opacity-10 border border-success border-opacity-25 text-center transition" style="transition:all 0.3s;">
            <div class="text-success small mb-1 fw-semibold">Terminées</div>
            <div class="fw-bold fs-4 text-success"><?= $tasksReady ?? 0 ?></div>
          </div>
        </div>
        <div class="col-12">
          <div class="p-3 rounded-4 bg-warning bg-opacity-10 border border-warning border-opacity-25 d-flex justify-content-between align-items-center transition" style="transition:all 0.3s;">
            <div class="text-warning small fw-semibold">
              <i class="fas fa-clock me-1"></i> En attente
            </div>
            <div class="fw-bold fs-5 text-warning"><?= $tasksPending ?? 0 ?></div>
          </div>
        </div>
      </div>
    </div>

    <!-- Actions rapides -->
    <div class="card card-premium glass-card border-0 shadow-sm rounded-4 p-4 mb-4 mb-lg-0">
      <h6 class="fw-bold mb-3 text-dark d-flex align-items-center">
        <div class="rounded-circle bg-info bg-opacity-10 text-info d-flex align-items-center justify-content-center me-2" style="width:28px;height:28px;">
          <i class="fas fa-bolt small"></i>
        </div>
        Actions rapides
      </h6>
      <div class="d-grid gap-2">
        <a href="index.php?action=employe-commandes" class="btn btn-light border btn-sm text-start py-2 px-3 fw-semibold text-secondary btn-hover-scale" style="border-radius:10px;">
          <i class="fas fa-list-check me-2 text-primary"></i> Voir mes tâches
        </a>
        <a href="index.php?action=employe-performance" class="btn btn-light border btn-sm text-start py-2 px-3 fw-semibold text-secondary btn-hover-scale" style="border-radius:10px;">
          <i class="fas fa-chart-line me-2 text-success"></i> Ma performance
        </a>
      </div>
    </div>

  </div>

  <!-- Colonne formulaires -->
  <div class="col-lg-8 animate-fade-in" style="animation-delay: 0.2s;">

    <!-- Informations personnelles -->
    <div class="card card-premium glass-card border-0 shadow-sm rounded-4 p-4 mb-4">
      <div class="d-flex align-items-center mb-4">
        <div class="rounded-circle bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center me-3" style="width:40px;height:40px;">
          <i class="fas fa-id-card"></i>
        </div>
        <div>
          <h5 class="fw-bold mb-0 text-dark">Informations personnelles</h5>
          <p class="text-muted small mb-0">Mettez à jour vos coordonnées principales.</p>
        </div>
      </div>

      <form action="index.php?action=employe-update-profil" method="post">
        <div class="row g-3 mb-4">
          <div class="col-sm-6">
            <label class="form-label fw-semibold text-dark small">Prénom</label>
            <input type="text" name="prenom" class="form-control form-control-premium"
                   value="<?= htmlspecialchars($profil['prenom'] ?? $sessionUser['prenom'] ?? '') ?>" required>
          </div>
          <div class="col-sm-6">
            <label class="form-label fw-semibold text-dark small">Nom</label>
            <input type="text" name="nom" class="form-control form-control-premium"
                   value="<?= htmlspecialchars($profil['nom'] ?? $sessionUser['nom'] ?? '') ?>" required>
          </div>
          <div class="col-sm-6">
            <label class="form-label fw-semibold text-dark small">E-mail</label>
            <div class="input-group">
              <span class="input-group-text bg-light border-end-0" style="border-radius:12px 0 0 12px;"><i class="fas fa-envelope text-muted"></i></span>
              <input type="email" class="form-control form-control-premium border-start-0" style="border-radius:0 12px 12px 0;" value="<?= $email ?>" disabled>
            </div>
            <div class="form-text small"><i class="fas fa-lock me-1"></i> Non modifiable.</div>
          </div>
          <div class="col-sm-6">
            <label class="form-label fw-semibold text-dark small">Téléphone</label>
            <div class="input-group">
              <span class="input-group-text bg-light border-end-0" style="border-radius:12px 0 0 12px;"><i class="fas fa-phone text-muted"></i></span>
              <input type="tel" name="telephone" class="form-control form-control-premium border-start-0" style="border-radius:0 12px 12px 0;"
                     value="<?= $telephone ?>" placeholder="+229 00 00 00 00">
            </div>
          </div>
        </div>
        <div class="text-end">
          <button type="submit" class="btn btn-primary px-4 py-2 fw-bold btn-hover-scale" style="border-radius:10px; box-shadow: 0 4px 10px rgba(0,180,216,0.3);">
            <i class="fas fa-save me-2"></i> Enregistrer
          </button>
        </div>
      </form>
    </div>

    <!-- Détails professionnels -->
    <div class="card card-premium glass-card border-0 shadow-sm rounded-4 p-4 mb-4">
      <div class="d-flex align-items-center mb-4">
        <div class="rounded-circle bg-info bg-opacity-10 text-info d-flex align-items-center justify-content-center me-3" style="width:40px;height:40px;">
          <i class="fas fa-briefcase"></i>
        </div>
        <div>
          <h5 class="fw-bold mb-0 text-dark">Dossier professionnel</h5>
          <p class="text-muted small mb-0">Vos informations au sein du pressing.</p>
        </div>
      </div>

      <div class="row g-3">
        <div class="col-sm-6">
          <div class="p-3 rounded-4 border bg-light d-flex align-items-center">
            <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center me-3" style="width:40px;height:40px;">
              <i class="fas fa-user-shield"></i>
            </div>
            <div>
              <div class="text-muted small fw-semibold">Rôle système</div>
              <div class="fw-bold text-dark"><?= $role ?></div>
            </div>
          </div>
        </div>
        <div class="col-sm-6">
          <div class="p-3 rounded-4 border bg-light d-flex align-items-center">
            <div class="bg-info bg-opacity-10 text-info rounded-circle d-flex align-items-center justify-content-center me-3" style="width:40px;height:40px;">
              <i class="fas fa-user-tag"></i>
            </div>
            <div>
              <div class="text-muted small fw-semibold">Poste occupé</div>
              <div class="fw-bold text-dark"><?= $poste ?></div>
            </div>
          </div>
        </div>
        <div class="col-sm-6">
          <div class="p-3 rounded-4 border bg-light d-flex align-items-center">
            <div class="bg-warning bg-opacity-10 text-warning rounded-circle d-flex align-items-center justify-content-center me-3" style="width:40px;height:40px;">
              <i class="fas fa-calendar-check"></i>
            </div>
            <div>
              <div class="text-muted small fw-semibold">Date d'embauche</div>
              <div class="fw-bold text-dark"><?= $dateEmbauche ?></div>
            </div>
          </div>
        </div>
        <div class="col-sm-6">
          <div class="p-3 rounded-4 border bg-light d-flex align-items-center">
            <div class="bg-success bg-opacity-10 text-success rounded-circle d-flex align-items-center justify-content-center me-3" style="width:40px;height:40px;">
              <i class="fas fa-check-circle"></i>
            </div>
            <div>
              <div class="text-muted small fw-semibold">Statut actuel</div>
              <div class="fw-bold text-success">Actif</div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Sécurité -->
    <div class="card card-premium glass-card border-0 shadow-sm rounded-4 p-4">
      <div class="d-flex align-items-center mb-4">
        <div class="rounded-circle bg-danger bg-opacity-10 text-danger d-flex align-items-center justify-content-center me-3" style="width:40px;height:40px;">
          <i class="fas fa-shield-alt"></i>
        </div>
        <div>
          <h5 class="fw-bold mb-0 text-dark">Sécurité</h5>
          <p class="text-muted small mb-0">Gérez votre mot de passe et l'accès à votre compte.</p>
        </div>
      </div>

      <form action="index.php?action=employe-update-password" method="post">
        <div class="mb-4">
          <label class="form-label fw-semibold text-dark small">Mot de passe actuel</label>
          <div class="input-group">
            <span class="input-group-text bg-light border-end-0" style="border-radius:12px 0 0 12px;"><i class="fas fa-lock text-muted"></i></span>
            <input type="password" name="old_password" class="form-control form-control-premium border-start-0" style="border-radius:0 12px 12px 0;" placeholder="••••••••" required>
          </div>
        </div>
        <div class="row g-3 mb-4">
          <div class="col-sm-6">
            <label class="form-label fw-semibold text-dark small">Nouveau mot de passe</label>
            <div class="input-group">
              <span class="input-group-text bg-light border-end-0" style="border-radius:12px 0 0 12px;"><i class="fas fa-key text-muted"></i></span>
              <input type="password" name="new_password" class="form-control form-control-premium border-start-0" style="border-radius:0 12px 12px 0;" placeholder="••••••••" required>
            </div>
          </div>
          <div class="col-sm-6">
            <label class="form-label fw-semibold text-dark small">Confirmer le mot de passe</label>
            <div class="input-group">
              <span class="input-group-text bg-light border-end-0" style="border-radius:12px 0 0 12px;"><i class="fas fa-check-double text-muted"></i></span>
              <input type="password" name="confirm_password" class="form-control form-control-premium border-start-0" style="border-radius:0 12px 12px 0;" placeholder="••••••••" required>
            </div>
          </div>
        </div>
        <div class="d-flex justify-content-between align-items-center">
          <div class="small text-muted">
            <i class="fas fa-info-circle me-1"></i> 8 caractères minimum requis.
          </div>
          <button type="submit" class="btn text-white fw-bold px-4 py-2 btn-hover-scale" style="background:linear-gradient(135deg, #FFB703, #FB8500); border-radius:10px; box-shadow: 0 4px 10px rgba(251,133,0,0.3); border:none;">
            <i class="fas fa-key me-2"></i> Mettre à jour
          </button>
        </div>
      </form>
    </div>

  </div>
</div>

<?php require_once __DIR__ . '/../layouts/employe_footer.php'; ?>
