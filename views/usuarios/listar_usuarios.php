<?php include 'views/layout/header.php'; ?>

<div class="card">
    <h1>👤 Usuarios</h1>
    <a class="btn" href="index.php?action=usuario_new">+ Crear Usuario</a>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Código</th>
                <th>Nombre</th>
                <th>Username</th>
                <th>Rol</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
        <?php if(!empty($usuarios)): ?>
            <?php foreach($usuarios as $user): ?>
            <tr>
                <td>#<?= htmlspecialchars($user['id_usuario']); ?></td>
                <td><?= htmlspecialchars($user['codigo']); ?></td>
                <td><?= htmlspecialchars($user['nombre']); ?></td>
                <td><?= htmlspecialchars($user['username']); ?></td>
                <td><?= htmlspecialchars($user['rol'] ?? 'Sin rol'); ?></td>
                <td>
                    <?php if($user['estado'] === 'A' || $user['estado'] === '1' || $user['estado'] === 1): ?>
                        <span class="status active">Activo</span>
                    <?php else: ?>
                        <span class="status inactive">Inactivo</span>
                    <?php endif; ?>
                </td>
                <td>
                    <a class="action edit" href="index.php?action=usuario_edit&id=<?= urlencode($user['id_usuario']); ?>">Editar</a>
                    <a class="action delete" href="index.php?action=usuario_delete&id=<?= urlencode($user['id_usuario']); ?>" onclick="return confirm('¿Eliminar este usuario?')">Eliminar</a>
                    <a class="action" href="index.php?action=usuario_toggle&id=<?= urlencode($user['id_usuario']); ?>">
                        <?php if($user['estado'] === 'A' || $user['estado'] === '1' || $user['estado'] === 1): ?>Desactivar<?php else: ?>Activar<?php endif; ?>
                    </a>
                </td>
            </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="7" class="table-empty">No hay usuarios registrados</td>
            </tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include 'views/layout/footer.php'; ?>