<script>
    (function () {
        if (window.__onyamAdminMotionBound) {
            return;
        }
        window.__onyamAdminMotionBound = true;

        function ensureScrollProgressBar() {
            const topbar = document.querySelector('.fi-topbar');
            if (!topbar) return null;

            let bar = document.getElementById('admin-scroll-progress');
            if (!bar) {
                bar = document.createElement('div');
                bar.id = 'admin-scroll-progress';
                bar.setAttribute('aria-hidden', 'true');
                topbar.appendChild(bar);
            }
            return bar;
        }

        function initAdminLenis() {
            if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
            if (!window.Lenis || window.__onyamAdminLenis) return;

            const lenis = new window.Lenis({
                duration: 1.05,
                easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)),
                smoothWheel: true,
                prevent: (node) => Boolean(
                    node.closest('.fi-modal-window, .fi-dropdown-panel, .fi-sidebar-nav, .fi-ta-ctn, [data-lenis-prevent]')
                ),
            });

            window.__onyamAdminLenis = lenis;

            if (window.gsap && window.ScrollTrigger) {
                const gsap = window.gsap;
                gsap.registerPlugin(window.ScrollTrigger);
                lenis.on('scroll', window.ScrollTrigger.update);
                gsap.ticker.add((time) => {
                    lenis.raf(time * 1000);
                });
                gsap.ticker.lagSmoothing(0);
            } else {
                function raf(time) {
                    lenis.raf(time);
                    requestAnimationFrame(raf);
                }
                requestAnimationFrame(raf);
            }
        }

        function bindProgressTrigger() {
            const bar = ensureScrollProgressBar();
            if (!bar || !window.gsap || !window.ScrollTrigger) return;

            if (window.__onyamProgressTrigger) {
                window.__onyamProgressTrigger.kill();
                window.__onyamProgressTrigger = null;
            }

            window.gsap.set(bar, { scaleX: 0, transformOrigin: 'left center' });
            window.__onyamProgressTrigger = window.ScrollTrigger.create({
                trigger: document.documentElement,
                start: 'top top',
                end: 'bottom bottom',
                scrub: true,
                onUpdate: (self) => {
                    window.gsap.set(bar, { scaleX: self.progress });
                },
            });
        }

        function runAdminEntrance() {
            if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

            ensureScrollProgressBar();
            initAdminLenis();

            if (!window.gsap) return;
            const gsap = window.gsap;

            if (window.ScrollTrigger) {
                gsap.registerPlugin(window.ScrollTrigger);
            }

            const targets = Array.from(
                document.querySelectorAll('.fi-header-heading, .fi-wi-stats-overview-stat, .fi-tabs, .fi-ta-ctn, .fi-section, .fi-simple-main')
            );

            if (targets.length > 0) {
                gsap.killTweensOf(targets);
                gsap.fromTo(
                    targets,
                    { opacity: 0.01, y: 12 },
                    {
                        opacity: 1,
                        y: 0,
                        duration: 0.4,
                        stagger: 0.045,
                        ease: 'power2.out',
                        clearProps: 'transform,opacity',
                    }
                );
            }

            bindProgressTrigger();
            if (window.ScrollTrigger) {
                window.ScrollTrigger.refresh();
            }
        }

        document.addEventListener('DOMContentLoaded', runAdminEntrance);
        document.addEventListener('livewire:navigated', function () {
            requestAnimationFrame(runAdminEntrance);
        });
    })();
</script>
