<?php require_once __DIR__ . '/../layouts/employe_header.php'; ?>

<div class="header-gradient d-flex justify-content-between align-items-center mb-4">
  <div>
    <h4 class="fw-bold mb-1" style="font-size:1.5rem"><i class="fas fa-users me-2" style="color:#00B4D8"></i>Clients</h4>
    <p class="mb-0 opacity-75 small">Consultez tous les clients et leurs commandes depuis votre espace employé.</p>
  </div>
  <div class="d-flex gap-2">
    <a href="index.php?action=employe-client-ajouter" class="btn btn-sm fw-bold" style="background:rgba(45,198,83,.85);color:#fff;border-radius:12px;border:none;padding:9px 18px">
      <i class="fas fa-plus-circle me-1"></i> Nouveau client
    </a>
  </div>
</div>

<div class="row g-3 mb-4">
  <div class="col-6 col-xl-3">
    <div class="kpi">
      <div class="d-flex justify-content-between align-items-start mb-3">
        <div>
          <div class="label">Total</div>
          <div class="value"><?= count($clients) ?></div>
        </div>
        <div class="icon" style="background:rgba(0,180,216,.12)"><i class="fas fa-users" style="color:#00B4D8"></i></div>
      </div>
      <div class="text-success small"><i class="fas fa-arrow-up me-1"></i>Clients disponibles</div>
    </div>
  </div>
  <div class="col-6 col-xl-3">
    <div class="kpi">
      <div class="d-flex justify-content-between align-items-start mb-3">
        <div>
          <div class="label">Actifs</div>
          <div class="value"><?= array_sum(array_column($clients, 'actif')) ?></div>
        </div>
        <div class="icon" style="background:rgba(45,198,83,.12)"><i class="fas fa-check-circle text-success"></i></div>
      </div>
      <div class="text-success small"><i class="fas fa-check me-1"></i><?= count($clients) ? round(array_sum(array_column($clients, 'actif')) / count($clients) * 100) : 0 ?>% actifs</div>
    </div>
  </div>
</div>

<div class="card border-0 shadow-sm rounded-4">
  <div class="card-header bg-white border-bottom px-4 py-3 rounded-top-4 d-flex justify-content-between align-items-center">
    <span class="fw-bold" style="color:#0D1B2A"><i class="fas fa-list me-2 text-muted"></i>Clients enregistrés</span>
  </div>
  <div class="table-responsive">
    <table class="table table-custom mb-0">
      <thead>
        <tr>
          <th>Nom</th>
          <th>Contact</th>
          <th>Commandes</th>
          <th>Statut</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($clients)): ?>
          <tr><td colspan="4" class="text-center text-muted py-4"><em>Aucune donnée</em></td></tr>
        <?php else: ?>
          <?php foreach ($clients as $client): ?>
            <?php
              $fullname = htmlspecialchars(trim(($client['nom'] ?? '') . ' ' . ($client['prenom'] ?? ''))) ?: '(Données incomplètes)';
              $contact = htmlspecialchars($client['email'] ?? '—');
              $address = htmlspecialchars($client['adresse'] ?? ($client['quartier'] ?? '—'));
              $status = ((int) ($client['actif'] ?? 0)) ? 'Actif' : 'Inactif';
              $badgeClass = ((int) ($client['actif'] ?? 0)) ? 'success' : 'warning';
            ?>
            <tr>
              <td><div class="fw-semibold"><?= $fullname ?></div><div class="text-muted small">ID: CLI-<?= str_pad($client['id'] ?? 0, 3, '0', STR_PAD_LEFT) ?></div></td>
              <td class="text-muted small"><?= $contact ?><br><?= $address ?></td>
              <td class="text-muted small"><strong><?= (int) ($client['nb_commandes'] ?? 0) ?></strong> commande<?= ((int) ($client['nb_commandes'] ?? 0)) > 1 ? 's' : '' ?></td>
              <td><span class="badge rounded-pill bg-<?= $badgeClass ?> bg-opacity-10 text-<?= $badgeClass ?> fw-semibold" style="font-size:.7rem"><?= $status ?></span></td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require_once __DIR__ . '/../layouts/employe_footer.php'; ?>
