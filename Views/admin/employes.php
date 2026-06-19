<?php require_once __DIR__ . '/../layouts/admin_header.php'; ?>

<?php
// Récupérer le paramètre de recherche
$searchQuery = trim($_GET['search'] ?? '');
$filteredEmployes = $employes;

// Filtrer les employés selon la recherche
if (!empty($searchQuery)) {
    $searchLower = strtolower($searchQuery);
    $filteredEmployes = array_filter($employes, function($emp) use ($searchLower) {
        $nom = strtolower($emp['nom'] ?? '');
        $prenom = strtolower($emp['prenom'] ?? '');
        $email = strtolower($emp['email'] ?? '');
        $poste = strtolower($emp['poste'] ?? '');
        $fullname = strtolower(($emp['nom'] ?? '') . ' ' . ($emp['prenom'] ?? ''));
        
        return strpos($nom, $searchLower) !== false
            || strpos($prenom, $searchLower) !== false
            || strpos($email, $searchLower) !== false
            || strpos($poste, $searchLower) !== false
            || strpos($fullname, $searchLower) !== false;
    });
    
    $filteredEmployes = array_values($filteredEmployes);
}
?>

<div class="header-gradient d-flex justify-content-between align-items-center mb-4">
  <div>
    <h4 class="fw-bold mb-1" style="font-size:1.5rem"><i class="fas fa-user-tie me-2" style="color:#00B4D8"></i>Employés<?php if (!empty($searchQuery)): ?> - Résultats de recherche<?php endif; ?></h4>
    <p class="mb-0 opacity-75 small">
      Gérez votre équipe et suivez les embauches.
      <?php if (!empty($searchQuery)): ?>
        <br><strong>Recherche:</strong> <code><?= htmlspecialchars($searchQuery) ?></code> 
        <a href="index.php?action=admin-employes" style="margin-left:10px;" class="text-decoration-none">✕ Réinitialiser</a>
      <?php endif; ?>
    </p>
  </div>
  <div class="d-flex gap-2">
    <a href="index.php?action=admin-employe-ajouter" class="btn btn-sm fw-bold"
      style="background:rgba(45,198,83,.85);color:#fff;border-radius:12px;border:none;padding:9px 18px;text-decoration:none">
      <i class="fas fa-plus-circle me-1"></i> Nouvel employé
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
          <div class="rounded-3 d-flex align-items-center justify-content-center" style="width:40px;height:40px;background:rgba(30,58,95,.12)">
            <i class="fas fa-user-tie" style="color:#1E3A5F"></i>
          </div>
        </div>
        <div class="fw-bold mb-1" style="font-size:2rem;color:#0D1B2A"><?= count($filteredEmployes) ?></div>
        <div class="text-muted small"><?= !empty($searchQuery) ? "Résultats trouvés" : "Employés enregistrés" ?></div>
      </div>
      <div class="card-footer border-0 rounded-bottom-4 p-0">
        <div class="rounded-bottom-4" style="height:4px;background:#1E3A5F"></div>
      </div>
    </div>
  </div>
</div>

<!-- Tableau -->
<div class="card border-0 shadow-sm rounded-4">
  <div class="card-header bg-white border-bottom px-4 py-3 rounded-top-4 d-flex justify-content-between align-items-center">
    <span class="fw-bold text-dark"><i class="fas fa-list me-2 text-muted"></i>Équipe</span>
    <a href="#" class="btn btn-sm btn-outline-secondary">Exporter</a>
  </div>
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead class="table-light">
        <tr>
          <th class="px-4 text-muted fw-semibold text-uppercase" style="font-size:.7rem;letter-spacing:.8px">Nom</th>
          <th class="text-muted fw-semibold text-uppercase" style="font-size:.7rem;letter-spacing:.8px">Poste</th>
          <th class="text-muted fw-semibold text-uppercase" style="font-size:.7rem;letter-spacing:.8px">Embauche</th>
          <th class="text-muted fw-semibold text-uppercase" style="font-size:.7rem;letter-spacing:.8px">Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($filteredEmployes)): ?>
          <tr><td colspan="4" class="text-center text-muted py-4"><em><?= !empty($searchQuery) ? "Aucun résultat pour \"$searchQuery\"" : "Aucune donnée" ?></em></td></tr>
        <?php else: ?>
          <?php foreach ($filteredEmployes as $employe): ?>
            <?php
              $name     = htmlspecialchars(trim(($employe['nom'] ?? '') . ' ' . ($employe['prenom'] ?? '')));
              $poste    = htmlspecialchars($employe['poste'] ?? 'Poste non défini');
              $hireDate = !empty($employe['dateEmbauche']) ? date('d/m/Y', strtotime($employe['dateEmbauche'])) : '-';
            ?>
            <tr>
              <td class="px-4">
                <div class="fw-semibold"><?= $name ?></div>
                <div class="text-muted small">ID: EMP-<?= str_pad($employe['id'] ?? 0, 3, '0', STR_PAD_LEFT) ?></div>
              </td>
              <td class="text-muted small"><?= $poste ?></td>
              <td class="text-muted small"><?= $hireDate ?></td>
              <td>
                <div class="d-flex gap-2">
                  <a href="index.php?action=admin-modifier-employe&id=<?= (int)($employe['id'] ?? 0) ?>" class="btn btn-sm btn-outline-primary">
                    <i class="fas fa-edit me-1"></i> Modifier
                  </a>
                  <button type="button" class="btn btn-sm btn-outline-danger" onclick="supprimerEmploye(this)">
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

<form id="deleteEmployeForm" method="post" action="index.php?action=admin-delete-employe" style="display: none;">
    <input type="hidden" name="id" id="delete_employe_id">
</form>

<script>
function supprimerEmploye(btn) {
  if (confirm('Voulez-vous vraiment supprimer cet employé ?')) {
    var id = btn.getAttribute('data-eid') || btn.closest('tr').querySelector('.btn-outline-primary').getAttribute('href').split('id=')[1];
    document.getElementById('delete_employe_id').value = id;
    document.getElementById('deleteEmployeForm').submit();
  }
}
</script>

<?php require_once __DIR__ . '/../layouts/admin_footer.php'; ?>
