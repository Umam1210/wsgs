-- ShopCMS Database Dump
-- Generated: 2026-05-15 02:36:59
-- Database: SQLite3

-- Table structure for table: migrations
DROP TABLE IF EXISTS `migrations`;
CREATE TABLE `migrations` (
	`id` INTEGER PRIMARY KEY AUTOINCREMENT,
	`version` VARCHAR NOT NULL,
	`class` VARCHAR NOT NULL,
	`group` VARCHAR NOT NULL,
	`namespace` VARCHAR NOT NULL,
	`time` INT NOT NULL,
	`batch` INT NOT NULL
);

-- Data for table: migrations
INSERT INTO migrations (id, version, class, group, namespace, time, batch) VALUES ('1', '2024-01-01-000001', 'App\Database\Migrations\CreateUsersTable', 'default', 'App', '1778812571', '1');
INSERT INTO migrations (id, version, class, group, namespace, time, batch) VALUES ('2', '2024-01-01-000002', 'App\Database\Migrations\CreateProductsTable', 'default', 'App', '1778812571', '1');
INSERT INTO migrations (id, version, class, group, namespace, time, batch) VALUES ('3', '2024-01-01-000003', 'App\Database\Migrations\CreateTransactionsTable', 'default', 'App', '1778812571', '1');

-- Table structure for table: users
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
	`user_id` INTEGER PRIMARY KEY AUTOINCREMENT,
	`name` VARCHAR NOT NULL,
	`email` VARCHAR NOT NULL UNIQUE,
	`phone` VARCHAR NULL,
	`address` TEXT NULL,
	`created_at` DATETIME NULL,
	`updated_at` DATETIME NULL
);

-- Data for table: users
INSERT INTO users (user_id, name, email, phone, address, created_at, updated_at) VALUES ('1', 'Budi Santoso', 'budi.santoso@email.com', '081234567890', 'Jl. Merdeka No. 10, Jakarta Pusat', '2026-05-15 02:36:22', '2026-05-15 02:36:22');
INSERT INTO users (user_id, name, email, phone, address, created_at, updated_at) VALUES ('2', 'Siti Rahayu', 'siti.rahayu@email.com', '082345678901', 'Jl. Sudirman No. 25, Surabaya', '2026-05-15 02:36:22', '2026-05-15 02:36:22');
INSERT INTO users (user_id, name, email, phone, address, created_at, updated_at) VALUES ('3', 'Ahmad Fauzi', 'ahmad.fauzi@email.com', '083456789012', 'Jl. Diponegoro No. 5, Bandung', '2026-05-15 02:36:22', '2026-05-15 02:36:22');

-- Table structure for table: products
DROP TABLE IF EXISTS `products`;
CREATE TABLE `products` (
	`product_id` INTEGER PRIMARY KEY AUTOINCREMENT,
	`product_name` VARCHAR NOT NULL,
	`description` TEXT NULL,
	`category` VARCHAR NULL,
	`qty_in_stock` INTEGER NOT NULL DEFAULT 0,
	`price` DECIMAL NOT NULL DEFAULT '0.00',
	`created_at` DATETIME NULL,
	`updated_at` DATETIME NULL
);

-- Data for table: products
INSERT INTO products (product_id, product_name, description, category, qty_in_stock, price, created_at, updated_at) VALUES ('1', 'Laptop Pro 15"', 'High-performance laptop with Intel Core i7, 16GB RAM, 512GB SSD', 'Electronics', '25', '15999000', '2026-05-15 02:36:22', '2026-05-15 02:36:22');
INSERT INTO products (product_id, product_name, description, category, qty_in_stock, price, created_at, updated_at) VALUES ('2', 'Wireless Mouse Ergonomic', 'Comfortable ergonomic wireless mouse with long battery life', 'Accessories', '100', '299000', '2026-05-15 02:36:22', '2026-05-15 02:36:22');
INSERT INTO products (product_id, product_name, description, category, qty_in_stock, price, created_at, updated_at) VALUES ('3', 'Mechanical Keyboard TKL', 'Tenkeyless mechanical keyboard with Cherry MX switches', 'Accessories', '50', '850000', '2026-05-15 02:36:22', '2026-05-15 02:36:22');
INSERT INTO products (product_id, product_name, description, category, qty_in_stock, price, created_at, updated_at) VALUES ('4', 'Monitor 27" IPS 4K', '4K IPS monitor with 144Hz refresh rate and HDR support', 'Electronics', '15', '6500000', '2026-05-15 02:36:22', '2026-05-15 02:36:22');
INSERT INTO products (product_id, product_name, description, category, qty_in_stock, price, created_at, updated_at) VALUES ('5', 'USB-C Hub 7-in-1', 'Multi-port USB-C hub with HDMI, USB 3.0, SD card reader', 'Accessories', '75', '450000', '2026-05-15 02:36:22', '2026-05-15 02:36:22');

-- Table structure for table: transactions
DROP TABLE IF EXISTS `transactions`;
CREATE TABLE `transactions` (
	`transaction_id` INTEGER PRIMARY KEY AUTOINCREMENT,
	`user_id` INTEGER NOT NULL,
	`product_id` INTEGER NOT NULL,
	`payment_method` VARCHAR NOT NULL,
	`qty` INTEGER NOT NULL DEFAULT 1,
	`unit_price` DECIMAL NOT NULL DEFAULT '0.00',
	`total_price` DECIMAL NOT NULL DEFAULT '0.00',
	`status` VARCHAR NOT NULL DEFAULT 'pending',
	`notes` TEXT NULL,
	`created_at` DATETIME NULL,
	`updated_at` DATETIME NULL
);

-- Data for table: transactions
INSERT INTO transactions (transaction_id, user_id, product_id, payment_method, qty, unit_price, total_price, status, notes, created_at, updated_at) VALUES ('1', '1', '1', 'Transfer Bank', '1', '15999000', '15999000', 'completed', 'Pesanan segera dikirim', '2026-05-15 02:36:22', '2026-05-15 02:36:22');
INSERT INTO transactions (transaction_id, user_id, product_id, payment_method, qty, unit_price, total_price, status, notes, created_at, updated_at) VALUES ('2', '2', '2', 'QRIS', '2', '299000', '598000', 'pending', '', '2026-05-15 02:36:22', '2026-05-15 02:36:22');
INSERT INTO transactions (transaction_id, user_id, product_id, payment_method, qty, unit_price, total_price, status, notes, created_at, updated_at) VALUES ('3', '3', '3', 'COD', '1', '850000', '850000', 'processing', 'Bayar di tempat', '2026-05-15 02:36:22', '2026-05-15 02:36:22');

