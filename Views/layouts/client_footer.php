      </div><!-- /.p-4 content -->
    </div><!-- /.flex-grow-1 -->
  </div><!-- /.d-flex -->
</div><!-- /.container-fluid -->

<script src="<?= $root ?>/assets/js/jquery.min.js"></script>
<script src="<?= $root ?>/assets/js/popper.min.js"></script>
<script src="<?= $root ?>/assets/js/bootstrap.min.js"></script>
<script>
  const _todayEl = document.getElementById('client-today');
  if (_todayEl) {
    _todayEl.textContent = new Date().toLocaleDateString('fr-FR', {
      weekday:'long', year:'numeric', month:'long', day:'numeric'
    });
  }
</script>
<?php if (!empty($extraScripts)) echo $extraScripts; ?>
</body>
</html>
