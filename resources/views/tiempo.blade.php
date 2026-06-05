<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Nuestro Tiempo Juntos ❤️</title>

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
    background:linear-gradient(135deg,#ffdde1,#ee9ca7);
    display:flex;
    justify-content:center;
    align-items:center;
    overflow:hidden;
}

.container{
    text-align:center;
    background:rgba(255,255,255,.15);
    backdrop-filter:blur(20px);
    padding:50px;
    border-radius:35px;
    box-shadow:0 20px 50px rgba(0,0,0,.15);
    max-width:900px;
    width:90%;
}

h1{
    font-family:'Great Vibes',cursive;
    font-size:4.5rem;
    color:white;
    margin-bottom:20px;
}

.subtitulo{
    color:white;
    font-size:1.1rem;
    margin-bottom:40px;
}

.contador{
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:20px;
}

.box{
    background:rgba(255,255,255,.2);
    padding:25px;
    border-radius:25px;
}

.numero{
    font-size:3rem;
    font-weight:700;
    color:white;
}

.texto{
    color:white;
    margin-top:10px;
}

.frase{
    margin-top:40px;
    color:white;
    font-size:1.2rem;
    line-height:1.8;
}

.btn{
    display:inline-block;
    margin-top:35px;
    background:white;
    color:#ff4d6d;
    text-decoration:none;
    padding:15px 30px;
    border-radius:50px;
    font-weight:600;
    transition:.3s;
}

.btn:hover{
    transform:scale(1.05);
}

.corazon{
    position:absolute;
    color:white;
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
        font-size:3rem;
    }

    .contador{
        grid-template-columns:repeat(2,1fr);
    }

    .numero{
        font-size:2rem;
    }

}

</style>
</head>
<body>

<div class="container">

    <h1>Nuestro Tiempo Juntos ❤️</h1>

    <div class="subtitulo">
        Desde el 2 de marzo de 2025
    </div>

    <div class="contador">

        <div class="box">
            <div id="dias" class="numero">0</div>
            <div class="texto">Días</div>
        </div>

        <div class="box">
            <div id="horas" class="numero">0</div>
            <div class="texto">Horas</div>
        </div>

        <div class="box">
            <div id="minutos" class="numero">0</div>
            <div class="texto">Minutos</div>
        </div>

        <div class="box">
            <div id="segundos" class="numero">0</div>
            <div class="texto">Segundos</div>
        </div>

    </div>

    <div class="frase">
        ❤️ Cada segundo contigo se ha convertido
        en un recuerdo que guardaré para siempre. ❤️
    </div>

    <a href="/menu" class="btn">
        Volver al menú ❤️
    </a>

</div>

<script>

const fechaInicio = new Date("March 2, 2025 00:00:00").getTime();

function actualizar(){

    const ahora = new Date().getTime();

    const diferencia = ahora - fechaInicio;

    const dias = Math.floor(diferencia / (1000*60*60*24));

    const horas = Math.floor(
        (diferencia % (1000*60*60*24))
        / (1000*60*60)
    );

    const minutos = Math.floor(
        (diferencia % (1000*60*60))
        / (1000*60)
    );

    const segundos = Math.floor(
        (diferencia % (1000*60))
        / 1000
    );

    document.getElementById("dias").innerHTML = dias;
    document.getElementById("horas").innerHTML = horas;
    document.getElementById("minutos").innerHTML = minutos;
    document.getElementById("segundos").innerHTML = segundos;

}

setInterval(actualizar,1000);

actualizar();

function crearCorazon(){

    let corazon = document.createElement("div");

    corazon.classList.add("corazon");

    corazon.innerHTML = "❤️";

    corazon.style.left = Math.random()*100 + "vw";

    corazon.style.fontSize =
        Math.random()*20 + 15 + "px";

    corazon.style.animationDuration =
        Math.random()*8 + 6 + "s";

    document.body.appendChild(corazon);

    setTimeout(()=>{
        corazon.remove();
    },15000);

}

setInterval(crearCorazon,500);

</script>

</body>
</html>