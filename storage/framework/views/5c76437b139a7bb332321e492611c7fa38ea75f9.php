

<?php $__env->startSection('title', 'Home - Pentol HS'); ?>

<?php $__env->startSection('content'); ?>
<!-- Hero Section -->
<section class="text-center py-12 md:py-20 bg-gradient-to-r from-red-50 to-yellow-50 rounded-2xl">
    <h1 class="text-4xl md:text-6xl font-bold text-red-600 mb-4">🍢 Pentol HS</h1>
    <p class="text-lg md:text-xl text-gray-600 mb-6">Nikmati jajanan favoritmu! Gurih, renyah, dan pasti ketagihan!</p>
    <p class="text-md text-gray-500 mb-6">✨ Kami juga menyediakan Bakso & Pentol! ✨</p>
    <div class="flex justify-center gap-3 flex-wrap">
        <a href="#menu" class="bg-red-600 text-white px-6 py-3 rounded-lg hover:bg-red-700 transition">
            <i class="fas fa-utensils"></i> Lihat Menu
        </a>
        <a href="https://wa.me/628561131583" target="_blank" class="bg-green-600 text-white px-6 py-3 rounded-lg hover:bg-green-700 transition">
            <i class="fab fa-whatsapp"></i> Pesan via WA
        </a>
        <?php if(auth()->guard()->guest()): ?>
        <a href="<?php echo e(route('login')); ?>" class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition">
            <i class="fas fa-sign-in-alt"></i> Login Admin
        </a>
        <?php endif; ?>
    </div>
</section>

<!-- Menu Section -->
<section id="menu" class="py-12">
    <h2 class="text-3xl font-bold text-center mb-8">🍽️ Menu Kami</h2>
    
    <!-- Filter Kategori -->
    <div class="flex justify-center gap-2 mb-8 flex-wrap">
        <button onclick="filterMenu('all')" class="filter-btn active bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition">
            Semua
        </button>
        <button onclick="filterMenu('sempel')" class="filter-btn bg-gray-200 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-300 transition">
            Sempel
        </button>
        <button onclick="filterMenu('telor_gulung')" class="filter-btn bg-gray-200 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-300 transition">
            Telor Gulung
        </button>
        <button onclick="filterMenu('bakso')" class="filter-btn bg-gray-200 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-300 transition">
            Bakso
        </button>
        <button onclick="filterMenu('pentol')" class="filter-btn bg-gray-200 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-300 transition">
            Pentol
        </button>
    </div>
    
    <!-- Loading -->
    <div id="menu-loading" class="text-center text-gray-500 py-8">
        <i class="fas fa-spinner fa-spin text-3xl"></i>
        <p class="mt-2">Memuat menu...</p>
    </div>
    
    <!-- Error -->
    <div id="menu-error" class="text-center text-red-500 hidden py-8">
        <i class="fas fa-exclamation-circle text-3xl"></i>
        <p class="mt-2">Gagal memuat menu.</p>
        <button onclick="loadMenu()" class="mt-3 bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700">
            <i class="fas fa-sync"></i> Coba Lagi
        </button>
    </div>
    
    <!-- Menu List -->
    <div id="menu-list" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 hidden">
        <!-- Menu akan diisi oleh JavaScript -->
    </div>
</section>

<!-- Promo Section -->
<section class="bg-gradient-to-r from-yellow-100 to-yellow-200 p-6 md:p-8 rounded-2xl text-center">
    <h3 class="text-2xl font-bold text-yellow-800">🔥 Promo Spesial!</h3>
    <p class="text-lg text-yellow-700">Beli 5 Sempol + 5 Telor Gulung dapat diskon 10%</p>
    <p class="text-lg text-yellow-700 mt-2">Paket Bakso + Pentol hanya Rp 25.000!</p>
    <p class="text-sm text-yellow-600 mt-2">*Syarat & ketentuan berlaku</p>
</section>

