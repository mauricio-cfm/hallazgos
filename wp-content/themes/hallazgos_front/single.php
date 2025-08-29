<?php if (have_posts()) : while (have_posts()) : the_post(); ?>

	<div class="contenedorDetalleMemorial" id="detallamemorial">
	
		<h2><?php the_title(); ?></h2>
		<div id="ventanaPopup1"></div>
		<div id="ventanaPopup1Fondo"></div>
		
		<script type="Text/Javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/1.8.3/jquery.min.js"></script>
		<script type="text/javascript" src="<?php bloginfo('template_url'); ?>/js/slide/jquery.sudoSlider.js"></script>
		<link rel="stylesheet" type="text/css" href="<?php bloginfo('template_url'); ?>/js/slide/style.css">		
		
		<script type="text/javascript" >
		    $(document).ready(function(){	
		        var oldt = 0;
		        var sudoSlider = $("#slider").sudoSlider({
		            beforeAniFunc: function(t){
		                var width = $(this).width();
		                var diff = Math.sqrt(Math.abs(oldt-t));
		                var speed = parseInt(diff*800);
		
		                $('.nextBtn').animate(
		                    { left: width },
		                    {
		                        queue:false,
		                        duration:speed
		                    }
		                );
		                oldt = t;
		             }
		        });
		    });			
		 </script>
		
		<div id="slider" style="width:100% !important;">
		    <ul>
		    	<?php $fotos = get_order_field('imagen_hallazgo');
             	foreach($fotos as $foto){
				  echo '<li>';
				  if(get_image('imagen_hallazgo',1,$foto)==""){
					echo '<img src="'.get_bloginfo('template_url').'/img/fotoNo.jpg">';					
				  } else {
				  	echo get_image('imagen_hallazgo',1,$foto); //the first param is the name field
				  }
				  echo '</li>';
				} ?>
		    </ul>
		</div>
		
		<?php /* ?>
		<div class="galeria">
       		<?php //echo get_image('imagen_hallazgo'); ?>
			<div id="slides">
                <div class="slides_container">
                 <?php $fotos = get_order_field('imagen_hallazgo');
			
			foreach($fotos as $foto){
			  echo '<div>';
			  echo get_image('imagen_hallazgo',1,$foto); //the first param is the name field
			  echo '</div>';
			} ?>

                	
					
                
                </div><!-- /slides-container -->
            </div><!-- /slides -->
            
        </div><!-- /galeria -->
        <?php */ ?>
        
        <br class="limpia" />
                
		<div class="descripcion">
			<div class="mapa" id='<?php // echo get('mapa_online');?>'>
				<div class="video">
					<?php
					$busca=strpos((get('video_hallazgo')), 'src');
					if($busca!==FALSE){
					?>
					<?php echo get('video_hallazgo'); ?>
					<div id="ampliarvideo" >Ampliar Video</div> 						
					<?php }?>
					<br class="limpia" />
				</div> 
			
				<?php
				$busca=strpos((get('mapa_online')), 'src');
				if($busca!==FALSE){
				?>
				<?php echo get('mapa_online'); ?>
				<div id="ampliarmapa" >Ampliar Mapa</div> 						
				<?php }?>
				<br class="limpia" />
				
	        	
				<strong style="font-weight:bold;">Lugar: </strong><?php echo get('lugar');?><br /><br />
	        </div><!-- /mapa -->
	        
			<strong style="font-weight:bold;">Fecha: </strong><?php echo get('fecha');?><br /><br />
			<strong style="font-weight:bold;">Fuente: </strong><?php the_content(); ?>
		</div><!--/ descripcion -->

 	</div><!-- /contenedorDetalleMemorial -->
    <div class="mapBig">
    	<div class="cerrar"></div>
    </div><!-- /mapBig -->
<?php endwhile; else: ?>
<?php endif; ?>
      
<script type="text/javascript" src="<?php bloginfo('template_url'); ?>/js/mimapa.js"></script> 
<script type="text/javascript" src="<?php bloginfo('template_url'); ?>/js/mivideo.js"></script> 
<script src="http://memoriaaudiovisual.cl/wp-content/themes/memoria_audiovisual_front/js/slides.min.jquery.js"></script> 
<script language="javascript" type="text/javascript">

var mapa = $(".mapa iframe").attr("src");
var uno = '<iframe src="';
var dos = '"></iframe>';
var todo = uno+mapa+dos;

function loadMap() {
//alert(todo)
document.getElementById('ventanaPopup1').innerHTML = todo;
}

var video = $(".video iframe").attr("src");
var uno = '<iframe src="';
var dos = '"></iframe>';
var todo2 = uno+video+dos;
//alert(todo2)
function loadVid() {
document.getElementById('ventanaPopup1').innerHTML = todo2;
}

</script>

<style>
.video iframe{
display:none;
}
</style>