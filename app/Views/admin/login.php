<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - UniEquip</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- SweetAlert2 CDN -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- FontAwesome untuk Ikon -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-950 min-h-screen flex items-center justify-center p-4 antialiased">

    <!-- Container Utama Split-Screen (Kad Putih di Kiri, Ilustrasi/Banner di Kanan) -->
    <div class="w-full max-w-5xl bg-white rounded-3xl shadow-2xl overflow-hidden grid grid-cols-1 lg:grid-cols-12 min-h-[580px]">

        <!-- BAHAGIAN KIRI: Borang Login Admin (Lebar: 5 Kolum) -->
        <div class="lg:col-span-5 p-8 sm:p-12 flex flex-col justify-between bg-white">
            
            <!-- Header Atas (Logo & Tajuk) -->
            <div>
                <div class="flex items-center space-x-2 text-gray-800 font-bold text-sm tracking-wide uppercase mb-8">
                    <div class="w-8 h-8 rounded-lg bg-red-600 flex items-center justify-center text-white shadow-md shadow-red-600/30">
                        <i class="fa-solid fa-shield-halved text-sm"></i>
                    </div>
                    <span>UniEquip Portal</span>
                </div>

                <div class="text-center mb-8">
                    <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-red-50 text-red-600 mb-3 shadow-inner">
                        <i class="fa-solid fa-user-lock text-2xl"></i>
                    </div>
                    <h2 class="text-2xl font-bold tracking-tight text-gray-900">ADMINISTRATOR</h2>
                    <p class="text-xs text-gray-500 mt-1">Secure access for system administrators</p>
                </div>

                <!-- Borang Log Masuk -->
                <form action="<?= site_url('/admin/loginAuth') ?>" method="post" class="space-y-4" onsubmit="handleAdminLogin(this)">
                    <?= csrf_field() ?>

                    <!-- Emel Admin -->
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-gray-600 mb-1.5">Admin Email</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-gray-400 pointer-events-none">
                                <i class="fa-solid fa-envelope text-xs"></i>
                            </span>
                            <input type="email" name="email" value="<?= old('email') ?>" required autofocus
                                autocomplete="email" placeholder="admin@uitm.edu.my"
                                class="w-full pl-10 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-red-500 focus:bg-white transition text-sm">
                        </div>
                    </div>

                    <!-- Kata Laluan -->
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-gray-600 mb-1.5">Password</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-gray-400 pointer-events-none">
                                <i class="fa-solid fa-lock text-xs"></i>
                            </span>
                            <input type="password" name="password" id="adminPassword" required
                                autocomplete="current-password" placeholder="••••••••"
                                class="w-full pl-10 pr-12 py-3 bg-gray-50 border border-gray-200 rounded-xl text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-red-500 focus:bg-white transition text-sm">
                            <button type="button" onclick="toggleAdminPassword()" class="absolute inset-y-0 right-0 pr-4 flex items-center text-gray-400 hover:text-gray-600 focus:outline-none">
                                <i id="adminEyeIcon" class="fa-solid fa-eye text-sm"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Butang Hantar -->
                    <button type="submit" id="submitBtn"
                        class="w-full mt-3 py-3 px-4 bg-red-600 hover:bg-red-700 text-white font-semibold rounded-xl transition duration-200 shadow-lg shadow-red-600/30 text-sm flex items-center justify-center space-x-2">
                        <span>Login as Admin</span>
                    </button>
                </form>
            </div>

            <!-- Footer Bawah -->
            <div class="text-center pt-6 text-xs text-gray-400 border-t border-gray-100 mt-6">
                &copy; 2026 UniEquip Management System.
            </div>
        </div>

        <!-- BAHAGIAN KANAN: Panel Ilustrasi Korporat Biru (Lebar: 7 Kolum) -->
        <div class="lg:col-span-7 relative hidden lg:flex flex-col justify-center items-center p-12 bg-gradient-to-br from-blue-600 via-indigo-700 to-blue-900 text-white overflow-hidden">
            <!-- Kesan Hiasan Latar Belakang Geometri -->
            <div class="absolute -top-24 -right-24 w-96 h-96 rounded-full bg-blue-500/20 blur-3xl pointer-events-none"></div>
            <div class="absolute -bottom-24 -left-24 w-96 h-96 rounded-full bg-indigo-500/20 blur-3xl pointer-events-none"></div>

            <!-- Kandungan Ilustrasi / Visual -->
            <div class="relative z-10 text-center max-w-md space-y-6">
                <div class="w-24 h-24 mx-auto rounded-2xl bg-white/10 backdrop-blur-md border border-white/20 flex items-center justify-center shadow-2xl">
                    <i class="fa-solid fa-server text-4xl text-blue-200"></i>
                </div>
                <div>
                    <h3 class="text-2xl font-bold tracking-tight">Admin Control Center</h3>
                    <p class="text-blue-200 text-sm mt-2 leading-relaxed">
                        Manage laboratory equipment inventory, approve student booking requests, and monitor system activities securely.
                    </p>
                </div>
                <!-- Indikator Kecil Gaya Kad Rujukan -->
                <div class="inline-flex items-center space-x-2 px-4 py-2 rounded-full bg-white/10 backdrop-blur-sm border border-white/10 text-xs text-blue-100">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                    <span>System Status: Fully Operational</span>
                </div>
            </div>
        </div>

    </div>

    <!-- Skrip Tambahan: Toggle Password, Loading State & SweetAlert2 -->
    <script>
        // Fungsi untuk pamerkan / sembunyikan kata laluan admin
        function toggleAdminPassword() {
            const passwordInput = document.getElementById('adminPassword');
            const eyeIcon = document.getElementById('adminEyeIcon');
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
        function handleAdminLogin(form) {
            const btn = document.getElementById('submitBtn');
            btn.disabled = true;
            btn.innerHTML = `<svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path></svg> Authenticating...`;
        }

        // SweetAlert2 Flash Message Handler
        <?php if (session()->getFlashdata('error')): ?>
            Swal.fire({
                icon: 'error',
                title: 'Access Denied',
                text: '<?= session()->getFlashdata('error') ?>',
                confirmButtonColor: '#dc2626',
                background: '#ffffff',
                color: '#1f2937'
            });
        <?php elseif (session()->get('error')): ?>
            Swal.fire({
                icon: 'error',
                title: 'Access Denied',
                text: '<?= session()->get('error') ?>',
                confirmButtonColor: '#dc2626',
                background: '#ffffff',
                color: '#1f2937'
            });
        <?php endif; ?>
    </script>

</body>
</html>