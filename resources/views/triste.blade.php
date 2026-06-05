<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Ábreme cuando estés triste ❤️</title>

<link href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    font-family:'Poppins',sans-serif;
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background:linear-gradient(135deg,#ffd6e0,#ffeef3);
    overflow:hidden;
    padding:20px;
}

.contenedor{
    text-align:center;
}

.sobre{
    width:320px;
    height:220px;
    margin:auto;
    position:relative;
    cursor:pointer;
    transition:.5s;
}

.sobre-base{
    width:100%;
    height:100%;
    background:#ff6b81;
    border-radius:0 0 15px 15px;
    position:absolute;
    bottom:0;
}

.sobre-tapa{
    width:100%;
    height:120px;
    background:#ff4d6d;
    position:absolute;
    top:0;
    clip-path:polygon(0 0,100% 0,50% 100%);
    transform-origin:top;
    transition:1s;
}

.abierto .sobre-tapa{
    transform:rotateX(180deg);
}

.btn{
    margin-top:30px;
    background:#ff4d6d;
    color:white;
    border:none;
    padding:15px 30px;
    border-radius:50px;
    cursor:pointer;
    font-size:1rem;
}

.carta{
    display:none;
    max-width:900px;
    margin:auto;
    background:white;
    padding:50px;
    border-radius:30px;
    box-shadow:0 20px 60px rgba(0,0,0,.15);
    text-align:left;
    animation:aparecer 1s ease;
}

.carta h1{
    text-align:center;
    font-family:'Great Vibes',cursive;
    color:#ff4d6d;
    font-size:4rem;
    margin-bottom:30px;
}

.carta p{
    line-height:2;
    color:#555;
    margin-bottom:15px;
}

.final{
    margin-top:30px;
    text-align:center;
    color:#ff4d6d;
    font-weight:600;
    font-size:1.2rem;
}

.volver{
    display:inline-block;
    margin-top:30px;
    background:#ff4d6d;
    color:white;
    text-decoration:none;
    padding:15px 30px;
    border-radius:50px;
}

@keyframes aparecer{

    from{
        opacity:0;
        transform:translateY(30px);
    }

    to{
        opacity:1;
        transform:translateY(0);
    }

}

.corazon{
    position:absolute;
    color:white;
    opacity:.4;
    animation:subir linear infinite;
}

@keyframes subir{

    from{
        transform:translateY(100vh);
    }

    to{
        transform:translateY(-100vh);
    }

}

@media(max-width:768px){

    .carta{
        padding:25px;
    }

    .carta h1{
        font-size:2.8rem;
    }

}

</style>
</head>
<body>

<div class="contenedor" id="inicio">

    <div class="sobre" id="sobre">

        <div class="sobre-tapa"></div>

        <div class="sobre-base"></div>

    </div>

    <button class="btn" onclick="abrirCarta()">
        💌 Ábreme
    </button>

</div>

<div class="carta" id="carta">

    <h1>Para ti ❤️</h1>

    <p>
        Mi amor:
    </p>

    <p>
        Si estás leyendo esto, probablemente no estás teniendo uno de tus mejores días.
    </p>

    <p>
        Quiero que recuerdes algo muy importante: no estás sola.
    </p>

    <p>
        Tal vez hoy te sientas cansada, confundida o simplemente triste,
        pero quiero que recuerdes la increíble persona que eres.
    </p>

    <p>
        Eres fuerte incluso cuando no te das cuenta.
        Eres valiente incluso cuando tienes miedo.
        Eres especial incluso cuando dudas de ti misma.
    </p>

    <p>
        Y sobre todo, eres profundamente amada.
    </p>

    <p>
        Si pudiera estar contigo en este momento, te abrazaría fuerte
        y te recordaría todo lo bueno que hay dentro de ti.
    </p>

    <p>
        No importa cuántos días difíciles lleguen,
        quiero que recuerdes que siempre tendrás un lugar seguro en mi corazón.
    </p>

    <p>
        Porque yo creo en ti.
        Porque te admiro.
        Porque te amo.
    </p>

    <div class="final">
        ❤️ Con amor, Bob ❤️
    </div>

    <center>
        <a href="/menu" class="volver">
            Volver al menú ❤️
        </a>
    </center>

</div>

<script>

function abrirCarta(){

    document.getElementById("sobre")
        .classList.add("abierto");

    setTimeout(()=>{

        document.getElementById("inicio")
            .style.display="none";

        document.getElementById("carta")
            .style.display="block";

    },1000);

}

function crearCorazon(){

    const corazon=document.createElement("div");

    corazon.classList.add("corazon");

    corazon.innerHTML="❤️";

    corazon.style.left=Math.random()*100+"vw";

    corazon.style.fontSize=
        (Math.random()*20+15)+"px";

    corazon.style.animationDuration=
        (Math.random()*8+6)+"s";

    document.body.appendChild(corazon);

    setTimeout(()=>{
        corazon.remove();
    },15000);

}

setInterval(crearCorazon,500);

</script>

</body>
</html>