/**
 * Hero Slider - Vanilla JS
 *
 * @package Servants_Of_Mary
 */
(function () {
	'use strict';

	const slider = document.querySelector('.hero-slider');
	if (!slider) return;

	const slides = slider.querySelectorAll('.hero-slide');
	const dots = slider.querySelectorAll('.hero-slider__dot');
	const prevBtn = slider.querySelector('.hero-slider__prev');
	const nextBtn = slider.querySelector('.hero-slider__next');

	if (slides.length === 0) return;

	let currentIndex = 0;
	let autoplayInterval;

	function showSlide(index) {
		index = ((index % slides.length) + slides.length) % slides.length;
		currentIndex = index;

		slides.forEach((slide, i) => {
			slide.classList.toggle('is-active', i === index);
		});

		dots.forEach((dot, i) => {
			dot.classList.toggle('is-active', i === index);
			dot.setAttribute('aria-current', i === index ? 'true' : 'false');
		});
	}

	function next() {
		showSlide(currentIndex + 1);
		resetAutoplay();
	}

	function prev() {
		showSlide(currentIndex - 1);
		resetAutoplay();
	}

	function resetAutoplay() {
		clearInterval(autoplayInterval);
		autoplayInterval = setInterval(next, 5000);
	}

	function pauseAutoplay() {
		clearInterval(autoplayInterval);
	}

	// Events
	if (prevBtn) prevBtn.addEventListener('click', prev);
	if (nextBtn) nextBtn.addEventListener('click', next);

	dots.forEach((dot, i) => {
		dot.addEventListener('click', () => {
			showSlide(i);
			resetAutoplay();
		});
	});

	// Pause on hover (better UX when reading slide content)
	slider.addEventListener('mouseenter', pauseAutoplay);
	slider.addEventListener('mouseleave', resetAutoplay);

	// Keyboard
	slider.setAttribute('tabindex', '0');
	slider.addEventListener('keydown', function (e) {
		if (e.key === 'ArrowLeft') prev();
		if (e.key === 'ArrowRight') next();
	});

	// Init
	showSlide(0);
	autoplayInterval = setInterval(next, 5000);
})();
