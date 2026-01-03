function accueil(){
    window.location = "accueil.php"
} 

function sendmail(){
        var name = document.getElementById("nameF").value;
        var email = document.getElementById("emailF").value;
        var subject = document.getElementById("subjectF").value;
        var msg = document.getElementById("messageF").value;
        var bodym="name:"+name+"%0d%0aemail:"+email+"%0d%0a%0d%0a"+msg;
        window.location.href= "mailto:contact@microclub.net?subject="+subject+"&body="+bodym;
    }
