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
<body class="bg-gray-900 text-gray-100 min-h-screen antialiased flex flex-col justify-between">

    <!-- Pop-out Sidebar for Users / Students -->
    <aside id="studentSidebar" 
           onmouseenter="openStudentSidebar()" 
           onmouseleave="closeStudentSidebar()"
           class="fixed inset-y-0 left-0 z-50 w-16 hover:w-64 bg-gray-800 border-r border-gray-700 shadow-2xl transition-all duration-300 ease-in-out flex flex-col justify-between py-4">
        
        <div class="space-y-4 overflow-hidden">
            <div class="flex items-center space-x-3 px-4 pb-4 border-b border-gray-700 whitespace-nowrap">
                <div class="bg-white p-1 rounded-lg shadow min-w-[32px] flex justify-center">
                    <img src="<?= base_url('images/UiTM-Logo.jpg') ?>" alt="UiTM Logo" class="w-8 h-8 object-contain">
                </div>
                <div class="sidebar-text opacity-0 transition-opacity duration-200">
                    <h1 class="text-base font-bold text-white tracking-wide">UniEquip</h1>
                    <p class="text-[10px] text-gray-400">UiTM System</p>
                </div>
            </div>

            <div class="space-y-1 px-2 flex flex-col">
                <a href="<?= site_url('/dashboard') ?>" class="flex items-center space-x-3 p-2.5 rounded-lg text-gray-300 hover:bg-gray-700 hover:text-white transition group" title="Dashboard">
                    <div class="min-w-[32px] flex justify-center text-gray-400 group-hover:text-blue-400">
                        <i class="fa-solid fa-house text-lg"></i>
                    </div>
                    <span class="sidebar-text text-sm font-medium whitespace-nowrap opacity-0 transition-opacity duration-200">Dashboard</span>
                </a>

                <a href="<?= site_url('/equipment') ?>" class="flex items-center space-x-3 p-2.5 rounded-lg text-gray-300 hover:bg-gray-700 hover:text-white transition group" title="Browse Equipment">
                    <div class="min-w-[32px] flex justify-center text-gray-400 group-hover:text-blue-400">
                        <i class="fa-solid fa-cubes text-lg"></i>
                    </div>
                    <span class="sidebar-text text-sm font-medium whitespace-nowrap opacity-0 transition-opacity duration-200">Catalog</span>
                </a>

                <a href="<?= site_url('/booking/history') ?>" class="flex items-center space-x-3 p-2.5 rounded-lg text-gray-300 hover:bg-gray-700 hover:text-white transition group" title="My Bookings">
                    <div class="min-w-[32px] flex justify-center text-gray-400 group-hover:text-blue-400">
                        <i class="fa-solid fa-clock-rotate-left text-lg"></i>
                    </div>
                    <span class="sidebar-text text-sm font-medium whitespace-nowrap opacity-0 transition-opacity duration-200">My Bookings</span>
                </a>
            </div>
        </div>

        <div class="px-2 space-y-1 border-t border-gray-700 pt-4">
            <div class="relative overflow-hidden">
                <a href="<?= site_url('/profile') ?>" class="w-full flex items-center space-x-3 p-2.5 rounded-lg bg-gray-900/40 hover:bg-gray-700/50 border border-gray-700/50 transition group text-left" title="User Profile">
                    <div class="min-w-[32px] flex justify-center text-blue-400 group-hover:text-blue-300">
                        <i class="fa-solid fa-circle-user text-lg"></i>
                    </div>
                    <div class="sidebar-text opacity-0 transition-opacity duration-200 overflow-hidden whitespace-nowrap flex-1">
                        <p class="text-xs font-bold text-white truncate"><?= esc(session()->get('name') ?? 'Student') ?></p>
                        <p class="text-[10px] text-gray-400 truncate"><?= esc(session()->get('email') ?? 'student@uitm.edu.my') ?></p>
                    </div>
                </a>
            </div>

           
            <!-- Notification Bell -->
            <div class="relative">
                <button id="bellBtn" type="button" onclick="toggleNotifDropdown(event)" 
                        class="w-full flex items-center space-x-3 p-2.5 rounded-lg text-gray-300 hover:bg-gray-700 hover:text-white transition group relative overflow-hidden" 
                        title="Notifications">
                    <div class="min-w-[32px] flex justify-center text-gray-400 group-hover:text-amber-400 relative">
                        <i class="fa-solid fa-bell text-lg"></i>
                        <span id="notifBadge" class="absolute -top-1 -right-1 bg-rose-600 text-white text-[9px] font-bold w-4 h-4 rounded-full flex items-center justify-center hidden">0</span>
                    </div>
                    <span class="sidebar-text text-sm font-medium whitespace-nowrap opacity-0 transition-opacity duration-200">Notifications</span>
                </button>
            </div>

               <!-- Notification Pop-up Panel (Diletakkan di luar sidebar supaya sentiasa jelas) -->
            <div id="notifDropdown" class="fixed left-20 bottom-16 w-80 sm:w-96 bg-gray-800 border border-gray-600 rounded-2xl shadow-2xl hidden z-[60] overflow-hidden">
                <div class="px-4 py-3 bg-gray-900/90 border-b border-gray-700 flex justify-between items-center">
                    <div class="flex items-center space-x-2">
                        <i class="fa-solid fa-bell text-amber-400 text-xs"></i>
                        <span class="text-xs font-bold text-white uppercase tracking-wider">Notifications</span>
                    </div>
                    <button type="button" onclick="closeNotifDropdown()" class="text-gray-400 hover:text-white text-xs">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>
                <div id="notifList" class="max-h-72 overflow-y-auto divide-y divide-gray-700/80 text-xs">
                    <div class="p-6 text-center text-gray-400">
                        <i class="fa-solid fa-spinner fa-spin mb-1"></i>
                        <p>Loading notifications...</p>
                    </div>
                </div>
            </div>

            <!-- Log Out Button -->
            <a href="#" onclick="confirmLogout(event)" class="flex items-center space-x-3 p-2.5 rounded-lg text-rose-400 hover:bg-rose-600/20 hover:text-rose-300 transition group overflow-hidden" title="Log Out">
                <div class="min-w-[32px] flex justify-center">
                    <i class="fa-solid fa-arrow-right-from-bracket text-lg"></i>
                </div>
                <span class="sidebar-text text-sm font-medium whitespace-nowrap opacity-0 transition-opacity duration-200">Log Out</span>
            </a>
        </div>
    </aside>

    <div class="ml-16 transition-all duration-300 flex-1 flex flex-col justify-between">
        
        <nav class="bg-gray-800/80 backdrop-blur-md border-b border-gray-700 sticky top-0 z-40 px-6 py-3 shadow-sm">
            <div class="max-w-7xl mx-auto flex justify-between items-center">
                <div class="flex items-center space-x-2">
                    <span class="text-xs text-gray-400">Welcome,</span>
                    <strong class="text-white text-sm"><?= esc(session()->get('name') ?? 'Student') ?></strong>
                </div>

                <div class="flex items-center space-x-2 text-xs bg-gray-700/60 px-3 py-1.5 rounded-full border border-gray-600">
                    <span class="w-2.5 h-2.5 rounded-full bg-blue-400 animate-pulse"></span>
                    <span class="text-gray-300 uppercase tracking-wider text-[10px] font-bold">Student Portal</span>
                </div>
            </div>
        </nav>

        <main class="flex-1">
            <?= $this->renderSection('content') ?>
        </main>

        <footer class="border-t border-gray-800 py-4 text-center text-xs text-gray-500">
            &copy; 2026 UniEquip Inventory & Resource Management System
        </footer>

    </div>

   <script>
        const studentSidebar = document.getElementById('studentSidebar');
        const sidebarTexts = document.querySelectorAll('.sidebar-text');

        function openStudentSidebar() {
            studentSidebar.classList.remove('w-16');
            studentSidebar.classList.add('w-64');
            sidebarTexts.forEach(el => {
                el.classList.remove('opacity-0');
                el.classList.add('opacity-100');
            });
        }

        function closeStudentSidebar() {
            studentSidebar.classList.remove('w-64');
            studentSidebar.classList.add('w-16');
            sidebarTexts.forEach(el => {
                el.classList.remove('opacity-100');
                el.classList.add('opacity-0');
            });
        }

        function toggleNotifDropdown(event) {
            if (event) event.stopPropagation();
            const dropdown = document.getElementById('notifDropdown');
            const isHidden = dropdown.classList.contains('hidden');

            if (isHidden) {
                dropdown.classList.remove('hidden');
                fetchNotifications();
            } else {
                dropdown.classList.add('hidden');
            }
        }

        function closeNotifDropdown() {
            document.getElementById('notifDropdown').classList.add('hidden');
        }

        window.addEventListener('click', function(e) {
            const bell = document.getElementById('bellBtn');
            const dropdown = document.getElementById('notifDropdown');
            if (bell && dropdown && !bell.contains(e.target) && !dropdown.contains(e.target)) {
                dropdown.classList.add('hidden');
            }
        });

        function confirmLogout(event) {
            event.preventDefault();
            Swal.fire({
                title: 'Log Out?',
                text: "Are you sure you want to log out from UniEquip?",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#e11d48',
                cancelButtonColor: '#374151',
                confirmButtonText: 'Yes, Log Out',
                cancelButtonText: 'Cancel',
                background: '#1f2937',
                color: '#fff'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = '<?= site_url('/logout') ?>';
                }
            });
        }

        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        function fetchNotifications() {
            fetch('<?= site_url("/notifications/fetch") ?>')
                .then(response => response.json())
                .then(data => {
                    if (data.status === 'success') {
                        const badge = document.getElementById('notifBadge');
                        const list = document.getElementById('notifList');

                        if (data.count > 0) {
                            badge.textContent = data.count;
                            badge.classList.remove('hidden');
                        } else {
                            badge.classList.add('hidden');
                        }

                        if (data.items && data.items.length > 0) {
                            let html = '';
                            data.items.forEach(item => {
                                const isUnread = parseInt(item.is_read) === 0;
                                const bgClass = isUnread ? 'bg-blue-950/30 border-l-2 border-blue-500' : 'opacity-70';
                                const dotHtml = isUnread ? '<span class="w-2 h-2 rounded-full bg-blue-400 inline-block mr-1.5"></span>' : '';

                                html += `
                                    <div class="p-3.5 hover:bg-gray-700/60 transition cursor-pointer ${bgClass}" onclick="markAsRead(${parseInt(item.id)})">
                                        <div class="flex justify-between items-start">
                                            <p class="font-bold text-white">${dotHtml}${escapeHtml(item.title)}</p>
                                            ${isUnread ? '<span class="text-[9px] text-blue-400 font-semibold">New</span>' : ''}
                                        </div>
                                        <p class="text-gray-300 mt-1 leading-relaxed">${escapeHtml(item.message)}</p>
                                        <span class="text-[10px] text-gray-500 mt-1.5 block">${escapeHtml(item.created_at || '')}</span>
                                    </div>
                                `;
                            });
                            list.innerHTML = html;
                        } else {
                            list.innerHTML = `
                                <div class="p-6 text-center text-gray-400">
                                    <i class="fa-regular fa-bell-slash text-2xl text-gray-600 mb-2"></i>
                                    <p>No notifications yet.</p>
                                </div>
                            `;
                        }
                    }
                })
                .catch(err => console.error('Error fetching notifications:', err));
        }

        function markAsRead(id) {
            const formData = new FormData();
            formData.append('<?= csrf_token() ?>', '<?= csrf_hash() ?>');

            fetch('<?= site_url("/notifications/read/") ?>' + id, {
                method: 'POST',
                body: formData,
                headers: { 
                    'X-Requested-With': 'XMLHttpRequest'
                }
            }).then(() => { 
                fetchNotifications(); 
            });
        }

        setInterval(fetchNotifications, 5000);
        fetchNotifications();
    </script>
    
    <!-- Global SweetAlert2 Flash Message Handler -->
    <script>
        <?php if (session()->getFlashdata('success')): ?>
            Swal.fire({
                icon: 'success',
                title: 'Success!',
                text: <?= json_encode(session()->getFlashdata('success')) ?>,
                timer: 3000,
                showConfirmButton: false,
                background: '#1f2937',
                color: '#fff'
            });
        <?php endif; ?>

        <?php if (session()->getFlashdata('warning')): ?>
            Swal.fire({
                icon: 'warning',
                title: 'Overdue Notice',
                text: <?= json_encode(session()->getFlashdata('warning')) ?>,
                confirmButtonColor: '#d97706',
                background: '#1f2937',
                color: '#fff'
            });
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: <?= json_encode(session()->getFlashdata('error')) ?>,
                confirmButtonColor: '#e11d48',
                background: '#1f2937',
                color: '#fff'
            });
        <?php endif; ?>

        <?php if (session()->getFlashdata('errors')): ?>
            <?php 
                $errors = session()->getFlashdata('errors');
                $errorString = is_array($errors) ? implode('<br>• ', array_map('esc', $errors)) : esc($errors);
            ?>
            Swal.fire({
                icon: 'warning',
                title: 'Validation Failed!',
                html: '• <?= $errorString ?>',
                confirmButtonText: 'OK',
                confirmButtonColor: '#2563eb',
                background: '#1f2937',
                color: '#fff'
            });
        <?php endif; ?>
    </script>
</body>
</html>