<?php include 'views/layout/header.php'; ?>

<div class="card form-card">
    <div class="top-links">
        <a href="index.php">🏠 Panel</a>
        <a href="index.php?action=direccion">← Volver</a>
    </div>

    <h1>📍 Nueva Dirección</h1>

    <form action="index.php?action=direccion_create" method="post" class="form">

            <label>Pedido</label>
            <select name="id_pedido" required>
                <option value="">-- Selecciona un pedido --</option>
                <?php foreach($pedidos as $p): ?>
                    <option value="<?= htmlspecialchars($p['id_pedido']) ?>">
                        Pedido #<?= htmlspecialchars($p['id_pedido']) ?> - Cliente: <?= htmlspecialchars($p['cliente'] ?? 'Sin cliente') ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label>Dirección</label>
            <input type="text" name="direccion" required>

            <label>Referencia</label>
            <input type="text" name="referencia">

            <button type="submit" class="btn">💾 Guardar Dirección</button>

        </form>

    </div>

<?php include 'views/layout/footer.php'; ?>