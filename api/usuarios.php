<?php

// =============== RUTA DE SERVICIOS ==================

$entidad = "private/usuarios";

// USV-000009 | - Para validaciones generales
// UBD-000005 | - Para problemas en la BD, nos ayudará a detectar el punto exacto donde está el problema

// ================  GET ALL USUARIOS ================= 

$get_usuarios_publicos = new GetDBOperation("TBL_WEBSITE_USUARIOS_PUBLICOS");
$get_usuarios_publicos->columns = "*";
$get_usuarios_publicos->where = ["ID_INSTANCIA" => $INSTANCIA];

$router->map('GET', "$entidad/allusuarios/", function() {
    global $get_usuarios_publicos;
    $response = $get_usuarios_publicos->execute();
    $responseArray = json_decode(json_encode($response), true);
    $responseArray["total"] = count($responseArray["data"]);
    echo json_encode($responseArray);
}, $entidad . "get_usuarios_publicos");


// ================  GET MODULOS TOPNAV ================= 

	//$get_modulo_topnav = new GetDBOperation("TBL_SUPERADMIN_VISTAS");
	//$get_modulo_topnav->columns = ["ID", "ID_MODULO", "NOMBRE", "SCRIPT", "ORDEN", "TIPO", "ID_TOP_GROUP", "NIVEL", "LEFTNAV_ON"];
	//$get_modulo_topnav->where = ["ARCHIVADO" => 0, "TIPO[!]" => null, "ID_MODULO"=> $_REQUEST["idModulo"], "ORDER" => "ORDEN"];
	$router->map( 'GET', "$entidad/modulo_topnav/", function(){
		global $database, $TOKEN, $INSTANCIA, $SESION_HASH, $SESION_ID;

		$response = array("response"=>"success"); 
		$data = array();

		$data = $database->select(
			"VI_SUPERADMIN_PERMISOS", // FROM
			[
				"[>]TBL_SUPERADMIN_VISTAS" => ["VISTA_ID" => "ID"]
			],
			["ID", "ID_MODULO", "NOMBRE", "SCRIPT", "ORDEN", "TIPO", "ID_TOP_GROUP", "NIVEL", "LEFTNAV_ON"], // SELECT
			[
				"AND" => [
							"SESION"=>$SESION_HASH,"TOKEN"=>$TOKEN, 
							"VISTA_ORDEN[!]" => "NULL", "ID_MODULO"=> $_REQUEST["idModulo"],
							"ARCHIVADO" => 0, "TIPO[!]" => null
						],
				"ORDER" => ["ORDEN"=>"ASC", "MODULO_ORDEN" => "ASC", "VISTA_ORDEN" => "ASC"]
			] //WHERE
		);

		//print_r($database->last());

		$response["data"] = $data;
		print_r(json_encode($response));


	}, $entidad."get_modulo_topnav");	

// ================  GET ID MODULO ================= 

	$get_modulo_id = new GetDBOperation("TBL_SUPERADMIN_VISTAS");
	$get_modulo_id->columns = ["TBL_SUPERADMIN_VISTAS.ID_MODULO","TBL_SUPERADMIN_MODULOS.NOMBRE"];
	$get_modulo_id->join = [ "[><]TBL_SUPERADMIN_MODULOS" => ["ID_MODULO" => "ID"] ];
	$get_modulo_id->where = ["ARCHIVADO" => 0, "SCRIPT"=> $_REQUEST["vistascript"]];
	$router->map( 'GET', "$entidad/get_id_modulo/", function(){
		global $get_modulo_id;
		$response = $get_modulo_id->execute();
		print_r(json_encode($response)); 
	}, $entidad."get_id_modulo_");	

