<?php
// API: Ambil data stok darah dari database
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

require_once '../includes/db.php';

$conn = getDB();

$sql = "SELECT rs.id, rs.nama, rs.gambar, rs.kontak, rs.update_at,
               sd.goldar, sd.jumlah
        FROM rumah_sakit rs
        LEFT JOIN stok_darah sd ON rs.id = sd.rs_id
        ORDER BY rs.id, sd.goldar";

$result = $conn->query($sql);

$hospitals = [];
while ($row = $result->fetch_assoc()) {
    $id = $row['id'];
    if (!isset($hospitals[$id])) {
        $hospitals[$id] = [
            'nama'   => $row['nama'],
            'gambar' => $row['gambar'],
            'kontak' => $row['kontak'],
            'update' => date('d F Y H:i', strtotime($row['update_at'])),
            'stok'   => []
        ];
    }
    if ($row['goldar']) {
        $hospitals[$id]['stok'][$row['goldar']] = (int)$row['jumlah'];
    }
}

echo json_encode(array_values($hospitals));
$conn->close();
?>
