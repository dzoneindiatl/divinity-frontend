
$(".slick-slider").slick({
    slidesToShow: 1,
    slidesToScroll: 1,
    autoplay: true,
    autoplaySpeed: 4000,
    arrows: false,
    dots: true,
});

$(".slick-slider1").slick({
    slidesToShow: 1,
    slidesToScroll: 1,
    autoplay: true,
    autoplaySpeed: 4000,
    arrows: false,
    dots: true,
});

$('.slider_best_item').slick({
    arrows: true,
    dots: false,
    slidesToShow: 4,
    infinite: true,
    autoplay: true,
    responsive: [
        {
            breakpoint: 1024,
            settings: {
                slidesToShow: 3,
                centerMode: false
            }
        },
        {
            breakpoint: 767,
            settings: {
                slidesToShow: 1,
                centerMode: false
            }
        },
        {
            breakpoint: 480,
            settings: {
                slidesToShow: 1,
                centerMode: false
            }
        }
    ]
});

$('.slider_best_item1').slick({
    arrows: true,
    dots: false,
    slidesToShow: 4,
    infinite: true,
    autoplay: true,
    responsive: [
        {
            breakpoint: 1024,
            settings: {
                slidesToShow: 3,
            }
        },
        {
            breakpoint: 767,
            settings: {
                slidesToShow: 1,
            }
        },
        {
            breakpoint: 480,
            settings: {
                slidesToShow: 1,
            }
        }
    ]
});

$('.home_sale_main_inner').slick({
    arrows: true,
    dots: false,
    slidesToShow: 5,
    centerMode: true,
    centerPadding: "0",
    infinite: true,
    autoplay: true,
    responsive: [
        {
            breakpoint: 1024,
            settings: {
                slidesToShow: 3,
            }
        },
        {
            breakpoint: 767,
            settings: {
                slidesToShow: 1,
            }
        },
        {
            breakpoint: 480,
            settings: {
                slidesToShow: 1,
            }
        }
    ]
});

$('.instagram_layout_inner').slick({
    arrows: false,
    dots: true,
    slidesToShow: 5,
    slidesToScroll: 5,
    infinite: true,
    autoplay: true,
    autoplaySpeed: 3000,
    centerPadding: "0",
    responsive: [
        {
            breakpoint: 1500,
            settings: {
                slidesToShow: 4,
            }
        },
        {
            breakpoint: 1200,
            settings: {
                slidesToShow: 4,
            }
        },
        {
            breakpoint: 1024,
            settings: {
                slidesToShow: 2,
            }
        },
        {
            breakpoint: 767,
            settings: {
                slidesToShow: 1,
            }
        },
        {
            breakpoint: 480,
            settings: {
                slidesToShow: 1,
            }
        }
    ]
});

$('.testimonial-grid').slick({
    arrows: false,
    dots: true,
    slidesToShow: 3,
    slidesToScroll: 1,
    infinite: true,
    autoplay: true,
    autoplaySpeed: 3000,
    centerPadding: "20",
    responsive: [
        {
            breakpoint: 1200,
            settings: {
                slidesToShow: 3,
            }
        },
        {
            breakpoint: 1024,
            settings: {
                slidesToShow: 1,
            }
        },
        {
            breakpoint: 767,
            settings: {
                slidesToShow: 1,
            }
        },
        {
            breakpoint: 480,
            settings: {
                slidesToShow: 1,
            }
        }
    ]
});

$('.media-blog-wrapper').slick({
    arrows: true,
    dots: false,
    slidesToShow: 3,
    slidesToScroll: 1,
    infinite: true,
    autoplay: true,
    autoplaySpeed: 3000,
    variableWidth: false,
    centerPadding: "60",
    responsive: [
        {
            breakpoint: 1200,
            settings: {
                slidesToShow: 1,
            }
        },
        {
            breakpoint: 1024,
            settings: {
                slidesToShow: 1,
            }
        },
        {
            breakpoint: 767,
            settings: {
                slidesToShow: 1,
            }
        },
        {
            breakpoint: 480,
            settings: {
                slidesToShow: 1,
            }
        }
    ]
});

