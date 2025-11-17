<?PHP
class SanitizarEntrada {

    
    // Sanitiza una cadena eliminando espacios y etiquetas HTML
    public static function limpiarCadena($cadena) {
        return trim(strip_tags($cadena));
    }

    // sanitizar numeros
    public static function limpiarNumero ($numero) {
        return filter_var($numero, FILTER_SANITIZE_NUMBER_INT);
    }

    // sanitizar email
    public static function limpiarEmail ($email) {
        return filter_var($email, FILTER_SANITIZE_EMAIL);
    }   
    
   

}
?>