<!DOCTYPE html>
<html lang="es-es" class="html">
<head>
    <title>{!! $title !!} | Grupo Arcia</title>
    <meta charset="utf-8">
    <link rel="icon" href="" type="image/jpeg"/>
    <meta http-equiv=”Content-Type” content=”text/html; charset=ISO-8859-1″/>
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover">
    <meta name="og:title" property="og:title" content="">
    <meta name="og:image" property="og:image" content=""/>
    <link href="" rel="canonical">
    <meta name="referrer" content="origin-when-cross-origin"/>
    <meta name="description" content="@yield('description')">
    <meta name="keywords" content="@yield('keywords')">Es
    <base href="{!! URL::to('/').'/' !!}"/>
    <link href="{{ asset('css/app.css') }}" rel="stylesheet" type="text/css"/>
    @yield('headers')

    <!-- Global site tag (gtag.js) - Google Analytics -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=UA-88173722-1"></script>
    <script>
        window.dataLayer = window.dataLayer || [];

        function gtag() {
            dataLayer.push(arguments);
        }

        gtag('js', new Date());

        gtag('config', 'UA-88173722-1');
    </script>
    {{--
          Software developed by
          ╔════════════════════════════╗
          ║  ╔══╗ ╔══╗ ╔  ╗ ╔══╗ ╔══╗  ║
          ║  ║  ╗ ║ ╔╝ ║  ║ ║══╝ ║  ║  ║
          ║  ╚══╝ ╚ ╚  ╚══╝ ╚    ╚══╝  ║
          ║  ╔══╗ ╔══╗ ╔══╗ ═╦═  ╔══╗  ║
          ║  ╠══╣ ║ ╔╝ ║     ║   ╠══╣  ║
          ║  ╚  ╝ ╚ ╚  ╚══╝ ═╩═  ╚  ╝  ║
          ╚════════════════════════════╝
          Visit our website > arciait.com
    --}}


</head>


