<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Nuestra Historia ❤️</title>

<link href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    font-family:'Poppins',sans-serif;
    background:linear-gradient(180deg,#fff0f3,#ffe5ec);
    min-height:100vh;
    padding:50px 20px;
}

.header{
    text-align:center;
    margin-bottom:60px;
}

.header h1{
    font-family:'Great Vibes',cursive;
    font-size:5rem;
    color:#ff4d6d;
}

.header p{
    max-width:700px;
    margin:20px auto;
    color:#666;
    line-height:1.8;
}

.timeline{
    max-width:900px;
    margin:auto;
}

.card{
    background:rgba(255,255,255,.95);
    border-radius:30px;
    padding:35px;
    margin-bottom:40px;
    box-shadow:0 15px 40px rgba(0,0,0,.08);
    transition:.4s;
    position:relative;
}

.card:hover{
    transform:translateY(-8px);
}

.card img{
    width:100%;
    border-radius:20px;
    margin-bottom:25px;
}

.card h4{
    color:#ff8fa3;
    text-transform:uppercase;
    letter-spacing:3px;
    margin-bottom:10px;
}

.card h2{
    font-family:'Great Vibes',cursive;
    color:#ff4d6d;
    font-size:3rem;
    margin-bottom:20px;
}

.card p{
    color:#555;
    line-height:2;
    text-align:justify;
}

.frase{
    margin-top:20px;
    text-align:center;
    color:#ff4d6d;
    font-style:italic;
    font-weight:600;
}

@media(max-width:768px){

    .header h1{
        font-size:3.5rem;
    }

    .card{
        padding:25px;
    }

    .card h2{
        font-size:2.3rem;
    }

}

</style>
</head>
<body>

<div class="header">

    <h1>Nuestra Historia ❤️</h1>

    <p>
        Cada fotografía guarda un recuerdo,
        cada recuerdo una emoción,
        y cada emoción me lleva nuevamente a ti.
    </p>

</div>

