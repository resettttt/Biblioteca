<?php
$title = 'Listado de Libros';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><?php echo $title; ?></h1>
    <a href="/index.php?controller=libro&action=create" class="btn btn-primary">Nuevo Libro</a>
</div>

<div class="table-responsive">
    <table class="table table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Título</th>
                <th>Autor</th>
                <th>ISBN</th>
                <th>Año</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($libros as $libro): ?>
                <tr>
                    <td><?php echo htmlspecialchars($libro['id']); ?></td>
                    <td><?php echo htmlspecialchars($libro['titulo']); ?></td>
                    <td><?php echo htmlspecialchars($libro['nombre_autor']); ?></td>
                    <td><?php echo htmlspecialchars($libro['isbn']); ?></td>
                    <td><?php echo htmlspecialchars($libro['anio']); ?></td>
                    <td>
                        <a href="/index.php?controller=libro&action=edit&id=<?php echo $libro['id']; ?>" 
                           class="btn btn-sm btn-warning">Editar</a>
                        <button onclick="confirmarEliminar(<?php echo $libro['id']; ?>)" 
                                class="btn btn-sm btn-danger">Eliminar</button>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<script>
function confirmarEliminar(id) {
    if (confirm('¿Está seguro de que desea eliminar este libro?')) {
        window.location.href = `/index.php?controller=libro&action=delete&id=${id}`;
    }
}
</script>