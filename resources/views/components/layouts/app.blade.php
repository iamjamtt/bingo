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
		<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Inter:300,400,500,600,700" />

		<link href="{{ asset('assets/plugins/custom/datatables/datatables.bundle.css') }}" rel="stylesheet" type="text/css" />
		<link href="{{ asset('assets/plugins/global/plugins.bundle.css') }}" rel="stylesheet" type="text/css" />
		<link href="{{ asset('assets/css/style.bundle.css') }}" rel="stylesheet" type="text/css" />


    </head>
    <body
        id="kt_app_body"
        data-kt-app-header-fixed-mobile="true"
        data-kt-app-toolbar-enabled="true"
        data-kt-app-page-loading-enabled="true"
        data-kt-app-page-loading="on"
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

        <div class="page-loader flex-column" style="min-height: 100vh; background: radial-gradient(circle at center, #007AFF 0%, #007AFF 20%, #0F70DA 50%, #0F70DA 100%);">
            {{-- <x-bola tamanho="80" style="transition: transform 0.25s ease-in-out; animation: infinite-rotate 1s linear infinite;" />
            <style>
            @keyframes infinite-rotate {
                0% { transform: rotate(0deg);}
                100% { transform: rotate(360deg);}
            }
            </style> --}}

            <img alt="Logo" class="h-xl-150px h-100px" src="{{ asset('/assets/media/bola.webp') }}"/>
            <img class="h-xl-40px h-35px mt-5"  src="{{ asset('/assets/media/logo_bingo.webp') }}"/>
        </div>


        <div class="d-flex flex-column flex-root app-root" id="kt_app_root">
			<div class="app-page flex-column flex-column-fluid" id="kt_app_page">

				<livewire:components.navegacion.header />

				<div class="app-wrapper flex-column flex-row-fluid" id="kt_app_wrapper">

                    <div class="container-xxl d-flex h-100">
                        <div class="app-main flex-column flex-row-fluid" id="kt_app_main">
                            <div class="d-flex flex-column flex-column-fluid">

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
                window.addEventListener('modal', event => {
                    $(event.detail.nombre).modal(event.detail.accion);
                });

                function resetearSelects() {
                    const selects = document.querySelectorAll(`.form-select`);

                    if (selects.length > 0) {
                        selects.forEach(select => {
                            select.classList.remove('is-invalid', 'is-valid');
                            $(select).val(null).trigger('change'); // ← Esto reinicia y Select2 muestra el placeholder automáticamente
                        });
                    }
                }

                function resetearSelectModal(modal) {
                    const selects = modal.querySelectorAll('.form-select');
                    const botones_clear = modal.querySelectorAll('.select2-selection__clear');

                    if (selects.length > 0) {
                        selects.forEach(select => {
                            select.classList.remove('is-invalid', 'is-valid');
                            $(select).val(null).trigger('change'); // ← Esto reinicia y Select2 muestra el placeholder automáticamente
                        });
                    }

                    // Eliminar botones "×" de clear manualmente si quedan
                    if (botones_clear.length > 0) {
                        botones_clear.forEach(btn => btn.remove());
                    }
                }

                window.addEventListener('reset_select', resetearSelects);

                document.querySelectorAll('.modal').forEach(modal => {
                    modal.addEventListener('hidden.bs.modal', function () {
                        resetearSelectModal(this);
                    });
                });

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

        <script>
            window.__modo_ui__ = localStorage.getItem('data-bs-theme-mode') || 'light';
        </script>

        <script>
            document.addEventListener('DOMContentLoaded', () => {
                // Escuchar clics de cambio de tema
                document.querySelectorAll('[data-kt-element="mode"]').forEach(item => {
                    item.addEventListener('click', () => {
                        const modo = item.getAttribute('data-kt-value') || 'light';
                        Livewire.dispatch('modo_ui_detectado', { modo });
                    });
                });


                window.addEventListener('swal', event => {
                    Swal.fire({
                        title: event.detail.titulo,
                        html: event.detail.texto,
                        icon: event.detail.icono,
                        iconHtml: event.detail.icono_html || null,
                        width: '450px',
                        showConfirmButton: event.detail.mostrar_confirmar || true,
                        confirmButtonText: event.detail.confirmButtonText || 'Aceptar',
                        showCancelButton: event.detail.mostrar_cancelar || false,
                        cancelButtonText: event.detail.cancelButtonText || 'Cancelar',
                        reverseButtons: event.detail.reverseButtons || false,
                        customClass: {
                            icon: 'border-0',
                            confirmButton: event.detail.clase_confirm_button || '',
                            cancelButton: event.detail.clase_cancel_button || ''
                        },
                        buttonsStyling: false,
                        allowOutsideClick: false, // No permitir clics fuera del modal
                    }).then((result) => {
                        if (result.isConfirmed && event.detail.onConfirmed?.event) {
                            Livewire.dispatch(event.detail.onConfirmed.event, event.detail.onConfirmed.data || {});
                        }
                    });
                });

            });

            // window.Echo.private(`usuario.{{ auth()->id() }}`)
            // .listen('InvitacionSalaEnviada', (e) => {
            //     console.log(`Has sido invitado a la sala ${e.datos.nombreSala}`, 'Nueva invitación');
            //     Livewire.dispatch('nuevaInvitacionRecibida', { salaId: e.salaId });
            // });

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
