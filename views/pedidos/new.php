<?php include 'views/layout/header.php'; ?>

<div class="card form-card">
    <div class="top-links">
        <a href="index.php">🏠 Panel</a>
        <a href="index.php?action=pedidos">← Volver</a>
    </div>

    <h1>📦 Nuevo Pedido</h1>

    <form action="index.php?action=pedido_create" method="post" class="form">

            <label>Cliente</label>
            <select name="id_cliente" required>
                <option value="">-- Selecciona un cliente --</option>
                <?php foreach($clientes as $c): ?>
                    <option value="<?= $c['id_cliente'] ?>">
                        <?= $c['nombre'] ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <button type="submit" class="btn">💾 Crear Pedido</button>

        </form>

    </div>

<?php include 'views/layout/footer.php'; ?>