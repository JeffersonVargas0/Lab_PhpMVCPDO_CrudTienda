<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-file-earmark-text text-primary"></i> Detalle del Pedido <span class="badge bg-secondary">#<?= htmlspecialchars($pedido['id']) ?></span></h2>
    <a href="/Lab_PhpMVCPDO_CrudTienda/tienda/public/pedido/index" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Volver al Historial</a>
</div>

<div class="row mb-4">
    <div class="col-md-6">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body">
                <h5 class="card-title text-muted mb-4"><i class="bi bi-info-circle"></i> Información General</h5>
                <p class="mb-2"><i class="bi bi-person text-primary me-2"></i> <strong>Cliente:</strong> <?= htmlspecialchars($pedido['cliente_nombre']) ?></p>
                <p class="mb-2"><i class="bi bi-calendar-check text-primary me-2"></i> <strong>Fecha de Compra:</strong> <?= htmlspecialchars($pedido['fecha']) ?></p>
                <p class="mb-0 fs-5"><i class="bi bi-currency-dollar text-success me-2"></i> <strong>Total Abonado:</strong> <span class="text-success fw-bold">$<?= number_format($pedido['total'], 2) ?></span></p>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card shadow-sm border-0 bg-light h-100">
            <div class="card-body text-center d-flex flex-column justify-content-center">
                <i class="bi bi-check-circle-fill text-success" style="font-size: 3rem;"></i>
                <h4 class="mt-2 text-success">Pedido Completado</h4>
                <p class="text-muted small">Los productos ya fueron descontados del inventario.</p>
            </div>
        </div>
    </div>
</div>

<h4 class="mb-3"><i class="bi bi-box-seam"></i> Productos Adquiridos</h4>
<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Producto</th>
                        <th>Precio Unitario</th>
                        <th>Cantidad</th>
                        <th class="text-end pe-4">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($detalles as $d): ?>
                    <tr>
                        <td class="ps-4 fw-bold"><?= htmlspecialchars($d['producto_nombre']) ?></td>
                        <td>$<?= number_format($d['precio'], 2) ?></td>
                        <td><span class="badge bg-secondary"><?= htmlspecialchars($d['cantidad']) ?></span></td>
                        <td class="text-end pe-4 fw-bold">$<?= number_format($d['precio'] * $d['cantidad'], 2) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot class="table-light">
                    <tr>
                        <td colspan="3" class="text-end fw-bold">Gran Total:</td>
                        <td class="text-end pe-4 fw-bold text-success fs-5">$<?= number_format($pedido['total'], 2) ?></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
