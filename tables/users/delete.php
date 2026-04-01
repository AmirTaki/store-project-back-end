<?php


    require_once "../../functions/pdo_connection.php";
    require_once "../../functions/configEdit.php";
    require_once "../../functions/check_session.php";

    $method = $_SERVER['REQUEST_METHOD'];

    switch($method){
        case "DELETE";

            print_r('ok');
            break;
    }
?>