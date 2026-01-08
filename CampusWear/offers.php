<?php
session_start();
if (!isset($_SESSION['user'])) { header("Location: auth.php"); exit(); }
$appName = isset($_GET['app']) ? htmlspecialchars($_GET['app']) : "App";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Offers | <?php echo $appName; ?></title>
    <style>
        body { background-color: #f0f2f5; }
        .offer-card { border-radius: 25px; transition: 0.3s; border: none; }
        .offer-card:hover { transform: scale(1.02); }
        .popular { background: #4f46e5; color: white; transform: scale(1.05); z-index: 2; }
    </style>
</head>
<body class="d-flex align-items-center py-5 min-vh-100">
    <div class="container">
        <div class="text-center mb-5">
            <a href="index.php" class="btn btn-link text-decoration-none fw-bold text-primary mb-3">← Back to Dashboard</a>
            <h1 class="display-5 fw-black text-dark">Offers for <span class="text-primary"><?php echo $appName; ?></span></h1>
            <p class="text-muted">Choose the best digital experience today.</p>
        </div>

        <div class="row g-4 align-items-center justify-content-center">
            <div class="col-md-4">
                <div class="card offer-card shadow-sm p-4 text-center">
                    <h6 class="text-muted fw-bold">TRIAL</h6>
                    <h2 class="fw-bold">Free</h2>
                    <p class="small text-muted mb-4">7 days full access.</p>
                    <button class="btn btn-light fw-bold rounded-pill">Start Free</button>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card offer-card popular shadow-lg p-5 text-center">
                    <h6 class="fw-bold text-light opacity-75">MONTHLY</h6>
                    <h2 class="fw-bold">₱149</h2>
                    <p class="small text-light opacity-75 mb-4">Best for individual users.</p>
                    <button class="btn btn-white bg-white text-primary fw-bold rounded-pill shadow">Avail Offer</button>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card offer-card shadow-sm p-4 text-center">
                    <h6 class="text-muted fw-bold">FAMILY</h6>
                    <h2 class="fw-bold">₱499</h2>
                    <p class="small text-muted mb-4">Access for 5 profiles.</p>
                    <button class="btn btn-light fw-bold rounded-pill">Get Family Plan</button>
                </div>
            </div>
        </div>
    </div>
</body>
</html>