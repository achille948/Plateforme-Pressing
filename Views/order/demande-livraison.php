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

$pageTitle  = $appName . ' — Demande de livraison';
$activeNav  = 'historique';
$topbarIcon = 'truck';
$topbarBread= 'Livraison';
$topbarSub  = 'Formulaire de demande de livraison';

require_once __DIR__ . '/../layouts/client_header.php';
?>

<div class="row justify-content-center">
  <div class="col-lg-8">

    <a href="index.php?action=historique-commandes" class="btn btn-outline-secondary btn-sm mb-4">
      <i class="fas fa-arrow-left me-1"></i> Retour à l'historique
    </a>

    <?php if (isset($_GET['message'])): ?>
      <div class="alert alert-danger alert-dismissible fade show mb-4">
        <i class="fas fa-exclamation-circle me-2"></i><?= htmlspecialchars($_GET['message']) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
    <?php endif; ?>

    <div class="card border-0 shadow-sm rounded-4 p-4">
      <h5 class="fw-bold mb-4 pb-3 border-bottom text-dark">
        <i class="fas fa-truck-loading me-2 text-success"></i>
        Planifier la livraison — Commande #CMD-<?= str_pad($commande['id'] ?? 0, 5, '0', STR_PAD_LEFT) ?>
      </h5>

      <form method="post" action="index.php?action=soumettre-livraison">
        <input type="hidden" name="id_commande" value="<?= (int)($commande['id'] ?? 0) ?>">

        <div class="row g-3 mb-3">
          <div class="col-md-6">
            <label class="form-label fw-semibold">Client</label>
            <input type="text" class="form-control bg-light"
                   value="<?= htmlspecialchars(($user['nom'] ?? '') . ' ' . ($user['prenom'] ?? '')) ?>" disabled>
          </div>
          <div class="col-md-6">
            <label class="form-label fw-semibold">Montant de la commande</label>
            <input type="text" class="form-control bg-light fw-bold"
                   value="<?= number_format((float)($commande['Montantfinal'] ?? $commande['montantTotal'] ?? 0), 0, ',', ' ') ?> FCFA" disabled>
          </div>
        </div>

        <div class="mb-3">
          <label for="adresse" class="form-label fw-semibold">Adresse de livraison <span class="text-danger">*</span></label>
          <div class="input-group">
            <span class="input-group-text bg-light"><i class="fas fa-map-marker-alt text-muted"></i></span>
            <input type="text" id="adresse" name="adresse" class="form-control"
                   placeholder="Ex: 456 Rue des Jasmins, en face de l'école…" required>
          </div>
        </div>

        <div class="row g-3 mb-3">
          <div class="col-md-6">
            <label for="quartier" class="form-label fw-semibold">Quartier</label>
            <input type="text" id="quartier" name="quartier" class="form-control" placeholder="Ex: Fidjrossè, Akpakpa…">
          </div>
          <div class="col-md-6">
            <label for="telephone" class="form-label fw-semibold">Téléphone <span class="text-danger">*</span></label>
            <div class="input-group">
              <span class="input-group-text bg-light"><i class="fas fa-phone text-muted"></i></span>
              <input type="tel" id="telephone" name="telephone" class="form-control"
                     placeholder="Ex: +229 97 00 00 00" required>
            </div>
          </div>
        </div>

        <div class="mb-3">
          <label for="date_livraison" class="form-label fw-semibold">Date souhaitée <span class="text-danger">*</span></label>
          <div class="input-group">
            <span class="input-group-text bg-light"><i class="fas fa-calendar-day text-muted"></i></span>
            <input type="date" id="date_livraison" name="date_livraison" class="form-control"
                   min="<?= date('Y-m-d') ?>" value="<?= date('Y-m-d', strtotime('+1 day')) ?>" required>
          </div>
        </div>

        <div class="mb-4">
          <label for="notes" class="form-label fw-semibold">Instructions pour le livreur</label>
          <textarea id="notes" name="notes" class="form-control" rows="3"
                    placeholder="Code d'entrée, horaires, repères…"></textarea>
        </div>

        <div class="d-flex justify-content-end gap-2 pt-3 border-top">
          <a href="index.php?action=historique-commandes" class="btn btn-outline-secondary">Annuler</a>
          <button type="submit" class="btn btn-primary px-4">
            <i class="fas fa-paper-plane me-2"></i> Valider et envoyer
          </button>
        </div>
      </form>
    </div>

  </div>
</div>

<?php require_once __DIR__ . '/../layouts/client_footer.php'; ?>
