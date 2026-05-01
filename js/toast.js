function showToast(message, type = 'success') {
    // Remove existing toast if any
    const existingToast = document.getElementById('firelytics-toast');
    if (existingToast) existingToast.remove();

    const toast = document.createElement('div');
    toast.id = 'firelytics-toast';
    
    // Type-specific styling
    let bgClass, borderClass, textClass, icon;
    
    switch(type) {
        case 'success':
            bgClass = 'bg-emerald-50 dark:bg-emerald-900/30';
            borderClass = 'border-emerald-200 dark:border-emerald-800';
            textClass = 'text-emerald-800 dark:text-emerald-400';
            icon = 'check-circle';
            break;
        case 'error':
        case 'danger':
        case 'rejection':
            bgClass = 'bg-red-50 dark:bg-red-900/30';
            borderClass = 'border-red-200 dark:border-red-800';
            textClass = 'text-red-800 dark:text-red-400';
            icon = 'alert-circle';
            break;
        case 'warning':
            bgClass = 'bg-amber-50 dark:bg-amber-900/30';
            borderClass = 'border-amber-200 dark:border-amber-800';
            textClass = 'text-amber-800 dark:text-amber-400';
            icon = 'alert-triangle';
            break;
        case 'info':
            bgClass = 'bg-blue-50 dark:bg-blue-900/30';
            borderClass = 'border-blue-200 dark:border-blue-800';
            textClass = 'text-blue-800 dark:text-blue-400';
            icon = 'info';
            break;
        default:
            bgClass = 'bg-slate-50 dark:bg-slate-900/30';
            borderClass = 'border-slate-200 dark:border-slate-800';
            textClass = 'text-slate-800 dark:text-slate-400';
            icon = 'bell';
    }

    toast.className = `fixed top-6 right-6 z-[100] flex items-center gap-3 px-6 py-4 rounded-2xl shadow-2xl border transition-all duration-500 transform translate-x-full opacity-0 ${bgClass} ${borderClass} ${textClass}`;

    toast.innerHTML = `
        <i data-lucide="${icon}" class="w-5 h-5"></i>
        <p class="font-bold tracking-tight text-sm">${message}</p>
    `;

    document.body.appendChild(toast);
    lucide.createIcons();

    // Trigger animation
    setTimeout(() => {
        toast.classList.remove('translate-x-full', 'opacity-0');
    }, 10);

    // Auto remove
    setTimeout(() => {
        toast.classList.add('translate-x-full', 'opacity-0');
        setTimeout(() => toast.remove(), 500);
    }, 5000);
}
