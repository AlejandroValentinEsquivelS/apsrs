@include('includes.headerEmpleado')

<style type="text/css">
  
  @media (max-width: 600px) {
  .imagen {
    width: 300px;
    height: 210px;
    margin-top: 5%;
    margin-left: 5%;
  }

  #cacarrusel_b{
   width: 300px;
    height: 210px;
    margin-top: 5%;
    margin-left: 3%; 
  }

}
</style>
<center>
 
<div id="carrusel_b"  onload="principal()">
    <ul class="photos_b">
        <li><img class="imagen" id="foto1" src="{{asset('/images/motivacion.jpg')}}"  width="793" height="593"/></li>
        <li><img class="imagen" id="foto2" src="{{asset('/images/motivacion2.jpg')}}" width="793" height="593"/></li>
        <li><img class="imagen" id="foto3" src="{{asset('/images/motivacion3.jpg')}}" width="793" height="593"/></li>
    </ul>
    <ul class="links_b">
        <li><a href="#foto1">-</a></li>
        <li><a href="#foto2">-</a></li>
        <li><a href="#foto3">-</a></li>
    </ul>
</div>
</center>


        <link rel="stylesheet" href="{{asset('/css/carrusel_b.css')}}">
        <script src="{{asset('/js/carrusel.js')}}"></script>



        <script>
  function principal() { // onload body
    new CarruselB({
      id: "carrusel_b",
      waiting: 7000, // milliseconds (false per desactivar)
    });
  }
</script>

<script> principal(); </script>

</div>