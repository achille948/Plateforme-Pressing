      </div>
    </div>
  </div>
</div>

<script src="<?= $root ?>/assets/js/jquery.min.js"></script>
<script src="<?= $root ?>/assets/js/popper.min.js"></script>
<script src="<?= $root ?>/assets/js/bootstrap.min.js"></script>
<script src="<?= $root ?>/assets/js/datatables.min.js"></script>
<script>
  $(document).ready(function() {
    if ($.fn.DataTable.isDataTable('.table:not(.no-dt)')) {
      $('.table:not(.no-dt)').DataTable().destroy();
    }
    $('.table:not(.no-dt)').DataTable({
      language: {
        url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/fr-FR.json'
      },
      pageLength: 10,
      responsive: true
    });
  });

  const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
  const todayEl = document.getElementById('today');
  if (todayEl) {
    todayEl.textContent = new Date().toLocaleDateString('fr-FR', options);
  }

  // Fonction d'exportation générique des tableaux en CSV pour l'administration
  document.addEventListener("DOMContentLoaded", function() {
    const exportButtons = Array.from(document.querySelectorAll("a, button")).filter(el => {
      const txt = el.textContent.trim().toLowerCase();
      return txt === "exporter" || txt.includes("exporter");
    });

    exportButtons.forEach(btn => {
      btn.addEventListener("click", function(e) {
        e.preventDefault();

        // Trouver la table dans la carte parente
        const card = btn.closest(".card");
        if (!card) return;
        const table = card.querySelector("table");
        if (!table) return;

        // Déterminer le nom du fichier à partir de l'en-tête de la carte
        let fileName = "export";
        const cardHeaderSpan = card.querySelector(".card-header span");
        if (cardHeaderSpan) {
          fileName = cardHeaderSpan.textContent.trim().replace(/[^a-zA-Z0-9]/g, "_").toLowerCase();
        }

        let csvContent = [];
        const rows = table.querySelectorAll("tr");

        rows.forEach(row => {
          const cells = Array.from(row.querySelectorAll("th, td"));
          let rowData = [];

          for (let i = 0; i < cells.length; i++) {
            // Ignorer la dernière colonne si elle contient des actions (boutons de modification, formulaires, etc.)
            if (i === cells.length - 1) {
              const cellText = cells[i].textContent.trim().toLowerCase();
              const hasActions = cells[i].querySelector("a, button, select, input") !== null;
              if (hasActions || cellText === "actions" || cellText === "maj" || cellText === "") {
                continue;
              }
            }

            let text = cells[i].textContent.trim();

            // Gérer le cas des éléments select (pour récupérer la valeur active plutôt que la liste complète)
            const selectEl = cells[i].querySelector("select");
            if (selectEl) {
              text = selectEl.options[selectEl.selectedIndex].text;
            }

            // Nettoyage du texte pour le CSV (échapper les guillemets et enlever les retours à la ligne)
            text = text.replace(/"/g, '""').replace(/\r?\n|\r/g, ' ').replace(/\s+/g, ' ');
            rowData.push('"' + text + '"');
          }

          if (rowData.length > 0) {
            csvContent.push(rowData.join(";"));
          }
        });

        if (csvContent.length > 0) {
          // Ajouter le BOM UTF-8 pour le support des accents sous Excel
          const csvString = "\uFEFF" + csvContent.join("\n");
          const blob = new Blob([csvString], { type: "text/csv;charset=utf-8;" });
          const link = document.createElement("a");
          if (link.download !== undefined) {
            const url = URL.createObjectURL(blob);
            link.setAttribute("href", url);
            link.setAttribute("download", fileName + "_" + new Date().toISOString().slice(0, 10) + ".csv");
            link.style.visibility = 'hidden';
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
          }
        }
      });
    });
  });
</script>
</body>
</html>
