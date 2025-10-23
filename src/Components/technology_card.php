<?php
//must recive $tech variable as objects with properties: (string)name, (string)image_path, (bool)highlight
?>

<div class="tech_wrapper <?= $tech->highlight ? "tech_highlight" : "" ?>">
   <img src="img/<?= $tech->image_path ?>" alt="<?= $tech->name ?>">
   <p><?= $tech->name ?></p>
</div>