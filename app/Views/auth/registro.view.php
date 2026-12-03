<?php declare(strict_types=1); ?>

<form class="panel" method="post">
	<?php csrf(); ?>

	<?php field('nick','Nombre de usuario'); ?>
	<?php field('email','Correo electrónico','email'); ?>
	<?php field('password','Contraseña (mínimo 8 caracteres)','password'); ?>
	<?php field('confirmacion','Repite la contraseña','password'); ?>
	<img src="/captcha" alt="CAPTCHA">
	<?php field('captcha','Código de la imagen'); ?>

	<?php button('Registrarse'); ?>
</form>
