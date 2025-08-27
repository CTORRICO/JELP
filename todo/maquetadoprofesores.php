<div class=""></div>no necesario
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Portada del plantel docente
    </title>
    <style>
        body{
            margin: 0;
            font-family: Arial, sans-serif;
            background-color: #420000;
            display: flex;
            flex-direction: column;
        }
        header{
            background-color: #420000;
            color: white;
            padding: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0px 3px 8px rgba(0, 0, 0, 0.4);
            transition: all 0.3s ease;
        }
        .tituloLogo{
            display: flex;
            align-items: center;
        }
        .logoImg{
            width: 50px;
            height: 50px;
            margin-right: 10px;
            transition: transform 0.3s ease;
        }
        .logoImg:hover{
            transform: scale(1.1);
        }
        nav{
            display: flex;
            gap: 20px;
        }
        .elementoNavegacion{
            background-color: #a3978a;
            padding: 10px 15px;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 2px 2px 5px rgba(0, 0, 0, 0.3);
        }
        .elementoNavegacion:hover{
            transform: scale(1.05);
            background-color: #b3a89d;
        }
        .contenedorPrincipal{
            display: flex;
            padding: 20px;
        }
        .barraLateral{
            width: 250px;
            background-color: #e0d6c9;
            padding: 15px;
            border-radius: 15px;
            display: flex;
            flex-direction: column;
            gap: 10px;
            height: fit-content;
            box-shadow: 3px 3px 10px rgba(0, 0, 0, 0.4);
            transition: all 0.3s ease;
        }
        .opcionLateral{
            background-color: #cbbeb4;
            padding: 10px;
            border-radius: 10px;
            height: 40px;
            box-shadow: 2px 2px 6px rgba(0, 0, 0, 0.3);
            transition: all 0.3s ease;
        }
        .opcionLateral:hover{
            transform: translateY(-2px);
            background-color: #d7ccc5;
        }
        .tablero{
            flex: 1;
            margin-left: 20px;
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
        }
        .tarjeta{
            background-color: #a3978a;
            border-radius: 15px;
            padding: 20px;
            height: 150px;
            box-shadow: 3px 3px 8px rgba(0, 0, 0, 0.4);
            transition: all 0.3s ease;
        }
        .tarjeta:hover{
            transform: scale(1.03);
            background-color: #b6aca2;
        }
        @media (max-width: 768px){
            .contenedorPrincipal{
                flex-direction: column;
            }
            .barraLateral{
                width: 100%;
                margin-bottom: 20px;
            }
            .tablero{
                margin-left: 0;
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <header>
        <div class="tituloLogo">
            <img src="imagen.png" class="logoImg" alt="Logo">
            <h1></h1>
        </div>
        <nav>
            <div class="elementoNavegacion"></div>
            <div class="elementoNavegacion"></div>
            <div class="elementoNavegacion"></div>
        </nav>
    </header>
    <div class="contenedorPrincipal">
        <aside class="barraLateral">
            <div class="opcionLateral"></div>
            <div class="opcionLateral"></div>
            <div class="opcionLateral"></div>
            <div class="opcionLateral"></div>
            <div class="opcionLateral"></div>
            <div class="opcionLateral"></div>
            <div class="opcionLateral"></div>
            <div class="opcionLateral"></div>
            <div class="opcionLateral"></div>
        </aside>
        <section class="tablero">
            <div class="tarjeta"></div>
            <div class="tarjeta"></div>
            <div class="tarjeta"></div>
            <div class="tarjeta"></div>
            <div class="tarjeta"></div>
            <div class="tarjeta"></div>
            <div class="tarjeta"></div>
            <div class="tarjeta"></div>
            <div class="tarjeta"></div>
            <div class="tarjeta"></div>
            <div class="tarjeta"></div>
            <div class="tarjeta"></div>
        </section>
    </div>
</body>
</html>
