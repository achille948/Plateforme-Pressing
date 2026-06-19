<?php
$user = $_SESSION['user'] ?? ['nom' => 'Utilisateur', 'prenom' => '', 'role' => 'client'];
$commande = $commande ?? ['statut' => 'En attente', 'id' => 0];
$articles = $articles ?? [];
$total = $total ?? 0;
$mode_livraison = $mode_livraison ?? 'collecte';
$adresse_livraison = $adresse_livraison ?? '';
$quartier_livraison = $quartier_livraison ?? '';
$type_service = $type_service ?? 'classique';
$is_express = $is_express ?? false;
$methode_paiement = $methode_paiement ?? 'Non précisé';
$paiement_initial = $paiement_initial ?? 0;
$paiement_restant = $paiement_restant ?? 0;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Divine Press — Confirmation de commande</title>
  <link rel="stylesheet" href="assets/css/bootstrap.min.css">
  <link rel="stylesheet" href="assets/css/all.min.css">
  <style>
    @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
    @keyframes pulse { 0%, 100% { transform: scale(1); } 50% { transform: scale(1.05); } }
    body { background-color: #F2F5F9; font-family: 'Segoe UI', sans-serif; animation: fadeIn 0.5s ease-out; }
    .sidebar { min-height: 100vh; position: sticky; top: 0; overflow-y: auto; }
    .nav-btn { width: 100%; text-align: left; border-radius: 8px; transition: all 0.3s ease; }
    .nav-btn:hover { transform: translateX(6px); background-color: rgba(0,180,216,0.1); }
    .nav-btn.active { background-color: #1E3A5F !important; color: #fff !important; }
    .nav-btn-text { color: #0D1B2A; transition: color 0.3s ease; }
    .nav-btn:hover .nav-btn-text { color: #00B4D8; }
    .avatar-sm { width: 36px; height: 36px; border-radius: 50%; object-fit: cover; }
    .step-indicator { font-size: 0.75rem; letter-spacing: 1px; text-transform: uppercase; color: #1E3A5F; font-weight: 600; }
    .success-icon { font-size: 64px; color: #28a745; animation: pulse 1s infinite; }
    .card-detail { background: white; padding: 18px; border-radius: 16px; margin-bottom: 16px; }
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
          <div class="step-indicator"><i class="fas fa-check-circle me-2"></i>Confirmation</div>
          <span class="fw-bold" style="color:#0D1B2A;font-size:1rem">Votre commande est confirmée!</span>
        </div>
        <div class="col-md-6 d-flex align-items-center justify-content-end gap-3">
          <span class="text-muted small"><i class="fas fa-calendar-alt me-1"></i> <?= date('d/m/Y') ?></span>
          <img src="machine.jfif" alt="" class="avatar-sm border border-2" style="border-color:#00B4D8">
        </div>
      </div>
      <div class="p-4">
        <div class="card-detail text-center mb-4">
          <i class="fas fa-check-circle success-icon"></i>
          <h2 class="mt-3">Commande enregistrée</h2>
          <p class="text-muted">Merci ! Votre commande a bien été prise en compte. Vous pouvez suivre son avancée dans votre espace.</p>
        </div>
        <div class="row g-4">
          <div class="col-lg-6">
            <div class="card-detail">
              <small class="text-muted">Statut</small>
              <div class="mt-2"><span class="badge bg-warning text-dark" style="font-size: 14px;"><i class="fas fa-hourglass-half"></i> <?= htmlspecialchars($commande['statut']) ?></span></div>
            </div>
            <div class="card-detail">
              <small class="text-muted d-block mb-2">Articles commandés</small>
              <div style="max-height: 220px; overflow-y: auto;">
                <?php foreach ($articles as $article): ?>
                  <div class="row mb-2 pb-2" style="border-bottom: 1px solid #eee;">
                    <div class="col">
                      <small><?= htmlspecialchars($article['nom_vetement']) ?></small>
                    </div>
                    <div class="col-auto">
                      <small class="text-muted">Qté: <?= (int)$article['quantite'] ?></small>
                    </div>
                    <div class="col-auto">
                      <small><strong><?= number_format(($article['prix_unitaire'] * $article['quantite']), 0, ',', ' ') ?> FCFA</strong></small>
                    </div>
                  </div>
                <?php endforeach; ?>
              </div>
            </div>
          </div>
          <div class="col-lg-6">
            <div class="card-detail" style="background: linear-gradient(135deg, #00B4D8 0%, #0099B3 100%); color: white;">
              <div class="row">
                <div class="col">Montant total:</div>
                <div class="col-auto"><strong style="font-size: 20px;"><?= number_format($total, 0, ',', ' ') ?> FCFA</strong></div>
              </div>
            </div>
            <div class="card-detail">
              <small class="text-muted d-block mb-2">Informations de livraison</small>
              <div><strong>Mode:</strong> <span class="badge bg-info"><?= htmlspecialchars(ucfirst($mode_livraison)) ?></span></div>
              <?php if ($mode_livraison === 'livraison'): ?>
                <div class="mt-2"><small class="text-muted">Adresse:</small><br><strong><?= htmlspecialchars($adresse_livraison ?: 'Non spécifiée') ?></strong><br><span class="text-muted"><?= htmlspecialchars($quartier_livraison) ?></span></div>
              <?php else: ?>
                <div class="mt-2"><small class="text-muted">À récupérer en magasin</small></div>
              <?php endif; ?>
            </div>
            <div class="card-detail">
              <small class="text-muted d-block mb-2">Détails du service</small>
              <div><strong>Type de service:</strong> <?= htmlspecialchars($type_service) ?></div>
              <div class="mt-2"><strong>Express:</strong> <?= $is_express ? 'Oui' : 'Non' ?></div>
            </div>
            <div class="card-detail">
              <small class="text-muted d-block mb-2">Paiement</small>
              <div><strong>Mode choisi:</strong> <?= htmlspecialchars($methode_paiement) ?></div>
              <div class="mt-2"><strong>Montant payé:</strong> <?= number_format($paiement_initial, 0, ',', ' ') ?> FCFA</div>
              <div class="mt-2"><strong>Montant restant:</strong> <?= number_format($paiement_restant, 0, ',', ' ') ?> FCFA</div>
            </div>
          </div>
        </div>
        <div class="d-grid gap-2 mt-4">
          <a href="?action=suivi-commande&id=<?= urlencode($commande['id']) ?>" class="btn btn-primary btn-lg"><i class="fas fa-location-arrow me-2"></i> Suivre ma commande</a>
          <a href="?action=dashboard-client" class="btn btn-outline-secondary btn-lg"><i class="fas fa-home me-2"></i> Retour au tableau de bord</a>
        </div>
      </div>
    </div>
  </div>
</div>
</body>
</html>