<!-- Lokasi Section -->
<section class="mt-12 bg-white p-6 md:p-8 rounded-2xl shadow-md">
    <h3 class="text-2xl font-bold text-center mb-6">📍 Lokasi Kami</h3>
    <div class="text-center">
        <p class="text-gray-700">
            <i class="fas fa-map-marker-alt text-red-600"></i> 
            Jalan Sukmajaya, Jl. Nanggela samping SDN Nanggerang No.01, Sukmajaya, Kec. Tajur Halang, Kabupaten Bogor
        </p>
        <p class="text-gray-700 mt-2">
            <i class="fas fa-clock text-blue-600"></i> 
            Buka: Senin - Sabtu (08:00 - 20:00)
        </p>
        <p class="text-gray-700">
            <i class="fas fa-phone text-green-600"></i> 
            <a href="tel:08561131583" class="hover:text-green-700">0856-1131-583</a>
        </p>
    </div>
    <div class="mt-4">
        <iframe 
        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3964.3783627377175!2d106.77604777499253!3d-6.473666093518118!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69c30000613aab%3A0xaeaa900ec5daaa68!2sPentol%20Bakso%20dan%20Sempol%20HS%20Agus!5e0!3m2!1sid!2sid!4v1783861497533!5m2!1sid!2sid"      
            width="100%" 
            height="200" 
            style="border:0; border-radius: 12px;" 
            allowfullscreen="" 
            loading="lazy">
        </iframe>
    </div>
</section>

<!-- ===== MODAL FORM PEMESANAN ===== -->
<div id="orderModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-2xl max-w-2xl w-full max-h-[90vh] overflow-y-auto">
        <div class="p-6">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-2xl font-bold">📝 Form Pemesanan</h2>
                <button onclick="closeOrderModal()" class="text-gray-500 hover:text-gray-700 text-2xl">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            
            <!-- Ringkasan -->
            <div class="bg-gray-50 p-4 rounded-lg mb-4">
                <h3 class="font-semibold">🛒 Pesanan Anda:</h3>
                <div id="order-items-list" class="mt-2"></div>
                <div class="border-t pt-2 mt-2 flex justify-between font-bold">
                    <span>Total:</span>
                    <span id="order-total" class="text-red-600">Rp 0</span>
                </div>
            </div>
            
            <form id="orderForm" onsubmit="submitOrder(event)">
                <?php echo csrf_field(); ?>
                
                <!-- Informasi Pelanggan -->
                <div class="border-b pb-4 mb-4">
                    <h3 class="font-bold text-gray-700 mb-3"><i class="fas fa-user-circle text-red-600"></i> Informasi Pelanggan</h3>
                    
                    <div class="mb-3">
                        <label class="block text-gray-700 font-semibold mb-1 text-sm">
                            Nama Lengkap <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="customer_name" name="customer_name" 
                               class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500"
                               placeholder="Masukkan nama Anda" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="block text-gray-700 font-semibold mb-1 text-sm">
                            Nomor Telepon <span class="text-red-500">*</span>
                        </label>
                        <input type="tel" id="phone" name="phone" 
                               class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500"
                               placeholder="Contoh: 0812-3456-7890" required>
                    </div>
                </div>
                
                <!-- Alamat -->
                <div class="border-b pb-4 mb-4">
                    <h3 class="font-bold text-gray-700 mb-3"><i class="fas fa-map-marker-alt text-blue-600"></i> Alamat</h3>
                    
                    <div class="mb-3">
                        <label class="block text-gray-700 font-semibold mb-1 text-sm">
                            Alamat Lengkap <span id="alamat-wajib" class="text-red-500">*</span>
                        </label>
                        <textarea id="address" name="address" rows="2"
                                  class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500"
                                  placeholder="Masukkan alamat lengkap"></textarea>
                        
                        <button type="button" onclick="getLocation()" 
                                class="mt-2 text-sm bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600 transition">
                            <i class="fas fa-location-dot"></i> Kirim Lokasi
                        </button>
                        <div id="location-status" class="text-sm text-gray-500 mt-1"></div>
                    </div>
                </div>

                <!-- Waktu -->
