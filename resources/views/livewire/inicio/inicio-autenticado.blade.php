
<div>
    <div class="p-xl-10 p-6 bg-light-light">
        <div class="col-12 mb-5">
            <div class="card border-0 mb-xl-11" style="background: radial-gradient(circle at 50% 50%, #0055F8 0%, #0C49BE 100%);">
                <div class="card-body py-0">
                    <div class="row align-items-center lh-1 h-100">
                        <div class="col-6 py-xl-10 py-8 ps-6 d-flex flex-column justify-content-center">
                            <div class="fs-5 fw-semibold text-white mb-4">Saldo disponible</div>
                            <div class="fs-3x fw-bold text-white">S/ 14.00</div>
                        </div>
                        <div class="col-6 d-flex justify-content-end align-items-center pe-6">
                            <a
                                href="{{ route('recargar.index') }}"
                                class="btn btn-sm btn-light btn-active-dark btn-text-info fw-semibold fs-5 fs-xl-4 px-10 shadow-custom"
                            >
                                Recargar
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row align-items-center h-100">
            <div class="col-6 d-flex flex-column justify-content-center">
                <div class="fs-1">
                    Salas: {{ $this->salas->whereIn('estadosala_catalogo', [App\Enums\CatalogoHijoEnum::CREADA, App\Enums\CatalogoHijoEnum::EN_CURSO])->count() }}/{{ $this->salas->count() }}
                </div>
            </div>
            <div class="col-6 d-flex justify-content-end align-items-center">
                <a
                    href="{{ route('sala.create') }}"
                    class="btn btn-outline btn-active-dark border border-2 fw-semibold fs-5 fs-xl-4 d-flex align-items-center justify-content-center"
                >
                    Crear sala
                    <i class="ki-outline ki-plus fs-1 p-0 ms-1"></i>
                </a>
            </div>
        </div>
    </div>

    <ul
        class="nav nav-stretch nav-line-tabs nav-line-tabs-2x border-bottom fs-2 fw-semibold bg-light-light"
    >
        <li class="nav-item">
            <a class="nav-link text-active-primary py-4 px-8 cursor-pointer {{ $tabActivo === 'un-ganador' ? 'active' : '' }}" wire:click="cambiarTab('un-ganador')">
                Un ganador
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link text-active-primary py-4 px-8 cursor-pointer {{ $tabActivo === 'tres-ganadores' ? 'active' : '' }}" wire:click="cambiarTab('tres-ganadores')">
                Tres ganadores
            </a>
        </li>
    </ul>

    <div class="tab-content">

        <div class="tab-pane fade {{ $tabActivo === 'un-ganador' ? 'show active' : '' }} bg-gray-200" id="un-ganador">
            <div class="overflow-auto" style="max-height: 60vh;">
                @php
                    $contador_1 = 1;
                @endphp
                @foreach ($this->salas->where('tipoganador_catalogo', App\Enums\CatalogoHijoEnum::UNICO->value) as $sala)
                    <div class="d-flex justify-content-center align-items-center bg-light-light mb-xl-3 mb-2"  wire:key="{{ $sala->id_sala }}">
                        <div class="p-xl-10 p-5 w-100">
                            <div class="row">
                                <div class="col-7 col-xl-10 d-flex flex-column justify-content-center">
                                    <div class="d-flex align-items-center mb-2">
                                        <span class="badge badge-info me-2 fs-7 fs-xl-5">Sala {{ $contador_1++ }}</span>
                                        <p class="fs-xl-4 fs-5 text-muted mb-0">
                                            ID: {{ $sala->codigo_sala }}
                                        </p>
                                    </div>
                                    <span class="fs-xl-3 fs-4 mb-2 d-flex align-items-center ">
                                        Participantes
                                        <i class="ki-solid ki-profile-user {{ count($sala->participantes) === 15 ? 'text-danger' : 'text-success' }} fs-3 ms-3 me-1"></i>
                                        <span class="{{ count($sala->participantes) === 15 ? 'text-danger' : 'text-success' }}">
                                            {{ count($sala->participantes) }}/15
                                        </span>
                                    </span>
                                    <span class="fs-xl-4 fs-5 d-flex align-items-center text-gray-500 fw-bold">
                                        Host:
                                        <span class="fw-semibold ms-2">
                                            {{ '@' . $sala->usuarioHost->nombrejuego_usuario }}
                                        </span>
                                    </span>
                                </div>
                                <div class="col-5 col-xl-2 d-flex flex-column justify-content-end align-items-center">
                                    <span class="fs-xl-5 fs-6 text-{{ $sala->estadosala_catalogo->color() }} fw-bold mb-2">
                                        Partida {{ $sala->estadosala_catalogo->descripcion() }}
                                    </span>
                                    <div class="d-flex align-items-center justify-content-center">
                                        <a
                                            class="btn btn-sm btn-icon btn-secondary btn-active-info p-7 p-xl-8"
                                            style="border-radius: 10px;"
                                        >
                                            <i class="ki-outline ki-eye fs-1 p-5"></i>
                                        </a>
                                        @if (
                                            $sala->estadosala_catalogo === App\Enums\CatalogoHijoEnum::EN_CURSO || 
                                            $sala->estadosala_catalogo === App\Enums\CatalogoHijoEnum::CREADA
                                        )
                                            <a
                                                href="{{ route('juego.index', ['id' => encriptar($sala->id_sala)]) }}"
                                                class="btn btn-sm btn-icon btn-secondary btn-active-info p-7 p-xl-8 ms-2"
                                                style="border-radius: 10px;"
                                            >
                                                <i class="ki-outline ki-plus fs-1 p-5"></i>
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach

                {{-- <div class="d-flex justify-content-center align-items-center bg-light-light mb-xl-3 mb-2">
                    <div class="p-xl-10 p-5 w-100">
                        <div class="row">
                            <div class="col-7 col-xl-10 d-flex flex-column justify-content-center">
                                <div class="d-flex align-items-center mb-2">
                                    <span class="badge badge-info me-2 fs-7 fs-xl-5">Sala 5</span>
                                    <p class="fs-xl-4 fs-5 text-muted mb-0">
                                        ID: 0000109
                                    </p>
                                </div>
                                <span class="fs-xl-3 fs-4 mb-2 d-flex align-items-center ">
                                    Participantes
                                    <i class="ki-solid ki-profile-user text-gray-600 fs-3 ms-3 me-1"></i>
                                    <span class="text-gray-600">
                                        3/15
                                    </span>
                                </span>
                                <span class="fs-xl-4 fs-5 d-flex align-items-center text-gray-500 fw-bold">
                                    Host:
                                    <span class="fw-semibold ms-2">
                                        @Jtrigueros
                                    </span>
                                </span>
                            </div>
                            <div class="col-5 col-xl-2 d-flex flex-column justify-content-end align-items-center">
                                <span class="fs-xl-5 fs-6 text-warning fw-bold mb-2">
                                    Partida en receso
                                </span>
                                <div>
                                    <a
                                        class="btn btn-sm btn-icon btn-secondary btn-active-info p-7 p-xl-8"
                                        style="border-radius: 10px;"
                                    >
                                        <i class="ki-outline ki-eye fs-1 p-5"></i>
                                    </a>
                                    <a
                                        href="{{ route('juego.index', ['id' => 1]) }}"
                                        class="btn btn-sm btn-icon btn-secondary btn-active-info p-7 p-xl-8 ms-2"
                                        style="border-radius: 10px;"
                                    >
                                        <i class="ki-outline ki-plus fs-1 p-5"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div> --}}
            </div>
        </div>

        <div class="tab-pane fade {{ $tabActivo === 'tres-ganadores' ? 'show active' : '' }}" id="tres-ganadores">
            <div class="overflow-auto" style="max-height: 60vh;">
                @foreach ($this->salas->where('tipoganador_catalogo', App\Enums\CatalogoHijoEnum::MULTIPLE->value) as $sala)

                    <div class="d-flex justify-content-center align-items-center bg-light-light mb-xl-3 mb-2"  wire:key="{{ $sala->id_sala }}">
                        <div class="p-xl-10 p-5 w-100">
                            <div class="row">
                                <div class="col-7 col-xl-10 d-flex flex-column justify-content-center">
                                    <div class="d-flex align-items-center mb-2">
                                        <span class="badge badge-info me-2 fs-7 fs-xl-5">Sala {{ $contador_1++ }}</span>
                                        <p class="fs-xl-4 fs-5 text-muted mb-0">
                                            ID: {{ $sala->codigo_sala }}
                                        </p>
                                    </div>
                                    <span class="fs-xl-3 fs-4 mb-2 d-flex align-items-center ">
                                        Participantes
                                        <i class="ki-solid ki-profile-user {{ count($sala->participantes) === 15 ? 'text-danger' : 'text-success' }} fs-3 ms-3 me-1"></i>
                                        <span class="{{ count($sala->participantes) === 15 ? 'text-danger' : 'text-success' }}">
                                            {{ count($sala->participantes) }}/15
                                        </span>
                                    </span>
                                    <span class="fs-xl-4 fs-5 d-flex align-items-center text-gray-500 fw-bold">
                                        Host:
                                        <span class="fw-semibold ms-2">
                                            {{ '@' . $sala->usuarioHost->nombrejuego_usuario }}
                                        </span>
                                    </span>
                                </div>
                                <div class="col-5 col-xl-2 d-flex flex-column justify-content-end align-items-center">
                                    <span class="fs-xl-5 fs-6 text-{{ $sala->estadosala_catalogo->color() }} fw-bold mb-2">
                                        Partida {{ $sala->estadosala_catalogo->descripcion() }}
                                    </span>
                                    <div class="d-flex align-items-center justify-content-center">
                                        <a
                                            class="btn btn-sm btn-icon btn-secondary btn-active-info p-7 p-xl-8"
                                            style="border-radius: 10px;"
                                        >
                                            <i class="ki-outline ki-eye fs-1 p-5"></i>
                                        </a>
                                        @if (
                                            $sala->estadosala_catalogo === App\Enums\CatalogoHijoEnum::EN_CURSO || 
                                            $sala->estadosala_catalogo === App\Enums\CatalogoHijoEnum::CREADA
                                        )
                                            <a
                                                href="{{ route('juego.index', ['id' => encriptar($sala->id_sala)]) }}"
                                                class="btn btn-sm btn-icon btn-secondary btn-active-info p-7 p-xl-8 ms-2"
                                                style="border-radius: 10px;"
                                            >
                                                <i class="ki-outline ki-plus fs-1 p-5"></i>
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

    </div>
</div>
