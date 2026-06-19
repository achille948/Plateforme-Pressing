<?php
$user = $_SESSION['user'] ?? ['nom' => 'Utilisateur', 'prenom' => '', 'role' => 'client'];
$mode_livraison = $mode_livraison ?? 'collecte';
$type_service = $type_service ?? 'classique';
$is_express = $is_express ?? false;
$frais_service = $frais_service ?? 0;
$frais_livraison = $frais_livraison ?? 0;
$grand_total = $grand_total ?? 0;
$total = $total ?? 0;
$adresse_livraison = $adresse_livraison ?? '';
$quartier_livraison = $quartier_livraison ?? '';
$date_livraison = $date_livraison ?? '';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Divine Press — Choix de livraison</title>
  <link rel="stylesheet" href="assets/css/bootstrap.min.css">
  <link rel="stylesheet" href="assets/css/all.min.css">
  <style>
    @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
    body { background-color: #F2F5F9; font-family: 'Segoe UI', sans-serif; animation: fadeIn 0.5s ease-out; }
    .sidebar { min-height: 100vh; position: sticky; top: 0; overflow-y: auto; }
    .nav-btn { width: 100%; text-align: left; border-radius: 8px; transition: all 0.3s ease; }
    .nav-btn:hover { transform: translateX(6px); background-color: rgba(0,180,216,0.1); }
    .nav-btn.active { background-color: #1E3A5F !important; color: #fff !important; }
    .nav-btn-text { color: #0D1B2A; transition: color 0.3s ease; }
    .nav-btn:hover .nav-btn-text { color: #00B4D8; }
    .avatar-sm { width: 36px; height: 36px; border-radius: 50%; object-fit: cover; }
    .step-indicator { font-size: 0.75rem; letter-spacing: 1px; text-transform: uppercase; color: #1E3A5F; font-weight: 600; }
    .delivery-option { border: 2px solid #ddd; padding: 22px; border-radius: 14px; cursor: pointer; transition: all 0.3s ease; }
    .delivery-option:hover { border-color: #00B4D8; background-color: rgba(0,180,216,0.06); }
    .delivery-option.active { border-color: #00B4D8; background-color: rgba(0,180,216,0.14); box-shadow: 0 10px 24px rgba(0,180,216,0.12); }
  </style>
</head>
<body>
<div class="container-fluid">
  <div class="row g-0">
    <div class="col-md-2 sidebar bg-light py-3 px-2 border-end">
      <div class="text-center mb-3 pb-3 border-bottom">
        <img src="logo2.webp" alt="Logo" class="avatar-sm mb-2" style="width:64px;height:64px;border:2px solid #00B4D8">
        <div class="fw-bold small" style="color:#0D1B2A">Divine Press</div>
        <div class="text-muted" style="font-size:.65rem;letter-spacing:1px;text-transform:uppercase">Client</div>
      </div>
      <div class="text-muted text-center mb-2 fw-semibold" style="font-size:.63rem;text-transform:uppercase;letter-spacing:2px">Navigation</div>
      <a href="?action=dashboard-client" class="btn btn-sm nav-btn border-0 mb-1 d-flex align-items-center gap-2">
        <i class="fas fa-home mx-2"></i> <span class="nav-btn-text">Accueil</span>
      </a>
      <a href="?action=nouvelle-commande" class="btn btn-sm nav-btn border-0 mb-1 d-flex align-items-center gap-2 active">
        <i class="fas fa-shopping-bag mx-2"></i> <span class="nav-btn-text">Nouvelle commande</span>
      </a>
      <a href="?action=historique-commandes" class="btn btn-sm nav-btn border-0 mb-1 d-flex align-items-center gap-2">
        <i class="fas fa-history mx-2"></i> <span class="nav-btn-text">Historique</span>
      </a>
      <a href="?action=profile" class="btn btn-sm nav-btn border-0 mb-1 d-flex align-items-center gap-2">
        <i class="fas fa-user mx-2"></i> <span class="nav-btn-text">Profil</span>
      </a>
      <hr class="border-muted my-3">
      <div class="d-flex align-items-center gap-2 px-2 py-2 rounded-3 mb-2" style="background:#F8F9FA">
        <img src="machine.jfif" alt="" class="avatar-sm flex-shrink-0">
        <div>
          <div class="fw-semibold" style="font-size:.8rem;color:#0D1B2A"><?= htmlspecialchars($user['nom'] . ' ' . $user['prenom']) ?></div>
          <div style="font-size:.68rem;color:#6C757D"><?= strtoupper($user['role']) ?></div>
        </div>
      </div>
      <a href="?action=logout" class="btn btn-sm btn-outline-danger w-100"><i class="fas fa-sign-out-alt me-1 mx-1"></i> Déconnecter</a>
    </div>
    <div class="col-md-10 p-0">
      <div class="row g-0 py-3 px-4 mx-3 bg-white border-bottom align-items-center sticky-top" style="z-index:100">
        <div class="col-md-6">
          <div class="step-indicator"><i class="fas fa-truck me-2"></i>Livraison</div>
          <span class="fw-bold" style="color:#0D1B2A;font-size:1rem">Choisissez votre mode de livraison</span>
        </div>
        <div class="col-md-6 d-flex align-items-center justify-content-end gap-3">
          <span class="text-muted small"><i class="fas fa-calendar-alt me-1"></i> <span id="today"></span></span>
          <img src="machine.jfif" alt="" class="avatar-sm border border-2" style="border-color:#00B4D8">
        </div>
      </div>
      <div class="p-4">
        <form id="delivery-form">
          <div class="row g-3 mb-4">
            <div class="col-md-6">
              <div class="delivery-option" data-mode="collecte">
                <div class="d-flex align-items-start gap-3">
                  <div><i class="fas fa-store" style="font-size: 32px; color: #00B4D8;"></i></div>
                  <div class="flex-grow-1">
                    <h5 class="mb-1">Collecte en magasin</h5>
                    <p class="text-muted mb-2">Récupérez votre commande à notre adresse</p>
                    <small class="text-muted"><strong>Frais de livraison:</strong> 0 FCFA</small>
                  </div>
                </div>
                <input type="radio" name="mode" value="collecte" style="display: none;" <?= $mode_livraison === 'collecte' ? 'checked' : '' ?>>
              </div>
            </div>
            <div class="col-md-6">
              <div class="delivery-option" data-mode="livraison">
                <div class="d-flex align-items-start gap-3">
                  <div><i class="fas fa-truck" style="font-size: 32px; color: #00B4D8;"></i></div>
                  <div class="flex-grow-1">
                    <h5 class="mb-1">Livraison à domicile</h5>
                    <p class="text-muted mb-2">Nous livrons à votre adresse</p>
                    <small class="text-muted"><strong>Frais de livraison:</strong> 1000 FCFA</small>
                  </div>
                </div>
                <input type="radio" name="mode" value="livraison" style="display: none;" <?= $mode_livraison === 'livraison' ? 'checked' : '' ?>>
              </div>
            </div>
          </div>
          <div class="row g-3 mb-4">
            <div class="col-md-6">
              <div class="delivery-option" data-type="classique">
                <div class="d-flex align-items-start gap-3">
                  <div><i class="fas fa-clock" style="font-size: 32px; color: #00B4D8;"></i></div>
                  <div class="flex-grow-1">
                    <h5 class="mb-1">Service classique</h5>
                    <p class="text-muted mb-2">Le délai normal de traitement s'applique.</p>
                  </div>
                </div>
                <input type="radio" name="type_service" value="classique" style="display: none;" <?= $type_service === 'classique' ? 'checked' : '' ?>>
              </div>
            </div>
            <div class="col-md-6">
              <div class="delivery-option" data-type="express">
                <div class="d-flex align-items-start gap-3">
                  <div><i class="fas fa-bolt" style="font-size: 32px; color: #00B4D8;"></i></div>
                  <div class="flex-grow-1">
                    <h5 class="mb-1">Service express</h5>
                    <p class="text-muted mb-2">Votre commande est traitée plus rapidement (+50% du montant).</p>
                  </div>
                </div>
                <input type="radio" name="type_service" value="express" style="display: none;" <?= $type_service === 'express' ? 'checked' : '' ?>>
              </div>
            </div>
          </div>
          <div id="delivery-address" style="display: <?= $mode_livraison === 'livraison' ? 'block' : 'none' ?>;">
            <h5 class="mb-3">Adresse de livraison</h5>
            <div class="row g-3 mb-3">
              <div class="col-md-8">
                <label class="form-label">Adresse complète</label>
                <input type="text" class="form-control" id="adresse" name="adresse" placeholder="Ex: 42 Boulevard des Fleurs" value="<?= htmlspecialchars($adresse_livraison) ?>">
              </div>
              <div class="col-md-4">
                <label class="form-label">Quartier</label>
                <input type="text" class="form-control" id="quartier" name="quartier" placeholder="Ex: Mimboman" value="<?= htmlspecialchars($quartier_livraison) ?>">
              </div>
            </div>
            <div class="row g-3 mb-4">
              <div class="col-md-6">
                <label class="form-label">Date de livraison préférée</label>
                <input type="date" class="form-control" id="date" name="date" value="<?= htmlspecialchars($date_livraison) ?>">
              </div>
            </div>
          </div>
          <div class="row mb-3">
            <div class="col-md-8">
              <div class="card border-0 shadow-sm rounded-4 p-4">
                <div class="d-flex justify-content-between mb-2">
                  <span>Sous-total</span>
                  <strong><?= number_format($total, 0, ',', ' ') ?> FCFA</strong>
                </div>
                <div class="d-flex justify-content-between mb-2">
                  <span>Frais de service<?= $is_express ? ' (express)' : '' ?></span>
                  <strong><?= number_format($frais_service, 0, ',', ' ') ?> FCFA</strong>
                </div>
                <div class="d-flex justify-content-between mb-2">
                  <span>Frais de livraison</span>
                  <strong><?= number_format($frais_livraison, 0, ',', ' ') ?> FCFA</strong>
                </div>
                <hr>
                <div class="d-flex justify-content-between fw-semibold">
                  <span>Total estimé</span>
                  <strong><?= number_format($grand_total, 0, ',', ' ') ?> FCFA</strong>
                </div>
              </div>
            </div>
            <div class="col-md-4 text-end d-flex flex-column justify-content-between">
              <a href="index.php?action=resume-commande" class="btn btn-outline-secondary mb-2"><i class="fas fa-arrow-left"></i> Retour</a>
              <button type="button" class="btn btn-primary" id="btn-continue"><i class="fas fa-arrow-right"></i> Continuer vers paiement</button>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
<script>
  const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
  document.getElementById('today').textContent = new Date().toLocaleDateString('fr-FR', options);
  function updateInitialSelection() {
    document.querySelectorAll('input[type="radio"]:checked').forEach(input => {
      const container = input.closest('.delivery-option');
      if (container) container.classList.add('active');
    });
  }
  function initDeliverySelectors() {
    document.querySelectorAll('.delivery-option').forEach(option => {
      option.addEventListener('click', function() {
        if (this.dataset.mode) {
          document.querySelectorAll('.delivery-option[data-mode]').forEach(o => o.classList.remove('active'));
          this.classList.add('active');
          const radio = this.querySelector('input[name="mode"]');
          if (radio) radio.checked = true;
          document.getElementById('delivery-address').style.display = this.dataset.mode === 'livraison' ? 'block' : 'none';
        }
        if (this.dataset.type) {
          document.querySelectorAll('.delivery-option[data-type]').forEach(o => o.classList.remove('active'));
          this.classList.add('active');
          const radio = this.querySelector('input[name="type_service"]');
          if (radio) radio.checked = true;
        }
      });
    });
  }
  initDeliverySelectors();
  updateInitialSelection();
  document.getElementById('btn-continue').addEventListener('click', function() {
    const modeInput = document.querySelector('input[name="mode"]:checked');
    const typeInput = document.querySelector('input[name="type_service"]:checked');
    if (!modeInput || !typeInput) {
      alert('Veuillez sélectionner un mode de livraison et un type de service');
      return;
    }
    const adresse = document.getElementById('adresse').value.trim();
    const quartier = document.getElementById('quartier').value.trim();
    const date = document.getElementById('date').value.trim();
    if (modeInput.value === 'livraison' && (!adresse || !quartier)) {
      alert('Veuillez remplir l’adresse et le quartier pour la livraison.');
      return;
    }
    fetch('index.php?action=commande-mettre-a-jour-livraison', {
      method: 'POST',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
      body: `mode=${encodeURIComponent(modeInput.value)}&type_service=${encodeURIComponent(typeInput.value)}&adresse=${encodeURIComponent(adresse)}&quartier=${encodeURIComponent(quartier)}&date=${encodeURIComponent(date)}`
    })
    .then(res => res.json())
    .then(data => {
      if (data.success) {
        window.location.href = 'index.php?action=paiement-commande';
      } else {
        alert(data.message || 'Une erreur est survenue lors de la sauvegarde de la livraison.');
      }
    })
    .catch(() => alert('Impossible de sauvegarder les options de livraison.'));
  });
</script>
</body>
</html>
