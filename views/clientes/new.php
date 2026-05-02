<?php include 'views/layout/header.php'; ?>

<div class="card">
    <div class="top-links">
        <a href="index.php">🏠 Panel de Control</a>
        <a href="index.php?action=clientes">← Volver a lista</a>
    </div>

    <h1>➕ Crear Cliente</h1>

    <?php if (isset($_SESSION['error'])): ?>
        <div class="error-message"><?php echo htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?></div>
    <?php endif; ?>

    <form action="index.php?action=cliente_create" method="post" class="form">

            <div class="form-group">
                <label for="nombre">Nombre *</label>
                <input id="nombre" type="text" name="nombre" required>
            </div>

            <div class="form-group">
                <label for="telefono">Teléfono</label>
                <input id="telefono" type="text" name="telefono">
            </div>

            <div class="form-group">
                <label for="correo">Correo</label>
                <input id="correo" type="email" name="correo">
            </div>

            <button type="submit" class="btn">💾 Guardar Cliente</button>
        </form>
    </div>

<?php include 'views/layout/footer.php'; ?>