<?php require_once __DIR__ . '/../layouts/admin_header.php'; ?>

<?php
// Récupérer le paramètre de recherche
$searchQuery = trim($_GET['search'] ?? '');
$filteredClients = $clients;

// Filtrer les clients selon la recherche
if (!empty($searchQuery)) {
    $searchLower = strtolower($searchQuery);
    $filteredClients = array_filter($clients, function($client) use ($searchLower) {
        $nom = strtolower($client['nom'] ?? '');
        $prenom = strtolower($client['prenom'] ?? '');
        $email = strtolower($client['email'] ?? '');
        $adresse = strtolower($client['adresse'] ?? '');
        $quartier = strtolower($client['quartier'] ?? '');
        $fullname = strtolower(($client['nom'] ?? '') . ' ' . ($client['prenom'] ?? ''));
        
        return strpos($nom, $searchLower) !== false
            || strpos($prenom, $searchLower) !== false
            || strpos($email, $searchLower) !== false
            || strpos($adresse, $searchLower) !== false
            || strpos($quartier, $searchLower) !== false
            || strpos($fullname, $searchLower) !== false;
    });
    
    $filteredClients = array_values($filteredClients);
}
?>

<!-- En-tête gradient -->
<div class="header-gradient d-flex justify-content-between align-items-center mb-4">
  <div>
    <h4 class="fw-bold mb-1" style="font-size:1.5rem"><i class="fas fa-users me-2" style="color:#00B4D8"></i>Clients<?php if (!empty($searchQuery)): ?> - Résultats de recherche<?php endif; ?></h4>
    <p class="mb-0 opacity-75 small">
      Gérez vos clients et suivez leurs commandes.
      <?php if (!empty($searchQuery)): ?>
        <br><strong>Recherche:</strong> <code><?= htmlspecialchars($searchQuery) ?></code> 
        <a href="index.php?action=admin-clients" style="margin-left:10px;" class="text-decoration-none">✕ Réinitialiser</a>
      <?php endif; ?>
    </p>
  </div>
  <div class="d-flex gap-2">
    <a href="index.php?action=admin-client-ajouter" class="btn btn-sm fw-bold"
      style="background:rgba(45,198,83,.85);color:#fff;border-radius:12px;border:none;padding:9px 18px;text-decoration:none">
      <i class="fas fa-plus-circle me-1"></i> Nouveau client
    </a>
  </div>
</div>

<!-- KPI -->
<div class="row g-3 mb-4">
  <div class="col-6 col-xl-3">
    <div class="card border-0 shadow-sm rounded-4">
      <div class="card-body">
        <div class="d-flex align-items-center justify-content-between mb-3">
          <span class="text-muted fw-semibold text-uppercase" style="font-size:.72rem;letter-spacing:.8px">Total</span>
          <div class="rounded-3 d-flex align-items-center justify-content-center" style="width:40px;height:40px;background:rgba(0,180,216,.12)">
            <i class="fas fa-users" style="color:#00B4D8"></i>
          </div>
        </div>
        <div class="fw-bold mb-1" style="font-size:2rem;color:#0D1B2A"><?= count($filteredClients) ?></div>
        <div class="text-success small"><i class="fas fa-arrow-up me-1"></i><?= !empty($searchQuery) ? "Résultats trouvés" : "Clients enregistrés" ?></div>
      </div>
      <div class="card-footer border-0 rounded-bottom-4 p-0">
        <div class="rounded-bottom-4" style="height:4px;background:#00B4D8"></div>
      </div>
    </div>
  </div>
  <div class="col-6 col-xl-3">
    <div class="card border-0 shadow-sm rounded-4">
      <div class="card-body">
        <div class="d-flex align-items-center justify-content-between mb-3">
          <span class="text-muted fw-semibold text-uppercase" style="font-size:.72rem;letter-spacing:.8px">Actifs</span>
          <div class="rounded-3 d-flex align-items-center justify-content-center" style="width:40px;height:40px;background:rgba(45,198,83,.12)">
            <i class="fas fa-check-circle text-success"></i>
          </div>
        </div>
        <div class="fw-bold mb-1" style="font-size:2rem;color:#0D1B2A"><?= array_sum(array_column($filteredClients, 'actif')) ?></div>
        <div class="text-success small">
          <i class="fas fa-check me-1"></i>
          <?= count($filteredClients) ? round(array_sum(array_column($filteredClients, 'actif')) / count($filteredClients) * 100) : 0 ?>% actifs
        </div>
      </div>
      <div class="card-footer border-0 rounded-bottom-4 p-0">
        <div class="rounded-bottom-4" style="height:4px;background:#2DC653"></div>
      </div>
    </div>
  </div>
  <div class="col-6 col-xl-3">
    <div class="card border-0 shadow-sm rounded-4">
      <div class="card-body">
        <div class="d-flex align-items-center justify-content-between mb-3">
          <span class="text-muted fw-semibold text-uppercase" style="font-size:.72rem;letter-spacing:.8px">Commandes</span>
          <div class="rounded-3 d-flex align-items-center justify-content-center" style="width:40px;height:40px;background:rgba(233,196,106,.18)">
            <i class="fas fa-clipboard-list" style="color:#E9C46A"></i>
          </div>
        </div>
        <div class="fw-bold mb-1" style="font-size:2rem;color:#0D1B2A"><?= array_sum(array_column($filteredClients, 'nb_commandes')) ?></div>
        <div class="text-warning small"><i class="fas fa-clock me-1"></i>Commandes actives</div>
      </div>
      <div class="card-footer border-0 rounded-bottom-4 p-0">
        <div class="rounded-bottom-4" style="height:4px;background:#E9C46A"></div>
      </div>
    </div>
  </div>
