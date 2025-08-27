poner la version actual
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>PROYECTO</title>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background-color: #570a0a;
    }


    header {
      background-color: #570a0a;
      color: rgb(231, 216, 184);
      padding: 1px 2px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      border-bottom: 3px solid rgb(231, 216, 184);
      height: 99px;
    }


    nav a {
      color: rgb(231, 216, 184);
      margin: 0 10px;
      font-weight: bold;
      padding: 8px 12px;
      border-radius: 8px;
      transition: background-color 0.3s;
    }


    nav a:hover {
      background-color: #a02222;
      color: white;
    }


    .main-container {
      display: grid;
      grid-template-rows: 300px auto;
      gap: 20px;
      padding: 20px;
    }


    .abajo {
      display: grid;
      grid-template-rows: 300px auto;
      gap: 20px;
      padding: 20px;
    }


    .hero {
      background-color: rgb(231, 216, 184);
      display: flex;
      flex-direction: column;
      justify-content: center;
      padding: 2rem;
      border: 2px solid #ffffff;
      border-radius: 15px;
      font-family: 'Playfair Display', serif;
    }


    .h1 {
      font-size: 2rem;
      margin-bottom: 10px;
    }


    .hero button {
      width: 150px;
      padding: 10px;
      background-color: #570a0a;
      color: rgb(231, 216, 184);
      border-radius: 8px;
      cursor: pointer;
      transition: background-color 0.3s;
    }


    .hero button:hover {
      background-color: #a02222;
    }


    .grid-secciones {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 20px;
    }


    .caja {
      background-color: rgb(231, 216, 184);
      border: 2px solid #ffffff;
      border-radius: 15px;
      padding: 1rem;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      font-family: 'Poppins', sans-serif;
    }


    .caja h2 {
      margin-bottom: 10px;
      font-family: 'Playfair Display', serif;
    }


    .caja button {
      width: 100px;
      padding: 8px;
      background-color: #570a0a;
      color: rgb(231, 216, 184);
      border-radius: 8px;
      transition: background-color 0.3s;
    }


    .caja button:hover {
      background-color: #a02222;
    }


    .ddd {
      font-size: 1cm;
      font-family: 'Playfair Display', serif;
    }




    @media (max-width: 768px) {
      header {
        flex-direction: column;
        height: auto;
        text-align: center;
        padding: 10px;
      }


      nav {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        margin-top: 10px;
      }


      nav a {
        margin: 5px;
      }


      .main-container,
      .abajo {
        grid-template-rows: auto auto;
        padding: 10px;
      }


      .grid-secciones {
        grid-template-columns: 1fr;
      }


      .hero {
        padding: 1rem;
      }


      .ddd {
        font-size: 1.5rem;
      }




      .hero {
        padding: 1rem 0.5rem;
      }


      .main-container,
      .abajo {
        padding: 10px 5px;
      }


      .caja {
        padding: 0.8rem;
      }


      .ddd {
        font-size: 1.2rem;
      }


      nav a {
        padding: 6px 8px;
        font-size: 0.9rem;
      }
    }
  </style>
</head>
<body>


  <header>
    <div class="ddd">VICMAC</div>
    <nav>
      <a href=".">INICIO</a>
      <a href=".">REGISTRO</a>
      <a href=".">ACTIVIDADES</a>
      <a href=".">CLASES</a>
      <a href=".">CONTACTANOS</a>
    </nav>
  </header>


  <div class="main-container">
    <div class="hero">
      <h1>COLEGIO ISABEL SAAVEDRA</h1>
      <p>Somos un colegio inspirado en...</p>
      <button>LEER MAS</button>
    </div>


    <div class="grid-secciones">
      <div class="caja">
        <h2>Nivel Inicial</h2>
        <p>Lol</p>
        <button>Ver más</button>
      </div>
      <div class="caja">
        <h2>Primaria</h2>
        <p>lol</p>
        <button>Ver más</button>
      </div>
      <div class="caja">
        <h2>Secundaria</h2>
        <p>lol</p>
        <button>Ver más</button>
      </div>
    </div>
  </div>


  <div class="abajo">
    <div class="hero">
      <h1>AULA VIRTUAL</h1>
      <button>Ver Clases</button>
    </div>
  </div>


</body>
</html>


