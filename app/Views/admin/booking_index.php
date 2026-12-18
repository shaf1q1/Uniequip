<?= $this->extend('layouts/admin_layout') ?>

<?= $this->section('title') ?>Booking Requests Management - UniEquip Admin<?= $this->endSection() ?>

<?= $this->section('content') ?>
<main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 flex-1 w-full">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
        <div>
            <h2 class="text-2xl font-bold text-white">Student Booking Requests</h2>
            <p class="text-gray-400 text-sm mt-1">Check booking requests, approve reservations, scan QR codes, and monitor return statuses.</p>
        </div>
        
        <div class="flex items-center space-x-2">
            <a href="<?= site_url('/admin/bookings/export-csv') ?>" 
               class="inline-flex items-center space-x-2 bg-gray-700 hover:bg-gray-600 text-gray-200 px-3.5 py-2.5 rounded-xl text-xs font-semibold shadow transition">
                <i class="fa-solid fa-file-csv text-emerald-400 text-sm"></i>
                <span>Export Report (CSV)</span>
            </a>

            <button type="button" onclick="openVerifyQrModal()" 
                    class="inline-flex items-center space-x-2 bg-purple-600 hover:bg-purple-500 text-white px-4 py-2.5 rounded-xl text-xs font-semibold shadow-lg transition">
                <i class="fa-solid fa-qrcode text-sm"></i>
                <span>Verify QR / Pickup ID</span>
            </button>
        </div>
    </div>

    <div class="bg-gray-800 border border-gray-700 rounded-2xl shadow-md overflow-hidden">
        <!-- Toolbar Carian & Penapis Status -->
        <div class="p-4 border-b border-gray-700 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3">
            <div class="relative w-full sm:w-80">
                <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-3 text-gray-400 text-xs"></i>
                <input type="text" id="bookingSearch" onkeyup="filterBookings()" placeholder="Search student name, email, or equipment..." 
                       class="w-full bg-gray-900 border border-gray-700 rounded-xl pl-9 pr-3.5 py-2 text-xs text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-blue-500/50 focus:border-blue-500 transition">
            </div>

            <div class="w-full sm:w-48">
                <select id="statusFilter" onchange="filterBookings()" 
                        class="w-full bg-gray-900 border border-gray-700 rounded-xl px-3.5 py-2 text-xs text-white focus:outline-none focus:border-blue-500 transition cursor-pointer">
                    <option value="">All Statuses</option>
                    <option value="pending">Pending Review</option>
                    <option value="approved">Approved (Awaiting Pickup)</option>
                    <option value="borrowed">Borrowed</option>
                    <option value="overdue">Overdue</option>
                    <option value="returned">Returned</option>
                    <option value="rejected">Rejected</option>
                </select>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table id="bookingTable" class="w-full text-left text-sm text-gray-300">
                <thead class="bg-gray-700 text-gray-200 uppercase text-xs">
                    <tr>
                        <th class="py-3.5 px-6">#</th>
                        <th class="py-3.5 px-6">Student Name</th>
                        <th class="py-3.5 px-6">Equipment</th>
                        <th class="py-3.5 px-6 text-center">Qty</th>
                        <th class="py-3.5 px-6">Loan Schedule</th>
                        <th class="py-3.5 px-6">Status</th>
                        <th class="py-3.5 px-6 text-center">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-700">
                    <?php if (!empty($bookings) && is_array($bookings)): ?>
                        <?php $i = 1; foreach ($bookings as $b): ?>
                            <?php 
                                $status      = $b['status'] ?? 'Pending'; 
                                $statusLower = strtolower(trim($status));
                                $isOverdue   = $b['is_overdue'] ?? false;
                                $fineAmount  = (float)($b['fine_amount'] ?? 0);
                                $fineStatus  = strtolower(trim($b['fine_status'] ?? 'none'));
                                $dataStatus  = ($statusLower === 'borrowed' && $isOverdue) ? 'overdue' : $statusLower;
                            ?>
                            <tr class="hover:bg-gray-700/50 transition booking-row" data-status="<?= esc($dataStatus) ?>">
                                <td class="py-4 px-6 text-gray-400 text-xs"><?= $i++ ?></td>
                                <td class="py-4 px-6">
                                    <div class="font-semibold text-white"><?= esc($b['student_name'] ?? 'N/A') ?></div>
                                    <div class="text-xs text-gray-400"><?= esc($b['student_email'] ?? '') ?></div>
                                </td>
                                <td class="py-4 px-6">
                                    <div class="font-semibold text-white"><?= esc($b['equipment_name'] ?? 'N/A') ?></div>
                                    <span class="text-[11px] bg-gray-700 px-2 py-0.5 rounded text-gray-300 border border-gray-600">
                                        <?= esc($b['equipment_category'] ?? $b['category'] ?? '-') ?>
                                    </span>
                                </td>
                                <td class="py-4 px-6 text-center font-bold text-amber-400"><?= esc($b['quantity']) ?></td>
                                <td class="py-4 px-6 text-xs text-gray-300">
                                    <div><i class="fa-solid fa-play text-emerald-400 mr-1 text-[10px]"></i> <?= date('d M Y, h:i A', strtotime($b['start_time'])) ?></div>
                                    <div class="text-gray-400 mt-1"><i class="fa-solid fa-stop text-rose-400 mr-1 text-[10px]"></i> <?= date('d M Y, h:i A', strtotime($b['end_time'])) ?></div>
                                </td>
                                <td class="py-4 px-6">
                                    <?php if ($statusLower === 'approved'): ?>
                                        <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-950 text-emerald-300 border border-emerald-800">
                                            Approved
                                        </span>
                                        <div class="text-[10px] text-amber-400 mt-1 font-semibold">
                                            <i class="fa-solid fa-hourglass-half mr-1"></i>Awaiting Pickup
                                        </div>
                                    <?php elseif ($statusLower === 'borrowed'): ?>
                                        <?php if ($isOverdue): ?>
                                            <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-rose-950 text-rose-300 border border-rose-800 animate-pulse">
                                                Overdue (<?= $b['live_late_days'] ?>d)
                                            </span>
                                            <div class="text-[10px] text-rose-400 mt-1 font-bold">Est. Fine: RM <?= number_format($b['live_fine_amount'], 2) ?></div>
                                        <?php else: ?>
                                            <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-cyan-950 text-cyan-300 border border-cyan-800">
                                                Borrowed
                                            </span>
                                            <div class="text-[10px] text-gray-400 mt-1">In Use</div>
                                        <?php endif; ?>
                                    <?php elseif ($statusLower === 'returned'): ?>
                                        <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-blue-950 text-blue-300 border border-blue-800">
                                            Returned
                                        </span>
                                        <?php if ($fineAmount > 0): ?>
                                            <div class="text-[10px] mt-1 font-semibold <?= $fineStatus === 'paid' ? 'text-emerald-400' : 'text-rose-400' ?>">
                                                Fine: RM <?= number_format($fineAmount, 2) ?> (<?= ucfirst(esc($fineStatus)) ?>)
                                            </div>
                                        <?php endif; ?>
                                    <?php elseif ($statusLower === 'rejected'): ?>
                                        <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-rose-950 text-rose-300 border border-rose-800">
                                            Rejected
                                        </span>
                                    <?php elseif ($statusLower === 'cancelled'): ?>
                                        <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-gray-700 text-gray-300 border border-gray-600">
                                            Cancelled
                                        </span>
                                    <?php else: ?>
                                        <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-950 text-amber-300 border border-amber-800">
                                            Pending Review
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td class="py-4 px-6 text-center">
                                    <?php if ($statusLower === 'pending' || $statusLower === 'pending review'): ?>
                                        <div class="flex items-center justify-center space-x-2">
                                            <form action="<?= site_url('/admin/bookings/update-status') ?>" method="post" id="approveForm-<?= $b['id'] ?>">
                                                <?= csrf_field() ?>
                                                <input type="hidden" name="booking_id" value="<?= $b['id'] ?>">
                                                <input type="hidden" name="status" value="Approved">
                                                <button type="button" onclick="confirmAction('approveForm-<?= $b['id'] ?>', 'Approve booking request?', 'Approve', '#059669')" class="bg-emerald-600 hover:bg-emerald-500 text-white px-2.5 py-1.5 rounded-lg text-xs font-semibold transition" title="Approve">
                                                    <i class="fa-solid fa-check"></i>
                                                </button>
                                            </form>

                                            <form action="<?= site_url('/admin/bookings/update-status') ?>" method="post" id="rejectForm-<?= $b['id'] ?>">
                                                <?= csrf_field() ?>
                                                <input type="hidden" name="booking_id" value="<?= $b['id'] ?>">
                                                <input type="hidden" name="status" value="Rejected">
                                                <button type="button" onclick="confirmAction('rejectForm-<?= $b['id'] ?>', 'Reject booking request?', 'Reject', '#dc2626')" class="bg-rose-600 hover:bg-rose-500 text-white px-2.5 py-1.5 rounded-lg text-xs font-semibold transition" title="Reject">
                                                    <i class="fa-solid fa-xmark"></i>
                                                </button>
                                            </form>
                                        </div>
                                    <?php elseif ($statusLower === 'borrowed'): ?>
                                        <form action="<?= site_url('/admin/bookings/update-status') ?>" method="post" id="returnForm-<?= $b['id'] ?>">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="booking_id" value="<?= $b['id'] ?>">
                                            <input type="hidden" name="status" value="Returned">
                                            <button type="button" onclick="confirmAction('returnForm-<?= $b['id'] ?>', 'Confirm return of equipment?', 'Confirm Return', '#2563eb')" class="bg-blue-600 hover:bg-blue-500 text-white px-3 py-1.5 rounded-lg text-xs font-semibold transition">
                                                <i class="fa-solid fa-rotate-left mr-1"></i> Mark Returned
                                            </button>
                                        </form>
                                    <?php elseif ($statusLower === 'returned' && $fineAmount > 0 && $fineStatus === 'unpaid'): ?>
                                        <form action="<?= site_url('/admin/bookings/mark-fine-paid') ?>" method="post" id="payFineForm-<?= $b['id'] ?>">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="booking_id" value="<?= $b['id'] ?>">
                                            <button type="button" onclick="confirmAction('payFineForm-<?= $b['id'] ?>', 'Confirm payment of RM <?= number_format($fineAmount, 2) ?> received?', 'Mark Paid', '#059669')" class="bg-emerald-600 hover:bg-emerald-500 text-white px-3 py-1.5 rounded-lg text-xs font-semibold transition shadow">
                                                <i class="fa-solid fa-money-bill-wave mr-1"></i> Mark Paid
                                            </button>
                                        </form>
                                    <?php else: ?>
                                        <span class="text-xs text-gray-500 italic">Completed</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="py-12 text-center text-gray-400">
                                No booking requests found. All caught up!
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>

