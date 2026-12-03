<?php
declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/../../app/base_url.php';
$idsParam = trim((string) ($_GET['ids'] ?? ''));
$pdfUrl = PUBLIC_URL . '/pdf/pdf_selection.php?disposition=inline';
if ($idsParam !== '') $pdfUrl .= '&ids=' . rawurlencode($idsParam);
$recipeUrl = $_SESSION['last_list_url'] ?? (PUBLIC_URL . '/index.php');
$homeUrl = PUBLIC_URL . '/index.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Impression des recettes sélectionnées</title>
  <?php require __DIR__ . '/../ui/pwa_head.php'; ?>
  <style>
    html,
    body {
      margin: 0;
      height: 100%;
      background: #f4efe7;
      font-family: sans-serif;
    }

    .print-shell {
      display: grid;
      grid-template-rows: auto 1fr;
      height: 100%;
    }

    .print-bar {
      display: flex;
      gap: 12px;
      align-items: center;
      justify-content: space-between;
      padding: 12px 16px;
      background: #1f4638;
      color: #fff;
    }

    .print-bar-title {
      font-weight: 700;
      line-height: 1.25;
    }

    .print-actions {
      display: flex;
      flex-wrap: wrap;
      gap: 8px;
      justify-content: flex-end;
    }

    .print-bar button,
    .print-bar a {
      border: 0;
      border-radius: 10px;
      padding: 10px 14px;
      background: #fff3e3;
      color: #2d251d;
      font-weight: 700;
      text-decoration: none;
      cursor: pointer;
      white-space: nowrap;
    }

    .print-bar button {
      background: #c95b45;
      color: #fff;
    }

    iframe {
      width: 100%;
      height: 100%;
      border: 0;
      background: #fff;
    }

    .print-mobile-preview {
      display: none;
      padding: 28px 20px;
      text-align: center;
      color: #2d251d;
    }

    .print-shell.is-ios .print-mobile-preview { display: block; }
    .print-shell.is-ios iframe { display: none; }

    @media (max-width: 680px) {
      .print-bar {
        align-items: stretch;
        flex-direction: column;
      }

      .print-actions {
        justify-content: stretch;
      }

      .print-bar button,
      .print-bar a {
        flex: 1 1 auto;
        text-align: center;
      }
    }
  </style>
</head>
<body>
  <div class="print-shell">
    <div class="print-bar">
      <div class="print-bar-title">Aperçu de la sélection<br><small id="print-help">Sur iPhone ou iPad, choisissez « Imprimer » dans la feuille de partage.</small></div>
      <div class="print-actions">
        <button type="button" id="print-pdf">Imprimer</button>
        <a href="<?= htmlspecialchars($recipeUrl, ENT_QUOTES, 'UTF-8') ?>">← Retour aux résultats</a>
        <a href="<?= htmlspecialchars($homeUrl, ENT_QUOTES, 'UTF-8') ?>">Accueil des recettes</a>
        <a href="<?= htmlspecialchars($pdfUrl, ENT_QUOTES, 'UTF-8') ?>">Ouvrir PDF</a>
      </div>
    </div>
    <div class="print-mobile-preview">
      <p>Votre sélection est prête à être partagée ou imprimée.</p>
      <p>Utilisez les boutons ci-dessus pour revenir à votre carnet.</p>
    </div>
    <iframe
      id="pdf-frame"
      data-src="<?= htmlspecialchars($pdfUrl, ENT_QUOTES, 'UTF-8') ?>"
      title="PDF des recettes sélectionnées"
    ></iframe>
  </div>

  <?php require __DIR__ . '/../ui/brand_signature.php'; ?>
  <script>
    (function () {
      const frame = document.getElementById('pdf-frame');
      const printBtn = document.getElementById('print-pdf');
      const help = document.getElementById('print-help');
      const isAppleMobile = /iPhone|iPad|iPod/i.test(navigator.userAgent) ||
        (navigator.platform === 'MacIntel' && navigator.maxTouchPoints > 1);
      let pdfFile = null;
      const pdfUrl = frame.dataset.src;
      if (!isAppleMobile) frame.src = pdfUrl;

      if (isAppleMobile) {
        document.querySelector('.print-shell').classList.add('is-ios');
        printBtn.disabled = true;
        help.textContent = 'Préparation du PDF…';
        fetch(pdfUrl, { credentials: 'same-origin' })
          .then((response) => {
            if (!response.ok || !(response.headers.get('content-type') || '').toLowerCase().includes('application/pdf')) {
              throw new Error('PDF indisponible');
            }
            return response.blob();
          })
          .then((blob) => {
            pdfFile = new File([blob], 'selection-recettes.pdf', { type: 'application/pdf' });
            printBtn.disabled = false;
            help.textContent = 'Touchez Imprimer, puis choisissez « Imprimer » dans la feuille de partage.';
          })
          .catch(() => {
            help.textContent = 'Le PDF ne peut pas être préparé. Utilisez « Ouvrir PDF » pour vérifier la recette.';
          });
      }

      function printPdf() {
        if (isAppleMobile) {
          const shareData = { files: [pdfFile], title: 'Sélection de recettes' };
          if (!pdfFile || !navigator.share || !navigator.canShare || !navigator.canShare(shareData)) {
            help.textContent = 'Le partage du PDF n’est pas disponible sur cet appareil. Essayez « Ouvrir PDF ».';
            return;
          }
          // L'appel est direct pour conserver le geste utilisateur exigé par iOS.
          navigator.share(shareData).catch((error) => {
            if (error.name !== 'AbortError') {
              help.textContent = 'Le partage a échoué. Réessayez ou utilisez « Ouvrir PDF ».';
            }
          });
          return;
        }

        if (/Android/i.test(navigator.userAgent)) {
          window.location.href = pdfUrl;
          return;
        }

        try {
          if (!frame.contentWindow) throw new Error('PDF indisponible');
          frame.contentWindow.focus();
          frame.contentWindow.print();
        } catch (error) {
          window.location.href = pdfUrl;
        }
      }

      printBtn.addEventListener('click', printPdf);
    })();
  </script>
</body>
</html>
