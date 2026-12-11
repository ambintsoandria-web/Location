<h1><?= e(traduire('welcome.title')) ?></h1>
<?php if(!empty($message)) { ?>
<h3><?= e($message) ?></h3>
<?php } else { ?>
<h3><?= e(traduire('welcome.message')) ?></h3>
<?php } ?>