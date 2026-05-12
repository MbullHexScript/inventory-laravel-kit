// Sidebar toggle mobile
const sidebar = document.getElementById('sidebar');
const toggle  = document.getElementById('sidebarToggle');
if (toggle && sidebar) {
    toggle.addEventListener('click', () => sidebar.classList.toggle('open'));
    document.addEventListener('click', (e) => {
        if (!sidebar.contains(e.target) && !toggle.contains(e.target)) {
            sidebar.classList.remove('open');
        }
    });
}

// Auto dismiss alerts after 5 seconds
document.querySelectorAll('.alert').forEach(el => {
    setTimeout(() => el.remove(), 5000);
});
