<?php
session_start();
// Protect the dashboard
if (!isset($_SESSION['user_role'])) {
    header("Location: landing.html");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id" class="light">

<head>
    <script>
        // Synchronize PHP session into localStorage for frontend features consistency
        localStorage.setItem('userRole', '<?php echo $_SESSION['user_role']; ?>');
        localStorage.setItem('userName', '<?php echo $_SESSION['user_name']; ?>');
    </script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LuvLaundry | Premium Laundry Management</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Google Fonts: Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Phosphor Icons -->
    <script src="https://unpkg.com/@phosphor-icons/web"></script>

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- Custom Styles -->
    <style>
body { font-family: 'Inter', sans-serif; }
.hide-scrollbar::-webkit-scrollbar { display: none; }

.tab-content {
    display: none;
    opacity: 0;
    transform: translateY(10px);
    transition: opacity 0.4s ease-out, transform 0.4s ease-out;
}

.tab-content.active {
    display: block;
    opacity: 1;
    transform: translateY(0);
}

.nav-item.active {
    background-color: #eef2ff;
    color: #4f46e5;
}

.dark .nav-item.active {
    background-color: rgba(79, 70, 229, 0.2);
    color: #818cf8;
}

/* Custom Checkbox for Wizard */
.service-card-radio:checked + label {
    border-color: #4f46e5;
    background-color: #eef2ff;
}
.dark .service-card-radio:checked + label {
    background-color: #312e81;
    border-color: #6366f1;
}

/* Custom scrollbar for horizontal areas */
.scrollbar-thin::-webkit-scrollbar {
    height: 4px;
}
.scrollbar-thin::-webkit-scrollbar-track {
    background: transparent;
}
.scrollbar-thin::-webkit-scrollbar-thumb {
    background: #e2e8f0;
    border-radius: 10px;
}
.dark .scrollbar-thin::-webkit-scrollbar-thumb {
    background: #334155;
}

/* Scroll indicator animation */
@keyframes scrollHint {
    0%, 100% { transform: translateX(0); }
    50% { transform: translateX(5px); }
}
.scroll-hint {
    animation: scrollHint 2s infinite;
}

#wizardModal, #wizardBackdrop {
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    opacity: 0;
}

#wizardModal {
    transform: scale(0.95);
}

#wizardModal.show {
    opacity: 1;
    transform: scale(1);
}

#wizardBackdrop.show {
    opacity: 1;
}

/* Hide number input arrows */
input[type=number].hide-arrows::-webkit-inner-spin-button, 
input[type=number].hide-arrows::-webkit-outer-spin-button { 
    -webkit-appearance: none; 
    margin: 0; 
}
input[type=number].hide-arrows {
    -moz-appearance: textfield;
}

/* SweetAlert2 Premium Styling */
.swal2-popup {
    font-family: 'Inter', sans-serif !important;
    border-radius: 20px !important;
    padding: 1.5rem !important;
    box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.3), 0 10px 10px -5px rgba(0, 0, 0, 0.2) !important;
}

.swal2-title {
    font-size: 1.1rem !important;
    font-weight: 700 !important;
}

.swal2-html-container {
    font-size: 0.9rem !important;
    color: #94a3b8 !important;
}

