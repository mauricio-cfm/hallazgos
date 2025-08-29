<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Hallazgos</title>
    <!-- Bootstrap -->
	<link href="css/bootstrap.css" rel="stylesheet">
	<!-- HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries -->
	<!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
	<!--[if lt IE 9]>
		  <script src="https://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js"></script>
		  <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
		<![endif]-->
  </head>

	
<body style="padding-top: 100px">
	  
<?php include("header.php") ?>
	
<div class="container">
  <div class="row">
	  <div class="col-md-4 titulo-region">
			<span class="label label-titulo-region">SELECCIONA UNA REGIÓN PARA COMENZAR</span> 		  
	  </div>
  </div>
</div>

<div class="container regiones">
<?php 
$region = $_GET['region'];
$div_activo="div_activo";
$span_activo="span_activo";	
?>	
	
	<div class="row" style="margin-top: 25px;">		
	  <div class="col-md-1 mapa_chile">
			<?php 
					  switch ($region) {
						case 1:	  
			?>		  
					  <img src="img/region_1.png" class="img-responsive" alt="Placeholder image">
			<?php 
						break;
						case 2:	  
			?>		  
					  <img src="img/region_2.png" class="img-responsive" alt="Placeholder image">
			<?php 
						break;
						case 3:	  
			?>		  
					  <img src="img/region_3.png" class="img-responsive" alt="Placeholder image">
			<?php 
						break;
						case 4:	  
			?>		  
					  <img src="img/region_4.png" class="img-responsive" alt="Placeholder image">
			<?php 
						break;
						case 5:	  
			?>		  
					  <img src="img/region_5.png" class="img-responsive" alt="Placeholder image">
			<?php 
						break;
						case 6:	  
			?>		  
					  <img src="img/region_6.png" class="img-responsive" alt="Placeholder image">
			<?php 
						break;
						case 7:	  
			?>		  
					  <img src="img/region_7.png" class="img-responsive" alt="Placeholder image">
			<?php 
						break;
						case 8:	  
			?>		  
					  <img src="img/region_8.png" class="img-responsive" alt="Placeholder image">
			<?php 
						break;
						case 9:	  
			?>		  
					  <img src="img/region_9.png" class="img-responsive" alt="Placeholder image">
			<?php 
						break;
						case 10:	  
			?>		  
					  <img src="img/region_10.png" class="img-responsive" alt="Placeholder image">
			<?php 
						break;
						case 11:	  
			?>		  
					  <img src="img/region_11.png" class="img-responsive" alt="Placeholder image">
			<?php 
						break;
						case 12:	  
			?>		  
					  <img src="img/region_12.png" class="img-responsive" alt="Placeholder image">
			<?php 
						break;
						case 13:	  
			?>		  
					  <img src="img/region_13.png" class="img-responsive" alt="Placeholder image">
			<?php 
						break;
						case 14:	  
			?>		  
					  <img src="img/region_14.png" class="img-responsive" alt="Placeholder image">
			<?php 
						break;
						case 15:	  
			?>		  
					  <img src="img/region_15.png" class="img-responsive" alt="Placeholder image">
			<?php 
						break;	
						default:
			?>		  
					  <img src="img/chile_home.png" class="img-responsive" alt="Placeholder image">
			<?php 
					  }
			?>
				  
	  </div>
	
	<div class="col-md-1 lista_regiones">
			   
		<a href="index.php?region=15#region15">
		<div class="row region_15">		
		  <div class="col-md-1 div-region-15 <?php  if ($region==15) echo $div_activo  ?>">
			  <span class="label label-nombre-region <?php  if ($region==15) echo $span_activo  ?>">ARICA Y PARINACOTA</span>
          </div>
		</div>
		</a>
  

		<a href="index.php?region=1#region15" id="region1" name="region1">
		<div class="row region_1">		
			<div class="col-md-1 div-region-1 <?php  if ($region==1) echo $div_activo  ?>">
			  <span class="label label-nombre-region <?php  if ($region==1) echo $span_activo  ?>">TARAPACA</span>
    		</div>
		</div>	
        </a>			

		<a href="index.php?region=2#region15" id="region2" name="region2">
		<div class="row region_2">		
		  <div class="col-md-1 div-region-2 <?php  if ($region==2) echo $div_activo  ?>">
			  <span class="label label-nombre-region <?php  if ($region==2) echo $span_activo  ?>">ANTOFAGASTA</span>
		  </div>
		</div>	
 	    </a>			
		
		<a href="index.php?region=3#region15" id="region3" name="region3">
		<div class="row region_3">		
		  <div class="col-md-1 div-region-3 <?php  if ($region==3) echo $div_activo  ?>">
			  <span class="label label-nombre-region <?php  if ($region==3) echo $span_activo  ?>">ATACAMA</span>
	      </div>
		</div>	
 	    </a>			
		
		<a href="index.php?region=4#region15" id="region4" name="region4">
		<div class="row region_4">		
		  <div class="col-md-1 div-region-4 <?php  if ($region==4) echo $div_activo  ?>">
			  <span class="label label-nombre-region <?php  if ($region==4) echo $span_activo  ?>">COQUIMBO</span>
          </div>
		</div>	
 	    </a>			
		
		<a href="index.php?region=5#region15" id="region5" name="region5">
		<div class="row region_5">		
		  <div class="col-md-1 div-region-5 <?php  if ($region==5) echo $div_activo  ?>">
			  <span class="label label-nombre-region <?php  if ($region==5) echo $span_activo  ?>">VALPARAISO</span>
          </div>
		</div>	
 	    </a>			
		
		<a href="index.php?region=13#region15" id="region13" name="region13">
		<div class="row region_13">		
		  <div class="col-md-1 div-region-13 <?php  if ($region==13) echo $div_activo  ?>">
			  <span class="label label-nombre-region <?php  if ($region==13) echo $span_activo  ?>">METROPOLITANA</span>
          </div>
		</div>	
 	    </a>			
		
		<a href="index.php?region=6#region15" id="region6" name="region6">
		<div class="row region_6">		
		  <div class="col-md-1 div-region-6 <?php  if ($region==6) echo $div_activo  ?>">
			  <span class="label label-nombre-region <?php  if ($region==6) echo $span_activo  ?>">O'HIGGINS</span>
          </div>
		</div>	
 	    </a>			
		
		<a href="index.php?region=7#region7" id="region7" name="region7">
		<div class="row region_7">		
		  <div class="col-md-1 div-region-7 <?php  if ($region==7) echo $div_activo  ?>">
			  <span class="label label-nombre-region <?php  if ($region==7) echo $span_activo  ?>">MAULE</span>
          </div>
		</div>	
 	    </a>			
		
		<a href="index.php?region=8#region8" id="region8" name="region8">
		<div class="row region_8">		
		  <div class="col-md-1 div-region-8 <?php  if ($region==8) echo $div_activo  ?>">
			  <span class="label label-nombre-region <?php  if ($region==8) echo $span_activo  ?>">BIO BIO</span>
          </div>
		</div>	
 	    </a>			
		
		<a href="index.php?region=9#region9" id="region9" name="region9">
		<div class="row region_9">		
		  <div class="col-md-1 div-region-9 <?php  if ($region==9) echo $div_activo  ?>">
			  <span class="label label-nombre-region <?php  if ($region==9) echo $span_activo  ?>">ARAUCANIA</span>
          </div>
		</div>
 	    </a>			
		
		<a href="index.php?region=14#region14" id="region14" name="region14">
		<div class="row region_14">		
		  <div class="col-md-1 div-region-14 <?php  if ($region==14) echo $div_activo  ?>">
			  <span class="label label-nombre-region <?php  if ($region==14) echo $span_activo  ?>">LOS RIOS</span>
          </div>
		</div>	
 	    </a>			
		
		<a href="index.php?region=10#region10" id="region10" name="region10">
		<div class="row region_10">		
		  <div class="col-md-1 div-region-10 <?php  if ($region==10) echo $div_activo  ?>">
			  <span class="label label-nombre-region <?php  if ($region==10) echo $span_activo  ?>">LOS LAGOS</span>
          </div>
		</div>	
 	    </a>			
		
		<a href="index.php?region=11#region11" id="region11" name="region11">
		<div class="row region_11">		
		  <div class="col-md-1 div-region-11 <?php  if ($region==11) echo $div_activo  ?>">
			  <span class="label label-nombre-region <?php  if ($region==11) echo $span_activo  ?>">AYSEN</span>
          </div>
		</div>	
 	    </a>			
		
		<a href="index.php?region=12#region12" id="region12" name="region12">
		<div class="row region_12">		
		  <div class="col-md-1 div-region-12 <?php  if ($region==12) echo $div_activo  ?>">
			  <span class="label label-nombre-region <?php  if ($region==12) echo $span_activo  ?>">MAGALLANES</span>
          </div>
		</div>	
        </a>	
			
	  </div>
	
	<div class="col-md-1 lista_hallazgos">
		
 
				<a href="index.php?hallazgo=15#region<?php echo $region  ?>"  id="region<?php echo $region  ?>" name="region<?php echo $region  ?>">
				<div class="row hallazgo_<?php echo $region  ?>">						
					<div class="col-md-1 hallazgo">
						<span class="label label-nombre-hallazgo">Recinto 1</span>
					</div>	
				</div>					
				</a>

					
	</div>		
		
	</div>
			
</div>	
	
<?php include("footer.php") ?>
	
  </body>
</html>