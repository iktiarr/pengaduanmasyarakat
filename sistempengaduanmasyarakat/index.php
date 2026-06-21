<?php
require_once 'config/database.php';

// Mengambil statistik riwayat laporan secara dinamis dari database untuk meningkatkan kredibilitas halaman utama
$total_laporan = 0;
$total_proses = 0;
$total_selesai = 0;

if (isset($conn)) {
    $res_total = $conn->query("SELECT COUNT(*) as total FROM pengaduan");
    if ($res_total) $total_laporan = $res_total->fetch_assoc()['total'];

    $res_proses = $conn->query("SELECT COUNT(*) as total FROM pengaduan WHERE status = 'proses'");
    if ($res_proses) $total_proses = $res_proses->fetch_assoc()['total'];

    $res_selesai = $conn->query("SELECT COUNT(*) as total FROM pengaduan WHERE status = 'selesai'");
    if ($res_selesai) $total_selesai = $res_selesai->fetch_assoc()['total'];
}
?>
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Lapor | Sistem Layanan Aspirasi & Pengaduan Masyarakat Online</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        brand: {
                            50: '#f0f7ff',
                            100: '#e0effe',
                            500: '#3b82f6',
                            600: '#2563eb',
                            700: '#1d4ed8',
                        }
                    }
                }
            }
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

