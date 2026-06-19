<?php
/**
 * Vue du profil client - Intégrée au layout standard
 */
$user      = $user ?? ($_SESSION['user'] ?? ['nom' => 'Utilisateur', 'prenom' => '', 'role' => 'client']);
$root      = defined('ROOT_URL') ? ROOT_URL : '';

$pageTitle  = 'Mon Profil';
$activeNav  = 'profil';
$topbarIcon = 'user';
$topbarBread= 'Profil';
$topbarSub  = 'Gérez vos informations personnelles et de livraison';

$extraHead  = '
<style>
  .profile-section {
    background: #ffffff;
    border: 1px solid #E4EAF0;
    border-radius: 18px;
    box-shadow: 0 16px 30px rgba(13, 27, 42, 0.08);
    padding: 24px;
    margin-bottom: 24px;
  }
  .avatar-placeholder {
    width: 100px;
    height: 100px;
    border-radius: 50%;
    background: linear-gradient(135deg, #00B4D8 0%, #0099B3 100%);
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 40px;
  }
</style>';

require_once __DIR__ . '/../layouts/client_header.php';
?>

<div class="row g-4">
  <div class="col-lg-12">

    <!-- PROFIL PERSONNEL -->
    <div class="profile-section">
      <div class="row align-items-center mb-4">
        <div class="col-md-2 text-center text-md-start">
          <?php 
            $photoPath = !empty($user['photo_profil']) && file_exists($user['photo_profil']) 
              ? $user['photo_profil'] 
              : null;
          ?>
          <div id="profile-avatar" class="avatar-placeholder mx-auto mx-md-0" style="width:100px;height:100px;border:3px solid #00B4D8;cursor:pointer;position:relative;overflow:hidden">
            <?php if ($photoPath): ?>
              <img src="<?= htmlspecialchars($photoPath) ?>" alt="Photo profil" style="width:100%;height:100%;object-fit:cover">
            <?php else: ?>
              <i class="fas fa-user"></i>
            <?php endif; ?>
          </div>
          <small class="text-muted d-block mt-2 text-center">Cliquer pour changer</small>
          <input type="file" id="photo-input" accept="image/*" style="display:none">
        </div>
        <div class="col-md-10 text-center text-md-start mt-3 mt-md-0">
          <h5 class="fw-bold mb-1"><?= htmlspecialchars(($user['nom'] ?? '') . ' ' . ($user['prenom'] ?? '')) ?></h5>
          <small class="text-muted d-block mb-1"><?= htmlspecialchars($user['email'] ?? '') ?></small>
          <small class="text-muted">Membre depuis : <?= !empty($user['dateInscription']) ? date('d/m/Y', strtotime($user['dateInscription'])) : date('d/m/Y') ?></small>
        </div>
      </div>

      <hr>

      <!-- Formulaire d'édition -->
      <form id="profile-form">
        <div class="row mb-3">
          <div class="col-md-6 mb-2">
            <label class="form-label fw-semibold">Nom</label>
            <input type="text" class="form-control" id="nom" name="nom" value="<?= htmlspecialchars($user['nom'] ?? '') ?>">
          </div>
          <div class="col-md-6 mb-2">
            <label class="form-label fw-semibold">Prénom</label>
            <input type="text" class="form-control" id="prenom" name="prenom" value="<?= htmlspecialchars($user['prenom'] ?? '') ?>">
          </div>
        </div>

        <div class="mb-3">
          <label class="form-label fw-semibold">Email</label>
          <input type="email" class="form-control bg-light" value="<?= htmlspecialchars($user['email'] ?? '') ?>" disabled>
          <small class="text-muted">L'adresse email ne peut pas être modifiée.</small>
        </div>

        <button type="button" class="btn btn-primary" id="btn-save-profile">
          <i class="fas fa-save me-2"></i>Enregistrer les modifications
        </button>
      </form>
    </div>

    <!-- ADRESSE -->
    <div class="profile-section">
      <h5 class="fw-bold mb-3 text-dark"><i class="fas fa-map-marker-alt text-success me-2"></i>Adresse de livraison</h5>
      <form id="address-form">
        <div class="row mb-3">
          <div class="col-md-8 mb-2">
            <label class="form-label fw-semibold">Adresse complète</label>
            <input type="text" class="form-control" id="adresse" name="adresse" 
                   value="<?= htmlspecialchars($user['adresse'] ?? '') ?>" 
                   placeholder="Ex: 42 Boulevard des Fleurs">
          </div>
          <div class="col-md-4 mb-2">
            <label class="form-label fw-semibold">Quartier</label>
            <input type="text" class="form-control" id="quartier" name="quartier" 
                   value="<?= htmlspecialchars($user['quartier'] ?? '') ?>"
                   placeholder="Ex: Fidjrossè">
          </div>
        </div>

        <button type="button" class="btn btn-success text-white" id="btn-save-address">
          <i class="fas fa-save me-2"></i>Enregistrer l'adresse
        </button>
      </form>
    </div>

    <!-- MOT DE PASSE -->
    <div class="profile-section">
      <h5 class="fw-bold mb-3 text-dark"><i class="fas fa-key text-warning me-2"></i>Modifier le mot de passe</h5>
      <form id="password-form">
        <div class="mb-3">
          <label class="form-label fw-semibold">Mot de passe actuel</label>
          <input type="password" class="form-control" id="old_password" name="old_password" placeholder="••••••••">
        </div>

        <div class="row mb-3">
          <div class="col-md-6 mb-2">
            <label class="form-label fw-semibold">Nouveau mot de passe</label>
            <input type="password" class="form-control" id="new_password" name="new_password" placeholder="••••••••">
          </div>
          <div class="col-md-6 mb-2">
            <label class="form-label fw-semibold">Confirmer le nouveau mot de passe</label>
            <input type="password" class="form-control" id="confirm_password" placeholder="••••••••">
          </div>
        </div>

        <small class="text-muted d-block mb-3">
          Le mot de passe doit contenir au moins 8 caractères.
        </small>

        <button type="button" class="btn btn-warning text-white" id="btn-change-password">
          <i class="fas fa-key me-2"></i>Changer le mot de passe
        </button>
      </form>
    </div>

  </div>
</div>

<?php
$extraScripts = '
<script>
  // Enregistrer le profil
  document.getElementById("btn-save-profile").addEventListener("click", function() {
    const nom = document.getElementById("nom").value.trim();
    const prenom = document.getElementById("prenom").value.trim();

    if (!nom || !prenom) {
      alert("Veuillez remplir le nom et le prénom.");
      return;
    }

    fetch("index.php?action=profile-update", {
      method: "POST",
      headers: { "Content-Type": "application/x-www-form-urlencoded" },
      body: `nom=${encodeURIComponent(nom)}&prenom=${encodeURIComponent(prenom)}`
    })
    .then(res => res.json())
    .then(data => {
      alert(data.message);
      if (data.success) {
        location.reload();
      }
    })
    .catch(() => alert("Erreur réseau."));
  });

  // Enregistrer l\'adresse
  document.getElementById("btn-save-address").addEventListener("click", function() {
    const adresse = document.getElementById("adresse").value.trim();
    const quartier = document.getElementById("quartier").value.trim();

    fetch("index.php?action=profile-address", {
      method: "POST",
      headers: { "Content-Type": "application/x-www-form-urlencoded" },
      body: `adresse=${encodeURIComponent(adresse)}&quartier=${encodeURIComponent(quartier)}`
    })
    .then(res => res.json())
    .then(data => {
      alert(data.message);
      if (data.success) {
        location.reload();
      }
    })
    .catch(() => alert("Erreur réseau."));
  });

  // Enregistrer le mot de passe
  document.getElementById("btn-change-password").addEventListener("click", function() {
    const oldPassword = document.getElementById("old_password").value;
    const newPassword = document.getElementById("new_password").value;
    const confirmPassword = document.getElementById("confirm_password").value;

    if (!oldPassword || !newPassword || !confirmPassword) {
      alert("Veuillez remplir tous les champs.");
      return;
    }

    if (newPassword !== confirmPassword) {
      alert("Les mots de passe ne correspondent pas.");
      return;
    }

    if (newPassword.length < 8) {
      alert("Le mot de passe doit contenir au moins 8 caractères.");
      return;
    }

    fetch("index.php?action=profile-password", {
      method: "POST",
      headers: { "Content-Type": "application/x-www-form-urlencoded" },
      body: `old_password=${encodeURIComponent(oldPassword)}&new_password=${encodeURIComponent(newPassword)}`
    })
    .then(res => res.json())
    .then(data => {
      alert(data.message);
      if (data.success) {
        document.getElementById("password-form").reset();
      }
    })
    .catch(() => alert("Erreur réseau."));
  });

  // Gérer le changement de photo de profil
  const profileAvatar = document.getElementById("profile-avatar");
  const photoInput = document.getElementById("photo-input");

  if (profileAvatar && photoInput) {
    profileAvatar.addEventListener("click", function() {
      photoInput.click();
    });

    photoInput.addEventListener("change", function(e) {
      const file = e.target.files[0];
      if (!file) return;

      if (file.size > 5 * 1024 * 1024) {
        alert("La photo ne doit pas dépasser 5 Mo.");
        return;
      }

      if (!file.type.startsWith("image/")) {
        alert("Veuillez sélectionner une image valide.");
        return;
      }

      const formData = new FormData();
      formData.append("photo", file);

      fetch("index.php?action=profile-upload-photo", {
        method: "POST",
        body: formData
      })
      .then(res => res.json())
      .then(data => {
        if (data.success) {
          const reader = new FileReader();
          reader.onload = function(event) {
            profileAvatar.innerHTML = `<img src="${event.target.result}" alt="Photo profil" style="width:100%;height:100%;object-fit:cover">`;
          };
          reader.readAsDataURL(file);
          alert("Photo de profil mise à jour !");
        } else {
          alert("Erreur: " + data.message);
        }
      })
      .catch(() => alert("Une erreur est survenue lors de l\'envoi."));
    });
  }
</script>';

require_once __DIR__ . '/../layouts/client_footer.php';
?>
