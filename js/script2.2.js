$(document).ready(function(){
    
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


// Utilizamos como objetivos todos los
// elementos que tengan la clase lazyLoad,
// que vimos en el HTML de ejemplo.
var targets = document.querySelectorAll('.lazyLoad');

// Instanciamos un nuevo observador.
var observer = new IntersectionObserver(onScrollEvent);

// Y se lo aplicamos a cada una de las
// imágenes.
targets.forEach(function(entry) {
    observer.observe(entry);
});

	// AGREGANDO CLASE ACTIVE AL PRIMER ENLACE ====================
	$('.category_list .category_item[category="novedades"]').addClass('ct_item-active');
	var catProduct = $(this).attr('category');
		console.log(catProduct);

		// OCULTANDO PRODUCTOS =========================
		$('.product-item').css('transform', 'scale(0)');
		function hideProduct(){
			$('.product-item').hide();
		} setTimeout(hideProduct,400);

		// MOSTRANDO PRODUCTOS =========================
		function showProduct(){
			
            
            $('.product-item[category3="novedades"]').show();
            $('.product-item[category3="novedades"]').css('transform', 'scale(1)');


    
		} setTimeout(showProduct,400);
        

	// FILTRANDO PRODUCTOS  ============================================

	$('.category_item').click(function(){
		var catProduct = $(this).attr('category');
		console.log(catProduct);

		// AGREGANDO CLASE ACTIVE AL ENLACE SELECCIONADO
		$('.category_item').removeClass('ct_item-active');
		$(this).addClass('ct_item-active');

		// OCULTANDO PRODUCTOS =========================
		$('.product-item').css('transform', 'scale(0)');
		function hideProduct(){
			$('.product-item').hide();
		} setTimeout(hideProduct,400);

		// MOSTRANDO PRODUCTOS =========================
		function showProduct(){
			
            $('.product-item[category="'+catProduct+'"]').show();
			$('.product-item[category="'+catProduct+'"]').css('transform', 'scale(1)');
            $('.product-item[category2="'+catProduct+'"]').show();
            $('.product-item[category2="'+catProduct+'"]').css('transform', 'scale(1)');
            $('.product-item[category3="'+catProduct+'"]').show();
            $('.product-item[category3="'+catProduct+'"]').css('transform', 'scale(1)');


    
		} setTimeout(showProduct,400);
           
      
    
	});

    
});