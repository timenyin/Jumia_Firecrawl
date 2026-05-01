<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header('Location: ../index.php');
    exit;
}
$email = $_GET['email'] ?? '';
?>
<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - Firelytics</title>
    <meta name="description" content="Enter your reset code and choose a new password.">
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
        <div class="mb-8 text-center">
            <h1 class="text-2xl font-bold tracking-tight">Create New Password</h1>
            <p class="text-slate-500 dark:text-slate-400 mt-2 text-sm">Enter the 6-digit code sent to <br><span class="font-medium text-slate-900 dark:text-white"><?php echo htmlspecialchars($email); ?></span> and choose a new password.</p>
        </div>

        <form id="resetForm" class="space-y-5" novalidate>
            <input type="hidden" id="email" value="<?php echo htmlspecialchars($email); ?>">
            
            <div>
                <label class="block text-sm font-medium mb-2 text-slate-700 dark:text-slate-300">6-Digit Reset Code</label>
                <input type="text" id="code" maxlength="6" required class="w-full text-center text-2xl font-bold tracking-[0.5em] px-4 py-3 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl focus:outline-none focus:ring-2 focus:ring-brand transition-all font-mono" placeholder="000000">
                
                <div class="flex items-center justify-center gap-2 text-xs font-medium text-slate-500 mt-2" id="timerContainer">
                    <i data-lucide="clock" class="w-3.5 h-3.5"></i>
                    <span>Expires in: <span id="timer" class="text-slate-900 dark:text-white">01:00</span></span>
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium mb-2 text-slate-700 dark:text-slate-300">New Password</label>
                <input type="password" id="password" required minlength="8" class="w-full px-4 py-3 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl focus:outline-none focus:ring-2 focus:ring-brand transition-all text-sm font-mono tracking-widest placeholder:tracking-normal" placeholder="••••••••">
                <p class="text-xs text-brand mt-2 font-medium opacity-90">Minimum 8 characters required.</p>
            </div>
            
            <button type="submit" id="submitBtn" class="w-full bg-slate-900 dark:bg-white text-white dark:text-slate-900 py-3 rounded-xl font-bold hover:bg-slate-800 dark:hover:bg-slate-200 transition-colors flex justify-center items-center gap-2 mt-2">
                Update Password <i data-lucide="check-circle" class="w-4 h-4"></i>
            </button>
        </form>

        <p class="mt-8 text-center text-sm text-slate-500 dark:text-slate-400">
            Didn't get the code? <button id="resendBtn" class="font-medium text-brand hover:underline">Resend code</button>
        </p>
    </div>

    <script>
        lucide.createIcons();

        let timeLeft = 60;
        const timerEl = document.getElementById('timer');
        const timerContainer = document.getElementById('timerContainer');
        const resendBtn = document.getElementById('resendBtn');

        function startTimer() {
            timeLeft = 60;
            resendBtn.disabled = true;
            resendBtn.classList.add('opacity-50', 'cursor-not-allowed');
            timerContainer.classList.remove('hidden');
            
            const countdown = setInterval(() => {
                timeLeft--;
                const minutes = Math.floor(timeLeft / 60);
                const seconds = timeLeft % 60;
                timerEl.innerText = `${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;

                if (timeLeft <= 0) {
                    clearInterval(countdown);
                    resendBtn.disabled = false;
                    resendBtn.classList.remove('opacity-50', 'cursor-not-allowed');
                    timerContainer.classList.add('hidden');
                }
            }, 1000);
        }

        startTimer();

        resendBtn.addEventListener('click', async () => {
            const email = document.getElementById('email').value;
            try {
                const res = await fetch('../api/auth.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ action: 'forgot_password', email })
                });
                const data = await res.json();
                if (data.success) {
                    showToast("A new code has been sent to your email.", 'success');
                    document.getElementById('code').value = '';
                    document.getElementById('password').value = '';
                    startTimer();
                } else {
                    showToast(data.error || "Failed to resend code.", 'error');
                }
            } catch(e) {
                showToast("Network error occurred.", 'error');
            }
        });

        document.getElementById('resetForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            const btn = document.getElementById('submitBtn');
            const code = document.getElementById('code').value;
            const password = document.getElementById('password').value;
            const email = document.getElementById('email').value;

            if (password.length < 8) {
                showToast("Password must be at least 8 characters long.", 'error');
                return;
            }

            btn.disabled = true;
            btn.innerHTML = '<i data-lucide="loader-2" class="w-4 h-4 animate-spin"></i> Updating...';
            lucide.createIcons();


            try {
                const res = await fetch('../api/auth.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ action: 'reset_password', email, code, password })
                });
                const data = await res.json();

                if (data.success) {
                    showToast(data.message, 'success');
                    setTimeout(() => window.location.href = 'login.php', 3000);
                } else {
                    showToast(data.error, 'error');
                }
            } catch (err) {
                showToast("Network error occurred.", 'error');
            } finally {
                btn.disabled = false;
                btn.innerHTML = 'Update Password <i data-lucide="check-circle" class="w-4 h-4"></i>';
                lucide.createIcons();
            }
        });
    </script>
</body>
</html>
