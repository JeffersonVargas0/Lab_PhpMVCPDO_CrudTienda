<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        <div class="card shadow-sm border-0 mt-4">
            <div class="card-header bg-white border-bottom-0 pt-4 pb-0">
                <h3 class="card-title text-primary"><i class="bi bi-person-plus"></i> Añadir Nuevo Cliente</h3>
            </div>
            <div class="card-body p-4">
                <form action="/Lab_PhpMVCPDO_CrudTienda/tienda/public/cliente/crear" method="POST">
                    <div class="mb-3">
                        <label class="form-label text-muted fw-bold">Nombre Completo</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="bi bi-person"></i></span>
                            <input type="text" name="nombre" class="form-control" required placeholder="Ej: Juan Pérez">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted fw-bold">Correo Electrónico</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="bi bi-envelope"></i></span>
                            <input type="email" name="email" class="form-control" required placeholder="correo@ejemplo.com">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted fw-bold">Contraseña</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="bi bi-lock"></i></span>
                            <input type="password" name="password" class="form-control" required placeholder="••••••••">
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label text-muted fw-bold">Dirección Física</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="bi bi-geo-alt"></i></span>
                            <textarea name="direccion" class="form-control" rows="2" required placeholder="Calle, Número, Ciudad..."></textarea>
                        </div>
                    </div>
                    <div class="d-flex justify-content-between">
                        <a href="/Lab_PhpMVCPDO_CrudTienda/tienda/public/cliente/index" class="btn btn-outline-secondary px-4"><i class="bi bi-arrow-left"></i> Cancelar</a>
                        <button type="submit" class="btn btn-primary px-5"><i class="bi bi-person-check"></i> Registrar Cliente</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
