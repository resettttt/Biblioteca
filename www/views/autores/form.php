<?php
$isEdit = isset($autor['id']);
$title = $isEdit ? 'Editar Autor' : 'Nuevo Autor';
?>

<div class="card">
    <div class="card-header">
        <h2><?php echo $title; ?></h2>
    </div>
    <div class="card-body">
        <?php if (isset($error)): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-3">
                <label for="nombre" class="form-label">Nombre</label>
                <input type="text" class="form-control" id="nombre" name="nombre" 
                       value="<?php echo isset($autor['nombre']) ? htmlspecialchars($autor['nombre']) : ''; ?>" required>
            </div>

            <div class="mb-3">
                <label for="pais" class="form-label">País</label>
                <input type="text" class="form-control" id="pais" name="pais" 
                       value="<?php echo isset($autor['pais']) ? htmlspecialchars($autor['pais']) : ''; ?>" required>
            </div>

            <div class="d-flex justify-content-between">
                <button type="submit" class="btn btn-primary">Guardar</button>
                <a href="/index.php?controller=autor&action=index" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>