</div>

<!-- Tableau des clients -->
<div class="card border-0 shadow-sm rounded-4">
  <div class="card-header bg-white border-bottom px-4 py-3 rounded-top-4 d-flex justify-content-between align-items-center">
    <span class="fw-bold text-dark"><i class="fas fa-list me-2 text-muted"></i>Clients récents</span>
    <a href="#" class="btn btn-sm btn-outline-secondary">Exporter</a>
  </div>
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead class="table-light">
        <tr>
          <th class="px-4 text-muted fw-semibold text-uppercase" style="font-size:.7rem;letter-spacing:.8px">Nom</th>
          <th class="text-muted fw-semibold text-uppercase" style="font-size:.7rem;letter-spacing:.8px">Contact</th>
          <th class="text-muted fw-semibold text-uppercase" style="font-size:.7rem;letter-spacing:.8px">Commandes</th>
          <th class="text-muted fw-semibold text-uppercase" style="font-size:.7rem;letter-spacing:.8px">Statut</th>
          <th class="text-muted fw-semibold text-uppercase" style="font-size:.7rem;letter-spacing:.8px">Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($filteredClients)): ?>
          <tr><td colspan="5" class="text-center text-muted py-4"><em><?= !empty($searchQuery) ? "Aucun résultat pour \"$searchQuery\"" : "Aucune donnée" ?></em></td></tr>
        <?php else: ?>
          <?php foreach ($filteredClients as $client): ?>
            <?php
              $fullname = htmlspecialchars(trim(($client['nom'] ?? '') . ' ' . ($client['prenom'] ?? ''))) ?: '(Données incomplètes)';
              $contact  = htmlspecialchars($client['email'] ?? '—');
              $address  = htmlspecialchars($client['adresse'] ?? ($client['quartier'] ?? '—'));
              $isActive = (int) ($client['actif'] ?? 0);
            ?>
            <tr>
              <td class="px-4">
                <div class="fw-semibold"><?= $fullname ?></div>
                <div class="text-muted small">ID: CLI-<?= str_pad($client['id'] ?? 0, 3, '0', STR_PAD_LEFT) ?></div>
              </td>
              <td class="text-muted small"><?= $contact ?><br><?= $address ?></td>
              <td class="text-muted small"><strong><?= (int) ($client['nb_commandes'] ?? 0) ?></strong> commande<?= ((int) ($client['nb_commandes'] ?? 0)) > 1 ? 's' : '' ?></td>
              <td>
                <span class="badge rounded-pill <?= $isActive ? 'bg-success bg-opacity-10 text-success' : 'bg-warning bg-opacity-10 text-warning' ?> fw-semibold" style="font-size:.7rem">
                  <?= $isActive ? 'Actif' : 'Inactif' ?>
                </span>
              </td>
              <td>
                <div class="d-flex gap-2">
                  <a href="index.php?action=admin-modifier-client&id=<?= (int)($client['id'] ?? 0) ?>" class="btn btn-sm btn-outline-primary">
                    <i class="fas fa-edit me-1"></i> Modifier
                  </a>
                  <button type="button" class="btn btn-sm btn-outline-danger" onclick="supprimerClient(this)">
                    <i class="fas fa-trash me-1"></i> Supprimer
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

<form id="deleteClientForm" method="post" action="index.php?action=admin-delete-client" style="display: none;">
    <input type="hidden" name="id" id="delete_client_id">
</form>

<script>
function supprimerClient(btn) {
  if (confirm('Voulez-vous vraiment supprimer ce client ?')) {
    var id = btn.getAttribute('data-cid') || btn.closest('tr').querySelector('.btn-outline-primary').getAttribute('href').split('id=')[1];
    document.getElementById('delete_client_id').value = id;
    document.getElementById('deleteClientForm').submit();
  }
}
</script>
</script>

<?php require_once __DIR__ . '/../layouts/admin_footer.php'; ?>
