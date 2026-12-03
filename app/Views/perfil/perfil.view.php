<?php declare(strict_types=1); ?>
<section class="panel">
	<img width="100" height="100" src="<?= h(asset($user->avatar, true)) ?>" alt="">
	<h2><?= h($user->nick) ?></h2>
	<dl>
		<dt>Correo electrónico</dt>
		<dd><?= h($user->email) ?></dd>
		<dt>Rol</dt>
		<dd><?= h($user->rol === 'ROLE_ADMIN' ? 'Administrador' : 'Usuario') ?></dd>
	</dl>
</section>
<form class="panel" method="post" enctype="multipart/form-data">
	<?php csrf(); ?>
	<input type="hidden" name="accion" value="avatar">
	<label>Avatar JPG o PNG (hasta 10 KB)<input type="file" name="imagen" accept="image/jpeg,image/png" required></label>
	<?php button('Cambiar avatar'); ?>
</form>
<form class="panel" method="post">
	<?php csrf(); ?>
	<input type="hidden" name="accion" value="clave">
	<?php field('actual','Contraseña actual','password'); ?>
	<?php field('password','Nueva contraseña (mínimo 8 caracteres)','password'); ?>
	<?php field('confirmacion','Repite la nueva contraseña','password'); ?>
	<?php button('Cambiar contraseña'); ?>
</form>
