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
    <title>Price Alerts - Fireflow</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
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

    <!-- Sidebar -->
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
            <a href="tracking.php" class="flex items-center gap-3 px-4 py-3 text-slate-500 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-900 hover:text-slate-900 dark:hover:text-white rounded-xl transition-all">
                <i data-lucide="trending-up" class="w-5 h-5"></i> Tracking
            </a>
            <a href="alerts.php" class="flex items-center gap-3 px-4 py-3 bg-brand text-slate-900 rounded-xl font-medium transition-all shadow-lg shadow-brand/20">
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
        <h1 class="text-2xl font-bold tracking-tight">Price Drop Alerts</h1>

        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6" id="alertsGrid">
            <!-- Alerts will be loaded here -->
        </div>
    </main>

    <?php include '../includes/toast.php'; ?>

    <script>
        lucide.createIcons();

        async function loadAlerts() {
            try {
                const res = await fetch('../api/alerts.php');
                const data = await res.json();
                const grid = document.getElementById('alertsGrid');
                
                if (data.success) {
                    grid.innerHTML = '';
                    if (data.data.length === 0) {
                        grid.innerHTML = '<div class="col-span-full p-12 text-center text-slate-500">No active alerts. Start tracking products to set alerts.</div>';
                    }
                    data.data.forEach(a => {
                        grid.innerHTML += `
                            <div class="bg-white dark:bg-panel-dark rounded-2xl border border-slate-200 dark:border-slate-800 p-6 shadow-sm">
                                <div class="flex items-center gap-4 mb-4">
                                    <div class="w-12 h-12 bg-slate-100 dark:bg-slate-900 rounded-xl overflow-hidden">
                                        <img src="${a.product_image}" class="w-full h-full object-cover">
                                    </div>
                                    <div class="min-w-0">
                                        <h4 class="font-bold text-sm truncate w-40">${a.product_name}</h4>
                                        <p class="text-[10px] text-slate-500 uppercase font-mono tracking-widest">Active Alert</p>
                                    </div>
                                </div>
                                <div class="space-y-4">
                                    <div class="flex items-center justify-between p-3 bg-slate-50 dark:bg-slate-900 rounded-xl border border-slate-100 dark:border-slate-800">
                                        <div>
                                            <p class="text-[10px] text-slate-400 uppercase font-bold tracking-wider">Target Price</p>
                                            <p class="text-lg font-bold text-brand">${a.target_price}</p>
                                        </div>
                                        <div class="text-right">
                                            <p class="text-[10px] text-slate-400 uppercase font-bold tracking-wider">Current</p>
                                            <p class="text-sm font-semibold text-slate-600 dark:text-slate-300">${a.current_price}</p>
                                        </div>
                                    </div>
                                    <button onclick="deleteAlert(${a.id})" class="w-full py-2.5 text-red-500 bg-red-500/5 hover:bg-red-500/10 border border-red-500/20 rounded-xl text-xs font-bold uppercase tracking-wider transition-all">
                                        Cancel Alert
                                    </button>
                                </div>
                            </div>
                        `;
                    });
                    lucide.createIcons();
                }
            } catch (err) { console.error(err); }
        }

        async function deleteAlert(id) {
            if (!confirm("Are you sure you want to cancel this alert?")) return;
            try {
                const res = await fetch('../api/alerts.php', {
                    method: 'DELETE',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ alert_id: id })
                });
                const data = await res.json();
                if (data.success) {
                    showToast("Alert cancelled.", 'info');
                    loadAlerts();
                }
            } catch (err) { console.error(err); }
        }

        window.onload = loadAlerts;
    </script>
</body>
</html>
