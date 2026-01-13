<?php
include __DIR__ . '/logic/dashboard_stats.php';
include __DIR__ . '/layout/header.php';
?>

<h3>📊 Dashboard Overview</h3>
<hr>

<div class="row mb-4">
  <div class="col-md-6">
    <div class="card text-white bg-primary shadow h-100">
      <div class="card-body d-flex justify-content-between">
        <div>
          <h6>CURRENTLY PARKED</h6>
          <h2><?= $total_parkir ?> Units</h2>
        </div>
        <i class="fas fa-car fa-3x opacity-50"></i>
      </div>
    </div>
  </div>
  <div class="col-md-6">
    <div class="card text-white bg-success shadow h-100">
      <div class="card-body d-flex justify-content-between">
        <div>
          <h6>TOTAL REVENUE</h6>
          <h2>IDR <?= number_format($total_pemasukan, 0, ',', '.') ?></h2>
        </div>
        <i class="fas fa-wallet fa-3x opacity-50"></i>
      </div>
    </div>
  </div>
</div>

<div class="row">

  <div class="col-md-6 mb-4">
    <div class="card shadow">
      <div class="card-header py-3 d-flex justify-content-between align-items-center bg-white">
        <h6 class="m-0 fw-bold text-primary">🚗 Vehicle Type Distribution</h6>
      </div>
      <div class="card-body">
        <canvas id="vehicleChart"></canvas>
      </div>
    </div>
  </div>

  <div class="col-md-6 mb-4">
    <div class="card shadow">
      <div class="card-header py-3 d-flex justify-content-between align-items-center bg-white">
        <h6 class="m-0 fw-bold text-success">💰 Monthly Revenue</h6>
      </div>
      <div class="card-body">
        <canvas id="revenueChart"></canvas>
      </div>
    </div>
  </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
  // --- CONFIG CHART 1 (VEHICLES) ---
  const ctx1 = document.getElementById('vehicleChart').getContext('2d');
  new Chart(ctx1, {
    type: 'bar', // Bisa ganti 'bar', 'pie', atau 'doughnut'
    data: {
      labels: <?= json_encode($labels_vehicle) ?>,
      datasets: [{
        data: <?= json_encode($data_vehicle) ?>,
        backgroundColor: [
          '#4e73df', '#1cc88a', '#36b9cc', '#f6c23e', '#e74a3b', '#858796'
        ],
        hoverOffset: 4
      }]
    }
  });

  // --- CONFIG CHART 2 (REVENUE) ---
  const ctx2 = document.getElementById('revenueChart').getContext('2d');
  new Chart(ctx2, {
    type: 'bar',
    data: {
      labels: <?= json_encode($labels_month) ?>,
      datasets: [{
        label: 'Revenue (IDR)',
        data: <?= json_encode($data_revenue_chart) ?>,
        backgroundColor: '#1cc88a',
        borderColor: '#1cc88a',
        borderWidth: 1
      }]
    },
    options: {
      scales: {
        y: {
          beginAtZero: true
        }
      }
    }
  });
</script>

<?php include __DIR__ . '/layout/footer.php'; ?>