// ================  GET SINGLE USUARIO DETALLES =========
	$get_usuario_publico = new GetByDBOperation("TBL_WEBSITE_USUARIOS_PUBLICOS");
	$get_usuario_publico->columns = ["TBL_WEBSITE_USUARIOS_PUBLICOS.NOMBRE","USUARIO", "EMAIL","ACTIVO","PASSWORD","LINK_TOKEN","EMAIL_INSTANCIA","ID_TEMPLATE_MAILJET","TITULO","TBL_WEBSITE_USUARIOS_PUBLICOS.ID"];
	$get_usuario_publico->join = [ "[><]TBL_SUPERADMIN_INSTANCIAS" => ["ID_INSTANCIA" => "ID"] ];
	if ($_REQUEST["nombre"]) {
		$get_usuario_publico->where = ["TBL_WEBSITE_USUARIOS_PUBLICOS.ID_INSTANCIA" => $INSTANCIA, "TBL_WEBSITE_USUARIOS_PUBLICOS.NOMBRE" => $_REQUEST['nombre']]; 
	} else {
		$get_usuario_publico->where = ["TBL_WEBSITE_USUARIOS_PUBLICOS.ID_INSTANCIA" => $INSTANCIA, "TBL_WEBSITE_USUARIOS_PUBLICOS.ID" => $_REQUEST['id']]; 
	}
	$router->map( 'GET', "$entidad/get/usuario/", function(){
		global $get_usuario_publico;
		$response = $get_usuario_publico->execute();
		print_r(json_encode($response)); 
	}, $entidad."get_usuario_publico");


// ================  INSERT NUEVO USUARIO ================= 
	$router->map( 'POST', "$entidad/insert/usuario/", function(){
		
		global $global_repopath, $USUARIO, $database, $INSTANCIA;
		$response = ["response"=>"success", "message"=>"Se ha guardado el usuario", "id"=> 0];

		$json = file_get_contents("php://input"); 
		$usuario 	= 	json_decode($json);
		$password = $usuario->PASSWORD;

		// Corroborar que no exista usuario con mismo nombre
		$get_usuario_publico_insert = new GetByDBOperation("TBL_WEBSITE_USUARIOS_PUBLICOS");
		$get_usuario_publico_insert->where = [
			"AND" => [
				"OR" => [
					"NOMBRE" => $usuario->NOMBRE 
				],
				"ID_INSTANCIA" => $INSTANCIA,
				"ID[!]" => $usuario->ID
			]
		];
		
		$response_get_usuario = $get_usuario_publico_insert->execute();
		if($response_get_usuario["response"] == "success"){
			$response = ["response"=>"error", "message"=>"Ya existe un registro con ese nombre", "id"=>0];
		}else{

		if (is_null($password) or $password == "") { //error en db
			$response["response"]	=	"error";
			$response["message"]	=	"Password inválido";
			print(json_encode($response));
			die();
		}

		$validation = (preg_match('/[A-Z]+/', $password) && preg_match('/[\d]+/', $password) && strlen($password) >= 8);

		if (!$validation) {
			$response["response"]	=	"error";
			$response["message"]	=	"Password no cumple los parámetros de seguridad";
			print(json_encode($response));
			die();
		}
		$password = password_hash($password, PASSWORD_DEFAULT);
			
			$database->insert("TBL_WEBSITE_USUARIOS_PUBLICOS", 
				[
					"ID_INSTANCIA" => $INSTANCIA,
					"NOMBRE" => $usuario->NOMBRE,
					"USUARIO" => $usuario->USUARIO,
					"EMAIL" => $usuario->EMAIL,
					"PASSWORD" => $password,
					"ACTIVO" => $usuario->ACTIVO
				]
			);
			if ( $database->error()[1] > 0) {
				$response = ["response"=>"error", "message"=>$database->error()[2]];
				print_r(json_encode($response));
				die();
			}
		}

		print_r(json_encode($response));
		
	}, $entidad."_insert_usuario_publico");
// ================  UPDATE SINGLE USUARIO  =========
	$router->map( 'PUT', "$entidad/update/usuario/", function() {
	global  $INSTANCIA, $USUARIO, $database;
	$response = ["response"=>"success", "message"=>"Se ha actualizado el usuario"];

	$json = file_get_contents("php://input"); 
	$usuario = json_decode($json);
	
	$database->update("TBL_WEBSITE_USUARIOS_PUBLICOS",
		[
			"NOMBRE" => $usuario->NOMBRE,
			"USUARIO" => $usuario->USUARIO,
			"EMAIL" => $usuario->EMAIL,
		//	"PASSWORD" => $usuario->PASSWORD,
			"ACTIVO" => $usuario->ACTIVO
				
		],
		[
			"ID_INSTANCIA"=>$INSTANCIA,
			"ID" => $usuario->ID
		]

		);
		if ( $database->error()[1] > 0) {
			$response = ["response"=>"error", "message"=>$database->error()[2]];
			print_r(json_encode($response));
			die();
		}
	
	print_r(json_encode($response));

}, $entidad."_update_usuario_publico");

