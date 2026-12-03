<?php declare(strict_types=1); ?>
<header class="heading"><p class="eyebrow">Mi espacio</p><h1>Crear o editar taller</h1></header><form class="panel" method="post" enctype="multipart/form-data">
<h2>Datos del taller</h2>
<label>Título<input type="text" name="titulo" required></label><label>Categoría<select name="categoria"><option>Diseño gráfico</option></select></label><label>Fecha<input type="date" name="fecha" required></label><label>Descripción<textarea name="descripcion" rows="5" required></textarea></label><label>Imagen<input type="file" name="imagen" accept="image/jpeg,image/png"></label>
<button disabled>Guardar taller</button>
</form><p class="notice">Vista de muestra. El envío estará disponible al conectar el servidor.</p>
