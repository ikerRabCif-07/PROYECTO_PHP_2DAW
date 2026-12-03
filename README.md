# Taller Abierto

Agenda pública de talleres con búsqueda y filtros. Las cuentas registradas pueden crear y gestionar sus talleres, inscribirse y cambiar su perfil. Los administradores pueden gestionar todos los talleres y los usuarios. Un taller con inscripciones no se puede eliminar.

## Qué queda pendiente del enunciado

- **Idiomas.** La interfaz está en español de España. Quedan pendientes la traducción al inglés del Reino Unido, los catálogos de traducción y la indicación del idioma activo. Para visitantes anónimos faltan la detección del idioma preferido del navegador, el selector manual y el mantenimiento de la elección en sesión. En las cuentas registradas falta guardar el idioma al registrarse, recuperarlo al iniciar sesión y poder cambiarlo desde el perfil.
- **Contacto con el organizador.** Existe una plantilla de contacto, pero falta conectar el formulario a una ruta, enlazarlo desde la ficha del taller y enviar el mensaje al organizador.
- **Aviso de inscripción por correo.** La inscripción se guarda y aparece en «Mis inscripciones». Queda pendiente enviar al organizador un correo que identifique el taller y la persona que se ha apuntado. Los parámetros SMTP de ejemplo de `config.php.dist` por sí solos no activan el envío.

## Puesta en marcha

1. Instala PHP (el curso utiliza 8.4), Composer 2, MariaDB y Apache 2.4. Activa PDO MySQL, GD, Fileinfo y mbstring.
2. Arranca MariaDB. Desde la raíz del proyecto importa la estructura, categorías, taller y cuentas de ejemplo con `mysql --default-character-set=utf8mb4 -u root -p < database/taller_abierto.sql`. El script crea la base `taller_abierto_DB` y concede a `taller_app@localhost` permisos de lectura, inserción, actualización y borrado en ella. Si ya hay datos, haz una copia antes. Las cuentas existentes conservan sus contraseñas.
3. Ejecuta `cp config.php.dist config.php` en la primera instalación y ajusta la conexión si tu servidor usa otro socket o contraseña. Ejecuta `composer install --no-dev`. Concede al usuario de Apache escritura en `public/uploads/`.
4. En esta instalación de XAMPP, `proyecto-php.local` ya apunta a `127.0.0.2` en `/etc/hosts`. En el bloque existente con `ServerName proyecto-php.local` de `/opt/lampp/etc/extra/httpd-vhosts.conf`, configura tanto `DocumentRoot` como `<Directory>` con la ruta `/opt/lampp/htdocs/Proyecto-PHP/public`. Mantén `AllowOverride All` para que Apache cargue las rutas de la aplicación.
5. Inicia Apache y MariaDB desde XAMPP. Si Apache ya estaba iniciado al cambiar el virtualhost, reinícialo. Abre [proyecto-php.local](http://proyecto-php.local/).

## Cuentas de prueba

| Tipo | Nick | Correo para iniciar sesión | Contraseña inicial |
| --- | --- | --- | --- |
| Administrador | admin | admin@taller.test | admin |
| Organizadora | luna | luna@taller.test | Taller1234 |
