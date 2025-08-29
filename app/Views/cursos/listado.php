<h2>Listado de Cursos</h2>
<a href="<?= base_url('cursos/nuevo') ?>" class="btn">Nuevo Curso</a>

<table class="striped">
    <thead>
        <tr>
            <th>Nombre</th>
            <th>Profesor</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach($cursos as $curso): ?>
        <tr>
            <td><?= $curso['nombre'] ?></td>
            <td><?= $curso['profesor'] ?></td>
            <td>
                <a href="<?= base_url('cursos/editar/'.$curso['curso']) ?>" class="btn-small">Editar</a>
                <a href="<?= base_url('cursos/eliminar/'.$curso['curso']) ?>" class="btn-small red">Eliminar</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
