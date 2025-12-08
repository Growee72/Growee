<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>Growee - UMKM Marketplace</title>

<!-- FONT -->
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600&family=Poppins:wght@300;400;500&display=swap" rel="stylesheet">

<style>
    body {
        margin: 0;
        font-family: 'Poppins', sans-serif;
        background: linear-gradient(to bottom right, #ff8ccf, #7b28ff);
        color: white;
    }

    header {
        padding: 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .logo {
        font-family: 'Playfair Display', serif;
        font-size: 28px;
        font-weight: 600;
    }

    nav a {
        margin: 0 12px;
        text-decoration: none;
        color: white;
        font-weight: 500;
    }

    .hero {
        text-align: center;
        padding: 60px 20px;
    }

    .hero h1 {
        font-size: 42px;
        font-family: 'Playfair Display', serif;
    }

    .section {
        padding: 50px 20px;
        text-align: center;
    }

    .container {
        width: 90%;
        max-width: 1000px;
        margin: auto;
    }

    .card {
        background: rgba(255,255,255,0.2);
        padding: 20px;
        border-radius: 15px;
        margin: 10px 0;
    }

    .umkm-list img {
        width: 100%;
        max-height: 200px;
        object-fit: cover;
        border-radius: 15px;
    }

    footer {
        text-align: center;
        padding: 30px;
        margin-top: 40px;
        background: rgba(0,0,0,0.2);
    }

    button {
        background: white;
        border: none;
        padding: 12px 20px;
        margin-top: 10px;
        border-radius: 10px;
        font-weight: 600;
        cursor: pointer;
        color: #6b1aff;
    }

    button:hover {
        opacity: 0.8;
    }
</style>
</head>

<body>

<header>
    <div class="logo">Growee</div>
    <nav>
        <a href="#">Home</a>
        <a href="#">UMKM</a>
        <a href="#">Kontak</a>
    </nav>
</header>

<section class="hero">
    <h1>Selamat Datang di Growee</h1>
    <p>Temukan produk UMKM terbaik dari seluruh Indonesia!</p>
</section>

<section class="section">
    <h2>Daftar UMKM</h2>
    <div class="container umkm-list">

        <div class="card">
            <img src="https://source.unsplash.com/featured/?localfood" alt="">
            <h3>Kopi Balunijuk</h3>
            <p>Produk kopi lokal Belitung dengan cita rasa khas.</p>
            <button>Pesan Sekarang</button>
        </div>

        <div class="card">
            <img src="https://source.unsplash.com/featured/?foodmarket" alt="">
            <h3>Bolu Kampung Cinta Rasa</h3>
            <p>Melayani pesanan kue tradisional dan hampers.</p>
            <button>Pesan Sekarang</button>
        </div>
    </div>
</section>

<section class="section">
    <h2>Lokasi MAP UMKM</h2>
    <div class="container">
        <div class="card">
            <!-- Google Maps Embed -->
            <iframe 
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3956.973288160ildir4e2c8fadc346f9" 
                width="100%" 
                height="320" 
                style="border:0; border-radius:12px;" 
                allowfullscreen="" 
                loading="lazy">
            </iframe>
        </div>
    </div>
</section>

<footer>
    <p>© 2025 Growee — Marketplace UMKM Indonesia</p>
</footer>

</body>
</html>