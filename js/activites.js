function accueil(){
    window.location = "accueil.php"
} 
var i = 0;
  var colorr = ['red','blue','orange','black','green','grey'];
  function anis(){





  document.bgColor= colorr[i];
    if(i<colorr.length-1){//hadi drtha bach kiylha9 i=4 i3awd ywli l i=0
        i++;
    }else{
        i=0;
    }
    
    setTimeout("anis()",2000);//hadi fnction  setTimeout(asm ta3 function ta3k bach dirhalk chaque temps,temps)
    
}




anis();
  