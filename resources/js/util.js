
// variables
var baseUrl = document.getElementsByTagName('base')[0].href;
var content = $('#contGeneral');
var secciones = content.children();
var nav = $('.fatherList').offset();
var navTop = nav.top;
var logo = $('#contLogo');
var video = $('.autoplayVideo');
var altoDePantalla = $(window).height();
var anchoDePantalla = $(window).width();
var isMobile = {
    Android: function () {
        return navigator.userAgent.match(/Android/i);
    },
    BlackBerry: function () {
        return navigator.userAgent.match(/BlackBerry/i);
    },
    iOS: function () {
        return navigator.userAgent.match(/iPhone|iPad|iPod/i);
    },
    Opera: function () {
        return navigator.userAgent.match(/Opera Mini/i);
    },
    Windows: function () {
        return navigator.userAgent.match(/IEMobile/i);
    },
    any: function () {
        return (isMobile.Android() || isMobile.BlackBerry() || isMobile.iOS() || isMobile.Opera() || isMobile.Windows());
    }
};

function buscarP() {
    if ($('p').hasClass('p1')) {
        $('p').addClass('p1');
    } else {
        $('p').addClass('p1');
    }
}


//Cambia el color del menú y el logo según el fondo
function funcionCamaleonica() {
    $(secciones).each(function () {
        var _thisOffset = $(this).offset();
        var _actPosition = _thisOffset.top - $(window).scrollTop();

        if (_actPosition <= nav.top && _actPosition + $(this).height() > 400) {
            $("#fondoHeader").removeClass("light dark").addClass($(this).hasClass("light") ? "light" : "dark").css('background',$(this).attr('rel'));
            $("#body").removeClass("light dark").addClass($(this).hasClass("light") ? "light" : "dark").css('background',$(this).attr('rel'));
            $(".p1, h1").removeClass("light dark").addClass($(this).hasClass("light") ? "light" : "dark");
            $(".pagination").removeClass("light dark").addClass($(this).hasClass("light") ? "light" : "dark");
            if(nav.top>0&&nav.top<=1){
                $("#fondoHeader").removeClass("transparent noTransparent").addClass($(this).hasClass("transparent") ? "transparent" : "noTransparent").css('background',$(this).css('background-color'));
            }
            else{
                $("#fondoHeader").removeClass("transparent noTransparent");
            }

            $("#nav").removeClass("light dark").addClass($(this).hasClass("light") ? "light" : "dark");
            $("#contLogo").removeClass("light dark").addClass($(this).hasClass("light") ? "light" : "dark");
            return false;
        }
    });
}


$('#header').removeClass('subActive');
$('.desplegable').mouseover(function() {
    if (anchoDePantalla >= 1025) {
        $('#header').addClass('subActive');
    }
});
$('.desplegable').mouseout(function() {
    if (anchoDePantalla >= 1025) {
        $('#header').removeClass('subActive');
    }
});

$('.desplegable').click(function () {
    if (anchoDePantalla <= 1024) {
        if($(this).hasClass('active')){
            $('.desplegable').removeClass('active');
        } else {
            $('#header').addClass('subActive');
            $('.desplegable').removeClass('active');
            $(this).addClass('active');
        }
    }
});


function stikyHeader() {
    if ($('#header').height() > 100) {
        $('#header').addClass('transparent');
    } else {
        $('#header').removeClass('transparent');
    }
}


//Activa y desactiva los videos cuando son vicibles
function activarVideo() {
    $(video).each(function () {
        var _thisOffsetVideo = $(this).offset();
        var _actPositionVideo = _thisOffsetVideo.top - $(window).scrollTop();
        if (_actPositionVideo < (navTop + 350) && _actPositionVideo + $(this).height() > 220) {
            if (anchoDePantalla < 600) {
                if ($(video).hasClass('videoMobile')) {
                    $(this).trigger('play');
                } else {
                    $(this).trigger('pause');
                }
            } else {
                if ($(video).hasClass('videoMobile')) {
                    $(this).trigger('play');
                } else {
                    $(this).trigger('pause');
                }
            }
        } else {
            $(this).trigger('pause');
        }
    });
}


//Animaciones