// ==== EMAIL RECUPERA CONTRASEÑA(MailJet) USUARIOS PUBLICOS UN DATO(email) =======

$router->map( 'GET', "$entidad/recuperapass/usuario/publicos/", function(){
	global $email, $mailjet, $mailjet_resources, $global_clevercloudpath, $database, $email_result,$INSTANCIA;
	$instancias=$database->get("TBL_SUPERADMIN_INSTANCIAS",["TITULO","LINK_TOKEN","EMAIL_INSTANCIA","ID_TEMPLATE_MAILJET"],["ID"=>$INSTANCIA]);
	$data_personalizable=$database->get("TBL_SUPERADMIN_INSTANCIA_CONFIG",["KEY","VALUE"],["ID_INSTANCIA"=>$INSTANCIA, "KEY"=>"MailjetPersonalizado"]);	
	$e = $_REQUEST["email"];
	$link=$instancias["LINK_TOKEN"];
	$einstancia=$instancias["EMAIL_INSTANCIA"];
	$template=(int)$instancias["ID_TEMPLATE_MAILJET"];
	$titulo_instancia=$instancias["TITULO"];
	if($data_personalizable != false)
	{
		$data_template['info'] = json_decode($data_personalizable['VALUE'], true);
		$asunto =$data_template['info']['asunto'];
	}else
	{
		$asunto=''.$titulo_instancia." - Recupera contraseña";
	}
	
	$email_token= md5($e.microtime());
	$r_update = $database->update("TBL_WEBSITE_USUARIOS_PUBLICOS", ["TOKEN" => $email_token],["EMAIL" => $e]);
	$nombre=$database->select("TBL_WEBSITE_USUARIOS_PUBLICOS", "NOMBRE", ["EMAIL"=>$e]);

	if (!$r_update->rowCount()) {
		$response["response"]	=	"error";
		$response["message"]	=	"Usuario no encontrado";
		print_r(json_encode($response));
		die();
	}

	$additional_variables = [
		"name"=>$nombre[0],
		"link"=>''.$link.'&t='.$email_token
	];

	$body = [
		'Messages' => [
		  [
			'From' => [
			  'Email' =>''.$einstancia,
			  'Name' => ''.$titulo_instancia
			],
			'To' => [
			  [
				'Email' => $e,
				'Name' => 'Usuario'
			  ]
			],
			'TemplateID' => $template,
			'TemplateLanguage'=> true,
			'Subject' => $asunto,
			'Variables' => $additional_variables
			
		  ]
		]
	  ];

	  $email_result = $mailjet->post($mailjet_resources::$Email, ['body' => $body]);

	$response["response"] = "success";
	$response["message"] = "Correo enviado";
	print_r(json_encode($response));

}, $entidad."_recuperapass_usuario_publicos");

// ==== RESTABLECER CONTRASEÑA POR DEFECTO Y NOTIFICAR AL USUARIO (VALIDACIONES INCLUIDAS) =======