<body class="bg-slate-50 dark:bg-gray-950 text-slate-900 dark:text-gray-100 transition-colors duration-300 font-sans antialiased">

    <div class="absolute inset-0 bg-[linear-gradient(to_right,#8080800a_1px,transparent_1px),linear-gradient(to_bottom,#8080800a_1px,transparent_1px)] bg-[size:14px_24px] [mask-image:radial-gradient(ellipse_60%_50%_at_50%_0%,#000_70%,transparent_100%)] pointer-events-none z-0"></div>
    <div class="absolute top-0 right-0 -z-10 h-[600px] w-[600px] rounded-full bg-blue-400/10 dark:bg-blue-500/5 blur-[120px] pointer-events-none"></div>
    <div class="absolute top-[400px] left-0 -z-10 h-[500px] w-[500px] rounded-full bg-emerald-400/5 dark:bg-emerald-500/5 blur-[100px] pointer-events-none"></div>

    <nav class="fixed w-full z-50 bg-white/70 dark:bg-gray-900/70 backdrop-blur-lg border-b border-slate-200/80 dark:border-gray-800/80 transition-all duration-300">
        <div class="container mx-auto px-6 py-4 flex justify-between items-center max-w-7xl">
            <a href="#" class="flex items-center space-x-2.5">
                <div class="bg-brand-600 p-2 rounded-xl text-white shadow-md shadow-brand-500/20">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"></path></svg>
                </div>
                <span class="text-xl font-extrabold tracking-tight bg-gradient-to-r blue-600 from-brand-600 to-blue-500 bg-clip-text text-transparent">E-Lapor</span>
            </a>
            <div class="flex items-center space-x-1 sm:space-x-6">
                <div class="hidden md:flex items-center space-x-6 mr-2">
                    <a href="#tentang" class="text-sm font-semibold text-slate-600 dark:text-gray-300 hover:text-brand-600 dark:hover:text-brand-400 transition">Tentang Kami</a>
                    <a href="#cara" class="text-sm font-semibold text-slate-600 dark:text-gray-300 hover:text-brand-600 dark:hover:text-brand-400 transition">Cara Kerja</a>
                    <a href="#statistik" class="text-sm font-semibold text-slate-600 dark:text-gray-300 hover:text-brand-600 dark:hover:text-brand-400 transition">Statistik</a>
                </div>

                <button id="theme-toggle" class="p-2 rounded-xl border border-slate-200 dark:border-gray-800 text-slate-500 dark:text-gray-400 hover:bg-slate-100 dark:hover:bg-gray-800 transition mr-2">
                    <svg id="theme-toggle-dark-icon" class="hidden w-4 h-4 text-black " fill="black" viewBox="0 0 20 20"><path d="M17.293 13.293A8 8 0 016.707 2.707a8 8 0 0010.586 10.586z"></path></svg>
                    
                    <svg id="theme-toggle-light-icon" class="hidden w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4 8a4 4 0 11-8 0 4 4 0 018 0zm-.464 4.95l.707.707a1 1 0 001414-1.414l-.707-.707a1 1 0 00-1.414 1.414zm2.12-10.607a1 1 0 010 1.414l-.706.707a1 1 0 11-1.414-1.414l.707-.707a1 1 0 011.414 0zM17 11a1 1 0 100-2h-1a1 1 0 100 2h1zm-7 4a1 1 0 011 1v1a1 1 0 11-2 0v-1a1 1 0 011-1zM5.05 6.464A1 1 0 106.465 5.05l-.708-.707a1 1 0 00-1.414 1.414l.707.707zm1.414 8.486l-.707.707a1 1 0 01-1.414-1.414l.707-.707a1 1 0 011.414 1.414zM4 11a1 1 0 100-2H3a1 1 0 100 2h1z" fill-rule="evenodd" clip-rule="evenodd"></path></svg>
                </button>
                
                <a href="auth/login.php" class="text-sm font-bold text-slate-700 dark:text-gray-200 hover:text-brand-600 dark:hover:text-brand-400 px-4 py-2 transition">Masuk</a>
                <a href="auth/register.php" class="bg-brand-600 text-white text-sm font-bold px-5 py-2.5 rounded-xl hover:bg-brand-700 shadow-md shadow-brand-500/10 hover:shadow-brand-500/20 transition duration-200">Daftar</a>
            </div>
        </div>
    </nav>

    <section class="pt-36 pb-24 px-6 relative z-10">
        <div class="container mx-auto flex flex-col lg:flex-row items-center max-w-7xl">
            <div class="lg:w-7/12 mb-12 lg:mb-0 lg:pr-12 text-center lg:text-left">
                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-bold bg-brand-50 dark:bg-brand-500/10 text-brand-600 dark:text-brand-400 mb-5 border border-brand-100 dark:border-brand-500/20">
                    <span class="w-1.5 h-1.5 rounded-full bg-brand-500 animate-pulse"></span> Platform Pengaduan Publik Modern
                </span>
                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-black tracking-tight leading-[1.15] mb-6">
                    Sampaikan Keluhan Anda, Kami <span class="bg-gradient-to-r from-brand-600 to-blue-500 bg-clip-text text-transparent">Tindak Lanjut</span>.
                </h1>
                <p class="text-base sm:text-lg text-slate-600 dark:text-gray-400 mb-8 max-w-2xl mx-auto lg:mx-0 leading-relaxed">
                    Layanan pengaduan dan aspirasi warga terintegrasi. Laporkan masalah fasilitas umum, sosial, maupun administratif dengan aman, transparan, dan terstruktur.
                </p>
                <div class="flex flex-col sm:flex-row justify-center lg:justify-start gap-4">
                    <a href="auth/register.php" class="bg-brand-600 text-white px-8 py-4 rounded-xl font-bold shadow-lg shadow-brand-600/20 hover:bg-brand-700 hover:shadow-brand-600/30 transition duration-200 flex items-center justify-center gap-2 group">
                        Mulai Melapor 
                        <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                    </a>
                    <a href="#tentang" class="border border-slate-300 dark:border-gray-800 bg-white/50 dark:bg-gray-900/40 backdrop-blur px-8 py-4 rounded-xl font-bold hover:bg-slate-100 dark:hover:bg-gray-800/80 transition duration-200">Tentang Kami</a>
                </div>
            </div>
            
            <div class="lg:w-5/12 w-full flex justify-center relative">
                <div class="relative w-full max-w-[420px] aspect-square bg-gradient-to-br from-brand-50 to-blue-100 dark:from-slate-900 dark:to-gray-800/50 rounded-3xl p-8 flex items-center justify-center border border-slate-200/60 dark:border-gray-800 shadow-xl shadow-slate-100 dark:shadow-none">
                    <div class="absolute inset-4 border border-dashed border-brand-500/20 dark:border-brand-500/10 rounded-2xl pointer-events-none"></div>
                    <svg class="w-2/3 h-2/3 text-brand-600 dark:text-brand-500 opacity-90 animate-bounce" style="animation-duration: 3s;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.25" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    <div class="absolute -bottom-4 -left-4 bg-white dark:bg-gray-800 px-4 py-3 rounded-2xl shadow-lg border dark:border-gray-700 flex items-center space-x-3">
                        <div class="p-1.5 bg-emerald-500 text-white rounded-lg">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                        </div>
                        <div>
                            <p class="text-[10px] uppercase tracking-wider text-slate-400 font-bold">Verifikasi</p>
                            <p class="text-xs font-extrabold text-slate-800 dark:text-white">100% Terenkripsi</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="statistik" class="py-12 border-y border-slate-200/80 dark:border-gray-800/80 bg-white/50 dark:bg-gray-900/30 relative z-10">
        <div class="container mx-auto px-6 max-w-7xl">
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-8">
                <div class="text-center p-4">
                    <h3 class="text-4xl font-black text-brand-600 dark:text-brand-500 mb-1"><?= number_format($total_laporan) ?></h3>
                    <p class="text-sm font-bold text-slate-500 uppercase tracking-wide">Total Aduan Masuk</p>
                </div>
                <div class="text-center p-4 border-y sm:border-y-0 sm:border-x border-slate-200 dark:border-gray-800">
                    <h3 class="text-4xl font-black text-amber-500 mb-1"><?= number_format($total_proses) ?></h3>
                    <p class="text-sm font-bold text-slate-500 uppercase tracking-wide">Sedang Diproses</p>
                </div>
                <div class="text-center p-4">
                    <h3 class="text-4xl font-black text-emerald-500 mb-1"><?= number_format($total_selesai) ?></h3>
                    <p class="text-sm font-bold text-slate-500 uppercase tracking-wide">Selesai Ditangani</p>
                </div>
            </div>
        </div>
    </section>

    <section id="tentang" class="py-24 relative z-10">
        <div class="container mx-auto px-6 max-w-7xl">
            <div class="flex flex-col lg:flex-row items-center gap-16">
                <div class="lg:w-1/2 order-2 lg:order-1">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="p-6 bg-white dark:bg-gray-900 rounded-2xl border border-slate-200/60 dark:border-gray-800 shadow-sm hover:shadow-md transition">
                            <div class="w-10 h-10 rounded-xl bg-blue-50 dark:bg-blue-900/20 text-brand-600 flex items-center justify-center mb-4">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </div>
                            <h4 class="text-lg font-bold mb-1">Akses 24/7</h4>
                            <p class="text-xs text-slate-500 dark:text-gray-400 leading-relaxed">Ajukan laporan kapan pun dan dari perangkat mana pun secara fleksibel tanpa batasan jam kerja.</p>
                        </div>
                        <div class="p-6 bg-white dark:bg-gray-900 rounded-2xl border border-slate-200/60 dark:border-gray-800 shadow-sm hover:shadow-md transition">
                            <div class="w-10 h-10 rounded-xl bg-emerald-50 dark:bg-emerald-900/20 text-emerald-600 flex items-center justify-center mb-4">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                            </div>
                            <h4 class="text-lg font-bold mb-1">Privasi Aman</h4>
                            <p class="text-xs text-slate-500 dark:text-gray-400 leading-relaxed">Identitas pribadi pelapor dilindungi ketat menggunakan enkripsi database internal demi keamanan Anda.</p>
                        </div>
                        <div class="p-6 bg-white dark:bg-gray-900 rounded-2xl border border-slate-200/60 dark:border-gray-800 shadow-sm hover:shadow-md transition col-span-1 sm:col-span-2">
                            <div class="w-10 h-10 rounded-xl bg-amber-50 dark:bg-amber-900/20 text-amber-600 flex items-center justify-center mb-4">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
                            </div>
                            <h4 class="text-lg font-bold mb-1">Pelacakan Real-Time</h4>
                            <p class="text-xs text-slate-500 dark:text-gray-400 leading-relaxed">Pantau perkembangan status penanganan aduan (Pending ➔ Proses ➔ Selesai) secara berkala transparan dari dashboard akun personal Anda.</p>
                        </div>
                    </div>
                </div>
                <div class="lg:w-1/2 order-1 lg:order-2">
                    <span class="text-xs font-bold text-brand-600 tracking-wider uppercase bg-brand-50 dark:bg-brand-500/10 px-2.5 py-1 rounded-md">Tentang Aplikasi</span>
                    <h2 class="text-3xl font-extrabold mt-3 mb-6 tracking-tight">Menjembatani Suara Anda dengan Petugas Lapangan</h2>
                    <p class="text-sm sm:text-base text-slate-600 dark:text-gray-400 mb-4 leading-relaxed">
                        <strong>E-Lapor</strong> hadir sebagai jembatan birokrasi digital yang transparan dan akuntabel. Kami memangkas rantai administrasi konvensional yang rumit agar keluhan warga perihal infrastruktur, pelayanan publik, maupun ketertiban umum dapat tersampaikan secepat kilat.
                    </p>
                    <p class="text-sm sm:text-base text-slate-600 dark:text-gray-400 leading-relaxed">
                        Setiap laporan diverifikasi secara seksama oleh jajaran petugas berwenang untuk meminimalisir berita bohong (*hoax*), menjamin setiap aspirasi riil masyarakat ditindaklanjuti secara tuntas.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <section id="cara" class="py-24 bg-white dark:bg-gray-900 border-t border-slate-200/80 dark:border-gray-800/80 relative z-10">
        <div class="container mx-auto px-6 max-w-7xl">
            <div class="text-center max-w-2xl mx-auto mb-16">
                <span class="text-xs font-bold text-brand-600 tracking-wider uppercase bg-brand-50 dark:bg-brand-500/10 px-2.5 py-1 rounded-md">Alur Kerja</span>
                <h2 class="text-3xl font-extrabold mt-3 tracking-tight">Prosedur Pengaduan & Resolusi</h2>
            </div>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 relative">
                <div class="bg-slate-50 dark:bg-gray-950 p-6 rounded-2xl border border-slate-200/60 dark:border-gray-800 text-center relative group hover:border-brand-500/30 transition duration-300">
                    <div class="w-12 h-12 bg-brand-600 text-white rounded-xl flex items-center justify-center mx-auto mb-6 text-lg font-black shadow-md shadow-brand-500/20">1</div>
                    <h3 class="font-bold text-base mb-2">Tulis Laporan</h3>
                    <p class="text-xs text-slate-500 dark:text-gray-400 leading-relaxed">Isi formulir pengaduan lengkap disertai detail alamat kejadian dan lampiran bukti foto yang valid.</p>
                </div>
                <div class="bg-slate-50 dark:bg-gray-950 p-6 rounded-2xl border border-slate-200/60 dark:border-gray-800 text-center relative group hover:border-brand-500/30 transition duration-300">
                    <div class="w-12 h-12 bg-brand-600 text-white rounded-xl flex items-center justify-center mx-auto mb-6 text-lg font-black shadow-md shadow-brand-500/20">2</div>
                    <h3 class="font-bold text-base mb-2">Validasi Petugas</h3>
                    <p class="text-xs text-slate-500 dark:text-gray-400 leading-relaxed">Petugas mengecek keaslian laporan untuk menetapkan kategori aduan ke dalam sistem monitoring.</p>
                </div>
                <div class="bg-slate-50 dark:bg-gray-950 p-6 rounded-2xl border border-slate-200/60 dark:border-gray-800 text-center relative group hover:border-brand-500/30 transition duration-300">
                    <div class="w-12 h-12 bg-brand-600 text-white rounded-xl flex items-center justify-center mx-auto mb-6 text-lg font-black shadow-md shadow-brand-500/20">3</div>
                    <h3 class="font-bold text-base mb-2">Tindak Lanjut</h3>
                    <p class="text-xs text-slate-500 dark:text-gray-400 leading-relaxed">Instansi berwenang turun tangan langsung ke lapangan menyelesaikan pokok permasalahan aduan.</p>
                </div>
                <div class="bg-slate-50 dark:bg-gray-950 p-6 rounded-2xl border border-slate-200/60 dark:border-gray-800 text-center relative group hover:border-brand-500/30 transition duration-300">
                    <div class="w-12 h-12 bg-emerald-600 text-white rounded-xl flex items-center justify-center mx-auto mb-6 text-lg font-black shadow-md shadow-emerald-500/20">4</div>
                    <h3 class="font-bold text-base mb-2">Selesai</h3>
                    <p class="text-xs text-slate-500 dark:text-gray-400 leading-relaxed">Masalah terselesaikan dengan tuntas, riwayat laporan diarsipkan secara transparan di sistem.</p>
                </div>
            </div>
        </div>
    </section>

    <footer class="py-12 text-center border-t border-slate-200 dark:border-gray-800 text-slate-400 dark:text-gray-500 text-xs font-medium bg-white dark:bg-gray-950 relative z-10">
        <div class="container mx-auto px-6 max-w-7xl">
            <p class="mb-2">&copy; <?= date('Y') ?> E-Lapor. Hak Cipta Dilindungi Undang-Undang.</p>
            <p class="text-slate-400/70">Dikembangkan untuk optimalisasi standar mutu pelayanan masyarakat digital yang transparan.</p>
        </div>
    </footer>

    <script>
        const themeToggleDarkIcon = document.getElementById('theme-toggle-dark-icon');
        const themeToggleLightIcon = document.getElementById('theme-toggle-light-icon');

        // Menyesuaikan icon tombol berdasarkan kondisi local storage awal
        if (localStorage.getItem('color-theme') === 'dark' || (!('color-theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            themeToggleLightIcon.classList.remove('hidden');
        } else {
            themeToggleDarkIcon.classList.remove('hidden');
        }

        const themeToggleBtn = document.getElementById('theme-toggle');

        themeToggleBtn.addEventListener('click', function() {
            themeToggleDarkIcon.classList.toggle('hidden');
            themeToggleLightIcon.classList.toggle('hidden');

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