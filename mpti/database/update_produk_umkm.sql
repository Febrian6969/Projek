ALTER TABLE produk_umkm ADD COLUMN deskripsi TEXT AFTER gambar;

-- Optional: Add index for performance
CREATE INDEX idx_produk_nama ON produk_umkm(nama_produk);
