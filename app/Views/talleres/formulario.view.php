<?php declare(strict_types=1); ?>
<form class="panel" method="post" enctype="multipart/form-data">
	<?php csrf(); ?>
	<?php if ($row): ?><input type="hidden" name="id" value="<?= h($row->id) ?>"><?php endif; ?>
	<?php field('titulo','Título','text',$row->titulo ?? ''); ?>
	<?php field('fecha','Fecha','date',$row->fecha ?? ''); ?>
	<?php categories($categorias, (string)($row->categoria_id ?? '')); ?>
	<label>
		Descripción
		<textarea required name="descripcion"><?= h($row->descripcion ?? '') ?></textarea>
	</label>
	<label>
		Imagen JPG o PNG (hasta 4 MB)
		<input type="file" name="imagen" accept="image/jpeg,image/png">
	</label>
	<?php button($row ? 'Guardar cambios' : 'Añadir taller'); ?>
</form>
