const menuOpenButton = document.querySelector("#menu-open-button");
const menuCloseButton = document.querySelector("#menu-close-button");

// menuOpenButton.addEventListener('click' , () =>{
//     // Toggle mobile menu visibility
//     document.body.classList.toggle("show-mobile-menu");
// })

// // menuCloseButton.addEventListener('click' , () =>{
// //     // Toggle mobile menu visibility
// //     document.body.classList.toggle("close-mobile-menu");
// // })
// menuCloseButton.addEventListener('click',() => menuOpenButton.click());

menuOpenButton.addEventListener("click", () => {
  document.body.classList.add("show-mobile-menu");
});

menuCloseButton.addEventListener("click", () => {
  document.body.classList.remove("show-mobile-menu");
});



// swipper installation
const swiper = new Swiper('.slider-container', {
  direction: 'horizontal',
  loop: true,
  spaceBetween: 30,

  pagination: {
    el: '.swiper-pagination',
    clickable: true,
    dynamicBullets:true
  },

  navigation: {
    nextEl: '.swiper-button-next',
    prevEl: '.swiper-button-prev',
  },

//   Respnsive breakpoints
breakpoints:{
    0:{
        slidesPerView:1
    },
    768:{
        slidesPerView:2
    },
    1024:{
        slidesPerView:3
    },
}
});

