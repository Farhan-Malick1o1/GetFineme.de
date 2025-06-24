$('body').on("click",'.book_ap_btn', function(){
    $(".cart_section").toggleClass('cart_section_show')
    $('.book_btn_section').removeClass('book_btn_section_show')
})



$('.navbar-toggler').on('click', function(){
    $('body').toggleClass('overflow-hidden')
})
// feature carousel 
$('.feature_carousel').slick({
    slidesToShow: 3,
    responsive: [
      {
        breakpoint: 1024,
        settings: {
          
        }
      },
      {
        breakpoint: 800,
        settings: {
          slidesToShow: 2,
          slidesToScroll: 2,
          infinite:false
        }
      },
      {
        breakpoint: 480,
        settings: {
          slidesToShow: 1,
          slidesToScroll: 1,
          arrows:true,
          infinite:false


      }
    }
      
    ]
  });
// service_carousel
$('.service_carousel').slick({
    slidesToShow: 3,
    responsive: [
      {
        breakpoint: 1024,
        settings: {
          
        }
      },
      {
        breakpoint: 800,
        settings: {
          slidesToShow: 2,
          slidesToScroll: 2,
          infinite:false

        }
      },
      {
        breakpoint: 480,
        settings: {
          slidesToShow: 1,
          slidesToScroll: 1,
          arrows:true,
          infinite:false



      }
    }
      
    ]
  });

// benifit_carousel
$('.benifit_carousel').slick({
    slidesToShow: 3,
    responsive: [
      {
        breakpoint: 1024,
        settings: {
          
        }
      },
      {
        breakpoint: 800,
        settings: {
          slidesToShow: 2,
          slidesToScroll: 2,
          infinite:false

        }
      },
      {
        breakpoint: 480,
        settings: {
          slidesToShow: 1,
          slidesToScroll: 1,
          arrows:true,
          infinite:false



      }
    }
      
    ]
  });