$router->map('POST', "$entidad/reestablecer-pass/usuario/publicos/", function() {
    global $database, $mailjet, $mailjet_resources, $INSTANCIA;

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    $respuesta = $database->action(function($database) use (&$codigo_error, &$mensaje_error, &$tipo_error, $mailjet, $mailjet_resources, $INSTANCIA)
    {
        if (!isset($_REQUEST["email"]) || empty(trim($_REQUEST["email"]))) {
            $codigo_error = "NDC-000001";
            $mensaje_error = "El parámetro 'email' es obligatorio.";
            $tipo_error = "Parametros de entrada";
            return false;
        }

        $e = trim($_REQUEST["email"]);

        $usuario = $database->get("TBL_WEBSITE_USUARIOS_PUBLICOS", ["ID", "NOMBRE"], ["EMAIL" => $e]);

        if (!$usuario)
        {
            $codigo_error = "NDC-000002";
            $mensaje_error = "El correo electrónico no está registrado en el sistema.";
            $tipo_error = "Parametros de entrada";
            return false;
        }

        $defaultPassword = password_hash('clever', PASSWORD_DEFAULT);
        $r_update = $database->update("TBL_WEBSITE_USUARIOS_PUBLICOS", ["PASSWORD" => $defaultPassword], ["EMAIL" => $e]);

        if (!$r_update->rowCount())
        {
            $codigo_error = "BDC-000001";
            $mensaje_error = "No se pudo actualizar la contraseña.";
            $tipo_error = "base_datos";
            return false;
        }

        $instancias = $database->get("TBL_SUPERADMIN_INSTANCIAS", ["TITULO", "LINK_TOKEN", "EMAIL_INSTANCIA", "ID_TEMPLATE_MAILJET"], ["ID" => $INSTANCIA]);

        if(!$instancias)
        {
            $codigo_error = "SOP-000006";
            $mensaje_error = "No se pudieron obtener datos de la instancia.";
            $tipo_error = "base_datos";
            return false;
        }

        $template = (int)$instancias["ID_TEMPLATE_MAILJET"];
        $titulo_instancia = $instancias["TITULO"];

        $body = [
            'Messages' => [
                [
                    'From' => [
                        'Email' => 'noreply@clevercloud.mx',
                        'Name' => $titulo_instancia
                    ],
                    'To' => [
                        [
                            'Email' => $e,
                            'Name' => $usuario["NOMBRE"]
                        ]
                    ],
                    'TemplateID' => 6763234,
                    'TemplateLanguage' => true,
                    'Subject' => "Notificación de restablecimiento de contraseña",
                    'Variables' => [
                        "name" => $usuario["NOMBRE"],
                        "mensaje" => "Su contraseña ha sido restablecida por un administrador. La nueva contraseña es: <strong><span style='color: #4c533c;'>clever</span></strong>. Le recomendamos cambiarla en cuanto inicie sesión."
                    ]
                ]
            ]
        ];

        $email_result = $mailjet->post($mailjet_resources::$Email, ['body' => $body]);
        $envio_response = $email_result->getData()['Messages'][0] ?? null;

        if(!$envio_response || $envio_response['Status'] !== 'success')
        {
            $codigo_error = "SOP-000007";
            $mensaje_error = "No se logró enviar un correo a $e.";
            $tipo_error = "correo";
            return false;
        }

        return true;
    });

    if($respuesta)
    {
        $response = [
            "response" => "success",
            "codigo" => "SOP-000008",
            "message" => "La contraseña fue restablecida con éxito, el usuario ha sido notificado por correo.",
        ];
    }
    else
    {
        $response = [
            "response" => "error",
            "codigo" => $codigo_error,
            "message" => $mensaje_error
        ];
    }

    print_r(json_encode($response));
}, $entidad . "_reestablecer_pass_usuario_publicos");

// ================ UPDATE PASSWORD USUARIO =================

