<?php


    require_once "../../../functions/pdo_connection.php";
    require_once "../../../functions/config.php";
    require_once "../../../functions/middleware.php";

    checkAuthentication();    

    $method = $_SERVER['REQUEST_METHOD'];
    switch($method){
        case "POST" :
            if(
                isset($_FILES['image']) && $_FILES['image']['name'] !== "" and
                isset($_POST['title']) && $_POST['title'] !== "" and 
                isset($_POST['body']) &&  $_POST['body'] !== "" and
                isset($_POST['list']) && $_POST['list'] !== ""
            ){
                // check list 
                $checkList =  readTable ($DBName, "SELECT * FROM menulist WHERE list = ?", $single = true, $execute = [$_POST['list']]);
                if($checkList){

                    // check title 
                    $checkTitle =  readTable ($DBName, "SELECT * FROM menu WHERE title = ?", $single = true, $execute = [$_POST['title']]);
                    if($checkTitle){

                        // check security image 
                        $checkImage = checkImageMultipart('image')
                        if($checkImage){
                            print_r($_POST['title']);
                            print_r($_POST['list']);
                            print_r($_POST['body']);
                            print_r($_FILES['image']);
                            break;  
                        }
                        else {
                            http_response_code(405); 
                            echo json_encode(["message" => "warning ??? call back project to panelAdmin login to projects !!"]);
                            exit();    
                        }
                    }
                    else {
                        http_response_code(405); 
                        echo json_encode(["message" => "warning ??? call back project to panelAdmin login to projects !!"]);
                        exit();    
                    }
    
                }
                else {
                    http_response_code(405); 
                    echo json_encode(["message" => "warning ??? call back project to panelAdmin login to projects !!"]);
                    exit();    
                }
               

            }
            else {
                http_response_code(422); 
                echo json_encode(["message" => "title & list & body & image  is requierd !!"]);
                exit();
            }
    }