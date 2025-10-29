<?php
$isEdit = isset($libro['id']);
$title = $isEdit ? 'Editar Libro' : 'Nuevo Libro';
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
                <label for="titulo" class="form-label">Título</label>
                <input type="text" class="form-control" id="titulo" name="titulo" 
                       value="<?php echo isset($libro['titulo']) ? htmlspecialchars($libro['titulo']) : ''; ?>" required>
            </div>

            <div class="mb-3">
                <label for="autor_id" class="form-label">Autor</label>
                <select class="form-control" id="autor_id" name="autor_id" required>
                    <option value="">Seleccione un autor</option>
                    <?php foreach ($autores as $autor): ?>
                        <option value="<?php echo $autor['id']; ?>" 
                            <?php echo (isset($libro['autor_id']) && $libro['autor_id'] == $autor['id']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($autor['nombre']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="mb-3">
                <label for="isbn" class="form-label">ISBN</label>
                <input type="text" class="form-control" id="isbn" name="isbn" 
                       value="<?php echo isset($libro['isbn']) ? htmlspecialchars($libro['isbn']) : ''; ?>" required>
            </div>

            <div class="mb-3">
                <label for="anio" class="form-label">Año</label>
                <input type="number" class="form-control" id="anio" name="anio" 
                       value="<?php echo isset($libro['anio']) ? htmlspecialchars($libro['anio']) : ''; ?>" required>
            </div>

            <div class="d-flex justify-content-between">
                <button type="submit" class="btn btn-primary">Guardar</button>
                <a href="/index.php?controller=libro&action=index" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>