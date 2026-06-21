<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once '../config/database.php';
check_role(['petugas', 'admin']);

$petugas_id = $_SESSION['user_id'];
$user_role = $_SESSION['role'];
$msg = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_status'])) {
    $id_pengaduan = intval($_POST['id_pengaduan']);
    $status_baru = htmlspecialchars(trim($_POST['status']));

    $stmt_update = $conn->prepare("UPDATE pengaduan SET status = ?, petugas_id = ? WHERE id = ?");
    $stmt_update->bind_param("sii", $status_baru, $petugas_id, $id_pengaduan);
    
    if ($stmt_update->execute()) {
        $stmt_update->close();
        header("Location: " . $_SERVER['PHP_SELF'] . "?pesan=sukses_update");
        exit();
    }
    $stmt_update->close();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['hapus_aduan'])) {
    $id_pengaduan = intval($_POST['id_pengaduan']);

    $stmt_foto = $conn->prepare("SELECT foto FROM pengaduan WHERE id = ?");
    $stmt_foto->bind_param("i", $id_pengaduan);
    $stmt_foto->execute();
    $res_foto = $stmt_foto->get_result()->fetch_assoc();
    if (!empty($res_foto['foto']) && file_exists('../uploads/' . $res_foto['foto'])) {
        unlink('../uploads/' . $res_foto['foto']);
    }
    $stmt_foto->close();

    $stmt_delete = $conn->prepare("DELETE FROM pengaduan WHERE id = ?");
    $stmt_delete->bind_param("i", $id_pengaduan);
    
    if ($stmt_delete->execute()) {
        $stmt_delete->close();
        header("Location: " . $_SERVER['PHP_SELF'] . "?pesan=sukses_hapus");
        exit();
    } else {
        $error = "Gagal menghapus data pengaduan.";
        $stmt_delete->close();
    }
}

if (isset($_GET['pesan'])) {
    if ($_GET['pesan'] == 'sukses_update') {
        $msg = "Status laporan berhasil diperbarui!";
    } elseif ($_GET['pesan'] == 'sukses_hapus') {
        $msg = "Data pengaduan berhasil dihapus permanen dari sistem!";
    }
}

$search = isset($_GET['search']) ? htmlspecialchars(trim($_GET['search'])) : '';
$filter_status = isset($_GET['status_filter']) ? htmlspecialchars(trim($_GET['status_filter'])) : '';

$query_tugas = "SELECT p.*, u.nama AS pelapor FROM pengaduan p JOIN users u ON p.user_id = u.id WHERE 1=1";

if (!empty($search)) {
    $query_tugas .= " AND (p.judul LIKE '%$search%' OR p.isi_laporan LIKE '%$search%' OR u.nama LIKE '%$search%')";
}

if (!empty($filter_status)) {
    $query_tugas .= " AND p.status = '$filter_status'";
}

$query_tugas .= " ORDER BY p.id DESC"; 
$result_tugas = $conn->query($query_tugas);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Monitoring Tugas</title>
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
    <style>
        @media print {
            body {
                background-color: white !important;
                color: black !important;
            }
            table {
                page-break-inside: auto;
            }
            tr {
                page-break-inside: avoid;
                page-break-after: auto;
            }
        }
    </style>
</head>

