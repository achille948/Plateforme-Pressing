<?php
/**
 * Layout client — header
 * Variables attendues:
 *   $user       : tableau session (nom, prenom, role)
 *   $root       : ROOT_URL
 *   $appName    : nom de l'application
 *   $logoPath   : chemin du logo
 *   $pageTitle  : titre de la page (balise <title>)
 *   $activeNav  : lien actif dans la sidebar ('accueil'|'commande'|'historique'|'profil')
 *   $topbarIcon : icône FA de la topbar (ex: 'shopping-bag')
 *   $topbarBread: fil d'ariane (ex: 'Nouvelle commande')
 *   $topbarSub  : sous-titre topbar (ex: 'Choisissez vos vêtements')
 */
$user      = $user      ?? ($_SESSION['user'] ?? ['nom' => '', 'prenom' => '', 'role' => 'client']);
$root      = $root      ?? (defined('ROOT_URL') ? ROOT_URL : '');
$pageTitle = $pageTitle ?? ($appName ?? 'Divine Press');
$activeNav = $activeNav ?? 'accueil';
$action = $_GET['action'] ?? '';

function clientActive($target) {
    global $action, $activeNav;
    $targets = (array) $target;
    
    $map = [
        'accueil' => ['dashboard-client', 'tableau-client'],
        'commande' => ['nouvelle-commande', 'resume-commande', 'choix-livraison', 'paiement-commande', 'confirmation-commande', 'commande-ajouter-panier', 'commande-supprimer-panier'],
        'historique' => ['historique-commandes', 'suivi-commande', 'demander-livraison', 'soumettre-livraison'],
        'profil' => ['profile', 'profile-update', 'profile-password', 'profile-address', 'profile-upload-photo']
    ];
    
    foreach ($targets as $t) {
        if ($action === $t) {
            return ' active';
        }
        if (isset($map[$t]) && in_array($action, $map[$t], true)) {
            return ' active';
        }
        if (isset($activeNav) && $activeNav === $t) {
            return ' active';
        }
    }
    return '';
}

// Charger les paramètres de l'application
$appName = '';
$logoPath = '';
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
$appName  = $settings['app_name']  ?? 'Divine Press';
$logoPath = $settings['logo_path'] ?? ($root . '/assets/images/logo2.svg');

