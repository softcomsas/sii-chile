<?php

namespace app\components;

/**
 * La firma con la que la API demuestra que una llamada es suya.
 *
 * ESTA CLASE ESTA REPETIDA, IGUAL, en `reayala-new-api/components/sii`: la API
 * firma y este servicio comprueba. Si cambia una sin la otra se corta la emision;
 * las dos tienen la misma prueba con la misma firma esperada.
 *
 * Firma el texto exacto que viaja (consulta y cuerpo), no lo que cada lado lea de el:
 * un numero que llega como texto daria otra firma.
 */
class FirmaDeLlamada
{
    /** La consulta con `t` y `h` agregados al final. */
    public static function firmar(string $clave, string $metodo, string $ruta, string $consulta, string $cuerpo, int $t): string
    {
        return ($consulta === '' ? '' : "$consulta&") . "t=$t&h=" . self::calcular($clave, $metodo, $ruta, $consulta, $cuerpo, $t);
    }

    /** Hace cuantos segundos se firmo, o null si la firma no es buena. */
    public static function edad(string $clave, string $metodo, string $ruta, string $consulta, string $cuerpo, int $ahora): ?int
    {
        if ($clave === '' || !preg_match('/^(?:(.*)&)?t=(\d{1,12})&h=([0-9a-f]{64})$/s', $consulta, $m)) {
            return null;
        }
        if (!hash_equals(self::calcular($clave, $metodo, $ruta, $m[1], $cuerpo, (int) $m[2]), $m[3])) {
            return null;
        }

        return $ahora - (int) $m[2];
    }

    /** Un archivo subido no llega como cuerpo: se firma por su contenido. */
    public static function cuerpoDeArchivo(string $campo, string $ruta): string
    {
        return "archivo:$campo:" . hash_file('sha256', $ruta);
    }

    private static function calcular(string $clave, string $metodo, string $ruta, string $consulta, string $cuerpo, int $t): string
    {
        return hash_hmac('sha256', implode("\n", [strtoupper($metodo), trim($ruta, '/'), $consulta, hash('sha256', $cuerpo), $t]), $clave);
    }
}
