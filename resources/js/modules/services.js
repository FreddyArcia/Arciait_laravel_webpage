export class Services {
    constructor() {
        if(document.querySelector('.controllerService')) {
            this.activeDesarSodft = document.querySelector('.activeDesarSodft');
            this.activeMarkDigit = document.querySelector('.activeMarkDigit');
            this.activeDisWeb = document.querySelector('.activeDisWeb');
            this.activeAnimaWeb = document.querySelector('.activeAnimaWeb');
            this.inicioBanner = document.querySelector('.inicioBanner');
            this.activeMet = document.querySelector('.activeMet');
            this.activeCasosEx = document.querySelector('.activeCasosEx');
            //action click service
            this.itemService = document.querySelectorAll('.contServices > .item');
            //action click service inter
            this.controllerService = document.querySelector('.controllerService');
            this.controllerServiceItem = document.querySelectorAll('.controllerService > .item');
            //action click close service inter
            this.closeService = document.querySelector('.closeService');
        }
    }
    setServices = () => {
        if(document.querySelector('.controllerService')) {
            this.activeDesarSodft.addEventListener('click', (e) => {
                this.serviceMenu(0)
            })
            this.activeMarkDigit.addEventListener('click', (e) => {
                this.serviceMenu(1)
            })
            this.activeDisWeb.addEventListener('click', (e) => {
                this.serviceMenu(3)
            })
            this.activeAnimaWeb.addEventListener('click', (e) => {
                this.serviceMenu(2)
            })
            this.inicioBanner.addEventListener('click', (e) => {
                $('html,body').animate({
                    scrollTop: ($("#section0").offset().top) - 0
                });
            })
            this.activeMet.addEventListener('click', (e) => {
                $('html,body').animate({
                    scrollTop: ($("#section2").offset().top) - 30
                });
            })
            this.activeCasosEx.addEventListener('click', (e) => {
                $('html,body').animate({
                    scrollTop: ($("#section3").offset().top) - 30
                });
            })

            //action click service

            this.itemService.forEach((item, index) => {
                item.addEventListener('click', (e) => {
                    this.itemService.forEach((item, index) => {
                        item.classList.remove('active');
                    })
                    this.controllerServiceItem[index].classList.add('active');
                    this.controllerService.style.transform = 'translateX(0vw)';
                    bypassLighting(index);
                    item.classList.add('active');
                    $('html,body').animate({
                        scrollTop: ($("#section1").offset().top) - 30
                    });
                })
            })
            //action click service inter
            this.controllerServiceItem.forEach((item, index) => {
                item.addEventListener('click', (e) => {
                    this.itemService.forEach((item, index) => {
                        this.itemService[index].classList.remove('active');
                        this.controllerServiceItem[index].classList.remove('active');
                        item.classList.remove('active');
                    })
                    bypassLighting(index);
                    this.itemService[index].classList.add('active');
                    item.classList.add('active');
                    $('html,body').animate({
                        scrollTop: ($("#section1").offset().top) - 30
                    });
                })
            })
            //action click close service inter
            this.closeService.addEventListener('click', (e) => {
                this.itemService.forEach((item, index) => {
                    this.itemService[index].classList.remove('active');
                    this.controllerServiceItem[index].classList.remove('active');
                    item.classList.remove('active');
                    bypassLighting(index);
                })
                this.controllerService.style.transform = 'translateX(120vw)';
            })
        }
    }
    serviceMenu = (i) => {
        if(document.querySelector('.controllerService')) {
            this.itemService.forEach((item, index) => {
                item.classList.remove('active');
            })
            this.controllerServiceItem[i].classList.add('active');
            this.controllerService.style.transform = 'translateX(0vw)';
            bypassLighting(i);
            this.itemService[i].classList.add('active');
        }
    }
}
window.services = new Services();
