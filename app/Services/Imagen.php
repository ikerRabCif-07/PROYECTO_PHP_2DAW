<?php
declare(strict_types=1);

namespace App\Services;

final class Imagen
{
    public static function guardar(bool $avatar): ?string
    {
        $file = $_FILES['imagen'] ?? [];

        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE && !$avatar) return null;
        $tmp = $file['tmp_name'] ?? '';

        if (($file['error'] ?? 1) !== UPLOAD_ERR_OK || !is_string($tmp) || !is_uploaded_file($tmp)
            || filesize($tmp) > ($avatar ? 10240 : 4194304)) invalid();
        $type = (new \finfo(FILEINFO_MIME_TYPE))->file($tmp);
        $size = @getimagesize($tmp);

        if (!$size || $size[0] * $size[1] > 12000000 || !in_array($type, ['image/jpeg','image/png'], true)) invalid();
        $source = @imagecreatefromstring(file_get_contents($tmp));

        if (!$source) invalid();
        $name = bin2hex(random_bytes(16)) . '.png';
        $dir = dirname(__DIR__,2) . '/public/uploads/';
        $width = $avatar ? 100 : min(360,$size[0]);
        $height = $avatar ? 100 : max(1,(int)round($width*$size[1]/$size[0]));
        $thumb = imagescale($source,$width,$height);

        if (!$thumb || !imagepng($thumb,$dir.($avatar ? '' : 'mini-').$name)
            || (!$avatar && !imagepng($source,$dir.$name))) throw new \RuntimeException('Upload');
        return $name;
    }
}
