window.onload = carga;

function carga() {
    document.getElementById('show').style.display = 'none';
    document.getElementById('hide').style.display = 'block';
//     $(document).ready(function() {
//    // show the alert
//    setTimeout(function() {
//        $(".alert").alert('close');
//     }, 2500);
//     });
}

function mostrarContrasena(){
document.getElementById('show').style.display = 'none';
document.getElementById('hide').style.display = 'block';
tipo();
}

function ocultarContrasena(){
document.getElementById('hide').style.display = 'none';
document.getElementById('show').style.display = 'block';
tipo();
}

function tipo() {
var tipo = document.getElementById("password");
  if(tipo.type == "password"){
      tipo.type = "text";
  }else{
      tipo.type = "password";
  }
}

// Disable form submissions if there are invalid fields
(function() {
'use strict';
window.addEventListener('load', function() {
    // Get the forms we want to add validation styles to
    var forms = document.getElementsByClassName('needs-validation');
    // Loop over them and prevent submission
    var validation = Array.prototype.filter.call(forms, function(form) {
    form.addEventListener('submit', function(event) {
        if (form.checkValidity() === false) {
        event.preventDefault();
        event.stopPropagation();
        }
        form.classList.add('was-validated');
    }, false);
    });
}, false);
})();