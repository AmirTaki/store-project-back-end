<?php 
    require_once "../../functions/pdo_connection.php";
    require_once "../../functions/configEdit.php";
    require_once "../../functions/check_session.php";


    $method = $_SERVER['REQUEST_METHOD'];

    switch($method){
        case "POST":
      
            $input = json_decode(file_get_contents("php://input"));
            $user = readTable ($DBName, 'SELECT * FROM users WHERE id = ?', $single = true, $execute = [$input->id]);
            if($user){
                $status = $user->status == 10 ? 0 : 10;
                operationsDatabase($DBName, "UPDATE users SET status = ? WHERE id = ? ", [$status, $input->id]);
                break;
            }
            else {
                http_response_code(150); // Unprocessable Entity
                echo json_encode(["message" => "not found user account"]);
                exit();
            }
        break;
    }


?>