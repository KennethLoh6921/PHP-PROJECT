<?php

$db = new PDO("mysql:host=localhost;dbname=project", "root");

// Fetch all products
$query = "SELECT * FROM product ORDER BY id DESC LIMIT 4";
$statement = $db->prepare($query);
$statement->execute();
$products = $statement->fetchAll(PDO::FETCH_ASSOC);
?>

<?php require 'header.php'; ?>

<?php
$loggedIn = isset($_SESSION['email']);
?>

<style>
    .carousel-control-next-icon,
    .carousel-control-prev-icon {
        background-color: black;
        border-radius: 50%;
    }
</style>

<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
    <div class="container">
        <h1 class="navbar-brand fw-bold" href="index.php">MyGeek</h1>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
            <ul class="navbar-nav gap-2">
                <li class="nav-item">
                    <a class="nav-link text-black" href="index.php">MINI PC</a>
                </li>

                <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                    <li class="nav-item">
                        <a class="nav-link text-black" href="admin-dashboard.php">Admin Dashboard</a>
                    </li>
                <?php endif; ?>

                <?php if (!isset($_SESSION['email'])): ?>
                    <li class="nav-item">
                        <a class="nav-link text-black" href="login.php">Login</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-black" href="register.php">Register</a>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link text-black" href="cart.php">
                            🛒 Cart (<?= isset($_SESSION['cart']) ? array_sum($_SESSION['cart']) : 0 ?>)
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-black" href="logout.php">Logout</a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<!-- Carousel -->
<div style="width: 100vw; margin-left: calc(-50vw + 50%);">
    <div id="miniPcCarousel" class="carousel slide" data-bs-ride="carousel" style="width: 100vw;">
        <div class="carousel-inner" style="height: 100vh;">
            <div class="carousel-item active">
                <img src="image/481080838_656738040189038_6436100109678720195_n.jpg" class="d-block w-100 h-100" style="object-fit: cover;" alt="Mini PC 1">
            </div>
            <div class="carousel-item">
                <img src="image/496110327_705558501973658_417344697252938012_n.jpg" class="d-block w-100 h-100" style="object-fit: cover;" alt="Mini PC 2">
            </div>
            <div class="carousel-item">
                <img src="image/531773659_776081504921357_5058379903643833471_n.jpg" class="d-block w-100 h-100" style="object-fit: cover;" alt="Mini PC 3">
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#miniPcCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#miniPcCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>
</div>

<!-- Intel / AMD Cards -->
<div class="py-5" style="background: #f5fcfd;">
    <div class="container">
        <div class="row justify-content-center g-4">
            <div class="col-md-5">
                <div class="card text-center text-white" style="background: linear-gradient(180deg, #0080d6 0%, #003b5c 100%); border-radius: 20px;">
                    <div class="card-body py-5">
                        <h2 class="fw-bold mb-3">Intel Mini PC</h2>
                        <p class="mb-4">Stability Redefined.</p>
                        <a
                            href="<?= $loggedIn ? 'intel-mini-pc.php' : '#' ?>"
                            class="btn btn-outline-light btn-lg rounded-pill px-4"
                            <?php if (!$loggedIn): ?>onclick="alert('You must log in first!'); return false;" <?php endif; ?>>
                            LEARN MORE <span class="ms-2">&gt;</span>
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-md-5">
                <div class="card text-center text-white" style="background: linear-gradient(180deg, #ff6a2f 0%, #a82a0c 100%); border-radius: 20px;">
                    <div class="card-body py-5">
                        <h2 class="fw-bold mb-3">AMD Mini PC</h2>
                        <p class="mb-4">Together We Advance.</p>
                        <a
                            href="<?= $loggedIn ? 'amd-mini-pc.php' : '#' ?>"
                            class="btn btn-outline-light btn-lg rounded-pill px-4"
                            <?php if (!$loggedIn): ?>onclick="alert('You must log in first!'); return false;" <?php endif; ?>>
                            LEARN MORE <span class="ms-2">&gt;</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Featured Products -->
<div class="container my-5">
    <!-- Product 1 -->
    <div class="row align-items-center mb-5 g-0">
        <div class="col-md-6">
            <img src="image/IT15-HOME.jpg" class="img-fluid rounded-4 w-100" alt="Intel Mini PC">
        </div>
        <div class="col-md-6 bg-light rounded-4 p-5">
            <span class="badge bg-info text-dark mb-3" style="font-size: 1rem;">New in</span>
            <h3 class="fw-bold mb-3">GEEKOM IT15 AI Mini PC</h3>
            <ul class="mb-4" style="list-style: none; padding-left: 0;">
                <li>· Intel® Core™ Ultra 2nd Gen, U5-225H or U9-285H</li>
                <li>· Intel® Arc™ Graphics</li>
                <li>· Dual channel DDR5 RAM, up to 64GB</li>
                <li>· Intel® Bluetooth® 5.4 and Wi-Fi 7</li>
                <li>· Innovative Cooling System – IceBlast 2.0</li>
                <li>· Windows 11 Pro is pre-installed</li>
            </ul>
            <a
                href="<?= $loggedIn ? '#' : '#' ?>"
                class="btn btn-outline-dark btn-lg rounded-pill px-4"
                <?php if (!$loggedIn): ?>onclick="alert('You must log in first!'); return false;" <?php endif; ?>>
                SHOP NOW <span class="ms-2">&gt;</span>
            </a>
        </div>
    </div>

    <!-- Product 2 -->
    <div class="row align-items-center flex-row-reverse mb-5 g-0">
        <div class="col-md-6">
            <img src="image/A6-banner.webp" class="img-fluid rounded-4 w-100" alt="AMD Mini PC">
        </div>
        <div class="col-md-6 bg-light rounded-4 p-5">
            <span class="badge bg-info text-dark mb-3" style="font-size: 1rem;">New in</span>
            <h3 class="fw-bold mb-3">GEEKOM A6 Mini PC</h3>
            <ul class="mb-4" style="list-style: none; padding-left: 0;">
                <li>· AMD Ryzen™ 7 6800H</li>
                <li>· AMD Radeon™ Graphics 680M</li>
                <li>· Support four 4K displays</li>
                <li>· Dual-channel DDR5, up to 64GB</li>
                <li>· 2.5G Ethernet, Wi-Fi 6E, Bluetooth® 5.2</li>
                <li>· Pre-installed with Windows 11 Pro, ready to use</li>
            </ul>
            <a
                href="<?= $loggedIn ? '#' : '#' ?>"
                class="btn btn-outline-dark btn-lg rounded-pill px-4"
                <?php if (!$loggedIn): ?>onclick="alert('You must log in first!'); return false;" <?php endif; ?>>
                SHOP NOW <span class="ms-2">&gt;</span>
            </a>
        </div>
    </div>
</div>

<?php require 'footer.php'; ?>