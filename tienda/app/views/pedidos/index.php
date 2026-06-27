<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-receipt text-primary"></i> Historial de Pedidos</h2>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">ID Pedido</th>
                        <th>Cliente</th>
                        <th>Fecha</th>
                        <th>Total</th>
                        <th class="text-end pe-4">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($pedidos as $p): ?>
                    <tr>
                        <td class="ps-4 fw-bold">
                            <span class="badge bg-secondary">#<?= htmlspecialchars($p['id']) ?></span>
                        </td>
                        <td><i class="bi bi-person"></i> <?= htmlspecialchars($p['cliente_nombre']) ?></td>
                        <td><i class="bi bi-calendar-event"></i> <?= htmlspecialchars($p['fecha']) ?></td>
                        <td class="fw-bold text-success">$<?= number_format($p['total'], 2) ?></td>
                        <td class="text-end pe-4">
                            <a href="/Lab_PhpMVCPDO_CrudTienda/tienda/public/pedido/detalle/<?= $p['id'] ?>" class="btn btn-outline-info btn-sm">
                                <i class="bi bi-eye-fill"></i> Ver Detalles
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($pedidos)): ?>
                    <tr>
                        <td colspan="5" class="text-center py-4 text-muted"><i class="bi bi-bag-x fs-4 d-block mb-2"></i> No hay pedidos registrados.</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
