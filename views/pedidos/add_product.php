<?php include 'views/layout/header.php'; ?>

<div class="card form-card">
    <div class="top-links">
        <a href="index.php">🏠 Panel</a>
        <a href="index.php?action=pedido_edit&id=<?= $id_pedido ?>">← Volver a Pedido</a>
    </div>

    <h1>🌸 Agregar Producto al Pedido #<?= $id_pedido ?></h1>

    <form action="index.php?action=pedido_add_product" method="post">
        <input type="hidden" name="id_pedido" value="<?= $id_pedido ?>">

        <div class="form-group">
            <label for="id_tipo">Tipo de Arreglo *</label>
            <select id="id_tipo" name="id_tipo" required>
                <option value="">-- Selecciona un producto --</option>
                <?php 
                require_once __DIR__ . '/../../models/TipoArregloModel.php';
                require_once __DIR__ . '/../../models/Conexion.php';
                $tipoModel = new TipoArregloModel((new Conexion())->conectar());
                $productos = $tipoModel->getAll();
                foreach($productos as $p): 
                ?>
                    <option value="<?= $p['id_tipo'] ?>">
                        <?= $p['nombre'] ?> - $<?= number_format($p['precio_base'], 2) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="cantidad">Cantidad *</label>
            <input id="cantidad" type="number" name="cantidad" min="1" value="1" required>
        </div>

        <div class="form-group">
            <label for="precio">Precio *</label>
            <input id="precio" type="number" name="precio" step="0.01" min="0" required>
        </div>

        <button type="submit" class="btn">✅ Agregar Producto</button>
    </form>

</div>

<?php include 'views/layout/footer.php'; ?>
