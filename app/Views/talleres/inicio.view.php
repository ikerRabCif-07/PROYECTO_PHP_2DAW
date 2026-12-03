<?php declare(strict_types=1); ?>
<form class="panel filters" method="get"><?php
if (input('autor')): ?><input type="hidden" name="autor" value="<?= h(input('autor')) ?>"><?php endif;
field('q','Buscar por título o descripción','search',input('q'),false);
categories($categorias, input('categoria'),true); field('desde','Desde','date',input('desde'),false); field('hasta','Hasta','date',input('hasta'),false);
button('Buscar'); linkTo('/','Quitar filtros'); ?></form>
<?php $empty=true; foreach ($rows as $row): $empty=false; ?>
<article class="feature"><img class="poster" src="<?= h(asset($row->miniatura)) ?>" alt="">
<div><p class="eyebrow"><?= h($row->categoria) ?> · <?= h($row->fecha) ?></p><h2><?= h($row->titulo) ?></h2>
<p><img width="32" height="32" src="<?= h(asset($row->avatar,true)) ?>" alt=""> <?php linkTo('/?autor='.$row->autor_id,$row->nick); ?></p>
<?php linkTo('/taller?id='.$row->id,'Ver más información');
if ($user && $row->editablePor($user)) linkTo('/editar?id='.$row->id, 'Editar');
?></div></article>
<?php endforeach; if ($empty): ?><p>No se han encontrado talleres.</p><?php endif; ?>
