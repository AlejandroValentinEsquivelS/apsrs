// JavaScript corregido para posicionamiento

$(document).ready(function () {
  // Sidebar Toggle
  $('#sidebarCollapse').on('click', function () {
    $('#sidebar').toggleClass('active');
    // Ajustar contenido cuando sidebar cambie
    adjustContentPosition();
  });

  // Ajustar posicionamiento inicial
  adjustContentPosition();
  
  // Corregir cualquier problema de posicionamiento al cargar
  setTimeout(adjustContentPosition, 100);
});

// Función para ajustar la posición del contenido
function adjustContentPosition() {
  const navbar = $('.navbar');
  const sidebar = $('#sidebar');
  const content = $('#content');
  const dynamicContent = $('#dynamic-content');
  
  // Obtener altura real del navbar
  const navbarHeight = navbar.outerHeight() || 70;
  
  // Ajustar margin-top del contenido
  content.css('margin-top', navbarHeight + 'px');
  
  // Ajustar padding-top del sidebar user section si es necesario
  $('.img.bg-wrap').css('margin-top', navbarHeight + 'px');
  
  // Asegurar que dynamic-content no tenga margin/padding extra
  dynamicContent.css({
    'margin-top': '0',
    'padding-top': '0'
  });
  
  // En móvil, ajustar según el estado del sidebar
  if ($(window).width() <= 768) {
    if (sidebar.hasClass('active')) {
      content.css('margin-left', '0');
    } else {
      content.css('margin-left', '0');
    }
  } else {
    if (sidebar.hasClass('active')) {
      content.css('margin-left', '0');
    } else {
      content.css('margin-left', '250px');
    }
  }
}

// Función de carga modificada
function cargar() {
  const targetContainer = $('#dynamic-content').length ? '#dynamic-content' : '#content';
  
  $(targetContainer).html(`
    <div class="loading" style="height: 40vh; padding: 2rem;">
      <center>
        <img src="{{asset('/images/cargar.gif')}}" alt="loading" style="max-width: 80px; margin-bottom: 1rem;" />
      </center>
      <center style="margin-top: 1rem;">Un momento, por favor...</center>
    </div>
  `);
  
  // Asegurar posicionamiento correcto después de cargar
  setTimeout(adjustContentPosition, 50);
}

// Funcionalidad de la cámara (sin cambios)
document.getElementById('icono').addEventListener('click', function() {
  document.getElementById('archivo').click();
});

// File API support check
if (window.File && window.FileReader && window.FileList && window.Blob) {
  document.getElementById('archivo').addEventListener('change', handleFileSelect, false);
} else {
  alert('The File APIs are not fully supported in this browser.');
}

function handleFileSelect(evt) {
  var f = evt.target.files[0];
  var reader = new FileReader();
  
  reader.onload = (function(theFile) {
    return function(e) {
      var binaryData = e.target.result;
      var base64String = window.btoa(binaryData);
      $("#image").attr("src", "data:image/jpeg;base64," + base64String);
      $("#image").addClass('fade-in-up');
      setTimeout(() => {
        $("#image").removeClass('fade-in-up');
      }, 800);
    };
  })(f);
  
  reader.readAsBinaryString(f);
  document.getElementById('subir').click();
}

// Ajustar en resize
$(window).resize(function() {
  adjustContentPosition();
});

// Observer para animaciones (optimizado)
const observerOptions = {
  threshold: 0.1,
  rootMargin: '0px 0px -50px 0px'
};

const observer = new IntersectionObserver(function(entries) {
  entries.forEach(entry => {
    if (entry.isIntersecting) {
      entry.target.style.opacity = '1';
      entry.target.style.transform = 'translateY(0)';
    }
  });
}, observerOptions);

// Aplicar animaciones cuando el DOM esté listo
document.addEventListener('DOMContentLoaded', function() {
  // Ajustar posición inicial
  setTimeout(adjustContentPosition, 50);
  
  // Aplicar animaciones a elementos
  document.querySelectorAll('.elegant-card, .info-card').forEach(el => {
    el.style.opacity = '0';
    el.style.transform = 'translateY(20px)';
    el.style.transition = 'opacity 0.8s cubic-bezier(0.4, 0.0, 0.2, 1), transform 0.8s cubic-bezier(0.4, 0.0, 0.2, 1)';
    observer.observe(el);
  });
  
  // Efectos ripple en botones
  const buttons = document.querySelectorAll('.btn, .nav-link');
  buttons.forEach(button => {
    button.addEventListener('click', function(e) {
      // Solo aplicar ripple si no es un enlace de navegación
      if (!this.classList.contains('nav-link') || this.getAttribute('href') === '#') {
        createRipple(e, this);
      }
    });
  });
});

// Función para crear efecto ripple
function createRipple(e, element) {
  const ripple = document.createElement('span');
  const rect = element.getBoundingClientRect();
  const size = Math.max(rect.width, rect.height);
  const x = e.clientX - rect.left - size / 2;
  const y = e.clientY - rect.top - size / 2;
  
  ripple.style.cssText = `
    width: ${size}px;
    height: ${size}px;
    left: ${x}px;
    top: ${y}px;
    position: absolute;
    border-radius: 50%;
    background: rgba(255,255,255,0.6);
    animation: ripple 0.6s linear;
    pointer-events: none;
  `;
  
  element.style.position = 'relative';
  element.style.overflow = 'hidden';
  element.appendChild(ripple);
  
  setTimeout(() => {
    ripple.remove();
  }, 600);
}

// Agregar CSS del ripple si no existe
if (!document.getElementById('ripple-styles')) {
  const style = document.createElement('style');
  style.id = 'ripple-styles';
  style.textContent = `
    @keyframes ripple {
      0% {
        opacity: 1;
        transform: scale(0);
      }
      100% {
        opacity: 0;
        transform: scale(1);
      }
    }
  `;
  document.head.appendChild(style);
}

// Función para forzar recálculo de layout (útil en casos extremos)
function forceReflow() {
  document.body.offsetHeight;
}

// Llamar ajuste de posición después de cualquier carga AJAX
$(document).ajaxComplete(function() {
  setTimeout(adjustContentPosition, 100);
});