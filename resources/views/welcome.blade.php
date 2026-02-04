<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Sistem Bimbingan Online</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

    <div class="min-h-screen flex flex-col items-center justify-center px-4">

        <!-- Card -->
        <div class="bg-white shadow-lg rounded-lg p-8 max-w-lg w-full text-center">
            
            <h1 class="text-3xl font-bold text-gray-800 mb-4">Selamat Datang di Sistem Bimbingan Online</h1>
            <p class="text-gray-600 mb-6">Kelola bimbingan, mahasiswa, dan laporan dengan mudah dan cepat.</p>

            <div class="flex justify-center gap-4">
                @if (Route::has('login'))
                    <a href="{{ route('login') }}" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                        Login
                    </a>
                @endif

                @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">
                        Register
                    </a>
                @endif
            </div>

        </div>

        <!-- Footer -->
        <footer class="mt-8 text-gray-500 text-sm">
            &copy; {{ date('Y') }} Sistem Bimbingan Online. All rights reserved.
        </footer>

    </div>

</body>
</html>