.swal2-timer-progress-bar {
    background: linear-gradient(to right, #6366f1, #a855f7) !important;
}

</style>

    <!-- Tailwind Config & External Script -->
    <script>
// --- Tailwind Configuration ---
tailwind.config = {
    darkMode: 'class',
    theme: {
        extend: {
            colors: {
                indigo: { 50: '#eef2ff', 100: '#e0e7ff', 500: '#6366f1', 600: '#4f46e5', 700: '#4338ca', 900: '#312e81' },
                slate: { 50: '#f8fafc', 100: '#f1f5f9', 800: '#1e293b', 900: '#0f172a' }
            }
        }
    }
}

// --- Global State ---
let userRole = localStorage.getItem('userRole') || 'user';
let userName = localStorage.getItem('userName') || 'Pelanggan';

// --- UI Toggles ---
function toggleSidebar() {
    const sidebar = document.getElementById('sidebar');
    const backdrop = document.getElementById('sidebarBackdrop');
    if (sidebar) sidebar.classList.toggle('-translate-x-full');
    if (backdrop) backdrop.classList.toggle('hidden');
}

function toggleDarkMode() {
    const html = document.documentElement;
    const themeIcon = document.getElementById('themeIcon');

    if (html.classList.contains('dark')) {
        html.classList.remove('dark');
        html.classList.add('light');
        if (themeIcon) themeIcon.classList.replace('ph-sun', 'ph-moon');
        localStorage.setItem('theme', 'light');
    } else {
        html.classList.remove('light');
        html.classList.add('dark');
        if (themeIcon) themeIcon.classList.replace('ph-moon', 'ph-sun');
        localStorage.setItem('theme', 'dark');
    }
}

function logout() {
    if (confirm('Apakah Anda yakin ingin keluar dari dashboard?')) {
        // Hapus session/auth jika ada (opsional)
        // localStorage.removeItem('isLoggedIn'); 
        window.location.href = 'landing.html';
    }
}

function initTheme() {
    const savedTheme = localStorage.getItem('theme') || 'light';
    const html = document.documentElement;
    const themeIcon = document.getElementById('themeIcon');

    if (savedTheme === 'dark') {
        html.classList.add('dark');
        html.classList.remove('light');
        if (themeIcon) themeIcon.classList.replace('ph-moon', 'ph-sun');
    } else {
        html.classList.add('light');
        html.classList.remove('dark');
        if (themeIcon) themeIcon.classList.replace('ph-sun', 'ph-moon');
    }
}

// --- SPA Navigation Logic ---
let switchTab; // Global reference

function checkRole() {
    userRole = localStorage.getItem('userRole') || 'user';
    userName = localStorage.getItem('userName') || 'Pelanggan';

    // Update sidebar profile
    const nameEl = document.getElementById('sidebarUserName');
    const roleEl = document.getElementById('sidebarUserRole');
    if (nameEl) nameEl.innerText = userName;
    if (roleEl) roleEl.innerText = userRole === 'admin' ? 'Administrator' : 'Member';

    // Hide dashboard & settings if not admin
    const navDashboard = document.getElementById('nav-dashboard');
    const navSettings = document.getElementById('nav-settings');
    if (userRole !== 'admin') {
        if (navDashboard) navDashboard.style.setProperty('display', 'none', 'important');
        if (navSettings) navSettings.style.setProperty('display', 'none', 'important');
        
        // Aggressive removal of settings content for non-admins
        const tabSettings = document.getElementById('tab-settings');
        if (tabSettings) {
            tabSettings.innerHTML = `
                <div class="text-center py-20">
                    <i class="ph ph-lock text-6xl text-slate-200 mb-4"></i>
                    <h3 class="text-xl font-bold text-slate-400">Akses Terbatas</h3>
                    <p class="text-slate-500">Halaman ini hanya dapat diakses oleh administrator.</p>
                </div>
            `;
        }
    } else {
        if (navDashboard) navDashboard.style.display = 'flex';
        if (navSettings) navSettings.style.display = 'flex';
    }
}

function initSPA() {
    checkRole();
    const navItems = document.querySelectorAll('.nav-item');
    const breadcrumb = document.getElementById('breadcrumb-active');

    switchTab = (tabId, updateHistory = true) => {
        if (userRole !== 'admin' && (tabId === 'dashboard' || tabId === 'settings')) {
            tabId = 'history'; // Force redirect to history if not admin
        }

        document.querySelectorAll('.tab-content').forEach(tab => tab.classList.remove('active'));
        navItems.forEach(item => item.classList.remove('active'));

        const targetTab = document.getElementById(`tab-${tabId}`);
        const targetNav = document.querySelector(`[data-tab="${tabId}"]`);

        if (targetTab) {
            targetTab.classList.add('active');
            if (targetNav) {
                targetNav.classList.add('active');
                breadcrumb.innerText = targetNav.innerText.trim();
            }
            if (updateHistory) window.history.pushState({ tabId }, '', `#${tabId}`);
        }

        if (window.innerWidth < 1024) {
            const sidebar = document.getElementById('sidebar');
            const backdrop = document.getElementById('sidebarBackdrop');
            if (sidebar) sidebar.classList.add('-translate-x-full');
            if (backdrop) backdrop.classList.add('hidden');
        }
    };

    navItems.forEach(item => {
        item.addEventListener('click', () => switchTab(item.getAttribute('data-tab')));
    });

    window.addEventListener('popstate', (e) => {
        const tabId = e.state?.tabId || 'dashboard';
        switchTab(tabId, false);
    });

    const initialTab = window.location.hash.replace('#', '') || 'pricing';
    switchTab(initialTab, false);
    loadDashboardStats();
}

// --- Wizard Logic ---
let currentStep = 1;

function openOrderWizard(serviceType = null) {
    if (serviceType) {
        const radio = document.getElementById(`sv_${serviceType}`);
        if (radio) radio.checked = true;
    }

    // Set default date to today
    const dateInput = document.getElementById('pickupDate');
    if (dateInput) {
        const today = new Date().toISOString().split('T')[0];
        dateInput.value = today;
    }

    document.getElementById('orderWizard').classList.remove('hidden');
    setTimeout(() => {
        document.getElementById('wizardBackdrop').classList.add('show');
        document.getElementById('wizardModal').classList.add('show');
    }, 10);

    // Show Notification
    let serviceLabel = 'Layanan Kami';
    if (serviceType === 'kiloan') serviceLabel = 'Cuci Kiloan';
    if (serviceType === 'premium') serviceLabel = 'Satuan Premium';
    if (serviceType === 'shoes') serviceLabel = 'Sepatu & Tas';
    
    showWelcomeToast(serviceLabel);
}

function showWelcomeToast(serviceName) {
    const Toast = Swal.mixin({
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 4000,
        timerProgressBar: true,
        background: '#1e2130',
        color: '#ffffff',
        iconColor: '#6366f1',
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    });

    Toast.fire({
        icon: 'success',
        title: 'Pilihan Cerdas, Bro!',
        text: `Layanan ${serviceName} siap memberikan perawatan premium untuk pakaian Anda. Yuk, lengkapi detailnya! ✨`
    });
}

function showNotifications() {
    Swal.fire({
        title: 'Welcome to LuvLaundry!',
        html: `
            <div class="text-left space-y-4 mt-4">
                <div class="p-5 bg-slate-900/50 rounded-2xl border border-slate-700">
                    <div class="flex items-center gap-3 mb-3">
                        <div class="w-10 h-10 bg-indigo-600/20 text-indigo-400 rounded-full flex items-center justify-center">
                            <i class="ph ph-hand-waving text-xl"></i>
                        </div>
                        <p class="font-bold text-white">Halo, Pelanggan Setia!</p>
                    </div>
                    <p class="text-sm text-slate-300 leading-relaxed">
                        Selamat datang di web <span class="text-indigo-400 font-bold">LuvLaundry</span> kami! Kami sangat senang Anda mempercayakan perawatan pakaian Anda kepada kami.
                    </p>
                    <p class="text-sm text-slate-300 leading-relaxed mt-2">
                        Di sini, Anda bisa memantau riwayat pesanan, mengecek promo terbaru, hingga memesan layanan premium kami dengan sekali klik. Jika butuh bantuan, tim kami siap melayani Anda 24/7.
                    </p>
                    <div class="mt-4 p-3 bg-indigo-600/10 rounded-xl border border-indigo-600/20">
                        <p class="text-[10px] text-indigo-400 font-bold italic text-center">"Kebersihan pakaian Anda adalah prioritas kami."</p>
                    </div>
                </div>
            </div>
        `,
        background: '#1e2130',
        color: '#ffffff',
        showConfirmButton: true,
        confirmButtonText: 'Tutup',
        confirmButtonColor: '#6366f1',
        buttonsStyling: true,
        width: '450px',
        customClass: {
            popup: 'premium-swal-popup',
            title: 'premium-swal-title'
        }
    });
}

function closeOrderWizard() {
    document.getElementById('wizardBackdrop').classList.remove('show');
    document.getElementById('wizardModal').classList.remove('show');
    setTimeout(() => {
        document.getElementById('orderWizard').classList.add('hidden');
        resetWizard();
    }, 300);
}

function nextStep(n) {
    const steps = document.getElementsByClassName('wizard-step');

    // Validation
    if (n === 1) {
        if (currentStep === 2) {
            const name = document.getElementById('custName').value.trim();
            const phone = document.getElementById('custPhone').value.trim();
            if (!name || !phone) {
                alert('Mohon isi Nama dan Nomor WhatsApp Anda, Bro!');
                return;
            }
        }
        if (currentStep === 3) {
            const date = document.getElementById('pickupDate').value;
            const address = document.getElementById('custAddress').value.trim();
            if (!date || !address) {
                alert('Pilih tanggal jemput dan isi alamatnya ya!');
                return;
            }
        }
    }

    // LOGIKA SIMPAN DATA (Jika di Step 4 dan klik 'Konfirmasi')
    if (currentStep === 4 && n === 1) {
        simpanKeDatabase();
        return;
    }

    steps[currentStep - 1].classList.add('hidden');
    currentStep += n;

    // Update Summary saat masuk ke Step 4
    if (currentStep === 4) {
        updateSummary();
    }

    steps[currentStep - 1].classList.remove('hidden');
    document.getElementById('currentStepText').innerText = currentStep;
    document.getElementById('prevBtn').classList.toggle('invisible', currentStep === 1);
    document.getElementById('nextBtn').innerText = currentStep === 4 ? 'Konfirmasi' : 'Lanjut';
}

function updateSummary() {
    let serviceName = '';
    let unitPrice = 0;

    if (document.getElementById('sv_kiloan').checked) {
        serviceName = 'Cuci Kiloan';
        unitPrice = PRICES.kiloan;
    } else if (document.getElementById('sv_premium').checked) {
        serviceName = 'Satuan Premium';
        unitPrice = PRICES.satuan;
    } else if (document.getElementById('sv_shoes').checked) {
        serviceName = 'Sepatu & Tas';
        unitPrice = PRICES.sepatu;
    }

    const qty = 1;
    const totalVal = unitPrice;

    document.getElementById('summaryName').innerText = document.getElementById('custName').value;
    document.getElementById('summaryPhone').innerText = document.getElementById('custPhone').value;
    document.getElementById('summaryService').innerText = serviceName;
    document.getElementById('summaryQty').innerText = serviceName === 'Cuci Kiloan' ? 'Estimasi Kg' : '1 Pcs';
    document.getElementById('summaryTotal').innerText = 'Rp ' + totalVal.toLocaleString('id-ID');
    document.getElementById('summaryAddress').innerText = document.getElementById('custAddress').value;
}

function simpanKeDatabase() {
    const nextBtn = document.getElementById('nextBtn');
    nextBtn.innerText = 'Memproses...';
    nextBtn.disabled = true;

    const formData = new URLSearchParams();
    formData.append('customer_name', document.getElementById('custName').value);
    formData.append('phone', document.getElementById('custPhone').value);
    formData.append('service_name', document.getElementById('summaryService').innerText);
    formData.append('weight_qty', document.getElementById('summaryQty').innerText);
    formData.append('total_price', 'Menunggu');
    formData.append('pickup_date', document.getElementById('pickupDate').value);
    formData.append('pickup_time', document.getElementById('pickupTime').value);
    
    const village = document.getElementById('custVillage').value;
    const fullAddress = village ? `[DESA: ${village}] ${document.getElementById('custAddress').value}` : document.getElementById('custAddress').value;
    formData.append('address', fullAddress);

    fetch('proses_konfirmasi.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: formData.toString()
    })
        .then(res => res.json())
        .then(data => {
            if (data.status === 'success') {
                alert('Mantap! Pesanan LuvLaundry berhasil disimpan. Tim kami akan segera meluncur!');
                closeOrderWizard();
                loadOrderHistory();
                if (switchTab) switchTab('history');
            } else {
                alert('Waduh, gagal simpan: ' + data.msg);
                nextBtn.disabled = false;
                nextBtn.innerText = 'Konfirmasi';
            }
        })
        .catch(err => {
            console.error(err);
            alert('Koneksi bermasalah, Bro.');
            nextBtn.disabled = false;
            nextBtn.innerText = 'Konfirmasi';
        });
}

function resetWizard() {
    const steps = document.getElementsByClassName('wizard-step');
    for (let step of steps) step.classList.add('hidden');
    steps[0].classList.remove('hidden');
    currentStep = 1;
    document.getElementById('currentStepText').innerText = '1';
    document.getElementById('nextBtn').innerText = 'Lanjut';
}

function getLocation() {
    const status = document.getElementById('locationStatus');
    const addressInput = document.getElementById('custAddress');
    
    if (!navigator.geolocation) {
        status.innerText = "Geolocation tidak didukung browser Anda.";
        return;
    }

    status.innerText = "Mencari lokasi...";
    
    navigator.geolocation.getCurrentPosition(
        (position) => {
            const lat = position.coords.latitude;
            const lng = position.coords.longitude;
            const mapsUrl = `https://www.google.com/maps?q=${lat},${lng}`;
            
            // Append or replace? Let's append if there's content, or just set if empty
            if (addressInput.value.trim()) {
                addressInput.value += "\n\n📍 Lokasi Maps: " + mapsUrl;
            } else {
                addressInput.value = "📍 Lokasi Maps: " + mapsUrl;
            }
            
            status.innerText = "Lokasi ditambahkan!";
            status.classList.add('text-green-500');
            setTimeout(() => { status.innerText = ""; status.classList.remove('text-green-500'); }, 3000);
        },
        (error) => {
            console.error(error);
            status.innerText = "Gagal mengambil lokasi.";
            status.classList.add('text-red-500');
            setTimeout(() => { status.innerText = ""; status.classList.remove('text-red-500'); }, 3000);
        }
    );
}

