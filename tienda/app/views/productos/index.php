<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-boxes text-primary"></i> Nuestro Catálogo</h2>
    <a href="/Lab_PhpMVCPDO_CrudTienda/tienda/public/producto/crear" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Nuevo Producto</a>
</div>

<?php if (isset($_GET['error']) && $_GET['error'] == 'fk'): ?>
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    <strong><i class="bi bi-exclamation-triangle-fill"></i> Acción denegada:</strong> No se puede eliminar este producto porque ya forma parte de un pedido registrado en el historial.
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
<?php endif; ?>

<div class="row row-cols-1 row-cols-md-3 row-cols-lg-4 g-4">
    <?php foreach ($productos as $p): ?>
    <div class="col">
        <div class="card h-100">
            <!-- Asumimos que $p['imagen'] contiene una URL válida, si no usamos un placeholder -->
            <img src="<?= htmlspecialchars(!empty($p['imagen']) ? $p['imagen'] : 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=500&q=80') ?>" class="card-img-top" alt="<?= htmlspecialchars($p['nombre']) ?>">
            <div class="card-body d-flex flex-column">
                <h5 class="card-title fw-bold"><?= htmlspecialchars($p['nombre']) ?></h5>
                <h4 class="text-primary mb-3">$<?= number_format($p['precio'], 2) ?></h4>
                <p class="text-muted small flex-grow-1"><?= htmlspecialchars(substr($p['descripcion'], 0, 80)) ?>...</p>
                <p class="small text-secondary"><i class="bi bi-box-seam"></i> Stock: <?= htmlspecialchars($p['stock']) ?> unidades</p>
                
                <div class="d-grid gap-2 mt-auto">
                    <a href="/Lab_PhpMVCPDO_CrudTienda/tienda/public/carrito/agregar/<?= $p['id'] ?>" class="btn btn-success"><i class="bi bi-cart-plus"></i> Agregar</a>
                    <div class="btn-group w-100">
                        <a href="/Lab_PhpMVCPDO_CrudTienda/tienda/public/producto/editar/<?= $p['id'] ?>" class="btn btn-outline-warning btn-sm"><i class="bi bi-pencil"></i></a>
                        <a href="/Lab_PhpMVCPDO_CrudTienda/tienda/public/producto/eliminar/<?= $p['id'] ?>" class="btn btn-outline-danger btn-sm" onclick="return confirm('¿Seguro que desea eliminar este producto?');"><i class="bi bi-trash"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>
