<?php
// growee.php - Diadaptasi untuk menjual Makanan UMKM (GROWEE) dengan Fitur Peta dan Rekomendasi Admin
// Disesuaikan agar Peta Google Maps muncul dengan URL iFrame yang valid dan tidak error.

// Daftar produk makanan UMKM dengan penambahan field: umkm_map_link dan recommended
$products = [
    // umkm_map_link: Link Google Maps Embed (dari fitur 'Sematkan peta'/'Embed map')
    // Perhatian: Ganti parameter 'width' dan 'height' menjadi '100%' di setiap link agar responsif.
    // Contoh URL Asli yang diubah agar fit di iFrame website:
    // Contoh Asli: <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3989.99602500055!2d106.09630327429188!3d-2.1328082980753447!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e22c9a9d20c5717%3A0x6a2c2794c1c23170!2sMie%20Ayam%20Balunijuk!5e0!3m2!1sid!2sid!4v1709289230558!5m2!1sid!2sid" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
    // Menjadi: https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3989.99602500055!2d106.09630327429188!3d-2.1328082980753447!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e22c9a9d20c5717%3A0x6a2c2794c1c23170!2sMie%20Ayam%20Balunijuk!5e0!3m2!1sid!2sid!4v1709289230558!5m2!1sid!2sid

    ["id" => "makanan-1", "name" => "Mie Ayam Balunijuk", "price" => 10000, "img" => "https://images.pexels.com/photos/31087591/pexels-photo-31087591.jpeg", "stock" => 25, "umkm_map_link" => "https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3989.99602500055!2d106.09630327429188!3d-2.1328082980753447!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e22c9a9d20c5717%3A0x6a2c2794c1c23170!2sMie%20Ayam%20Balunijuk!5e0!3m2!1sid!2sid!4v1709289230558!5m2!1sid!2sid", "recommended" => true],
    ["id" => "makanan-2", "name" => "Nasi Goreng Komplit", "price" => 16000, "img" => "https://images.pexels.com/photos/5409019/pexels-photo-5409019.jpeg", "stock" => 30, "umkm_map_link" => "https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3989.932973797969!2d106.13651139726884!3d-2.1587820120286084!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e22cf05d9e56847%3A0x44268e0d4c82cc78!2sNasi%20Goreng%20Gila%20Warteg%20Sehat!5e0!3m2!1sid!2sid!4v1709289350419!5m2!1sid!2sid", "recommended" => true],
    ["id" => "makanan-3", "name" => "Bakso Bangka", "price" => 15000, "img" => "https://images.pexels.com/photos/6146323/pexels-photo-6146323.jpeg", "stock" => 20, "umkm_map_link" => "https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3989.9691887201387!2d106.11584989726885!3d-2.144026312019777!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e22d99d2146950f%3A0x280145c365313936!2sBakso%20Aci%20Seuhah!5e0!3m2!1sid!2sid!4v1709289396328!5m2!1sid!2sid", "recommended" => false],
    ["id" => "makanan-4", "name" => "Ayam Geprek Sambal Matah", "price" => 10000, "img" => "https://images.pexels.com/photos/28732304/pexels-photo-28732304.jpeg", "stock" => 20, "umkm_map_link" => "", "recommended" => false],
    ["id" => "makanan-5", "name" => "Nasi Uduk Mantap", "price" => 17000, "img" => "https://images.pexels.com/photos/5963873/pexels-photo-5963873.jpeg", "stock" => 35, "umkm_map_link" => "", "recommended" => false],
    ["id" => "makanan-6", "name" => "Soto Ayam Paling Enak", "price" => 18000, "img" => "https://images.pexels.com/photos/10066715/pexels-photo-10066715.jpeg", "stock" => 40, "umkm_map_link" => "", "recommended" => false]
];

// Demo users hardcoded
$demoUsers = [
    ["email" => "growee@gmail.com", "password" => "123456", "role" => "seller", "name" => "Admin Seller Growee"],
    ["email" => "songraebin475@gmail.com", "password" => "123456", "role" => "buyer", "name" => "Buyer Demo", "contact" => "081234567890", "address" => "Jl. Demo No. 1, Jakarta"]
];

