<?php
$user = $_SESSION['user'] ?? ['nom' => 'Utilisateur', 'prenom' => '', 'role' => 'client'];
$panier = $panier ?? [];
$total = $total ?? 0;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Divine Press — Résumé de commande</title>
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
    .card-article { background: white; border-left: 4px solid #00B4D8; padding: 16px; margin-bottom: 12px; border-radius: 8px; }
    .card-article:hover { box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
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
          <div class="step-indicator"><i class="fas fa-list me-2"></i>Résumé</div>
          <span class="fw-bold" style="color:#0D1B2A;font-size:1rem">Vérifiez votre commande</span>
        </div>
        <div class="col-md-6 d-flex align-items-center justify-content-end gap-3">
          <span class="text-muted small"><i class="fas fa-calendar-alt me-1"></i> <span id="today"></span></span>
          <img src="machine.jfif" alt="" class="avatar-sm border border-2" style="border-color:#00B4D8">
        </div>
      </div>
      <div class="p-4">
        <div class="row gy-4">
          <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4 p-4">
              <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                  <h3 class="fw-bold mb-1">Résumé de commande</h3>
                  <p class="text-muted mb-0">Passez en revue les articles ajoutés avant la livraison.</p>
                </div>
                <span class="badge bg-primary rounded-pill px-3 py-2"><?= count($panier) ?> article(s)</span>
              </div>
              <?php if (empty($panier)): ?>
                <div class="alert alert-info">Votre panier est vide. <a href="?action=nouvelle-commande">Retour à la sélection</a>.</div>
              <?php else: ?>
                <?php foreach ($panier as $item): ?>
                  <div class="card-article">
                    <div class="row align-items-center">
                      <div class="col">
                        <h6 class="mb-1"><?php echo htmlspecialchars($item['nom_vetement']); ?></h6>
                        <small class="text-muted">Service: <strong><?php echo htmlspecialchars($item['nom_service'] ?? 'N/A'); ?></strong></small>
                      </div>
                      <div class="col-auto text-end">
                        <div class="text-muted mb-1">Qté: <strong><?php echo (int)$item['quantite']; ?></strong></div>
                        <div><strong><?php echo number_format(($item['prix'] * $item['quantite']), 0, ',', ' '); ?> FCFA</strong></div>
                      </div>
                    </div>
                  </div>
                <?php endforeach; ?>
              <?php endif; ?>
            </div>
          </div>
          <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 p-4 h-100" style="background: linear-gradient(135deg, #00B4D8 0%, #0099B3 100%); color: white;">
              <h5 class="fw-bold mb-3">Montant</h5>
              <div class="mb-3">
                <div class="d-flex justify-content-between mb-2">
                  <span>Sous-total</span>
                  <strong><?php echo number_format($total, 0, ',', ' '); ?> FCFA</strong>
                </div>
                <div class="d-flex justify-content-between">
                  <span>Frais de service</span>
                  <strong>0 FCFA</strong>
                </div>
              </div>
              <hr class="border-white opacity-25">
              <div class="d-flex justify-content-between align-items-center mb-3">
                <span class="fw-semibold">Total</span>
                <strong class="fs-5"><?php echo number_format($total, 0, ',', ' '); ?> FCFA</strong>
              </div>
              <a href="?action=choix-livraison" class="btn btn-light btn-lg w-100">Continuer vers livraison</a>
              <a href="?action=nouvelle-commande" class="btn btn-outline-light btn-sm w-100 mt-3">Modifier la sélection</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<script>
  const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
  document.getElementById('today').textContent = new Date().toLocaleDateString('fr-FR', options);
</script>
</body>
</html>
