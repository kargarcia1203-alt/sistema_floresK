<?php include 'views/layout/header.php'; ?>

<div class="card form-card">
    <div class="top-links">
        <a href="index.php?action=ventas">← Volver</a>
        <a href="index.php">🏠 Panel</a>
    </div>

    <h1>💰 Nueva Venta</h1>

    <form action="index.php?action=venta_create" method="post" class="form">

        <div class="form-group">
            <label for="id_pedido">Pedido</label>
            <select id="id_pedido" name="id_pedido" required>
                <?php foreach($pedidos as $p): ?>
                    <option value="<?= $p['id_pedido'] ?>">Pedido #<?= $p['id_pedido'] ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <h3>Productos</h3>

        <table>
<thead>
<tr>
    <th>Producto</th>
    <th>Precio</th>
    <th>Cantidad</th>
</tr>
</thead>

<tbody>

<?php foreach($productos as $i => $prod): ?>

<tr>
    <td><?= $prod['nombre'] ?></td>
    <td>$<?= $prod['precio_base'] ?></td>
    <td>
        <input type="number" name="productos[<?= $i ?>][cantidad]" value="0">

        <input type="hidden" name="productos[<?= $i ?>][id_tipo]" value="<?= $prod['id_tipo'] ?>">

        <input type="hidden" name="productos[<?= $i ?>][precio]" value="<?= $prod['precio_base'] ?>">
    </td>
</tr>

<?php endforeach; ?>

</tbody>
</table>

        <button type="submit" class="btn">💾 Guardar Venta</button>

    </form>
</div>

<?php include 'views/layout/footer.php'; ?>