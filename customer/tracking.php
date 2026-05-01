<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: ../auth/login.php');
    exit;
}

$userName = $_SESSION['user_name'];
$userInitial = strtoupper(substr($userName, 0, 1));
?>
<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tracking Intelligence - Fireflow</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        brand: { DEFAULT: '#ccff00', dark: '#b3e600' },
                        panel: { light: '#ffffff', dark: '#0f172a' },
                        sidebar: { light: '#f8fafc', dark: '#020617' }
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-slate-50 dark:bg-slate-950 text-slate-900 dark:text-slate-100 min-h-screen flex">

    <!-- Sidebar (Same as dashboard) -->
    <aside class="w-64 bg-sidebar-light dark:bg-sidebar-dark border-r border-slate-200 dark:border-slate-800 flex flex-col h-full hidden lg:flex">
        <div class="p-6 flex items-center gap-3">
            <div class="w-10 h-10 bg-brand rounded-xl flex items-center justify-center">
                <i data-lucide="flame" class="w-6 h-6 text-slate-900"></i>
            </div>
            <span class="text-xl font-bold tracking-tight">Fireflow</span>
        </div>

        <nav class="flex-1 px-4 py-4 space-y-1 overflow-y-auto">
            <a href="dashboard.php" class="flex items-center gap-3 px-4 py-3 text-slate-500 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-900 hover:text-slate-900 dark:hover:text-white rounded-xl transition-all">
                <i data-lucide="layout-dashboard" class="w-5 h-5"></i> Dashboard
            </a>
            <a href="products.php" class="flex items-center gap-3 px-4 py-3 text-slate-500 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-900 hover:text-slate-900 dark:hover:text-white rounded-xl transition-all">
                <i data-lucide="shopping-cart" class="w-5 h-5"></i> Products
            </a>
            <a href="tracking.php" class="flex items-center gap-3 px-4 py-3 bg-brand text-slate-900 rounded-xl font-medium transition-all shadow-lg shadow-brand/20">
                <i data-lucide="trending-up" class="w-5 h-5"></i> Tracking
            </a>
            <a href="alerts.php" class="flex items-center gap-3 px-4 py-3 text-slate-500 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-900 hover:text-slate-900 dark:hover:text-white rounded-xl transition-all">
                <i data-lucide="bell" class="w-5 h-5"></i> Alerts
            </a>
        </nav>
        
        <div class="p-4 border-t border-slate-200 dark:border-slate-800">
            <a href="settings.php" class="flex items-center gap-3 px-4 py-3 text-slate-500 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-900 hover:text-slate-900 dark:hover:text-white rounded-xl transition-all">
                <i data-lucide="settings" class="w-5 h-5"></i> Settings
            </a>
            <a href="../auth/logout.php" class="flex items-center gap-3 px-4 py-3 text-red-500 hover:bg-red-50 dark:hover:bg-red-950/20 rounded-xl transition-all mt-1">
                <i data-lucide="log-out" class="w-5 h-5"></i> Logout
            </a>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 overflow-y-auto p-6 custom-scrollbar space-y-8">
        <h1 class="text-2xl font-bold tracking-tight">Tracking Intelligence</h1>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6" id="trackingGrid">
            <!-- Tracking cards will be loaded here -->
        </div>
    </main>

    <?php include '../includes/toast.php'; ?>

    <script>
        lucide.createIcons();

        async function loadTrackingData() {
            try {
                const res = await fetch('../api/products.php');
                const data = await res.json();
                const grid = document.getElementById('trackingGrid');
                
                if (data.success) {
                    grid.innerHTML = '';
                    for (const p of data.data) {
                        const cardId = `chart-${p.id}`;
                        grid.innerHTML += `
                            <div class="bg-white dark:bg-panel-dark rounded-2xl border border-slate-200 dark:border-slate-800 p-6 shadow-sm">
                                <div class="flex items-center gap-4 mb-6">
                                    <div class="w-12 h-12 bg-slate-100 dark:bg-slate-900 rounded-xl overflow-hidden">
                                        <img src="${p.image}" class="w-full h-full object-cover">
                                    </div>
                                    <div class="min-w-0">
                                        <h4 class="font-bold text-sm truncate w-40">${p.name}</h4>
                                        <p class="text-[10px] text-slate-500 uppercase font-mono tracking-widest">${p.source}</p>
                                    </div>
                                </div>
                                <div class="h-40">
                                    <canvas id="${cardId}"></canvas>
                                </div>
                                <div class="mt-4 flex items-center justify-between">
                                    <div>
                                        <p class="text-[10px] text-slate-500 uppercase font-bold tracking-tighter">Current</p>
                                        <p class="text-lg font-bold text-brand">${p.price}</p>
                                    </div>
                                    <button class="px-4 py-2 bg-slate-900 dark:bg-white text-white dark:text-slate-900 text-[10px] font-bold uppercase rounded-lg">Details</button>
                                </div>
                            </div>
                        `;
                        
                        // Load history for this chart
                        setTimeout(() => renderHistoryChart(p.id, cardId), 100);
                    }
                    lucide.createIcons();
                }
            } catch (err) { console.error(err); }
        }

        async function renderHistoryChart(productId, canvasId) {
            try {
                const res = await fetch(`../api/tracking.php?product_id=${productId}`);
                const data = await res.json();
                if (data.success && data.data.length > 0) {
                    const ctx = document.getElementById(canvasId).getContext('2d');
                    
                    // Simple price extraction (removes ₦ and commas for the chart)
                    const prices = data.data.map(h => parseFloat(h.price.replace(/[^\d.]/g, '')) || 0);
                    const dates = data.data.map(h => new Date(h.recorded_at).toLocaleDateString());

                    new Chart(ctx, {
                        type: 'line',
                        data: {
                            labels: dates,
                            datasets: [{
                                data: prices,
                                borderColor: '#ccff00',
                                backgroundColor: 'rgba(204, 255, 0, 0.05)',
                                borderWidth: 2,
                                tension: 0.4,
                                fill: true,
                                pointRadius: 2,
                                pointBackgroundColor: '#ccff00'
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: { legend: { display: false } },
                            scales: {
                                x: { display: false },
                                y: { display: false }
                            }
                        }
                    });
                }
            } catch (err) { console.error(err); }
        }

        window.onload = loadTrackingData;
    </script>
</body>
</html>
