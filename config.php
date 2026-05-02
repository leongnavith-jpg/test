<?php
    try{
        $conn  = new mysqli('localhost','root','','gellery_db',3307);
        // if($conn){
        //     echo 'connection successfully';
        // }else{
        //     echo 'error connection';
        // }
    }catch(Exception $e){
        echo ''.$e->getMessage();
    }
    ?>