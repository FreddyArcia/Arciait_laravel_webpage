@extends('layouts/_main')

@section('description')

@endsection

@section('keywords')

@endsection

@section('headers')

@endsection
<div class="intro" style="z-index: 999999">
    <div class="intro-text">
        <h1 class="hide">
            <span class="text" style="opacity: 0">Imaginamos</span>
        </h1>
        <h1 class="hide">
            <span class="text" style="opacity: 0">Diseñamos</span>
        </h1>
        <h1 class="hide">
            <span class="text" style="opacity: 0">Creamos</span>
        </h1>
    </div>
</div>
<span class="fondo01" style="background: url({{asset('/img/home/fondoBanner01.jpg')}})"></span>
@section('content')

    <section class="sectionFullWidth flexBoxCenterCenter noTransparent dark mousePad1 banner" style="min-height: 100vh;" rel="#26303b">
        <div class="sectionBoxed contSections">
            <div class="row W100">
                <div class="column W50 elementBase1" style="">
                    <h1 class="interElement1Z1 small"><span>Transformamos</span> </h1>
                    <h1 class="interElement1Z2 small"><b>ideas</b> en </h1>
                    <h1 class="small"><span class="interElement1Z3">realidades.</span></h1>
                    <p class="interElement1Z2">Creemos en las ideas de nuestros clientes, les damos formas y trabajando siempre con
                        herramientas con altos estándares de tecnología, las llevamos a la realidad en el menor tiempo posible.</p>
                    <a class="btnGeneral interElement1Z4 activeContactForm">Conoce más</a>
                </div>
                <div class="column W50" style="position: sticky;top: 20vh;z-index: 0;">
                    <div class="contBanner" id="animateExampleDos">
                        <img id="banner1capa1" src="{{asset(url('img/banner1/capa1.png'))}}" style="transform: translate(-100vw, 0vh);">
                        <img id="banner1capa2" src="{{asset(url('img/banner1/capa2.png'))}}" style="transform: translate(-100vw, 0vh);">
                        <img id="banner1capa3" src="{{asset(url('img/banner1/capa3.png'))}}" style="transform: translate(-100vw, 0vh);">
                        <img id="banner1capa4" src="{{asset(url('img/banner1/capa4.png'))}}" style="transform: translate(-100vw, 0vh);">
                        <img id="banner1capa5" src="{{asset(url('img/banner1/capa5.png'))}}" style="transform: translate(-100vw, 0vh);">
                        <img id="banner1capa6" src="{{asset(url('img/banner1/capa6.png'))}}" style="transform: translate(0px, -100vh);">
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="sectionFullWidth flexBoxCenterCenter noTransparent dark services" rel="#26303b">
        <div class="contSections W100">
            <div class="row W100 contServices">
                <div class="column W50 item DW mousePadService">
                    <div class="contLeft">
                        <span class="partnerElement mousePadService01">Web - App</span>
                        <h1 class="titleService"><span class="mousePadService02">Desarrollo de</span><br> <span class="mousePadService03">Software</span></h1>
                    </div>
                    <div class="contRight">
                        <div class="textBox">
                            <p>
                                Realizar el más ambicioso proyecto en las tecnologías de alto desempeño es realidad con
                                nuestro equipo, gracias a nuestra experiencia trabajando en proyectos en distintas lenguas
                                y países cómo Estados unidos, Nepal, Alemania, Palestina, Colombia, enter otros.  Esto nos
                                da la experiencia y el conocimiento en tecnologías de vanguardia para asesorarte en cual
                                de ellas se adapta mejor a tu proyecto, garantizando llegar a un objetivo evolutivo a
                                precios inigualables.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="column W50 item MD mousePadService">
                    <div class="contLeft">
                        <span class="partnerElement mousePadService01">Google - facebook - twitter - linkedin</span>
                        <h1 class="titleService"><span class="mousePadService02">Marketing</span><br><span class="mousePadService03">Digital</span></h1>
                        <img src="{{asset(url('img/home/manchaGris.png'))}}" class="mancha" alt="">
                    </div>
                    <div class="contRight">
                        <div class="textBox">
                            <p>
                                Posicionar tu marca es importante, pero es aún más importante que tu público sea objetivo,
                                cuenta con nuestros para llevar tu negocio al siguiente nivel, con campañas dirigidas a los
                                clientes que desean conocerte y necesitan de ti, una estrategia con metas claras y un ROI que
                                te asegure crecimiento.
                            </p>
                            <h2 class="written">
                                !!No es la herramienta,
                                es la estrategia!!
                            </h2>
                            <p>y nosotros somo tu estrategia para creser.</p>
                        </div>
                    </div>
                </div>
                <div class="column W50 item AW mousePadService">
                    <div class="contLeft">
                        <span class="partnerElement mousePadService01">html5 - JS - 2d - 3d - redes</span>
                        <h1 class="titleService"><span class="mousePadService02">Animación</span> <br><span class="mousePadService03">Web</span><br></h1>
                    </div>
                    <div class="contRight"></div>
                </div>
                <div class="column W50 item DG mousePadService">
                    <div class="contLeft">
                        <span class="partnerElement mousePadService01">UX - UI - Redes - WEB - Apps</span>
                        <h1 class="titleService"><span class="mousePadService02">Diseño</span> <br><span class="mousePadService03">Web</span></h1>
                    </div>
                    <div class="contRight"></div>
                </div>
                <div class="controllerService">
                    <div class="item DW hoverDesign">
                        <h3 class="titleService">Desarrollo de
                            Software</h3>
                    </div>
                    <div class="item MD hoverDesign">
                        <h3 class="titleService">Marketing Digital</h3>
                    </div>
                    <div class="item AW hoverDesign">
                        <h3 class="titleService">Animación Web</h3>
                    </div>
                    <div class="item DG hoverDesign">
                        <h3 class="titleService">Diseño Web</h3>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
<div class="slider"></div>

@section('scripts')
<script>

</script>
@endsection

