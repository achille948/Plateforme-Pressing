<?php
$user           = $_SESSION['user'] ?? ['nom' => '', 'prenom' => '', 'role' => 'client'];
$root           = defined('ROOT_URL') ? ROOT_URL : '';
$mode_livraison = $mode_livraison  ?? 'collecte';
$type_service   = $type_service    ?? 'classique';
$is_express     = $is_express      ?? false;
$total          = $total           ?? 0;
$frais_service  = $frais_service   ?? 0;
$frais_livraison= $frais_livraison ?? 0;
$grand_total    = $grand_total     ?? 0;

$settings = [];
try {
  $pdo = new \PDO('mysql:host=localhost;dbname=pressing_db;charset=utf8mb4','root','',[
    \PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION]);
  $stmt = $pdo->query('SELECT cle, couleur FROM parametre_sys');
  while ($row = $stmt->fetch(\PDO::FETCH_ASSOC)) { $settings[$row['cle']] = $row['couleur']; }
} catch (\Throwable $e) { $settings = []; }
$appName  = $settings['app_name']  ?? 'Divine Press';
$logoPath = $settings['logo_path'] ?? ($root . '/assets/images/logo2.svg');

$pageTitle  = $appName . ' — Choix de livraison';
$activeNav  = 'commande';
$topbarIcon = 'truck';
$topbarBread= 'Livraison';
$topbarSub  = 'Choisissez votre mode de livraison';
$extraHead  = '
<style>
  .delivery-option {
    border:1px solid #d8dfe6; border-radius:16px; padding:22px; cursor:pointer;
    transition:.25s; background:#fff;
  }
  .delivery-option:hover { border-color:#1E3A5F; transform:translateY(-2px); }
  .delivery-option.active { border-color:#00B4D8; box-shadow:0 10px 30px rgba(0,180,216,.14); }
</style>';

require_once __DIR__ . '/../layouts/client_header.php';
?>

<!-- Étape : mode de livraison -->
<h6 class="fw-bold mb-3 text-dark">Mode de livraison</h6>
<div class="row g-3 mb-4">
  <div class="col-md-6">
    <div class="delivery-option <?= $mode_livraison === 'collecte' ? 'active' : '' ?>" data-mode="collecte">
      <div class="d-flex align-items-start gap-3">
        <i class="fas fa-store fa-2x" style="color:#1E3A5F;min-width:36px"></i>
        <div>
          <div class="fw-semibold mb-1">Collecte en magasin</div>
          <div class="text-muted small mb-1">Récupérez votre commande à notre adresse.</div>
          <span class="badge bg-success bg-opacity-10 text-success">Gratuit</span>
        </div>
      </div>
      <input type="radio" name="mode" value="collecte" class="d-none" <?= $mode_livraison === 'collecte' ? 'checked' : '' ?>>
    </div>
  </div>
  <div class="col-md-6">
    <div class="delivery-option <?= $mode_livraison === 'livraison' ? 'active' : '' ?>" data-mode="livraison">
      <div class="d-flex align-items-start gap-3">
        <i class="fas fa-truck fa-2x" style="color:#1E3A5F;min-width:36px"></i>
        <div>
          <div class="fw-semibold mb-1">Livraison à domicile</div>
          <div class="text-muted small mb-1">Nous livrons directement à votre adresse.</div>
          <span class="badge bg-warning bg-opacity-10 text-warning">1 000 FCFA</span>
        </div>
      </div>
      <input type="radio" name="mode" value="livraison" class="d-none" <?= $mode_livraison === 'livraison' ? 'checked' : '' ?>>
    </div>
  </div>
</div>

<!-- Étape : type de service -->
<h6 class="fw-bold mb-3 text-dark">Type de service</h6>
<div class="row g-3 mb-4">
  <div class="col-md-6">
    <div class="delivery-option <?= $type_service === 'classique' ? 'active' : '' ?>" data-type="classique">
      <div class="d-flex align-items-start gap-3">
        <i class="fas fa-clock fa-2x" style="color:#1E3A5F;min-width:36px"></i>
        <div>
          <div class="fw-semibold mb-1">Service classique</div>
          <div class="text-muted small">Délai normal de traitement.</div>
        </div>
      </div>
      <input type="radio" name="type_service" value="classique" class="d-none" <?= $type_service === 'classique' ? 'checked' : '' ?>>
    </div>
  </div>
  <div class="col-md-6">
    <div class="delivery-option <?= $type_service === 'express' ? 'active' : '' ?>" data-type="express">
      <div class="d-flex align-items-start gap-3">
        <i class="fas fa-bolt fa-2x" style="color:#E9C46A;min-width:36px"></i>
        <div>
          <div class="fw-semibold mb-1">Service express <span class="badge bg-warning text-dark ms-1">+50 %</span></div>
          <div class="text-muted small">Traitement prioritaire accéléré.</div>
        </div>
      </div>
      <input type="radio" name="type_service" value="express" class="d-none" <?= $type_service === 'express' ? 'checked' : '' ?>>
    </div>
  </div>
</div>

<!-- Adresse (conditionnelle) -->
<div id="delivery-address" class="mb-4" style="display:<?= $mode_livraison === 'livraison' ? 'block' : 'none' ?>">
  <div class="card border-0 shadow-sm rounded-4 p-4">
    <h6 class="fw-bold mb-3 text-dark">Adresse de livraison</h6>
    <div class="row g-3">
      <div class="col-md-8">
        <label class="form-label fw-semibold">Adresse complète</label>
        <input type="text" class="form-control" id="adresse" name="adresse" placeholder="Ex: 42 Boulevard des Fleurs">
      </div>
      <div class="col-md-4">
        <label class="form-label fw-semibold">Quartier</label>
        <input type="text" class="form-control" id="quartier" name="quartier" placeholder="Ex: Fidjrossè">
      </div>
      <div class="col-md-6">
        <label class="form-label fw-semibold">Date préférée</label>
        <input type="date" class="form-control" id="date" name="date">
      </div>
    </div>
  </div>
</div>

<!-- Récapitulatif montant + boutons -->
<div class="row align-items-end g-4">
  <div class="col-md-7">
    <div class="card border-0 shadow-sm rounded-4 p-4">
      <h6 class="fw-bold mb-3 text-dark">Récapitulatif</h6>
      <div class="d-flex justify-content-between text-muted mb-2">
        <span>Sous-total</span><strong><?= number_format((float)$total, 0, ',', ' ') ?> FCFA</strong>
      </div>
      <div class="d-flex justify-content-between text-muted mb-2">
        <span>Frais de service<?= $is_express ? ' (express)' : '' ?></span>
        <strong><?= number_format((float)$frais_service, 0, ',', ' ') ?> FCFA</strong>
      </div>
      <div class="d-flex justify-content-between text-muted mb-3">
        <span>Frais de livraison</span>
        <strong><?= number_format((float)$frais_livraison, 0, ',', ' ') ?> FCFA</strong>
      </div>
      <hr>
      <div class="d-flex justify-content-between fw-bold fs-6">
        <span>Total estimé</span>
        <span><?= number_format((float)$grand_total, 0, ',', ' ') ?> FCFA</span>
      </div>
    </div>
  </div>
  <div class="col-md-5 d-flex flex-column gap-2">
    <button type="button" class="btn btn-primary btn-lg fw-semibold" id="btn-continue">
      <i class="fas fa-arrow-right me-2"></i> Continuer
    </button>
    <a href="index.php?action=resume-commande" class="btn btn-outline-secondary">
      <i class="fas fa-arrow-left me-2"></i> Retour
    </a>
    <a href="index.php?action=nouvelle-commande" class="btn btn-outline-primary">
      <i class="fas fa-plus-circle me-2"></i> Ajouter d'autres articles
    </a>
  </div>
</div>

<?php
$extraScripts = '
<script>
  document.querySelectorAll(".delivery-option").forEach(option => {
    option.addEventListener("click", () => {
      const modeInput = option.querySelector("input[name=\'mode\']");
      const typeInput = option.querySelector("input[name=\'type_service\']");
      if (modeInput) {
        document.querySelectorAll(".delivery-option[data-mode]").forEach(o => o.classList.remove("active"));
        document.querySelectorAll("input[name=\'mode\']").forEach(i => i.checked = false);
        modeInput.checked = true;
        option.classList.add("active");
        document.getElementById("delivery-address").style.display = modeInput.value === "livraison" ? "block" : "none";
      }
      if (typeInput) {
        document.querySelectorAll(".delivery-option[data-type]").forEach(o => o.classList.remove("active"));
        document.querySelectorAll("input[name=\'type_service\']").forEach(i => i.checked = false);
        typeInput.checked = true;
        option.classList.add("active");
      }
    });
  });

  document.getElementById("btn-continue").addEventListener("click", () => {
    const modeInput = document.querySelector("input[name=\'mode\']:checked");
    const typeInput = document.querySelector("input[name=\'type_service\']:checked");
    if (!modeInput || !typeInput) {
      alert("Veuillez sélectionner un mode de livraison et un type de service.");
      return;
    }
    const adresse  = document.getElementById("adresse")?.value.trim()  ?? "";
    const quartier = document.getElementById("quartier")?.value.trim() ?? "";
    if (modeInput.value === "livraison" && (!adresse || !quartier)) {
      alert("Veuillez renseigner l\'adresse et le quartier.");
      return;
    }
    const params = new URLSearchParams({
      mode: modeInput.value, type_service: typeInput.value,
      adresse, quartier, date: document.getElementById("date")?.value ?? ""
    });
    fetch("index.php?action=commande-mettre-a-jour-livraison", {
      method:"POST", headers:{"Content-Type":"application/x-www-form-urlencoded"}, body: params.toString()
    })
    .then(r => r.json())
    .then(data => {
      if (data.success) { window.location.href = "index.php?action=paiement-commande"; }
      else { alert(data.message || "Une erreur est survenue."); }
    })
    .catch(() => alert("Impossible de sauvegarder."));
  });
</script>';
require_once __DIR__ . '/../layouts/client_footer.php';
?>
