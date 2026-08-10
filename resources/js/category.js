import Swiper from 'swiper';
import { FreeMode } from 'swiper/modules';
import 'swiper/css';

document.addEventListener('DOMContentLoaded', () => {
  const slider = document.querySelector('.category-swiper');

  if (!slider) return;

  let swiper = null;

  const initSwiper = () => {
    if (window.innerWidth < 1400 && !swiper) {
      swiper = new Swiper(slider, {
        modules: [FreeMode],
        slidesPerView: 'auto',
        spaceBetween: 12, // Odstęp między buttonami zamiast gap w CSS
        freeMode: true,
        grabCursor: true,
        nested: true,
        observer: true,
        observeParents: true,
      });
    }

    if (window.innerWidth >= 1400 && swiper) {
      swiper.destroy(true, true);
      swiper = null;
    }
  };

  initSwiper();

  window.addEventListener('resize', initSwiper);
});