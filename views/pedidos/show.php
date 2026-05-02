<?php include __DIR__ . '/../layout/header.php'; ?>

<link rel="stylesheet" href="CSS/pedidos.css">

<div class="container">

<?php
$pedido = $data['pedido'];
$detalle = $data['detalle'];
?>

<div class="card">

    <div class="header">
        <h2>📦 Pedido #<?= $pedido['id_pedido'] ?></h2>

        <span class="status <?= strtolower($pedido['estado_codigo'] ?? 'pendiente') ?>">
            <?= htmlspecialchars($pedido['estado_nombre'] ?? 'Sin estado') ?>
        </span>
    </div>

    <p><strong>Cliente:</strong> <?= htmlspecialchars($pedido['cliente'] ?? 'Sin cliente') ?></p>
    <p><strong>Fecha:</strong> <?= htmlspecialchars($pedido['fecha_pedido'] ?? 'N/A') ?></p>

</div>

<div class="card">

    <h3>🌸 Detalle del pedido</h3>
    
    <?php if (empty($detalle)): ?>
        <p>No hay productos en este pedido.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Producto</th>
                    <th>Cantidad</th>
                    <th>Precio</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($detalle as $d): ?>
                <tr>
                    <td><?= htmlspecialchars($d['nombre']) ?></td>
                    <td><?= htmlspecialchars($d['cantidad']) ?></td>
                    <td>$<?= number_format($d['precio'], 2) ?></td>
                    <td>$<?= number_format($d['subtotal'], 2) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

    <div class="resumen">
        <span>Total estimado:</span>
        <span>$<?= number_format($data['total'], 2) ?></span>
    </div>

</div>

</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>