@yield('body_tag')
<span class="mascaraBody"></span>
<span class="mascaraHeader"></span>
<header id="header" class="header">
    <div class="contMenu">
        <div id="contLogo" class="contLogo">
            <a href="/">
                <img src="{{asset(url('img/general/logoGrupoArcia01.png'))}}" class="dark"
                     alt="logo principal Grupo Arcia" width="145" height="50">
                <img src="{{asset(url('img/general/logoGrupoArcia02.png'))}}" class="light" alt="logo banco Grupo Arcia"
                     width="145" height="50">
            </a>
        </div>
        <nav id="nav" class="menu1 responsive1">
            <div class="contIconMenu">
                    <span class="iconBurger itemMenu">
                        <span class="icon">
                            <span class="element1"></span>
                            <span class="element2"></span>
                            <span class="element3"></span>
                        </span>
                        <span class="text"><p>Menú</p></span>
                    </span>
                <span class="itemMenu">
                        <img src="{{asset(url('img/general/iconCorreo.svg'))}}" width="25" height="25">
                        <span class="text"><p>Envíanos un <br>Mensajes</p></span>
                    </span>
                <span class="itemMenu">
                        <img src="{{asset(url('img/general/iconCell.svg'))}}" width="25" height="25">
                        <span class="text"><p>Llámanos</p></span>
                    </span>
                {{--<span class="itemMenu">
                        <img src="{{asset(url('img/general/iconInstagram.svg'))}}" width="25" height="25">
                        <span class="text"><p>Siguenos en <br> Instagram</p></span>
                    </span>
                <span class="itemMenu">
                        <img src="{{asset(url('img/general/iconFacebook.svg'))}}" width="25" height="25">
                        <span class="text"><p>Siguenos en <br> Facebook</p></span>
                    </span>--}}
                <span class="itemMenu">
                        <img src="{{asset(url('img/general/iconWhatsapp.svg'))}}" width="25" height="25">
                        <span class="text"><p>Chatear</p></span>
                    </span>
{{--                <span class="itemMenu" onclick="window.location.href='{{route('changeLang',['lang'=>'es'])}}'">--}}
{{--                        <img src="#" width="25" height="25" alt="Es">--}}
{{--                        <span class="text"><p>Español</p></span>--}}
{{--                    </span>--}}
{{--                <span class="itemMenu" onclick="window.location.href='{{route('changeLang',['lang'=>'en'])}}'">--}}
{{--                        <img src="#" width="25" height="25" alt="En">--}}
{{--                        <span class="text"><p>English</p></span>--}}
{{--                    </span>--}}
            </div>
            <div class="fatherList">
                {{--<img class="BgMenu" src="{{asset(url('img/general/gbMenu02.svg'))}}" alt="">--}}
                <div class="content">
                    <div class="item menu">
                        <h2 class="small">Menú</h2>
                        <ul class="listaMenu">
                            <li class="item inicioBanner"><a href="/#section0">Inicio</a></li>
                            <li class="item portafolio"><a href="/Portafolio">Portafolio</a></li>
                            <li class="item activeDesarSodft"><a href="/#section1">Desarrollo de software</a></li>
                            <li class="item activeMarkDigit"><a href="/#section1">Marketing digital</a></li>
                            <li class="item activeDisWeb"><a href="/#section1">Diseño web</a></li>
                            <li class="item activeAnimaWeb"><a href="/#section1">Animación web</a></li>
                            <li class="item activeMet"><a href="/#section2">Nuestra metodología</a></li>
                            <li class="item activeCasosEx"><a href="/#section3">Casos de éxito</a></li>
                        </ul>
                    </div>
                    <form id="form-contact" class="item contactForm" novalidate>
                        <h2 class="small">Envíanos un <br>Mensajes</h2>
                        <p><br>Estamos listos para crear. <br>Contáctanos y empecemos a construir tu idea.</p>
                        <div class="contCampo W50">
                            <input id="name" name="name" class="campo" type="text" placeholder=""
                                   data-rule-required="true" data-msg-required="Este campo es requerido">
                            <label class="titleCampo" for="name">Nombre y Apellido</label>
                        </div>
                        <div class="contCampo W50">
                            <input id="company" name="company" class="campo" type="text" placeholder=""
                                   data-rule-required="true" data-msg-required="Este campo es requerido">
                            <label class="titleCampo" for="company">Empresa</label>
                        </div>
                        <div class="contCampo W50">
                            <input id="phone" name="phone" class="campo" type="text" placeholder=""
                                   data-rule-required="true" data-msg-required="Este campo es requerido"
                                   data-rule-numbers="true" data-msg-numbers="ingrese solo digitos">
                            <label class="titleCampo" for="phone">Teléfono</label>
                        </div>
                        <div class="contCampo W50">
                            <input id="email" name="email" class="campo" type="text" placeholder=""
                                   data-rule-required="true" data-msg-required="Este campo es requerido"
                                   data-rule-email="true" data-msg-email="ingrese un email valido">
                            <label class="titleCampo" for="email">Correo</label>
                        </div>
                        <div class="contCampo W100">
                            <select class="campo" name="contact_form_subject_id" id="contact_form_subject_id"
                                    data-rule-required="true" data-msg-required="Este campo es requerido">
                                <option value=""></option>
                                @foreach($subjects as $subject)
                                    <option value="{{$subject->id}}">{{$subject->subject}}</option>
                                    <opction>Hacer una consulta</opction>
                                    <opction>Saber más</opction>
                                @endforeach
                            </select>
                            <label class="titleCampo" for="contact_form_subject_id">¿Qué quieres hacer?</label>
                        </div>
                        <div class="contCampo W100">
                            <textarea class="campo" name="message" id="message" cols="30" rows="10"
                                      data-rule-required="true" data-msg-required="Este campo es requerido"></textarea>
                            <label class="titleCampo" for="message">Cuéntanos tu idea</label>
                        </div>
                        <div class="contCampo W50">
                            <input class="campo" type="checkbox" id="terms_and_conditions" name="terms_and_conditions"
                                   checked data-rule-required="true" data-msg-required="Este campo es requerido"
                                   data-rule-numbers="true" data-msg-numbers="ingrese solo digitos" value="1">
                            <label class="titleCampo" for="terms_and_conditions"><span class="checkbox"><svg
                                        xmlns="http://www.w3.org/2000/svg" viewBox="0 0 195.66 150.51"><g id="check01"
                                                                                                          data-name="check 01"><g
                                                id="check-01" data-name="Capa 1"><path
                                                    d="M176.3,0a18.83,18.83,0,0,0-12.91,5.75C127.39,41.83,99.91,72,66.51,106.05L30.93,76A18.79,18.79,0,1,0,6.74,104.75l48.85,41.34A18.76,18.76,0,0,0,81,145c40.47-40.55,69.29-72.95,109-112.73A18.79,18.79,0,0,0,176.3,0Z"/></g></g></svg></span>
                                <span class="contentText">Acepto los términos y condiciones.</span>
                            </label>
                        </div>
                        <div class="contCampo W50">
                            <input id="news_letter" name="news_letter" value="1" class="campo" type="checkbox">
                            <label class="titleCampo" for="news_letter"><span class="checkbox"><svg
                                        xmlns="http://www.w3.org/2000/svg" viewBox="0 0 195.66 150.51"><g id="check01"
                                                                                                          data-name="check 01"><g
                                                id="check-01" data-name="Capa 1"><path
                                                    d="M176.3,0a18.83,18.83,0,0,0-12.91,5.75C127.39,41.83,99.91,72,66.51,106.05L30.93,76A18.79,18.79,0,1,0,6.74,104.75l48.85,41.34A18.76,18.76,0,0,0,81,145c40.47-40.55,69.29-72.95,109-112.73A18.79,18.79,0,0,0,176.3,0Z"/></g></g></svg></span>
                                <span class="contentText">Quiero recibir descuentos y promociones.</span>
                            </label>
                        </div>
                        <div class="contCampo W100">
                            <button type="button"
                                    class="btnGeneral"
                                    onclick="contact_form_submit(this);"
                                    data-loading-text="<span class='spinner-grow spinner-grow-sm'
                                    role='status' aria-hidden='true'></span> Enviando...">Enviar Mensaje
                            </button>
                        </div>
                    </form>
                    <div class="item cellphone">
                        <h2 class="small">Llámanos</h2>
                        <p><span>Si deseas más información puedes llamarnos en nuestro horario de Lunes de Viernes, de 8am a 5pm.</span>
                        </p>

                        <label for="">Colombia</label>
                        <div>
                            <label class="cargo">Comercial</label>
                            <a class="hoverDesign" href="tel:+573004016445"><img
                                    src="{{asset(url('img/general/iconCell.svg'))}}" height="20" width="20"><span
                                    class="contentText"><p><span>Gabriela Ravelo</span>+57 300 401 6445</p></span></a>
                        </div>
                        {{--<div>
                            <label class="cargo">Product Owner</label>
                            <a class="hoverDesign" href="tel:+573004016445"><img
                                    src="{{asset(url('img/general/iconCell.svg'))}}" height="20" width="20"><span class="contentText"><p><span>Freddy Guerrero</span>+57 300 401 6445</p></span></a>
                        </div>--}}
                        <br>
                        <span class="linea"></span>
                        <div>
                            <label for="">Chile</label>
                            <label class="cargo">Comercial</label>
                            <a class="hoverDesign" href="tel:+56981267473"><img
                                    src="{{asset(url('img/general/iconCell.svg'))}}" height="20" width="20"><span
                                    class="contentText"><p><span>Joel Álvarez</span>+56 9 8126 7473</p></span></a>
                        </div>
                        <div>
                            <label for="">Panamá</label>
                            <label class="cargo">Comercial</label>
                            <a class="hoverDesign" href="tel:+50763494449"><img
                                    src="{{asset(url('img/general/iconCell.svg'))}}" height="20" width="20"><span
                                    class="contentText"><p><span>Jonathan Guzmán</span>+507 6349 4449</p></span></a>
                        </div>
                    </div>
                    {{--<div class="item instagramFeed">
                        <h3 class="small" style="padding-bottom: 30px">Instagram</h3>
                        <div id="curator-feed-default-feed-layout"><a href="https://curator.io" target="_blank" class="crt-logo crt-tag">Powered by Curator.io</a></div>

                    </div>
                    <div class="item facebookFeed">
                        <h3 class="small" style="padding-bottom: 30px">Facebook</h3>
                        <div id="curator-feed-facebook-layout"><a href="https://curator.io" target="_blank" class="crt-logo crt-tag">Powered by Curator.io</a></div>
                    </div>--}}
                    <div class="item whatsappFeed">
                        <h2 class="small">Chatear</h2>
                        <form id="form-contact" class="item contactForm">
                            <p><br>Estamos listos para crear. <br>Chatea con nosotros y empecemos a construir tu idea.
                            </p>
                            <div class="contCampo W100">
                                <textarea class="campo doble" name="message" id="message" cols="30" rows="10"
                                          data-rule-required="true"
                                          data-msg-required="Este campo es requerido"></textarea>
                                <label class="titleCampo" for="message">Mensaje</label>
                            </div>
                            <div class="contCampo W100">
                                <button type="button"
                                        class="btnGeneral"
                                        onclick="whatsAppContactForm(this);"
                                        data-loading-text="<span class='spinner-grow spinner-grow-sm'
                                    role='status' aria-hidden='true'></span> Enviando...">Ir al Whatsapp
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="contMenuInter">
                    <div class="contIconMenu">
                            <span class="iconBurger itemMenuInt">
                                <span class="icon">
                                    <span class="element1"></span>
                                    <span class="element2"></span>
                                    <span class="element3"></span>
                                </span>
                                <span class="text"><p>Menú</p></span>
                            </span>
                        <span class="iconCorreo itemMenuInt">
                                <img src="{{asset(url('img/general/iconCorreo.svg'))}}" width="25" height="25">
                                <span class="text"><p>Envíanos un <br>Mensajes</p></span>
                            </span>
                        <span class="iconCell itemMenuInt">
                                <img src="{{asset(url('img/general/iconCell.svg'))}}" width="25" height="25">
                                <span class="text"><p>Llámanos</p></span>
                            </span>
                        {{--<span class="iconInstagram itemMenuInt">
                                <img src="{{asset(url('img/general/iconInstagram.svg'))}}" width="auto" height="25px">
                                <span class="text"><p>Siguenos en <br> Instagram</p></span>
                            </span>
                        <span class="iconFacebook itemMenuInt">
                                <img src="{{asset(url('img/general/iconFacebook.svg'))}}" width="auto" height="25px">
                                <span class="text"><p>Siguenos en <br> Facebook</p></span>
                            </span>--}}
                        <span class="iconWhatsapp itemMenuInt">
                                <img src="{{asset(url('img/general/iconWhatsapp.svg'))}}" width="25" height="25">
                                <span class="text"><p>Chatea con <br>un asesor</p></span>
                            </span>
                    </div>
                </div>
            </div>
        </nav>
    </div>
    <span id="fondoHeader"></span>
