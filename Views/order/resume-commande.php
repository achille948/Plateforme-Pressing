<?php
$user   = $_SESSION['user'] ?? ['nom' => '', 'prenom' => '', 'role' => 'client'];
$root   = defined('ROOT_URL') ? ROOT_URL : '';
$panier = $panier ?? [];
$total  = $total  ?? 0;

$settings = [];
try {
  $pdo = new \PDO('mysql:host=localhost;dbname=pressing_db;charset=utf8mb4','root','',[
    \PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION]);
  $stmt = $pdo->query('SELECT cle, couleur FROM parametre_sys');
  while ($row = $stmt->fetch(\PDO::FETCH_ASSOC)) { $settings[$row['cle']] = $row['couleur']; }
} catch (\Throwable $e) { $settings = []; }
$appName  = $settings['app_name']  ?? 'Divine Press';
$logoPath = $settings['logo_path'] ?? ($root . '/assets/images/logo2.svg');

$pageTitle  = $appName . ' — Résumé de commande';
$activeNav  = 'commande';
$topbarIcon = 'list';
$topbarBread= 'Résumé';
$topbarSub  = 'Vérifiez votre commande avant de continuer';

require_once __DIR__ . '/../layouts/client_header.php';
?>

<div class="row g-4">
  <!-- Articles -->
  <div class="col-lg-8">
    <div class="card border-0 shadow-sm rounded-4 p-4">
      <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
          <h5 class="fw-bold mb-1 text-dark">Résumé de commande</h5>
          <p class="text-muted small mb-0">Passez en revue les articles ajoutés avant la livraison.</p>
        </div>
        <span class="badge bg-primary rounded-pill px-3 py-2"><?= count($panier) ?> article(s)</span>
      </div>

      <?php if (empty($panier)): ?>
        <div class="alert alert-info">
          Votre panier est vide. <a href="?action=nouvelle-commande" class="alert-link">Retour à la sélection</a>.
        </div>
      <?php else: ?>
        <?php foreach ($panier as $item): ?>
          <div class="d-flex align-items-center justify-content-between p-3 mb-2 rounded-3 border border-start border-4"
               style="border-left-color:#00B4D8 !important">
            <div>
              <div class="fw-semibold"><?= htmlspecialchars($item['nom_vetement'] ?? '') ?></div>
              <small class="text-muted">Service : <strong><?= htmlspecialchars($item['nom_service'] ?? 'N/A') ?></strong></small>
            </div>
            <div class="text-end">
              <div class="text-muted small mb-1">Qté : <strong><?= (int) $item['quantite'] ?></strong></div>
              <div class="fw-bold"><?= number_format((float)($item['prix'] ?? 0) * (int)($item['quantite'] ?? 1), 0, ',', ' ') ?> FCFA</div>
            </div>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </div>

  <!-- Montant & actions -->
  <div class="col-lg-4">
    <div class="card border-0 shadow-sm rounded-4 p-4 text-white" style="background:linear-gradient(135deg,#00B4D8,#0099B3)">
      <h6 class="fw-bold mb-3">Montant total</h6>
      <div class="d-flex justify-content-between mb-2">
        <span>Sous-total</span>
        <strong><?= number_format((float) $total, 0, ',', ' ') ?> FCFA</strong>
      </div>
      <div class="d-flex justify-content-between mb-3">
        <span>Frais de service</span>
        <strong>0 FCFA</strong>
      </div>
      <hr class="border-white opacity-25">
      <div class="d-flex justify-content-between align-items-center mb-4">
        <span class="fw-semibold">Total</span>
        <strong class="fs-5"><?= number_format((float) $total, 0, ',', ' ') ?> FCFA</strong>
      </div>
      <a href="?action=choix-livraison" class="btn btn-light fw-semibold w-100 mb-2">
        <i class="fas fa-truck me-2"></i> Continuer vers livraison
      </a>
      <a href="?action=nouvelle-commande" class="btn btn-outline-light btn-sm w-100">
        <i class="fas fa-plus-circle me-2"></i> Ajouter d'autres articles
      </a>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/../layouts/client_footer.php'; ?>
