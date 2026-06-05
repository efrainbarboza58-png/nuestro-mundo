<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Galería de Recuerdos ❤️</title>

<link href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    font-family:'Poppins',sans-serif;
    background:linear-gradient(135deg,#ff758f,#ff7eb3,#ffc2d1);
    min-height:100vh;
    padding:40px 20px;
}

h1{
    font-family:'Great Vibes',cursive;
    text-align:center;
    color:white;
    font-size:5rem;
    margin-bottom:40px;
    text-shadow:0 5px 15px rgba(0,0,0,.15);
}

.galeria{
    max-width:1400px;
    margin:auto;
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
    gap:20px;
}

.foto{
    overflow:hidden;
    border-radius:25px;
    cursor:pointer;
    box-shadow:0 10px 30px rgba(0,0,0,.15);
    transition:.4s;
}

.foto:hover{
    transform:translateY(-8px) scale(1.03);
}

.foto img{
    width:100%;
    height:350px;
    object-fit:cover;
    display:block;
}

.lightbox{
    position:fixed;
    top:0;
    left:0;
    width:100%;
    height:100%;
    background:rgba(0,0,0,.95);
    display:none;
    justify-content:center;
    align-items:center;
    z-index:999;
    padding:20px;
}

.lightbox img{
    max-width:95%;
    max-height:90%;
    border-radius:20px;
}

.cerrar{
    position:absolute;
    top:20px;
    right:30px;
    color:white;
    font-size:3rem;
    cursor:pointer;
}

.btn{
    display:block;
    width:max-content;
    margin:50px auto;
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

@media(max-width:768px){

    h1{
        font-size:3.5rem;
    }

    .foto img{
        height:250px;
    }

}

</style>
</head>
<body>

<h1>Nuestros Recuerdos ❤️</h1>

<div class="galeria">

    <div class="foto"><img src="{{ asset('images/galeria/foto1.jpg') }}" onclick="abrir(this.src)"></div>
    <div class="foto"><img src="{{ asset('images/galeria/foto2.jpg') }}" onclick="abrir(this.src)"></div>
    <div class="foto"><img src="{{ asset('images/galeria/foto3.jpg') }}" onclick="abrir(this.src)"></div>
    <div class="foto"><img src="{{ asset('images/galeria/foto4.jpg') }}" onclick="abrir(this.src)"></div>
    <div class="foto"><img src="{{ asset('images/galeria/foto5.jpg') }}" onclick="abrir(this.src)"></div>
    <div class="foto"><img src="{{ asset('images/galeria/foto6.jpg') }}" onclick="abrir(this.src)"></div>
    <div class="foto"><img src="{{ asset('images/galeria/foto7.jpg') }}" onclick="abrir(this.src)"></div>
    <div class="foto"><img src="{{ asset('images/galeria/foto8.jpg') }}" onclick="abrir(this.src)"></div>
    <div class="foto"><img src="{{ asset('images/galeria/foto9.jpg') }}" onclick="abrir(this.src)"></div>
    <div class="foto"><img src="{{ asset('images/galeria/foto10.jpg') }}" onclick="abrir(this.src)"></div>
    <div class="foto"><img src="{{ asset('images/galeria/foto11.jpg') }}" onclick="abrir(this.src)"></div>
    <div class="foto"><img src="{{ asset('images/galeria/foto12.jpg') }}" onclick="abrir(this.src)"></div>
    <div class="foto"><img src="{{ asset('images/galeria/foto13.jpg') }}" onclick="abrir(this.src)"></div>
    <div class="foto"><img src="{{ asset('images/galeria/foto14.jpg') }}" onclick="abrir(this.src)"></div>
    <div class="foto"><img src="{{ asset('images/galeria/foto15.jpg') }}" onclick="abrir(this.src)"></div>

</div>

<a href="/menu" class="btn">
    ❤️ Volver al menú
</a>

<div class="lightbox" id="lightbox">

    <span class="cerrar" onclick="cerrar()">&times;</span>

    <img id="imagenGrande">

</div>

<script>

function abrir(imagen){

    document.getElementById("lightbox").style.display="flex";

    document.getElementById("imagenGrande").src = imagen;

}

function cerrar(){

    document.getElementById("lightbox").style.display="none";

}

</script>

</body>
</html>