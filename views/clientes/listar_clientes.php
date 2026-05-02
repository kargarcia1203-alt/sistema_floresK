<?php include 'views/layout/header.php'; ?>

<div class="card">
    <h1>👥 Lista de Clientes</h1>
    <a class="btn" href="index.php?action=cliente_new">+ Crear Nuevo Cliente</a>

    <table>

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Teléfono</th>
                    <th>Correo</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>

            <tbody>

                <?php if (!empty($clientes)): ?>

                    <?php foreach($clientes as $cliente): ?>
                        <tr>
                            <td><?= htmlspecialchars($cliente['id_cliente'] ?? '') ?></td>
                            <td><?= htmlspecialchars($cliente['nombre'] ?? '') ?></td>
                            <td><?= htmlspecialchars($cliente['telefono'] ?? '') ?></td>
                            <td><?= htmlspecialchars($cliente['correo'] ?? '') ?></td>

                            <td>
                                <?php if($cliente['estado'] === '1' || $cliente['estado'] === 1): ?>
                                    <span class="status active">Activo</span>
                                <?php else: ?>
                                    <span class="status inactive">Inactivo</span>
                                <?php endif; ?>
                            </td>

                            <td>
                                <a class="action edit"
                                   href="index.php?action=cliente_edit&id=<?= urlencode($cliente['id_cliente']) ?>">
                                   Editar
                                </a>

                                <a class="action delete"
                                   href="index.php?action=cliente_delete&id=<?= urlencode($cliente['id_cliente']) ?>"
                                   onclick="return confirm('¿Seguro que deseas eliminar este cliente?')">
                                   Eliminar
                                </a>

                                <a class="action"
                                   href="index.php?action=cliente_toggle&id=<?= urlencode($cliente['id_cliente']) ?>">
                                   <?php if($cliente['estado'] === '1' || $cliente['estado'] === 1): ?>Desactivar<?php else: ?>Activar<?php endif; ?>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="6" style="text-align:center; padding:20px;">
                            No hay clientes registrados
                        </td>
                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

        <a class="footer-link" href="index.php">← Volver al inicio</a>
    </div>

<?php include 'views/layout/footer.php'; ?>