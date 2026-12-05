<?php include "libs/load.php"; ?>
<!doctype html>
<html lang="en" data-bs-theme="auto">

<?php load_templates("__header") ?>

<body>

  <header data-bs-theme="dark">
    
    <?php load_templates("__navbar");?>
  </header>
  <main>
    <?php load_templates("__login") ?>
  </main>
  <?php load_templates("__footer") ?>
  <script type="module" src="/php/app/assets/dist/js/bootstrap.bundle.min.js"></script>
  <script type="module" src="/php/app/assets/ExamplesLayout.astro_astro_type_script_index_0_lang.33y-hka1.js"></script>
</body>

</html>