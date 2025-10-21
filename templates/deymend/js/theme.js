document.addEventListener("DOMContentLoaded", function () {
    if (window.jQuery) {
        $('#telefon').mask('(000) 000-0000');
    } else {
        console.error('jQuery yüklenemedi!');
    }
});


$('.title_vertical_menu').click(function() {
    const menu = $('.vertical_menu');
    menu.classList.toggle('active');
});

new Swiper('.swiper-main-container', {
    clickable: true,
    navigation: {
        nextEl: '.swiper-main-container .swiper-button-next',
        prevEl: '.swiper-main-container .swiper-button-prev',
    },
    loop: false,
    spaceBetween: 1,
    pagination: {
        el: '.swiper-pagination',
        clickable: true,
        renderBullet: function (index, className) {
            return '<span class="' + className + '">' + (index + 1) + '</span>';
        },
    },

});




new Swiper('.slick-lite-product-list .swiper-container', {
    clickable: true,
    navigation: {
        nextEl: '.swiper-container .buttonNext___2mOCa',
        prevEl: '.swiper-container .buttonBack___1mlaL',
    },
    loop: false,
    paginationClickable: true,
    slidesPerView: 3,
    pagination: {
        el: '.swiper-pagination',
        clickable: true,
        renderBullet: function (index, className) {
            return '<span class="' + className + '">' + (index + 1) + '</span>';
        },
    },

});

new Swiper('.slick-lite-product-list.v2 .swiper-container', {
    clickable: true,
    navigation: {
        nextEl: '.swiper-container .buttonNext___2mOCa',
        prevEl: '.swiper-container .buttonBack___1mlaL',
    },
    loop: false,
    paginationClickable: true,
    slidesPerView: 4,
    pagination: {
        el: '.swiper-pagination',
        clickable: true,
        renderBullet: function (index, className) {
            return '<span class="' + className + '">' + (index + 1) + '</span>';
        },
    },

});


new Swiper('.slick-lite-comments-list .swiper-container', {
    clickable: true,
    navigation: {
        nextEl: '.slick-lite-comments-list .swiper-button-next',
        prevEl: '.slick-lite-comments-list .swiper-button-prev',
    },
    loop: false,
    slidesPerView: 1,
    pagination: {
        el: '.swiper-pagination',
        clickable: true,
        renderBullet: function (index, className) {
            return '<span class="' + className + '">' + (index + 1) + '</span>';
        },
    },

});