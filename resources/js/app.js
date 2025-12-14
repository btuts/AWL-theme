import Alpine from 'alpinejs';
import collapse from '@alpinejs/collapse';

Alpine.plugin(collapse);

window.Alpine = Alpine;

Alpine.start();

window.addEventListener('load', function() {
	if (typeof Swiper !== 'undefined' && document.querySelector('.victories-swiper')) {
		new Swiper('.victories-swiper', {
			slidesPerView: 1.2,
			spaceBetween: 24,
			loop: true,
			navigation: {
				nextEl: '#victories-next',
				prevEl: '#victories-prev',
			},
			breakpoints: {
				640: {
					slidesPerView: 1.5,
					spaceBetween: 20
				},
				768: {
					slidesPerView: 1.3,
					spaceBetween: 24
				},
				1024: {
					slidesPerView: 2.2,
					spaceBetween: 24
				},
				1280: {
					slidesPerView: 2.2,
					spaceBetween: 16
				}
			}
		});
	}

	// Info boxes swiper (mobile/tablet only)
	if (typeof Swiper !== 'undefined' && document.querySelector('.info-boxes-swiper')) {
		new Swiper('.info-boxes-swiper', {
			slidesPerView: 1,
			spaceBetween: 16,
			loop: true,
			navigation: {
				nextEl: '#info-boxes-next',
				prevEl: '#info-boxes-prev',
			},
			breakpoints: {
				768: {
					slidesPerView: 2,
					spaceBetween: 0
				}
			}
		});
	}
});