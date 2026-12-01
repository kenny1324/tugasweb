<?php
session_start();

// Menghubungkan ke database
include 'koneksi.php';

$isLoggedIn = isset($_SESSION['user_id']);
$userName = $_SESSION['user_name'] ?? '';
$userRole = $_SESSION['user_role'] ?? '';


// Mengambil parameter pencarian dari URL
$keyword = trim($_GET['keyword'] ?? '');
$location = trim($_GET['location'] ?? '');

// Menyiapkan pola pencarian
$keywordSearch = '%' . $keyword . '%';
$locationSearch = '%' . $location . '%';

// Mengambil lowongan aktif sesuai pencarian
$query = "SELECT j.id, j.title, j.type, j.location, j.salary_min, j.salary_max,
                 c.name AS company_name, c.logo, k.name AS category_name
          FROM jobs j
          JOIN companies c ON c.id = j.company_id
          LEFT JOIN job_categories k ON k.id = j.category_id
          WHERE j.status = 'active'
          AND (
              j.title LIKE ?
              OR c.name LIKE ?
              OR k.name LIKE ?
          )
          AND j.location LIKE ?
          ORDER BY j.created_at DESC";

$stmt = $conn->prepare($query);
$stmt->bind_param(
    "ssss",
    $keywordSearch,
    $keywordSearch,
    $keywordSearch,
    $locationSearch
);
$stmt->execute();

$result = $stmt->get_result();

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
            <div class="flex items-center gap-3">
                <?php if ($isLoggedIn): ?>

                    <span class="text-sm font-medium text-gray-700">
                        Halo, <?= htmlspecialchars($userName) ?>!
                    </span>

                    <?php if ($userRole === 'admin'): ?>
                        <a href="manage-jobs.php"
                        class="bg-indigo-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-indigo-700 transition">
                            Buat Lowongan
                        </a>
                    <?php endif; ?>

                    <a href="auth/logout.php"
                    class="border border-gray-300 text-gray-700 px-4 py-2 rounded-lg text-sm font-medium hover:bg-gray-100 transition">
                        Keluar
                    </a>

                <?php else: ?>

                    <a href="login.php"
                    class="bg-indigo-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-indigo-700 transition">
                        Masuk
                    </a>

                <?php endif; ?>
            </div>
        </div>
    </header>

    <!-- Hero Section / Bagian Pencarian -->
    <section class="bg-indigo-700 text-white py-16 px-4 text-center">
        <div class="max-w-3xl mx-auto">
            <h1 class="text-3xl md:text-4xl font-bold mb-4">
                Temukan Karier Impian Anda Bersama LearnHire
            </h1>

            <p class="text-indigo-100 mb-8">
                Ribuan lowongan pekerjaan dari perusahaan teknologi ternama menanti Anda.
            </p>

            <!-- Kotak Pencarian -->
            <form action="index.php" method="GET"
                class="bg-white p-2 rounded-xl shadow-lg flex flex-col md:flex-row gap-2">

                <div class="flex items-center px-3 py-2 flex-1 border-b md:border-b-0 md:border-r border-gray-200">
                    <i class="fa-solid fa-magnifying-glass text-gray-400 mr-2"></i>
                    <input
                        type="text"
                        name="keyword"
                        value="<?= htmlspecialchars($keyword) ?>"
                        placeholder="Posisi atau keahlian (contoh: Frontend)"
                        class="w-full focus:outline-none text-gray-700 text-sm">
                </div>

                <div class="flex items-center px-3 py-2 flex-1">
                    <i class="fa-solid fa-location-dot text-gray-400 mr-2"></i>
                    <input
                        type="text"
                        name="location"
                        value="<?= htmlspecialchars($location) ?>"
                        placeholder="Lokasi (contoh: Jakarta)"
                        class="w-full focus:outline-none text-gray-700 text-sm">
                </div>

                <button
                    type="submit"
                    class="bg-indigo-600 text-white px-6 py-3 rounded-lg font-medium hover:bg-indigo-700 transition text-sm">
                    Cari Lowongan
                </button>

            </form>
        </div>
    </section>

    <!-- Daftar Lowongan Pekerjaan -->
    <main class="max-w-7xl mx-auto px-4 py-12">
        <?php if (isset($_GET['success'])): ?>

            <?php if ($_GET['success'] === 'created'): ?>
                <div class="bg-green-100 text-green-700 px-5 py-3 rounded-lg mb-6 text-sm">
                    <i class="fa-solid fa-circle-check mr-2"></i>
                    Lowongan berhasil ditambahkan!
                </div>

            <?php elseif ($_GET['success'] === 'updated'): ?>
                <div class="bg-green-100 text-green-700 px-5 py-3 rounded-lg mb-6 text-sm">
                    <i class="fa-solid fa-circle-check mr-2"></i>
                    Lowongan berhasil diperbarui!
                </div>
            <?php endif; ?>

        <?php endif; ?>

        <?php if (isset($_GET['deleted'])): ?>
            <div class="bg-green-100 text-green-700 px-5 py-3 rounded-lg mb-6 text-sm">
                <i class="fa-solid fa-circle-check mr-2"></i>
                Lowongan berhasil dihapus!
            </div>
        <?php endif; ?>

        <?php if (isset($_GET['delete_error'])): ?>
            <div class="bg-red-100 text-red-700 px-5 py-3 rounded-lg mb-6 text-sm">
                <i class="fa-solid fa-circle-exclamation mr-2"></i>
                Gagal menghapus lowongan.
            </div>
        <?php endif; ?>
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

                            <div class="flex items-center gap-2">
                                <a href="details.php?id=' . (int)$row['id'] . '"
                                    class="bg-indigo-50 text-indigo-600 hover:bg-indigo-600 hover:text-white px-4 py-2 rounded-lg text-xs font-semibold transition">
                                    Lihat Detail
                                </a>
                                ' . ($userRole === 'admin' ? '
                                <a href="manage-jobs.php?id=' . (int)$row['id'] . '"
                                    class="bg-yellow-100 text-yellow-700 hover:bg-yellow-200 px-3 py-2 rounded-lg text-xs font-semibold transition">
                                    <i class="fa-solid fa-pen"></i> Edit
                                </a>

                                <form action="auth/delete_job.php" method="POST"
                                    onsubmit="return confirm(\'Yakin ingin menghapus lowongan ini?\')">

                                    <input type="hidden" name="job_id" value="' . (int)$row['id'] . '">

                                    <button type="submit"
                                        class="bg-red-100 text-red-700 hover:bg-red-200 px-3 py-2 rounded-lg text-xs font-semibold transition">
                                        <i class="fa-solid fa-trash"></i> Hapus
                                    </button>

                                </form>
                                ' : '') . '
                            </div>
                        </div>

                    </div>';
                }
            } else {
                echo '<p class="col-span-3 text-center text-gray-500 py-10">';

                if ($keyword !== '' || $location !== '') {
                    echo 'Tidak ada lowongan yang cocok dengan pencarian Anda.';
                } else {
                    echo 'Belum ada lowongan pekerjaan yang tersedia.';
                }

                echo '</p>';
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