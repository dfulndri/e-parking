<?php
include __DIR__ . '/config/database.php';

$park_data = null;
$total_cost = 0;
$duration = 0;

// LOGIC 1: Search Vehicle
if (isset($_GET['search_plate'])) {
    $search_plate = $_GET['search_plate'];

    // Check DB for active parking
    $sql = "SELECT *, TIMESTAMPDIFF(HOUR, waktu_masuk, NOW()) as hours_parked 
            FROM transaksi_parkir 
            WHERE no_polisi = '$search_plate' AND status='PARKIR' LIMIT 1";

    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $park_data = $result->fetch_assoc();

        // Calculate Cost
        $hours = $park_data['hours_parked'];
        if ($hours == 0) $hours = 1; // Minimum 1 hour
        $duration = $hours;

        // Rate Logic
        if ($park_data['jenis_kendaraan'] == 'Motor') $rate = 2000;
        elseif ($park_data['jenis_kendaraan'] == 'Mobil') $rate = 5000;
        else $rate = 8000;

        $total_cost = $hours * $rate;
    }
}

// LOGIC 2: Process Payment
if (isset($_POST['btn_pay'])) {
    $trx_id = $_POST['trx_id'];
    $amount = $_POST['amount'];

    // Update DB to 'SELESAI'
    $sql_update = "UPDATE transaksi_parkir 
                   SET waktu_keluar=NOW(), biaya='$amount', status='SELESAI' 
                   WHERE id='$trx_id'";

    if ($conn->query($sql_update)) {
        echo "<script>alert('Payment Successful! Gate Opened.'); window.location='output.php';</script>";
    }
}

include __DIR__ . '/layout/header.php';
?>

<h3><i class="fas fa-cash-register"></i> Exit & Payment</h3>
<hr>

<div class="row">
    <div class="col-md-6">
        <div class="card mb-4 shadow-sm">
            <div class="card-body">
                <form method="GET">
                    <label class="fw-bold mb-2">Search License Plate</label>
                    <div class="input-group">
                        <input type="text" name="search_plate" class="form-control form-control-lg" placeholder="e.g. B 1234 XYZ" value="<?= $_GET['search_plate'] ?? '' ?>">
                        <button class="btn btn-primary" type="submit"><i class="fas fa-search"></i> Search</button>
                    </div>
                </form>
            </div>
        </div>

        <?php if ($park_data): ?>
            <div class="card border-primary shadow">
                <div class="card-header bg-primary text-white fw-bold">Payment Details</div>
                <div class="card-body">
                    <table class="table table-borderless">
                        <tr>
                            <td>License Plate</td>
                            <td class="fw-bold fs-5"><?= $park_data['no_polisi'] ?></td>
                        </tr>
                        <tr>
                            <td>Type</td>
                            <td><?= $park_data['jenis_kendaraan'] ?></td>
                        </tr>
                        <tr>
                            <td>Check-In Time</td>
                            <td><?= $park_data['waktu_masuk'] ?></td>
                        </tr>
                        <tr>
                            <td>Duration</td>
                            <td><?= $duration ?> Hours</td>
                        </tr>
                        <tr class="border-top">
                            <td class="fw-bold fs-4">TOTAL DUE</td>
                            <td class="fw-bold fs-4 text-danger">IDR <?= number_format($total_cost, 0, ',', '.') ?></td>
                        </tr>
                    </table>

                    <form method="POST">
                        <input type="hidden" name="trx_id" value="<?= $park_data['id'] ?>">
                        <input type="hidden" name="amount" value="<?= $total_cost ?>">

                        <div class="d-grid gap-2">
                            <button type="submit" name="btn_pay" class="btn btn-success btn-lg fw-bold">
                                <i class="fas fa-money-bill-wave"></i> CONFIRM PAYMENT
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        <?php elseif (isset($_GET['search_plate'])): ?>
            <div class="alert alert-danger shadow-sm">
                <i class="fas fa-times-circle"></i> Vehicle not found or already checked out!
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include __DIR__ . '/layout/footer.php'; ?>