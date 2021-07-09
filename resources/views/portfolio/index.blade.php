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
        </div>
    </div>
@endsection

@section('content')

    <section class="sectionFullWidth flexBoxCenterCenter noTransparent dark mousePad1 banner" style="min-height: 100vh; height: auto" rel="#26303b">
        <span class="bodyBackground01" style="background: url({{asset('/img/home/fondoBanner01.jpg')}})"></span>
        <div class="sectionBoxed contSections">
            <div class="row W100" style="padding: 10vh 0;">
                <div class="column W50 elementBase1" style="">
                    <h1 class="interElement1Z2 small"><span>Página </span> <b>en</b></h1>
                    <h1 class="small"><span class="interElement1Z3">construcción.</span></h1>
                    <p class="interElement1Z2"></p>
                    <a href="/Portafolio/Caso" class="btnGeneral interElement1Z4">Ir al case</a>
                </div>
                <div class="column W50">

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
                       <a href="https://eventosyferias.lasalle.edu.co/" target="_blank">
                           <img src="{{asset('img/clientes/logoUniversidadaDeLasalle.png')}}" alt="Univercidad de Lasalle" width="220" height="220"></a>
                       <a href="https://www.rolostudios.com/" target="_blank">
                           <img src="{{asset('img/clientes/logoRoloStudios.png')}}" alt="RoloStudios USA" width="220" height="220"></a>
                       <a href="https://multisprachen.com/" target="_blank">
                           <img src="{{asset('img/clientes/logoMultiSpracheng.png')}}" alt="Multisprachen" width="220" height="220"></a>
                       <a href="https://ofertshop.co/" target="_blank">
                           <img src="{{asset('img/clientes/logoClubOfertShop.png')}}" alt="Club OfertShop" width="220" height="220"></a>
                       <a href="https://fmhub4u.com/" target="_blank">
                           <img src="{{asset('img/clientes/logoFMHUB4U.png')}}" alt="FMHUB4U" width="220" height="220"></a>
                       <a href="https://cooinpaz.com/" target="_blank">
                           <img src="{{asset('img/clientes/logoCooinpaz.png')}}" alt="Cooinpaz" width="220" height="220"></a>
                       <a href="https://creartemarket.com/" target="_blank">
                           <img src="{{asset('img/clientes/logoCrearte.png')}}" alt="Crearte Market" width="220" height="220"></a>
                       <a href="https://www.prelegalassist.com/" target="_blank">
                           <img src="{{asset('img/clientes/logoPrelegalAssist.png')}}" alt="Univercidad de Lasalle" width="220" height="220"></a>
                       <a href="https://tienda.lasalle.edu.co/" target="_blank">
                           <img src="{{asset('img/clientes/logoTiendaUniSalle.png')}}" alt="Tienda Unisalle" width="220" height="220"></a>
                       <a href="https://eucarboncolombia.com/" target="_blank">
                           <img src="{{asset('img/clientes/logoEucarbon.png')}}" alt="Eucarbon colombia" width="220" height="220"></a>
                       <a href="https://inventivaaudiovisual.com/" target="_blank">
                           <img src="{{asset('img/clientes/logoInventivaAudiovisual.png')}}" alt="Inventiva audiovisual" width="220" height="220"></a>
                       <a href="https://distrivelez.com.co/" target="_blank">
                           <img src="{{asset('img/clientes/logoDistriVelez.png')}}" alt="DistriVelez" width="220" height="220"></a>
                       <a href="https://artegelitalia.com.co/" target="_blank">
                           <img src="{{asset('img/clientes/logoArtegelItalia.png')}}" alt="Artegel Italia" width="220" height="220"></a>
                       <a href="https://blips.com.co/" target="_blank">
                           <img src="{{asset('img/clientes/logoBLIPS.png')}}" alt="Blips" width="220" height="220"></a>
                       <a href="https://bellnut.com/" target="_blank">
                           <img src="{{asset('img/clientes/logoBellNut.png')}}" alt="Blips" width="220" height="220"></a>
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

@endsection

