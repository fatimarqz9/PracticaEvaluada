<?php

namespace app\controllers;

class ContactoController{
    

public function index(){
    return $this->view("ContactoView", ['title'=>'Contactar',
'mensaje'=>'Hola mundo desde el parametro']);
}


public function view($vista, $data=[]){
        //require_once("../app/views/Contactar.php");
        extract($data);
        if(file_exists("../app/views/$vista.php")){
            ob_start();
            include "../app/views/$vista.php";
            $content = ob_get_clean();
            return $content;
        }
        else{
            echo "vista no encotrada ../app/views/$vista.php";
        }
        return "hola desde la pagina Contactar";
    }

}

















?>