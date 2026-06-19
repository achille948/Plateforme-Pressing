<?php
$user              = $_SESSION['user'] ?? ['nom' => '', 'prenom' => '', 'role' => 'client'];
$root              = defined('ROOT_URL') ? ROOT_URL : '';
$commande          = $commande          ?? [];
$articles          = $articles          ?? [];
$total             = $total             ?? 0;
$fraisLivraison    = $reservation['frais_livraison'] ?? 0;
$fraisService      = $reservation['frais_service']   ?? 0;
$grandTotal        = $total + $fraisLivraison + $fraisService;
$modeLivraison     = $mode_livraison    ?? 'collecte';
$adresseLivraison  = $adresse_livraison ?? 'À retirer en magasin';
$methodePaiement   = $methode_paiement  ?? 'espece';
$articlesCount     = is_array($articles) ? count($articles) : 0;

$settings = [];
try {
  $pdo = new \PDO('mysql:host=localhost;dbname=pressing_db;charset=utf8mb4','root','',[
    \PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION]);
  $stmt = $pdo->query('SELECT cle, couleur FROM parametre_sys');
  while ($row = $stmt->fetch(\PDO::FETCH_ASSOC)) { $settings[$row['cle']] = $row['couleur']; }
} catch (\Throwable $e) { $settings = []; }
$appName  = $settings['app_name']  ?? 'Divine Press';
$logoPath = $settings['logo_path'] ?? ($root . '/assets/images/logo2.svg');

$pageTitle  = $appName . ' — Confirmation de commande';
$activeNav  = 'commande';
$topbarIcon = 'check-circle';
$topbarBread= 'Confirmation';
$topbarSub  = 'Votre commande a été prise en compte';

require_once __DIR__ . '/../layouts/client_header.php';
?>

<!-- Bannière succès -->
<div class="card border-0 shadow-sm rounded-4 p-4 mb-4" style="background:linear-gradient(135deg,#1E3A5F,#0D1B2A);color:#fff">
  <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
    <div>
      <div class="fs-4 fw-bold mb-1">Merci, <?= htmlspecialchars($user['prenom'] ?? '') ?> !</div>
      <p class="mb-2 opacity-75 small">Votre commande est confirmée et sera traitée rapidement. Nous vous contacterons dès que la préparation sera terminée.</p>
      <span class="badge rounded-pill px-3 py-2" style="background:rgba(45,198,83,.2);color:#7dffa0">
        <i class="fas fa-check me-1"></i> Commande réussie
      </span>
    </div>
    <div class="text-end">
      <div class="small opacity-75">Numéro de commande</div>
      <div class="fs-5 fw-bold">#<?= htmlspecialchars($commande['id'] ?? '0000') ?></div>
    </div>
  </div>
</div>

<!-- Détails en 3 colonnes -->
<div class="row g-4 mb-4">
  <div class="col-lg-4">
    <div class="card border-0 shadow-sm rounded-4 p-4 h-100">
      <h6 class="fw-bold mb-3 text-dark"><i class="fas fa-receipt me-2 text-primary"></i>Résumé</h6>
      <div class="text-muted small mb-1">Articles commandés</div>
      <div class="fw-semibold fs-5 mb-3"><?= number_format($articlesCount, 0) ?> article(s)</div>
      <div class="d-flex justify-content-between text-muted mb-2">
        <span>Sous-total</span><strong><?= number_format((float)$total, 0, ',', ' ') ?> FCFA</strong>
      </div>
      <div class="d-flex justify-content-between text-muted mb-2">
        <span>Livraison</span><strong><?= number_format((float)$fraisLivraison, 0, ',', ' ') ?> FCFA</strong>
      </div>
      <div class="d-flex justify-content-between text-muted mb-2">
        <span>Service</span><strong><?= number_format((float)$fraisService, 0, ',', ' ') ?> FCFA</strong>
      </div>
      <hr>
      <div class="d-flex justify-content-between fw-bold">
        <span>Total</span><span><?= number_format((float)$grandTotal, 0, ',', ' ') ?> FCFA</span>
      </div>
    </div>
  </div>

  <div class="col-lg-4">
    <div class="card border-0 shadow-sm rounded-4 p-4 h-100">
      <h6 class="fw-bold mb-3 text-dark"><i class="fas fa-truck me-2 text-success"></i>Livraison</h6>
      <div class="text-muted small mb-1">Mode sélectionné</div>
      <div class="fw-semibold mb-3"><?= htmlspecialchars(ucfirst($modeLivraison)) ?></div>
      <div class="text-muted small mb-1">Adresse</div>
      <div><?= nl2br(htmlspecialchars($adresseLivraison)) ?></div>
    </div>
  </div>

  <div class="col-lg-4">
    <div class="card border-0 shadow-sm rounded-4 p-4 h-100">
      <h6 class="fw-bold mb-3 text-dark"><i class="fas fa-credit-card me-2 text-warning"></i>Paiement</h6>
      <div class="text-muted small mb-1">Méthode choisie</div>
      <div class="fw-semibold mb-3"><?= htmlspecialchars(ucfirst($methodePaiement)) ?></div>
      <div class="text-muted small mb-1">Statut</div>
      <div class="fw-semibold">
        <span class="badge bg-warning bg-opacity-10 text-warning">Paiement attendu</span>
      </div>
    </div>
  </div>
</div>

<!-- Actions -->
<div class="d-flex flex-wrap gap-3">
  <a href="?action=historique-commandes" class="btn btn-outline-primary">
    <i class="fas fa-list me-2"></i> Voir l'historique
  </a>
  <a href="?action=dashboard-client" class="btn btn-primary">
    <i class="fas fa-home me-2"></i> Retour à l'accueil
  </a>
</div>

<?php require_once __DIR__ . '/../layouts/client_footer.php'; ?>