$router->map('PUT', "$entidad/update/password/", function()
{
    global $database, $mailjet, $mailjet_resources, $INSTANCIA;

    $codigo_error = "";
    $mensaje_error = "";
    $tipo_error = "";

    $respuesta = $database->action(function($database) use ($INSTANCIA, &$codigo_error, &$mensaje_error, &$tipo_error,$mailjet, $mailjet_resources) 
    {

        $json = file_get_contents("php://input");
        $data = json_decode($json, true);

        if(!isset($data['id']) || !isset($data['email']) || !isset($data['new_password']))
        {
            $codigo_error = "NDC-000003";
            $mensaje_error = "Faltan parámetros requeridos: ID, email o nueva contraseña.";
            $tipo_error = "validacion";
            return false;
        }

        $id = (int)$data['id'];
        $email = trim($data['email']);
        $new_password = trim($data['new_password']);

        $usuario = $database->get("TBL_WEBSITE_USUARIOS_PUBLICOS", ["ID", "NOMBRE"],
                                    [
                                        "AND" => [
                                            "ID" => $id,
                                            "EMAIL" => $email,
                                            "ID_INSTANCIA" => $INSTANCIA
                                        ]
                                    ]
        );

        if(!$usuario)
        {
            $codigo_error = "NDC-000004";
            $mensaje_error = "El usuario no existe o los datos no coinciden.";
            $tipo_error = "validacion";
            return false;
        }

        if(!preg_match('/[A-Z]/', $new_password) || !preg_match('/\d/', $new_password) || strlen($new_password) < 8)
        {
            $codigo_error = "NDC-000005";
            $mensaje_error = "La contraseña debe tener al menos 8 caracteres, una letra mayúscula y un número.";
            $tipo_error = "validacion";
            return false;
        }

        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

        $update = $database->update("TBL_WEBSITE_USUARIOS_PUBLICOS", [
            "PASSWORD" => $hashed_password
        ], [
            "AND" => [
                "ID" => $id,
                "EMAIL" => $email
            ]
        ]);

        if (!$update->rowCount())
        {
            $codigo_error = "BDC-000002";
            $mensaje_error = "Error al actualizar la contraseña.";
            $tipo_error = "base_datos";
            return false;
        }

        $instancias = $database->get("TBL_SUPERADMIN_INSTANCIAS", ["TITULO", "ID_TEMPLATE_MAILJET"], ["ID" => $INSTANCIA]);

        if (!$instancias)
        {
            $codigo_error = "SOP-000006";
            $mensaje_error = "No se pudieron obtener datos de la instancia.";
            $tipo_error = "base_datos";
            return false;
        }

        $template = (int)$instancias["ID_TEMPLATE_MAILJET"];
        $titulo_instancia = $instancias["TITULO"];

        $body = [
            'Messages' => [
                [
                    'From' => [
                        'Email' => 'noreply@clevercloud.mx',
                        'Name' => $titulo_instancia
                    ],
                    'To' => [
                        [
                            'Email' => $email,
                            'Name' => $usuario["NOMBRE"]
                        ]
                    ],
                    'TemplateID' => 6763234,
                    'TemplateLanguage' => true,
                    'Subject' => "Notificación de cambio de contraseña",
                    'Variables' => [
                        "name" => $usuario["NOMBRE"],
                        "mensaje" => "Su contraseña ha sido modificada. La nueva contraseña es: <strong><span style='color: #4c533c;'>" . $new_password . "</span></strong>. Si no solicitó este cambio, comuníquese con el administrador."
                    ]
                ]
            ]
        ];

        $email_result = $mailjet->post($mailjet_resources::$Email, ['body' => $body]);
        $envio_response = $email_result->getData()['Messages'][0] ?? null;

        if(!$envio_response || $envio_response['Status'] !== 'success')
        {
            $codigo_error = "SOP-000010";
            $mensaje_error = "La contraseña se actualizó, pero no se logró enviar un correo a $email.";
            $tipo_error = "correo";
            return false;
        }

        return true;
    });

    if ($respuesta)
    {
        $response = [
                        "response" => "success",
                        "codigo" => "SOP-000009",
                        "message" => "Contraseña actualizada exitosamente. El usuario ha sido notificado por correo.",
                    ];
    }
    else
    {
        $response = [
                        "response" => "error",
                        "codigo" => $codigo_error,
                        "message" => $mensaje_error
                    ];
    }

    print_r(json_encode($response));
}, $entidad . "_update_password_usuario");

// ================  GET TOTAL USUARIOS ================= 
/** endpoint: GET private/usuarios/obtener_total_usuarios/
 * params:  none
 * output:  objeto JSON con el total de usuarios de la instancia
 */
$router->map('GET', "$entidad/obtener_total_usuarios/", function(){
    global $database, $INSTANCIA;

    try {
        // Usar JOIN con la tabla de relación usuarios-instancia
        $result = $database->query("SELECT COUNT(*) as total FROM TBL_SUPERADMIN_USUARIOS u 
                                   INNER JOIN TBL_SUPERADMIN_INSTANCIA_USUARIO iu ON u.ID = iu.ID_USUARIO 
                                   WHERE u.ACTIVO = 1 AND iu.ID_INSTANCIA = :instancia", [
            ":instancia" => $INSTANCIA
        ])->fetch();
        
        $total_usuarios = $result ? (int)$result['total'] : 0;
        
        $response = [
            "response" => "success", 
            "total" => $total_usuarios
        ];
    } catch (Exception $e) {
        $response = [
            "response" => "error", 
            "message" => "Error al contar usuarios: " . $e->getMessage(),
            "total" => 0
        ];
    }

    print_r(json_encode($response)); // @output
    
}, $entidad."_obtener_total_usuarios");

// ================  GET SESIONES ACTIVAS ================= 
/** endpoint: GET private/usuarios/obtener_sesiones_activas/
 * params:  none
 * output:  array JSON con el número de sesiones activas en los últimos 30 minutos
 */
