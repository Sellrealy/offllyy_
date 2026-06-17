<?php

include 'config/koneksi.php';

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    die("Invalid request");
}

$nama    = $_POST['nama'] ?? '';
$lagu    = $_POST['lagu'] ?? '';
$artist  = $_POST['artist'] ?? '';
$cover   = $_POST['cover'] ?? '';
$preview = $_POST['preview'] ?? '';
$pesan   = $_POST['pesan'] ?? '';

// amanin input biar gak error kalau ada tanda petik
$nama    = mysqli_real_escape_string($conn, $nama);
$lagu    = mysqli_real_escape_string($conn, $lagu);
$artist  = mysqli_real_escape_string($conn, $artist);
$cover   = mysqli_real_escape_string($conn, $cover);
$preview = mysqli_real_escape_string($conn, $preview);
$pesan   = mysqli_real_escape_string($conn, $pesan);

$sql = "
INSERT INTO guestbooks
(nama, lagu, artist, cover, preview, pesan, created_at)
VALUES
('$nama', '$lagu', '$artist', '$cover', '$preview', '$pesan', NOW())
";

$query = mysqli_query($conn, $sql);

// debug kalau gagal
if (!$query) {
    die("Error MySQL: " . mysqli_error($conn));
}

echo "
<script>
    alert('Pesan berhasil dikirim 💜');
    window.location='guestbook.php';
</script>
";
?>