<div class="timeline">

    <!-- CAPITULO 1 -->
    <div class="card">

        <img src="{{ asset('images/foto1.jpg') }}">

        <h4>Capítulo 1 ✨</h4>

        <h2>El día que te conocí</h2>

        <p>
            Aún recuerdo el primer día que te vi. Eras una niña linda, alegre y divertida,
            de esas personas que iluminan cualquier lugar con una sonrisa. Tu forma de reír
            tenía algo especial; era imposible no notar la felicidad que transmitías a quienes
            te rodeaban.
            <br><br>
            También tengo grabado en mi memoria la primera vez que convivimos de verdad.
            Fue aquella Hora Santa en la que, sin imaginarlo, comenzaríamos una pequeña
            aventura juntos. Cantamos, reímos y compartimos momentos que en ese instante
            parecían simples, pero que con el tiempo se convertirían en recuerdos muy valiosos
            para mí.
            <br><br>
            Lo más curioso es que ninguno de los dos sabía lo que el destino estaba preparando.
            Mientras disfrutábamos de aquel momento, sin darnos cuenta, se estaban escribiendo
            las primeras páginas de una historia que terminaría siendo una de las más importantes
            de mi vida.
        </p>

        <div class="frase">
            ❤️ Y sin saberlo, ese día comenzó nuestra historia.
        </div>

    </div>

    <!-- CAPITULO 2 -->
    <div class="card">

        <img src="{{ asset('images/foto2.jpg') }}">

        <h4>Capítulo 2 ✨</h4>

        <h2>Nuestras primeras conversaciones</h2>

        <p>
            Después de aquella salida juntos, intercambiamos nuestros números de teléfono
            sin imaginar todo lo que estaba por venir. En ese momento éramos solamente dos
            personas que acababan de conocerse, sin saber que con el tiempo nos convertiríamos
            en mejores amigos y, algún día, en algo mucho más especial.
            <br><br>
            Comenzamos a hablar poco a poco, compartiendo conversaciones sencillas que con
            el tiempo se volvieron parte de nuestra rutina. Sin darnos cuenta, construimos
            una amistad hermosa, llena de confianza, cariño y momentos inolvidables.
            <br><br>
            Fue así como nacieron "Puchi" y "Bob", dos mejores amigos que encontraron en el
            otro un lugar seguro.
        </p>

    </div>

    <!-- CAPITULO 3 -->
    <div class="card">

        <img src="{{ asset('images/foto3.jpg') }}">

        <h4>Capítulo 3 ✨</h4>

        <h2>Cuando volví a encontrarte</h2>

        <p>
            Por cosas del destino, nuestra amistad tuvo que hacer una pequeña pausa.
            Sin embargo, un año después volvimos a encontrarnos y nuestra conexión seguía ahí.
            <br><br>
            Volvimos a hablar, volvimos a compartir momentos y regresamos a ser los mejores
            amigos de siempre. Vivimos nuestros primeros cumpleaños juntos, compartimos
            experiencias inolvidables y llegó nuestra primera Navidad.
            <br><br>
            Fue en la Navidad de 2024 cuando nos dijimos por primera vez en persona que
            nos amábamos.
        </p>

    </div>

    <!-- CAPITULO 4 -->
    <div class="card">

        <img src="{{ asset('images/foto4.jpg') }}">

        <h4>Capítulo 4 ✨</h4>

        <h2>Mi recuerdo especial</h2>

        <p>
            Aún recuerdo la primera vez que te besé. En aquel momento seguíamos siendo amigos,
            y con todos los nervios del mundo te pregunté:
            <br><br>
            "¿Berenice, si te doy un beso te enojarías?"
            <br><br>
            Y para mi fortuna, no te enojaste.
            <br><br>
            Pero si soy sincero, mi recuerdo especial no es solamente aquel beso.
            Mi recuerdo especial son todos los momentos que he vivido a tu lado,
            porque cada uno de ellos me recuerda cuánto te amo.
        </p>

    </div>

    <!-- CAPITULO 5 -->
    <div class="card">

        <img src="{{ asset('images/foto5.jpg') }}">

        <h4>Capítulo 5 ✨</h4>

        <h2>El comienzo de nosotros</h2>

        <p>
            

Y así llegamos al día que cambió nuestra historia para siempre.

Todo comenzó un 2 de marzo de 2025, una fecha que siempre llevaré guardada en mi corazón. Durante mucho tiempo había imaginado cómo sería ese momento; incluso, según los planes originales, iba a suceder de madrugada, frente a una fogata y bajo las estrellas. Pero como suele pasar con las mejores historias, las cosas no ocurrieron exactamente como estaban planeadas.

Y la verdad, no cambiaría nada.

Porque ese mismo día, mientras compartíamos otro de nuestros momentos juntos, reuní el valor para hacerte la pregunta que llevaba tanto tiempo guardada en mi corazón.

Te miré y te pregunté si querías ser mi novia, si me permitías ser tu novio y comenzar juntos una nueva etapa de nuestras vidas.

En ese instante sentí nervios, emoción, felicidad y una enorme ilusión. Porque no estaba comenzando una historia con cualquier persona. Estaba comenzando una historia contigo; con mi mejor amiga, con la persona que había estado a mi lado en tantos momentos y con quien quería seguir construyendo recuerdos.

Y cuando llegó tu respuesta, entendí que todos los caminos que habíamos recorrido, todas las conversaciones, las risas, los viajes, los abrazos, los cumpleaños, la Navidad y cada uno de nuestros momentos nos habían llevado exactamente hasta ahí.

Desde entonces ya no éramos solamente Puchi y Bob.

Ahora éramos nosotros.

Y aunque nuestra historia apenas comenzaba, en mi corazón tenía la certeza de que estaba viviendo uno de los días más felices de mi vida.

Porque aquel 2 de marzo de 2025 no solo comenzó nuestro noviazgo.

Comenzó una de las historias más bonitas que he tenido la fortuna de vivir.

❤️ Y si pudiera volver a elegir, te volvería a elegir a ti una y mil veces más.
</p>

    </div>

</div>

</body>
</html>