<?php
try {
    $msg = isset($_GET['m']) ? $_GET['m'] : null;
} catch (Exception $e) {
    // ignore
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accommodation Finder - Login</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        .glass {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
    </style>
</head>

<body
    class="bg-gradient-to-br from-blue-900 via-blue-700 to-blue-500 min-h-screen flex items-center justify-center p-4">

    <div class="glass p-8 md:p-10 rounded-2xl shadow-2xl max-w-md w-full relative overflow-hidden">
        <!-- Decorative blobs -->
        <div
            class="absolute top-0 left-0 -mt-10 -ml-10 w-32 h-32 bg-blue-400 rounded-full mix-blend-multiply filter blur-xl opacity-30 animate-blob">
        </div>
        <div
            class="absolute bottom-0 right-0 -mb-10 -mr-10 w-32 h-32 bg-purple-400 rounded-full mix-blend-multiply filter blur-xl opacity-30 animate-blob animation-delay-2000">
        </div>

        <div class="relative z-10">
            <h2 class="text-3xl md:text-4xl font-bold text-center text-white mb-2">Welcome Back</h2>
            <p class="text-blue-100 text-center mb-8 text-sm md:text-base">Sign in to access your dashboard</p>

            <form action="login.php" method="post" class="space-y-6">
                <div>
                    <label for="email" class="block text-sm font-medium text-blue-100 mb-1">Email Address</label>
                    <input type="text" name="email" id="email"
                        class="w-full px-4 py-3 rounded-lg bg-white/20 border border-white/10 text-white placeholder-blue-200 focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-transparent transition duration-200"
                        placeholder="Enter your email" required>
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-blue-100 mb-1">Password</label>
                    <input type="password" name="password" id="password"
                        class="w-full px-4 py-3 rounded-lg bg-white/20 border border-white/10 text-white placeholder-blue-200 focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-transparent transition duration-200"
                        placeholder="Enter your password" required>
                </div>

                <div class="pt-2">
                    <button type="submit"
                        class="w-full bg-white text-blue-600 font-bold py-3 px-4 rounded-lg shadow-lg hover:bg-blue-50 hover:shadow-xl transition duration-300 transform hover:-translate-y-0.5">
                        Sign In
                    </button>
                </div>
            </form>
        </div>
    </div>

    <?php if (!empty($msg)): ?>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                Swal.fire({
                    icon: 'error',
                    title: 'Login Failed',
                    text: '<?= addslashes(htmlspecialchars($msg)); ?>',
                    confirmButtonColor: '#2563eb',
                    background: '#1e3a8a',
                    color: '#ffffff'
                });
            });
        </script>
    <?php endif; ?>

</body>

</html>