<?php require_once __DIR__ . '/../layouts/employe_header.php'; ?>

<style>
  .facture-card { border-radius: 20px; border: none; box-shadow: 0 8px 32px rgba(13,27,42,.08); transition: all .2s ease; }
  .facture-card:hover { transform: translateY(-4px); box-shadow: 0 16px 40px rgba(13,27,42,.14); }
  .stat-icon { width: 52px; height: 52px; border-radius: 16px; display: flex; align-items: center; justify-content: center; font-size: 1.3rem; }
  .stat-value { font-size: 2rem; font-weight: 800; line-height: 1; color: #0D1B2A; }
  .table-facture th { font-size: .68rem; letter-spacing: 1px; text-transform: uppercase; color: #8FA3B1; font-weight: 700; padding: 14px 18px; border: none; background: #F8FAFC; }
  .table-facture td { padding: 14px 18px; vertical-align: middle; border-bottom: 1px solid #F0F4F8; }
  .badge-payee { background: rgba(45,198,83,.12); color: #1a8c3b; border: 1px solid rgba(45,198,83,.25); padding: 5px 14px; border-radius: 30px; font-size: .72rem; font-weight: 700; }
  .badge-attente { background: rgba(244,162,97,.15); color: #a04500; border: 1px solid rgba(244,162,97,.3); padding: 5px 14px; border-radius: 30px; font-size: .72rem; font-weight: 700; }
  .badge-annulee { background: rgba(230,57,70,.12); color: #c0202d; border: 1px solid rgba(230,57,70,.2); padding: 5px 14px; border-radius: 30px; font-size: .72rem; font-weight: 700; }
  .btn-pdf { background: linear-gradient(135deg, #e63946, #c1121f); color: #fff; border: none; border-radius: 10px; padding: 7px 14px; font-size: .78rem; font-weight: 600; transition: all .2s; }
  .btn-pdf:hover { transform: translateY(-1px); box-shadow: 0 6px 18px rgba(230,57,70,.3); color: #fff; }
  .btn-detail { background: linear-gradient(135deg, #1E3A5F, #00B4D8); color: #fff; border: none; border-radius: 10px; padding: 7px 14px; font-size: .78rem; font-weight: 600; transition: all .2s; }
  .btn-detail:hover { transform: translateY(-1px); box-shadow: 0 6px 18px rgba(0,180,216,.3); color: #fff; }
  .btn-generer { background: linear-gradient(135deg, #2DC653, #1a7d3b); color: #fff; border: none; border-radius: 10px; padding: 9px 20px; font-size: .85rem; font-weight: 700; transition: all .2s; cursor: pointer; }
  .btn-generer:hover { transform: translateY(-1px); box-shadow: 0 6px 18px rgba(45,198,83,.35); color: #fff; }
  .search-bar { background: #F8FAFC; border: 1.5px solid #E4EAF0; border-radius: 12px; padding: 10px 16px; color: #0D1B2A; font-size:.85rem; }
  .search-bar:focus { border-color: #00B4D8; box-shadow: 0 0 0 3px rgba(0,180,216,.12); outline: none; }
  .header-gradient { background: linear-gradient(135deg, #1E3A5F 0%, #00B4D8 100%); border-radius: 20px; padding: 28px 32px; color: #fff; margin-bottom: 28px; }
  .numero-facture { font-family: monospace; font-weight: 700; color: #1E3A5F; background: rgba(0,180,216,.08); padding: 4px 10px; border-radius: 8px; font-size: .85rem; }
  /* Modal */
  .modal-facture-overlay { display: none; position: fixed; inset: 0; background: rgba(13,27,42,.6); backdrop-filter: blur(4px); z-index: 9999; align-items: center; justify-content: center; }
  .modal-facture-overlay.show { display: flex; }
  .modal-facture-box { background: #fff; border-radius: 24px; width: 90%; max-width: 720px; max-height: 90vh; overflow-y: auto; box-shadow: 0 40px 80px rgba(13,27,42,.3); animation: slideUp .25s ease; }
  @keyframes slideUp { from { transform: translateY(30px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
  /* Modal Générer */
  .modal-generer-overlay { display: none; position: fixed; inset: 0; background: rgba(13,27,42,.55); backdrop-filter: blur(4px); z-index: 9998; align-items: center; justify-content: center; }
  .modal-generer-overlay.show { display: flex; }
  .modal-generer-box { background: #fff; border-radius: 20px; width: 90%; max-width: 520px; box-shadow: 0 30px 60px rgba(13,27,42,.22); animation: slideUp .22s ease; }
  /* Print */
  .invoice-header-print { background: linear-gradient(135deg, #0D1B2A 0%, #1E3A5F 100%); color: #fff; padding: 32px; border-radius: 20px 20px 0 0; }
  .invoice-logo { font-size: 2rem; font-weight: 900; letter-spacing: -1px; }
  .invoice-logo span { color: #00B4D8; }
  .invoice-table th { background: #F8FAFC; font-size: .72rem; letter-spacing: 1px; text-transform: uppercase; color: #8FA3B1; }
  .invoice-table td { border-color: #F0F4F8; }
  @media print {
    .no-print { display: none !important; }
    body * { visibility: hidden; }
    .print-zone, .print-zone * { visibility: visible; }
    .print-zone { position: fixed; left: 0; top: 0; width: 100%; }
  }
</style>

<!-- En-tête -->
<div class="header-gradient d-flex justify-content-between align-items-center">
  <div>
    <h4 class="fw-bold mb-1" style="font-size:1.4rem"><i class="fas fa-file-invoice me-2 opacity-90"></i>Mes Factures</h4>
    <p class="mb-0 opacity-75 small">Consultez et téléchargez les factures des commandes traitées</p>
  </div>
  <button class="btn-generer btn no-print" onclick="ouvrirModalGenerer()">
    <i class="fas fa-plus-circle me-2"></i>Générer une facture
  </button>
</div>

<!-- Statistiques -->
<div class="row g-3 mb-4 mt-1">
  <?php
    $totalFactures = count($factures);
    $totalCA = array_sum(array_map(function($f) { return (float)(isset($f['Montantfinal']) ? $f['Montantfinal'] : 0); }, $factures));
    $facturesPayees = count(array_filter($factures, function($f) { return (isset($f['statut']) ? $f['statut'] : 'Payée') === 'Payée'; }));
  ?>
  <div class="col-6 col-xl-4">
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
  <div class="col-6 col-xl-4">
    <div class="facture-card card p-4">
      <div class="d-flex justify-content-between align-items-start mb-3">
        <div>
          <div class="text-muted fw-semibold mb-1" style="font-size:.72rem;text-transform:uppercase;letter-spacing:.8px">CA Généré</div>
          <div class="stat-value" style="font-size:1.5rem"><?= number_format($totalCA, 0, ',', ' ') ?> F</div>
        </div>
        <div class="stat-icon" style="background:rgba(45,198,83,.12)"><i class="fas fa-coins text-success"></i></div>
      </div>
      <div class="text-success small fw-semibold">Total facturé</div>
      <div class="mt-2" style="height:3px;background:linear-gradient(90deg,#2DC653,#00B4D8);border-radius:3px"></div>
    </div>
  </div>
  <div class="col-12 col-xl-4">
    <div class="facture-card card p-4">
      <div class="d-flex justify-content-between align-items-start mb-3">
        <div>
          <div class="text-muted fw-semibold mb-1" style="font-size:.72rem;text-transform:uppercase;letter-spacing:.8px">Réglées</div>
          <div class="stat-value" style="color:#2DC653"><?= $facturesPayees ?></div>
        </div>
        <div class="stat-icon" style="background:rgba(45,198,83,.12)"><i class="fas fa-check-double text-success"></i></div>
      </div>
      <div class="text-success small">Factures encaissées</div>
      <div class="mt-2" style="height:3px;background:linear-gradient(90deg,#2DC653,#1a7d3b);border-radius:3px"></div>
    </div>
  </div>
</div>

<!-- Tableau -->
<div class="facture-card card">
  <div class="card-header bg-white border-0 px-4 py-3 d-flex flex-wrap gap-3 justify-content-between align-items-center">
    <span class="fw-bold" style="color:#0D1B2A;font-size:1rem"><i class="fas fa-receipt me-2" style="color:#00B4D8"></i>Liste des factures</span>
    <input type="search" id="searchFacture" class="search-bar" placeholder="Rechercher…" style="min-width:200px">
  </div>
  <div class="table-responsive">
    <table class="table table-facture mb-0" id="tableFactures">
      <thead>
        <tr>
          <th>N° Facture</th>
          <th>Client</th>
          <th>Services</th>
          <th>Montant</th>
          <th>Date</th>
          <th class="text-end pe-4">Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($factures)): ?>
          <tr><td colspan="6" class="text-center text-muted py-5">
            <i class="fas fa-file-invoice fa-3x mb-3 d-block opacity-25"></i>
            <em>Aucune facture disponible</em>
            <div class="mt-2 small">Cliquez sur "Générer une facture" pour en créer une depuis une commande.</div>
          </td></tr>
        <?php else: ?>
          <?php foreach ($factures as $facture): ?>
            <?php
              $id       = (int) ($facture['id'] ?? 0);
              $numero   = '#FAC-' . str_pad($id, 5, '0', STR_PAD_LEFT);
              $client_raw = trim(($facture['nom'] ?? '') . ' ' . ($facture['prenom'] ?? '')) ?: '(Client inconnu)';
              $client   = htmlspecialchars($client_raw);
              $montant  = (float) ($facture['Montantfinal'] ?? 0);
              $date     = !empty($facture['dateFacture']) ? date('d/m/Y', strtotime($facture['dateFacture'])) : date('d/m/Y');
              $cmdId    = (int) ($facture['commande_id'] ?? $facture['id_commande'] ?? 0);
              $services_raw = $facture['services'] ?? 'Pressing';
              $services = htmlspecialchars($services_raw);
            ?>
            <tr class="facture-row" data-search="<?= strtolower($client . ' ' . $numero) ?>">
              <td><span class="numero-facture"><?= $numero ?></span></td>
              <td>
                <div class="fw-semibold" style="font-size:.9rem"><?= $client ?></div>
                <div class="text-muted small">Cmd #<?= str_pad($cmdId, 4, '0', STR_PAD_LEFT) ?></div>
              </td>
              <td><span class="text-muted small"><?= $services ?></span></td>
              <td><div class="fw-bold" style="color:#0D1B2A"><?= number_format($montant, 0, ',', ' ') ?> <small class="fw-normal text-muted">FCFA</small></div></td>
              <td class="text-muted small"><?= $date ?></td>
              <td class="text-end pe-4">
                <div class="d-flex gap-2 justify-content-end">
                  <button class="btn-detail btn btn-sm"
                    onclick="voirFacture(<?= $id ?>, <?= htmlspecialchars(json_encode($numero), ENT_QUOTES, 'UTF-8') ?>, <?= htmlspecialchars(json_encode($client_raw), ENT_QUOTES, 'UTF-8') ?>, <?= $montant ?>, <?= htmlspecialchars(json_encode($date), ENT_QUOTES, 'UTF-8') ?>, <?= htmlspecialchars(json_encode($services_raw), ENT_QUOTES, 'UTF-8') ?>, <?= $cmdId ?>)">
                    <i class="fas fa-eye me-1"></i> Détail
                  </button>
                  <button class="btn-pdf btn btn-sm"
                    onclick="telechargerPDF(<?= $id ?>, <?= htmlspecialchars(json_encode($numero), ENT_QUOTES, 'UTF-8') ?>, <?= htmlspecialchars(json_encode($client_raw), ENT_QUOTES, 'UTF-8') ?>, <?= $montant ?>, <?= htmlspecialchars(json_encode($date), ENT_QUOTES, 'UTF-8') ?>, <?= htmlspecialchars(json_encode($services_raw), ENT_QUOTES, 'UTF-8') ?>, <?= $cmdId ?>)">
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

<!-- ===== MODAL DÉTAIL FACTURE ===== -->
<div class="modal-facture-overlay" id="modalFacture">
  <div class="modal-facture-box">
    <div class="print-zone" id="printZone">
      <div class="invoice-header-print">
        <div class="d-flex justify-content-between align-items-start">
          <div>
            <div class="invoice-logo">Divine<span>Press</span></div>
            <div class="opacity-75 small mt-1">Service Pressing Professionnel</div>
            <div class="opacity-60 small mt-1">Yaoundé, Cameroun | Tel: +237 6XX XXX XXX</div>
          </div>
          <div class="text-end">
            <div style="background:rgba(0,180,216,.2);border:2px solid rgba(0,180,216,.4);border-radius:14px;padding:12px 22px">
              <div class="fw-bold small opacity-75">FACTURE</div>
              <div class="fw-bold" style="font-size:1.4rem;letter-spacing:-1px" id="inv-numero"></div>
            </div>
          </div>
        </div>
      </div>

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
                <span class="text-muted">Date d'émission</span>
                <span class="fw-semibold" id="inv-date"></span>
              </div>
              <div class="d-flex justify-content-between small">
                <span class="text-muted">Émis par</span>
                <span class="fw-bold" style="color:#1E3A5F"><i class="fas fa-user-tie me-1"></i>Employé</span>
              </div>
            </div>
          </div>
        </div>

        <div class="mb-4">
          <table class="table invoice-table" style="border:1px solid #E4EAF0;border-radius:12px;overflow:hidden">
            <thead>
              <tr>
                <th>Description</th>
                <th class="text-center">Qté</th>
                <th class="text-end">Montant</th>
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

        <div class="row justify-content-end mb-4">
          <div class="col-md-5">
            <div style="border:1px solid #E4EAF0;border-radius:14px;overflow:hidden">
              <div class="d-flex justify-content-between px-4 py-2 border-bottom">
                <span class="text-muted small">Sous-total</span>
                <span class="fw-semibold small" id="inv-subtotal"></span>
              </div>
              <div class="d-flex justify-content-between px-4 py-2 border-bottom">
                <span class="text-muted small">Remise</span>
                <span class="text-success fw-semibold small">— 0 FCFA</span>
              </div>
              <div class="d-flex justify-content-between px-4 py-3" style="background:linear-gradient(135deg,rgba(0,180,216,.06),rgba(30,58,95,.06))">
                <span class="fw-bold">TOTAL DÛ</span>
                <span class="fw-bold" style="font-size:1.2rem;color:#1E3A5F" id="inv-total"></span>
              </div>
            </div>
          </div>
        </div>

        <div style="background:linear-gradient(135deg,rgba(0,180,216,.06),rgba(30,58,95,.06));border-radius:14px;padding:16px;border:1px solid rgba(0,180,216,.15)">
          <div class="fw-semibold small mb-1" style="color:#1E3A5F"><i class="fas fa-info-circle me-1"></i>Conditions de paiement</div>
          <div class="text-muted small">Paiement à réception de la facture. Merci de votre confiance et à bientôt chez Divine Press !</div>
        </div>
      </div>
    </div>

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

<!-- ===== MODAL GÉNÉRER FACTURE ===== -->
<div class="modal-generer-overlay" id="modalGenerer">
  <div class="modal-generer-box">
    <div style="background:linear-gradient(135deg,#1E3A5F,#00B4D8);padding:24px 28px;border-radius:20px 20px 0 0">
      <div class="d-flex justify-content-between align-items-center">
        <div>
          <div class="fw-bold text-white" style="font-size:1.1rem"><i class="fas fa-plus-circle me-2"></i>Générer une facture</div>
          <div class="opacity-75 small text-white">Sélectionnez une commande pour créer sa facture</div>
        </div>
        <button onclick="fermerModalGenerer()" style="background:rgba(255,255,255,.15);border:none;color:#fff;border-radius:50%;width:32px;height:32px;font-size:1rem;cursor:pointer">✕</button>
      </div>
    </div>
    <form method="POST" action="index.php?action=employe-generer-facture" class="p-5">
      <div class="mb-4">
        <label class="form-label fw-bold">Commande (ID)</label>
        <input type="number" name="commande_id" class="form-control" required min="1"
               placeholder="Ex: 5" style="border-radius:12px;padding:12px 16px">
        <div class="form-text text-muted mt-1"><i class="fas fa-info-circle me-1"></i>Entrez l'identifiant de la commande à facturer. La commande doit être au statut <strong>Prêt</strong> ou <strong>Livré</strong>.</div>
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
        <button type="submit" class="btn-generer btn">
          <i class="fas fa-check me-2"></i>Générer la facture
        </button>
      </div>
    </form>
  </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>

<script>
let currentFacture = {};

document.getElementById('searchFacture').addEventListener('input', function() {
  const q = this.value.toLowerCase();
  document.querySelectorAll('.facture-row').forEach(row => {
    row.style.display = row.dataset.search.includes(q) ? '' : 'none';
  });
});

function voirFacture(id, numero, client, montant, date, services, cmdId) {
  currentFacture = { id, numero, client, montant, date, services, cmdId };
  document.getElementById('inv-numero').textContent = numero;
  document.getElementById('inv-client').textContent = client;
  document.getElementById('inv-commande').textContent = '#CMD-' + String(cmdId).padStart(4, '0');
  document.getElementById('inv-date').textContent = date;
  document.getElementById('inv-service').textContent = services || 'Pressing';
  const fmt = new Intl.NumberFormat('fr-FR').format(montant) + ' FCFA';
  document.getElementById('inv-montant-ligne').textContent = fmt;
  document.getElementById('inv-subtotal').textContent = fmt;
  document.getElementById('inv-total').textContent = fmt;
  document.getElementById('modalFacture').classList.add('show');
}

function fermerModal() {
  document.getElementById('modalFacture').classList.remove('show');
}

document.getElementById('modalFacture').addEventListener('click', function(e) {
  if (e.target === this) fermerModal();
});

function ouvrirModalGenerer() {
  document.getElementById('modalGenerer').classList.add('show');
}

function fermerModalGenerer() {
  document.getElementById('modalGenerer').classList.remove('show');
}

document.getElementById('modalGenerer').addEventListener('click', function(e) {
  if (e.target === this) fermerModalGenerer();
});

function imprimerFacture() { window.print(); }

function telechargerPDFModal() {
  const f = currentFacture;
  telechargerPDF(f.id, f.numero, f.client, f.montant, f.date, f.services, f.cmdId);
}

function telechargerPDF(id, numero, client, montant, date, services, cmdId) {
  if (typeof window.jspdf === 'undefined') {
    alert('Erreur : la bibliothèque PDF n\'est pas encore chargée. Veuillez réessayer dans quelques secondes.');
    return;
  }
  const { jsPDF } = window.jspdf;
  const doc = new jsPDF({ orientation: 'portrait', unit: 'mm', format: 'a4' });
  const W = 210, margin = 20;

  // Header
  doc.setFillColor(15, 23, 42); // slate-900
  doc.rect(0, 0, W, 45, 'F');
  
  // Decorative line
  doc.setFillColor(14, 165, 233); // sky-500
  doc.rect(0, 45, W, 2, 'F');

  // Logo / Titre
  doc.setTextColor(255, 255, 255);
  doc.setFontSize(28);
  doc.setFont('helvetica', 'bold');
  doc.text('Divine', margin, 24);
  doc.setTextColor(14, 165, 233); // sky-500
  doc.text('Press', margin + 39, 24);

  doc.setFontSize(10);
  doc.setFont('helvetica', 'normal');
  doc.setTextColor(148, 163, 184); // slate-400
  doc.text('Service Pressing Professionnel & Retouches', margin, 32);

  // Badge facture
  doc.setFillColor(255, 255, 255);
  doc.roundedRect(W - margin - 60, 12, 60, 22, 2, 2, 'F');
  doc.setTextColor(15, 23, 42); // slate-900
  doc.setFontSize(9);
  doc.setFont('helvetica', 'bold');
  doc.text('FACTURE', W - margin - 30, 20, { align: 'center' });
  doc.setTextColor(14, 165, 233);
  doc.setFontSize(14);
  doc.text(numero, W - margin - 30, 28, { align: 'center' });

  // Infos
  let y = 60;
  // Box Client
  doc.setDrawColor(226, 232, 240); // slate-200
  doc.setFillColor(248, 250, 252); // slate-50
  doc.roundedRect(margin, y, 80, 32, 3, 3, 'FD');
  
  doc.setTextColor(100, 116, 139); // slate-500
  doc.setFontSize(8);
  doc.setFont('helvetica', 'bold');
  doc.text('FACTURÉ À', margin + 5, y + 8);
  
  doc.setTextColor(15, 23, 42);
  doc.setFontSize(12);
  doc.text(client.substring(0, 25), margin + 5, y + 16);
  
  doc.setTextColor(100, 116, 139);
  doc.setFontSize(9);
  doc.setFont('helvetica', 'normal');
  doc.text('Client PressNet', margin + 5, y + 23);
  doc.text('Yaoundé, Cameroun', margin + 5, y + 28);

  // Box Infos
  doc.roundedRect(W - margin - 80, y, 80, 32, 3, 3, 'FD');
  
  doc.setTextColor(100, 116, 139);
  doc.setFontSize(8);
  doc.setFont('helvetica', 'bold');
  doc.text('DÉTAILS', W - margin - 75, y + 8);
  
  doc.setFontSize(9);
  doc.setFont('helvetica', 'normal');
  doc.text('N° Commande:', W - margin - 75, y + 16);
  doc.setFont('helvetica', 'bold');
  doc.setTextColor(15, 23, 42);
  doc.text('#CMD-' + String(cmdId).padStart(4, '0'), W - margin - 30, y + 16);
  
  doc.setFont('helvetica', 'normal');
  doc.setTextColor(100, 116, 139);
  doc.text('Date d\'émission:', W - margin - 75, y + 23);
  doc.setFont('helvetica', 'bold');
  doc.setTextColor(15, 23, 42);
  doc.text(date, W - margin - 30, y + 23);

  doc.setFont('helvetica', 'normal');
  doc.setTextColor(100, 116, 139);
  doc.text('Statut:', W - margin - 75, y + 30);
  doc.setFont('helvetica', 'bold');
  doc.setTextColor(16, 185, 129); // emerald-500
  doc.text('Payée', W - margin - 30, y + 30);

  y += 45;

  // Table header
  doc.setFillColor(241, 245, 249); // slate-100
  doc.rect(margin, y, W - 2 * margin, 10, 'F');
  
  doc.setTextColor(71, 85, 105); // slate-600
  doc.setFontSize(8);
  doc.setFont('helvetica', 'bold');
  doc.text('DESCRIPTION DES SERVICES', margin + 5, y + 6.5);
  doc.text('QTÉ', W - margin - 45, y + 6.5, { align: 'center' });
  doc.text('MONTANT', W - margin - 5, y + 6.5, { align: 'right' });

  y += 10;
  
  // Table row
  doc.setFillColor(255, 255, 255);
  doc.setDrawColor(226, 232, 240);
  doc.rect(margin, y, W - 2 * margin, 16, 'FS');
  
  doc.setTextColor(15, 23, 42);
  doc.setFontSize(10);
  doc.setFont('helvetica', 'bold');
  
  let srvList = services ? services.split(',').map(s => s.trim()) : ['Pressing'];
  doc.text(srvList.join(', ').substring(0, 50), margin + 5, y + 7);
  
  doc.setTextColor(100, 116, 139);
  doc.setFontSize(8);
  doc.setFont('helvetica', 'normal');
  doc.text('Service de pressing professionnel complet', margin + 5, y + 12);
  
  doc.setTextColor(15, 23, 42);
  doc.setFontSize(10);
  doc.text('1', W - margin - 45, y + 9, { align: 'center' });
  
  doc.setFont('helvetica', 'bold');
  doc.text(new Intl.NumberFormat('fr-FR').format(montant) + ' FCFA', W - margin - 5, y + 9, { align: 'right' });

  y += 28;

  // Totaux
  const totW = 90;
  const totX = W - margin - totW;
  doc.setFillColor(248, 250, 252);
  doc.roundedRect(totX, y, totW, 35, 3, 3, 'FD');
  
  doc.setFontSize(9);
  doc.setFont('helvetica', 'normal');
  doc.setTextColor(100, 116, 139);
  doc.text('Sous-total', totX + 5, y + 9);
  
  doc.setFont('helvetica', 'bold');
  doc.setTextColor(15, 23, 42);
  doc.text(new Intl.NumberFormat('fr-FR').format(montant) + ' FCFA', totX + totW - 5, y + 9, { align: 'right' });
  
  doc.setFont('helvetica', 'normal');
  doc.setTextColor(100, 116, 139);
  doc.text('TVA (0%)', totX + 5, y + 17);
  doc.text('0 FCFA', totX + totW - 5, y + 17, { align: 'right' });

  doc.setDrawColor(226, 232, 240);
  doc.line(totX + 5, y + 22, totX + totW - 5, y + 22);

  doc.setFillColor(15, 23, 42);
  doc.roundedRect(totX, y + 24, totW, 11, 0, 0, 'F');
  
  doc.setTextColor(255, 255, 255);
  doc.setFontSize(10);
  doc.setFont('helvetica', 'bold');
  doc.text('NET À PAYER', totX + 5, y + 31.5);
  
  doc.setTextColor(14, 165, 233);
  doc.setFontSize(12);
  doc.text(new Intl.NumberFormat('fr-FR').format(montant) + ' F', totX + totW - 5, y + 31.5, { align: 'right' });

  y += 45;

  // Footer Message
  doc.setFillColor(240, 249, 255); // sky-50
  doc.setDrawColor(186, 230, 253); // sky-200
  doc.roundedRect(margin, y, W - 2 * margin, 20, 3, 3, 'FD');
  
  doc.setTextColor(3, 105, 161); // sky-700
  doc.setFontSize(9);
  doc.setFont('helvetica', 'bold');
  doc.text('Merci pour votre confiance !', margin + 5, y + 8);
  
  doc.setFont('helvetica', 'normal');
  doc.setFontSize(8);
  doc.text('Pour toute question concernant cette facture, veuillez nous contacter.', margin + 5, y + 14);

  // Footer Line
  doc.setDrawColor(226, 232, 240);
  doc.line(margin, 280, W - margin, 280);
  doc.setTextColor(148, 163, 184);
  doc.setFontSize(7);
  doc.text('Divine Press — Yaoundé, Cameroun | Tel: +237 6XX XXX XXX | contact@divinepress.cm', W / 2, 285, { align: 'center' });
  doc.text('Document généré électroniquement', W / 2, 289, { align: 'center' });

  doc.save('Facture_' + numero.replace('#', '') + '.pdf');
}
</script>

<?php require_once __DIR__ . '/../layouts/employe_footer.php'; ?>

