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
    <body class="body" id="body">
@endsection
@section('hook-top')
    <div class="intro">
        <div class="intro-text">
            <h1 class="hide big">
                <span class="text" style="opacity: 0">Nuestro</span>
            </h1>
            <h1 class="hide big">
                <span class="text" style="opacity: 0">Portafolio</span>
            </h1>
            <h1 class="hide big">
                <span class="text" style="opacity: 0">Digital</span>
            </h1>
        </div>
    </div>
@endsection

@section('content')

    <section class="sectionFullWidth flexBoxCenterCenter noTransparent dark mousePad1 banner portfolio" style="min-height: 100vh; height: auto" rel="#26303b">
        <span class="bodyBackground01" style="background: url({{asset('/img/home/fondoBanner01.jpg')}});position: fixed"></span>
        <div class="sectionBoxed contSections">
            <div class="row W100" style="padding: 10vh 0; align-items: flex-start;">
                <div class="column W35 elementBase1" style="position: sticky; top: 20vh;">
                    <h1 class="interElement1Z2 small"><span>Portafolio </span></h1>
                    <h1 class="small"><span class="interElement1Z3"><b>Digital</b></span></h1>
                    <br>
                    <p class="interElement1Z2">
                        A lo largo del tiempo hemos realizado <b style="font-weight: 600;">diferentes desarrollos</b> en distintos sectores, modelos
                        de negocios y países. En este espacio te mostramos los más recientes proyectos hasta la fecha, date
                        un paseo por este portafolio y empecemos tu proyecto.
                    </p>

                </div>
                <div class="column W65 contCartWork outside_10_right" style="overflow: hidden; margin-bottom: -10vh; margin-top: -10vh;">
                    <div class="columnLeft">
                        <div class="item decoy noMobile" style="background: #0399db; opacity: .6;"></div>
                        <div class="item">
                            <div class="backgroundItem">
                                <span class="colorBar"><span style="background: #0399db;"></span></span>
                                <picture>
                                    <source srcset="{{asset('/img/portfolio/cover/coverWork-001.png')}}" media="(min-width: 600px)">
                                    <img src="{{asset('/img/portfolio/cover/coverWork-001.png')}}" alt="">
                                </picture>
                            </div>
                            <div class="contenBox">
                                <h3 class="title">
                                    <span class="subTitle">Software + Ambiente 3D</span>
                                    Soporte <br>
                                    Proyecto-E
                                </h3>
                                <p class="text">
                                    Desarrollo en Laravel con ambiente 3D interactivo. Sitio administrativo de contenido
                                    y mesa de ayuda.
                                </p>
                                <div class="contBtn">
                                    <a href="https://soporteproyectoe.lasalle.edu.co/" target="_blank" class="btnGeneral">Visitar Sitio</a>
                                </div>
                            </div>
                        </div>
                        <div class="item">
                            <div class="backgroundItem">
                                <span class="colorBar"><span style="background: #00cd1c;"></span></span>
                                <picture>
                                    <source srcset="{{asset('/img/portfolio/cover/coverWork-003.png')}}" media="(min-width: 600px)">
                                    <img src="{{asset('/img/portfolio/cover/coverWork-003.png')}}" alt="">
                                </picture>
                            </div>
                            <div class="contenBox">
                                <h3 class="title">
                                    <span class="subTitle">Software + Apps</span>
                                    My Route <br>
                                    Tracking
                                </h3>
                                <p class="text">
                                    Desarrollo en React y React Native para un panel administrativo y dos aplicaciones
                                    móviles para el control de la logística de envíos.
                                </p>
                                <div class="contBtn">
                                    <p><small>
                                            Este sitio es privado <a class="activeContactForm link">Solicitar demostración</a>
                                        </small>
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="item">
                            <div class="backgroundItem">
                                <span class="colorBar"><span style="background: #ff7700;"></span></span>
                                <picture>
                                    <source srcset="{{asset('/img/portfolio/cover/coverWork-005.png')}}" media="(min-width: 600px)">
                                    <img src="{{asset('/img/portfolio/cover/coverWork-005.png')}}" alt="">
                                </picture>
                            </div>
                            <div class="contenBox">
                                <h3 class="title">
                                    <span class="subTitle">Software e-Commerce</span>
                                    Club <br>
                                    OfertSHOP
                                </h3>
                                <p class="text">
                                    Un sistema de 5 desarrollos en paralelo construidos en .net, contando con 2 e-Commerce
                                    y 3 sitios web alimentados por 1 administrativo.
                                </p>
                                <div class="contBtn">
                                    <a href="https://dev.protegetusderechos.com/" target="_blank" class="btnGeneral">Visitar Sitio</a>
                                </div>
                            </div>
                        </div>
                        <div class="item">
                            <div class="backgroundItem">
                                <span class="colorBar"><span style="background: #009cdc;"></span></span>
                                <picture>
                                    <source srcset="{{asset('/img/portfolio/cover/coverWork-007.png')}}" media="(min-width: 600px)">
                                    <img src="{{asset('/img/portfolio/cover/coverWork-007.png')}}" alt="">
                                </picture>
                            </div>
                            <div class="contenBox">
                                <h3 class="title">
                                    <span class="subTitle">Software + Website</span>
                                    Protege <br>
                                    Tus Derechos
                                </h3>
                                <p class="text">
                                    Sistema de construcción de documentos legales, creado en Laravel. Cuenta con 2 desarrollos
                                    en paralelo.
                                </p>
                                <div class="contBtn">
                                    <a href="https://dev.protegetusderechos.com/" target="_blank" class="btnGeneral">Visitar Sitio</a>
                                </div>
                            </div>
                        </div>
                        <div class="item">
                            <div class="backgroundItem">
                                <span class="colorBar"><span style="background: #f0f1f2;"></span></span>
                                <picture>
                                    <source srcset="{{asset('/img/portfolio/cover/coverWork-009.png')}}" media="(min-width: 600px)">
                                    <img src="{{asset('/img/portfolio/cover/coverWork-009.png')}}" alt="">
                                </picture>
                            </div>
                            <div class="contenBox">
                                <h3 class="title">
                                    <span class="subTitle">Website</span>
                                    Distribuidora <br>
                                    Velez
                                </h3>
                                <p class="text">
                                    Sitio web de experiencia, creado en Wordpress con modificaciones al tema de origen
                                    para mejorar la experiencia del usuario.
                                </p>
                                <div class="contBtn">
                                    <a href="https://distrivelez.com.co/" target="_blank" class="btnGeneral">Visitar Sitio</a>
                                </div>
                            </div>
                        </div>
                        <div class="item">
                            <div class="backgroundItem">
                                <span class="colorBar"><span style="background: #00f3fe;"></span></span>
                                <picture>
                                    <source srcset="{{asset('/img/portfolio/cover/coverWork-019.png')}}" media="(min-width: 600px)">
                                    <img src="{{asset('/img/portfolio/cover/coverWork-019.png')}}" alt="">
                                </picture>
                            </div>
                            <div class="contenBox">
                                <h3 class="title">
                                    <span class="subTitle">Website</span>
                                    FIATECH <br>
                                </h3>
                                <p class="text">
                                    Sitio web creado en Wordpress con <b>tema 100% custom</b>, con integraciones adicionales para
                                    mejorar la experiencia del usuario.
                                </p>
                                <div class="contBtn">
                                    <a href="https://fia-tech.com/" target="_blank" class="btnGeneral">Visitar Sitio</a>
                                </div>
                            </div>
                        </div>
                        <div class="item">
                            <div class="backgroundItem">
                                <span class="colorBar"><span style="background: #f1a800;"></span></span>
                                <picture>
                                    <source srcset="{{asset('/img/portfolio/cover/coverWork-011.png')}}" media="(min-width: 600px)">
                                    <img src="{{asset('/img/portfolio/cover/coverWork-011.png')}}" alt="">
                                </picture>
                            </div>
                            <div class="contenBox">
                                <h3 class="title">
                                    <span class="subTitle">Software + Website</span>
                                    Eventos y ferias <br>
                                    U. Lasalle
                                </h3>
                                <p class="text">
                                    Este sitio cuenta con un administrativo de eventos, está creado en Laravel y cuenta
                                    con un módulo para ver la distribución de tráfico.
                                </p>
                                <div class="contBtn">
                                    <a href="https://eventosyferias.lasalle.edu.co/" target="_blank" class="btnGeneral">Visitar Sitio</a>
                                </div>
                            </div>
                        </div>
                        <div class="item">
                            <div class="backgroundItem">
                                <span class="colorBar"><span style="background: #c8ff6b;"></span></span>
                                <picture>
                                    <source srcset="{{asset('/img/portfolio/cover/coverWork-013.png')}}" media="(min-width: 600px)">
                                    <img src="{{asset('/img/portfolio/cover/coverWork-013.png')}}" alt="">
                                </picture>
                            </div>
                            <div class="contenBox">
                                <h3 class="title">
                                    <span class="subTitle">e-Commerce</span>
                                    Nunet <br>
                                    Makeup
                                </h3>
                                <p class="text">
                                    Un sitio web con catálogo digital y pagos en línea, creado en Wordpress. Se manipuló
                                    el tema para mejorar la experiencia del usuario.
                                </p>
                                <div class="contBtn">
                                    <a href="https://nunetmakeup.com/" target="_blank" class="btnGeneral">Visitar Sitio</a>
                                </div>
                            </div>
                        </div>
                        <div class="item">
                            <div class="backgroundItem">
                                <span class="colorBar"><span style="background: #b4000a;"></span></span>
                                <picture>
                                    <source srcset="{{asset('/img/portfolio/cover/coverWork-017.png')}}" media="(min-width: 600px)">
                                    <img src="{{asset('/img/portfolio/cover/coverWork-017.png')}}" alt="">
                                </picture>
                            </div>
                            <div class="contenBox">
                                <h3 class="title">
                                    <span class="subTitle">e-Commerce</span>
                                    Plaza <br>
                                    Principal
                                </h3>
                                <p class="text">
                                    Sitio web creado en Wordpress y Woocommerce, con integraciones adicionales para
                                    mejorar la experiencia del usuario y el control del inventario.
                                </p>
                                <div class="contBtn">
                                    <a href="https://plazaprincipal.com.co/" target="_blank" class="btnGeneral">Visitar Sitio</a>
                                </div>
                            </div>
                        </div>
                        <div class="item">
                            <div class="backgroundItem">
                                <span class="colorBar"><span style="background: #f5ce3e;"></span></span>
                                <picture>
                                    <source srcset="{{asset('/img/portfolio/cover/coverWork-015.png')}}" media="(min-width: 600px)">
                                    <img src="{{asset('/img/portfolio/cover/coverWork-015.png')}}" alt="">
                                </picture>
                            </div>
                            <div class="contenBox">
                                <h3 class="title">
                                    <span class="subTitle">Website</span>
                                    Colegio <br>
                                    Calasanz
                                </h3>
                                <p class="text">
                                    Sitio web creado en Wordpress, con integraciones adicionales para
                                    mejorar la experiencia del usuario.
                                </p>
                                <div class="contBtn">
                                    <a href="https://ccb.edu.co" target="_blank" class="btnGeneral">Visitar Sitio</a>
                                </div>
                            </div>
                        </div>
                        <div class="item" style="background: #f1f2f3; opacity: 1;">
                            <div class="contenBox">
                                <h3 class="title" style="color: #212529;text-shadow: 0 0 2px rgba(0,0,0,.1)">
                                    <span class="subTitle" style="color: #515559;text-shadow: 0 0 2px rgba(0,0,0,.1)">¿Quieres empezar tu proyecto?</span>
                                    Este es el momento<br>
                                    perfecto
                                </h3>
                                <a class="btnGeneral interElement1Z4 activeContactForm">Contácanos</a>
                            </div>
                        </div>
                        <div class="item decoy" style="background: #0399db; opacity: .6;"></div>
                    </div>
                    <div class="columnRight">
                        <div class="item decoy noMobile" style="background: #4d00b1; opacity: .6;"></div>
                        <div class="item">
                            <div class="backgroundItem">
                                <span class="colorBar"><span style="background: #8cb51a;"></span></span>
                                <picture>
                                    <source srcset="{{asset('/img/portfolio/cover/coverWork-002.png')}}" media="(min-width: 600px)">
                                    <img src="{{asset('/img/portfolio/cover/coverWork-002.png')}}" alt="">
                                </picture>
                            </div>
                            <div class="contenBox">
                                <h3 class="title">
                                    <span class="subTitle">e-Commerce</span>
                                    Tienda <br>
                                    Unisalle
                                </h3>
                                <p class="text">
                                    Sitio web creado en Wordpress y Woocommerce, con integraciones adicionales para
                                    mejorar la experiencia del usuario y el control del inventario.
                                </p>
                                <div class="contBtn">
                                    <a href="https://tienda.lasalle.edu.co/" target="_blank" class="btnGeneral">Visitar Sitio</a>
                                </div>
                            </div>
                        </div>
                        <div class="item">
                            <div class="backgroundItem">
                                <span class="colorBar"><span style="background: #ff493e;"></span></span>
                                <picture>
                                    <source srcset="{{asset('/img/portfolio/cover/coverWork-004.png')}}" media="(min-width: 600px)">
                                    <img src="{{asset('/img/portfolio/cover/coverWork-004.png')}}" alt="">
                                </picture>
                            </div>
                            <div class="contenBox">
                                <h3 class="title">
                                    <span class="subTitle">Website</span>
                                    Rolostudios
                                </h3>
                                <p class="text">
                                    Sitio web de experiencia en Craft CMS, con integraciones adicionales para
                                    mejorar la experiencia del usuario.
                                </p>
                                <div class="contBtn">
                                    <a href="https://www.rolostudios.com/" target="_blank" class="btnGeneral">Visitar Sitio</a>
                                </div>
                            </div>
                        </div>
                        <div class="item">
                            <div class="backgroundItem">
                                <span class="colorBar"><span style="background: #008039;"></span></span>
                                <picture>
                                    <source srcset="{{asset('/img/portfolio/cover/coverWork-006.png')}}" media="(min-width: 600px)">
                                    <img src="{{asset('/img/portfolio/cover/coverWork-006.png')}}" alt="">
                                </picture>
                            </div>
                            <div class="contenBox">
                                <h3 class="title">
                                    <span class="subTitle">Software</span>
                                    Inversiones<br>
                                    y planes de la paz
                                </h3>
                                <p class="text">
                                    Este desarrollo creado en .net se conecta directamente con otros desarrollos de la
                                    marca, dentro de los cuales se encuentran 2 e-Commerce.
                                </p>
                                <div class="contBtn">
                                    <a href="https://cooinpaz.com/" target="_blank" class="btnGeneral">Visitar Sitio</a>
                                </div>
                            </div>
                        </div>
                        <div class="item">
                            <div class="backgroundItem">
                                <span class="colorBar"><span style="background: #f26e24;"></span></span>
                                <picture>
                                    <source srcset="{{asset('/img/portfolio/cover/coverWork-008.png')}}" media="(min-width: 600px)">
                                    <img src="{{asset('/img/portfolio/cover/coverWork-008.png')}}" alt="">
                                </picture>
                            </div>
                            <div class="contenBox">
                                <h3 class="title">
                                    <span class="subTitle">Website + Software</span>
                                    FMHUB4U
                                </h3>
                                <p class="text">
                                    Desarrollo de manejo de solicitudes especializado en el área del facility management,
                                    cuenta con 2 desarrollos y un sitio en línea.
                                </p>
                                <div class="contBtn">
                                    <a href="https://fmhub4u.com/" target="_blank" class="btnGeneral">Visitar Sitio</a>
                                </div>
                            </div>
                        </div>
                        <div class="item" style="background: #f1f2f3; opacity: 1;">
                            <div class="contenBox">
                                <h3 class="title" style="color: #212529;text-shadow: 0 0 2px rgba(0,0,0,.1)">
                                    Aliados
                                </h3>
                                <p class="contImg">
                                    <span style="color: #313539; line-height: 1.4">Muchos de estos proyectos cuentan con
                                        el apoyo de nuestros aliados estratégicos en temas de marketing, diseño y producción
                                        audiovisual.</span>
                                    <img src="{{asset('img/clientes/logoCrearte.png')}}" alt="Crearte Market" width="220" height="220">
                                    <img src="{{asset('img/clientes/logoRoloStudios.png')}}" alt="RoloStudios USA" width="220" height="220">
                                    <img src="{{asset('img/clientes/logoInventivaAudiovisual.png')}}" alt="Inventiva audiovisual" width="220" height="220">
                                </p>
                            </div>
                        </div>
                        <div class="item">
                            <div class="backgroundItem">
                                <span class="colorBar"><span style="background: #212529;"></span></span>
                                <picture>
                                    <source srcset="{{asset('/img/portfolio/cover/coverWork-018.png')}}" media="(min-width: 600px)">
                                    <img src="{{asset('/img/portfolio/cover/coverWork-018.png')}}" alt="">
                                </picture>
                            </div>
                            <div class="contenBox">
                                <h3 class="title">
                                    <span class="subTitle">Website</span>
                                    Fueled <br>
                                    By Culture
                                </h3>
                                <p class="text">
                                    Sitio web creado en Wordpress con <b>tema 100% custom</b>, con integraciones adicionales para
                                    mejorar la experiencia del usuario.
                                </p>
                                <div class="contBtn">
                                    <a href="https://www.fueledbyculture.com/" target="_blank" class="btnGeneral">Visitar Sitio</a>
                                </div>
                            </div>
                        </div>
                        <div class="item">
                            <div class="backgroundItem">
                                <span class="colorBar"><span style="background: #4f194f;"></span></span>
                                <picture>
                                    <source srcset="{{asset('/img/portfolio/cover/coverWork-012.png')}}" media="(min-width: 600px)">
                                    <img src="{{asset('/img/portfolio/cover/coverWork-012.png')}}" alt="">
                                </picture>
                            </div>
                            <div class="contenBox">
                                <h3 class="title">
                                    <span class="subTitle">Website</span>
                                    Prelegal <br>
                                    Assist
                                </h3>
                                <p class="text">
                                    Sitio web de experiencia conectado a un centro de soporte interno y un blog administrativo.
                                    Desarrollado en Laravel.
                                </p>
                                <div class="contBtn">
                                    <a href="https://www.prelegalassist.com/" target="_blank" class="btnGeneral">Visitar Sitio</a>
                                </div>
                            </div>
                        </div>
                        <div class="item">
                            <div class="backgroundItem">
                                <span class="colorBar"><span style="background: #fabb00;"></span></span>
                                <picture>
                                    <source srcset="{{asset('/img/portfolio/cover/coverWork-014.png')}}" media="(min-width: 600px)">
                                    <img src="{{asset('/img/portfolio/cover/coverWork-014.png')}}" alt="">
                                </picture>
                            </div>
                            <div class="contenBox">
                                <h3 class="title">
                                    <span class="subTitle">Website</span>
                                    CMA <br>
                                    Acabados y <br>
                                    Construcciones
                                </h3>
                                <p class="text">
                                    Sitio web creado en Wordpress, con integraciones adicionales para
                                    mejorar la experiencia del usuario.
                                </p>
                                <div class="contBtn">
                                    <a href="http://cmaconstruccion.com/" target="_blank" class="btnGeneral">Visitar Sitio</a>
                                </div>
                            </div>
                        </div>
                        <div class="item">
                            <div class="backgroundItem">
                                <span class="colorBar"><span style="background: #0097a7;"></span></span>
                                <picture>
                                    <source srcset="{{asset('/img/portfolio/cover/coverWork-016.png')}}" media="(min-width: 600px)">
                                    <img src="{{asset('/img/portfolio/cover/coverWork-016.png')}}" alt="">
                                </picture>
                            </div>
                            <div class="contenBox">
                                <h3 class="title">
                                    <span class="subTitle">Website</span>
                                    Multi <br>
                                    Sprachen
                                </h3>
                                <p class="text">
                                    Sitio web creado en Wordpress, con integraciones adicionales para
                                    mejorar la experiencia del usuario.
                                </p>
                                <div class="contBtn">
                                    <a href="https://multisprachen.com/" target="_blank" class="btnGeneral">Visitar Sitio</a>
                                </div>
                            </div>
                        </div>
                        <div class="item">
                            <div class="backgroundItem">
                                <span class="colorBar"><span style="background: #f34336;"></span></span>
                                <picture>
                                    <source srcset="{{asset('/img/portfolio/cover/coverWork-010.png')}}" media="(min-width: 600px)">
                                    <img src="{{asset('/img/portfolio/cover/coverWork-010.png')}}" alt="">
                                </picture>
                            </div>
                            <div class="contenBox">
                                <h3 class="title">
                                    <span class="subTitle">Website</span>
                                    Inventiva <br>
                                    Audiovisual
                                </h3>
                                <p class="text">
                                    Sitio web creado en Wordpress, con integraciones adicionales para
                                    mejorar la experiencia del usuario.
                                </p>
                                <div class="contBtn">
                                    <a href="https://inventivaaudiovisual.com/" target="_blank" class="btnGeneral">Visitar Sitio</a>
                                </div>
                            </div>
                        </div>
                        <div class="item">
                            <div class="backgroundItem">
                                <span class="colorBar"><span style="background: #dce3c2;"></span></span>
                                <picture>
                                    <source srcset="{{asset('/img/portfolio/cover/coverWork-020.png')}}" media="(min-width: 600px)">
                                    <img src="{{asset('/img/portfolio/cover/coverWork-001.png')}}" alt="">
                                </picture>
                            </div>
                            <div class="contenBox">
                                <h3 class="title">
                                    <span class="subTitle">e-Commerce</span>
                                    Canaan farms <br>
                                    Palestine
                                </h3>
                                <p class="text">
                                    Sitio web creado en Wordpress y Woocommerce, con integraciones adicionales para
                                    mejorar la experiencia del usuario y el control del inventario.
                                </p>
                                <div class="contBtn">
                                    <a href="https://dev-canaan-farms.pantheonsite.io/" target="_blank" class="btnGeneral">Visitar Sitio</a>
                                </div>
                            </div>
                        </div>
                        <div class="item decoy" style="background: #ff391b; opacity: .6;">

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
@section('hook-bottom')
    <div class="slider"></div>
@endsection


@section('scripts')

@endsection

