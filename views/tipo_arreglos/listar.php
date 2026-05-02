<?php include 'views/layout/header.php'; ?>

<div class="card">
    <h1>🌸 Tipo de Arreglos</h1>
    <a class="btn" href="index.php?action=tipo_new">+ Nuevo Tipo</a>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Descripción</th>
                <th>Precio</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($tipos as $t): ?>
            <tr>
                <td>#<?= htmlspecialchars($t['id_tipo']) ?></td>
                <td><?= htmlspecialchars($t['nombre']) ?></td>
                <td><?= htmlspecialchars($t['descripcion']) ?></td>
                <td>$<?= number_format(floatval($t['precio_base'] ?? 0), 2, ',', '.') ?></td>
                <td>
                    <?php if(intval($t['estado']) === 1): ?>
                        <span class="status active">Activo</span>
                    <?php else: ?>
                        <span class="status inactive">Inactivo</span>
                    <?php endif; ?>
                </td>
                <td>
                    <a class="action edit" href="index.php?action=tipo_edit&id=<?= urlencode($t['id_tipo']) ?>">Editar</a>
                    <?php if (intval($t['estado']) === 1): ?>
                        <a class="action" href="index.php?action=tipo_toggle&id=<?= urlencode($t['id_tipo']) ?>&estado=0" onclick="return confirm('¿Inactivar este tipo?')">Inactivar</a>
                    <?php else: ?>
                        <a class="action" href="index.php?action=tipo_toggle&id=<?= urlencode($t['id_tipo']) ?>&estado=1" onclick="return confirm('¿Activar este tipo?')">Activar</a>
                    <?php endif; ?>
                    <a class="action delete" href="index.php?action=tipo_delete&id=<?= urlencode($t['id_tipo']) ?>" onclick="return confirm('¿Eliminar este tipo?')">Eliminar</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include 'views/layout/footer.php'; ?>