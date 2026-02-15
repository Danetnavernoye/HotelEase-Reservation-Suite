<?php
$pageTitle = $pageTitle ?? 'HotelEase Reservation Suite';
$base = rtrim(BASE_URL, '/');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?= htmlspecialchars($pageTitle) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&family=Inter:wght@300;400;500;600;700&family=Playfair+Display:wght@600;700;800;900&display=swap" rel="stylesheet" />
    <link href="<?= $base ?>/assets/css/style.css" rel="stylesheet" />
    <style>html,body{width:100%;height:100%;margin:0;padding:0;overflow-x:hidden;}body{display:flex;flex-direction:column;min-height:100vh;}main{flex:1;width:100%;margin:0;padding:0;}footer{width:100%;margin-top:auto;}</style>
</head>
<body>
<header class="transparent-header">
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container d-flex justify-content-between align-items-center">
            <a class="navbar-brand" href="<?= $base ?>/index.php" style="font-family:'Playfair Display',serif;font-size:1.5rem;font-weight:800;letter-spacing:1.5px;color:#4CAF50!important;display:flex;align-items:center;gap:12px;">
                <img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 200 240' width='50' height='60'%3E%3Cdefs%3E%3ClinearGradient id='g' x1='0%25' y1='0%25' x2='100%25' y2='100%25'%3E%3Cstop offset='0%25' stop-color='%234CAF50'/%3E%3Cstop offset='100%25' stop-color='%2300897B'/%3E%3C/linearGradient%3E%3C/defs%3E%3Ccircle cx='100' cy='100' r='95' fill='%23001a33' stroke='url(%23g)' stroke-width='2'/%3E%3Crect x='40' y='110' width='120' height='20' rx='5' fill='%234CAF50' opacity='.9'/%3E%3Crect x='40' y='135' width='120' height='15' rx='4' fill='%2300897B' opacity='.9'/%3E%3Crect x='40' y='155' width='120' height='12' rx='3' fill='%234CAF50' opacity='.8'/%3E%3Crect x='50' y='167' width='8' height='25' fill='%23004D40'/%3E%3Crect x='142' y='167' width='8' height='25' fill='%23004D40'/%3E%3Crect x='50' y='95' width='40' height='20' rx='3' fill='%234CAF50'/%3E%3C/svg%3E" alt="Logo" style="height:50px;width:auto;" class="navbar-logo" />
                <span style="background:linear-gradient(135deg,#1565C0 0%,#4CAF50 100%);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;" class="navbar-brand-text">HotelEase</span>
            </a>
            <button class="navbar-toggler custom-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation"><span class="navbar-toggler-icon"></span></button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center gap-2">
                    <li class="nav-item"><a class="nav-link nav-link-custom" href="<?= $base ?>/index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link nav-link-custom" href="<?= $base ?>/rooms.php">Rooms</a></li>
                    <li class="nav-item"><a class="nav-link nav-link-custom" href="<?= $base ?>/about.php">About</a></li>
                    <li class="nav-item"><a class="nav-link nav-link-custom" href="<?= $base ?>/contact.php">Contact</a></li>
                    <li class="nav-item"><a class="nav-link btn btn-primary ms-2 nav-btn-book" href="<?= $base ?>/book.php">Book Now</a></li>
                </ul>
            </div>
        </div>
    </nav>
</header>
<main role="main">
