@extends('layouts/_main')

@section('description')
Les damos formas a tus ideas y trabajando con herramientas con altos estándares de tecnología, llevándola a la realidad en el menor tiempo posible.
@endsection

@section('keywords')
desarrollo de software, desarrollo de app, desarrollo de apps, crear software, sitio web en wordpress, sitio web en wrod press, sitio web en laravel, desarrollo con tecnologías de alto desempeño, crear sitio ecommerce, hacer sitio ecommerce, acer sitio web, hacer sitio web, diseño de sitio web, diseño de ecommerce, desarrollo de e-commerce, hacer e-commerce, hacer un e-commerce, hacer tienda en linea, hacer una tienda en línea, hacer tienda online, disenar sitio web, desenar tienda en linea, disenar tienda en línea, paginas web,
@endsection

@section('headers')

@endsection
@section('body_tag')
    <body class="body" id="body" onload="init();">
@endsection
@section('hook-top')
    <div class="intro">
        <div class="intro-text">
            <h1 class="hide big">
                <span class="text" style="opacity: 0">{{__("main.loader.p1")}}</span>
            </h1>
            <h1 class="hide big">
                <span class="text" style="opacity: 0">{{__("main.loader.p2")}}</span>
            </h1>
            <h1 class="hide big">
                <span class="text" style="opacity: 0">{{__("main.loader.p3")}}</span>
            </h1>
        </div>
    </div>
@endsection

