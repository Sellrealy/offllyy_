<?php include 'includes/navbar.php'; ?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>My Projects</title>

<script src="https://cdn.tailwindcss.com"></script>

<style>
.project-card{
    transition: all .35s ease;
}

.project-card:hover{
    transform: translateY(-10px);
}

.floating{
    animation: float 6s ease-in-out infinite;
}

@keyframes float{
    0%{transform:translateY(0);}
    50%{transform:translateY(-12px);}
    100%{transform:translateY(0);}
}
</style>

</head>
<body>
    
<?php include 'includes/music-player.php'; ?>

<div class="min-h-screen bg-gradient-to-br from-[#F6F0FF] via-[#FFF9FF] to-[#E8DDF8] p-10 relative overflow-hidden">

<div class="absolute top-20 left-20 w-40 h-40 bg-purple-200/30 rounded-full blur-3xl floating"></div>
<div class="absolute bottom-20 right-20 w-52 h-52 bg-pink-200/20 rounded-full blur-3xl floating"></div>

<div class="max-w-6xl mx-auto relative z-10">

<div class="text-center mb-14">
    <h1 class="text-5xl md:text-6xl font-serif text-[#705D8A]">
        🌷 My Projects
    </h1>

    <p class="mt-4 text-gray-500 italic">
        little things i've created along the way ☁️
    </p>
</div>

<div class="grid md:grid-cols-3 gap-8">

<!-- PROJECT 1 -->
<div class="project-card bg-white/70 backdrop-blur-lg border border-purple-100 p-5 rounded-[30px] shadow-xl">

<img src="project/WEBSITE SEDERHANA PORTOFOLIO.jpg"
class="w-full h-48 object-cover rounded-2xl">

<h3 class="text-2xl font-semibold text-[#705D8A] mt-4">
🌷 Website Biodata
</h3>

<p class="text-gray-600 mt-3">
Website sederhana yang dibuat untuk menampilkan profil pribadi,
skill, dan pengalaman dalam bentuk portfolio online.
</p>

</div>

<!-- PROJECT 2 -->
<div class="project-card bg-white/70 backdrop-blur-lg border border-purple-100 p-5 rounded-[30px] shadow-xl">

<img src="project/WEBSITE PORTOFOLIO .jpg"
class="w-full h-48 object-cover rounded-2xl">

<h3 class="text-2xl font-semibold text-[#705D8A] mt-4">
🎀 Website Portfolio
</h3>

<p class="text-gray-600 mt-3">
Website portfolio modern untuk memperkenalkan diri,
menampilkan karya dan media sosial.
</p>

</div>

<!-- PROJECT 3 -->
<div class="project-card bg-white/70 backdrop-blur-lg border border-purple-100 p-5 rounded-[30px] shadow-xl">

<img src="project/PROJECT SENDIRI UANGKAS.jpg"
class="w-full h-48 object-cover rounded-2xl">

<h3 class="text-2xl font-semibold text-[#705D8A] mt-4">
💰 Sistem Uang Kas
</h3>

<p class="text-gray-600 mt-3">
Sistem pencatatan pembayaran kas siswa dengan fitur input data,
laporan dan total pembayaran.
</p>

</div>

<!-- PROJECT 4 -->
<div class="project-card bg-white/70 backdrop-blur-lg border border-purple-100 p-5 rounded-[30px] shadow-xl">

<img src="project/NILAI SISWA APK.png"
class="w-full h-48 object-cover rounded-2xl">

<h3 class="text-2xl font-semibold text-[#705D8A] mt-4">
📊 Aplikasi Nilai Siswa
</h3>

<p class="text-gray-600 mt-3">
Aplikasi mobile untuk mengelola data siswa dan nilai.
</p>

</div>

<!-- PROJECT 5 -->
<div class="project-card bg-white/70 backdrop-blur-lg border border-purple-100 p-5 rounded-[30px] shadow-xl">

<img src="project/JAVA DATA OBAT.jpg"
class="w-full h-48 object-cover rounded-2xl">

<h3 class="text-2xl font-semibold text-[#705D8A] mt-4">
💊 Data Obat
</h3>

<p class="text-gray-600 mt-3">
Aplikasi desktop untuk mengelola data obat dan stok.
</p>

</div>

<!-- PROJECT 6 -->
<div class="project-card bg-white/70 backdrop-blur-lg border border-purple-100 p-5 rounded-[30px] shadow-xl">

<img src="project/CRUD PHP.jpg"
class="w-full h-48 object-cover rounded-2xl">

<h3 class="text-2xl font-semibold text-[#705D8A] mt-4">
🖥️ Dashboard CRUD Data Siswa
</h3>

<p class="text-gray-600 mt-3">
Dashboard sekolah dengan fitur CRUD data siswa.
</p>

</div>

<!-- PROJECT 7 -->
<div class="project-card bg-white/70 backdrop-blur-lg border border-purple-100 p-5 rounded-[30px] shadow-xl">

<img src="project/INPUT BANK.jpg"
class="w-full h-48 object-cover rounded-2xl">

<h3 class="text-2xl font-semibold text-[#705D8A] mt-4">
🏦 Sistem Data Bank
</h3>

<p class="text-gray-600 mt-3">
Aplikasi pengelolaan data nasabah dan rekening.
</p>

</div>

<!-- PROJECT 8 -->
<div class="project-card bg-white/70 backdrop-blur-lg border border-purple-100 p-5 rounded-[30px] shadow-xl">

<img src="project/DATA SISWA & GURU CRUD LARAVEL.jpg"
class="w-full h-48 object-cover rounded-2xl">

<h3 class="text-2xl font-semibold text-[#705D8A] mt-4">
🎓 Data Siswa & Guru
</h3>

<p class="text-gray-600 mt-3">
Sistem informasi sekolah berbasis Laravel.
</p>

</div>

<!-- PROJECT 9 -->
<div class="project-card bg-white/70 backdrop-blur-lg border border-purple-100 p-5 rounded-[30px] shadow-xl">

<img src="project/GAMES.jpg"
class="w-full h-48 object-cover rounded-2xl">

<h3 class="text-2xl font-semibold text-[#705D8A] mt-4">
🎮 Lucid Dream
</h3>

<p class="text-gray-600 mt-3">
Game platformer sederhana dengan tema petualangan.
</p>

</div>

</div>

<div class="mt-16 text-center">

<div class="inline-block bg-white/70 backdrop-blur-lg border border-purple-100 px-8 py-4 rounded-2xl shadow">

<p class="italic text-gray-500">
"Every project starts as a tiny idea." ✨
</p>

</div>

</div>

</div>

</div>

</body>
</html>