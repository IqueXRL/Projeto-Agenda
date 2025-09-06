<?php

    $host="localhost";
    $dbname="agenda";
    $pass="";
    $user = "root";

    try {

        $conn = new PDO("mysql:host=$host;dbname=$dbname",$user, $pass);

        // Ativar modo de erros
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    } catch(PDOException $e){
        //error in conection
        $error = $e->getMessage();
        echo "Error: $error";
    }