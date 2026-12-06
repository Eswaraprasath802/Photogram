<?php
class User
{
  public static function singnup($username,$password,$email,$phone,$conn)
  {
    $stmt = mysqli_prepare($conn, "INSERT INTO auth (Username, Password, Email, Phone) VALUES (?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "ssss", $username, $password, $email, $phone);

    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    return $ok ? true : "Registration failed!";
  }
}
