<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Nuestro Mundo ❤️</title>

<link href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    font-family:'Poppins', sans-serif;
    overflow:hidden;
}

.hero{
    width:100%;
    height:100vh;
    background:
    linear-gradient(
        rgba(0,0,0,.45),
        rgba(0,0,0,.45)
    ),
    url('{{ asset("images/foto-principal.jpg") }}');

    background-size:cover;
    background-position:center;
    display:flex;
    justify-content:center;
    align-items:center;
    text-align:center;
    color:white;
    position:relative;
}

.content{
    animation:fadeIn 2s ease;
    padding:20px;
    z-index:2;
}

h1{
    font-family:'Great Vibes', cursive;
    font-size:4rem;
    margin-bottom:20px;
}

p{
    font-size:1.2rem;
    max-width:700px;
    margin:auto;
    margin-bottom:30px;
}

.btn{
    display:inline-block;
    text-decoration:none;
    background:#ff4d6d;
    color:white;
    padding:15px 35px;
    border-radius:50px;
    font-size:1.1rem;
    transition:.3s;
    animation:pulse 2s infinite;
}

.btn:hover{
    transform:scale(1.08);
    background:#ff758f;
}

@keyframes fadeIn{
    from{
        opacity:0;
        transform:translateY(30px);
    }
    to{
        opacity:1;
        transform:translateY(0);
    }
}

@keyframes pulse{
    0%{
        transform:scale(1);
    }

    50%{
        transform:scale(1.05);
    }

    100%{
        transform:scale(1);
    }
}

.heart{
    position:absolute;
    bottom:-50px;
    color:#ff9eb5;
    font-size:25px;
    animation:floatUp linear infinite;
}

@keyframes floatUp{
    from{
        transform:translateY(0);
        opacity:1;
    }

    to{
        transform:translateY(-120vh);
        opacity:0;
    }
}

@media(max-width:768px){

    h1{
        font-size:2.7rem;
    }

    p{
        font-size:1rem;
    }

    .btn{
        padding:12px 25px;
    }

}

</style>
</head>
<body>

<div class="hero">

    <div class="content">

        <h1>
            Cuando todo se caiga,
            aquí encontraremos fortaleza ❤️
        </h1>

        <p>
            Porque mientras estemos juntos,
            siempre habrá un lugar al que llamar hogar.
        </p>

        <a href="/menu" class="btn">
            ❤️ Entrar a Nuestro Mundo
        </a>

    </div>

</div>

<script>

function crearCorazon(){

    const heart = document.createElement("div");

    heart.classList.add("heart");

    heart.innerHTML = "❤️";

    heart.style.left = Math.random() * 100 + "vw";

    heart.style.animationDuration =
        (Math.random() * 5 + 5) + "s";

    document.body.appendChild(heart);

    setTimeout(()=>{
        heart.remove();
    },10000);

}

setInterval(crearCorazon,500);

</script>

</body>
</html>