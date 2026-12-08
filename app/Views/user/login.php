<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - UniEquip</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- SweetAlert2 CDN -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- FontAwesome untuk Ikon Mata (Password Toggle) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="relative min-h-screen flex items-center justify-center antialiased bg-gray-950 overflow-hidden">

    <!-- Latar Belakang Penuh Menggunakan Imej UiTM yang Diberikan (Dengan Kesan Blur & Overlay Gelap) -->
    <div class="absolute inset-0 z-0">
        <img src="https://tse2.mm.bing.net/th/id/OIP.FEoee_dDZFbGlzzGLzk3bgHaE7?r=0&pid=Api&h=220&P=0" alt="UiTM Gateway Background" class="w-full h-full object-cover filter blur-[5px] scale-105 opacity-40">
        <!-- Lapisan Gelap Supaya Borang Mudah Dibaca -->
        <div class="absolute inset-0 bg-gray-950/75"></div>
    </div>

    <!-- Kotak Borang Log Masuk di Tengah (Centered Glassmorphism Card) -->
    <div class="relative z-10 w-full max-w-md mx-4 p-8 bg-gray-900/85 backdrop-blur-md rounded-2xl shadow-2xl border border-gray-800">
        
        <!-- Header Tajuk & Logo -->
        <div class="text-center mb-6">
            <div class="inline-flex items-center justify-center w-12 h-12 rounded-xl bg-blue-600 text-white mb-3 shadow-lg shadow-blue-600/30">
                <i class="fa-solid fa-boxes-stacked text-xl"></i>
            </div>
            <h2 class="text-2xl font-bold tracking-tight text-white">UniEquip Login</h2>
            <p class="text-xs text-gray-400 mt-1">Enter your registered credentials to access your account.</p>
        </div>

        <!-- Login Form -->
        <form action="<?= site_url('/auth/loginAuth') ?>" method="post" class="space-y-4" onsubmit="handleLogin(this)">
            <?= csrf_field() ?>

            <!-- Emel -->
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-gray-300 mb-1.5">Email Address</label>
                <input type="email" name="email" value="<?= old('email') ?>" required autofocus
                    autocomplete="email" 
                    class="w-full px-4 py-3 bg-gray-800/90 border border-gray-700 rounded-xl text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition text-sm">
            </div>

            <!-- Kata Laluan dengan Toggle Lihat/Sembunyi -->
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-gray-300 mb-1.5">Password</label>
                <div class="relative">
                    <input type="password" name="password" id="password" required
                        autocomplete="current-password" placeholder="••••••••"
                        class="w-full px-4 py-3 bg-gray-800/90 border border-gray-700 rounded-xl text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition text-sm pr-12">
                    <button type="button" onclick="togglePassword()" class="absolute inset-y-0 right-0 pr-4 flex items-center text-gray-400 hover:text-gray-200 focus:outline-none">
                        <i id="eyeIcon" class="fa-solid fa-eye text-sm"></i>
                    </button>
                </div>
            </div>

            <!-- Remember Me -->
            <div class="flex items-center justify-between text-xs text-gray-400 pt-1">
                <label class="flex items-center space-x-2 cursor-pointer hover:text-gray-300">
                    <input type="checkbox" name="remember" class="w-4 h-4 rounded bg-gray-800 border-gray-700 text-blue-600 focus:ring-blue-500 focus:ring-offset-gray-900">
                    <span>Remember me</span>
                </label>
            </div>

            <!-- Butang Hantar -->
            <button type="submit" id="submitBtn"
                class="w-full mt-2 py-3 px-4 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-xl transition duration-200 shadow-lg text-sm flex items-center justify-center space-x-2">
                <span>Login</span>
            </button>
        </form>

        <!-- Pautan Pendaftaran -->
        <div class="text-center mt-6 pt-4 border-t border-gray-800">
            <p class="text-xs text-gray-400">
                Not registered yet? 
                <a href="<?= site_url('/auth/register') ?>" class="text-blue-400 hover:text-blue-300 font-medium transition">Create an Account</a>
            </p>
        </div>
    </div>

    <!-- Skrip Tambahan: Toggle Password, Loading State & SweetAlert2 -->
    <script>
        // Fungsi untuk pamerkan / sembunyikan kata laluan
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const eyeIcon = document.getElementById('eyeIcon');
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                eyeIcon.classList.remove('fa-eye');
                eyeIcon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                eyeIcon.classList.remove('fa-eye-slash');
                eyeIcon.classList.add('fa-eye');
            }
        }

        // Halang hantaran berkali-kali (Double Submission Prevention)
        function handleLogin(form) {
            const btn = document.getElementById('submitBtn');
            btn.disabled = true;
            btn.innerHTML = `<svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path></svg> Signing in...`;
        }

        // Skrip SweetAlert2 untuk tangkap flashdata Controller
        <?php if (session()->getFlashdata('success')): ?>
            Swal.fire({
                icon: 'success',
                title: 'Success!',
                text: '<?= session()->getFlashdata('success') ?>',
                timer: 3000,
                showConfirmButton: false,
                background: '#111827',
                color: '#f3f4f6'
            });
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
            Swal.fire({
                icon: 'error',
                title: 'Access Denied',
                text: '<?= session()->getFlashdata('error') ?>',
                confirmButtonColor: '#2563eb',
                background: '#111827',
                color: '#f3f4f6'
            });
        <?php endif; ?>
    </script>
</body>
</html>