<div class="mb-3">
    <label class="block text-gray-700 font-semibold mb-1 text-sm">
        <span id="pickup-label">📅 Tanggal & Waktu</span> <span class="text-red-500">*</span>
    </label>
    
    <div class="grid grid-cols-2 gap-2">
        <!-- Tanggal -->
        <div>
            <label class="block text-gray-600 text-xs mb-1">Tanggal</label>
            <input type="date" id="pickup_date" name="pickup_date" 
                   class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500" required>
        </div>
        <!-- Jam -->
        <div>
            <label class="block text-gray-600 text-xs mb-1">Jam</label>
            <input type="time" id="pickup_time" name="pickup_time" 
                   class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500" required>
        </div>
    </div>
    <p class="text-xs text-gray-400 mt-1">
        <i class="fas fa-info-circle"></i> Minimal 30 menit dari sekarang
    </p>
</div>
                <!-- Metode -->
                <div class="border-b pb-4 mb-4">
                    <h3 class="font-bold text-gray-700 mb-3"><i class="fas fa-truck text-green-600"></i> Metode Pemesanan</h3>
                    
                    <div class="mb-3">
                        <label class="block text-gray-700 font-semibold mb-1 text-sm">
                            Pilih Metode <span class="text-red-500">*</span>
                        </label>
                        <div class="grid grid-cols-2 gap-2">
                            <button type="button" onclick="setPickupMethod('ambil')" 
                                    id="btn-ambil" 
                                    class="p-3 border-2 rounded-lg transition bg-red-50 border-red-500">
                                <i class="fas fa-store text-red-600 text-xl"></i>
                                <span class="font-semibold block">Ambil Sendiri</span>
                            </button>
                            <button type="button" onclick="setPickupMethod('antar')" 
                                    id="btn-antar" 
                                    class="p-3 border-2 rounded-lg transition border-gray-300">
                                <i class="fas fa-truck text-blue-600 text-xl"></i>
                                <span class="font-semibold block">Diantar</span>
                            </button>
                        </div>
                        <input type="hidden" id="pickup_method" name="pickup_method" value="ambil">
                    </div>
                    
                    <div class="mb-3">
                        <label class="block text-gray-700 font-semibold mb-1 text-sm">
                            <span id="pickup-label">Waktu Ambil</span> <span class="text-red-500">*</span>
                        </label>
                        <input type="datetime-local" id="pickup_time" name="pickup_time" 
                               class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500" required>
                    </div>
                </div>
                
                <!-- Catatan -->
                <div class="border-b pb-4 mb-4">
                    <h3 class="font-bold text-gray-700 mb-3"><i class="fas fa-pen text-purple-600"></i> Catatan</h3>
                    <textarea id="notes" name="notes" rows="2"
                              class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500"
                              placeholder="Catatan tambahan (opsional)"></textarea>
                </div>
                
                <!-- Total -->
                <div class="bg-red-50 p-4 rounded-lg mb-4">
                    <div class="flex justify-between items-center">
                        <div>
                            <p class="text-sm text-gray-600">Total</p>
                            <p class="text-2xl font-bold text-red-600" id="order-total-final">Rp 0</p>
                        </div>
                        <div class="text-right">
                            <p class="text-sm text-gray-600">Item</p>
                            <p class="text-xl font-bold" id="order-item-count">0</p>
                        </div>
                    </div>
                </div>
                
                <!-- Tombol -->
                <div class="flex gap-3">
                    <button type="button" onclick="closeOrderModal()" 
                            class="flex-1 bg-gray-300 text-gray-700 px-4 py-3 rounded-lg hover:bg-gray-400 transition">
                        Batal
                    </button>
                    <button type="submit" 
                            class="flex-1 bg-green-600 text-white px-4 py-3 rounded-lg hover:bg-green-700 transition">
                        <i class="fab fa-whatsapp"></i> Pesan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Floating Cart -->
