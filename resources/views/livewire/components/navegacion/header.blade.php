<div id="kt_app_header" class="app-header" data-kt-sticky="true" data-kt-sticky-activate="{default: false, lg: true}" data-kt-sticky-name="app-header-sticky" data-kt-sticky-offset="{default: false, lg: '300px'}">
    <div
        class="app-container container-xxl d-flex align-items-stretch justify-content-between"
        id="kt_app_header_container"
        x-data="{ isLogged: @entangle('isLogged') }"
    >

        <div
            class="d-flex align-items-center d-lg-none ms-n2 me-2"
            title="Show sidebar menu"
        >
            <div
                class="btn btn-icon btn-active-color-primary w-35px h-35px"
                id="kt_app_header_menu_toggle"
                x-show="isLogged"
                x-cloak
            >
                <i class="ki-outline ki-abstract-14 fs-2"></i>
            </div>
        </div>

        <div class="d-flex align-items-center flex-grow-1 flex-lg-grow-1 me-lg-13">
            <a href="{{ route('inicio') }}">
                <img alt="Logo" src="{{ asset('assets/media/logo_bingo.webp') }}" class="h-30px h-lg-50px theme-light-show" />
                <img alt="Logo" src="{{ asset('assets/media/logos/demo43-dark.svg') }}" class="h-20px h-lg-30px theme-dark-show" />
            </a>
        </div>

        <div class="d-flex align-items-stretch justify-content-between flex-lg-grow-1" id="kt_app_header_wrapper">
            <div
                class="d-flex align-items-stretch"
                id="kt_app_header_menu_wrapper"
            >
                <div
                    class="app-header-menu app-header-mobile-drawer align-items-stretch"
                    data-kt-drawer="true"
                    data-kt-drawer-name="app-header-menu"
                    data-kt-drawer-activate="{default: true, lg: false}"
                    data-kt-drawer-overlay="true"
                    data-kt-drawer-width="{default:'200px', '300px': '250px'}"
                    data-kt-drawer-direction="start"
                    data-kt-drawer-toggle="#kt_app_header_menu_toggle"
                    data-kt-swapper="true"
                    data-kt-swapper-mode="prepend"
                    data-kt-swapper-parent="{default: '#kt_app_body', lg: '#kt_app_header_menu_wrapper'}"
                >
                    <div
                        class="menu menu-rounded menu-column menu-lg-row menu-active-bg menu-title-gray-600 menu-state-gray-900 menu-arrow-gray-500 fw-semibold fw-semibold fs-6 align-items-stretch my-5 my-lg-0 px-2 px-lg-0"
                        id="#kt_app_header_menu"
                        data-kt-menu="true"
                        x-show="isLogged"
                        x-cloak
                    >

                        <div
                            data-kt-menu-trigger="{default: 'click', lg: 'hover'}"
                            data-kt-menu-placement="bottom-start"
                            data-kt-menu-offset="-220,0"
                            class="menu-item {{ request()->routeIs('inicio') ? 'here show' : '' }}"
                        >
                            <a
                                href="{{ route('inicio') }}"
                                class="menu-link"
                            >
                                <span class="menu-icon">
                                    <i class="ki-outline ki-graph-3"></i>
                                </span>
                                <span class="menu-title">Inicio</span>
                                <span class="menu-arrow d-lg-none"></span>
                            </a>
                        </div>

                        <div
                            data-kt-menu-trigger="{default: 'click', lg: 'hover'}"
                            data-kt-menu-placement="bottom-start"
                            data-kt-menu-offset="22,0"
                            class="menu-item"
                        >
                            <span class="menu-link">
                                <span class="menu-icon">
                                    <i class="ki-outline ki-setting-2"></i>
                                </span>
                                <span class="menu-title">Ayuda</span>
                                <span class="menu-arrow d-lg-none"></span>
                            </span>
                        </div>

                    </div>
                </div>
            </div>

            <div class="app-navbar flex-shrink-0">
                <!-- Verificar que existe un usuario logeado -->
                @if (Auth::check())
                    <div
                        class="app-navbar-item"
                        id="kt_header_user_menu_toggle"
                        x-show="isLogged"
                        x-cloak
                    >
                        <div class="d-flex align-items-center border border-dashed border-gray-300 rounded p-2" data-kt-menu-trigger="{default: 'click', lg: 'hover'}" data-kt-menu-attach="parent" data-kt-menu-placement="bottom-end">
                            <div class="cursor-pointer symbol me-3 symbol-35px symbol-lg-45px">
                                <img class="" src="{{ asset('assets/media/avatars/300-11.jpg') }}" alt="user" />
                            </div>
                            <div class="me-4">
                                <a href="#" class="text-gray-900 text-hover-primary fs-6 fw-bold">{{ '@' . Auth::user()->nombrejuego_usuario }}</a>
                            </div>
                            <i class="ki-outline ki-down fs-2 text-gray-500 pt-1"></i>
                        </div>
                        <div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-800 menu-state-bg menu-state-color fw-semibold py-4 fs-6 w-275px" data-kt-menu="true">
                            <div class="menu-item px-3">
                                <div class="menu-content d-flex align-items-center px-3">
                                    <div class="symbol symbol-50px me-5">
                                        <img alt="Logo" src="{{ asset('assets/media/avatars/300-11.jpg') }}" />
                                    </div>
                                    <div class="d-flex flex-column">
                                        <div class="fw-bold d-flex align-items-center fs-5">{{ '@' . Auth::user()->nombrejuego_usuario }}
                                        <span class="badge badge-light-success fw-bold fs-8 px-2 py-1 ms-2">Jugador</span></div>
                                    </div>
                                </div>
                            </div>

                            <div class="separator my-2"></div>

                            <div class="menu-item px-5">
                                <a href="#" class="menu-link px-5">Mi Perfil</a>
                            </div>

                            <div class="separator my-2"></div>

                            <div class="menu-item px-5" data-kt-menu-trigger="{default: 'click', lg: 'hover'}" data-kt-menu-placement="left-start" data-kt-menu-offset="-15px, 0">
                                <a href="#" class="menu-link px-5">
                                    <span class="menu-title position-relative">Modo
                                    <span class="ms-5 position-absolute translate-middle-y top-50 end-0">
                                        <i class="ki-outline ki-night-day theme-light-show fs-2"></i>
                                        <i class="ki-outline ki-moon theme-dark-show fs-2"></i>
                                    </span></span>
                                </a>
                                <div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-title-gray-700 menu-icon-gray-500 menu-active-bg menu-state-color fw-semibold py-4 fs-base w-150px" data-kt-menu="true" data-kt-element="theme-mode-menu">
                                    <div class="menu-item px-3 my-0">
                                        <a href="#" class="menu-link px-3 py-2" data-kt-element="mode" data-kt-value="light">
                                            <span class="menu-icon" data-kt-element="icon">
                                                <i class="ki-outline ki-night-day fs-2"></i>
                                            </span>
                                            <span class="menu-title">Claro</span>
                                        </a>
                                    </div>
                                    <div class="menu-item px-3 my-0">
                                        <a href="#" class="menu-link px-3 py-2" data-kt-element="mode" data-kt-value="dark">
                                            <span class="menu-icon" data-kt-element="icon">
                                                <i class="ki-outline ki-moon fs-2"></i>
                                            </span>
                                            <span class="menu-title">Oscuro</span>
                                        </a>
                                    </div>
                                    <div class="menu-item px-3 my-0">
                                        <a href="#" class="menu-link px-3 py-2" data-kt-element="mode" data-kt-value="system">
                                            <span class="menu-icon" data-kt-element="icon">
                                                <i class="ki-outline ki-screen fs-2"></i>
                                            </span>
                                            <span class="menu-title">Sistema</span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class="menu-item px-5 my-1">
                                <a href="#" class="menu-link px-5">Configuración</a>
                            </div>
                            <div class="menu-item px-5">
                                <a href="{{ route('logout') }}" class="menu-link px-5">Cerrar sesión</a>
                            </div>
                        </div>
                    </div>
                @endif
                
                <div
                    class="app-navbar-item"
                    id="kt_header_user_menu_toggle"
                    x-show="!isLogged"
                    x-cloak
                >
                    <a
                        href="{{ route('registro') }}"
                        class="btn btn-dark fw-semibold fs-5 fs-xl-4 me-2 shadow-custom"
                    >
                        Registrarse
                    </a>
                    <a
                        href="{{ route('login') }}"
                        class="btn btn-light btn-active-info fw-semibold fs-5 fs-xl-4 shadow-custom"
                    >
                        Acceder
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
