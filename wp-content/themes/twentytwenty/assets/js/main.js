       var $scrollTopBtn=$('#scrollTopBtn');
       var $win=$(window);
       $win.on('scroll',function(){
        if($(this).scrollTop()>700){$scrollTopBtn.addClass('actived')
    }else{$scrollTopBtn.removeClass('actived')}});
$scrollTopBtn.on('click',function(){$('html, body').animate({scrollTop:0},500)});
function openMiniPopup(popupTriggerBtn,popup,cssClass){$(popupTriggerBtn).on('click',function(e){e.preventDefault();$(this).toggleClass(cssClass);$(popup).toggleClass(cssClass)})}
openMiniPopup('.make-appointment-btn','#make-appointment-box','active')
openMiniPopup('.gallery-trigger','#gallery-items','active')

$('.navbar-toggler').on('click',function(){$('.navbar-collapse').addClass('menu-opened')})
$('.close-mobile-menu').on('click',function(e){$('.navbar-collapse').removeClass('menu-opened')});
$win.on('scroll',function(){if($win.width()>=320){var $stickyNavbar=$('.main-header'),$secondaryNavbar=$('.secondary-nav');if($win.scrollTop()>150){$stickyNavbar.addClass('is-sticky')}else{$stickyNavbar.removeClass('is-sticky')}
if($secondaryNavbar.length){if($win.scrollTop()>$secondaryNavbar.offset().top-100){$secondaryNavbar.addClass('secondary-nav-sticky')}else{$secondaryNavbar.removeClass('secondary-nav-sticky')}}}});$('.secondary-nav-internal-navigation .nav__link').on("click",function(e){e.preventDefault();$('html, body').animate({scrollTop:$('#'+$(this).data('scroll')).offset().top-140},1000)});$(window).on("scroll",function(){$('section').each(function(){if($(window).scrollTop()>$(this).offset().top-141){var sectionID=$(this).attr('id');$('.secondary-nav-internal-navigation .nav__link').removeClass('active');$('.secondary-nav-internal-navigation .nav__link[data-scroll="'+sectionID+'"]').addClass('active')}})});
$('.outer-menu ul li a').on('click', function (e) {
		var element = $(this).parent('li');
		if (element.hasClass('dropdown')) {
			$('.dropdown>a').on("click", function (e) {
				e.preventDefault();
			});
		}
		if (element.hasClass('open')) {
			element.removeClass('open');
			element.find('li').removeClass('open');
			element.find('ul').slideUp(200, "");
		} else {
			element.addClass('open');
			element.children('ul').slideDown(200, "");
			element.siblings('li').children('ul').slideUp(200, "");
			element.siblings('li').removeClass('open');
			element.siblings('li').find('li').removeClass('open');
			element.siblings('li').find('ul').slideUp(200, "");
		}
	});
(function ($) {
    "use strict";

    var $window = $(window); 
    var $body = $('body'); 

    /* Preloader Effect */
    $window.on('load', function(){
        $(".preloader").fadeOut(600);
    });

})(jQuery);


 function equalizeSlickSlideHeights(sliderSelector) {
    var maxHeight = 0;

    // Reset all to auto first
    $(sliderSelector).find('.testimonial-content').css('height', 'auto');

    // Find the max height
    $(sliderSelector).find('.slick-slide').each(function () {
      var thisHeight = $(this).find('.testimonial-content').outerHeight();
      if (thisHeight > maxHeight) maxHeight = thisHeight;
    });

    // Apply the max height
    $(sliderSelector).find('.testimonial-content').css('height', maxHeight + 'px');
  }

  $(document).ready(function () {
    var slider = $('.testimonial-slider');

    slider.on('setPosition', function () {
      equalizeSlickSlideHeights(slider);
    });

    slider.slick({
      slidesToShow: 3,
      slidesToScroll: 1,
      autoplay: true,
      arrows: true,
      dots: false,
      responsive: [
        { breakpoint: 992, settings: { slidesToShow: 2 } },
        { breakpoint: 767, settings: { slidesToShow: 1 } }
      ]
    });
  });

 new WOW().init();

 /* Init Counter */
	if ($('.counter').length) {
		$('.counter').counterUp({ delay: 5, time: 2000 });
  }

    /* Image Reveal Animation */
	if ($('.reveal').length) {
        gsap.registerPlugin(ScrollTrigger);
        let revealContainers = document.querySelectorAll(".reveal");
        revealContainers.forEach((container) => {
            let image = container.querySelector("img");
            let tl = gsap.timeline({
                scrollTrigger: {
                    trigger: container,
                    toggleActions: "play none none none"
                }
            });
            tl.set(container, {
                autoAlpha: 1
            });
            tl.from(container, 1, {
                xPercent: -100,
                ease: Power2.out
            });
            tl.from(image, 1, {
                xPercent: 100,
                scale: 1,
                delay: -1,
                ease: Power2.out
            });
        });
    }

     jQuery(document).ready(function() {
            jQuery('.gallery-row').magnificPopup({
            delegate: 'a',
            type: 'image',
            closeOnContentClick: false,
            closeBtnInside: false,
            mainClass: 'mfp-with-zoom mfp-img-mobile',
            image: {
              verticalFit: true,
            },
            gallery: {
              enabled: true
            },
            zoom: {
              enabled: true,
              duration: 500, // don't foget to change the duration also in CSS
              opener: function(element) {
                return element.find('img');
              }
            }
            
          });
        });