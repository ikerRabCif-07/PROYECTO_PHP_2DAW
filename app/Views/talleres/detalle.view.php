<?php declare(strict_types=1); ?>
<article class="panel"><img class="cover" src="<?= h(asset($row->imagen)) ?>" alt="">
<p><?= h($row->categoria) ?> · <?= h($row->fecha) ?></p><p><?= nl2br(h($row->descripcion)) ?></p>
<p><img width="40" height="40" src="<?= h(asset($row->avatar,true)) ?>" alt=""> <?php linkTo('/?autor='.$row->autor_id,$row->nick); ?></p>
<?php if (!$user): ?>
	<?php linkTo('/login', 'Inicia sesión para inscribirte'); ?>
<?php elseif ($inscrito): ?>
	<?php linkTo('/mis-inscripciones', 'Ver mi inscripción'); ?>
<?php else: ?>
	<form method="post" action="/inscribir">
		<?php csrf(); ?><input type="hidden" name="id" value="<?= h($row->id) ?>">
		<?php button('Inscribirme'); ?>
	</form>
<?php endif; ?>
</article>
