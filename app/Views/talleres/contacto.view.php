<?php declare(strict_types=1); ?>
<p><?= h($row['nick']) ?> · <?= h($row['titulo']) ?></p><form class="panel" method="post"><?php csrf(); ?>
<input type="hidden" name="id" value="<?= h($row['id']) ?>"><label>Mensaje<textarea name="mensaje" maxlength="4000" required></textarea></label><?php button('Enviar'); ?></form>
