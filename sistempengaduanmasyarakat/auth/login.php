<?php
require_once '../config/database.php';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = htmlspecialchars(trim($_POST['email']));
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT id, nama, password, role, is_blocked FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($user = $result->fetch_assoc()) {
        if ($user['is_blocked'] == 1) {
            $error = "Akun Anda telah diblokir. Silakan hubungi Admin via <a href='https://wa.me/6289696851115?text=Halo%20Admin,%20akun%20E-Lapor%20saya%20dengan%20email%20" . urlencode($email) . "%20terblokir.' target='_blank' class='underline font-bold hover:text-red-900'>WhatsApp (Klik Disini)</a> atau email ke <strong>admin@elapor.go.id</strong>";
        } else if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['nama'] = $user['nama'];
            $_SESSION['role'] = $user['role'];

            if ($user['role'] == 'admin') header("Location: ../admin/dashboard.php");
            elseif ($user['role'] == 'petugas') header("Location: ../petugas/dashboard.php");
            else header("Location: ../masyarakat/dashboard.php");
            exit();
        } else {
            $error = "Password salah.";
        }
    } else {
        $error = "Email tidak ditemukan.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Pengaduan Masyarakat</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class'
        }
    </script>
    <script>
        if (localStorage.getItem('color-theme') === 'dark' || (!('color-theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>
</head>

<body class="bg-gray-100 dark:bg-gray-900 flex items-center justify-center min-h-screen transition-colors duration-200">
    <div class="bg-white dark:bg-gray-800 p-8 rounded-lg shadow-md w-full max-w-md relative border dark:border-gray-700">
        <a href="../index.php" class="absolute top-4 left-4 p-2 border rounded-lg text-gray-500 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700 border-gray-300 dark:border-gray-600 text-xs font-semibold transition duration-150 flex items-center gap-1">
            🏠 Beranda
        </a>
        <button id="theme-toggle" type="button" class="absolute top-4 right-4 p-2 border rounded-lg text-gray-500 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700 border-gray-300 dark:border-gray-600 transition duration-150">
            🌓
        </button>

        <h2 class="text-2xl font-bold mb-6 text-gray-800 dark:text-white text-center">Login Sistem</h2>

        <?php if ($error): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4 text-sm">
                <?= $error; ?>
            </div>
        <?php endif; ?>

        <form action="" method="POST" class="space-y-4">
            <div>
                <label class="block text-gray-700 dark:text-gray-300 mb-1">Email</label>
                <input type="email" name="email" required class="w-full px-4 py-2 border rounded-lg dark:bg-gray-700 dark:text-white dark:border-gray-600 focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
                <label class="block text-gray-700 dark:text-gray-300 mb-1">Password</label>
                <input type="password" name="password" required class="w-full px-4 py-2 border rounded-lg dark:bg-gray-700 dark:text-white dark:border-gray-600 focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700 transition">Masuk</button>
        </form>
        <p class="mt-4 text-sm text-gray-600 dark:text-gray-400 text-center">Belum punya akun? <a href="register.php" class="text-blue-500 hover:underline">Daftar disini</a></p>
    </div>

    <script>
        const themeToggleBtn = document.getElementById('theme-toggle');

        themeToggleBtn.addEventListener('click', function() {
            const isDark = document.documentElement.classList.toggle('dark');

            if (isDark) {
                localStorage.setItem('color-theme', 'dark');
            } else {
                localStorage.setItem('color-theme', 'light');
            }
        });
    </script>
</body>

</html>