<div id="floating-cart" class="fixed bottom-6 right-6 z-50 hidden">
    <button onclick="openOrderModal()" 
            class="bg-red-600 text-white px-6 py-4 rounded-full shadow-2xl hover:bg-red-700 transition transform hover:scale-110 flex items-center gap-3">
        <i class="fas fa-shopping-cart text-xl"></i>
        <span class="font-semibold hidden sm:inline">Lihat Pesanan</span>
        <span id="floating-count" class="bg-yellow-500 text-black text-sm font-bold rounded-full px-3 py-1">
            0
        </span>
    </button>
</div>

<script>
// ===== VARIABEL =====
let allMenus = [];
let currentFilter = 'all';
let cart = [];

// ===== LOAD MENU =====
function loadMenu() {
    const loading = document.getElementById('menu-loading');
    const error = document.getElementById('menu-error');
    const list = document.getElementById('menu-list');
    
    loading.classList.remove('hidden');
    error.classList.add('hidden');
    list.classList.add('hidden');
    
    console.log('🔄 Memuat menu...');
    
    fetch('/api/menu')
        .then(response => {
            console.log('📊 Status:', response.status);
            if (!response.ok) {
                throw new Error('HTTP error ' + response.status);
            }
            return response.json();
        })
        .then(data => {
            console.log('✅ Data menu:', data);
            loading.classList.add('hidden');
            
            if (!data || data.length === 0) {
                list.innerHTML = `
                    <div class="text-center text-gray-500 col-span-3 py-8">
                        <i class="fas fa-info-circle text-4xl"></i>
                        <p class="mt-2">Belum ada menu tersedia</p>
                    </div>
                `;
                list.classList.remove('hidden');
                return;
            }
            
            allMenus = data;
            renderMenus(allMenus);
        })
        .catch(error => {
            console.error('❌ Error:', error);
            loading.classList.add('hidden');
            error.classList.remove('hidden');
            document.getElementById('menu-error').innerHTML = `
                <i class="fas fa-exclamation-circle text-3xl"></i>
                <p class="mt-2">Gagal memuat menu: ${error.message}</p>
                <button onclick="loadMenu()" class="mt-3 bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700">
                    <i class="fas fa-sync"></i> Coba Lagi
                </button>
            `;
        });
}

// ===== RENDER MENU (HANYA 1 FUNGSI) =====
function renderMenus(menus) {
    const list = document.getElementById('menu-list');
    
    if (!menus || menus.length === 0) {
        list.innerHTML = `
            <div class="text-center text-gray-500 col-span-3 py-8">
                <i class="fas fa-info-circle text-4xl"></i>
                <p class="mt-2">Belum ada menu</p>
            </div>
        `;
        list.classList.remove('hidden');
        return;
    }
    
    list.innerHTML = menus.map(menu => {
        const categoryLabel = {
            'sempel': 'Sempel',
            'telor_gulung': 'Telor Gulung',
            'bakso': 'Bakso',
            'pentol': 'Pentol'
        }[menu.category] || menu.category;
        
        return `
            <div class="bg-white rounded-xl shadow-md overflow-hidden menu-card">
                <div class="h-48 bg-gray-200 relative">
                    ${menu.image ? 
                        `<img src="/storage/${menu.image}" class="w-full h-full object-cover" alt="${menu.name}" onerror="this.style.display='none'">` : 
                        `<div class="flex items-center justify-center h-full text-gray-400 bg-gray-100">
                            <i class="fas fa-utensils text-5xl"></i>
                        </div>`
                    }
                    <div class="absolute top-2 left-2 bg-blue-500 text-white px-2 py-1 rounded text-xs">
                        ${categoryLabel}
                    </div>
                    ${!menu.is_available ? `
                        <div class="absolute top-2 right-2 bg-red-500 text-white px-3 py-1 rounded-full text-sm">
                            Habis
                        </div>
                    ` : ''}
                </div>
                <div class="p-4">
                    <h3 class="text-lg font-bold">${menu.name}</h3>
                    <p class="text-gray-600 text-sm">${menu.description || ''}</p>
                    <div class="flex justify-between items-center mt-3">
                        <span class="text-xl font-bold text-red-600">Rp ${Number(menu.price).toLocaleString('id-ID')}</span>
                        ${menu.is_available ? 
                            `<button onclick="addToCart(${menu.id}, '${menu.name}', ${menu.price})" 
                                    class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 text-sm transition">
                                <i class="fas fa-plus"></i> Tambah
                            </button>` :
                            `<button disabled class="bg-gray-400 text-white px-4 py-2 rounded-lg text-sm cursor-not-allowed">
                                Habis
                            </button>`
                        }
                    </div>
                </div>
            </div>
        `;
    }).join('');
    
    list.classList.remove('hidden');
}

