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
            <h1 class="hide big" style="line-height: 1; font-size: 36px; transform: translate(6px, 20px)">
                <span class="text" style="opacity: 0">Software de soporte</span>
            </h1>
            <h1 class="hide big">
                <span class="text" style="opacity: 0">Proyecto-E</span>
            </h1>
            {{--<h1 class="hide big">
                <span class="text" style="opacity: 0; filter: brightness(20) grayscale(1); padding: 0px">
                <img style="object-fit: contain; max-width: 100%; max-height: 100%" src="{{asset('img/clientes/logoUniversidadaDeLasalle.png')}}" alt="Univercidad de Lasalle" width="270" height="120">
                </span>
            </h1>--}}
        </div>
    </div>
@endsection

@section('content')

    <section class="sectionFullWidth flexBoxCenterCenter noTransparent dark portfoliosCase" style="min-height: 100vh; height: auto" rel="#039bdd">
        <span class="bodyBackground01" style="background: url({{asset('/img/home/fondoBanner01.jpg')}})"></span>
        <div class="row sectionBoxed W100 flexBoxCenterCenter" style="padding: 10vh 0;">
            <div class="column W40 elementBase1" style="">
                <p style="margin: 0; transform: translate(6px, 15px)">Software de</p>
                <h1 class="interElement1Z2 small">Soporte</h1>
            </div>
            <div class="column W60">
                <span class="contImg01">
                    <img src="{{asset('img/portfolio/case_001_SoportePE/LogoUniversidadDeLasalle.png')}}" alt="Logo blanco Universidad de lasalle">
                </span>
                <span class="contImg02">
                    <img src="{{asset('img/portfolio/case_001_SoportePE/imgSPE_001.jpg')}}" alt="Logo blanco Universidad de lasalle">
                </span>
            </div>
        </div>
    </section>

    <section class="sectionFullWidth flexBoxCenterCenter noTransparent dark portfoliosCase" style="min-height: 100vh; height: auto" rel="#039bdd">
        <div class="row sectionBoxed W100 flexBoxCenterCenter">
            <div class="column W40 elementBase1" style="">
                <h1 class="interElement1Z2 small">Problemática</h1>
                <p>
                    Crear un espacio donde estudiantes, profesores, trabajadores y externos de la Universidad de Lasalle, puedan encontrar la información necesaria que de soporte a las diferentes herramientas que la universidad tiene a la disposición para facilitar operaciones en todas las áreas de interés.

                </p>
                <p>
                    Esta herramienta, debía poder contar con Información, videos explicativos, Chat, Mesa de ayuda, Conectar las solicitudes desde correos electrónicos y redes sociales en un solo canal de atención, y un espacio interactivo donde los usuarios puedan estar en un entorno en virtual 3D.
                </p>
            </div>
            <div class="column W60">
                <span class="contImg01">
                    <img src="{{asset('img/portfolio/case_001_SoportePE/LogoUniversidadDeLasalle.png')}}" alt="Logo blanco Universidad de lasalle">
                </span>
                <span class="contImg02">
                    <img src="{{asset('img/portfolio/case_001_SoportePE/imgSPE_001.jpg')}}" alt="Logo blanco Universidad de lasalle">
                </span>
            </div>
        </div>
    </section>


@endsection
@section('hook-bottom')
    <div class="slider"></div>
@endsection


@section('scripts')

@endsection

