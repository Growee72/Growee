<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Growee - UMKM Finder</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #ff9ecd, #9b4aff);
            color: white;
        }

        header {
            text-align: center;
            padding: 20px;
        }

        h1 { font-size: 40px; margin: 0; }
        nav { text-align: center; margin-top: 10px; }
        nav a {
            margin: 10px;
            padding: 10px 20px;
            background: rgba(255,255,255,0.2);
            border-radius: 10px;
            color: white;
            text-decoration: none;
        }

        .container {
            max-width: 900px;
            margin: auto;
            margin-top: 40px;
            background: rgba(255,255,255,0.15);
            padding: 20px;
            border-radius: 15px;
        }

        .umkm-card {
            background: rgba(255,255,255,0.25);
            padding: 15px;
            border-radius: 12px;
            margin-bottom: 10px;
        }

        .btn {
            display: inline-block;
            padding: 8px 20px;
            background: #ff61d2;
            margin-top: 10px;
            border-radius: 10px;
            color: white;
        }

        iframe {
            width: 100%;
            height: 350px;
            margin-top: 20px;
            border-radius: 10px;
        }
    </style>
</head>

<body>

<header>
    <h1>Growee</h1>
    <p>Platform Pemetaan & Promosi UMKM</p>
</header>

<nav>
    <a href="#list">Daftar UMKM</a>
    <a href="#maps">Google Maps View</a>
</nav>

<div class="container" id="list">
    <h2>Daftar UMKM</h2>

    <div class="umkm-card">
        <h3>Kopi Balunijuk</h3>
        <p>Kategori: Kuliner • Belitung</p>
        <a class="btn" href="#detail1">Lihat Detail</a>
    </div>

    <div class="umkm-card">
        <h3>Sari Bumi Organik</h3>
        <p>Kategori: Pertanian • Tanjung Pandan</p>
        <a class="btn" href="#detail2">Lihat Detail</a>
    </div>
</div>

<div class="container" id="maps">
    <h2>📍 Lokasi Anda & UMKM Terdekat</h2>
    <button class="btn" onclick="getLocation()">Deteksi Lokasi</button>
    <p id="status"></p>
    <iframe id="userMap" src=""></iframe>
</div>

<!-- Detail UMKM -->
<div class="container" id="detail1">
    <h2>Detail UMKM: Kopi Balunijuk</h2>
    <p>Menjual kopi lokal dengan metode manual brew.</p>

    <iframe src="https://maps.google.com/maps?q=balunijuk&t=&z=14&ie=UTF8&iwloc=&output=embed"></iframe>

    <a class="btn" href="https://wa.me/6281234567899">Hubungi via WhatsApp</a>
</div>

<div class="container" id="detail2">
    <h2>Detail UMKM: Sari Bumi Organik</h2>
    <p>Produk pertanian dan pangan organik berbasis lokal.</p>

    <iframe src="https://maps.google.com/maps?q=Tanjung%20Pandan&t=&z=14&ie=UTF8&iwloc=&output=embed"></iframe>

    <a class="btn" href="https://wa.me/628987654321">Hubungi via WhatsApp</a>
</div>

<script>
function getLocation() {
    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(showPosition);
        document.getElementById("status").innerHTML = "Mendeteksi lokasi...";
    } else {
        document.getElementById("status").innerHTML = "Browser tidak mendukung GPS.";
    }
}

function showPosition(position) {
    let lat = position.coords.latitude;
    let lon = position.coords.longitude;

    document.getElementById("status").innerHTML = "Lokasi ditemukan ✔";

    document.getElementById("userMap").src =
        `https://www.google.com/maps?q=${lat},${lon}&z=14&output=embed`;
}
</script>

</body>
</html>