$unread_notifications = 0;
try {
  if (isset($user['id'])) {
    $pdo = new \PDO('mysql:host=localhost;dbname=pressing_db;charset=utf8mb4', 'root', '', [\PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION]);
    $stmtNotif = $pdo->prepare('SELECT COUNT(*) FROM notification WHERE id_utilisateur = ? AND lu = 0');
    $stmtNotif->execute([$user['id']]);
    $unread_notifications = $stmtNotif->fetchColumn();
  }
} catch (\Throwable $e) {}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($appName . ' — ' . $pageTitle) ?></title>
  <link rel="stylesheet" href="<?= $root ?>/assets/css/bootstrap.min.css">
  <link rel="stylesheet" href="<?= $root ?>/assets/fonts/css/all.min.css">
  <link rel="stylesheet" href="<?= $root ?>/assets/css/pressnet.css">
  <style>
    :root { --pn-dark:#0D1B2A; --pn-mid:#1E3A5F; --pn-cyan:#00B4D8; --pn-bg:#F2F5F9; --pn-border:#E4EAF0; }
    body { background: var(--pn-bg); font-size: .875rem; }
    .search-bar-premium {
      transition: all 0.3s ease;
      box-shadow: 0 2px 4px rgba(13,27,42,0.02);
    }
    .search-bar-premium:focus-within {
      border-color: var(--pn-cyan) !important;
      box-shadow: 0 4px 12px rgba(0, 180, 216, 0.15);
    }
    .client-sidebar {
      width: 240px; min-width: 240px; min-height: 100vh; position: sticky; top: 0;
      background: linear-gradient(180deg,#07111F 0%,#13263D 55%,#1B2D42 100%);
      box-shadow: 8px 0 24px rgba(13,27,42,.18); overflow-y: auto;
    }
    .nav-btn {
      width: 100%; text-align: left; border-radius: 12px; padding: 10px 12px;
      color: #DCE6EE; transition: all .18s; border: 1px solid rgba(255,255,255,.04); background: transparent;
    }
    .nav-btn:hover { color: #fff; background: rgba(255,255,255,.08); transform: translateX(2px); }
    .nav-btn.active {
      background: linear-gradient(135deg, var(--pn-cyan), var(--pn-mid)) !important;
      color: #fff !important; box-shadow: 0 10px 18px rgba(0,180,216,.22);
    }
    .client-topbar {
      position: sticky; top: 0; z-index: 100; background: rgba(255,255,255,.96);
      backdrop-filter: blur(10px); border-bottom: 1px solid var(--pn-border);
      box-shadow: 0 8px 18px rgba(13,27,42,.06); min-height: 64px;
    }
    .user-chip { background: linear-gradient(135deg,rgba(0,180,216,.10),rgba(30,58,95,.12)); border:1px solid rgba(0,180,216,.18); border-radius:14px; }
    .avatar-sm { width: 36px; height: 36px; border-radius: 50%; object-fit: cover; }
    @media (max-width: 767px) { .client-sidebar { display: none; } }
  </style>
  <?php if (!empty($extraHead)) echo $extraHead; ?>
</head>
<body>
<div class="container-fluid p-0">
  <div class="d-flex">

    <!-- SIDEBAR -->
    <div class="client-sidebar py-3 px-2 flex-shrink-0">
      <div class="text-center mb-3 pb-3 border-bottom border-secondary border-opacity-25">
        <img src="<?= htmlspecialchars($logoPath ?? '') ?>" alt="Logo"
             class="mb-2" style="width:64px;height:64px;border:2px solid #00B4D8;object-fit:contain;background:#fff;border-radius:50%;">
        <div class="text-white fw-bold small"><?= htmlspecialchars($appName) ?></div>
        <div class="text-secondary" style="font-size:.65rem;letter-spacing:1px;text-transform:uppercase">Espace Client</div>
      </div>

      <div class="text-secondary text-center mb-2 fw-semibold" style="font-size:.63rem;text-transform:uppercase;letter-spacing:2px">Navigation</div>

      <a href="?action=dashboard-client" class="btn btn-sm nav-btn mb-1 d-flex align-items-center gap-2<?= clientActive('accueil') ?>">
        <i class="fas fa-home ms-1"></i> Accueil
      </a>
      <a href="#" class="btn btn-sm nav-btn mb-1 d-flex align-items-center justify-content-between gap-2" data-bs-toggle="modal" data-bs-target="#clientNotificationsModal">
        <span class="d-flex align-items-center gap-2">
          <i class="fas fa-bell ms-1"></i> Notifications
        </span>
        <?php if ($unread_notifications > 0): ?>
          <span class="badge bg-danger rounded-pill" style="font-size:0.7rem; padding:3px 6px;" id="sidebar-notif-count"><?= $unread_notifications ?></span>
        <?php endif; ?>
      </a>
      <a href="?action=nouvelle-commande" class="btn btn-sm nav-btn mb-1 d-flex align-items-center gap-2<?= clientActive('commande') ?>">
        <i class="fas fa-shopping-bag ms-1"></i> Nouvelle commande
      </a>
      <a href="?action=historique-commandes" class="btn btn-sm nav-btn mb-1 d-flex align-items-center gap-2<?= clientActive('historique') ?>">
        <i class="fas fa-history ms-1"></i> Historique
      </a>
      <a href="?action=profile" class="btn btn-sm nav-btn mb-1 d-flex align-items-center gap-2<?= clientActive('profil') ?>">
        <i class="fas fa-user ms-1"></i> Profil
      </a>

      <hr class="border-secondary border-opacity-25 my-3">

      <div class="d-flex align-items-center gap-2 px-2 py-2 rounded-3 mb-3 user-chip">
        <img src="<?= $root ?>/assets/images/machine.svg" alt="" class="avatar-sm flex-shrink-0">
        <div>
          <div class="text-white fw-semibold" style="font-size:.8rem"><?= htmlspecialchars(($user['nom'] ?? '') . ' ' . ($user['prenom'] ?? '')) ?></div>
          <div style="font-size:.68rem;color:#E9C46A"><?= strtoupper($user['role'] ?? 'CLIENT') ?></div>
        </div>
      </div>
      <a href="?action=logout" class="btn btn-sm btn-outline-danger w-100">
        <i class="fas fa-sign-out-alt me-1"></i> Déconnecter
      </a>
    </div>

    <!-- MAIN -->
    <div class="flex-grow-1 overflow-hidden">

      <!-- TOPBAR -->
      <div class="client-topbar px-4 d-flex align-items-center justify-content-between">
        <div class="flex-grow-1">
          <div class="text-uppercase fw-semibold" style="font-size:.72rem;letter-spacing:1px;color:#1E3A5F">
            <i class="fas fa-<?= $topbarIcon ?? 'home' ?> me-2"></i><?= htmlspecialchars($topbarBread ?? 'Espace Client') ?>
          </div>
          <span class="fw-bold" style="color:#0D1B2A;font-size:1rem"><?= htmlspecialchars($topbarSub ?? '') ?></span>
        </div>
        <div class="d-flex align-items-center gap-3 ms-4">
          <div class="input-group input-group-sm search-bar-premium" style="position: relative; width: 280px; border-radius: 20px; overflow: hidden; border: 1px solid #dce6ee;">
            <span class="input-group-text bg-white border-0">
              <i class="fas fa-search text-muted"></i>
            </span>
            <input type="search" id="clientSearchInput" name="q" class="form-control border-0 bg-white"
                   placeholder="Chercher dans vos commandes…" autocomplete="off" style="box-shadow: none;">
          </div>
        </div>
        <div class="d-flex align-items-center gap-3">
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
                 if (isset($user['id'])) {
                     $stmtN = $pdo->prepare('SELECT * FROM notification WHERE id_utilisateur = ? ORDER BY dateEnvoi DESC LIMIT 5');
                     $stmtN->execute([$user['id']]);
                     $notifs = $stmtN->fetchAll();
                     if (count($notifs) > 0) {
                         foreach ($notifs as $n) {
                             $bg = $n['lu'] ? '' : 'bg-light';
                             $fw = $n['lu'] ? '' : 'fw-bold';
                             $type = htmlspecialchars($n['type']);
                             $msg = htmlspecialchars($n['message']);
                             echo "<li><a class='dropdown-item border-bottom py-2 $bg' href='#' onclick='openNotificationModal(".json_encode($type).", ".json_encode($msg).")'><div class='small text-muted'>{$type}</div><div class='text-truncate $fw' style='font-size:13px; max-width: 250px;'>{$msg}</div></a></li>";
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
          <img src="<?= $root ?>/assets/images/machine.svg" alt="" class="avatar-sm border border-2" style="border-color:#00B4D8">
        </div>
      </div>

      <!-- Modal de Notification -->
      <div class="modal fade" id="notifModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
          <div class="modal-content border-0 rounded-4 shadow">
            <div class="modal-header border-0 bg-light rounded-top-4 py-3">
              <h5 class="modal-title fw-bold text-dark" id="notifModalTitle"><i class="fas fa-bell text-primary me-2"></i>Notification</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
              <p id="notifModalBody" class="mb-0 text-dark" style="font-size: 1.05rem; line-height: 1.6;"></p>
            </div>
            <div class="modal-footer border-0 bg-light rounded-bottom-4">
              <button type="button" class="btn btn-primary px-4 rounded-3" data-bs-dismiss="modal">Fermer</button>
            </div>
          </div>
        </div>
      </div>

      <script>
        function openNotificationModal(type, message) {
            document.getElementById('notifModalTitle').innerHTML = '<i class="fas fa-bell text-primary me-2"></i>' + type;
            document.getElementById('notifModalBody').textContent = message;
            new bootstrap.Modal(document.getElementById('notifModal')).show();
        }
      </script>

      <!-- CONTENT -->
      <div class="p-4">

<script>
document.addEventListener('DOMContentLoaded', function() {
  const searchInput = document.getElementById('clientSearchInput');
  
  if (!searchInput) return;
  
  searchInput.addEventListener('keyup', function(e) {
    const query = this.value.trim();
    
    if (query.length < 2) {
      return;
    }
    
    if (e.key === 'Enter') {
      const currentAction = new URLSearchParams(window.location.search).get('action');
      
      if (currentAction && currentAction.includes('historique')) {
        window.location.href = `index.php?action=historique-commandes&search=${encodeURIComponent(query)}`;
      } else if (currentAction && currentAction.includes('profil')) {
        window.location.href = `index.php?action=profile&search=${encodeURIComponent(query)}`;
      } else {
        window.location.href = `index.php?action=historique-commandes&search=${encodeURIComponent(query)}`;
      }
    }
  });
});
</script>

<!-- Modal Notifications Client -->
<div class="modal fade" id="clientNotificationsModal" tabindex="-1" aria-labelledby="clientNotificationsModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content border-0 shadow-lg rounded-4">
      <div class="modal-header bg-light rounded-top-4 border-bottom-0 p-3">
        <h5 class="modal-title fw-bold text-dark" id="clientNotificationsModalLabel">
          <i class="fas fa-bell text-primary me-2"></i>Notifications
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body p-0">
        <div class="list-group list-group-flush" id="client-modal-notif-list">
          <?php
          try {
              if (isset($user['id'])) {
                  $stmtN2 = $pdo->prepare('SELECT * FROM notification WHERE id_utilisateur = ? ORDER BY dateEnvoi DESC LIMIT 15');
                  $stmtN2->execute([$user['id']]);
                  $allNotifs = $stmtN2->fetchAll();
                  if (count($allNotifs) > 0) {
                      foreach ($allNotifs as $n) {
                          $bgClass = $n['lu'] ? '' : 'bg-light';
                          $fwClass = $n['lu'] ? '' : 'fw-bold';
                          $iconClass = 'info-circle text-info';
                          if (strtolower($n['type'] ?? '') === 'commande') $iconClass = 'shopping-bag text-primary';
                          elseif (strtolower($n['type'] ?? '') === 'livraison') $iconClass = 'truck text-success';
                          elseif (strtolower($n['type'] ?? '') === 'assignation') $iconClass = 'user-tag text-warning';
                          
                          $dateFmt = date('d/m/Y H:i', strtotime($n['dateEnvoi']));
                          echo "<div class='list-group-item list-group-item-action p-3 $bgClass border-bottom' style='transition: 0.2s;'>
                                  <div class='d-flex align-items-start gap-3'>
                                    <div class='rounded-circle bg-white shadow-sm d-flex align-items-center justify-content-center p-2' style='width:36px; height:36px; flex-shrink:0;'>
                                      <i class='fas fa-$iconClass'></i>
                                    </div>
                                    <div class='flex-grow-1'>
                                      <div class='d-flex justify-content-between align-items-baseline mb-1'>
                                        <span class='small fw-bold text-uppercase text-muted' style='font-size:0.65rem; letter-spacing:0.5px;'>{$n['type']}</span>
                                        <span class='text-muted' style='font-size:0.65rem;'>$dateFmt</span>
                                      </div>
                                      <div class='text-wrap $fwClass text-dark' style='font-size:13px;'>{$n['message']}</div>
                                    </div>
                                  </div>
                                </div>";
                      }
                  } else {
                      echo "<div class='text-center py-5 text-muted'>
                              <i class='fas fa-bell-slash fa-3x mb-3 opacity-25'></i>
                              <p class='small mb-0'>Aucune notification pour le moment</p>
                            </div>";
                  }
              }
          } catch (\Throwable $e) {}
          ?>
        </div>
      </div>
      <div class="modal-footer bg-light rounded-bottom-4 border-top-0 p-3">
        <button type="button" class="btn btn-sm btn-outline-secondary px-3" data-bs-dismiss="modal">Fermer</button>
        <?php if ($unread_notifications > 0): ?>
          <button type="button" class="btn btn-sm btn-primary px-3" id="btn-modal-mark-read">Tout marquer comme lu</button>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
  const markReadBtn = document.getElementById("btn-modal-mark-read");
  if (markReadBtn) {
    markReadBtn.addEventListener("click", function() {
      fetch("index.php?action=mark-notifications-read")
        .then(response => response.json())
        .then(data => {
          if (data.success) {
            const sidebarBadge = document.getElementById("sidebar-notif-count");
            if (sidebarBadge) sidebarBadge.remove();
            const topbarBadge = document.querySelector(".client-topbar .bg-danger");
            if (topbarBadge) topbarBadge.remove();
            
            const modalItems = document.querySelectorAll("#client-modal-notif-list .list-group-item");
            modalItems.forEach(item => {
              item.classList.remove("bg-light");
              const message = item.querySelector(".text-dark");
              if (message) message.classList.remove("fw-bold");
            });
            
            markReadBtn.remove();
          }
        })
        .catch(err => console.error(err));
    });
  }
});
</script>