function elementAnimate() {
    var stopId;
    var progress = -100;
    var element = $(".animateExample");
    function step(timestamp) {
        if(progress >= 0){
            cancelAnimationFrame(stopId);
            return;
        } else {
            progress = progress + 2;
            element.css("transform", 'translate(' + progress + 'vw, 0px)');
            stopId = window.requestAnimationFrame(step);
        }
    }
    window.requestAnimationFrame(step);
}
function bannerAnimate1() {
    var capa1 = document.getElementById('banner1capa1');
    var capa2 = document.getElementById('banner1capa2');
    var capa3 = document.getElementById('banner1capa3');
    var capa4 = document.getElementById('banner1capa4');
    var capa5 = document.getElementById('banner1capa5');
    var capa6 = document.getElementById('banner1capa6');
    var capa7 = document.getElementById('banner1capa7');
    var capa8 = document.getElementById('banner1capa8');
    var capa9 = document.getElementById('banner1capa9');
    //Pas01
    var animateCapa1 = capa1.animate([
        {opacity: '0'},
        {opacity: '1'}
    ], {
        duration: 2800,
        easing: 'ease',
        iterations: 1,
        direction: 'alternate',
        fill: 'forwards',
        delay: 1000
    });


    //Paso2
    var animateCapa2 = capa2.animate([
        {transform: 'translate(-100vw, 0px)', opacity: 0},
        {transform: 'translate(0vw, 0px)', opacity:1}
    ], {
        duration: 1000,
        easing: 'ease',
        iterations: 1,
        direction: 'alternate',
        fill: 'forwards',
    });

    //Paso3
    var animateCapa3 = capa3.animate([
        {transform: 'translate(-100vw, 0px)', opacity: 0},
        {transform: 'translate(22.5px, -12px)', opacity: 1}
    ], {
        duration: 1200,
        easing: 'ease',
        iterations: 1,
        direction: 'alternate',
        fill: 'forwards',
    });
    animateCapa3.onfinish = function() {
        animateCapa3Paso2()
    };
    function animateCapa3Paso2() {
        animateCapa3 = capa3.animate([
            {transform: 'translate(22.5px, -12px)'},
            {transform: 'translate(0vw, 0px)'}
        ], {
            duration: 800,
            easing: 'ease',
            iterations: 1,
            direction: 'alternate',
            fill: 'forwards',
            delay: 600
        });

    }


    //Paso4
    var animateCapa5 = capa5.animate([
        {transform: 'translate(-100vw, 0px)', opacity: 0},
        {opacity: '1'},
        {transform: 'translate(42.5px, -24px)', opacity: 1}
    ], {
        duration: 1400,
        easing: 'ease',
        iterations: 1,
        direction: 'alternate',
        fill: 'forwards',
    });
    animateCapa5.onfinish = function() {
        animateCapa5Paso2()
    };
    function animateCapa5Paso2() {
        animateCapa5 = capa5.animate([
            {transform: 'translate(42.5px, -24px)'},
            {transform: 'translate(0vw, 0px)'}
        ], {
            duration: 800,
            easing: 'ease',
            iterations: 1,
            direction: 'alternate',
            fill: 'forwards',
            delay: 200
        });

        animateCapa5.onfinish = function() {
            animateCapa5Paso3()
        };
    }
    function animateCapa5Paso3() {

    }


    //Paso5
    var animateCapa4 = capa4.animate([
        {transform: 'translate(-100vw, 0px)', opacity: 0},
        {transform: 'translate(0vw, 0px)', opacity: 1}
    ], {
        duration: 1800,
        easing: 'ease',
        iterations: 1,
        direction: 'alternate',
        fill: 'forwards',
    });
    //Paso6
    var animateCapa6 = capa6.animate([
        {transform: 'translate(0px, -100vh)', opacity: 0},
        {transform: 'translate(0px, 0px)', opacity: 1}
    ], {
        duration: 1000,
        easing: 'ease',
        iterations: 1,
        direction: 'alternate',
        fill: 'forwards',
        delay: 800
    });
    //Paso7
    var animateCapa7 = capa7.animate([
        {transform: 'translate(0px, -100vh)', opacity: 0},
        {transform: 'translate(0px, 0px)', opacity: 1}
    ], {
        duration: 1000,
        easing: 'ease',
        iterations: 1,
        direction: 'alternate',
        fill: 'forwards',
        delay: 900
    });
    //Paso8
    var animateCapa8 = capa8.animate([
        {transform: 'translate(0px, -100vh)', opacity: 0},
        {transform: 'translate(0px, 0px)', opacity: 1}
    ], {
        duration: 1000,
        easing: 'ease',
        iterations: 1,
        direction: 'alternate',
        fill: 'forwards',
        delay: 1000
    });
    //Paso9
    var animateCapa9 = capa9.animate([
        {transform: 'translate(0px, -100vh)', opacity: 0},
        {transform: 'translate(0px, 0px)', opacity: 1}
    ], {
        duration: 1000,
        easing: 'ease',
        iterations: 1,
        direction: 'alternate',
        fill: 'forwards',
        delay: 1100
    });
}
bannerAnimate1();


