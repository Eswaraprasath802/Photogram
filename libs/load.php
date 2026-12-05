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

?>