<?php
session_start();

require_once 'koneksi.php';

// Check login status
$isLoggedIn = isset($_SESSION['user_id']);
$userName = $_SESSION['user_name'] ?? '';
$userRole = $_SESSION['user_role'] ?? '';

// Get job ID from URL
$jobId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$jobId || $jobId <= 0) {
    die("ID lowongan tidak valid.");
}

// Retrieve job details
$query = "
    SELECT
        j.*,
        c.name AS company_name,
        c.description AS company_description,
        c.location AS company_location,
        c.industry AS company_industry,
        k.name AS category_name
    FROM jobs j
    JOIN companies c ON c.id = j.company_id
    LEFT JOIN job_categories k ON k.id = j.category_id
    WHERE j.id = ? AND j.status = 'active'
";

$stmt = $conn->prepare($query);
$stmt->bind_param("i", $jobId);
$stmt->execute();

$result = $stmt->get_result();
$job = $result->fetch_assoc();

if (!$job) {
    die("Lowongan tidak ditemukan atau sudah ditutup.");
}

// Format salary
$salaryMin = $job['salary_min'] !== null
    ? "Rp " . number_format($job['salary_min'], 0, ',', '.')
    : null;

$salaryMax = $job['salary_max'] !== null
    ? "Rp " . number_format($job['salary_max'], 0, ',', '.')
    : null;

$salary = $salaryMin && $salaryMax
    ? "$salaryMin - $salaryMax"
    : ($salaryMin ?? $salaryMax ?? "Tidak dicantumkan");

// Escape HTML output
function e($value) {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

// Badge colors
$badgeColor = "bg-blue-100 text-blue-700";

if ($job['type'] === 'Part-time') {
    $badgeColor = "bg-green-100 text-green-700";
} elseif ($job['type'] === 'Internship') {
    $badgeColor = "bg-purple-100 text-purple-700";
} elseif ($job['type'] === 'Contract') {
    $badgeColor = "bg-yellow-100 text-yellow-700";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($job['title']) ?> - LearnHire</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body class="bg-gray-50 text-gray-800 font-sans">

    <!-- Header -->
    <header class="bg-white shadow-sm sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 py-4 flex justify-between items-center">
            <a href="index.php" class="flex items-center space-x-2">
                <i class="fa-solid fa-briefcase text-indigo-600 text-2xl"></i>
                <span class="text-xl font-bold text-gray-900">
                    Learn<span class="text-indigo-600">Hire</span>
                </span>
            </a>

            <div class="flex items-center space-x-4">
                <a href="index.php" class="text-sm font-medium text-gray-600 hover:text-indigo-600">
                    <i class="fa-solid fa-arrow-left mr-1 text-xs"></i>
                    Kembali
                </a>

                <?php if ($isLoggedIn): ?>

                    <span class="text-sm font-medium text-gray-700">
                        Halo, <?= e($userName) ?>
                    </span>

                    <?php if ($userRole === 'admin'): ?>
                        <a href="manage-jobs.php"
                        class="text-sm font-medium text-indigo-600 hover:text-indigo-700">
                            Buat Lowongan
                        </a>
                    <?php endif; ?>

                    <a href="auth/logout.php"
                    class="border border-gray-300 text-gray-700 px-4 py-2 rounded-lg text-sm font-medium hover:bg-gray-100 transition">
                        Keluar
                    </a>

                <?php else: ?>

                    <a href="login.php"
                    class="bg-indigo-600 text-white px-4 py-2 rounded-lg text-sm font-medium">
                        Masuk
                    </a>

                <?php endif; ?>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 py-10">

        <!-- Job Summary -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 md:p-8 mb-6">

            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">

                <div>
                    <div class="flex flex-wrap items-center gap-2 mb-3">

                        <span class="text-xs font-semibold px-3 py-1 rounded-full <?= $badgeColor ?>">
                            <?= e($job['type']) ?>
                        </span>

                        <span class="text-xs text-gray-500 bg-gray-100 px-3 py-1 rounded-full">
                            <i class="fa-regular fa-folder mr-1"></i>
                            <?= e($job['category_name'] ?? 'Lainnya') ?>
                        </span>

                    </div>

                    <h1 class="text-2xl md:text-3xl font-bold text-gray-900">
                        <?= e($job['title']) ?>
                    </h1>

                    <p class="text-base font-medium text-gray-600 mt-1">
                        <i class="fa-regular fa-building text-gray-400 mr-1.5"></i>
                        <?= e($job['company_name']) ?>
                    </p>
                </div>

                <div class="bg-indigo-50 border border-indigo-100 rounded-xl p-4 md:text-right">

                    <p class="text-xs text-indigo-600 font-medium">
                        Estimasi Gaji
                    </p>

                    <p class="text-lg font-bold text-gray-900 mt-0.5">
                        <?= e($salary) ?>
                    </p>

                    <p class="text-xs text-gray-500 mt-1">
                        <i class="fa-solid fa-location-dot mr-1 text-gray-400"></i>
                        <?= e($job['location']) ?>
                    </p>

                </div>

            </div>
        </div>

        <!-- Job Description -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            <div class="lg:col-span-2 space-y-6">

                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 md:p-8">

                    <h2 class="text-lg font-bold text-gray-900 mb-3">
                        Deskripsi Pekerjaan
                    </h2>

                    <p class="text-sm text-gray-600 leading-relaxed whitespace-pre-line"><?= e($job['description'] ?: 'Belum tersedia.') ?></p>

                </div>

                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 md:p-8">

                    <h2 class="text-lg font-bold text-gray-900 mb-3">
                        Persyaratan & Kualifikasi
                    </h2>

                    <p class="text-sm text-gray-600 leading-relaxed whitespace-pre-line"><?= e($job['requirements'] ?: 'Belum tersedia.') ?></p>

                </div>

            </div>

            <!-- Company Information -->
            <div class="space-y-6">

                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">

                    <h2 class="text-lg font-bold text-gray-900 mb-3">
                        Tentang Perusahaan
                    </h2>

                    <p class="text-sm font-semibold text-gray-800">
                        <?= e($job['company_name']) ?>
                    </p>

                    <p class="text-xs text-gray-500 mb-4">
                        <?= e($job['company_location']) ?>
                        •
                        <?= e($job['company_industry']) ?>
                    </p>

                    <p class="text-sm text-gray-600 leading-relaxed mb-5">
                        <?= e($job['company_description'] ?: 'Informasi perusahaan belum tersedia.') ?>
                    </p>
                    <div class="space-y-2.5">
                        <a href="apply.php?id=<?= (int)$job['id'] ?>"
                        class="block w-full text-center bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2.5 rounded-lg text-sm transition">
                        <i class="fa-solid fa-paper-plane mr-1.5 text-xs"></i>
                        Lamar Sekarang
                        </a>

                        <a href="index.php"
                        class="block w-full text-center bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2.5 rounded-lg text-sm transition">
                            Lihat Lowongan Lainnya
                        </a>
                    </div>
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
