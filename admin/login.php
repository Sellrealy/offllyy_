<?php
session_start();
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Login</title>

<script src="https://cdn.tailwindcss.com"></script>

</head>

<body>

<?php include __DIR__ . '/../includes/navbar.php'; ?>

<div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-[#F6F0FF] via-[#FFF9FF] to-[#E8DDF8] p-6">

    <div class="w-full max-w-md bg-white/70 backdrop-blur-xl border border-purple-100 p-8 rounded-[35px] shadow-2xl">

        <div class="text-center mb-8">
            <div class="text-5xl mb-3">🌙</div>
            <h1 class="text-4xl font-serif text-[#705D8A]">Admin Login</h1>
        </div>

        <?php if(isset($_SESSION['error'])): ?>
            <div class="bg-red-50 text-red-500 p-3 rounded-xl mb-4">
                <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="proses_login.php">

            <input type="text" name="username" placeholder="Username"
                class="w-full mb-4 p-4 border rounded-2xl" required>

            <input type="password" name="password" placeholder="Password"
                class="w-full mb-5 p-4 border rounded-2xl" required>

            <button class="w-full bg-[#8D7AA8] text-white p-4 rounded-2xl">
                Login
            </button>

        </form>

    </div>

</div>

</body>
</html>