<body class="bg-gray-100 dark:bg-gray-900 text-gray-800 dark:text-gray-100 min-h-screen transition-colors duration-200 printable">

    <nav class="bg-white dark:bg-gray-800 p-4 shadow flex justify-between items-center border-b dark:border-gray-700 print:hidden">
        <h1 class="text-xl font-bold text-blue-600 dark:text-blue-500">Halaman Kontrol Petugas</h1>
        <div class="flex items-center space-x-3">
            <button id="theme-toggle" type="button" class="p-2 border rounded-lg hover:bg-gray-200 dark:hover:bg-gray-700 border-gray-300 dark:border-gray-600 text-sm">🌓 Mode</button>
            <?php if ($user_role === 'admin'): ?>
                <a href="../admin/dashboard.php" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded text-sm font-semibold transition">
                    ⬅ Kembali ke Admin Center
                </a>
            <?php endif; ?>
            <a href="../auth/logout.php" class="bg-red-500 text-white px-4 py-2 rounded text-sm hover:bg-red-600 transition font-semibold">Keluar</a>
        </div>
    </nav>

    <main class="container mx-auto p-6 max-w-7xl">
        
        <div class="hidden print:block text-center border-b-2 border-black pb-4 mb-6">
            <h1 class="text-2xl font-black uppercase tracking-wide text-black">Sistem Layanan Aspirasi & Pengaduan Masyarakat (E-Lapor)</h1>
            <p class="text-sm text-gray-700 mt-1">Laporan Data Pengaduan Masuk - Diunduh pada: <?= date('d F Y, H:i') ?> WIB</p>
            <?php if(!empty($filter_status)): ?>
                <p class="text-xs font-bold text-gray-800 mt-1">Filter Status: <?= strtoupper($filter_status) ?></p>
            <?php endif; ?>
        </div>

        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-4 gap-3 print:hidden">
            <h2 class="text-xl font-bold">Monitoring & Daftar Tugas Pengaduan</h2>
            
            <button onclick="window.print()" class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-lg font-bold text-sm transition shadow-sm flex items-center gap-2">
                🖨️ Cetak Laporan (PDF)
            </button>
        </div>

        <?php if ($msg): ?>
            <div class="bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400 p-3 rounded-lg mb-4 text-xs border border-green-200 dark:border-green-800 font-medium print:hidden"><?= $msg ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-400 p-3 rounded-lg mb-4 text-xs border border-red-200 dark:border-red-800 font-medium print:hidden"><?= $error ?></div>
        <?php endif; ?>

        <form method="GET" action="" class="mb-6 flex flex-col md:flex-row gap-3 print:hidden">
            <div class="flex-1">
                <input type="text" name="search" value="<?= htmlspecialchars($search) ?>" placeholder="Cari judul, isi laporan, atau pelapor..." class="w-full px-4 py-2 border rounded-lg dark:bg-gray-800 dark:border-gray-700 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm">
            </div>
            <div class="w-full md:w-48">
                <select name="status_filter" class="w-full px-4 py-2 border rounded-lg dark:bg-gray-800 dark:border-gray-700 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm">
                    <option value="">-- Semua Status --</option>
                    <option value="pending" <?= $filter_status == 'pending' ? 'selected' : '' ?>>Pending</option>
                    <option value="proses" <?= $filter_status == 'proses' ? 'selected' : '' ?>>Proses</option>
                    <option value="selesai" <?= $filter_status == 'selesai' ? 'selected' : '' ?>>Selesai</option>
                </select>
            </div>
            <div class="flex gap-2">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg font-medium transition text-sm">Cari</button>
                <?php if (!empty($search) || !empty($filter_status)): ?>
                    <a href="dashboard.php" class="bg-gray-300 dark:bg-gray-700 hover:bg-gray-400 text-gray-800 dark:text-gray-200 px-4 py-2 rounded-lg text-center flex items-center text-sm">Reset</a>
                <?php endif; ?>
            </div>
        </form>

        <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-md overflow-x-auto border dark:border-gray-700 print:shadow-none print:border-none print:p-0">
            <table class="w-full text-left border-collapse table-fixed min-w-[1000px] print:min-w-full print:text-black">
                <thead>
                    <tr class="border-b dark:border-gray-700 print:border-black text-gray-500 dark:text-gray-400 print:text-black text-xs font-semibold uppercase bg-gray-50 dark:bg-gray-700/30 print:bg-gray-100">
                        <th class="p-3 w-[12%]">Pelapor</th>
                        <th class="p-3 w-[15%]">Judul Laporan</th>
                        <th class="p-3 w-[20%]">Alamat / Lokasi</th>
                        <th class="p-3 w-[25%]">Isi Pengaduan</th>
                        <th class="p-3 w-[10%] print:hidden">Lampiran</th> <th class="p-3 w-[10%] print:w-[13%]">Status</th>
                        <th class="p-3 w-[16%] text-center print:hidden">Aksi Perubahan</th> </tr>
                </thead>
                <tbody>
                    <?php if ($result_tugas->num_rows > 0): ?>
                        <?php while ($row = $result_tugas->fetch_assoc()): ?>
                            <tr class="border-b dark:border-gray-700 print:border-gray-300 text-sm hover:bg-gray-50 dark:hover:bg-gray-700/20 transition">
                                <td class="p-3 align-top font-bold text-gray-900 dark:text-white print:text-black pr-2">
                                    <?= htmlspecialchars($row['pelapor']) ?>
                                </td>

                                <td class="p-3 align-top font-semibold pr-2">
                                    <?= htmlspecialchars($row['judul']) ?>
                                </td>

                                <td class="p-3 align-top text-gray-600 dark:text-gray-300 print:text-black pr-2 whitespace-normal break-words text-xs">
                                    <?= htmlspecialchars($row['alamat']) ?>
                                </td>

                                <td class="p-3 align-top text-gray-600 dark:text-gray-300 print:text-black pr-2 whitespace-normal break-words text-xs">
                                    <?= htmlspecialchars($row['isi_laporan']) ?>
                                </td>

                                <td class="p-3 align-top print:hidden">
                                    <?php if ($row['foto']): ?>
                                        <?php 
                                        $file_ext = strtolower(pathinfo($row['foto'], PATHINFO_EXTENSION));
                                        if ($file_ext === 'pdf'):
                                        ?>
                                            <a href="../uploads/<?= $row['foto'] ?>" target="_blank" class="text-xs text-red-500 hover:underline font-semibold flex items-center gap-1">
                                                📄 PDF
                                            </a>
                                        <?php else: ?>
                                            <a href="../uploads/<?= $row['foto'] ?>" target="_blank" class="text-xs text-blue-500 hover:underline font-semibold flex items-center gap-1">
                                                👁️ Foto
                                            </a>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <span class="text-gray-400 dark:text-gray-500 text-xs italic">Tidak ada</span>
                                    <?php endif; ?>
                                </td>

                                <td class="p-3 align-top">
                                    <span class="inline-block px-2 py-1 text-[10px] font-extrabold rounded uppercase tracking-wider <?= $row['status'] == 'selesai' ? 'bg-green-100 text-green-800 dark:bg-green-900/40 dark:text-green-400 print:bg-white print:text-black' : ($row['status'] == 'proses' ? 'bg-blue-100 text-blue-800 dark:bg-blue-900/40 dark:text-blue-400 print:bg-white print:text-black' : 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900/40 dark:text-yellow-400 print:bg-white print:text-black') ?>">
                                        <?= strtoupper($row['status']) ?>
                                    </span>
                                </td>

                                <td class="p-3 align-top text-center print:hidden">
                                    <form action="" method="POST" class="flex items-center justify-center gap-1 mb-1.5">
                                        <input type="hidden" name="id_pengaduan" value="<?= $row['id'] ?>">
                                        <select name="status" class="text-xs border rounded p-1 bg-white dark:bg-gray-700 dark:border-gray-600 dark:text-white focus:ring-1 focus:ring-blue-500 focus:outline-none w-full sm:w-auto">
                                            <option value="pending" <?= $row['status'] == 'pending' ? 'selected' : '' ?>>Pending</option>
                                            <option value="proses" <?= $row['status'] == 'proses' ? 'selected' : '' ?>>Proses</option>
                                            <option value="selesai" <?= $row['status'] == 'selesai' ? 'selected' : '' ?>>Selesai</option>
                                        </select>
                                        <button type="submit" name="update_status" class="bg-green-600 hover:bg-green-700 text-white text-[11px] px-2.5 py-1 rounded font-bold transition shadow-sm">Simpan</button>
                                    </form>

                                    <form action="" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus laporan aduan ini secara permanen?')">
                                        <input type="hidden" name="id_pengaduan" value="<?= $row['id'] ?>">
                                        <button type="submit" name="hapus_aduan" class="w-full sm:w-auto bg-red-500 hover:bg-red-600 text-white text-[10px] px-2 py-1 rounded font-semibold transition tracking-wide shadow-sm">
                                            🗑️ Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="text-center py-8 text-gray-500 dark:text-gray-400 font-medium text-xs italic">Tidak ada data pengaduan yang cocok.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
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