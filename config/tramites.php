<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Mostrar costos de trámites
    |--------------------------------------------------------------------------
    |
    | Controla si las pastillas de costo ($50, $90, $100 pesos) se muestran
    | en los sliders de pasos. Corresponde a la prop "showCosts" del prototipo.
    |
    */
    'show_costs' => env('TRAMITES_SHOW_COSTS', true),

    /*
    |--------------------------------------------------------------------------
    | Opciones del select "Trámite de interés" del formulario de contacto
    |--------------------------------------------------------------------------
    */
    'opciones' => [
        'Trámite de Mejoravit',
        'Apoyo por desempleo Afore',
        'Aún no lo sé, necesito asesoría',
    ],

    /*
    |--------------------------------------------------------------------------
    | Pasos del trámite Mejoravit (Infonavit)
    |--------------------------------------------------------------------------
    */
    'mejoravit' => [
        [
            'numero' => 1,
            'titulo' => 'Verificamos tu cuenta Infonavit',
            'descripcion' => 'Con tu Número de Seguro Social y tu contraseña del portal revisamos tu saldo y tus puntos.',
            'bullets' => [
                ['texto' => 'Número de Seguro Social (NSS)'],
                ['texto' => 'Contraseña del portal Infonavit'],
                ['texto' => 'Acceso a tu correo y teléfono'],
            ],
            'bullets_columns' => 1,
            'nota' => ['texto' => 'El asesor ingresa los datos contigo, nunca por tu cuenta.'],
            'costo' => null,
            'cta' => null,
            'final' => false,
        ],
        [
            'numero' => 2,
            'titulo' => 'No recuerdas tu contraseña',
            'descripcion' => 'Si tu cuenta ya existe pero perdiste el acceso, gestionamos el restablecimiento.',
            'bullets' => [
                ['texto' => 'Solicitamos "olvidé mi contraseña"'],
                ['texto' => 'Recibes el código y asignamos una nueva'],
                ['texto' => 'Confirmas la cuenta con el link del correo'],
            ],
            'bullets_columns' => 1,
            'nota' => null,
            'costo' => '$100 pesos',
            'cta' => null,
            'final' => false,
        ],
        [
            'numero' => 3,
            'titulo' => 'Nunca has creado tu cuenta',
            'descripcion' => 'Damos de alta tu cuenta en el portal oficial con estos requisitos.',
            'bullets' => [
                ['texto' => 'NSS'],
                ['texto' => 'CURP'],
                ['texto' => 'RFC'],
                ['texto' => 'Correo'],
                ['texto' => 'Teléfono'],
                ['texto' => 'Domicilio'],
            ],
            'bullets_columns' => 2,
            'nota' => ['texto' => 'Confirmamos la cuenta con el link que llega a tu correo.'],
            'costo' => null,
            'cta' => null,
            'final' => false,
        ],
        [
            'numero' => 4,
            'titulo' => 'Revisión de elegibilidad y monto',
            'descripcion' => 'Revisamos tus puntos, tu relación laboral vigente y el saldo disponible para Mejoravit.',
            'bullets' => [
                ['texto' => 'Puntos Infonavit'],
                ['texto' => 'Bimestres continuos cotizados'],
                ['texto' => 'Monto autorizado estimado'],
            ],
            'bullets_columns' => 1,
            'nota' => ['texto' => 'Te decimos con claridad si eres candidato antes de continuar.'],
            'costo' => null,
            'cta' => null,
            'final' => false,
        ],
        [
            'numero' => 5,
            'titulo' => 'Solicitud y acompañamiento',
            'descripcion' => 'Presentamos tu solicitud y te acompañamos hasta la autorización y disposición del crédito.',
            'bullets' => [
                ['texto' => 'Firma y seguimiento del trámite'],
                ['texto' => 'Aviso de cada avance'],
                ['texto' => 'Orientación para usar tu tarjeta Mejoravit'],
            ],
            'bullets_columns' => 1,
            'nota' => null,
            'costo' => null,
            'cta' => ['label' => 'Iniciar mi trámite', 'href' => '#contacto'],
            'final' => true,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Pasos del apoyo por desempleo (Afore)
    |--------------------------------------------------------------------------
    */
    'afore' => [
        [
            'numero' => 1,
            'titulo' => 'Verificar que seas candidato',
            'subtitulo' => 'Reporte de Semanas Cotizadas (SISEC)',
            'bullets' => [
                ['texto' => 'Semanas cotizadas (aprox. 150 para el apoyo máximo)'],
                ['texto' => 'Fecha de baja de la empresa'],
                ['texto' => 'Último salario cotizado'],
            ],
            'nota' => null,
            'costo' => '$50 pesos',
            'cta' => null,
            'final' => false,
        ],
        [
            'numero' => 2,
            'titulo' => 'Estado de cuenta Afore',
            'subtitulo' => 'Verificar saldo acumulado',
            'bullets' => [
                ['texto' => 'Saldo mínimo para el apoyo máximo:', 'destacado' => '$36,000 pesos'],
                ['texto' => 'Suma de subcuentas: Cesantía y Vejez, y Ahorro para el Retiro'],
            ],
            'nota' => ['texto' => 'Saldo total mínimo aproximado:', 'destacado' => '$36 mil'],
            'costo' => null,
            'cta' => null,
            'final' => false,
        ],
        [
            'numero' => 3,
            'titulo' => 'Retiros anteriores (SINDO)',
            'subtitulo' => 'Más de 5 años cumplidos desde el último retiro',
            'bullets' => [
                ['texto' => 'Solicitamos tu último SINDO'],
                ['texto' => 'Verificamos que hayan pasado más de 5 años cumplidos'],
                ['texto' => 'Con eso puedes retirar nuevamente'],
            ],
            'nota' => null,
            'costo' => '$90 pesos',
            'cta' => null,
            'final' => false,
        ],
        [
            'numero' => 4,
            'titulo' => 'Cálculo de tu apoyo',
            'subtitulo' => 'Antes de firmar sabes cuánto recibes',
            'bullets' => [
                ['texto' => 'Monto estimado según semanas y saldo'],
                ['texto' => 'Explicación de lo que se descuenta de tu Afore'],
                ['texto' => 'Documentos que debes reunir'],
            ],
            'nota' => ['texto' => 'Los requisitos anteriores son solo para verificar la viabilidad de tu trámite inicial.'],
            'costo' => null,
            'cta' => null,
            'final' => false,
        ],
        [
            'numero' => 5,
            'titulo' => 'Gestión y depósito',
            'subtitulo' => 'Nosotros hacemos el trámite',
            'bullets' => [
                ['texto' => 'Presentamos la solicitud ante tu Afore'],
                ['texto' => 'Damos seguimiento hasta la resolución'],
                ['texto' => 'Tu apoyo se deposita directo a tu cuenta'],
            ],
            'nota' => null,
            'costo' => null,
            'cta' => ['label' => 'Consulta con tu asesor', 'href' => '#contacto'],
            'final' => true,
        ],
    ],

];
