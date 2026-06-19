<?php
$user = $_SESSION['user'] ?? ['nom' => 'Utilisateur', 'prenom' => '', 'role' => 'client'];
$mode_livraison = $mode_livraison ?? 'collecte';
$methode_paiement = $methode_paiement ?? 'mobile_money';
$payment_choice = $payment_choice ?? 'total_now';
$subtotal = $subtotal ?? 0;
$frais_service = $frais_service ?? 0;
$frais_livraison = $frais_livraison ?? 0;
$payment_amount = $payment_amount ?? 0;
$payment_restant = $payment_restant ?? 0;
$grand_total = $grand_total ?? 0;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Divine Press — Paiement</title>
  <link rel="stylesheet" href="assets/css/bootstrap.min.css">
  <link rel="stylesheet" href="assets/css/all.min.css">
  <style>
    @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
    body { background-color: #F2F5F9; font-family: 'Segoe UI', sans-serif; animation: fadeIn 0.5s ease-out; }
    .sidebar { min-height: 100vh; position: sticky; top: 0; overflow-y: auto; }
    .nav-btn { width: 100%; text-align: left; border-radius: 8px; transition: all 0.3s ease; }
    .nav-btn:hover { transform: translateX(6px); background-color: rgba(0,180,216,0.1); }
    .nav-btn.active { background-color: #1E3A5F !important; color: #fff !important; }
    .nav-btn-text { color: #0D1B2A; transition: color 0.3s ease; }
    .nav-btn:hover .nav-btn-text { color: #00B4D8; }
    .avatar-sm { width: 36px; height: 36px; border-radius: 50%; object-fit: cover; }
    .step-indicator { font-size: 0.75rem; letter-spacing: 1px; text-transform: uppercase; color: #1E3A5F; font-weight: 600; }
    .payment-method { border: 2px solid #ddd; padding: 20px; border-radius: 12px; cursor: pointer; transition: all 0.3s ease; }
    .payment-method:hover { border-color: #00B4D8; background-color: rgba(0,180,216,0.05); }
    .payment-method.active { border-color: #00B4D8; background-color: rgba(0,180,216,0.1); box-shadow: 0 10px 24px rgba(0,180,216,0.12); }
  </style>
</head>
<body>
<div class="container-fluid">
  <div class="row g-0">
    <div class="col-md-2 sidebar bg-light py-3 px-2 border-end">
      <div class="text-center mb-3 pb-3 border-bottom">
        <img src="logo2.webp" alt="Logo" class="avatar-sm mb-2" style="width:64px;height:64px;border:2px solid #00B4D8">
        <div class="fw-bold small" style="color:#0D1B2A">Divine Press</div>
        <div class="text-muted" style="font-size:.65rem;letter-spacing:1px;text-transform:uppercase">Client</div>
      </div>
      <div class="text-muted text-center mb-2 fw-semibold" style="font-size:.63rem;text-transform:uppercase;letter-spacing:2px">Navigation</div>
      <a href="?action=dashboard-client" class="btn btn-sm nav-btn border-0 mb-1 d-flex align-items-center gap-2">
        <i class="fas fa-home mx-2"></i> <span class="nav-btn-text">Accueil</span>
      </a>
      <a href="?action=nouvelle-commande" class="btn btn-sm nav-btn border-0 mb-1 d-flex align-items-center gap-2 active">
        <i class="fas fa-shopping-bag mx-2"></i> <span class="nav-btn-text">Nouvelle commande</span>
      </a>
      <a href="?action=historique-commandes" class="btn btn-sm nav-btn border-0 mb-1 d-flex align-items-center gap-2">
        <i class="fas fa-history mx-2"></i> <span class="nav-btn-text">Historique</span>
      </a>
      <a href="?action=profile" class="btn btn-sm nav-btn border-0 mb-1 d-flex align-items-center gap-2">
        <i class="fas fa-user mx-2"></i> <span class="nav-btn-text">Profil</span>
      </a>
      <hr class="border-muted my-3">
      <div class="d-flex align-items-center gap-2 px-2 py-2 rounded-3 mb-2" style="background:#F8F9FA">
        <img src="machine.jfif" alt="" class="avatar-sm flex-shrink-0">
        <div>
          <div class="fw-semibold" style="font-size:.8rem;color:#0D1B2A"><?= htmlspecialchars($user['nom'] . ' ' . $user['prenom']) ?></div>
          <div style="font-size:.68rem;color:#6C757D"><?= strtoupper($user['role']) ?></div>
        </div>
      </div>
      <a href="?action=logout" class="btn btn-sm btn-outline-danger w-100"><i class="fas fa-sign-out-alt me-1 mx-1"></i> Déconnecter</a>
    </div>
    <div class="col-md-10 p-0">
      <div class="row g-0 py-3 px-4 mx-3 bg-white border-bottom align-items-center sticky-top" style="z-index:100">
        <div class="col-md-6">
          <div class="step-indicator"><i class="fas fa-credit-card me-2"></i>Paiement</div>
          <span class="fw-bold" style="color:#0D1B2A;font-size:1rem">Sélectionnez votre méthode de paiement</span>
        </div>
        <div class="col-md-6 d-flex align-items-center justify-content-end gap-3">
          <span class="text-muted small"><i class="fas fa-calendar-alt me-1"></i> <span id="today"></span></span>
          <img src="machine.jfif" alt="" class="avatar-sm border border-2" style="border-color:#00B4D8">
        </div>
      </div>
      <div class="p-4">
        <form id="payment-form">
          <div class="row g-3 mb-4">
            <div class="col-md-4">
              <div class="payment-method" data-method="mobile_money">
                <div class="text-center mb-2">
                  <i class="fas fa-mobile-alt" style="font-size: 32px; color: #00B4D8;"></i>
                </div>
                <h5 class="text-center mb-2">Mobile Money</h5>
                <p class="text-center text-muted small">Orange Money<br>MTN Mobile Money<br>Camtel Mobile</p>
                <input type="radio" name="methode" value="mobile_money" style="display: none;" <?= $methode_paiement === 'mobile_money' ? 'checked' : '' ?>>
              </div>
            </div>
            <div class="col-md-4">
              <div class="payment-method" data-method="carte_bancaire">
                <div class="text-center mb-2">
                  <i class="fas fa-credit-card" style="font-size: 32px; color: #00B4D8;"></i>
                </div>
                <h5 class="text-center mb-2">Carte Bancaire</h5>
                <p class="text-center text-muted small">Visa<br>Mastercard<br>Secure Payment</p>
                <input type="radio" name="methode" value="carte_bancaire" style="display: none;" <?= $methode_paiement === 'carte_bancaire' ? 'checked' : '' ?>>
              </div>
            </div>
            <div class="col-md-4">
              <div class="payment-method" data-method="especes">
                <div class="text-center mb-2">
                  <i class="fas fa-money-bill-wave" style="font-size: 32px; color: #00B4D8;"></i>
                </div>
                <h5 class="text-center mb-2">Paiement en Espèces</h5>
                <p class="text-center text-muted small">À la livraison<br>ou au retrait</p>
                <input type="radio" name="methode" value="especes" style="display: none;" <?= $methode_paiement === 'especes' ? 'checked' : '' ?>>
              </div>
            </div>
          </div>
          <div class="row mb-4">
            <div class="col-md-12">
              <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
                <h5 class="mb-3">Choisissez votre option de paiement</h5>
                <?php if ($mode_livraison === 'livraison'): ?>
                  <div class="form-check mb-2">
                    <input class="form-check-input" type="radio" name="payment_choice" id="delivery_only" value="delivery_only" <?= $payment_choice === 'delivery_only' ? 'checked' : '' ?> >
                    <label class="form-check-label" for="delivery_only">Payer seulement les frais de livraison maintenant (1000 FCFA)</label>
                  </div>
                  <div class="form-check mb-2">
                    <input class="form-check-input" type="radio" name="payment_choice" id="total_now" value="total_now" <?= $payment_choice === 'total_now' ? 'checked' : '' ?> >
                    <label class="form-check-label" for="total_now">Payer le montant total maintenant</label>
                  </div>
                <?php else: ?>
                  <div class="form-check mb-2">
                    <input class="form-check-input" type="radio" name="payment_choice" id="total_before" value="total_before" <?= $payment_choice === 'total_before' ? 'checked' : '' ?> >
                    <label class="form-check-label" for="total_before">Payer la totalité avant service</label>
                  </div>
                  <div class="form-check mb-2">
                    <input class="form-check-input" type="radio" name="payment_choice" id="advance" value="advance" <?= $payment_choice === 'advance' ? 'checked' : '' ?> >
                    <label class="form-check-label" for="advance">Payer une avance (50%) maintenant</label>
                  </div>
                  <div class="form-check mb-2">
                    <input class="form-check-input" type="radio" name="payment_choice" id="total_after" value="total_after" <?= $payment_choice === 'total_after' ? 'checked' : '' ?> >
                    <label class="form-check-label" for="total_after">Payer après le service</label>
                  </div>
                <?php endif; ?>
              </div>
            </div>
          </div>
          <div class="row mb-4">
            <div class="col-md-8">
              <div class="card border-0 shadow-sm rounded-4 p-4">
                <h5 class="mb-3">Résumé de paiement</h5>
                <div class="row mb-3">
                  <div class="col">Sous-total</div>
                  <div class="col-auto"><strong><?php echo number_format($subtotal, 0, ',', ' '); ?> FCFA</strong></div>
                </div>
                <div class="row mb-3">
                  <div class="col">Frais de service<?= $frais_service > 0 ? ' (express)' : '' ?></div>
                  <div class="col-auto"><strong><?php echo number_format($frais_service, 0, ',', ' '); ?> FCFA</strong></div>
                </div>
                <div class="row mb-3">
                  <div class="col">Frais de livraison</div>
                  <div class="col-auto"><strong><?php echo number_format($frais_livraison, 0, ',', ' '); ?> FCFA</strong></div>
                </div>
                <hr>
                <div class="row mb-3">
                  <div class="col">Montant à payer maintenant</div>
                  <div class="col-auto"><strong id="montant-actuel"><?php echo number_format($payment_amount, 0, ',', ' '); ?> FCFA</strong></div>
                </div>
                <div class="row mb-3">
                  <div class="col">Montant restant</div>
                  <div class="col-auto"><strong id="montant-restant"><?php echo number_format($payment_restant, 0, ',', ' '); ?> FCFA</strong></div>
                </div>
                <div class="row mb-3">
                  <div class="col">Frais de transaction</div>
                  <div class="col-auto"><strong id="frais-transaction">0 FCFA</strong></div>
                </div>
                <hr>
                <div class="row">
                  <div class="col"><strong>Montant total général</strong></div>
                  <div class="col-auto"><strong id="montant-total"><?php echo number_format($grand_total, 0, ',', ' '); ?> FCFA</strong></div>
                </div>
              </div>
            </div>
            <div class="col-md-4">
              <div class="alert alert-info" style="background: linear-gradient(135deg, #00B4D8 0%, #0099B3 100%); color: white; border: none;">
                <strong>Important:</strong><br> Vérifiez que tous les détails sont corrects avant de confirmer.
              </div>
            </div>
          </div>
          <div class="form-check mb-3">
            <input type="checkbox" class="form-check-input" id="agree-terms">
            <label class="form-check-label" for="agree-terms">J'accepte les conditions générales et la politique de confidentialité</label>
          </div>
          <div class="row">
            <div class="col-md-8">
              <a href="index.php?action=choix-livraison" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Retour</a>
            </div>
            <div class="col-md-4 text-end">
              <button type="button" class="btn btn-success btn-lg" id="btn-confirm"><i class="fas fa-check"></i> Confirmer et payer</button>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
<script>
  const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
  document.getElementById('today').textContent = new Date().toLocaleDateString('fr-FR', options);
  const transactionFee = Math.round(<?= $grand_total ?> * 0.02);
  document.getElementById('frais-transaction').textContent = transactionFee.toLocaleString('fr-FR') + ' FCFA';
  document.getElementById('montant-total').textContent = (<?= $grand_total ?> + transactionFee).toLocaleString('fr-FR') + ' FCFA';
  document.querySelectorAll('.payment-method').forEach(method => {
    method.addEventListener('click', function() {
      document.querySelectorAll('.payment-method').forEach(m => m.classList.remove('active'));
      this.classList.add('active');
      const radio = this.querySelector('input[type="radio"]');
      if (radio) radio.checked = true;
    });
  });
  document.getElementById('btn-confirm').addEventListener('click', function() {
    const selectedMethod = document.querySelector('input[name="methode"]:checked');
    const selectedChoice = document.querySelector('input[name="payment_choice"]:checked');
    const agreeTerms = document.getElementById('agree-terms');
    if (!selectedMethod || !selectedChoice) {
      alert('Veuillez sélectionner une méthode de paiement et une option.');
      return;
    }
    if (!agreeTerms.checked) {
      alert('Veuillez accepter les conditions générales.');
      return;
    }
    fetch('index.php?action=commande-confirmer', {
      method: 'POST',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
      body: `methode=${encodeURIComponent(selectedMethod.value)}&payment_choice=${encodeURIComponent(selectedChoice.value)}`
    })
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        window.location.href = 'index.php?action=commande-confirmation';
      } else {
        alert(data.message || 'Une erreur est survenue lors du paiement.');
      }
    })
    .catch(() => alert('Impossible de finaliser le paiement.'));
  });
</script>
</body>
</html>
