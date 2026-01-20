<?php 

// address localhost

$address = 'http://localhost/Store project';
define("BASE_URL", $address);


// redirect
function redirect ($url){
    header('Loaction:'. trim(BASE_URL,'/ '). '/'. trim($url, '/ '));
    exit;
}

// asset 
function asset($file){
    return trim(BASE_URL, '/ '). '/'. trim($file, '/ ');
}

// url 
function url($url){
    return trim(BASE_URL, '/ '). '/'. trim($url, '/ ');
}

// view 
function dd($var){
    echo '<pre>';
    var_dump($var);
    exit;
}

?>