?><!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>GROWEE - Makanan UMKM</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Unbounded:wght@400;600;700&display=swap" rel="stylesheet">
  <style>
    /* Styling diubah untuk tema UMKM (Ungu/Pink) */
    body { font-family: 'Unbounded', cursive; background: #fdfbff; } /* Light purple-pink background */
    .gradient-bg { background: linear-gradient(135deg,#c4b5fd,#fbcfe8); } /* Purple-Pink Gradient */
    .header-bg { background-color: #5b21b6; } /* Deep Purple */
    .card-img { height:180px; }
    .btn-pink { background: #d946ef; color: #fff; } /* Fuchsia/Purple button */
    .btn-pink:hover { background:#c026d3; }
    .text-pink-600 { color: #d946ef; } /* Overriding pink for new theme */

    /* Tambahan styling untuk card UMKM/Rekomendasi */
    .umkm-card {
        background: #fff;
        border: 1px solid #fbcfe8;
        padding: 15px;
        border-radius: 12px;
        margin-bottom: 10px;
    }
  </style>
</head>
<body class="min-h-screen text-gray-900">

  <header class="header-bg sticky top-0 z-20 shadow">
    <div class="container mx-auto px-6 py-4 flex items-center justify-between">
      <div class="flex items-center gap-4">
        <h1 class="text-2xl font-bold text-white">GROWEE</h1>
        <nav class="hidden md:flex gap-2 items-center">
          <button id="navMenu" class="px-3 py-2 rounded-full bg-white text-purple-600 font-semibold">Menu</button>
          <button id="navCheckout" class="px-3 py-2 rounded-full bg-purple-600 text-white font-semibold flex items-center">
            Cart (<span id="navCartCount">0</span>)
          </button>
          <button id="navHistory" class="px-3 py-2 rounded-full bg-white text-purple-600 font-semibold hidden">History</button>
        </nav>
      </div>

      <div class="flex items-center gap-3">
        <span id="userGreeting" class="text-sm text-white hidden"></span>
        <button id="navProfile" class="px-3 py-2 rounded-full bg-white text-purple-600 font-semibold hidden">Profil</button> 
        <a id="loginBtn" class="flex items-center justify-center bg-fuchsia-500 hover:bg-fuchsia-600 text-white p-2 rounded-full shadow-md transition cursor-pointer" title="Login / Logout">
          <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M5.121 17.804A9 9 0 1118.364 4.56M15 11h6m0 0l-3-3m3 3l-3 3" />
          </svg>
        </a>
      </div>
    </div>
  </header>

  <main class="container mx-auto px-6 py-8">
    
    <section id="sectionMenu" class="">
      <div class="text-center py-8 gradient-bg rounded-xl mb-6">
        <h2 class="text-4xl font-bold text-black">Welcome to GROWEE</h2>
        <p class="mt-3 text-gray-700">Pilihan makanan UMKM terbaik: Soto, Sate, Nasi Goreng & Jajanan Tradisional.</p>
      </div>

      <div id="umkmSection" class="bg-white p-6 rounded-xl shadow mb-6">
          <h2 class="text-2xl font-bold mb-4 text-pink-600">UMKM yang Direkomendasikan</h2>
          
          <div class="grid md:grid-cols-2 gap-6">
              <div>
                  <h3 class="font-semibold mb-2">Peta Sekitar Balunijuk</h3>
                  <button class="px-3 py-2 rounded-full btn-pink text-sm" onclick="getLocation()">Deteksi Lokasi Saya</button>
                  <p id="status" class="text-xs mt-2 text-gray-500">Menunggu deteksi lokasi...</p>
                  <iframe id="userMap" src="" class="w-full h-[250px] mt-3 rounded-lg border" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                  <p class="text-xs text-gray-500 mt-2">Peta ini menampilkan area Balunijuk (default) atau lokasi Anda jika diizinkan.</p>
              </div>

              <div>
                  <h3 class="font-semibold mb-2">Daftar Menu Rekomendasi</h3>
                  <div id="recommendedUmkmListContainer">
                      <p class="text-sm text-gray-500">Memuat daftar rekomendasi...</p>
                  </div>
              </div>
          </div>
      </div>
      <div id="menuGrid" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6"></div>
    </section>

    <section id="sectionProfile" class="hidden">
      <h2 class="text-2xl font-bold mb-4 text-pink-600">Profil Pembeli Anda</h2>
      <div class="bg-white p-6 rounded-xl shadow max-w-lg">
        <p class="text-sm text-gray-600 mb-4">Perbarui informasi ini. Data akan digunakan otomatis saat checkout.</p>
        
        <div class="mb-3">
          <label class="block text-sm font-medium text-gray-700">Nama Lengkap</label>
          <input id="profileName" type="text" class="w-full border px-3 py-2 rounded" />
        </div>

        <div class="mb-3">
          <label class="block text-sm font-medium text-gray-700">Email (Username)</label>
          <input id="profileEmail" type="email" class="w-full border px-3 py-2 rounded bg-gray-100" disabled />
        </div>
        
        <div class="mb-3">
          <label class="block text-sm font-medium text-gray-700">Nomor Handphone</label>
          <input id="profileContact" type="tel" class="w-full border px-3 py-2 rounded" />
        </div>
        
        <div class="mb-4">
          <label class="block text-sm font-medium text-gray-700">Alamat Lengkap</label>
          <textarea id="profileAddress" class="w-full border px-3 py-2 rounded"></textarea>
        </div>
        
        <div class="border-t pt-4 mt-4">
            <h4 class="font-semibold mb-2">Ubah Password (Opsional)</h4>
            <input id="profilePassword" type="password" placeholder="Password Baru" class="w-full border px-3 py-2 mb-2 rounded" />
        </div>

        <button id="saveProfileBtn" class="w-full mt-4 py-2 rounded-full btn-pink">Simpan Perubahan</button>
      </div>
    </section>

    <section id="sectionSeller" class="hidden">
      <h2 class="text-2xl font-bold mb-6 text-pink-600">Dashboard Seller</h2>
      <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="bg-white p-4 rounded-xl shadow">
          <h4 class="font-semibold">Total Pesanan Diproses</h4>
          <p id="sellerTotalOrders" class="text-2xl font-bold text-pink-600">0</p>
        </div>
        <div class="bg-white p-4 rounded-xl shadow">
          <h4 class="font-semibold">Total Produk</h4>
          <p id="sellerTotalProducts" class="text-2xl font-bold text-pink-600">0</p>
        </div>
        <div class="bg-white p-4 rounded-xl shadow">
          <h4 class="font-semibold">Pesanan Terbaru</h4>
          <p id="sellerLatest" class="text-sm text-gray-700">-</p>
        </div>
      </div>
      <div class="mt-6 grid md:grid-cols-2 gap-6">
        <div class="bg-white p-4 rounded-xl shadow">
          <h3 class="font-semibold mb-3">List Order Menu</h3>
          <p class="text-sm text-gray-500 mb-3">Filter: Semua pesanan yang belum selesai (pending, processing, shipped).</p>
          <div id="sellerOrders" class="space-y-3">
            <p class="text-gray-500">Tidak ada pesanan aktif.</p>
          </div>
        </div>
        <div class="bg-white p-4 rounded-xl shadow">
          <h3 class="font-semibold mb-3">Management Product</h3>
          <p class="text-sm text-gray-500 mb-3">Kelola stok, harga, dan **lokasi UMKM** Anda.</p>
          <div id="sellerProducts" class="space-y-3">
            <p class="text-gray-500">Tidak ada produk.</p>
          </div>
          <button id="addProductBtn" class="mt-3 px-3 py-2 rounded-full btn-pink">Tambah Produk Baru</button>
        </div>
      </div>
      <p class="mt-4 text-sm text-gray-500">Catatan: Untuk demo satu file, data disimpan di Local Storage. Harap gunakan Akun Penjual: growee@gmail.com / 123456.</p>
    </section>

    <section id="sectionCheckout" class="hidden">
      <h2 class="text-2xl font-bold mb-4">Checkout</h2>
      <div class="grid md:grid-cols-2 gap-6">
        <div class="card bg-white p-4 rounded-xl shadow">
          <h3 class="font-semibold mb-3">Cart</h3>
          <div id="cartList" class="space-y-3"></div>
          <div class="border-t mt-4 pt-3 flex justify-between">
            <span>Total</span><strong id="cartTotal">Rp 0</strong>
          </div>
        </div>

        <div class="card bg-white p-4 rounded-xl shadow">
          <h3 class="font-semibold mb-3">Informasi Pengiriman</h3>
          <p id="checkoutNotice" class="mb-3 text-sm text-red-600"></p>
          
          <div class="mb-4 space-y-2">
            <p class="text-sm">Nama: <strong id="displayBuyerName">N/A</strong></p>
            <p class="text-sm">Kontak: <strong id="displayBuyerContact">N/A</strong></p>
            <p class="text-sm">Alamat: <strong id="displayBuyerAddress">N/A</strong></p>
            <p id="addressStatus" class="text-xs text-blue-600 mt-2">Lengkapi data di Profil Pembeli</p>
          </div>

          <h3 class="font-semibold mb-3 mt-6">Metode Pembayaran</h3>
          <div class="space-y-2">
            <label class="flex items-center space-x-2">
              <input type="radio" name="paymentMethod" value="cod" checked>
              <span>Cash on Delivery (COD)</span>
            </label>
            <label class="flex items-center space-x-2">
              <input type="radio" name="paymentMethod" value="qris">
              <span>QRIS (Scan Barcode)</span>
            </label>
          </div>
          
          <button id="placeOrderBtn" class="w-full mt-6 py-2 rounded-full btn-pink">Bayar Sekarang</button>
        </div>
      </div>
    </section>

    <section id="sectionQRIS" class="hidden text-center py-12">
        <h2 class="text-3xl font-bold mb-6 text-pink-600">Pembayaran QRIS</h2>
        <div class="bg-white p-6 rounded-xl shadow max-w-sm mx-auto">
            <p class="mb-4 text-sm text-gray-700">Scan QR Code di bawah untuk menyelesaikan pembayaran.</p>
            <img src="https://i.imgur.com/qCS0VXd.jpeg" alt="QRIS Code" class="w-full h-auto rounded-lg mb-4" />
            <p id="qrisTotalAmount" class="text-xl font-bold mb-4 text-gray-800">Total: Rp 0</p>
            <p class="text-sm text-red-500">Ini adalah QRIS demo. Setelah scan, klik "Selesai Bayar" untuk konfirmasi.</p>
            <button id="qrisConfirmBtn" class="w-full mt-4 py-2 rounded-full bg-green-500 hover:bg-green-600 text-white font-semibold">Selesai Bayar</button>
        </div>
    </section>

    <section id="sectionHistory" class="hidden">
        <h2 id="historyTitle" class="text-2xl font-bold mb-4 text-pink-600">History Pemesanan</h2>
        <div class="bg-white p-6 rounded-xl shadow">
            <p id="historyInfo" class="text-sm text-gray-600 mb-4"></p>
            <div id="historyList" class="space-y-4"></div>
        </div>
    </section>

  </main>

  <div id="productModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 flex items-center justify-center hidden z-50">
    <div class="bg-white p-6 rounded-xl shadow-2xl w-full max-w-md">
      <h3 id="productModalTitle" class="text-xl font-bold mb-4">Tambah Produk Baru</h3>
      <input type="hidden" id="productId" value="" />
      
      <div class="mb-3">
        <label class="block text-sm font-medium text-gray-700">Nama Produk</label>
        <input id="productName" type="text" class="w-full border px-3 py-2 rounded" required />
      </div>

      <div class="mb-3">
        <label class="block text-sm font-medium text-gray-700">Harga (Rp)</label>
        <input id="productPrice" type="number" class="w-full border px-3 py-2 rounded" required />
      </div>

      <div class="mb-3">
        <label class="block text-sm font-medium text-gray-700">Stok Awal</label>
        <input id="productStock" type="number" class="w-full border px-3 py-2 rounded" required />
      </div>
      
      <div class="mb-3">
        <label class="block text-sm font-medium text-gray-700">URL Gambar Produk</label>
        <input id="productImg" type="text" class="w-full border px-3 py-2 rounded" placeholder="Contoh: https://images.pexels.com/..." required />
        <p class="text-xs text-gray-500 mt-1">Gunakan URL gambar publik.</p>
      </div>

      <div class="mb-4">
        <label class="block text-sm font-medium text-gray-700">Link Google Maps UMKM (iFrame URL)</label>
        <input id="productUMKMMapLink" type="url" class="w-full border px-3 py-2 rounded" placeholder="Contoh: https://www.google.com/maps/embed?pb=..." />
        <p class="text-xs text-gray-500 mt-1">Link ini akan dilihat pembeli di detail produk. Kosongkan jika tidak ada lokasi spesifik.</p>
      </div>
      
      <div class="mb-4">
        <label class="flex items-center space-x-2">
            <input type="checkbox" id="productRecommended" class="w-4 h-4 text-pink-600 border-gray-300 rounded focus:ring-pink-500">
            <span class="text-sm font-medium text-gray-700">Jadikan Produk Rekomendasi</span>
        </label>
      </div>

      <div class="flex gap-2">
        <button id="saveProductBtn" class="px-3 py-2 rounded-full btn-pink">Simpan Produk</button>
        <button id="closeProductModalBtn" class="px-3 py-2 rounded-full border">Batal</button>
      </div>
    </div>
  </div>

  <div id="productDetailModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 flex items-center justify-center hidden z-50">
      <div class="bg-white p-6 rounded-xl shadow-2xl w-full max-w-lg">
          <h3 id="productDetailModalTitle" class="text-xl font-bold mb-4 text-pink-600">Detail Produk & Lokasi UMKM</h3>
          <p id="productDetailName" class="font-bold text-lg mb-2"></p>
          <p id="productDetailPrice" class="text-pink-600 font-semibold mb-3"></p>
          
          <h4 class="font-semibold mb-2 mt-4 text-gray-700">Lokasi Penjual (UMKM)</h4>
          <iframe id="productDetailMap" src="" class="w-full h-[250px] rounded-lg border" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
          <p id="productDetailMapStatus" class="text-xs text-gray-500 mt-2"></p>
          
          <div class="flex justify-end items-center mt-4">
              <button id="closeProductDetailModalBtn" class="px-3 py-2 rounded-full border text-gray-700">Tutup</button>
          </div>
      </div>
  </div>

  <div id="loginModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 flex items-center justify-center hidden z-50">
    <div class="bg-white p-6 rounded-xl shadow-2xl w-full max-w-sm">
      <h3 class="text-xl font-bold mb-4">Login ke GROWEE</h3>
      <input id="loginEmail" type="email" placeholder="Email" class="w-full border px-3 py-2 mb-3 rounded" />
      <input id="loginPassword" type="password" placeholder="Password" class="w-full border px-3 py-2 mb-4 rounded" />
      <p class="text-sm text-red-500 mb-3 hidden" id="loginStatus"></p>
      <button id="doLoginBtn" class="w-full py-2 rounded-full btn-pink">Login</button>
      <p class="text-center mt-3 text-sm">Belum punya akun? <a id="goToRegisterLink" class="text-pink-600 cursor-pointer">Daftar di sini</a></p>
      <p class="text-center mt-3 text-xs text-gray-500">Demo Akun Penjual: growee@gmail.com / 123456</p>
    </div>
  </div>

  <div id="registerModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 flex items-center justify-center hidden z-50">
    <div class="bg-white p-6 rounded-xl shadow-2xl w-full max-w-md">
      <h3 class="text-xl font-bold mb-4">Daftar Akun Pembeli Baru</h3>
      <p class="text-sm text-gray-500 mb-4">Mohon lengkapi data untuk pengiriman.</p>
      
      <input id="registerName" type="text" placeholder="Nama Lengkap" class="w-full border px-3 py-2 mb-3 rounded" required />
      <input id="registerEmail" type="email" placeholder="Email (Username)" class="w-full border px-3 py-2 mb-3 rounded" required />
      <input id="registerPassword" type="password" placeholder="Password" class="w-full border px-3 py-2 mb-3 rounded" required />
      <input id="registerContact" type="tel" placeholder="Nomor HP" class="w-full border px-3 py-2 mb-3 rounded" required />
      <textarea id="registerAddress" placeholder="Alamat Lengkap" class="w-full border px-3 py-2 mb-4 rounded" required></textarea>
      
      <p class="text-sm text-red-500 mb-3 hidden" id="registerStatus"></p>
      <button id="doRegisterBtn" class="w-full py-2 rounded-full btn-pink">Daftar</button>
      <p class="text-center mt-3 text-sm">Sudah punya akun? <a id="goToLoginLink" class="text-pink-600 cursor-pointer">Login di sini</a></p>
      <button id="closeRegisterBtn" class="text-gray-500 text-sm mt-3">Batal</button>
    </div>
  </div>

  <footer class="bg-white border-t border-gray-200 mt-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-8">
      <div>
        <h3 class="text-xl font-semibold text-gray-900">GROWEE</h3>
        <p class="mt-4 text-gray-600">
          GROWEE menghubungkan Anda dengan cita rasa terbaik dari UMKM lokal.
        </p>
      </div>
      <div>
        <h4 class="font-semibold text-gray-900">Company</h4>
        <ul class="mt-4 space-y-2">
          <li><a href="#" class="text-gray-600 hover:text-gray-800">About Us</a></li>
          <li><a href="#" class="text-gray-600 hover:text-gray-800">Careers</a></li>
          <li><a href="#" class="text-gray-600 hover:text-gray-800">Blog</a></li>
        </ul>
      </div>
      <div>
        <h4 class="font-semibold text-gray-900">Support</h4>
        <ul class="mt-4 space-y-2">
          <li><a href="#" class="text-gray-600 hover:text-gray-800">Contact Us</a></li>
          <li><a href="#" class="text-gray-600 hover:text-gray-800">FAQs</a></li>
          <li><a href="#" class="text-gray-600 hover:text-gray-800">Shipping</a></li>
        </ul>
      </div>
      <div>
        <h4 class="font-semibold text-gray-900">Legal</h4>
        <ul class="mt-4 space-y-2">
          <li><a href="#" class="text-gray-600 hover:text-gray-800">Terms of Service</a></li>
          <li><a href="#" class="text-gray-600 hover:text-gray-800">Privacy Policy</a></li>
        </ul>
      </div>
    </div>
    <div class="border-t border-gray-100 py-6">
      <p class="text-center text-gray-500 text-sm">© 2024 GROWEE. All rights reserved. Demo File.</p>
    </div>
  </footer>

  <script>
    // == Global Data (Initial Load / Defaults) ==
    const INITIAL_PRODUCTS = <?php echo json_encode($products); ?>;
    const INITIAL_USERS = <?php echo json_encode($demoUsers); ?>;
    
    let cart = JSON.parse(localStorage.getItem('hc_cart') || '[]');
    let currentUser = JSON.parse(localStorage.getItem('hc_currentUser') || 'null');
    let tempOrderData = null; 
    
    // URL Google Maps Embed yang valid untuk area default (misalnya Balunijuk)
    // Cara mendapatkan: Buka Google Maps -> Cari lokasi -> Klik 'Bagikan' -> Pilih 'Sematkan peta' -> Salin URL dari atribut 'src' pada iFrame.
    const DEFAULT_MAP_URL = 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3989.970514123514!2d106.11295287429188!3d-2.1434914980749026!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e22c1598585671d%3A0xc3d5b001a1c43734!2sBalunijuk%2C%20Kec.%20Merawang%2C%20Kabupaten%20Bangka%2C%20Kepulauan%20Bangka%20Belitung!5e0!3m2!1sid!2sid!4v1709289139366!5m2!1sid!2sid';

    // == DOM Elements ==
    const menuGrid = document.getElementById('menuGrid');
    const navCartCount = document.getElementById('navCartCount');
    const cartList = document.getElementById('cartList');
    const cartTotal = document.getElementById('cartTotal');
    const placeOrderBtn = document.getElementById('placeOrderBtn');
    
    // UMKM/Recommended Elements
    const recommendedUmkmListContainer = document.getElementById('recommendedUmkmListContainer');

    // Product Detail Modal Elements (re-purposed from old umkmDetailModal)
    const productDetailModal = document.getElementById('productDetailModal');
    const productDetailModalTitle = document.getElementById('productDetailModalTitle');
    const productDetailName = document.getElementById('productDetailName');
    const productDetailPrice = document.getElementById('productDetailPrice');
    const productDetailMap = document.getElementById('productDetailMap');
    const productDetailMapStatus = document.getElementById('productDetailMapStatus');
    const closeProductDetailModalBtn = document.getElementById('closeProductDetailModalBtn');
    
    // Maps Elements
    const userMap = document.getElementById('userMap');
    const statusEl = document.getElementById('status');
    
    // Sections
    const sectionMenu = document.getElementById('sectionMenu');
    const sectionCheckout = document.getElementById('sectionCheckout');
    const sectionQRIS = document.getElementById('sectionQRIS');
    const sectionProfile = document.getElementById('sectionProfile');
    const sectionSeller = document.getElementById('sectionSeller');
    const sectionHistory = document.getElementById('sectionHistory'); 

    // Header/Auth Elements (and others)
    const navProfile = document.getElementById('navProfile'); 
    const navMenu = document.getElementById('navMenu');
    const navCheckout = document.getElementById('navCheckout');
    const navHistory = document.getElementById('navHistory'); 
    const loginBtn = document.getElementById('loginBtn');
    const userGreeting = document.getElementById('userGreeting');
    const loginModal = document.getElementById('loginModal');
    const registerModal = document.getElementById('registerModal');
    const doLoginBtn = document.getElementById('doLoginBtn');
    const goToRegisterLink = document.getElementById('goToRegisterLink');
    const goToLoginLink = document.getElementById('goToLoginLink');
    const closeRegisterBtn = document.getElementById('closeRegisterBtn');
    const doRegisterBtn = document.getElementById('doRegisterBtn');
    const loginEmailInput = document.getElementById('loginEmail');
    const loginPasswordInput = document.getElementById('loginPassword');
    const loginStatus = document.getElementById('loginStatus');

    // Checkout Info Elements
    const displayBuyerName = document.getElementById('displayBuyerName');
    const displayBuyerContact = document.getElementById('displayBuyerContact');
    const displayBuyerAddress = document.getElementById('displayBuyerAddress');
    const addressStatus = document.getElementById('addressStatus');
    const qrisTotalAmount = document.getElementById('qrisTotalAmount');
    const qrisConfirmBtn = document.getElementById('qrisConfirmBtn');

    // Profile Elements
    const profileName = document.getElementById('profileName');
    const profileEmail = document.getElementById('profileEmail');
    const profileContact = document.getElementById('profileContact');
    const profileAddress = document.getElementById('profileAddress');
    const profilePassword = document.getElementById('profilePassword');
    const saveProfileBtn = document.getElementById('saveProfileBtn');

    // Seller Dashboard Elements
    const sellerOrdersEl = document.getElementById('sellerOrders');
    const sellerProductsEl = document.getElementById('sellerProducts');
    const sellerTotalOrders = document.getElementById('sellerTotalOrders');
    const sellerTotalProducts = document.getElementById('sellerTotalProducts');
    const sellerLatest = document.getElementById('sellerLatest');
    const addProductBtn = document.getElementById('addProductBtn');

    // Product Modal Elements
    const productModal = document.getElementById('productModal');
    const productModalTitle = document.getElementById('productModalTitle');
    const productIdInput = document.getElementById('productId');
    const productNameInput = document.getElementById('productName');
    const productPriceInput = document.getElementById('productPrice');
    const productStockInput = document.getElementById('productStock');
    const productImgInput = document.getElementById('productImg');
    // NEW ADMIN INPUTS
    const productUMKMMapLinkInput = document.getElementById('productUMKMMapLink');
    const productRecommendedCheckbox = document.getElementById('productRecommended');
    
    const closeProductModalBtn = document.getElementById('closeProductModalBtn');
    const saveProductBtn = document.getElementById('saveProductBtn');

    // History Elements 
    const historyTitle = document.getElementById('historyTitle');
    const historyInfo = document.getElementById('historyInfo');
    const historyList = document.getElementById('historyList');

    // == Utility Functions ==

    function uid(prefix = 'id') {
      return prefix + '-' + Math.random().toString(36).substring(2, 9);
    }

    function formatRupiah(number) {
        return new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR',
            minimumFractionDigits: 0
        }).format(number);
    }
    
    // Geolocation Functions (Updated Map URL logic)
    function getLocation() {
        if (navigator.geolocation) {
            statusEl.innerHTML = "Mendeteksi lokasi...";
            navigator.geolocation.getCurrentPosition(showPosition, showError);
        } else {
            statusEl.innerHTML = "Browser tidak mendukung GPS. Menampilkan area default.";
            userMap.src = DEFAULT_MAP_URL;
        }
    }

    function showPosition(position) {
        let lat = position.coords.latitude;
        let lon = position.coords.longitude;

        statusEl.innerHTML = "Lokasi ditemukan ✔";

        // Menggunakan format URL maps embed, dengan menambahkan koordinat user ke URL default
        // Ini akan menempatkan marker user di peta Balunijuk default (tidak optimal, tapi memenuhi demo)
        // Solusi yang lebih baik adalah menggunakan Google Maps JS API dengan API Key.
        userMap.src = DEFAULT_MAP_URL + `&q=${lat},${lon}`;
    }

    function showError(error) {
        let errorMsg = "Terjadi kesalahan yang tidak diketahui. Menampilkan area default.";
        switch(error.code) {
            case error.PERMISSION_DENIED:
                errorMsg = "Akses lokasi ditolak oleh pengguna. Menampilkan area default.";
                break;
            case error.POSITION_UNAVAILABLE:
                errorMsg = "Informasi lokasi tidak tersedia. Menampilkan area default.";
                break;
            case error.TIMEOUT:
                errorMsg = "Waktu deteksi lokasi habis. Menampilkan area default.";
                break;
            // case error.UNKNOWN_ERROR:
            //     errorMsg = "Terjadi kesalahan yang tidak diketahui. Menampilkan area default.";
            //     break;
        }
        statusEl.innerHTML = errorMsg;
        userMap.src = DEFAULT_MAP_URL; // Revert to default map
    }

    // NEW: Recommended UMKM List Rendering (Based on products)
    function renderRecommendedUMKM() {
        recommendedUmkmListContainer.innerHTML = '';
        const products = getProducts();
        
        const recommendedProducts = products.filter(p => p.recommended === true);

        if (recommendedProducts.length === 0) {
             recommendedUmkmListContainer.innerHTML = `
                <div class="text-sm text-gray-500 p-4 border rounded-lg">
                    Belum ada produk yang direkomendasikan. Admin dapat mengaturnya di Dashboard Seller.
                </div>
            `;
            return;
        }

        recommendedProducts.forEach(p => {
            const card = document.createElement('div');
            card.className = 'umkm-card flex justify-between items-center';
            card.innerHTML = `
                <div>
                    <h3 class="font-semibold text-gray-900">${p.name}</h3>
                    <p class="text-sm text-pink-600 mt-1">${formatRupiah(p.price)}</p>
                </div>
                <button onclick="openProductDetailModal('${p.id}')" class="text-sm px-3 py-1 rounded-full btn-pink">
                    Lihat Lokasi
                </button>
            `;
            recommendedUmkmListContainer.appendChild(card);
        });
        
        closeProductDetailModalBtn.addEventListener('click', () => productDetailModal.classList.add('hidden'));
        productDetailModal.addEventListener('click', (e) => { if (e.target === productDetailModal) productDetailModal.classList.add('hidden'); });
    }
    
    function openProductDetailModal(productId) {
        const product = getProducts().find(p => p.id === productId);
        if (product) {
            productDetailName.textContent = product.name;
            productDetailPrice.textContent = formatRupiah(product.price);
            productDetailModal.classList.remove('hidden');

            if (product.umkm_map_link && product.umkm_map_link.trim() !== '') {
                productDetailMap.src = product.umkm_map_link;
                productDetailMapStatus.textContent = 'Lokasi UMKM untuk produk ini: ' + product.name;
            } else {
                productDetailMap.src = DEFAULT_MAP_URL; // Fallback to Balunijuk default map
                productDetailMapStatus.textContent = 'Alamat UMKM belum diisi. Menampilkan peta Balunijuk default.';
            }
        }
    }


    // == Core Logic ==

    function getProducts() {
        const storedProducts = localStorage.getItem('hc_products');
        if (storedProducts) {
            return JSON.parse(storedProducts);
        }
        // Initialize if not present
        localStorage.setItem('hc_products', JSON.stringify(INITIAL_PRODUCTS));
        return INITIAL_PRODUCTS;
    }

    function saveProducts(products) {
        localStorage.setItem('hc_products', JSON.stringify(products));
        loadProducts(); // Rerender products
        renderRecommendedUMKM(); // Rerender recommended list
    }

    function loadProducts() {
      const products = getProducts();
      menuGrid.innerHTML = '';
      sellerProductsEl.innerHTML = '';
      let activeProductCount = 0;

      products.forEach(p => {
        // Render Product Card for Menu
        const card = document.createElement('div');
        card.className = 'bg-white rounded-xl shadow overflow-hidden';
        card.innerHTML = `
          <img src="${p.img}" alt="${p.name}" class="card-img w-full object-cover" />
          <div class="p-4">
            <h3 class="font-bold text-lg">${p.name}</h3>
            <p class="text-pink-600 font-semibold mt-1">${formatRupiah(p.price)}</p>
            <p class="text-sm text-gray-500 mt-1">Stok: ${p.stock}</p>
            
            ${p.umkm_map_link ? 
                `<button onclick="openProductDetailModal('${p.id}')" class="w-full mt-3 py-2 rounded-full border border-pink-500 text-pink-600 bg-pink-50 hover:bg-pink-100 text-sm">
                    Lihat Lokasi UMKM
                </button>` : ''
            }

            <button onclick="addToCart('${p.id}')" class="w-full mt-2 py-2 rounded-full btn-pink ${p.stock > 0 ? '' : 'opacity-50 cursor-not-allowed'}" ${p.stock > 0 ? '' : 'disabled'}>
              ${p.stock > 0 ? 'Tambah ke Keranjang' : 'Stok Habis'}
            </button>
          </div>
        `;
        menuGrid.appendChild(card);

        // Render Product List for Seller Dashboard
        if (currentUser && currentUser.role === 'seller') {
            activeProductCount++;
            const sellerItem = document.createElement('div');
            sellerItem.className = 'p-3 rounded border flex justify-between items-center';
            sellerItem.innerHTML = `
                <div>
                    <div class="font-semibold">${p.name} (${formatRupiah(p.price)})</div>
                    <div class="text-sm text-gray-600">Stok: ${p.stock} | Rekomendasi: ${p.recommended ? 'Ya' : 'Tidak'}</div>
                </div>
                <div class="flex gap-2">
                    <button onclick="openProductModal('${p.id}')" class="text-sm text-blue-600 hover:text-blue-800">Edit</button>
                    <button onclick="deleteProduct('${p.id}')" class="text-sm text-red-600 hover:text-red-800">Hapus</button>
                </div>
            `;
            sellerProductsEl.appendChild(sellerItem);
        }
      });

      if (currentUser && currentUser.role === 'seller') {
        sellerTotalProducts.textContent = activeProductCount;
        if (activeProductCount === 0) {
            sellerProductsEl.innerHTML = '<p class="text-gray-500">Tidak ada produk.</p>';
        }
      }
    }

    function addToCart(productId) {
      const products = getProducts();
      const product = products.find(p => p.id === productId);

      if (product && product.stock > 0) {
        const cartItem = cart.find(item => item.id === productId);
        if (cartItem) {
          cartItem.qty++;
        } else {
          cart.push({ id: productId, name: product.name, price: product.price, qty: 1 });
        }
        localStorage.setItem('hc_cart', JSON.stringify(cart));
        updateCartCount();
        alert(`Berhasil menambahkan ${product.name} ke keranjang!`);
      } else {
        alert('Stok produk habis!');
      }
    }

    function updateCartCount() {
      const totalItems = cart.reduce((sum, item) => sum + item.qty, 0);
      navCartCount.textContent = totalItems;
      navCheckout.classList[totalItems > 0 ? 'remove' : 'add']('opacity-50');
      navCheckout.disabled = totalItems === 0;
      renderCart();
    }

    function renderCart() {
      cartList.innerHTML = '';
      let total = 0;
      if (cart.length === 0) {
        cartList.innerHTML = '<p class="text-gray-500">Keranjang kosong.</p>';
        cartTotal.textContent = formatRupiah(0);
        placeOrderBtn.disabled = true;
        return;
      }

      cart.forEach((item, index) => {
        const itemTotal = item.price * item.qty;
        total += itemTotal;
        const listItem = document.createElement('div');
        listItem.className = 'flex justify-between items-center border-b pb-2';
        listItem.innerHTML = `
          <div>
            <div class="font-medium">${item.name}</div>
            <div class="text-sm text-gray-500">${item.qty} x ${formatRupiah(item.price)}</div>
          </div>
          <div class="text-right">
            <div class="font-semibold">${formatRupiah(itemTotal)}</div>
            <button onclick="removeFromCart(${index})" class="text-xs text-red-500 hover:text-red-700">Hapus</button>
          </div>
        `;
        cartList.appendChild(listItem);
      });

      cartTotal.textContent = formatRupiah(total);
      placeOrderBtn.disabled = false;
    }

    function removeFromCart(index) {
      cart.splice(index, 1);
      localStorage.setItem('hc_cart', JSON.stringify(cart));
      updateCartCount();
    }

    function renderCheckoutInfo() {
      if (!currentUser || currentUser.role !== 'buyer') {
        checkoutNotice.textContent = 'Anda harus login sebagai Pembeli untuk melanjutkan checkout!';
        placeOrderBtn.disabled = true;
        displayBuyerName.textContent = displayBuyerContact.textContent = displayBuyerAddress.textContent = 'N/A';
        addressStatus.textContent = '';
        return;
      }
      checkoutNotice.textContent = '';

      const allUsers = JSON.parse(localStorage.getItem('hc_allUsers') || '[]');
      const loggedInUser = allUsers.find(u => u.email === currentUser.email);

      if (loggedInUser && loggedInUser.role === 'buyer') {
          displayBuyerName.textContent = loggedInUser.name || 'Lengkapi data Anda!';
          displayBuyerContact.textContent = loggedInUser.contact || 'Lengkapi data Anda!';
          displayBuyerAddress.textContent = loggedInUser.address || 'Lengkapi data Anda!';

          if (!loggedInUser.name || !loggedInUser.contact || !loggedInUser.address) {
              addressStatus.textContent = 'PERHATIAN: Data pengiriman belum lengkap! Mohon update akun Anda.';
              addressStatus.classList.remove('text-blue-600');
              addressStatus.classList.add('text-red-600');
              placeOrderBtn.disabled = true;
          } else {
              addressStatus.textContent = 'Status: Data diambil dari akun Anda.';
              addressStatus.classList.remove('text-red-600');
              addressStatus.classList.add('text-blue-600');
              placeOrderBtn.disabled = false;
          }
      } else {
          displayBuyerName.textContent = displayBuyerContact.textContent = displayBuyerAddress.textContent = 'N/A';
          addressStatus.textContent = 'ERROR: Akun tidak ditemukan atau bukan Pembeli.';
          addressStatus.classList.remove('text-blue-600');
          addressStatus.classList.add('text-red-600');
          placeOrderBtn.disabled = true;
      }
    }

    function placeOrder() {
        if (cart.length === 0) {
            alert('Keranjang kosong!');
            return;
        }

        if (!currentUser || currentUser.role !== 'buyer') {
            alert('Anda harus login sebagai Pembeli untuk checkout.');
            return;
        }

        const selectedPayment = document.querySelector('input[name="paymentMethod"]:checked').value;
        const totalAmount = cart.reduce((sum, item) => sum + (item.price * item.qty), 0);
        const allUsers = JSON.parse(localStorage.getItem('hc_allUsers') || '[]');
        const loggedInUser = allUsers.find(u => u.email === currentUser.email);

        if (!loggedInUser || !loggedInUser.name || !loggedInUser.contact || !loggedInUser.address) {
            alert('Lengkapi Nama, Nomor HP, dan Alamat di Profil Pembeli sebelum checkout.');
            return;
        }

        const orderData = {
            id: uid('order'),
            buyerName: loggedInUser.name,
            contact: loggedInUser.contact,
            address: loggedInUser.address,
            email: currentUser.email,
            items: cart.map(i => ({ id: i.id, name: i.name, price: i.price, qty: i.qty })),
            total: totalAmount,
            paymentMethod: selectedPayment,
            status: 'pending',
            date: new Date().toLocaleString()
        };

        if (selectedPayment === 'qris') {
            tempOrderData = orderData;
            qrisTotalAmount.textContent = `Total: ${formatRupiah(totalAmount)}`;
            showSection('qris');
        } else { // COD
            processFinalOrder(orderData);
        }

        // Deduct stock
        let products = getProducts();
        cart.forEach(cartItem => {
            const productIndex = products.findIndex(p => p.id === cartItem.id);
            if (productIndex !== -1) {
                products[productIndex].stock = Math.max(0, products[productIndex].stock - cartItem.qty);
            }
        });
        saveProducts(products); // Also calls loadProducts()
    }

    /* Dedicated function to finalize and save the order */
    function processFinalOrder(orderData) {
        const orders = JSON.parse(localStorage.getItem('hc_orders') || '[]');
        orders.push(orderData);
        localStorage.setItem('hc_orders', JSON.stringify(orders));

        // clear cart
        cart = [];
        localStorage.setItem('hc_cart', JSON.stringify(cart));
        updateCartCount();

        // Clear temp data if any
        tempOrderData = null; 

        // Update seller dashboard & history
        refreshSellerData();
        refreshHistoryData();

        // Navigate back to menu and show success
        showSection('menu');
        alert(`Pesanan ${orderData.id} berhasil dibuat dengan metode ${orderData.paymentMethod}!`);
    }
    
    function confirmQRISPayment() {
        if (tempOrderData) {
            tempOrderData.status = 'processing'; // Mark as processing since payment is confirmed
            processFinalOrder(tempOrderData);
        }
    }

    function showQRIS() {
        if (tempOrderData) {
            sectionQRIS.classList.remove('hidden');
        } else {
            alert('Tidak ada pesanan yang menunggu pembayaran QRIS.');
            showSection('menu');
        }
    }

    // == Auth Logic ==
    function login() {
        const email = loginEmailInput.value;
        const pwd = loginPasswordInput.value;
        const allUsers = JSON.parse(localStorage.getItem('hc_allUsers') || '[]');
        const user = allUsers.find(u => u.email === email && u.password === pwd);

        loginStatus.classList.add('hidden');
        if (user) {
            currentUser = { email: user.email, role: user.role, name: user.name };
            localStorage.setItem('hc_currentUser', JSON.stringify(currentUser));
            loginModal.classList.add('hidden');
            loginEmailInput.value = loginPasswordInput.value = '';
            applyAuthUI();
            showSection('menu');
            alert(`Selamat datang, ${user.name || user.email}!`);
        } else {
            loginStatus.textContent = 'Email atau password salah.';
            loginStatus.classList.remove('hidden');
        }
    }

    function doRegister() {
        const name = registerName.value.trim();
        const email = registerEmail.value.trim();
        const pwd = registerPassword.value.trim();
        const contact = registerContact.value.trim();
        const address = registerAddress.value.trim();

        registerStatus.classList.add('hidden');

        if (!name || !email || !pwd || !contact || !address) {
            registerStatus.textContent = 'Semua kolom wajib diisi.';
            registerStatus.classList.remove('hidden');
            return;
        }

        let allUsers = JSON.parse(localStorage.getItem('hc_allUsers') || '[]');

        if(allUsers.find(u => u.email === email)){
            registerStatus.textContent = 'Email sudah terdaftar. Silakan login.';
            registerStatus.classList.remove('hidden');
            return;
        }

        const newUser = { email: email, password: pwd, role: "buyer", name: name, contact: contact, address: address };
        allUsers.push(newUser);
        localStorage.setItem('hc_allUsers', JSON.stringify(allUsers));

        currentUser = { email: newUser.email, role: newUser.role, name: newUser.name };
        localStorage.setItem('hc_currentUser', JSON.stringify(currentUser));

        registerName.value = registerEmail.value = registerPassword.value = registerContact.value = registerAddress.value = '';
        registerModal.classList.add('hidden');
        applyAuthUI();
        showSection('menu');
        alert(`Registrasi Berhasil! Selamat datang, ${name}.`);
    }
    
    function logout() {
        currentUser = null;
        localStorage.removeItem('hc_currentUser');
        applyAuthUI();
        showSection('menu');
        alert('Anda telah logout.');
    }

    function applyAuthUI() {
        const allUsers = JSON.parse(localStorage.getItem('hc_allUsers') || '[]');
        if (allUsers.length === 0) {
            localStorage.setItem('hc_allUsers', JSON.stringify(INITIAL_USERS));
        }
        updateHeaderUI();
    }
    
    function updateHeaderUI() {
        const isUserLoggedIn = !!currentUser;
        loginBtn.title = isUserLoggedIn ? 'Logout' : 'Login / Register';

        if (isUserLoggedIn) {
            loginBtn.innerHTML = `
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1m0-10V4m-2 5a2 2 0 11-4 0 2 2 0 014 0zM5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                </svg>
            `;
            
            userGreeting.classList.remove('hidden');
            userGreeting.textContent = `Hai, ${currentUser.name || currentUser.email}!`;
            
            navProfile.classList.remove('hidden');
            navHistory.classList.remove('hidden'); // History visible when logged in

            if (currentUser.role === 'seller') {
                navProfile.textContent = 'Dashboard Seller';
                navProfile.setAttribute('data-target-section', 'seller');
            } else if (currentUser.role === 'buyer') {
                navProfile.textContent = 'Profil Pembeli';
                navProfile.setAttribute('data-target-section', 'profile');
            } else {
                navProfile.classList.add('hidden');
            }
        } else {
            loginBtn.innerHTML = `
              <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M5.121 17.804A9 9 0 1118.364 4.56M15 11h6m0 0l-3-3m3 3l-3 3" />
              </svg>
            `;
            userGreeting.classList.add('hidden');
            navProfile.classList.add('hidden');
            navHistory.classList.add('hidden');
        }
    }

    function saveBuyerProfile() {
        if (!currentUser || currentUser.role !== 'buyer') {
            alert('Akses ditolak. Anda bukan Pembeli.');
            return;
        }

        const newName = profileName.value.trim();
        const newContact = profileContact.value.trim();
        const newAddress = profileAddress.value.trim();
        const newPassword = profilePassword.value.trim();

        if (!newName || !newContact || !newAddress) {
            alert('Nama, Nomor HP, dan Alamat wajib diisi.');
            return;
        }

        let allUsers = JSON.parse(localStorage.getItem('hc_allUsers') || '[]');
        const userIndex = allUsers.findIndex(u => u.email === currentUser.email);

        if (userIndex !== -1) {
            allUsers[userIndex].name = newName;
            allUsers[userIndex].contact = newContact;
            allUsers[userIndex].address = newAddress;
            if(newPassword) {
                allUsers[userIndex].password = newPassword;
                alert('Profil dan Password berhasil diperbarui!');
            } else {
                alert('Profil berhasil diperbarui!');
            }

            currentUser.name = newName;
            localStorage.setItem('hc_currentUser', JSON.stringify(currentUser));
            localStorage.setItem('hc_allUsers', JSON.stringify(allUsers));
            applyAuthUI();
            profilePassword.value = '';
            showSection('menu');
        }
    }
    
    // == Seller Dashboard Logic ==

    function refreshSellerData() {
        if (!currentUser || currentUser.role !== 'seller') return;

        const orders = JSON.parse(localStorage.getItem('hc_orders') || '[]');
        const activeOrders = orders.filter(o => o.status !== 'delivered' && o.status !== 'cancelled');
        
        sellerTotalOrders.textContent = activeOrders.length;
        sellerOrdersEl.innerHTML = '';

        if (activeOrders.length === 0) {
            sellerOrdersEl.innerHTML = '<p class="text-gray-500">Tidak ada pesanan aktif.</p>';
            sellerLatest.textContent = '-';
            return;
        }

        const latestOrder = activeOrders[activeOrders.length - 1];
        sellerLatest.textContent = `${latestOrder.buyerName}: ${latestOrder.items.length} item`;

        activeOrders.slice().reverse().forEach(o => {
            const card = document.createElement('div');
            card.className = 'p-3 rounded border shadow-sm';
            
            let statusOptions = '';
            const statuses = ['pending', 'processing', 'shipped', 'delivered', 'cancelled'];
            
            statuses.forEach(s => {
                const isSelected = s === o.status ? 'selected' : '';
                statusOptions += `<option value="${s}" ${isSelected}>${s.charAt(0).toUpperCase() + s.slice(1)}</option>`;
            });

            card.innerHTML = `
                <div class="flex justify-between items-start">
                    <div>
                        <div class="font-semibold">${o.buyerName} <span class="text-sm text-gray-500">(${o.contact})</span></div>
                        <div class="text-sm text-gray-600">ID: ${o.id} | Tgl: ${o.date.split(',')[0]}</div>
                        <div class="text-sm font-bold text-pink-600">${formatRupiah(o.total)} (${o.paymentMethod.toUpperCase()})</div>
                        <ul class="list-disc list-inside text-xs text-gray-700 mt-1">
                            ${o.items.map(item => `<li>${item.name} x ${item.qty}</li>`).join('')}
                        </ul>
                    </div>
                    <div class="text-right">
                        <select onchange="updateOrderStatus('${o.id}', this.value)" class="p-1 border rounded text-sm bg-white">
                            ${statusOptions}
                        </select>
                        <button onclick="deleteOrder('${o.id}')" class="text-xs text-red-600 hover:text-red-800 mt-2 block">Hapus</button>
                    </div>
                </div>
            `;
            sellerOrdersEl.appendChild(card);
        });
    }

    function updateOrderStatus(orderId, newStatus) {
        let orders = JSON.parse(localStorage.getItem('hc_orders') || '[]');
        const orderIndex = orders.findIndex(o => o.id === orderId);
        
        if (orderIndex !== -1) {
            orders[orderIndex].status = newStatus;
            localStorage.setItem('hc_orders', JSON.stringify(orders));
            refreshSellerData();
            refreshHistoryData();
            alert(`Status pesanan ${orderId} diubah menjadi ${newStatus}.`);
        }
    }
    
    function deleteOrder(orderId) {
        if (!confirm(`Yakin ingin menghapus pesanan ${orderId}? Ini akan dihapus permanen.`)) return;

        let orders = JSON.parse(localStorage.getItem('hc_orders') || '[]');
        orders = orders.filter(o => o.id !== orderId);
        localStorage.setItem('hc_orders', JSON.stringify(orders));
        refreshSellerData();
        refreshHistoryData();
        alert(`Pesanan ${orderId} berhasil dihapus.`);
    }

    function openProductModal(productId = false) {
        productIdInput.value = '';
        productNameInput.value = '';
        productPriceInput.value = '';
        productStockInput.value = 1;
        productImgInput.value = '';
        productUMKMMapLinkInput.value = ''; // NEW
        productRecommendedCheckbox.checked = false; // NEW

        if (productId) {
            const products = getProducts();
            const p = products.find(prod => prod.id === productId);
            if (p) {
                productModalTitle.textContent = 'Edit Produk';
                productIdInput.value = p.id;
                productNameInput.value = p.name;
                productPriceInput.value = p.price;
                productStockInput.value = p.stock;
                productImgInput.value = p.img;
                productUMKMMapLinkInput.value = p.umkm_map_link || ''; // NEW
                productRecommendedCheckbox.checked = p.recommended || false; // NEW
            }
        } else {
            productModalTitle.textContent = 'Tambah Produk Baru';
        }
        productModal.classList.remove('hidden');
    }

    function deleteProduct(productId) {
        if (!confirm('Yakin ingin menghapus produk ini?')) return;
        let products = getProducts();
        products = products.filter(p => p.id !== productId);
        saveProducts(products);
        alert('Produk berhasil dihapus.');
    }

    function saveProduct() {
        const id = productIdInput.value;
        const name = productNameInput.value.trim();
        const price = parseInt(productPriceInput.value);
        const stock = parseInt(productStockInput.value);
        const img = productImgInput.value.trim();
        const umkmMapLink = productUMKMMapLinkInput.value.trim(); // NEW
        const recommended = productRecommendedCheckbox.checked; // NEW

        if (!name || isNaN(price) || isNaN(stock) || !img) {
            alert('Nama, Harga, Stok, dan URL Gambar wajib diisi dengan benar.');
            return;
        }

        let products = getProducts();

        if (id) {
            const index = products.findIndex(p => p.id === id);
            if (index !== -1) {
                products[index].name = name;
                products[index].price = price;
                products[index].stock = stock;
                products[index].img = img;
                products[index].umkm_map_link = umkmMapLink; // NEW
                products[index].recommended = recommended; // NEW
            }
        } else {
            const newP = { id: uid('p'), name, price, stock: stock, img: img, umkm_map_link: umkmMapLink, recommended: recommended };
            products.push(newP);
        }

        saveProducts(products);
        productModal.classList.add('hidden');
        alert('Produk berhasil disimpan/diperbarui.');
    }

    // === HISTORY FEATURE ===
    function refreshHistoryData() {
        if (!currentUser) return;

        let orders = JSON.parse(localStorage.getItem('hc_orders') || '[]');

        if (currentUser.role === 'buyer') {
            orders = orders.filter(o => o.email === currentUser.email);
            historyTitle.textContent = 'History Pemesanan Anda';
            historyInfo.textContent = 'Menampilkan semua pesanan yang pernah Anda buat.';
        } else if (currentUser.role === 'seller') {
            historyTitle.textContent = 'History Pemesanan (Semua Data)';
            historyInfo.textContent = 'Menampilkan semua pesanan dari seluruh pembeli.';
        } else {
            historyTitle.textContent = 'History Pemesanan';
            historyInfo.textContent = 'Role tidak dikenali.';
        }

        historyList.innerHTML = '';
        if (orders.length === 0) {
            historyList.innerHTML = '<p class="text-center text-gray-500">Belum ada riwayat pemesanan.</p>';
            return;
        }

        orders.slice().reverse().forEach(o => {
            let statusColor = 'text-gray-500';
            if (o.status === 'processing' || o.status === 'shipped') statusColor = 'text-blue-600';
            if (o.status === 'delivered') statusColor = 'text-green-600';
            if (o.status === 'cancelled') statusColor = 'text-red-600';

            const card = document.createElement('div');
            card.className = 'p-3 border rounded-lg';
            card.innerHTML = `
                <div class="flex justify-between items-start">
                    <div>
                        <div class="font-semibold">${o.id}</div>
                        <div class="text-sm text-gray-600">${o.date}</div>
                        <div class="text-sm mt-2">${o.items.map(it => it.name + ' x' + it.qty).join(', ')}</div>
                    </div>
                    <div class="text-right">
                        <div class="font-bold text-pink-600">${formatRupiah(o.total)}</div>
                        <div class="text-sm ${statusColor} font-semibold">${(o.status || '').toUpperCase()}</div>
                        <div class="text-xs text-gray-700">${(o.paymentMethod || '').toUpperCase()}</div>
                    </div>
                </div>
            `;
            historyList.appendChild(card);
        });
    }

    // == Section Visibility (Routing) ==
    function showSection(section) {
      sectionMenu.classList.add('hidden');
      sectionCheckout.classList.add('hidden');
      sectionProfile.classList.add('hidden');
      sectionSeller.classList.add('hidden');
      sectionQRIS.classList.add('hidden');
      sectionHistory.classList.add('hidden');

      if(section === 'menu') {
        sectionMenu.classList.remove('hidden');
      } else if(section === 'checkout') {
        sectionCheckout.classList.remove('hidden');
        renderCheckoutInfo(); 
      } else if(section === 'profile') {
          if(currentUser && currentUser.role === 'buyer') {
              sectionProfile.classList.remove('hidden');
              const allUsers = JSON.parse(localStorage.getItem('hc_allUsers') || '[]');
              const loggedInUser = allUsers.find(u => u.email === currentUser.email);
              if (loggedInUser) {
                  profileName.value = loggedInUser.name || '';
                  profileEmail.value = loggedInUser.email;
                  profileContact.value = loggedInUser.contact || '';
                  profileAddress.value = loggedInUser.address || '';
                  profilePassword.value = '';
              }
          } else {
              alert('Akses ditolak. Anda harus login sebagai Pembeli untuk melihat profil.');
              showSection('menu');
          }
      } else if(section === 'seller') {
        if(currentUser && currentUser.role === 'seller'){
          sectionSeller.classList.remove('hidden');
          refreshSellerData(); 
          loadProducts(); // Load products also refreshes recommended list in the menu (via saveProducts)
        } else {
          alert('Akses ditolak. Anda bukan Penjual.');
          showSection('menu');
        }
      } else if(section === 'qris') { 
        showQRIS();
      } else if(section === 'history') {
        if (currentUser) {
            sectionHistory.classList.remove('hidden');
            refreshHistoryData();
        } else {
            alert('Anda harus login untuk melihat riwayat pemesanan.');
            showSection('menu');
        }
      }
    }

    // == Event Listeners ==

    // Dynamic Login/Logout Button
    loginBtn.addEventListener('click', () => {
        if (currentUser) {
            logout();
        } else {
            loginModal.classList.remove('hidden');
        }
    });

    // Dynamic Profile/Dashboard Button
    navProfile.addEventListener('click', () => {
        const targetSection = navProfile.getAttribute('data-target-section');
        if (targetSection) {
            showSection(targetSection);
        }
    });

    navMenu.addEventListener('click', ()=> showSection('menu'));
    navCheckout.addEventListener('click', ()=> showSection('checkout'));
    navHistory.addEventListener('click', () => showSection('history')); 

    // Modals & Auth
    loginModal.addEventListener('click', (e) => { if (e.target === loginModal) loginModal.classList.add('hidden'); });
    doLoginBtn.addEventListener('click', login);
    goToRegisterLink.addEventListener('click', () => {
        loginModal.classList.add('hidden');
        registerModal.classList.remove('hidden');
    });
    goToLoginLink.addEventListener('click', () => {
        registerModal.classList.add('hidden');
        loginModal.classList.remove('hidden');
    });
    closeRegisterBtn.addEventListener('click', () => registerModal.classList.add('hidden'));
    doRegisterBtn.addEventListener('click', doRegister);
    
    // Checkout & QRIS
    placeOrderBtn.addEventListener('click', placeOrder);
    qrisConfirmBtn.addEventListener('click', confirmQRISPayment);

    // Profile
    saveProfileBtn.addEventListener('click', saveBuyerProfile);

    // Seller Product Management
    addProductBtn.addEventListener('click', () => openProductModal(false));
    closeProductModalBtn.addEventListener('click', () => productModal.classList.add('hidden'));
    saveProductBtn.addEventListener('click', saveProduct);
    
    // Auto-close detail modal
    closeProductDetailModalBtn.addEventListener('click', () => productDetailModal.classList.add('hidden'));

    // == Storage sync (auto-update for seller & history) ==
    window.addEventListener('storage', (e) => {
      if(e.key === 'hc_orders' || e.key === 'hc_products'){
        refreshSellerData();
        loadProducts();
        refreshHistoryData();
      }
    });

    // Auto-refresh seller dashboard & history every 3 seconds if active
    setInterval(()=> {
      if(currentUser && currentUser.role === 'seller' && !sectionSeller.classList.contains('hidden')){
        refreshSellerData();
        loadProducts();
      }
      if(!sectionHistory.classList.contains('hidden')) {
        refreshHistoryData();
      }
    }, 3000);

    // == Init ==
    function init(){
      currentUser = JSON.parse(localStorage.getItem('hc_currentUser') || 'null');
      loadProducts();
      updateCartCount();
      applyAuthUI();
      renderRecommendedUMKM(); // NEW: Render Recommended List
      showSection('menu');
      // Set default map source on load to Balunijuk area demo
      userMap.src = DEFAULT_MAP_URL;
    }

    init();
  </script>

</body>
</html>