// --- Pricing Logic (Optimized) ---
const PRICES = { kiloan: 15000, satuan: 35000, sepatu: 50000 };

function updateQty(type, change) {
    const input = document.getElementById(`${type}Qty`);
    if (!input) return;

    let qty = (parseInt(input.value) || 1) + change;
    if (qty < 1) qty = 1;
    input.value = qty;

    const totalDisplay = document.getElementById(`${type}Total`);
    if (totalDisplay) {
        totalDisplay.innerText = 'Rp ' + (qty * PRICES[type]).toLocaleString('id-ID');
    }
}

// Wrappers for HTML callbacks
function updateKiloanQty(change) { updateQty('kiloan', change); }
function updateSatuanQty(change) { updateQty('satuan', change); }
function updateSepatuQty(change) { updateQty('sepatu', change); }

function updateKiloanTotal() { updateQty('kiloan', 0); }
function updateSatuanTotal() { updateQty('satuan', 0); }
function updateSepatuTotal() { updateQty('sepatu', 0); }

let statTimers = {};

function animateValue(id, start, end, duration, suffix) {
    const obj = document.getElementById(id);
    if (!obj) return;
    
    // Bersihkan timer lama jika ada untuk ID ini
    if (statTimers[id]) clearInterval(statTimers[id]);

    if (start === end) {
        obj.innerHTML = `${end.toLocaleString()} <span class="text-xs text-slate-400 font-normal">${suffix}</span>`;
        return;
    }
    
    const range = end - start;
    let current = start;
    const increment = end > start ? 1 : -1;
    const stepTime = Math.max(Math.abs(Math.floor(duration / (range || 1))), 10);
    
    statTimers[id] = setInterval(() => {
        current += increment;
        obj.innerHTML = `${current.toLocaleString()} <span class="text-xs text-slate-400 font-normal">${suffix}</span>`;
        
        // Cek apakah sudah sampai atau melewati target
        if ((increment > 0 && current >= end) || (increment < 0 && current <= end)) {
            obj.innerHTML = `${end.toLocaleString()} <span class="text-xs text-slate-400 font-normal">${suffix}</span>`;
            clearInterval(statTimers[id]);
        }
    }, stepTime);
}

function loadDashboardStats() {
    const timestamp = new Date().getTime();
    fetch(`get_stats.php?_t=${timestamp}`)
        .then(res => res.json())
        .then(data => {
            if (data.status === 'success') {
                const custEl = document.getElementById('stat-total-customers');
                const orderEl = document.getElementById('stat-total-orders');
                
                const currentCust = parseInt(custEl?.innerText.replace(/[^0-9]/g, '')) || 0;
                const currentOrder = parseInt(orderEl?.innerText.replace(/[^0-9]/g, '')) || 0;

                animateValue('stat-total-customers', currentCust, data.total_customers, 1000, 'Orang');
                animateValue('stat-total-orders', currentOrder, data.total_orders, 1000, 'Pesanan');
            }
        })
        .catch(err => console.error('Error fetching stats:', err));
}

