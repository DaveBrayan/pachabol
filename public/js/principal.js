(function () {
  'use strict';

  document.addEventListener('DOMContentLoaded', function () {
    // 1. Initialize Lucide Icons
    if (window.lucide) {
      window.lucide.createIcons();
    }

    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const finePointer = window.matchMedia('(hover: hover) and (pointer: fine)').matches;

    // 2. Smooth anchor scrolling on click (without Lenis wheel hijacking)
    document.querySelectorAll('a[href^="#"]').forEach(function (anchor) {
      anchor.addEventListener('click', function (e) {
        const href = anchor.getAttribute('href');
        if (!href || href === '#') return;
        const target = document.querySelector(href);
        if (target) {
          e.preventDefault();
          target.scrollIntoView({ behavior: reduceMotion ? 'auto' : 'smooth', block: 'start' });
        }
      });
    });

    // 3. Spotlight Hover & VanillaTilt (lightweight GPU only)
    if (!reduceMotion && finePointer) {
      let spotlightRaf = null;
      document.addEventListener(
        'pointermove',
        function (e) {
          if (spotlightRaf) return;
          spotlightRaf = requestAnimationFrame(function () {
            spotlightRaf = null;
            const card = e.target.closest('.spotlight-card');
            if (card) {
              const rect = card.getBoundingClientRect();
              card.style.setProperty('--mx', e.clientX - rect.left + 'px');
              card.style.setProperty('--my', e.clientY - rect.top + 'px');
            }
          });
        },
        { passive: true }
      );

      if (window.VanillaTilt) {
        window.VanillaTilt.init(document.querySelectorAll('.tilt-card'), {
          max: 4,
          speed: 550,
          glare: false,
          scale: 1.01,
          gyroscope: false,
        });
      }
    }

    // 4. Native Passive Scroll Progress & Sticky Navbar
    const progressBar = document.getElementById('scrollProgress');
    const mainNav = document.getElementById('mainNav');
    let ticking = false;

    function updateScrollUI() {
      const scrollTop = window.scrollY || window.pageYOffset;
      if (progressBar) {
        const maxScroll = Math.max(document.documentElement.scrollHeight - window.innerHeight, 1);
        const ratio = Math.min(Math.max(scrollTop / maxScroll, 0), 1);
        progressBar.style.transform = 'scaleX(' + ratio + ')';
      }
      if (mainNav) {
        mainNav.classList.toggle('is-sticky', scrollTop > 24);
      }
      ticking = false;
    }

    updateScrollUI();
    window.addEventListener(
      'scroll',
      function () {
        if (!ticking) {
          requestAnimationFrame(updateScrollUI);
          ticking = true;
        }
      },
      { passive: true }
    );

    // 5. Mobile Drawer Navigation
    const menuToggle = document.getElementById('mobileMenuToggle');
    const mobileDrawer = document.getElementById('mobileDrawer');

    if (menuToggle && mobileDrawer) {
      const closeDrawer = function () {
        mobileDrawer.hidden = true;
        menuToggle.setAttribute('aria-expanded', 'false');
      };

      menuToggle.addEventListener('click', function () {
        const willOpen = mobileDrawer.hidden;
        mobileDrawer.hidden = !willOpen;
        menuToggle.setAttribute('aria-expanded', String(willOpen));
      });

      mobileDrawer.querySelectorAll('a').forEach(function (link) {
        link.addEventListener('click', closeDrawer);
      });

      document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && !mobileDrawer.hidden) {
          closeDrawer();
          menuToggle.focus();
        }
      });
    }

    // 6. Lightweight Entrance Reveal via IntersectionObserver (Zero Freeze / Zero Missing Sections)
    const revealItems = document.querySelectorAll('.reveal-item');
    if (!reduceMotion && 'IntersectionObserver' in window && revealItems.length) {
      const viewportBottom = window.innerHeight * 1.05;
      revealItems.forEach(function (el) {
        const rect = el.getBoundingClientRect();
        if (rect.top > viewportBottom) {
          el.classList.add('will-reveal');
        }
      });

      const revealObserver = new IntersectionObserver(
        function (entries) {
          entries.forEach(function (entry) {
            if (entry.isIntersecting) {
              entry.target.classList.remove('will-reveal');
              entry.target.classList.add('is-revealed');
              revealObserver.unobserve(entry.target);
            }
          });
        },
        { rootMargin: '120px 0px', threshold: 0.01 }
      );

      revealItems.forEach(function (el) {
        if (el.classList.contains('will-reveal')) {
          revealObserver.observe(el);
        }
      });
    }

    // 7. Hero Cinema GSAP Entrance, Mouse Parallax HUD & Counters
    if (!reduceMotion && window.gsap) {
      if (document.querySelector('.hero-cinema')) {
        window.gsap.from('.hero-copy > *', {
          y: 16,
          opacity: 0,
          duration: 0.5,
          stagger: 0.06,
          ease: 'power2.out',
          clearProps: 'transform,opacity',
        });
        window.gsap.from('.hero-hud-card, .hero-orbit-badge', {
          y: 22,
          scale: 0.95,
          opacity: 0,
          duration: 0.65,
          stagger: 0.08,
          ease: 'power3.out',
          clearProps: 'transform,opacity',
        });
      }

      if (finePointer) {
        const heroSection = document.querySelector('.hero-cinema');
        const widgets = document.querySelectorAll('#heroFloatStage [data-depth]');
        if (heroSection && widgets.length) {
          let parallaxRaf = null;
          heroSection.addEventListener(
            'pointermove',
            function (e) {
              if (parallaxRaf) return;
              parallaxRaf = requestAnimationFrame(function () {
                parallaxRaf = null;
                const rect = heroSection.getBoundingClientRect();
                const nx = (e.clientX - rect.left) / rect.width - 0.5;
                const ny = (e.clientY - rect.top) / rect.height - 0.5;
                widgets.forEach(function (w) {
                  const depth = parseFloat(w.getAttribute('data-depth') || '16');
                  w.style.transform = 'translate3d(' + nx * depth + 'px, ' + ny * depth + 'px, 0)';
                });
              });
            },
            { passive: true }
          );
        }
      }

      if ('IntersectionObserver' in window) {
        const counterObserver = new IntersectionObserver(
          function (entries) {
            entries.forEach(function (entry) {
              if (!entry.isIntersecting) return;
              const el = entry.target;
              const target = parseInt(el.getAttribute('data-target') || '0', 10);
              const prefix = el.getAttribute('data-prefix') || '';
              const tracker = { val: 0 };
              window.gsap.to(tracker, {
                val: target,
                duration: 1.25,
                ease: 'power2.out',
                onUpdate: function () {
                  el.textContent = prefix + Math.round(tracker.val);
                },
              });
              counterObserver.unobserve(el);
            });
          },
          { threshold: 0.2 }
        );

        document.querySelectorAll('.counter-value').forEach(function (el) {
          counterObserver.observe(el);
        });
      }
    }

    // 8. Interactive 3D Coverflow Carousel for Units (#unitsSwiper)
    const unitsSwiperEl = document.getElementById('unitsSwiper');
    if (unitsSwiperEl && window.Swiper) {
      const unitTabs = document.querySelectorAll('#unitTabsBar .unit-tab-chip');
      const unitFractionEl = document.getElementById('unitFraction');
      const unitPlayToggle = document.getElementById('unitPlayToggle');
      const totalUnits = unitsSwiperEl.querySelectorAll('.swiper-slide').length;
      let unitPlaying = !reduceMotion;

      function syncUnitsUI(swiperInstance) {
        const idx = swiperInstance.realIndex || 0;
        if (unitFractionEl) {
          unitFractionEl.textContent = String(idx + 1).padStart(2, '0') + ' / ' + String(totalUnits).padStart(2, '0');
        }
        unitTabs.forEach(function (tab, tabIdx) {
          const active = tabIdx === idx;
          tab.classList.toggle('is-active', active);
          tab.setAttribute('aria-selected', String(active));
        });
      }

      const unitsSwiper = new window.Swiper('#unitsSwiper', {
        effect: 'slide',
        grabCursor: false,
        preventClicks: false,
        preventClicksPropagation: false,
        touchStartPreventDefault: false,
        noSwipingSelector: 'a, button, .btn, .unit-coverflow-wa, .unit-coverflow-actions',
        centeredSlides: true,
        rewind: true,
        speed: 550,
        slidesPerView: 1.08,
        spaceBetween: 20,
        breakpoints: {
          768: { slidesPerView: 1.55, spaceBetween: 24 },
          1024: { slidesPerView: 2.2, spaceBetween: 24 },
        },
        autoplay: reduceMotion
          ? false
          : {
              delay: 4800,
              disableOnInteraction: false,
              pauseOnMouseEnter: true,
            },
        pagination: {
          el: '.units-pagination',
          clickable: true,
        },
        navigation: {
          prevEl: '#unitPrevBtn',
          nextEl: '#unitNextBtn',
        },
        on: {
          init: function () {
            syncUnitsUI(this);
          },
          slideChange: function () {
            syncUnitsUI(this);
          },
        },
      });

      unitTabs.forEach(function (tab) {
        tab.addEventListener('click', function () {
          const idx = parseInt(tab.getAttribute('data-unit-index') || '0', 10);
          unitsSwiper.slideTo(idx);
        });
      });

      if (unitPlayToggle && !reduceMotion && unitsSwiper.autoplay) {
        unitPlayToggle.addEventListener('click', function () {
          if (unitPlaying) {
            unitsSwiper.autoplay.stop();
            unitPlaying = false;
            unitPlayToggle.setAttribute('aria-label', 'Reanudar rotación automática');
            unitPlayToggle.setAttribute('aria-pressed', 'true');
            unitPlayToggle.innerHTML = '<i data-lucide="play" aria-hidden="true"></i>';
          } else {
            unitsSwiper.autoplay.start();
            unitPlaying = true;
            unitPlayToggle.setAttribute('aria-label', 'Pausar rotación automática');
            unitPlayToggle.setAttribute('aria-pressed', 'false');
            unitPlayToggle.innerHTML = '<i data-lucide="pause" aria-hidden="true"></i>';
          }
          if (window.lucide) {
            window.lucide.createIcons();
          }
        });
      } else if (unitPlayToggle && reduceMotion) {
        unitPlayToggle.style.display = 'none';
      }
    }

    // 9. Interactive Mission / Vision Tab Switcher
    const aboutTabButtons = document.querySelectorAll('.about-tab-btn[data-about-tab]');
    const aboutTabPanels = document.querySelectorAll('.about-tab-panel[data-about-panel]');

    if (aboutTabButtons.length && aboutTabPanels.length) {
      aboutTabButtons.forEach(function (btn) {
        btn.addEventListener('click', function () {
          const targetTab = btn.getAttribute('data-about-tab');

          aboutTabButtons.forEach(function (b) {
            const active = b === btn;
            b.classList.toggle('is-active', active);
            b.setAttribute('aria-selected', String(active));
          });

          aboutTabPanels.forEach(function (panel) {
            const isMatch = panel.getAttribute('data-about-panel') === targetTab;
            panel.hidden = !isMatch;
            panel.classList.toggle('is-active', isMatch);
          });
        });
      });
    }

    // 10. Interactive 3D Coverflow Projects Carousel (Swiper 11)
    const projectsEl = document.getElementById('projectsSwiper');
    if (projectsEl && window.Swiper) {
      const quickTabs = document.querySelectorAll('#projectQuickTabs .project-tab-chip');
      const fractionEl = document.getElementById('projFraction');
      const playToggleBtn = document.getElementById('projPlayToggle');
      const totalSlides = projectsEl.querySelectorAll('.swiper-slide').length;
      let isPlaying = !reduceMotion;

      function syncProjectControls(swiperInstance) {
        const idx = swiperInstance.realIndex || 0;
        if (fractionEl) {
          fractionEl.textContent = String(idx + 1).padStart(2, '0') + ' / ' + String(totalSlides).padStart(2, '0');
        }
        quickTabs.forEach(function (tab, tabIdx) {
          const active = tabIdx === idx;
          tab.classList.toggle('is-active', active);
          tab.setAttribute('aria-selected', String(active));
        });
      }

      const projectsSwiper = new window.Swiper('#projectsSwiper', {
        effect: 'slide',
        grabCursor: false,
        preventClicks: false,
        preventClicksPropagation: false,
        touchStartPreventDefault: false,
        noSwipingSelector: 'a, button, .btn, .project-quote-btn',
        centeredSlides: true,
        rewind: true,
        speed: 550,
        slidesPerView: 1.08,
        spaceBetween: 20,
        breakpoints: {
          768: { slidesPerView: 1.55, spaceBetween: 24 },
          1024: { slidesPerView: 2.2, spaceBetween: 24 },
        },
        autoplay: reduceMotion
          ? false
          : {
              delay: 4200,
              disableOnInteraction: false,
              pauseOnMouseEnter: true,
            },
        pagination: {
          el: '.projects-pagination',
          clickable: true,
        },
        navigation: {
          prevEl: '#projPrevBtn',
          nextEl: '#projNextBtn',
        },
        on: {
          init: function () {
            syncProjectControls(this);
          },
          slideChange: function () {
            syncProjectControls(this);
          },
        },
      });

      quickTabs.forEach(function (tab) {
        tab.addEventListener('click', function () {
          const idx = parseInt(tab.getAttribute('data-slide-index') || '0', 10);
          projectsSwiper.slideTo(idx);
        });
      });

      if (playToggleBtn && !reduceMotion && projectsSwiper.autoplay) {
        playToggleBtn.addEventListener('click', function () {
          if (isPlaying) {
            projectsSwiper.autoplay.stop();
            isPlaying = false;
            playToggleBtn.setAttribute('aria-label', 'Reanudar rotación automática');
            playToggleBtn.setAttribute('aria-pressed', 'true');
            playToggleBtn.innerHTML = '<i data-lucide="play" aria-hidden="true"></i>';
          } else {
            projectsSwiper.autoplay.start();
            isPlaying = true;
            playToggleBtn.setAttribute('aria-label', 'Pausar rotación automática');
            playToggleBtn.setAttribute('aria-pressed', 'false');
            playToggleBtn.innerHTML = '<i data-lucide="pause" aria-hidden="true"></i>';
          }
          if (window.lucide) {
            window.lucide.createIcons();
          }
        });
      } else if (playToggleBtn && reduceMotion) {
        playToggleBtn.style.display = 'none';
      }

      document.querySelectorAll('.project-quote-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
          const targetUnit = btn.getAttribute('data-project-unit');
          const clientName = btn.getAttribute('data-project-name');
          const unidadSelect = document.getElementById('unidad');
          const mensajeInput = document.getElementById('mensaje');
          const contactSection = document.getElementById('contacto');
          const nombreInput = document.getElementById('nombre');

          if (unidadSelect && targetUnit) unidadSelect.value = targetUnit;
          if (mensajeInput && clientName && !mensajeInput.value.trim()) {
            mensajeInput.value =
              'Hola, nos gustaría solicitar una cotización para un servicio similar al caso ejecutado para ' +
              clientName +
              '.';
          }
          if (contactSection) {
            contactSection.scrollIntoView({ behavior: reduceMotion ? 'auto' : 'smooth' });
          }
          if (nombreInput) {
            setTimeout(function () {
              nombreInput.focus({ preventScroll: true });
            }, 400);
          }
        });
      });
    }

    // 11. AJAX Contact Form Submission
    const contactForm = document.getElementById('principalContactForm');
    if (contactForm) {
      contactForm.addEventListener('submit', async function (e) {
        e.preventDefault();

        const submitBtn = document.getElementById('contactSubmitBtn');
        const labelEl = submitBtn ? submitBtn.querySelector('.btn-label') : null;
        const originalText = labelEl ? labelEl.textContent : 'Enviar Solicitud Técnica';

        if (submitBtn) submitBtn.disabled = true;
        if (labelEl) labelEl.textContent = 'Enviando...';

        try {
          const formData = new FormData(contactForm);
          const csrfMeta = document.querySelector('meta[name="csrf-token"]');
          const response = await fetch(contactForm.action, {
            method: 'POST',
            headers: {
              Accept: 'application/json',
              'X-Requested-With': 'XMLHttpRequest',
              ...(csrfMeta ? { 'X-CSRF-TOKEN': csrfMeta.getAttribute('content') } : {}),
            },
            body: formData,
          });

          const payload = await response.json();

          if (!response.ok) {
            const firstError = payload.errors
              ? Object.values(payload.errors)[0][0]
              : payload.message || 'Verifica los campos ingresados.';

            if (window.Swal) {
              window.Swal.fire({
                icon: 'warning',
                title: 'Revisa el formulario',
                text: firstError,
                confirmButtonColor: '#047857',
              });
            }
            return;
          }

          contactForm.reset();
          if (window.Swal) {
            window.Swal.fire({
              icon: 'success',
              title: 'Solicitud enviada',
              text: payload.message,
              confirmButtonColor: '#047857',
            });
          }
        } catch (err) {
          if (window.Swal) {
            window.Swal.fire({
              icon: 'error',
              title: 'Error de conexión',
              text: 'No pudimos enviar el mensaje en este momento. Contáctanos directo por WhatsApp al +591 62529911.',
              confirmButtonColor: '#047857',
            });
          }
        } finally {
          if (submitBtn) submitBtn.disabled = false;
          if (labelEl) labelEl.textContent = originalText;
        }
      });
    }
  });
})();
