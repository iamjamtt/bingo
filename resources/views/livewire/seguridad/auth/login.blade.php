<div class="w-lg-500px w-100 p-5 p-lg-10">
    <form class="form w-100" wire:submit.prevent="iniciarSesion" novalidate="novalidate" autocomplete="off">
        <div class="text-center mb-11">
            <h1 class="text-gray-900 fw-bolder mb-3">
                Bienvenido
            </h1>
            <div class="text-gray-500 fw-semibold fs-6">Juega, diviértete y gana</div>
        </div>
        <div class="fv-row mb-8">
            <input
                type="text"
                placeholder="Usuario"
                id="correo"
                wire:model.live="correo"
                autocomplete="off"
                class="form-control bg-transparent @if ($errors->has('correo')) is-invalid @elseif($correo) @endif"
            />
            @error('correo')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="fv-row mb-3 fv-plugins-icon-container" data-kt-password-meter="true">
            <div class="input-group" style="margin-bottom: 0.5rem;">
                <input
                    id="contrasenha"
                    class="form-control bg-transparent @error('contrasenha') is-invalid @enderror"
                    aria-describedby="basic-addon2"
                    wire:model.live="contrasenha"
                    type="password"
                    placeholder="Contraseña"
                    name="contrasenha"
                    autocomplete="off"
                />
                <span style="cursor: pointer;" class="input-group-text" id="basic-addon2" data-kt-password-meter-control="visibility">
                    <i class="ki-outline ki-eye-slash fs-2"></i>
                    <i class="ki-outline ki-eye fs-2 d-none"></i>
                </span>
            </div>
            @error('contrasenha')
                <span class="form-text text-danger">{{ $message }}</span>
            @enderror
        </div>
        <div class="d-flex flex-stack flex-wrap gap-3 fs-base fw-semibold mb-8">
            <div></div>
            <a href="{{ route('restablecer') }}" class="link-info">¿Olvidaste tu contraseña?</a>
        </div>
        <div class="d-grid mb-10">
            <button type="submit" class="btn btn-info">
                <span class="indicator-label" wire:loading.remove wire:target="iniciarSesion">
                    Ingresar
                </span>

                <span class="indicator-progress" wire:loading wire:target="iniciarSesion">
                    Cargando...
                    <span>
                        <x-spinner style="width: 20px; height: 20px;"/>
                    </span>
                </span>
            </button>
        </div>
        <div class="text-gray-500 text-center fw-semibold fs-6">¿Aún no tienes una cuenta?
        <a href="{{ route('registro') }}" class="link-info">Regístrate</a></div>
    </form>
</div>
