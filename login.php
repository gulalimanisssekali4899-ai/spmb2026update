<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin PPDB</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-slate-100 flex items-center justify-center min-h-screen">

    <div class="bg-white p-8 rounded-2xl shadow-xl w-full max-w-md">
        <div class="text-center mb-8">
            <div class="bg-blue-600 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-user-shield text-white text-2xl"></i>
            </div>
            <h2 class="text-2xl font-bold text-gray-800">Login Admin PPDB</h2>
            <p class="text-gray-500 text-sm">Silakan masukkan akun Anda</p>
        </div>

        <form action="proses-login.php" method="POST" class="space-y-4">
            <div class="relative">
                <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400">
                    <i class="fas fa-user"></i>
                </span>
                <input type="text" name="username" placeholder="Username" required
                    class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all">
            </div>

            <div class="relative">
                <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400">
                    <i class="fas fa-lock"></i>
                </span>
                <input type="password" name="password" placeholder="Password" required
                    class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all">
            </div>

            <div class="pt-2 space-y-3">
                <button type="submit" name="login" 
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 rounded-lg shadow-lg hover:shadow-blue-500/30 transition-all duration-300 transform hover:-translate-y-1">
                    Masuk Ke Panel
                </button>

                <a href="index.php" 
                    class="w-full flex items-center justify-center border-2 border-gray-200 text-gray-500 font-semibold py-3 rounded-lg hover:bg-gray-50 hover:border-gray-300 transition-all duration-300">
                    <i class="fas fa-arrow-left mr-2 text-sm"></i> Kembali ke Beranda
                </a>
            </div>
        </form>

        <div class="mt-8 text-center text-gray-400 text-xs italic">
            &copy; 2026 PPDB Digital System
        </div>
    </div>

</body>
</html>