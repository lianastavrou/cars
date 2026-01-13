<!DOCTYPE html>
<html lang="en">
<head>
 <title>cars</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
</head>

<body>

<?php
$car = array (
  array("brand"=>"Ford", "model"=>"Focus", "year"=>1999, "colour"=>"blue"),
  array("brand"=>"Opel", "model"=>"Corsa", "year"=>1983, "colour"=>"white"),
  array("brand"=>"Skoda", "model"=>"Fabia", "year"=>2000, "colour"=>"red"),
  array("brand"=>"Porsche", "model"=>"Cayenne", "year"=>2003, "colour"=>"black"),
  array("brand"=>"Toyota", "model"=>"Yaris", "year"=>1999, "colour"=>"grey"),
  array("brand"=>"Renault", "model"=>"Megane", "year"=>1996, "colour"=>"green"),
  array("brand"=>"Kia", "model"=>"Ceed", "year"=>2007, "colour"=>"white"),
  array("brand"=>"Subaru", "model"=>"Impreza", "year"=>1993, "colour"=>"blue"),
  array("brand"=>"Chevrolet", "model"=>"Aveo", "year"=>2004, "colour"=>"black"),
  array("brand"=>"Suzuki", "model"=>"Swift", "year"=>1984, "colour"=>"grey")
);

?>

<div class="container">
  <table id="cartable" class="table table-bordered">
    <thead>
	  <tr>
	    <th>Brand</th>
		<th>Model</th>
		<th>Year</th>
		<th>Colour</th>
	  </tr>
	</thead>
	<tbody>
	<?php foreach ($car as $c) { ?>
	
	  <tr>
	       <td id="col_1"><?= $c["brand"] ?></td>
		   <td id="col_2"><?= $c["model"] ?></td>
		   <td id="col_3"><?= $c["year"] ?></td>
		   <td id="col_4"><?= $c["colour"] ?></td>
	  </tr>
	
	<?php } ?>
	
	</tbody>
	
  </table>
</div>

<div class="container">

<label for="text">Εισάγετε το model και πατήστε το Submit</label>

<form class="form-inline">
  <div class="form-group">
    <input type="text" class="form-control" id="mdl">
  </div>
  <button type="submit" id="btn1" class="btn btn-default">Submit</button>
  <button type="button" id="btn2" class="btn btn-info">Ανανέωση</button>
</form>


</div>	

<script>

$(document).ready(function(){
   $("#btn2").hide();
	$("#btn1").click(function(){
		
	    var count = 0;
		var input_val = $("#mdl").val();
		
        if(input_val != ""){
		 var $no_rows = $("#cartable tbody tr").filter(function(){
		 return $.trim($(this).find("td").eq(1).text()) != input_val;
		}).hide();  
		
		$("#btn2").show();
		$("#btn2").click(function(){
			var $rows = $("#cartable tbody tr").filter(function(){
		    return $.trim($(this).find("td").eq(1).text()) != input_val;
		}).show(); 
		$("#btn2").hide();
		
		});
		
	        
		$("#cartable tbody tr").each(function(){
			
		count = count+(($(this).find("td").eq(1).text()) != input_val ? 1 : 0 );  });
		  
		    if(count == 10 ){ 
			$("#btn2").hide();
			var $rows = $("#cartable tbody tr").filter(function(){
		    return $.trim($(this).find("td").eq(1).text()) != input_val;
		    }).show();
	
		      alert("Δεν βρέθηκε");}
		     
			 return false;	
			 
		}
			  
		else{
			
		alert("Δεν δώσατε τιμή");}    
		
	});
	
});
	
</script>

</body>

</html>