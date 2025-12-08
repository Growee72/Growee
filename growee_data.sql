--
-- Data Awal (Seeding) untuk GROWEE
-- Diambil dari array $products dan $demoUsers di file PHP.
--

-- 1. Data Pengguna (users)
INSERT INTO users (email, password, name, role, contact, address) VALUES
('growee@gmail.com', '123456', 'Admin Seller Growee', 'seller', NULL, NULL),
('songraebin475@gmail.com', '123456', 'Buyer Demo', 'buyer', '081234567890', 'Jl. Demo No. 1, Jakarta');

-- 2. Data Produk (products)
INSERT INTO products (id, name, price, img_url, stock) VALUES
('makanan-1', 'Mie Ayam', 10000, 'https://images.pexels.com/photos/31087591/pexels-photo-31087591.jpeg', 25),
('makanan-2', 'Nasi Goreng Komplit', 16000, 'https://images.pexels.com/photos/5409019/pexels-photo-5409019.jpeg', 30),
('makanan-3', 'Bakso', 15000, 'https://images.pexels.com/photos/6146323/pexels-photo-6146323.jpeg', 20),
('makanan-4', 'Ayam Geprek + Nasi', 10000, 'https://images.pexels.com/photos/28732304/pexels-photo-28732304.jpeg', 20),
('makanan-5', 'Nasi Uduk + Lauk', 17000, 'https://images.pexels.com/photos/5963873/pexels-photo-5963873.jpeg', 35),
('makanan-6', 'Soto Ayam + Nasi', 18000, 'https://images.pexels.com/photos/10066715/pexels-photo-10066715.jpeg', 40);