<!DOCTYPE html>
<html>


    <head>
      
      <meta charset="utf-8">
      <meta name="finish html" content="page micro club description">
      <title>MICROI CLUB page d'accueil</title>
      <link href="https://fonts.googleapis.com/css2?family=Varela+Round&display=swap" rel="stylesheet"><!--font family-->
<!--css files-->
      <link rel="stylesheet" href="css/font-awesome.min.css"><!--file icone-->
    <!-- <link rel="stylesheet" href="css/all.min.css"> hadi version tal3a--> 
      <link rel="stylesheet" href="css/Page Accueil.css">
      <link rel="stylesheet" href="css/respence acc.css">


   
    </head>

    <body>



    <?php


$conn = mysqli_connect('localhost','root','','microclub') or die(mysqli_error());
if(!$conn) 
{
echo "<script type=text/javascript>";
echo "alert('Connexion Impossible à la base de donnee')</script>"; 
}

$reqt = "select max(id) from evenement";
$res = mysqli_query($conn,$reqt);
if(!$res){
  echo"error";
 }
 else{
  $arr = mysqli_fetch_array($res);
  $second = $arr[0]-1;
  $therd = $arr[0]-2;
 }
 

$reqt1 = "select * from evenement where id = ".$arr[0]."";
$res1 = mysqli_query($conn,$reqt1);
if(!$res1){
  echo"error";
 }
 else{
  $arr1 = mysqli_fetch_array($res1);
 }

$reqt2 = "select * from evenement where id = ".$second."";
$res2 = mysqli_query($conn,$reqt2);
if(!$res2){
  echo"error";
 }
 else{
  $arr2 = mysqli_fetch_array($res2);
 }

$reqt3 = "select * from evenement where id = ".$therd."";
$res3 = mysqli_query($conn,$reqt3);
if(!$res3){
  echo"error";
 }
 else{
  $arr3 = mysqli_fetch_array($res3);
 }


?>





        
<!-- header-->
        <div class="header">
            <div class="continer">
              <div class="claire">
                 <div class="logo"> <img src="images/Logo_-_MC_1-01 (3).svg" alt="logos"></div>
                 
                     <ul class="nav">
                       
                         <li class="ii"> <a class="active" href="#" >Page d'accueil</a> </li>
                         <li class="ii"> <a href="#" onclick="sauter1()">description</a> </li>
                         <li class="ii"> <a href="#" onclick="sauter2()">les information</a> </li>
                         <li class="ii"> <a href="#" onclick="sauter3()">evenement plus recents</a> </li>
                         <li style="color:aliceblue" onclick="sidbar()"><i class="fa fa-bars fa-2x"></i></li>  
                     </ul>
                     <div class="claire"></div>
               </div>
            </div>      
            </div>
<!--end header-->

<!--home-->
       <div class="home">
           <div class="overly">
            <div class="side-bar">
              <ul class="side">
                
                <li > <a href="qui somme nous.php">qui sommes nous</a> </li>
                <li> <a href="historique.php">historique du club</a> </li>
                <li> <a href="activites.php">activités du club</a> </li>
                <li> <a class="active" href="event.php">evenement du club</a> </li>
            </ul>
          
            </div>
           <div class="home-contint"><!--lazem di (-) sinon tahsabhalk deux classes-->
              <h1 class="title">Micro Club</h1>
              <p class="pr">est Créé en 1985 à l'USTHB, il est le premier club scientifique universitaire en Algérie. À but non lucratif, il œuvre à la vulgarisation et l'initiation à l'informatique, notamment par l'organisation de formations ciblées et d'évènements.</p>
              <button class="btn-start" onclick="inscrire()">inscription</button>
              <button class="btn-learn" onclick="contact()">connecter</button>
           </div>
        </div>

       </div>
<!--end home-->


  

<!--service section-->