<!-- Dual-Mode Modal: Camera QR Scanner + Manual Unique Pickup ID -->
<div id="verifyQrModal" class="fixed inset-0 bg-black/75 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
    <div class="bg-gray-800 border border-gray-700 rounded-2xl max-w-md w-full p-6 shadow-2xl relative">
        <div class="flex justify-between items-center border-b border-gray-700 pb-3 mb-4">
            <h3 class="text-base font-bold text-white flex items-center space-x-2">
                <i class="fa-solid fa-qrcode text-purple-400"></i>
                <span>Verify Equipment Pickup</span>
            </h3>
            <button type="button" onclick="closeVerifyQrModal()" class="text-gray-400 hover:text-white transition">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
        </div>

        <div class="mb-4">
            <div class="flex items-center justify-between mb-2">
                <span class="text-xs font-semibold uppercase tracking-wider text-gray-300">Option 1: Scan Student QR</span>
                <button type="button" id="toggleCameraBtn" onclick="toggleQrScanner()" 
                        class="text-xs px-3 py-1 rounded-lg bg-purple-600/20 text-purple-300 hover:bg-purple-600 hover:text-white border border-purple-500/30 transition font-semibold">
                    <i class="fa-solid fa-camera mr-1"></i> Start Camera
                </button>
            </div>
            <div id="qrReaderWrapper" class="hidden rounded-xl overflow-hidden border border-gray-700 bg-gray-950">
                <div id="qrReader" class="w-full"></div>
            </div>
        </div>

        <div class="relative flex py-2 items-center mb-4">
            <div class="flex-grow border-t border-gray-700"></div>
            <span class="flex-shrink mx-3 text-[11px] uppercase text-gray-500 font-semibold">OR</span>
            <div class="flex-grow border-t border-gray-700"></div>
        </div>

        <form id="verifyQrForm" onsubmit="submitVerifyQr(event)" class="space-y-4">
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-gray-300 mb-1.5">
                    Option 2: Enter Unique Pickup ID
                </label>
                <input type="text" id="qrTokenInput" name="qr_token" required placeholder="e.g. UE-A8F92B" 
                       oninput="this.value = this.value.toUpperCase()"
                       class="w-full bg-gray-900 border border-gray-700 rounded-xl px-4 py-3 text-base text-white placeholder-gray-500 focus:outline-none focus:border-purple-500 font-mono tracking-widest uppercase">
            </div>

            <div class="pt-3 border-t border-gray-700 flex justify-end space-x-3">
                <button type="button" onclick="closeVerifyQrModal()" class="px-4 py-2 rounded-lg text-xs font-semibold text-gray-300 bg-gray-700 hover:bg-gray-600 transition">
                    Cancel
                </button>
                <button type="submit" id="btnSubmitVerify" class="px-4 py-2 rounded-lg text-xs font-semibold text-white bg-purple-600 hover:bg-purple-500 transition shadow">
                    Verify & Confirm Handover
                </button>
            </div>
        </form>
    </div>
