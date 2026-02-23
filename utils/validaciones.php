<?php

require __DIR__ . "/../utils/datos.php";

function limpiarCadenas(string $cadena): string
{
    return htmlspecialchars(trim($cadena));
}

function longitudCampoCorrecta(string $nomCampo, string $valorCampo, int $min, int $max): bool
{
    if (strlen($valorCampo) < $min || strlen($valorCampo) > $max) {
        $_SESSION["err_$nomCampo"] = "*** Error, el campo $nomCampo esperaba entre $min y $max caracteres.";
        return false;
    }
    return true;
}

function esCategoriaValida(string $categoria): bool
{
    global $clCategorias;
    $categorias = array_keys($clCategorias);
    if (!in_array($categoria, $categorias)) {
        $_SESSION['err_categoria'] = "*** Error, categoria incorrecta.";
        return false;
    }
    return true;
}
function disponibleValido(string $disponible): bool
{
    $valores=['SI', 'NO'];
    if (!in_array($disponible, $valores)) {
        $_SESSION['err_disponible'] = "*** Error, disponible no seleccionado o incorrecto.";
        return false;
    }
    return true;
}
function precioValido(float $precio): bool{
    if($precio<5 || $precio>999.99){
        $_SESSION['err_precio']='*** Error, el precio debe estar entre 5 y 999.99';
        return false;
    }
    return true;
}

function esNombreUnico(string $nombre, mysqli $conexion, ?int $id=null): bool
{
    
    $q = ($id==null) ? "select 1 from videojuegos where nombre=?" : "select 1 from videojuegos where nombre=? AND id != ?";
    $stmt = mysqli_stmt_init($conexion);
    mysqli_stmt_prepare($stmt, $q);
    ($id==null) ? mysqli_stmt_bind_param($stmt, 's', $nombre) : mysqli_stmt_bind_param($stmt, 'si', $nombre, $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);
    $filas=mysqli_stmt_num_rows($stmt);
    mysqli_stmt_close($stmt);
    if($filas){
        $_SESSION['err_nombre']="*** Error, el videojuego: '$nombre' ya existe!!!";
        return false;
    }
    return true;
}

function pintarError($nomError)
{
    if (isset($_SESSION[$nomError])) {
        echo "<p class='mt-1 text-sm text-red-500 italic'>{$_SESSION[$nomError]}</p>";
        unset($_SESSION[$nomError]);
    }
}
