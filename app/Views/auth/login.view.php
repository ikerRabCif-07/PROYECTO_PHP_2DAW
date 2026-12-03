<?php declare(strict_types=1); ?>
<form class="panel" method="post">
	<?php csrf(); ?>
	<?php field('email','Correo electrónico','email'); ?>
	<?php field('password','Contraseña','password'); ?>
	<?php button($title); ?>
</form>
