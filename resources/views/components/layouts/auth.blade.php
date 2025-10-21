<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

	<head>
		<title>{{ $title ?? 'Login | Bingo' }}</title>
		<meta charset="utf-8" />
		<meta name="description" content="Bingo yape" />
		<meta name="viewport" content="width=device-width, initial-scale=1" />
		<meta name="csrf-token" content="{{ csrf_token() }}">
		<meta property="og:locale" content="es_PE" />
		<meta property="og:type" content="article" />
		<meta property="og:title" content="Bingo yape" />
		<meta property="og:url" content="{{ env('APP_URL') }}" />
		<meta property="og:site_name" content="Bingo yape" />

        <link rel="icon" type="image/x-icon" href="{{ asset('assets/media/bola.webp') }}" />
		<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Inter:300,400,500,600,700" />

		<link href="{{ asset('assets/plugins/global/plugins.bundle.css') }}" rel="stylesheet" type="text/css" />
		<link href="{{ asset('assets/css/style.bundle.css') }}" rel="stylesheet" type="text/css" />
	</head>

	<body id="kt_body" class="app-blank">
		<script>
            var defaultThemeMode = "light";
            var themeMode;
            if ( document.documentElement ) {
                if ( document.documentElement.hasAttribute("data-bs-theme-mode")) {
                    themeMode = document.documentElement.getAttribute("data-bs-theme-mode");
                } else {
                    if ( localStorage.getItem("data-bs-theme") !== null ) {
                        themeMode = localStorage.getItem("data-bs-theme");
                    }
                    else {
                        themeMode = defaultThemeMode;
                    }
                } if (themeMode === "system") {
                    themeMode = window.matchMedia("(prefers-color-scheme: dark)").matches ? "dark" : "light";
                }
                document.documentElement.setAttribute("data-bs-theme", themeMode);
            }
        </script>
        <div class="d-flex flex-column flex-root" id="kt_app_root">
            <div class="d-flex flex-column flex-lg-row flex-column-fluid">
                <div class="d-flex flex-column flex-row-fluid w-lg-50 p-10 order-2 order-lg-1">
                    <div class="d-flex flex-center flex-column flex-row-fluid">
                        {{ $slot }}
                    </div>
                </div>
                <div
                    class="d-flex flex-lg-row-fluid w-lg-50 position-relative order-1 order-lg-2"
                    style="z-index: 0;"
                >
                    <!-- Fondo con blur -->
                    <div
                        class="position-absolute top-0 start-0 w-100 h-100"
                        style="
                            background-image: url('/assets/media/auth/bg14.jpg');
                            background-size: cover;
                            background-position: center;
                            filter: blur(3px);
                            z-index: 0;
                        "
                    ></div>
                    <!-- Contenido sin blur -->
                    <div class="d-flex flex-column flex-center py-7 py-lg-15 px-5 px-md-15 w-100 position-relative" style="z-index: 1;">
                        <a href="#" class="mb-0 mb-lg-12">
                            <img alt="Logo" src="assets/media/logo_bingo.webp" class="h-60px h-lg-75px" />
                        </a>
                        <h1 class="d-none d-lg-block fs-2qx fw-bolder text-center mb-7" style="text-shadow: -1px -1px 0 #fff, 1px -1px 0 #fff, -1px 1px 0 #fff, 1px 1px 0 #fff;">
                            Bienvenido a <span class="text-primary">Bingo yapero</span>
                        </h1>
                        <div class="d-none d-lg-block fs-base text-center fs-3 text-gray-200">
                            <p>¡Disfruta de la mejor experiencia de bingo en línea!</p>
                            <p>¡Regístrate y comienza a jugar ahora!</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

		<script src="{{ asset('assets/plugins/global/plugins.bundle.js') }}"></script>
		<script src="{{ asset('assets/js/scripts.bundle.js') }}"></script>
		<script src="{{ asset('assets/js/custom/authentication/sign-in/general.js') }}"></script>

	</body>
    <script data-navigate-track>
        window.addEventListener('toastr', event => {
            toastr.options = {
                "closeButton": event.detail.boton_cerrar
                , "debug": false
                , "newestOnTop": false
                , "progressBar": event.detail.progreso_avance
                , "positionClass": "toastr-" + event.detail.posicion_y + "-" + event.detail.posicion_x
                , "preventDuplicates": false
                , "onclick": null
                , "showDuration": "300"
                , "hideDuration": "1000"
                , "timeOut": event.detail.duracion
                , "extendedTimeOut": "1000"
                , "showEasing": "swing"
                , "hideEasing": "linear"
                , "showMethod": "fadeIn"
                , "hideMethod": "fadeOut"
            };

            // Obtener el tipo de toastr del evento
            const tipo = event.detail.tipo;

            // Mostrar el toastr según el tipo
            switch (tipo) {
                case 'success':
                    toastr.success(event.detail.mensaje, event.detail.titulo);
                    break;
                case 'warning':
                    toastr.warning(event.detail.mensaje, event.detail.titulo);
                    break;
                case 'error':
                    toastr.error(event.detail.mensaje, event.detail.titulo);
                    break;
                case 'info':
                    toastr.info(event.detail.mensaje, event.detail.titulo);
                    break;
            }
        })
    </script>
</html>
