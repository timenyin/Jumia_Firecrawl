<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header('Location: ../index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password - Firelytics</title>
    <meta name="description" content="Reset your Fireflowaccount password.">
    <link rel="icon" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 24 24%22 fill=%22none%22 stroke=%22currentColor%22 stroke-width=%222%22 stroke-linecap=%22round%22 stroke-linejoin=%22round%22><path d=%22M8.5 14.5A2.5 2.5 0 0 0 11 12c0-1.38-.5-2-1-3-1.072-2.143-.224-4.054 2-6 .5 2.5 2 4.9 4 6.5 2 1.6 3 3.5 3 5.5a7 7 0 1 1-14 0c0-1.153.433-2.294 1-3a2.5 2.5 0 0 0 2.5 2.5z%22/></svg>">
    <script src="https://cdn.tailwindcss.com"></script>
    <?php include '../includes/toast.php'; ?>
    <script src="https://unpkg.com/lucide@latest"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: { brand: { DEFAULT: '#ccff00', dark: '#b3e600' } }
                }
            }
        }
    </script>
</head>
<body class="bg-slate-50 dark:bg-slate-900 text-slate-900 dark:text-slate-100 min-h-screen flex items-center justify-center p-4">

    <div class="w-full max-w-md bg-white dark:bg-slate-800 rounded-2xl shadow-xl border border-slate-200 dark:border-slate-700 p-8">
        <div class="mb-8">
            <a href="login.php" class="inline-flex items-center text-sm font-medium text-slate-500 hover:text-slate-900 dark:hover:text-white transition-colors mb-4">
                <i data-lucide="arrow-left" class="w-4 h-4 mr-1"></i> Back to login
            </a>
            <h1 class="text-2xl font-bold tracking-tight">Reset Password</h1>
            <p class="text-slate-500 dark:text-slate-400 mt-2 text-sm">Enter your email address and we'll send you a link to reset your password securely.</p>
        </div>

        <form id="forgotForm" class="space-y-5">
            
            <div>
                <label class="block text-sm font-medium mb-2 text-slate-700 dark:text-slate-300">Email Address</label>
                <input type="email" id="email" required class="w-full px-4 py-3 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl focus:outline-none focus:ring-2 focus:ring-brand transition-all text-sm" placeholder="john@example.com">
            </div>
            
            <button type="submit" id="submitBtn" class="w-full bg-slate-900 dark:bg-white text-white dark:text-slate-900 py-3 rounded-xl font-medium hover:bg-slate-800 dark:hover:bg-slate-200 transition-colors flex justify-center items-center gap-2 mt-2">
                Send Reset Link <i data-lucide="mail" class="w-4 h-4"></i>
            </button>
        </form>
    </div>

    <script>
        lucide.createIcons();

        document.getElementById('forgotForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            const btn = document.getElementById('submitBtn');
            const email = document.getElementById('email').value;

            btn.disabled = true;
            btn.innerHTML = '<i data-lucide="loader-2" class="w-4 h-4 animate-spin"></i> Sending...';
            lucide.createIcons();
            

            try {
                const res = await fetch('../api/auth.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ action: 'forgot_password', email })
                });
                const data = await res.json();

                if (data.success) {
                    showToast(data.message, 'success');
                    setTimeout(() => {
                        window.location.href = 'reset-password.php?email=' + encodeURIComponent(email);
                    }, 2000);
                } else {
                    showToast(data.error || "Request failed.", 'error');
                }
            } catch (err) {
                showToast("Network error occurred.", 'error');
            } finally {
                btn.disabled = false;
                btn.innerHTML = 'Send Reset Link <i data-lucide="mail" class="w-4 h-4"></i>';
                lucide.createIcons();
            }
        });
    </script>
</body>
</html>
