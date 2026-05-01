<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header('Location: customer/dashboard.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fireflow — E-commerce Price Intelligence</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: { brand: { DEFAULT: '#ccff00', dark: '#b3e600' } },
                    fontFamily: { mono: ['ui-monospace', 'SFMono-Regular', 'Menlo', 'Monaco', 'Consolas', 'monospace'] }
                }
            }
        }
    </script>
</head>
<body class="bg-slate-950 text-white min-h-screen selection:bg-brand selection:text-slate-900">

    <nav class="p-6 flex items-center justify-between max-w-7xl mx-auto border-b border-white/5">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-brand rounded-xl flex items-center justify-center">
                <i data-lucide="flame" class="w-6 h-6 text-slate-900"></i>
            </div>
            <span class="text-xl font-bold tracking-tight">Fireflow</span>
        </div>
        <div class="flex items-center gap-6">
            <a href="auth/login.php" class="text-sm font-medium hover:text-brand transition-colors">Login</a>
            <a href="auth/register.php" class="bg-white text-slate-900 px-6 py-2 rounded-full text-sm font-bold hover:bg-brand transition-all">Get Started</a>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-6 py-24 text-center">
        <div class="inline-block px-4 py-1.5 bg-white/5 border border-white/10 rounded-full text-[10px] font-bold uppercase tracking-widest text-brand mb-8">
            Next-Gen Price Intelligence
        </div>
        <h1 class="text-6xl md:text-8xl font-bold tracking-tighter mb-8 bg-gradient-to-b from-white to-white/40 bg-clip-text text-transparent">
            Track. Analyze.<br>Predict Price Drops.
        </h1>
        <p class="text-slate-400 max-w-2xl mx-auto text-lg mb-12">
            The professional command center for e-commerce intelligence. Monitor Jumia, Amazon, Konga, and more with real-time scraping and instant price alerts.
        </p>
        <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
            <a href="auth/register.php" class="w-full sm:w-auto bg-brand text-slate-900 px-8 py-4 rounded-2xl font-bold text-lg hover:scale-105 transition-all shadow-2xl shadow-brand/20">
                Start Tracking Free
            </a>
            <a href="#features" class="w-full sm:w-auto bg-white/5 border border-white/10 px-8 py-4 rounded-2xl font-bold text-lg hover:bg-white/10 transition-all">
                See How It Works
            </a>
        </div>
    </main>

    <script>lucide.createIcons();</script>
</body>
</html>
