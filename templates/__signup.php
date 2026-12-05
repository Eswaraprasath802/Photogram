<?php

$message = "";
$success = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username         = trim($_POST["username"] ?? "");
    $email            = trim($_POST["email"] ?? "");
    $password         = $_POST["password"] ?? "";
    $confirm_password = $_POST["confirm_password"] ?? "";
    $phone            = trim($_POST["phone"] ?? "");

    if ($password !== $confirm_password) {
        $message = "Passwords do not match!";
    } else {
        $result = signup_user($username, $password, $email, $phone);

        if ($result === true) {
            $success = true;
            $message = "Signup successful!";
        } else {
            $message = $result;
        }
    }
}
?>

<div class="form-signup w-100 m-auto">

  <form method="POST" action="">

    <div class="d-flex justify-content-center">
      <img class="mb-4"
        src="https://static.vecteezy.com/system/resources/thumbnails/044/315/174/small_2x/adorable-running-ninja-free-png.png"
        alt="Ninja" width="72" height="57">
    </div>

    <h1 class="h3 mb-3 fw-normal">Create Account</h1>

    <div class="mb-3">
      <label for="username" class="form-label">Full Name</label>
      <input type="text" class="form-control" id="username" name="username" required>
    </div>

    <div class="mb-3">
      <label for="email" class="form-label">Email address</label>
      <input type="email" class="form-control" id="email" name="email" required>
    </div>

    <div class="mb-3">
      <label for="password" class="form-label">Password</label>
      <input type="password" class="form-control" id="password" name="password" required>
    </div>

    <div class="mb-3">
      <label for="confirm_password" class="form-label">Confirm Password</label>
      <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
    </div>

    <div class="mb-3">
      <label for="phone" class="form-label">Phone Number</label>
      <input type="tel" class="form-control" id="phone" name="phone" required>
    </div>

    <button class="btn btn-primary w-100 py-2" type="submit">
      Create Account
    </button>

    <p class="mt-3 text-center">
      Already have an account?
      <a href="login.php">Login</a>
    </p>

  </form>

</div>

<?php if ($message !== ""): ?>

<script>
alert(<?= json_encode($message) ?>);

<?php if ($success): ?>
window.location.href = "login.php";
<?php endif; ?>
</script>

<?php endif; ?>