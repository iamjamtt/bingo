<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
		<meta name="viewport" content="width=device-width, initial-scale=1" />
		<meta name="description" content="Bingo yape" />
		<meta name="csrf-token" content="{{ csrf_token() }}">
		<meta property="og:locale" content="es_PE" />
		<meta property="og:type" content="article" />
		<meta property="og:title" content="Bingo yape" />
		<meta property="og:url" content="{{ env('APP_URL') }}" />
		<meta property="og:site_name" content="Bingo yape" />
        <title>{{ $title ?? 'Bingo' }}</title>

        <link rel="icon" type="image/x-icon" href="{{ asset('assets/media/bola.webp') }}" />

		<link href="{{ asset('assets/plugins/custom/datatables/datatables.bundle.css') }}" rel="stylesheet" type="text/css" />

		<link href="{{ asset('assets/plugins/global/plugins.bundle.css') }}" rel="stylesheet" type="text/css" />
		<link href="{{ asset('assets/css/style.bundle.css') }}" rel="stylesheet" type="text/css" />

		<style>
			input::placeholder {
				text-transform: none !important;
			}
		</style>
    </head>
    <body
        id="kt_app_body"
        data-kt-app-header-fixed-mobile="true"
        data-kt-app-toolbar-enabled="true"
        class="app-default"
    >
		<!--Configuración del modo de tema al cargar la página-->
		<script>
			var defaultThemeMode = "light";
			var themeMode;
			if (document.documentElement) {
				if (document.documentElement.hasAttribute("data-bs-theme-mode")) {
				themeMode = document.documentElement.getAttribute("data-bs-theme-mode");
				} else {
				if (localStorage.getItem("data-bs-theme") !== null) {
					themeMode = localStorage.getItem("data-bs-theme");
				} else {
					themeMode = defaultThemeMode;
				}
				}
				if (themeMode === "system") {
				themeMode = window.matchMedia("(prefers-color-scheme: dark)").matches ? "dark" : "light";
				}
				document.documentElement.setAttribute("data-bs-theme", themeMode);
			}
		</script>

        <div class="d-flex flex-column flex-root app-root" id="kt_app_root">
			<div class="app-page flex-column flex-column-fluid" id="kt_app_page">

				<div class="app-wrapper flex-column flex-row-fluid mt-0" id="kt_app_wrapper">

                    <div class="d-flex h-100">
                        <div class="app-main flex-column flex-row-fluid" id="kt_app_main">
                            <div class="d-flex flex-sm-center justify-content-center flex-column flex-row-fluid container-xxl bg-light-light">

                                 {{ $slot }}

                            </div>
                        </div>
                    </div>

                    <livewire:components.navegacion.footer />
				</div>
			</div>
		</div>

		<div id="kt_scrolltop" class="scrolltop" data-kt-scrolltop="true">
			<i class="ki-outline ki-arrow-up"></i>
		</div>

		<script data-navigate-track>
            document.addEventListener('livewire:navigated', () => {

                window.addEventListener('toastr', event => {
                    toastr.options = {
                        "closeButton": event.detail.boton_cerrar,
                        "debug": false,
                        "newestOnTop": false,
                        "progressBar": event.detail.progreso_avance,
                        "positionClass": "toastr-"+event.detail.posicion_y+"-"+event.detail.posicion_x,
                        "preventDuplicates": false,
                        "onclick": null,
                        "showDuration": "300",
                        "hideDuration": "1000",
                        "timeOut": event.detail.duracion,
                        "extendedTimeOut": "1000",
                        "showEasing": "swing",
                        "hideEasing": "linear",
                        "showMethod": "fadeIn",
                        "hideMethod": "fadeOut"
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
                });

            });
        </script>

		<script src="{{ asset('assets/plugins/global/plugins.bundle.js') }}"></script>
		<script src="{{ asset('assets/js/scripts.bundle.js') }}"></script>

		<script src="{{ asset('assets/plugins/custom/datatables/datatables.bundle.js') }}"></script>

		<script src="{{ asset('assets/js/widgets.bundle.js') }}"></script>
		<script src="{{ asset('assets/js/custom/widgets.js') }}"></script>
		<script src="{{ asset('assets/js/custom/apps/chat/chat.js') }}"></script>
		<script src="{{ asset('assets/js/custom/utilities/modals/users-search.js') }}"></script>

	</body>

</html>
