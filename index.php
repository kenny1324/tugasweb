<?php
// Menghubungkan ke database
include 'koneksi.php';

// Mengambil data lowongan kerja aktif beserta nama perusahaannya
$query = "SELECT j.id, j.title, j.type, j.location, j.salary_min, j.salary_max, 
                 c.name AS company_name, c.logo, k.name AS category_name
          FROM jobs j
          JOIN companies c ON c.id = j.company_id
          LEFT JOIN job_categories k ON k.id = j.category_id
          WHERE j.status = 'active'
          ORDER BY j.created_at DESC";

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LearnHire</title>
    <!-- Memuat Tailwind CSS untuk Desain Modern -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50 text-gray-800 font-sans">

    <!-- Navbar / Header Website -->
    <header class="bg-white shadow-sm sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 py-4 flex justify-between items-center">
            <div class="flex items-center space-x-2">
                <i class="fa-solid fa-briefcase text-indigo-600 text-2xl"></i>
                <span class="text-xl font-bold text-gray-900">Learn<span class="text-indigo-600">Hire</span></span>
            </div>
            <nav class="hidden md:flex space-x-6 text-sm font-medium text-gray-600">
                <a href="#" class="text-indigo-600">Beranda</a>
                <a href="#" class="hover:text-indigo-600">Lowongan</a>
                <a href="#" class="hover:text-indigo-600">Perusahaan</a>
                <a href="#" class="hover:text-indigo-600">Bantuan</a>
            </nav>
            <div>
                <a href="#" class="bg-indigo-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-indigo-700 transition">Masuk</a>
                <a href="manage-jobs.php" class="bg-indigo-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-indigo-700 transition">Buat Lowongan</a>
            </div>
        </div>
    </header>

    <!-- Hero Section / Bagian Pencarian -->
    <section class="bg-indigo-700 text-white py-16 px-4 text-center">
        <div class="max-w-3xl mx-auto">
            <h1 class="text-3xl md:text-4xl font-extxl font-bold mb-4">Temukan Karier Impian Anda Bersama LearnHire</h1>
            <p class="text-indigo-100 mb-8">Ribuan lowongan pekerjaan dari perusahaan teknologi ternama menanti Anda.</p>
            
            <!-- Kotak Pencarian Sederhana -->
            <div class="bg-white p-2 rounded-xl shadow-lg flex flex-col md:flex-row gap-2">
                <div class="flex items-center px-3 py-2 flex-1 border-b md:border-b-0 md:border-r border-gray-200">
                    <i class="fa-solid fa-magnifying-glass text-gray-400 mr-2"></i>
                    <input type="text" placeholder="Posisi atau keahlian (contoh: Frontend)" class="w-full focus:outline-none text-gray-700 text-sm">
                </div>
                <div class="flex items-center px-3 py-2 flex-1">
                    <i class="fa-solid fa-location-dot text-gray-400 mr-2"></i>
                    <input type="text" placeholder="Lokasi (contoh: Jakarta)" class="w-full focus:outline-none text-gray-700 text-sm">
                </div>
                <button class="bg-indigo-600 text-white px-6 py-3 rounded-lg font-medium hover:bg-indigo-700 transition text-sm">Cari Lowongan</button>
            </div>
        </div>
    </section>

    <!-- Daftar Lowongan Pekerjaan -->
    <main class="max-w-7xl mx-auto px-4 py-12">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-xl font-bold text-gray-900">Lowongan Pekerjaan Terbaru</h2>
            <span class="text-sm text-gray-500">Menampilkan lowongan aktif</span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php
            if (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    // Format gaji ke Rupiah
                    $gaji_min = number_format($row['salary_min'], 0, ',', '.');
                    $gaji_max = number_format($row['salary_max'], 0, ',', '.');
                    
                    // Warna badge tipe pekerjaan
                    $badge_color = "bg-blue-100 text-blue-700";
                    if ($row['type'] == 'Part-time') $badge_color = "bg-green-100 text-green-700";
                    if ($row['type'] == 'Internship') $badge_color = "bg-purple-100 text-purple-700";
                    if ($row['type'] == 'Contract') $badge_color = "bg-yellow-100 text-yellow-700";

                    echo '
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 hover:shadow-md transition flex flex-col justify-between">
                        <div>
                            <div class="flex justify-between items-start mb-4">
                                <div>
                                    <span class="text-xs font-semibold px-2.5 py-1 rounded-full ' . $badge_color . '">' . htmlspecialchars($row['type']) . '</span>
                                    <span class="text-xs text-gray-500 ml-2"><i class="fa-regular fa-folder"></i> ' . htmlspecialchars($row['category_name']) . '</span>
                                </div>
                                <span class="text-xs text-gray-400"><i class="fa-regular fa-clock"></i> Aktif</span>
                            </div>
                            
                            <h3 class="text-lg font-bold text-gray-900 mb-1 hover:text-indigo-600 cursor-pointer">' . htmlspecialchars($row['title']) . '</h3>
                            <p class="text-sm font-medium text-gray-600 mb-4"><i class="fa-regular fa-building text-gray-400 mr-1"></i> ' . htmlspecialchars($row['company_name']) . '</p>
                            
                            <div class="space-y-2 text-xs text-gray-500 mb-6">
                                <div class="flex items-center"><i class="fa-solid fa-location-dot w-5 text-gray-400"></i> ' . htmlspecialchars($row['location']) . '</div>
                                <div class="flex items-center"><i class="fa-solid fa-wallet w-5 text-gray-400"></i> Rp ' . $gaji_min . ' - Rp ' . $gaji_max . '</div>
                            </div>
                        </div>

                        <div class="pt-4 border-t border-gray-100 flex items-center justify-between">
                            <span class="text-xs text-gray-400">LearnHire Partner</span>
                            <a href="details.php" class="bg-indigo-50 text-indigo-600 hover:bg-indigo-600 hover:text-white px-4 py-2 rounded-lg text-xs font-semibold transition">Lihat Detail</a>
                        </div>
                    </div>';
                }
            } else {
                echo '<p class="col-span-3 text-center text-gray-500 py-10">Belum ada lowongan pekerjaan yang tersedia.</p>';
            }
            ?>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-gray-200 mt-16 py-8 text-center text-sm text-gray-500">
        <p>© 2026 LearnHire. Hak cipta dilindungi undang-undang.</p>
    </footer>

</body>
</html>