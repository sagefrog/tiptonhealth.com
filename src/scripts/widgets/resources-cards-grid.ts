/**
 * sf-resources-cards-grid widget JavaScript functionality
 */

/* eslint-disable no-undef, no-unused-vars */

// Minimal Swiper instance contract this widget relies on.
type SwiperInstance = {
	destroy: (...args: [boolean?, boolean?]) => void;
};

// Window shape for the Elementor frontend runtime and optional Swiper fallback.
type ElementorFrontendWindow = Window & {
	Swiper?: new (
		...args: [HTMLElement, Record<string, unknown>]
	) => SwiperInstance;
	elementorFrontend?: {
		utils?: {
			swiper?: new (
				...args: [HTMLElement, Record<string, unknown>]
			) => SwiperInstance | Promise<SwiperInstance>;
		};
		hooks?: {
			addAction: (...args: [string, (scope: unknown) => void]) => void;
		};
	};
	jQuery?: {
		(...args: [unknown]): {
			on: (...args: [string, () => void]) => void;
			get: (...args: [number]) => HTMLElement | undefined;
		};
	};
};

const MOBILE_BREAKPOINT = '(max-width: 768px)';

// Track active Swiper instances per widget root so we can cleanly destroy on desktop.
const swiperInstances = new WeakMap<HTMLElement, SwiperInstance>();

// Track resize listeners so each widget binds exactly one handler.
const resizeHandlers = new WeakMap<HTMLElement, () => void>();

// Build Swiper config and wire the custom previous/next buttons when available.
function getSwiperOptions(widget: HTMLElement) {
	const prevButton = widget.querySelector<HTMLElement>(
		'.sf-resources-cards-grid__carousel-button--prev',
	);
	const nextButton = widget.querySelector<HTMLElement>(
		'.sf-resources-cards-grid__carousel-button--next',
	);

	const options: Record<string, unknown> = {
		slidesPerView: 'auto',
		spaceBetween: 28,
		speed: 500,
		grabCursor: true,
		watchOverflow: true,
	};

	if (prevButton && nextButton) {
		options.navigation = {
			prevEl: prevButton,
			nextEl: nextButton,
		};
	}

	return options;
}

// Toggle DOM classes needed by Swiper only when carousel mode is active.
function setCarouselClasses(widget: HTMLElement, active: boolean) {
	const items = widget.querySelector<HTMLElement>(
		'.sf-resources-cards-grid__items',
	);
	if (!items) {
		return;
	}

	const slides = Array.from(items.children) as HTMLElement[];

	widget.classList.toggle('sf-resources-cards-grid--carousel-active', active);
	widget.classList.toggle('swiper', active);
	items.classList.toggle('swiper-wrapper', active);

	slides.forEach((slide) => {
		slide.classList.toggle('swiper-slide', active);
	});
}

// Create a Swiper instance using Elementor's helper first, with global fallback.
async function createSwiper(
	widget: HTMLElement,
): Promise<SwiperInstance | null> {
	const globalWindow = window as ElementorFrontendWindow;
	const options = getSwiperOptions(widget);
	const swiperHandler = globalWindow.elementorFrontend?.utils?.swiper;

	if (swiperHandler) {
		const instance = new swiperHandler(widget, options);
		return Promise.resolve(instance);
	}

	if (globalWindow.Swiper) {
		return new globalWindow.Swiper(widget, options);
	}

	return null;
}

// Mobile-only carousel behavior:
// - initialize once when entering mobile
// - destroy and reset classes when leaving mobile
async function toggleCarousel(widget: HTMLElement) {
	const isMobile = window.matchMedia(MOBILE_BREAKPOINT).matches;
	const instance = swiperInstances.get(widget);

	if (isMobile && !instance) {
		setCarouselClasses(widget, true);
		const newInstance = await createSwiper(widget);
		if (newInstance) {
			swiperInstances.set(widget, newInstance);
		}
		return;
	}

	if (!isMobile && instance) {
		instance.destroy(true, true);
		swiperInstances.delete(widget);
		setCarouselClasses(widget, false);
	}
}

// Setup a single widget instance and register responsive lifecycle hooks.
function bindWidget(widget: HTMLElement) {
	if (!widget.querySelector('.sf-resources-cards-grid__items')) {
		return;
	}

	if (!resizeHandlers.has(widget)) {
		const handleResize = () => {
			void toggleCarousel(widget);
		};
		window.addEventListener('resize', handleResize);
		resizeHandlers.set(widget, handleResize);
	}

	void toggleCarousel(widget);
}

// Initialize all matching widgets in a scope (document or Elementor-rendered subtree).
function initWidgetsInScope(scope: ParentNode = document) {
	const widgets = scope.querySelectorAll<HTMLElement>(
		'.sf-resources-cards-grid',
	);
	widgets.forEach((widget) => {
		bindWidget(widget);
	});
}

export function initSfResourcesCardsGrid() {
	// Initial load support for both immediate and deferred DOM readiness.
	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', () => {
			initWidgetsInScope();
		});
	} else {
		initWidgetsInScope();
	}

	const globalWindow = window as ElementorFrontendWindow;
	if (!globalWindow.jQuery) {
		return;
	}

	// Elementor editor/frontend hook so widgets added dynamically are initialized too.
	globalWindow.jQuery(window).on('elementor/frontend/init', () => {
		globalWindow.elementorFrontend?.hooks?.addAction(
			'frontend/element_ready/resources_cards_grid.default',
			(scope: unknown) => {
				const jqueryScope = scope as {
					get?: (index: number) => HTMLElement | undefined;
				};
				const element = jqueryScope.get?.(0);
				if (element) {
					initWidgetsInScope(element);
				}
			},
		);
	});
}
