<!-- <div class="edu_wrapper">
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
</div> -->

<!-- Redesign Concept 1: Modern Sleek Glass & Glow -->
<div class="edu_wrapper">
   <div class="edu_card <?= $edu->highlight ? 'is_highlight' : '' ?>">
      <div class="edu_header">
         <div>
            <h3 class="edu_title">
               <?= htmlspecialchars($edu->title) ?>
            </h3>
            <span class="edu_place">
               <svg xmlns="http://www.w3.org/2000/svg"
                  viewBox="0 0 640 640"><!--!Font Awesome Free v7.3.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2026 Fonticons, Inc.-->
                  <path fill="currentColor"
                     d="M192 112C183.2 112 176 119.2 176 128L176 512C176 520.8 183.2 528 192 528L272 528L272 448C272 430.3 286.3 416 304 416L336 416C353.7 416 368 430.3 368 448L368 528L448 528C456.8 528 464 520.8 464 512L464 128C464 119.2 456.8 112 448 112L192 112zM128 128C128 92.7 156.7 64 192 64L448 64C483.3 64 512 92.7 512 128L512 512C512 547.3 483.3 576 448 576L192 576C156.7 576 128 547.3 128 512L128 128zM224 176C224 167.2 231.2 160 240 160L272 160C280.8 160 288 167.2 288 176L288 208C288 216.8 280.8 224 272 224L240 224C231.2 224 224 216.8 224 208L224 176zM368 160L400 160C408.8 160 416 167.2 416 176L416 208C416 216.8 408.8 224 400 224L368 224C359.2 224 352 216.8 352 208L352 176C352 167.2 359.2 160 368 160zM224 304C224 295.2 231.2 288 240 288L272 288C280.8 288 288 295.2 288 304L288 336C288 344.8 280.8 352 272 352L240 352C231.2 352 224 344.8 224 336L224 304zM368 288L400 288C408.8 288 416 295.2 416 304L416 336C416 344.8 408.8 352 400 352L368 352C359.2 352 352 344.8 352 336L352 304C352 295.2 359.2 288 368 288z" />
               </svg>
               <p><?= htmlspecialchars($edu->place) ?></p>
            </span>
         </div>
         <div class="edu_infoextra">
            <span class="edu_duration text-xs font-semibold px-3 py-1 rounded-full border border-white/10"
               style="background: rgba(255,255,255,0.06);">
               <?= htmlspecialchars($edu->first_year) ?>
               <?php if (!empty($edu->last_year)): ?>
                  &mdash;
                  <?= htmlspecialchars($edu->last_year) ?>
               <?php endif; ?>
            </span>
            <?php if (!empty($edu->highlight)): ?>
               <span class="edu_featured">
                  Featured
               </span>
            <?php endif; ?>
         </div>
      </div>

      <p class="edu_description">
         <?= htmlspecialchars($edu->description) ?>
      </p>

      <?php if (!empty($edu->skills) && is_array($edu->skills)): ?>
         <div class="edu_skills mt-5 pt-4 border-t border-white/10 flex flex-wrap gap-1.5">
            <?php foreach ($edu->skills as $skill): ?>
               <span class="text-[11px] font-mono px-2.5 py-1 rounded-md"
                  style="background: rgba(26, 188, 156, 0.12); color: var(--2-color); border: 1px solid rgba(26, 188, 156, 0.25);">
                  <?= htmlspecialchars($skill) ?>
               </span>
            <?php endforeach; ?>
         </div>
      <?php endif; ?>
   </div>
</div>