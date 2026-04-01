<?php 
    require_once "../../functions/pdo_connection.php";
    require_once "../../functions/config.php";
    require_once "../../functions/check_session.php";


    $method = $_SERVER['REQUEST_METHOD'];

       switch($method){
        case "GET":
            $path = explode('/', $_SERVER['REQUEST_URI']);
            // break;
            if(isset($path[6]) && is_numeric($path[6])){
                $user = readTable ($DBName, 'SELECT * FROM users WHERE id = ?', $single = true, $execute = [$path[6]]);

                if($user){
                
                    $status =  ($user->status == 10) ? 0 : 10;
                    operationsDatabase($DBName, "UPDATE users SET status = ? WHERE id = ? ", [$status, $path[6]]);
                
                    // reading
                    $users = readTable ($DBName, "SELECT * from users", $single = false, $execute = null);
                    echo json_encode($users);
                    break;
                }
                break;
            }
       }


?>