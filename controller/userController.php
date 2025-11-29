<?php

    if(isset($_POST['btnlogin']))
    {
        $email = $_POST['email'];
        $password = $_POST['password'];

        
        // Validation des données 
        if(!(filter_var($email, FILTER_VALIDATE_EMAIL)) || strlen($password) < 8) 
        {
            $error = "Email ou mot de passe incorrecte.";
            header("Location:login?error=$error");
        }
        else 
        {
             //TODO : Authentification user dans la BD
            header("Location:listeContact");
        }
           
    }
?>