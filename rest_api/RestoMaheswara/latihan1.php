<?php
// Pastikan file data.json ada di folder data/
$data = file_get_contents('data/data.json');
$menu = json_decode($data, true);
$menu = $menu["menu"];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu Roti</title>
    <style>
        /* Reset */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
        }

        /* Navbar */
        nav {
            background: #8f0e0e;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 20px;
        }

        .logo img {
            width: 120px;
        }

        .nav-links a {
            color: white;
            text-decoration: none;
            margin-left: 20px;
        }

        /* CONTAINER */
        .container {
            max-width: 1200px;
            margin: 30px auto;
            padding: 0 15px;
        }

        h1 {
            margin-bottom: 20px;
            text-align: center;
        }

        /* Perbaikan: display-grid -> display: grid */
        .menu-grid {
            display: grid; 
            grid-template-columns: repeat(5, 1fr);
            gap: 20px;
        }

        /* CARD */
        .card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            transition: 0.3s; /* Perbaikan: koma jadi titik */
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }

        .card:hover {
            transform: scale(1.03);
            box-shadow: 0 8px 20px rgba(0,0,0,0.2);
        }

        .card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }

        .card-body {
            padding: 15px;
        }

        .card-body h3 {
            margin-bottom: 8px;
        }

        .card-body p {
            font-size: 14px;
            color: #555;
            margin-bottom: 10px;
            line-height: 1.4;
        }

        .price {
            font-weight: bold;
            color: #e63946;
            font-size: 18px;
        }

        .btn {
            display: block;
            text-align: center;
            background: #25405f;
            color: white;
            padding: 10px;
            border-radius: 8px;
            text-decoration: none;
            margin-top: 12px;
        }

        .btn:hover {
            background: #0056b3;
        }

        /* RESPONSIVE */
        @media (max-width: 992px) {
            .menu-grid {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        @media (max-width: 768px) {
            .menu-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 480px) {
            .menu-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

    <nav>
        <a href="#" class="logo">
            <img src="img/PAIMON.png" alt="Logo">
        </a>
        <div class="nav-links">
            <a href="#home">Home</a>
            <a href="#about">About</a>
            <a href="#services">Services</a>
            <a href="#contact">Contact</a>
        </div>
    </nav>

    <div class="container">
        <h1>Daftar Menu Resto</h1>
        
        <div class="menu-grid">
            <?php foreach ($menu as $row): ?>
            <div class="card">
                <img src="img/<?= $row['gambar']; ?>" alt="<?= $row['nama']; ?>">
                <div class="card-body">
                    <h3><?= $row['nama']; ?></h3>
                    <p><?= $row['deskripsi']; ?></p>
                    <div class="price">Rp <?= number_format($row['harga'], 0, ',', '.'); ?></div>
                    <a href="#" class="btn">Pesan Sekarang</a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

</body>
</html>
