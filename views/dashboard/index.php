<?php
include __DIR__ . '/../layout/header.php';
?>

<link rel="stylesheet" href="CSS/dashboard.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<div class="content-wrapper">

    <!-- HEADER -->
    <div class="header">
        <h2>🌸 Dashboard Florería</h2>
        <p>Control completo del negocio en tiempo real</p>
    </div>

    <!-- KPI -->
    <div class="kpi-grid">

        <div class="kpi">
            <div>
                <h6>Usuarios</h6>
                <h2><?= $totalUsuarios ?? 0 ?></h2>
            </div>
            <div class="icon blue">👤</div>
        </div>

        <div class="kpi">
            <div>
                <h6>Clientes</h6>
                <h2><?= $totalClientes ?? 0 ?></h2>
            </div>
            <div class="icon green">🧑</div>
        </div>

        <div class="kpi">
            <div>
                <h6>Ventas</h6>
                <h2><?= $totalVentas ?? 0 ?></h2>
            </div>
            <div class="icon yellow">💰</div>
        </div>

        <div class="kpi">
            <div>
                <h6>Productos</h6>
                <h2><?= $totalProductos ?? 0 ?></h2>
            </div>
            <div class="icon purple">🌸</div>
        </div>

    </div>

    <!-- SECCIONES -->
    <div class="grid-2">

        <!-- GRAFICO -->
        <div class="card">
            <h4>📊 Ventas de la semana</h4>
            <canvas id="chart"></canvas>
        </div>

    </div>

</div>

<script>
const ctx = document.getElementById('chart');

new Chart(ctx, {
    type: 'line',
    data: {
        labels: ['Lun','Mar','Mié','Jue','Vie','Sáb','Dom'],
        datasets: [{
            label: 'Ventas',
            data: [10, 20, 15, 25, 30, 18, 22],
            borderColor: '#3b82f6',
            tension: 0.4,
            fill: false
        }]
    },
    options: {
        responsive: true
    }
});
</script>

<?php include __DIR__ . '/../layout/footer.php'; ?>