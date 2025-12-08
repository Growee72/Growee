<?php
// VEGAN CAFE - Re-styled based on hopecafe.php with Purple/Pink gradient theme and Vegan Essentials layout

// Basic PHP rendering: product list is provided by PHP so you can edit server-side easily.
$products = [
    ["id" => "smoothie-1", "name" => "Strawberry Smoothie", "price" => 25000, "img" => "https://images.pexels.com/photos/4753650/pexels-photo-4753650.jpeg", "stock" => 20],
    ["id" => "coffee-1", "name" => "Cappuccino", "price" => 28000, "img" => "https://images.pexels.com/photos/3551717/pexels-photo-3551717.jpeg", "stock" => 20],
    ["id" => "ice-1", "name" => "Vanilla Ice Cream", "price" => 15000, "img" => "https://images.pexels.com/photos/461430/pexels-photo-461430.jpeg", "stock" => 20],
    ["id" => "bread-1", "name" => "Garlic Bread", "price" => 20000, "img" => "https://images.pexels.com/photos/6170675/pexels-photo-6170675.jpeg", "stock" => 15],
    ["id" => "dessert-1", "name" => "Chocolate Cake", "price" => 35000, "img" => "https://images.pexels.com/photos/291528/pexels-photo-291528.jpeg", "stock" => 15],
    ["id" => "snack-1", "name" => "Donut", "price" => 15000, "img" => "https://images.pexels.com/photos/4686958/pexels-photo-4686958.jpeg", "stock" => 15]
];

// Demo users hardcoded (for client-side demo login)
$demoUsers = [
    ["email" => "hope@gmail.com", "password" => "12122004", "role" => "seller", "name" => "Admin Seller Hope"],
    ["email" => "songraebin475@gmail.com", "password" => "12122004", "role" => "buyer", "name" => "Buyer Demo", "contact" => "081234567890", "address" => "Jl. Demo No. 1, Jakarta"]
];

