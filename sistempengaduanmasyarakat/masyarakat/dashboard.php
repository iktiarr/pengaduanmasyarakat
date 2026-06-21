<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once '../config/database.php';
check_role(['masyarakat']);

$user_id = $_SESSION['user_id'];
$msg = '';
$error = '';

if (isset($_GET['pesan']) && $_GET['pesan'] == 'sukses') {
    $msg = "Laporan pengaduan Anda berhasil dikirim!";
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['kirim_pengaduan'])) {
    $judul = htmlspecialchars(trim($_POST['judul']));
    $alamat = htmlspecialchars(trim($_POST['alamat']));
    $isi_laporan = htmlspecialchars(trim($_POST['isi_laporan']));

    $filename = '';
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'pdf'];
        $ext = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);

        if (in_array(strtolower($ext), $allowed)) {
            $filename = time() . '_' . uniqid() . '.' . $ext;
            if (!is_dir('../uploads')) {
                mkdir('../uploads', 0777, true);
            }
            move_uploaded_file($_FILES['foto']['tmp_name'], '../uploads/' . $filename);
        } else {
            $error = "Format file tidak valid (Gunakan Gambar JPG, PNG, atau Dokumen PDF).";
        }
    }

    if (empty($error)) {
        $stmt = $conn->prepare("INSERT INTO pengaduan (user_id, judul, alamat, isi_laporan, foto, status) VALUES (?, ?, ?, ?, ?, 'pending')");
        $stmt->bind_param("issss", $user_id, $judul, $alamat, $isi_laporan, $filename);

        if ($stmt->execute()) {
            $stmt->close();
            header("Location: " . $_SERVER['PHP_SELF'] . "?pesan=sukses");
            exit();
        } else {
            $error = "Gagal mengirim laporan, silakan coba lagi.";
            $stmt->close();
        }
    }
}

