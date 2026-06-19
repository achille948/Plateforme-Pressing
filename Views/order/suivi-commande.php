<?php
$user     = $_SESSION['user'] ?? ['nom' => '', 'prenom' => '', 'role' => 'client'];
$root     = defined('ROOT_URL') ? ROOT_URL : '';
$commande = $commande ?? [];

$settings = [];
try {
  $pdo = new \PDO('mysql:host=localhost;dbname=pressing_db;charset=utf8mb4','root','',[
    \PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION]);
  $stmt = $pdo->query('SELECT cle, couleur FROM parametre_sys');
  while ($row = $stmt->fetch(\PDO::FETCH_ASSOC)) { $settings[$row['cle']] = $row['couleur']; }
} catch (\Throwable $e) { $settings = []; }
$appName  = $settings['app_name']  ?? 'Divine Press';
$logoPath = $settings['logo_path'] ?? ($root . '/assets/images/logo2.svg');

$pageTitle  = $appName . ' — Suivi de commande';
$activeNav  = 'historique';
$topbarIcon = 'map-marker-alt';
$topbarBread= 'Suivi';
$topbarSub  = 'Suivre l\'état de votre commande';

$extraHead = '
<style>
.timeline-premium {
  position: relative;
  padding-left: 40px;
}
.timeline-premium::before {
  content: "";
  position: absolute;
  top: 10px;
  bottom: 10px;
  left: 19px;
  width: 2px;
  background: #E4EAF0;
  z-index: 0;
}
.timeline-step {
  position: relative;
  margin-bottom: 2rem;
}
.timeline-step:last-child {
  margin-bottom: 0;
}
.timeline-icon {
  position: absolute;
  left: -40px;
  top: 0;
  width: 40px;
  height: 40px;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 1.1rem;
  background: #F7F9FC;
  border: 2px solid #E4EAF0;
  color: #8FA3B1;
  z-index: 1;
  transition: all 0.3s ease;
}
.timeline-step.completed .timeline-icon {
  background: #2DC653;
  border-color: #2DC653;
  color: white;
}
.timeline-step.active .timeline-icon {
  background: #00B4D8;
  border-color: #00B4D8;
  color: white;
  box-shadow: 0 0 0 5px rgba(0, 180, 216, 0.2);
}
.timeline-step-content {
  background: #fff;
  border: 1px solid #E4EAF0;
  border-radius: 16px;
  padding: 1.5rem;
  transition: all 0.3s ease;
}
.timeline-step.active .timeline-step-content {
  border-color: #00B4D8;
  box-shadow: 0 12px 36px rgba(0, 180, 216, 0.08);
}
.timeline-title {
  font-weight: 700;
  margin-bottom: 0.25rem;
  font-size: 1.1rem;
  color: #0D1B2A;
}
.timeline-desc {
  font-size: 0.85rem;
  color: #8FA3B1;
  margin-bottom: 0.75rem;
}
.timeline-date {
  font-size: 0.75rem;
  font-weight: 600;
  color: #00B4D8;
  background: rgba(0,180,216,0.1);
  padding: 5px 12px;
  border-radius: 20px;
  display: inline-block;
}
.timeline-date.date-muted {
  color: #8FA3B1;
  background: #F7F9FC;
}
</style>
';

require_once __DIR__ . '/../layouts/client_header.php';
?>

