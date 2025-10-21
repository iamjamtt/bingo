<div>
    <div class="p-5 p-sm-10 w-sm-600px">
        <div class="stepper stepper-pills stepper-column d-flex flex-column flex-xl-column flex-row-fluid" id="kt_modal_create_app_stepper">
            <div class="d-flex flex-column justify-content-center w-100">
                <div class="text-center mb-10">
                    <h1 class="text-gray-900 fw-bolder mb-2" style="font-size: 24px !important;">¿Olvidaste tu contraseña?</h1>
                    <div class="text-gray-500 fw-semibold fs-4">Ingresa tu correo para restablecerla.</div>
                </div>
            </div>
            <div class="flex-row-fluid py-lg-5 px-lg-15">
                <form autocomplete="off" class="form" novalidate="novalidate" wire:submit="enviarCorreo">
                    <div class="w-100">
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
                    <div class="d-flex justify-content-center gap-5 pt-5">
                        <button type="button" 
                            class="btn btn-primary px-12 fw-bold fs-6"
                            @disabled($registroCompletado) 
                            wire:click="enviarCorreo" 
                            wire:loading.attr="disabled" 
                            wire:target="enviarCorreo"
                        >
                            <span wire:loading.remove wire:target="enviarCorreo">
                                Enviar
                            </span>
                            <span wire:loading wire:target="enviarCorreo">
                                Cargando... <x-spinner style="width: 20px; height: 20px;" />
                            </span>
                        </button>
                        <a href="{{ route('login') }}" class="btn btn-light px-12 fw-bold fs-6">
                            Cancelar
                        </a>
                    </div>
                </form>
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
            }, 5000); // 5 segundos
        });

    </script>
@endscript
