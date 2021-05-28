export class Intro {
    constructor() {
        //header
        this.header = document.querySelector('#header');
        //Intro element
        this.introElement = document.querySelector('.intro');
        this.introText = this.introElement.querySelectorAll('.intro .text');
        this.slider = document.querySelector('.slider');
        this.contBullet = document.querySelector('.contBullet');
        //Banner Element
        this.itemBanner = document.querySelectorAll('.itemBanner');


    }
    introAction = () => {
        const tl = gsap.timeline();
        this.introText.forEach(item => {
            tl.to(item, { y: "0%", duration: .6, ease: "ease"});
        })

        this.middle();
    }
    middle = () => {
        const tl = gsap.timeline();

        tl.to(this.slider, { y: "-100%", duration: .8, delay: 2, ease: "ease"});
        tl.to(this.introElement, { y: "-100%", duration: .8, ease: "ease"}, "-=.7");

        tl.fromTo(this.header, { opacity: 0 }, { opacity: 1, duration: .6 });
        tl.fromTo(this.contBullet, { opacity: 0 }, { opacity: 1, duration: .6 }, "-=.8");
        tl.fromTo(this.contBullet, { opacity: 0 }, { opacity: 1, duration: .6 }, "-=.8");


        setTimeout ( function () {
            window.intro.conclusion()
        }, 3500)

    }
    conclusion = () => {
        const tl = gsap.timeline();
        tl.fromTo( this.itemBanner[0], {transform: 'translate(-100vw, 0px)', opacity: 0}, {transform: 'translate(0vw, 0px)', opacity: 1, duration: .75});
        tl.fromTo( this.itemBanner[1], {x: '-100vw', y: '0', opacity: 0}, {x: '4.2%', y: '-3%', opacity: 1, duration: .75}, "-=.75");
        tl.fromTo( this.itemBanner[2], {x: '-100vw', y: '0', opacity: 0}, {x: '9.2%', y: '-6.15%', opacity: 1, duration: .75}, "-=.75");
        tl.fromTo( this.itemBanner[3], {transform: 'translate(-100vw, 0px)', opacity: 0}, {transform: 'translate(0px, 0px)', opacity: 1, duration: .75}, "-=.35");
        tl.fromTo( this.itemBanner[4], {transform: 'translate(-100vw, 0px)', opacity: 0}, {transform: 'translate(0vw, 0px)', opacity: 1, duration: .75}, "-=.25");
        tl.fromTo( this.itemBanner[5], {transform: 'translate(-100vw, 0px)', opacity: 0}, {transform: 'translate(0vw, 0px)', opacity: 1, duration: .75}, "-=.15");
        tl.fromTo( this.itemBanner[2], {x: '9.2%', y: '-6.15%'}, {x: '0%', y: '0%', duration: .8}, "-=.2");
        tl.fromTo( this.itemBanner[1], {x: '4.2%', y: '-3%'}, {x: '0%', y: '0%', duration: .8}, "-=.8");

    }
}

window.intro = new Intro();
