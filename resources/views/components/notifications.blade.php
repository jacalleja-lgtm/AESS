<!-- resources/views/components/notifications.blade.php -->

<!-- NOTIFICATIONS PANEL -->
<div id="notificationsPanel" class="fixed top-0 right-0 h-screen w-80 bg-white shadow-lg transform translate-x-full transition-transform z-50 flex flex-col">
    <!-- Header -->
    <div class="flex items-center justify-between px-6 py-4 border-b border-gray-200">
        <h2 class="text-lg font-semibold text-[#0B6623]">Notifications</h2>
        <button id="closeNotifications" class="p-2 rounded-full hover:bg-gray-100 transition">
            <i data-feather="x" class="w-5 h-5 text-gray-600"></i>
        </button>
    </div>

    <!-- List -->
    <div id="notificationsList" class="flex-1 overflow-y-auto p-4 space-y-3 scroll-smooth">
        <!-- Notifications injected dynamically -->
    </div>
</div>

<!-- Scripts -->
<script>
    feather.replace();

    const notificationsPanel = document.getElementById('notificationsPanel');
    const notificationsList = document.getElementById('notificationsList');

    // Close panel
    document.getElementById('closeNotifications').addEventListener('click', () => {
        notificationsPanel.classList.add('translate-x-full');
    });

    // Function to add notification
    function addNotification(title, message, icon='bell', color='green') {
        const notification = document.createElement('div');
        notification.className = `flex items-start gap-3 p-3 rounded-xl bg-${color}-50 shadow-sm hover:shadow-md transition`;
        notification.innerHTML = `
            <i data-feather="${icon}" class="w-5 h-5 text-${color}-600 mt-1"></i>
            <div>
                <p class="text-sm text-gray-700 font-semibold">${title}</p>
                <p class="text-xs text-gray-500">${message}</p>
            </div>
        `;
        notificationsList.prepend(notification);
        feather.replace();

        // Keep only last 10 notifications
        while(notificationsList.children.length > 10) {
            notificationsList.removeChild(notificationsList.lastChild);
        }

        // Auto remove after 15s
        setTimeout(() => {
            notification.remove();
        }, 15000);
    }

    // Real-time Laravel Echo listener (Pusher)
    if (window.Echo) {
        window.Echo.channel('applicants')
            .listen('ApplicantCreated', e => addNotification('New Applicant', `${e.name} submitted an application.`, 'user-plus', 'green'))
            .listen('ApplicantApproved', e => addNotification('Application Approved', `${e.name} has been approved.`, 'check-circle', 'blue'))
            .listen('ApplicantRejected', e => addNotification('Application Rejected', `${e.name} has been rejected.`, 'x-circle', 'red'));
    }

    // Example function for AJAX-triggered notifications
    function showToastNotification(message, type='success') {
        const colors = {success:'bg-green-500 text-white', error:'bg-red-500 text-white'};
        const toast = document.createElement('div');
        toast.className = `${colors[type]} px-5 py-3 rounded-lg shadow-lg flex justify-between items-center animate-slideIn`;
        toast.innerHTML = `<span>${message}</span><button class="ml-4 font-bold">&times;</button>`;
        toast.querySelector('button').addEventListener('click', ()=>toast.remove());
        document.body.appendChild(toast);

        setTimeout(() => {
            toast.classList.add('animate-slideOut');
            toast.addEventListener('animationend', ()=>toast.remove());
        }, 5000);
    }
</script>

<!-- Styles for slide-in/out animations -->
<style>
    @keyframes slideIn {
        0% { transform: translateX(100%); opacity: 0; }
        100% { transform: translateX(0); opacity: 1; }
    }
    @keyframes slideOut {
        0% { transform: translateX(0); opacity: 1; }
        100% { transform: translateX(100%); opacity: 0; }
    }
    .animate-slideIn { animation: slideIn 0.3s ease-out forwards; }
    .animate-slideOut { animation: slideOut 0.3s ease-in forwards; }
    #notificationsList { scroll-behavior: smooth; }
</style>
