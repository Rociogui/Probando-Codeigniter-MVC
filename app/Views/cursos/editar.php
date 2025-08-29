<h2>Editar Curso</h2>

<form action="<?= base_url('cursos/actualizar/'.$curso['curso']) ?>" method="post">
    <div class="input-field">
        <input type="text" name="nombre" value="<?= $curso['nombre'] ?>" required>
        <label class="active">Nombre del curso</label>
    </div>
    <div class="input-field">
        <input type="text" name="profesor" value="<?= $curso['profesor'] ?>" required>
        <label class="active">Profesor</label>
    </div>
    <button type="submit" class="btn">Actualizar</button>
</form>

