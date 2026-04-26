<?php
// API: Ambil data stok darah dari DB ADMIN (myhmsdb)
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

$con = mysqli_connect("localhost", "root", "12345", "myhmsdb", 3307);
if (!$con) {
    echo json_encode(['error' => 'Koneksi gagal: ' . mysqli_connect_error()]);
    exit;
}

$sql = "SELECT 
            rs.id,
            rs.nama,
            rs.foto,
            rs.telepon,
            rs.alamat,
            sd.id      AS stok_id,
            sd.golongan,
            sd.jumlah
        FROM rumahsakit rs
        LEFT JOIN stokdarah sd ON rs.id = sd.rs_id
        ORDER BY rs.id ASC, sd.golongan ASC";

$result = mysqli_query($con, $sql);

if (!$result) {
    echo json_encode(['error' => mysqli_error($con)]);
    exit;
}

$hospitals = [];
while ($row = mysqli_fetch_assoc($result)) {
    $id = $row['id'];
    if (!isset($hospitals[$id])) {
        // Cek apakah foto ada di folder uploads
        $foto = (!empty($row['foto']) && file_exists("uploads/stok/" . $row['foto']))
                ? "uploads/stok/" . $row['foto']
                : null;

        $hospitals[$id] = [
            'id'     => (int)$id,
            'nama'   => $row['nama'],
            'gambar' => $foto,
            'kontak' => $row['telepon'] ?? '-',
            'alamat' => $row['alamat']  ?? '-',
            'update' => date('d F Y H:i'),
            'stok'   => []
        ];
    }
    if (!empty($row['golongan'])) {
        $hospitals[$id]['stok'][$row['golongan']] = (int)$row['jumlah'];
    }
}

echo json_encode(array_values($hospitals), JSON_PRETTY_PRINT);
mysqli_close($con);
?>