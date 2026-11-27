/**
 * PUPPY'S WORLD — Interactive Scripts & GSAP Scroll Animations
 */
document.addEventListener('DOMContentLoaded', () => {
  const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const isDesktopPointer = window.matchMedia('(hover: hover) and (pointer: fine)').matches && window.innerWidth >= 992;

  // 1. Sticky Navbar on Scroll
  const navbar = document.getElementById('pwNavbar');
  if (navbar) {
    const onScroll = () => {
      navbar.classList.toggle('is-scrolled', window.scrollY > 28);
    };
    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });
  }

  // 2. Mobile Drawer Navigation
  const hamburger = document.getElementById('pwHamburger');
  const mobileDrawer = document.getElementById('pwMobileDrawer');
  if (hamburger && mobileDrawer) {
    hamburger.addEventListener('click', () => {
      const isOpen = mobileDrawer.classList.toggle('is-open');
      hamburger.classList.toggle('is-open', isOpen);
      hamburger.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
    });

    mobileDrawer.querySelectorAll('a').forEach((link) => {
      link.addEventListener('click', () => {
        mobileDrawer.classList.remove('is-open');
        hamburger.classList.remove('is-open');
        hamburger.setAttribute('aria-expanded', 'false');
      });
    });
  }

  // 3. GSAP + ScrollTrigger Animations (respecting prefers-reduced-motion)
  if (!prefersReducedMotion && typeof gsap !== 'undefined') {
    if (typeof ScrollTrigger !== 'undefined') {
      gsap.registerPlugin(ScrollTrigger);
    }

    // Page Load Hero Reveal (Split-Line + Arch Scale)
    const heroTl = gsap.timeline({ defaults: { ease: 'power3.out' } });
    if (document.querySelector('.hero-animate-eyebrow')) {
      heroTl.from('.hero-animate-eyebrow', { y: 18, opacity: 0, duration: 0.55 });
    }
    const heroLines = document.querySelectorAll('.hero-line');
    if (heroLines.length) {
      heroTl.from(heroLines, { yPercent: 110, opacity: 0, stagger: 0.14, duration: 0.75, clearProps: 'transform,opacity' }, '-=0.3');
    } else if (document.querySelector('.hero-animate-title')) {
      heroTl.from('.hero-animate-title', { y: 28, opacity: 0, duration: 0.7 }, '-=0.3');
    }
    if (document.querySelector('.hero-animate-sub')) {
      heroTl.from('.hero-animate-sub', { y: 20, opacity: 0, duration: 0.6 }, '-=0.35');
    }
    if (document.querySelector('.hero-animate-actions')) {
      heroTl.from('.hero-animate-actions', { y: 18, opacity: 0, duration: 0.55 }, '-=0.35');
    }
    if (document.querySelector('.hero-animate-visual')) {
      heroTl.from('.hero-animate-visual', { scale: 1.08, opacity: 0, duration: 0.95, clearProps: 'transform,opacity' }, '-=0.65');
    }
    if (document.querySelector('.hero-animate-float')) {
      heroTl.from('.hero-animate-float', { y: 24, opacity: 0, stagger: 0.16, duration: 0.65 }, '-=0.45');
    }

    // Varied Scroll Reveals
    const animateGroup = (selector, fromVars) => {
      gsap.utils.toArray(selector).forEach((el) => {
        gsap.from(el, {
          ...fromVars,
          duration: 0.75,
          ease: 'power3.out',
          clearProps: 'transform,opacity',
          scrollTrigger: {
            trigger: el,
            start: 'top 86%',
            once: true,
          },
        });
      });
    };

    animateGroup('.reveal-up', { y: 34, opacity: 0 });
    animateGroup('.reveal-left', { x: -38, opacity: 0 });
    animateGroup('.reveal-right', { x: 38, opacity: 0 });
    animateGroup('.reveal-scale', { scale: 0.92, opacity: 0 });

    // Staggered Grids
    gsap.utils.toArray('.stagger-grid').forEach((grid) => {
      const items = grid.querySelectorAll('.stagger-item');
      if (items.length) {
        gsap.from(items, {
          y: 28,
          opacity: 0,
          duration: 0.65,
          stagger: 0.1,
          ease: 'power2.out',
          clearProps: 'transform,opacity',
          scrollTrigger: {
            trigger: grid,
            start: 'top 84%',
            once: true,
          },
        });
      }
    });

    // Scroll-Linked Arch Clip-Path Unveil on /services
    gsap.utils.toArray('.service-unveil-frame').forEach((frame) => {
      gsap.fromTo(
        frame,
        { clipPath: 'inset(14% 8% 14% 8% round 140px 140px 24px 24px)' },
        {
          clipPath: 'inset(0% 0% 0% 0% round 2rem)',
          duration: 0.95,
          ease: 'power3.out',
          clearProps: 'clipPath',
          scrollTrigger: {
            trigger: frame,
            start: 'top 85%',
            once: true,
          },
        }
      );
    });

    // Scroll-Driven Walking Paw Trail
    gsap.utils.toArray('.walking-paw-trail').forEach((trail) => {
      const paws = trail.querySelectorAll('.walking-paw');
      if (paws.length) {
        gsap.from(paws, {
          scale: 0,
          opacity: 0,
          duration: 0.45,
          stagger: 0.14,
          ease: 'back.out(1.8)',
          clearProps: 'transform,opacity',
          scrollTrigger: {
            trigger: trail,
            start: 'top 90%',
            once: true,
          },
        });
      }
    });

    // Subtle Parallax on selected imagery (desktop only)
    if (window.innerWidth >= 992) {
      gsap.utils.toArray('.parallax-img').forEach((img) => {
        gsap.fromTo(
          img,
          { yPercent: 0 },
          {
            yPercent: -8,
            ease: 'none',
            scrollTrigger: {
              trigger: img.closest('.editorial-image-wrap') || img,
              start: 'top bottom',
              end: 'bottom top',
              scrub: true,
            },
          }
        );
      });
    }

    // Desktop-Only Magical Interactive Layer
    if (isDesktopPointer) {
      // A. Hero Floating Depth Mouse Parallax
      const heroSection = document.querySelector('.pw-hero');
      const depthNodes = document.querySelectorAll('.hero-visual-stage [data-depth]');
      if (heroSection && depthNodes.length) {
        heroSection.addEventListener('mousemove', (e) => {
          const rect = heroSection.getBoundingClientRect();
          const relX = (e.clientX - rect.left) / rect.width - 0.5;
          const relY = (e.clientY - rect.top) / rect.height - 0.5;
          depthNodes.forEach((node) => {
            const depth = parseFloat(node.getAttribute('data-depth')) || 10;
            gsap.to(node, {
              x: relX * depth,
              y: relY * depth,
              duration: 0.6,
              ease: 'power2.out',
            });
          });
        });
      }

      // B. 3D Perspective Tilt on Service Cards
      document.querySelectorAll('.service-card[data-tilt]').forEach((card) => {
        card.addEventListener('mousemove', (e) => {
          const rect = card.getBoundingClientRect();
          const x = (e.clientX - rect.left) / rect.width - 0.5;
          const y = (e.clientY - rect.top) / rect.height - 0.5;
          card.style.transform = `perspective(900px) rotateY(${x * 7}deg) rotateX(${-y * 7}deg) translateY(-8px)`;
        });
        card.addEventListener('mouseleave', () => {
          card.style.transform = '';
        });
      });

      // C. Magnetic Gold Buttons
      document.querySelectorAll('.btn-magnetic').forEach((btn) => {
        btn.addEventListener('mousemove', (e) => {
          const rect = btn.getBoundingClientRect();
          const dx = (e.clientX - (rect.left + rect.width / 2)) * 0.18;
          const dy = (e.clientY - (rect.top + rect.height / 2)) * 0.18;
          gsap.to(btn, { x: dx, y: dy, duration: 0.3, ease: 'power2.out' });
        });
        btn.addEventListener('mouseleave', () => {
          gsap.to(btn, { x: 0, y: 0, duration: 0.45, ease: 'elastic.out(1, 0.5)' });
        });
      });

      // D. Subtle Paw-Print Cursor Trail inside Hero & CTA Zones (and light sections)
      const pawSvgMarkup =
        '<svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><circle cx="7" cy="6.5" r="2.2"/><circle cx="12" cy="4.8" r="2.2"/><circle cx="17" cy="6.5" r="2.2"/><circle cx="20" cy="11" r="2"/><path d="M12 10.5c-3.3 0-6 2.8-6 5.6 0 1.8 1.4 3.1 3.2 3.1 1 0 1.9-.4 2.8-.4s1.8.4 2.8.4c1.8 0 3.2-1.3 3.2-3.1 0-2.8-2.7-5.6-6-5.6z"/></svg>';

      document.querySelectorAll('.paw-cursor-zone').forEach((zone) => {
        let lastSpawn = 0;
        let step = 0;
        zone.addEventListener('mousemove', (e) => {
          const now = performance.now();
          if (now - lastSpawn < 95) return;
          lastSpawn = now;
          step += 1;

          const rect = zone.getBoundingClientRect();
          const el = document.createElement('span');
          el.className = 'paw-cursor-print';
          el.innerHTML = pawSvgMarkup;
          el.style.left = `${e.clientX - rect.left}px`;
          el.style.top = `${e.clientY - rect.top}px`;
          el.style.setProperty('--paw-rot', `${step % 2 === 0 ? -16 : 16}deg`);
          zone.appendChild(el);
          setTimeout(() => el.remove(), 1050);
        });
      });
    }
  }

  // 3b. Scroll-Triggered Looping Background Video (automatic sound on in view, off out of view)
  const scrollVideos = document.querySelectorAll('video[data-scroll-video]');
  if (scrollVideos.length && !prefersReducedMotion && 'IntersectionObserver' in window) {
    const playWithSound = (video) => {
      video.muted = false;
      const playPromise = video.play();
      if (playPromise !== undefined) {
        playPromise.catch(() => {
          // Browser autoplay policy fallback until first interaction
          video.muted = true;
          video.play().catch(() => {});
        });
      }
    };

    const unlockAudio = () => {
      scrollVideos.forEach((video) => {
        if (!video.paused && video.muted) {
          video.muted = false;
        }
      });
    };
    window.addEventListener('pointerdown', unlockAudio, { passive: true });
    window.addEventListener('touchstart', unlockAudio, { passive: true });
    window.addEventListener('keydown', unlockAudio, { passive: true });

    const videoObserver = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          const video = entry.target;
          if (entry.isIntersecting) {
            playWithSound(video);
          } else {
            video.muted = true;
            video.pause();
          }
        });
      },
      { threshold: 0.12 }
    );

    scrollVideos.forEach((video) => videoObserver.observe(video));
  }

  // 4. Gallery Category Filter & Lightbox
  const filterButtons = document.querySelectorAll('.gallery-filter-btn');
  const galleryItems = Array.from(document.querySelectorAll('.gallery-item'));

  if (filterButtons.length && galleryItems.length) {
    filterButtons.forEach((btn) => {
      btn.addEventListener('click', () => {
        filterButtons.forEach((b) => b.classList.remove('is-active'));
        btn.classList.add('is-active');

        const category = btn.getAttribute('data-filter');
        galleryItems.forEach((item) => {
          const itemCat = item.getAttribute('data-category');
          const show = category === 'All' || itemCat === category;
          item.style.display = show ? '' : 'none';
        });
      });
    });
  }

  const lightbox = document.getElementById('pwLightbox');
  if (lightbox && galleryItems.length) {
    const lbImg = document.getElementById('pwLightboxImg');
    const lbTitle = document.getElementById('pwLightboxTitle');
    const lbCat = document.getElementById('pwLightboxCat');
    const lbClose = document.getElementById('pwLightboxClose');
    const lbPrev = document.getElementById('pwLightboxPrev');
    const lbNext = document.getElementById('pwLightboxNext');

    let currentIdx = 0;

    const getVisibleItems = () => galleryItems.filter((el) => el.style.display !== 'none');

    const showAt = (index) => {
      const visible = getVisibleItems();
      if (!visible.length) return;
      currentIdx = (index + visible.length) % visible.length;
      const target = visible[currentIdx];
      lbImg.src = target.getAttribute('data-src');
      lbImg.alt = target.getAttribute('data-alt') || '';
      lbTitle.textContent = target.getAttribute('data-title') || '';
      lbCat.textContent = target.getAttribute('data-category') || '';
      lightbox.classList.add('is-open');
      document.body.style.overflow = 'hidden';
    };

    const closeLightbox = () => {
      lightbox.classList.remove('is-open');
      document.body.style.overflow = '';
    };

    galleryItems.forEach((item) => {
      item.addEventListener('click', () => {
        const visible = getVisibleItems();
        const idx = visible.indexOf(item);
        showAt(idx >= 0 ? idx : 0);
      });
      item.addEventListener('keydown', (e) => {
        if (e.key === 'Enter' || e.key === ' ') {
          e.preventDefault();
          const visible = getVisibleItems();
          const idx = visible.indexOf(item);
          showAt(idx >= 0 ? idx : 0);
        }
      });
    });

    lbClose?.addEventListener('click', closeLightbox);
    lbPrev?.addEventListener('click', () => showAt(currentIdx - 1));
    lbNext?.addEventListener('click', () => showAt(currentIdx + 1));

    lightbox.addEventListener('click', (e) => {
      if (e.target === lightbox) closeLightbox();
    });

    document.addEventListener('keydown', (e) => {
      if (!lightbox.classList.contains('is-open')) return;
      if (e.key === 'Escape') closeLightbox();
      if (e.key === 'ArrowLeft') showAt(currentIdx - 1);
      if (e.key === 'ArrowRight') showAt(currentIdx + 1);
    });
  }
});
