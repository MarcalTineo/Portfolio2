<div class="edu_wrapper">
   <div class="education <?= $edu->highlight ? 'edu_highlight' : '' ?>">
      <div class="edu_title"><?= $edu->title ?></div>
      <div class="edu_separator edu_blue"></div>
      <div class="edu_place"><?= $edu->place ?></div>
      <div class="edu_duration">
         <p class="edu_first_year"><?= $edu->first_year ?></p>
         <?php
         if ($edu->last_year != "") {
            ?>
            <p>&nbsp&#9679&nbsp</p>
            <p class="edu_last_year"><?= $edu->last_year ?></p>
            <?php
         }
         ?>
      </div>
      <div class="edu_separator edu_violet"></div>
      <div class="edu_description">
         <?= $edu->description ?>
      </div>
   </div>
</div>