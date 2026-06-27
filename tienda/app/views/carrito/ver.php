<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-cart-check text-primary"></i> Tu Carrito de Compras</h2>
</div>

<?php if (empty($items)): ?>
    <div class="card text-center p-5 shadow-sm border-0">
        <div class="card-body">
            <i class="bi bi-cart-x text-muted mb-3" style="font-size: 4rem;"></i>
            <h4 class="text-muted">El carrito está vacío.</h4>
            <p class="text-secondary mb-4">¡Explora nuestro catálogo y descubre productos increíbles!</p>
            <a href="/Lab_PhpMVCPDO_CrudTienda/tienda/public/producto/index" class="btn btn-primary btn-lg"><i class="bi bi-box-arrow-in-right"></i> Ir de Compras</a>
        </div>
    </div>
<?php else: ?>
    <div class="row">
        <div class="col-lg-8 mb-4">
            <div class="card shadow-sm border-0">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-borderless align-middle mb-0">
                            <thead class="table-light border-bottom">
                                <tr>
                                    <th class="ps-4">Producto</th>
                                    <th>Precio</th>
                                    <th>Cantidad</th>
                                    <th>Subtotal</th>
                                    <th class="text-end pe-4"></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($items as $item): ?>
                                <tr class="border-bottom">
                                    <td class="ps-4 py-3">
                                        <div class="d-flex align-items-center">
                                            <img src="<?= htmlspecialchars(!empty($item['imagen']) ? $item['imagen'] : 'https://via.placeholder.com/60') ?>" class="rounded me-3" width="60" height="60" style="object-fit: cover;" alt="">
                                            <span class="fw-bold"><?= htmlspecialchars($item['nombre']) ?></span>
                                        </div>
                                    </td>
                                    <td class="text-secondary">$<?= number_format($item['precio'], 2) ?></td>
                                    <td>
                                        <span class="badge bg-light text-dark border px-3 py-2 fs-6"><?= htmlspecialchars($item['cantidad']) ?></span>
                                    </td>
                                    <td class="fw-bold">$<?= number_format($item['subtotal'], 2) ?></td>
                                    <td class="text-end pe-4">
                                        <a href="/Lab_PhpMVCPDO_CrudTienda/tienda/public/carrito/eliminar/<?= $item['id'] ?>" class="btn btn-outline-danger btn-sm rounded" title="Quitar">
                                            <i class="bi bi-trash3-fill"></i> Quitar
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card shadow-sm border-0 bg-primary text-white">
                <div class="card-body p-4">
                    <h4 class="card-title border-bottom border-light pb-3 mb-4"><i class="bi bi-receipt-cutoff"></i> Resumen del Pedido</h4>
                    <div class="d-flex justify-content-between mb-3">
                        <span>Subtotal</span>
                        <span>$<?= number_format($total, 2) ?></span>
                    </div>
                    <div class="d-flex justify-content-between mb-3">
                        <span>Envío</span>
                        <span class="text-info">¡Gratis!</span>
                    </div>
                    <hr class="border-light opacity-50">
                    <div class="d-flex justify-content-between mb-4">
                        <span class="fs-4 fw-bold">Total</span>
                        <span class="fs-4 fw-bold">$<?= number_format($total, 2) ?></span>
                    </div>
                    <a href="/Lab_PhpMVCPDO_CrudTienda/tienda/public/carrito/procesar" class="btn btn-light btn-lg w-100 text-primary fw-bold shadow-sm">
                        <i class="bi bi-credit-card"></i> Procesar Pedido
                    </a>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>
