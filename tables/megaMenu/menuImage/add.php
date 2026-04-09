<?php


    require_once "../../../functions/pdo_connection.php";
    require_once "../../../functions/config.php";
    require_once "../../../functions/middleware.php";

    checkAuthentication();    

    $method = $_SERVER['REQUEST_METHOD'];
    switch($method){
        case "POST" :
            if(
                
            )

            print_r($_POST['title']);
            print_r($_POST['list']);
            print_r($_POST['body']);
            print_r($_FILES['image']);
            break;        
    }