<?php
$user      = $_SESSION['user'] ?? ['nom' => '', 'prenom' => '', 'role' => 'client'];
$root      = defined('ROOT_URL') ? ROOT_URL : '';
$commandes = $commandes ?? [];

$settings = [];
try {
  $pdo = new \PDO('mysql:host=localhost;dbname=pressing_db;charset=utf8mb4','root','',[
    \PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION]);
  $stmt = $pdo->query('SELECT cle, couleur FROM parametre_sys');
  while ($row = $stmt->fetch(\PDO::FETCH_ASSOC)) { $settings[$row['cle']] = $row['couleur']; }
} catch (\Throwable $e) { $settings = []; }
$appName  = $settings['app_name']  ?? 'Divine Press';
$logoPath = $settings['logo_path'] ?? ($root . '/assets/images/logo2.svg');

$pageTitle  = $appName . ' — Historique des commandes';
$activeNav  = 'historique';
$topbarIcon = 'history';
$topbarBread= 'Historique';
$topbarSub  = 'Historique de vos commandes';

require_once __DIR__ . '/../layouts/client_header.php';
?>

<?php if (empty($commandes)): ?>
  <div class="alert alert-info">
    <i class="fas fa-info-circle me-2"></i>Vous n'avez pas encore de commande.
    <a href="index.php?action=nouvelle-commande" class="alert-link ms-1">Créer une commande</a>
  </div>
<?php else: ?>
  <div class="row g-3 mb-4">
    <?php foreach ($commandes as $cmd): ?>
      <?php
        $statut = trim((string)($cmd['statut'] ?? 'En attente'));
        if ($statut === 'En attente') {
          $bg = '#FFF6E5'; $col = '#A45F00'; $brd = '#F2C36B';
        } elseif (in_array($statut, ['En lavage', 'En repassage', 'En cours'])) {
          $bg = '#EAF7FB'; $col = '#0A6D88'; $brd = '#A4D8E7';
        } elseif (in_array($statut, ['Prête', 'Prêt'])) {
          $bg = '#E8F7EE'; $col = '#1E7A42'; $brd = '#A8E3BF';
        } elseif ($statut === 'Livrée') {
          $bg = '#EEF1F5'; $col = '#334155'; $brd = '#CBD5E1';
        } elseif ($statut === 'Annulée') {
          $bg = '#FDE8E9'; $col = '#B91C1C'; $brd = '#F9A8A8';
        } else {
          $bg = '#F3F4F6'; $col = '#6B7280'; $brd = '#D1D5DB';
        }
      ?>
      <div class="col-12">
        <div class="card border-0 shadow-sm rounded-4">
          <div class="card-body">
            <div class="row align-items-center g-3">
              <div class="col-md-3">
                <h6 class="fw-bold mb-1">Commande #<?= str_pad($cmd['id'], 5, '0', STR_PAD_LEFT) ?></h6>
                <small class="text-muted"><?= date('d/m/Y', strtotime($cmd['dateDepot'])) ?></small>
              </div>
              <div class="col-md-3">
                <span class="badge rounded-pill fw-semibold px-3 py-2"
                      style="background:<?= $bg ?>;color:<?= $col ?>;border:1px solid <?= $brd ?>">
                  <?= htmlspecialchars($statut) ?>
                </span>
              </div>
              <div class="col-md-3">
                <small class="text-muted d-block">Montant</small>
                <strong><?= number_format((float)($cmd['montantTotal'] ?? 0), 0, ',', ' ') ?> FCFA</strong>
              </div>
              <div class="col-md-3 d-flex flex-wrap gap-2 justify-content-md-end">
                <a href="index.php?action=suivi-commande&id=<?= (int)$cmd['id'] ?>" class="btn btn-sm btn-outline-primary">
                  <i class="fas fa-eye me-1"></i> Détails
                </a>
                <?php if (in_array(strtolower($cmd['statut'] ?? ''), ['prêt','prête','pret','prete'])): ?>
                  <a href="index.php?action=demander-livraison&id=<?= (int)$cmd['id'] ?>" class="btn btn-sm btn-success">
                    <i class="fas fa-truck me-1"></i> Livrer
                  </a>
                <?php endif; ?>
                <?php if (in_array(strtolower($cmd['statut'] ?? ''), ['reçu','en attente','attente'])): ?>
                  <form method="post" action="index.php?action=annuler-commande" class="d-inline"
                        onsubmit="return confirm('Supprimer cette commande ?')">
                    <input type="hidden" name="id" value="<?= (int)$cmd['id'] ?>">
                    <button class="btn btn-sm btn-outline-danger">
                      <i class="fas fa-trash me-1"></i> Supprimer
                    </button>
                  </form>
                <?php endif; ?>
                <?php if (in_array(strtolower($cmd['statut'] ?? ''), ['livrée','livree','livré','livre'])): ?>
                  <button type="button" class="btn btn-sm btn-outline-warning" data-bs-toggle="modal" data-bs-target="#avisModal" onclick="document.getElementById('avis_id_commande').value = <?= (int)$cmd['id'] ?>">
                    <i class="fas fa-star me-1"></i> Laisser un avis
                  </button>
                <?php endif; ?>
              </div>
            </div>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
