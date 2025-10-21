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
                        {{ $codigoSala }}
                    </span>
                    <i class="ki-duotone ki-paper-clip fs-lg-1 fs-4 p-0 ms-3"></i>
                </button>
            </div>
            <div class="col-6 d-flex justify-content-end align-items-center">
                <span class="fs-xl-2 fs-5 me-2">Host:</span>
                <span class="fs-xl-2 fs-5 text-gray-500">{{ '@' . $nombreHost }}</span>
            </div>
        </div>
    </div>

    <!-- Tarjeta "Juega ahora" -->
    <div class="px-xl-20 px-5 pb-5 d-flex justify-content-center align-items-center">
        <div class="card card-xl-stretch w-500px">
            <div class="card-body p-0">
                <div class="p-xl-10 p-7 w-100 bg-primary rounded-2"
                     x-data="{
                        tiempoRestante: 0,
                        tiempoObjetivo: {{ $tiempoObjetivo }},
                        contador: null,
                        tiempoAgotadoLlamado: false,
                        
                        init() {
                            this.actualizarContador();
                            this.contador = setInterval(() => {
                                this.actualizarContador();
                            }, 1000);
                        },
                        
                        actualizarContador() {
                            const ahora = Date.now();
                            const diferencia = this.tiempoObjetivo - ahora;
                            
                            if (diferencia <= 0) {
                                this.tiempoRestante = 0;
                                clearInterval(this.contador);
                                
                                // Validar que el tiempo realmente haya pasado y que no se haya llamado antes
                                if (ahora >= this.tiempoObjetivo && !this.tiempoAgotadoLlamado) {
                                    this.tiempoAgotadoLlamado = true;
                                    $wire.call('tiempoAgotado');
                                }
                            } else {
                                this.tiempoRestante = Math.floor(diferencia / 1000);
                            }
                        },
                        
                        formatearTiempo(segundos) {
                            return segundos + (segundos === 1 ? ' segundo' : ' segundos');
                        }
                     }"
                     x-init="init()">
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
                            :class="{ 'btn-danger text-white': tiempoRestante <= 10 && tiempoRestante > 0 }"
                            x-text="formatearTiempo(tiempoRestante)"
                        >
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="px-xl-20 px-5 pb-5 d-flex justify-content-center align-items-center">
        <div class="card card-xl-stretch w-500px">
            <div class="card-body p-0">
                <div class="p-xl-10 p-7 w-100 bg-white rounded-2">
                    <div class="d-flex align-items-center mb-5 justify-content-center">
                        <span class="mt-1 me-1">
                            <i class="ki-solid ki-price-tag fs-1 text-success"></i>
                        </span>
                        <span class="fw-normal fs-4 text-gray-700">
                            Cartón:
                        </span>
                        <span class="fw-bold text-primary fs-4 ms-2">
                            S/ 2.00
                        </span>
                    </div>
                    <div class="d-flex align-items-center flex-column mb-5 justify-content-center w-100">
                            <div class="d-flex justify-content-start fw-bold text-dark opacity-75 w-100 mt-auto mb-2">
                                <span class="mt-1 me-1">
                                    <i class="ki-solid ki-profile-user fs-1 text-primary"></i>
                                </span>
                                <span class="fw-normal fs-4 text-gray-800">
                                    Jugadores:
                                </span>
                                <span class="fw-bold text-dark fs-4 ms-2">
                                    {{ $cantidadJugadores }}/15
                                </span>
                            </div>
                            <div class="h-10px mx-3 w-100 bg-dark bg-opacity-25 rounded">
                                <div class="bg-dark bg-opacity-75 rounded h-10px" role="progressbar" style="width: {{ $porcentajeCantJugadores }}%;" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                    </div>
                    <div class="d-flex align-items-center flex-column justify-content-center">
                        <div class="d-flex justify-content-start fw-bold text-dark opacity-75 w-100 mt-auto mb-2">
                            <span class="mt-1 me-1">
                                <i class="ki-solid ki-award fs-1 text-warning"></i>
                            </span>
                            <span class="fw-normal fs-4 text-gray-700">
                                Premios:
                            </span>
                        </div>
                        <div class="text-center justify-content-center align-items-center">
                            <span class="badge badge-secondary fw-normal fs-5 p-3 mb-3 mx-2 rounded-pill cursor-default">
                                Primero <span class="fw-bold text-dark ms-5">S/ 15.00</span>
                            </span>
                            @if ($tipoGanador === App\Enums\CatalogoHijoEnum::MULTIPLE->value)
                                <span class="badge badge-secondary fw-normal fs-5 p-3 mb-3 mx-2 rounded-pill cursor-default">
                                    Segundo <span class="fw-bold text-dark ms-5">S/ 10.00</span>
                                </span>
                                <span class="badge badge-secondary fw-normal fs-5 p-3 mb-3 mx-2 rounded-pill cursor-default">
                                    Tercero <span class="fw-bold text-dark ms-5">S/ 5.00</span>
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <ul
        class="nav nav-stretch nav-line-tabs nav-line-tabs-2x border-bottom fs-2 fw-semibold bg-light-light justify-content-center w-100"
    >
        <li class="nav-item flex-fill text-center">
            <a class="nav-link text-active-primary py-4 px-8 cursor-pointer {{ $tabActivo === 'jugar' ? 'active' : '' }} d-flex justify-content-center align-items-center w-100"
                wire:click="cambiarTab('jugar')"
            >
                Jugar
            </a>
        </li>
        <li class="nav-item flex-fill text-center">
            <a class="nav-link text-active-primary py-4 px-8 cursor-pointer {{ $tabActivo === 'chat' ? 'active' : '' }} d-flex justify-content-center align-items-center w-100"
                wire:click="cambiarTab('chat')"
            >
                Chat
            </a>
        </li>
    </ul>

    <div class="tab-content">
        <div class="tab-pane fade {{ $tabActivo === 'jugar' ? 'show active' : '' }} bg-gray-200" id="jugar">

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
                                    class="btn btn-primary btn-active-dark fw-semibold fs-5 fs-xl-4 px-5 px-lg-8"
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
                                        <th class="col-1 py-2 px-0 text-white text-center">
                                            <x-bola.b tamanho="50"/>
                                        </th>
                                        <th class="col-1 py-2 px-0 text-white text-center">
                                            <x-bola.i tamanho="50"/>
                                        </th>
                                        <th class="col-1 py-2 px-0 text-white text-center">
                                            <x-bola.n tamanho="50"/>
                                        </th>
                                        <th class="col-1 py-2 px-0 text-white text-center">
                                            <x-bola.g tamanho="50"/>
                                        </th>
                                        <th class="col-1 py-2 px-0 text-white text-center">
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
        <div class="tab-pane fade {{ $tabActivo === 'chat' ? 'show active' : '' }}" id="chat">
            
            <div class="card rounded-0" id="kt_chat_messenger">
                <!--begin::Card body-->
                <div class="card-body rounded-0" id="kt_chat_messenger_body">
                    <!--begin::Messages-->
                    <div class="scroll-y me-n5 pe-5 h-300px h-lg-auto" data-kt-element="messages" data-kt-scroll="true" data-kt-scroll-activate="{default: false, lg: true}" data-kt-scroll-max-height="auto" data-kt-scroll-dependencies="#kt_header, #kt_app_header, #kt_app_toolbar, #kt_toolbar, #kt_footer, #kt_app_footer, #kt_chat_messenger_header, #kt_chat_messenger_footer" data-kt-scroll-wrappers="#kt_content, #kt_app_content, #kt_chat_messenger_body" data-kt-scroll-offset="5px" style="max-height: 392px;">
                        <!--begin::Message(in)-->
                        <div class="d-flex justify-content-start mb-10 ">
                            <!--begin::Wrapper-->
                            <div class="d-flex flex-column align-items-start">
                            <!--begin::User-->
                            <div class="d-flex align-items-center mb-2">
                                <!--begin::Avatar-->
                                <div class="symbol  symbol-35px symbol-circle "><img alt="Pic" src="/metronic8/demo43/assets/media/avatars/300-25.jpg"></div>
                                <!--end::Avatar-->
                                <!--begin::Details-->
                                <div class="ms-3">
                                    <a href="#" class="fs-5 fw-bold text-gray-900 text-hover-primary me-1">Brian Cox</a>
                                    <span class="text-muted fs-7 mb-1">1 Hour</span>
                                </div>
                                <!--end::Details-->
                            </div>
                            <!--end::User-->
                            <!--begin::Text-->
                            <div class="p-5 rounded bg-light-info text-gray-900 fw-semibold mw-lg-400px text-start" data-kt-element="message-text">
                                Ok, Understood!            
                            </div>
                            <!--end::Text-->
                            </div>
                            <!--end::Wrapper-->
                        </div>
                        <!--end::Message(in)-->
                        <!--begin::Message(out)-->
                        <div class="d-flex justify-content-end mb-10 ">
                            <!--begin::Wrapper-->
                            <div class="d-flex flex-column align-items-end">
                            <!--begin::User-->
                            <div class="d-flex align-items-center mb-2">
                                <!--begin::Details-->
                                <div class="me-3">
                                    <span class="text-muted fs-7 mb-1">2 Hours</span>
                                    <a href="#" class="fs-5 fw-bold text-gray-900 text-hover-primary ms-1">You</a>  
                                </div>
                                <!--end::Details-->
                                <!--begin::Avatar-->
                                <div class="symbol  symbol-35px symbol-circle "><img alt="Pic" src="/metronic8/demo43/assets/media/avatars/300-1.jpg"></div>
                                <!--end::Avatar-->                 
                            </div>
                            <!--end::User-->
                            <!--begin::Text-->
                            <div class="p-5 rounded bg-light-primary text-gray-900 fw-semibold mw-lg-400px text-end" data-kt-element="message-text">
                                You’ll receive notifications for all issues, pull requests!            
                            </div>
                            <!--end::Text-->
                            </div>
                            <!--end::Wrapper-->
                        </div>
                        <!--end::Message(out)-->
                        <!--begin::Message(in)-->
                        <div class="d-flex justify-content-start mb-10 ">
                            <!--begin::Wrapper-->
                            <div class="d-flex flex-column align-items-start">
                            <!--begin::User-->
                            <div class="d-flex align-items-center mb-2">
                                <!--begin::Avatar-->
                                <div class="symbol  symbol-35px symbol-circle "><img alt="Pic" src="/metronic8/demo43/assets/media/avatars/300-25.jpg"></div>
                                <!--end::Avatar-->
                                <!--begin::Details-->
                                <div class="ms-3">
                                    <a href="#" class="fs-5 fw-bold text-gray-900 text-hover-primary me-1">Brian Cox</a>
                                    <span class="text-muted fs-7 mb-1">3 Hours</span>
                                </div>
                                <!--end::Details-->
                            </div>
                            <!--end::User-->
                            <!--begin::Text-->
                            <div class="p-5 rounded bg-light-info text-gray-900 fw-semibold mw-lg-400px text-start" data-kt-element="message-text">
                                You can unwatch this repository immediately by clicking here: <a href="https://keenthemes.com">Keenthemes.com</a>            
                            </div>
                            <!--end::Text-->
                            </div>
                            <!--end::Wrapper-->
                        </div>
                        <!--end::Message(in)-->
                        <!--begin::Message(out)-->
                        <div class="d-flex justify-content-end mb-10 ">
                            <!--begin::Wrapper-->
                            <div class="d-flex flex-column align-items-end">
                            <!--begin::User-->
                            <div class="d-flex align-items-center mb-2">
                                <!--begin::Details-->
                                <div class="me-3">
                                    <span class="text-muted fs-7 mb-1">4 Hours</span>
                                    <a href="#" class="fs-5 fw-bold text-gray-900 text-hover-primary ms-1">You</a>  
                                </div>
                                <!--end::Details-->
                                <!--begin::Avatar-->
                                <div class="symbol  symbol-35px symbol-circle "><img alt="Pic" src="/metronic8/demo43/assets/media/avatars/300-1.jpg"></div>
                                <!--end::Avatar-->                 
                            </div>
                            <!--end::User-->
                            <!--begin::Text-->
                            <div class="p-5 rounded bg-light-primary text-gray-900 fw-semibold mw-lg-400px text-end" data-kt-element="message-text">
                                Most purchased Business courses during this sale!            
                            </div>
                            <!--end::Text-->
                            </div>
                            <!--end::Wrapper-->
                        </div>
                        <!--end::Message(out)-->
                        <!--begin::Message(in)-->
                        <div class="d-flex justify-content-start mb-10 ">
                            <!--begin::Wrapper-->
                            <div class="d-flex flex-column align-items-start">
                            <!--begin::User-->
                            <div class="d-flex align-items-center mb-2">
                                <!--begin::Avatar-->
                                <div class="symbol  symbol-35px symbol-circle "><img alt="Pic" src="/metronic8/demo43/assets/media/avatars/300-25.jpg"></div>
                                <!--end::Avatar-->
                                <!--begin::Details-->
                                <div class="ms-3">
                                    <a href="#" class="fs-5 fw-bold text-gray-900 text-hover-primary me-1">Brian Cox</a>
                                    <span class="text-muted fs-7 mb-1">5 Hours</span>
                                </div>
                                <!--end::Details-->
                            </div>
                            <!--end::User-->
                            <!--begin::Text-->
                            <div class="p-5 rounded bg-light-info text-gray-900 fw-semibold mw-lg-400px text-start" data-kt-element="message-text">
                                Company BBQ to celebrate the last quater achievements and goals. Food and drinks provided            
                            </div>
                            <!--end::Text-->
                            </div>
                            <!--end::Wrapper-->
                        </div>
                        <!--end::Message(in)-->
                        <!--begin::Message(template for out)-->
                        <div class="d-flex justify-content-end mb-10 d-none" data-kt-element="template-out">
                            <!--begin::Wrapper-->
                            <div class="d-flex flex-column align-items-end">
                            <!--begin::User-->
                            <div class="d-flex align-items-center mb-2">
                                <!--begin::Details-->
                                <div class="me-3">
                                    <span class="text-muted fs-7 mb-1">Just now</span>
                                    <a href="#" class="fs-5 fw-bold text-gray-900 text-hover-primary ms-1">You</a>  
                                </div>
                                <!--end::Details-->
                                <!--begin::Avatar-->
                                <div class="symbol  symbol-35px symbol-circle "><img alt="Pic" src="/metronic8/demo43/assets/media/avatars/300-1.jpg"></div>
                                <!--end::Avatar-->                 
                            </div>
                            <!--end::User-->
                            <!--begin::Text-->
                            <div class="p-5 rounded bg-light-primary text-gray-900 fw-semibold mw-lg-400px text-end" data-kt-element="message-text">
                            </div>
                            <!--end::Text-->
                            </div>
                            <!--end::Wrapper-->
                        </div>
                        <!--end::Message(template for out)-->
                        <!--begin::Message(template for in)-->
                        <div class="d-flex justify-content-start mb-10 d-none" data-kt-element="template-in">
                            <!--begin::Wrapper-->
                            <div class="d-flex flex-column align-items-start">
                            <!--begin::User-->
                            <div class="d-flex align-items-center mb-2">
                                <!--begin::Avatar-->
                                <div class="symbol  symbol-35px symbol-circle "><img alt="Pic" src="/metronic8/demo43/assets/media/avatars/300-25.jpg"></div>
                                <!--end::Avatar-->
                                <!--begin::Details-->
                                <div class="ms-3">
                                    <a href="#" class="fs-5 fw-bold text-gray-900 text-hover-primary me-1">Brian Cox</a>
                                    <span class="text-muted fs-7 mb-1">Just now</span>
                                </div>
                                <!--end::Details-->
                            </div>
                            <!--end::User-->
                            <!--begin::Text-->
                            <div class="p-5 rounded bg-light-info text-gray-900 fw-semibold mw-lg-400px text-start" data-kt-element="message-text">
                                Right before vacation season we have the next Big Deal for you.            
                            </div>
                            <!--end::Text-->
                            </div>
                            <!--end::Wrapper-->
                        </div>
                        <!--end::Message(template for in)-->
                        <div class="d-flex justify-content-end mb-10" data-kt-element="template-out">
                            <!--begin::Wrapper-->
                            <div class="d-flex flex-column align-items-end">
                            <!--begin::User-->
                            <div class="d-flex align-items-center mb-2">
                                <!--begin::Details-->
                                <div class="me-3">
                                    <span class="text-muted fs-7 mb-1">Just now</span>
                                    <a href="#" class="fs-5 fw-bold text-gray-900 text-hover-primary ms-1">You</a>  
                                </div>
                                <!--end::Details-->
                                <!--begin::Avatar-->
                                <div class="symbol  symbol-35px symbol-circle "><img alt="Pic" src="/metronic8/demo43/assets/media/avatars/300-1.jpg"></div>
                                <!--end::Avatar-->                 
                            </div>
                            <!--end::User-->
                            <!--begin::Text-->
                            <div class="p-5 rounded bg-light-primary text-gray-900 fw-semibold mw-lg-400px text-end" data-kt-element="message-text">hola</div>
                            <!--end::Text-->
                            </div>
                            <!--end::Wrapper-->
                        </div>
                        <div class="d-flex justify-content-start mb-10" data-kt-element="template-in">
                            <!--begin::Wrapper-->
                            <div class="d-flex flex-column align-items-start">
                            <!--begin::User-->
                            <div class="d-flex align-items-center mb-2">
                                <!--begin::Avatar-->
                                <div class="symbol  symbol-35px symbol-circle "><img alt="Pic" src="/metronic8/demo43/assets/media/avatars/300-25.jpg"></div>
                                <!--end::Avatar-->
                                <!--begin::Details-->
                                <div class="ms-3">
                                    <a href="#" class="fs-5 fw-bold text-gray-900 text-hover-primary me-1">Brian Cox</a>
                                    <span class="text-muted fs-7 mb-1">Just now</span>
                                </div>
                                <!--end::Details-->
                            </div>
                            <!--end::User-->
                            <!--begin::Text-->
                            <div class="p-5 rounded bg-light-info text-gray-900 fw-semibold mw-lg-400px text-start" data-kt-element="message-text">Thank you for your awesome support!</div>
                            <!--end::Text-->
                            </div>
                            <!--end::Wrapper-->
                        </div>
                        <div class="d-flex justify-content-end mb-10" data-kt-element="template-out">
                            <!--begin::Wrapper-->
                            <div class="d-flex flex-column align-items-end">
                            <!--begin::User-->
                            <div class="d-flex align-items-center mb-2">
                                <!--begin::Details-->
                                <div class="me-3">
                                    <span class="text-muted fs-7 mb-1">Just now</span>
                                    <a href="#" class="fs-5 fw-bold text-gray-900 text-hover-primary ms-1">You</a>  
                                </div>
                                <!--end::Details-->
                                <!--begin::Avatar-->
                                <div class="symbol  symbol-35px symbol-circle "><img alt="Pic" src="/metronic8/demo43/assets/media/avatars/300-1.jpg"></div>
                                <!--end::Avatar-->                 
                            </div>
                            <!--end::User-->
                            <!--begin::Text-->
                            <div class="p-5 rounded bg-light-primary text-gray-900 fw-semibold mw-lg-400px text-end" data-kt-element="message-text">holas </div>
                            <!--end::Text-->
                            </div>
                            <!--end::Wrapper-->
                        </div>
                        <div class="d-flex justify-content-start mb-10" data-kt-element="template-in">
                            <!--begin::Wrapper-->
                            <div class="d-flex flex-column align-items-start">
                            <!--begin::User-->
                            <div class="d-flex align-items-center mb-2">
                                <!--begin::Avatar-->
                                <div class="symbol  symbol-35px symbol-circle "><img alt="Pic" src="/metronic8/demo43/assets/media/avatars/300-25.jpg"></div>
                                <!--end::Avatar-->
                                <!--begin::Details-->
                                <div class="ms-3">
                                    <a href="#" class="fs-5 fw-bold text-gray-900 text-hover-primary me-1">Brian Cox</a>
                                    <span class="text-muted fs-7 mb-1">Just now</span>
                                </div>
                                <!--end::Details-->
                            </div>
                            <!--end::User-->
                            <!--begin::Text-->
                            <div class="p-5 rounded bg-light-info text-gray-900 fw-semibold mw-lg-400px text-start" data-kt-element="message-text">Thank you for your awesome support!</div>
                            <!--end::Text-->
                            </div>
                            <!--end::Wrapper-->
                        </div>
                        <div class="d-flex justify-content-end mb-10" data-kt-element="template-out">
                            <!--begin::Wrapper-->
                            <div class="d-flex flex-column align-items-end">
                            <!--begin::User-->
                            <div class="d-flex align-items-center mb-2">
                                <!--begin::Details-->
                                <div class="me-3">
                                    <span class="text-muted fs-7 mb-1">Just now</span>
                                    <a href="#" class="fs-5 fw-bold text-gray-900 text-hover-primary ms-1">You</a>  
                                </div>
                                <!--end::Details-->
                                <!--begin::Avatar-->
                                <div class="symbol  symbol-35px symbol-circle "><img alt="Pic" src="/metronic8/demo43/assets/media/avatars/300-1.jpg"></div>
                                <!--end::Avatar-->                 
                            </div>
                            <!--end::User-->
                            <!--begin::Text-->
                            <div class="p-5 rounded bg-light-primary text-gray-900 fw-semibold mw-lg-400px text-end" data-kt-element="message-text">hola como estas</div>
                            <!--end::Text-->
                            </div>
                            <!--end::Wrapper-->
                        </div>
                        <div class="d-flex justify-content-start mb-10" data-kt-element="template-in">
                            <!--begin::Wrapper-->
                            <div class="d-flex flex-column align-items-start">
                            <!--begin::User-->
                            <div class="d-flex align-items-center mb-2">
                                <!--begin::Avatar-->
                                <div class="symbol  symbol-35px symbol-circle "><img alt="Pic" src="/metronic8/demo43/assets/media/avatars/300-25.jpg"></div>
                                <!--end::Avatar-->
                                <!--begin::Details-->
                                <div class="ms-3">
                                    <a href="#" class="fs-5 fw-bold text-gray-900 text-hover-primary me-1">Brian Cox</a>
                                    <span class="text-muted fs-7 mb-1">Just now</span>
                                </div>
                                <!--end::Details-->
                            </div>
                            <!--end::User-->
                            <!--begin::Text-->
                            <div class="p-5 rounded bg-light-info text-gray-900 fw-semibold mw-lg-400px text-start" data-kt-element="message-text">Thank you for your awesome support!</div>
                            <!--end::Text-->
                            </div>
                            <!--end::Wrapper-->
                        </div>
                    </div>
                    <!--end::Messages-->
                </div>
                <!--end::Card body-->
                <div class="card-footer pt-4" id="kt_chat_messenger_footer">
                    <textarea class="form-control form-control-flush mb-3" rows="1" data-kt-element="input" placeholder="Type a message" style="height: 15px;">            
                                    </textarea>
                    <div class="d-flex flex-stack justify-content-end">
                        <button class="btn btn-primary" type="button" data-kt-element="send">Enviar</button>
                    </div>
                </div>
            </div>

        </div>
    </div>

</div>
