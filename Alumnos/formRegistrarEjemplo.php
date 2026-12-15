<h2>Formulario para registrar un alumno</h2>
<!--Requisitos de datos (atributos) en un formulario -->
<!--1.(name) Nombre del formulario.
	2.(id)Identificador del formulario, se recomienda escribir el mismo nombre que en el atributos
	3.(action)Accion/funcion que va a realizar el formulario y quien lo va a realizar
	4.(method)Metodo de envio de la informacion, SIEMPRE debe ser el POST -->
	<!--action se escribe la ruta y el archivo de codigo .php que ejecute-->
<center>
	<form name="frmRegistrarEjemplo" id="frmRegistrarEjemplo" action="Alumnos/InsertarEjemplo.php" method = "GET">
     <!--El ID o llave primaria no se escribe en el formulario de REGISTRO-->
     <!--Los atributos son los de color rojo-->
	 
	 <label> apelllido paterno*
		<input type="text" name="txtapaterno" id="txtapaterno" required />
	 </label></br>
	 
	 <label> apellido materno*
		<input type="text" name="txtamaterno" id="txtamaterno" required />
	 </label></br> 
	 
	 <label> nombres*
		<input type="text" name="txtnombres" id="txtnombres" required />
	 </label></br>
	 
	 <label> edad*
		<input type="text" name="txtedad" id="txtedad" required />
	 </label></br>
	 
	 <label> grupo*
		<input type="text" name="txtgrupo" id="txtgrupo" required />
	 </label></br>
	 
	 <label> altura*
		<input type="text" name="txtaltura" id="txtaltura" required />
	 </label></br>
	 
		<input type= "submit" name="btnRegistrarAlumno" id="btnRegistrarAlumno" value="Guardar" />
		</br>
    </form>
</center>