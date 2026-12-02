<?php
session_start();

require_once 'koneksi.php';

// Check login status
$isLoggedIn = isset($_SESSION['user_id']);
$userName = $_SESSION['user_name'] ?? '';
$userRole = $_SESSION['user_role'] ?? '';

// Get job ID
$jobId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$jobId || $jobId <= 0) {
    die("ID lowongan tidak valid.");
}

// Retrieve job information
$query = "
    SELECT
        j.id,
        j.title,
        j.type,
        j.location,
        c.name AS company_name
    FROM jobs j
    JOIN companies c ON c.id = j.company_id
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

// Escape output
function e($value) {
    return htmlspecialchars(
        (string)($value ?? ''),
        ENT_QUOTES,
        'UTF-8'
    );
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lamar Pekerjaan - LearnHire</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50 text-gray-800 font-sans">

    <!-- Header / Navbar -->
    <header class="bg-white shadow-sm sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 py-4 flex justify-between items-center">
            <a href="index.php" class="flex items-center space-x-2">
                <i class="fa-solid fa-briefcase text-indigo-600 text-2xl"></i>
                <span class="text-xl font-bold text-gray-900">Learn<span class="text-indigo-600">Hire</span></span>
            </a>
            <div class="flex items-center space-x-4">

                <a href="details.php?id=<?= (int)$job['id'] ?>"
                class="text-sm font-medium text-gray-600 hover:text-indigo-600 transition">
                    <i class="fa-solid fa-arrow-left mr-1 text-xs"></i>
                    Kembali ke Detail Lowongan
                </a>

                <?php if ($isLoggedIn): ?>

                    <span class="text-sm font-medium text-gray-700">
                        Halo, <?= e($userName) ?>!
                    </span>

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

    <!-- Konten Utama -->
    <main class="max-w-3xl mx-auto px-4 py-10">
        
        <!-- Ringkasan Posisi yang Dilamar (Slot Data untuk Backend) -->
        <div class="bg-indigo-50 border border-indigo-100 rounded-2xl p-5 mb-6 flex items-center justify-between">
            <div>
                <span class="text-xs font-semibold uppercase tracking-wider text-indigo-600">Melamar Posisi</span>
                <h1 class="text-xl font-bold text-gray-900 mt-0.5">
                    <?= e($job['title']) ?>
                </h1>

                <p class="text-sm text-gray-600 mt-0.5">
                    <i class="fa-regular fa-building text-gray-400 mr-1"></i>
                    <?= e($job['company_name']) ?> • <?= e($job['location']) ?>
                </p>
            </div>
            <span class="hidden sm:inline-block bg-white text-indigo-600 text-xs font-semibold px-3 py-1.5 rounded-full border border-indigo-100">
                <?= e($job['type']) ?>
            </span>
        </div>

        <!-- Kartu Form Lamaran -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 md:p-8">
            <div class="mb-6">
                <h2 class="text-lg font-bold text-gray-900">Formulir Lamaran Kerja</h2>
                <p class="text-sm text-gray-500 mt-1">Pastikan informasi yang Anda masukkan sudah benar sebelum mengirim lamaran.</p>
            </div>

            <form action="#" method="POST" class="space-y-5">
                <!-- Input Tersembunyi untuk ID Lowongan (Nanti diisi PHP oleh Backend) -->
                <input type="hidden" name="job_id" value="<?= (int)$job['id'] ?>">

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="applicant_name" class="block text-sm font-medium text-gray-700 mb-1.5">Nama Lengkap</label>
                        <input type="text" id="applicant_name" name="applicant_name" required placeholder="Masukkan nama lengkap"
                            class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-1.5">Alamat Email</label>
                        <input type="email" id="email" name="email" required placeholder="nama@email.com"
                            class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="phone" class="block text-sm font-medium text-gray-700 mb-1.5">Nomor Telepon / WhatsApp</label>
                        <input type="text" id="phone" name="phone" required placeholder="081234567890"
                            class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>

                    <div>
                        <label for="portfolio_url" class="block text-sm font-medium text-gray-700 mb-1.5">Tautan CV / Portofolio / LinkedIn</label>
                        <input type="url" id="portfolio_url" name="portfolio_url" required placeholder="https://drive.google.com/..."
                            class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>
                </div>

                <div>
                    <label for="cover_letter" class="block text-sm font-medium text-gray-700 mb-1.5">Pesan Singkat / Cover Letter</label>
                    <textarea id="cover_letter" name="cover_letter" rows="5" placeholder="Ceritakan secara singkat pengalaman atau alasan Anda tertarik dengan posisi ini..."
                        class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500"></textarea>
                </div>

                <div class="pt-3 border-t border-gray-100 flex items-center justify-end gap-3">
                    <a href="details.php?id=<?= (int)$job['id'] ?>"
                    class="px-5 py-2.5 rounded-lg text-sm font-medium text-gray-600 hover:bg-gray-100 transition">
                        Batal
                    </a>
                    <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold px-6 py-2.5 rounded-lg text-sm transition shadow-sm">
                        <i class="fa-solid fa-paper-plane mr-1.5 text-xs"></i> Kirim Lamaran
                    </button>
                </div>
            </form>
        </div>

    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-gray-200 mt-16 py-8 text-center text-sm text-gray-500">
        <p>© 2026 LearnHire. Hak cipta dilindungi undang-undang.</p>
    </footer>

</body>
</html>