<?php include 'views/layout/header.php'; ?>

<style>
body{
    margin:0;
    font-family: Arial, sans-serif;
    background:#f4f6f9;
}

.container{
    max-width:1100px;
    margin:40px auto;
}

.card{
    background:white;
    padding:20px;
    border-radius:12px;
    box-shadow:0 5px 20px rgba(0,0,0,0.1);
}

h1{
    margin-bottom:15px;
    color:#333;
}

.btn{
    display:inline-block;
    padding:10px 15px;
    background:#2a5298;
    color:white !important;
    text-decoration:none;
    border-radius:8px;
    margin-bottom:15px;
    transition:0.3s;
}

.btn:hover{
    background:#1e3c72;
}

table{
    width:100%;
    border-collapse:collapse;
    border-radius:10px;
    overflow:hidden;
}

thead{
    background:#2a5298;
    color:white;
}

th, td{
    padding:12px;
    text-align:left;
    border-bottom:1px solid #e5e7eb;
}

tr:hover{
    background:#f1f5f9;
}

a.action{
    padding:6px 10px;
    border-radius:6px;
    text-decoration:none;
    font-size:13px;
    color:white;
    margin-right:5px;
}

.edit{
    background:#f59e0b;
}

.delete{
    background:#ef4444;
}

.edit:hover{
    background:#d97706;
}

.delete:hover{
    background:#dc2626;
}

.status{
    padding:4px 8px;
    border-radius:6px;
    font-size:12px;
    color:white;
}

.pendiente{
    background:#facc15;
    color:#000;
}

.proceso{
    background:#f59e0b;
    color:#000;
}

.transito{
    background:#3b82f6;
}

.entregado{
    background:#22c55e;
}

.cancelado{
    background:#ef4444;
}
</style>

<div class="container">

    <div class="card">
    <div class="top-links">
        <a href="index.php">🏠 Panel</a>
        <a class="btn" href="index.php?action=seguimiento_new">+ Nuevo Seguimiento</a>
    </div>

        <h1>🚚 Seguimiento de Pedidos</h1>

        <table>

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Pedido</th>
                    <th>Fecha</th>
                    <th>Estado</th>
                    <th>Ubicación</th>
                    <th>Acciones</th>
                </tr>
            </thead>

            <tbody>

                <?php foreach($seguimientos as $s): ?>

                <tr>
                    <td>#<?= htmlspecialchars($s['id_seguimiento']) ?></td>
                    <td>#<?= htmlspecialchars($s['id_pedido']) ?></td>
                    <td><?= htmlspecialchars($s['fecha']) ?></td>

                    <td>
                        <?php if($s['estado']=='Pendiente'): ?>
                            <span class="status pendiente">Pendiente</span>
                        <?php elseif($s['estado']=='En proceso'): ?>
                            <span class="status proceso">En proceso</span>
                        <?php elseif($s['estado']=='En tránsito'): ?>
                            <span class="status transito">En tránsito</span>
                        <?php elseif($s['estado']=='Entregado'): ?>
                            <span class="status entregado">Entregado</span>
                        <?php elseif($s['estado']=='Cancelado'): ?>
                            <span class="status cancelado">Cancelado</span>
                        <?php else: ?>
                            <span class="status pendiente"><?= htmlspecialchars($s['estado']) ?></span>
                        <?php endif; ?>
                    </td>

                    <td><?= htmlspecialchars($s['ubicacion']) ?></td>

                    <td>
                        <a class="action edit"
                           href="index.php?action=seguimiento_edit&id=<?= urlencode($s['id_seguimiento']) ?>">
                           Editar
                        </a>

                        <a class="action delete"
                           href="index.php?action=seguimiento_delete&id=<?= urlencode($s['id_seguimiento']) ?>"
                           onclick="return confirm('¿Eliminar este seguimiento?')">
                           Eliminar
                        </a>
                    </td>

                </tr>

                <?php endforeach; ?>

            </tbody>

        </table>

    </div>

<?php include 'views/layout/footer.php'; ?>