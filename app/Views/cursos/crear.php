<h2>Crear Curso</h2>

<form action="<?= base_url('cursos/guardar') ?>" method="post">
    <div class="input-field">
        <input type="text" name="nombre" required>
        <label>Nombre del curso</label>
    </div>
    <div class="input-field">
        <input type="text" name="profesor" required>
        <label>Profesor</label>
    </div>
    <button type="submit" class="btn">Guardar</button>
</form>
