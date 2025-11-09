<!-- JavaScript -->
<script>
    // Initialiser les icônes Lucide
    document.addEventListener('DOMContentLoaded', function() {
        if (typeof lucide !== 'undefined') {
            lucide.createIcons();
        }
        
        // Animation d'entrée pour les cartes d'articles
        const articleCards = document.querySelectorAll('.article-card');
        articleCards.forEach((card, index) => {
            card.style.animationDelay = `${index * 0.1}s`;
            card.classList.add('article-card');
        });
        
        // Auto-submit du formulaire de filtres (optionnel)
        const filterSelects = document.querySelectorAll('#category, #status, #has_comments, #sort');
        filterSelects.forEach(select => {
            select.addEventListener('change', function() {
                // Optionnel : auto-submit le formulaire quand on change un filtre
                // this.form.submit();
            });
        });
        
        // Animation pour les statistiques au scroll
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
        
        // Observer les cartes de statistiques
        const statCards = document.querySelectorAll('.group');
        statCards.forEach(card => {
            observer.observe(card);
        });
        
        // Animation hover pour les boutons d'action
        const actionButtons = document.querySelectorAll('[data-lucide]');
        actionButtons.forEach(button => {
            const parent = button.closest('a, button');
            if (parent) {
                parent.addEventListener('mouseenter', function() {
                    button.style.transform = 'scale(1.1) rotate(5deg)';
                    button.style.transition = 'transform 0.3s ease';
                });
                
                parent.addEventListener('mouseleave', function() {
                    button.style.transform = 'scale(1) rotate(0deg)';
                });
            }
        });
        
        // Tooltip simple pour les icônes
        const tooltips = {
            'edit-2': 'Modifier l\'article',
            'trash-2': 'Supprimer l\'article',
            'message-circle': 'Voir les commentaires',
            'check-circle': 'Article publié',
            'edit': 'Article en brouillon',
            'plus-circle': 'Créer un nouvel article',
            'folder-plus': 'Créer une nouvelle catégorie',
            'filter': 'Appliquer les filtres',
            'x': 'Réinitialiser les filtres'
        };
        
        Object.keys(tooltips).forEach(iconName => {
            const icons = document.querySelectorAll(`[data-lucide="${iconName}"]`);
            icons.forEach(icon => {
                const parent = icon.closest('a, button, span');
                if (parent && !parent.title) {
                    parent.title = tooltips[iconName];
                }
            });
        });
        
        // Smooth scroll pour les ancres
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
        
        // Préchargement des images pour de meilleures performances
        const images = document.querySelectorAll('img[src]');
        images.forEach(img => {
            if (!img.complete) {
                const imageLoader = new Image();
                imageLoader.src = img.src;
                imageLoader.onload = () => {
                    img.style.opacity = '1';
                };
                img.style.opacity = '0.7';
                img.style.transition = 'opacity 0.3s ease';
            }
        });
        
        // Animation des compteurs dans les statistiques
        const animateCounters = () => {
            const counters = document.querySelectorAll('.text-3xl.font-bold');
            counters.forEach(counter => {
                const target = parseInt(counter.textContent);
                if (target && !isNaN(target)) {
                    let current = 0;
                    const increment = target / 50;
                    const timer = setInterval(() => {
                        current += increment;
                        if (current >= target) {
                            current = target;
                            clearInterval(timer);
                        }
                        counter.textContent = Math.floor(current);
                    }, 30);
                }
            });
        };
        
        // Démarrer l'animation des compteurs après un court délai
        setTimeout(animateCounters, 500);
        
        // Fonction pour confirmer la suppression
        window.confirmDelete = function(articleTitle) {
            return confirm(`Êtes-vous sûr de vouloir supprimer l'article "${articleTitle}" ?\n\nCette action est irréversible.`);
        };
        
        // Gestion des notifications toast (si implémentées)
        const showToast = (message, type = 'success') => {
            // Création d'une notification toast moderne
            const toast = document.createElement('div');
            toast.className = `fixed top-4 right-4 z-50 p-4 rounded-2xl shadow-xl transform transition-all duration-500 translate-x-full`;
            
            if (type === 'success') {
                toast.className += ' bg-gradient-to-r from-emerald-500 to-emerald-600 text-white';
            } else if (type === 'error') {
                toast.className += ' bg-gradient-to-r from-red-500 to-red-600 text-white';
            }
            
            toast.innerHTML = `
                <div class="flex items-center">
                    <i data-lucide="${type === 'success' ? 'check-circle' : 'alert-circle'}" class="w-5 h-5 mr-2"></i>
                    <span>${message}</span>
                </div>
            `;
            
            document.body.appendChild(toast);
            
            // Animation d'entrée
            setTimeout(() => {
                toast.classList.remove('translate-x-full');
            }, 100);
            
            // Auto-suppression après 3 secondes
            setTimeout(() => {
                toast.classList.add('translate-x-full');
                setTimeout(() => {
                    document.body.removeChild(toast);
                }, 500);
            }, 3000);
            
            // Réinitialiser les icônes Lucide pour le toast
            if (typeof lucide !== 'undefined') {
                lucide.createIcons();
            }
        };
        
        // Exposer la fonction showToast globalement
        window.showToast = showToast;
    });
    
    // Fonction utilitaire pour débouncer la recherche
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
    
    // Recherche en temps réel (optionnel)
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('search');
        if (searchInput) {
            const debouncedSearch = debounce(() => {
                // Optionnel : implémentation de la recherche en temps réel
                // Vous pouvez décommenter la ligne suivante pour activer l'auto-submit
                // searchInput.form.submit();
            }, 500);
            
            searchInput.addEventListener('input', debouncedSearch);
            
            // Animation du placeholder
            const placeholders = [
                'Rechercher par titre...',
                'Rechercher par contenu...',
                'Rechercher par auteur...',
                'Tapez votre recherche...'
            ];
            
            let placeholderIndex = 0;
            setInterval(() => {
                if (searchInput.value === '') {
                    searchInput.placeholder = placeholders[placeholderIndex];
                    placeholderIndex = (placeholderIndex + 1) % placeholders.length;
                }
            }, 3000);
        }
    });
    
    // Performance monitoring (optionnel)
    if ('performance' in window) {
        window.addEventListener('load', () => {
            const perfData = performance.getEntriesByType('navigation')[0];
            console.log('Page load time:', perfData.loadEventEnd - perfData.loadEventStart, 'ms');
        });
    }
</script>