?><!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>HOPE Café - Purple Theme</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
  <style>
    /* New Theme Colors */
    body { font-family: 'Poppins', sans-serif; background: #fdf6ff; }
    .gradient-bg-top { background: linear-gradient(90deg, #9333ea, #d946ef); } /* Purple to Magenta/Pink */
    .btn-primary { background: #9333ea; color: #fff; }
    .btn-primary:hover { background: #7e22ce; }
    .text-primary { color: #9333ea; }
    .border-primary { border-color: #9333ea; }
    .bg-light-primary { background: #f3e8ff; }

    /* Layout Adjustments for Vegan Essentials look */
    .search-input { border-radius: 0.5rem 0 0 0.5rem; }
    .search-btn { border-radius: 0 0.5rem 0.5rem 0; background-color: #d946ef; }
    .search-btn:hover { background-color: #c026d3; }
    .card-img { height:180px; }
  </style>
</head>
<body class="min-h-screen text-gray-900">

  <div class="gradient-bg-top text-white text-xs text-center py-2 px-4 hidden md:block">
    Gratis Pengiriman untuk semua pesanan! | Layanan Terbaik 2024
  </div>

  <header class="bg-white shadow">
    <div class="container mx-auto px-6 py-4 flex items-center justify-between">
      
      <div class="flex items-center gap-6">
        <h1 class="text-2xl font-bold text-primary">HOPE Café</h1>
        <nav class="hidden md:flex gap-4 items-center text-sm font-semibold text-gray-700">
          <button id="navMenu" class="hover:text-primary">Menu</button>
          <button id="navProfile" class="hover:text-primary hidden">Profil</button> 
          <button id="navHistory" class="hover:text-primary hidden">History</button>
          <a href="#" class="hover:text-primary">About Us</a>
          <a href="#" class="hover:text-primary">Contact</a>
        </nav>
      </div>

      <div class="flex items-center gap-4">
        
        <div class="hidden md:flex relative items-center max-w-sm">
            <input type="text" placeholder="Cari produk, merek, dll." class="search-input w-full border border-gray-300 px-4 py-2 text-sm focus:ring-primary focus:border-primary" />
            <button class="search-btn h-full px-4 text-white">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </button>
        </div>

        <a id="loginBtn" class="flex items-center justify-center text-gray-600 hover:text-primary transition cursor-pointer" title="Login / Logout">
          <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M5.121 17.804A9 9 0 1118.364 4.56M15 11h6m0 0l-3-3m3 3l-3 3" />
          </svg>
        </a>

        <button id="navCheckout" class="flex items-center text-gray-600 hover:text-primary transition">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l-1 12H6L5 9z" />
            </svg>
            <span id="navCartCount" class="bg-primary text-white text-xs font-bold rounded-full h-4 w-4 flex items-center justify-center -mt-3 -ml-1">0</span>
        </button>

      </div>
    </div>
  </header>

  <main class="container mx-auto px-6 py-8">
    
    <section id="sectionBanner" class="mb-8">
        <div class="bg-gradient-to-r from-purple-800 to-indigo-900 rounded-xl p-8 md:p-12 text-white relative overflow-hidden">
            <div class="max-w-xl z-10 relative">
                <h2 class="text-3xl md:text-5xl font-bold mb-3">KOLEKSI BARU</h2>
                <p class="mb-6 text-indigo-200 text-lg">Temukan minuman & dessert viral favorit Anda.</p>
                <button class="bg-white text-primary px-6 py-3 rounded-full font-bold hover:bg-gray-100 transition">
                    PESAN SEKARANG
                </button>
            </div>
            <div class="absolute right-0 top-0 h-full w-1/2 hidden md:block">
                <img src="https://images.pexels.com/photos/1036324/pexels-photo-1036324.jpeg?auto=compress&cs=tinysrgb&dpr=2&h=750&w=1260" alt="New Collection" class="h-full object-cover opacity-70 rounded-r-xl" />
            </div>
        </div>
    </section>

    <section id="sectionMenu" class="">
      <div class="text-center py-8 mb-6">
        <h2 class="text-3xl font-bold text-gray-900">Belanja Berdasarkan Kategori</h2>
        <p class="mt-3 text-gray-600">Smoothies, coffee, tea, ice cream, bread & viral desserts — it's all here.</p>
      </div>

      <div id="menuGrid" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6"></div>
    </section>

    <section class="mt-12 mb-8 border-t border-gray-200 pt-8">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 text-center">
            <div class="flex flex-col items-center">
                <div class="text-primary mb-3">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <h4 class="font-bold">PENGIRIMAN CEPAT</h4>
                <a href="#" class="text-sm text-gray-500 hover:text-primary mt-1">LIHAT KEBIJAKAN PENGIRIMAN</a>
            </div>
            <div class="flex flex-col items-center">
                <div class="text-primary mb-3">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h.01m-2.12 18H5.88M12 21h.01m-2.12 0h2.12M17 7h.01M17 3h.01m-2.12 18H17.88M2 12a10 10 0 1120 0 10 10 0 01-20 0z" />
                    </svg>
                </div>
                <h4 class="font-bold">GARANSI HARGA TERBAIK</h4>
                <a href="#" class="text-sm text-gray-500 hover:text-primary mt-1">PELAJARI LEBIH LANJUT</a>
            </div>
            <div class="flex flex-col items-center">
                <div class="text-primary mb-3">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.871a1 1 0 00-.5 1.5l1.62 2.768a1 1 0 01-.17 1.054L8.715 10.978a1 1 0 00-.17 1.054l1.62 2.768a1 1 0 01-.5 1.5L6.5 17.871a1 1 0 00.5 1.5l3.24-5.536a1 1 0 01.17-1.054l-1.62-2.768a1 1 0 00-.5-1.5z" />
                    </svg>
                </div>
                <h4 class="font-bold">LOYALTY PERKS</h4>
                <a href="#" class="text-sm text-gray-500 hover:text-primary mt-1">DAFTAR SEKARANG</a>
            </div>
        </div>
    </section>

    <section id="sectionProfile" class="hidden">
      <h2 class="text-2xl font-bold mb-4 text-primary">Profil Pembeli Anda</h2>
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

        <button id="saveProfileBtn" class="w-full mt-4 py-2 rounded-full btn-primary">Simpan Perubahan</button>
      </div>
    </section>

    <section id="sectionSeller" class="hidden">
      <h2 class="text-2xl font-bold mb-6 text-primary">Dashboard Seller</h2>
      <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="bg-white p-4 rounded-xl shadow">
          <h4 class="font-semibold">Total Pesanan Diproses</h4>
          <p id="sellerTotalOrders" class="text-2xl font-bold text-primary">0</p>
        </div>
        <div class="bg-white p-4 rounded-xl shadow">
          <h4 class="font-semibold">Total Produk</h4>
          <p id="sellerTotalProducts" class="text-2xl font-bold text-primary">0</p>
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
          <p class="text-sm text-gray-500 mb-3">Kelola stok dan harga produk Anda.</p>
          <div id="sellerProducts" class="space-y-3">
            <p class="text-gray-500">Tidak ada produk.</p>
          </div>
          <button id="addProductBtn" class="mt-3 px-3 py-2 rounded-full btn-primary">Tambah Produk Baru</button>
        </div>
      </div>
      <p class="mt-4 text-sm text-gray-500">Catatan: Untuk demo satu file, data disimpan di Local Storage. Harap gunakan Akun Penjual: hope@gmail.com / 12122004.</p>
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
          
          <button id="placeOrderBtn" class="w-full mt-6 py-2 rounded-full btn-primary">Bayar Sekarang</button>
        </div>
      </div>
    </section>

    <section id="sectionQRIS" class="hidden text-center py-12">
        <h2 class="text-3xl font-bold mb-6 text-primary">Pembayaran QRIS</h2>
        <div class="bg-white p-6 rounded-xl shadow max-w-sm mx-auto">
            <p class="mb-4 text-sm text-gray-700">Scan QR Code di bawah untuk menyelesaikan pembayaran.</p>
            <img src="https://i.imgur.com/qCS0VXd.jpeg" alt="QRIS Code" class="w-full h-auto rounded-lg mb-4" />
            <p id="qrisTotalAmount" class="text-xl font-bold mb-4 text-gray-800">Total: Rp 0</p>
            <p class="text-sm text-red-500">Ini adalah QRIS demo. Setelah scan, klik "Selesai Bayar" untuk konfirmasi.</p>
            <button id="qrisConfirmBtn" class="w-full mt-4 py-2 rounded-full bg-green-500 hover:bg-green-600 text-white font-semibold">Selesai Bayar</button>
        </div>
    </section>

    <section id="sectionHistory" class="hidden">
        <h2 id="historyTitle" class="text-2xl font-bold mb-4 text-primary">History Pemesanan</h2>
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
      
      <div class="mb-4">
        <label class="block text-sm font-medium text-gray-700">URL Gambar Produk</label>
        <input id="productImg" type="text" class="w-full border px-3 py-2 rounded" placeholder="Contoh: https://images.pexels.com/..." required />
        <p class="text-xs text-gray-500 mt-1">Gunakan URL gambar publik. URL ini akan menjadi gambar di daftar menu.</p>
      </div>

      <div class="flex gap-2">
        <button id="saveProductBtn" class="px-3 py-2 rounded-full btn-primary">Simpan Produk</button>
        <button id="closeProductModalBtn" class="px-3 py-2 rounded-full border">Batal</button>
      </div>
    </div>
  </div>

  <div id="loginModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 flex items-center justify-center hidden z-50">
    <div class="bg-white p-6 rounded-xl shadow-2xl w-full max-w-sm">
      <h3 class="text-xl font-bold mb-4">Login ke HOPE Café</h3>
      <input id="loginEmail" type="email" placeholder="Email" class="w-full border px-3 py-2 mb-3 rounded" />
      <input id="loginPassword" type="password" placeholder="Password" class="w-full border px-3 py-2 mb-4 rounded" />
      <p class="text-sm text-red-500 mb-3 hidden" id="loginStatus"></p>
      <button id="doLoginBtn" class="w-full py-2 rounded-full btn-primary">Login</button>
      <p class="text-center mt-3 text-sm">Belum punya akun? <a id="goToRegisterLink" class="text-primary cursor-pointer">Daftar di sini</a></p>
      <p class="text-center mt-3 text-xs text-gray-500">Demo Akun Penjual: hope@gmail.com / 12122004</p>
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
      <button id="doRegisterBtn" class="w-full py-2 rounded-full btn-primary">Daftar</button>
      <p class="text-center mt-3 text-sm">Sudah punya akun? <a id="goToLoginLink" class="text-primary cursor-pointer">Login di sini</a></p>
      <button id="closeRegisterBtn" class="text-gray-500 text-sm mt-3">Batal</button>
    </div>
  </div>

  <footer class="bg-white border-t border-gray-200 mt-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-8">
      <div>
        <h3 class="text-xl font-semibold text-primary">HOPE Café</h3>
        <p class="mt-4 text-gray-600">
          HOPE Café brings coffee lovers together through inspiring experiences.
        </p>
      </div>
      <div>
        <h4 class="font-semibold text-gray-900">Company</h4>
        <ul class="mt-4 space-y-2">
          <li><a href="#" class="text-gray-600 hover:text-primary">About Us</a></li>
          <li><a href="#" class="text-gray-600 hover:text-primary">Careers</a></li>
          <li><a href="#" class="text-gray-600 hover:text-primary">Blog</a></li>
        </ul>
      </div>
      <div>
        <h4 class="font-semibold text-gray-900">Support</h4>
        <ul class="mt-4 space-y-2">
          <li><a href="#" class="text-gray-600 hover:text-primary">Contact Us</a></li>
          <li><a href="#" class="text-gray-600 hover:text-primary">FAQs</a></li>
          <li><a href="#" class="text-gray-600 hover:text-primary">Shipping</a></li>
        </ul>
      </div>
      <div>
        <h4 class="font-semibold text-gray-900">Legal</h4>
        <ul class="mt-4 space-y-2">
          <li><a href="#" class="text-gray-600 hover:text-primary">Terms of Service</a></li>
          <li><a href="#" class="text-gray-600 hover:text-primary">Privacy Policy</a></li>
        </ul>
      </div>
    </div>
    <div class="border-t border-gray-100 py-6">
      <p class="text-center text-gray-500 text-sm">&copy; 2024 HOPE Café. All rights reserved. Demo File.</p>
    </div>
  </footer>

  <script>
    // == Global Data (Initial Load / Defaults) ==
    const INITIAL_PRODUCTS = <?php echo json_encode($products); ?>;
    const INITIAL_USERS = <?php echo json_encode($demoUsers); ?>;
    let cart = JSON.parse(localStorage.getItem('hc_cart') || '[]');
    let currentUser = JSON.parse(localStorage.getItem('hc_currentUser') || 'null');
    let tempOrderData = null; // Temp storage for order data before QRIS

    // == DOM Elements ==
    const menuGrid = document.getElementById('menuGrid');
    const navCartCount = document.getElementById('navCartCount');
    const cartList = document.getElementById('cartList');
    const cartTotal = document.getElementById('cartTotal');
    const placeOrderBtn = document.getElementById('placeOrderBtn');

    // Sections
    const sectionMenu = document.getElementById('sectionMenu');
    const sectionCheckout = document.getElementById('sectionCheckout');
    const sectionQRIS = document.getElementById('sectionQRIS');
    const sectionProfile = document.getElementById('sectionProfile');
    const sectionSeller = document.getElementById('sectionSeller');
    const sectionHistory = document.getElementById('sectionHistory'); // NEW

    // Header/Auth Elements
    const navProfile = document.getElementById('navProfile'); // DYNAMIC BUTTON
    const navMenu = document.getElementById('navMenu');
    const navCheckout = document.getElementById('navCheckout');
    const navHistory = document.getElementById('navHistory'); // NEW
    const loginBtn = document.getElementById('loginBtn');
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
    const closeProductModalBtn = document.getElementById('closeProductModalBtn');
    const saveProductBtn = document.getElementById('saveProductBtn');

    // History Elements (NEW)
    const historyTitle = document.getElementById('historyTitle');
    const historyInfo = document.getElementById('historyInfo');
    const historyList = document.getElementById('historyList');

    // == Utility Functions (Same as original) ==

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

    // == Core Logic (Same as original) ==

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
        loadProducts();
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
            <p class="text-primary font-semibold mt-1">${formatRupiah(p.price)}</p>
            <p class="text-sm text-gray-500 mt-1">Stok: ${p.stock}</p>
            <button onclick="addToCart('${p.id}')" class="w-full mt-3 py-2 rounded-full btn-primary ${p.stock > 0 ? '' : 'opacity-50 cursor-not-allowed'}" ${p.stock > 0 ? '' : 'disabled'}>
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
                    <div class="text-sm text-gray-600">Stok: ${p.stock}</div>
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

    // == Auth Logic (Same as original) ==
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
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1m0-10V4m-2 5a2 2 0 11-4 0 2 2 0 014 0zM5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                </svg>
            `;
            
            // userGreeting.classList.remove('hidden'); // Removed greeting in new layout
            // userGreeting.textContent = `Hai, ${currentUser.name || currentUser.email}!`;
            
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
              <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M5.121 17.804A9 9 0 1118.364 4.56M15 11h6m0 0l-3-3m3 3l-3 3" />
              </svg>
            `;
            // userGreeting.classList.add('hidden'); // Removed greeting in new layout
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
    
    // == Seller Dashboard Logic (Same as original) ==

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
                        <div class="text-sm font-bold text-primary">${formatRupiah(o.total)} (${o.paymentMethod.toUpperCase()})</div>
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

        if (!name || isNaN(price) || isNaN(stock) || !img) {
            alert('Semua kolom harus diisi dengan benar.');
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
            }
        } else {
            const newP = { id: uid('p'), name, price, stock: stock, img: img };
            products.push(newP);
        }

        saveProducts(products);
        productModal.classList.add('hidden');
        alert('Produk berhasil disimpan/diperbarui.');
    }

    // === HISTORY FEATURE (Same as original) ===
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
                        <div class="font-bold text-primary">${formatRupiah(o.total)}</div>
                        <div class="text-sm ${statusColor} font-semibold">${(o.status || '').toUpperCase()}</div>
                        <div class="text-xs text-gray-700">${(o.paymentMethod || '').toUpperCase()}</div>
                    </div>
                </div>
            `;
            historyList.appendChild(card);
        });
    }

    // == Section Visibility (Routing) (Same as original) ==
    function showSection(section) {
      sectionMenu.classList.add('hidden');
      sectionCheckout.classList.add('hidden');
      sectionProfile.classList.add('hidden');
      sectionSeller.classList.add('hidden');
      sectionQRIS.classList.add('hidden');
      sectionHistory.classList.add('hidden');
      document.getElementById('sectionBanner').classList.add('hidden');

      if(section === 'menu') {
        sectionMenu.classList.remove('hidden');
        document.getElementById('sectionBanner').classList.remove('hidden');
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
          loadProducts();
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

    // == Event Listeners (Same as original, adjusted to new nav style) ==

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

    // == Storage sync (auto-update for seller & history) (Same as original) ==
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

    // == Init (Same as original) ==
    function init(){
      currentUser = JSON.parse(localStorage.getItem('hc_currentUser') || 'null');
      loadProducts();
      updateCartCount();
      applyAuthUI();
      showSection('menu');
    }

    init();
  </script>

</body>
</html>