$result_aduan = $conn->query("SELECT * FROM pengaduan WHERE user_id = $user_id ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Masyarakat - E-Lapor</title>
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

    <nav class="bg-white dark:bg-gray-800 p-4 shadow flex justify-between items-center border-b dark:border-gray-700">
        <h1 class="text-xl font-bold text-blue-600 dark:text-blue-500">📣 E-Lapor Masyarakat</h1>
        <div class="flex items-center space-x-4">
            <button id="theme-toggle" type="button" class="p-2 border rounded-lg hover:bg-gray-200 dark:hover:bg-gray-700 border-gray-300 dark:border-gray-600 text-sm">🌓</button>
            <span class="text-sm font-medium hidden sm:inline bg-gray-100 dark:bg-gray-700 px-3 py-1.5 rounded-md">👤 Halo, <strong><?= htmlspecialchars($_SESSION['nama']) ?></strong></span>
            <a href="../auth/logout.php" class="bg-red-500 text-white px-4 py-2 rounded-lg text-sm hover:bg-red-600 transition shadow-sm font-semibold" onclick="return confirm('Apakah Anda ingin keluar?')">Keluar</a>
        </div>
    </nav>

    <main class="container mx-auto p-6 max-w-7xl grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-md h-fit border dark:border-gray-700">
            <h2 class="text-md font-bold mb-4 text-blue-600 dark:text-blue-500 uppercase tracking-wide">📝 Buat Pengaduan Baru</h2>

            <?php if ($msg): ?>
                <div class="bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400 p-3 rounded-lg mb-3 text-xs border border-green-200 dark:border-green-800 font-medium"><?= $msg ?></div>
            <?php endif; ?>
            <?php if ($error): ?>
                <div class="bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-400 p-3 rounded-lg mb-3 text-xs border border-red-200 dark:border-red-800 font-medium"><?= $error ?></div>
            <?php endif; ?>

            <form action="" method="POST" enctype="multipart/form-data" class="space-y-4">
                <div>
                    <label class="text-xs font-semibold uppercase text-gray-400 block mb-1">Judul Laporan</label>
                    <input type="text" name="judul" required placeholder="Contoh: Jalan Rusak Parah" class="w-full px-3 py-2 border rounded-lg text-sm dark:bg-gray-700 dark:border-gray-600 dark:text-white focus:ring-2 focus:ring-blue-500 focus:outline-none transition">
                </div>
                <div>
                    <label class="text-xs font-semibold uppercase text-gray-400 block mb-1">Alamat / Lokasi Kejadian</label>
                    <textarea name="alamat" required rows="2" placeholder="Tulis lokasi atau alamat lengkap tempat kejadian..." class="w-full px-3 py-2 border rounded-lg text-sm dark:bg-gray-700 dark:border-gray-600 dark:text-white focus:ring-2 focus:ring-blue-500 focus:outline-none transition"></textarea>
                </div>
                <div>
                    <label class="text-xs font-semibold uppercase text-gray-400 block mb-1">Isi Laporan / Keluhan</label>
                    <textarea name="isi_laporan" required rows="4" placeholder="Ketikkan detail kronologi keluhan Anda..." class="w-full px-3 py-2 border rounded-lg text-sm dark:bg-gray-700 dark:border-gray-600 dark:text-white focus:ring-2 focus:ring-blue-500 focus:outline-none transition"></textarea>
                </div>
                <div>
                    <label class="text-xs font-semibold uppercase text-gray-400 block mb-1">Lampiran Berkas / Foto Bukti (Opsional)</label>
                    <input type="file" name="foto" accept="image/*,application/pdf" class="w-full text-xs text-gray-500 dark:text-gray-400 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 dark:file:bg-gray-700 dark:file:text-gray-200 hover:file:bg-blue-100 transition">
                    <p class="text-[10px] text-gray-400 mt-1">Format yang didukung: JPG, PNG, JPEG, GIF, atau PDF.</p>
                </div>
                <button type="submit" name="kirim_pengaduan" class="w-full bg-blue-600 hover:bg-blue-700 text-white py-2.5 rounded-lg transition font-bold shadow-sm text-sm tracking-wide">Kirim Laporan Resmi</button>
            </form>
        </div>

        <div class="lg:col-span-2 bg-white dark:bg-gray-800 p-6 rounded-xl shadow-md border dark:border-gray-700">
            <h2 class="text-md font-bold mb-4 text-gray-700 dark:text-gray-300 uppercase tracking-wide">📁 Riwayat Pengaduan Anda</h2>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse table-fixed min-w-[600px]">
                    <thead>
                        <tr class="border-b dark:border-gray-700 text-gray-400 text-xs font-semibold uppercase">
                            <th class="pb-3 w-[15%]">Tanggal</th>
                            <th class="pb-3 w-[35%]">Judul & Lokasi</th>
                            <th class="pb-3 w-[30%]">Isi Laporan</th>
                            <th class="pb-3 w-[12%]">Lampiran</th>
                            <th class="pb-3 w-[8%] text-right">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result_aduan->num_rows > 0): ?>
                            <?php while ($aduan = $result_aduan->fetch_assoc()): ?>
                                <tr class="border-b dark:border-gray-700 text-sm hover:bg-gray-50 dark:hover:bg-gray-700/30 transition">
                                    <td class="py-3.5 text-xs text-gray-500 font-medium"><?= date('d M Y', strtotime($aduan['created_at'])) ?></td>
                                    <td class="py-3.5 pr-2">
                                        <div class="font-bold text-gray-900 dark:text-white truncate"><?= htmlspecialchars($aduan['judul']) ?></div>
                                        <div class="text-xs text-gray-400 truncate mt-0.5">📍 <?= htmlspecialchars($aduan['alamat']) ?></div>
                                    </td>
                                    <td class="py-3.5 text-gray-600 dark:text-gray-300 truncate pr-4 text-xs"><?= htmlspecialchars($aduan['isi_laporan']) ?></td>
                                    <td class="py-3.5">
                                        <?php if ($aduan['foto']): ?>
                                            <?php 
                                            // Memeriksa apakah file tersebut berkas PDF atau Gambar pendukung
                                            $file_ext = strtolower(pathinfo($aduan['foto'], PATHINFO_EXTENSION));
                                            if ($file_ext === 'pdf'): 
                                            ?>
                                                <a href="../uploads/<?= $aduan['foto'] ?>" target="_blank" class="text-xs text-red-500 hover:text-red-600 font-bold underline tracking-wide flex items-center gap-1">
                                                    📄 Lihat PDF
                                                </a>
                                            <?php else: ?>
                                                <a href="../uploads/<?= $aduan['foto'] ?>" target="_blank" class="text-xs text-blue-500 hover:text-blue-600 font-bold underline tracking-wide flex items-center gap-1">
                                                    🖼️ Lihat Foto
                                                </a>
                                            <?php endif; ?>
                                        <?php else: ?>
                                            <span class="text-gray-400 text-xs italic">Tidak ada</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="py-3.5 text-right">
                                        <span class="text-[10px] font-extrabold px-2.5 py-1 rounded-full uppercase tracking-wider <?= $aduan['status'] == 'selesai' ? 'bg-green-100 text-green-800 dark:bg-green-900/40 dark:text-green-400' : ($aduan['status'] == 'proses' ? 'bg-blue-100 text-blue-800 dark:bg-blue-900/40 dark:text-blue-400' : 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900/40 dark:text-yellow-400') ?>">
                                            <?= htmlspecialchars($aduan['status']) ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center py-8 text-xs text-gray-500 italic">Anda belum pernah mengirim laporan pengaduan ke sistem.</td>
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