<?php
// Tampilkan error biar gampang debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

include __DIR__ . '/config/database.php';
include __DIR__ . '/layout/header.php';

// --- LOGIC 1: DELETE DATA (Fitur Batal) ---
if (isset($_POST['btn_delete'])) {
    $id_hapus = $_POST['delete_id'];
    $sql_del = "DELETE FROM transaksi_parkir WHERE id = '$id_hapus'";
    if ($conn->query($sql_del)) {
        echo "<script>alert('Data Deleted Successfully!'); window.location='records.php';</script>";
    } else {
        echo "<script>alert('Error Deleting: " . $conn->error . "');</script>";
    }
}

// --- LOGIC 2: SEARCH DATA ---
$search_query = "";
$extra_sql = "";
if (isset($_GET['q'])) {
    $search_query = $_GET['q'];
    // Cari berdasarkan Plat Nomor atau ID Tiket
    $extra_sql = "AND (no_polisi LIKE '%$search_query%' OR id LIKE '%$search_query%')";
}

// --- LOGIC 3: AMBIL DATA (ACTIVE & HISTORY) ---

// A. Data Kendaraan Masuk (Active)
$sql_active = "SELECT * FROM transaksi_parkir WHERE status='PARKIR' $extra_sql ORDER BY waktu_masuk DESC";
$result_active = $conn->query($sql_active);

// B. Data Riwayat (History)
// Kita hitung durasi jam-menit pakai SQL biar canggih
$sql_history = "SELECT *, 
                TIMESTAMPDIFF(HOUR, waktu_masuk, waktu_keluar) as durasi_jam,
                MOD(TIMESTAMPDIFF(MINUTE, waktu_masuk, waktu_keluar), 60) as durasi_menit
                FROM transaksi_parkir 
                WHERE status='SELESAI' $extra_sql 
                ORDER BY waktu_keluar DESC LIMIT 50"; // Limit 50 biar gak berat
$result_history = $conn->query($sql_history);
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3><i class="fas fa-database"></i> Parking Records</h3>

    <form method="GET" class="d-flex" style="max-width: 300px;">
        <input class="form-control me-2" type="search" name="q" placeholder="Search Plate Number..." value="<?= $search_query ?>">
        <button class="btn btn-primary" type="submit"><i class="fas fa-search"></i></button>
    </form>
</div>

<ul class="nav nav-tabs mb-4" id="myTab" role="tablist">
    <li class="nav-item" role="presentation">
        <button class="nav-link active fw-bold" id="active-tab" data-bs-toggle="tab" data-bs-target="#active" type="button" role="tab">
            <i class="fas fa-car"></i> Currently Parked
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link fw-bold text-success" id="history-tab" data-bs-toggle="tab" data-bs-target="#history" type="button" role="tab">
            <i class="fas fa-history"></i> Parking History
        </button>
    </li>
</ul>

<div class="tab-content" id="myTabContent">

    <div class="tab-pane fade show active" id="active" role="tabpanel">
        <div class="card shadow-sm border-0">
            <div class="card-body p-0">
                <table class="table table-hover table-striped mb-0 align-middle">
                    <thead class="bg-primary text-white">
                        <tr>
                            <th class="py-3 ps-3">Ticket ID</th>
                            <th>Plate Number</th>
                            <th>Type</th>
                            <th>Entry Time</th>
                            <th>Status</th>
                            <th class="text-end pe-3">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result_active->num_rows > 0): ?>
                            <?php while ($row = $result_active->fetch_assoc()): ?>
                                <tr>
                                    <td class="ps-3 fw-bold">#TRX-<?= str_pad($row['id'], 6, '0', STR_PAD_LEFT) ?></td>
                                    <td><span class="badge bg-dark text-white fs-6"><?= $row['no_polisi'] ?></span></td>
                                    <td><?= $row['jenis_kendaraan'] ?></td>
                                    <td><?= date('d M Y, H:i', strtotime($row['waktu_masuk'])) ?></td>
                                    <td><span class="badge bg-primary">PARKED</span></td>
                                    <td class="text-end pe-3">
                                        <form method="POST" onsubmit="return confirm('Are you sure you want to CANCEL this vehicle?');" style="display:inline;">
                                            <input type="hidden" name="delete_id" value="<?= $row['id'] ?>">
                                            <button type="submit" name="btn_delete" class="btn btn-sm btn-outline-danger">
                                                <i class="fas fa-trash"></i> Cancel
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">No active vehicles found.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="tab-pane fade" id="history" role="tabpanel">
        <div class="card shadow-sm border-0">
            <div class="card-body p-0">
                <table class="table table-hover table-striped mb-0 align-middle">
                    <thead class="bg-success text-white">
                        <tr>
                            <th class="py-3 ps-3">No</th>
                            <th>Plate Number</th>
                            <th>Type</th>
                            <th>Time In / Out</th>
                            <th>Duration</th>
                            <th>Total Cost</th>
                            <th class="text-end pe-3">Option</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result_history->num_rows > 0): ?>
                            <?php $no = 1;
                            while ($row = $result_history->fetch_assoc()): ?>
                                <tr>
                                    <td class="ps-3"><?= $no++ ?></td>
                                    <td class="fw-bold"><?= $row['no_polisi'] ?></td>
                                    <td><?= $row['jenis_kendaraan'] ?></td>
                                    <td>
                                        <small class="text-muted">In:</small> <?= date('H:i', strtotime($row['waktu_masuk'])) ?><br>
                                        <small class="text-success fw-bold">Out:</small> <?= date('H:i', strtotime($row['waktu_keluar'])) ?>
                                    </td>
                                    <td><?= $row['durasi_jam'] ?>h <?= $row['durasi_menit'] ?>m</td>
                                    <td class="fw-bold text-success">IDR <?= number_format($row['biaya'], 0, ',', '.') ?></td>
                                    <td class="text-end pe-3">
                                        <form method="POST" onsubmit="return confirm('Delete this history record permanently?');">
                                            <input type="hidden" name="delete_id" value="<?= $row['id'] ?>">
                                            <button type="submit" name="btn_delete" class="btn btn-sm btn-danger">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">No history data available.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

<?php include __DIR__ . '/layout/footer.php'; ?>