<?php

// Check administrator access
require_once 'auth/check_admin.php';

// Connect to the database
require_once 'koneksi.php';

// Initialize variables
$successMessage = '';
$errorMessage = '';

$jobId = isset($_GET['id']) ? (int) $_GET['id'] : 0;

$job = [
    'title' => '',
    'company_id' => '',
    'category_id' => '',
    'type' => 'Full-time',
    'location' => '',
    'status' => 'active',
    'salary_min' => '',
    'salary_max' => '',
    'description' => '',
    'requirements' => ''
];

// Process submitted form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $jobId = (int) ($_POST['job_id'] ?? 0);

    $job = [
        'title' => trim($_POST['title'] ?? ''),
        'company_id' => (int) ($_POST['company_id'] ?? 0),
        'category_id' => !empty($_POST['category_id'])
            ? (int) $_POST['category_id'] : null,
        'type' => $_POST['type'] ?? '',
        'location' => trim($_POST['location'] ?? ''),
        'status' => $_POST['status'] ?? 'active',
        'salary_min' => ($_POST['salary_min'] ?? '') !== ''
            ? (float) $_POST['salary_min'] : null,
        'salary_max' => ($_POST['salary_max'] ?? '') !== ''
            ? (float) $_POST['salary_max'] : null,
        'description' => trim($_POST['description'] ?? ''),
        'requirements' => trim($_POST['requirements'] ?? '')
    ];

    // Validate form data
    if ($job['title'] === '' || $job['company_id'] <= 0) {
        $errorMessage = 'Judul posisi dan perusahaan wajib diisi.';
    } elseif (!in_array($job['type'], [
        'Full-time', 'Part-time', 'Contract', 'Internship'
    ], true)) {
        $errorMessage = 'Tipe pekerjaan tidak valid.';
    } elseif (!in_array($job['status'], ['active', 'closed'], true)) {
        $errorMessage = 'Status lowongan tidak valid.';
    } elseif (
        $job['salary_min'] !== null &&
        $job['salary_max'] !== null &&
        $job['salary_min'] > $job['salary_max']
    ) {
        $errorMessage = 'Gaji minimum tidak boleh lebih besar dari gaji maksimum.';
    } else {

        try {

            if ($jobId > 0) {

                // Update existing job
                $sql = "UPDATE jobs SET
                        company_id = ?,
                        category_id = ?,
                        title = ?,
                        description = ?,
                        requirements = ?,
                        salary_min = ?,
                        salary_max = ?,
                        location = ?,
                        type = ?,
                        status = ?
                        WHERE id = ?";

                $stmt = $conn->prepare($sql);

                $stmt->bind_param(
                    "iisssddsssi",
                    $job['company_id'],
                    $job['category_id'],
                    $job['title'],
                    $job['description'],
                    $job['requirements'],
                    $job['salary_min'],
                    $job['salary_max'],
                    $job['location'],
                    $job['type'],
                    $job['status'],
                    $jobId
                );

                $stmt->execute();
                $stmt->close();

                header('Location: index.php?success=updated');
                exit;

            } else {

                // Insert new job
                $sql = "INSERT INTO jobs
                        (company_id, category_id, title, description,
                         requirements, salary_min, salary_max,
                         location, type, status)
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

                $stmt = $conn->prepare($sql);

                $stmt->bind_param(
                    "iisssddsss",
                    $job['company_id'],
                    $job['category_id'],
                    $job['title'],
                    $job['description'],
                    $job['requirements'],
                    $job['salary_min'],
                    $job['salary_max'],
                    $job['location'],
                    $job['type'],
                    $job['status']
                );

                $stmt->execute();
                $stmt->close();

                header('Location: index.php?success=created');
                exit;
            }

        } catch (mysqli_sql_exception $e) {
            $errorMessage = 'Gagal menyimpan lowongan. Silakan periksa kembali data.';
        }
    }
}

// Load existing job when editing
if ($_SERVER['REQUEST_METHOD'] !== 'POST' && $jobId > 0) {

    $stmt = $conn->prepare("SELECT * FROM jobs WHERE id = ?");
    $stmt->bind_param("i", $jobId);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $job = $result->fetch_assoc();
    } else {
        header('Location: manage-jobs.php');
        exit;
    }

    $stmt->close();
}

/*
// Display notifications
if (isset($_GET['success'])) {
    if ($_GET['success'] === 'created') {
        $successMessage = 'Lowongan berhasil ditambahkan!';
    } elseif ($_GET['success'] === 'updated') {
        $successMessage = 'Lowongan berhasil diperbarui!';
    }
}
*/