// ===== FILTER MENU =====
function filterMenu(category) {
    currentFilter = category;
    
    document.querySelectorAll('.filter-btn').forEach(btn => {
        btn.classList.remove('bg-red-600', 'text-white');
        btn.classList.add('bg-gray-200', 'text-gray-700');
    });
    event.target.classList.remove('bg-gray-200', 'text-gray-700');
    event.target.classList.add('bg-red-600', 'text-white');
    
    let filtered = allMenus;
    if (category !== 'all') {
        filtered = allMenus.filter(menu => menu.category === category);
    }
    renderMenus(filtered);
}

// ===== KERANJANG =====
function addToCart(id, name, price) {
    const existing = cart.find(item => item.id === id);
    if (existing) {
        existing.quantity += 1;
    } else {
        cart.push({ id, name, price, quantity: 1 });
    }
    showToast(`${name} ditambahkan!`);
    updateFloatingCart();
    updateCartCount();
}

function removeFromCart(id) {
    cart = cart.filter(item => item.id !== id);
    updateOrderSummary();
    updateFloatingCart();
    updateCartCount();
    if (cart.length === 0) closeOrderModal();
}

function updateCartCount() {
    const count = cart.reduce((sum, item) => sum + item.quantity, 0);
    const badge = document.getElementById('cart-count');
    if (badge) {
        badge.textContent = count;
        badge.classList.toggle('hidden', count === 0);
    }
}

function updateFloatingCart() {
    const total = cart.reduce((sum, item) => sum + item.quantity, 0);
    const el = document.getElementById('floating-cart');
    const count = document.getElementById('floating-count');
    if (count) count.textContent = total;
    if (el) el.classList.toggle('hidden', total === 0);
}

// ===== MODAL =====
function openOrderModal() {
    if (cart.length === 0) {
        showToast('Silakan pilih menu terlebih dahulu!', 'warning');
        return;
    }
    
    document.getElementById('orderModal').classList.remove('hidden');
    document.getElementById('orderModal').style.display = 'flex';
    document.body.style.overflow = 'hidden';
    
    updateOrderSummary();
    
    const now = new Date();
    now.setMinutes(now.getMinutes() + 30);
    const datetime = now.toISOString().slice(0, 16);
    document.getElementById('pickup_time').value = datetime;
    
    const minDate = new Date();
    minDate.setMinutes(minDate.getMinutes() + 30);
    document.getElementById('pickup_time').min = minDate.toISOString().slice(0, 16);
    
    updateAlamatWajib('ambil');
}

function closeOrderModal() {
    document.getElementById('orderModal').classList.add('hidden');
    document.getElementById('orderModal').style.display = 'none';
    document.body.style.overflow = 'auto';
}

function updateOrderSummary() {
    const list = document.getElementById('order-items-list');
    const totalEl = document.getElementById('order-total');
    const totalFinal = document.getElementById('order-total-final');
    const countEl = document.getElementById('order-item-count');
    
    let total = 0, count = 0;
    if (cart.length === 0) {
        list.innerHTML = '<p class="text-gray-500 text-center py-2">Belum ada item</p>';
        totalEl.textContent = 'Rp 0';
        totalFinal.textContent = 'Rp 0';
        countEl.textContent = '0';
        return;
    }
    
    list.innerHTML = cart.map(item => {
        count += item.quantity;
        total += item.price * item.quantity;
        return `
            <div class="flex justify-between items-center py-2 border-b">
                <span>${item.name} x${item.quantity}</span>
                <div class="flex items-center gap-2">
                    <span class="font-semibold">Rp ${(item.price * item.quantity).toLocaleString('id-ID')}</span>
                    <button onclick="removeFromCart(${item.id})" class="text-red-500 hover:text-red-700">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
        `;
    }).join('');
    
    totalEl.textContent = `Rp ${total.toLocaleString('id-ID')}`;
    totalFinal.textContent = `Rp ${total.toLocaleString('id-ID')}`;
    countEl.textContent = count;
}