$router->map('GET', "$entidad/obtener_sesiones_activas/", function(){
    global $database, $INSTANCIA;

    try {
        // Obtener sesiones activas (últimos 30 minutos)
        $tiempo_limite = date('Y-m-d H:i:s', strtotime('-30 minutes'));
        
        $result = $database->query("SELECT COUNT(*) as total FROM TBL_SUPERADMIN_SESIONES s 
                                   INNER JOIN TBL_SUPERADMIN_INSTANCIA_USUARIO iu ON s.ID_USUARIO = iu.ID_USUARIO 
                                   WHERE s.FECHA_CREACION > :tiempo_limite AND s.ACTIVA = 1 AND iu.ID_INSTANCIA = :instancia", [
            ":tiempo_limite" => $tiempo_limite,
            ":instancia" => $INSTANCIA
        ])->fetch();
        
        $total_sesiones = $result ? (int)$result['total'] : 0;

        $response = [
            "response" => "success", 
            "total" => $total_sesiones
        ];
    } catch (Exception $e) {
        $response = [
            "response" => "error", 
            "message" => "Error al contar sesiones: " . $e->getMessage(),
            "total" => 0
        ];
    }

    print_r(json_encode($response)); // @output
    
}, $entidad."_obtener_sesiones_activas");

// ================  GET ACTIVIDAD 7 DIAS ================= 
/** endpoint: GET private/usuarios/obtener_actividad_7dias/
 * params:  none
 * output:  array JSON con el número de actividades en los últimos 7 días
 */
$router->map('GET', "$entidad/obtener_actividad_7dias/", function(){
    global $database, $INSTANCIA;

    try {
        // Obtener actividad de los últimos 7 días
        $fecha_limite = date('Y-m-d H:i:s', strtotime('-7 days'));
        
        // Contar sesiones de los últimos 7 días con JOIN
        $result_sesiones = $database->query("SELECT COUNT(*) as total FROM TBL_SUPERADMIN_SESIONES s 
                                           INNER JOIN TBL_SUPERADMIN_INSTANCIA_USUARIO iu ON s.ID_USUARIO = iu.ID_USUARIO 
                                           WHERE s.FECHA_CREACION > :fecha_limite AND iu.ID_INSTANCIA = :instancia", [
            ":fecha_limite" => $fecha_limite,
            ":instancia" => $INSTANCIA
        ])->fetch();
        
        $total_sesiones = $result_sesiones ? (int)$result_sesiones['total'] : 0;
        
        // Intentar contar de SUPERADMIN_ACCIONES si existe con JOIN
        $total_acciones = 0;
        try {
            $result_acciones = $database->query("SELECT COUNT(*) as total FROM TBL_SUPERADMIN_ACCIONES a 
                                               INNER JOIN TBL_SUPERADMIN_INSTANCIA_USUARIO iu ON a.ID_USUARIO = iu.ID_USUARIO 
                                               WHERE a.FECHA_CREACION > :fecha_limite AND iu.ID_INSTANCIA = :instancia", [
                ":fecha_limite" => $fecha_limite,
                ":instancia" => $INSTANCIA
            ])->fetch();
            $total_acciones = $result_acciones ? (int)$result_acciones['total'] : 0;
        } catch (Exception $e) {
            // Si la tabla no existe, continuar solo con sesiones
        }
        
        // Combinar resultados
        $total_actividad = $total_sesiones + $total_acciones;

        $response = [
            "response" => "success", 
            "total" => $total_actividad,
            "sesiones" => $total_sesiones,
            "acciones" => $total_acciones
        ];
    } catch (Exception $e) {
        $response = [
            "response" => "error", 
            "message" => "Error al contar actividad: " . $e->getMessage(),
            "total" => 0
        ];
    }

    print_r(json_encode($response)); // @output
    
}, $entidad."_obtener_actividad_7dias");

// ================  GET SESIONES RECIENTES ================= 
/** endpoint: GET private/usuarios/obtener_sesiones_recientes/
 * params:  none
 * output:  array JSON con las últimas 10 sesiones
 */
