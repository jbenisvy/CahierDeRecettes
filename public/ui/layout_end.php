<?php if (in_array($page, ['import', 'liste_courses'], true)): ?>
  <script src="<?= PUBLIC_URL ?>/assets/js/main.js"></script>
<?php endif; ?>

<?php if ($page === 'liste'): ?>
  <script src="<?= PUBLIC_URL ?>/assets/js/liste.js?v=1"></script>
  <script src="<?= PUBLIC_URL ?>/assets/js/favoris.js?v=2"></script>
  <script src="<?= PUBLIC_URL ?>/assets/js/selection.js?v=1"></script>
<?php endif; ?>

<?php if ($page === 'gallery'): ?>
  <script src="<?= PUBLIC_URL ?>/assets/js/gallery.js?v=1"></script>
  <script src="<?= PUBLIC_URL ?>/assets/js/favoris.js?v=2"></script>
  <script src="<?= PUBLIC_URL ?>/assets/js/selection.js?v=1"></script>
<?php endif; ?>

<?php if ($page === 'liste_courses'): ?>
  <script src="<?= PUBLIC_URL ?>/assets/js/liste_courses.js?v=1"></script>
<?php endif; ?>
