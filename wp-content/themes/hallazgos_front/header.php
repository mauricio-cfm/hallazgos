<html class="no-js" lang="en"> <!--<![endif]-->
<head>

<!-- Global site tag (gtag.js) - Google Analytics -->
<script async src="https://www.googletagmanager.com/gtag/js?id=UA-74033176-1"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());
  gtag('config', 'UA-74033176-1');
</script>
	
	
<script LANGUAGE="JavaScript">
function redireccionar() {
var url920 = "https://interactivos.museodelamemoria.cl/hallazgos/?page_id=469";
if ((screen.width < 920) )
window.location.href= url920;
}
</script>	
	<meta charset="utf-8">
	<title><?php
	/*
	 * Print the <title> tag based on what is being viewed.
	 */
	global $page, $paged;

	wp_title( '|', true, 'right' );

	
	?>Museo de la Memoria</title>
    <!--<link rel="shortcut icon" href="http://www.museodelamemoria.cl/wp-content/themes/front/favicon.png" />-->
	<meta name="description" content="">
	<meta name="author" content="">

	<meta name="viewport" content="width=device-width">
    
	<link rel="stylesheet" type="text/css" href="<?php bloginfo('template_url'); ?>/css/estilo.css">
    <link href='https://fonts.googleapis.com/css?family=Ruda:400,700,900&subset=latin,latin-ext' rel='stylesheet' type='text/css'>
     	
    <script src="https://code.jquery.com/jquery-1.8.2.js"></script>
	<script type="text/javascript" src="<?php bloginfo('template_url'); ?>/js/jquery.js"></script>
	<script type="text/javascript" src=	"<?php bloginfo('template_url'); ?>/js/slides.min.jquery.js"></script>
    <!--<script type="text/javascript" src=	"http://memoriaaudiovisual.cl/wp-content/themes/memoria_audiovisual_front/js/slides.min.jquery.js"></script> -->
    <script>
		var mapa = $(".mapa iframe").attr("src");
		jQuery(document).ready(function(){
			$(".region a").click(function(e) {
				var carga = $(this).attr("id");
				$.ajax({
					url: carga,
					success: function(data){
					$('.listaMemoriales').html(data);
					$('.detalleMemorial').html('');
					//$('.detalleMemorial').css('display','none');
					$('#slides').slides({

						preload: true,
						play: 5000,
						pause: 2500,
						generateNextPrev: true
					});
					}
				})
			});
			
			$('.contactoabre').click(function(){
                $('.contactoContenedor').slideDown('400');
				$('.contactoCaja').delay('600').fadeIn("slow");
				$('.cerrar').delay('1000').fadeIn("slow");
                })
				
			$('.cerrar').click(function(){
				$('.contactoCaja').fadeOut("fast");
				$('.cerrar').fadeOut("fast");
                $('.contactoContenedor').delay('200').fadeOut("fast");
                })
				
			$('.memorial li').live("click",function(){   
				$('.memorial li').css("background-color","#464646");
				$('.memorial li').css("color","#BFBFBF");
				$(this).css("background-color","#009ca6");
				$(this).css("color","#FFF");
				
				})
				
			$('.region li a').click(function(){  
				$('.mapaPais img').replaceWith('<img class="m01 map" src="https://interactivos.museodelamemoria.cl/hallazgos/wp-content/themes/hallazgos_front/mapa/'+$(this).attr('title')+'.png" />');
				$('.region li a').css("color","#FFF");
				$(this).css("color","#009ca6");
				$('.intro').css("display","none");
				})
				  
        	});

	</script>	
    
</head>