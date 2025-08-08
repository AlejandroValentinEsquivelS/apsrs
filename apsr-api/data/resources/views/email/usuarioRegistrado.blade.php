<!doctype html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1.0">
        <title>Recuperar Contraseña</title>
        <style type="text/css">
            .div-3 {
                background: #DCD9D8;
                display: flex;        
                justify-content: center;
                color: black;
            }
            .contenedor {
                padding-top: 15px;
                padding-bottom: 15px;
                margin: 0px auto;
                border-radius: 5px;
                background: white;
                width: 35rem;
            }
            .titulo {
                text-align: center;
            }
            .imagen {
                display:block;
                margin:auto;
                width: 200px; 
                height: 200px;
            }
            .div-1 {
                padding-top: 20px;
                padding-bottom: 10px;
            }
            .contenido {
                text-align: center;
            }
            .div-2 {
                padding-top: 2px;
                padding-bottom: 2px;
            }
        </style>
    </head>
    <body>
        <div class="div-3">
            <div class="contenedor">
                <h2 class="titulo">Usuario</h2>
                <div class="div-1">
                    <img class="imagen" src="{{$message->embed(asset('images/proteccion.png'))}}" />
                </div>
                <div class="div-1 contenido">
                    <p>Hola, {{ $email->nombre }} para iniciar sesión tus credenciales son las siguientes: </p>
                    <p>Usuario: <strong>{{ $email->usuario }}</strong></p>
                    <p>Contraseña: <strong>{{ $email->contrasena }}</strong></p>
                    <br><br>
                    <p>Accede con el siguiente link <strong>https://inncomtec.com/apsr/login</strong></p>
                </div>
                <hr color="#DCD9D8">
                <div class="div-2 contenido">
                    <p>APSR</p>
                </div>
            </div>
        </div>
    </body>
</html>