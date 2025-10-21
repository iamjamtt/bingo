<div>
    <!-- Banner animado -->
    <div class="py-xl-10 p-6 position-relative">
        <div class="row w-100">
            <div class="col-6 d-flex justify-content-start align-items-center">
                <span class="fs-xl-2 fs-5 me-3">Sala:</span>
                <button
                    type="button"
                    class="btn btn-sm btn-light btn-active-dark border border-gray-300 border-2 rounded-2 fw-semibold d-flex align-items-center justify-content-between"
                >
                    <span class="text-gray-600 fs-6 fs-xl-4">
                        000023211
                    </span>
                    <i class="ki-duotone ki-paper-clip fs-lg-1 fs-4  p-0 ms-3"></i>
                </button>
            </div>
            <div class="col-6 d-flex justify-content-end align-items-center">
                <span class="fs-xl-2 fs-5 me-2">Host:</span>
                <span class="fs-xl-2 fs-5 text-gray-500">@Jtrigueros</span>
            </div>
        </div>
    </div>

    <!-- Tarjeta "Juega ahora" -->
    <div class="px-xl-20 px-8 pb-5 d-flex justify-content-center align-items-center">
        <div class="card card-xl-stretch w-500px">
            <div class="card-body p-0">
                <div class="p-xl-10 p-7 w-100 bg-primary rounded-2">
                    <div class="d-flex align-items-center mb-6 justify-content-center">
                        <h3 class="m-0 text-warning fs-xl-1x fs-2x">FASE DE ELECCIÓN</h3>
                    </div>
                    <div class="d-flex text-center flex-column text-white mb-2 mb-xl-3 fs-4 fs-xl-3">
                        <span>
                            Tiempo restante:
                        </span>
                    </div>
                    <div class="d-flex text-center flex-column w-100 justify-content-center align-items-center">
                        <button
                            type="button"
                            class="btn btn-light btn-active-dark rounded-2 btn-text-primary fw-semibold fs-5 fs-xl-4 px-15"
                        >
                            24 segundos
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <ul
        class="nav nav-stretch nav-line-tabs nav-line-tabs-2x border-bottom fs-2 fw-semibold bg-light-light justify-content-center w-100"
        x-data="{ tab_activo: @entangle('tab_activo') }"
    >
        <li class="nav-item flex-fill text-center">
            <a class="nav-link text-active-primary py-4 px-8 cursor-pointer active d-flex justify-content-center align-items-center w-100"
                :class="{ 'active': tab_activo === 'jugar' }">
                Jugar
            </a>
        </li>
        <li class="nav-item flex-fill text-center">
            <a class="nav-link text-active-primary py-4 px-8 cursor-pointer d-flex justify-content-center align-items-center w-100"
                :class="{ 'active': tab_activo === 'chat' }">
                Chat
            </a>
        </li>
    </ul>

    <div class="tab-content">
        <div class="tab-pane fade show active bg-gray-200" id="jugar">

            <div class="d-flex justify-content-center align-items-center bg-light-light">
                <div class="p-xl-10 p-5 w-100">
                    <div class="row">
                        <div class="col-6 col-xl-10 d-flex flex-column justify-content-center">
                            <div class="d-flex align-items-center mb-2">
                                <p class="fs-xl-4 fs-5 text-gray-8 mb-0">
                                    Has elegido:
                                </p>
                            </div>
                            <span class="fs-xl-3 fs-4 d-flex align-items-center ">
                                <button
                                    type="button"
                                    class="btn btn-success btn-active-dark fw-semibold fs-5 fs-xl-4 px-5 px-lg-8"
                                >
                                    2/3 jugadas
                                </button>
                            </span>
                        </div>
                        <div class="col-6 col-xl-2 d-flex flex-column justify-content-end align-items-center">
                            <button
                                type="button"
                                class="btn btn-outline btn-active-dark border border-2 d-flex align-items-center justify-content-center"
                            >
                                <span class="fw-normal fs-6 fs-xl-4">
                                    Saldo:
                                </span>
                                <span class="fw-bold fs-6 fs-xl-4 ms-2">
                                    S/ 50.00
                                </span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="overflow-auto" style="max-height: 60vh;">
                <div class="d-flex justify-content-center align-items-center bg-light-light mb-xl-3 mb-2 mt-xl-3 mt-2">
                    <div class="px-xl-10 w-100">
                        <div class="table-responsive table-loading">
                            

                            <table class="table table-row-bordered gy-5 mb-0">
                                <thead class="bg-primary rounded-2">
                                    <tr class="fw-bold fs-4 fs-xl-3 text-gray-800 py-1 align-middle">
                                        <th class="py-2 text-white text-center">Jugador</th>
                                        <th class="col-1 py-2 text-white text-center">
                                            <x-bola.b tamanho="50"/>
                                        </th>
                                        <th class="col-1 py-2 text-white text-center">
                                            <x-bola.i tamanho="50"/>
                                        </th>
                                        <th class="col-1 py-2 text-white text-center">
                                            <x-bola.n tamanho="50"/>
                                        </th>
                                        <th class="col-1 py-2 text-white text-center">
                                            <x-bola.g tamanho="50"/>
                                        </th>
                                        <th class="col-1 py-2 text-white text-center">
                                            <x-bola.o tamanho="50"/>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        $letras = ['B', 'I', 'N', 'G', 'O'];
                                        $columnas = [];
                                        foreach ($letras as $i => $letra) {
                                            $inicio = $i * 15 + 1;
                                            $fin = $inicio + 14;
                                            $columnas[$letra] = range($inicio, $fin);
                                        }
                                    @endphp

                                    @for ($fila = 0; $fila < 15; $fila++)
                                        @php
                                            // Generar un id único para cada fila para usarlo en Alpine.js
                                            $rowId = 'row_' . $fila;
                                        @endphp
                                        <tr
                                            class="cursor-pointer text-hover-info align-middle"
                                            x-data="{ hover: false }"
                                            @mouseenter="hover = true"
                                            @mouseleave="hover = false"
                                        >
                                            <td class="text-center fs-5 fs-xl-4  ps-3">
                                                Sin seleccionar
                                            </td>
                                            @foreach ($letras as $letra)
                                                <td>
                                                    <div class="d-flex justify-content-center">
                                                        @if(isset($columnas[$letra][$fila]))
                                                        <button
                                                            type="button"
                                                            class="btn btn-sm btn-icon btn-active-info w-35px h-35px fs-3 d-flex align-items-center justify-content-center"
                                                            style="border-radius: 10px;"
                                                            :class="hover ? 'btn-info text-white' : 'btn-light-facebook'"
                                                        >
                                                            {{ $columnas[$letra][$fila] }}
                                                        </button>
                                                        @endif
                                                    </div>
                                                </td>
                                            @endforeach
                                        </tr>
                                    @endfor
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </div>

        </div>
        <div class="tab-pane fade" id="chat">
            Chat
        </div>
    </div>

</div>
