<?php require_once __DIR__ . '/../layouts/employe_header.php'; ?>

<div class="header-gradient d-flex justify-content-between align-items-center mb-4">
  <div>
    <h4 class="fw-bold mb-1" style="font-size:1.5rem"><i class="fas fa-clipboard-list me-2" style="color:#00B4D8"></i>Commandes</h4>
    <p class="mb-0 opacity-75 small">Consultez toutes les commandes et mettez à jour leur statut depuis votre espace employé.</p>
  </div>
  <div class="d-flex gap-2">
    <a href="index.php?action=employe-commande-ajouter" class="btn btn-sm fw-bold" style="background:rgba(45,198,83,.85);color:#fff;border-radius:12px;border:none;padding:9px 18px">
      <i class="fas fa-plus-circle me-1"></i> Nouvelle commande
    </a>
  </div>
</div>

<div class="card border-0 shadow-sm rounded-4">
  <div class="card-header bg-white border-bottom px-4 py-3 rounded-top-4 d-flex justify-content-between align-items-center">
    <span class="fw-bold" style="color:#0D1B2A"><i class="fas fa-clipboard-list me-2 text-muted"></i>Liste des commandes</span>
    <a href="index.php?action=employe-commandes" class="btn btn-sm btn-ghost small">Actualiser</a>
  </div>
  <div class="table-responsive">
    <table class="table table-custom mb-0">
      <thead>
        <tr>
          <th>Commande</th>
          <th>Client</th>
          <th>Type</th>
          <th>Pièces</th>
          <th>Statut</th>
          <th>Date</th>
          <th class="text-end">Mise à jour</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($commandes)): ?>
          <tr><td colspan="7" class="text-center text-muted py-4"><em>Aucune donnée</em></td></tr>
        <?php else: ?>
          <?php foreach ($commandes as $commande): ?>
            <?php
              $numero = htmlspecialchars($commande['numero'] ?? ('#CMD-' . str_pad($commande['id'] ?? 0, 4, '0', STR_PAD_LEFT)));
              $client = htmlspecialchars(trim(($commande['nom'] ?? '') . ' ' . ($commande['prenom'] ?? '')) ?: '(Données indisponibles)');
              $type = htmlspecialchars($commande['type'] ?? '(Non renseigné)');
              $pieces = (int) ($commande['pieces'] ?? 0);
              $statut = htmlspecialchars($commande['statut'] ?? 'En attente');
              $date = !empty($commande['dateDepot']) ? date('d/m/Y', strtotime($commande['dateDepot'])) : '-';
              
              $statusClass = 'status-en-attente';
              if (stripos($statut, 'attente') !== false) {
                $statusClass = 'status-en-attente';
              } elseif (stripos($statut, 'lavage') !== false) {
                $statusClass = 'status-en-lavage';
              } elseif (stripos($statut, 'repassage') !== false) {
                $statusClass = 'status-en-repassage';
              } elseif (stripos($statut, 'prêt') !== false || stripos($statut, 'pret') !== false) {
                $statusClass = 'status-pret';
              } elseif (stripos($statut, 'livré') !== false || stripos($statut, 'livre') !== false) {
                $statusClass = 'status-livre';
              }
            ?>
            <tr>
              <td><strong><?= $numero ?></strong></td>
              <td class="text-muted small"><?= $client ?></td>
              <td class="fw-semibold small"><?= $type ?></td>
              <td class="text-muted small"><?= $pieces ?></td>
              <td><span class="status-pill <?= $statusClass ?>"><?= $statut ?></span></td>
              <td class="text-muted small"><?= $date ?></td>
              <td>
                <form method="post" action="index.php?action=employe-update-status" class="d-flex gap-3 align-items-center justify-content-end">
                  <input type="hidden" name="id" value="<?= (int) ($commande['id'] ?? 0) ?>">
                  <select name="statut" class="form-select form-select-sm me-1" style="width:140px; margin-bottom: 0 !important;">
                    <option value="En attente" <?= $statut === 'En attente' ? 'selected' : '' ?>>En attente</option>
                    <option value="En cours" <?= $statut === 'En cours' ? 'selected' : '' ?>>En cours</option>
                    <option value="Prêt" <?= $statut === 'Prêt' ? 'selected' : '' ?>>Prêt</option>
                    <option value="Livré" <?= $statut === 'Livré' ? 'selected' : '' ?>>Livré</option>
                  </select>
                  <button class="btn btn-sm btn-primary" style="margin-bottom: 0 !important;">Valider</button>
                  <a href="index.php?action=employe-commande-details&id=<?= (int) ($commande['id'] ?? 0) ?>" class="btn btn-sm btn-light border d-flex align-items-center justify-content-center shadow-sm" style="height: 32px; padding: 0 12px; margin-bottom: 0 !important; transition: all 0.2s ease;" title="Voir les détails" onmouseover="this.style.backgroundColor='#e9ecef'; this.style.transform='scale(1.02)'" onmouseout="this.style.backgroundColor=''; this.style.transform='scale(1)'">
                    <i class="fas fa-eye text-primary me-2"></i> <span class="fw-semibold text-dark">Détails</span>
                  </a>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>



<?php require_once __DIR__ . '/../layouts/employe_footer.php'; ?>
