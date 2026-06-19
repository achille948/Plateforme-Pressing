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
</script>
</body>
</html>