<div class="service pd-y">
 
    <div class="continer">

      <div class="service-itms">
                 <!--section -->
                 <div class="section-head">
                  <h2 class="section-title">description</h2>
                 <span class="ligne"></span>
                </div>
              <!--end section-->
         <p class="service-desc">Micro Club vise non seulement à armer les étudiants d'un bagage de compétences tech- niques, par le biais de la promotion de l'infor- matique et des différents domaines IT, mais pousse aussi à la familiarisation et l'insertion au monde professionnel en encourageant le développement des relations entre notre com- munauté estudiantine et le monde de l'entre- prenariat. Nous poussons notamment les membres actifs et les adhérents du club à améliorer la production scientifique, au sein du campus en particulier, mais également sur tout le territoire national.</p> 
         <ul class="service-list">
          <li><i class=" fa fa-check"></i> <?php echo $arr1[1]; ?></li>
          <li><i class=" fa fa-check"></i> <?php echo $arr2[1]; ?></li>
          <li><i class=" fa fa-check"></i> <?php echo $arr3[1]; ?> </li>
         </ul>

      </div>
      <div class="service-itms">
         <div class="service-img">
               <img  alt="photo" name="imagees">
         </div>
         <ul class="service-bolets"><li id="b1" ></li><li id="b2"></li><li id="b3"></li><li id="b4"></li><li id="b5"></li></ul>
      </div>
      <div class="claire"></div>
    </div>

  </div>



<!--numbers section-->

<div class="numbers">
    <div class="bg">
      <div class="continer">
        
        <div class="anis-itms ">
            <i class="fa fa-phone fa-2x"></i>
          <h2>phone</h2>
          <p>06 65 65 65 65</p>
        </div>  
        <div class="anis-itms mg">
            <i class="fa fa-envelope fa-2x"></i>
          <h2>email</h2>
          <p>microclub.contact@gmail.com</p>
        </div>          
        <div class="anis-itms">
            <i class="fa fa-map-marker fa-2x"></i>
            <h2>adresse</h2>
            <p>BP 32 El Alia 16111 Bab Ezzouar, Alger.</p>
        </div>
        <div class="claire"></div>


     

      </div>

    </div>

  </div>
<!--end numbers section-->



<!--team section-->

<div class="team pd-y">
    <!--section -->
    <div class="section-head">
      <h2 class="section-title">les evenements</h2>
     <span class="ligne"></span>
     </div>
  <!--end section-->         


<div class="continer">

<div class="team-itms">
<div class="team-img">
<img src="<?php echo$arr1[4]; ?>" alt="ph">
<div class="team-overly">
</div>
</div>
<div class="team-info">
<h3 class="team-title"><?php echo$arr1[1]; ?></h3>
<h4 class="team-desc">date : <?php echo $arr1[2]; ?></h3>
<h5 class="team-desc">type : <?php echo $arr1[3]; ?></h4>
<a href="event.php">read more</a>
</div>
</div>

<div class="team-itms mg">
<div class="team-img">
<img src="<?php echo$arr2[4]; ?>" alt="ph">
<div class="team-overly">

</div>
</div>
<div class="team-info">
<h3 class="team-title"><?php echo$arr2[1]; ?></h3>
<h4 class="team-desc">date : <?php echo $arr2[2]; ?></h3>
<h5 class="team-desc">type : <?php echo $arr2[3]; ?></h4>
<a href="event.php">read more</a>
</div>
</div>

<div class="team-itms">
<div class="team-img">
<img src="<?php echo$arr3[4]; ?>" alt="ph">
<div class="team-overly">

</div>
</div>
<div class="team-info">
<h3 class="team-title"><?php echo$arr3[1]; ?></h3>
<h4 class="team-desc">date : <?php echo $arr3[2]; ?></h3>
<h5 class="team-desc">type : <?php echo $arr3[3]; ?></h4>
<a href="event.php">read more</a>
</div>
</div>
<div class="claire"></div>

</div>

</div>

<!--end team section-->




<!--footer section-->
<div class="footer">
        
    <img src="images/Logo_-_MC_1-01 (3).svg" alt="pht">
  
  <ul class="footer-liste">
    <li><a href="https://www.facebook.com/Micro.Club.USTHB/" target="_blank"><i class="fa fa-facebook"></i></a></li>
    <li><a href="https://www.youtube.com/channel/UCoC4e-jxPVtk1S2vtByFXWg" target="_blank"><i class="fa fa-youtube"></i></a></li>
    <li><a href="https://twitter.com/MicroClub2015" target="_blank"><i class="fa fa-twitter"></i></a></li>
    <li><a href="https://www.linkedin.com/in/micro-club-usthb/" target="_blank"><i class="fa fa-linkedin"></i></a></li>
    <li><a href="https://microclub.net/" target="_blank"><i class="fa fa-google-plus"></i></a></li>
    <li><a href="https://www.instagram.com/microclub_usthb/" target="_blank"><i class="fa fa-instagram"></i></a></li>

  </ul>
  <p class="footer-text">copyright &copy;2022 all right recervid right yahia anis </p>

</div>




  <script src="js/Page Accueil.js"></script>
    </body>
    
</html>