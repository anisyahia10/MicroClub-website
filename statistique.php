<!DOCTYPE html>
<html>
<head>
  <title>MICRO CLUB historique</title>
  <meta charset="utf-8"/>
  <meta name="description" content="micro club description">
  <link rel="stylesheet" href="css/font-awesome.min.css"><!--file icone-->
  <link rel="stylesheet" href="css2/statistique.css"><!--hada ta3 icone-->
  <link rel="stylesheet" href="css2/historirespence.css">
  

</head>

<body>

<?php
$conn = mysqli_connect('localhost','root','','microclub') or die(mysqli_error());

$rqttt1 = "select faculte,count(*) from participant group by (faculte)";
$ress1 = mysqli_query($conn,$rqttt1);
$arrr = mysqli_fetch_All($ress1);




$rqttt2 = "select anneetude,count(*) from participant group by (anneetude)";
$ress2 = mysqli_query($conn,$rqttt2);
$arrr2 = mysqli_fetch_All($ress2);


?>



<div class="main">
    <div class="header">
        <div class="continer">
          <div class="claire">
             <div class="logo"> <img src="images/Logo_-_MC_1-01 (3).svg" alt="logos" onclick="accueil()"></div>
             
                 <div class="nav">
                     <h1><a href="#">les statistiques </a></h1>
                 </div>
                 <div class="claire"></div>
           </div>
        </div>      
        </div>




    
<div class="continer">
            

             
            


<div class="statf">
      

    <div class="container">
        <div class="item">la faculte </div> 
        <div class="item">le nombre dinscription</div>
        <?php  foreach($arrr as $val) {?>

            <div class="item"><?php echo $val[0];?></div> 
        <div class="item"><?php echo $val[1];?></div>
               
           <?php }?>


    </div>



</div>
         
<div class="stata">
      
    <div class="container">
              <div class="item">l'annee d'etude </div> 
              <div class="item">le nombre dinscription</div>
              <?php  foreach($arrr2 as $va) {?>
      
                  <div class="item"><?php echo $va[0];?></div> 
              <div class="item"><?php echo $va[1];?></div>
                     
                 <?php }?>
      
      
              </div>
      
      
      
      
      
    </div>


</div>


</div>
</div>

<script>
function accueil(){
    window.location = "accueil.php"
} 

</script>
</body>
</html>