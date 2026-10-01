<?php
//must recive $tech variable as objects with properties: (string)name, (string)image_path, (bool)highlight
?>

<!-- <div class="tech_wrapper <?= $tech->highlight ? "tech_highlight" : "" ?>">
   <img src="img/<?= $tech->image_path ?>" alt="<?= $tech->name ?>">
   <p><?= $tech->name ?></p>
</div> -->

<div class="tech_wrapper <?= $tech->highlight ? 'tech_highlight' : '' ?>">
   <div class="tech_icon_box">
      <img src="img/<?= $tech->image_path ?>" alt="<?= $tech->name ?>" loading="lazy">
   </div>
   <p class="tech_name"><?= $tech->name ?></p>
</div>