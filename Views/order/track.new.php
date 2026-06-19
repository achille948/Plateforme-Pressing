<?php
$user = $_SESSION['user'] ?? ['nom' => 'Utilisateur', 'prenom' => '', 'role' => 'client'];
$commande = $commande ?? ['id' => 0, 'statut' => 'En attente', 'dateDepot' => date('Y-m-d H:i:s')];
$articles = $articles ?? [];
$mode_livraison = $mode_livraison ?? 'collecte';
$adresse_livraison = $adresse_livraison ?? '';
$quartier_livraison = $quartier_livraison ?? '';
$reservation = $reservation ?? [];
$total = $total ?? 0;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Divine Press — Suivi de commande</title>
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
    .timeline { position: relative; padding-left: 32px; }
    .timeline-item { margin-bottom: 28px; position: relative; }
    .timeline-item::before { content: ''; position: absolute; left: -28px; top: 4px; width: 18px; height: 18px; border-radius: 50%; background: #ddd; border: 3px solid white; }
    .timeline-item.active::before { background: #28a745; box-shadow: 0 0 0 4px rgba(40,167,69,0.1); }
    .timeline-item::after { content: ''; position: absolute; left: -20px; top: 24px; width: 2px; height: 30px; background: #ddd; }
    .timeline-item.active::after { background: #28a745; }
    .timeline-item:last-child::after { display: none; }
    .card-article { background: white; border-left: 4px solid #00B4D8; padding: 14px; margin-bottom: 12px; border-radius: 10px; }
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
          <div class="step-indicator"><i class="fas fa-tracking me-2"></i>Suivi</div>
          <span class="fw-bold" style="color:#0D1B2A;font-size:1rem">Suivi de la commande #<?= str_pad($commande['id'], 5, '0', STR_PAD_LEFT) ?></span>
        </div>
        <div class="col-md-6 d-flex align-items-center justify-content-end gap-3">
          <span class="text-muted small"><i class="fas fa-calendar-alt me-1"></i> <span id="today"></span></span>
          <img src="machine.jfif" alt="" class="avatar-sm border border-2" style="border-color:#00B4D8">
        </div>
      </div>
      <div class="p-4">
        <div class="row mb-4">
          <div class="col-md-8">
            <h2>Suivi de commande</h2>
            <small class="text-muted">Commande #<?= str_pad($commande['id'], 5, '0', STR_PAD_LEFT) ?></small>
          </div>
          <div class="col-md-4 text-md-end align-self-center">
            <span class="badge bg-warning text-dark"><i class="fas fa-hourglass-half me-1"></i> <?= htmlspecialchars($commande['statut']) ?></span>
          </div>
        </div>
        <div class="row">
          <div class="col-lg-6 mb-4">
            <h5 class="mb-4">Progression de la commande</h5>
            <div class="timeline">
              <div class="timeline-item active">
                <div>
                  <h6 class="mb-1">Commande confirmée</h6>
                  <small class="text-muted"><?= date('d/m/Y à H:i', strtotime($commande['dateDepot'] ?? 'now')) ?></small>
                </div>
              </div>
              <div class="timeline-item <?= in_array($commande['statut'], ['En lavage', 'En repassage', 'Prête'], true) ? 'active' : '' ?>">
                <div>
                  <h6 class="mb-1">En traitement</h6>
                  <small class="text-muted">Vos articles sont en cours de traitement.</small>
                </div>
              </div>
              <div class="timeline-item <?= stripos($commande['statut'], 'lavage') !== false ? 'active' : '' ?>">
                <div>
                  <h6 class="mb-1">En lavage</h6>
                  <small class="text-muted">Nous traitons vos articles.</small>
                </div>
              </div>
              <div class="timeline-item <?= stripos($commande['statut'], 'repassage') !== false ? 'active' : '' ?>">
                <div>
                  <h6 class="mb-1">En repassage</h6>
                  <small class="text-muted">Finition en cours.</small>
                </div>
              </div>
              <div class="timeline-item <?= $commande['statut'] === 'Prête' ? 'active' : '' ?>">
                <div>
                  <h6 class="mb-1">Prête à la livraison</h6>
                  <small class="text-muted">Votre commande est prête.</small>
                </div>
              </div>
              <div class="timeline-item <?= $commande['statut'] === 'Livrée' ? 'active' : '' ?>">
                <div>
                  <h6 class="mb-1">Livrée</h6>
                  <small class="text-muted">Votre commande est entre vos mains.</small>
                </div>
              </div>
            </div>
          </div>
          <div class="col-lg-6">
            <h5 class="mb-3">Détails de la commande</h5>
            <div class="card p-3 mb-3" style="border-radius: 12px;">
              <h6 class="mb-3">Articles (<?= count($articles) ?>)</h6>
              <div style="max-height: 260px; overflow-y: auto;">
                <?php foreach ($articles as $article): ?>
                  <div class="card-article">
                    <div class="row align-items-center">
                      <div class="col">
                        <strong><?= htmlspecialchars($article['nom_vetement']) ?></strong><br>
                        <small class="text-muted"><?= htmlspecialchars($article['nom_service'] ?? '') ?></small>
                      </div>
                      <div class="col-auto">
                        <small class="text-muted">Qté: <?= (int)$article['quantite'] ?></small>
                      </div>
                    </div>
                  </div>
                <?php endforeach; ?>
              </div>
            </div>
            <div class="card p-3 mb-3" style="border-radius: 12px;">
              <h6 class="mb-2"><i class="fas fa-truck" style="color: #00B4D8;"></i> Livraison</h6>
              <div><small class="text-muted">Mode:</small><br><strong><?= htmlspecialchars(ucfirst($mode_livraison)) ?></strong></div>
              <?php if ($mode_livraison === 'livraison' && $adresse_livraison): ?>
                <div class="mt-2"><small class="text-muted">Adresse:</small><br><strong><?= htmlspecialchars($adresse_livraison) ?></strong></div>
              <?php endif; ?>
              <?php if (!empty($reservation['date_reservation'])): ?>
                <div class="mt-2"><small class="text-muted">Date prévue:</small><br><strong><?= date('d/m/Y', strtotime($reservation['date_reservation'])) ?></strong></div>
              <?php endif; ?>
            </div>
            <div class="card p-3" style="border-radius: 12px; background: linear-gradient(135deg, #00B4D8 0%, #0099B3 100%); color: white;">
              <div class="row">
                <div class="col">Montant total:</div>
                <div class="col-auto"><strong><?= number_format($total, 0, ',', ' ') ?> FCFA</strong></div>
              </div>
            </div>
          </div>
        </div>
        <div class="mt-4">
          <a href="?action=historique-commandes" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Retour à l'historique</a>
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
