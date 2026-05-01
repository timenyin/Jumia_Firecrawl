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
    <title>Dashboard - Fireflow</title>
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
                    },
                    fontFamily: { mono: ['ui-monospace', 'SFMono-Regular', 'Menlo', 'Monaco', 'Consolas', "Liberation Mono", "Courier New", 'monospace'] }
                }
            }
        }
    </script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
        body { font-family: 'Inter', sans-serif; }
        .glass { background: rgba(255, 255, 255, 0.03); backdrop-filter: blur(10px); }
        .custom-scrollbar::-webkit-scrollbar { width: 4px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #334155; border-radius: 10px; }
    </style>
</head>
<body class="bg-slate-50 dark:bg-slate-950 text-slate-900 dark:text-slate-100 min-h-screen flex overflow-hidden">

    <!-- Sidebar -->
    <aside class="w-64 bg-sidebar-light dark:bg-sidebar-dark border-r border-slate-200 dark:border-slate-800 flex flex-col h-full hidden lg:flex">
        <div class="p-6 flex items-center gap-3">
            <div class="w-10 h-10 bg-brand rounded-xl flex items-center justify-center">
                <i data-lucide="flame" class="w-6 h-6 text-slate-900"></i>
            </div>
            <span class="text-xl font-bold tracking-tight">Fireflow</span>
        </div>

        <nav class="flex-1 px-4 py-4 space-y-1 overflow-y-auto custom-scrollbar">
            <a href="dashboard.php" class="flex items-center gap-3 px-4 py-3 bg-brand text-slate-900 rounded-xl font-medium transition-all shadow-lg shadow-brand/20">
                <i data-lucide="layout-dashboard" class="w-5 h-5"></i> Dashboard
            </a>
            <a href="products.php" class="flex items-center gap-3 px-4 py-3 text-slate-500 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-900 hover:text-slate-900 dark:hover:text-white rounded-xl transition-all">
                <i data-lucide="shopping-cart" class="w-5 h-5"></i> Products
            </a>
            <a href="tracking.php" class="flex items-center gap-3 px-4 py-3 text-slate-500 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-900 hover:text-slate-900 dark:hover:text-white rounded-xl transition-all">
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
    <main class="flex-1 flex flex-col min-w-0 h-full overflow-hidden">
        <!-- Top Navbar -->
        <header class="h-16 bg-white dark:bg-panel-dark border-b border-slate-200 dark:border-slate-800 px-6 flex items-center justify-between z-20">
            <div class="flex items-center gap-4">
                <button class="lg:hidden p-2 text-slate-500 hover:bg-slate-100 dark:hover:bg-slate-800 rounded-lg">
                    <i data-lucide="menu" class="w-6 h-6"></i>
                </button>
                <h2 class="text-lg font-semibold text-slate-900 dark:text-white hidden sm:block">Overview</h2>
            </div>

            <div class="flex items-center gap-4">
                <button onclick="toggleDarkMode()" class="p-2 text-slate-500 hover:bg-slate-100 dark:hover:bg-slate-800 rounded-lg transition-all">
                    <i data-lucide="moon" id="themeIcon" class="w-5 h-5"></i>
                </button>
                <div class="h-6 w-px bg-slate-200 dark:border-slate-800"></div>
                <div class="flex items-center gap-3 pl-2">
                    <div class="text-right hidden sm:block">
                        <p class="text-sm font-medium text-slate-900 dark:text-white"><?php echo htmlspecialchars($userName); ?></p>
                        <p class="text-[10px] text-slate-500 font-mono uppercase tracking-wider">Premium User</p>
                    </div>
                    <div class="w-9 h-9 bg-brand rounded-full flex items-center justify-center font-bold text-slate-900 border-2 border-slate-200 dark:border-slate-800 shadow-sm">
                        <?php echo $userInitial; ?>
                    </div>
                </div>
            </div>
        </header>

        <!-- Content Area -->
        <div class="flex-1 overflow-y-auto p-6 custom-scrollbar space-y-8">
            
            <!-- Welcome Header -->
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-bold tracking-tight">System Status</h1>
                    <p class="text-slate-500 dark:text-slate-400 text-sm mt-1">Real-time intelligence from your tracking engine.</p>
                </div>
                <div class="flex items-center gap-3">
                    <div class="flex items-center gap-2 px-3 py-1.5 bg-green-500/10 text-green-500 rounded-lg text-xs font-medium border border-green-500/20">
                        <span class="w-1.5 h-1.5 bg-green-500 rounded-full animate-pulse"></span>
                        Firecrawl API Active
                    </div>
                </div>
            </div>

            <!-- Stats Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="bg-white dark:bg-panel-dark p-6 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-sm">
                    <div class="flex items-center justify-between mb-4">
                        <div class="p-2 bg-brand/10 text-brand rounded-lg">
                            <i data-lucide="shopping-bag" class="w-5 h-5"></i>
                        </div>
                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Total</span>
                    </div>
                    <h3 class="text-3xl font-bold tracking-tight" id="stat-total-products">--</h3>
                    <p class="text-xs text-slate-500 mt-2">Products being tracked</p>
                </div>

                <div class="bg-white dark:bg-panel-dark p-6 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-sm">
                    <div class="flex items-center justify-between mb-4">
                        <div class="p-2 bg-blue-500/10 text-blue-500 rounded-lg">
                            <i data-lucide="bell" class="w-5 h-5"></i>
                        </div>
                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Active</span>
                    </div>
                    <h3 class="text-3xl font-bold tracking-tight" id="stat-active-alerts">--</h3>
                    <p class="text-xs text-slate-500 mt-2">Price drop alerts set</p>
                </div>

                <div class="bg-white dark:bg-panel-dark p-6 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-sm">
                    <div class="flex items-center justify-between mb-4">
                        <div class="p-2 bg-purple-500/10 text-purple-500 rounded-lg">
                            <i data-lucide="zap" class="w-5 h-5"></i>
                        </div>
                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Activity</span>
                    </div>
                    <h3 class="text-3xl font-bold tracking-tight" id="stat-scrapes-today">--</h3>
                    <p class="text-xs text-slate-500 mt-2">Scrapes performed today</p>
                </div>

                <div class="bg-white dark:bg-panel-dark p-6 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-sm">
                    <div class="flex items-center justify-between mb-4">
                        <div class="p-2 bg-orange-500/10 text-orange-500 rounded-lg">
                            <i data-lucide="globe" class="w-5 h-5"></i>
                        </div>
                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Primary</span>
                    </div>
                    <h3 class="text-3xl font-bold tracking-tight" id="stat-top-source">--</h3>
                    <p class="text-xs text-slate-500 mt-2">Most used data source</p>
                </div>
            </div>

            <!-- Scraper Input -->
            <div class="bg-slate-900 rounded-3xl p-8 border border-slate-800 shadow-2xl relative overflow-hidden group">
                <div class="absolute top-0 right-0 p-8 opacity-10 group-hover:opacity-20 transition-all pointer-events-none">
                    <i data-lucide="search" class="w-32 h-32 text-brand"></i>
                </div>
                <div class="relative z-10 max-w-2xl">
                    <h2 class="text-xl font-bold text-white mb-2">Initialize New Scrape</h2>
                    <p class="text-slate-400 text-sm mb-6">Paste any product URL from Jumia, Amazon, Konga, or AliExpress to start tracking intelligence.</p>
                    <div class="flex flex-col sm:flex-row gap-3">
                        <input type="url" id="scrapeUrl" placeholder="https://www.jumia.com.ng/..." class="flex-1 px-4 py-3.5 bg-slate-800 border border-slate-700 rounded-xl focus:outline-none focus:ring-2 focus:ring-brand text-white text-sm">
                        <button onclick="startScrape()" id="scrapeBtn" class="bg-brand text-slate-900 px-8 py-3.5 rounded-xl font-bold hover:bg-brand-dark transition-all flex items-center justify-center gap-2 whitespace-nowrap">
                            <i data-lucide="plus" class="w-5 h-5"></i> Scrape Intelligence
                        </button>
                    </div>
                </div>
            </div>

            <!-- Middle Section: Chart & Alerts -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Price Trend Chart -->
                <div class="lg:col-span-2 bg-white dark:bg-panel-dark rounded-2xl border border-slate-200 dark:border-slate-800 p-6">
                    <div class="flex items-center justify-between mb-6">
                        <div>
                            <h3 class="font-bold text-slate-900 dark:text-white">Global Price Index</h3>
                            <p class="text-xs text-slate-500">Market trends across all your products</p>
                        </div>
                        <select class="bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-lg px-3 py-1.5 text-xs focus:outline-none">
                            <option>Last 7 Days</option>
                            <option>Last 30 Days</option>
                        </select>
                    </div>
                    <div class="h-64">
                        <canvas id="priceTrendChart"></canvas>
                    </div>
                </div>

                <!-- Recent Activity -->
                <div class="bg-white dark:bg-panel-dark rounded-2xl border border-slate-200 dark:border-slate-800 p-6">
                    <h3 class="font-bold text-slate-900 dark:text-white mb-6">Recent Activity</h3>
                    <div class="space-y-6" id="activityList">
                        <!-- Loading placeholder -->
                        <div class="flex gap-4 animate-pulse">
                            <div class="w-10 h-10 bg-slate-100 dark:bg-slate-800 rounded-lg"></div>
                            <div class="flex-1 space-y-2">
                                <div class="h-3 bg-slate-100 dark:bg-slate-800 rounded w-3/4"></div>
                                <div class="h-2 bg-slate-100 dark:bg-slate-800 rounded w-1/2"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Products Grid -->
            <div class="space-y-6">
                <div class="flex items-center justify-between">
                    <h2 class="text-xl font-bold tracking-tight">Intelligence Feed</h2>
                    <a href="products.php" class="text-sm font-medium text-brand hover:underline">View all intelligence</a>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6" id="productsGrid">
                    <!-- Products will be loaded here -->
                </div>
            </div>

        </div>
    </main>

    <?php include '../includes/toast.php'; ?>

    <script>
        lucide.createIcons();

        // Theme Toggle
        function toggleDarkMode() {
            const html = document.documentElement;
            const icon = document.getElementById('themeIcon');
            if (html.classList.contains('dark')) {
                html.classList.remove('dark');
                icon.setAttribute('data-lucide', 'sun');
            } else {
                html.classList.add('dark');
                icon.setAttribute('data-lucide', 'moon');
            }
            lucide.createIcons();
        }

        // Fetch Analytics
        async function loadAnalytics() {
            try {
                const res = await fetch('../api/analytics.php');
                const data = await res.json();
                if (data.success) {
                    document.getElementById('stat-total-products').innerText = data.data.total_products;
                    document.getElementById('stat-active-alerts').innerText = data.data.active_alerts;
                    document.getElementById('stat-scrapes_today').innerText = data.data.scrapes_today;
                    document.getElementById('stat-top-source').innerText = data.data.top_source;
                }
            } catch (err) { console.error(err); }
        }

        // Fetch Products
        async function loadProducts() {
            try {
                const res = await fetch('../api/products.php');
                const data = await res.json();
                const grid = document.getElementById('productsGrid');
                const activity = document.getElementById('activityList');
                
                if (data.success) {
                    grid.innerHTML = '';
                    activity.innerHTML = '';

                    // Feed first 4 to grid
                    data.data.slice(0, 4).forEach(p => {
                        grid.innerHTML += `
                            <div class="bg-white dark:bg-panel-dark rounded-2xl border border-slate-200 dark:border-slate-800 overflow-hidden shadow-sm hover:shadow-xl transition-all group">
                                <div class="h-48 bg-slate-100 dark:bg-slate-900 relative overflow-hidden">
                                    <img src="${p.image || 'https://via.placeholder.com/300'}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                                    <div class="absolute top-3 left-3 px-2 py-1 bg-brand text-slate-900 text-[10px] font-bold uppercase rounded-lg shadow-sm">
                                        ${p.source}
                                    </div>
                                </div>
                                <div class="p-5">
                                    <h4 class="font-semibold text-slate-900 dark:text-white truncate mb-1" title="${p.name}">${p.name}</h4>
                                    <div class="flex items-end justify-between">
                                        <p class="text-lg font-bold text-brand">${p.price}</p>
                                        <button class="p-2 bg-slate-50 dark:bg-slate-800 text-slate-500 hover:text-brand rounded-lg transition-colors">
                                            <i data-lucide="plus" class="w-4 h-4"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        `;
                    });

                    // Feed first 5 to activity
                    data.data.slice(0, 5).forEach(p => {
                        activity.innerHTML += `
                            <div class="flex gap-4">
                                <div class="w-10 h-10 bg-slate-100 dark:bg-slate-900 rounded-lg flex items-center justify-center text-brand">
                                    <i data-lucide="database" class="w-5 h-5"></i>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-slate-900 dark:text-white truncate w-40">${p.name}</p>
                                    <p class="text-[10px] text-slate-500 uppercase font-mono">${p.source} • Just now</p>
                                </div>
                            </div>
                        `;
                    });
                    lucide.createIcons();
                }
            } catch (err) { console.error(err); }
        }

        // Start Scrape
        async function startScrape() {
            const url = document.getElementById('scrapeUrl').value;
            const btn = document.getElementById('scrapeBtn');
            if (!url) return showToast("Please paste a URL.", 'error');

            btn.disabled = true;
            btn.innerHTML = '<i data-lucide="loader-2" class="w-5 h-5 animate-spin"></i> Initializing...';
            lucide.createIcons();

            try {
                const res = await fetch('../api/scrape.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ url })
                });
                const data = await res.json();
                if (data.success) {
                    showToast(data.message, 'success');
                    document.getElementById('scrapeUrl').value = '';
                    loadAnalytics();
                    loadProducts();
                } else {
                    showToast(data.error || "Scrape failed.", 'error');
                }
            } catch (err) {
                showToast("Network error occurred.", 'error');
            } finally {
                btn.disabled = false;
                btn.innerHTML = '<i data-lucide="plus" class="w-5 h-5"></i> Scrape Intelligence';
                lucide.createIcons();
            }
        }

        // Initialize Chart
        function initChart() {
            const ctx = document.getElementById('priceTrendChart').getContext('2d');
            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
                    datasets: [{
                        label: 'Price Index',
                        data: [65, 59, 80, 81, 56, 55, 40],
                        borderColor: '#ccff00',
                        backgroundColor: 'rgba(204, 255, 0, 0.1)',
                        borderWidth: 3,
                        tension: 0.4,
                        fill: true,
                        pointRadius: 0
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        x: { display: false },
                        y: { 
                            display: false,
                            grid: { display: false }
                        }
                    }
                }
            });
        }

        window.onload = () => {
            loadAnalytics();
            loadProducts();
            initChart();
        }
    </script>
</body>
</html>
