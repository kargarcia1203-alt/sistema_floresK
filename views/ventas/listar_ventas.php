<?php include 'views/layout/header.php'; ?>

<div class="card">
    <div class="top-links">
        <a class="btn" style="color: white;" href="index.php?action=venta_new">➕ Nueva Venta</a>
        <a href="index.php">🏠 Panel</a>
    </div>

    <h1>💰 Lista de Ventas</h1>

    <?php if (isset($_SESSION['success'])): ?>
        <div style="background:#d4edda; color:#155724; padding:10px; border-radius:5px; margin-bottom:15px; border:1px solid #c3e6cb;">
            <?php echo htmlspecialchars($_SESSION['success']); unset($_SESSION['success']); ?>
        </div>
    <?php endif; ?>

    <table>

<thead>
<tr>
    <th>ID</th>
    <th>Pedido</th>
    <th>Cliente</th>
    <th>Total</th>
    <th>Fecha</th>
    <th>Estado</th>
    <th>Acciones</th>
</tr>
</thead>

<tbody>

<?php foreach($ventas as $v): ?>

<tr>
    <td>#<?= $v['id_venta'] ?></td>
    <td>#<?= $v['id_pedido'] ?></td>
    <td><?= htmlspecialchars($v['cliente'] ?? '-') ?></td>
    <td>$<?= $v['total'] ?></td>
    <td><?= $v['fecha'] ?></td>
    <td>
        <?php if($v['estado'] === 'Activa'): ?>
            <span class="status activo">Activa</span>
        <?php elseif($v['estado'] === 'Anulada'): ?>
            <span class="status cancelado">Anulada</span>
        <?php else: ?>
            <span class="status pendiente"><?= htmlspecialchars($v['estado']) ?></span>
        <?php endif; ?>
    </td>
    <td>
        <a class="action edit" href="index.php?action=venta_edit&id=<?= urlencode($v['id_venta']) ?>">Editar</a>
        <a class="action" href="index.php?action=venta_show&id=<?= urlencode($v['id_venta']) ?>">Detalle</a>
        <?php if($v['estado'] !== 'Anulada'): ?>
            <a class="action" href="index.php?action=venta_status&id=<?= urlencode($v['id_venta']) ?>&estado=Anulada" onclick="return confirm('¿Anular esta venta?')">Anular</a>
        <?php else: ?>
            <a class="action" href="index.php?action=venta_status&id=<?= urlencode($v['id_venta']) ?>&estado=Activa" onclick="return confirm('¿Reactivar esta venta?')">Reactivar</a>
        <?php endif; ?>
        <a class="action delete" href="index.php?action=venta_delete&id=<?= urlencode($v['id_venta']) ?>" onclick="return confirm('¿Eliminar definitivamente esta venta?')">Eliminar</a>
    </td>
</tr>

<?php endforeach; ?>

</tbody>

</table>

</div>

<?php include 'views/layout/footer.php'; ?>