function accueil(){
    window.location = "accueil.php"
}     

function statistique(){
    window.location = "statistique.php"
} 

var x = document.getElementById('iconnn1');
    var y = document.getElementById('iconnn');
    var h = document.getElementsByClassName('get')[0];
    var b = document.getElementById('button1');
    x.onclick=function(){
        x.style.transform = 'scale(0)'; 
        
        y.style.transform = 'scale(1)'; 
    
        h.classList.add("colorbck");
    
    
    }
    y.onclick=function(){
        y.style.transform = 'scale(0)';
        x.style.transform = 'scale(1)'; 
        h.classList.remove("colorbck");
        
        
    }
