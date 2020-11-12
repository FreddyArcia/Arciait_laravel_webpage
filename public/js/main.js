function intro() {
    const tl = gsap.timeline();
        tl.to(".intro .text", { y: "0%", duration: .4, stagger: 0.25, ease: "ease"});
    return tl;
}

function middle() {
    const tl = gsap.timeline();
        tl.to(".slider", { y: "-100%", duration: .6, delay: 1, ease: "ease"});
        tl.to(".intro", { y: "-100%", duration: .4, ease: "ease"}, "-=.6");
        tl.fromTo("#header", { opacity: 0 }, { opacity: 1, duration: .6 });
        tl.fromTo(".contBullet", { opacity: 0 }, { opacity: 1, duration: .6 }, "-=.6");

    return tl;
    ;
}

function conclusión () {
    const tl = gsap.timeline();
    tl.fromTo( '#banner1capa1', {transform: 'translate(-100vw, 0px)', opacity: 0}, {transform: 'translate(0vw, 0px)', opacity: 1, duration: .75});
    tl.fromTo( '#banner1capa2', {transform: 'translate(-100vw, 0px)', opacity: 0}, {transform: 'translate(4.1%, -2.7%)', opacity: 1, duration: .75}, "-=.75");
    tl.fromTo( '#banner1capa3', {transform: 'translate(-100vw, 0px)', opacity: 0}, {transform: 'translate(9.1%, -6%)', opacity: 1, duration: .75}, "-=.75");
    tl.fromTo( '#banner1capa4', {transform: 'translate(-100vw, 0px)', opacity: 0}, {transform: 'translate(0px, 0px)', opacity: 1, duration: .75}, "-=.35");
    tl.fromTo( '#banner1capa5', {transform: 'translate(-100vw, 0px)', opacity: 0}, {transform: 'translate(0vw, 0px)', opacity: 1, duration: .75}, "-=.25");
    tl.fromTo( '#banner1capa6', {transform: 'translate(-100vw, 0px)', opacity: 0}, {transform: 'translate(0vw, 0px)', opacity: 1, duration: .75}, "-=.15");

    tl.fromTo( '#banner1capa3', {transform: 'translate(9.1%, -6%)'}, {transform: 'translate(0px, 0px)', duration: 1}, "-=.1");
    tl.fromTo( '#banner1capa2', {transform: 'translate(4.1%, -2.7%)'}, {transform: 'translate(0px, 0px)', duration: 1}, "-=.9");
    return tl;
}

// stitch them together in a master timeline...
const introPage = gsap.timeline();
introPage.add(intro())
    .add(middle())
    .add(conclusión())

//macro
const mousePad1 = document.querySelector('.mousePad1');
const elementBase1 = document.querySelector('.elementBase1');

//element by element
const collectionItem1 = document.querySelector('.contBanner img');
mousePad1.addEventListener('mousemove', (e) => {
    let xAxis = (window.innerWidth / 3 - e.pageX) / 30;
    let yAxis = (window.innerHeight / 3 - e.pageY) / 30;
    elementBase1.style.transform = 'rotateY(' + (-1 * xAxis) + 'deg) rotateX(' + yAxis + 'deg)'
})

//Animate In
mousePad1.addEventListener("mouseenter", (e) => {
    elementBase1.style.transition = "all 0.1s ease";
    //items inter
});

//Animate Out
mousePad1.addEventListener("mouseleave", (e) => {
    elementBase1.style.transition = "all 0.4s ease";
    elementBase1.style.transform = 'rotateY(0deg) rotateX(0deg)';
});

//Service
//DS
const mousePadService = document.querySelectorAll('.mousePadService');
const mousePadService01 = document.querySelectorAll('.mousePadService01');
const mousePadService02 = document.querySelectorAll('.mousePadService02');
const mousePadService03 = document.querySelectorAll('.mousePadService03');
mousePadService.forEach((item, index) => {
    item.addEventListener('mousemove', (e) => {
        mousePadService01[index].style.transform = 'translateY(1vw)';
        mousePadService02[index].style.transform = 'translateY(.5vw)';
        mousePadService03[index].style.transform = 'translateY(-.5vw)';
    })
    //Animate Out
    item.addEventListener("mouseleave", (e) => {
        mousePadService01[index].style.transform = 'translate(0px)';
        mousePadService02[index].style.transform = 'translate(0px)';
        mousePadService03[index].style.transform = 'translate(0px)';
    });
})

