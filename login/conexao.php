<?php
 function conecta(){      

    $dns      = "mysql:dbname=etimusuario;host=localhost";
    $userName = "root";
    $userPass = " ";

    try{
    $this -> pdo = new PDO($dns, $userName, $userPass);
    echo "TRUE!";
    return true;
  

    } catch(\Throwable $th){
        return false;
        echo "FALSO!";
    }

}