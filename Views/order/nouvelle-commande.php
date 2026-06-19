<?php
$user      = $_SESSION['user'] ?? ['nom' => '', 'prenom' => '', 'role' => 'client'];
$vetements = $vetements ?? [];
$panier    = $panier    ?? [];
$total_articles = $total_articles ?? 0;
$root      = defined('ROOT_URL') ? ROOT_URL : '';

// Paramètres système
$settings = [];
try {
  $pdo = new \PDO('mysql:host=localhost;dbname=pressing_db;charset=utf8mb4','root','',[
    \PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION]);
  $stmt = $pdo->query('SELECT cle, couleur FROM parametre_sys');
  while ($row = $stmt->fetch(\PDO::FETCH_ASSOC)) { $settings[$row['cle']] = $row['couleur']; }
} catch (\Throwable $e) { $settings = []; }
$appName  = $settings['app_name']  ?? 'Divine Press';
$logoPath = $settings['logo_path'] ?? ($root . '/assets/images/logo2.svg');

$pageTitle  = $appName . ' — Nouvelle commande';
$activeNav  = 'commande';
$topbarIcon = 'shopping-bag';
$topbarBread= 'Nouvelle commande';
$topbarSub  = 'Choisissez vos vêtements et services';
$extraHead  = '
<style>
  .article-card { transition:.25s; border-radius:16px; cursor:pointer; }
  .article-card:hover { transform:translateY(-4px); box-shadow:0 8px 20px rgba(0,0,0,.10); }
  .article-card.selected { border:2px solid #00B4D8 !important; background:rgba(0,180,216,.04); }
  .btn-add-cart { background:#00B4D8; color:#fff; border:none; border-radius:8px; padding:8px 16px; transition:.2s; }
  .btn-add-cart:hover { background:#0099B3; transform:scale(1.04); }
  .sticky-cart { position:sticky; bottom:20px; background:#fff; border-radius:14px; box-shadow:0 6px 20px rgba(0,0,0,.10); padding:16px 20px; }
</style>';

$cartTotal = 0;
foreach ($panier as $item) {
    $cartTotal += (int)($item['prix'] ?? 0) * (int)($item['quantite'] ?? 1);
}

require_once __DIR__ . '/../layouts/client_header.php';
?>

<!-- Grille articles -->
<div class="row g-3 mb-4">
  <?php if (empty($vetements)): ?>
    <div class="col-12">
      <div class="alert alert-info"><i class="fas fa-info-circle me-2"></i>Aucun vêtement disponible pour le moment.</div>
    </div>
  <?php else: ?>
    <?php foreach ($vetements as $vetement): ?>
      <div class="col-md-4 col-lg-3">
        <div class="article-card card border p-3 h-100" data-id="<?= (int) $vetement['id'] ?>">
          <div class="text-center mb-3">
            <i class="fas fa-tshirt" style="font-size:48px;color:#00B4D8"></i>
          </div>
          <h6 class="fw-bold mb-1"><?= htmlspecialchars($vetement['type']) ?></h6>
          <p class="text-muted small mb-3"><?= htmlspecialchars($vetement['description'] ?? '') ?></p>
          <div class="mt-auto">
            <label class="form-label small fw-semibold">Services</label>
            <div class="service-checkboxes text-start mb-2 border rounded p-2 bg-light" style="max-height:120px; overflow-y:auto;">
              <?php foreach (($services ?? []) as $service): ?>
                <div class="form-check">
                  <input class="form-check-input service-check" type="checkbox" value="<?= (int) $service['id'] ?>" id="s_<?= (int)$vetement['id'] ?>_<?= (int)$service['id'] ?>">
                  <label class="form-check-label small" for="s_<?= (int)$vetement['id'] ?>_<?= (int)$service['id'] ?>">
                    <?= htmlspecialchars($service['nom'] ?? 'Service') ?> (<?= number_format((float) ($service['prix_base'] ?? 0), 0, ',', ' ') ?> F)
                  </label>
                </div>
              <?php endforeach; ?>
            </div>
            <label class="form-label small fw-semibold">Quantité (pour tous)</label>
            <input type="number" class="form-control form-control-sm quantite-input mb-2" value="1" min="1">
            <button class="btn-add-cart w-100">
              <i class="fas fa-cart-plus me-1"></i> Ajouter
            </button>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  <?php endif; ?>
</div>

<!-- Panier sticky -->
<div class="sticky-cart">
  <div class="d-flex align-items-center justify-content-between">
    <div>
      <h6 class="mb-0 fw-bold">
        <i class="fas fa-shopping-cart me-2 text-primary"></i>
        Panier : <span id="cart-count"><?= (int) $total_articles ?></span> article(s)
      </h6>
      <small class="text-muted">Total : <strong id="cart-total"><?= number_format($cartTotal, 0, ',', ' ') ?> FCFA</strong></small>
    </div>
    <div class="d-flex gap-2">
      <a href="index.php?action=resume-commande" class="btn btn-outline-secondary btn-sm px-3" id="voir-panier-btn">
        <i class="fas fa-eye ms-1"></i> Voir détails
      </a>
      <a href="index.php?action=resume-commande" class="btn btn-primary btn-sm px-4" id="continue-btn" onclick="return checkCart(event)">
        Continuer <i class="fas fa-arrow-right ms-1"></i>
      </a>
    </div>
  </div>
</div>

<?php
$extraScripts = '
<script>
  function checkCart(event) {
    if (parseInt(document.getElementById("cart-count").textContent) === 0) {
      event.preventDefault();
      alert("Veuillez ajouter au moins un article à votre panier.");
      return false;
    }
    return true;
  }
  document.querySelectorAll(".btn-add-cart").forEach(btn => {
    btn.addEventListener("click", function() {
      const card       = this.closest(".article-card");
      const vetementId = card.dataset.id;
      const checkedBoxes = card.querySelectorAll(".service-check:checked");
      const quantite   = card.querySelector(".quantite-input").value;
      
      if (checkedBoxes.length === 0) { 
          alert("Veuillez sélectionner au moins un service."); 
          return; 
      }
      
      const promises = Array.from(checkedBoxes).map(cb => {
          return fetch("index.php?action=commande-ajouter-panier", {
            method: "POST",
            headers: { "Content-Type": "application/x-www-form-urlencoded" },
            body: "id_vetement=" + vetementId + "&id_service=" + cb.value + "&quantite=" + quantite
          }).then(r => r.json());
      });

      const originalText = btn.innerHTML;
      btn.innerHTML = "<i class=\"fas fa-spinner fa-spin me-1\"></i>...";
      btn.disabled = true;

      Promise.all(promises).then(results => {
          let lastData = null;
          results.forEach(data => {
              if (data.success) lastData = data;
              else alert(data.message);
          });
          if (lastData) {
              document.getElementById("cart-count").textContent = lastData.total_articles;
              document.getElementById("cart-total").textContent = lastData.total.toLocaleString("fr-FR") + " FCFA";
              card.classList.add("selected");
              
              // Uncheck boxes
              checkedBoxes.forEach(cb => cb.checked = false);
              card.querySelector(".quantite-input").value = 1;
              
              btn.innerHTML = "<i class=\"fas fa-check me-1\"></i> Ajouté";
              btn.style.background = "#2DC653";
              setTimeout(() => {
                  btn.innerHTML = originalText;
                  btn.style.background = "";
                  btn.disabled = false;
              }, 2000);
          } else {
              btn.innerHTML = originalText;
              btn.disabled = false;
          }
      }).catch(err => {
          console.error(err);
          btn.innerHTML = originalText;
          btn.disabled = false;
      });
    });
  });
</script>';
require_once __DIR__ . '/../layouts/client_footer.php';
?>
