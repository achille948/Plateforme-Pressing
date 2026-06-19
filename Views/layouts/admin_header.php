<?php
$pageTitle = $title ?? 'Administration';
$action = $_GET['action'] ?? '';

function adminActive($target) {
    global $action;
    $targets = (array) $target;
    
    $map = [
        'admin-dashboard' => ['admin-dashboard', 'admin-home', 'tableau-admin', 'dashboard-admin'],
        'admin-home' => ['admin-dashboard', 'admin-home', 'tableau-admin', 'dashboard-admin'],
        'admin-commandes' => ['admin-commandes', 'admin-update-status'],
        'admin-vetements' => ['admin-vetements', 'admin-vetement-ajouter', 'admin-modifier-vetement', 'admin-save-vetement'],
        'admin-clients' => ['admin-clients', 'admin-client-ajouter', 'admin-modifier-client', 'admin-save-client', 'admin-update-client'],
        'admin-employes' => ['admin-employes', 'admin-employe-ajouter', 'admin-modifier-employe', 'admin-save-employe', 'admin-update-employe'],
        'admin-factures' => ['admin-factures', 'admin-generer-facture'],
        'admin-rapports' => ['admin-rapports'],
        'admin-livraisons' => ['admin-livraisons', 'admin-livraison-ajouter', 'admin-save-livraison'],
        'admin-tarifs' => ['admin-tarifs', 'admin-tarif-ajouter', 'admin-modifier-tarif', 'admin-save-tarif'],
        'admin-parametres' => ['admin-parametres', 'admin-save-parametres']
    ];
    
    foreach ($targets as $t) {
        if ($action === $t) {
            return ' active';
        }
        if (isset($map[$t]) && in_array($action, $map[$t], true)) {
            return ' active';
        }
    }
    return '';
}

$user = $_SESSION['user'] ?? ['nom' => 'Utilisateur', 'prenom' => '', 'role' => 'admin'];
$root = defined('ROOT_URL') ? ROOT_URL : '';
$settings = [];
try {
  $pdo = new \PDO('mysql:host=localhost;dbname=pressing_db;charset=utf8mb4', 'root', '', [\PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION]);
  $stmt = $pdo->query('SELECT cle, couleur FROM parametre_sys');
  while ($row = $stmt->fetch(\PDO::FETCH_ASSOC)) {
    $settings[$row['cle']] = $row['couleur'];
  }
} catch (\Throwable $e) {
  $settings = [];
}

$unread_notifications = 0;
try {
  if (isset($_SESSION['user']['id'])) {
    $stmtNotif = $pdo->prepare('SELECT COUNT(*) FROM notification WHERE id_utilisateur = ? AND lu = 0');
    $stmtNotif->execute([$_SESSION['user']['id']]);
    $unread_notifications = $stmtNotif->fetchColumn();
  }
} catch (\Throwable $e) {}