$isEditing = $jobId > 0;

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola & Tambah Lowongan - LearnHire</title>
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
                    <i class="fa-solid fa-arrow-left mr-1 text-xs"></i> Ke Beranda
                </a>

                <span class="text-sm font-medium text-gray-700">
                    Halo, <?= htmlspecialchars($_SESSION['user_name'] ?? '') ?>!
                </span>

                <a href="auth/logout.php"
                class="border border-gray-300 text-gray-700 px-4 py-2 rounded-lg text-sm font-medium hover:bg-gray-100 transition">
                    Keluar
                </a>
            </div>
        </div>
    </header>

    <!-- Konten Utama -->
    <main class="max-w-4xl mx-auto px-4 py-10">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-900">
                <?= $isEditing ? 'Edit Lowongan Pekerjaan' : 'Tambah Lowongan Pekerjaan' ?>
            </h1>
            <p class="text-sm text-gray-500 mt-1">Isi detail posisi agar lowongan muncul pada daftar aktif LearnHire.</p>
        </div>

        <?php if ($successMessage !== ''): ?>
            <div class="bg-green-100 text-green-700 px-4 py-3 rounded-lg text-sm mb-4">
                <?= htmlspecialchars($successMessage) ?>
            </div>
        <?php endif; ?>

        <?php if ($errorMessage !== ''): ?>
            <div class="bg-red-100 text-red-700 px-4 py-3 rounded-lg text-sm mb-4">
                <?= htmlspecialchars($errorMessage) ?>
            </div>
        <?php endif; ?>

        <form action="" method="POST" class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 md:p-8 space-y-5">
            <?php if ($isEditing): ?>
                <input type="hidden" name="job_id" value="<?= $jobId ?>">
            <?php endif; ?>
            <div>
                <label for="title" class="block text-sm font-medium text-gray-700 mb-1.5">Judul Posisi</label>
                <input type="text" id="title" name="title" required
                    value="<?= htmlspecialchars($job['title']) ?>"
                    placeholder="Contoh: UI/UX Designer"
                    class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="company_id" class="block text-sm font-medium text-gray-700 mb-1.5">Perusahaan</label>
                    <select id="company_id" name="company_id"
                        class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        <option value="">Pilih Perusahaan (Dummy)</option>
                        <option value="1" <?= $job['company_id'] == 1 ? 'selected' : '' ?>>Tokopedia</option>
                        <option value="2" <?= $job['company_id'] == 2 ? 'selected' : '' ?>>Gojek</option>
                    </select>
                </div>

                <div>
                    <label for="category_id" class="block text-sm font-medium text-gray-700 mb-1.5">Kategori</label>
                    <select id="category_id" name="category_id"
                        class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        <option value="">Pilih Kategori (Dummy)</option>
                        <option value="1" <?= $job['category_id'] == 1 ? 'selected' : '' ?>>Technology</option>
                        <option value="2" <?= $job['category_id'] == 2 ? 'selected' : '' ?>>Design</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label for="type" class="block text-sm font-medium text-gray-700 mb-1.5">Tipe Pekerjaan</label>
                    <select id="type" name="type"
                        class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        <option value="Full-time" <?= $job['type'] === 'Full-time' ? 'selected' : '' ?>>Full-time</option>
                        <option value="Part-time" <?= $job['type'] === 'Part-time' ? 'selected' : '' ?>>Part-time</option>
                        <option value="Internship" <?= $job['type'] === 'Internship' ? 'selected' : '' ?>>Internship</option>
                        <option value="Contract" <?= $job['type'] === 'Contract' ? 'selected' : '' ?>>Contract</option>
                    </select>
                </div>

                <div>
                    <label for="location" class="block text-sm font-medium text-gray-700 mb-1.5">Lokasi</label>
                    <input type="text" id="location" name="location"
                        value="<?= htmlspecialchars($job['location'] ?? '') ?>"
                        placeholder="Contoh: Surabaya / Remote"
                        class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>

                <div>
                    <label for="status" class="block text-sm font-medium text-gray-700 mb-1.5">Status</label>
                    <select id="status" name="status"
                        class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        <option value="active" <?= $job['status'] === 'active' ? 'selected' : '' ?>>Active</option>
                        <option value="closed" <?= $job['status'] === 'closed' ? 'selected' : '' ?>>Closed</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="salary_min" class="block text-sm font-medium text-gray-700 mb-1.5">Gaji Minimum (Rp)</label>
                    <input type="number" id="salary_min" name="salary_min"
                        value="<?= htmlspecialchars($job['salary_min'] ?? '') ?>"
                        placeholder="5000000"
                        class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>

                <div>
                    <label for="salary_max" class="block text-sm font-medium text-gray-700 mb-1.5">Gaji Maksimum (Rp)</label>
                    <input type="number" id="salary_max" name="salary_max"
                        value="<?= htmlspecialchars($job['salary_max'] ?? '') ?>"
                        placeholder="10000000"
                        class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>
            </div>

            <div>
                <label for="description" class="block text-sm font-medium text-gray-700 mb-1.5">Deskripsi Pekerjaan</label>
                <textarea id="description" name="description" rows="4"
                    placeholder="Tuliskan tanggung jawab utama posisi ini..."
                    class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500"><?= htmlspecialchars($job['description'] ?? '') ?></textarea>
            </div>

            <div>
                <label for="requirements" class="block text-sm font-medium text-gray-700 mb-1.5">Persyaratan & Kualifikasi</label>
                <textarea id="requirements" name="requirements" rows="4"
                    placeholder="Tuliskan kualifikasi atau keahlian yang dibutuhkan..."
                    class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500"><?= htmlspecialchars($job['requirements'] ?? '') ?></textarea>
            </div>

            <div class="pt-3 flex items-center justify-end gap-3">
                <a href="index.php" class="px-5 py-2.5 rounded-lg text-sm font-medium text-gray-600 hover:bg-gray-100 transition">Batal</a>
                <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold px-6 py-2.5 rounded-lg text-sm transition shadow-sm">
                    <?= $isEditing ? 'Simpan Perubahan' : 'Simpan Lowongan' ?>
                </button>
            </div>
        </form>
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-gray-200 mt-16 py-8 text-center text-sm text-gray-500">
        <p>© 2026 LearnHire. Hak cipta dilindungi undang-undang.</p>
    </footer>

</body>
</html>