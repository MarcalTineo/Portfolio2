<!DOCTYPE html>
<html lang="en">

<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Marçal Tineo Estevez</title>


   <link rel="stylesheet" href="css/index_style.css">
   <link rel="stylesheet" href="css/header.css">
   <link rel="stylesheet" href="css/project_card.css">
   <link rel="stylesheet" href="css/carrousell.css">
   <link rel="stylesheet" href="css/education_card.css">
   <link rel="stylesheet" href="css/tech_card.css">

   <!-- <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script> -->


   <script src="js/header.js" defer></script>
   <script src="js/img_carrousell.js" defer></script>
</head>

<body>
   <div id=" pageWrapper">
      <?php
      include 'Components/header.php';
      ?>
      <main>
         <section id="about_me">
            about_me

            <?php
            $images = [
               "Technologies/Adobe_Ai.svg",
               "Technologies/Adobe_Ps.svg",
               "Technologies/Adobe_Pt.svg",
            ];
            include "Template/Carrousell.php";
            ?>


            <!-- <div class="carrousell_wrapper" id="test">
               <div class="carrousell_row">
                  <div class="carrousell_img">
                     <img src="img/Adobe_Ai.svg" alt="">
                  </div>
                  <div class="carrousell_img">
                     <img src="img/Adobe_Ps.svg" alt="">
                  </div>
                  <div class="carrousell_img">
                     <img src="img/Adobe_Pt.svg" alt="">
                  </div>
                  <div class="carrousell_img">
                     <img src="img/Adobe_xd.svg" alt="">
                  </div>
               </div>
               <div class="carrousell_controls">
                  <div class="carrousell_prev carrousell_controls_btn">
                     <svg xmlns="http://www.w3.org/2000/svg"
                        viewBox="0 0 640 640">
                        <path fill="currentColor"
                           d="M169.4 297.4C156.9 309.9 156.9 330.2 169.4 342.7L361.4 534.7C373.9 547.2 394.2 547.2 406.7 534.7C419.2 522.2 419.2 501.9 406.7 489.4L237.3 320L406.6 150.6C419.1 138.1 419.1 117.8 406.6 105.3C394.1 92.8 373.8 92.8 361.3 105.3L169.3 297.3z" />
                     </svg>
                  </div>
                  <div class="carrousell_next carrousell_controls_btn"><svg xmlns="http://www.w3.org/2000/svg"
                        viewBox="0 0 640 640">
                        <path fill="currentColor"
                           d="M471.1 297.4C483.6 309.9 483.6 330.2 471.1 342.7L279.1 534.7C266.6 547.2 246.3 547.2 233.8 534.7C221.3 522.2 221.3 501.9 233.8 489.4L403.2 320L233.9 150.6C221.4 138.1 221.4 117.8 233.9 105.3C246.4 92.8 266.7 92.8 279.2 105.3L471.2 297.3z" />
                     </svg></div>
               </div>
            </div> -->


         </section>
         <section id="projects">
            <div class="title">
               <h1>Projects</h1>
               <div class="underline"></div>
            </div>
            <div id="projects_grid">

               <?php
               require "Components/project_card.php";
               require "Components/project_card.php";
               require "Components/project_card.php";
               require "Components/project_card.php";
               require "Components/project_card.php";
               require "Components/project_card.php";
               ?>
            </div>
         </section>
         <section id="education">
            <div class="title">
               <h1>Education</h1>
               <div class="underline"></div>
            </div>
            <div id="education_grid">
               <?php
               //load education data
               $file_path = "json/education.json";
               if (file_exists($file_path)) {
                  $data = file_get_contents($file_path);
                  $educations = json_decode($data);
                  foreach ($educations->education as $edu) {
                     include "Components/education_card.php";
                  }
               } else {
                  echo "Failed to load file: education.json";
               }
               ?>
            </div>
         </section>
         <section id="technologies">
            <div class="title">
               <h1>Technologies</h1>
               <div class="underline"></div>
            </div>
            <div id="technologies_grid">
               <?php
               //load technologies data
               $file_path = "json/technologies.json";
               if (file_exists($file_path)) {
                  $data_json = file_get_contents($file_path);
                  $data = json_decode($data_json);
                  $platforms = $data->platforms;
                  $software = $data->software;
                  $languages = $data->languages;
                  ?>
                  <div>
                     <div class="title">
                        <h2>Platforms</h2>
                        <div class="underline"></div>
                     </div>
                     <div class="tech_grid">
                        <?php
                        foreach ($platforms as $tech) {
                           include "Components/technology_card.php";
                        }
                        ?>
                     </div>
                  </div>
                  <div>
                     <div class="title">
                        <h2>Software</h2>
                        <div class="underline"></div>
                     </div>
                     <div class="tech_grid">
                        <?php
                        foreach ($software as $tech) {
                           include "Components/technology_card.php";
                        }
                        ?>
                     </div>
                  </div>
                  <div>
                     <div class="title">
                        <h2>Languages</h2>
                        <div class="underline"></div>
                     </div>
                     <div class="tech_grid">
                        <?php
                        foreach ($languages as $tech) {
                           include "Components/technology_card.php";
                        }
                        ?>
                     </div>
                  </div>

                  <?php
               }
               ?>

            </div>
         </section>
         <section id="contact">
            <div class="title">
               <h1>Contact</h1>
               <div class="underline"></div>
            </div>
         </section>
      </main>
      <footer></footer>
   </div>
</body>

</html>