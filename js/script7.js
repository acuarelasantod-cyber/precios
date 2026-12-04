$(document).ready(function(){
    
    document.getElementById("fotobebe").src="categorias/beb2.jpg";
document.getElementById("fotonum").src="categorias/mun2.jpg";
document.getElementById("fotoveh").src="categorias/veh2.jpg";    
document.getElementById("fotocam").src="categorias/cam2.jpg";    
document.getElementById("fotojug").src="categorias/jug2.jpg";    
document.getElementById("fotoCOL").src="categorias/col2.jpg";   
document.getElementById("fotorom").src="categorias/rom2.jpg";   
document.getElementById("fotocta").src="categorias/cta2.jpg";   
document.getElementById("fotopel").src="categorias/pel2.jpg";   
document.getElementById("fotojed").src="categorias/jed2.jpg";      
document.getElementById("fotojuc").src="categorias/juc2.jpg";         
document.getElementById("fotojue").src="categorias/jue2.jpg";     
document.getElementById("fotobaz").src="categorias/baz2.jpg";  
document.getElementById("fotovar").src="categorias/var2.jpg";   
document.getElementById("fotoele").src="categorias/ele2.jpg";      
document.getElementById("fotocar").src="categorias/car2.jpg";    
document.getElementById("fotomoc").src="categorias/moc2.jpg"; 
document.getElementById("fotonav").src="categorias/nav2.jpg"; 
document.getElementById("fotover").src="categorias/ver2.jpg"; 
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