function animation() {
    $('.fadeIn').each(function (i) {
        var this_offset = $(this).offset();
        var bottom_of_object = this_offset.top + 200;
        var bottom_of_window = $(window).scrollTop() + $(window).height();

        if (bottom_of_window > bottom_of_object) {
            $(this).animate({'opacity': '1'}, 1000);
        }
    });

    $('.fadeInTop').each(function (i) {
        var this_offsetTop = $(this).offset();
        var bottom_of_objectTop = this_offsetTop.top + 10;
        var bottom_of_windowTop = $(window).scrollTop() + $(window).height();

        if (bottom_of_windowTop > bottom_of_objectTop) {
            $(this).animate({'opacity': '1', 'top': '0px'}, {'top': '0px'}, 1000);
            //$(this).animate({'top':'0px'},1000);
        }
    });
    $('.fadeInTopRight').each(function (i) {
        var this_offsetTop = $(this).offset();
        var bottom_of_objectTop = this_offsetTop.top + 100;
        var bottom_of_windowTop = $(window).scrollTop() + $(window).height();

        if (bottom_of_windowTop > bottom_of_objectTop) {
            $(this).addClass('activo');
        }
        /*if (bottom_of_windowTop > (bottom_of_objectTop * 2)) {
            $('.fadeInTopRight').removeClass('activo');
        }*/
    });
    $('.fadeInTopLeft').each(function (i) {
        var this_offsetTop = $(this).offset();
        var bottom_of_objectTop = this_offsetTop.top + 100;
        var bottom_of_windowTop = $(window).scrollTop() + $(window).height();

        if (bottom_of_windowTop > bottom_of_objectTop) {
            $(this).addClass('activo');
        }
        /*if (bottom_of_windowTop > (bottom_of_objectTop * 2)) {
            $('.fadeInTopLeft').removeClass('activo');
        }*/
    });

}


//responsive
function responsive() {
    if (anchoDePantalla < 600) {
        $('#nav').removeClass('tablet');
        $('#nav').addClass('mobile');
        $('.paddingWidth').addClass('noPaddingWidth');
        $('.paddingWidth').removeClass('paddingWidth');
    } else if (anchoDePantalla < 900) {
        $('#nav').removeClass('mobile');
        $('#nav').addClass('tablet');
    } else {
        $('#nav').removeClass('tablet');
        $('#nav').removeClass('mobile');
        $('.noPaddingWidth').addClass('paddingWidth');
        $('.noPaddingWidth').removeClass('noPaddingWidth');
    }
}



$(document).ready(function () {
    activarVideo();
    animation();
    responsive();
    stikyHeader();
    buscarP();
    if ($.fn.slick) {
        crearSlick();
    }
    funcionCamaleonica();
    activaMenu();
});

$(window).scroll(function () {
    nav = $('.fatherList').offset();
    navTop = nav.top;
    activarVideo();
    animation();
    stikyHeader();
    funcionCamaleonica();

});

$(window).resize(function () {
    altoDePantalla = $(window).height();
    anchoDePantalla = $(window).width();
    responsive();
});

//jup to page
$(window).on("scroll", function () {
    var scrollHeight = $(document).height();
    var scrollPosition = $(window).height() + $(window).scrollTop();
    var identificador;
    var URLJUMP = $("#URLJUMP").attr('href');
    if (URLJUMP != undefined) {
        if ((scrollHeight - scrollPosition) / scrollHeight === 0) {
            if ($('.sectionUrljump').hasClass('activo')) {
                $('.sectionUrljump').addClass('float');
                $('.contExtra').addClass('activo');
                clearTimeout(identificador);
                identificador = setTimeout("window.location.href = URLJUMP;", 800);
            } else {
                $('.sectionUrljump').addClass('activo');
            }
        }
    }
});

function smoothScroll(id) {
    $('html,body').animate({
        scrollTop: ($("#" + id).offset().top) - 120
    });
}


function activaMenu(){
    var contMenu = $('#contMenuLi');
    var links = $(contMenu).find('a');
    var path = window.location.toString();
    var indxElm = 0;
    $('#btnblog').removeClass('activo');
    $.each(links, function (index, item) {
        $($(item).parent()).removeClass('nativo');
        if ($(item).attr('href') == path) {
            indxElm = index;
        }
    });
    if (path.includes('Blog')) {
        $('#btnblog').addClass('activo');
    } else {
        $($(links[indxElm]).parent()).addClass('nativo');
    }
}
