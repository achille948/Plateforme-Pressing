<?php require_once __DIR__ . '/../layouts/admin_header.php'; ?>

<style>
  .facture-card { border-radius: 20px; border: none; box-shadow: 0 8px 32px rgba(13,27,42,.08); transition: all .2s ease; }
  .facture-card:hover { transform: translateY(-4px); box-shadow: 0 16px 40px rgba(13,27,42,.14); }
  .stat-icon { width: 52px; height: 52px; border-radius: 16px; display: flex; align-items: center; justify-content: center; font-size: 1.3rem; }
  .stat-value { font-size: 2.1rem; font-weight: 800; line-height: 1; color: #0D1B2A; }
  .table-facture th { font-size: .68rem; letter-spacing: 1px; text-transform: uppercase; color: #8FA3B1; font-weight: 700; padding: 14px 18px; border: none; background: #F8FAFC; }
  .table-facture td { padding: 14px 18px; vertical-align: middle; border-bottom: 1px solid #F0F4F8; }
  .badge-statut { padding: 5px 14px; border-radius: 30px; font-size: .72rem; font-weight: 700; letter-spacing: .5px; }
  .badge-payee { background: rgba(45,198,83,.12); color: #1a8c3b; border: 1px solid rgba(45,198,83,.25); }
  .badge-attente { background: rgba(244,162,97,.15); color: #a04500; border: 1px solid rgba(244,162,97,.3); }
  .badge-annulee { background: rgba(230,57,70,.12); color: #c0202d; border: 1px solid rgba(230,57,70,.2); }
  .btn-pdf { background: linear-gradient(135deg, #e63946, #c1121f); color: #fff; border: none; border-radius: 10px; padding: 7px 14px; font-size: .78rem; font-weight: 600; transition: all .2s; }
  .btn-pdf:hover { transform: translateY(-1px); box-shadow: 0 6px 18px rgba(230,57,70,.3); color: #fff; }
  .btn-detail { background: linear-gradient(135deg, #1E3A5F, #00B4D8); color: #fff; border: none; border-radius: 10px; padding: 7px 14px; font-size: .78rem; font-weight: 600; transition: all .2s; }
  .btn-detail:hover { transform: translateY(-1px); box-shadow: 0 6px 18px rgba(0,180,216,.3); color: #fff; }
  .btn-generer { background: linear-gradient(135deg, #2DC653, #1a7d3b); color: #fff; border: none; border-radius: 10px; padding: 7px 14px; font-size: .78rem; font-weight: 600; transition: all .2s; }
  .btn-generer:hover { transform: translateY(-1px); box-shadow: 0 6px 18px rgba(45,198,83,.3); color: #fff; }
  .search-bar { background: #F8FAFC; border: 1.5px solid #E4EAF0; border-radius: 12px; padding: 10px 16px; color: #0D1B2A; }
  .search-bar:focus { border-color: #00B4D8; box-shadow: 0 0 0 3px rgba(0,180,216,.12); outline: none; }
  .filter-select { background: #F8FAFC; border: 1.5px solid #E4EAF0; border-radius: 12px; padding: 10px 14px; color: #0D1B2A; font-size: .85rem; }
  .header-gradient { background: linear-gradient(135deg, #07111F 0%, #1E3A5F 100%); border-radius: 20px; padding: 28px 32px; color: #fff; margin-bottom: 28px; }
  .numero-facture { font-family: monospace; font-weight: 700; color: #1E3A5F; background: rgba(0,180,216,.08); padding: 4px 10px; border-radius: 8px; font-size: .85rem; }
  .modal-facture-overlay { display: none; position: fixed; inset: 0; background: rgba(13,27,42,.6); backdrop-filter: blur(4px); z-index: 9999; align-items: center; justify-content: center; }
  .modal-facture-overlay.show { display: flex; }
  .modal-facture-box { background: #fff; border-radius: 24px; width: 90%; max-width: 700px; max-height: 90vh; overflow-y: auto; box-shadow: 0 40px 80px rgba(13,27,42,.3); animation: slideUp .25s ease; }
  @keyframes slideUp { from { transform: translateY(30px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
  .invoice-header { background: linear-gradient(135deg, #0D1B2A 0%, #1E3A5F 100%); color: #fff; padding: 32px; border-radius: 20px 20px 0 0; }
  .invoice-logo { font-size: 2rem; font-weight: 900; letter-spacing: -1px; }
  .invoice-logo span { color: #00B4D8; }
  .invoice-table th { background: #F8FAFC; font-size: .72rem; letter-spacing: 1px; text-transform: uppercase; color: #8FA3B1; }
  .invoice-table td { border-color: #F0F4F8; }
  .invoice-total-row { background: linear-gradient(135deg, rgba(0,180,216,.06), rgba(30,58,95,.06)); border-radius: 12px; }
  .watermark-paid { position: absolute; top: 50%; left: 50%; transform: translate(-50%,-50%) rotate(-30deg); font-size: 5rem; font-weight: 900; color: rgba(45,198,83,.06); text-transform: uppercase; pointer-events: none; white-space: nowrap; }
  .print-zone { position: relative; }
  @media print {
    .no-print { display: none !important; }
    .modal-facture-box { box-shadow: none; border-radius: 0; max-height: none; }
    body * { visibility: hidden; }
    .print-zone, .print-zone * { visibility: visible; }
    .print-zone { position: fixed; left: 0; top: 0; width: 100%; }
  }
</style>

<!-- En-tête gradient -->
<div class="header-gradient d-flex justify-content-between align-items-center mb-0">
  <div>
    <h4 class="fw-bold mb-1" style="font-size:1.5rem"><i class="fas fa-file-invoice me-2" style="color:#00B4D8"></i>Module Factures</h4>
    <p class="mb-0 opacity-75 small">Gérez, consultez et téléchargez toutes les factures de pressing</p>
  </div>
  <div class="d-flex gap-2">
    <button onclick="ouvrirModalGenerer()" class="btn btn-sm fw-bold" style="background:rgba(45,198,83,.85);color:#fff;border-radius:12px;border:none;padding:9px 18px">
      <i class="fas fa-plus-circle me-1"></i> Générer facture
    </button>
    <button onclick="window.print()" class="btn btn-sm" style="background:rgba(255,255,255,.15);color:#fff;border-radius:12px;border:1px solid rgba(255,255,255,.2)">
      <i class="fas fa-print me-1"></i> Imprimer
    </button>
  </div>
</div>

<?php
  $flash = $_SESSION['flash']['message'] ?? null;
  if ($flash) { unset($_SESSION['flash']['message']); }
?>
<?php if ($flash): ?>
  <div class="alert alert-<?= $flash['type'] === 'success' ? 'success' : ($flash['type'] === 'warning' ? 'warning' : 'danger') ?> alert-dismissible fade show mt-3" role="alert" style="border-radius:14px;border:none">
    <i class="fas fa-<?= $flash['type'] === 'success' ? 'check-circle' : 'exclamation-triangle' ?> me-2"></i>
    <?= htmlspecialchars($flash['message']) ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>
<?php endif; ?>

<!-- Statistiques -->
<div class="row g-3 mb-4 mt-3">
  <?php
    $totalFactures = count($factures);
    $totalCA = array_sum(array_map(function($f) { return (float)(isset($f['Montantfinal']) ? $f['Montantfinal'] : 0); }, $factures));
    $facturesPayees = array_filter($factures, function($f) { return (isset($f['statut']) ? $f['statut'] : 'Payée') === 'Payée'; });
    $facturesAttente = array_filter($factures, function($f) { return (isset($f['statut']) ? $f['statut'] : '') === 'En attente'; });
  ?>
  <div class="col-6 col-xl-3">
    <div class="facture-card card p-4">
      <div class="d-flex justify-content-between align-items-start mb-3">
        <div>
          <div class="text-muted fw-semibold mb-1" style="font-size:.72rem;text-transform:uppercase;letter-spacing:.8px">Total factures</div>
          <div class="stat-value"><?= $totalFactures ?></div>
        </div>
        <div class="stat-icon" style="background:rgba(0,180,216,.12)"><i class="fas fa-file-invoice" style="color:#00B4D8"></i></div>
      </div>
      <div class="text-muted small">Factures générées</div>
      <div class="mt-2" style="height:3px;background:linear-gradient(90deg,#00B4D8,#1E3A5F);border-radius:3px"></div>
    </div>
  </div>
  <div class="col-6 col-xl-3">
    <div class="facture-card card p-4">
      <div class="d-flex justify-content-between align-items-start mb-3">
        <div>
          <div class="text-muted fw-semibold mb-1" style="font-size:.72rem;text-transform:uppercase;letter-spacing:.8px">CA Total</div>
          <div class="stat-value" style="font-size:1.6rem"><?= number_format($totalCA, 0, ',', ' ') ?> F</div>
        </div>
        <div class="stat-icon" style="background:rgba(45,198,83,.12)"><i class="fas fa-money-bill-wave text-success"></i></div>
      </div>
      <div class="text-success small fw-semibold">Chiffre d'affaires total</div>
      <div class="mt-2" style="height:3px;background:linear-gradient(90deg,#2DC653,#1a7d3b);border-radius:3px"></div>
    </div>
  </div>
  <div class="col-6 col-xl-3">
    <div class="facture-card card p-4">
      <div class="d-flex justify-content-between align-items-start mb-3">
        <div>
          <div class="text-muted fw-semibold mb-1" style="font-size:.72rem;text-transform:uppercase;letter-spacing:.8px">Payées</div>
          <div class="stat-value"><?= count($facturesPayees) ?></div>
        </div>
        <div class="stat-icon" style="background:rgba(45,198,83,.12)"><i class="fas fa-check-circle text-success"></i></div>
      </div>
      <div class="text-success small">Factures réglées</div>
      <div class="mt-2" style="height:3px;background:linear-gradient(90deg,#2DC653,#00B4D8);border-radius:3px"></div>
    </div>
  </div>
  <div class="col-6 col-xl-3">
    <div class="facture-card card p-4">
      <div class="d-flex justify-content-between align-items-start mb-3">
        <div>
          <div class="text-muted fw-semibold mb-1" style="font-size:.72rem;text-transform:uppercase;letter-spacing:.8px">En attente</div>
          <div class="stat-value" style="color:#F4A261"><?= count($facturesAttente) ?></div>
        </div>
        <div class="stat-icon" style="background:rgba(244,162,97,.12)"><i class="fas fa-clock" style="color:#F4A261"></i></div>
      </div>
      <div class="text-warning small fw-semibold">À encaisser</div>
      <div class="mt-2" style="height:3px;background:linear-gradient(90deg,#F4A261,#e63946);border-radius:3px"></div>
    </div>
  </div>
</div>

<!-- Tableau des factures -->
<div class="facture-card card">
  <div class="card-header bg-white border-0 px-4 py-3 rounded-top d-flex flex-wrap gap-3 justify-content-between align-items-center">
    <span class="fw-bold" style="color:#0D1B2A;font-size:1rem"><i class="fas fa-list-alt me-2" style="color:#00B4D8"></i>Toutes les factures</span>
    <div class="d-flex gap-2 flex-wrap">
      <input type="search" id="searchFacture" class="search-bar" placeholder="Rechercher une facture…" style="min-width:220px">
      <select id="filterStatut" class="filter-select">
        <option value="">Tous les statuts</option>
        <option value="Payée">Payée</option>
        <option value="En attente">En attente</option>
        <option value="Annulée">Annulée</option>
      </select>
    </div>
  </div>
  <div class="table-responsive">
    <table class="table table-facture mb-0" id="tableFactures">
      <thead>
        <tr>
          <th>N° Facture</th>
          <th>Client</th>
          <th>Services</th>
          <th>Montant</th>
          <th>Statut</th>
          <th>Date</th>
          <th class="text-end pe-4">Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($factures)): ?>
          <tr><td colspan="7" class="text-center text-muted py-5">
            <i class="fas fa-file-invoice fa-3x mb-3 d-block opacity-25"></i>
            <em>Aucune facture générée pour le moment</em>
            <div class="mt-2 small">Les factures apparaissent automatiquement lorsque des commandes sont traitées.</div>
          </td></tr>
        <?php else: ?>
          <?php foreach ($factures as $facture): ?>
            <?php
              $id = (int) ($facture['id'] ?? 0);
              $numero = '#FAC-' . str_pad($id, 5, '0', STR_PAD_LEFT);
              $client_raw = trim(($facture['nom'] ?? '') . ' ' . ($facture['prenom'] ?? '')) ?: '(Client inconnu)';
              $client = htmlspecialchars($client_raw);
              $montant = (float) ($facture['Montantfinal'] ?? 0);
              $statut = $facture['statut'] ?? 'Payée';
              $date = !empty($facture['dateFacture']) ? date('d/m/Y', strtotime($facture['dateFacture'])) : date('d/m/Y');
              $cmdId = (int) ($facture['commande_id'] ?? $facture['id_commande'] ?? 0);
              $badgeClass = $statut === 'Payée' ? 'badge-payee' : ($statut === 'En attente' ? 'badge-attente' : 'badge-annulee');
              $services_raw = $facture['services'] ?? 'Pressing';
              $services = htmlspecialchars($services_raw);
            ?>
            <tr class="facture-row" data-statut="<?= htmlspecialchars($statut) ?>" data-search="<?= strtolower($client . ' ' . $numero) ?>">
              <td><span class="numero-facture"><?= $numero ?></span></td>
              <td>
                <div class="fw-semibold" style="font-size:.9rem"><?= $client ?></div>
                <div class="text-muted small">Cmd #<?= str_pad($cmdId, 4, '0', STR_PAD_LEFT) ?></div>
              </td>
              <td><span class="text-muted small"><?= $services ?></span></td>
              <td>
                <div class="fw-bold" style="color:#0D1B2A;font-size:1rem"><?= number_format($montant, 0, ',', ' ') ?> <small class="fw-normal text-muted">FCFA</small></div>
              </td>
              <td><span class="badge-statut <?= $badgeClass ?>"><?= htmlspecialchars($statut) ?></span></td>
              <td class="text-muted small"><?= $date ?></td>
              <td class="text-end pe-4">
                <div class="d-flex gap-2 justify-content-end">
                  <button class="btn-detail btn btn-sm"
                    onclick="voirFacture(<?= $id ?>, <?= htmlspecialchars(json_encode($numero), ENT_QUOTES, 'UTF-8') ?>, <?= htmlspecialchars(json_encode($client_raw), ENT_QUOTES, 'UTF-8') ?>, <?= $montant ?>, <?= htmlspecialchars(json_encode($date), ENT_QUOTES, 'UTF-8') ?>, <?= htmlspecialchars(json_encode($services_raw), ENT_QUOTES, 'UTF-8') ?>, <?= htmlspecialchars(json_encode($statut), ENT_QUOTES, 'UTF-8') ?>, <?= $cmdId ?>)">
                    <i class="fas fa-eye me-1"></i> Détail
                  </button>
                  <button class="btn-pdf btn btn-sm"
                    onclick="telechargerPDF(<?= $id ?>, <?= htmlspecialchars(json_encode($numero), ENT_QUOTES, 'UTF-8') ?>, <?= htmlspecialchars(json_encode($client_raw), ENT_QUOTES, 'UTF-8') ?>, <?= $montant ?>, <?= htmlspecialchars(json_encode($date), ENT_QUOTES, 'UTF-8') ?>, <?= htmlspecialchars(json_encode($services_raw), ENT_QUOTES, 'UTF-8') ?>, <?= $cmdId ?>, <?= htmlspecialchars(json_encode($statut), ENT_QUOTES, 'UTF-8') ?>)">
                    <i class="fas fa-file-pdf me-1"></i> PDF
                  </button>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Modal détail facture -->
<div class="modal-facture-overlay" id="modalFacture">
  <div class="modal-facture-box">
    <div class="print-zone" id="printZone">
      <!-- Invoice Header -->
      <div class="invoice-header">
        <div class="d-flex justify-content-between align-items-start">
          <div>
            <div class="invoice-logo">Divine<span>Press</span></div>
            <div class="opacity-75 small mt-1">Service Pressing Professionnel</div>
            <div class="opacity-60 small mt-1">Yaoundé, Cameroun | Tel: +237 6XX XXX XXX</div>
          </div>
          <div class="text-end">
            <div style="background:rgba(0,180,216,.2);border:2px solid rgba(0,180,216,.4);border-radius:14px;padding:12px 20px">
              <div class="fw-bold small opacity-75">FACTURE</div>
              <div class="fw-bold" style="font-size:1.4rem;letter-spacing:-1px" id="inv-numero"></div>
            </div>
          </div>
        </div>
      </div>

      <!-- Invoice Body -->
      <div class="p-4">
        <div class="row mb-4 g-3">
          <div class="col-md-6">
            <div style="background:#F8FAFC;border-radius:14px;padding:18px;border:1px solid #E4EAF0">
              <div class="fw-bold small text-muted text-uppercase mb-2" style="letter-spacing:1px">Facturé à</div>
              <div class="fw-bold" id="inv-client" style="font-size:1.1rem;color:#0D1B2A"></div>
              <div class="text-muted small mt-1">Client Pressing</div>
            </div>
          </div>
          <div class="col-md-6">
            <div style="background:#F8FAFC;border-radius:14px;padding:18px;border:1px solid #E4EAF0">
              <div class="fw-bold small text-muted text-uppercase mb-2" style="letter-spacing:1px">Informations</div>
              <div class="d-flex justify-content-between small mb-1">
                <span class="text-muted">N° Commande</span>
                <span class="fw-semibold" id="inv-commande"></span>
              </div>
              <div class="d-flex justify-content-between small mb-1">
                <span class="text-muted">Date émission</span>
                <span class="fw-semibold" id="inv-date"></span>
              </div>
              <div class="d-flex justify-content-between small">
                <span class="text-muted">Statut</span>
                <span class="fw-bold" id="inv-statut-badge"></span>
              </div>
            </div>
          </div>
        </div>

        <!-- Services table -->
        <div class="mb-4">
          <table class="table invoice-table rounded-3 overflow-hidden" style="border: 1px solid #E4EAF0; border-radius:12px">
            <thead>
              <tr>
                <th style="border-radius:12px 0 0 0">Description</th>
                <th class="text-center">Qté</th>
                <th class="text-end" style="border-radius:0 12px 0 0">Montant</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td>
                  <div class="fw-semibold" id="inv-service"></div>
                  <div class="text-muted small">Service de pressing professionnel</div>
                </td>
                <td class="text-center">1</td>
                <td class="text-end fw-semibold" id="inv-montant-ligne"></td>
              </tr>
            </tbody>
          </table>
        </div>

        <!-- Totaux -->
        <div class="row justify-content-end mb-4">
          <div class="col-md-5">
            <div style="border:1px solid #E4EAF0;border-radius:14px;overflow:hidden">
              <div class="d-flex justify-content-between px-4 py-2 border-bottom">
                <span class="text-muted small">Sous-total</span>
                <span class="fw-semibold small" id="inv-subtotal"></span>
              </div>
              <div class="d-flex justify-content-between px-4 py-2 border-bottom">
                <span class="text-muted small">Remise</span>
                <span class="fw-semibold small text-success">— 0 FCFA</span>
              </div>
              <div class="d-flex justify-content-between px-4 py-3 invoice-total-row">
                <span class="fw-bold">TOTAL DÛ</span>
                <span class="fw-bold" style="font-size:1.2rem;color:#1E3A5F" id="inv-total"></span>
              </div>
            </div>
          </div>
        </div>

        <!-- Note de bas de facture -->
        <div style="background: linear-gradient(135deg, rgba(0,180,216,.06), rgba(30,58,95,.06)); border-radius:14px; padding:16px; border:1px solid rgba(0,180,216,.15)">
          <div class="fw-semibold small mb-1" style="color:#1E3A5F"><i class="fas fa-info-circle me-1"></i>Conditions de paiement</div>
          <div class="text-muted small">Paiement à réception de la facture. Merci de votre confiance et à bientôt chez Divine Press !</div>
        </div>
      </div>
    </div>

    <!-- Footer du modal (pas imprimé) -->
    <div class="d-flex gap-2 p-4 border-top no-print justify-content-end">
      <button onclick="imprimerFacture()" class="btn btn-sm" style="background:#F8FAFC;border:1.5px solid #E4EAF0;border-radius:10px;color:#0D1B2A;padding:8px 18px">
        <i class="fas fa-print me-1"></i> Imprimer
      </button>
      <button onclick="telechargerPDFModal()" class="btn-pdf btn btn-sm">
        <i class="fas fa-download me-1"></i> Télécharger PDF
      </button>
      <button onclick="fermerModal()" class="btn btn-sm" style="background:rgba(230,57,70,.08);border:1px solid rgba(230,57,70,.2);border-radius:10px;color:#e63946;padding:8px 18px">
        <i class="fas fa-times me-1"></i> Fermer
      </button>
    </div>
  </div>
</div>

<!-- ===== MODAL GÉNÉRER FACTURE (Admin) ===== -->
<style>
  .modal-generer-overlay { display: none; position: fixed; inset: 0; background: rgba(13,27,42,.55); backdrop-filter: blur(4px); z-index: 9998; align-items: center; justify-content: center; }
  .modal-generer-overlay.show { display: flex; }
  .modal-generer-box { background: #fff; border-radius: 20px; width: 90%; max-width: 520px; box-shadow: 0 30px 60px rgba(13,27,42,.22); animation: slideUp .22s ease; }
</style>
<div class="modal-generer-overlay" id="modalGenerer">
  <div class="modal-generer-box">
    <div style="background:linear-gradient(135deg,#0D1B2A,#1E3A5F);padding:24px 28px;border-radius:20px 20px 0 0">
      <div class="d-flex justify-content-between align-items-center">
        <div>
          <div class="fw-bold text-white" style="font-size:1.1rem"><i class="fas fa-plus-circle me-2"></i>Générer une facture</div>
          <div class="opacity-75 small text-white">Sélectionnez une commande pour créer sa facture</div>
        </div>
        <button onclick="fermerModalGenerer()" style="background:rgba(255,255,255,.15);border:none;color:#fff;border-radius:50%;width:32px;height:32px;font-size:1rem;cursor:pointer">✕</button>
      </div>
    </div>
    <form method="POST" action="index.php?action=admin-generer-facture" class="p-5">
      <div class="mb-4">
        <label class="form-label fw-bold">N° de la commande (ID)</label>
        <input type="number" name="commande_id" class="form-control" required min="1"
               placeholder="Ex: 5" style="border-radius:12px;padding:12px 16px">
        <div class="form-text text-muted mt-1"><i class="fas fa-info-circle me-1"></i>Entrez l'identifiant numérique de la commande à facturer.</div>
      </div>
      <div class="mb-4">
        <label class="form-label fw-bold">Date de la facture</label>
        <input type="date" name="date_facture" class="form-control" required
               value="<?= date('Y-m-d') ?>" style="border-radius:12px;padding:12px 16px">
      </div>
      <div class="d-flex gap-2 justify-content-end pt-2">
        <button type="button" onclick="fermerModalGenerer()" class="btn" style="background:#F8FAFC;border:1.5px solid #E4EAF0;border-radius:12px;color:#0D1B2A;padding:10px 22px;font-weight:600">
          Annuler
        </button>
        <button type="submit" class="btn fw-bold" style="background:linear-gradient(135deg,#2DC653,#1a7d3b);color:#fff;border:none;border-radius:12px;padding:10px 22px">
          <i class="fas fa-check me-2"></i>Générer la facture
        </button>
      </div>
    </form>
  </div>
</div>

<!-- html2pdf via CDN - loaded BEFORE footer to stay inside <body> -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>

<script>
let currentFacture = {};

// Recherche en temps réel
document.getElementById('searchFacture').addEventListener('input', function() {
  filtrerTable();
});
document.getElementById('filterStatut').addEventListener('change', function() {
  filtrerTable();
});

function filtrerTable() {
  const search = document.getElementById('searchFacture').value.toLowerCase();
  const statut = document.getElementById('filterStatut').value.toLowerCase();
  document.querySelectorAll('.facture-row').forEach(row => {
    const rowSearch = row.dataset.search || '';
    const rowStatut = (row.dataset.statut || '').toLowerCase();
    const matchSearch = !search || rowSearch.includes(search);
    const matchStatut = !statut || rowStatut === statut;
    row.style.display = (matchSearch && matchStatut) ? '' : 'none';
  });
}

function voirFacture(id, numero, client, montant, date, services, statut, cmdId) {
  currentFacture = { id, numero, client, montant, date, services, statut, cmdId };
  
  document.getElementById('inv-numero').textContent = numero;
  document.getElementById('inv-client').textContent = client;
  document.getElementById('inv-commande').textContent = '#CMD-' + String(cmdId).padStart(4, '0');
  document.getElementById('inv-date').textContent = date;
  document.getElementById('inv-service').textContent = services || 'Pressing';
  
  const montantFmt = new Intl.NumberFormat('fr-FR').format(montant) + ' FCFA';
  document.getElementById('inv-montant-ligne').textContent = montantFmt;
  document.getElementById('inv-subtotal').textContent = montantFmt;
  document.getElementById('inv-total').textContent = montantFmt;
  
  const statutEl = document.getElementById('inv-statut-badge');
  const cls = statut === 'Payée' ? 'badge-payee' : (statut === 'En attente' ? 'badge-attente' : 'badge-annulee');
  statutEl.innerHTML = `<span class="badge-statut ${cls}">${statut}</span>`;
  
  document.getElementById('modalFacture').classList.add('show');
}

function fermerModal() {
  document.getElementById('modalFacture').classList.remove('show');
}

document.getElementById('modalFacture').addEventListener('click', function(e) {
  if (e.target === this) fermerModal();
});

function imprimerFacture() {
  window.print();
}

function telechargerPDFModal() {
  const f = currentFacture;
  telechargerPDF(f.id, f.numero, f.client, f.montant, f.date, f.services, f.cmdId);
}

function telechargerPDF(id, numero, client, montant, date, services, cmdId, statut = 'Payée') {
  if (typeof html2pdf === 'undefined') {
    alert('Erreur : la bibliothèque PDF n\'est pas encore chargée. Veuillez vérifier votre connexion ou réessayer.');
    return;
  }

  // Pré-remplir la zone d'impression du modal
  document.getElementById('inv-numero').textContent = numero;
  document.getElementById('inv-client').textContent = client;
  document.getElementById('inv-commande').textContent = '#CMD-' + String(cmdId).padStart(4, '0');
  document.getElementById('inv-date').textContent = date;
  document.getElementById('inv-service').textContent = services || 'Pressing';
  
  const montantFmt = new Intl.NumberFormat('fr-FR').format(montant) + ' FCFA';
  document.getElementById('inv-montant-ligne').textContent = montantFmt;
  document.getElementById('inv-subtotal').textContent = montantFmt;
  document.getElementById('inv-total').textContent = montantFmt;
  
  const statutEl = document.getElementById('inv-statut-badge');
  const cls = statut === 'Payée' ? 'badge-payee' : (statut === 'En attente' ? 'badge-attente' : 'badge-annulee');
  statutEl.innerHTML = `<span class="badge-statut ${cls}">${statut}</span>`;

  try {
    // Cloner la zone pour l'impression
    const printZone = document.getElementById('printZone');
    const clone = printZone.cloneNode(true);
    clone.style.display = 'block';
    clone.style.position = 'absolute';
    clone.style.top = '-9999px';
    clone.style.left = '-9999px';
    clone.style.width = '210mm'; // Largeur A4
    clone.style.backgroundColor = '#ffffff';
    clone.style.padding = '20px';
    document.body.appendChild(clone);

    const opt = {
      margin:       10,
      filename:     'Facture_' + numero.replace('#', '') + '.pdf',
      image:        { type: 'jpeg', quality: 0.98 },
      html2canvas:  { scale: 2, useCORS: true, logging: false },
      jsPDF:        { unit: 'mm', format: 'a4', orientation: 'portrait' }
    };
    
    html2pdf().set(opt).from(clone).save().then(() => {
        document.body.removeChild(clone);
    }).catch(err => {
        document.body.removeChild(clone);
        alert('Erreur lors de la génération du PDF : ' + err.message);
    });
  } catch (e) {
    alert("Une erreur inattendue s'est produite : " + e.message);
  }
}

function ouvrirModalGenerer() {
  document.getElementById('modalGenerer').classList.add('show');
}
function fermerModalGenerer() {
  document.getElementById('modalGenerer').classList.remove('show');
}
document.getElementById('modalGenerer').addEventListener('click', function(e) {
  if (e.target === this) fermerModalGenerer();
});
</script>

<?php require_once __DIR__ . '/../layouts/admin_footer.php'; ?>
