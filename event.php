<!DOCTYPE html>
<html>
<head>
  <title>MICRO CLUB evenement</title>
  <meta charset="utf-8"/>
  <meta name="description" content="projet micro club evenement">
  <link rel="stylesheet" href="css/font-awesome.min.css"><!--file icone-->
  <link rel="stylesheet" href="css2/evenement.css"><!--hada ta3 icone-->
  <link rel="stylesheet" href="css2/evenementrespence.css">


</head>

<body>

<?php


$conn = mysqli_connect('localhost','root','','microclub') or die(mysqli_error());
$reqt = "select * from evenement";
$res = mysqli_query($conn,$reqt);
if(!$res){
    echo"error";
}else{
    $arr = mysqli_fetch_All($res);
}


?>




<!--header section-->

<div class="header">
   
        <div class="heading-left">
        <img src="images/Logo_-_MC_1-01 (3).svg" alt="logos" id="logo" onclick="accueill()">
            <h2>welcom to micro club <span>events</span></h2>
            <button id="but" onclick="lshow()" >get more</button>
        </div>

        <div class="heading-right">
            <img src="images/work/20120105_025433_1.jpg" name="image" alt="image">
           
        </div>

       <div class="claire"></div>
    

</div>

<!--ragna section-->
<div class="ragna">
    <div class="continer">
        <div class="ragna-left">
            <h2 onclick="sauter1()" style="cursor: pointer;">les evenements</h2>
            <p>Micro Club a pour coutume d'organiser, chaque année, une série d'événements exclusifs qui ont su gagner une grande popularité estudiantine et médiatique.
                
            </p>
            <button onclick="show()" ondblclick="hid()">learn more</button>

        </div>

        <div class="ragna-right" id="click">
            <p ><i class="fa fa-arrow-right fa-lg"></i><?php echo $arr[0][1]; ?></p>
            <p><i class="fa fa-arrow-right fa-lg"></i><?php echo $arr[1][1]; ?></p>
            <p><i class="fa fa-arrow-right fa-lg"></i><?php echo $arr[2][1]; ?></p>
            <p><i class="fa fa-arrow-right fa-lg"></i><?php echo $arr[3][1]; ?></p>
            <p><i class="fa fa-arrow-right fa-lg"></i><?php echo $arr[4][1]; ?></p>
            <p><i class="fa fa-arrow-right fa-lg"></i><?php echo $arr[5][1]; ?></p>
            <p><i class="fa fa-arrow-right fa-lg"></i><?php echo $arr[6][1]; ?></p>

            
        </div>
        <div class="claire"></div>
    </div>

</div>

