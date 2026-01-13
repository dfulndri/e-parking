<?php
include __DIR__ . '/../config/database.php';

// 1. COUNT ACTIVE VEHICLES
$sql_active = "SELECT COUNT(*) as total FROM transaksi_parkir WHERE status='PARKIR'";
$data_active = $conn->query($sql_active)->fetch_assoc();
$total_parkir = $data_active['total'];

// 2. COUNT TOTAL REVENUE
$sql_revenue = "SELECT SUM(biaya) as total_duit FROM transaksi_parkir WHERE status='SELESAI'";
$data_revenue = $conn->query($sql_revenue)->fetch_assoc();
$total_pemasukan = $data_revenue['total_duit'] ?? 0;

// 3. CHART 1 DATA: VEHICLE TYPES (Pie/Bar Chart)
$sql_chart1 = "SELECT jenis_kendaraan, COUNT(*) as jumlah FROM transaksi_parkir GROUP BY jenis_kendaraan";
$query_chart1 = $conn->query($sql_chart1);

$labels_vehicle = [];
$data_vehicle = [];

while ($row = $query_chart1->fetch_assoc()) {
    $labels_vehicle[] = $row['jenis_kendaraan']; // e.g., 'Bus', 'Motor'
    $data_vehicle[] = $row['jumlah'];
}


// 4. CHART 2 DATA: MONTHLY REVENUE (Line Chart)
// FIX: Kita Group By Angka Bulan DAN Nama Bulan biar MySQL gak marah
$sql_chart2 = "SELECT DATE_FORMAT(waktu_keluar, '%M') as bulan, SUM(biaya) as total 
               FROM transaksi_parkir 
               WHERE status='SELESAI' 
               GROUP BY MONTH(waktu_keluar), DATE_FORMAT(waktu_keluar, '%M') 
               ORDER BY MONTH(waktu_keluar) ASC LIMIT 6";

$query_chart2 = $conn->query($sql_chart2);

// Tambahan PENTING: Cek error kalau query masih gagal
if (!$query_chart2) {
    die("Error Chart 2: " . $conn->error);
}

$labels_month = [];
$data_revenue_chart = [];

while ($row = $query_chart2->fetch_assoc()) {
    $labels_month[] = $row['bulan'];
    $data_revenue_chart[] = $row['total'];
}