</header>
@yield('hook-top')
<div class="contGeneral" id="contGeneral">
    @yield('content')
</div>
@yield('hook-bottom')
<div class="contBullet">

</div>
<section class="footer">
    <p class="copiry">Grupo Arcia S.A.S © - 2020</p>
</section>
<footer id="footer" class="footer sectionFullWidth dark">
    <div class="sectionBoxed row W100" style="width: 100%;">
        <div class="column W100">
            <h2 style="font-weight: 900;">¡La experiencia <br>no termina acá!</h2>
            <p style="margin-bottom: 1vw; font-weight: 600;">Este es el pricipio par empezar a crear una herramienta
                única.</p>
            <a class="activeContactForm btnGeneral" style="display: inline-flex; margin-bottom: 3vw;">Contáctanos</a>
        </div>
        <div class="column W33">
            <h4>Menú</h4>
            <label class="itemListMenu"><a href="/#section0">Inicio</a></label>
            <label class="itemListMenu"><a href="/#section1">Servicios</a></label>
            <label class="itemListMenu"><a href="/#section2">Metodología</a></label>
            <label class="itemListMenu"><a href="/#section3">Casos de éxito</a></label>
            <label class="itemListMenu"><a href="/Portafolio">Portafolio</a></label>
        </div>
        <div class="column W33">
            <h4>Datos de contacto</h4>
            <label class="itemListMenu">Teléfono: <a href="tel:+573188401450">+57 300 401 6445</a></label>
            <label class="itemListMenu">Correo: <a href="mailto:galvarez@arciait.com?subject=Email%20Subject">galvarez@arciait.com</a></label>
            <label class="itemListMenu">Facebook: <a href="https://www.facebook.com/grupoarcia" target="_blank">@grupoarcia</a></label>
            <label class="itemListMenu">Intagram: <a href="https://www.instagram.com/grupoarcia/" target="_blank">@grupoarcia</a></label>
        </div>
        <div class="column W100">
            <p style=" opacity: .2;">Todos los derechos reservados</p>
        </div>
    </div>
</footer>
<span class="mascaraFooter"></span>
</body>

{{--<script src="{{ asset('js/externalTools/ScrollMagic.js') }}"></script>
<script src="{{ asset('js/externalTools/animation.gsap.js') }}"></script>--}}
<script
    src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.5.1/gsap.min.js"
    integrity="sha512-IQLehpLoVS4fNzl7IfH8Iowfm5+RiMGtHykgZJl9AWMgqx0AmJ6cRWcB+GaGVtIsnC4voMfm8f2vwtY+6oPjpQ=="
    crossorigin="anonymous"
></script>

<script src="{{ asset('js/app.js') }}"></script>
<script src="{{ asset('js/main.js') }}"></script>
@yield('scripts')
</html>