<?php endif; ?>

<div class="text-center mt-2">
  <a href="index.php?action=nouvelle-commande" class="btn btn-success btn-lg fw-semibold">
    <i class="fas fa-plus me-2"></i> Créer une nouvelle commande
  </a>
</div>

<!-- Modal Avis -->
<div class="modal fade" id="avisModal" tabindex="-1" aria-labelledby="avisModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content border-0 shadow-lg rounded-4">
      <form action="index.php?action=client-save-avis" method="POST">
        <div class="modal-header bg-light rounded-top-4 border-bottom-0">
          <h5 class="modal-title fw-bold" id="avisModalLabel">Évaluer la commande</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body p-4 text-center">
          <input type="hidden" name="id_commande" id="avis_id_commande" value="">
          
          <p class="text-muted mb-3">Veuillez attribuer une note à notre service.</p>
          
          <div class="mb-3 d-flex justify-content-center gap-2" id="star-rating">
            <i class="fas fa-star fa-2x star text-muted" data-value="1" style="cursor:pointer"></i>
            <i class="fas fa-star fa-2x star text-muted" data-value="2" style="cursor:pointer"></i>
            <i class="fas fa-star fa-2x star text-muted" data-value="3" style="cursor:pointer"></i>
            <i class="fas fa-star fa-2x star text-muted" data-value="4" style="cursor:pointer"></i>
            <i class="fas fa-star fa-2x star text-muted" data-value="5" style="cursor:pointer"></i>
          </div>
          <input type="hidden" name="note" id="avis_note" value="0" required>
          
          <div class="text-start mb-3 mt-4">
            <label class="form-label fw-bold">Commentaire (optionnel)</label>
            <textarea class="form-control" name="commentaire" rows="3" placeholder="Racontez-nous votre expérience..."></textarea>
          </div>
        </div>
        <div class="modal-footer border-top-0 bg-light rounded-bottom-4">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Annuler</button>
          <button type="submit" class="btn btn-primary" id="btnSubmitAvis" disabled>Envoyer</button>
        </div>
      </form>
    </div>
  </div>
</div>

<?php 
$extraScripts = "
<script>
document.addEventListener('DOMContentLoaded', function() {
  const stars = document.querySelectorAll('#star-rating .star');
  const noteInput = document.getElementById('avis_note');
  const btnSubmit = document.getElementById('btnSubmitAvis');

  stars.forEach(star => {
    star.addEventListener('click', function() {
      const val = parseInt(this.getAttribute('data-value'));
      noteInput.value = val;
      btnSubmit.disabled = false;
      
      stars.forEach(s => {
        if (parseInt(s.getAttribute('data-value')) <= val) {
          s.classList.remove('text-muted');
          s.classList.add('text-warning');
        } else {
          s.classList.remove('text-warning');
          s.classList.add('text-muted');
        }
      });
    });
  });
});
</script>
";
?>

<?php require_once __DIR__ . '/../layouts/client_footer.php'; ?>
