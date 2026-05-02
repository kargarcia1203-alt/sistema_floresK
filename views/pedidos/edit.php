<?php include 'views/layout/header.php'; ?>

<div class="card form-card">
    <div class="top-links">
        <a href="index.php">🏠 Panel</a>
        <a href="index.php?action=pedidos">← Volver</a>
    </div>

    <h1>✏️ Editar Pedido #<?= $pedido['id_pedido'] ?></h1>

    <?php if(empty($pedido)): ?>

            <div class="alert">No se encontró el pedido.</div>

        <?php else: ?>

        <form action="index.php?action=pedido_update" method="post">

            <input type="hidden" name="id_pedido" value="<?= $pedido['id_pedido'] ?>">

            <div class="form-group">
                <label>Cliente</label>
                <select name="id_cliente" required>
                    <?php foreach($clientes as $c): ?>
                        <option value="<?= $c['id_cliente'] ?>"
                            <?= ($c['id_cliente'] == $pedido['id_cliente']) ? 'selected' : '' ?>>
                            <?= $c['nombre'] ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label>Estado del pedido</label>
                <select name="estado" required>
                    <option value="P" <?= ($pedido['estado_codigo'] ?? '') === 'P' ? 'selected' : '' ?>>Pendiente</option>
                    <option value="R" <?= ($pedido['estado_codigo'] ?? '') === 'R' ? 'selected' : '' ?>>Preparando</option>
                    <option value="T" <?= ($pedido['estado_codigo'] ?? '') === 'T' ? 'selected' : '' ?>>Transitado</option>
                    <option value="E" <?= ($pedido['estado_codigo'] ?? '') === 'E' ? 'selected' : '' ?>>Entregado</option>
                    <option value="C" <?= ($pedido['estado_codigo'] ?? '') === 'C' ? 'selected' : '' ?>>Cancelado</option>
                </select>
            </div>

            <h3>📦 Productos en el Pedido</h3>

            <?php if (!empty($detalles) && is_array($detalles)): ?>
            <table>
                <thead>
                    <tr>
                        <th>Producto</th>
                        <th>Descripción</th>
                        <th>Cantidad</th>
                        <th>Precio</th>
                        <th>Subtotal</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($detalles as $d): ?>
                    <tr>
                        <td><strong><?= htmlspecialchars($d['nombre'] ?? 'Sin nombre') ?></strong></td>
                        <td><?= htmlspecialchars($d['descripcion'] ?? '-') ?></td>
                        <td><?= intval($d['cantidad'] ?? 0) ?></td>
                        <td>$<?= number_format(floatval($d['precio'] ?? 0), 2) ?></td>
                        <td><strong>$<?= number_format(floatval($d['subtotal'] ?? 0), 2) ?></strong></td>
                        <td>
                            <a href="index.php?action=pedido_delete_detail&id=<?= $d['id_detalle'] ?>&pedido=<?= $pedido['id_pedido'] ?>" 
                               class="btn-small delete" onclick="return confirm('¿Eliminar este producto?')">🗑</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <?php else: ?>
            <p style="color: #999;">No hay productos agregados a este pedido aún.</p>
            <?php endif; ?>

            <div style="margin-top: 20px; display: flex; gap: 10px;">
                <button type="submit" class="btn">💾 Guardar cambios</button>
                <a href="index.php?action=pedido_add_product_form&id=<?= $pedido['id_pedido'] ?>" class="btn">➕ Agregar Producto</a>
            </div>

        </form>

        <?php endif; ?>

</div>

<?php include 'views/layout/footer.php'; ?>