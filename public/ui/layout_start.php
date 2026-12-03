<?php



$bodyClass = $bodyClass ?? '';
$pageTitle = $pageTitle ?? 'Mémoire de Saveurs';
$page = $page ?? '';
$view = $view ?? 'list';
$recetteId = $recetteId ?? null;
?>
<?php
// Définition de PUBLIC_URL/BASE_URL (pour liens relatifs) si non défini
// On cherche app/base_url.php à partir du dossier public/ui (deux niveaux au-dessus)
@require_once __DIR__ . '/../../app/base_url.php';

$stylePath = realpath(__DIR__ . '/../assets/css/style.css');
$favorisStylePath = realpath(__DIR__ . '/../assets/css/favoris.css');
$styleVersion = $stylePath && is_file($stylePath) ? (string) filemtime($stylePath) : '1';
$favorisStyleVersion = $favorisStylePath && is_file($favorisStylePath) ? (string) filemtime($favorisStylePath) : '1';
?>
<!DOCTYPE html>
<html lang="fr">
	<?php if (!empty($useBootstrap)): ?>
  <!-- Bootstrap CSS -->
  <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    rel="stylesheet">

  <!-- Bootstrap JS (optionnel mais utile pour modals, tabs, etc.) -->
  <script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
    defer></script>
<?php endif; ?>

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($pageTitle) ?></title>
  <?php require __DIR__ . '/pwa_head.php'; ?>
  <link rel="stylesheet" href="<?= PUBLIC_URL ?>/assets/css/style.css?v=<?= rawurlencode($styleVersion) ?>">
  <!-- Styles spécifiques pour les icônes de favoris (étoiles) -->
  <link rel="stylesheet" href="<?= PUBLIC_URL ?>/assets/css/favoris.css?v=<?= rawurlencode($favorisStyleVersion) ?>">
  <script>
    window.APP_BASE_URL = <?= json_encode(PUBLIC_URL) ?>;
  </script>
</head>
<body class="<?= htmlspecialchars($bodyClass) ?>">
<?php require __DIR__ . '/header.php'; ?>

<?php if (in_array($page, ['edit', 'liste_courses', 'import', 'admin-users', 'admin-settings', 'tutorial'], true)): ?>
<nav class="app-return-nav" aria-label="Navigation de retour">
  <?php if ($page === 'edit' && $recetteId): ?>
    <a class="recipe-return__link" href="<?= PUBLIC_URL ?>/recette.php?id=<?= (int) $recetteId ?>">← Retour à la recette</a>
  <?php endif; ?>
  <a class="recipe-return__link" href="<?= htmlspecialchars($lastListUrl, ENT_QUOTES, 'UTF-8') ?>">← Retour aux recettes</a>
</nav>
<?php endif; ?>
