<?php
session_start();
include_once "config.php";
$Pname = mysqli_real_escape_string($conn, $_POST['Pname']);
$Nname = mysqli_real_escape_string($conn, $_POST['Nname']);
$email = mysqli_real_escape_string($conn, $_POST['email']);
$password = mysqli_real_escape_string($conn, $_POST['password']);

if (!empty($Pname) && !empty($Nname) && !empty($email) && !empty($password)) {
    // let's check user email is valid or not (vérifions si l'e-mail de l'utilisateur est valide ou non)
    if (filter_var($email, FILTER_VALIDATE_EMAIL)) { //if email is valid (si l'e-mail est valide)
        // let's check that email already exist in the database or not (vérifions que l'email existe déjà dans la base de données ou non)
        $sql = mysqli_query($conn, "SELECT email FROM users WHERE email = '{$email}'");
        if (mysqli_num_rows($sql) > 0) { // if email already exist (si l'e-mail existe déjà)
            echo "$email - Cet email existe déjà !";
        } else {
            //let's check user upload file or not (vérifions si l'utilisateur a téléchargé le fichier ou non)
            if (isset($_FILES['image'])) { // if file is uploaded (si le fichier est téléchargé)
                $img_name = $_FILES['image']['name']; //getting user uploaded img name (obtenir le nom de l'image téléchargée par l'utilisateur)
                //$img_type = $_FILES['image']['type']; //getting user upload img type (obtenir le type d'image téléchargée par l'utilisateur)
                $tmp_name = $_FILES['image']['tmp_name']; //this temporary name is used to save/move file in out forlder (ce nom temporaire est utilisé pour enregistrer/déplacer le fichier dans notre dossier)

                //let's explode image and get the last extension like jpg png (explosons l'image et obtenons la dernière extension comme jpg png)
                $img_explode = explode('.', $img_name);
                $img_ext = end($img_explode); //here we get the extension of an user uploaded img file (ici, nous obtenons l'extension d'un fichier img téléchargé par l'utilisateur)

                $extensions = ['png', 'jpeg', 'jpg']; //these are some valid img ext and we've store them in array (ce sont des extensions d'image valides et nous les avons stockées dans un tableau)
                if (in_array($img_ext, $extensions) === true) { //if user uploaded img ext is matched whit any array extentions (si le texte de l'image téléchargée par l'utilisateur correspond à des extensions de tableau)
                    $time = time(); //this will return us current time.. (cela nous renverra l'heure actuelle.)
                    //we need this time beacause when you uploading user img to in our folder we rename user file with current time (nous avons besoin de ce temps car lorsque vous téléchargez l'image de l'utilisateur dans notre dossier, nous renommons le fichier utilisateur avec l'heure actuelle)
                    //so all the image file will have a unique name (donc tous les fichiers image auront un nom unique)
                    //let's move the user uploaded img to our particular folder (déplaçons l'image téléchargée par l'utilisateur vers notre dossier particulier)
                    $new_img_name = $time . $img_name;

                    if (move_uploaded_file($tmp_name, "images/" . $new_img_name)) { //if user upload img move to our folder successfully (si l'utilisateur télécharge l'image, déplacez-la vers votre dossier avec succès)
                        $status = "Active now"; //once user signed up then his status will be active now (une fois l'utilisateur inscrit, son statut sera désormais actif)
                        $random_id = rand(time(), 10000000); //creating random id for user (création d'un identifiant aléatoire pour l'utilisateur)


                        //let's insert all user data inside table (insérons toutes les données utilisateur dans le tableau)
                        $sql2 = mysqli_query($conn, "INSERT INTO users (unique_id, Pname, Nname, email, password, img, status)
                                            VALUES ({$random_id}, '{$Pname}', '{$Nname}', '{$email}', '{$password}', '{$new_img_name}', '{$status}')");
                        if ($sql2) { //if these date inerted (si ces dates sont inertes)
                            $sql3 = mysqli_query($conn, "SELECT * FROM users WHERE email = '{$email}'");
                            if (mysqli_num_rows($sql3) > 0) {
                                $row = mysqli_fetch_assoc($sql3);
                                $_SESSION['unique_id'] = $row['unique_id']; //using this session we used user unique_id in other php file (en utilisant cette session, nous avons utilisé l'identifiant unique de l'utilisateur dans un autre fichier PHP)
                                echo "Succès";
                            }
                        } else {
                            echo "Une erreur s'est produite !";
                        }
                    }
                } else {
                    echo "Veuillez sélectionner un fichier image - jpeg, jpg, png !";
                }
            } else {
                echo "Veuillez sélectionner votre photo de profil !";
            }
        }
    } else {
        echo "$email - Ce n'est pas un email valide !";
    }
} else {
    echo "Les champs de saisie sont obligatoires !";
}
