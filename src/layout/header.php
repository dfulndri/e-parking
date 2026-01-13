<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Parking System</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f4f6f9;
            overflow-x: hidden;
        }

        /* SIDEBAR STYLE */
        .sidebar {
            width: 260px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: linear-gradient(180deg, #1e293b 0%, #0f172a 100%);
            /* Warna Dark Blue Modern */
            color: white;
            transition: all 0.3s;
            z-index: 999;
            box-shadow: 4px 0 10px rgba(0, 0, 0, 0.1);
        }

        .sidebar-brand {
            padding: 20px;
            text-align: center;
            font-weight: 800;
            letter-spacing: 1px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .nav-link {
            color: #cbd5e1;
            padding: 12px 20px;
            margin: 5px 10px;
            border-radius: 8px;
            transition: all 0.3s;
            display: flex;
            align-items: center;
        }

        .nav-link i {
            width: 25px;
            text-align: center;
            margin-right: 10px;
        }

        .nav-link:hover {
            background-color: rgba(255, 255, 255, 0.1);
            color: white;
            transform: translateX(5px);
        }

        /* Kalau link aktif */
        .nav-link.active {
            background-color: #3b82f6 !important;
            /* Biru Terang */
            color: white !important;
            font-weight: 600;
            box-shadow: 0 4px 6px rgba(59, 130, 246, 0.4);
        }

        /* MAIN CONTENT STYLE */
        .main-content {
            margin-left: 260px;
            padding: 30px;
            min-height: 100vh;
        }

        /* CARD STYLE */
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            transition: transform 0.2s;
        }

        .card:hover {
            transform: translateY(-2px);
        }

        /* TICKET STYLE */
        .card-ticket {
            border: 2px dashed #334155;
            background-color: #fff;
            position: relative;
        }

        .card-ticket::before,
        .card-ticket::after {
            content: '';
            position: absolute;
            width: 20px;
            height: 20px;
            background-color: #f4f6f9;
            border-radius: 50%;
            top: 50%;
            transform: translateY(-50%);
        }

        .card-ticket::before {
            left: -10px;
        }

        .card-ticket::after {
            right: -10px;
        }
    </style>
</head>

<body>

    <?php include __DIR__ . '/sidebar.php'; ?>

    <div class="main-content">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="fw-bold mb-0 text-dark">Welcome Back, Admin! 👋</h4>
                <small class="text-muted">Here's what's happening in your parking lot today.</small>
            </div>
            <div class="d-flex align-items-center">
                <div class="bg-white p-2 rounded-circle shadow-sm me-2">
                    <img src="https://ui-avatars.com/api/?name=Admin+Parking&background=0D8ABC&color=fff" class="rounded-circle" width="40">
                </div>
            </div>
        </div>