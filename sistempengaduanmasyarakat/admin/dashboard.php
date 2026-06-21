<?php
require_once '../config/database.php';
check_role(['admin']);

$msg = '';
$error = ''; 

$user_id_admin = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['tambah_petugas'])) {
    $nama = htmlspecialchars(trim($_POST['nama']));
    $email = htmlspecialchars(trim($_POST['email']));
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);

    $stmt_cek = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $stmt_cek->bind_param("s", $email);
    $stmt_cek->execute();
    $stmt_cek->store_result();

    if ($stmt_cek->num_rows > 0) {
        $error = "Gagal! Email '" . $email . "' sudah terdaftar di sistem.";
    } else {
        $stmt = $conn->prepare("INSERT INTO users (nama, email, password, role, is_blocked) VALUES (?, ?, ?, 'petugas', 0)");
        $stmt->bind_param("sss", $nama, $email, $password);
        if ($stmt->execute()) {
            $msg = "Petugas baru '" . $nama . "' berhasil ditambahkan!";
        } else {
            $error = "Gagal menambahkan petugas baru, silakan coba lagi.";
        }
        $stmt->close();
    }
    $stmt_cek->close();
}


if (isset($_GET['toggle_block'])) {
    $user_id = intval($_GET['toggle_block']);
    $status_skrg = intval($_GET['status']);
    $target_role = htmlspecialchars($_GET['role']);
    $status_baru = $status_skrg == 1 ? 0 : 1;

    if (in_array($target_role, ['masyarakat', 'petugas'])) {
        $stmt_block = $conn->prepare("UPDATE users SET is_blocked = ? WHERE id = ? AND role = ?");
        $stmt_block->bind_param("iis", $status_baru, $user_id, $target_role);
        $stmt_block->execute();
        $stmt_block->close();
    }
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}


if (isset($_GET['delete_user'])) {
    $user_id = intval($_GET['delete_user']);
    $target_role = htmlspecialchars($_GET['role']);

    if (in_array($target_role, ['masyarakat', 'petugas'])) {
        $stmt_del = $conn->prepare("DELETE FROM users WHERE id = ? AND role = ?");
        $stmt_del->bind_param("is", $user_id, $target_role);
        if ($stmt_del->execute()) {
            $msg = "Pengguna dengan Hak Akses (" . ucfirst($target_role) . ") berhasil dihapus.";
        } else {
            $error = "Gagal menghapus pengguna.";
        }
        $stmt_del->close();
    }
}


$result_masyarakat = $conn->query("SELECT id, nama, email, is_blocked FROM users WHERE role = 'masyarakat' ORDER BY id DESC");
$result_petugas = $conn->query("SELECT id, nama, email, is_blocked FROM users WHERE role = 'petugas' ORDER BY id DESC");

$total_masyarakat = $result_masyarakat->num_rows;
$total_petugas = $result_petugas->num_rows;
$total_aduan_query = $conn->query("SELECT COUNT(id) AS total FROM pengaduan");
$total_aduan = $total_aduan_query->fetch_assoc()['total'];
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Administrator - E-Lapor</title>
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

