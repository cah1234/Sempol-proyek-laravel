@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<!-- ===== NOTIFIKASI PESANAN BARU ===== -->
<div id="notification-container" class="fixed top-20 right-4 z-50 space-y-2 max-w-sm w-full">
    <!-- Notifikasi akan muncul di sini -->
</div>

<style>
    .notification-slide {
        animation: slideInRight 0.5s ease-out forwards;
    }
    
    @keyframes slideInRight {
        from {
            transform: translateX(100%);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }
    
    .notification-slide-out {
        animation: slideOutRight 0.5s ease-in forwards;
    }
    
    @keyframes slideOutRight {
        from {
            transform: translateX(0);
            opacity: 1;
        }
        to {
            transform: translateX(100%);
            opacity: 0;
        }
    }
</style>

<div class="mb-6">
    <h1 class="text-3xl font-bold">📊 Dashboard Admin</h1>
    <p class="text-gray-600 mt-1">Selamat datang, {{ Auth::user()->name }}!</p>
</div>

<!-- ===== SISA DASHBOARD YANG SUDAH ADA ===== -->
<!-- Statistik Cards -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
    <div class="bg-blue-500 text-white p-6 rounded-lg shadow">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="text-lg opacity-80">Total Menu</h3>
                <p class="text-4xl font-bold">{{ $totalMenus }}</p>
            </div>
            <i class="fas fa-utensils text-4xl opacity-50"></i>
        </div>
    </div>
    <div class="bg-green-500 text-white p-6 rounded-lg shadow">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="text-lg opacity-80">Total Pesanan</h3>
                <p class="text-4xl font-bold">{{ $totalOrders }}</p>
            </div>
            <i class="fas fa-shopping-cart text-4xl opacity-50"></i>
        </div>
    </div>
    <div class="bg-yellow-500 text-white p-6 rounded-lg shadow">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="text-lg opacity-80">Pesanan Pending</h3>
                <p class="text-4xl font-bold" id="pending-count">{{ $pendingOrders }}</p>
            </div>
            <i class="fas fa-clock text-4xl opacity-50"></i>
        </div>
    </div>
    <div class="bg-purple-500 text-white p-6 rounded-lg shadow">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="text-lg opacity-80">Total Pendapatan</h3>
                <p class="text-4xl font-bold">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</p>
            </div>
            <i class="fas fa-money-bill-wave text-4xl opacity-50"></i>
        </div>
    </div>
</div>

<!-- Statistik Hari Ini & Bulan Ini -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-8">
    <div class="bg-gradient-to-r from-green-400 to-green-600 text-white p-6 rounded-lg shadow">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="text-lg opacity-80">📅 Pesanan Hari Ini</h3>
                <p class="text-4xl font-bold">{{ $todayOrders }}</p>
                <p class="text-sm opacity-80 mt-1">Rp {{ number_format($todayRevenue, 0, ',', '.') }}</p>
            </div>
            <i class="fas fa-calendar-day text-5xl opacity-50"></i>
        </div>
    </div>
    <div class="bg-gradient-to-r from-blue-400 to-blue-600 text-white p-6 rounded-lg shadow">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="text-lg opacity-80">📆 Pesanan Bulan Ini</h3>
                <p class="text-4xl font-bold">{{ $monthOrders }}</p>
                <p class="text-sm opacity-80 mt-1">Rp {{ number_format($monthRevenue, 0, ',', '.') }}</p>
            </div>
            <i class="fas fa-calendar-alt text-5xl opacity-50"></i>
        </div>
    </div>
</div>

<!-- Grafik (Tetap sama seperti sebelumnya) -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
    <div class="lg:col-span-2 bg-white p-6 rounded-lg shadow">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-xl font-bold">📊 Pesanan 30 Hari Terakhir</h2>
            <span class="text-sm text-gray-500" id="monthly-total">Memuat...</span>
        </div>
        <div class="h-64">
            <canvas id="monthlyChart"></canvas>
        </div>
        <div class="mt-3 text-center text-sm text-gray-600" id="monthly-average"></div>
    </div>

    <div class="bg-white p-6 rounded-lg shadow">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-xl font-bold">🥧 Presentase Pembelian</h2>
            <span class="text-sm text-gray-500" id="category-total">Memuat...</span>
        </div>
        <div class="h-64">
            <canvas id="categoryPieChart"></canvas>
        </div>
        <div class="mt-3 text-center text-sm text-gray-600">Berdasarkan kategori menu</div>
    </div>
</div>

<!-- ===== SCRIPT NOTIFIKASI ===== -->
<script src="https://js.pusher.com/7.2/pusher.min.js"></script>
<script>
    // ===== KONFIGURASI PUSHER =====
    const pusher = new Pusher('{{ env("PUSHER_APP_KEY") }}', {
        cluster: '{{ env("PUSHER_APP_CLUSTER") }}',
        encrypted: true,
        forceTLS: true
    });

    // Subscribe ke channel orders
    const channel = pusher.subscribe('orders');

    // Event listener untuk NewOrderEvent
    channel.bind('App\\Events\\NewOrderEvent', function(data) {
        console.log('Pesanan baru:', data);
        
        // Tampilkan notifikasi
        showNotification(data);
        
        // Update pending count
        updatePendingCount();
        
        // Play sound notifikasi (opsional)
        playNotificationSound();
    });

    // ===== FUNGSI NOTIFIKASI =====
    function showNotification(data) {
        const container = document.getElementById('notification-container');
        
        const notification = document.createElement('div');
        notification.className = 'notification-slide bg-white rounded-lg shadow-2xl overflow-hidden border-l-4 border-green-500';
        notification.innerHTML = `
            <div class="p-4">
                <div class="flex items-start justify-between">
                    <div class="flex-1">
                        <div class="flex items-center gap-2">
                            <span class="text-2xl">🛎️</span>
                            <h3 class="font-bold text-gray-800">Pesanan Baru!</h3>
                            <span class="text-xs text-gray-400">${data.time}</span>
                        </div>
                        <p class="text-gray-700 mt-1 font-semibold">👤 ${data.customer_name}</p>
                        <div class="text-sm text-gray-600 mt-1">
                            <p>💰 Total: <span class="font-bold text-red-600">Rp ${data.total_price}</span></p>
                            <p>📱 ${data.phone}</p>
                            <p>⏰ ${data.pickup_time}</p>
                        </div>
                    </div>
                    <a href="{{ url('/dashboard/orders') }}" 
                       class="bg-green-500 text-white px-3 py-1 rounded-lg text-sm hover:bg-green-600 transition whitespace-nowrap ml-2">
                        Lihat
                    </a>
                </div>
            </div>
            <div class="h-1 bg-gradient-to-r from-green-500 to-blue-500 animate-pulse"></div>
        `;
        
        container.appendChild(notification);
        
        // Hapus notifikasi setelah 8 detik
        setTimeout(() => {
            notification.classList.add('notification-slide-out');
            setTimeout(() => {
                notification.remove();
            }, 500);
        }, 8000);
    }

    // ===== UPDATE PENDING COUNT =====
    function updatePendingCount() {
        fetch('{{ url("/dashboard/stats") }}')
            .then(response => response.json())
            .then(data => {
                // Update pending count di dashboard
                const pendingElement = document.getElementById('pending-count');
                if (pendingElement) {
                    pendingElement.textContent = data.pending_count || 0;
                }
            })
            .catch(error => console.error('Error updating pending count:', error));
    }

    // ===== PLAY NOTIFICATION SOUND =====
    function playNotificationSound() {
        try {
            const audio = new Audio('data:audio/wav;base64,UklGRlQAAABXQVZFZm10IBAAAAABAAEAQB8AAEAfAAABAAgAZGF0YQoAAACBhYqFhYaFhYWFhYWFhYWFhYWFhYWFhYWFhYWFhYWFhYWFhYWFhYWFhYWFhYWFhYWFhYWFhYWFhQ==');
            audio.play();
        } catch(e) {
            // Browser tidak support audio
        }
    }
</script>

<!-- ===== SCRIPT CHART (DARI SEBELUMNYA) ===== -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Polling setiap 10 detik
setInterval(function() {
    fetch('{{ url("/dashboard/stats") }}')
        .then(response => response.json())
        .then(data => {
            // Cek pending count berubah
            const currentPending = document.getElementById('pending-count').textContent;
            if (currentPending != data.pending_count) {
                // Refresh halaman
                location.reload();
            }
        })
        .catch(error => console.error('Error:', error));
}, 10000); // 10 detik

document.addEventListener('DOMContentLoaded', function() {
    fetch('{{ url("/dashboard/stats") }}')
        .then(response => response.json())
        .then(data => {
            document.getElementById('monthly-total').textContent = `Total: ${data.monthly.total} pesanan`;
            document.getElementById('monthly-average').textContent = `Rata-rata: ${data.monthly.average} pesanan/hari`;
            document.getElementById('category-total').textContent = `Total: ${data.category.total_items} item`;

            // Monthly Chart
            new Chart(document.getElementById('monthlyChart'), {
                type: 'bar',
                data: {
                    labels: data.monthly.labels,
                    datasets: [{
                        label: 'Jumlah Pesanan',
                        data: data.monthly.data,
                        backgroundColor: 'rgba(54, 162, 235, 0.6)',
                        borderColor: 'rgba(54, 162, 235, 1)',
                        borderWidth: 1,
                        borderRadius: 4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: { beginAtZero: true, ticks: { stepSize: 1 } },
                        x: { ticks: { maxTicksLimit: 15, font: { size: 9 } } }
                    }
                }
            });

            // Pie Chart
            new Chart(document.getElementById('categoryPieChart'), {
                type: 'pie',
                data: {
                    labels: data.category.pie_labels,
                    datasets: [{
                        data: data.category.pie_data,
                        backgroundColor: data.category.pie_colors,
                        borderWidth: 2,
                        borderColor: '#ffffff'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'right',
                            labels: { font: { size: 11 }, boxWidth: 14, padding: 10 }
                        }
                    }
                }
            });
        })
        .catch(error => {
            console.error('Error:', error);
        });
});
</script>

<!-- Menu Cepat -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-8">
    <a href="{{ url('/dashboard/menu') }}" class="bg-white p-6 rounded-lg shadow hover:shadow-lg transition text-center">
        <i class="fas fa-utensils text-4xl text-red-600 mb-2"></i>
        <h3 class="text-xl font-semibold">Kelola Menu</h3>
        <p class="text-gray-600">Tambah, edit, atau hapus menu</p>
    </a>
    <a href="{{ url('/dashboard/orders') }}" class="bg-white p-6 rounded-lg shadow hover:shadow-lg transition text-center">
        <i class="fas fa-shopping-cart text-4xl text-green-600 mb-2"></i>
        <h3 class="text-xl font-semibold">Kelola Pesanan</h3>
        <p class="text-gray-600">Lihat dan update status pesanan</p>
    </a>
    
</div>

@endsection