<div class="row g-4 mb-4">

  <!-- Timeline -->
  <div class="col-lg-7">
    <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 h-100">
      <h5 class="fw-bold mb-4 text-dark"><i class="fas fa-route me-2 text-primary"></i>Évolution de votre commande</h5>
      <div class="timeline-premium">
        <?php
        $statut = trim((string)($commande['statut'] ?? 'En attente'));
        $statLow = strtolower($statut);
        
        // Define indices for statuses
        $statusIndex = 0; // En attente
        if (in_array($statLow, ['en cours', 'en traitement'])) $statusIndex = 1;
        if (in_array($statLow, ['prêt', 'prête', 'pret', 'prete'])) $statusIndex = 2;
        if (in_array($statLow, ['en livraison', 'livré', 'livree', 'terminé', 'terminée', 'récupérée'])) $statusIndex = 3;
        
        $steps = [
          ['icon' => 'check',     'label' => 'Commande reçue',        'desc' => 'Nous avons enregistré votre commande avec succès.', 'date' => !empty($commande['dateDepot']) ? date('d/m/Y H:i', strtotime($commande['dateDepot'])) : ''],
          ['icon' => 'spinner',   'label' => 'En cours de traitement','desc' => 'Vos vêtements sont en cours de lavage et repassage professionnels.', 'date' => ''],
          ['icon' => 'box',       'label' => 'Prête',                 'desc' => 'Votre commande est prête. Elle passera bientôt en livraison ou sera disponible en magasin.', 'date' => ''],
          ['icon' => 'truck',     'label' => 'Livrée / Récupérée',    'desc' => 'La commande vous a été remise.', 'date' => ''],
        ];

        foreach ($steps as $index => $step):
          $stateClass = '';
          if ($index < $statusIndex) {
              $stateClass = 'completed';
          } elseif ($index === $statusIndex) {
              $stateClass = 'active';
          }
          
          $iconClass = $step['icon'];
          // Change icon if completed
          if ($stateClass === 'completed') {
              $iconClass = 'check';
          }
        ?>
          <div class="timeline-step <?= $stateClass ?>">
            <div class="timeline-icon">
              <i class="fas fa-<?= $iconClass ?> <?= $stateClass === 'active' && $step['icon'] === 'spinner' ? 'fa-spin' : '' ?>"></i>
            </div>
            <div class="timeline-step-content">
              <div class="timeline-title"><?= $step['label'] ?></div>
              <div class="timeline-desc"><?= $step['desc'] ?></div>
              <?php if (!empty($step['date'])): ?>
                <div class="timeline-date"><i class="fas fa-clock me-1"></i><?= $step['date'] ?></div>
              <?php elseif ($stateClass === 'active'): ?>
                <div class="timeline-date"><i class="fas fa-bolt me-1"></i>En cours</div>
              <?php else: ?>
                <div class="timeline-date date-muted"><i class="fas fa-hourglass-start me-1"></i>À venir</div>
              <?php endif; ?>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>

  <!-- Détails commande -->
  <div class="col-lg-5">
    <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
      <h6 class="fw-bold mb-3 text-dark">Détails de la commande</h6>
      <div class="d-flex justify-content-between text-muted mb-2">
        <span>Référence</span>
        <strong>#CMD-<?= str_pad((int)($commande['id'] ?? 0), 5, '0', STR_PAD_LEFT) ?></strong>
      </div>
      <div class="d-flex justify-content-between text-muted mb-2">
        <span>Montant</span>
        <strong><?= number_format((float)($total ?? $commande['Montantfinal'] ?? 0), 0, ',', ' ') ?> FCFA</strong>
      </div>
      <div class="d-flex justify-content-between text-muted mb-2">
        <span>Mode de livraison</span>
        <strong><?= htmlspecialchars(ucfirst($mode_livraison ?? 'collecte')) ?></strong>
      </div>
      <div class="d-flex justify-content-between text-muted">
        <span>Paiement</span>
        <strong><?= htmlspecialchars(ucfirst($reservation['mode_paiement'] ?? 'espece')) ?></strong>
      </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
      <h6 class="fw-bold mb-2 text-dark">Adresse de livraison</h6>
      <p class="text-muted mb-0" style="white-space:pre-wrap"><?= htmlspecialchars($adresse_livraison ?: 'À retirer en magasin') ?></p>
    </div>

    <div class="card border-0 shadow-sm rounded-4 p-4">
      <h6 class="fw-bold mb-3 text-dark">Prochaine étape</h6>
      <p class="text-muted small">Vous recevrez une notification dès que votre commande sera prête. Si vous avez choisi la livraison à domicile, un suivi sera disponible dès le départ du colis.</p>
      <a href="?action=historique-commandes" class="btn btn-outline-primary btn-sm w-100">
        <i class="fas fa-list me-2"></i> Voir l'historique
      </a>
    </div>
  </div>
</div>

<!-- Articles -->
<?php if (!empty($articles)): ?>
  <div class="card border-0 shadow-sm rounded-4 p-4">
    <h6 class="fw-bold mb-3 text-dark">Articles dans la commande</h6>
    <?php foreach ($articles as $article): ?>
      <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
        <div>
          <div class="fw-semibold"><?= htmlspecialchars($article['nom_vetement'] ?? '') ?> (<?= htmlspecialchars($article['nom_service'] ?? '') ?>)</div>
          <small class="text-muted">Quantité : <?= (int) ($article['quantite'] ?? 1) ?></small>
        </div>
        <div class="fw-bold"><?= number_format((float)($article['prix_unitaire'] ?? 0) * (int)($article['quantite'] ?? 1), 0, ',', ' ') ?> FCFA</div>
      </div>
    <?php endforeach; ?>
  </div>
<?php endif; ?>

<?php require_once __DIR__ . '/../layouts/client_footer.php'; ?>
