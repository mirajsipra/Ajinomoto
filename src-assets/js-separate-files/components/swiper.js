import Swiper from 'swiper';

import {
  Autoplay,
  EffectFade,
  EffectCards,
  Pagination,
  Navigation,
  Thumbs,
  Controller
} from 'swiper/modules';

const heroBgSwiper = new Swiper(".hero-bg-swiper .swiper", {
  modules: [Pagination, Autoplay, EffectFade, EffectCards],
  speed: 1000,
  loop: true,
  slidesPerView: "auto",
  effect: 'fade',
  fadeEffect: {
    crossFade: true
  },
  autoplay: {
    delay: 2000,
    disableOnInteraction: false,
  },
});

const heroSwiper = new Swiper(".hero-caption .swiper", {
  modules: [Pagination, Autoplay, EffectFade, Controller],
  speed: 1000,
  loop: true,
  slidesPerView: "auto",
  effect: 'fade',
  grabCursor: true,
  fadeEffect: {
    crossFade: true
  },
  pagination: {
    el: '.hero-caption__pagination',
    clickable: true,
  },
  controller: {
    by: 'slide',
    control: heroBgSwiper,
  },
  autoplay: {
    delay: 2000,
    disableOnInteraction: false,
  },
});

var collectionSwiper = new Swiper(".collections-swiper .swiper-init", {
  slidesPerView: 'auto',
  // loop: true,
  grabCursor: true,
});

function showImages(index) {
  let allImages = document.querySelectorAll(".featured-collection__images-wrapper .image-wrapper");
  if (allImages) {
    allImages.forEach(element => {
      element.classList.remove("show");
    });
    allImages[index].classList.add("show");
  }
}

var featuredCollectionSwiper = new Swiper(".featured-collection--swiper .swiper-init", {
  slidesPerView: 3.2,
  spaceBetween: 30,
  centeredSlides: true,
  loop: true,
  grabCursor: true,
  on: {
    init: function () {
      // Initialize the swiper
      var swiper = this;

      // Get all slides using querySelectorAll
      var slides = document.querySelectorAll(".featured-collection--swiper .swiper-init .swiper-slide");

      // Attach mouseenter event listeners to each slide
      slides.forEach(function (slide, index) {
        slide.addEventListener('mouseenter', function () {
          var slideIndexString = slide.getAttribute('data-swiper-slide-index');
          var slideIndex = parseInt(slideIndexString, 10);
          showImages(slideIndex);
        });
        slide.addEventListener('mouseleave', function () {
          let activeImage = document.querySelector(".featured-collection__images-wrapper .image-wrapper.show");
          if (activeImage) {
            activeImage.classList.remove("show");
          }
        });
      });
    }
  },
  breakpoints: {
    768: {
      slidesPerView: 3.5,
      spaceBetween: 40,
    },
    992: {
      slidesPerView: 3.7,
      spaceBetween: 60,
    },
    1200: {
      slidesPerView: 4.7,
      spaceBetween: 80,
    },
  },
});


var testimonialSwiper = new Swiper(".testimonials .swiper-init", {
  modules: [Navigation],
  slidesPerView: 'auto',
  centeredSlides: true,
  loop: true,
  grabCursor: true,
  navigation: {
    nextEl: ".swiper-button-next",
    prevEl: ".swiper-button-prev",
  },
});

var instaFeedSwiper = new Swiper(".insta-feed .swiper-init", {
  slidesPerView: 'auto',
  loop: true,
  grabCursor: true,
});

// Featured Product: pdp.html

var recommendedProductSwiper = new Swiper(".recommended-products .swiper-init", {
  slidesPerView: 2.1,
  spaceBetween: 15,
  //   loop: true,
  grabCursor: true,
  breakpoints: {
    992: {
      slidesPerView: 2.5,
    },
    1400: {
      slidesPerView: 3.2,
    },
  },
});

// Product Detail Gallery: pdp.html

var productThumbNav = new Swiper(".product-detail .product-detail__thumbs-nav", {
  slidesPerView: 'auto',
  freeMode: true,
  watchSlidesProgress: true,
  breakpoints: {
    992: {
      slidesPerView: 6,
    },
  },
});

var productMainSwiper = new Swiper(".product-detail .product-detail__main-swiper", {
  modules: [Navigation, Thumbs],
  loop: true,
  navigation: {
    nextEl: ".swiper-button-next",
    prevEl: ".swiper-button-prev",
  },
  thumbs: {
    swiper: productThumbNav,
  },
});

//  Product How To Use: pdp.html
var productUsageSwiper = new Swiper(".product-how-to-use .product-usage-swiper", {
  modules: [Navigation],
  slidesPerView: "auto",
  centeredSlides: true,
  loop: true,
  grabCursor: true,
  navigation: {
    nextEl: ".swiper-button-next",
    prevEl: ".swiper-button-prev",
  },
});

//  Brand Story: brand-story.html
var brandStory = new Swiper(".brandStory", {
  modules: [Autoplay],
  slidesPerView: 1.15,
  spaceBetween: 16,
  grabCursor: true,
  breakpoints: {
    768: {
      slidesPerView: 2,
    },
    992: {
      slidesPerView: 3,
    },
    1200: {
      slidesPerView: 4,
    },
  },
  autoplay: {
    delay: 2000,
    disableOnInteraction: false,
  },
});

//  Product Usage on Brand Page: product-usage.html
var productUsage = new Swiper(".productUsage", {
  modules: [Navigation],
  slidesPerView: 1,
  loop: true,
  grabCursor: true,
  navigation: {
    nextEl: ".swiper-button-next",
    prevEl: ".swiper-button-prev",
  },
});

//  Discover More: discover-more.html
var discoverMoreSwiper = new Swiper(".discover-more-recipe__swiper .discover-more", {
  slidesPerView: 2.2,
  spaceBetween: 16,
  grabCursor: true,
  breakpoints: {
    992: {
      slidesPerView: 2.5,
    },
    1400: {
      slidesPerView: 4,
    },
  },
});

var featuredRecipeSwiper = new Swiper(".featured-recipes__swiper .swiper-init", {
  slidesPerView: 'auto',
  grabCursor: true,
});


var usageImages = new Swiper(".product-usage .swiper--images", {
  modules: [Navigation, EffectCards, Controller],
  effect: "cards",
  grabCursor: true,
  navigation: {
    nextEl: ".swiper-button-next",
    prevEl: ".swiper-button-prev",
  },
});
var usageTextContent = new Swiper(".product-usage .swiper--text-content", {
  modules: [Navigation, Controller],
  slidesPerView: 'auto',
  autoHeight: true,
  grabCursor: true,
  navigation: {
    nextEl: ".swiper-button-next",
    prevEl: ".swiper-button-prev",
  },
});

usageTextContent.controller.control = usageImages;
usageImages.controller.control = usageTextContent;
