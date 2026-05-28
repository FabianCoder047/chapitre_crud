// ============================================================
//  CRUD PHP - JavaScript utilitaire
// ============================================================

// Mise en évidence du lien actif dans la navigation
document.addEventListener('DOMContentLoaded', function () {
    const links = document.querySelectorAll('nav a');
    const currentPath = window.location.pathname;

    links.forEach(link => {
        if (currentPath.includes(link.getAttribute('href'))) {
            link.style.background = 'rgba(255,255,255,0.25)';
            link.style.color = '#fff';
        }
    });

    // Disparition automatique des alertes après 4 secondes
    const alerts = document.querySelectorAll('.alert-success');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.transition = 'opacity .5s';
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 500);
        }, 4000);
    });
});
