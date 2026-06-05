<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>❤️ Nuestro Mundo ❤️</title>

<link href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    font-family:'Poppins',sans-serif;
    min-height:100vh;
    background:linear-gradient(
        135deg,
        #ff758f 0%,
        #ff7eb3 50%,
        #ffc2d1 100%
    );
    padding:40px 20px;
}

.container{
    max-width:1300px;
    margin:auto;
}

.titulo{
    text-align:center;
    margin-bottom:50px;
}

.titulo h1{
    font-family:'Great Vibes',cursive;
    font-size:5rem;
    color:white;
    text-shadow:0 5px 20px rgba(0,0,0,.15);
}

.titulo p{
    color:white;
    opacity:.95;
    margin-top:10px;
    font-size:1.1rem;
}

.cards{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(260px,1fr));
    gap:25px;
}

.card{
    position:relative;
    overflow:hidden;

    background:rgba(255,255,255,.18);
    backdrop-filter:blur(15px);

    border:1px solid rgba(255,255,255,.3);

    border-radius:25px;

    padding:35px 25px;

    text-align:center;

    text-decoration:none;

    color:white;

    transition:.4s;

    box-shadow:
    0 10px 30px rgba(0,0,0,.08);
}

.card::before{

    content:"";

    position:absolute;

    top:-100%;

    left:-100%;

    width:250%;

    height:250%;

    background:
    linear-gradient(
    45deg,
    transparent,
    rgba(255,255,255,.15),
    transparent
    );

    transition:.8s;

}

.card:hover::before{
    top:100%;
    left:100%;
}

.card:hover{
    transform:translateY(-10px) scale(1.03);

    background:rgba(255,255,255,.25);

    box-shadow:
    0 20px 40px rgba(0,0,0,.15);
}

.icon{
    font-size:3.5rem;
    margin-bottom:20px;
}

.card h2{
    font-size:1.2rem;
    font-weight:600;
    line-height:1.5;
}

.footer{
    text-align:center;
    margin-top:50px;
    color:white;
    opacity:.8;
}

@media(max-width:768px){

    .titulo h1{
        font-size:3.5rem;
    }

    .titulo p{
        font-size:1rem;
    }

    .card{
        padding:30px 20px;
    }

}

</style>
</head>
<body>

<div class="container">

    <div class="titulo">

        <h1>❤️ Nuestro Mundo ❤️</h1>

        <p>
            Un pequeño lugar donde viven nuestros recuerdos,
            nuestra historia y todo el amor que siento por ti.
        </p>

    </div>

    <div class="cards">

        <a href="/historia" class="card">
            <div class="icon">📖</div>
            <h2>Nuestra Historia</h2>
        </a>

        <a href="/amor" class="card">
            <div class="icon">💌</div>
            <h2>De Verdad Te Amo</h2>
        </a>

        <a href="/razones" class="card">
            <div class="icon">❤️</div>
            <h2>50 Razones por las que te amo</h2>
        </a>

        <a href="/tiempo" class="card">
            <div class="icon">⏳</div>
            <h2>Nuestro Tiempo Juntos</h2>
        </a>

        <a href="/triste" class="card">
            <div class="icon">📨</div>
            <h2>Ábreme cuando estés triste</h2>
        </a>

        <a href="/infinito" class="card">
            <div class="icon">♾️</div>
            <h2>Nunca Dudes de Mi Amor</h2>
        </a>

        <a href="/galeria" class="card">
            <div class="icon">📸</div>
            <h2>Galería de Recuerdos</h2>
        </a>

        <a href="/musica" class="card">
            <div class="icon">🎵</div>
            <h2>Nuestra Canción</h2>
        </a>

        <a href="/sorpresa" class="card">
            <div class="icon">🎁</div>
            <h2>No Presiones Aquí 👀</h2>
        </a>

    </div>

    <div class="footer">
        ❤️ Hecho con amor para Berenice ❤️
    </div>

</div>

</body>
</html>