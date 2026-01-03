function accueil(){
    window.location = "accueil.php"
} 
var arr = ["images/background/IMG_6138.JPG","images/event/Screen_Shot_2022-04-17_at_3.04.27_PM.png","images/event/IMG_8466.JPG","images/event/MCTF2.JPG","images/work/20120105_025433_1.JPG"];
//dert array lithkmli kml les source ta3 les images li rani hab ndirhom
var i = 0;

function lshow(){
    
    document.imagees.src = arr[i];//document:roh html  imagees.src:roh name ta3 img roh l source ta3ha
    document.imagee.src = arr[i];
    if(i<arr.length-1){//hadi drtha bach kiylha9 i=4 i3awd ywli l i=0
        i++;
    }else{
        i=0;
    }
    
    setTimeout("lshow()",2000);//hadi fnction  setTimeout(asm ta3 function ta3k bach dirhalk chaque temps,temps)
    
}

lshow();
