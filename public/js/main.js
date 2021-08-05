//bypass Lighting
function bypassLighting(index) {
    if( index === 2) {
        body.classList.remove('dark');
        body.classList.add('light');
        sectionItems[1].classList.remove('dark');
        sectionItems[1].classList.add('light');
        $(sectionItems[1]).attr('rel', '#f5f5f5');
    } else {
        sectionItems[1].classList.remove('light');
        sectionItems[1].classList.add('dark');
        body.classList.remove('light');
        body.classList.add('dark');
        body.classList.add('dark');
        $(sectionItems[1]).attr('rel', '#26303b');
    }
}

// variables
let baseUrl = document.getElementsByTagName('base')[0].href;
let content = $('#contGeneral');
let secciones = content.children();
const sectionItems = document.querySelectorAll('#contGeneral > section');
const body = document.querySelector('body');
let contSections = $('.contSections');
let nav = $('nav#nav').offset();
let navTop = nav.top;
let altoDePantalla = $(window).height();
let anchoDePantalla = $(window).width();

//Cambia el color del menú y el logo según el fondo
function funcionCamaleonica() {
    $(secciones).each(function (i) {
        let _thisOffset = $(this).offset();
        let _actPosition = _thisOffset.top - $(window).scrollTop();
        if (_actPosition <= nav.top && _actPosition + $(this).height() > 40) {
            $("#fondoHeader").removeClass("light dark").addClass($(this).hasClass("light") ? "light" : "dark").css('background',$(this).attr('rel'));
            $("#body").removeClass("light dark").addClass($(this).hasClass("light") ? "light" : "dark").css('background',$(this).attr('rel'));
            if(nav.top>0&&nav.top<=1){
                $("#fondoHeader").removeClass("transparent noTransparent").addClass($(this).hasClass("transparent") ? "transparent" : "noTransparent").css('background',$(this).css('background-color'));
            }
            else{
                $("#fondoHeader").removeClass("transparent noTransparent");
            }
            $("#nav").removeClass("light dark").addClass($(this).hasClass("light") ? "light" : "dark");
            $("#contLogo").removeClass("light dark").addClass($(this).hasClass("light") ? "light" : "dark");
            activeSection(i);
            return false;
        }
    });
}

let startSections = 0;
let bullets;
function agregaid() {
    if (secciones.length > 1){
    $(secciones).each(function (i){

            $(secciones[i]).attr('id', 'section'+i);
            $('.contBullet').append('<a href="#section'+i+'" class="bullet hoverDesign" id="Bsection'+i+'"></a>');

            bullets = $('.bullet');

            if(i === startSections){
                $(bullets[i]).addClass('active');
                $(secciones[i]).addClass('active');
            }
    });
    }
}

function activeSection(i) {
    $(secciones).removeClass('active');
    $(secciones[i]).addClass('active');
    if (bullets){
        $(bullets).removeClass('active');
        $(bullets[i]).addClass('active');
    }

}

//Animaciones


/*

function elementAnimate() {
    let stopId;
    let progress = -100;
    let element = $(".animateExample");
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
*/



/*
function animation() {
    $('.fadeIn').each(function (i) {
        let this_offset = $(this).offset();
        let bottom_of_object = this_offset.top + 200;
        let bottom_of_window = $(window).scrollTop() + $(window).height();

        if (bottom_of_window > bottom_of_object) {
            $(this).animate({'opacity': '1'}, 1000);
        }
    });

    $('.fadeInTop').each(function (i) {
        let this_offsetTop = $(this).offset();
        let bottom_of_objectTop = this_offsetTop.top + 10;
        let bottom_of_windowTop = $(window).scrollTop() + $(window).height();

        if (bottom_of_windowTop > bottom_of_objectTop) {
            $(this).animate({'opacity': '1', 'top': '0px'}, {'top': '0px'}, 1000);
            //$(this).animate({'top':'0px'},1000);
        }
    });
    $('.fadeInTopRight').each(function (i) {
        let this_offsetTop = $(this).offset();
        let bottom_of_objectTop = this_offsetTop.top + 100;
        let bottom_of_windowTop = $(window).scrollTop() + $(window).height();

        if (bottom_of_windowTop > bottom_of_objectTop) {
            $(this).addClass('activo');
        }
        /!*if (bottom_of_windowTop > (bottom_of_objectTop * 2)) {
            $('.fadeInTopRight').removeClass('activo');
        }*!/
    });
    $('.fadeInTopLeft').each(function (i) {
        let this_offsetTop = $(this).offset();
        let bottom_of_objectTop = this_offsetTop.top + 100;
        let bottom_of_windowTop = $(window).scrollTop() + $(window).height();

        if (bottom_of_windowTop > bottom_of_objectTop) {
            $(this).addClass('activo');
        }
        /!*if (bottom_of_windowTop > (bottom_of_objectTop * 2)) {
            $('.fadeInTopLeft').removeClass('activo');
        }*!/
    });

}*/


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

