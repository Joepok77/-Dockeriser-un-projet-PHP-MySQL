/**
 * TaskManager - Main JavaScript
 */

document.addEventListener('DOMContentLoaded', () => {
    initAlertDismiss();
    initDeleteConfirmation();
});

/**
 * Auto-dismiss alerts after 5 seconds
 */
function initAlertDismiss() {
    const alerts = document.querySelectorAll('.alert');

    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.transition = 'opacity 0.3s ease';
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 300);
        }, 5000);
    });
}

/**
 * Confirmation dialog for delete actions
 */
function initDeleteConfirmation() {
    const deleteForms = document.querySelectorAll('form[action*="/delete"]');

    deleteForms.forEach(form => {
        form.addEventListener('submit', (e) => {
            if (!confirm('Voulez-vous vraiment supprimer cette tâche ?')) {
                e.preventDefault();
            }
        });
    });
}
