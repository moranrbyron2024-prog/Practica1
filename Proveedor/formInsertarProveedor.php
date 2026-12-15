<center>
	<form name="frmInsertarProveedor" id="frmInsertarProveedor" action="Proveedor/InsertarProveedor.php" method = "GET">
     <!--El ID o llave primaria no se escribe en el formulario de REGISTRO-->
     <!--Los atributos son los de color rojo-->
	 
	 <label> nombre*
		<input type="text" name="txtnombre" id="txtnombre" required />
	 </label></br>
	 
	 <label> direccion*
		<input type="text" name="txtdireccion" id="txtdireccion" required />
	 </label></br> 
	 
	 <label> telefono*
		<input type="text" name="txttelefono" id="txttelefono" required />
	 </label></br>
	 
	 <label> correo*
		<input type="text" name="txtcorreo" id="txtcorreo" required />
	 </label></br>
	
		<input type= "submit" name="btnRegistrarProveedor" id="btnRegistrarProveedor" value="Guardar" />
		</br>
    </form>
</center>