<!--pharetra section-->
<div class="pharetra">
    <div class="continer">
        <div class="first">
      <!--  <img src="images/event/Screen_Shot_2022-04-17_at_3.04.27_PM.png" alt="photo" >-->
            <img src="<?php echo$arr[0][4]; ?>" alt="photo" >
            <div class="first-info">
               <h2>1-<?php echo$arr[0][1]; ?>:</h2>
               <h3>date : <?php echo $arr[0][2]; ?></h3>
                <h4>type : <?php echo $arr[0][3]; ?></h4>
                <p>Micro Club Capture The Flag est un salon autour
                     de la cyber-sécurité, englobant conférences, tables
                      rondes et une compéti- tion nationale. Le but de MCTF
                       est de permet- tre aux participants de découvrir et
                        maîtriser de nouvelles technologies ainsi que de
                         développer de nouvelles compétences. Micro-Club tient à organiser un
                            événement en rapport avec la sécurité informatique
                             en Vue de rassembler enthousiastes du domaine et
                              éventuels recruteurs.</p>
                   
            </div>
         <div class="claire"></div>
        </div>

        <div class="first">
            <!--  <img src="images/event/MCTF1.JPG" alt="photo" >-->
            <img src="<?php echo$arr[1][4]; ?>" alt="photo">
            <div class="first-info">
                <h2>2-<?php echo $arr[1][1]; ?></h2>
                <h3>date : <?php echo $arr[1][2]; ?></h3>
                <h4>type : <?php echo $arr[1][3]; ?></h4>
                <p>Red Hat Training Camp est une formation certifiée de 3 jours qui concerne les technologies Red Hat. Le stage est animé par Dr. Le but est de permettre aux étudiants d'acquérir une expérience sur le système d'administration linux, virtualisation et cloud computing sur un niveau débutant-intermédiaire.</p>
        
        

            </div>
         <div class="claire"></div>
        </div>

        <div class="first">
            <!--  <img src="images/event/IMG_7783.JPG" alt="photo" >-->
            <img src="<?php echo$arr[2][4]; ?>" alt="photo">
            <div class="first-info">
                <h2>3-<?php echo $arr[2][1]; ?></h2>
                <h3>date : <?php echo $arr[2][2]; ?></h3>
                <h4>type : <?php echo $arr[2][3]; ?></h4>
                <p>Pionnier du développement vidéoludique et première initiative à introduire ce domaine en Algérie, Algeria Game Challenge, anciennement nommé «XNA» d'après le Framework de Micro- soft, est un concours de développement de jeux vidéo destiné aux passionnés du domaine vidéoludique aux quatre coins du pays. Ce concours vise à lancer les participants dans un processus d'exploration du métier de développeur de jeux vidéo, afin d'attirer les investisseurs dans ce secteur.</p>
               
            </div>
         <div class="claire"></div>
        </div>


        <div class="first">
        <!--  <img src="images/event/IMG_7766.JPG" alt="photo" >-->
            <img src="<?php echo$arr[3][4]; ?>" alt="photo">
            <div class="first-info">
                <h2>4-<?php echo $arr[3][1]; ?></h2>
                <h3>date : <?php echo $arr[3][2]; ?></h3>
                <h4>type : <?php echo $arr[3][3]; ?></h4>
                <p>Algeria Disrupt est la première édition de « Algeria Disrupt: the annual startup confer- ence » organisée, au CIC : Centre Internation- al des Conférences, par le ministère de la micro entreprise, start up et de l'économie de la connaissance en collaboration avec le club CELEC et avec l'aide et la participation du Micro Club.</p>

            </div>
         <div class="claire"></div>
        </div>


        <div class="first">
            <!--  <img src="images/event/IMG_20220305_112439.jpg" alt="photo" >-->
            <img src="<?php echo$arr[4][4]; ?>" alt="photo">
            <div class="first-info">
                <h2>5-<?php echo $arr[4][1]; ?></h2>
                <h3>date : <?php echo $arr[4][2]; ?></h3>
                <h4>type : <?php echo $arr[4][3]; ?></h4>
                <p>Algeria2.0 est le plus grand événement WEB et TIC en Afrique. Il est considéré comme "le carrefour international des professionnels des TIC et du WEB 2.0". Il a pour but d'assurer une mutation vers un avenir numérique. Il crée toutes sortes d'opportunités de dévelop- pement du pays et du continent.</p>

            </div>
         <div class="claire"></div>
        </div>

        <div class="first">
            <!--  <img src="images/event/IMG_1951.JPG" alt="photo" >-->
            <img src="<?php echo$arr[5][4]; ?>" alt="photo">
            <div class="first-info">
            <h2>6-<?php echo $arr[5][1]; ?></h2>
                <h3>date : <?php echo $arr[5][2]; ?></h3>
                <h4>type : <?php echo $arr[5][3]; ?></h4>

                <p>C'est une série d'événements mondiaux simultanés
                   conçus pour susciter une passion pour la technologie
                    dans votre communauté locale, l'événement compren-
                    dra 3 parties: Learn, Build et Share.</p>
            </div>
         <div class="claire"></div>
        </div>

        <div class="first">
            <!--  <img src="images/event/IMG_8303.JPG" alt="photo" >-->
            <img src="<?php echo$arr[6][4]; ?>" alt="photo">
            <div class="first-info">
            <h2>7-<?php echo $arr[6][1]; ?></h2>
                <h3>date : <?php echo $arr[6][2]; ?></h3>
                <h4>type : <?php echo $arr[6][3]; ?></h4>
                <p>Hacktoberfest2020:
                 Hacktoberfest est une célébration de l'open source qui
                 dure un mois, du ler au 31 Octobre de chaque année.
                 Présenté par Digital OCEAN, Inc., l'évènement existe
                 depuis 6 ans et est sponsorisé par GitHub dans le but
                d'inciter les gens à la contribution à l'Open Source..</p>
                
            </div>
         <div class="claire"></div>
        </div>

 

    </div>

</div>


 <!--footer section-->

<!--footer section-->
<div class="footer">
        
    <img src="images/Logo_-_MC_1-01 (3).svg" alt="pht" onclick="accueill()">
  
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








    
<script src="js/evenement.js"></script>

</body>
</html>