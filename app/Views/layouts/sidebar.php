<!-- Admin Sidebar -->
<aside id="adminSidebar" 
       onmouseenter="openSidebar()" 
       onmouseleave="closeSidebar()"
       class="fixed inset-y-0 left-0 z-50 w-16 hover:w-64 bg-gray-800 border-r border-gray-700 shadow-2xl transition-all duration-300 ease-in-out overflow-hidden flex flex-col">
    
    <div class="flex items-center space-x-3 p-4 border-b border-gray-700 whitespace-nowrap">
        <div class="bg-white p-1 rounded-lg shadow min-w-[32px] flex justify-center">
            <img src="<?= base_url('images/UiTM-Logo.jpg') ?>" alt="UiTM Logo" class="w-8 h-8 object-contain">
        </div>
        <div class="sidebar-text opacity-0 transition-opacity duration-200">
            <h1 class="text-base font-bold text-white tracking-wide">UniEquip</h1>
            <p class="text-[10px] text-gray-400">UiTM System</p>
        </div>
    </div>

    <div class="flex-1 py-4 space-y-2 px-2 flex flex-col">
        <a href="<?= site_url('/dashboard') ?>" 
           class="flex items-center space-x-3 p-2.5 rounded-lg text-gray-300 hover:bg-gray-700 hover:text-white transition group" 
           title="Dashboard">
            <div class="min-w-[32px] flex justify-center text-gray-400 group-hover:text-blue-400">
                <i class="fa-solid fa-chart-pie text-lg"></i>
            </div>
            <span class="sidebar-text text-sm font-medium whitespace-nowrap opacity-0 transition-opacity duration-200">Dashboard</span>
        </a>

        <a href="<?= site_url('/equipment') ?>" 
           class="flex items-center space-x-3 p-2.5 rounded-lg text-gray-300 hover:bg-gray-700 hover:text-white transition group" 
           title="Inventory Management">
            <div class="min-w-[32px] flex justify-center text-gray-400 group-hover:text-blue-400">
                <i class="fa-solid fa-boxes-stacked text-lg"></i>
            </div>
            <span class="sidebar-text text-sm font-medium whitespace-nowrap opacity-0 transition-opacity duration-200">Inventory</span>
        </a>

        <a href="<?= site_url('/admin/bookings') ?>" 
           class="flex items-center space-x-3 p-2.5 rounded-lg text-gray-300 hover:bg-gray-700 hover:text-white transition group" 
           title="Booking Requests">
            <div class="min-w-[32px] flex justify-center text-gray-400 group-hover:text-blue-400">
                <i class="fa-solid fa-clipboard-check text-lg"></i>
            </div>
            <span class="sidebar-text text-sm font-medium whitespace-nowrap opacity-0 transition-opacity duration-200">Bookings</span>
        </a>

        <a href="<?= site_url('/admin/users') ?>" 
           class="flex items-center space-x-3 p-2.5 rounded-lg text-gray-300 hover:bg-gray-700 hover:text-white transition group" 
           title="User Directory">
            <div class="min-w-[32px] flex justify-center text-gray-400 group-hover:text-blue-400">
                <i class="fa-solid fa-users text-lg"></i>
            </div>
            <span class="sidebar-text text-sm font-medium whitespace-nowrap opacity-0 transition-opacity duration-200">User Directory</span>
        </a>
    </div>

   <div class="p-2 border-t border-gray-700 space-y-1">
        <!-- Admin Profile -->
        <a href="<?= site_url('/profile') ?>" 
           class="flex items-center space-x-3 p-2.5 rounded-lg bg-gray-900/40 hover:bg-gray-700/50 border border-gray-700/50 transition group overflow-hidden" 
           title="Admin Profile">
            <div class="min-w-[32px] flex justify-center text-amber-400 group-hover:text-amber-300">
                <i class="fa-solid fa-user-shield text-lg"></i>
            </div>
            <div class="sidebar-text opacity-0 transition-opacity duration-200 overflow-hidden whitespace-nowrap flex-1">
                <p class="text-xs font-bold text-white truncate"><?= esc(session()->get('name') ?? 'Admin') ?></p>
                <p class="text-[10px] text-gray-400 truncate"><?= esc(session()->get('email') ?? 'admin@uitm.edu.my') ?></p>
            </div>
        </a>

        <!-- Log Out -->
        <a href="#" onclick="confirmAdminLogout(event)" 
           class="flex items-center space-x-3 p-2.5 rounded-lg text-rose-400 hover:bg-rose-600/20 hover:text-rose-300 transition group" 
           title="Log Out">
            <div class="min-w-[32px] flex justify-center">
                <i class="fa-solid fa-arrow-right-from-bracket text-lg"></i>
            </div>
            <span class="sidebar-text text-sm font-medium whitespace-nowrap opacity-0 transition-opacity duration-200">Log Out</span>
        </a>
    </div>
</aside>

<script>
    const sidebar = document.getElementById('adminSidebar');
    const sidebarTexts = document.querySelectorAll('.sidebar-text');

    function openSidebar() {
        sidebar.classList.remove('w-16');
        sidebar.classList.add('w-64');
        sidebarTexts.forEach(el => {
            el.classList.remove('opacity-0');
            el.classList.add('opacity-100');
        });
    }

    function closeSidebar() {
        sidebar.classList.remove('w-64');
        sidebar.classList.add('w-16');
        sidebarTexts.forEach(el => {
            el.classList.remove('opacity-100');
            el.classList.add('opacity-0');
        });
    }

    function confirmAdminLogout(event) {
        event.preventDefault();
        Swal.fire({
            title: 'End Admin Session?',
            text: "Are you sure you want to log out?",
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#e11d48',
            cancelButtonColor: '#374151',
            confirmButtonText: 'Yes, Log Out',
            cancelButtonText: 'Cancel',
            background: '#1f2937',
            color: '#f3f4f6'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = '<?= site_url('/logout') ?>';
            }
        });
    }
</script>