<div>
    <div class="p-xl-10 p-6 d-flex flex-sm-center justify-content-center flex-column flex-row-fluid container-xxl bg-light-light">

            {{-- Paso 1: Configuración --}}
            @if ($step === 1)
                <div class="p-4 w-sm-450px">
                    <div class="d-flex flex-column flex-xl-column flex-row-fluid">
                        <h1 class="fw-bold text-primary mb-13">Configuración de la partida</h1>

                        {{-- Rondas --}}
                        <div class="mb-8 d-flex flex-wrap align-items-center">
                            <label class="fw-semibold fs-3">Rondas:</label>
                            <div class="d-flex gap-2 ms-6">
                                @foreach ([3, 5, 7] as $valor)
                                    <button wire:click="seleccionarRondas({{ $valor }})"
                                        class="btn rounded-pill w-40px h-40px p-0 {{ $rondas === $valor ? 'btn-dark' : 'btn-light-dark' }}">
                                        {{ $valor }}
                                    </button>
                                @endforeach
                            </div>
                        </div>

                        {{-- Límite de jugadas --}}
                        <div class="mb-8 d-flex flex-wrap align-items-center">
                            <label class="fw-semibold fs-3">Límite de jugadas:</label>
                            <div class="d-flex gap-2 ms-6">
                                @foreach ([1, 3, 5] as $valor)
                                    <button wire:click="seleccionarLimiteJugadas({{ $valor }})"
                                        class="btn rounded-pill w-40px h-40px p-0 {{ $limiteJugadas === $valor ? 'btn-primary' : 'btn-light-primary' }}">
                                        {{ $valor }}
                                    </button>
                                @endforeach
                            </div>
                        </div>

                        {{-- Ganadores --}}
                        <div class="mb-8">
                            <label class="fw-semibold fs-3">Ganadores:</label>
                            <div class="d-flex gap-2 mt-5">
                                <button wire:click="seleccionarGanadores(1)"
                                    class="btn rounded-pill {{ $ganadores === 1 ? 'btn-primary' : 'btn-light-secondary' }}">
                                    Un ganador
                                </button>
                                <button wire:click="seleccionarGanadores(3)"
                                    class="btn rounded-pill {{ $ganadores === 3 ? 'btn-primary' : 'btn-light-secondary' }}">
                                    Tres ganadores
                                </button>
                            </div>
                        </div>

                        {{-- Botón siguiente --}}
                        <div class="d-grid mt-20">
                            <button wire:click="siguientePaso" class="btn btn-primary rounded-pill">
                                Invitar amigos
                            </button>
                        </div>
                    </div>
                </div>
            @endif

            {{-- Paso 2: Invitar amigos --}}
            @if ($step === 2)
                <div class="p-4 w-sm-450px">
                    <div class="d-flex flex-column flex-xl-column flex-row-fluid">
                        <h1 class="fw-bold text-primary mb-13">Invitar amigos</h1>

                        {{-- Participantes --}}
                        <label class="fw-semibold mb-2">Participantes <i class="bi bi-people"></i> {{ count($participantes) }}/15</label>
                        <div class="d-flex flex-column gap-2">
                            @foreach ($participantes as $p)
                                <div class="card card-bordered">
                                    <div class="card-header justify-content-start ribbon ribbon-start align-items-center bg-{{ $p['color'] }} text-white rounded" style="min-height: 60px !important;">
                                        <div class="ribbon-label bg-success">{{ strtoupper(substr($p['nombre'], 1, 2)) }}</div>
                                        <div class="ms-5">
                                            <div>{{ $p['nombre'] }}</div>
                                            @if ($p['rol'])
                                                <small>{{ $p['rol'] }}</small>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endforeach

                            {{-- Espacios vacíos para invitar --}}
                            @for ($i = count($participantes); $i < 10; $i++)
                                <button 
                                    class="btn btn-light-secondary rounded-pill"
                                    x-data="{ cargando: false }"
                                    @click="cargando = true; $dispatch('cargarModalInvitarAmigos');"
                                    @cargando.window="cargando = false"
                                    :disabled="cargando"
                                >
                                    <i class="ki-outline ki-plus fs-2 p-2"></i>
                                </button>
                            @endfor
                        </div>

                        {{-- Botón Crear sala --}}
                        <div class="d-grid mt-20">
                            <button
                                type="button"
                                class="btn btn-primary rounded-pill"
                                @disabled($registroCompletado) 
                                wire:click="crearSala"
                                wire:loading.attr="disabled"
                                wire:target="crearSala"
                            >
                                <span wire:loading.remove wire:target="crearSala">
                                    Crear sala
                                </span>
                                <span wire:loading wire:target="crearSala">
                                    Cargando... <x-spinner style="width: 20px; height: 20px;" />
                                </span>
                            </button>
                        </div>
                    </div>
                </div>
            @endif

    </div>

    @include('livewire.sala.modal-invitado-sala')  
</div>

@script
<script>

    window.addEventListener('erroresValidacion', (e) => {
        Object.keys(e.detail.validacion).forEach(function(clave) {
            $('.'+clave).addClass('is-invalid');
        });
    });

    window.addEventListener('redirigirJuego', (event) => {
        setTimeout(() => {
            window.location.href = event.detail.url;
        }, 3000);
    });

</script>
@endscript