<body class="bg-gray-100 dark:bg-gray-900 text-gray-800 dark:text-gray-100 min-h-screen transition-colors duration-200">

    <nav class="bg-white dark:bg-gray-800 p-4 shadow flex justify-between items-center border-b dark:border-gray-700 sticky top-0 z-50">
        <div class="flex items-center space-x-2">
            <span class="text-xl">⚙️</span>
            <h1 class="text-xl font-bold text-red-600 dark:text-red-500 tracking-tight">Admin Control Center</h1>
        </div>
        <div class="flex items-center space-x-3">
            <button id="theme-toggle" type="button" class="p-2 border rounded-lg text-sm hover:bg-gray-200 dark:hover:bg-gray-700 border-gray-300 dark:border-gray-600">🌓 Mode</button>
            <span class="text-sm font-medium hidden sm:inline bg-gray-100 dark:bg-gray-700 px-3 py-1.5 rounded-md text-gray-600 dark:text-gray-300">Admin: <strong><?= htmlspecialchars($_SESSION['nama']) ?></strong></span>
            <a href="../petugas/dashboard.php" class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-semibold hover:bg-blue-700 shadow-sm transition">Monitor Pengaduan</a>
            <a href="../auth/logout.php" class="bg-red-500 text-white px-4 py-2 rounded-lg text-sm font-semibold hover:bg-red-600 shadow-sm transition" onclick="return confirm('Apakah Anda ingin keluar dari sistem?')">Keluar</a>
        </div>
    </nav>

    <main class="container mx-auto p-6 max-w-7xl space-y-6">

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
            <div class="bg-white dark:bg-gray-800 p-4 rounded-xl shadow-sm border dark:border-gray-700 flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase text-gray-400 tracking-wider">Total Masyarakat</p>
                    <h3 class="text-2xl font-bold mt-1 text-gray-900 dark:text-white"><?= $total_masyarakat ?> <span class="text-sm font-normal text-gray-400">Akun</span></h3>
                </div>
                <span class="text-3xl p-2 bg-green-50 dark:bg-green-900/20 rounded-lg">👥</span>
            </div>
            <div class="bg-white dark:bg-gray-800 p-4 rounded-xl shadow-sm border dark:border-gray-700 flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase text-gray-400 tracking-wider">Petugas Aktif</p>
                    <h3 class="text-2xl font-bold mt-1 text-gray-900 dark:text-white"><?= $total_petugas ?> <span class="text-sm font-normal text-gray-400">Staf</span></h3>
                </div>
                <span class="text-3xl p-2 bg-blue-50 dark:bg-blue-900/20 rounded-lg">🛡️</span>
            </div>
            <div class="bg-white dark:bg-gray-800 p-4 rounded-xl shadow-sm border dark:border-gray-700 flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase text-gray-400 tracking-wider">Laporan Masuk</p>
                    <h3 class="text-2xl font-bold mt-1 text-gray-900 dark:text-white"><?= $total_aduan ?> <span class="text-sm font-normal text-gray-400">Berkas</span></h3>
                </div>
                <span class="text-3xl p-2 bg-yellow-50 dark:bg-yellow-900/20 rounded-lg">📂</span>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            
            <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-md h-fit border dark:border-gray-700">
                <h2 class="text-sm font-bold mb-4 text-red-600 dark:text-red-500 uppercase tracking-wider flex items-center gap-1.5">
                    <span>➕</span> Daftarkan Petugas Baru
                </h2>

                <?php if ($msg): ?>
                    <div class="bg-green-100 dark:bg-green-900/30 dark:text-green-400 text-green-700 p-2.5 rounded-lg mb-3 text-xs font-medium border dark:border-green-800"><?= $msg ?></div>
                <?php endif; ?>

                <?php if ($error): ?>
                    <div class="bg-red-100 dark:bg-red-900/30 dark:text-red-400 text-red-700 p-2.5 rounded-lg mb-3 text-xs font-medium border dark:border-red-800"><?= $error ?></div>
                <?php endif; ?>

                <form action="" method="POST" class="space-y-4">
                    <div>
                        <label class="text-xs block mb-1 font-semibold uppercase text-gray-400 tracking-wide">Nama Lengkap Petugas</label>
                        <input type="text" name="nama" required autocomplete="off" placeholder="Contoh: Andi Wijaya, S.Kom" class="w-full px-3 py-2 border rounded-lg text-sm dark:bg-gray-700 dark:border-gray-600 dark:text-white focus:outline-none focus:ring-2 focus:ring-red-500 transition">
                    </div>
                    <div>
                        <label class="text-xs block mb-1 font-semibold uppercase text-gray-400 tracking-wide">Email Instansi / Kantor</label>
                        <input type="email" name="email" required autocomplete="off" placeholder="petugas@instansi.go.id" class="w-full px-3 py-2 border rounded-lg text-sm dark:bg-gray-700 dark:border-gray-600 dark:text-white focus:outline-none focus:ring-2 focus:ring-red-500 transition">
                    </div>
                    <div>
                        <label class="text-xs block mb-1 font-semibold uppercase text-gray-400 tracking-wide">Kata Sandi Akun</label>
                        <input type="password" name="password" required placeholder="••••••••" class="w-full px-3 py-2 border rounded-lg text-sm dark:bg-gray-700 dark:border-gray-600 dark:text-white focus:outline-none focus:ring-2 focus:ring-red-500 transition">
                    </div>
                    <button type="submit" name="tambah_petugas" class="w-full bg-red-600 hover:bg-red-700 text-white py-2.5 rounded-lg text-sm transition font-bold shadow-sm">Simpan Akun Petugas</button>
                </form>
            </div>

            <div class="lg:col-span-2 bg-white dark:bg-gray-800 p-6 rounded-xl shadow-md border dark:border-gray-700">
                <h2 class="text-sm font-bold mb-4 text-blue-600 dark:text-blue-400 uppercase tracking-wider flex items-center gap-1.5">
                    <span>🛡️</span> Data Petugas Internal (Sistem Back-Office)
                </h2>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse table-fixed min-w-[550px]">
                        <thead>
                            <tr class="border-b dark:border-gray-700 text-gray-400 text-xs font-semibold uppercase">
                                <th class="pb-3 w-[35%]">Nama Lengkap</th>
                                <th class="pb-3 w-[35%]">Email Instansi</th>
                                <th class="pb-3 w-[15%]">Status</th>
                                <th class="pb-3 w-[15%] text-right">Opsi Tindakan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($result_petugas->num_rows > 0): ?>
                                <?php while ($petugas = $result_petugas->fetch_assoc()): ?>
                                    <tr class="border-b dark:border-gray-700 text-sm hover:bg-gray-50 dark:hover:bg-gray-700/30 transition">
                                        <td class="py-3.5 font-semibold text-gray-900 dark:text-white truncate"><?= htmlspecialchars($petugas['nama']) ?></td>
                                        <td class="py-3.5 text-gray-600 dark:text-gray-300 truncate font-mono text-xs"><?= htmlspecialchars($petugas['email']) ?></td>
                                        <td class="py-3.5">
                                            <span class="text-[10px] font-bold px-2 py-0.5 rounded-full <?= $petugas['is_blocked'] ? 'bg-red-100 text-red-800 dark:bg-red-900/40 dark:text-red-400' : 'bg-green-100 text-green-800 dark:bg-green-900/40 dark:text-green-400' ?>">
                                                <?= $petugas['is_blocked'] ? 'Nonaktif' : 'Aktif' ?>
                                            </span>
                                        </td>
                                        <td class="py-3.5 text-right flex justify-end items-center space-x-1.5">
                                            <a href="?toggle_block=<?= $petugas['id'] ?>&status=<?= $petugas['is_blocked'] ?>&role=petugas"
                                                class="text-[11px] px-2 py-1 rounded-md text-white font-semibold transition <?= $petugas['is_blocked'] ? 'bg-blue-600 hover:bg-blue-700' : 'bg-yellow-600 hover:bg-yellow-700' ?>">
                                                <?= $petugas['is_blocked'] ? 'Aktifkan' : 'Skorsing' ?>
                                            </a>
                                            <a href="?delete_user=<?= $petugas['id'] ?>&role=petugas"
                                                onclick="return confirm('Hapus permanen akun petugas <?= htmlspecialchars($petugas['nama']) ?> dari database?')"
                                                class="text-[11px] px-2 py-1 rounded-md text-white bg-red-600 hover:bg-red-700 font-semibold transition">
                                                Hapus
                                            </a>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="4" class="text-center py-8 text-xs text-gray-500 italic">Belum ada staf petugas yang didaftarkan ke sistem.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-md border dark:border-gray-700">
            <h2 class="text-sm font-bold mb-4 text-green-600 dark:text-green-400 uppercase tracking-wider flex items-center gap-1.5">
                <span>👥</span> Manajemen Pengguna Mandiri (Masyarakat Umum)
            </h2>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse table-fixed min-w-[650px]">
                    <thead>
                        <tr class="border-b dark:border-gray-700 text-gray-400 text-xs font-semibold uppercase">
                            <th class="pb-3 w-[30%]">Nama Pengguna</th>
                            <th class="pb-3 w-[40%]">Alamat Email Aktif</th>
                            <th class="pb-3 w-[15%]">Otorisasi Akun</th>
                            <th class="pb-3 w-[15%] text-right">Opsi Tindakan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result_masyarakat->num_rows > 0): ?>
                            <?php while ($user = $result_masyarakat->fetch_assoc()): ?>
                                <tr class="border-b dark:border-gray-700 text-sm hover:bg-gray-50 dark:hover:bg-gray-700/30 transition">
                                    <td class="py-3.5 font-semibold text-gray-900 dark:text-white truncate"><?= htmlspecialchars($user['nama']) ?></td>
                                    <td class="py-3.5 text-gray-600 dark:text-gray-300 truncate font-mono text-xs"><?= htmlspecialchars($user['email']) ?></td>
                                    <td class="py-3.5">
                                        <span class="text-[10px] font-bold px-2 py-0.5 rounded-full <?= $user['is_blocked'] ? 'bg-red-100 text-red-800 dark:bg-red-900/40 dark:text-red-400' : 'bg-green-100 text-green-800 dark:bg-green-900/40 dark:text-green-400' ?>">
                                            <?= $user['is_blocked'] ? 'Diblokir' : 'Aktif' ?>
                                        </span>
                                    </td>
                                    <td class="py-3 text-right flex justify-end items-center space-x-1.5">
                                        <a href="?toggle_block=<?= $user['id'] ?>&status=<?= $user['is_blocked'] ?>&role=masyarakat"
                                            class="text-[11px] px-2 py-1 rounded-md text-white font-semibold transition <?= $user['is_blocked'] ? 'bg-blue-600 hover:bg-blue-700' : 'bg-yellow-600 hover:bg-yellow-700' ?>">
                                            <?= $user['is_blocked'] ? 'Buka Blokir' : 'Blokir User' ?>
                                        </a>
                                        <a href="?delete_user=<?= $user['id'] ?>&role=masyarakat"
                                            onclick="return confirm('Peringatan: Menghapus user <?= htmlspecialchars($user['nama']) ?> akan memicu terhapusnya semua data histori pengaduan miliknya. Lanjutkan?')"
                                            class="text-[11px] px-2 py-1 rounded-md text-white bg-red-600 hover:bg-red-700 font-semibold transition">
                                            Hapus
                                        </a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4" class="text-center py-8 text-xs text-gray-500 italic">Belum ada akun masyarakat terdaftar di database.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </main>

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