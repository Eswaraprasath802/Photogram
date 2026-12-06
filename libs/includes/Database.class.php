<?php

class Database{
  public static $conn=null;
  public static function getConnetion(){
    if (Database::$conn==null){
          $servername = "127.0.0.1";
          $username   = "Eswar";
          $password   = "Ch3COONA@123";
          $dbname     = "Eswar_web";
          $port       = 3307;
          $conn = mysqli_connect($servername, $username, $password, $dbname, $port);
          if (!$conn) {
              print "Connection failed";
          }else{
            Database::$conn=$conn;
            return Database::$conn;
          }
    }
    else{
      return Database::$conn;
    }
}
  }

