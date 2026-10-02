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
   <link rel="stylesheet" href="css/landing.css">

   <!-- <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script> -->


   <script src="js/header.js" defer></script>
   <script src="js/img_carrousell.js" defer></script>
   <script src="js/project_links.js" defer></script>
</head>

<body>
   <div id=" pageWrapper">
      <?php
      include 'Components/header.php';
      ?>
      <main>
         <section id="landing">
            <div class="intro">
               <h1>Marçal<br>Tineo Estevez</h1>
               <p class="role">Desarrollador Unity & web full stack</p>
               <p class="bio">
                  Diseño y programo webs y aplicaciones que se ven bien y funcionan rápido.
                  Me gusta cuidar los detalles, desde la base de datos hasta la animación del botón.
               </p>
               <div class="actions">
                  <a class="btn primary" href="#projects">Ver proyectos</a>
                  <a class="btn" href="https://drive.proton.me/urls/1F4H2JS94M#z3Oh8bvXJme4" download>Descargar CV</a>
               </div>
            </div>

            <aside class="status" aria-label="Datos rápidos">
               <p class="availability"><span class="dot"></span>Disponible para nuevos proyectos</p>
               <dl>
                  <div>
                     <dt>Location</dt>
                     <dd>Tarragona, Catalunya</dd>
                  </div>
                  <div>
                     <dt>Languages</dt>
                     <dd>Català · Castellano · English</dd>
                  </div>
                  <div>
                     <dt>Stack habitual</dt>
                     <dd class="tags">
                        <span>Unity</span><span>JavaScript</span><span>HTML/CSS</span><span>SQL</span>
                     </dd>
                  </div>
               </dl>
            </aside>
         </section>
         <section id="projects">
            <div class="title">
               <h1>Projects</h1>
               <div class="underline"></div>
            </div>
            <div id="projects_grid">
               <?php
               //load projects
               $file_path = "json/projects.json";
               if (file_exists($file_path)) {
                  $data = file_get_contents($file_path);
                  $projects = json_decode($data);
                  foreach ($projects->projects as $project) {
                     include "Components/project_card.php";
                  }
               } else {
                  echo "Failed to load file: education.json";
               }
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