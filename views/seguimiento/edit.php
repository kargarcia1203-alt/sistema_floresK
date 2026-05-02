<?php include 'views/layout/header.php'; ?>

<style>
body{
    margin:0;
    font-family: Arial, sans-serif;
    background:#f4f6f9;
}

/* CONTENEDOR */
.container{
    max-width:500px;
    margin:50px auto;
}

/* CARD */
.card{
    background:white;
    padding:25px;
    border-radius:12px;
    box-shadow:0 5px 20px rgba(0,0,0,0.1);
}

/* TITULO */
h1{
    text-align:center;
    margin-bottom:20px;
    color:#333;
}

/* LABEL */
label{
    font-size:14px;
    color:#555;
    display:block;
    margin-top:12px;
}

/* INPUTS */
input{
    width:100%;
    padding:10px;
    margin-top:5px;
    border:1px solid #ccc;
    border-radius:8px;
    outline:none;
    transition:0.3s;
}

input:focus{
    border-color:#2a5298;
    box-shadow:0 0 5px rgba(42,82,152,0.3);
}

/* BOTON */
button{
    width:100%;
    margin-top:20px;
    padding:12px;
    border:none;
    border-radius:8px;
    background:#2a5298;
    color:white;
    font-size:16px;
    cursor:pointer;
    transition:0.3s;
}

button:hover{
    background:#1e3c72;
}

/* INPUT OCULTO */
input[type="hidden"]{
    display:none;
}
</style>

<div class="container">

    <div class="card">

        <div class="top-links">
            <a href="index.php">🏠 Panel</a>
            <a href="index.php?action=seguimiento">← Volver</a>
        </div>

        <h1>📍 Editar Seguimiento</h1>

        <form action="index.php?action=seguimiento_update" method="post">

            <input type="hidden" name="id_seguimiento" value="<?= htmlspecialchars($seguimiento['id_seguimiento']) ?>">

            <label>Pedido</label>
            <select name="id_pedido" required>
                <option value="">-- Selecciona un pedido --</option>
                <?php foreach($pedidos as $p): ?>
                    <option value="<?= $p['id_pedido'] ?>" 
                        <?= ($p['id_pedido'] == $seguimiento['id_pedido']) ? 'selected' : '' ?>>
                        Pedido #<?= $p['id_pedido'] ?> - Cliente: <?= htmlspecialchars($p['cliente'] ?? 'Sin cliente') ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label>Estado</label>
            <select name="estado" required>
                <option value="">-- Selecciona estado --</option>
                <option value="P" <?= ($seguimiento['estado_codigo'] ?? '') === 'P' ? 'selected' : '' ?>>Pendiente</option>
                <option value="R" <?= ($seguimiento['estado_codigo'] ?? '') === 'R' ? 'selected' : '' ?>>Preparando</option>
                <option value="T" <?= ($seguimiento['estado_codigo'] ?? '') === 'T' ? 'selected' : '' ?>>Transitado</option>
                <option value="E" <?= ($seguimiento['estado_codigo'] ?? '') === 'E' ? 'selected' : '' ?>>Entregado</option>
                <option value="C" <?= ($seguimiento['estado_codigo'] ?? '') === 'C' ? 'selected' : '' ?>>Cancelado</option>
            </select>

            <label>Ubicación</label>
            <input type="text" name="ubicacion" value="<?= htmlspecialchars($seguimiento['ubicacion']) ?>">

            <button type="submit">💾 Actualizar Seguimiento</button>

        </form>

    </div>

<?php include 'views/layout/footer.php'; ?>