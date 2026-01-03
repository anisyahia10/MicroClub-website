
<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta name="finish html" content="projet micro club inscription">
        <title>inscription</title>
        <link href="https://fonts.googleapis.com/css2?family=Varela+Round&display=swap" rel="stylesheet"><!--font (lkhat)-->

        <link rel="stylesheet" href="css/font-awesome.min.css"><!-- icone-->
      <!--css files--> 
        <link rel="stylesheet" href="css2/inscriptions.css">
        <link rel="stylesheet" href="css2/respence ins.css">
    </head>

    <body>




    <?php

$conn = mysqli_connect('localhost','root','','microclub') or die(mysqli_error());

if (!empty($_POST['nom']) && !empty($_POST['prenom']) && !empty($_POST['email']) && !empty($_POST['number']) && !empty($_POST['faculte']) && !empty($_POST['anneedetude']) && !empty($_POST['specialite'])) {

  
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $email = $_POST['email'];
    $number = $_POST['number'];
    $faculte = $_POST['faculte'];
    $anneedetude = $_POST['anneedetude'];
    $specialite = $_POST['specialite'];
    $motif = $_POST['motif'];
    $objectif = $_POST['objectif'];
    
    
    
    
        $req = "insert into participant (nom,prenom,email,numberr,anneetude,specialite,faculte,motif,objectif) values ('$nom','$prenom','$email','$number','$anneedetude','$specialite','$faculte','$motif','$objectif')";
    
       $res = mysqli_query($conn,$req);
       if($res){
        $aff = "votre informations sont bien enregistrées";
       }
       else{
           echo "error";
       }
       
   

}



?>





<!--get section-->

<div class="get pd-y">




       <!--section -->
           <div class="section-head">
                <h2 class="section-title">inscription</h2>
                 <span class="ligne"></span>
           </div>
 <!--end section-->

<div class="continer">
    
            <i class="fa fa-toggle-off fa-lg  iconn1" id="iconnn1"></i>
             <i class="fa fa-toggle-on fa-lg  iconn"id="iconnn"></i>
             <img src="images/Logo_-_MC_1-01 (3).svg" alt="" id="logo" onclick="accueil()">


       <div class="get-input">

                <form  method="post"  action="<?php echo $_SERVER['PHP_SELF'];?>">
                   <div class="get-fr">
                      <input type="text" placeholder="nom" name="nom" required>
                     <input type="text" placeholder="prenom" name="prenom" required>
                   </div>
                    <div class="get-fr">
                         <input type="email" placeholder="email" name="email" required>
                         <input type="number" placeholder="telephone" name="number" required>
                    </div>

                 <div class="get-fr f">
      
                      <h3>annee d'etude:</h3>
                         <div class="rd">
                              <lable>L1</lable>
                              <input type="radio" value="L1" name="anneedetude" required>
                              <lable class="l2">L2</lable>
                              <input type="radio" value="L2" name="anneedetude" required>
                              <lable class="l3">L3</lable>
                               <input type="radio" value="L3" name="anneedetude" required>
                                <lable class="m1">M1</lable>
                               <input type="radio" value="M1" name="anneedetude" required>
                               <lable class="m2">M2</lable>
                                 <input type="radio" value="M2" name="anneedetude" id="radio1" required>
                             <input type="checkbox">are you sure?
         
                            </div>

                  </div>


   

                   <div class="input-subject">
                            <input class="hj" type="text" placeholder="specialite" name="specialite" required><br>
                            <input class="hj" type="text" placeholder="faculte" name="faculte" requiredd>
                            <textarea name="motif" required placeholder="le motif d'inscription"></textarea>  
                            <textarea name="objectif" required placeholder="l'objectif attendu du club"></textarea>  

                     </div>
                <input type="submit">

            <?php
                  if (!empty($aff)){?>
                               <h5><?php echo ($aff); ?></h5>  
             <?php } ?>



       </form>

    </div>

      <div class="btn"> 
          <button onclick="statistique()">voir les statistiques de club</button>
      </div>
   </div>

</div>









 <script src="js/inscription.js"></script>

    </body>
    </html>