<?php
include_once "includes/Database.class.php";
include_once "includes/User.class.php";
function load_templates($name){
  include $_SERVER["DOCUMENT_ROOT"]."/php/app/templates/$name.php";
}

function password_validation($username,$password){
  if ($username == "eswaraprasath74@gmail.com" and $password=="CH3COONA"){
    return True;
  }
  else{
    return False;
  }
}

// Returns true on success, or an error message string on failure
function signup_user($username, $password, $email, $phone){
  $conn=Database::getConnetion();
  if (!$conn) {
    return "Database connection failed!";
  }

  // Duplicate check
  $stmt = mysqli_prepare($conn, "SELECT Id FROM auth WHERE Email = ? OR Username = ? LIMIT 1");
  mysqli_stmt_bind_param($stmt, "ss", $email, $username);
  mysqli_stmt_execute($stmt);
  mysqli_stmt_store_result($stmt);
  $exists = mysqli_stmt_num_rows($stmt) > 0;
  mysqli_stmt_close($stmt);

  if ($exists) {
    mysqli_close($conn);
    return "Username or email already exists!";
  }

  // Insert
  return User::singnup($username,$password,$email,$phone,$conn);

}
?>