let lastScrollTop = 0;
window.addEventListener("scroll", function(){
    let st = window.pageYOffset || document.documentElement.scrollTop;
    if (st > lastScrollTop){
        if ($('#nav').hasClass('active')){
        } else {
            $('#header').addClass('hidden');
            $('#nav').removeClass('active');
            $('#nav .item').removeClass('active');
        }
    } else {
        $('#header').removeClass('hidden');
    }
    lastScrollTop = st;
}, false);

$(document).ready(function () {
    responsive();
    agregaid();
    funcionCamaleonica();
    $('a[href*="#"]')
        // Remove links that don't actually link to anything
        .not('[href="#"]')
        .not('[href="#0"]')
        .click(function(event) {
            // On-page links
            if (
                location.pathname.replace(/^\//, '') == this.pathname.replace(/^\//, '')
                &&
                location.hostname == this.hostname
            ) {
                // Figure out element to scroll to
                var target = $(this.hash);
                target = target.length ? target : $('[name=' + this.hash.slice(1) + ']');
                // Does a scroll target exist?
                if (target.length) {
                    // Only prevent default if animation is actually gonna happen
                    event.preventDefault();
                    $('html, body').animate({
                        scrollTop: target.offset().top
                    }, 1000, function() {
                        // Callback after animation
                        // Must change focus!
                        var $target = $(target);
                        $target.focus();
                        if ($target.is(":focus")) { // Checking if the target was focused
                            return false;
                        } else {
                            $target.attr('tabindex','-1'); // Adding tabindex for elements not focusable
                            $target.focus(); // Set focus again
                        };
                    });
                }
            }
        });
});

$(window).scroll(function () {
    nav = $('nav#nav').offset();
    navTop = nav.top;
    funcionCamaleonica();
});

$(window).resize(function () {
    altoDePantalla = $(window).height();
    anchoDePantalla = $(window).width();
    responsive();
});

//Campos llenos
let camposForm = $('.campo');
$(camposForm).change(function () {
    validaCampoLleno(this);
})

function validaCampoLleno(x) {
    let a = $(x).val()
    if (a.length > 0) {
        $(x).addClass('lleno');
    } else {
        $(x).removeClass('lleno');
    }
}


/////////////////////////////////////////////////////////////////////////////Menu
const itemMenu = document.querySelectorAll('.itemMenu');
const itemMenuInt = document.querySelectorAll('.itemMenuInt');
const fatherMenu = document.querySelector('nav#nav');
const contMenuItem = document.querySelectorAll('.fatherList .content > .item');
const animeItemMenu = document.querySelectorAll('.listaMenu li.item');
const contactForm = document.querySelectorAll('.activeContactForm');


contactForm.forEach((item, index) => {
    generalActionsMenu(item, 1);
})
itemMenu.forEach((item, index) => {
    generalActionsMenu(item, index);
});

itemMenuInt.forEach((item, index) => {
    item.addEventListener('click', () => {
        contMenuItem.forEach((item, index) => {
            item.classList.remove('active');
        })
        itemMenuInt.forEach((item, index) => {
            item.classList.remove('active');
        })
        contMenuItem[index].classList.add('active');
        itemMenuInt[index].classList.add('active');
        animeItemMenu.forEach((x, i) => {
            if(x.style.animation){
                x.style.animation = '';
            } else {
                x.style.animation = 'animeItemMenu .4s ease forwards '+(i / 7)+'s';
            }
        });
    });
});
function generalActionsMenu(a, z) {
    a.addEventListener('click', (e) => {

        $('#header').removeClass('hidden');
        if (fatherMenu.classList.contains('active')){
            fatherMenu.classList.remove('active');
            contMenuItem.forEach((item, index) => {
                item.classList.remove('active');
            })
            itemMenuInt.forEach((item, index) => {
                item.classList.remove('active');
            })
            animeItemMenu.forEach((x, i) => {
                x.style.animation = '';
            })
        } else {
            fatherMenu.classList.add('active');
            contMenuItem[z].classList.add('active');
            itemMenuInt[z].classList.add('active');
            animeItemMenu.forEach((x, i) => {
                x.style.animation = 'animeItemMenu .4s ease forwards '+(i / 7)+'s';
            });
        }
    })
}
console.log()
