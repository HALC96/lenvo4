<!-- JavaScript -->
<script>
    // Initialiser les icônes Lucide
    document.addEventListener('DOMContentLoaded', function() {
        if (typeof lucide !== 'undefined') {
            lucide.createIcons();
        }
        
        // Animation d'entrée pour les cartes de rendez-vous
        const appointmentCards = document.querySelectorAll('.appointment-card');
        appointmentCards.forEach((card, index) => {
            card.style.animationDelay = `${index * 0.1}s`;
        });
        
        // Animation des compteurs de statistiques
        animateCounters();
        
        // Gestion des tooltips
        initializeTooltips();
        
        // Auto-refresh des données (optionnel)
        initializeAutoRefresh();
        
        // Gestion des notifications en temps réel
        initializeNotifications();
        
        // Animations au scroll
        initializeScrollAnimations();
        
        // Gestion des raccourcis clavier
        initializeKeyboardShortcuts();
    });
    
    // Animation des compteurs
    function animateCounters() {
        const counters = document.querySelectorAll('.stat-number .text-4xl');
        
        const observerOptions = {
            threshold: 0.5,
            rootMargin: '0px 0px -50px 0px'
        };
        
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const target = parseInt(entry.target.textContent);
                    animateNumber(entry.target, 0, target, 1500);
                    observer.unobserve(entry.target);
                }
            });
        }, observerOptions);
        
        counters.forEach(counter => {
            observer.observe(counter);
        });
    }
    
    // Animation d'un nombre
    function animateNumber(element, start, end, duration) {
        let startTime = null;
        
        function step(currentTime) {
            if (startTime === null) startTime = currentTime;
            const progress = Math.min((currentTime - startTime) / duration, 1);
            const value = Math.floor(progress * (end - start) + start);
            element.textContent = value;
            
            if (progress < 1) {
                requestAnimationFrame(step);
            }
        }
        
        requestAnimationFrame(step);
    }
    
    // Initialisation des tooltips
    function initializeTooltips() {
        const tooltipElements = document.querySelectorAll('[data-tooltip]');
        
        tooltipElements.forEach(element => {
            element.addEventListener('mouseenter', function(e) {
                showTooltip(e.target, e.target.getAttribute('data-tooltip'));
            });
            
            element.addEventListener('mouseleave', function() {
                hideTooltip();
            });
        });
    }
    
    // Afficher tooltip
    function showTooltip(element, text) {
        const tooltip = document.createElement('div');
        tooltip.id = 'custom-tooltip';
        tooltip.className = 'absolute z-50 px-3 py-2 text-sm text-white bg-gray-900 rounded-lg shadow-lg';
        tooltip.textContent = text;
        
        document.body.appendChild(tooltip);
        
        const rect = element.getBoundingClientRect();
        tooltip.style.top = (rect.top - tooltip.offsetHeight - 10) + 'px';
        tooltip.style.left = (rect.left + rect.width / 2 - tooltip.offsetWidth / 2) + 'px';
    }
    
    // Masquer tooltip
    function hideTooltip() {
        const tooltip = document.getElementById('custom-tooltip');
        if (tooltip) {
            tooltip.remove();
        }
    }
    
    // Auto-refresh des données (toutes les 5 minutes)
    function initializeAutoRefresh() {
        const AUTO_REFRESH_INTERVAL = 5 * 60 * 1000; // 5 minutes
        
        setInterval(() => {
            // Vérifier s'il y a de nouveaux rendez-vous
            fetch('/api/praticien/dashboard/refresh', {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.hasNewAppointments) {
                    showNotification('Nouveau rendez-vous reçu!', 'info');
                }
                updateStatistics(data.stats);
            })
            .catch(error => {
                console.log('Auto-refresh error:', error);
            });
        }, AUTO_REFRESH_INTERVAL);
    }
    
    // Mise à jour des statistiques
    function updateStatistics(stats) {
        if (stats) {
            const todayElement = document.querySelector('[data-stat="today"]');
            const totalElement = document.querySelector('[data-stat="total"]');
            const activeElement = document.querySelector('[data-stat="active"]');
            
            if (todayElement && stats.todayAppointments !== undefined) {
                animateNumber(todayElement, parseInt(todayElement.textContent), stats.todayAppointments, 1000);
            }
            
            if (totalElement && stats.totalAppointments !== undefined) {
                animateNumber(totalElement, parseInt(totalElement.textContent), stats.totalAppointments, 1000);
            }
            
            if (activeElement && stats.activePatients !== undefined) {
                animateNumber(activeElement, parseInt(activeElement.textContent), stats.activePatients, 1000);
            }
        }
    }
    
    // Système de notifications
    function initializeNotifications() {
        // Vérifier les permissions de notification
        if ('Notification' in window && Notification.permission === 'default') {
            Notification.requestPermission();
        }
    }
    
    // Afficher une notification
    function showNotification(message, type = 'info') {
        const notification = document.createElement('div');
        notification.className = `fixed top-4 right-4 z-50 p-4 rounded-2xl shadow-xl transform transition-all duration-500 translate-x-full`;
        
        switch (type) {
            case 'success':
                notification.className += ' bg-gradient-to-r from-emerald-500 to-emerald-600 text-white';
                break;
            case 'error':
                notification.className += ' bg-gradient-to-r from-red-500 to-red-600 text-white';
                break;
            case 'warning':
                notification.className += ' bg-gradient-to-r from-amber-500 to-amber-600 text-white';
                break;
            default:
                notification.className += ' bg-gradient-to-r from-blue-500 to-blue-600 text-white';
        }
        
        notification.innerHTML = `
            <div class="flex items-center">
                <i data-lucide="${type === 'success' ? 'check-circle' : type === 'error' ? 'alert-circle' : type === 'warning' ? 'alert-triangle' : 'info'}" class="w-5 h-5 mr-2"></i>
                <span>${message}</span>
                <button onclick="this.parentElement.parentElement.remove()" class="ml-4 hover:bg-white/20 rounded-full p-1">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </button>
            </div>
        `;
        
        document.body.appendChild(notification);
        
        // Réinitialiser les icônes Lucide
        if (typeof lucide !== 'undefined') {
            lucide.createIcons();
        }
        
        // Animation d'entrée
        setTimeout(() => {
            notification.classList.remove('translate-x-full');
        }, 100);
        
        // Auto-suppression après 5 secondes
        setTimeout(() => {
            notification.classList.add('translate-x-full');
            setTimeout(() => {
                if (notification.parentElement) {
                    notification.remove();
                }
            }, 500);
        }, 5000);
    }
    
    // Animations au scroll
    function initializeScrollAnimations() {
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };
        
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.animationDelay = '0s';
                    entry.target.classList.add('animate-fadeInUp');
                }
            });
        }, observerOptions);
        
        // Observer les éléments à animer
        const animatedElements = document.querySelectorAll('.group, .quick-action-card');
        animatedElements.forEach(element => {
            observer.observe(element);
        });
    }
    
    // Raccourcis clavier
    function initializeKeyboardShortcuts() {
        document.addEventListener('keydown', function(e) {
            // Ctrl + R : Actualiser les données
            if (e.ctrlKey && e.key === 'r') {
                e.preventDefault();
                location.reload();
            }
            
            // Ctrl + N : Nouveau rendez-vous (si la route existe)
            if (e.ctrlKey && e.key === 'n') {
                e.preventDefault();
                const newAppointmentLink = document.querySelector('[href*="appointments/create"]');
                if (newAppointmentLink) {
                    window.location.href = newAppointmentLink.href;
                }
            }
            
            // Échap : Fermer les modales ou notifications
            if (e.key === 'Escape') {
                const notification = document.querySelector('.fixed.top-4.right-4');
                if (notification) {
                    notification.remove();
                }
            }
        });
    }
    
    // Fonction utilitaire pour débouncer les événements
    function debounce(func, wait) {
        let timeout;
        return function executedFunction(...args) {
            const later = () => {
                clearTimeout(timeout);
                func(...args);
            };
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
        };
    }
    
    // Gestion du responsive
    function handleResize() {
        const isMobile = window.innerWidth < 768;
        
        // Ajuster les animations pour mobile
        if (isMobile) {
            document.documentElement.style.setProperty('--animation-duration', '0.3s');
        } else {
            document.documentElement.style.setProperty('--animation-duration', '0.5s');
        }
    }
    
    // Écouter les changements de taille d'écran
    window.addEventListener('resize', debounce(handleResize, 250));
    
    // Performance monitoring
    if ('performance' in window) {
        window.addEventListener('load', () => {
            const perfData = performance.getEntriesByType('navigation')[0];
            console.log('Dashboard load time:', perfData.loadEventEnd - perfData.loadEventStart, 'ms');
        });
    }
    
    // Gestion des erreurs globales
    window.addEventListener('error', function(e) {
        console.error('Dashboard error:', e.error);
        showNotification('Une erreur est survenue', 'error');
    });
    
    // Exposer certaines fonctions globalement pour les tests
    window.dashboardUtils = {
        showNotification,
        animateCounters,
        updateStatistics
    };
</script>