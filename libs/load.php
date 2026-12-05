<?php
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

function database_connection(){
  $servername = "127.0.0.1";
  $username   = "Eswar";
  $password   = "Ch3COONA@123";
  $dbname     = "Eswar_web";
  $port       = 3307;

  $conn = mysqli_connect($servername, $username, $password, $dbname, $port);
  if (!$conn) {
    return false;
  }
  mysqli_set_charset($conn, "utf8mb4");
  return $conn;
}

// Returns true on success, or an error message string on failure
function signup_user($username, $password, $email, $phone){
  $conn = database_connection();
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
  $stmt = mysqli_prepare($conn, "INSERT INTO auth (Username, Password, Email, Phone) VALUES (?, ?, ?, ?)");
  mysqli_stmt_bind_param($stmt, "ssss", $username, $password, $email, $phone);
  $ok = mysqli_stmt_execute($stmt);

  mysqli_stmt_close($stmt);
  mysqli_close($conn);

  return $ok ? true : "Registration failed!";
}
?>