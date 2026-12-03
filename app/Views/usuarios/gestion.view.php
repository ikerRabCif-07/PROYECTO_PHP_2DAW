<?php declare(strict_types=1);
function roles(string $current,bool $all=false): void {
    echo '<select name="rol" aria-label="Rol">';
    if ($all) echo '<option value="">'.'Todos'.'</option>';
    foreach (['ROLE_USER'=>'Usuario','ROLE_ADMIN'=>'Administrador'] as $k=>$label)
        echo '<option value="'.$k.'"'.($k===$current?' selected':'').'>'.$label.'</option>';
    echo '</select>';
} ?>
<form method="get"><?php roles(input('rol'),true); button('Filtrar'); ?></form>
<div class="table-wrap"><table><thead><tr><th>Usuario</th><th>Email</th><th>Gestión</th></tr></thead><tbody>
<?php foreach ($rows as $row): ?><tr><td><?= h($row['nick']) ?></td><td><?= h($row['email']) ?></td><td>
<form method="post"><?php csrf(); ?><input type="hidden" name="id" value="<?= h($row['id']) ?>"><?php roles($row['rol']); ?><button name="accion" value="rol">Guardar rol</button><button name="accion" value="eliminar">Eliminar</button></form></td></tr><?php endforeach; ?></tbody></table></div>
