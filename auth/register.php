<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header('Location: ../index.php');
    exit;
}
require_once __DIR__ . '/../src/GoogleAuthService.php';
$googleService = new GoogleAuthService();
$googleAuthUrl = $googleService->getAuthUrl();
?>
<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Firelytics</title>
    <meta name="description" content="Create a Fireflowaccount to start tracking market prices.">
    <link rel="icon" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 24 24%22 fill=%22none%22 stroke=%22currentColor%22 stroke-width=%222%22 stroke-linecap=%22round%22 stroke-linejoin=%22round%22><path d=%22M8.5 14.5A2.5 2.5 0 0 0 11 12c0-1.38-.5-2-1-3-1.072-2.143-.224-4.054 2-6 .5 2.5 2 4.9 4 6.5 2 1.6 3 3.5 3 5.5a7 7 0 1 1-14 0c0-1.153.433-2.294 1-3a2.5 2.5 0 0 0 2.5 2.5z%22/></svg>">
    <script src="https://cdn.tailwindcss.com"></script>
    <?php include '../includes/toast.php'; ?>
    <script src="https://unpkg.com/lucide@latest"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: { brand: { DEFAULT: '#ccff00', dark: '#b3e600' } },
                    fontFamily: { mono: ['ui-monospace', 'SFMono-Regular', 'Menlo', 'Monaco', 'Consolas', "Liberation Mono", "Courier New", 'monospace'] }
                }
            }
        }
    </script>
</head>
<body class="bg-slate-50 dark:bg-slate-900 text-slate-900 dark:text-slate-100 min-h-screen flex items-center justify-center p-4">

    <div class="w-full max-w-md bg-white dark:bg-slate-800 rounded-2xl shadow-xl border border-slate-200 dark:border-slate-700 p-8">
        <div class="text-center mb-8">
            <h1 class="text-2xl font-bold tracking-tight">Create Account</h1>
            <p class="text-slate-500 dark:text-slate-400 mt-2 text-sm">Join Fireflow to start tracking markets.</p>
        </div>

        <form id="registerForm" class="space-y-5" novalidate>
            
            <div>
                <label class="block text-sm font-medium mb-2 text-slate-700 dark:text-slate-300">Full Name</label>
                <input type="text" id="name" required class="w-full px-4 py-3 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl focus:outline-none focus:ring-2 focus:ring-brand transition-all text-sm" placeholder="John Doe">
            </div>

            <div>
                <label class="block text-sm font-medium mb-2 text-slate-700 dark:text-slate-300">Email Address</label>
                <input type="email" id="email" required class="w-full px-4 py-3 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl focus:outline-none focus:ring-2 focus:ring-brand transition-all text-sm" placeholder="john@example.com">
            </div>
            
            <div>
                <label class="block text-sm font-medium mb-2 text-slate-700 dark:text-slate-300">Password</label>
                <input type="password" id="password" required minlength="8" class="w-full px-4 py-3 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl focus:outline-none focus:ring-2 focus:ring-brand transition-all text-sm font-mono tracking-widest placeholder:tracking-normal" placeholder="••••••••">
                <p class="text-xs text-brand mt-2 font-medium opacity-90">Minimum 8 characters required.</p>
            </div>
            
            <button type="submit" id="submitBtn" class="w-full bg-brand text-slate-900 py-3 rounded-xl font-bold hover:bg-brand-dark transition-colors flex justify-center items-center gap-2 mt-2">
                Create Account <i data-lucide="user-plus" class="w-4 h-4"></i>
            </button>
        </form>

        <div class="relative my-8">
            <div class="absolute inset-0 flex items-center">
                <div class="w-full border-t border-slate-200 dark:border-slate-700"></div>
            </div>
            <div class="relative flex justify-center text-sm">
                <span class="px-4 bg-white dark:bg-slate-800 text-slate-500 font-mono text-xs">OR CONTINUE WITH</span>
            </div>
        </div>

        <a href="<?php echo $googleAuthUrl; ?>" class="w-full flex items-center justify-center gap-3 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 py-3 rounded-xl font-medium hover:bg-slate-50 dark:hover:bg-slate-800 transition-all group">
            <svg class="w-5 h-5" viewBox="0 0 24 24">
                <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/>
                <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/>
                <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" fill="#FBBC05"/>
                <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/>
            </svg>
            <span class="text-slate-700 dark:text-slate-300 group-hover:text-slate-900 dark:group-hover:text-white">Google Account</span>
        </a>

        <div class="mt-6 text-center text-sm text-slate-500 dark:text-slate-400">
            Already have an account? <a href="login.php" class="font-medium text-slate-900 dark:text-white hover:underline">Log in here</a>
        </div>
    </div>

    <script>
        lucide.createIcons();

        document.getElementById('registerForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            const btn = document.getElementById('submitBtn');
            const name = document.getElementById('name').value;
            const email = document.getElementById('email').value;
            const password = document.getElementById('password').value;

            if (password.length < 8) {
                showToast("Password must be at least 8 characters long.", 'error');
                return;
            }

            btn.disabled = true;
            btn.innerHTML = '<i data-lucide="loader-2" class="w-4 h-4 animate-spin"></i> Processing...';
            lucide.createIcons();

            try {
                const res = await fetch('../api/auth.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ action: 'register', name, email, password })
                });
                const data = await res.json();

                if (data.success) {
                    showToast(data.message, 'success');
                    setTimeout(() => {
                        window.location.href = 'verify.php?email=' + encodeURIComponent(email);
                    }, 1500);
                } else {
                    showToast(data.error || "Registration failed.", 'error');
                }
            } catch (err) {
                showToast("Network error occurred.", 'error');
            } finally {
                btn.disabled = false;
                btn.innerHTML = 'Create Account <i data-lucide="user-plus" class="w-4 h-4"></i>';
                lucide.createIcons();
            }
        });
    </script>
</body>
</html>
