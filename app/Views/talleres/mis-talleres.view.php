<?php declare(strict_types=1);
linkTo('/crear-taller','Crear taller'); ?>
<div class="table-wrap"><table><thead><tr><th>Taller</th><th>Fecha</th><th>Organizador</th><th>Acciones</th></tr></thead><tbody>
<?php foreach ($rows as $row): ?><tr><td><?php linkTo('/taller?id='.$row->id,$row->titulo); ?></td><td><?= h($row->fecha) ?></td><td><?= h($row->nick) ?></td>
<td><?php linkTo('/editar?id='.$row->id,'Editar'); ?><form action="/eliminar" method="post"><?php csrf(); ?><input type="hidden" name="id" value="<?= h($row->id) ?>"><?php button('Eliminar'); ?></form></td></tr><?php endforeach; ?></tbody></table></div>
