--
-- Database Schema untuk GROWEE (Simulasi Data Local Storage)
--
-- Note: Struktur ini adalah representasi relasional dari data yang dikelola 
-- di Local Storage oleh kode JavaScript di file PHP.
--

-- Tabel Pengguna (Pembeli & Penjual)
CREATE TABLE users (
    -- Data Utama
    email VARCHAR(255) NOT NULL PRIMARY KEY, -- Digunakan sebagai username/ID unik
    password VARCHAR(255) NOT NULL,          -- Password hash (dalam demo: plaintext)
    name VARCHAR(255) NOT NULL,
    role ENUM('buyer', 'seller') NOT NULL,   -- Peran pengguna

    -- Data Khusus Pembeli (Untuk Checkout/Profil)
    contact VARCHAR(20),                     -- Nomor Handphone
    address TEXT                             -- Alamat Lengkap Pengiriman
);

-- Tabel Produk Makanan UMKM
CREATE TABLE products (
    id VARCHAR(50) NOT NULL PRIMARY KEY,   -- ID unik produk (contoh: 'makanan-1', diambil dari $products.id)
    name VARCHAR(255) NOT NULL,            -- Nama produk
    price INT NOT NULL,                    -- Harga produk (Rp)
    img_url TEXT,                          -- URL gambar produk
    stock INT NOT NULL                     -- Stok produk saat ini
);

-- Tabel Pesanan (Orders)
-- Menyimpan header/informasi pengiriman pesanan
CREATE TABLE orders (
    id VARCHAR(50) NOT NULL PRIMARY KEY,      -- ID unik pesanan (contoh: 'order-xyz789', diambil dari uid('order'))
    buyer_email VARCHAR(255) NOT NULL,        -- Email pembeli (Kunci Asing/FK ke users.email)
    buyer_name VARCHAR(255) NOT NULL,
    contact VARCHAR(20) NOT NULL,
    address TEXT NOT NULL,
    total INT NOT NULL,                       -- Total pembayaran
    payment_method ENUM('cod', 'qris') NOT NULL, -- Metode pembayaran
    status ENUM('pending', 'processing', 'shipped', 'delivered', 'cancelled') NOT NULL, -- Status pesanan
    order_date_time DATETIME NOT NULL,        -- Tanggal dan waktu pesanan
    
    FOREIGN KEY (buyer_email) REFERENCES users(email)
);

-- Tabel Item Pesanan (Detail Pesanan)
-- Digunakan untuk memecah item yang ada di setiap pesanan (seperti array 'items' di JS cart)
CREATE TABLE order_items (
    order_id VARCHAR(50) NOT NULL,          -- ID pesanan (FK ke orders.id)
    product_id VARCHAR(50) NOT NULL,        -- ID produk (FK ke products.id)
    product_name VARCHAR(255) NOT NULL,     -- Nama produk saat dipesan
    price_at_order INT NOT NULL,            -- Harga produk saat dipesan
    quantity INT NOT NULL,                  -- Jumlah produk
    
    PRIMARY KEY (order_id, product_id),
    FOREIGN KEY (order_id) REFERENCES orders(id)
    -- FOREIGN KEY (product_id) REFERENCES products(id) -- Opsi: Dihapus jika ingin memperbolehkan order item walau produk telah dihapus
);