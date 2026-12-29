<?php

namespace app\components;

use Yii;
use yii\base\ActionFilter;
use yii\web\UnauthorizedHttpException;

/**
 * Este servicio tiene dominio publico y emite documentos tributarios: solo atiende a la
 * API, que ya comprobo la sesion y el rol. Va sobre la aplicacion entera, asi que una ruta
 * nueva nace cerrada.
 */
class SoloLaApi extends ActionFilter
{
    public $clave;
    /** false: deja pasar y lo anota. Para comprobar en produccion antes de cerrar. */
    public $exigir = true;
    /** Cuanto sirve una firma, en segundos. */
    public $vigencia = 360;
    /** El enlace al PDF queda en una pantalla abierta: tiene que servir toda la jornada. */
    public $vigenciaPorRuta = ['emitir/pdf2' => 86400];
    /** El reloj de quien firma puede ir un poco adelantado. */
    const ADELANTO = 60;

    public function beforeAction($action)
    {
        // Tampoco se exime OPTIONS: ningun navegador llama directo, y Yii cree en la cabecera que dice serlo.
        $r = Yii::$app->request;
        $edad = FirmaDeLlamada::edad((string) $this->clave, $r->method, $r->pathInfo, $r->queryString, self::cuerpo(), time());
        $vigencia = $this->vigenciaPorRuta[$action->uniqueId] ?? $this->vigencia;
        if ($edad !== null && $edad >= -self::ADELANTO && $edad <= $vigencia) {
            return true;
        }

        // Sin la consulta: puede traer datos de un cliente.
        Yii::warning("Llamada sin firma valida: {$r->method} {$r->pathInfo} " . ($edad === null ? 'firma ausente o mala' : "firmada hace $edad s"), 'solo-la-api');
        if (!$this->exigir) {
            return true;
        }

        throw new UnauthorizedHttpException('Este servicio sólo atiende a la API de Ayala.');
    }

    private static function cuerpo(): string
    {
        // Lo firmado tiene que cubrir todo lo que llega: los campos sueltos no se aceptan.
        if (!$_FILES) {
            return strncasecmp((string) Yii::$app->request->contentType, 'multipart/', 10) === 0 ? 'sin-firmar' : Yii::$app->request->rawBody;
        }
        $campo = key($_FILES);
        $ruta = $_FILES[$campo]['tmp_name'];

        return count($_FILES) === 1 && !$_POST && is_string($ruta) && is_uploaded_file($ruta) ? FirmaDeLlamada::cuerpoDeArchivo($campo, $ruta) : 'sin-firmar';
    }
}
