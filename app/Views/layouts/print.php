<?php
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle ?? 'Impresión') ?> · SIGETEX</title>
    <link rel="stylesheet" href="assets/css/app.css">
</head>
<body style="background:#fff">
<div class="print-toolbar">
    <strong>SIGETEX · Etiquetas de insumos</strong>
    <span style="opacity:.75;font-size:.75rem">Cada etiqueta incluye el código interno y su código QR para el lector del almacén.</span>
    <button class="btn-print" style="margin-left:auto" onclick="window.print()">Imprimir</button>
    <button class="btn-print" onclick="window.close()">Cerrar</button>
</div>
<div style="padding: 22px">
    <?= $content ?>
</div>
<script src="assets/js/qrcode.js"></script>
<script>
    document.querySelectorAll('[data-qr]').forEach(function (node) {
        var qr = qrcode(0, 'M');
        qr.addData(node.getAttribute('data-qr'));
        qr.make();
        node.innerHTML = qr.createSvgTag({ cellSize: 3, margin: 2 });
    });
</script>
</body>
</html>
