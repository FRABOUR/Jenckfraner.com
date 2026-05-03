(function ($) {
    "use strict";

    function headerStyle() {
        if ($('.main-header').length) {
            var windowpos = $(window).scrollTop();
            var siteHeader = $('.main-header');
            var scrollLink = $('.scroll-to-top');
            if (windowpos >= 200) {
                siteHeader.addClass('fixed-header');
                scrollLink.fadeIn(300);
            } else {
                siteHeader.removeClass('fixed-header');
                scrollLink.fadeOut(300);
            }
        }
    }
    headerStyle();

    function stickyHeader() {
        if ($('.main-header').length) {
            var sticky = $('.main-header'),
                scroll = $(window).scrollTop();
            if (scroll >= 265) sticky.addClass('fixed-header');
            else sticky.removeClass('fixed-header');
        };
    }
    $('.navbar-toggle').click(function () {
        $('.navbar-collapse').slideToggle();
    });
    if ($('.main-header .navigation li.dropdown ul').length) {
        $('.main-header .navigation li.dropdown').append('<div class="dropdown-btn"><span class="fa fa-angle-down"></span></div>');
        $('.main-header .navigation li.dropdown .dropdown-btn').on('click', function () {
            $(this).prev('ul').slideToggle(500);
        });
        $('.main-header .navigation li.dropdown > a,.hidden-bar .side-menu li.dropdown > a').on('click', function (e) {
            e.preventDefault();
        });
    }
    if ($('.lightbox-image').length) {
        $('.lightbox-image').fancybox({
            openEffect: 'fade',
            closeEffect: 'fade',
            helpers: {
                media: {}
            }
        });
    }
    if ($('.count-box').length) {
        $('.count-box').appear(function () {
            var $t = $(this),
                n = $t.find(".count-text").attr("data-stop"),
                r = parseInt($t.find(".count-text").attr("data-speed"), 10);
            if (!$t.hasClass("counted")) {
                $t.addClass("counted");
                $({
                    countNum: $t.find(".count-text").text()
                }).animate({
                    countNum: n
                }, {
                    duration: r,
                    easing: "linear",
                    step: function () {
                        $t.find(".count-text").text(Math.floor(this.countNum));
                    },
                    complete: function () {
                        $t.find(".count-text").text(this.countNum);
                    }
                });
            }
        }, {
            accY: 0
        });
    }
    if ($('.sponsors-carousel-two').length) {
        $('.sponsors-carousel-two').owlCarousel({
            loop: true,
            margin: 30,
            nav: true,
            smartSpeed: 500,
            autoplay: 4000,
            navText: ['<span class="fa fa-angle-left"></span>', '<span class="fa fa-angle-right"></span>'],
            responsive: {
                0: {
                    items: 1
                },
                600: {
                    items: 3
                },
                800: {
                    items: 4
                },
                1024: {
                    items: 4
                },
                1200: {
                    items: 5
                }
            }
        });
    }

    if ($('.owl-carousel').length) {
        $('.owl-carousel').owlCarousel({
            loop: true,
            margin: 10,
            nav: true,
            navText: ['<span class="fa fa-angle-left"></span>', '<span class="fa fa-angle-right"></span>'],
            slideBy: 1,
            responsive: {
                0: {
                    items: 1
                },
                768: {
                    items: 2
                },
                1200: {
                    items: 3
                }
            }, onInitialized: adjustCarouselHeight, 
            onResized: adjustCarouselHeight, 
            onTranslated: adjustCarouselHeight 
        })
        function adjustCarouselHeight() {
            var maxHeight = 0;
      
            $('.owl-carousel .owl-item.active').each(function() {
              var thisHeight = $(this).height();
              if (thisHeight > maxHeight) {
                maxHeight = thisHeight;
              }
            });
     
            $('.owl-stage-outer').height(maxHeight);
          }
      
    }
    if ($('.accordion-box').length) {
        $(".accordion-box").on('click', '.acc-btn', function () {
            var outerBox = $(this).parents('.accordion-box');
            var target = $(this).parents('.accordion');
            if ($(this).hasClass('active') !== true) {
                $('.accordion .acc-btn').removeClass('active');
            }
            if ($(this).next('.acc-content').is(':visible')) {
                return false;
            } else {
                $(this).addClass('active');
                $(outerBox).children('.accordion').removeClass('active-block');
                $(outerBox).find('.accordion').children('.acc-content').slideUp(300);
                target.addClass('active-block');
                $(this).next('.acc-content').slideDown(300);
            }
        });
    }



    if ($('#contact-form').length) {

        $('#contact-form').validate({
            rules: {
                username: {
                    required: true
                },
                email: {
                    required: true,
                    email: true
                },
                select: {
                    required: true
                },
                message: {
                    required: true
                }
            },
            submitHandler: function () {
                $('#contact-form').addClass('form-valid');
            }
        });


        $('#contact-form').submit(function (e) {
            e.preventDefault();
            var postdata = $(this).serialize();
            if ($(this).hasClass('form-valid')) {
                $.ajax({
                    type: 'POST',
                    url: 'php/sendemail.php',
                    data: postdata,
                    dataType: 'json',
                });
                $('#contact-form').append("<p class='thank-you'>Votre message a bien été envoyé. Nous vous en" +
                    " remercions. </br> Nous y répondrons dans les meilleurs délais. :)</p>");
                $('#contact-form')[0].reset();

            }
        });
    }




    if ($('#contact-form2').length) {
        $("#contact-form2").validate({
            rules: {
                username: {
                    required: true,
                },
                email: {
                    required: true,
                    email: true,
                },
                phone: {
                    required: true,
                },
                attachment: {
                    required: true,
                    extension: "pdf|doc|docx",
                },
            },
            messages: {
                attachment: "only pdf, doc, docx",
            },
            submitHandler: function () {
                $("#contact-form2").addClass("form-valid");
            },
        });

        $('#contact-form2').submit(function (e) {
            e.preventDefault();
            if ($(this).hasClass('form-valid')) {
                $.ajax({
                    type: "POST",
                    url: "php/sendemail.php",
                    data: new FormData(this),
                    processData: false,
                    contentType: false,
                    success: function (response) {
                        $('#contact-form2').append("<p class='thank-you'>Votre message a bien été envoyé. Nous vous en" +
                            " remercions. </br> Nous y répondrons dans les meilleurs délais. :)</p>");
                        $('#contact-form2')[0].reset();
                    },
                    error: function (jqXHR, textStatus, errorThrown) {
                        $('#contact-form2').append("<p class='thank-you'>Votre message n'a pas été corrigé.</p>");
                    }
                });

            }
        });
    }


    if ($('.scroll-to-target').length) {
        $(".scroll-to-target").on('click', function () {
            var target = $(this).attr('data-target');
            $('html, body').animate({
                scrollTop: $(target).offset().top
            }, 1500);
        });
    }

    function galleryMasonaryLayout() {
        if ($('.masonary-layout').length) {
            $('.masonary-layout').isotope({
                layoutMode: 'masonry'
            });
        }
        if ($('.post-filter').length) {
            $('.post-filter li').children('span').click(function () {
                var Self = $(this);
                var selector = Self.parent().attr('data-filter');
                $('.post-filter li').children('span').parent().removeClass('active');
                Self.parent().addClass('active');
                $('.filter-layout').isotope({
                    filter: selector,
                    animationOptions: {
                        duration: 500,
                        easing: 'linear',
                        queue: false
                    }
                });
                return false;
            });
        }
        if ($('.post-filter.has-dynamic-filter-counter').length) {
            var activeFilterItem = $('.post-filter.has-dynamic-filter-counter').find('li');
            activeFilterItem.each(function () {
                var filterElement = $(this).data('filter');
                console.log(filterElement);
                var count = $('.gallery-content').find(filterElement).length;
                $(this).children('span').append('<span class="count"><b>' + count + '</b></span>');
            });
        };
    }
    if ($('.wow').length) {
        var wow = new WOW({
            boxClass: 'wow',
            animateClass: 'animated',
            offset: 250,
            mobile: true,
            live: true
        });
        wow.init();
    }
    var mh = 0;



    function windowSize() {
        if ($(window).width() < '1200') {
            $(".service-block2 .content .top-area").removeAttr('style');
        } else {
            $(".service-block2 .content .top-area").each(function () {
                if (mh < $(this).outerHeight()) {
                    mh = $(this).outerHeight()
                }
            })
            $(".service-block2 .content .top-area").height(mh);
        }
    }


    $(window).on('scroll', function () {
        stickyHeader();
        headerStyle();

    });
    $(window).on('load', function () {
        galleryMasonaryLayout();
        windowSize();
    });
    $(window).on('resize', function () {
        galleryMasonaryLayout();
        windowSize();
    });



})(window.jQuery);
