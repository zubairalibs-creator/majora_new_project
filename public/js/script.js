
$(document).ready(function () {
    // Initialize Slick carousel for collections and new arrivals
    var $carousel = $('.cards');
    $carousel.slick({
        dots: false,
        infinite: true,
        autoplay: false,
        speed: 300,
        slidesToShow: 6,
        slidesToScroll: 1,
        arrows: false,
        responsive: [
            { breakpoint: 1200, settings: { slidesToShow: 4 } },
            { breakpoint: 992, settings: { slidesToShow: 3 } },
            { breakpoint: 768, settings: { slidesToShow: 2 } },
            { breakpoint: 480, settings: { slidesToShow: 1 } }
        ]
    });

    // Connect custom arrows for collections
    $('.collections .bi-chevron-left').click(function () {
        $carousel.slick('slickPrev');
    });
    $('.collections .bi-chevron-right').click(function () {
        $carousel.slick('slickNext');
    });

    // Initialize Slick carousel for featured fashion dress
    var $cardsDiv = $('.cards-div');
    $cardsDiv.slick({
        dots: false,
        infinite: true,
        autoplay: false,
        speed: 300,
        slidesToShow: 5,
        slidesToScroll: 1,
        arrows: false,
        responsive: [
            { breakpoint: 1200, settings: { slidesToShow: 4 } },
            { breakpoint: 992, settings: { slidesToShow: 3 } },
            { breakpoint: 768, settings: { slidesToShow: 2 } },
            { breakpoint: 480, settings: { slidesToShow: 1 } }
        ]
    });

    // Connect custom arrows for featured fashion dress
    $('.carousel-icon.left').click(function () {
        $cardsDiv.slick('slickPrev');
    });
    $('.carousel-icon.right').click(function () {
        $cardsDiv.slick('slickNext');
    });
});



// Color selection
const colors = document.querySelectorAll('.color-circle');
colors.forEach(color => {
    color.addEventListener('click', () => {
        colors.forEach(c => c.classList.remove('selected'));
        color.classList.add('selected');
    });
});

// Quantity buttons
const qtyBtns = document.querySelectorAll('.qty-btn');
qtyBtns.forEach(btn => {
    btn.addEventListener('click', () => {
        const input = btn.parentElement.querySelector('.qty-input');
        let value = parseInt(input.value);
        if (btn.textContent === '+') value++;
        else if (btn.textContent === '-' && value > 1) value--;
        input.value = value;
    });
});


const minRange = document.getElementById('minRange');
const maxRange = document.getElementById('maxRange');
const minPrice = document.getElementById('minPrice');
const maxPrice = document.getElementById('maxPrice');

minRange.addEventListener('input', () => {
    if (parseInt(minRange.value) > parseInt(maxRange.value)) {
        minRange.value = maxRange.value;
    }
    minPrice.textContent = `$${minRange.value}`;
});

maxRange.addEventListener('input', () => {
    if (parseInt(maxRange.value) < parseInt(minRange.value)) {
        maxRange.value = minRange.value;
    }
    maxPrice.textContent = `$${maxRange.value}`;
});

