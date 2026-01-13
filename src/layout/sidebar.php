<div class="sidebar">
    <div class="sidebar-brand">
        <i class="fas fa-parking fa-2x text-primary me-2"></i>
        <span class="fs-4 align-middle">E-PARKING</span>
    </div>

    <div class="d-flex flex-column justify-content-between h-100 pb-3">
        <ul class="nav flex-column mt-3">
            <li class="nav-item">
                <small class="text-uppercase text-muted ms-3 fw-bold" style="font-size: 0.7rem;">Main Menu</small>
            </li>

            <li class="nav-item mt-2">
                <a href="index.php" class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : '' ?>">
                    <i class="fas fa-chart-pie"></i>
                    Dashboard
                </a>
            </li>

            <li class="nav-item">
                <a href="input.php" class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'input.php' ? 'active' : '' ?>">
                    <i class="fas fa-car"></i>
                    Vehicle Entry
                </a>
            </li>

            <li class="nav-item">
                <a href="output.php" class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'output.php' ? 'active' : '' ?>">
                    <i class="fas fa-file-invoice-dollar"></i>
                    Exit & Payment
                </a>
            </li>

            <li class="nav-item">
                <hr class="text-light mx-3 my-2">
            </li>

            <li class="nav-item">
                <a href="records.php" class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'records.php' ? 'active' : '' ?>">
                    <i class="fas fa-database"></i>
                    Parking Data
                </a>
            </li>
        </ul>



        <div class="text-center text-muted small px-3">
            <div class="p-3 rounded bg-dark bg-opacity-50">
                <small>System Version 1.0<br>&copy; 2026 E-Parking</small>
            </div>
        </div>
    </div>
</div>