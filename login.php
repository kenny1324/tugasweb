<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - LearnHire</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50 text-gray-800 font-sans min-h-screen flex items-center justify-center px-4">

    <div class="bg-white w-full max-w-md rounded-2xl shadow-md border border-gray-100 p-8">
        <!-- Logo & Judul -->
        <div class="text-center mb-8">
            <a href="index.php" class="inline-flex items-center justify-center space-x-2 mb-3">
                <i class="fa-solid fa-briefcase text-indigo-600 text-2xl"></i>
                <span class="text-2xl font-bold text-gray-900">Learn<span class="text-indigo-600">Hire</span></span>
            </a>
            <h1 class="text-xl font-bold text-gray-900">Masuk ke Akun Anda</h1>
            <p class="text-sm text-gray-500 mt-1">Masukkan email dan kata sandi untuk melanjutkan</p>
        </div>

        <!-- Form Login -->
        <form action="auth/login_process.php" method="POST" class="space-y-5">
            <div>
                <label for="email" class="block text-sm font-medium text-gray-700 mb-1.5">Email</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-gray-400">
                        <i class="fa-regular fa-envelope"></i>
                    </span>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        required
                        placeholder="nama@email.com"
                        class="w-full pl-10 pr-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                    >
                </div>
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-gray-700 mb-1.5">Kata Sandi</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-gray-400">
                        <i class="fa-solid fa-lock"></i>
                    </span>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        required
                        placeholder="Masukkan kata sandi"
                        class="w-full pl-10 pr-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                    >
                </div>
            </div>

            <button
                type="submit"
                class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2.5 rounded-lg text-sm transition shadow-sm"
            >
                Masuk
            </button>
        </form>

        <!-- Link Kembali -->
        <div class="mt-6 text-center">
            <a href="index.php" class="text-sm text-gray-500 hover:text-indigo-600 transition">
                <i class="fa-solid fa-arrow-left mr-1 text-xs"></i> Kembali ke Beranda
            </a>
        </div>
    </div>

</body>
</html>