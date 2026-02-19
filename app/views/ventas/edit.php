<?php require __DIR__ . '/../layout/header.php'; ?>

    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-transparent py-3">
                    <h5 class="mb-0 fw-bold"><i class="bi bi-pencil-square me-2"></i>Editar Ventas</h5>
                </div>
                <div class="card-body">
                    <form action="<?= url('ventas/edit/' . $venta['ID_VENTA']) ?>" method="POST">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Empleado</label>
                            <select name="id_empleado" class="form-select">
                                <?php foreach($empleados as $e): ?>
                                    <option value="<?= $e['ID_EMPLEADO'] ?>" <?= $e['ID_EMPLEADO'] == $venta['ID_EMPLEADO'] ? 'selected' : '' ?>>
                                        <?= $e['NOMBRE'] ?> (<?= $e['APELLIDO'] ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Cliente</label>
                            <select name="id_cliente" class="form-select">
                                <?php foreach($clientes as $c): ?>
                                    <option value="<?= $c['ID_CLIENTE'] ?>" <?= $c['ID_CLIENTE'] == $venta['ID_CLIENTE'] ? 'selected' : '' ?>>
                                        <?= $c['NOMBRE'] ?> (<?= $c['APELLIDO'] ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Auto</label>
                            <select name="id_auto" class="form-select">
                                <?php foreach($autos as $a): ?>
                                    <option value="<?= $a['ID_AUTO'] ?>" <?= $a['ID_AUTO'] == $venta['ID_AUTO'] ? 'selected' : '' ?>>
                                        <?= $a['VID'] ?> - <?= $a['auto_marca'] ?> - <?= $a['auto_modelo'] ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Fecha de la Venta</label>
                            <input type="date" name="fecha_venta" class="form-control" value="<?= $venta['FECHA_VENTA'] ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Precio Final</label>
                            <input type="number" step="0.01" name="precio_final" class="form-control" value="<?= $venta['PRECIO_FINAL'] ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Metodo Pago</label>
                            <input type="text" name="metodo_pago" class="form-control" value="<?= $venta['METODO_PAGO'] ?>">
                        </div>
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary px-4">Actualizar Venta</button>
                            <a href="<?= url('ventas') ?>" class="btn btn-light border px-4">Cancelar</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

<?php require __DIR__ . '/../layout/footer.php'; ?>