// ===== METODE =====
function setPickupMethod(method) {
    document.getElementById('pickup_method').value = method;
    const btnAmbil = document.getElementById('btn-ambil');
    const btnAntar = document.getElementById('btn-antar');
    const label = document.getElementById('pickup-label');
    
    if (method === 'ambil') {
        btnAmbil.className = 'p-3 border-2 rounded-lg transition bg-red-50 border-red-500';
        btnAntar.className = 'p-3 border-2 rounded-lg transition border-gray-300';
        label.textContent = '⏰ Waktu Ambil';
    } else {
        btnAntar.className = 'p-3 border-2 rounded-lg transition bg-blue-50 border-blue-500';
        btnAmbil.className = 'p-3 border-2 rounded-lg transition border-gray-300';
        label.textContent = '⏰ Waktu Antar';
    }
    updateAlamatWajib(method);
}

function updateAlamatWajib(method) {
    const label = document.getElementById('alamat-wajib');
    const input = document.getElementById('address');
    if (method === 'antar') {
        label.textContent = '*';
        input.required = true;
        input.placeholder = 'Alamat lengkap (wajib untuk antar)';
    } else {
        label.textContent = '(opsional)';
        input.required = false;
        input.placeholder = 'Alamat (opsional)';
    }
}

// ===== LOKASI =====
function getLocation() {
    const status = document.getElementById('location-status');
    status.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Mengambil lokasi...';
    if (!navigator.geolocation) {
        status.innerHTML = '❌ Browser tidak support';
        return;
    }
    navigator.geolocation.getCurrentPosition(
        pos => {
            const { latitude, longitude } = pos.coords;
            fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${latitude}&lon=${longitude}`)
                .then(r => r.json())
                .then(data => {
                    document.getElementById('address').value = data.display_name || `${latitude}, ${longitude}`;
                    status.innerHTML = `✅ Lokasi ditemukan! <a href="https://www.google.com/maps?q=${latitude},${longitude}" target="_blank" class="text-blue-500">Lihat Maps</a>`;
                })
                .catch(() => {
                    document.getElementById('address').value = `https://www.google.com/maps?q=${latitude},${longitude}`;
                    status.innerHTML = `✅ Lokasi ditemukan! <a href="https://www.google.com/maps?q=${latitude},${longitude}" target="_blank" class="text-blue-500">Lihat Maps</a>`;
                });
        },
        err => status.innerHTML = `❌ Gagal: ${err.message}`
    );
}