$router->map('GET', "$entidad/obtener_sesiones_recientes/", function(){
    global $database, $INSTANCIA;

    try {
        $sesiones = $database->query("SELECT s.*, u.NOMBRE 
                                     FROM TBL_SUPERADMIN_SESIONES s 
                                     INNER JOIN TBL_SUPERADMIN_INSTANCIA_USUARIO iu ON s.ID_USUARIO = iu.ID_USUARIO 
                                     INNER JOIN TBL_SUPERADMIN_USUARIOS u ON s.ID_USUARIO = u.ID 
                                     WHERE iu.ID_INSTANCIA = :instancia 
                                     AND s.ID_INSTANCIA = :instancia
                                     ORDER BY s.FECHA_CREACION DESC 
                                     LIMIT 10", [
            ":instancia" => $INSTANCIA
        ])->fetchAll();
        
        $sesiones_formateadas = [];
        foreach ($sesiones as $sesion) {
            $fecha = new DateTime($sesion['FECHA_CREACION']);
            $ahora = new DateTime();
            $diferencia = $ahora->diff($fecha);
            
            $tiempo_relativo = '';
            if ($diferencia->days > 0) {
                $tiempo_relativo = 'Hace ' . $diferencia->days . ' día' . ($diferencia->days > 1 ? 's' : '');
            } elseif ($diferencia->h > 0) {
                $tiempo_relativo = 'Hace ' . $diferencia->h . ' hora' . ($diferencia->h > 1 ? 's' : '');
            } elseif ($diferencia->i > 0) {
                $tiempo_relativo = 'Hace ' . $diferencia->i . ' minuto' . ($diferencia->i > 1 ? 's' : '');
            } else {
                $tiempo_relativo = 'Hace un momento';
            }
            
            $sesiones_formateadas[] = [
                'id' => $sesion['ID'],
                'usuario_nombre' => $sesion['NOMBRE'],
                'fecha_creacion' => $sesion['FECHA_CREACION'],
                'tiempo_relativo' => $tiempo_relativo
            ];
        }

        $response = [
            "response" => "success", 
            "data" => $sesiones_formateadas
        ];
    } catch (Exception $e) {
        $response = [
            "response" => "error", 
            "message" => "Error al obtener sesiones: " . $e->getMessage(),
            "data" => []
        ];
    }

    print_r(json_encode($response)); // @output
    
}, $entidad."_obtener_sesiones_recientes");

// ================  GET ACCIONES RECIENTES ================= 
/** endpoint: GET private/usuarios/obtener_acciones_recientes/
 * params:  none
 * output:  array JSON con las últimas 10 acciones (vistas visitadas)
 */
$router->map('GET', "$entidad/obtener_acciones_recientes/", function(){
    global $database, $INSTANCIA;

    try {
        $acciones = $database->query("SELECT sv.*, s.ID_USUARIO, u.NOMBRE, v.NOMBRE as VISTA_NOMBRE
                                     FROM TBL_SUPERADMIN_SESION_VISTAS sv 
                                     INNER JOIN TBL_SUPERADMIN_SESIONES s ON sv.HASH_SESION = s.HASH
                                     INNER JOIN TBL_SUPERADMIN_INSTANCIA_USUARIO iu ON s.ID_USUARIO = iu.ID_USUARIO 
                                     INNER JOIN TBL_SUPERADMIN_USUARIOS u ON s.ID_USUARIO = u.ID 
                                     INNER JOIN TBL_SUPERADMIN_VISTAS v ON sv.VISTA_SCRIPT = v.SCRIPT
                                     WHERE iu.ID_INSTANCIA = :instancia 
                                     AND s.ID_INSTANCIA = :instancia
                                     ORDER BY sv.FECHA_HORA DESC 
                                     LIMIT 10", [
            ":instancia" => $INSTANCIA
        ])->fetchAll();
        
        $acciones_formateadas = [];
        foreach ($acciones as $accion) {
            $fecha = new DateTime($accion['FECHA_HORA']);
            $ahora = new DateTime();
            $diferencia = $ahora->diff($fecha);
            
            $tiempo_relativo = '';
            if ($diferencia->days > 0) {
                $tiempo_relativo = 'Hace ' . $diferencia->days . ' día' . ($diferencia->days > 1 ? 's' : '');
            } elseif ($diferencia->h > 0) {
                $tiempo_relativo = 'Hace ' . $diferencia->h . ' hora' . ($diferencia->h > 1 ? 's' : '');
            } elseif ($diferencia->i > 0) {
                $tiempo_relativo = 'Hace ' . $diferencia->i . ' minuto' . ($diferencia->i > 1 ? 's' : '');
            } else {
                $tiempo_relativo = 'Hace un momento';
            }
            
            $acciones_formateadas[] = [
                'id' => $accion['HASH_SESION'] . '_' . $accion['VISTA_SCRIPT'],
                'usuario_nombre' => $accion['NOMBRE'],
                'descripcion' => $accion['NOMBRE'] . ' visitó ' . ($accion['VISTA_NOMBRE'] ?? $accion['VISTA_SCRIPT']),
                'vista_script' => $accion['VISTA_SCRIPT'],
                'fecha_hora' => $accion['FECHA_HORA'],
                'tiempo_relativo' => $tiempo_relativo
            ];
        }

        $response = [
            "response" => "success", 
            "data" => $acciones_formateadas
        ];
    } catch (Exception $e) {
        $response = [
            "response" => "error", 
            "message" => "Error al obtener acciones: " . $e->getMessage(),
            "data" => []
        ];
    }

    print_r(json_encode($response)); // @output
    
}, $entidad."_obtener_acciones_recientes");

