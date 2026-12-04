$(document).ready(function(){
    
document.getElementById("fotobaz").src="categorias/baz3.jpg";
document.getElementById("fotocar").src="categorias/car3.jpg";
document.getElementById("fotocarp").src="categorias/carp3.jpg";
document.getElementById("fotocart").src="categorias/cart3.jpg";
document.getElementById("fotocol").src="categorias/col3.jpg";
document.getElementById("fotocyc").src="categorias/cyc3.jpg";
document.getElementById("fotoele").src="categorias/ele3.jpg";
document.getElementById("fotojdc").src="categorias/jdc3.jpg";
document.getElementById("fotojdm").src="categorias/jdm3.jpg";
document.getElementById("fotojed").src="categorias/jed3.jpg";
document.getElementById("fotojud").src="categorias/jug3.jpg";
document.getElementById("fotolib").src="categorias/lib3.jpg";
document.getElementById("fotomar").src="categorias/mar3.jpg";
document.getElementById("fotomoc").src="categorias/moc3.jpg";
document.getElementById("fotomun").src="categorias/mun3.jpg";
document.getElementById("fotonav").src="categorias/nav3.jpg";
document.getElementById("fotopel").src="categorias/pel3.jpg";
document.getElementById("fotopeq").src="categorias/peq3.jpg";
document.getElementById("fotorom").src="categorias/rom3.jpg";
document.getElementById("fotovar").src="categorias/var3.jpg";
document.getElementById("fotoveh").src="categorias/veh3.jpg";
document.getElementById("fotover").src="categorias/ver3.jpg";


// Utilizamos como objetivos todos los
// elementos que tengan la clase lazyLoad,
// que vimos en el HTML de ejemplo.
var targets = document.querySelectorAll('.lazyLoad');


        function onScrollEvent(entries, observer) {
    entries.forEach(function(entry) {
        if (entry.isIntersecting) {
            var attributes = entry.target.attributes;
            var src = attributes['class'].textContent;
            entry.target.src = src;
            entry.target.classList.add('visible');
        }
    });
}

  $('.slick-carousel').slick({
  infinite: true,
  slidesToShow: 8,
  slidesToScroll: 1,
  arrows: false,
  autoplay: true,
  vertical: false,
  autoplaySpeed: 2000,

      responsive:[
          {
        breakpoint: 1600,
      settings: {
         slidesToShow: 8,
           
        }
        },
        {   
      breakpoint: 1400,
      settings: {
        slidesToShow: 5,

        }
     },
    
     {
       breakpoint: 768,
      settings: {
             slidesToShow: 3,

        }
     },
     
      ]
    });


// Instanciamos un nuevo observador.
var observer = new IntersectionObserver(onScrollEvent);

// Y se lo aplicamos a cada una de las
// imágenes.
targets.forEach(function(entry) {
    observer.observe(entry);
});

});