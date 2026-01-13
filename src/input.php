<?php
// Pakai ini biar kalau ada error PHP langsung kelihatan di layar
error_reporting(E_ALL);
ini_set('display_errors', 1);

include __DIR__ . '/config/database.php';
$new_ticket = null;
$error_message = ""; // Variabel buat nampung error

// LOGIC: Handle Form Submit
if (isset($_POST['btn_entry'])) {
    $plate_number = strtoupper(trim($_POST['plate_number'])); // Hapus spasi & jadiin huruf besar
    $vehicle_type = $_POST['vehicle_type'];

    // Validasi sederhana: Jangan kosong
    if (!empty($plate_number)) {
        // Insert to DB
        $sql = "INSERT INTO transaksi_parkir (no_polisi, jenis_kendaraan, waktu_masuk, status) 
                VALUES ('$plate_number', '$vehicle_type', NOW(), 'PARKIR')";

        if ($conn->query($sql) === TRUE) {
            $last_id = $conn->insert_id;
            // Prepare Ticket Data
            $new_ticket = [
                'id' => 'TRX-' . str_pad($last_id, 6, '0', STR_PAD_LEFT),
                'plate' => $plate_number,
                'time' => date('Y-m-d H:i:s'),
                'type' => $vehicle_type
            ];
        } else {
            // INI PENTING: Tangkap error SQL-nya
            $error_message = "GAGAL SAVE DATABASE: " . $conn->error;
        }
    } else {
        $error_message = "Plat nomor tidak boleh kosong!";
    }
}

include __DIR__ . '/layout/header.php';
?>


<div class="row">
    <div class="col-md-5">
        <div class="card shadow">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="fas fa-sign-in-alt"></i> Vehicle Entry</h5>
            </div>
            <div class="card-body">
                <form method="POST">
                    <div class="mb-3">
                        <label class="fw-bold">License Plate Number</label>
                        <input type="text" name="plate_number" class="form-control form-control-lg text-uppercase fw-bold" placeholder="e.g. B 1234 XYZ" required autofocus>
                    </div>
                    <div class="mb-3">
                        <label class="fw-bold">Vehicle Type</label>
                        <select name="vehicle_type" class="form-select">
                            <option value="Motor">Motorcycle (Motor)</option>
                            <option value="Sepeda">Bicycle (Sepeda)</option>
                            <option value="Mobil">Car (Mobil)</option>
                            <option value="Mobil Box">Box Car (Mobil Box)</option>
                            <option value="Truk">Truck</option>
                            <option value="Bus">Bus</option>
                        </select>
                    </div>
                    <button type="submit" name="btn_entry" class="btn btn-success w-100 py-2 fw-bold">GENERATE TICKET</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-7">
        <?php if ($new_ticket): ?>
            <div class="alert alert-success">✅ Vehicle Checked-In Successfully!</div>

            <div class="card card-ticket shadow-sm p-4 text-center mx-auto" style="max-width: 350px;">
                <h4 class="fw-bold">🅿️ E-PARKING TICKET</h4>
                <p class="text-muted mb-1">Grand Mall Jakarta</p>
                <hr style="border-top: 2px dashed black;">

                <h2 class="fw-bold display-5 my-3"><?= $new_ticket['plate'] ?></h2>
                <span class="badge bg-dark fs-6 mb-3"><?= $new_ticket['type'] ?></span>

                <div class="text-start mt-3">
                    <div class="d-flex justify-content-between">
                        <small class="text-muted">Ticket ID:</small>
                        <span class="fw-bold"><?= $new_ticket['id'] ?></span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <small class="text-muted">Entry Time:</small>
                        <span class="fw-bold"><?= $new_ticket['time'] ?></span>
                    </div>
                </div>

                <hr style="border-top: 2px dashed black;">
                <p class="small text-muted mb-0">Please keep this ticket.<br>Lost ticket penalty: IDR 50.000</p>
            </div>

            <div class="text-center mt-3">
                <button onclick="window.print()" class="btn btn-outline-dark"><i class="fas fa-print"></i> Print Ticket</button>
            </div>
        <?php else: ?>
            <div class="alert alert-info text-center py-5">
                <i class="fas fa-arrow-left fa-2x mb-3"></i><br>
                Please input the License Plate number to generate a ticket.
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include __DIR__ . '/layout/footer.php'; ?>