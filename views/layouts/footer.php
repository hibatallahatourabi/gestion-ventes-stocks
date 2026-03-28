<?php
/**
 * layouts/footer.php
 * Ferme les balises ouvertes par header.php
 */
?>
    </main><!-- /.page-body -->
  </div><!-- /.main-content -->
</div><!-- /.app-layout -->

<script src="<?= $assets ?>js/main.js"></script>
<?php if (!empty($extraJs)): ?>
  <script src="<?= $assets ?>js/<?= $extraJs ?>"></script>
<?php endif; ?>
<?php if (!empty($inlineJs)): ?>
  <script><?= $inlineJs ?></script>
<?php endif; ?>
</body>
</html>