$('.new_collection_main_inner').slick({
    arrows: true,
    dots: false,
    slidesToShow: 4,
    slidesToScroll: 1,
    infinite: true,
    autoplay: true,
    autoplaySpeed: 3000,
    variableWidth: false,
    centerPadding: "0",
    responsive: [
        {
            breakpoint: 1200,
            settings: {
                slidesToShow: 1,
            }
        },
        {
            breakpoint: 1024,
            settings: {
                slidesToShow: 1,
            }
        },
        {
            breakpoint: 767,
            settings: {
                slidesToShow: 1,
            }
        },
        {
            breakpoint: 480,
            settings: {
                slidesToShow: 1,
            }
        }
    ]
});


$(document).ready(function(){
  if(window.innerWidth <= 768){
    $('.bond-grid').slick({
      slidesToShow:1,
      slidesToScroll:1,
      arrows:true,
      dots:false,
      infinite:true,
      autoplay:false,
      adaptiveHeight:true,
    variableWidth: false,
      
    centerPadding: "60",
    });
  }
});

$('.coll_home_slider').slick({
    arrows: false,
    dots: false,
    slidesToShow: 5,
    slidesToScroll: 1,
    autoplay: true,
    autoplaySpeed: 0,
    speed: 8000,
    pauseOnHover: false,
    pauseOnFocus: false,
    cssEase: 'linear',
    responsive: [
        {
            breakpoint: 1024,
            settings: {
                slidesToShow: 3,
            }
        },
        {
            breakpoint: 767,
            settings: {
                slidesToShow: 1,
            }
        },
        {
            breakpoint: 480,
            settings: {
                slidesToShow: 1,
            }
        }
    ]
});

(function () {
    var carouselEl = document.getElementById('carouselExampleIndicators');
    if (!carouselEl) return;
    var thumbButtons = document.querySelectorAll('.carousel-thumbnails .thumb');
    if (!thumbButtons.length) return;

    var updateThumbActive = function (index) {
        thumbButtons.forEach(function (btn) {
            btn.classList.toggle('active', Number(btn.dataset.bsSlideTo) === index);
        });
    };

    carouselEl.addEventListener('slid.bs.carousel', function (event) {
        var index = typeof event.to !== 'undefined' ? event.to : Array.prototype.indexOf.call(carouselEl.querySelectorAll('.carousel-item'), event.relatedTarget);
        updateThumbActive(index);
    });

    thumbButtons.forEach(function (btn) {
        btn.addEventListener('click', function () {
            thumbButtons.forEach(function (other) {
                other.classList.remove('active');
            });
            btn.classList.add('active');
        });
    });
})();

// MObile menu
const menuToggle = document.getElementById("menuToggle");
const mobileMenu = document.getElementById("mainNav");
menuToggle.addEventListener("click", () => {
    menuToggle.classList.toggle("active");
    mobileMenu.classList.toggle("active");

});

$('.main-nav .nav-item.mega-parent > a, .main-nav .nav-item.simple-parent > a').on('click', function (e) {
    if ($(window).width() > 1100) {
        return;
    }

    e.preventDefault();
    var $parent = $(this).closest('.nav-item');

    if ($parent.hasClass('active')) {
        $parent.removeClass('active');
    } else {
        $parent.siblings('.active').removeClass('active');
        $parent.addClass('active');
    }
});


// FOR SEARCH
  const searchInput = document.querySelector('.header-search input');
  const rotatingText = document.querySelector('.rotating_search_text');

  searchInput.addEventListener('input', function () {

    if (this.value.length > 0) {
      rotatingText.style.opacity = '0';
      rotatingText.style.visibility = 'hidden';
    } else {
      rotatingText.style.opacity = '1';
      rotatingText.style.visibility = 'visible';
    }

  });

