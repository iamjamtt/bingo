<div>
    <div class="p-5 p-sm-10 w-sm-600px">
        <div class="stepper stepper-pills stepper-column d-flex flex-column flex-xl-column flex-row-fluid" id="kt_modal_create_app_stepper">
            <div class="d-flex flex-column justify-content-center w-100">

                <div class="text-center mb-10">
                    <div class="d-flex justify-content-center flex-grow-1 flex-lg-grow-11 mb-3">
                        <a href="#">
                            <img alt="Logo" src="{{ asset('assets/media/logo_bingo.webp') }}" class="h-40px theme-light-show" />
                        </a>
                    </div>
                    <h1 class="text-gray-900 fw-bolder mb-2" style="font-size: 24px !important;">Crea tu cuenta</h1>
                    <div class="text-gray-500 fw-semibold fs-4">Crea tu cuenta y empieza a jugar con nosotros.</div>
                </div>

                <div class="d-flex flex-row justify-content-center stepper-nav px-lg-10 gap-12 mb-10">
                    <div class="stepper-item {{ $paso === 1 ? 'current' : '' }}" data-kt-stepper-element="nav">
                        <div class="stepper-wrapper flex-column">
                            <div class="stepper-icon w-40px h-40px me-0">
                                <i class="ki-outline ki-check stepper-check fs-2"></i>
                                <span class="stepper-number fs-2">1</span>
                            </div>
                            <div class="stepper-label mt-3">
                                <h3 class="stepper-title fs-5">Datos</h3>
                            </div>
                        </div>
                    </div>
                    <div class="stepper-item {{ $paso === 2 ? 'current' : '' }}" data-kt-stepper-element="nav">
                        <div class="stepper-wrapper flex-column">
                            <div class="stepper-icon w-40px h-40px me-0">
                                <i class="ki-outline ki-check stepper-check fs-2"></i>
                                <span class="stepper-number fs-2">2</span>
                            </div>
                            <div class="stepper-label mt-3">
                                <h3 class="stepper-title fs-5">Contacto</h3>
                            </div>
                        </div>
                    </div>
                    <div class="stepper-item {{ $paso === 3 ? 'current' : '' }}" data-kt-stepper-element="nav">
                        <div class="stepper-wrapper flex-column">
                            <div class="stepper-icon w-40px h-40px me-0">
                                <i class="ki-outline ki-check stepper-check fs-2"></i>
                                <span class="stepper-number fs-2">3</span>
                            </div>
                            <div class="stepper-label mt-3">
                                <h3 class="stepper-title fs-5">Usuario</h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="flex-row-fluid py-lg-5 px-lg-15">
                <form autocomplete="off" class="form" novalidate="novalidate" wire:submit.prevent="{{ $paso === 3 ? 'crearCuenta' : 'avanzarPaso' }}">
                    <div class="{{ $paso === 1 ? 'current' : '' }}" data-kt-stepper-element="content">
                        <div class="w-100">
                            <div class="fv-row mb-7 fv-plugins-icon-container">
                                <label class="required fs-6 fw-semibold mb-2">DNI</label>
                                <div class="input-group">
                                    <input
                                        type="text"
                                        class="form-control text-uppercase @if ($errors->has('dni')) is-invalid @elseif($dni) @endif"
                                        id="dni"
                                        wire:model.live="dni"
                                        placeholder="Ingresa tu DNI"
                                        maxlength="15"
                                        autocomplete="off"
                                        inputmode="numeric"
                                        oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                                    >
                                    <button
                                        type="button"
                                        class="input-group-text me-1 d-flex align-items-center text-hover-primary"
                                        data-bs-toggle="tooltip" data-bs-placement="top" title="Consultar"
                                        wire:loading.attr="disabled"
                                        wire:target="buscarDocumento"
                                        wire:click="buscarDocumento"
                                        wire:ignore
                                    >
                                        <span class="d-flex align-items-center">
                                            <i class="ki-duotone ki-magnifier fs-2" wire:loading.remove wire:target="buscarDocumento">
                                                <span class="path1"></span>
                                                <span class="path2"></span>
                                            </i>
                                            <span wire:loading wire:target="buscarDocumento">
                                                <x-spinner style="width: 20px; height: 20px;"/>
                                            </span>
                                        </span>
                                    </button>
                                </div>
                                @error('dni')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="fv-row mb-7 fv-plugins-icon-container">
                                <label class="required fs-6 fw-semibold mb-2">Nombres</label>
                                <input
                                    type="text" class="form-control text-uppercase @if ($errors->has('nombres')) is-invalid @elseif($nombres) @endif"
                                    id="nombres"
                                    wire:model.live="nombres"
                                    placeholder="Ingresa tus nombres"
                                    maxlength="100"
                                    autocomplete="off"
                                >
                                @error('nombres')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="fv-row mb-7 fv-plugins-icon-container">
                                <label class="required fs-6 fw-semibold mb-2">Apellido paterno</label>
                                <input
                                    type="text"
                                    class="form-control text-uppercase @if ($errors->has('apellidoPaterno')) is-invalid @elseif($apellidoPaterno) @endif"
                                    id="apellidoPaterno"
                                    wire:model.live="apellidoPaterno"
                                    placeholder="Ingresa tu apellido paterno"
                                    maxlength="50"
                                    autocomplete="off"
                                >
                                @error('apellidoPaterno')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="fv-row mb-7 fv-plugins-icon-container">
                                <label class="required fs-6 fw-semibold mb-2">Apellido materno</label>
                                <input
                                    type="text"
                                    class="form-control text-uppercase @if ($errors->has('apellidoMaterno')) is-invalid @elseif($apellidoMaterno) @endif"
                                    id="apellidoMaterno"
                                    wire:model.live="apellidoMaterno"
                                    placeholder="Ingresa tu apellido materno"
                                    maxlength="50"
                                    autocomplete="off"
                                >
                                @error('apellidoMaterno')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="{{ $paso === 2 ? 'current' : '' }}" data-kt-stepper-element="content">
                        <div class="w-100">
                            <div class="fv-row mb-7 fv-plugins-icon-container">
                                <label class="required fs-6 fw-semibold mb-2">Teléfono</label>
                                <input
                                    type="text"
                                    class="form-control text-uppercase @if ($errors->has('celular')) is-invalid @elseif($celular) @endif"
                                    id="celular"
                                    wire:model.live="celular"
                                    placeholder="+51"
                                    maxlength="15"
                                    autocomplete="off"
                                    inputmode="numeric"
                                    oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                                >
                                @error('celular')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="fv-row mb-7 fv-plugins-icon-container">
                                <label class="required fs-6 fw-semibold mb-2">Correo electrónico</label>
                                <input
                                    type="email"
                                    class="form-control @if ($errors->has('correo')) is-invalid @elseif($correo) @endif"
                                    id="correo"
                                    wire:model.live="correo"
                                    placeholder="ejemplo@gmail.com"
                                    maxlength="150"
                                    autocomplete="off"
                                >
                                @error('correo')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="{{ $paso === 3 ? 'current' : '' }}" data-kt-stepper-element="content">
                        <div class="w-100">
                            <div class="fv-row mb-7 fv-plugins-icon-container">
                                <label class="required fs-6 fw-semibold mb-2">Contraseña</label>
                                <input
                                    type="password"
                                    class="form-control @if ($errors->has('password')) is-invalid @elseif($password) @endif"
                                    id="password"
                                    wire:model.live="password"
                                    placeholder=""
                                    maxlength="30"
                                    autocomplete="off"
                                >
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="fv-row mb-7 fv-plugins-icon-container">
                                <label class="required fs-6 fw-semibold mb-2">Confirmar contraseña</label>
                                <input
                                    type="password"
                                    class="form-control @if ($errors->has('password_confirmation')) is-invalid @elseif($password_confirmation) @endif"
                                    id="password_confirmation"
                                    wire:model.live="password_confirmation"
                                    placeholder=""
                                    maxlength="30"
                                    autocomplete="off"
                                >
                                @error('password_confirmation')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="form-check form-check-custom form-check-sm mb-10">
                                <input class="form-check-input" type="checkbox" id="terminos" wire:model.live="terminos" />
                                <label class="form-check-label" for="terminos">
                                    Acepto los <span class="text-primary">Términos y condiciones</span>
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="d-flex justify-content-center gap-5 pt-5">
                        @if($paso > 1)
                            <button type="button" wire:click="retrocederPaso" class="btn btn-light px-12 fw-bold fs-6">
                                Atrás
                            </button>
                        @endif
                        @if($paso < 3)
                            <button type="button" wire:click="avanzarPaso" class="btn btn-primary px-12 fw-bold fs-6">
                                Continuar
                            </button>
                        @else
                            <button type="button"
                                class="btn btn-primary px-12 fw-bold fs-6"
                                @disabled($registroCompletado)
                                wire:click="crearCuenta"
                                wire:loading.attr="disabled"
                                wire:target="crearCuenta"
                            >
                                <span wire:loading.remove wire:target="crearCuenta">
                                    Crear cuenta
                                </span>
                                <span wire:loading wire:target="crearCuenta">
                                    Cargando... <x-spinner style="width: 20px; height: 20px;" />
                                </span>
                            </button>
                        @endif
                    </div>
                </form>

                <div class="text-gray-500 text-center fw-semibold fs-6 mt-10">
                    ¿Ya tienes una cuenta? <a href="{{ route('login') }}" class="link-primary">Iniciar sesión</a>
                </div>
            </div>
        </div>
    </div>
</div>

@script
    <script>

        window.addEventListener('erroresValidacion', (e) => {
            Object.keys(e.detail.validacion).forEach(function(clave) {
                $(`.${clave}`).addClass('is-invalid');
            });
        });

        window.addEventListener('redirigirLogin', () => {
            setTimeout(() => {
                window.location.href = "{{ route('login') }}";
            }, 3000); // 3 segundos
        });

    </script>
@endscript
