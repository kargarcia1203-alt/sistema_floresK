<?php include 'views/layout/header.php'; ?>

<div class="container">

    <div class="card">

        <h1>🧾 Detalle de Venta</h1>

        <div class="top-links">
            <a href="index.php?action=ventas">← Volver a Ventas</a>
            <a href="index.php">🏠 Panel</a>
        </div>

        <p><strong>Venta:</strong> #<?= htmlspecialchars($venta['id_venta']) ?></p>
        <p><strong>Pedido:</strong> #<?= htmlspecialchars($venta['id_pedido']) ?></p>
        <p><strong>Cliente:</strong> <?= htmlspecialchars($venta['cliente'] ?? 'Sin cliente') ?></p>
        <p><strong>Fecha:</strong> <?= htmlspecialchars($venta['fecha']) ?></p>
        <p><strong>Estado:</strong> <?= htmlspecialchars($venta['estado'] ?? 'N/A') ?></p>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Producto</th>
                    <th>Cantidad</th>
                    <th>Precio</th>
                    <th>Subtotal</th>
                </tr>
            </thead>

            <tbody>

                <?php $total = 0; ?>

                <?php foreach($detalles as $d): 
                    $subtotal = $d['cantidad'] * $d['precio'];
                    $total += $subtotal;
                ?>

                <tr>
                    <td><?= htmlspecialchars($d['id_detalle']) ?></td>
                    <td><?= htmlspecialchars($d['nombre']) ?></td>
                    <td><?= htmlspecialchars($d['cantidad']) ?></td>
                    <td>$<?= htmlspecialchars(number_format($d['precio'],2)) ?></td>
                    <td>$<?= htmlspecialchars(number_format($subtotal,2)) ?></td>
                </tr>

                <?php endforeach; ?>

                <tr class="total-row">
                    <td colspan="4">💰 TOTAL</td>
                    <td>$<?= htmlspecialchars(number_format($total,2)) ?></td>
                </tr>

            </tbody>

        </table>

    </div>

</div>

<?php include 'views/layout/footer.php'; ?>