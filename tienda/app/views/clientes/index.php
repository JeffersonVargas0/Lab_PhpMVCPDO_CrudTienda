<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-people-fill text-primary"></i> Listado de Clientes</h2>
    <a href="/Lab_PhpMVCPDO_CrudTienda/tienda/public/cliente/crear" class="btn btn-primary"><i class="bi bi-person-plus-fill"></i> Nuevo Cliente</a>
</div>

<?php if (isset($_GET['error']) && $_GET['error'] == 'fk'): ?>
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    <strong><i class="bi bi-exclamation-triangle-fill"></i> Acción denegada:</strong> No se puede eliminar este cliente porque ya ha realizado pedidos.
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
<?php elseif (isset($_GET['error']) && $_GET['error'] == 'duplicate_email'): ?>
<div class="alert alert-warning alert-dismissible fade show" role="alert">
    <strong><i class="bi bi-envelope-x"></i> Error al registrar:</strong> El correo electrónico ingresado ya pertenece a otro cliente.
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
<?php elseif (isset($_GET['msg']) && $_GET['msg'] == 'created'): ?>
<div class="alert alert-success alert-dismissible fade show" role="alert">
    <strong><i class="bi bi-check-circle-fill"></i> ¡Éxito!</strong> Cliente registrado correctamente.
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
<?php elseif (isset($_GET['msg']) && $_GET['msg'] == 'deleted'): ?>
<div class="alert alert-success alert-dismissible fade show" role="alert">
    <strong><i class="bi bi-check-circle-fill"></i> ¡Éxito!</strong> Cliente eliminado correctamente.
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
<?php endif; ?>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">ID</th>
                        <th>Nombre</th>
                        <th>Email</th>
                        <th>Dirección</th>
                        <th class="text-end pe-4">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($clientes as $c): ?>
                    <tr>
                        <td class="ps-4 fw-bold text-muted">#<?= htmlspecialchars($c['id']) ?></td>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                    <?= strtoupper(substr(htmlspecialchars($c['nombre']), 0, 1)) ?>
                                </div>
                                <?= htmlspecialchars($c['nombre']) ?>
                            </div>
                        </td>
                        <td><a href="mailto:<?= htmlspecialchars($c['email']) ?>" class="text-decoration-none"><i class="bi bi-envelope"></i> <?= htmlspecialchars($c['email']) ?></a></td>
                        <td><i class="bi bi-geo-alt"></i> <?= htmlspecialchars($c['direccion']) ?></td>
                        <td class="text-end pe-4">
                            <a href="/Lab_PhpMVCPDO_CrudTienda/tienda/public/cliente/editar/<?= $c['id'] ?>" class="btn btn-outline-warning btn-sm" title="Editar"><i class="bi bi-pencil-square"></i></a>
                            <a href="/Lab_PhpMVCPDO_CrudTienda/tienda/public/cliente/eliminar/<?= $c['id'] ?>" class="btn btn-outline-danger btn-sm" title="Eliminar" onclick="return confirm('¿Seguro que desea eliminar a este cliente?');"><i class="bi bi-trash3-fill"></i></a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($clientes)): ?>
                    <tr>
                        <td colspan="5" class="text-center py-4 text-muted"><i class="bi bi-info-circle fs-4 d-block mb-2"></i> No hay clientes registrados.</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
