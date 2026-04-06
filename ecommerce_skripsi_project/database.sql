
CREATE DATABASE ecommerce_skripsi;
USE ecommerce_skripsi;

CREATE TABLE users(
id VARCHAR(4) PRIMARY KEY,
nama VARCHAR(100),
email VARCHAR(100),
password VARCHAR(255),
no_wa VARCHAR(20),
role ENUM('admin','customer')
);

CREATE TABLE products(
id_produk VARCHAR(4) PRIMARY KEY,
nama_produk VARCHAR(200),
harga INT,
stok INT,
deskripsi TEXT,
gambar_produk VARCHAR(200)
);

CREATE TABLE cart(
id_cart VARCHAR(4) PRIMARY KEY,
id_user VARCHAR(4),
id_produk VARCHAR(4),
jumlah INT,
FOREIGN KEY (id_user) REFERENCES users(id),
FOREIGN KEY (id_produk) REFERENCES products(id_produk)
);

CREATE TABLE orders(
id_order VARCHAR(4) PRIMARY KEY,
id_user VARCHAR(4),
tanggal_order DATETIME,
total_harga INT,
status VARCHAR(50),
metode_pembayaran VARCHAR(50),
alamat_pengiriman TEXT,
bukti_pembayaran VARCHAR(255),
FOREIGN KEY (id_user) REFERENCES users(id)
);

CREATE TABLE order_detail(
id_order VARCHAR(4),
id_produk VARCHAR(4),
qty INT,
harga INT,
FOREIGN KEY (id_order) REFERENCES orders(id_order),
FOREIGN KEY (id_produk) REFERENCES products(id_produk)
);
