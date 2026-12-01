<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Lowongan - LearnHire</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50 text-gray-800 font-sans">

    <!-- Header -->
    <header class="bg-white shadow-sm sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 py-4 flex justify-between items-center">
            <a href="index.php" class="flex items-center space-x-2">
                <i class="fa-solid fa-briefcase text-indigo-600 text-2xl"></i>
                <span class="text-xl font-bold text-gray-900">Learn<span class="text-indigo-600">Hire</span></span>
            </a>
            <div class="flex items-center space-x-4">
                <a href="index.php" class="text-sm font-medium text-gray-600 hover:text-indigo-600 transition">
                    <i class="fa-solid fa-arrow-left mr-1 text-xs"></i> Kembali
                </a>
                <a href="login.php" class="bg-indigo-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-indigo-700 transition">Masuk</a>
            </div>
        </div>
    </header>

    <!-- Konten Utama -->
    <main class="max-w-7xl mx-auto px-4 py-10">
        <!-- Kartu Ringkasan Lowongan -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 md:p-8 mb-6">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                    <div class="flex flex-wrap items-center gap-2 mb-3">
                        <span class="text-xs font-semibold px-3 py-1 rounded-full bg-blue-100 text-blue-700">Full-time</span>
                        <span class="text-xs text-gray-500 bg-gray-100 px-3 py-1 rounded-full">
                            <i class="fa-regular fa-folder mr-1"></i> Technology
                        </span>
                    </div>
                    <h1 class="text-2xl md:text-3xl font-bold text-gray-900">Frontend Developer</h1>
                    <p class="text-base font-medium text-gray-600 mt-1">
                        <i class="fa-regular fa-building text-gray-400 mr-1.5"></i> Tokopedia
                    </p>
                </div>

                <div class="bg-indigo-50 border border-indigo-100 rounded-xl p-4 md:text-right">
                    <p class="text-xs text-indigo-600 font-medium">Estimasi Gaji</p>
                    <p class="text-lg font-bold text-gray-900 mt-0.5">Rp 10.000.000 - Rp 15.000.000</p>
                    <p class="text-xs text-gray-500 mt-1">
                        <i class="fa-solid fa-location-dot mr-1 text-gray-400"></i> Jakarta
                    </p>
                </div>
            </div>
        </div>

        <!-- Grid Detail & Profil Perusahaan -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Kolom Kiri: Deskripsi & Persyaratan -->
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 md:p-8">
                    <h2 class="text-lg font-bold text-gray-900 mb-3">Deskripsi Pekerjaan</h2>
                    <p class="text-sm text-gray-600 leading-relaxed">
                        Bergabung dengan tim engineering web untuk membangun antarmuka pengguna yang cepat, responsif, dan mudah diakses oleh jutaan pengguna.
                    </p>
                </div>

                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 md:p-8">
                    <h2 class="text-lg font-bold text-gray-900 mb-3">Persyaratan & Kualifikasi</h2>
                    <ul class="list-disc list-inside space-y-2 text-sm text-gray-600">
                        <li>Minimal S1 Ilmu Komputer, Teknik Informatika, atau bidang terkait</li>
                        <li>Pengalaman dalam pengembangan antarmuka web modern</li>
                        <li>Menguasai HTML5, CSS3, dan dasar JavaScript</li>
                        <li>Terbiasa bekerja sama dengan tim dan version control</li>
                    </ul>
                </div>
            </div>

            <!-- Kolom Kanan: Info Perusahaan -->
            <div class="space-y-6">
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                    <h2 class="text-lg font-bold text-gray-900 mb-3">Tentang Perusahaan</h2>
                    <p class="text-sm font-semibold text-gray-800">Tokopedia</p>
                    <p class="text-xs text-gray-500 mb-4">Jakarta • Technology</p>
                    <p class="text-sm text-gray-600 leading-relaxed mb-5">
                        Perusahaan teknologi dan marketplace yang menghubungkan pengguna dengan berbagai layanan dan peluang karier.
                    </p>
                    <a href="index.php" class="block w-full text-center bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2.5 rounded-lg text-sm transition">
                        Lihat Lowongan Lainnya
                    </a>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-gray-200 mt-16 py-8 text-center text-sm text-gray-500">
        <p>© 2026 LearnHire. Hak cipta dilindungi undang-undang.</p>
    </footer>

</body>
</html>