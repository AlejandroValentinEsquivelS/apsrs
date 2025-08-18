<?php
  $baseAPSR = config('constants.baseAPSR');
  $baseAPSRAPI = config('constants.baseAPRSAPI');
 
?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.5.2/css/bootstrap.css">
        <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.22/css/dataTables.bootstrap4.min.css">
        <link href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700,800,900" rel="stylesheet">
        <link  rel="icon"   href="{{asset('/images/sr-negras.png')}}" type="image/png" />
        
        <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
        <link rel="stylesheet" href="{{asset('/css/style.css')}}">
        <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
        <link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet"/>
<link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0-beta.2/css/bootstrap.min.css" rel="stylesheet"/>


        <style type="text/css">
            
             #buttonContainer .button{
                display: inline-block;
                border-radius: 10px 10px 0 0;
                background-color: #eef;
                padding: 5px;
                cursor: pointer;
            }

            .form-control {
              background: #F9F9F9;
            }

            .bd-example-modal-lg .modal-dialog {
                  display: table;
                  position: relative;
                  margin: 0 auto;
                  top: calc(50% - 24px);
              }

            .bd-example-modal-lg .modal-dialog .modal-content {
                background-color: transparent;
                border: none;
            }

            .fileInput {
              height:  0%;
              position:absolute;
              top: 0;
              right: 0;
              z-index: 99;
              /*This makes the button huge. If you want a bigger button, increase the font size*/
              font-size:0px;
              /*Opacity settings for all browsers*/
              opacity: 0;
              -moz-opacity: 0;
              filter:progid:DXImageTransform.Microsoft.Alpha(opacity=0)
            }

            #icono {
                  cursor: pointer;
                  /*Using a background color, but you can use a background image to represent a button*/

                  
            }
    
        </style>
 

    </head>

<nav class="navbar navbar-expand-lg navbar-light bg-light">
  <a class="navbar-brand" href="#">Administración de proyectos SR</a>
  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
    <span class="navbar-toggler-icon"></span>
  </button>

  <div class="collapse navbar-collapse" id="navbarSupportedContent">
    <ul class="navbar-nav mr-auto">
       <li class="nav-item dropdown">
         <div class="dropdown-menu" aria-labelledby="navbarDropdown">
        
          <div class="dropdown-divider"></div>
         </div>
      </li>
     </ul>
    <div class="form-inline my-2 my-lg-0">
      <img style="width:66px; height: :66px" src="{{asset('/images/sr-negras.png')}}" />
    </div>
  </div>
</nav>


<div class="wrapper d-flex align-items-stretch">



            <nav id="sidebar">
                <div class="custom-menu">
                    <button type="button" id="sidebarCollapse" class="btn btn-primary">
            </button>
        </div>
            <div class="img bg-wrap text-center py-4" style="background-image: url({{asset('/images/bg_1.jpg')}});">
                <div class="user-logo">
                    <?php
                      $id_usuario = Auth::id();
                      $usuario = json_decode(file_get_contents($baseAPSRAPI.'usuario/'.$id_usuario));
                      $numero_proyectos = json_decode(file_get_contents($baseAPSRAPI.'empleado/lider/proyectos/'.$id_usuario));
                      
                      if (!empty($usuario->url_imagen)) {
                        $imagen = $usuario->url_imagen;
                        $url = asset('/data/storage/app/public').'/'.$imagen;
                      } else {
                        $imagen = "avatar.png";
                        $url = asset('/images/avatar.png');
                      }
                        ?>
                        <form action="{{URL::to('/subir')}}" method="post" enctype="multipart/form-data">
                      {{csrf_field()}}
                       <img class="img" src="{{$url}}" id="image">
                      <input  type="text" id="nombreImagen" name="nombreImagen" style="display: none;" value="{{$imagen}}">
                      <input class="fileInput" accept="image/*"  type="file" name="archivo" id="archivo" required style="color: transparent">
                      <i class="fa fa-camera-retro inputWrapper" id="icono" aria-hidden="true"></i>
                      <button type="submit" id="subir" style="display: none;"></button>
                      </form>
                        <h1>{{$usuario->nombre}} {{$usuario->ap_paterno}}  {{$usuario->ap_materno}}</h1>
                </div>
            </div>
        <ul class="list-unstyled components mb-5">
          <li class="active">
            <a href="{{ url('/homeEmpleado') }}"  onclick="cargar();"><span class="fa fa-home mr-3"></span> Home</a>
          </li>
          <li class="active">

            <a href="{{ url('/cronometro/5') }}" onclick="cargar();"><span class="fa fa-calendar mr-3"></span> Mis tareas</a>
          </li>

          <li class="active">

            <a href="{{ url('/tareasRevisar/5') }} " onclick="cargar();"><span class="fa fa-calendar mr-3"></span> Revisión de Tareas</a>
          </li>
          @if ($numero_proyectos != 0)
          <li class="active">
            <a href="{{ url ('/proyectosLider') }}" onclick="cargar();" ><span class="fa fa-gears mr-3"></span>Mis proyectos</a>
          </li>
          @endif
          <li>
            <a href="{{ route('loginOut') }}"><span class="fa fa-sign-out mr-3"></span> Cerrar Sesión</a>
          </li>
        </ul>

        </nav>

        


        <div class="modal fade bd-example-modal-lg" id="loading" data-backdrop="static" data-keyboard="false" tabindex="-1">
          <div class="modal-dialog modal-sm">
              <div class="modal-content" style="width: 48px">
                  <span class="fa fa-spinner fa-spin fa-3x" style="color: white;"></span>
              </div>
          </div>
      </div>

        <!-- Page Content  -->
      <div id="content" class="p-4 p-md-5 pt-5">

      


    <script src="{{asset('/js/jquery.min.js')}}"></script>
    <script src="{{asset('/js/popper.js')}}"></script>
    <script src="{{asset('/js/bootstrap.min.js')}}"></script>
    <script src="{{asset('/js/main.js')}}"></script>

    <script type="text/javascript">

    document.getElementById('icono').addEventListener('click',function(){
        document.getElementById('archivo').click();
    });
    // Check for the File API support.
    if (window.File && window.FileReader && window.FileList && window.Blob) {
      document.getElementById('archivo').addEventListener('change', handleFileSelect, false);
    } else {
      alert('The File APIs are not fully supported in this browser.');
    }

    function handleFileSelect(evt) {
      var f = evt.target.files[0]; // FileList object
      var reader = new FileReader();
      // Closure to capture the file information.
      reader.onload = (function(theFile) {
        return function(e) {
          var binaryData = e.target.result;
          //Converting Binary Data to base 64
          var base64String = window.btoa(binaryData);
          //showing file converted to base64
        //   document.getElementById('base64').value = base64String;
          $("#image").attr("src","data:image/jpeg;base64,"+base64String);
        //   alert('File converted to base64 successfuly!\nCheck in Textarea');
        };
      })(f);
      // Read in the image file as a data URL.
      reader.readAsBinaryString(f);
      document.getElementById('subir').click();
      loading();
    }

    function loading() {
            $('#loading').modal('show');
            setTimeout(function() {
                $('#loading').modal('hide');
            }, 60000);
        }
    function cargar() {
        $('#content').html(`
          <div class="loading" style="text-align:center; padding: 2rem;">
            <div class="spinner-border text-primary" role="status">
              <span class="sr-only">Cargando...</span>
            </div>
            <br/>
            <span style="font-weight: 500; color: var(--text-secondary); margin-top: 1rem; display: block;">Un momento, por favor...</span>
          </div>
        `);
      }

</script>
