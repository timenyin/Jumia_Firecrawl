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
    <title>Products - Fireflow</title>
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
<body class="bg-slate-50 dark:bg-slate-950 text-slate-900 dark:text-slate-100 min-h-screen flex overflow-hidden">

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
            <a href="products.php" class="flex items-center gap-3 px-4 py-3 bg-brand text-slate-900 rounded-xl font-medium transition-all shadow-lg shadow-brand/20">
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
        <header class="h-16 bg-white dark:bg-panel-dark border-b border-slate-200 dark:border-slate-800 px-6 flex items-center justify-between">
            <h2 class="text-lg font-semibold text-slate-900 dark:text-white">Product Intelligence</h2>
            <div class="flex items-center gap-4">
                <input type="text" id="searchInput" onkeyup="filterProducts()" placeholder="Search products..." class="px-4 py-2 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-lg text-xs focus:outline-none focus:ring-2 focus:ring-brand w-64 hidden sm:block">
            </div>
        </header>

        <div class="flex-1 overflow-y-auto p-6 custom-scrollbar">
            <div class="bg-white dark:bg-panel-dark rounded-2xl border border-slate-200 dark:border-slate-800 overflow-hidden shadow-sm">
                <table class="w-full text-left">
                    <thead>
                        <tr class="border-b border-slate-100 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-900/50">
                            <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-slate-500">Product</th>
                            <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-slate-500">Source</th>
                            <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-slate-500">Current Price</th>
                            <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-slate-500">Status</th>
                            <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-slate-500 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="productsTableBody">
                        <!-- Products will be loaded here -->
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <?php include '../includes/toast.php'; ?>

    <script>
        lucide.createIcons();

        async function loadProducts() {
            try {
                const res = await fetch('../api/products.php');
                const data = await res.json();
                const tbody = document.getElementById('productsTableBody');
                
                if (data.success) {
                    tbody.innerHTML = '';
                    data.data.forEach(p => {
                        tbody.innerHTML += `
                            <tr class="border-b border-slate-100 dark:border-slate-800 hover:bg-slate-50 dark:hover:bg-slate-900/30 transition-colors">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-lg bg-slate-100 dark:bg-slate-900 overflow-hidden flex-shrink-0">
                                            <img src="${p.image || 'https://via.placeholder.com/100'}" class="w-full h-full object-cover">
                                        </div>
                                        <div class="min-w-0">
                                            <p class="text-sm font-semibold text-slate-900 dark:text-white truncate max-w-xs" title="${p.name}">${p.name}</p>
                                            <p class="text-[10px] text-slate-500 font-mono truncate">${p.url}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="px-2 py-1 bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-400 text-[10px] font-bold uppercase rounded-md border border-slate-200 dark:border-slate-700">
                                        ${p.source}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <p class="text-sm font-bold text-brand">${p.price}</p>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="flex items-center gap-1.5 text-[10px] font-bold uppercase text-green-500">
                                        <span class="w-1.5 h-1.5 bg-green-500 rounded-full"></span>
                                        Tracking
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <button onclick="viewHistory(${p.id})" class="p-2 text-slate-400 hover:text-brand transition-colors"><i data-lucide="line-chart" class="w-4 h-4"></i></button>
                                        <button onclick="setAlert(${p.id})" class="p-2 text-slate-400 hover:text-blue-500 transition-colors"><i data-lucide="bell" class="w-4 h-4"></i></button>
                                        <button onclick="deleteProduct(${p.id})" class="p-2 text-slate-400 hover:text-red-500 transition-colors"><i data-lucide="trash-2" class="w-4 h-4"></i></button>
                                    </div>
                                </td>
                            </tr>
                        `;
                    });
                    lucide.createIcons();
                }
            } catch (err) { console.error(err); }
        }

        function filterProducts() {
            const input = document.getElementById('searchInput');
            const filter = input.value.toLowerCase();
            const rows = document.querySelectorAll('#productsTableBody tr');
            rows.forEach(row => {
                const text = row.innerText.toLowerCase();
                row.style.display = text.includes(filter) ? '' : 'none';
            });
        }

        window.onload = loadProducts;
    </script>
</body>
</html>
