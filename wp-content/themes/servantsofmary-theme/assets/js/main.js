/**
 * Main JS - Mobile menu, FAQ accordion, Read more toggle, Typewriter
 *
 * @package Servants_Of_Mary
 */
(function () {
	'use strict';

	// Typewriter effect for welcome title - loops continuously
	function initTypewriter() {
		const span = document.querySelector('.welcome-title__typed');
		if (!span) return;
		const text = span.getAttribute('data-text') || '';
		if (!text) return;
		const cursor = document.querySelector('.welcome-title__cursor');
		const speed = 60;
		const pauseAtEnd = 2500;
		const pauseBeforeRetype = 800;

		function type(i) {
			if (i < text.length) {
				span.textContent += text.charAt(i);
				setTimeout(function () { type(i + 1); }, speed);
			} else {
				setTimeout(function () { erase(text.length); }, pauseAtEnd);
			}
		}

		function erase(len) {
			if (len > 0) {
				span.textContent = text.slice(0, len - 1);
				setTimeout(function () { erase(len - 1); }, speed / 2);
			} else {
				setTimeout(function () { type(0); }, pauseBeforeRetype);
			}
		}

		setTimeout(function () { type(0); }, 400);
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', initTypewriter);
	} else {
		initTypewriter();
	}

	// Scroll-in animations for sections + hero
	function initScrollAnimations() {
		const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
		if (prefersReducedMotion) return;

		const animatables = document.querySelectorAll('.section, .hero-slider');
		const observer = new IntersectionObserver(function (entries) {
			entries.forEach(function (entry) {
				if (entry.isIntersecting) {
					entry.target.classList.add('is-visible');
				}
			});
		}, { threshold: 0.08, rootMargin: '0px 0px -30px 0px' });

		animatables.forEach(function (el) {
			el.classList.add('scroll-animate');
			observer.observe(el);
		});
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', initScrollAnimations);
	} else {
		initScrollAnimations();
	}

	// Back to top + floating CTA visibility on scroll
	function initBackToTop() {
		const btn = document.querySelector('.back-to-top');
		const floatingCta = document.querySelector('.floating-cta');

		function toggleVisibility() {
			const show = window.pageYOffset > 300;
			if (btn) {
				btn.classList.toggle('visible', show);
			}
			if (floatingCta) {
				floatingCta.classList.toggle('visible', show);
			}
		}

		window.addEventListener('scroll', toggleVisibility, { passive: true });
		toggleVisibility();

		if (btn) {
			btn.addEventListener('click', function () {
				window.scrollTo({ top: 0, behavior: 'smooth' });
			});
		}
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', initBackToTop);
	} else {
		initBackToTop();
	}

	// Mobile menu toggle - works on tablet (≤992px) and mobile
	function initMobileMenu() {
		const menuToggle = document.querySelector('.menu-toggle');
		const navPrimary = document.querySelector('.nav-primary');

		if (menuToggle && navPrimary) {
			menuToggle.addEventListener('click', function () {
				navPrimary.classList.toggle('active');
				menuToggle.setAttribute('aria-expanded', navPrimary.classList.contains('active'));
			});
		}
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', initMobileMenu);
	} else {
		initMobileMenu();
	}

	// Read more toggle (about section)
	const readMoreBtn = document.querySelector('.read-more-toggle');
	if (readMoreBtn) {
		const shortText = document.querySelector('.about-text--short');
		const moreText = document.querySelector('.about-text--more');
		const readMoreSpan = readMoreBtn.querySelector('.read-more-text');
		const readLessSpan = readMoreBtn.querySelector('.read-less-text');

		readMoreBtn.addEventListener('click', function () {
			const isExpanded = readMoreBtn.getAttribute('aria-expanded') === 'true';
			readMoreBtn.setAttribute('aria-expanded', !isExpanded);

			if (isExpanded) {
				if (shortText) shortText.style.display = '';
				if (moreText) moreText.style.display = 'none';
				if (readMoreSpan) readMoreSpan.style.display = '';
				if (readLessSpan) readLessSpan.style.display = 'none';
			} else {
				if (shortText) shortText.style.display = 'none';
				if (moreText) moreText.style.display = 'block';
				if (readMoreSpan) readMoreSpan.style.display = 'none';
				if (readLessSpan) readLessSpan.style.display = '';
			}
		});
	}

	// Testimonials carousel
	function initTestimonialsCarousel() {
		const carousel = document.querySelector('.testimonials-carousel');
		if (!carousel) return;
		const track = carousel.querySelector('.testimonials-carousel__track');
		const slides = carousel.querySelectorAll('.testimonials-carousel__slide');
		const prevBtn = carousel.querySelector('.testimonials-carousel__prev');
		const nextBtn = carousel.querySelector('.testimonials-carousel__next');
		const dotsContainer = carousel.querySelector('.testimonials-carousel__dots');
		if (!track || slides.length === 0) return;

		let current = 0;
		const total = slides.length;

		function goTo(i) {
			current = Math.max(0, Math.min(i, total - 1));
			track.style.transform = 'translateX(-' + (current * 100) + '%)';
			updateDots();
		}
		function updateDots() {
			if (!dotsContainer) return;
			dotsContainer.querySelectorAll('.testimonials-carousel__dot').forEach(function (d, i) {
				d.classList.toggle('is-active', i === current);
			});
		}
		if (dotsContainer && total > 0) {
			for (let j = 0; j < total; j++) {
				const dot = document.createElement('button');
				dot.type = 'button';
				dot.className = 'testimonials-carousel__dot' + (j === 0 ? ' is-active' : '');
				dot.setAttribute('aria-label', 'Go to testimonial ' + (j + 1));
				dot.addEventListener('click', function () { goTo(j); });
				dotsContainer.appendChild(dot);
			}
		}
		if (prevBtn) prevBtn.addEventListener('click', function () { goTo(current - 1); });
		if (nextBtn) nextBtn.addEventListener('click', function () { goTo(current + 1); });
		goTo(0);
	}
	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', initTestimonialsCarousel);
	} else {
		initTestimonialsCarousel();
	}

	// Blog / News carousel
	function initBlogCarousel() {
		const carousel = document.querySelector('.blog-carousel');
		if (!carousel) return;
		const track = carousel.querySelector('.blog-carousel__track');
		const slides = carousel.querySelectorAll('.blog-carousel__slide');
		const prevBtn = carousel.querySelector('.blog-carousel__prev');
		const nextBtn = carousel.querySelector('.blog-carousel__next');
		const dotsContainer = carousel.querySelector('.blog-carousel__dots');
		if (!track || slides.length === 0) return;

		let current = 0;
		const total = slides.length;

		function goTo(i) {
			current = Math.max(0, Math.min(i, total - 1));
			track.style.transform = 'translateX(-' + (current * 100) + '%)';
			updateDots();
		}
		function updateDots() {
			if (!dotsContainer) return;
			dotsContainer.querySelectorAll('.blog-carousel__dot').forEach(function (d, i) {
				d.classList.toggle('is-active', i === current);
			});
		}
		if (dotsContainer && total > 0) {
			for (let j = 0; j < total; j++) {
				const dot = document.createElement('button');
				dot.type = 'button';
				dot.className = 'blog-carousel__dot' + (j === 0 ? ' is-active' : '');
				dot.setAttribute('aria-label', 'Go to news ' + (j + 1));
				dot.addEventListener('click', function () { goTo(j); });
				dotsContainer.appendChild(dot);
			}
		}
		if (prevBtn) prevBtn.addEventListener('click', function () { goTo(current - 1); });
		if (nextBtn) nextBtn.addEventListener('click', function () { goTo(current + 1); });
		goTo(0);
	}
	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', initBlogCarousel);
	} else {
		initBlogCarousel();
	}

	// Newsletter form - show thank you (no backend yet)
	const newsletterForm = document.querySelector('.newsletter-form');
	if (newsletterForm) {
		const successEl = document.querySelector('.newsletter-success');
		newsletterForm.addEventListener('submit', function (e) {
			e.preventDefault();
			const input = newsletterForm.querySelector('.newsletter-form__input');
			if (input && input.value.trim()) {
				newsletterForm.hidden = true;
				if (successEl) {
					successEl.hidden = false;
				}
			}
		});
	}

	// FAQ accordion
	const faqItems = document.querySelectorAll('.faq-item');

	faqItems.forEach(function (item) {
		const question = item.querySelector('.faq-question');
		const answer = item.querySelector('.faq-answer');
		if (!question) return;

		question.addEventListener('click', function () {
			const isActive = item.classList.contains('active');
			faqItems.forEach(function (other) {
				other.classList.remove('active');
				const q = other.querySelector('.faq-question');
				const a = other.querySelector('.faq-answer');
				if (q) q.setAttribute('aria-expanded', 'false');
				if (a) a.setAttribute('hidden', '');
			});

			if (!isActive) {
				item.classList.add('active');
				question.setAttribute('aria-expanded', 'true');
				if (answer) answer.removeAttribute('hidden');
			}
		});
	});
})();
