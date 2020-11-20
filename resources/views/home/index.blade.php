@extends('layouts/_main')

@section('description')
Les damos formas a tus ideas y trabajando con herramientas con altos estándares de tecnología, llevándola a la realidad en el menor tiempo posible.
@endsection

@section('keywords')
desarrollo de software, desarrollo de app, desarrollo de apps, crear software, sitio web en wordpress, sitio web en wrod press, sitio web en laravel, desarrollo con tecnologías de alto desempeño, crear sitio ecommerce, hacer sitio ecommerce, acer sitio web, hacer sitio web, diseño de sitio web, diseño de ecommerce, desarrollo de e-commerce, hacer e-commerce, hacer un e-commerce, hacer tienda en linea, hacer una tienda en línea, hacer tienda online, disenar sitio web, desenar tienda en linea, disenar tienda en línea, paginas web,
@endsection

@section('headers')

@endsection
@section('hook-top')
    <div class="intro" style="z-index: 999999">
    <div class="intro-text">
        <h1 class="hide big">
            <span class="text" style="opacity: 0">Imaginamos</span>
        </h1>
        <h1 class="hide big">
            <span class="text" style="opacity: 0">Diseñamos</span>
        </h1>
        <h1 class="hide big">
            <span class="text" style="opacity: 0">Creamos</span>
        </h1>
    </div>
</div>
<span class="fondo01" style="background: url({{asset('/img/home/fondoBanner01.jpg')}})"></span>
@endsection

