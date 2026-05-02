<?php include 'views/layout/header.php'; ?>

<div class="card form-card">
    <div class="top-links">
        <a href="index.php?action=ventas">← Volver</a>
        <a href="index.php">🏠 Panel</a>
    </div>

    <h1>💰 Editar Venta</h1>

    <form action="index.php?action=venta_update" method="post" class="form">

<input type="hidden" name="id_venta" value="<?= $venta['id_venta'] ?>">

        <div class="form-group">
            <label>Cliente</label>
            <input type="text" value="<?= htmlspecialchars($venta['cliente'] ?? 'N/A') ?>" disabled>
            <input type="hidden" name="id_cliente" value="<?= htmlspecialchars($venta['id_cliente'] ?? '') ?>">
        </div>

        <div class="form-group">
            <label for="fecha">Fecha</label>
            <input id="fecha" type="date" name="fecha" value="<?= htmlspecialchars($venta['fecha']) ?>" required>
        </div>

        <div class="form-group">
            <label for="total">Total</label>
            <input id="total" type="number" name="total" value="<?= htmlspecialchars($venta['total']) ?>" required>
        </div>

        <div class="form-group">
            <label for="estado">Estado</label>
            <select id="estado" name="estado" required>
                <option value="Activa" <?= ($venta['estado'] ?? '') === 'Activa' ? 'selected' : '' ?>>Activa</option>
                <option value="Anulada" <?= ($venta['estado'] ?? '') === 'Anulada' ? 'selected' : '' ?>>Anulada</option>
            </select>
        </div>

        <button type="submit" class="btn" style="color: white;">Actualizar</button>

</form>

</div>

<?php include 'views/layout/footer.php'; ?>