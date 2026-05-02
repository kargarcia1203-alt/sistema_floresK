<?php include 'views/layout/header.php'; ?>

<div class="card">
    <div class="top-links">
        <a href="index.php">🏠 Panel</a>
        <a class="btn" style="color: white;" href="index.php?action=pedido_new">+ Nuevo Pedido</a>
    </div>

    <h1>📦 Pedidos</h1>

    <?php if (isset($_SESSION['success'])): ?>
        <div style="background:#d4edda; color:#155724; padding:10px; border-radius:5px; margin-bottom:15px; border:1px solid #c3e6cb;">
            <?php echo htmlspecialchars($_SESSION['success']); unset($_SESSION['success']); ?>
        </div>
    <?php endif; ?>

        <table>

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Cliente</th>
                    <th>Fecha</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>

            <tbody>

                <?php foreach($pedidos as $p): ?>

                <tr>
                    <td>#<?= $p['id_pedido'] ?></td>
                    <td><?= $p['cliente'] ?></td>
                    <td><?= $p['fecha_pedido'] ?></td>

                    <td>
                        <?php if($p['estado']=='Pendiente'): ?>
                            <span class="status pendiente">Pendiente</span>
                        <?php elseif($p['estado']=='En proceso'): ?>
                            <span class="status proceso">En proceso</span>
                        <?php elseif($p['estado']=='En tránsito'): ?>
                            <span class="status transito">En tránsito</span>
                        <?php elseif($p['estado']=='Entregado'): ?>
                            <span class="status entregado">Entregado</span>
                        <?php elseif($p['estado']=='Cancelado'): ?>
                            <span class="status cancelado">Cancelado</span>
                        <?php else: ?>
                            <span class="status pendiente"><?= htmlspecialchars($p['estado']) ?></span>
                        <?php endif; ?>
                    </td>

                    <td>
                        <a class="action edit"
                           href="index.php?action=pedido_edit&id=<?= $p['id_pedido'] ?>">
                           Editar
                        </a>

                        <?php if($p['estado'] !== 'Cancelado' && $p['estado'] !== 'Entregado'): ?>
                            <a class="action" href="index.php?action=pedido_status&id=<?= $p['id_pedido'] ?>&estado=I" onclick="return confirm('¿Cancelar este pedido?')">
                                Cancelar
                            </a>
                        <?php endif; ?>

                        <a class="action delete"
                           href="index.php?action=pedido_delete&id=<?= $p['id_pedido'] ?>"
                           onclick="return confirm('¿Eliminar permanentemente este pedido?')">
                           Eliminar
                        </a>
                    </td>

                </tr>

                <?php endforeach; ?>

            </tbody>

        </table>

    </div>

<?php include 'views/layout/footer.php'; ?>