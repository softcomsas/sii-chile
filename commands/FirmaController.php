<?php

namespace app\commands;

use app\components\FirmaDeLlamada;
use Yii;
use yii\console\Controller;
use yii\console\ExitCode;

/** Para que el cron de este mismo contenedor pueda llamar al servicio. */
class FirmaController extends Controller
{
    /** Escribe la consulta firmada: `yii firma/consulta GET emitir/pendientes ambiente=PROD` */
    public function actionConsulta($metodo, $ruta, $consulta = '')
    {
        $this->stdout(FirmaDeLlamada::firmar(Yii::$app->params['AUTH_HASH.KEY'], $metodo, $ruta, $consulta, '', time()));

        return ExitCode::OK;
    }
}