$themePrimary = $settings['theme_color'] ?? '#1E3A5F';
$themeAccent = $settings['accent_color'] ?? '#00B4D8';
$logoPath = $settings['logo_path'] ?? ($root . '/assets/images/logo2.svg');
$appName = $settings['app_name'] ?? 'Divine Press';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>PressNet — <?= htmlspecialchars($pageTitle) ?></title>
  <link rel="stylesheet" href="<?= $root ?>/assets/css/bootstrap.min.css">
  <link rel="stylesheet" href="<?= $root ?>/assets/fonts/css/all.min.css">
  <link rel="stylesheet" href="<?= $root ?>/assets/css/datatables.min.css">
  <link rel="stylesheet" href="<?= $root ?>/assets/css/pressnet.css">
  <style>
    :root {
      --bleu-nuit: #0D1B2A;
      --bleu-fonce: #1B2D42;
      --bleu-moyen: <?= htmlspecialchars($themePrimary) ?>;
      --accent-cyan: <?= htmlspecialchars($themeAccent) ?>;
      --theme-primary: <?= htmlspecialchars($themePrimary) ?>;
      --theme-accent: <?= htmlspecialchars($themeAccent) ?>;
      --bg-page: #F2F5F9;
      --blanc: #FFFFFF;
      --texte-gris: #8FA3B1;
      --bordure: #E4EAF0;
      --danger: #E63946;
      --success: #2DC653;
      --warning: #F4A261;
      --shadow-soft: 0 16px 30px rgba(13, 27, 42, 0.08);
      --radius-xl: 18px;
      font-size: 14px;
      font-family: 'Segoe UI', 'Helvetica Neue', sans-serif;
    }
    * { box-sizing: border-box; }
    html, body { margin: 0; padding: 0; max-width: 100vw; overflow-x: hidden; }
    body { background: var(--bg-page); color: var(--bleu-nuit); font-family: 'Segoe UI', 'Helvetica Neue', sans-serif; font-size: .875rem; }
    .sidebar { width: 240px; max-width: 240px; min-width: 240px; min-height: 100vh; position: sticky; top: 0; overflow-y: auto; overflow-x: hidden; background: linear-gradient(180deg, #07111F 0%, #13263D 55%, #1B2D42 100%); box-shadow: 8px 0 24px rgba(13,27,42,.18); }
    .col-auto.sidebar, .col { min-width: 0; }
    .row.g-0 { margin: 0; width: 100%; max-width: 100%; }
    .nav-btn { width: 100%; text-align: left; border-radius: 12px; padding: 10px 12px; color: #DCE6EE; transition: all .18s ease; border: 1px solid rgba(255,255,255,.04); }
    .nav-btn:hover { color: var(--blanc); background: rgba(255,255,255,.08); transform: translateX(2px); }
    .nav-btn.active { background: linear-gradient(135deg, var(--theme-accent), var(--theme-primary)) !important; color: #fff !important; box-shadow: 0 10px 18px rgba(0,180,216,.22); border-color: rgba(0,180,216,.25); }
    .avatar-sm { width: 36px; height: 36px; border-radius: 50%; object-fit: cover; }
    .topbar { width: 100%; max-width: 100%; position: sticky; top: 0; z-index: 10; background: rgba(255,255,255,.96); backdrop-filter: blur(10px); border-bottom: 1px solid var(--bordure); min-height: 64px; box-shadow: 0 8px 18px rgba(13,27,42,.06); }
    .topbar .input-group-text, .topbar .form-control { background: #F5F8FC; border-color: #E4EAF0; }
    .search-bar-premium { transition: all 0.3s ease; box-shadow: 0 2px 4px rgba(13,27,42,0.02); }
    .search-bar-premium:focus-within { border-color: var(--accent-cyan) !important; box-shadow: 0 4px 12px rgba(0, 180, 216, 0.15); }
    .user-chip { background: linear-gradient(135deg, rgba(0,180,216,.10), rgba(30,58,95,.12)); border: 1px solid rgba(0,180,216,.18); border-radius: 14px; }
    .main-content { margin-left: 0; padding: 28px; background: var(--bg-page); }
    .card { background: var(--blanc); border: 1px solid var(--bordure); border-radius: var(--radius-xl); box-shadow: var(--shadow-soft); transition: transform .18s ease, box-shadow .18s ease; }
    .card:hover { transform: translateY(-3px); box-shadow: 0 18px 32px rgba(13,27,42,.12); }
    .btn-primary, .btn-success, .btn-info, .btn-outline-primary, .btn-outline-success, .btn-outline-info { background: linear-gradient(135deg, var(--theme-primary), var(--theme-accent)); color: var(--blanc); border: 0; border-radius: 8px; padding: 10px 18px; font-weight: 600; }
    .btn:hover { opacity: .96; }
    .form-label { text-transform: uppercase; font-size: .75rem; color: var(--texte-gris); letter-spacing: .7px; }
    .form-control, .form-select { border: 1.5px solid var(--bordure); background: #F7F9FC; border-radius: 8px; padding: 9px 12px; color: var(--bleu-nuit); }
    .form-control:focus, .form-select:focus { border-color: var(--accent-cyan); box-shadow: 0 0 0 3px rgba(0,180,216,.12); }
    .table thead th { background: #FAFBFC; color: var(--texte-gris); text-transform: uppercase; font-size: .72rem; letter-spacing: .8px; }
    .table td, .table th { border-color: #F7F9FC; padding: 13px 18px; }
    .table-hover tbody tr:hover { background: #FAFBFD; }
    .badge { border-radius: 20px; padding: 4px 10px; border: 1px solid transparent; }
    .badge.bg-danger { background: rgba(230,57,70,.12) !important; color: var(--danger) !important; border-color: rgba(230,57,70,.18); }
    .badge.bg-success { background: rgba(45,198,83,.12) !important; color: #1a7d3b !important; border-color: rgba(45,198,83,.18); }
    .badge.bg-warning { background: rgba(244,162,97,.15) !important; color: #a04500 !important; border-color: rgba(244,162,97,.22); }
    .badge.bg-info { background: rgba(0,180,216,.14) !important; color: #006d8a !important; border-color: rgba(0,180,216,.22); }
    .badge.bg-primary { background: rgba(30,58,95,.14) !important; color: #1d3b61 !important; border-color: rgba(30,58,95,.18); }
    .badge.bg-dark { background: rgba(13,27,42,.12) !important; color: #24364a !important; border-color: rgba(13,27,42,.18); }
    .badge.bg-secondary { background: rgba(143,163,177,.15) !important; color: #4b6375 !important; border-color: rgba(143,163,177,.22); }
    @media (max-width: 1100px) { .main-content { padding: 18px; } }
    @media (max-width: 767px) { .sidebar { display: none; } .main-content { margin-left: 0; padding: 16px; } }
  </style>
</head>
<body>

<div class="container-fluid">
  <div class="row g-0">

    <div class="col-auto sidebar bg-dark py-3 px-2">

      <div class="text-center mb-3 pb-3 border-bottom border-secondary border-opacity-25">
        <img src="<?= htmlspecialchars($logoPath) ?>" alt="Logo" class="avatar-sm mb-2"
             style="width:64px;height:64px;border:2px solid var(--theme-accent);object-fit:contain;background:#fff;">
        <div class="text-white fw-bold small"><?= htmlspecialchars($appName) ?></div>
        <div class="text-secondary" style="font-size:.65rem;letter-spacing:1px;text-transform:uppercase">Administration</div>
      </div>

      <div class="text-secondary text-center mb-2 fw-semibold"
           style="font-size:.63rem;text-transform:uppercase;letter-spacing:2px">Principal</div>

      <a href="index.php?action=admin-dashboard"
         class="btn btn-sm nav-btn text-white border-0 mb-1 d-flex align-items-center gap-2<?= adminActive(['admin-dashboard', 'admin-home']) ?>">
        <i class="fas fa-chart-bar ms-1"></i> Tableau de bord
      </a>
      <a href="index.php?action=admin-commandes"
         class="btn btn-sm nav-btn text-white border-0 mb-1 d-flex align-items-center gap-2<?= adminActive('admin-commandes') ?>">
        <i class="fas fa-clipboard-list ms-1"></i> Commandes
      </a>
      <a href="index.php?action=admin-vetements"
         class="btn btn-sm nav-btn text-white border-0 mb-1 d-flex align-items-center gap-2<?= adminActive('admin-vetements') ?>">
        <i class="fas fa-tshirt ms-1"></i> Vêtements
      </a>
      <a href="index.php?action=admin-clients"
         class="btn btn-sm nav-btn text-white border-0 mb-1 d-flex align-items-center gap-2<?= adminActive('admin-clients') ?>">
        <i class="fas fa-users ms-1"></i> Clients
      </a>

      <hr class="border-secondary border-opacity-25">

      <div class="text-secondary text-center mb-2 fw-semibold"
           style="font-size:.63rem;text-transform:uppercase;letter-spacing:2px">Gestion</div>

      <a href="index.php?action=admin-employes"
         class="btn btn-sm nav-btn text-white border-0 mb-1 d-flex align-items-center gap-2<?= adminActive('admin-employes') ?>">
        <i class="fas fa-user-tie ms-1"></i> Employés
      </a>
      <a href="index.php?action=admin-factures"
         class="btn btn-sm nav-btn text-white border-0 mb-1 d-flex align-items-center gap-2<?= adminActive('admin-factures') ?>">
        <i class="fas fa-file-invoice ms-1"></i> Factures
      </a>
      <a href="index.php?action=admin-rapports"
         class="btn btn-sm nav-btn text-white border-0 mb-1 d-flex align-items-center gap-2<?= adminActive('admin-rapports') ?>">
        <i class="fas fa-chart-line ms-1"></i> Rapports
      </a>
      <a href="index.php?action=admin-livraisons"
         class="btn btn-sm nav-btn text-white border-0 mb-1 d-flex align-items-center gap-2<?= adminActive('admin-livraisons') ?>">
        <i class="fas fa-truck ms-1"></i> Collecte / Livraison
      </a>

      <hr class="border-secondary border-opacity-25">

      <div class="text-secondary text-center mb-2 fw-semibold"
           style="font-size:.63rem;text-transform:uppercase;letter-spacing:2px">Système</div>

      <a href="index.php?action=admin-tarifs"
         class="btn btn-sm nav-btn text-white border-0 mb-1 d-flex align-items-center gap-2<?= adminActive('admin-tarifs') ?>">
        <i class="fas fa-tags ms-1"></i> Tarifs & Services
      </a>
      <a href="index.php?action=admin-parametres"
         class="btn btn-sm nav-btn text-white border-0 mb-4 d-flex align-items-center gap-2<?= adminActive('admin-parametres') ?>">
        <i class="fas fa-cog ms-1"></i> Paramètres
      </a>

      <hr class="border-secondary border-opacity-25">

      <div class="d-flex align-items-center gap-2 px-2 py-2 rounded-3 mb-2 user-chip">
        <img src="<?= $root ?>/assets/images/machine.svg" alt="" class="avatar-sm flex-shrink-0">
        <div>
          <div class="text-white fw-semibold" style="font-size:.8rem"><?= htmlspecialchars($user['nom'] . ' ' . $user['prenom']) ?></div>
          <div style="font-size:.68rem;color:#E9C46A"><?= strtoupper(htmlspecialchars($user['role'])) ?></div>
        </div>
      </div>

      <a href="index.php?action=logout" class="btn btn-sm btn-outline-danger w-100">
        <i class="fas fa-sign-out-alt ms-1"></i> Déconnecter
      </a>

    </div>

    <div class="col p-0">
      <div class="row g-0 py-3 px-3 px-md-4 bg-white border-bottom align-items-center sticky-top topbar" style="z-index:100; margin:0; width:100%;">
        <div class="col-md-4">
          <div class="input-group input-group-sm search-bar-premium" style="position: relative; width: 280px; border-radius: 20px; overflow: hidden; border: 1px solid #dce6ee; background: #fff;">
            <span class="input-group-text bg-white border-0">
              <i class="fas fa-search text-muted"></i>
            </span>
            <input type="search" id="adminSearchInput" name="q" class="form-control border-0 bg-white"
                   placeholder="Rechercher…" autocomplete="off" style="box-shadow: none;">
          </div>
        </div>
        <div class="col-md-4 text-center">
          <span class="fw-bold" style="color:#0D1B2A;font-size:1rem"><?= htmlspecialchars($pageTitle) ?></span>
        </div>
        <div class="col-md-4 d-flex align-items-center justify-content-end gap-3">
          <span class="text-muted small"><i class="fas fa-calendar-alt me-1"></i> <span id="today"></span></span>
          <a href="#" id="notificationBell" class="position-relative text-dark" data-bs-toggle="dropdown" aria-expanded="false">
            <i class="fas fa-bell fa-lg mx-3"></i>
            <?php if ($unread_notifications > 0): ?>
            <span class="position-absolute bg-danger rounded-circle border border-white d-flex align-items-center justify-content-center" style="width:16px;height:16px;top:-5px;right:10px;font-size:10px;color:white;font-weight:bold"><?= $unread_notifications ?></span>
            <?php endif; ?>
          </a>
          <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 p-3" style="width: 300px; max-height: 400px; overflow-y: auto;">
             <li><h6 class="dropdown-header px-0 text-dark fw-bold">Notifications</h6></li>
             <?php
             try {
                 if (isset($_SESSION['user']['id'])) {
                     $stmtN = $pdo->prepare('SELECT * FROM notification WHERE id_utilisateur = ? ORDER BY dateEnvoi DESC LIMIT 5');
                     $stmtN->execute([$_SESSION['user']['id']]);
                     $notifs = $stmtN->fetchAll();
                     if (count($notifs) > 0) {
                         foreach ($notifs as $n) {
                             $bg = $n['lu'] ? '' : 'bg-light';
                             $fw = $n['lu'] ? '' : 'fw-bold';
                             echo "<li><a class='dropdown-item border-bottom py-2 $bg' href='#'><div class='small text-muted'>{$n['type']}</div><div class='text-wrap $fw' style='font-size:13px'>{$n['message']}</div></a></li>";
                         }
                     } else {
                         echo "<li><span class='dropdown-item-text text-muted small'>Aucune notification</span></li>";
                     }
                 }
             } catch (\Throwable $e) {}
             ?>
          </ul>
          <script>
          document.addEventListener("DOMContentLoaded", function() {
            const bell = document.getElementById("notificationBell");
            if (bell) {
              bell.addEventListener("click", function() {
                fetch("index.php?action=mark-notifications-read")
                  .then(response => response.json())
                  .then(data => {
                    if (data.success) {
                      const badge = bell.querySelector(".bg-danger");
                      if (badge) badge.remove();
                    }
                  })
                  .catch(err => console.error(err));
              });
            }
          });
          </script>
          <img src="<?= $root ?>/assets/img/machine.jfif" alt="" class="avatar-sm border border-2"
               style="border-color:#00B4D8 !important">
        </div>
      </div>

      <div class="p-4">
        <!-- CSS-only modal toggle -->
        <input type="checkbox" id="modal-global" class="modal-toggle">
        <div class="modal">
          <label class="modal-backdrop" for="modal-global"></label>
          <div class="modal-dialog">
            <div class="modal-header">
              <h5 class="mb-0">Action rapide</h5>
              <label for="modal-global" class="modal-close">✕</label>
            </div>
            <div class="modal-body">
              <p class="text-muted small">Ici vous pouvez afficher un formulaire ou des détails sans JS.</p>
            </div>
            <div class="modal-footer">
              <label for="modal-global" class="btn-ghost">Fermer</label>
              <label for="modal-global" class="btn-primary">Confirmer</label>
            </div>
          </div>
        </div>

<script>
document.addEventListener('DOMContentLoaded', function() {
  const searchInput = document.getElementById('adminSearchInput');
  
  if (!searchInput) return;
  
  searchInput.addEventListener('keyup', function(e) {
    const query = this.value.trim();
    
    // Si moins de 2 caractères, ne rien faire
    if (query.length < 2) {
      return;
    }
    
    // Rediriger vers la page avec le paramètre de recherche
    if (e.key === 'Enter') {
      const currentAction = new URLSearchParams(window.location.search).get('action');
      
      // Déterminer la page de destination selon le contexte
      if (currentAction && currentAction.includes('commande')) {
        window.location.href = `index.php?action=admin-commandes&search=${encodeURIComponent(query)}`;
      } else if (currentAction && currentAction.includes('client')) {
        window.location.href = `index.php?action=admin-clients&search=${encodeURIComponent(query)}`;
      } else if (currentAction && currentAction.includes('employe')) {
        window.location.href = `index.php?action=admin-employes&search=${encodeURIComponent(query)}`;
      } else if (currentAction && currentAction.includes('vetement')) {
        window.location.href = `index.php?action=admin-vetements&search=${encodeURIComponent(query)}`;
      } else {
        // Par défaut, chercher dans les commandes
        window.location.href = `index.php?action=admin-commandes&search=${encodeURIComponent(query)}`;
      }
    }
  });
});
</script>


