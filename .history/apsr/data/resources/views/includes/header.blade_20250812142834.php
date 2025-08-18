/* Eliminar o corregir los siguientes estilos que causan redimensionamiento */

/* 1. CORREGIR: Eliminar transform scale de las cards */
.elegant-card:hover {
  transform: translateY(-5px); /* Solo movimiento vertical, sin escala */
  box-shadow: 0 15px 50px rgba(199, 161, 147, 0.3);
}

/* 2. CORREGIR: Eliminar transform scale de imágenes */
.form-inline img:hover {
  /* transform: scale(1.1) rotate(5deg); COMENTAR ESTA LÍNEA */
  box-shadow: 0 8px 30px var(--shadow-light);
}

.user-logo .img:hover {
  /* transform: scale(1.1); COMENTAR ESTA LÍNEA */
  box-shadow: 0 15px 40px rgba(0,0,0,0.4);
  filter: brightness(1.1);
}

/* 3. CORREGIR: Eliminar scale de botones */
#sidebarCollapse:hover {
  /* transform: scale(1.1); COMENTAR ESTA LÍNEA */
  box-shadow: 0 8px 25px var(--shadow-light);
}

.inputWrapper:hover {
  /* transform: scale(1.2) rotate(15deg); COMENTAR ESTA LÍNEA */
  background: linear-gradient(135deg, var(--rust), var(--primary));
  box-shadow: 0 6px 20px rgba(0,0,0,0.4);
}

/* 4. CORREGIR: Eliminar hover span scale */
.list-unstyled a:hover span {
  color: var(--white);
  /* transform: scale(1.2); COMENTAR ESTA LÍNEA */
}

/* 5. CORREGIR: Elementos del observer con animaciones */
/* Cambiar esta configuración en el JavaScript */
document.querySelectorAll('.elegant-card, .chart-card').forEach(el => {
  el.style.opacity = '0';
  /* el.style.transform = 'translateY(30px)'; COMENTAR ESTA LÍNEA */
  el.style.transition = 'all 0.8s cubic-bezier(0.4, 0.0, 0.2, 1)';
  observer.observe(el);
});

/* 6. CORREGIR: Observer callback */
const observer = new IntersectionObserver(function(entries) {
  entries.forEach(entry => {
    if (entry.isIntersecting) {
      entry.target.style.opacity = '1';
      /* entry.target.style.transform = 'translateY(0)'; COMENTAR ESTA LÍNEA */
    }
  });
}, observerOptions);

/* 7. ALTERNATIVA: Estilos hover más sutiles sin escalado */

/* Cards con solo sombra y movimiento vertical mínimo */
.elegant-card {
  background: rgba(255,255,255,0.9);
  backdrop-filter: blur(15px);
  border-radius: 20px;
  box-shadow: 0 10px 40px rgba(199, 161, 147, 0.2);
  border: 1px solid rgba(255,255,255,0.3);
  padding: 2rem;
  margin-bottom: 2rem;
  transition: all 0.3s cubic-bezier(0.4, 0.0, 0.2, 1);
}

.elegant-card:hover {
  transform: translateY(-2px); /* Movimiento mínimo */
  box-shadow: 0 15px 50px rgba(199, 161, 147, 0.25);
}

.chart-card {
  background: rgba(255,255,255,0.9);
  backdrop-filter: blur(10px);
  border-radius: 15px;
  box-shadow: 0 8px 30px rgba(0,0,0,0.1);
  padding: 1.5rem;
  margin-bottom: 2rem;
  transition: all 0.3s cubic-bezier(0.4, 0.0, 0.2, 1);
}

.chart-card:hover {
  transform: translateY(-1px); /* Movimiento muy sutil */
  box-shadow: 0 12px 40px rgba(199, 161, 147, 0.15);
}

/* Imágenes con efectos más sutiles */
.form-inline img {
  border-radius: 50%;
  border: 3px solid var(--primary);
  box-shadow: 0 4px 20px var(--shadow);
  transition: all 0.3s ease;
}

.form-inline img:hover {
  box-shadow: 0 6px 25px var(--shadow-light);
  filter: brightness(1.05);
}

.user-logo .img {
  width: 100px;
  height: 100px;
  border-radius: 50%;
  border: 4px solid var(--white);
  box-shadow: 0 10px 30px rgba(0,0,0,0.3);
  transition: all 0.3s cubic-bezier(0.4, 0.0, 0.2, 1);
  cursor: pointer;
  position: relative;
}

.user-logo .img:hover {
  box-shadow: 0 12px 35px rgba(0,0,0,0.35);
  filter: brightness(1.05);
}

/* Botones con efectos más controlados */
#sidebarCollapse {
  width: 50px;
  height: 50px;
  border-radius: 50%;
  background: linear-gradient(135deg, var(--primary) 0%, var(--rust) 100%);
  border: none;
  box-shadow: 0 6px 20px var(--shadow);
  color: var(--white);
  font-size: 1.2rem;
  position: relative;
  overflow: hidden;
  transition: all 0.3s ease;
}

#sidebarCollapse:hover {
  box-shadow: 0 8px 25px var(--shadow-light);
  filter: brightness(1.1);
}

.inputWrapper {
  position: absolute;
  bottom: 5px;
  right: 5px;
  background: linear-gradient(135deg, var(--primary), var(--rust));
  color: var(--white);
  padding: 10px;
  border-radius: 50%;
  font-size: 0.9rem;
  box-shadow: 0 4px 15px rgba(0,0,0,0.3);
  cursor: pointer;
  transition: all 0.3s ease;
  z-index: 10;
}

.inputWrapper:hover {
  background: linear-gradient(135deg, var(--rust), var(--primary));
  box-shadow: 0 6px 20px rgba(0,0,0,0.4);
  filter: brightness(1.1);
}

/* Navigation sin escalado */
.list-unstyled a:hover span {
  color: var(--white);
  filter: brightness(1.2); /* Usar brightness en lugar de scale */
}

/* Botones principales sin escalado */
.btn-primary:hover {
  transform: translateY(-1px); /* Movimiento mínimo */
  box-shadow: 0 8px 25px rgba(199, 161, 147, 0.35);
}

/* ELIMINAR COMPLETAMENTE ESTAS ANIMACIONES SI CAUSAN PROBLEMAS */

/* Comentar o eliminar el parallax scroll */
/*
window.addEventListener('scroll', function() {
  const scrolled = window.pageYOffset;
  const parallax = document.querySelector('.img.bg-wrap');
  if (parallax) {
    const speed = scrolled * 0.5;
    parallax.style.transform = `translateY(${speed}px)`;
  }
});
*/

/* Simplificar las animaciones del intersection observer */
const observerOptions = {
  threshold: 0.1,
  rootMargin: '0px 0px -50px 0px'
};

const observer = new IntersectionObserver(function(entries) {
  entries.forEach(entry => {
    if (entry.isIntersecting) {
      entry.target.style.opacity = '1';
      /* No agregar transforms aquí */
    }
  });
}, observerOptions);

/* Configurar elementos solo con opacity */
document.querySelectorAll('.elegant-card, .chart-card').forEach(el => {
  el.style.opacity = '0';
  el.style.transition = 'opacity 0.6s ease';
  observer.observe(el);
});