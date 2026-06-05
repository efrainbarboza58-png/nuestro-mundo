<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Nuestra Canción ❤️</title>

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
    background:linear-gradient(135deg,#ff758f,#ff7eb3,#ffc2d1);
    display:flex;
    justify-content:center;
    align-items:center;
    padding:20px;
    overflow:hidden;
}

.container{
    max-width:900px;
    width:100%;
    background:rgba(255,255,255,.18);
    backdrop-filter:blur(20px);
    border:1px solid rgba(255,255,255,.25);
    border-radius:35px;
    padding:50px;
    text-align:center;
    color:white;
    box-shadow:0 20px 50px rgba(0,0,0,.15);
}

h1{
    font-family:'Great Vibes',cursive;
    font-size:5rem;
    margin-bottom:10px;
}

.subtitulo{
    font-size:1.1rem;
    margin-bottom:35px;
    opacity:.95;
}

.disco{
    width:220px;
    height:220px;
    margin:20px auto 35px;
    border-radius:50%;
    background:url('{{ asset('images/fondo.jpg') }}');
    background-size:cover;
    background-position:center;
    border:8px solid rgba(255,255,255,.3);
    animation:girar 12s linear infinite;
}

@keyframes girar{

    from{
        transform:rotate(0deg);
    }

    to{
        transform:rotate(360deg);
    }

}

audio{
    width:100%;
    max-width:500px;
    margin-top:20px;
}

.carta{
    margin-top:35px;
    line-height:2;
    font-size:1rem;
}

.frase{
    margin-top:30px;
    font-size:1.3rem;
    font-weight:600;
}

.btn{
    display:inline-block;
    margin-top:35px;
    background:white;
    color:#ff4d6d;
    text-decoration:none;
    padding:15px 35px;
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
        transform:translateY(-100vh);
    }

}

@media(max-width:768px){

    .container{
        padding:30px;
    }

    h1{
        font-size:3.5rem;
    }

    .disco{
        width:170px;
        height:170px;
    }

}

</style>
</head>
<body>

<div class="container">

    <h1>Nuestra Canción ❤️</h1>

    <div class="subtitulo">
        Cada vez que escucho esta canción, pienso en ti.
    </div>

    <div class="disco"></div>

    <audio controls>
        <source src="{{ asset('music/nuestra-cancion.mp3') }}" type="audio/mpeg">
        Tu navegador no soporta audio.
    </audio>

    <div class="carta">

        Esta canción siempre tendrá algo especial para mí,
        porque me recuerda momentos, recuerdos y sentimientos
        que solamente existen cuando pienso en nosotros.

        <br><br>

        Quizá pasen los años y escuchemos muchas canciones más,
        pero esta siempre tendrá un lugar especial porque forma
        parte de nuestra historia.

    </div>

    <div class="frase">
        ❤️ Algunas historias se cuentan con palabras...
        la nuestra también se cuenta con canciones. ❤️
    </div>

    <a href="/menu" class="btn">
        ❤️ Volver al menú
    </a>

</div>

<script>

function crearCorazon(){

    const corazon=document.createElement("div");

    corazon.classList.add("corazon");

    corazon.innerHTML="❤️";

    corazon.style.left=Math.random()*100+"vw";

    corazon.style.fontSize=(Math.random()*20+15)+"px";

    corazon.style.animationDuration=(Math.random()*8+6)+"s";

    document.body.appendChild(corazon);

    setTimeout(()=>{
        corazon.remove();
    },15000);

}

setInterval(crearCorazon,500);

</script>

</body>
</html>