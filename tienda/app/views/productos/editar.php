<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        <div class="card shadow-sm border-0 mt-4">
            <div class="card-header bg-white border-bottom-0 pt-4 pb-0">
                <h3 class="card-title text-warning"><i class="bi bi-pencil-square"></i> Editar Producto</h3>
            </div>
            <div class="card-body p-4">
                <form action="/Lab_PhpMVCPDO_CrudTienda/tienda/public/producto/editar/<?= $producto['id'] ?>" method="POST">
                    <div class="mb-3">
                        <label class="form-label text-muted fw-bold">Nombre del Producto</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="bi bi-tag"></i></span>
                            <input type="text" name="nombre" class="form-control" value="<?= htmlspecialchars($producto['nombre']) ?>" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted fw-bold">Descripción</label>
                        <textarea name="descripcion" class="form-control" rows="3" required><?= htmlspecialchars($producto['descripcion']) ?></textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted fw-bold">Precio ($)</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light">$</span>
                                <input type="number" step="0.01" name="precio" class="form-control" value="<?= htmlspecialchars($producto['precio']) ?>" required>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted fw-bold">Stock</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="bi bi-boxes"></i></span>
                                <input type="number" name="stock" class="form-control" value="<?= htmlspecialchars($producto['stock']) ?>" required>
                            </div>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label text-muted fw-bold">URL Imagen</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="bi bi-image"></i></span>
                            <input type="text" name="imagen" class="form-control" value="<?= htmlspecialchars($producto['imagen']) ?>">
                        </div>
                    </div>
                    <div class="d-flex justify-content-between">
                        <a href="/Lab_PhpMVCPDO_CrudTienda/tienda/public/producto/index" class="btn btn-outline-secondary px-4"><i class="bi bi-arrow-left"></i> Cancelar</a>
                        <button type="submit" class="btn btn-warning px-5 fw-bold text-dark"><i class="bi bi-check-circle"></i> Actualizar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
