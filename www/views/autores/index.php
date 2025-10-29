<?php
$title = 'Listado de Autores';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><?php echo $title; ?></h1>
    <a href="/index.php?controller=autor&action=create" class="btn btn-primary">Nuevo Autor</a>
</div>

<div class="table-responsive">
    <table class="table table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>País</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($autores as $autor): ?>
                <tr>
                    <td><?php echo htmlspecialchars($autor['id']); ?></td>
                    <td><?php echo htmlspecialchars($autor['nombre']); ?></td>
                    <td><?php echo htmlspecialchars($autor['pais']); ?></td>
                    <td>
                        <a href="/index.php?controller=autor&action=edit&id=<?php echo $autor['id']; ?>" 
                           class="btn btn-sm btn-warning">Editar</a>
                        <button onclick="confirmarEliminar(<?php echo $autor['id']; ?>)" 
                                class="btn btn-sm btn-danger">Eliminar</button>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<script>
function confirmarEliminar(id) {
    if (confirm('¿Está seguro de que desea eliminar este autor?')) {
        window.location.href = `/index.php?controller=autor&action=delete&id=${id}`;
    }
}
</script>