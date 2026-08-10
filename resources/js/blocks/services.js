import Swiper from 'swiper';
import { FreeMode } from 'swiper/modules';
import 'swiper/css';

document.querySelectorAll('.services-swiper').forEach((el) => {
    let swiperInstance = null;
    const mediaQuery = window.matchMedia('(max-width: 767px)');

    const initOrDestroySwiper = (e) => {
        if (e.matches) {
            if (!swiperInstance) {
                swiperInstance = new Swiper(el, {
                    modules: [FreeMode],
                    slidesPerView: 1.15, // Daje idealne dopasowanie: 1 pełny + wystające kółko następnego
                    spaceBetween: 16,
                    freeMode: true,
                    grabCursor: true,
                    breakpoints: {
                        480: {
                            slidesPerView: 1.4,
                            spaceBetween: 20,
                        },
                        640: {
                            slidesPerView: 2.1,
                            spaceBetween: 24,
                        },
                    },
                });
            }
        } else {
            if (swiperInstance) {
                swiperInstance.destroy(true, true);
                swiperInstance = null;
            }
        }
    };

    initOrDestroySwiper(mediaQuery);
    mediaQuery.addEventListener('change', initOrDestroySwiper);
});