// ================  GET ESTADISTICAS USO SISTEMA 30 DIAS ================= 
/** endpoint: GET private/usuarios/obtener_estadisticas_uso_30dias/
 * params:  none
 * output:  array JSON con estadísticas de sesiones y vistas de los últimos 30 días
 */
$router->map('GET', "$entidad/obtener_estadisticas_uso_30dias/", function(){
    global $database, $INSTANCIA;

    try {
        $fecha_desde = date('Y-m-d', strtotime('-30 days'));
        
        // Obtener sesiones por día para la instancia
        $sesiones_por_dia = $database->query("SELECT COUNT(*) as total_sesiones, DATE(FECHA_CREACION) as fecha 
                                             FROM TBL_SUPERADMIN_SESIONES 
                                             WHERE FECHA_CREACION >= :fecha_desde 
                                             AND ID_INSTANCIA = :instancia
                                             GROUP BY DATE(FECHA_CREACION) 
                                             ORDER BY fecha ASC", [
            ":fecha_desde" => $fecha_desde,
            ":instancia" => $INSTANCIA
        ])->fetchAll();
        
        // Obtener vistas por día para la instancia
        $vistas_por_dia = $database->query("SELECT COUNT(*) as total_vistas, DATE(sv.FECHA_HORA) as fecha 
                                           FROM TBL_SUPERADMIN_SESION_VISTAS sv 
                                           INNER JOIN TBL_SUPERADMIN_SESIONES s ON sv.HASH_SESION = s.HASH
                                           WHERE sv.FECHA_HORA >= :fecha_desde 
                                           AND s.ID_INSTANCIA = :instancia
                                           GROUP BY DATE(sv.FECHA_HORA) 
                                           ORDER BY fecha ASC", [
            ":fecha_desde" => $fecha_desde,
            ":instancia" => $INSTANCIA
        ])->fetchAll();
        
        // Crear array con todos los días de los últimos 30 días
        $datos_completos = [];
        for ($i = 29; $i >= 0; $i--) {
            $fecha = date('Y-m-d', strtotime("-$i days"));
            $datos_completos[$fecha] = [
                'fecha' => $fecha,
                'sesiones' => 0,
                'vistas' => 0
            ];
        }
        
        // Llenar datos de sesiones
        foreach ($sesiones_por_dia as $sesion) {
            if (isset($datos_completos[$sesion['fecha']])) {
                $datos_completos[$sesion['fecha']]['sesiones'] = (int)$sesion['total_sesiones'];
            }
        }
        
        // Llenar datos de vistas
        foreach ($vistas_por_dia as $vista) {
            if (isset($datos_completos[$vista['fecha']])) {
                $datos_completos[$vista['fecha']]['vistas'] = (int)$vista['total_vistas'];
            }
        }
        
        // Convertir a array indexado
        $datos_finales = array_values($datos_completos);

        $response = [
            "response" => "success", 
            "data" => $datos_finales
        ];
    } catch (Exception $e) {
        $response = [
            "response" => "error", 
            "message" => "Error al obtener estadísticas: " . $e->getMessage(),
            "data" => []
        ];
    }

    print_r(json_encode($response)); // @output
    
}, $entidad."_obtener_estadisticas_uso_30dias");

?>