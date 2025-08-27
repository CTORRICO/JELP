no necesario
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>TITULO</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background-color: #420000;
            display: flex;
            flex-direction: column;
        }


        .header {
            display: flex;          
            background-color: #420000;
            padding: 10px 10px 0px;
            border-bottom: 1px solid #999;
        }


        .logo-title {
            display: flex;
            align-items: center;


        }


        .logo {
            width: 60px;
            height: 60px;
        }




        .sidebar {
            width: 400px;
            background-color: #e0d6c9;
            border-radius: 15px;
            color: #4a3f37;
            display: flex ;
            flex-direction: column;
            align-items: center;
            position: fixed;
            top: 85px;
            left: 5px;      
            height: 100%;
        }


        .nav-button {
            width: 80%;
            background: #a3978a;
            margin: 10px ;
            padding: 10px 20px;
            border-radius: 15px;
            cursor: pointer;
            height: 45px;
            box-shadow: 5px 5px 3px rgba(0, 0, 0, 0.562);
            transition: transform 0.3s ease;
        }


        .nav-button:hover {
            transform: scale(1.1);
        }


        .content {
            margin-left: 400px;
            padding: 20px;
            transition: transform 0.3s ease;
           
        }


        .grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }


        .subject {
            background:  #a3978a;
            padding: 20px;
            border-radius: 20px;
            box-shadow: 5px 5px 3px rgba(0, 0, 0, 0.562);
            height: 100px;
            transition: transform 0.3s ease;
        }


        .subject:hover {
            transform: scale(1.08);
        }




        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
                z-index: 1000;
            }


            .sidebar.open {
                transform: translateX(0);
            }


            .content {
                margin-left: 0;
            }


            .lateral {
                display: block;
            }


            .grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="logo-title">
            <img src="https://static.vecteezy.com/system/resources/thumbnails/028/536/500/small_2x/simple-white-circle-and-drop-shadow-png.png" alt="Logo" class="logo">
            <h1></h1>
        </div>
        <nav class="top-menu">
            <a class="menu-item" href="#"></a>
            <a class="menu-item" href="#"></a>
            <a class="menu-item" href="#"></a>
            <a class="menu-item" href="#"></a>
            <a class="menu-item" href="#"></a>
        </nav>
    </header>


    <aside class="sidebar" id="sidebar">
        <div class="nav-button"></div>
        <div class="nav-button"></div>
        <div class="nav-button"></div>
        <div class="nav-button"></div>
        <div class="nav-button"></div>
        <div class="nav-button"></div>
       
    </aside>


    <main class="content">
        <div class="grid">
            <div class="subject">
               
            </div>
            <div class="subject">
               
            </div>
            <div class="subject">
            </div>
            <div class="subject">


            </div>
            <div class="subject">


            </div>
            <div class="subject">
            </div>
        </div>
    </main>
</body>
</html>