@section('content')

    <section class="sectionFullWidth flexBoxCenterCenter noTransparent dark mousePad1 banner" style="min-height: 100vh;" rel="#26303b">
        <div class="sectionBoxed contSections">
            <div class="row W100">
                <div class="column W50 elementBase1" style="">
                    <h1 class="interElement1Z1 small"><span>Transformamos</span> </h1>
                    <h1 class="interElement1Z2 small"><b>ideas</b> en </h1>
                    <h1 class="small"><span class="interElement1Z3">realidades.</span></h1>
                    <p class="interElement1Z2">Creemos en las ideas de nuestros clientes, les damos formas y trabajando con
                        herramientas con altos estándares de tecnología, las llevamos a la realidad en el menor tiempo posible.</p>
                    <a class="btnGeneral interElement1Z4 activeContactForm">Contáctanos</a>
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
                        <span class="partnerElement mousePadService01">Web - App - e-commerce</span>
                        <h1 class="titleService"><span class="mousePadService02">Desarrollo de</span><br> <span class="mousePadService03">Software</span></h1>
                        <a class="btnGeneral interElement1Z4 activeContactForm">Contáctanos</a>
                    </div>
                    <div class="contRight">
                        <div class="textBox">
                            <p>
                                Realizar el <b>más ambicioso proyecto</b> en las tecnologías de alto desempeño, es
                                realidad con nuestro equipo. Gracias a proyectos en distintos idiomas y países como
                                Estados Unidos, Nepal, Alemania, Palestina y Colombia tenemos la experiencia y el
                                conocimiento para otorgarte resultados con tecnologías de vanguardia. De esta forma,
                                garantizamos llegar a un objetivo evolutivo a precios inigualables.

                            </p>
                        </div>
                        <div class="contTextForBock">
                            <span>Javascript</span>
                            <span>PHP</span>
                            <span>.NET</span>
                            <span>LARAVEL</span>
                            <span>REACT</span>
                            <span>WordPress</span>
                            <span>Xamarin</span>
                            <span>Magento</span>
                            <span>SASS</span>
                            <span>HTML5</span>
                            <span>PrestaShop</span>
                            <span>jQuery</span>
                            <span>CSS3</span>
                            <span>C#</span>
                            <span>Woocommerce</span>
                            <span>MySQL</span>
                            <span>SQL</span>
                            <span>María DB</span>
                            <span>REACT Native</span>
                            <span>Craft CMS</span>
                            <span>swift</span>
                        </div>
                    </div>
                </div>
                <div class="column W50 item MD mousePadService">
                    <div class="contLeft">
                        <span class="partnerElement mousePadService01">Google - facebook - twitter - linkedin</span>
                        <h1 class="titleService"><span class="mousePadService02">Marketing</span><br><span class="mousePadService03">Digital</span></h1>
                        <a class="btnGeneral interElement1Z4 activeContactForm">Contáctanos</a>
                    </div>
                    <div class="contRight">
                        <div class="textBox">
                            <p>
                                El Marketing Digital es más que anuncios y redes sociales. Es enfocar todos los esfuerzos
                                en llegar al objetivo final y atraer a tus verdaderos clientes. Cuenta con nuestro equipo
                                de trabajo para llevar tu negocio al siguiente nivel, con estrategias dirigidas a las personas
                                que desean conocerte y necesitan de ti. Asegura el crecimiento de tu negocio con Marketing
                                Digital estratégico.
                            </p>
                            <h2 class="written">
                                ¡Más que la herramienta,
                                es la estrategia!
                            </h2>
                        </div>
                    </div>
                </div>
                <div class="column W50 item AW mousePadService">
                    <div class="contLeft">
                        <span class="partnerElement mousePadService01">html5 - JS - 2d - 3d - redes</span>
                        <h1 class="titleService"><span class="mousePadService02">Animación</span> <br><span class="mousePadService03">Web</span><br></h1>
                        <a class="btnGeneral interElement1Z4 activeContactForm">Contáctanos</a>
                    </div>
                    <div class="contRight">
                        <div class="textBox">
                            <p>
                                El tiempo no se detiene y el futuro es ahora. El mundo de las animaciones
                                se hace presente con aires de quedarse un buen rato, así que,

                            </p>
                            <h2 class="written">
                                ¡No te quedes atrás!
                            </h2>
                            <p>Crea interacciones de movimientos que aporten contenido y mantente en la vanguardia.</p>
                        </div>
                    </div>
                </div>
                <div class="column W50 item DG mousePadService">
                    <div class="contLeft">
                        <span class="partnerElement mousePadService01">UX - UI - Redes - WEB - Apps</span>
                        <h1 class="titleService"><span class="mousePadService02">Diseño</span> <br><span class="mousePadService03">Web</span></h1>
                        <a class="btnGeneral interElement1Z4 activeContactForm">Contáctanos</a>
                    </div>
                    <div class="contRight">
                        <div class="textBox">
                            <h2 class="written">
                                ¡La experiencia del usuario hace la diferencia!
                            </h2>
                            <p>Tus clientes buscan disfrutar de una buena experiencia al entrar y recorrer tu sitio web
                                o app. El diseño debe guiarlos hacia un objetivo y el camino debe generar emociones.
                                Nuestros diseñadores harán incrementar el valor de tu marca creando diseños impactantes
                                con sensaciones únicas.</p>
                        </div>
                    </div>
                </div>
                <div class="controllerService">
                    <div class="contSmallTitle">
                        <p><small>Otros Servicios</small></p>
                    </div>
                    <div class="item DW hoverDesign">
                        <h3 class="titleService">Desarrollo de <br>
                            Software</h3>
                    </div>
                    <div class="item MD hoverDesign">
                        <h3 class="titleService">Marketing <br>Digital</h3>
                    </div>
                    <div class="item AW hoverDesign">
                        <h3 class="titleService">Animación <br>Web</h3>
                    </div>
                    <div class="item DG hoverDesign">
                        <h3 class="titleService">Diseño <br>Web</h3>
                    </div>
                    <div class="closeService hoverDesign"><span></span></div>
                </div>
            </div>
        </div>
    </section>
    <section class="sectionFullWidth flexBoxCenterCenter noTransparent process light" rel="#f0f0f0" style="min-height: 100vh">
        <div class="row sectionBoxed W100">
            <div class="column W40" style="vertical-align: middle;">
                <h2 style="margin-bottom: 3vw; font-weight: 900;"><span style="font-size: 1em">Metodología</span><span style="font-size: 1em">ágil scrum</span></h2>
                <p>
                    Esta metodología te permite tener mayor control de tu proyecto. Con ella podrás contar con entregables parciales
                    e interactuar paso a paso con el equipo asignado a tu proyecto, garantizando que el producto final es exactamente
                    lo que esperabas y más.
                </p>
            </div>
            <div class="column W60" style="vertical-align: middle;">
                <div class="graphicMS">
                    <div class="pointOut">
                        <span class="desplegar written"><h3>Despliegue</h3></span>
                        <span class="pruebas written"><h3>Pruebas</h3></span>
                        <span class="desarollo written"><h3>Desarrollo</h3></span>
                        <span class="productivo written"><h3>Producción</h3></span>
                        <span class="evaluacion written"><h3>Evaluación</h3></span>
                        <span class="planeacion written"><h3>Planeación</h3></span>
                        <span class="diseno written"><h3>Diseño</h3></span>
                    </div>
                    <div class="contMask">
                        <img src="{{asset('img/home/iconMS-01.png')}}" alt="">
                        <img src="{{asset('img/home/iconMS-02.png')}}" alt="">
                        <img src="{{asset('img/home/iconMS-03.png')}}" alt="">
                        <img src="{{asset('img/home/iconMS-04.png')}}" alt="">
                        <img src="{{asset('img/home/iconMS-05.png')}}" alt="">
                        <img src="{{asset('img/home/iconMS-06.png')}}" alt="">
                        <img src="{{asset('img/home/iconMS-07.png')}}" alt="">
                    </div>
                    <img src="{{asset('img/home/iconMS.png')}}" alt="">
                </div>
            </div>
        </div>
    </section>
    <section class="sectionFullWidth flexBoxCenterCenter noTransparent technology light" rel="#f0f0f0" style="min-height: 100vh">
        <div class="row sectionBoxed W100">
            <div class="column W100" style="vertical-align: middle;">
                <h2 style="margin-bottom: 3vw; font-weight: 900;"><span style="font-size: 1em">Algunos</span><span style="font-size: 1em">casos de éxito</span></h2>
                <div class="contLogoClients">
                    <span class="contLineLogo">
                       <a href="https://eventosyferias.lasalle.edu.co/" target="_blank"><img src="{{asset('img/clientes/logoUniversidadaDeLasalle.png')}}" alt="Univercidad de Lasalle"></a>
                       <a href="https://www.rolostudios.com/" target="_blank"><img src="{{asset('img/clientes/logoRoloStudios.png')}}" alt="RoloStudios USA"></a>
                       <a href="https://multisprachen.com/" target="_blank"><img src="{{asset('img/clientes/logoMultiSpracheng.png')}}" alt="Multisprachen"></a>
                       <a href="https://ofertshop.co/" target="_blank"><img src="{{asset('img/clientes/logoClubOfertShop.png')}}" alt="Club OfertShop"></a>
                       <a href="https://fmhub4u.com/" target="_blank"><img src="{{asset('img/clientes/logoFMHUB4U.png')}}" alt="FMHUB4U"></a>
                       <a href="https://cooinpaz.com/" target="_blank"><img src="{{asset('img/clientes/logoCooinpaz.png')}}" alt="Cooinpaz"></a>
                       <a href="https://creartemarket.com/" target="_blank"><img src="{{asset('img/clientes/logoCrearte.png')}}" alt="Crearte Market"></a>
                       <a href="https://www.prelegalassist.com/" target="_blank"><img src="{{asset('img/clientes/logoPrelegalAssist.png')}}" alt="Univercidad de Lasalle"></a>
                       <a href="https://tienda.lasalle.edu.co/" target="_blank"><img src="{{asset('img/clientes/logoTiendaUniSalle.png')}}" alt="Tienda Unisalle"></a>
                       <a href="https://eucarboncolombia.com/" target="_blank"><img src="{{asset('img/clientes/logoEucarbon.png')}}" alt="Eucarbon colombia"></a>
                       <a href="https://inventivaaudiovisual.com/" target="_blank"><img src="{{asset('img/clientes/logoInventivaAudiovisual.png')}}" alt="Inventiva audiovisual"></a>
                       <a href="https://distrivelez.com.co/" target="_blank"><img src="{{asset('img/clientes/logoDistriVelez.png')}}" alt="DistriVelez"></a>
                       <a href="https://artegelitalia.com.co/" target="_blank"><img src="{{asset('img/clientes/logoArtegelItalia.png')}}" alt="Artegel Italia"></a>
                       <a href="https://blips.com.co/" target="_blank"><img src="{{asset('img/clientes/logoBLIPS.png')}}" alt="Blips"></a>
                       <a href="https://bellnut.com/" target="_blank"><img src="{{asset('img/clientes/logoBellNut.png')}}" alt="Blips"></a>
                    </span>
                </div>
            </div>
            <div class="column W60">

            </div>
        </div>
    </section>
@endsection
@section('hook-bottom')
    <div class="slider"></div>
@endsection


@section('scripts')
<script src="{{asset('js/views/home/home.js')}}" type="text/javascript"></script>
@endsection

