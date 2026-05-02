<?php include 'views/layout/header.php'; ?>

<div class="card">
    <div class="top-links">
        <a href="index.php">🏠 Panel</a>
        <a class="btn" href="index.php?action=direccion_new">+ Nueva Dirección</a>
    </div>

    <h1>📍 Direcciones de Entrega</h1>

        <table>

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Pedido</th>
                    <th>Dirección</th>
                    <th>Referencia</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>

            <tbody>

                <?php foreach($direcciones as $d): ?>

                <tr>
                    <td><?= htmlspecialchars($d['id_direccion']) ?></td>
                    <td>#<?= htmlspecialchars($d['id_pedido']) ?></td>
                    <td><?= htmlspecialchars($d['direccion']) ?></td>
                    <td><?= htmlspecialchars($d['referencia']) ?></td>
                    <td>
                        <?php if($d['estado'] == 1): ?>
                            <span class="status activo">Activo</span>
                        <?php else: ?>
                            <span class="status inactivo">Inactivo</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <a class="action edit"
                           href="index.php?action=direccion_edit&id=<?= urlencode($d['id_direccion']) ?>">
                           Editar
                        </a>

                        <?php if($d['estado'] == 1): ?>
                            <a class="action" href="index.php?action=direccion_toggle&id=<?= urlencode($d['id_direccion']) ?>" onclick="return confirm('¿Inactivar esta dirección?')">
                                Inactivar
                            </a>
                        <?php else: ?>
                            <a class="action" href="index.php?action=direccion_toggle&id=<?= urlencode($d['id_direccion']) ?>" onclick="return confirm('¿Activar esta dirección?')">
                                Activar
                            </a>
                        <?php endif; ?>

                        <a class="action delete"
                           href="index.php?action=direccion_delete&id=<?= urlencode($d['id_direccion']) ?>"
                           onclick="return confirm('¿Eliminar esta dirección?')">
                           Eliminar
                        </a>
                    </td>
                </tr>

                <?php endforeach; ?>

            </tbody>

        </table>

    </div>

<?php include 'views/layout/footer.php'; ?>