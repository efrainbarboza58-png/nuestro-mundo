<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Una Última Cosa ❤️</title>

<link href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    background:#0f0f0f;
    color:white;
    font-family:'Poppins',sans-serif;
    min-height:100vh;
    overflow:hidden;
    display:flex;
    justify-content:center;
    align-items:center;
    text-align:center;
    padding:20px;
}

.container{
    max-width:900px;
}

h1{
    font-family:'Great Vibes',cursive;
    font-size:5rem;
    color:#ff4d6d;
    margin-bottom:30px;
}

.mensaje{
    opacity:0;
    transform:translateY(30px);
    transition:1.5s;
    font-size:1.3rem;
    margin:20px 0;
    line-height:1.8;
}

.visible{
    opacity:1;
    transform:translateY(0);
}

.final{
    font-size:2rem;
    color:#ff4d6d;
    font-weight:600;
    margin-top:40px;
}

.btn{
    display:inline-block;
    margin-top:40px;
    background:#ff4d6d;
    color:white;
    text-decoration:none;
    padding:15px 35px;
    border-radius:50px;
    transition:.3s;
}

.btn:hover{
    transform:scale(1.05);
}

.corazon{
    position:absolute;
    color:#ff4d6d;
    opacity:.3;
    animation:subir linear infinite;
}

@keyframes subir{

    from{
        transform:translateY(100vh);
    }

    to{
        transform:translateY(-120vh);
    }

}

@media(max-width:768px){

    h1{
        font-size:3.5rem;
    }

    .mensaje{
        font-size:1.05rem;
    }

    .final{
        font-size:1.5rem;
    }

}

</style>
</head>
<body>

<div class="container">

    <h1>❤️ Una Última Cosa ❤️</h1>

    <div id="m1" class="mensaje">
        Gracias por llegar a mi vida.
    </div>

    <div id="m2" class="mensaje">
        Gracias por quedarte cuando pudiste haberte ido.
    </div>

    <div id="m3" class="mensaje">
        Gracias por cada sonrisa, cada abrazo y cada momento compartido.
    </div>

    <div id="m4" class="mensaje">
        Gracias por convertir días normales en recuerdos inolvidables.
    </div>

    <div id="m5" class="mensaje">
        Gracias por ser mi mejor amiga, mi compañera y mi lugar seguro.
    </div>

    <div id="m6" class="mensaje">
        Y gracias por permitirme amarte.
    </div>

    <div id="m7" class="mensaje final">
        ❤️ Te amo muchísimo, Berenice ❤️
    </div>

    <a href="/menu" class="btn">
        ❤️ Volver al menú
    </a>

</div>

<script>

const mensajes = [
    "m1","m2","m3","m4","m5","m6","m7"
];

mensajes.forEach((id,index)=>{

    setTimeout(()=>{

        document.getElementById(id)
            .classList.add("visible");

    },(index+1)*2000);

});

function crearCorazon(){

    const corazon=document.createElement("div");

    corazon.classList.add("corazon");

    corazon.innerHTML="❤️";

    corazon.style.left=Math.random()*100+"vw";

    corazon.style.fontSize=
    (Math.random()*25+15)+"px";

    corazon.style.animationDuration=
    (Math.random()*8+6)+"s";

    document.body.appendChild(corazon);

    setTimeout(()=>{
        corazon.remove();
    },15000);

}

setInterval(crearCorazon,400);

</script>

</body>
</html>