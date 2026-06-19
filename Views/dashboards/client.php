<?php
$user      = $_SESSION['user'] ?? ['nom' => '', 'prenom' => '', 'role' => 'client'];
$commandes = $commandes ?? [];
$root      = defined('ROOT_URL') ? ROOT_URL : '';

$settings = [];
try {
  $pdo = new \PDO('mysql:host=localhost;dbname=pressing_db;charset=utf8mb4','root','',[
    \PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION]);
  $stmt = $pdo->query('SELECT cle, couleur FROM parametre_sys');
  while ($row = $stmt->fetch(\PDO::FETCH_ASSOC)) { $settings[$row['cle']] = $row['couleur']; }
} catch (\Throwable $e) { $settings = []; }
$appName  = $settings['app_name']  ?? 'Divine Press';
$logoPath = $settings['logo_path'] ?? ($root . '/assets/images/logo2.svg');

$pageTitle  = $appName . ' — Tableau de bord';
$activeNav  = 'accueil';
$topbarIcon = 'home';
$topbarBread= 'Tableau de bord';
$topbarSub  = 'Bienvenue, ' . htmlspecialchars(($user['nom'] ?? '') . ' ' . ($user['prenom'] ?? ''));

require_once __DIR__ . '/../layouts/client_header.php';
?>

<h5 class="fw-bold mb-1 text-dark">Bienvenue, <?= htmlspecialchars(($user['nom'] ?? '') . ' ' . ($user['prenom'] ?? '')) ?></h5>
<p class="text-muted mb-4 small">Gérez vos commandes de pressing facilement.</p>

<!-- CTA rapide -->
<div class="card border-0 shadow-sm rounded-4 mb-4 text-white" style="background:linear-gradient(135deg,#1E3A5F,#0D1B2A)">
  <div class="card-body d-flex justify-content-between align-items-center">
    <div>
      <h6 class="fw-bold mb-1">Créer une nouvelle commande</h6>
      <p class="small mb-0 opacity-75">Sélectionnez vos vêtements et services</p>
    </div>
    <a href="?action=nouvelle-commande" class="btn btn-light btn-sm fw-semibold">
      <i class="fas fa-plus me-1"></i> Commencer
    </a>
  </div>
</div>

<!-- Nos services -->
<h6 class="fw-bold mb-3 text-dark">Nos services</h6>
<div class="row g-3 mb-4">
  <?php
  $services = [
    ['icon' => 'tint',   'color' => '#00B4D8', 'bg' => 'rgba(0,180,216,.12)',  'label' => 'Lavage',    'desc' => 'Nettoyage professionnel de tous vos vêtements',   'prix' => '1 000'],
    ['icon' => 'fire',   'color' => '#E9C46A', 'bg' => 'rgba(233,196,106,.18)','label' => 'Repassage', 'desc' => 'Repassage et finition professionnels',             'prix' => '500'],
    ['icon' => 'cut',    'color' => '#8D64D8', 'bg' => 'rgba(141,100,216,.12)','label' => 'Retouche',  'desc' => 'Ajustements et modifications de vêtements',       'prix' => '2 000'],
  ];
  foreach ($services as $s): ?>
    <div class="col-md-4">
      <div class="card border-0 shadow-sm rounded-4 h-100 text-center">
        <div class="card-body">
          <div class="rounded-3 d-inline-flex align-items-center justify-content-center mb-3"
               style="width:50px;height:50px;background:<?= $s['bg'] ?>">
            <i class="fas fa-<?= $s['icon'] ?> fa-lg" style="color:<?= $s['color'] ?>"></i>
          </div>
          <h6 class="fw-bold"><?= $s['label'] ?></h6>
          <p class="text-muted small mb-1"><?= $s['desc'] ?></p>
          <p class="text-success fw-semibold small mb-0">À partir de <?= $s['prix'] ?> FCFA</p>
        </div>
      </div>
    </div>
  <?php endforeach; ?>
</div>

<!-- Commandes en cours -->
<h6 class="fw-bold mb-3 text-dark">Vos commandes en cours</h6>
<div class="row g-3">
  <?php if (!empty($commandes)): ?>
    <?php foreach ($commandes as $commande): ?>
      <?php
        $status = trim((string)($commande['statut'] ?? 'En attente'));
        if (stripos($status, 'prêt') !== false || stripos($status, 'pret') !== false) {
          $bs = 'background:#E8F7EE;color:#1E7A42;border:1px solid #A8E3BF;'; $prog = 100;
        } elseif (stripos($status, 'en attente') !== false) {
          $bs = 'background:#FFF6E5;color:#A45F00;border:1px solid #F2C36B;'; $prog = 30;
        } else {
          $bs = 'background:#EAF7FB;color:#0A6D88;border:1px solid #A4D8E7;'; $prog = 60;
        }
      ?>
      <div class="col-md-6">
        <div class="card border-0 shadow-sm rounded-4">
          <div class="card-body">
            <div class="d-flex justify-content-between align-items-start mb-3">
              <div>
                <h6 class="fw-bold mb-1">Commande #<?= str_pad($commande['id'], 5, '0', STR_PAD_LEFT) ?></h6>
                <p class="text-muted small mb-0"><?= date('d/m/Y', strtotime($commande['dateDepot'])) ?></p>
              </div>
              <span class="badge rounded-pill fw-semibold small" style="<?= $bs ?>"><?= htmlspecialchars($status) ?></span>
            </div>
            <div class="progress mb-3" style="height:4px;background:#e9ecef">
              <div class="progress-bar" style="width:<?= $prog ?>%;background:#1E3A5F"></div>
            </div>
            <p class="text-muted small mb-2">Montant : <?= number_format((float)($commande['Montantfinal'] ?? 0), 0, ',', ' ') ?> FCFA</p>
            <a href="?action=suivi-commande&id=<?= (int)$commande['id'] ?>" class="btn btn-sm btn-outline-primary">
              <i class="fas fa-eye me-1"></i> Suivre
            </a>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  <?php else: ?>
    <div class="col-12">
      <div class="alert alert-info">
        <i class="fas fa-info-circle me-2"></i>Aucune commande pour le moment.
        <a href="?action=nouvelle-commande" class="alert-link ms-1">Créer une commande</a>
      </div>
    </div>
  <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../layouts/client_footer.php'; ?>
