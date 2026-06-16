import Swiper from './../../../vendor/swiper/swiper-bundle.min.js'

window.Swiper = Swiper;

new Swiper('#swiper-testimonials', {
    slidesPerView: 1,
    spaceBetween: 24,
    // centeredSlides: true,
    // initialSlide: 2,
    autoHeight: true,
    loop: true,

    navigation: {
        nextEl: '.js-testimonials-next',
        prevEl: '.js-testimonials-prev',
    },

    breakpoints: {
        992: {
            slidesPerView: 2,
        },
        1024: {
            slidesPerView: 2,
        },
        // 2208: {
        // slidesPerView: 5,
        // },
    },
});

if (window.AppConfig.levels) {
    let i;
    let level;
    for (i in window.AppConfig.levels) {
        level = window.AppConfig.levels[i];

        if (document.getElementById('swiper-modules-' + level)) {
            new Swiper('#swiper-modules-' + level, {
                slidesPerView: 1,
                spaceBetween: 24,

                navigation: {
                    nextEl: '.js-modules-' + level + '-next',
                    prevEl: '.js-modules-' + level + '-prev',
                },

                breakpoints: {
                    992: {
                        slidesPerView: 2,
                    },
                    1024: {
                        slidesPerView: 3,
                    },
                },
            });
        }
    }
}
