<?php
include __DIR__ . '/../config/koneksi.php';

$query = mysqli_query($conn, "SELECT * FROM guestbooks ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard</title>
<script src="https://cdn.tailwindcss.com"></script>

<style>
.floating{ animation: float 6s ease-in-out infinite; }
@keyframes float{
    0%{transform:translateY(0);}
    50%{transform:translateY(-12px);}
    100%{transform:translateY(0);}
}
</style>
</head>

<body>

<?php include __DIR__ . '/../includes/navbar.php'; ?>
<div class="min-h-screen bg-gradient-to-br from-[#F6F0FF] via-[#FFF9FF] to-[#E8DDF8] p-10 relative overflow-hidden">

    <div class="absolute top-20 left-20 w-40 h-40 bg-purple-200/30 rounded-full blur-3xl floating"></div>
    <div class="absolute bottom-20 right-20 w-52 h-52 bg-pink-200/20 rounded-full blur-3xl floating"></div>

    <div class="max-w-6xl mx-auto bg-white/70 backdrop-blur-xl border border-purple-100 rounded-[35px] shadow-2xl p-8 relative z-10">

        <h1 class="text-4xl font-serif text-[#705D8A] mb-8">🌙 Admin Dashboard</h1>

        <div class="overflow-x-auto">
            <table class="w-full border-collapse">

                <thead>
                    <tr class="bg-[#F3E9FF] text-[#705D8A]">
                        <th class="p-4 text-left">Nama</th>
                        <th class="p-4 text-left">Lagu</th>
                        <th class="p-4 text-left">Artist</th>
                        <th class="p-4 text-left">Pesan</th>
                        <th class="p-4 text-left">Tanggal</th>
                        <th class="p-4 text-left">Aksi</th>
                    </tr>
                </thead>

                <tbody>

                <?php while($item = mysqli_fetch_assoc($query)) { ?>

                    <tr class="border-b hover:bg-purple-50">

                        <td class="p-4"><?= htmlspecialchars($item['nama']) ?></td>
                        <td class="p-4"><?= htmlspecialchars($item['lagu']) ?></td>
                        <td class="p-4"><?= htmlspecialchars($item['artist']) ?></td>
                        <td class="p-4"><?= htmlspecialchars($item['pesan']) ?></td>

                        <td class="p-4">
                            <?= date('d M Y H:i', strtotime($item['created_at'])) ?>
                        </td>

                        <td class="p-4 flex gap-2">

                            <a href="detail.php?id=<?= $item['id'] ?>"
                               class="bg-purple-400 text-white px-4 py-2 rounded-xl">
                               👁 View
                            </a>

                            <a href="delete.php?id=<?= $item['id'] ?>"
                               onclick="return confirm('Hapus data?')"
                               class="bg-red-400 text-white px-4 py-2 rounded-xl">
                               🗑 Delete
                            </a>

                        </td>

                    </tr>

                <?php } ?>

                <?php if (mysqli_num_rows($query) == 0) { ?>
                    <tr>
                        <td colspan="6" class="text-center p-10 text-gray-500">
                            Belum ada data
                        </td>
                    </tr>
                <?php } ?>

                </tbody>

            </table>
        </div>

    </div>
</div>

</body>
</html>