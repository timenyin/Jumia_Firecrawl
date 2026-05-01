<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header('Location: ../index.php');
    exit;
}
require_once __DIR__ . '/../src/GoogleAuthService.php';
$googleService = new GoogleAuthService();
$googleAuthUrl = $googleService->getAuthUrl();

$lastMethod = $_COOKIE['last_login_method'] ?? null;
?>
<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Firelytics</title>
    <meta name="description" content="Login to Fireflowto manage your e-commerce decision engine.">
    <link rel="icon" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 24 24%22 fill=%22none%22 stroke=%22currentColor%22 stroke-width=%222%22 stroke-linecap=%22round%22 stroke-linejoin=%22round%22><path d=%22M8.5 14.5A2.5 2.5 0 0 0 11 12c0-1.38-.5-2-1-3-1.072-2.143-.224-4.054 2-6 .5 2.5 2 4.9 4 6.5 2 1.6 3 3.5 3 5.5a7 7 0 1 1-14 0c0-1.153.433-2.294 1-3a2.5 2.5 0 0 0 2.5 2.5z%22/></svg>">
    <script src="https://cdn.tailwindcss.com"></script>
    <?php include '../includes/toast.php'; ?>
    <script src="https://unpkg.com/lucide@latest"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        brand: { DEFAULT: '#ccff00', dark: '#b3e600' },
                        panel: { light: '#ffffff', dark: '#1e293b' }
                    },
                    fontFamily: { mono: ['ui-monospace', 'SFMono-Regular', 'Menlo', 'Monaco', 'Consolas', "Liberation Mono", "Courier New", 'monospace'] }
                }
            }
        }
    </script>
</head>
<body class="bg-slate-50 dark:bg-slate-900 text-slate-900 dark:text-slate-100 min-h-screen flex items-center justify-center p-4">

    <div class="w-full max-w-md bg-white dark:bg-slate-800 rounded-2xl shadow-xl border border-slate-200 dark:border-slate-700 p-8">
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-12 h-12 bg-brand rounded-xl mb-4">
                <i data-lucide="flame" class="w-6 h-6 text-slate-900"></i>
            </div>
            <h1 class="text-2xl font-bold tracking-tight">Welcome Back</h1>
            <p class="text-slate-500 dark:text-slate-400 mt-2 text-sm">Sign in to your Fireflow decision engine.</p>
        </div>

        <form id="loginForm" class="space-y-5">
            
            <div>
                <label class="block text-sm font-medium mb-2 text-slate-700 dark:text-slate-300">Email Address</label>
                <input type="email" id="email" required class="w-full px-4 py-3 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl focus:outline-none focus:ring-2 focus:ring-brand transition-all text-sm">
            </div>
            
            <div>
                <div class="flex justify-between items-center mb-2">
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300">Password</label>
                    <a href="forgot-password.php" class="text-sm font-medium text-brand hover:underline">Forgot password?</a>
                </div>
                <input type="password" id="password" required class="w-full px-4 py-3 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl focus:outline-none focus:ring-2 focus:ring-brand transition-all text-sm font-mono tracking-widest placeholder:tracking-normal" placeholder="••••••••">
            </div>
            
            <button type="submit" id="submitBtn" class="w-full relative bg-slate-900 dark:bg-white text-white dark:text-slate-900 py-3 rounded-xl font-medium hover:bg-slate-800 dark:hover:bg-slate-200 transition-all flex justify-center items-center gap-2 <?php echo $lastMethod === 'email' ? 'ring-2 ring-brand/50 ring-offset-2 dark:ring-offset-slate-900' : ''; ?>">
                Sign In <i data-lucide="arrow-right" class="w-4 h-4"></i>
                <?php if ($lastMethod === 'email'): ?>
                    <span class="absolute -top-2.5 -right-2 px-2 py-0.5 bg-slate-900 dark:bg-slate-800 text-brand text-[10px] font-bold uppercase tracking-wider rounded-full border border-brand/50 shadow-lg z-10">Last used</span>
                <?php endif; ?>
            </button>
        </form>

        <div class="relative my-8">
            <div class="absolute inset-0 flex items-center">
                <div class="w-full border-t border-slate-200 dark:border-slate-700"></div>
            </div>
            <div class="relative flex justify-center text-sm">
                <span class="px-4 bg-white dark:bg-slate-800 text-slate-500 font-mono">OR</span>
            </div>
        </div>

        <a href="<?php echo $googleAuthUrl; ?>" class="w-full relative flex items-center justify-center gap-3 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 py-3 rounded-xl font-medium hover:bg-slate-50 dark:hover:bg-slate-800 transition-all group <?php echo $lastMethod === 'google' ? 'ring-2 ring-brand/50 ring-offset-2 dark:ring-offset-slate-900' : ''; ?>">
            <svg class="w-5 h-5" viewBox="0 0 24 24">
                <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/>
                <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/>
                <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" fill="#FBBC05"/>
                <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/>
            </svg>
            <span class="text-slate-700 dark:text-slate-300 group-hover:text-slate-900 dark:group-hover:text-white">Continue with Google</span>
            <?php if ($lastMethod === 'google'): ?>
                <span class="absolute -top-2.5 -right-2 px-2 py-0.5 bg-slate-900 dark:bg-slate-800 text-brand text-[10px] font-bold uppercase tracking-wider rounded-full border border-brand/50 shadow-lg z-10">Last used</span>
            <?php endif; ?>
        </a>

        <div class="mt-6 text-center text-sm text-slate-500 dark:text-slate-400">
            Don't have an account? <a href="register.php" class="font-medium text-slate-900 dark:text-white hover:underline">Create one</a>
        </div>
    </div>

    <script>
        lucide.createIcons();

        <?php if (isset($_SESSION['auth_error'])): ?>
            showToast("<?php echo addslashes($_SESSION['auth_error']); ?>", 'error');
            <?php unset($_SESSION['auth_error']); ?>
        <?php endif; ?>

        document.getElementById('loginForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            const btn = document.getElementById('submitBtn');
            const email = document.getElementById('email').value;
            const password = document.getElementById('password').value;

            btn.disabled = true;
            btn.innerHTML = '<i data-lucide="loader-2" class="w-4 h-4 animate-spin"></i> Authenticating...';
            lucide.createIcons();

            try {
                console.log("Sending login request...");
                const res = await fetch('../api/auth.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ action: 'login', email, password })
                });
                console.log("Response received:", res.status);
                const data = await res.json();
                console.log("Data received:", data);

                if (data.success) {
                    showToast("Login successful!", 'success');
                    setTimeout(() => window.location.href = '../index.php', 1000);
                } else {
                    console.warn("Login failed:", data.error);
                    showToast(data.error || "Login failed.", 'error');
                }
            } catch (err) {
                console.error("Fetch error:", err);
                showToast("Network error occurred.", 'error');
            } finally {
                btn.disabled = false;
                btn.innerHTML = 'Sign In <i data-lucide="arrow-right" class="w-4 h-4"></i>';
                lucide.createIcons();
            }
        });
    </script>
</body>
</html>