// ===== SUBMIT PESANAN =====
// ===== SUBMIT PESANAN =====
function submitOrder(e) {
    e.preventDefault();
    
    const customerName = document.getElementById('customer_name').value.trim();
    const phone = document.getElementById('phone').value.trim();
    const address = document.getElementById('address').value.trim();
    const pickupMethod = document.getElementById('pickup_method').value;
    const pickupTime = document.getElementById('pickup_time').value; // ← AMBIL VALUE
    const notes = document.getElementById('notes').value.trim();
    
    // Validasi
    if (!customerName) {
        showToast('⚠️ Nama wajib diisi!', 'warning');
        document.getElementById('customer_name').focus();
        return;
    }
    if (!phone) {
        showToast('⚠️ Telepon wajib diisi!', 'warning');
        document.getElementById('phone').focus();
        return;
    }
    if (!pickupTime) {
        showToast('⚠️ Pilih waktu!', 'warning');
        document.getElementById('pickup_time').focus();
        return;
    }
    if (pickupMethod === 'antar' && !address) {
        showToast('⚠️ Alamat wajib untuk antar!', 'warning');
        document.getElementById('address').focus();
        return;
    }
    
    // Format waktu untuk WhatsApp (tampilan)
    const waktuDisplay = new Date(pickupTime + ':00'); // Tambah :00 untuk detik
    const options = {
        day: 'numeric',
        month: 'long',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
        weekday: 'long'
    };
    const waktuFormatted = waktuDisplay.toLocaleString('id-ID', options);
    
    // Data pesanan
    const items = cart.map(item => ({
        name: item.name,
        quantity: item.quantity,
        price: item.price
    }));
    
    const total = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
    
    const data = {
        customer_name: customerName,
        phone: phone,
        address: address,
        pickup_method: pickupMethod,
        pickup_time: pickupTime, // ← KIRIM VALUE ASLI
        notes: notes,
        items: items,
        total_price: total
    };
    
    // Loading button
    const btn = document.querySelector('#orderForm button[type="submit"]');
    const orig = btn.innerHTML;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Proses...';
    btn.disabled = true;
    
    // Kirim ke server
    fetch('/order', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify(data)
    })
    .then(response => response.json())
    .then(result => {
        btn.innerHTML = orig;
        btn.disabled = false;
        
        if (result.success) {
            const itemsText = cart.map(i => 
                `- ${i.name} x${i.quantity} = Rp ${(i.price * i.quantity).toLocaleString('id-ID')}`
            ).join('\n');
            
            const methodText = pickupMethod === 'ambil' ? 'Ambil Sendiri' : 'Diantar';
            
            const msg = `🍢 *PESANAN PENTOL HS*\n\n` +
                        `*Detail Pesanan:*\n${itemsText}\n\n` +
                        `*Pelanggan:*\n` +
                        `👤 ${customerName}\n` +
                        `📱 ${phone}\n` +
                        `📦 ${methodText}\n` +
                        `⏰ ${waktuFormatted}` +
                        (address ? `\n📍 ${address}` : '') +
                        (notes ? `\n📝 ${notes}` : '') +
                        `\n\n💰 *Total: Rp ${total.toLocaleString('id-ID')}*`;
            
            window.open(`https://wa.me/628561131583?text=${encodeURIComponent(msg)}`, '_blank');
            
            cart = [];
            updateFloatingCart();
            updateCartCount();
            closeOrderModal();
            document.getElementById('orderForm').reset();
            document.getElementById('order-total').textContent = 'Rp 0';
            document.getElementById('order-total-final').textContent = 'Rp 0';
            document.getElementById('order-item-count').textContent = '0';
            document.getElementById('order-items-list').innerHTML = '<p class="text-gray-500 text-center py-2">Belum ada item</p>';
            
            showToast('✅ Pesanan berhasil!');
        } else {
            showToast('❌ ' + result.message, 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        btn.innerHTML = orig;
        btn.disabled = false;
        showToast('❌ Terjadi kesalahan!', 'error');
    });
}

// ===== TOAST =====
function showToast(msg, type = 'success') {
    const colors = { success: 'bg-green-500', warning: 'bg-yellow-500', error: 'bg-red-500' };
    const icons = { success: 'fa-check-circle', warning: 'fa-exclamation-circle', error: 'fa-times-circle' };
    const toast = document.createElement('div');
    toast.className = `toast fixed bottom-24 right-4 ${colors[type]} text-white px-6 py-3 rounded-lg shadow-lg z-50`;
    toast.innerHTML = `<i class="fas ${icons[type]}"></i> ${msg}`;
    document.body.appendChild(toast);
    setTimeout(() => {
        toast.classList.add('toast-out');
        setTimeout(() => toast.remove(), 300);
    }, 3000);
}

// ===== INIT =====
document.addEventListener('DOMContentLoaded', () => {
    loadMenu();
    updateFloatingCart();
    updateCartCount();
    
    document.getElementById('orderModal').addEventListener('click', function(e) {
        if (e.target === this) closeOrderModal();
    });
    
    document.querySelectorAll('#orderForm input, #orderForm textarea').forEach(el => {
        el.addEventListener('input', () => el.classList.remove('border-red-500'));
    });
});
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\ACER\sempol-telor\resources\views/landing.blade.php ENDPATH**/ ?>