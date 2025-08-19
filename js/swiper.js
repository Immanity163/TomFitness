const swiper = new Swiper('.swiper', {
  // Optional parameters
  direction: 'horizontal',
  centerSliders: true,
  loop: false,
  slidesPerView: 1,

  // If we need pagination
  pagination: {
    el: '.swiper-pagination',
    dynamicBullets: true,
  },

  breakpoints:{

    1024:{
      slidesPerView: 3,
      spaceBetween: 1,
    }, 

    768:{
      slidesPerView: 2,
      spaceBetween: 30,
    }, 


  },

  // Navigation arrows
  navigation: {
    nextEl: '.swiper-button-next',
    prevEl: '.swiper-button-prev',
  },

  // And if we need scrollbar
  scrollbar: {
    el: '.swiper-scrollbar',
  },
});


