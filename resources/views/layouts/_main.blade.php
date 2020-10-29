<!DOCTYPE html>
<html lang="es-es" class="html">
<head>
    <title>{!! $title !!} | Grupo Arcia</title>
    <meta charset="utf-8">
    <link  rel="icon"  href="" type="image/jpeg" />
    <meta http-equiv=”Content-Type” content=”text/html; charset=ISO-8859-1″/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover">
    <meta name="og:title" property="og:title" content="">
    <meta name="og:image" property="og:image" content=""/>
    <link href="" rel="canonical">
    <meta name="referrer" content="origin-when-cross-origin"/>
    <meta name="description" content="@yield('description')">
    <meta name="keywords" content="@yield('keywords')">
    <base href="{!! URL::to('/').'/' !!}"/>
    <link href="{{ asset('css/app.css') }}" rel="stylesheet" type="text/css"/>
@yield('headers')
</head>
<body class="body" id="body">
    <span class="mascaraBody"></span>
    <span class="mascaraHeader"></span>
    <header id="header" class="header">
        <div class="contMenu">
            <div id="contLogo" class="contLogo">
                <img src="{{asset(url('img/general/logoGrupoArcia01.png'))}}" class="dark" alt="logo Grupo Arcia">
                <img src="{{asset(url('img/general/logoGrupoArcia02.png'))}}" class="light" alt="logo Grupo Arcia">
            </div>
            <nav id="nav" class="menu1 responsive1">
                <div class="contIconMenu">
                    <span class="iconBurger" onclick="activeMenu(1)">
                        <span class="icon">
                            <span class="element1"></span>
                            <span class="element2"></span>
                            <span class="element3"></span>
                        </span>
                        <span class="text"><p>Menú</p></span>
                    </span>
                    <span class="iconCorreo" onclick="activeMenu(2)">
                        <img src="{{asset(url('img/general/iconCorreo.svg'))}}">
                        <span class="text"><p>Envíanos un <br>Mensajes</p></span>
                    </span>
                    <span class="iconCell" onclick="activeMenu(3)">
                        <img src="{{asset(url('img/general/iconCell.svg'))}}">
                        <span class="text"><p>Llámanos</p></span>
                    </span>
                    <span class="iconInstagram" onclick="activeMenu(4)">
                        <img src="{{asset(url('img/general/iconInstagram.svg'))}}">
                        <span class="text"><p>Siguenos en <br> Instagram</p></span>
                    </span>
                    <span class="iconFacebook" onclick="activeMenu(5)">
                        <img src="{{asset(url('img/general/iconFacebook.svg'))}}">
                        <span class="text"><p>Siguenos en <br> Facebook</p></span>
                    </span>
                    <span class="iconWhatsapp" onclick="activeMenu(6)">
                        <img src="{{asset(url('img/general/iconWhatsapp.svg'))}}">
                        <span class="text"><p>Chatea con <br>un asesor</p></span>
                    </span>
                </div>
                <div class="fatherList">
                    <img class="BgMenu" src="{{asset(url('img/general/gbMenu02.svg'))}}" alt="">
                    <div class="content">
                        <ul>
                            <li class="item"><a href="#">Herramientas Web</a></li>
                            <li class="item"><a href="#">Desarrollo de Apps</a></li>
                            <li class="item"><a href="#">Marketing digital</a></li>
                            <li class="item"><a href="#">Diseño web</a></li>
                            <li class="item"><a href="#">Motion graphic</a></li>
                        </ul>
                    </div>
                    <div class="contMenuInter">
                        <div class="contIconMenu">
                            <span class="iconBurger" onclick="activeMenu(1)">
                                <span class="icon">
                                    <span class="element1"></span>
                                    <span class="element2"></span>
                                    <span class="element3"></span>
                                </span>
                                <span class="text"><p>Menú</p></span>
                            </span>
                            <span class="iconCorreo" onclick="activeMenu(2)">
                                <img src="{{asset(url('img/general/iconCorreo.svg'))}}">
                                <span class="text"><p>Envíanos un <br>Mensajes</p></span>
                            </span>
                            <span class="iconCell" onclick="activeMenu(3)">
                                <img src="{{asset(url('img/general/iconCell.svg'))}}">
                                <span class="text"><p>Llámanos</p></span>
                            </span>
                            <span class="iconInstagram" onclick="activeMenu(4)">
                                <img src="{{asset(url('img/general/iconInstagram.svg'))}}">
                                <span class="text"><p>Siguenos en <br> Instagram</p></span>
                            </span>
                            <span class="iconFacebook" onclick="activeMenu(5)">
                                <img src="{{asset(url('img/general/iconFacebook.svg'))}}">
                                <span class="text"><p>Siguenos en <br> Facebook</p></span>
                            </span>
                            <span class="iconWhatsapp" onclick="activeMenu(6)">
                                <img src="{{asset(url('img/general/iconWhatsapp.svg'))}}">
                                <span class="text"><p>Chatea con <br>un asesor</p></span>
                            </span>
                        </div>
                    </div>
                </div>
            </nav>
        </div>
        <span id="fondoHeader"></span>
    </header>
    <div class="contGeneral" id="contGeneral">
        @yield('content')
    </div>
    <footer class="footer" id="footer">
        <p class="copiry">Grupo Arcia S.A.S ©</p>
    </footer>
<span class="mascaraFooter"></span>
</body>
<script src="{{ asset('js/app.js') }}"></script>
<script>
    var contIconMenu = $('.contIconMenu > span');
    var contMenuInter = $('.contMenuInter .contIconMenu > span');
    function activeMenu(t) {
        if ($('.iconBurger').hasClass('cerrarMenu')){
            $('.iconBurger').removeClass('cerrarMenu');
            $('#nav').removeClass('active');
            $(contIconMenu).each(function(i) {
                $('#nav').removeClass('item'+ (i+1));
            });
            $(contMenuInter).removeClass('active');
        } else {
            $('.iconBurger').addClass('cerrarMenu');
            $('#nav').addClass('active');
            $('#nav').addClass('item'+ t);
            $(contMenuInter[t-1]).addClass('active');
        }
    }
</script>
@yield('scripts')
</html>