@section('content')

    <section class="sectionFullWidth flexBoxCenterCenter noTransparent dark mousePad1 banner" style="min-height: 100vh; height: auto" rel="#26303b">
        <span class="bodyBackground01" style="background: url({{asset('/img/home/fondoBanner01.jpg')}})"></span>
        <div class="sectionBoxed contSections">
            <div class="row W100" style="padding: 10vh 0;">
                <div class="column W50 elementBase1" style="">
                    <h1 class="interElement1Z1 small"><span>{{__("main.heading.p1")}}</span> </h1>
                    <h1 class="interElement1Z2 small"><b>{{__("main.heading.p2")}}</b> {{__("main.heading.p3")}} </h1>
                    <h1 class="small"><span class="interElement1Z3">{{__("main.heading.p4")}}</span></h1>
                    <p class="interElement1Z2">{{__("main.subheading")}}</p>
                    <a class="btnGeneral interElement1Z4 activeContactForm" style="margin-right: 20px; margin-bottom: 20px;">{{__("common.contactUs")}}</a>
                    <a href="/Portafolio" class="btnGeneral dos interElement1Z4">{{__("common.goPortfolio")}}</a>
                </div>
                <div class="column W50">
                    <div class="contBanner" id="animateExampleDos">
                        <img class="itemBanner" id="banner1capa1" src="{{asset(url('img/banner1/capa1.png'))}}" style="transform: translate(-100vw, 0vh);">
                        <img class="itemBanner" id="banner1capa2" src="{{asset(url('img/banner1/capa2.png'))}}" style="transform: translate(-100vw, 0vh);">
                        <img class="itemBanner" id="banner1capa3" src="{{asset(url('img/banner1/capa3.png'))}}" style="transform: translate(-100vw, 0vh);">
                        <img class="itemBanner" id="banner1capa4" src="{{asset(url('img/banner1/capa4.png'))}}" style="transform: translate(-100vw, 0vh);">
                        <img class="itemBanner" id="banner1capa5" src="{{asset(url('img/banner1/capa5.png'))}}" style="transform: translate(-100vw, 0vh);">
                        <img class="itemBanner" id="banner1capa6" src="{{asset(url('img/banner1/capa6.png'))}}" style="transform: translate(0px, -100vh);">
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="sectionFullWidth flexBoxCenterCenter noTransparent light services" rel="#f0f0f0">
        <div class="contSections W100">
            <div class="row W100 contServices">
                <div class="column W50 item DW mousePadService">
                    <div class="contLeft">
                        <span class="partnerElement mousePadService01">Web - App - e-Commerce</span>
                        <h1 class="titleService"><span class="mousePadService02">Desarrollo de</span><br> <span class="mousePadService03">Software</span></h1>
                        <a class="btnGeneral interElement1Z4 activeContactForm">{{__("common.contactUs")}}</a>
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
                        <a class="btnGeneral interElement1Z4 activeContactForm">{{__("common.contactUs")}}</a>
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
                        <span class="partnerElement mousePadService01">html5 - JS - 2d - 3d - Juegos</span>
                        <h1 class="titleService"><span class="mousePadService02">Animación</span> <br><span class="mousePadService03">Web</span><br></h1>
                        <a class="btnGeneral interElement1Z4 activeContactForm">{{__("common.contactUs")}}</a>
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
                        <a class="btnGeneral interElement1Z4 activeContactForm">{{__("common.contactUs")}}</a>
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
    <section class="sectionFullWidth noTransparent process light" rel="#f0f0f0" style="min-height: 400vh; position: relative;">
        <div id="trigger" style="position: absolute; text-align: center; left: 35px; top: 0; width: 5px; height: 280vh;"></div>

        <div id="triggerTxt1" style="position: absolute; text-align: center; left: 32px; top: 0; width: 2px; height: 10vh;"></div>
        <div id="triggerTxt2" style="position: absolute; text-align: center; left: 34px; top: 20vh; width: 2px; height: 20vh;"></div>
        <div id="triggerTxt3" style="position: absolute; text-align: center; left: 36px; top: 50vh; width: 2px; height: 20vh;"></div>
        <div id="triggerTxt4" style="position: absolute; text-align: center; left: 38px; top: 80vh; width: 2px; height: 20vh;"></div>
        <div id="triggerTxt5" style="position: absolute; text-align: center; left: 40px; top: 110vh; width: 2px; height: 20vh;"></div>
        <div id="triggerTxt6" style="position: absolute; text-align: center; left: 42px; top: 140vh; width: 2px; height: 20vh;"></div>
        <div id="triggerTxt7" style="position: absolute; text-align: center; left: 44px; top: 170vh; width: 2px; height: 20vh;"></div>
        <div id="triggerTxt8" style="position: absolute; text-align: center; left: 46px; top: 200vh; width: 2px; height: 20vh;"></div>
        <div id="triggerTxt9" style="position: absolute; text-align: center; left: 48px; top: 230vh; width: 2px; height: 20vh;"></div>

        <div class="row sectionBoxed W100"  id="robotLottie">
            <div class="column W40" style="vertical-align: middle; display: inline-flex;justify-content: center;align-items: center;">
                <duv class="item">
                    <div class="overlay"></div>
                    <h2 style="margin-bottom: 3vw; font-weight: 900;"><span style="font-size: 1em">Metodología</span><span style="font-size: 1em">ágil scrum</span></h2>
                    <p>
                        Esta metodología te permite tener mayor control de tu proyecto. Con ella podrás contar con entregables parciales
                        e interactuar paso a paso con el equipo asignado a tu proyecto, garantizando que el producto final es exactamente
                        lo que esperabas y más.
                    </p>
                </duv>
                <duv class="item" id=""  style="text-align: right; display: none">
                    <h4><span style="font-size: 1em">{{__("common.scrumSteps.p1")}}</span></h4>
                    <p>
                        Escuchamos el requerimiento, Analizamos y te guiamos en los mejor camino presentado varias alternativas.
                    </p>
                </duv>

                <duv class="item " style="display: none">
                    <h4><span style="font-size: 1em">{{__("common.scrumSteps.p2")}}</span></h4>
                    <p>
                        Un diseño UX objetivo, bien estructurado y sercano a tu modelo de negocio.
                    </p>
                </duv>
                <duv class="item " style="text-align: right; display: none">
                    <h4><span style="font-size: 1em">{{__("common.scrumSteps.p3")}}</span></h4>
                    <p>
                        Ponemos tu desarrollo en manos de expertos.
                    </p>
                </duv>
                <duv class="item " style="display: none">
                    <h4><span style="font-size: 1em">{{__("common.scrumSteps.p4")}}</span></h4>
                    <p>
                        El proceso de QA es lo más importante del proceso, en este momento, nuestro
                        equipo valida que todo funcione a la perfección
                    </p>
                </duv>
                <duv class="item " style="text-align: right; display: none">
                    <h4><span style="font-size: 1em">{{__("common.scrumSteps.p5")}}</span></h4>
                    <p>
                        Una vez terminado el proceso de pruebas, desplegamos el desarrollo en un habiente de pruebas,
                        esto ayuda a que el usuario final, hasta que estás listo.
                    </p>
                </duv>
                <duv class="item " style="display: none">
                    <h4><span style="font-size: 1em">{{__("common.scrumSteps.p6")}}</span></h4>
                    <p>
                        En este proceso evaluamos las funciones basados en el modelo de negocio.
                    </p>
                </duv>
                <duv class="item "style="text-align: right; display: none">
                    <h4><span style="font-size: 1em">{{__("common.scrumSteps.p7")}}</span></h4>
                    <p>
                        Es hora de pasar a productivo en con este paso, ya estamos listos para el el cliente pueda
                        disfrutar de un producto único y 100% diseñado para mostrar las bondades de tu modelo de negocio.
                    </p>
                </duv>
                <duv class="item textBoxAnimate09" style="text-align: left">
                    <h3><span style="font-size: 1em">Estamos listos para empezar!!!</span></h3>
                    <p>
                        <a class="btnGeneral interElement1Z4 activeContactForm" style="color: #ffffff">{{__("common.contactUs")}}</a>
                    </p>
                </duv>

            </div>
            <div class="column W60" style="vertical-align: middle;">
                <div class="graphicMS">
                    <div class="pointOut">
                        <span class="desplegar written textBoxAnimate06"><h3>{{__("common.scrumSteps.p5")}}</h3></span>
                        <span class="pruebas written textBoxAnimate05"><h3>{{__("common.scrumSteps.p4")}}</h3></span>
                        <span class="desarollo written textBoxAnimate04"><h3>{{__("common.scrumSteps.p3")}}</h3></span>
                        <span class="productivo written textBoxAnimate08"><h3>{{__("common.scrumSteps.p7")}}</h3></span>
                        <span class="evaluacion written textBoxAnimate07"><h3>{{__("common.scrumSteps.p6")}}</h3></span>
                        <span class="planeacion written textBoxAnimate02"><h3>{{__("common.scrumSteps.p1")}}</h3></span>
                        <span class="diseno written textBoxAnimate03"><h3>{{__("common.scrumSteps.p2")}}</h3></span>
                    </div>
                    <div class="contMask">
                        <div id="animation_container" style=" width:960px; height:960px">
                            <canvas id="canvas" width="960" height="960" style="position: absolute; display: block; background-color:rgba(37, 37, 38, 0.00);"></canvas>
                            <div id="dom_overlay_container" style="pointer-events:none; overflow:hidden; width:0; height:0; position: absolute; left: 0px; top: 0px; display: block;">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="sectionFullWidth flexBoxCenterCenter noTransparent technology light" rel="#f0f0f0" style="min-height: 100vh">
        <div class="row sectionBoxed W100">
            <div class="column W100" style="vertical-align: middle;">
                <h2 style="margin-bottom: 3vw; font-weight: 900;"><span style="font-size: 1em">¡Ellos nos</span><span style="font-size: 1em">recomiendan!</span></h2>
                <div class="contLogoClients">
                    <span class="contLineLogo">
                       <a href="https://eventosyferias.lasalle.edu.co/" target="_blank">
                           <img src="{{asset('img/clientes/logoDataqg.webp')}}" alt="Logo DataQG" width="220" height="220"></a>
                       <a href="https://eventosyferias.lasalle.edu.co/" target="_blank">
                           <img src="{{asset('img/clientes/logoOrbita.png')}}" alt="Logo Órbita" width="220" height="220"></a>
                       <a href="https://eventosyferias.lasalle.edu.co/" target="_blank">
                           <img src="{{asset('img/clientes/logoUniversidadaDeLasalle.png')}}" alt="Logo Univercidad de Lasalle" width="220" height="220"></a>
                       <a href="https://www.rolostudios.com/" target="_blank">
                           <img src="{{asset('img/clientes/logoRoloStudios.png')}}" alt="Logo RoloStudios USA" width="220" height="220"></a>
                       <a href="https://multisprachen.com/" target="_blank">
                           <img src="{{asset('img/clientes/logoMultiSpracheng.png')}}" alt="Logo Multisprachen" width="220" height="220"></a>
                       <a href="https://ofertshop.co/" target="_blank">
                           <img src="{{asset('img/clientes/logoClubOfertShop.png')}}" alt="Logo Club OfertShop" width="220" height="220"></a>
                       <a href="https://fmhub4u.com/" target="_blank">
                           <img src="{{asset('img/clientes/logoFMHUB4U.png')}}" alt="Logo FMHUB4U" width="220" height="220"></a>
                       <a href="https://cooinpaz.com/" target="_blank">
                           <img src="{{asset('img/clientes/logoCooinpaz.png')}}" alt="Logo Cooinpaz" width="220" height="220"></a>
                       <a href="https://creartemarket.com/" target="_blank">
                           <img src="{{asset('img/clientes/logoCrearte.png')}}" alt="Logo Crearte Market" width="220" height="220"></a>
                       <a href="https://www.prelegalassist.com/" target="_blank">
                           <img src="{{asset('img/clientes/logoPrelegalAssist.png')}}" alt="Logo Univercidad de Lasalle" width="220" height="220"></a>
                       <a href="https://tienda.lasalle.edu.co/" target="_blank">
                           <img src="{{asset('img/clientes/logoTiendaUniSalle.png')}}" alt="Logo Tienda Unisalle" width="220" height="220"></a>
                       <a href="https://eucarboncolombia.com/" target="_blank">
                           <img src="{{asset('img/clientes/logoEucarbon.png')}}" alt="Logo Eucarbon colombia" width="220" height="220"></a>
                       <a href="https://inventivaaudiovisual.com/" target="_blank">
                           <img src="{{asset('img/clientes/logoInventivaAudiovisual.png')}}" alt="Logo Inventiva audiovisual" width="220" height="220"></a>
                       <a href="https://distrivelez.com.co/" target="_blank">
                           <img src="{{asset('img/clientes/logoDistriVelez.png')}}" alt="Logo DistriVelez" width="220" height="220"></a>
                       <a href="https://artegelitalia.com.co/" target="_blank">
                           <img src="{{asset('img/clientes/logoArtegelItalia.png')}}" alt="Logo Artegel Italia" width="220" height="220"></a>
                       <a href="https://blips.com.co/" target="_blank">
                           <img src="{{asset('img/clientes/logoBLIPS.png')}}" alt="Logo Blips" width="220" height="220"></a>
                       <a href="https://bellnut.com/" target="_blank">
                           <img src="{{asset('img/clientes/logoBellNut.png')}}" alt="Logo BellNut" width="220" height="220"></a>
                       <a href="https://bellnut.com/" target="_blank">
                           <img src="{{asset('img/clientes/logoMRT.png')}}" alt="Logo MRT" width="220" height="220"></a>
                       <a href="https://bellnut.com/" target="_blank">
                           <img src="{{asset('img/clientes/logoZeroC.png')}}" alt="Logo Zero Contadores" width="220" height="220"></a>
                       <a href="https://bellnut.com/" target="_blank">
                           <img src="{{asset('img/clientes/logoBVP.png')}}" alt="Logo BVP" width="220" height="220"></a>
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
<script src="{{asset('js/animate/createjs.min.js')}}" type="text/javascript"></script>
<script async src="{{asset('js/animate/scrum/scrum.js')}}" type="text/javascript"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.5.0/ScrollTrigger.min.js"></script>
@endsection

