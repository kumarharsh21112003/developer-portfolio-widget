/**
 * Developer Portfolio Widget - JavaScript
 * 
 * @package Developer_Portfolio_Widget
 * @version 1.0.0
 */

(function($) {
    'use strict';

    /**
     * Portfolio Widget Class
     */
    class PortfolioWidget {
        constructor(container) {
            this.container = container;
            this.github = container.dataset.github;
            this.statsContainer = container.querySelector('.dpw-stats');
            
            if (this.github && this.statsContainer) {
                this.init();
            }
        }

        /**
         * Initialize widget
         */
        init() {
            this.addLoadingState();
            this.fetchGitHubStats();
        }

        /**
         * Add loading state
         */
        addLoadingState() {
            this.statsContainer.classList.add('dpw-loading');
        }

        /**
         * Remove loading state
         */
        removeLoadingState() {
            this.statsContainer.classList.remove('dpw-loading');
        }

        /**
         * Fetch GitHub user stats
         */
        async fetchGitHubStats() {
            try {
                const response = await fetch(`https://api.github.com/users/${this.github}`);
                
                if (!response.ok) {
                    throw new Error('GitHub API error');
                }

                const data = await response.json();
                this.updateStats(data);
            } catch (error) {
                console.error('Error fetching GitHub stats:', error);
                this.handleError();
            } finally {
                this.removeLoadingState();
            }
        }

        /**
         * Update stats display
         */
        updateStats(data) {
            const statsMap = {
                'repos': data.public_repos || 0,
                'followers': data.followers || 0,
                'following': data.following || 0
            };

            Object.entries(statsMap).forEach(([stat, value]) => {
                const element = this.statsContainer.querySelector(`[data-stat="${stat}"]`);
                if (element) {
                    this.animateNumber(element, value);
                }
            });
        }

        /**
         * Animate number counting
         */
        animateNumber(element, target) {
            const duration = 1000;
            const start = 0;
            const startTime = performance.now();

            const animate = (currentTime) => {
                const elapsed = currentTime - startTime;
                const progress = Math.min(elapsed / duration, 1);
                
                // Easing function
                const easeOutQuart = 1 - Math.pow(1 - progress, 4);
                const current = Math.floor(start + (target - start) * easeOutQuart);
                
                element.textContent = this.formatNumber(current);

                if (progress < 1) {
                    requestAnimationFrame(animate);
                }
            };

            requestAnimationFrame(animate);
        }

        /**
         * Format large numbers
         */
        formatNumber(num) {
            if (num >= 1000000) {
                return (num / 1000000).toFixed(1) + 'M';
            }
            if (num >= 1000) {
                return (num / 1000).toFixed(1) + 'K';
            }
            return num.toString();
        }

        /**
         * Handle API error
         */
        handleError() {
            const statValues = this.statsContainer.querySelectorAll('.dpw-stat-value');
            statValues.forEach(el => {
                el.textContent = '0';
            });
        }
    }

    /**
     * Initialize all widgets on page
     */
    function initWidgets() {
        const containers = document.querySelectorAll('.dpw-container');
        containers.forEach(container => {
            new PortfolioWidget(container);
        });
    }

    // Initialize when DOM is ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initWidgets);
    } else {
        initWidgets();
    }

    // Export for external use
    window.PortfolioWidget = PortfolioWidget;

})(jQuery);
