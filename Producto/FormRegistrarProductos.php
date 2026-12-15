<center>
    <form name="frmRegistrarProductos" id="frmRegistrarProductos"    action="Producto/InsertarProductos.php"  method="POST" enctype="multipart/form-data">

        <!--El ID o llave primaria no se escribe en el formulario de REGISTRO-->
        <!--Los atributos son los de color rojo-->

        <label> nombre*
            <input type="text" name="txtnombre" id="txtnombre" required />
        </label><br>

        <label> imagen*
            <p>Arrastra la imagen o escríbelo manualmente</p>
            <input type="file" name="imagenArchivo" id="imagenArchivo" accept="image/*" />
            <input type="text" name="txtimagen" id="txtimagen"
                   placeholder="O escribe el nombre del archivo (ej. jabon.jpg)" />
        </label><br>

        <label> tipo*
            <input type="text" name="txttipo" id="txttipo" required />
        </label><br>
        <label> precio*
            <input type="text" name="txtprecio" id="txtprecio" required />
        </label><br>
        <label> stock*
            <input type="text" name="txtstock" id="txtstock" required />
        </label><br>

        <input type="submit" name="btnRegistrarProducto" id="btnRegistrarProducto" value="Guardar" />
    </form>
</center>