// Tambahkan pemanggilan di init atau switchTab
function loadOrderHistory() {
    loadDashboardStats(); // Update stats as well
    const tableBody = document.getElementById('historyTableBody');
    const cardsContainer = document.getElementById('historyCards');
    if (!tableBody || !cardsContainer) return;

    // Tambahkan cache-buster agar data selalu fresh (Penting untuk hosting)
    const timestamp = new Date().getTime();
    fetch(`get_orders.php?_t=${timestamp}`)
        .then(res => res.json())
        .then(data => {
            if (data.status === 'success') {
                tableBody.innerHTML = '';
                cardsContainer.innerHTML = '';

                const userRole = localStorage.getItem('userRole');
                const isAdmin = (userRole === 'admin');

                if (isAdmin) {
                    const thAksi = document.getElementById('th-aksi');
                    if (thAksi) thAksi.classList.remove('hidden');
                }

                if (data.data.length === 0) {
                    const emptyMsg = `<tr><td colspan="${isAdmin ? 7 : 6}" class="px-6 py-8 text-center text-slate-500">Belum ada riwayat pesanan.</td></tr>`;
                    tableBody.innerHTML = emptyMsg;
                    cardsContainer.innerHTML = '<div class="text-center py-10 text-slate-500">Belum ada riwayat pesanan.</div>';
                    return;
                }

                data.data.forEach(order => {
                    const s = (order.status || '').toUpperCase().trim();
                    let stLabel = order.status;
                    let stBadge = 'bg-slate-500/20 text-slate-400 border border-slate-500/30';
                    let stRow = '';

                    if (s.includes('MENUNGGU')) {
                        stLabel = 'Menunggu Penjemputan';
                        stBadge = 'bg-red-500/20 text-red-400 border border-red-500/30';
                        stRow = 'bg-red-500/[0.03]';
                    } else if (s.includes('JEMPUT')) {
                        stLabel = 'Dijemput';
                        stBadge = 'bg-amber-500/20 text-amber-400 border border-amber-500/30';
                        stRow = 'bg-amber-500/[0.03]';
                    } else if (s.includes('CEK') || s.includes('TIMBANG')) {
                        stLabel = 'Cek & Timbang';
                        stBadge = 'bg-purple-500/20 text-purple-400 border border-purple-500/30';
                        stRow = 'bg-purple-500/[0.03]';
                    } else if (s.includes('CUCI') || s.includes('PROSES')) {
                        stLabel = 'Proses Cuci';
                        stBadge = 'bg-indigo-500/20 text-indigo-400 border border-indigo-500/30';
                        stRow = 'bg-indigo-500/[0.03]';
                    } else if (s.includes('SETRIKA') || s.includes('PACKING')) {
                        stLabel = 'Setrika/Packing';
                        stBadge = 'bg-pink-500/20 text-pink-400 border border-pink-500/30';
                        stRow = 'bg-pink-500/[0.03]';
                    } else if (s.includes('ANTAR')) {
                        stLabel = 'Siap Diantar';
                        stBadge = 'bg-blue-500/20 text-blue-400 border border-blue-500/30';
                        stRow = 'bg-blue-500/[0.03]';
                    } else if (s.includes('SELESAI')) {
                        stLabel = 'Selesai';
                        stBadge = 'bg-green-500/20 text-green-400 border border-green-500/30';
                        stRow = 'bg-green-500/[0.03]';
                    }

                    let statusDropdown = (isAdmin) ? 
                        `<select onchange="updateOrderStatus('${order.order_id}', this.value, this)" class="w-fit outline-none px-2 py-1 text-[8px] font-bold uppercase rounded-full cursor-pointer transition-all whitespace-nowrap ${stBadge}">
                            <option value="Menunggu Penjemputan" style="color: #ef4444; background: #1e293b;" ${s.includes('MENUNGGU') ? 'selected' : ''}>Menunggu Penjemputan</option>
                            <option value="Dijemput" style="color: #f59e0b; background: #1e293b;" ${(s.includes('JEMPUT') && !s.includes('MENUNGGU')) ? 'selected' : ''}>Dijemput</option>
                            <option value="Cek & Timbang" style="color: #a855f7; background: #1e293b;" ${s.includes('CEK') || s.includes('TIMBANG') ? 'selected' : ''}>Cek & Timbang</option>
                            <option value="Proses Cuci" style="color: #6366f1; background: #1e293b;" ${s.includes('CUCI') || s.includes('PROSES') ? 'selected' : ''}>Proses Cuci</option>
                            <option value="Setrika/Packing" style="color: #ec4899; background: #1e293b;" ${s.includes('SETRIKA') || s.includes('PACKING') ? 'selected' : ''}>Setrika/Packing</option>
                            <option value="Siap Diantar" style="color: #3b82f6; background: #1e293b;" ${s.includes('ANTAR') ? 'selected' : ''}>Siap Diantar</option>
                            <option value="Selesai" style="color: #10b981; background: #1e293b;" ${s.includes('SELESAI') ? 'selected' : ''}>Selesai</option>
                        </select>`
                        : 
                        `<span class="px-3 py-1 ${stBadge} text-[8px] font-bold rounded-full uppercase whitespace-nowrap block text-center">${stLabel}</span>`;

                    // Table Row (Desktop)
                    const row = `
                        <tr class="${stRow} hover:bg-slate-50 dark:hover:bg-slate-700/30 transition border-b border-slate-100 dark:border-slate-800">
                            <td class="px-6 py-4 font-bold text-sm text-blue-400">#${order.order_id}</td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-2">
                                    <div class="text-sm font-semibold text-slate-700 dark:text-slate-200">${order.customer_name || '-'}</div>
                                    ${isAdmin && order.address && order.address.includes('http') ? `<a href="${order.address.match(/(https?:\/\/[^\s]+)/)[0]}" target="_blank" class="text-indigo-500 hover:text-indigo-600 transition" title="Buka Lokasi Maps"><i class="ph-fill ph-map-pin-line text-lg"></i></a>` : ''}
                                </div>
                                ${isAdmin && order.address && order.address.includes('[DESA:') ? `<div class="text-[10px] font-bold text-indigo-400 uppercase mt-1">Desa: ${order.address.match(/\[DESA: (.*?)\]/)[1]}</div>` : ''}
                                ${isAdmin && order.phone ? `<div class="text-green-400 text-[10px] mt-1">WA: ${order.phone}</div>` : ''}
                            </td>
                            <td class="px-6 py-4 text-sm text-slate-500">${order.service_name}</td>
                            <td class="px-6 py-4 text-sm">${order.formatted_date}</td>
                            <td class="px-6 py-4">${statusDropdown}</td>
                            <td class="px-6 py-4 text-right">
                                ${isAdmin ? 
                                    `<button onclick="editOrderPrice('${order.order_id}', '${order.total_price}')" class="font-bold text-sm transition flex flex-col items-end ${order.total_price === 'Menunggu' ? 'text-amber-500 hover:text-amber-600' : 'text-indigo-400 hover:text-indigo-600'}">
                                        <span>${order.total_price === 'Menunggu' ? 'Input Harga' : order.total_price}</span>
                                        <span class="text-[8px] font-normal text-slate-400 uppercase tracking-tighter italic">Klik untuk Edit</span>
                                    </button>` 
                                    : 
                                    `<span class="font-bold text-sm ${order.total_price === 'Menunggu' ? 'text-amber-500 italic' : 'text-indigo-400'}">${order.total_price}</span>`
                                }
                            </td>
                            ${isAdmin ? `<td class="px-6 py-4 text-center">
                                <button onclick="deleteOrder('${order.order_id}')" class="p-2 text-red-500 hover:bg-red-50 dark:hover:bg-red-900/30 rounded-lg transition" title="Hapus Pesanan">
                                    <i class="ph ph-trash text-lg"></i>
                                </button>
                            </td>` : ''}
                        </tr>
                    `;
                    tableBody.innerHTML += row;

                    // Card View (Mobile)
                    const card = `
                        <div class="bg-white dark:bg-slate-800 p-4 rounded-2xl border border-slate-100 dark:border-slate-700 shadow-sm space-y-4">
                            <div class="flex justify-between items-start gap-3">
                                <div class="min-w-0 flex-1">
                                    <p class="text-[9px] font-bold text-slate-400 uppercase tracking-widest">ID Pesanan</p>
                                    <div class="flex items-center gap-2">
                                        <h5 class="font-bold text-blue-600 dark:text-blue-400 truncate">#${order.order_id}</h5>
                                        ${isAdmin ? `<button onclick="deleteOrder('${order.order_id}')" class="text-red-500 p-1"><i class="ph ph-trash"></i></button>` : ''}
                                    </div>
                                </div>
                                ${statusDropdown}
                            </div>
                            <div class="border-t border-slate-100 dark:border-slate-700/50 pt-3">
                                <h4 class="font-bold text-sm text-slate-800 dark:text-slate-100">${order.service_name}</h4>
                                <div class="flex items-center gap-2 mt-1">
                                    <p class="text-xs text-slate-500 dark:text-slate-400 font-semibold">${order.customer_name || '-'}</p>
                                    ${isAdmin && order.address && order.address.includes('http') ? `<a href="${order.address.match(/(https?:\/\/[^\s]+)/)[0]}" target="_blank" class="text-indigo-500 hover:text-indigo-600 transition" title="Buka Lokasi Maps"><i class="ph-fill ph-map-pin-line text-lg"></i></a>` : ''}
                                </div>
                                ${isAdmin && order.address && order.address.includes('[DESA:') ? `<div class="text-[10px] font-bold text-indigo-400 uppercase mt-1">Desa: ${order.address.match(/\[DESA: (.*?)\]/)[1]}</div>` : ''}
                                ${isAdmin && order.phone ? `<p class="text-green-400 text-[10px] mt-1">WA: ${order.phone}</p>` : ''}
                            </div>
                            <div class="flex justify-between items-end pt-1">
                                <div class="text-[9px] text-slate-400">
                                    <i class="ph ph-calendar-blank mr-1"></i> ${order.formatted_date}
                                </div>
                                <div class="text-right">
                                    <p class="text-[9px] font-bold text-slate-400 uppercase">Total</p>
                                    ${isAdmin ? 
                                        `<button onclick="editOrderPrice('${order.order_id}', '${order.total_price}')" class="font-bold text-sm ${order.total_price === 'Menunggu' ? 'text-amber-500' : 'text-indigo-600 dark:text-indigo-400'}">
                                            ${order.total_price === 'Menunggu' ? 'Input Harga' : order.total_price}
                                        </button>` 
                                        : 
                                        `<p class="font-bold text-sm ${order.total_price === 'Menunggu' ? 'text-amber-500 italic' : 'text-indigo-600 dark:text-indigo-400'}">${order.total_price}</p>`
                                    }
                                </div>
                            </div>
                        </div>
                    `;
                    cardsContainer.innerHTML += card;
                });
            }
        })
        .catch(err => console.error('Error loading history:', err));
}

function editOrderPrice(orderId, currentPrice) {
    // Clean price string to just number for prompt
    let numericPrice = currentPrice.replace(/[^0-9]/g, '');
    if (currentPrice === 'Menunggu') numericPrice = '0';
    
    const newPrice = prompt(`Masukkan Total Harga baru untuk Pesanan #${orderId}:`, numericPrice);
    
    if (newPrice !== null && newPrice !== "") {
        const formattedPrice = "Rp " + parseInt(newPrice).toLocaleString('id-ID');
        
        const formData = new URLSearchParams();
        formData.append('order_id', orderId);
        formData.append('total_price', formattedPrice);

        fetch('update_harga.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: formData.toString()
        })
        .then(res => res.json())
        .then(data => {
            if (data.status === 'success') {
                loadOrderHistory(); // Refresh
            } else {
                alert('Gagal update harga: ' + data.msg);
            }
        })
        .catch(err => console.error('Error updating price:', err));
    }
}

function deleteOrder(orderId) {
    if (confirm(`Apakah Anda yakin ingin menghapus pesanan #${orderId}?`)) {
        const formData = new URLSearchParams();
        formData.append('order_id', orderId);

        fetch('hapus_pesanan.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: formData.toString()
        })
        .then(res => res.json())
        .then(data => {
            if (data.status === 'success') {
                loadOrderHistory(); // Refresh
                loadDashboardStats(); // Update stats
            } else {
                alert('Gagal menghapus: ' + data.msg);
            }
        })
        .catch(err => console.error('Error deleting order:', err));
    }
}

