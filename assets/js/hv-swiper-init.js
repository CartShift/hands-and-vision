/**
 * Swiper Initializations for Hands and Vision
 * Following Swiper.js official best practices
 * Uses Swiper 12+ with auto-registered modules from bundled CDN
 */
(function () {
	"use strict";

	const isRtl = document.documentElement.dir === 'rtl' || document.body.dir === 'rtl';
	const initializedSwipers = new Map();
	const initAttempts = new WeakMap();
	const MAX_INIT_ATTEMPTS = 10;
	let resizeTimeout = null;

	const getCurrentLanguage = () => {
		const params = new URLSearchParams(window.location.search);
		const queryLang = params.get("lang");
		if (queryLang === "en" || queryLang === "he") {
			return queryLang;
		}

		const activeLang = document.querySelector(".hv-lang-link.active");
		if (activeLang) {
			const text = (activeLang.textContent || "").trim().toLowerCase();
			if (text === "en" || text === "he") {
				return text;
			}
		}

		const htmlLang = (document.documentElement.lang || "").toLowerCase();
		if (htmlLang.startsWith("en")) {
			return "en";
		}
		if (htmlLang.startsWith("he")) {
			return "he";
		}

		return isRtl ? "he" : "en";
	};

	const enforceServicesDirection = (carousel, trackDir) => {
		if (!carousel) return;

		const isServicesRtl = trackDir === "rtl";
		carousel.dataset.hvTrackDir = trackDir;
		carousel.setAttribute("dir", trackDir);
		carousel.classList.toggle("hv-services-carousel--track-ltr", !isServicesRtl);
		carousel.classList.toggle("hv-services-carousel--track-rtl", isServicesRtl);
		carousel.classList.toggle("hv-services-carousel--text-ltr", !isServicesRtl);
		carousel.classList.toggle("hv-services-carousel--text-rtl", isServicesRtl);
		carousel.classList.toggle("swiper-rtl", isServicesRtl);
		carousel.classList.toggle("swiper-ltr", !isServicesRtl);
	};

	const initSwiper = (selector, options) => {
		if (typeof Swiper === "undefined") {
			console.warn("Swiper library not loaded. Skipping initialization for:", selector);
			return null;
		}
		
		const el = document.querySelector(selector);
		if (!el) {
			return null;
		}

		if (initializedSwipers.has(el)) {
			return initializedSwipers.get(el);
		}

		const attempts = initAttempts.get(el) || 0;
		if (attempts >= MAX_INIT_ATTEMPTS) {
			console.error("Max initialization attempts reached for:", selector);
			return null;
		}
		initAttempts.set(el, attempts + 1);

		const wrapper = el.querySelector('.swiper-wrapper');
		const slides = wrapper ? wrapper.querySelectorAll('.swiper-slide') : null;
		
		if (!wrapper || !slides || slides.length === 0) {
			console.warn("Swiper structure incomplete for:", selector, "- retrying...");
			setTimeout(() => initSwiper(selector, options), 200);
			return null;
		}

		const finalOptions = {
			...options,
			rtl: typeof options.rtl === "boolean" ? options.rtl : isRtl,
			watchOverflow: true,
			updateOnWindowResize: true,
			preloadImages: true,
			updateOnImages: true,
			resistance: true,
			resistanceRatio: 0.85,
			preventClicks: true,
			preventClicksPropagation: true,
			on: {
				init: function() {
					this.update();
					this.updateSlidesClasses();
				},
				imagesReady: function() {
					this.update();
				},
				resize: function() {
					this.update();
				},
				...(options.on || {})
			}
		};

		if (finalOptions.navigation) {
			const nextEl = typeof finalOptions.navigation.nextEl === 'string' 
				? el.closest('.hv-gallery-carousel-section')?.querySelector(finalOptions.navigation.nextEl) 
				: finalOptions.navigation.nextEl;
			const prevEl = typeof finalOptions.navigation.prevEl === 'string' 
				? el.closest('.hv-gallery-carousel-section')?.querySelector(finalOptions.navigation.prevEl) 
				: finalOptions.navigation.prevEl;
			
			if (!nextEl || !prevEl) {
				delete finalOptions.navigation;
			} else {
				finalOptions.navigation.nextEl = nextEl;
				finalOptions.navigation.prevEl = prevEl;
			}
		}

		if (finalOptions.pagination) {
			const paginationEl = typeof finalOptions.pagination.el === 'string'
				? el.querySelector(finalOptions.pagination.el)
				: finalOptions.pagination.el;
			
			if (!paginationEl) {
				delete finalOptions.pagination;
			} else {
				finalOptions.pagination.el = paginationEl;
			}
		}

		try {
			const swiper = new Swiper(selector, finalOptions);
			initializedSwipers.set(el, swiper);
			initAttempts.delete(el);
			return swiper;
		} catch (error) {
			console.error("Error initializing Swiper for", selector, ":", error);
			return null;
		}
	};

	const handleResize = () => {
		if (resizeTimeout) {
			clearTimeout(resizeTimeout);
		}
		resizeTimeout = setTimeout(() => {
			initializedSwipers.forEach((swiper) => {
				if (swiper && typeof swiper.update === 'function') {
					try {
						swiper.update();
					} catch (e) {
						console.warn("Error updating Swiper on resize:", e);
					}
				}
			});
		}, 250);
	};

	const initAllSwipers = () => {
		if (typeof Swiper === "undefined") {
			setTimeout(initAllSwipers, 100);
			return;
		}

		const galleryCarousel = document.querySelector(".hv-gallery-carousel");
		if (galleryCarousel && !initializedSwipers.has(galleryCarousel)) {
			initSwiper(".hv-gallery-carousel", {
				slidesPerView: 1.2,
				centeredSlides: false,
				spaceBetween: 20,
				speed: 600,
				grabCursor: true,
				loop: false,
				navigation: {
					nextEl: ".hv-gallery-carousel__btn--next",
					prevEl: ".hv-gallery-carousel__btn--prev"
				},
				pagination: {
					el: ".swiper-pagination",
					clickable: true
				},
				keyboard: {
					enabled: true,
					onlyInViewport: true
				},
				breakpoints: {
					640: { slidesPerView: 2, spaceBetween: 24 },
					1024: { slidesPerView: 3, spaceBetween: 30 }
				}
			});
		}

		const servicesCarousel = document.querySelector(".hv-services-carousel");
		if (servicesCarousel && !initializedSwipers.has(servicesCarousel)) {
			const servicesTrackDir = getCurrentLanguage() === "en" ? "ltr" : "rtl";
			const controls = servicesCarousel.parentElement.querySelector(".hv-home-services__controls");
			const prevEl = controls?.querySelector(".hv-home-services__arrow--prev");
			const nextEl = controls?.querySelector(".hv-home-services__arrow--next");
			enforceServicesDirection(servicesCarousel, servicesTrackDir);

			initSwiper(".hv-services-carousel", {
				loop: false,
				speed: window.matchMedia("(prefers-reduced-motion: reduce)").matches ? 0 : 600,
				navigation: { prevEl, nextEl },
				a11y: {
					prevSlideMessage: prevEl?.getAttribute("aria-label"),
					nextSlideMessage: nextEl?.getAttribute("aria-label")
				},
				grabCursor: true,
				rtl: servicesTrackDir === "rtl",
				initialSlide: 0,
				centeredSlides: false,
				slidesOffsetBefore: 28,
				slidesOffsetAfter: 96,
				slidesPerView: "auto",
				spaceBetween: 22,
				freeMode: {
					enabled: true,
					sticky: false,
					momentumRatio: 0.8
				},
				breakpoints: {
					768: {
						spaceBetween: 28,
						slidesOffsetBefore: 36,
						slidesOffsetAfter: 88
					},
					1025: {
						spaceBetween: 28,
						slidesOffsetBefore: 28,
						slidesOffsetAfter: 28
					}
				},
				on: {
					init: function() {
						enforceServicesDirection(this.el, servicesTrackDir);
						if (typeof this.changeLanguageDirection === "function") {
							this.changeLanguageDirection(servicesTrackDir);
						}
						this.slideTo(0, 0, false);
						this.update();
					},
					resize: function() {
						enforceServicesDirection(this.el, servicesTrackDir);
						this.update();
					}
				}
			});
		}

		const homeArtists = document.querySelector("[data-hv-home-artists]");
		if (homeArtists && !initializedSwipers.has(homeArtists)) {
			const controls = homeArtists.parentElement;
			const nextEl = controls.querySelector(".hv-home-artists__arrow--next");
			const prevEl = controls.querySelector(".hv-home-artists__arrow--prev");
			const slideCount = homeArtists.querySelectorAll(".swiper-slide").length;
			const gap = parseFloat(getComputedStyle(homeArtists).getPropertyValue("--hv-home-artist-gap")) || 16;
			initSwiper("[data-hv-home-artists]", {
				slidesPerView: "auto",
				spaceBetween: gap,
				// Leave enough slides to loop even at the widest layout.
				loop: slideCount >= 9,
				centerInsufficientSlides: true,
				grabCursor: true,
				longSwipesRatio: 0.35,
				speed: window.matchMedia("(prefers-reduced-motion: reduce)").matches ? 0 : 480,
				navigation: { nextEl, prevEl },
				a11y: {
					nextSlideMessage: nextEl?.getAttribute("aria-label"),
					prevSlideMessage: prevEl?.getAttribute("aria-label")
				}
			});
		}

		const artistServices = document.querySelector(".hv-artist-services__carousel");
		if (artistServices && !initializedSwipers.has(artistServices)) {
			const rail = artistServices.parentElement;
			const nextEl = rail.querySelector(".hv-artist-services__arrow--next");
			const prevEl = rail.querySelector(".hv-artist-services__arrow--prev");
			artistServices.querySelectorAll("img").forEach((image) => {
				const hideBrokenImage = () => { image.hidden = true; };
				image.addEventListener("error", hideBrokenImage, { once: true });
				if (image.complete && !image.naturalWidth) hideBrokenImage();
			});
			const canLoop = artistServices.hasAttribute("data-hv-loop-services");
			const serviceCount = artistServices.querySelectorAll(".swiper-slide").length;
			initSwiper(".hv-artist-services__carousel", {
				slidesPerView: 1.5,
				spaceBetween: 14,
				loop: canLoop,
				centerInsufficientSlides: true,
				speed: window.matchMedia("(prefers-reduced-motion: reduce)").matches ? 0 : 320,
				navigation: { nextEl, prevEl },
				a11y: {
					nextSlideMessage: nextEl?.getAttribute("aria-label"),
					prevSlideMessage: prevEl?.getAttribute("aria-label")
				},
				breakpoints: {
					768: { slidesPerView: 2.5, spaceBetween: 20, loop: canLoop },
					1024: { slidesPerView: 3, spaceBetween: 24, loop: canLoop },
					1025: { slidesPerView: 5, spaceBetween: 24, loop: canLoop && serviceCount > 5 }
				}
			});
		}

		const artistProjects = document.querySelector(".hv-artist-projects-carousel");
		if (artistProjects && !initializedSwipers.has(artistProjects)) {
			initSwiper(".hv-artist-projects-carousel", {
				loop: true,
				speed: 600,
				grabCursor: true,
				slidesPerView: 1.15,
				spaceBetween: 20,
				autoplay: {
					delay: 5000,
					disableOnInteraction: false,
					pauseOnMouseEnter: true
				},
				pagination: {
					el: ".hv-artist-projects-carousel .swiper-pagination",
					clickable: true
				},
				breakpoints: {
					640: { slidesPerView: 2.1, spaceBetween: 24 },
					1024: { slidesPerView: 2.8, spaceBetween: 28 }
				}
			});
		}
	};

	const initWhenReady = () => {
		if (document.readyState === "loading") {
			document.addEventListener("DOMContentLoaded", () => {
				setTimeout(initAllSwipers, 100);
			});
		} else {
			setTimeout(initAllSwipers, 100);
		}
	};

	initWhenReady();

	window.addEventListener("load", () => {
		setTimeout(initAllSwipers, 200);
	});

	window.addEventListener("resize", handleResize, { passive: true });

	if (window.MutationObserver) {
		const observer = new MutationObserver((mutations) => {
			let shouldReinit = false;
			mutations.forEach((mutation) => {
				if (mutation.addedNodes.length > 0) {
					mutation.addedNodes.forEach((node) => {
						if (node.nodeType === 1) {
							if (node.classList && node.classList.contains('hv-gallery-carousel') ||
								node.querySelector && node.querySelector('.hv-gallery-carousel')) {
								shouldReinit = true;
							}
						}
					});
				}
			});
			if (shouldReinit) {
				setTimeout(initAllSwipers, 300);
			}
		});

		observer.observe(document.body, {
			childList: true,
			subtree: true
		});
	}

	if (window.addEventListener) {
		document.addEventListener('visibilitychange', () => {
			if (!document.hidden) {
				setTimeout(() => {
					initializedSwipers.forEach((swiper) => {
						if (swiper && typeof swiper.update === 'function') {
							try {
								swiper.update();
							} catch (e) {
								console.warn("Error updating Swiper on visibility change:", e);
							}
						}
					});
				}, 100);
			}
		});
	}
})();
