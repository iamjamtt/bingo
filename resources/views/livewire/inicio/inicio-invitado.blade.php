<div class="pt-10 bg-light-light">
    <!-- Banner animado -->
    <div
        x-data="bannerSlider()"
        x-init="init()"
        class="py-xl-10 px-xl-50 p-5 position-relative"
        style="background: url('{{ asset('/assets/media/banners/fondo_banner.webp') }}') right center no-repeat, #CD0C3D; background-size: auto 100%, cover; transition: background 0.5s;"
        x-bind:style="`background: url('{{ asset('/assets/media/banners/fondo_banner.webp') }}') right center no-repeat, ${current.bg}; background-size: auto 100%, cover; transition: background 0.5s;`"
    >
        <div class="d-flex align-items-center h-100px position-relative">
            <div
                class="d-flex flex-column flex-grow-1 py-2 py-lg-13 cursor-default text-white"
            >
                <span class="fw-semibold fs-2x fs-xl-1" x-text="current.title"></span>
                <span class="fw-bold fs-2x fs-xl-2x" x-text="current.subtitle"></span>
                <span class="fw-bold text-gray-400 fs-5 fs-xl-4 d-flex align-items-center mt-2" style="opacity: 0.6;">
                    <span x-text="current.desc"></span>
                </span>
            </div>
            <img
                :src="current.img"
                alt=""
                class="align-self-center h-xl-225px pb-10 position-absolute"
                style="right: -20px; height: 190px;"
            >
        </div>
    </div>

    <!-- Tarjeta "Juega ahora" -->
    <div class="px-xl-20 px-8 py-10 d-flex justify-content-center align-items-center bg-light-light">
        <div class="card card-xl-stretch w-500px">
            <div class="card-body p-0">
                <div class="p-xl-10 p-7 card-rounded w-100 bg-primary">
                <div class="d-flex align-items-center mb-6 justify-content-center">
                    <h3 class="m-0 text-white fw-semibold fs-xl-2x fs-3x">Juega ahora</h3>
                </div>
                <div class="d-flex text-center flex-column text-white px-xl-15 px-10 mb-5">
                    <a
                        href="{{ route('inicio') }}"
                        class="btn btn-light btn-active-info fw-semibold fs-5 fs-xl-4 shadow-custom"
                    >
                        Únete
                    </a>
                </div>
                <div class="d-flex text-center flex-column text-white px-xl-15 px-10 mb-5">
                    <span class="fs-4">ó</span>
                </div>
                <div class="d-flex text-center flex-column text-white px-xl-15 px-10 mb-3">
                    <a
                        href="{{ route('sala.create') }}"
                        class="btn btn-dark fw-semibold fs-5 fs-xl-4 shadow-custom"
                    >
                        Crea una sala
                    </a>
                </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Descripción 1 -->
    <div class="px-xl-50 px-8 py-xl-5 py-10 d-flex justify-content-start align-items-center bg-gray-200">
        <div class="p-xl-10 p-5 position-relative w-100">
            <h4 class="fw-bold cursor-pointer mb-0 text-info fs-2x mb-6">Seguro, transparente y divertido</h4>
            <p class="mb-4 fs-xl-4 fs-5 text-muted">✅ Verificación por DNI (RENIEC)</p>
            <p class="mb-4 fs-xl-4 fs-5 text-muted">✅ Pagos inmediatos y seguros con Yape</p>
            <p class="mb-4 fs-xl-4 fs-5 text-muted">✅ Moderadores en cada sala</p>
            <p class="mb-0 fs-xl-4 fs-5 text-muted">✅ Historial de jugadas y pagos</p>
        </div>
    </div>

    <!-- Descripción 2 -->
    <div class="px-xl-50 px-8 py-xl-5 py-10 d-flex justify-content-end align-items-center bg-light-light">
        <div class="p-xl-10 p-5 position-relative bg-white text-end">
            <h4 class="fw-bold cursor-pointer mb-0 text-info fs-2x mb-6">Juega con responsabilidad</h4>
            <p class="mb-2 fs-xl-4 fs-5 text-muted">"Solo para mayores de edad"</p>
            <p class="mb-2 fs-xl-4 fs-5 text-muted">Este juego es para mayores de 18 años.</p>
            <p class="mb-2 fs-xl-4 fs-5 text-muted">Verificamos tu edad con tu DNI.</p>
            <p class="mb-0 fs-xl-4 fs-5 text-muted">Juega de forma responsable y consciente.</p>
        </div>
    </div>

</div>

<script type="text/javascript">
    function bannerSlider() {
        return {
        banners: [
            {
            bg: '#CD0C3D',
            title: 'Tus números con Yape',
            subtitle: 'Compra y Juega',
            desc: 'Solo sube tu captura',
            img: '{{ asset("/assets/media/banners/banner_1.webp") }}',
            },
            {
            bg: '#0C49BE',
            title: 'Invita a tus amigos',
            subtitle: 'Crea tu sala',
            desc: '¡Crea tu propia sala de bingo!',
            img: '{{ asset("/assets/media/banners/banner_2.webp") }}',
            },
            {
            bg: '#07A157',
            title: 'Justo y rápido',
            subtitle: 'Gana y Cobra Fácil',
            desc: 'El ganador se lleva todo',
            img: '{{ asset("/assets/media/banners/banner_3.webp") }}',
            }
        ],
        index: 0,
        get current() {
            return this.banners[this.index];
        },
        next() {
            this.index = (this.index + 1) % this.banners.length;
        },
        init() {
            setInterval(() => this.next(), 4000);
        }
        };
    }
</script>