//Active menu services
const activeDesarSodft = document.querySelector('.activeDesarSodft');
const activeMarkDigit = document.querySelector('.activeMarkDigit');
const activeDisWeb = document.querySelector('.activeDisWeb');
const activeAnimaWeb = document.querySelector('.activeAnimaWeb');
const inicioBanner = document.querySelector('.inicioBanner');
const activeMet = document.querySelector('.activeMet');
const activeCasosEx = document.querySelector('.activeCasosEx');

activeDesarSodft.addEventListener('click', (e) => {
    serviceMenu(0)
})
activeMarkDigit.addEventListener('click', (e) => {
    serviceMenu(1)
})
activeDisWeb.addEventListener('click', (e) => {
    serviceMenu(3)
})
activeAnimaWeb.addEventListener('click', (e) => {
    serviceMenu(2)
})
inicioBanner.addEventListener('click', (e) => {
    $('html,body').animate({
        scrollTop: ($("#section0").offset().top) - 0
    });
})
activeMet.addEventListener('click', (e) => {
    $('html,body').animate({
        scrollTop: ($("#section2").offset().top) - 0
    });
})
activeCasosEx.addEventListener('click', (e) => {
    $('html,body').animate({
        scrollTop: ($("#section3").offset().top) - 0
    });
})
function serviceMenu(i) {
    itemService.forEach((item, index) => {
        item.classList.remove('active');
    })
    controllerServiceItem[i].classList.add('active');
    controllerService.style.transform = 'translateX(0vw)';
    bypassLighting(i);
    itemService[i].classList.add('active');
    $('html,body').animate({
        scrollTop: ($("#section1").offset().top) - 0
    });
}
//action click service
const itemService = document.querySelectorAll('.contServices > .item');

itemService.forEach((item, index) => {
    item.addEventListener('click', (e) => {
        itemService.forEach((item, index) => {
            item.classList.remove('active');
        })
        controllerServiceItem[index].classList.add('active');
        controllerService.style.transform = 'translateX(0vw)';
        bypassLighting(index);
        item.classList.add('active');
        $('html,body').animate({
            scrollTop: ($("#section1").offset().top) - 0
        });
    })
})

//action click service inter
const controllerService = document.querySelector('.controllerService');
const controllerServiceItem = document.querySelectorAll('.controllerService > .item');
controllerServiceItem.forEach((item, index) => {
    item.addEventListener('click', (e) => {
        itemService.forEach((item, index) => {
            itemService[index].classList.remove('active');
            controllerServiceItem[index].classList.remove('active');
            item.classList.remove('active');
        })
        bypassLighting(index);
        itemService[index].classList.add('active');
        item.classList.add('active');
        $('html,body').animate({
            scrollTop: ($("#section1").offset().top) - 0
        });
    })
})

//action click close service inter
const closeService = document.querySelector('.closeService');
closeService.addEventListener('click', (e) =>{
    itemService.forEach((item, index) => {
        itemService[index].classList.remove('active');
        controllerServiceItem[index].classList.remove('active');
        item.classList.remove('active');
        bypassLighting(index);
    })
    controllerService.style.transform = 'translateX(120vw)';
})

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
    $(secciones).each(function (i){
        $(secciones[i]).attr('id', 'section'+i);
        $('.contBullet').append('<span class="bullet hoverDesign" id="Bsection'+i+'" onclick="actionBullet(this)"></span>');

        bullets = $('.bullet');

        if(i === startSections){
            $(bullets[i]).addClass('active');
            $(secciones[i]).addClass('active');
        }
    });
}

function activeSection(i) {
    $(secciones).removeClass('active');
    $(secciones[i]).addClass('active');
    $(bullets).removeClass('active');
    $(bullets[i]).addClass('active');
}

function actionBullet(i){
    let x = $(i).index();
        goToSection(x);
        $('#header').addClass('hidden');
};

function goToSection(id) {
    $('html,body').animate({
        scrollTop: ($("#section" + id).offset().top) - 0
    });
}

function stikyHeader() {
    if ($('#header').height() > 100) {
        $('#header').addClass('transparent');
    } else {
        $('#header').removeClass('transparent');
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
    stikyHeader();
    agregaid();
    funcionCamaleonica();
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

//jup to page
/*$(window).on("scroll", function () {
    let scrollHeight = $(document).height();
    let scrollPosition = $(window).height() + $(window).scrollTop();
    let identificador;
    let URLJUMP = $("#URLJUMP").attr('href');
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
});*/
/*function smoothScroll(id) {
    $('html,body').animate({
        scrollTop: ($("#" + id).offset().top) - 120
    });
}*/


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
