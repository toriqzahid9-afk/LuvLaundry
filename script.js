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

    // Show/Hide Dashboard & Settings based on Role
    const navDashboard = document.getElementById('nav-dashboard');
    const navSettings = document.getElementById('nav-settings');
    const sectionSecurity = document.getElementById('section-security');
    
    if (userRole === 'admin') {
        if (navDashboard) navDashboard.style.display = 'flex';
        if (navSettings) navSettings.style.display = 'flex';
        if (sectionSecurity) sectionSecurity.style.display = 'block';
    } else {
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
    }
}

function initSPA() {
    checkRole();
    const navItems = document.querySelectorAll('.nav-item');
    const breadcrumb = document.getElementById('breadcrumb-active');

    switchTab = (tabId, updateHistory = true) => {
        // Strict redirection for non-admins
        if (userRole !== 'admin' && (tabId === 'dashboard' || tabId === 'settings')) {
            console.warn('Unauthorized access blocked. Redirecting...');
            tabId = 'history';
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
    const isPremium = serviceName.includes('Premium');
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
        title: isPremium ? 'Pilihan Tepat, Bosku! ✨' : 'Pilihan Cerdas, Bro!',
        text: `Layanan ${serviceName} siap memberikan perawatan terbaik untuk pakaian Anda.`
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
        serviceName = 'Exclusive Luxury Care';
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
    fetch('get_stats.php')
        .then(res => res.json())
        .then(data => {
            if (data.status === 'success') {
                const custEl = document.getElementById('stat-total-customers');
                const orderEl = document.getElementById('stat-total-orders');
                const revEl = document.getElementById('stat-today-revenue');
                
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

    fetch('get_orders.php')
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
// Settings Functions
function saveProfileSettings() {
    const name = document.getElementById('setting-fullname').value;
    if (!name) return;

    Swal.fire({
        icon: 'success',
        title: 'Profil Diperbarui',
        text: `Nama admin berhasil diubah menjadi ${name}`,
        timer: 2000,
        showConfirmButton: false
    });
    
    // Update sidebar name too
    document.getElementById('sidebarUserName').innerText = name;
}

function updatePassword() {
    Swal.fire({
        title: 'Konfirmasi Perubahan',
        text: "Anda akan otomatis logout setelah password berhasil diubah.",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#1e293b',
        cancelButtonColor: '#94a3b8',
        confirmButtonText: 'Ya, Update Sekarang',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            Swal.fire({
                icon: 'success',
                title: 'Password Berhasil Diubah',
                text: 'Silakan login kembali dengan password baru Anda.',
                timer: 3000,
                showConfirmButton: false
            }).then(() => {
                logout(); // Logout after changing password
            });
        }
    });
}

                data.data.forEach(order => {
                    let statusClass = 'bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-300';
                    if (order.status === 'Menunggu Penjemputan') statusClass = 'bg-red-100 dark:bg-red-900/30 text-red-600 dark:text-red-400';
                    if (order.status === 'Dijemput' || order.status === 'DIJEMPUT') statusClass = 'bg-amber-100 dark:bg-amber-900/30 text-amber-600 dark:text-amber-400';
                    if (order.status === 'Cek & Timbang' || order.status === 'CEK') statusClass = 'bg-purple-100 dark:bg-purple-900/30 text-purple-600 dark:text-purple-400';
                    if (order.status === 'Proses Cuci' || order.status === 'CUCI' || order.status === 'PROSES') statusClass = 'bg-indigo-100 dark:bg-indigo-900/30 text-indigo-600 dark:text-indigo-400';
                    if (order.status === 'Setrika/Packing') statusClass = 'bg-pink-100 dark:bg-pink-900/30 text-pink-600 dark:text-pink-400';
                    if (order.status === 'Siap Diantar' || order.status === 'DIANTAR') statusClass = 'bg-blue-100 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400';
                    if (order.status === 'Selesai' || order.status === 'SELESAI') statusClass = 'bg-green-100 dark:bg-green-900/30 text-green-600 dark:text-green-400';

                    let statusDropdown = (isAdmin) ? 
                        `<select onchange="updateOrderStatus('${order.order_id}', this.value)" class="w-fit outline-none px-2 py-1 text-[8px] font-bold uppercase rounded-full cursor-pointer transition-all whitespace-nowrap ${statusClass}">
                            <option value="Menunggu Penjemputan" ${order.status === 'Menunggu Penjemputan' ? 'selected' : ''}>Menunggu Penjemputan</option>
                            <option value="Dijemput" ${order.status === 'Dijemput' || order.status === 'DIJEMPUT' ? 'selected' : ''}>Dijemput</option>
                            <option value="Cek & Timbang" ${order.status === 'Cek & Timbang' || order.status === 'CEK' ? 'selected' : ''}>Cek & Timbang</option>
                            <option value="Proses Cuci" ${order.status === 'Proses Cuci' || order.status === 'CUCI' ? 'selected' : ''}>Proses Cuci</option>
                            <option value="Setrika/Packing" ${order.status === 'Setrika/Packing' ? 'selected' : ''}>Setrika/Packing</option>
                            <option value="Siap Diantar" ${order.status === 'Siap Diantar' || order.status === 'DIANTAR' ? 'selected' : ''}>Siap Diantar</option>
                            <option value="Selesai" ${order.status === 'Selesai' || order.status === 'SELESAI' ? 'selected' : ''}>Selesai</option>
                        </select>`
                        : 
                        `<span class="px-3 py-1 ${statusClass} text-[8px] font-bold rounded-full uppercase whitespace-nowrap block">${order.status}</span>`;

                    // Table Row (Desktop)
                    const row = `
                        <tr class="hover:bg-slate-50 dark:hover:bg-slate-700/30 transition">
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
                                <p class="text-xs text-slate-500 dark:text-slate-400 font-semibold">${order.customer_name || '-'}</p>
                                ${isAdmin && order.phone ? `<p class="text-green-400 text-[10px]">WA: ${order.phone}</p>` : ''}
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

function updateOrderStatus(orderId, newStatus) {
    if (userRole !== 'admin') {
        alert('Akses Ditolak: Hanya Admin yang dapat mengubah status pesanan!');
        return;
    }

    const formData = new URLSearchParams();
    formData.append('order_id', orderId);
    formData.append('status', newStatus);

    fetch('update_status.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: formData.toString()
    })
    .then(res => res.json())
    .then(data => {
        if (data.status === 'success') {
            loadOrderHistory(); // Refresh data tabel untuk merubah warna lencana secara langsung
        } else {
            alert('Gagal update status: ' + data.msg);
        }
    })
    .catch(err => console.error('Error updating status:', err));
}

// Inisialisasi
window.onload = () => {
    initTheme();
    initSPA();
    loadOrderHistory();
};