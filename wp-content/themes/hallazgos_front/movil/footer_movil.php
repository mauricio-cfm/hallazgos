<!-- jQuery (necessary for Bootstrap's JavaScript plugins) --> 
	<script src="<?php bloginfo('template_url'); ?>/js_movil/jquery-1.11.3.min.js"></script>
  <!-- Include all compiled plugins (below), or include individual files as needed --> 
	<script src="<?php bloginfo('template_url'); ?>/js_movil/bootstrap.js"></script>
	  
	  <script>
$('div nav a').click(function(e){				
		e.preventDefault();		//evitar el eventos del enlace normal
		var strAncla=$(this).attr('href'); //id del ancla
			$('body,html').stop(true,true).animate({				
				scrollTop: $(strAncla).offset().top
			},1000);
		
	});	  
		  
  </script>	 