function updateOrderStatus(orderId, newStatus, selectEl) {
    if (localStorage.getItem('userRole') !== 'admin') {
        alert('Akses Ditolak: Hanya Admin yang dapat mengubah status pesanan!');
        return;
    }

    if (!selectEl) {
        selectEl = window.event ? window.event.target : null;
    }
    
    // Tampilkan konfirmasi SweetAlert2 sebelum update
    Swal.fire({
        title: 'Konfirmasi Perubahan',
        text: `Apakah Anda yakin ingin mengubah status pesanan #${orderId} menjadi '${newStatus}'?`,
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#6366f1',
        cancelButtonColor: '#ef4444',
        confirmButtonText: 'Ya, Ubah',
        cancelButtonText: 'Batal',
        background: '#1e2130',
        color: '#ffffff',
        customClass: {
            popup: 'premium-swal-popup',
            title: 'premium-swal-title'
        }
    }).then((result) => {
        if (result.isConfirmed) {
            // Perubahan warna instan (UX lebih mantap)
            const s = newStatus.toUpperCase();
            let newClass = 'bg-slate-500/20 text-slate-400 border border-slate-500/30';
            
            if (s.includes('MENUNGGU')) newClass = 'bg-red-500/20 text-red-400 border border-red-500/30';
            else if (s.includes('JEMPUT')) newClass = 'bg-amber-500/20 text-amber-400 border border-amber-500/30';
            else if (s.includes('CEK') || s.includes('TIMBANG')) newClass = 'bg-purple-500/20 text-purple-400 border border-purple-500/30';
            else if (s.includes('CUCI') || s.includes('PROSES')) newClass = 'bg-indigo-500/20 text-indigo-400 border border-indigo-500/30';
            else if (s.includes('SETRIKA') || s.includes('PACKING')) newClass = 'bg-pink-500/20 text-pink-400 border border-pink-500/30';
            else if (s.includes('ANTAR')) newClass = 'bg-blue-500/20 text-blue-400 border border-blue-500/30';
            else if (s.includes('SELESAI')) newClass = 'bg-green-500/20 text-green-400 border border-green-500/30';

            selectEl.className = `w-fit outline-none px-2 py-1 text-[8px] font-bold uppercase rounded-full cursor-pointer transition-all whitespace-nowrap ${newClass}`;

            const formData = new FormData();
            formData.append('order_id', orderId);
            formData.append('status', newStatus);

            fetch('update_status.php', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if (data.status === 'success') {
                    // Beri jeda lebih lama (1 detik) agar server benar-benar selesai menulis data
                    setTimeout(() => {
                        loadOrderHistory();
                    }, 1000);
                } else {
                    Swal.fire('Gagal!', data.msg, 'error');
                    loadOrderHistory(); // Revert visual if failed
                }
            })
            .catch(err => {
                console.error('Error updating status:', err);
                loadOrderHistory();
            });
        } else {
            // Jika batal, muat ulang riwayat untuk mengembalikan pilihan dropdown ke status awal
            loadOrderHistory();
        }
    });
}



function updatePassword() {
    const currentPassInput = document.getElementById('setting-current-password');
    const newPassInput = document.getElementById('setting-new-password');
    const confirmPassInput = document.getElementById('setting-confirm-password');

    if (!currentPassInput || !newPassInput || !confirmPassInput) return;

    const currentPass = currentPassInput.value.trim();
    const newPass = newPassInput.value.trim();
    const confirmPass = confirmPassInput.value.trim();

    const storedPassword = localStorage.getItem('adminPassword') || '130408';

    if (!currentPass || !newPass || !confirmPass) {
        Swal.fire({
            icon: 'error',
            title: 'Gagal!',
            text: 'Semua kolom password wajib diisi!',
            background: '#1e2130',
            color: '#ffffff'
        });
        return;
    }

    if (currentPass !== storedPassword) {
        Swal.fire({
            icon: 'error',
            title: 'Gagal!',
            text: 'Password saat ini salah!',
            background: '#1e2130',
            color: '#ffffff'
        });
        return;
    }

    if (newPass.length < 6) {
        Swal.fire({
            icon: 'error',
            title: 'Gagal!',
            text: 'Password baru harus minimal 6 karakter!',
            background: '#1e2130',
            color: '#ffffff'
        });
        return;
    }

    if (newPass !== confirmPass) {
        Swal.fire({
            icon: 'error',
            title: 'Gagal!',
            text: 'Konfirmasi password baru tidak cocok!',
            background: '#1e2130',
            color: '#ffffff'
        });
        return;
    }

    Swal.fire({
        title: 'Konfirmasi Perubahan',
        text: "Anda akan otomatis logout setelah password berhasil diubah.",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#6366f1',
        cancelButtonColor: '#94a3b8',
        confirmButtonText: 'Ya, Update Sekarang',
        cancelButtonText: 'Batal',
        background: '#1e2130',
        color: '#ffffff'
    }).then((result) => {
        if (result.isConfirmed) {
            localStorage.setItem('adminPassword', newPass);
            Swal.fire({
                icon: 'success',
                title: 'Password Berhasil Diubah',
                text: 'Silakan login kembali dengan password baru Anda.',
                timer: 3000,
                showConfirmButton: false,
                background: '#1e2130',
                color: '#ffffff'
            }).then(() => {
                // Clear login state and redirect
                localStorage.removeItem('userRole');
                localStorage.removeItem('userName');
                window.location.href = 'landing.html';
            });
        }
    });
}


function filterHistoryTable() {
    const input = document.getElementById("searchCustomer");
    const filter = input.value.toLowerCase();
    
    // Filter Desktop Table
    const tableBody = document.getElementById("historyTableBody");
    if (tableBody) {
        const tr = tableBody.getElementsByTagName("tr");
        for (let i = 0; i < tr.length; i++) {
            const td = tr[i].getElementsByTagName("td")[1]; // Kolom ke-2: Pelanggan
            if (td) {
                const txtValue = td.textContent || td.innerText;
                if (txtValue.toLowerCase().indexOf(filter) > -1) {
                    tr[i].style.display = "";
                } else {
                    tr[i].style.display = "none";
                }
            }
        }
    }
    
    // Filter Mobile Cards
    const cardsContainer = document.getElementById("historyCards");
    if (cardsContainer) {
        const cards = cardsContainer.children;
        for (let i = 0; i < cards.length; i++) {
            const pTag = cards[i].querySelector("p.text-xs.font-semibold");
            if (pTag) {
                const txtValue = pTag.textContent || pTag.innerText;
                if (txtValue.toLowerCase().indexOf(filter) > -1) {
                    cards[i].style.display = "";
                } else {
                    cards[i].style.display = "none";
                }
            }
        }
    }
}

// Inisialisasi
window.onload = () => {
    initTheme();
    initSPA();
    loadOrderHistory();
};
</script>
</head>

