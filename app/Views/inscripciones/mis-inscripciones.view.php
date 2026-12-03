<?php declare(strict_types=1);
$empty=true;
foreach ($rows as $row): $empty=false; ?><article class="panel"><h2><?php linkTo('/taller?id='.$row->id,$row->titulo); ?></h2><p><?= h($row->fecha) ?> · <?= h($row->nick) ?></p></article><?php endforeach;
if ($empty) echo '<p>'.'Todavía no tienes inscripciones.'.'</p>';
