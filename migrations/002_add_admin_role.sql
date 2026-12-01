-- Tambahkan role admin ke database yang sudah dibuat sebelumnya.
-- Aman dijalankan ulang: tidak membuat role duplikat.
INSERT INTO roles (name)
SELECT 'admin'
WHERE NOT EXISTS (
    SELECT 1 FROM roles WHERE name = 'admin'
);
