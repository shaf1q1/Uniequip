<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $this->renderSection('title') ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-gray-900 text-gray-100 min-h-screen antialiased">

    <?= view('layouts/sidebar') ?>

    <div class="ml-16 transition-all duration-300 min-h-screen flex flex-col justify-between">
        
        <header class="bg-gray-800/80 border-b border-gray-700 sticky top-0 z-40 px-6 py-3 backdrop-blur-md shadow-sm">
            <div class="flex justify-between items-center max-w-7xl mx-auto">
                <div class="flex items-center space-x-2">
                    <span class="text-xs text-gray-400">Welcome back,</span>
                    <strong class="text-white text-sm"><?= esc(session()->get('name') ?? 'Administrator') ?></strong>
                </div>
                <div class="flex items-center space-x-2 text-xs bg-gray-700/60 px-3 py-1.5 rounded-full border border-gray-600">
                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-400 animate-pulse"></span>
                    <span class="text-gray-300 uppercase tracking-wider text-[10px] font-bold"><?= esc(session()->get('role') ?? 'Admin') ?></span>
                </div>
            </div>
        </header>

        <main class="flex-1">
            <?= $this->renderSection('content') ?>
        </main>

        <footer class="border-t border-gray-800 py-4 text-center text-xs text-gray-500">
            &copy; 2026 UniEquip Inventory & Resource Management System
        </footer>

    </div>

    <!-- Global SweetAlert2 Flash Message Handler (Dark Theme + Warning Support) -->
    <script>
        <?php if (session()->getFlashdata('success')): ?>
            Swal.fire({
                icon: 'success',
                title: 'Success!',
                text: <?= json_encode(session()->getFlashdata('success')) ?>,
                timer: 3000,
                showConfirmButton: false,
                background: '#1f2937',
                color: '#f3f4f6'
            });
        <?php endif; ?>

        <?php if (session()->getFlashdata('warning')): ?>
            Swal.fire({
                icon: 'warning',
                title: 'Notice',
                text: <?= json_encode(session()->getFlashdata('warning')) ?>,
                confirmButtonColor: '#d97706',
                background: '#1f2937',
                color: '#f3f4f6'
            });
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: <?= json_encode(session()->getFlashdata('error')) ?>,
                confirmButtonColor: '#e11d48',
                background: '#1f2937',
                color: '#f3f4f6'
            });
        <?php endif; ?>

        <?php if (session()->getFlashdata('errors')): ?>
            <?php 
                $errors = session()->getFlashdata('errors');
                $errorString = is_array($errors) ? implode('<br>• ', array_map('esc', $errors)) : esc($errors);
            ?>
            Swal.fire({
                icon: 'error',
                title: 'Validation Error!',
                html: '• <?= $errorString ?>',
                confirmButtonText: 'OK',
                confirmButtonColor: '#2563eb',
                background: '#1f2937',
                color: '#f3f4f6'
            });
        <?php endif; ?>
    </script>
</body>
</html>