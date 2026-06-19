<?php
$user              = $_SESSION['user'] ?? ['nom' => '', 'prenom' => '', 'role' => 'client'];
$root              = defined('ROOT_URL') ? ROOT_URL : '';
$subtotal          = $subtotal         ?? 0;
$frais_service     = $frais_service    ?? 0;
$frais_livraison   = $frais_livraison  ?? 0;
$frais_paiement    = $frais_paiement   ?? 0;
$grand_total       = $grand_total      ?? 0;
$methode_paiement  = $methode_paiement ?? 'momo';

$settings = [];
try {
  $pdo = new \PDO('mysql:host=localhost;dbname=pressing_db;charset=utf8mb4','root','',[
    \PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION]);
  $stmt = $pdo->query('SELECT cle, couleur FROM parametre_sys');
  while ($row = $stmt->fetch(\PDO::FETCH_ASSOC)) { $settings[$row['cle']] = $row['couleur']; }
} catch (\Throwable $e) { $settings = []; }
$appName  = $settings['app_name']  ?? 'Divine Press';
$logoPath = $settings['logo_path'] ?? ($root . '/assets/images/logo2.svg');

$pageTitle  = $appName . ' — Paiement';
$activeNav  = 'commande';
$topbarIcon = 'credit-card';
$topbarBread= 'Paiement';
$topbarSub  = 'Choisissez le moyen de paiement';
$extraHead  = '
<style>
  .payment-card {
    border:1px solid #d9e2ec; border-radius:16px; padding:22px;
    cursor:pointer; background:#fff; transition:.22s;
  }
  .payment-card:hover { border-color:#00B4D8; transform:translateY(-2px); }
  .payment-card.active { border-color:#00B4D8; box-shadow:0 12px 36px rgba(0,180,216,.12); }
  .payment-icon { width:42px;height:42px;border-radius:12px;background:rgba(0,180,216,.08);display:grid;place-items:center; }
</style>';

require_once __DIR__ . '/../layouts/client_header.php';
?>

<div class="row g-4">
  <!-- Modes de paiement -->
  <div class="col-xl-7">
    <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
      <h6 class="fw-bold mb-3 text-dark">Modes de paiement</h6>
      <div class="row g-3">
        <?php
        $payMethods = [
          ['value' => 'momo',  'label' => 'MTN Mobile Money', 'icon' => 'mobile-alt', 'desc' => 'Paiement via MTN MoMo.'],
          ['value' => 'om',    'label' => 'Orange Money',     'icon' => 'wallet',     'desc' => 'Paiement via Orange Money.']
        ];
        foreach ($payMethods as $pm): ?>
          <div class="col-md-6">
            <div class="payment-card <?= $methode_paiement === $pm['value'] ? 'active' : '' ?>" data-method="<?= $pm['value'] ?>">
              <div class="d-flex align-items-center gap-3 mb-2">
                <div class="payment-icon text-primary">
                  <i class="fas fa-<?= $pm['icon'] ?>"></i>
                </div>
                <div>
                  <div class="fw-semibold"><?= $pm['label'] ?></div>
                  <div class="text-muted small"><?= $pm['desc'] ?></div>
                </div>
              </div>
              <input type="radio" name="payment_method" value="<?= $pm['value'] ?>" class="d-none"
                     <?= $methode_paiement === $pm['value'] ? 'checked' : '' ?>>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
      <h6 class="fw-bold mb-3 text-dark">Options de paiement</h6>
      <div class="alert alert-info py-2 small mb-3">Un frais de 2% s'applique sur les paiements mobiles.</div>
      <div class="form-check mb-2">
        <input class="form-check-input" type="radio" name="payment_option" id="pay_total" value="total" checked>
        <label class="form-check-label fw-semibold" for="pay_total">
          Payer la totalité (<span id="display_total"><?= number_format((float)$grand_total, 0, ',', ' ') ?></span> FCFA)
        </label>
      </div>
      <div class="form-check mb-3">
        <input class="form-check-input" type="radio" name="payment_option" id="pay_partial" value="partial">
        <label class="form-check-label fw-semibold" for="pay_partial">
          Payer un acompte
        </label>
      </div>
      <div id="partial_amount_container" style="display:none;">
        <label class="form-label small fw-semibold text-muted">Montant de l'acompte (Minimum 1000 FCFA)</label>
        <div class="input-group mb-3">
          <input type="number" class="form-control" id="partial_amount" name="partial_amount" min="1000" placeholder="Ex: 2000">
          <span class="input-group-text">FCFA</span>
        </div>
      </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 p-4">
      <h6 class="fw-bold mb-3 text-dark">Instructions complémentaires</h6>
      <textarea class="form-control" id="commentaire" rows="3"
                placeholder="Note sur le paiement, heure de disponibilité…"></textarea>
    </div>
  </div>

  <!-- Récapitulatif & confirmation -->
  <div class="col-xl-5">
    <div class="card border-0 shadow-sm rounded-4 p-4">
      <div class="d-flex justify-content-between align-items-start mb-3">
        <div>
          <div class="text-muted small text-uppercase fw-semibold">Récapitulatif</div>
          <div class="fw-bold fs-5 text-dark">Total à payer</div>
        </div>
        <div class="fw-bold fs-4 text-primary" id="final_total_display"><?= number_format((float)$grand_total, 0, ',', ' ') ?> FCFA</div>
      </div>
      <hr>
      <div class="d-flex justify-content-between text-muted mb-2">
        <span>Sous-total</span><strong><?= number_format((float)$subtotal, 0, ',', ' ') ?> FCFA</strong>
      </div>
      <div class="d-flex justify-content-between text-muted mb-2">
        <span>Frais de service</span><strong><?= number_format((float)$frais_service, 0, ',', ' ') ?> FCFA</strong>
      </div>
      <div class="d-flex justify-content-between text-muted mb-2">
        <span>Frais de livraison</span><strong><?= number_format((float)$frais_livraison, 0, ',', ' ') ?> FCFA</strong>
      </div>
      <div class="d-flex justify-content-between text-warning fw-semibold mb-4" id="frais_mobile_row">
        <span>Frais paiement mobile (2%)</span><strong id="frais_mobile_val"><?= number_format((float)$frais_paiement, 0, ',', ' ') ?> FCFA</strong>
      </div>
      <div class="d-grid gap-2">
        <button type="button" class="btn btn-primary btn-lg fw-semibold" id="confirm-payment">
          <i class="fas fa-check me-2"></i> Confirmer le paiement
        </button>
        <a href="index.php?action=choix-livraison" class="btn btn-outline-secondary">
          <i class="fas fa-arrow-left me-2"></i> Retour
        </a>
        <a href="index.php?action=nouvelle-commande" class="btn btn-outline-primary">
          <i class="fas fa-plus-circle me-2"></i> Ajouter d'autres articles
        </a>
      </div>
    </div>
  </div>
</div>

<?php
$extraScripts = '
<script>
  function updatePartialContainer() {
    const isPartial = document.getElementById("pay_partial").checked;
    document.getElementById("partial_amount_container").style.display = isPartial ? "block" : "none";
  }

  document.querySelectorAll("input[name=\'payment_option\']").forEach(radio => {
    radio.addEventListener("change", updatePartialContainer);
  });
  updatePartialContainer();

  async function recalculateTotals() {
    const selected = document.querySelector("input[name=\'payment_method\']:checked");
    if (!selected) return;
    try {
      const r = await fetch("index.php?action=commande-mettre-a-jour-paiement", {
        method:"POST", headers:{"Content-Type":"application/x-www-form-urlencoded"},
        body: new URLSearchParams({ methode: selected.value, payment_choice: "total", partial_amount: 0 }).toString()
      });
      const data = await r.json();
      if (data.success) {
         document.getElementById("display_total").innerText = new Intl.NumberFormat("fr-FR").format(data.grand_total);
         document.getElementById("final_total_display").innerText = new Intl.NumberFormat("fr-FR").format(data.grand_total) + " FCFA";
         document.getElementById("frais_mobile_val").innerText = new Intl.NumberFormat("fr-FR").format(data.frais_paiement || 0) + " FCFA";
      }
    } catch(e) {}
  }

  document.querySelectorAll(".payment-card").forEach(card => {
    card.addEventListener("click", () => {
      document.querySelectorAll(".payment-card").forEach(c => c.classList.remove("active"));
      card.classList.add("active");
      const input = card.querySelector("input[name=\'payment_method\']");
      if (input) {
         input.checked = true;
         recalculateTotals();
      }
    });
  });

  document.getElementById("confirm-payment").addEventListener("click", async () => {
    const selected = document.querySelector("input[name=\'payment_method\']:checked");
    if (!selected) { alert("Veuillez sélectionner un mode de paiement."); return; }
    
    const paymentOpt = document.querySelector("input[name=\'payment_option\']:checked").value;
    let partialAmount = 0;
    if (paymentOpt === "partial") {
       partialAmount = parseFloat(document.getElementById("partial_amount").value);
       if (isNaN(partialAmount) || partialAmount < 1000) {
           alert("L\'acompte minimum est de 1000 FCFA.");
           return;
       }
    }

    try {
      const r1 = await fetch("index.php?action=commande-mettre-a-jour-paiement", {
        method:"POST", headers:{"Content-Type":"application/x-www-form-urlencoded"},
        body: new URLSearchParams({ methode: selected.value, payment_choice: paymentOpt, partial_amount: partialAmount }).toString()
      });
      const d1 = await r1.json();
      if (!d1.success) { alert(d1.message || "Impossible de sauvegarder."); return; }

      const r2 = await fetch("index.php?action=commande-confirmer", {
        method:"POST", headers:{"Content-Type":"application/x-www-form-urlencoded"}
      });
      const d2 = await r2.json();
      if (d2.success && d2.redirect) { window.location.href = d2.redirect; }
      else { alert(d2.message || "Impossible de confirmer."); }
    } catch(e) { alert("Erreur réseau. Veuillez réessayer."); }
  });
</script>';
require_once __DIR__ . '/../layouts/client_footer.php';
?>
