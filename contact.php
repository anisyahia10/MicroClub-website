
<!DOCTYPE html>
<html>
<head>
  <title>MICRO CLUB contacte</title>
  <meta charset="utf-8"/>
  <meta name="description" content="contactez nous pour mieux comprandre">
  <link rel="stylesheet" href="css/font-awesome.min.css"><!--hada ta3 icone-->


<link rel="stylesheet" href="css2/contact.css">
<link rel="stylesheet" href="css2/contactrespence.css">
</head>

<body>



    <div class="heider">

<div class="continer">

    <div class="section-head">
    <img src="images/Logo_-_MC_1-01 (3).svg" alt="" id="logo" onclick="accueil()">
        <h2 class="section-title">contactez nous</h2>
        <div class="claire"></div>
       <span class="ligne"></span>
       
        <p>pour toute eclaricissements , merci de nous contacter</p>
        

      </div>
    

<!--form section-->
<div class="forms">
    <div class="continer">
        <div class="inputs">
            <h2>envoyer un message</h2>
    
            <form method="post" action="">
                <input type="text" placeholder="Name" name="userName" id="nameF">
                <input type="text" placeholder="subject" name="userName" id="subjectF">
                <input type="email" placeholder="Email"  name="userEmail" id="emailF">
                <textarea cols="40" rows="10" placeholder="Message" name="userMessage" id="messageF"></textarea>
                <input type="submit" value="envoyer" name="send" onclick="sendmail()">

            </form>

        </div>

        <div class="links">
        <a id="par4" href="https://microclub.net/" target="_blank"><i class="fa fa-google-plus"></i>microclub.net</a> 
           <a id="par1" href="https://twitter.com/MicroClub2015" target="_blank"><i class="fa fa-twitter"></i>twitter.com/untitled-tld</a> 
           <a id="par3" href="https://www.instagram.com/microclub_usthb/" target="_blank"><i class="fa fa-instagram"></i>instagram.com/untitled-tld</a>
           <a id="par2" href="https://www.facebook.com/Micro.Club.USTHB/" target="_blank"><i class="fa fa-facebook"></i>facebook.com/untitled-tld</a> 
           <a id="par5" href="https://vymaps.com/DZ/Micro-Club-Usthb-1031725513516853/" target="_blank"><i class="fa fa-home"></i>32 El Alia 16111 Bab Ezzouar, Alger.</a> 

        </div>
        <div class="claire"></div>

    </div>
</div>
</div>

</div>







<script src="js/contact.js"></script>  
</body>
</html>