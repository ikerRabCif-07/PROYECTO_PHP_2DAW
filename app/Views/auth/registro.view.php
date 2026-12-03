<?php declare(strict_types=1); ?>
<header class="heading">
    <p class="eyebrow">Mi cuenta</p>
    <h1>Crear una cuenta</h1>
</header>
<form class="panel" action="/registro" method="post" enctype="multipart/form-data">
    <h2>Datos de registro</h2>
    <label>Nombre de usuario<input type="text" name="nombre" required></label>
    <label>Correo electrónico<input type="email" name="email" required></label>
    <label>Contraseña<input type="password" name="password" autocomplete="new-password" required></label>
    <label>Repite la contraseña<input type="password" name="confirmacion" autocomplete="new-password" required></label>
    <p>La imagen de verificación se generará al conectar el registro.</p>
    <label>Código de la imagen<input type="text" name="captcha" required></label>
    <button disabled>Registrarme</button>
</form>

<?php

?>

<p class="notice">Vista de muestra. El envío estará disponible al conectar el servidor.</p><a class="" href="/?vista=login">Ya tengo una cuenta</a>
