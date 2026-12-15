<?php
//Este es un comentario
//15 de Septiembre de 2026
$IDAlumno = 64663;
$Apaterno = "Lonce";
$Amaterno= "Pelaez";
$Nombre = "Alan";
?>
<h1>Moran Reyes Byron Danilo</h1>
<h2>Practica Tablas</h2>
<!--  <table> es para crear tablas  --->
<table border ="1">
   <tr>
       <th>IDAlumno</th>
       <th>Apaterno</th>
       <th>Amaterno</th>
       <th>Nombre</th>
   </tr>
   <tr>
       <td>6465</td>   
	   <td>Moran</td>
	   <td>Reyes</td>
	   <td>Byron Danilo</td>
   </tr>
   <tr>
       <td><?=$IDAlumno?></td> <!--- despliega variable en php  ---> 
	   <td><?=$Apaterno?></td>
	   <td><?=$Amaterno?></td>
	   <td><?=$Nombre?></td>
   </tr>
</table>