<?php
include __DIR__ . '/../config/koneksi.php';

$id = $_GET['id'] ?? null;

if (!$id) {
    die("ID tidak ditemukan");
}

$id = mysqli_real_escape_string($conn, $id);

$query = mysqli_query($conn, "SELECT * FROM guestbooks WHERE id='$id'");
$song = mysqli_fetch_assoc($query);

if (!$song) {
    die("Data tidak ditemukan");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Detail Song</title>
<script src="https://cdn.tailwindcss.com"></script>

<style>
.floating{ animation: float 6s ease-in-out infinite; }
@keyframes float{
    0%{transform:translateY(0);}
    50%{transform:translateY(-12px);}
    100%{transform:translateY(0);}
}
.vinyl{ animation: spin 10s linear infinite; }
@keyframes spin{
    from{transform:rotate(0deg);}
    to{transform:rotate(360deg);}
}
</style>

</head>

<body>

<?php include __DIR__ . '/../includes/navbar.php'; ?>

<div class="min-h-screen bg-gradient-to-br from-[#F6F0FF] via-[#FFF9FF] to-[#E8DDF8] flex items-center justify-center p-10 relative overflow-hidden">

    <div class="absolute top-20 left-20 w-40 h-40 bg-purple-200/30 rounded-full blur-3xl floating"></div>
    <div class="absolute bottom-20 right-20 w-52 h-52 bg-pink-200/20 rounded-full blur-3xl floating"></div>

    <div class="max-w-xl w-full relative z-10">

        <div class="bg-white/70 backdrop-blur-xl border border-purple-100 rounded-[40px] shadow-2xl p-8">

            <div class="text-center">

                <div class="relative w-64 h-64 mx-auto">

                    <div class="absolute inset-0 rounded-full bg-gradient-to-br from-[#A98DDA] to-[#705D8A] vinyl"></div>

                    <img src="<?= htmlspecialchars($song['cover']) ?>"
                         class="absolute inset-8 w-48 h-48 rounded-full object-cover border-4 border-white">

                </div>

                <h1 class="mt-6 text-3xl font-serif text-[#705D8A]">
                    <?= htmlspecialchars($song['lagu']) ?>
                </h1>

                <p class="text-gray-500">
                    🎤 <?= htmlspecialchars($song['artist']) ?>
                </p>

            </div>

            <div class="mt-6 bg-white/80 p-4 rounded-2xl">
                <audio controls class="w-full">
                    <source src="<?= htmlspecialchars($song['preview']) ?>">
                </audio>
            </div>

            <div class="mt-4 bg-white/80 p-4 rounded-2xl">
                <p class="text-gray-700">
                    <?= nl2br(htmlspecialchars($song['pesan'])) ?>
                </p>
            </div>

            <div class="mt-4 text-center text-gray-600">
                👤 <?= htmlspecialchars($song['nama']) ?>
            </div>

            <div class="mt-6 text-center">

                <a href="dashboard.php"
                   class="bg-[#8D7AA8] text-white px-6 py-3 rounded-2xl inline-block">
                   ← Back
                </a>

            </div>

        </div>

    </div>

</div>

</body>
</html>