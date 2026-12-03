<?php declare(strict_types=1); ?>
<header class="heading"><p class="eyebrow">Mi espacio</p><h1>Mi perfil</h1></header><p class="identity">Ana Ruiz <small>Cuenta de ejemplo</small></p><div class="columns"><form class="panel" method="post" enctype="multipart/form-data">
<h2>Contraseña</h2>
<label>Contraseña actual<input type="password" name="actual" required></label><label>Nueva contraseña<input type="password" name="nueva" required></label>
<button disabled>Cambiar contraseña</button>
</form><form class="panel" method="post" enctype="multipart/form-data">
<h2>Avatar</h2>
<p>JPG o PNG · Máximo 10 KB · Salida de 100 × 100 px</p><label>Selecciona una imagen<input type="file" name="avatar" accept="image/jpeg,image/png" required></label>
<button disabled>Actualizar imagen</button>
</form><form class="panel" method="post" enctype="multipart/form-data">
<h2>Idioma</h2>
<label>Idioma de la cuenta<select name="idioma"><option>Español (España)</option><option>English (UK)</option></select></label>
<button disabled>Guardar idioma</button>
</form></div><p class="notice">Vista de muestra. El envío estará disponible al conectar el servidor.</p>
