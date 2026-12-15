<center>
	<form name="frmRegistrarEmpleados" id="frmRegistrarEmpleados" action="Clientes/InsertarEmpleados.php" method = "GET">
     <!--El ID o llave primaria no se escribe en el formulario de REGISTRO-->
     <!--Los atributos son los de color rojo-->
	 
	 <label> apellidos*
		<input type="text" name="txtapellidos" id="txtapellidos" required />
	 </label></br>
	 
	 <label> nombres*
		<input type="text" name="txtnombres" id="txtnombres" required />
	 </label></br> 
	 
	 <label> edad*
		<input type="text" name="txtedad" id="txtedad" required />
	 </label></br>
	 
	 <label> correo*
		<input type="text" name="txtcorreo" id="txtcorreo" required />
	 </label></br>
	 
		<input type= "submit" name="btnRegistrarEmpleado" id="btnRegistrarEmpleado" value="Guardar" />
		</br>
    </form>
</center>