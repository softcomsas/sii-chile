<?php

return [
    'adminEmail' => 'admin@example.com',
    'senderEmail' => 'noreply@example.com',
    'senderName' => 'Example.com mailer',

    //JWT
    'JWT.SECRET'=> '123456',
    'JWT.EXPIRE'=> 300,

    /*
     * La clave con la que firma la API: es su `SII_KEY`, y va en params-local. Vacia no
     * abre nada, rechaza todo. Con EXIGIR en false solo se anota lo que se rechazaria.
     */
    'AUTH_HASH.KEY' => '',
    'AUTH_HASH.EXIGIR' => true,

    //SII
    'SII.AMBIENTE' => 'DEV',


    //Firma
    'config' => [],

    'TIPOS_DTE_PERMITIDOS' => ['33', '34', '39', '41', '46'],
    'RUT_OMITIDOS' => [],

    'EMAILS_SOPORTE' => [],
];
