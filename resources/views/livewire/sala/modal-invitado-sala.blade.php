<!-- Modal para agregar o editar un invitado -->
<div wire:ignore.self class="modal fade" id="modal-invitado-sala" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-dialog-centered mw-450px">
        <div class="modal-content">

            <div class="modal-header">
                <h3 class="fw-bold my-0">
                    Invitar amigos
                </h3>
                <div
                    class="btn btn-icon btn-sm btn-active-icon-primary icon-rotate-custom"
                    data-bs-dismiss="modal"
                    aria-label="Close"
                >
                    <i class="ki-outline ki-cross fs-1"></i>
                </div>
            </div>

            <form autocomplete="off" novalidate class="form fv-plugins-bootstrap5 fv-plugins-framework" wire:submit="enviarInvitacion">

                <div class="modal-body px-5">
                    <div class="d-flex flex-column px-5 px-lg-10">
                        <label for="usuarioInvitado" class="fw-semibold mb-7">Ingresa el ID o nombre de usuario</label>
                        <div class="form-floating">
                            <input
                                type="text"
                                class="form-control @if ($errors->has('usuarioInvitado')) is-invalid @elseif($usuarioInvitado) is-valid @endif"
                                id="usuarioInvitado"
                                autocomplete="off"
                                placeholder="ID o usuario"
                                wire:model.live="usuarioInvitado"
                                maxlength="150"
                            />
                            <label for="usuarioInvitado">
                                ID o usuario <span class="text-danger">*</span>
                            </label>
                            @error('usuarioInvitado')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>
                </div>

                <div class="modal-footer d-flex justify-content-center border-0">
                    <button
                        type="submit"
                        class="btn d-flex align-items-center btn-primary px-20"
                        wire:loading.attr="disabled"
                        wire:target="enviarInvitacion"
                    >
                        <span wire:loading.remove wire:target="enviarInvitacion">
                            Enviar invitación
                        </span>
                        <span wire:loading wire:target="enviarInvitacion">
                            Cargando... <x-spinner style="width: 20px; height: 20px;" />
                        </span>
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>