<body
    class="bg-white dark:bg-slate-900 text-slate-900 dark:text-slate-100 transition-colors duration-300 overflow-x-hidden">

    <!-- Trap to absorb browser autofill -->
    <input type="text" name="prevent_autofill_username" style="position: absolute; top: -9999px; left: -9999px;" value="" autocomplete="off" />
    <input type="password" name="prevent_autofill_password" style="position: absolute; top: -9999px; left: -9999px;" value="" autocomplete="off" />

    <div class="flex min-h-screen">
        <!-- Mobile Sidebar Backdrop -->
        <div id="sidebarBackdrop"
            class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm z-40 hidden lg:hidden transition-opacity"
            onclick="toggleSidebar()"></div>

        <aside id="sidebar"
            class="fixed inset-y-0 left-0 z-50 w-64 bg-white dark:bg-slate-800 border-r border-slate-200 dark:border-slate-700 transform -translate-x-full lg:translate-x-0 transition-transform duration-300 ease-in-out">
            <div class="flex flex-col h-full">
                <div class="p-6 flex items-center justify-between">
                    <h1 class="text-2xl font-bold tracking-tighter text-indigo-600">Luv<span
                            class="text-slate-400">Laundry</span></h1>
                    <button onclick="toggleSidebar()"
                        class="lg:hidden p-1 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200">
                        <i class="ph ph-x text-xl"></i>
                    </button>
                </div>

                <nav class="flex-1 px-4 space-y-1">
                    <button id="nav-dashboard" data-tab="dashboard"
                        class="nav-item active w-full flex items-center gap-3 px-4 py-3 rounded-xl text-slate-600 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-700/50 hover:text-indigo-600 transition-all duration-300">
                        <i class="ph-fill ph-squares-four text-xl"></i> <span>Dashboard</span>
                    </button>
                    <button data-tab="pricing"
                        class="nav-item w-full flex items-center gap-3 px-4 py-3 rounded-xl text-slate-600 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-700/50 hover:text-indigo-600 transition-all duration-300">
                        <i class="ph ph-tag text-xl"></i> <span>Harga & Layanan</span>
                    </button>
                    <button data-tab="history"
                        class="nav-item w-full flex items-center gap-3 px-4 py-3 rounded-xl text-slate-600 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-700/50 hover:text-indigo-600 transition-all duration-300">
                        <i class="ph ph-clock-counter-clockwise text-xl"></i> <span>Riwayat Pesanan</span>
                    </button>
                    <button id="nav-settings" data-tab="settings"
                        class="nav-item w-full flex items-center gap-3 px-4 py-3 rounded-xl text-slate-600 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-700/50 hover:text-indigo-600 transition-all duration-300">
                        <i class="ph ph-gear text-xl"></i> <span>Pengaturan</span>
                    </button>
                </nav>

                <div class="p-4 border-t border-slate-100 dark:border-slate-700">
                    <div
                        class="flex items-center gap-3 p-2 rounded-xl hover:bg-slate-50 dark:hover:bg-slate-700 transition">
                        <img class="h-9 w-9 rounded-full" src="https://placehold.co/100x100/4f46e5/ffffff?text=BU"
                            alt="User">
                        <div class="flex-1 min-w-0">
                            <p id="sidebarUserName" class="text-sm font-semibold truncate">Admin
                            </p>
                            <p id="sidebarUserRole" class="text-xs text-slate-500 truncate">Premium Member</p>
                        </div>
                        <i onclick="logout()"
                            class="ph ph-sign-out text-slate-400 hover:text-red-500 cursor-pointer text-lg"></i>
                    </div>
                </div>
            </div>
        </aside>

        <main class="flex-1 lg:ml-64 transition-all duration-300">
            <header
                class="sticky top-0 z-30 bg-white/80 dark:bg-slate-900/80 backdrop-blur-md border-b border-slate-100 dark:border-slate-800 px-3 sm:px-8 h-16 flex items-center justify-between">
                <div class="flex flex-col">
                    <div class="flex items-center gap-4 lg:hidden mb-1">
                        <button onclick="toggleSidebar()"
                            class="p-1 text-slate-500 hover:bg-slate-100 dark:hover:bg-slate-800 rounded-lg transition">
                            <i class="ph ph-list text-2xl"></i>
                        </button>
                        <h2 class="text-lg font-bold">Luxes Laundry</h2>
                    </div>
                    <!-- Breadcrumbs -->
                    <nav
                        class="hidden sm:flex items-center gap-2 text-[10px] uppercase tracking-widest font-bold text-slate-400">
                        <span>LuxeWash</span>
                        <i class="ph ph-caret-right text-[8px]"></i>
                        <span id="breadcrumb-active" class="text-indigo-600">Dashboard</span>
                    </nav>
                </div>

                <div class="flex items-center gap-2 sm:gap-4">
                    <!-- Quick Access Pricing -->
                    <button onclick="switchTab('pricing')"
                        class="p-2 text-indigo-600 hover:bg-indigo-50 dark:hover:bg-indigo-900/30 rounded-full transition-all duration-300"
                        title="Harga & Layanan">
                        <i class="ph ph-tag text-2xl"></i>
                    </button>
                    <button onclick="toggleDarkMode()"
                        class="p-2 text-slate-500 hover:bg-slate-100 dark:hover:bg-slate-800 rounded-full transition-all duration-300">
                        <i id="themeIcon" class="ph ph-moon text-2xl"></i>
                    </button>
                    <button onclick="showNotifications()"
                        class="relative p-2 text-slate-500 hover:bg-slate-100 dark:hover:bg-slate-800 rounded-full transition">
                        <i class="ph ph-bell text-2xl"></i>
                        <span
                            class="absolute top-2 right-2 w-2 h-2 bg-red-500 rounded-full ring-2 ring-white dark:ring-slate-900"></span>
                    </button>
                </div>
            </header>

            <div class="p-3 sm:p-8 max-w-6xl mx-auto">

                <div id="tab-dashboard" class="tab-content">
                    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-8">
                        <div>
                            <h3 class="text-2xl sm:text-3xl font-bold">Halo, Admin 👋</h3>
                            <p class="text-slate-500 dark:text-slate-400 mt-1">Status keanggotaan Anda saat ini: <span
                                    class="text-indigo-600 font-semibold italic">Gold Tier</span></p>
                        </div>
                        <button onclick="openOrderWizard()"
                            class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-3 rounded-xl font-bold flex items-center gap-2 shadow-lg shadow-indigo-600/20 transform hover:scale-105 transition-all duration-300">
                            <i class="ph ph-plus-circle text-xl"></i> Buat Pesanan Baru
                        </button>
                    </div>

                    <!-- Summary Cards -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-6 mb-10">
                        <div
                            class="bg-white dark:bg-slate-800 p-6 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-700 hover:shadow-md transition-all duration-300 group">
                            <div class="flex justify-between items-start mb-4">
                                <div
                                    class="w-12 h-12 bg-amber-50 dark:bg-amber-900/20 rounded-xl flex items-center justify-center text-amber-500 group-hover:scale-110 transition-transform">
                                    <i class="ph-fill ph-users text-2xl"></i>
                                </div>
                            </div>
                            <p class="text-slate-500 dark:text-slate-400 text-sm font-medium">Total Pelanggan</p>
                            <h4 id="stat-total-customers" class="text-2xl font-bold mt-1">0 <span
                                    class="text-xs text-slate-400 font-normal">Orang</span></h4>
                        </div>
                        <div
                            class="bg-white dark:bg-slate-800 p-6 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-700 hover:shadow-md transition-all duration-300 group">
                            <div class="flex justify-between items-start mb-4">
                                <div
                                    class="w-12 h-12 bg-indigo-50 dark:bg-indigo-900/20 rounded-xl flex items-center justify-center text-indigo-600 group-hover:scale-110 transition-transform">
                                    <i class="ph-fill ph-receipt text-2xl"></i>
                                </div>
                            </div>
                            <p class="text-slate-500 dark:text-slate-400 text-sm font-medium">Total Pesanan</p>
                            <h4 id="stat-total-orders" class="text-2xl font-bold mt-1">0 <span
                                    class="text-xs text-slate-400 font-normal">Pesanan</span></h4>
                        </div>
                    </div>

                </div>

                <div id="tab-history" class="tab-content">
                    <div class="mb-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div>
                            <h3 class="text-2xl font-bold">Riwayat Pesanan</h3>
                            <p class="text-slate-500">Pantau semua transaksi dan status cucian Anda di sini.</p>
                        </div>
                        <div class="relative w-full sm:w-72">
                            <i class="ph ph-magnifying-glass absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 text-lg"></i>
                            <input type="search" id="searchCustomer" onkeyup="filterHistoryTable()" autocomplete="off" name="search_customer_name" placeholder="Cari nama pelanggan..."
                                class="w-full pl-11 pr-4 py-3 bg-slate-50 dark:bg-[#1e1e2f] border border-slate-200 dark:border-slate-700/50 rounded-xl text-slate-800 dark:text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all shadow-sm">
                        </div>
                    </div>
                    <div id="historyTableContainer"
                        class="hidden md:block bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-700 overflow-hidden">
                        <div
                            class="overflow-x-auto scrollbar-thin scrollbar-thumb-slate-200 dark:scrollbar-thumb-slate-700">
                            <table class="w-full text-left">
                                <thead
                                    class="bg-white dark:bg-slate-900/50 text-[10px] uppercase tracking-widest font-bold text-slate-400 border-b border-slate-100 dark:border-slate-700">
                                    <tr>
                                        <th class="px-6 py-4">ID Pesanan</th>
                                        <th class="px-6 py-4">Pelanggan</th>
                                        <th class="px-6 py-4">Layanan</th>
                                        <th class="px-6 py-4">Tanggal</th>
                                        <th class="px-6 py-4">Status</th>
                                        <th class="px-6 py-4">Total</th>
                                        <th id="th-aksi" class="px-6 py-4 text-center hidden">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody id="historyTableBody" class="divide-y divide-slate-100 dark:divide-slate-700">
                                    <tr class="hover:bg-slate-50 dark:hover:bg-slate-700/30 transition">
                                        <td class="px-6 py-4 font-bold text-sm">#LW-9821</td>
                                        <td class="px-6 py-4 text-sm text-slate-500">Cuci Kiloan (Reguler)</td>
                                        <td class="px-6 py-4 text-sm">12 Mei 2024</td>
                                        <td class="px-6 py-4"><span
                                                class="px-3 py-1 bg-green-100 dark:bg-green-900/30 text-green-600 dark:text-green-400 text-[10px] font-bold rounded-full">SELESAI</span>
                                        </td>
                                        <td class="px-6 py-4 font-bold text-sm">Rp 45.000</td>
                                    </tr>
                                    <tr class="hover:bg-slate-50 dark:hover:bg-slate-700/30 transition">
                                        <td class="px-6 py-4 font-bold text-sm">#LW-9815</td>
                                        <td class="px-6 py-4 text-sm text-slate-500">Deep Clean Sepatu</td>
                                        <td class="px-6 py-4 text-sm">08 Mei 2024</td>
                                        <td class="px-6 py-4"><span
                                                class="px-3 py-1 bg-green-100 dark:bg-green-900/30 text-green-600 dark:text-green-400 text-[10px] font-bold rounded-full">SELESAI</span>
                                        </td>
                                        <td class="px-6 py-4 font-bold text-sm">Rp 75.000</td>
                                    </tr>
                                    <tr class="hover:bg-slate-50 dark:hover:bg-slate-700/30 transition">
                                        <td class="px-6 py-4 font-bold text-sm">#LW-9802</td>
                                        <td class="px-6 py-4 text-sm text-slate-500">Bedcover King Size</td>
                                        <td class="px-6 py-4 text-sm">02 Mei 2024</td>
                                        <td class="px-6 py-4"><span
                                                class="px-3 py-1 bg-red-100 dark:bg-red-900/30 text-red-600 dark:text-red-400 text-[10px] font-bold rounded-full">DIBATALKAN</span>
                                        </td>
                                        <td class="px-6 py-4 font-bold text-sm">Rp 0</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <!-- Mobile Card View -->
                    <div id="historyCards" class="md:hidden space-y-4"></div>
                </div>

                <div id="tab-pricing" class="tab-content">
                    <div class="mb-8">
                        <h3 class="text-2xl font-bold">Harga & Layanan</h3>
                        <p class="text-slate-500">Daftar harga transparan untuk hasil pembersihan terbaik.</p>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                        <div
                            class="bg-white dark:bg-slate-800 p-6 rounded-3xl border border-slate-100 dark:border-slate-700">
                            <div
                                class="w-12 h-12 bg-indigo-50 dark:bg-indigo-900/30 text-indigo-600 rounded-2xl flex items-center justify-center mb-6">
                                <i class="ph ph-tote text-2xl"></i>
                            </div>
                            <h4 class="font-bold text-lg mb-2">Cuci Kiloan</h4>
                            <p class="text-slate-500 text-sm mb-4">Cuci, kering, & setrika rapi untuk pakaian
                                sehari-hari.</p>

                            <div
                                class="flex items-end justify-between border-t border-slate-100 dark:border-slate-700 pt-4 mt-auto">
                                <span class="text-slate-500 text-sm font-semibold">Total Estimasi</span>
                                <div class="flex items-baseline gap-1">
                                    <span class="text-2xl font-bold text-indigo-600" id="kiloanTotal">Rp 15.000</span>
                                    <span class="text-xs font-bold text-slate-400">/ Kg</span>
                                </div>
                            </div>
                            <button onclick="openOrderWizard('kiloan')"
                                class="w-full mt-6 bg-indigo-600/10 border border-indigo-500/20 text-indigo-600 py-3 rounded-xl font-bold hover:bg-indigo-600 hover:text-white transition-all duration-300">
                                Pilih Layanan
                            </button>
                        </div>
                        <div
                            class="bg-white dark:bg-slate-800 p-6 rounded-3xl border border-slate-100 dark:border-slate-700 relative overflow-hidden">
                            <div class="absolute top-4 right-4">
                                <span
                                    class="bg-indigo-600 text-white text-[8px] font-bold px-2 py-1 rounded-full uppercase tracking-widest shadow-lg shadow-indigo-600/20">Best Seller</span>
                            </div>
                            <div
                                class="w-12 h-12 bg-indigo-50 dark:bg-indigo-900/30 text-indigo-600 rounded-2xl flex items-center justify-center mb-6">
                                <i class="ph ph-t-shirt text-2xl"></i>
                            </div>
                            <h4 class="font-bold text-lg mb-2">Satuan Premium</h4>
                            <p class="text-slate-500 text-sm mb-4">Penanganan khusus jas, gaun, dan bahan premium lainnya.</p>

                            <div
                                class="flex items-end justify-between border-t border-slate-100 dark:border-slate-700 pt-4 mt-auto">
                                <span class="text-slate-500 text-sm font-semibold">Total Estimasi</span>
                                <div class="flex items-baseline gap-1">
                                    <span class="text-2xl font-bold text-indigo-600" id="satuanTotal">Rp 35.000</span>
                                    <span class="text-xs font-bold text-slate-400">/ Pcs</span>
                                </div>
                            </div>
                            <button onclick="openOrderWizard('premium')"
                                class="w-full mt-6 bg-indigo-600 hover:bg-indigo-700 text-white py-3 rounded-xl font-bold transition-colors shadow-lg shadow-indigo-600/20">
                                Pesan Sekarang
                            </button>
                        </div>
                        <div
                            class="bg-white dark:bg-slate-800 p-6 rounded-3xl border border-slate-100 dark:border-slate-700">
                            <div
                                class="w-12 h-12 bg-indigo-50 dark:bg-indigo-900/30 text-indigo-600 rounded-2xl flex items-center justify-center mb-6">
                                <i class="ph ph-sneaker text-2xl"></i>
                            </div>
                            <h4 class="font-bold text-lg mb-2">Sepatu & Tas</h4>
                            <p class="text-slate-500 text-sm mb-4">Deep cleaning material kulit, kanvas, dan suede.</p>

                            <div
                                class="flex items-end justify-between border-t border-slate-100 dark:border-slate-700 pt-4 mt-auto">
                                <span class="text-slate-500 text-sm font-semibold">Total Estimasi</span>
                                <div class="flex items-baseline gap-1">
                                    <span class="text-2xl font-bold text-indigo-600" id="sepatuTotal">Rp 50.000</span>
                                    <span class="text-xs font-bold text-slate-400">/ Item</span>
                                </div>
                            </div>
                            <button onclick="openOrderWizard('shoes')"
                                class="w-full mt-6 bg-indigo-600/10 border border-indigo-500/20 text-indigo-600 py-3 rounded-xl font-bold hover:bg-indigo-600 hover:text-white transition-all duration-300">
                                Pilih Layanan
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Placeholder for other tabs -->
                <div id="tab-rewards" class="tab-content text-center py-20">
                    <i class="ph ph-gift text-6xl text-slate-200 mb-4"></i>
                    <h3 class="text-xl font-bold">Reward Poin</h3>
                    <p class="text-slate-500">Fitur Reward akan segera hadir.</p>
                </div>
                <div id="tab-settings" class="tab-content">
                    <div class="mb-8">
                        <h3 class="text-2xl font-bold">Pengaturan Admin</h3>
                        <p class="text-slate-500">Kelola informasi profil dan keamanan akun Anda.</p>
                    </div>

                    <div class="space-y-6 max-w-4xl">


                        <!-- Security Section -->
                        <div id="section-security" class="bg-white dark:bg-slate-800 rounded-3xl shadow-sm border border-slate-100 dark:border-slate-700 overflow-hidden">
                            <div class="p-6 sm:p-8">
                                <div class="flex items-center gap-3 mb-6">
                                    <div class="w-10 h-10 bg-red-50 dark:bg-red-900/20 rounded-xl flex items-center justify-center text-red-500">
                                        <i class="ph ph-lock-key text-2xl"></i>
                                    </div>
                                    <h4 class="text-xl font-bold">Keamanan Password</h4>
                                </div>

                                <!-- Alert Box -->
                                <div class="bg-orange-50 dark:bg-orange-900/20 border border-orange-100 dark:border-orange-800/30 rounded-2xl p-4 flex gap-4 mb-8">
                                    <div class="w-10 h-10 bg-orange-100 dark:bg-orange-800/40 rounded-full flex items-center justify-center text-orange-600 flex-shrink-0">
                                        <i class="ph ph-warning-circle text-xl"></i>
                                    </div>
                                    <div>
                                        <p class="font-bold text-orange-800 dark:text-orange-400 text-sm mb-1">Perhatian</p>
                                        <p class="text-xs text-orange-700/80 dark:text-orange-300/80 leading-relaxed">
                                            Demi keamanan, sesi Anda akan berakhir setelah password berhasil diubah.
                                        </p>
                                    </div>
                                </div>

                                <div class="space-y-6">
                                     <div>
                                         <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-2 block">Password Saat Ini</label>
                                         <input type="password" id="setting-current-password" placeholder="••••••••" 
                                             class="w-full p-4 bg-slate-50 dark:bg-slate-900/50 border border-slate-100 dark:border-slate-700 rounded-2xl focus:ring-2 focus:ring-indigo-600 transition">
                                     </div>
                                     <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                         <div>
                                             <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-2 block">Password Baru</label>
                                             <input type="password" id="setting-new-password" placeholder="Min. 6 karakter" 
                                                 class="w-full p-4 bg-slate-50 dark:bg-slate-900/50 border border-slate-100 dark:border-slate-700 rounded-2xl focus:ring-2 focus:ring-indigo-600 transition">
                                         </div>
                                         <div>
                                             <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-2 block">Konfirmasi Password</label>
                                             <input type="password" id="setting-confirm-password" placeholder="••••••••" 
                                                 class="w-full p-4 bg-slate-50 dark:bg-slate-900/50 border border-slate-100 dark:border-slate-700 rounded-2xl focus:ring-2 focus:ring-indigo-600 transition">
                                         </div>
                                     </div>
                                 </div>

                                <div class="mt-8 pt-6 border-t border-slate-100 dark:border-slate-700 flex justify-end">
                                    <button onclick="updatePassword()" 
                                        class="flex items-center gap-2 bg-slate-900 hover:bg-slate-800 text-white px-6 py-3 rounded-xl font-bold transition-all shadow-lg shadow-slate-900/20">
                                        <i class="ph ph-shield-check"></i> Update Password
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </main>
    </div>

    <div id="orderWizard" class="fixed inset-0 z-[60] flex items-center justify-center hidden p-4">
        <div id="wizardBackdrop"
            class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm opacity-0 transition-opacity duration-300"
            onclick="closeOrderWizard()"></div>
        <div id="wizardModal"
            class="relative bg-white dark:bg-slate-800 w-full max-w-2xl max-h-[90vh] overflow-y-auto rounded-3xl shadow-2xl overflow-x-hidden transform scale-95 opacity-0 transition-all duration-300">
            <div class="px-8 py-6 border-b border-slate-100 dark:border-slate-700 flex items-center justify-between">
                <div>
                    <h3 class="text-xl font-bold">Buat Pesanan Baru</h3>
                    <p class="text-xs text-slate-500 mt-1">Langkah <span id="currentStepText">1</span> dari 4</p>
                </div>
                <button onclick="closeOrderWizard()"
                    class="p-2 hover:bg-slate-50 dark:hover:bg-slate-700 rounded-full transition"><i
                        class="ph ph-x text-xl"></i></button>
            </div>
            <div class="p-8">
                <!-- Step 1: Layanan -->
                <div id="step1" class="wizard-step block">
                    <h4 class="text-lg font-semibold mb-6 text-center">Pilih Kategori Layanan</h4>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <input type="radio" name="service" id="sv_kiloan" class="hidden service-card-radio" checked>
                        <label for="sv_kiloan"
                            class="flex flex-col items-center gap-2 p-6 border-2 border-slate-100 dark:border-slate-700 rounded-2xl cursor-pointer hover:border-indigo-300 transition-all duration-300">
                            <i class="ph ph-tote text-3xl text-indigo-600"></i>
                            <p class="font-bold text-sm">Kiloan</p>
                        </label>
                        <input type="radio" name="service" id="sv_premium" class="hidden service-card-radio">
                        <label for="sv_premium"
                            class="flex flex-col items-center gap-2 p-6 border-2 border-slate-100 dark:border-slate-700 rounded-2xl cursor-pointer hover:border-indigo-300 transition-all duration-300">
                            <i class="ph ph-t-shirt text-3xl text-indigo-600"></i>
                            <p class="font-bold text-sm">Satuan Premium</p>
                        </label>
                        <input type="radio" name="service" id="sv_shoes" class="hidden service-card-radio">
                        <label for="sv_shoes"
                            class="flex flex-col items-center gap-2 p-6 border-2 border-slate-100 dark:border-slate-700 rounded-2xl cursor-pointer hover:border-indigo-300 transition-all duration-300">
                            <i class="ph ph-sneaker text-3xl text-indigo-600"></i>
                            <p class="font-bold text-sm">Sepatu</p>
                        </label>
                    </div>
                </div>

                <!-- Step 2: Detail Pelanggan -->
                <div id="step2" class="wizard-step hidden">
                    <h4 class="text-lg font-semibold mb-6">Informasi Pelanggan</h4>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-[10px] font-bold text-slate-400 uppercase mb-2">Nama
                                Lengkap</label>
                            <input type="text" id="custName" placeholder="Masukkan nama Anda"
                                class="w-full p-4 bg-white dark:bg-slate-900 border border-slate-100 dark:border-slate-700/50 rounded-xl focus:ring-2 focus:ring-indigo-600 transition">
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-slate-400 uppercase mb-2">Nomor
                                WhatsApp</label>
                            <input type="tel" id="custPhone" placeholder="0812xxxx"
                                class="w-full p-4 bg-white dark:bg-slate-900 border border-slate-100 dark:border-slate-700/50 rounded-xl focus:ring-2 focus:ring-indigo-600 transition">
                        </div>
                    </div>
                </div>

                <!-- Step 3: Detail Pesanan & Penjemputan -->
                <div id="step3" class="wizard-step hidden">
                    <h4 class="text-lg font-semibold mb-6">Detail Pesanan & Penjemputan</h4>
                    <div class="space-y-4">
                        <div class="grid grid-cols-2 gap-4">
                            <div class="hidden">
                                <label class="block text-[10px] font-bold text-slate-400 uppercase mb-2">Jumlah
                                    (Kg/Pcs)</label>
                                <input type="number" id="orderQty" value="1" min="1"
                                    class="w-full p-4 bg-white dark:bg-slate-900 border border-slate-100 dark:border-slate-700/50 rounded-xl focus:ring-2 focus:ring-indigo-600 transition">
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-slate-400 uppercase mb-2">Waktu
                                    Jemput</label>
                                <select id="pickupTime"
                                    class="w-full p-4 bg-white dark:bg-slate-900 border border-slate-100 dark:border-slate-700/50 rounded-xl focus:ring-2 focus:ring-indigo-600 transition">
                                    <option>Pagi (09:00 - 12:00)</option>
                                    <option>Siang (13:00 - 15:00)</option>
                                    <option>Sore (16:00 - 18:00)</option>
                                </select>
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-[10px] font-bold text-slate-400 uppercase mb-2">Tanggal
                                    Jemput</label>
                                <input type="date" id="pickupDate"
                                    class="w-full p-4 bg-white dark:bg-slate-900 border border-slate-100 dark:border-slate-700/50 rounded-xl focus:ring-2 focus:ring-indigo-600 transition">
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-slate-400 uppercase mb-2">Nama Desa /
                                    Wilayah</label>
                                <input type="text" id="custVillage" placeholder="Contoh: Kronjo"
                                    class="w-full p-4 bg-white dark:bg-slate-900 border border-slate-100 dark:border-slate-700/50 rounded-xl focus:ring-2 focus:ring-indigo-600 transition">
                            </div>
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-slate-400 uppercase mb-2">Alamat Lengkap /
                                Catatan</label>
                            <textarea id="custAddress" rows="2" placeholder="Alamat penjemputan..."
                                class="w-full p-4 bg-white dark:bg-slate-900 border border-slate-100 dark:border-slate-700/50 rounded-xl focus:ring-2 focus:ring-indigo-600 transition resize-none"></textarea>
                            <div id="locationBtnContainer" class="mt-2 flex items-center justify-between">
                                <button type="button" onclick="getLocation()"
                                    class="text-[10px] font-bold text-indigo-600 hover:text-indigo-700 flex items-center gap-1 transition-all">
                                    <i class="ph ph-map-pin"></i> Gunakan Lokasi Saat Ini
                                </button>
                                <span id="locationStatus" class="text-[9px] text-slate-400 italic"></span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Step 4: Summary -->
                <div id="step4" class="wizard-step hidden">
                    <div class="text-center mb-8">
                        <div
                            class="w-16 h-16 bg-indigo-50 dark:bg-indigo-900/30 text-indigo-600 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="ph ph-receipt text-3xl"></i>
                        </div>
                        <h4 class="text-xl font-bold">Ringkasan Pesanan</h4>
                        <p class="text-slate-500 text-sm">Mohon periksa kembali detail pesanan Anda.</p>
                    </div>
                    <div
                        class="bg-white dark:bg-slate-900 p-6 rounded-3xl space-y-4 border border-slate-100 dark:border-slate-800">
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <p class="text-[10px] font-bold text-slate-400 uppercase">Pelanggan</p>
                                <p class="font-bold text-sm" id="summaryName">-</p>
                            </div>
                            <div>
                                <p class="text-[10px] font-bold text-slate-400 uppercase">WhatsApp</p>
                                <p class="font-bold text-sm" id="summaryPhone">-</p>
                            </div>
                        </div>
                        <div class="border-t border-slate-200 dark:border-slate-800 pt-4">
                            <div class="flex justify-between items-center mb-2">
                                <span class="text-sm text-slate-500" id="summaryService">-</span>
                                <span class="font-bold text-sm" id="summaryQty">-</span>
                            </div>
                            <div class="flex justify-between items-center text-indigo-600">
                                <span class="text-sm font-bold">Total Estimasi</span>
                                <span class="text-xl font-bold" id="summaryTotal">Rp 0</span>
                            </div>
                        </div>
                        <div class="border-t border-slate-200 dark:border-slate-800 pt-4 text-xs text-slate-500 italic">
                            <i class="ph ph-map-pin mr-1"></i> <span id="summaryAddress">Alamat akan ditampilkan di
                                sini</span>
                        </div>
                    </div>
                </div>
            </div>
            <div
                class="px-8 py-6 bg-slate-50/50 dark:bg-slate-800 border-t border-slate-100 dark:border-slate-700 flex justify-between items-center">
                <button id="prevBtn" onclick="nextStep(-1)"
                    class="px-6 py-3 text-sm font-bold text-slate-500 invisible hover:text-indigo-600 transition">Kembali</button>
                <button id="nextBtn" onclick="nextStep(1)"
                    class="bg-indigo-600 hover:bg-indigo-700 text-white px-8 py-3 rounded-xl font-bold transition-all shadow-lg shadow-indigo-600/20 active:scale-95">Lanjut</button>
            </div>
        </div>
    </div>
</body>

</html>