</div>

<script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>

<script>
    let html5QrScanner = null;
    let isScannerRunning = false;

    function filterBookings() {
        const searchValue = document.getElementById('bookingSearch').value.toLowerCase();
        const statusValue = document.getElementById('statusFilter').value.toLowerCase();
        const rows = document.querySelectorAll('.booking-row');

        rows.forEach(row => {
            const text = row.textContent.toLowerCase();
            const rowStatus = row.getAttribute('data-status') || '';

            const matchesSearch = text.includes(searchValue);
            const matchesStatus = (statusValue === '') || (rowStatus === statusValue);

            row.style.display = (matchesSearch && matchesStatus) ? '' : 'none';
        });
    }

    function confirmAction(formId, message, confirmButtonText, buttonColor) {
        Swal.fire({
            title: 'Confirmation',
            text: message,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: buttonColor,
            cancelButtonColor: '#4b5563',
            confirmButtonText: confirmButtonText,
            cancelButtonText: 'Cancel',
            background: '#1f2937',
            color: '#ffffff'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById(formId).submit();
            }
        });
    }

    function openVerifyQrModal() {
        document.getElementById('qrTokenInput').value = '';
        document.getElementById('verifyQrModal').classList.remove('hidden');
        setTimeout(() => document.getElementById('qrTokenInput').focus(), 100);
    }

    function closeVerifyQrModal() {
        stopQrScanner();
        document.getElementById('verifyQrModal').classList.add('hidden');
    }

    function toggleQrScanner() {
        if (isScannerRunning) {
            stopQrScanner();
        } else {
            startQrScanner();
        }
    }

    function startQrScanner() {
        const wrapper = document.getElementById('qrReaderWrapper');
        const btn = document.getElementById('toggleCameraBtn');

        wrapper.classList.remove('hidden');
        btn.innerHTML = '<i class="fa-solid fa-stop mr-1"></i> Stop Camera';

        html5QrScanner = new Html5Qrcode("qrReader");
        html5QrScanner.start(
            { facingMode: "environment" },
            { fps: 10, qrbox: { width: 220, height: 220 } },
            (decodedText) => {
                document.getElementById('qrTokenInput').value = decodedText.trim().toUpperCase();
                stopQrScanner();
                processPickupVerification(decodedText.trim().toUpperCase());
            },
            () => {}
        ).then(() => {
            isScannerRunning = true;
        }).catch(() => {
            wrapper.classList.add('hidden');
            btn.innerHTML = '<i class="fa-solid fa-camera mr-1"></i> Start Camera';
            Swal.fire({
                icon: 'info',
                title: 'Camera Unavailable',
                text: 'Could not access camera. Please enter the Unique Pickup ID manually below.',
                background: '#1f2937',
                color: '#ffffff',
                confirmButtonColor: '#7c3aed'
            });
        });
    }

    function stopQrScanner() {
        const wrapper = document.getElementById('qrReaderWrapper');
        const btn = document.getElementById('toggleCameraBtn');

        if (html5QrScanner && isScannerRunning) {
            html5QrScanner.stop().then(() => {
                html5QrScanner.clear();
                isScannerRunning = false;
            }).catch(() => {});
        }
        wrapper.classList.add('hidden');
        btn.innerHTML = '<i class="fa-solid fa-camera mr-1"></i> Start Camera';
    }

    function submitVerifyQr(e) {
        e.preventDefault();
        const token = document.getElementById('qrTokenInput').value.trim().toUpperCase();
        if (!token) return;
        processPickupVerification(token);
    }

    function processPickupVerification(token) {
        const btn = document.getElementById('btnSubmitVerify');
        btn.disabled = true;
        btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin mr-1"></i> Verifying...';

        const formData = new FormData();
        formData.append('qr_token', token);
        formData.append('<?= csrf_token() ?>', '<?= csrf_hash() ?>');

        fetch('<?= site_url('/admin/bookings/verify-pickup') ?>', {
            method: 'POST',
            body: formData,
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(res => res.json())
        .then(data => {
            btn.disabled = false;
            btn.innerHTML = 'Verify & Confirm Handover';
            if (data.status === 'success') {
                closeVerifyQrModal();
                Swal.fire({
                    icon: 'success',
                    title: 'Handover Confirmed!',
                    text: data.message,
                    background: '#1f2937',
                    color: '#ffffff',
                    confirmButtonColor: '#059669'
                }).then(() => location.reload());
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Verification Failed',
                    text: data.message,
                    background: '#1f2937',
                    color: '#ffffff',
                    confirmButtonColor: '#dc2626'
                });
            }
        })
        .catch(() => {
            btn.disabled = false;
            btn.innerHTML = 'Verify & Confirm Handover';
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Failed to verify pickup code.',
                background: '#1f2937',
                color: '#ffffff'
            });
        });
    }
</script>
<?= $this->endSection() ?>