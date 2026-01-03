function inscrire(){
    window.location = "inscriptions.php"
}

function contact(){
    window.location = "contact.php"
}




function sauter1(){
    
    window.scrollTo({
        left:5,top:800,behavior:"smooth"
    });

}

function sauter2(){
    
    window.scrollTo({
        left:5,top:1300,behavior:"smooth"
    });

}

function sauter3(){
    
    window.scrollTo({
        left:5,top:1900,behavior:"smooth"
    });

}


var side = document.getElementsByClassName("side-bar")[0];

function sidbar(){

    if(side.style.maxHeight != 0){//rohli des chofli max-height ta3ha
        side.style.maxHeight = null;//ma3ntha kchghl 0 basah dirha null khir
        side.style.transition = ".7s";
    }else{
        side.style.maxHeight = side.scrollHeight + "px";//scrollheight hia irtifa3 tabi3i l side
        side.style.transition = ".7s"
    }


}

var arr = ["images/background/IMG_6138.JPG","images/event/Screen_Shot_2022-04-17_at_3.04.27_PM.png","images/event/IMG_8466.JPG","images/event/MCTF2.JPG","images/work/20120105_025433_1.JPG"];
//dert array lithkmli kml les source ta3 les images li rani hab ndirhom
var arrbolit = ["b1","b2","b3","b4","b5"];
var i = 0;
function lshow(){
    
    document.imagees.src = arr[i];//document:roh html  imagees.src:roh name ta3 img roh l source ta3ha
    document.getElementById(arrbolit[i]).style.background = "royalblue";
    
    if(i<arr.length-1){//hadi drtha bach kiylha9 i=4 i3awd ywli l i=0
        i++;
    }else{
        i=0;
    }
    
    setTimeout("lshow()",2000);//hadi fnction  setTimeout(asm ta3 function ta3k bach dirhalk chaque temps,temps)
    
}

lshow();
