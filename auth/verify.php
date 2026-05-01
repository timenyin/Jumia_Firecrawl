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
    <title>Verify Email - Firelytics</title>
    <meta name="description" content="Verify your Fireflowaccount email address.">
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
<body class="bg-slate-50 dark:bg-slate-900 text-slate-900 dark:text-slate-100 min-h-screen flex items-center justify-center p-4 font-sans">

    <div class="w-full max-w-md bg-white dark:bg-slate-800 rounded-2xl shadow-xl border border-slate-200 dark:border-slate-700 p-8 text-center">
        <div class="mb-8">
            <div class="inline-flex items-center justify-center w-16 h-16 bg-brand/10 text-brand rounded-full mb-4">
                <i data-lucide="mail-check" class="w-8 h-8"></i>
            </div>
            <h1 class="text-2xl font-bold tracking-tight">Verify Your Email</h1>
            <p class="text-slate-500 dark:text-slate-400 mt-2 text-sm">We've sent a 6-digit verification code to <br><span class="font-medium text-slate-900 dark:text-white"><?php echo htmlspecialchars($email); ?></span></p>
        </div>

        <form id="verifyForm" class="space-y-6">
            <input type="hidden" id="email" value="<?php echo htmlspecialchars($email); ?>">
            
            <div class="flex flex-col items-center gap-4">
                <input type="text" maxlength="6" id="code" required class="w-full text-center text-3xl font-bold tracking-[0.5em] px-4 py-4 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl focus:outline-none focus:ring-2 focus:ring-brand transition-all font-mono" placeholder="000000">
                
                <div class="flex items-center gap-2 text-sm font-medium text-slate-500 dark:text-slate-400" id="timerContainer">
                    <i data-lucide="clock" class="w-4 h-4"></i>
                    <span>Code expires in: <span id="timer" class="text-slate-900 dark:text-white font-mono">01:00</span></span>
                </div>
            </div>
            
            <button type="submit" id="submitBtn" class="w-full bg-slate-900 dark:bg-white text-white dark:text-slate-900 py-4 rounded-xl font-bold hover:bg-slate-800 dark:hover:bg-slate-200 transition-colors flex justify-center items-center gap-2">
                Verify Account <i data-lucide="shield-check" class="w-5 h-5"></i>
            </button>
        </form>

        <p class="mt-8 text-sm text-slate-500 dark:text-slate-400">
            Didn't receive the code? 
            <button id="resendBtn" disabled class="font-medium text-slate-400 cursor-not-allowed">Resend code</button>
        </p>
    </div>

    <script>
        lucide.createIcons();

        let timeLeft = 60;
        const timerEl = document.getElementById('timer');
        const resendBtn = document.getElementById('resendBtn');
        const timerContainer = document.getElementById('timerContainer');

        function startTimer() {
            timeLeft = 60;
            resendBtn.disabled = true;
            resendBtn.className = 'font-medium text-slate-400 cursor-not-allowed';
            timerContainer.classList.remove('hidden');
            
            const countdown = setInterval(() => {
                timeLeft--;
                const minutes = Math.floor(timeLeft / 60);
                const seconds = timeLeft % 60;
                timerEl.innerText = `${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;

                if (timeLeft <= 0) {
                    clearInterval(countdown);
                    resendBtn.disabled = false;
                    resendBtn.className = 'font-medium text-brand hover:underline cursor-pointer';
                    timerContainer.classList.add('hidden');
                }
            }, 1000);
        }

        startTimer();

        // Handle Resend
        resendBtn.addEventListener('click', async () => {
            const email = document.getElementById('email').value;
            resendBtn.disabled = true;


            try {
                const res = await fetch('../api/auth.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ action: 'resend_code', email })
                });
                const data = await res.json();

                if (data.success) {
                    showToast(data.message, 'success');
                    document.getElementById('code').value = '';
                    startTimer();
                } else {
                    showToast(data.error, 'error');
                    resendBtn.disabled = false;
                }
            } catch (err) {
                console.error(err);
                resendBtn.disabled = false;
            }
        });

        // Handle Verification
        document.getElementById('verifyForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            const btn = document.getElementById('submitBtn');
            const email = document.getElementById('email').value;
            const code = document.getElementById('code').value;

            btn.disabled = true;
            btn.innerHTML = '<i data-lucide="loader-2" class="w-4 h-4 animate-spin"></i> Verifying...';
            lucide.createIcons();

            try {
                const res = await fetch('../api/auth.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ action: 'verify_email', email, code })
                });
                const data = await res.json();

                if (data.success) {
                    showToast("Email verified successfully!", 'success');
                    setTimeout(() => window.location.href = '../index.php', 1000);
                } else {
                    showToast(data.error, 'error');
                }
            } catch (err) {
                showToast("Network error occurred.", 'error');
            } finally {
                btn.disabled = false;
                btn.innerHTML = 'Verify Account <i data-lucide="shield-check" class="w-5 h-5"></i>';
                lucide.createIcons();
            }
        });
    </script>
</body>
</html>
