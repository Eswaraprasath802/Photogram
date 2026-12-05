<?php
$Username = $_POST["name_getter"];
$password = $_POST["password_getter"];
$result = password_validation($Username, $password);

if ($result) {
?>
<main class="container">
    <div class="bg-light p-5 rounded mt-3">
        <h1>Login Success</h1>
        <p class="lead">This example is a quick exercise to do basic login with html forms.</p>
    </div>
</main>
<?php
} else {
?>

  <main class="form-signin w-100 m-auto">
    <form method="POST" action="login.php">
      <div class="d-flex justify-content-center">
        <img class="mb-4"
          src="https://static.vecteezy.com/system/resources/thumbnails/044/315/174/small_2x/adorable-running-ninja-free-png.png"
          alt="Ninja" width="72" height="57">
      </div>

      <h1 class="form-signin h3 mb-3 fw-normal">Please sign in</h1>

      <div class="form-floating">
        <label for="floatingInput">Email address</label>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/hover.css/2.1.1/css/hover.css">
        <input name="name_getter" type="email" class="form-control" id="floatingInput" placeholder="name@example.com">
      </div>

      <div class="form-floating">
        <label for="floatingPassword">Password</label>
        <input name="password_getter" type="password" class="form-control" id="floatingPassword" placeholder="Password">
      </div>

      <div class="form-field text-start my-3">
        <input type="checkbox" value="remember-me" id="checkDefault" class="check">
        <label for="checkDefault">Remember me</label>
      </div>

      <button class="btn-solid theme-primary w-100 py-2 hvr-grow" type="submit">Sign in</button>
    </form>
  </main>

<?php } ?>