<?php

// =============== RUTA DE SERVICIOS ==================

$entidad = "private/administrador";


// ================ GET ALL USUARIOS ================= 
	$getall_usuarios_admin = new GetDBOperation("TBL_SUPERADMIN_USUARIOS");
	$getall_usuarios_admin->columns = ["ID", "NOMBRE", "USUARIO", "EMAIL"];
	$getall_usuarios_admin->join = ["[><]TBL_SUPERADMIN_INSTANCIA_USUARIO" => ["ID" => "ID_USUARIO"]];
	$getall_usuarios_admin->where = ["ID_INSTANCIA" => $INSTANCIA];
	$router->map( 'GET', "$entidad/usuarios/", function(){
		global $getall_usuarios_admin;
		$response = $getall_usuarios_admin->execute();
		print_r(json_encode($response));
	}, $entidad."_get_all_usuarios");

// ================ GET SINGLE USUARIO ================= 

	$get_administrador_usuario = new GetByDBOperation("TBL_SUPERADMIN_USUARIOS");
	$get_administrador_usuario->columns = ["ID", "NOMBRE", "USUARIO", "EMAIL", "NOTAS"];
	$get_administrador_usuario->join = ["[><]TBL_SUPERADMIN_INSTANCIA_USUARIO" => ["ID" => "ID_USUARIO"]];
	$get_administrador_usuario->where = ["TBL_SUPERADMIN_USUARIOS.ID" => $_REQUEST["id"], "ID_INSTANCIA" => $INSTANCIA];
	$router->map( 'GET', "$entidad/usuario/", function(){
		global $get_administrador_usuario;
		$response = $get_administrador_usuario->execute();
		print_r(json_encode($response));
	}, $entidad."_get_administrador_usuario");


// ================ INSERT USUARIO EN INSTANCIA ================= 

	$insert_usuario_y_password = new InsertDBOperation("TBL_SUPERADMIN_USUARIOS", ["NOMBRE", "USUARIO", "EMAIL", "NOTAS"]);
	$router->map( 'POST', "$entidad/usuario/", function(){
		global $insert_usuario_y_password, $database, $INSTANCIA, $email, $sendgrid, $sendgrid_template_bienvenida, $global_clevercloudpath;
		
		$response = $insert_usuario_y_password->execute();

		$database->insert("TBL_SUPERADMIN_INSTANCIA_USUARIO", ["ID_INSTANCIA" => $INSTANCIA, "ID_USUARIO" => $response["id"]]);

		$json = file_get_contents("php://input"); 
		$nuevo_usuario = json_decode($json);

		$email_token = md5($nuevo_usuario->EMAIL.microtime());
		$r_update = $database->update("TBL_SUPERADMIN_USUARIOS", ["TOKEN" => $email_token], ["ID" => $response["id"]]);

		$email->setFrom("no-responder@clevercloudapp.com", "Clever Cloud");
		$email->setSubject("Bienvenido a Clever Cloud");
		$email->addTo($nuevo_usuario->EMAIL, $nuevo_usuario->NOMBRE, ["link_password"=>$global_clevercloudpath."/login/cambia-password?t=".$email_token, "nombre"=>$nuevo_usuario->NOMBRE, "link_clever_cloud"=>$global_clevercloudpath]);
		// $email->addContent("text/plain", "Te damos la bienvenida a Clever Cloud");
		$email->setTemplateId($sendgrid_template_bienvenida);

		try {
		    $r = $sendgrid->send($email);
		    // print $r->statusCode() . "\n";
		    // print_r($r->headers());
		    // print $r->body() . "\n";
		} catch (Exception $e) {
		    // echo 'Caught exception: '. $e->getMessage() ."\n";
		}

		$response["email-sent"] = $r;
		print_r(json_encode($response));
	}, $entidad."_insert_usuario_y_password");

// ================ UPDATE USUARIO ================= 

	$update_administrador_usuario = new UpdateDBOperation("TBL_SUPERADMIN_USUARIOS", ["NOMBRE", "USUARIO", "EMAIL", "NOTAS"], "ID");
	$update_administrador_usuario->not_empty_constraint = ["NOMBRE", "USUARIO", "EMAIL"];
	$router->map( 'PUT', "$entidad/usuario/", function(){
		global $update_administrador_usuario;
		$response = $update_administrador_usuario->execute();
		print_r(json_encode($response));
	}, $entidad."_update_administrador_usuario");


// ================ GET USUARIOS BY MODULO Y VISTA ================= 
	$get_usuarios_by_modulo_vista = new GetDBOperation("VI_SUPERADMIN_USUARIOS_MODULOS_VISTAS");
	$get_usuarios_by_modulo_vista->columns = ["USUARIO_ID", "USUARIO_NOMBRE", "USUARIO", "EMAIL"];
	$get_usuarios_by_modulo_vista->where = ["INSTANCIA_ID" => $INSTANCIA, "MODULO_KEY" => $_REQUEST["modulo"], "VISTA_SCRIPT" => $_REQUEST["vista"]];
	$router->map( 'GET', "$entidad/usuarios/by_modulo_and_vista/", function(){
		global $get_usuarios_by_modulo_vista;
		$response = $get_usuarios_by_modulo_vista->execute();
		print_r(json_encode($response));
	}, $entidad."_get_usuarios_by_modulo_vista");


// ============ PRUEBAS DE EMAIL ================

	$router->map( 'GET', "$entidad/email/", function(){
		global $database, $mailjet, $mailjet_resources;

		$additional_variables = ["name"=>"Polo", "user"=>"hruiz", "pass"=>"holamundo"];
		$body = [
		    'Messages' => [
		      [
		        'From' => [
		          'Email' => "noreplay@edtechsociety.com.mx",
		          'Name' => "EdTech Society Team"
		        ],
		        'To' => [
		          [
		            'Email' => 'hipolito.ruiz.galeana@gmail.com',
		            'Name' => 'Hipolito Ruiz'
		          ]
		        ],
		        'TemplateID' => 2221584, // Id de template de bienvenida
		        'TemplateLanguage' => true,
		        'Subject' => "Bienvenido a EdTech Society",
		        'Variables' => $additional_variables
		      ]
		    ]
		  ];

		$email_result = $mailjet->post($mailjet_resources::$Email, ['body' => $body]);
		// print_r(json_encode($email_result->getData()));
		

		if ($email_result->getData()["Messages"][0]["Status"] == "success" ) {
			$messageid = $email_result->getData()["Messages"][0]["To"][0]["MessageID"];

			$database->update("TBL_SUPERADMIN_USUARIOS", ["FLAG_MAIL_BIENVENIDA"=>1, "ID_MAILJET"=>$messageid], ["ID"=>$users[$i]["ID"]]);

		}

		$response = array("message"=>"Se envió mensaje"); 
		
		print_r(json_encode($response));

	}, $entidad."_email");


// ================ GET USUARIOS QUE NO ESTAN REGISTRADOS EN UNA INSTANCIA ================= 
	$router->map( 'GET', "$entidad/usuarios/notin/instancia/array/", function(){
		global $database, $INSTANCIA;
		$response =	array("response"=>"success","message"=>"Datos obtenidos"); 
		$data = $database->query( "SELECT ID, NOMBRE, EMAIL FROM TBL_SUPERADMIN_USUARIOS WHERE ID NOT IN ( SELECT ID_USUARIO FROM TBL_SUPERADMIN_INSTANCIA_USUARIO INNER JOIN TBL_SUPERADMIN_USUARIOS ON TBL_SUPERADMIN_INSTANCIA_USUARIO.ID_USUARIO = TBL_SUPERADMIN_USUARIOS.ID WHERE ID_INSTANCIA = ".$INSTANCIA.")")->fetchAll();
		if ( $database->error()[1] > 0) {
			$response = ["response"=>"error", "message"=>$database->error()[2]];
			print_r(json_encode($response));
			die();
		}
		$response["data"] = $data;
		print_r(json_encode($response));
	}, $entidad."_get_administrador_usuarios_not_in_instancias");

// ================ GET USUARIOS DE UNA INSTANCIA ================= 


	$router->map( 'GET', "$entidad/usuarios/byinstancia/array/", function(){
		global $get_adminstrador_usuarios_by_instancia;
		$response = $get_adminstrador_usuarios_by_instancia->execute();
		print_r(json_encode($response));
	}, $entidad."_get_adminstrador_usuarios_by_instancia");

// ================ GET MODULOS DE UNA INSTANCIA CON SUS VISTAS VERIFICANDO A QUE MODULOS Y VISTAS YA TIENE PERMISO UN USUARIO ================= 

	$router->map( 'GET', "$entidad/modulosvistas/checked/byinstanciausuario/", function(){
		global $database, $INSTANCIA;
		$response = ["response" => "success", "message" => "Datos Obtenidos"];

		$modulos_instancia = $database->select("TBL_SUPERADMIN_INSTANCIA_MODULO", ["[><]TBL_SUPERADMIN_MODULOS" => ["ID_MODULO" => "ID"]], ["ID_MODULO", "NOMBRE(NOMBRE_MODULO)"], ["ID_INSTANCIA" => $INSTANCIA]);
		
		foreach ($modulos_instancia as $key => $modulo) {
			$vistas_modulo = $database->select("TBL_SUPERADMIN_VISTAS",["ID","NOMBRE","SCRIPT"],["ID_MODULO"=>$modulo["ID_MODULO"]]);
			if($database->has("TBL_SUPERADMIN_INSTANCIA_USUARIO_MODULO", [
				"AND" => [
					"ID_INSTANCIA" => $INSTANCIA,
					"ID_USUARIO" => $_REQUEST["usuario"],
					"ID_MODULO" => $modulo["ID_MODULO"],
					"ACTIVO" => 1
				]
			])) {
				$modulos_instancia[$key]["CHECKED"] = true;
			}else{
				$modulos_instancia[$key]["CHECKED"] = false;
			}
			foreach ($vistas_modulo as $key2 => $vista_modulo) {
			 	if($database->has("TBL_SUPERADMIN_INSTANCIA_USUARIO_VISTA", [
					"AND" => [
						"ID_INSTANCIA" => $INSTANCIA,
						"ID_USUARIO" => $_REQUEST["usuario"],
						"ID_VISTA" => $vista_modulo["ID"],
						"ARCHIVADO" => 0
					]
				])){
			 		$vistas_modulo[$key2]["CHECKED"] = true;
			 	}else {
			 		$vistas_modulo[$key2]["CHECKED"] = false;
			 	}
			}

			$modulos_instancia[$key]["VISTAS"] = $vistas_modulo;
		}
		
		$response["data"] = $modulos_instancia;
		print_r(json_encode($response));
	}, $entidad."_get_administrador_modulos_vistas_checked_by_instancia_usuario");


// ================ INSERT INSTANCIA-USUARIO-MODULO ================= 
	$router->map( 'POST', "$entidad/intancia-usuario-modulo/", function() {
		global $database, $INSTANCIA, $USUARIO;
		$json = file_get_contents("php://input");
		$objeto = json_decode($json, true);
		if(!is_array($objeto)) { $objeto = []; }
		$response = ["response" => "success", "message" => "Registro insertado correctamente"];
		$id_usuario = isset($objeto["ID_USUARIO"]) ? (int)$objeto["ID_USUARIO"] : 0;
		$id_modulo = isset($objeto["ID_MODULO"]) ? (int)$objeto["ID_MODULO"] : 0;
		if($id_usuario <= 0 || $id_modulo <= 0)
		{
			$response = ["response" => "error", "message" => "ID_USUARIO e ID_MODULO son requeridos"];
			print_r(json_encode($response));
			return;
		}
		$existe = $database->get("TBL_SUPERADMIN_INSTANCIA_USUARIO_MODULO",
			["ID_INSTANCIA", "ID_USUARIO", "ID_MODULO", "ACTIVO"],
			[
				"ID_INSTANCIA" => $INSTANCIA,
				"ID_USUARIO" => $id_usuario,
				"ID_MODULO" => $id_modulo
			]
		);
		if($existe)
		{
			$database->update("TBL_SUPERADMIN_INSTANCIA_USUARIO_MODULO",
				[
					"ACTIVO" => 1,
					"USUARIO_ACTUALIZACION" => $USUARIO
				],
				[
					"ID_INSTANCIA" => $INSTANCIA,
					"ID_USUARIO" => $id_usuario,
					"ID_MODULO" => $id_modulo
				]
			);
			$response["message"] = "Registro reactivado correctamente";
		}
		else
		{
			$database->insert("TBL_SUPERADMIN_INSTANCIA_USUARIO_MODULO",
				[
					"ID_INSTANCIA" => $INSTANCIA,
					"ID_USUARIO" => $id_usuario,
					"ID_MODULO" => $id_modulo,
					"ACTIVO" => 1,
					"USUARIO_CREACION" => $USUARIO
				]
			);
		}
		if($database->error()[2])
		{
			$response = ["response" => "error", "message" => $database->error()[2]];
		}
		else
		{
			$response["data"] = $objeto;
		}
		print_r(json_encode($response));
	}, $entidad."_insert_administrador_instancia_usuario_modulo");


// ================ DELETE INSTANCIA-USUARIO-MODULO ================= 
	$router->map( 'DELETE', "$entidad/intancia-usuario-modulo/", function() {
		global $database, $TOKEN, $INSTANCIA, $SESION_HASH, $SESION_ID, $USUARIO;
		$json 		= 	file_get_contents("php://input"); 
		$objeto 	= 	json_decode($json); 
		$response 	= 	array("response"=>"success"); 
		$data = $database->update(
			"TBL_SUPERADMIN_INSTANCIA_USUARIO_MODULO",
			[
				"ACTIVO" => 0,
				"USUARIO_ACTUALIZACION" => $USUARIO
			],
			["AND" => ["ID_INSTANCIA"=>$INSTANCIA,
						"ID_USUARIO"=>$objeto->ID_USUARIO,
						"ID_MODULO"=>$objeto->ID_MODULO
						]
					]
		);
		$response["data"] = $objeto;
		if ($database->error()[1] > 0) {
			$response = ["response"=>"error", "message"=>$database->error()[2]];
			print_r(json_encode($response));
			die();
		}
		print_r(json_encode($response));
	}, $entidad."_delete_administrador_instancia_usuario_modulo");


// ================ INSERT INSTANCIA-USUARIO-VISTA ================= 
	$router->map( 'POST', "$entidad/intancia-usuario-vista/", function(){
		global $database, $INSTANCIA, $USUARIO;
		$json = file_get_contents("php://input");
		$objeto = json_decode($json, true);
		if(!is_array($objeto)) { $objeto = []; }
		$response = ["response" => "success", "message" => "Registro insertado correctamente"];
		$id_usuario = isset($objeto["ID_USUARIO"]) ? (int)$objeto["ID_USUARIO"] : 0;
		$id_vista = isset($objeto["ID_VISTA"]) ? (int)$objeto["ID_VISTA"] : 0;
		if($id_usuario <= 0 || $id_vista <= 0)
		{
			$response = ["response" => "error", "message" => "ID_USUARIO e ID_VISTA son requeridos"];
			print_r(json_encode($response));
			return;
		}
		$existe = $database->get("TBL_SUPERADMIN_INSTANCIA_USUARIO_VISTA",
			["ID_INSTANCIA", "ID_USUARIO", "ID_VISTA", "ARCHIVADO"],
			[
				"ID_INSTANCIA" => $INSTANCIA,
				"ID_USUARIO" => $id_usuario,
				"ID_VISTA" => $id_vista
			]
		);
		if($existe)
		{
			$database->update("TBL_SUPERADMIN_INSTANCIA_USUARIO_VISTA",
				[
					"ARCHIVADO" => 0,
					"USUARIO_ACTUALIZACION" => $USUARIO
				],
				[
					"ID_INSTANCIA" => $INSTANCIA,
					"ID_USUARIO" => $id_usuario,
					"ID_VISTA" => $id_vista
				]
			);
			$response["message"] = "Registro reactivado correctamente";
		}
		else
		{
			$database->insert("TBL_SUPERADMIN_INSTANCIA_USUARIO_VISTA",
				[
					"ID_INSTANCIA" => $INSTANCIA,
					"ID_USUARIO" => $id_usuario,
					"ID_VISTA" => $id_vista,
					"ARCHIVADO" => 0,
					"USUARIO_CREACION" => $USUARIO
				]
			);
		}
		if($database->error()[2])
		{
			$response = ["response" => "error", "message" => $database->error()[2]];
		}
		else
		{
			$response["data"] = $objeto;
		}
		print_r(json_encode($response));
	}, $entidad."_insert_administrador_instancia_usuario_vista");


// ================ DELETE INSTANCIA-USUARIO-VISTA ================= 
	$router->map( 'DELETE', "$entidad/intancia-usuario-vista/", function() {
		global $database, $TOKEN, $INSTANCIA, $SESION_HASH, $SESION_ID, $USUARIO;
		$json 		= 	file_get_contents("php://input"); 
		$objeto 	= 	json_decode($json); 
		$response 	= 	array("response"=>"success"); 
		$data = $database->update(
			"TBL_SUPERADMIN_INSTANCIA_USUARIO_VISTA",
			[
				"ARCHIVADO" => 1,
				"USUARIO_ACTUALIZACION" => $USUARIO
			],
			["AND" => ["ID_INSTANCIA"=>$INSTANCIA,
						"ID_USUARIO"=>$objeto->ID_USUARIO,
						"ID_VISTA"=>$objeto->ID_VISTA
						]
					]
		);
		if ($database->error()[1] > 0) {
			$response = ["response"=>"error", "message"=>$database->error()[2]];
			print_r(json_encode($response));
			die();
		}
		$response["data"] = $database->last();
		print_r(json_encode($response));
	}, $entidad."_delete_administrador_instancia_usuario_vista");

// ================ INSERT INSTANCIA-USUARIO ================= 
	$insert_administrador_instancia_usuario = new InsertDBOperation("TBL_SUPERADMIN_INSTANCIA_USUARIO", ["ID_USUARIO"]);
	$insert_administrador_instancia_usuario->add_external_value("ID_INSTANCIA", $INSTANCIA);
	$insert_administrador_instancia_usuario->add_external_value("USUARIO_CREACION", $USUARIO);
	$router->map( 'POST', "$entidad/intancia-usuario/", function() {
		global $insert_administrador_instancia_usuario;
		$response = $insert_administrador_instancia_usuario->execute();
		print_r(json_encode($response));
	}, $entidad."_insert_administrador_instancia_usuario");

// ================ GET CLIENTE ================= 
	$router->map( 'GET', "$entidad/stripe/cliente/", function(){
		global $stripe, $INSTANCIA;
		$response = ["response" => "error", "message" => "No se encuentran datos con estos parámetros", "errors" => "No hay datos para esta combinación de parámetros"];
		$clientes_registrados = $stripe->customers->all();
		foreach ($clientes_registrados as $key => $cliente) {
			if($cliente["email"] == $_REQUEST["email"] && $cliente["metadata"]["instancia_id"] == $INSTANCIA) {
				$response = ["response" => "success", "message" => "Datos obtenidos", "data" => []];
				$response["data"] = $cliente;
				break;
			}
		}
		print_r(json_encode($response));
	}, $entidad."_stripe_get_cliente");

// ================ INSERT CLIENTE AND SUBSCRIPCION ================= 
	$router->map( 'POST', "$entidad/stripe/cliente/subscripcion/", function() {
		try {
			global $stripe, $INSTANCIA, $id_cliente;
			$response = ["response" => "success", "message" => "Datos obtenidos", "data" => []];
			$json =	file_get_contents("php://input"); 
			$cliente = json_decode($json);
			$insert_cliente_response = $stripe->customers->create([
				"name" => $cliente->NOMBRE,
				"email" => $cliente->EMAIL,
				"metadata" => ["instancia_id" => $INSTANCIA]
			]);
			$id_cliente = $insert_cliente_response->id;
			$subscription = $stripe->subscriptions->create([
				'customer' => $id_cliente,
				'items' => [[
					'price' => "price_1JIhtNGDa07K0SWcSMPyNfKx",
				]],
				'payment_behavior' => 'default_incomplete',
				'expand' => ['latest_invoice.payment_intent'],
			]);
			$response["data"] = [
				'subscriptionId' => $subscription->id,
				'clientSecret' => $subscription->latest_invoice->payment_intent->client_secret
			];
		}
		catch (Exception $e) {
			$response = ["response" => "error", "message" => "No se insertaron registros", "errors" => ""];
  			// Since it's a decline, \Stripe\Exception\CardException will be caught
  			$response["errors"] = 'Status is:' . $e->getHttpStatus() . '\n' . 'Type is:' . $e->getError()->type . '\n' . 'Code is:' . $e->getError()->code . '\n' . 'Param is:' . $e->getError()->param . '\n' . 'Message is:' . $e->getError()->message . '\n';
		}
		print_r(json_encode($response));
	}, $entidad."_stripe_insert_cliente_subscripcion");

// ================ GET SUBSCRIPCION BY CLIENTE ================= 
	$router->map( 'GET', "$entidad/stripe/subscripcion_by_cliente/", function() {
		try {
			global $stripe;
			$response = ["response" => "success", "message" => "Datos obtenidos", "data" => []];
			$cliente = $_REQUEST["cliente"];
			$subscribciones = $stripe->subscriptions->all(['customer' => $cliente, 'limit' => 1]);
			$response["data"] = $subscribciones["data"];
		}
		catch (Exception $e) {
			$response = ["response" => "error", "message" => "No se encuentran datos con estos parámetros", "errors" => ""];
  			// Since it's a decline, \Stripe\Exception\CardException will be caught
  			$response["errors"] = 'Status is:' . $e->getHttpStatus() . '\n' . 'Type is:' . $e->getError()->type . '\n' . 'Code is:' . $e->getError()->code . '\n' . 'Param is:' . $e->getError()->param . '\n' . 'Message is:' . $e->getError()->message . '\n';
		}
		print_r(json_encode($response));
	}, $entidad."_stripe_get_subscribcion_by_cliente");

// ================ GET PaymentMethod BY CLIENTE ================= 
	$router->map( 'GET', "$entidad/stripe/payment_method_by_cliente/", function() {
		try {
			global $stripe;
			$response = ["response" => "success", "message" => "Datos obtenidos", "data" => []];
			$cliente = $_REQUEST["cliente"];
			$subscribciones = $stripe->paymentMethods->all(['customer' => $cliente, 'type' => 'card', 'limit' => 1]);
			$response["data"] = $subscribciones["data"];
		}
		catch (Exception $e) {
			$response = ["response" => "error", "message" => "No se encuentran datos con estos parámetros", "errors" => ""];
  			// Since it's a decline, \Stripe\Exception\CardException will be caught
  			$response["errors"] = 'Status is:' . $e->getHttpStatus() . '\n' . 'Type is:' . $e->getError()->type . '\n' . 'Code is:' . $e->getError()->code . '\n' . 'Param is:' . $e->getError()->param . '\n' . 'Message is:' . $e->getError()->message . '\n';
		}
		print_r(json_encode($response));
	}, $entidad."_stripe_get_payment_method_by_cliente");

// ================ GET SINGLE USUARIO-BY-EMAIL ================= 

	$get_administrador_usuario_by_email = new GetByDBOperation("TBL_SUPERADMIN_USUARIOS");
	$get_administrador_usuario_by_email->columns = ["ID", "NOMBRE", "USUARIO", "EMAIL", "NOTAS"];
	$get_administrador_usuario_by_email->where = ["TBL_SUPERADMIN_USUARIOS.EMAIL" => $_REQUEST["email"]];
	$router->map( 'GET', "$entidad/usuario_by_email/", function(){
		global $get_administrador_usuario_by_email;
		$response = $get_administrador_usuario_by_email->execute();
		print_r(json_encode($response));
	}, $entidad."_get_administrador_usuario_by_email");

// ================  GET UBICACIONES USUARIOS (PERMISOS, INVENTARIO) ================= 

	$get_administrador_permisos_ubicaciones_usuario = new GetDBOperation("TBL_INVENTARIO_UBICACION_USUARIO");
	$get_administrador_permisos_ubicaciones_usuario->columns = ["ID_USUARIO","ID_UBICACION"];
	$get_administrador_permisos_ubicaciones_usuario->where = ["ID_INSTANCIA" => $INSTANCIA, "ID_USUARIO" => $_REQUEST["usuario"]]; 
	$router->map( 'GET', "$entidad/permisos_ubicaciones_usuario/", function(){
		global $get_administrador_permisos_ubicaciones_usuario;
		$response = $get_administrador_permisos_ubicaciones_usuario->execute();
		print_r(json_encode($response)); 
	}, $entidad."_get_administrador_permisos_ubicaciones_usuario");

// ================  INSERT UBICACION USUARIO (PERMISOS, INVENTARIO) ================= 

	$insert_administrador_permiso_ubicacion_usuario = new InsertDBOperation("TBL_INVENTARIO_UBICACION_USUARIO", ["ID_UBICACION","ID_USUARIO"]);
	$insert_administrador_permiso_ubicacion_usuario->add_external_value("ID_INSTANCIA", $INSTANCIA);
	$router->map( 'POST', "$entidad/permiso_ubicacion_usuario/", function(){
		global $insert_administrador_permiso_ubicacion_usuario;
		$response = $insert_administrador_permiso_ubicacion_usuario->execute();
		print_r(json_encode($response)); 
	}, $entidad."_insert_administrador_permiso_ubicacion_usuario");

// ================  DELETE UBICACION USUARIO (PERMISOS, INVENTARIO) ================= 

	$router->map( 'DELETE', "$entidad/permiso_ubicacion_usuario/", function(){
		global $database, $INSTANCIA;
		$json =	file_get_contents("php://input"); 
		$objeto	= json_decode($json); 
		$USUARIO = $objeto->ID_USUARIO;
		$UBICACION = $objeto->ID_UBICACION;
		$response = ["response" => "success", "message" => "Datos eliminados"];
		$database->delete("TBL_INVENTARIO_UBICACION_USUARIO", 
			["ID_INSTANCIA" => $INSTANCIA, 
			"ID_USUARIO" => $USUARIO, 
			"ID_UBICACION" =>$UBICACION
		]);
		if ($database->error()[1] > 0) {
			$response = ["response"=>"error", "message"=>$database->error()[2]];
			print_r(json_encode($response));
			die();
		}
		print_r(json_encode($response)); 
	}, $entidad."_delete_administrador_permiso_ubicacion_usuario");

// ================  GET EMPRESA USUARIO (PERMISOS, BUZZ) ================= 
	$router->map( 'GET', "$entidad/permisos_empresa_usuario/", function() {
		global $INSTANCIA, $database, $USUARIO;

		$from = "TBL_CUSTOM_BUZZ_EMPRESA_USUARIO";

		$join = [
			"[><]TBL_CUSTOM_BUZZ_EMPRESAS" => ["ID_EMPRESA" => "ID"] 	
		];

		$select = [
			"TBL_CUSTOM_BUZZ_EMPRESA_USUARIO.ID_EMPRESA", 
			"TBL_CUSTOM_BUZZ_EMPRESA_USUARIO.ID_USUARIO",
			"TBL_CUSTOM_BUZZ_EMPRESA_USUARIO.ARCHIVADO"
		];

		$where = [
			"TBL_CUSTOM_BUZZ_EMPRESA_USUARIO.ID_INSTANCIA" => $INSTANCIA, 
			"TBL_CUSTOM_BUZZ_EMPRESA_USUARIO.ID_USUARIO" => $_REQUEST["usuario"]
		];

		$results = $database -> select($from, $join, $select, $where);

		if ($database->error()[1] > 0) {
			$response = ["response" => "error", "error" => $database->error()[2]];
			//return false;
		} else {
			$response = ["response" => "success", "data" => $results];
		}

		print_r(json_encode($response));
	}, $entidad."_get_administrador_permisos_empresas_usuario");

// ================ INSERT EMPRESA USUARIO (PERMISOS, BUZZ) =================	
	$router->map('POST', "$entidad/permisos_empresa_usuario/", function() {
		global  $INSTANCIA, $database;

		$json = file_get_contents("php://input");
		 
		$data = json_decode($json);

		$into = "TBL_CUSTOM_BUZZ_EMPRESA_USUARIO";

		// Establecer todos los valores de ARCHIVADO a 0 para el usuario
		$database->update($into, ["ARCHIVADO" => 0], [
			"ID_INSTANCIA" => $INSTANCIA,
			"ID_USUARIO" => $data->ID_USUARIO
		]);

		$values = [
			"ID_INSTANCIA" =>$INSTANCIA,
			"ID_USUARIO" => $data->ID_USUARIO,
			"ID_EMPRESA" => $data->ID_EMPRESA,
			"ARCHIVADO" => 1
		];

		$database->insert($into, $values);
		

		if ($database->error()[1] > 0) {
			$response = ["response" => "error", "error" => $database->error()[2]];
			//return false;
		} else {
			$response = ["response" => "success", "message" => "Permisos asignados correctamente"];
		}		
		
		print_r(json_encode($response));

	}, $entidad."_insert_administrador_permisos_empresas_usuario");

// ================ UPDATE EMPRESA USUARIO (PERMISOS, BUZZ) =================	
$router->map('PUT', "$entidad/permisos_empresa_usuario/", function() {
    global  $INSTANCIA, $database;

    $json = file_get_contents("php://input");
    $data = json_decode($json);
	$response = [];

    $into = "TBL_CUSTOM_BUZZ_EMPRESA_USUARIO";

	$currentArchivado = $database->get($into, "ARCHIVADO", [
        "ID_INSTANCIA" => $INSTANCIA,
        "ID_USUARIO" => $data->ID_USUARIO,
        "ID_EMPRESA" => $data->ID_EMPRESA,
    ]);

	// Establecer todos los valores de ARCHIVADO a 0 para el usuario
	$database->update($into, ["ARCHIVADO" => 0], [
		"ID_INSTANCIA" => $INSTANCIA,
		"ID_USUARIO" => $data->ID_USUARIO
	]);

    if ($currentArchivado == 1) {
        $newArchivado = 0;
		$response = ["response" => "success", "message" => "Permisos removidos correctamente"];
    } else {
        $newArchivado = 1;
		$response = ["response" => "success", "message" => "Permisos asignados correctamente"];
    }

    $values = [
        "ARCHIVADO" => $newArchivado
    ];

    $where = [
        "ID_INSTANCIA" => $INSTANCIA,
        "ID_USUARIO" => $data->ID_USUARIO,
        "ID_EMPRESA" => $data->ID_EMPRESA
    ];

    $database->update($into, $values, $where);

    if ($database->error()[1] > 0) {
        $response = ["response" => "error", "error" => $database->error()[2]];
    }

    print_r(json_encode($response));

}, $entidad."_update_administrador_permisos_empresas_usuario");
	
// ================  GET EMPRESA BY USUARIO (PERMISOS, BUZZ) =================
	$router->map( 'GET', "$entidad/permisos_empresa_usuario/id_by_usuario/", function() {
		global $INSTANCIA, $database, $USUARIO;

		$from = "TBL_CUSTOM_BUZZ_USUARIOS";

		$join = [
			"[><]TBL_CUSTOM_BUZZ_EMPRESA_USUARIO" => ["ID" => "ID_USUARIO"] 	
		];

		$select = "TBL_CUSTOM_BUZZ_EMPRESA_USUARIO.ID_EMPRESA";

		$where = [
			"TBL_CUSTOM_BUZZ_EMPRESA_USUARIO.ID_INSTANCIA" => $INSTANCIA,
			"TBL_CUSTOM_BUZZ_EMPRESA_USUARIO.ARCHIVADO" => 1,
			"TBL_CUSTOM_BUZZ_USUARIOS.ID" => $USUARIO
		];

		$results = $database -> select($from, $join, $select, $where);

		if ($database->error()[1] > 0) {
			$response = ["response" => "error", "error" => $database->error()[2]];
			//return false;
		} else {
			$response = ["response" => "success", "data" => $results];
		}

		print_r(json_encode($response));
	}, $entidad."_get_administrador_permisos_empresas_usuario_by_usuario");

// ================  GET PERMALINK DE EMPRESA BY USUARIO (PERMISOS, BUZZ) =================
$router->map( 'GET', "$entidad/permisos_empresa_usuario/permalink_empresa/", function() {
	global $INSTANCIA, $database, $USUARIO;

	$from = "TBL_CUSTOM_BUZZ_EMPRESA_USUARIO";

	$join = [
		"[><]TBL_CUSTOM_BUZZ_EMPRESAS" => ["ID_EMPRESA" => "ID"],
	];

	$select = [
		"TBL_CUSTOM_BUZZ_EMPRESA_USUARIO.ID", 
		"TBL_CUSTOM_BUZZ_EMPRESAS.PERMALINK"
	];

	$where = [
		"TBL_CUSTOM_BUZZ_EMPRESA_USUARIO.ID_INSTANCIA" => $INSTANCIA, 
		"TBL_CUSTOM_BUZZ_EMPRESA_USUARIO.ID_USUARIO" => $USUARIO,
		"TBL_CUSTOM_BUZZ_EMPRESA_USUARIO.ARCHIVADO" => 1
	];

	$results = $database -> select($from, $join, $select, $where);

	if ($database->error()[1] > 0) {
		$response = ["response" => "error", "error" => $database->error()[2]];
		//return false;
	} else {
		$response = ["response" => "success", "data" => $results];
	}

	print_r(json_encode($response));
}, $entidad."_get_administrador_permisos_empresas_permalink_by_usuario");

// ================  GET PERMISOS BY USUARIO (PERMISOS, BUZZ) =================
$router->map( 'GET', "$entidad/permisos_empresa_usuario/permisos_usuario/", function() {
	global $INSTANCIA, $database, $USUARIO;

	$from = "TBL_CUSTOM_BUZZ_EMPRESA_USUARIO";


	$select = "*";

	$where = [
		"TBL_CUSTOM_BUZZ_EMPRESA_USUARIO.ID_INSTANCIA" => $INSTANCIA, 
		"TBL_CUSTOM_BUZZ_EMPRESA_USUARIO.ID_USUARIO" => $USUARIO,
		"TBL_CUSTOM_BUZZ_EMPRESA_USUARIO.ARCHIVADO" => 1
	];

	$results = $database -> select($from, $select, $where);

	if ($database->error()[1] > 0) {
		$response = ["response" => "error", "error" => $database->error()[2]];
		//return false;
	} else {
		$response = ["response" => "success", "data" => $results];
	}

	print_r(json_encode($response));
}, $entidad."_get_administrador_permisos_empresas_permisos_by_usuario");


// ROLES

// ================ INSERT USUARIO EN INSTANCIA CORRESPONDIENTE ====================
$router->map('POST', "$entidad/usuarios/insertar/", function (){
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = '';
    $mensaje_error = '';
    $tipo_error = '';

    $nuevo_id_usuario = null;

    $raw_body = file_get_contents('php://input');
    $json = json_decode($raw_body, true);
    if(!is_array($json))
    {
        $json = [];
    }

    $nombre = isset($json['nombre']) ? trim((string)$json['nombre']) : '';
    $usuario = isset($json['usuario']) ? trim((string)$json['usuario']) : '';
    $email = isset($json['email']) ? trim((string)$json['email']) : '';
    $password = isset($json['password']) ? (string)$json['password'] : '';

    // validaciones
    if($nombre === '')
    {
        echo json_encode([
                            "response" => "error",
                            "title" => "Validación",
                            "message" => "NDC-010101: El campo 'nombre' es requerido."
                        ]);
        return;
    }

    if($email === '')
    {
        echo json_encode([
                            "response" => "error",
                            "title" => "Validación",
                            "message" => "NDC-010102: El campo 'email' es requerido."
                        ]);
        return;
    }

    if(!filter_var($email, FILTER_VALIDATE_EMAIL))
    {
        echo json_encode([
                            "response" => "error",
                            "title" => "Validación",
                            "message" => "NDC-010103: 'email' no tiene un formato válido."
                        ]);
        return;
    }

    if($usuario === '')
    {
        echo json_encode([
                            "response" => "error",
                            "title" => "Validación",
                            "message" => "NDC-010104: El campo 'usuario' es requerido."
                        ]);
        return;
    }

    if($password === '')
    {
        echo json_encode([
                            "response" => "error",
                            "title" => "Validación",
                            "message" => "NDC-010105: El campo 'password' es requerido."
                        ]);
        return;
    }

    if(mb_strlen($nombre) > 120)
    {
        echo json_encode([
                            "response" => "error",
                            "title" => "Validación",
                            "message" => "NDC-010106: 'nombre' supera la longitud permitida (120)."
                        ]);
        return;
    }

    if(mb_strlen($usuario) > 100)
    {
        echo json_encode([
                            "response" => "error",
                            "title" => "Validación",
                            "message" => "NDC-010107: 'usuario' supera la longitud permitida (100)."
                        ]);
        return;
    }

    if(mb_strlen($email) > 150)
    {
        echo json_encode([
                            "response" => "error",
                            "title" => "Validación",
                            "message" => "NDC-010108: 'email' supera la longitud permitida (150)."
                        ]);
        return;
    }

    if(mb_strlen($password) < 6)
    {
        echo json_encode([
                            "response" => "error",
                            "title" => "Validación",
                            "message" => "NDC-010109: 'password' debe tener al menos 6 caracteres."
                        ]);
        return;
    }

    $ok = $database->action(function ($database) use ($INSTANCIA, $nombre, $usuario, $email, $password, &$nuevo_id_usuario, &$codigo_error, &$mensaje_error, &$tipo_error)
    {
        $dup_email = $database->get("TBL_SUPERADMIN_USUARIOS",
                                    [
                                        "ID"
                                    ],
                                    [
                                        "EMAIL" => $email
                                    ]
        );

        if($dup_email && isset($dup_email['ID']))
        {
            $codigo_error = "NDC-020101";
            $mensaje_error = "Ya existe un usuario con ese 'email'.";
            $tipo_error = "validacion";
            return false;
        }

        // unicidad de USUARIO
        $dup_user = $database->get("TBL_SUPERADMIN_USUARIOS",
                                [
                                    "ID"
                                ],
                                [
                                    "USUARIO" => $usuario
                                ]
        );

        if($dup_user && isset($dup_user['ID']))
        {
            $codigo_error = "NDC-020102";
            $mensaje_error = "Ya existe un usuario con ese 'usuario'.";
            $tipo_error = "validacion";
            return false;
        }

        // hash seguro de la contraseña
        $password_hash = password_hash($password, PASSWORD_DEFAULT);
        if(!$password_hash)
        {
            $codigo_error = "SOP-020103";
            $mensaje_error = "No se pudo generar el hash de la contraseña.";
            $tipo_error = "operativo";
            return false;
        }

        // insert de usuario
        $database->insert("TBL_SUPERADMIN_USUARIOS",
                        [
                            "NOMBRE" => $nombre,
                            "USUARIO" => $usuario,
                            "EMAIL" => $email,
                            "PASSWORD" => $password_hash,
                            "ACTIVO" => 1
                        ]
        );

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BDC-020201";
            $mensaje_error = "Error al crear el usuario.";
            $tipo_error = "bd";
            return false;
        }

        $nuevo_id_usuario = (int)$database->id();
        if($nuevo_id_usuario <= 0)
        {
            $codigo_error = "SOP-020202";
            $mensaje_error = "No se pudo recuperar el ID del nuevo usuario.";
            $tipo_error = "operativo";
            return false;
        }

        // vincular a la instancia actual
        $database->insert("TBL_SUPERADMIN_INSTANCIA_USUARIO",
                        [
                            "ID_INSTANCIA" => $INSTANCIA,
                            "ID_USUARIO" => $nuevo_id_usuario
                        ]
        );

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BDC-020203";
            $mensaje_error = "Error al vincular el usuario a la instancia.";
            $tipo_error = "bd";
            return false;
        }

        return true;
    }, true);

    if($ok && !$mensaje_error)
    {
        echo json_encode([
                            "response" => "success",
                            "title" => "Usuario creado",
                            "message" => "El usuario fue creado y conectado a esta instancia.",
                            "data" => [
                                        "id_usuario" => $nuevo_id_usuario,
                                        "id_instancia" => $INSTANCIA
                                    ]
                        ]);
        return;
    }

    echo json_encode([
                        "response" => "error",
                        "title" => "No se pudo crear el usuario",
                        "message" => ($codigo_error ? ($codigo_error . ": ") : "") . ($mensaje_error ?: "Ocurrió un problema al guardar la información."),
                        "data" => null
                    ]);
});

// ================ UPDATE USUARIO EN INSTANCIA CORRESPONDIENTE ====================
$router->map('PUT', "$entidad/usuarios/actualizar/", function () {
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;

    $id_usuario_actualizado = null;

    $raw_body = file_get_contents('php://input');
    $json = json_decode($raw_body, true);
    if (!is_array($json)) { $json = []; }

    $id_usuario = isset($json['id_usuario']) ? (int)$json['id_usuario'] : 0;


    $has_nombre = array_key_exists('nombre', $json);
    $has_usuario = array_key_exists('usuario', $json);
    $has_email = array_key_exists('email', $json);
    $has_notas = array_key_exists('notas', $json);
    $has_activo = array_key_exists('activo', $json);
    $has_telefono = array_key_exists('telefono', $json);

    $nombre = $has_nombre ? trim((string)$json['nombre']) : null;
    $usuario = $has_usuario ? trim((string)$json['usuario']) : null;
    $email = $has_email ? trim((string)$json['email']) : null;
    $notas = $has_notas ? trim((string)$json['notas']) : null;
    $activo = $has_activo ? ((int)$json['activo'] ? 1 : 0) : null;
    $telefono = $has_telefono ? trim((string)$json['telefono']) : null;


    if ($id_usuario <= 0)
    {
        $response = [
            "response" => "error",
            "title" => "Validación",
            "message" => "NDC-030101: 'id_usuario' es requerido y debe ser válido."
        ];
        echo json_encode($response);
        return;
    }

    if (!$has_nombre && !$has_usuario && !$has_email && !$has_notas && !$has_activo && !$has_telefono)
    {
        $response = [
            "response" => "error",
            "title" => "Validación",
            "message" => "NDC-030102: No se enviaron campos para actualizar."
        ];
        echo json_encode($response);
        return;
    }

    if ($has_nombre)
    {
        if ($nombre === '')
        {
            $response = [
                "response" => "error",
                "title" => "Validación",
                "message" => "NDC-030103: El campo 'nombre' no puede ser vacío si se envía."
            ];
            echo json_encode($response);
            return;
        }

        if (mb_strlen($nombre) > 120)
        {
            $response = [
                "response" => "error",
                "title" => "Validación",
                "message" => "NDC-030104: 'nombre' supera la longitud permitida (120)."
            ];
            echo json_encode($response);
            return;
        }
    }

    if ($has_usuario)
    {
        if ($usuario === '')
        {
            $response = [
                "response" => "error",
                "title" => "Validación",
                "message" => "NDC-030105: El campo 'usuario' no puede ser vacío si se envía."
            ];
            echo json_encode($response);
            return;
        }

        if (mb_strlen($usuario) > 100)
        {
            $response = [
                "response" => "error",
                "title" => "Validación",
                "message" => "NDC-030106: 'usuario' supera la longitud permitida (100)."
            ];
            echo json_encode($response);
            return;
        }
    }

    if ($has_email)
    {
        if ($email === '')
        {
            $response = [
                "response" => "error",
                "title" => "Validación",
                "message" => "NDC-030107: El campo 'email' no puede ser vacío si se envía."
            ];
            echo json_encode($response);
            return;
        }

        if (mb_strlen($email) > 150)
        {
            $response = [
                "response" => "error",
                "title" => "Validación",
                "message" => "NDC-030108: 'email' supera la longitud permitida (150)."
            ];
            echo json_encode($response);
            return;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL))
        {
            $response = [
                "response" => "error",
                "title" => "Validación",
                "message" => "NDC-030109: 'email' no tiene un formato válido."
            ];
            echo json_encode($response);
            return;
        }
    }

    if ($has_notas)
    {
        if (mb_strlen($notas) > 255)
        {
            $response = [
                "response" => "error",
                "title" => "Validación",
                "message"  => "NDC-030110: 'notas' supera la longitud permitida (255)."
            ];
            echo json_encode($response);
            return;
        }
    }

    if ($has_telefono)
    {
        if ($telefono !== '')
        {
            if (mb_strlen($telefono) > 30)
            {
                $response = [
                    "response" => "error",
                    "title" => "Validación",
                    "message" => "NDC-030111: 'telefono' supera la longitud permitida (30)."
                ];
                echo json_encode($response);
                return;
            }

            if (!preg_match('/^[0-9+\-\s().]+$/', $telefono))
            {
                $response = [
                    "response" => "error",
                    "title" => "Validación",
                    "message" => "NDC-030112: 'telefono' contiene caracteres inválidos."
                ];
                echo json_encode($response);
                return;
            }
        }
    }

    $database->action(function ($database) use ($INSTANCIA, $id_usuario, $has_nombre, $has_usuario, $has_email, $has_notas, $has_activo, $has_telefono, $nombre, $usuario, $email, $notas, $activo, $telefono, &$id_usuario_actualizado, &$codigo_error, &$mensaje_error, &$tipo_error) {
        // 1) Verificar que el usuario pertenezca a la instancia
        $link = $database->get("TBL_SUPERADMIN_INSTANCIA_USUARIO", ["ID_USUARIO"], [
            "ID_INSTANCIA" => $INSTANCIA,
            "ID_USUARIO" => $id_usuario
        ]);

        if (!$link || !isset($link['ID_USUARIO']))
        {
            $codigo_error = "NDC-030201";
            $mensaje_error = "El usuario indicado no pertenece a la instancia actual.";
            $tipo_error = "VALIDACIÓN";
            return false;
        }

        // 2) Unicidad de 'usuario' si se pretende cambiar
        if ($has_usuario)
        {
            $existe_u = $database->get("TBL_SUPERADMIN_USUARIOS", ["ID"], [
                "USUARIO" => $usuario,
                "ID[!]" => $id_usuario
            ]);

            if ($existe_u && isset($existe_u['ID']))
            {
                $codigo_error = "NDC-030202";
                $mensaje_error = "Ya existe un usuario con ese 'usuario'.";
                $tipo_error = "VALIDACIÓN";
                return false;
            }
        }

        // 3) Unicidad de 'email' si se pretende cambiar
        if ($has_email)
        {
            $existe_e = $database->get("TBL_SUPERADMIN_USUARIOS", ["ID"], [
                "EMAIL" => $email,
                "ID[!]" => $id_usuario
            ]);

            if ($existe_e && isset($existe_e['ID']))
            {
                $codigo_error = "NDC-030203";
                $mensaje_error = "Ya existe un usuario con ese 'email'.";
                $tipo_error = "VALIDACIÓN";
                return false;
            }
        }

        // 4) Construir SET dinámico
        $set = [];
        if ($has_nombre) { $set["NOMBRE"] = $nombre; }
        if ($has_usuario) { $set["USUARIO"] = $usuario; }
        if ($has_email) { $set["EMAIL"] = $email; }
        if ($has_notas) { $set["NOTAS"] = $notas; }
        if ($has_activo) { $set["ACTIVO"] = $activo; }
        if ($has_telefono) { $set["TELEFONO"] = ($telefono === '' ? null : $telefono); }

        if (empty($set))
        {
            $codigo_error = "NDC-030204";
            $mensaje_error = "No hay cambios para aplicar.";
            $tipo_error = "VALIDACIÓN";
            return false;
        }

        // 5) Actualizar
        $database->update("TBL_SUPERADMIN_USUARIOS", $set, ["ID" => $id_usuario]);
        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = "BDC-030301";
            $mensaje_error = "Error al actualizar el usuario.";
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        $id_usuario_actualizado = $id_usuario;
        return true;
    }, true);

    if (!$mensaje_error)
    {
        $response = [
            "response" => "success",
            "title"    => "Usuario actualizado",
            "message"  => "Los datos del usuario se actualizaron correctamente.",
            "data"     => [
                "id_usuario"   => $id_usuario_actualizado,
                "id_instancia" => $INSTANCIA
            ]
        ];
    }
    else
    {
        $response = [
            "response" => "error",
            "title"    => "No se pudo actualizar el usuario",
            "message"  => "No se pudo actualizar el usuario.<br>CODIGO: <b>" . ($codigo_error ?? "SOP-030499") . "</b><br>Mensaje: <b>" . ($mensaje_error ?? "Error no especificado") . "</b><br><strong>Contacte a su administrador o soporte y envíe una captura del error</strong>"
        ];
    }

    echo json_encode($response);
}, $entidad . "_usuarios_actualizar");

// ================ GET USUARIOS DE UNA INSTANCIA CON ROL (O NULO) =================
$router->map('GET', "$entidad/usuarios/byinstancia/conrol/", function (){
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = '';
    $mensaje_error = '';
    $tipo_error = '';

    $data = [];
    $total_usuarios = 0;

    $id_rol = isset($_GET['id_rol']) ? (int)$_GET['id_rol'] : 0;

    $estado = null;
    if(isset($_GET['estado']))
    {
        $estado = trim((string)$_GET['estado']);
        if($estado === '0' || $estado === '1' || $estado === 0 || $estado === 1)
        {
            $estado = (int)$estado;
        }
        else
        {
            echo json_encode([
                                "response" => "error",
                                "title" => "Parámetros inválidos",
                                "message" => "NDC-060301: El parámetro 'estado' debe ser 0 o 1."
                            ]);
            return;
        }
    }

    // transaccion
    $database->action(function($db) use ($INSTANCIA, $id_rol, $estado, &$codigo_error, &$mensaje_error, &$tipo_error, &$data, &$total_usuarios)
    {
        // con filtro por rol
        if($id_rol > 0)
        {
            // validar que el rol pertenezca a la instancia
            $rol_row = $db->get("TBL_SUPERADMIN_ROLES",
                                [
                                    "ID",
                                    "ID_INSTANCIA"
                                ],
                                [
                                    "AND" => [
                                                "ID" => $id_rol,
                                                "ID_INSTANCIA" => $INSTANCIA
                                            ]
                                ]
            );

            $err = $db->error();
            if($err[2])
            {
                $codigo_error = "BDC-060401|" . $err[1];
                $mensaje_error = $err[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            if(!$rol_row)
            {
                $data = [];
                $total_usuarios = 0;
                return true;
            }

            // filtro base
            $and_cond = [
                            "IU.ID_INSTANCIA" => $INSTANCIA,
                            "UR.ID_INSTANCIA" => $INSTANCIA,
                            "UR.ID_ROL" => $id_rol,
                            "UR.ARCHIVADO" => 0,
                            "R.ARCHIVADO" => 0
                        ];

            if($estado !== null)
            {
                $and_cond["U.ACTIVO"] = $estado;
            }

            $rows = $db->select("TBL_SUPERADMIN_INSTANCIA_USUARIO(IU)",
                                [
                                    "[><]TBL_SUPERADMIN_USUARIOS(U)" => ["IU.ID_USUARIO" => "ID"],
                                    "[><]TBL_SUPERADMIN_USUARIOS_ROLES(UR)" => ["IU.ID_USUARIO" => "ID_USUARIO"],
                                    "[><]TBL_SUPERADMIN_ROLES(R)" => ["UR.ID_ROL" => "ID"]
                                ],
                                [
                                    "IU.ID_USUARIO(ID_USUARIO)",
                                    "U.NOMBRE",
                                    "U.USUARIO",
                                    "U.EMAIL",
                                    "U.ACTIVO",
                                    "U.NOTAS",
                                    "U.TELEFONO",
                                    "R.ID(ID_ROL)",
                                    "R.NOMBRE(ROL_NOMBRE)"
                                ],
                                [
                                    "AND" => $and_cond,
                                    "ORDER" => [
                                                "U.NOMBRE" => "ASC",
                                                "U.ID" => "ASC"
                                            ]
                                ]
            );

            $err = $db->error();
            if($err[2])
            {
                $codigo_error = "BDC-060402|" . $err[1];
                $mensaje_error = $err[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            $data = array_map(function($u)
            {
                return [
                        "ID_USUARIO" => (int)$u["ID_USUARIO"],
                        "NOMBRE" => (string)$u["NOMBRE"],
                        "USUARIO" => (string)$u["USUARIO"],
                        "EMAIL" => (string)$u["EMAIL"],
                        "ACTIVO" => (int)$u["ACTIVO"],
                        "ID_ROL" => (int)$u["ID_ROL"],
                        "ROL_NOMBRE" => (string)$u["ROL_NOMBRE"]
                    ];
            }, $rows ?: []);

            $total_usuarios = count($data);
            return true;
        }

        // sin filtro por rol
        $and_usuarios = [
                            "TBL_SUPERADMIN_INSTANCIA_USUARIO.ID_INSTANCIA" => $INSTANCIA
                        ];

        if($estado !== null)
        {
            $and_usuarios["TBL_SUPERADMIN_USUARIOS.ACTIVO"] = $estado;
        }

        $usuarios = $db->select("TBL_SUPERADMIN_INSTANCIA_USUARIO",
                                [
                                    "[><]TBL_SUPERADMIN_USUARIOS" => ["ID_USUARIO" => "ID"]
                                ],
                                [
                                    "TBL_SUPERADMIN_INSTANCIA_USUARIO.ID_USUARIO",
                                    "TBL_SUPERADMIN_USUARIOS.NOMBRE",
                                    "TBL_SUPERADMIN_USUARIOS.USUARIO",
                                    "TBL_SUPERADMIN_USUARIOS.EMAIL",
                                    "TBL_SUPERADMIN_USUARIOS.ACTIVO",
                                    "TBL_SUPERADMIN_USUARIOS.NOTAS",
                                    "TBL_SUPERADMIN_USUARIOS.TELEFONO"
                                ],
                                [
                                    "AND" => $and_usuarios,
                                    "ORDER" => [
                                                "TBL_SUPERADMIN_USUARIOS.NOMBRE" => "ASC",
                                                "TBL_SUPERADMIN_USUARIOS.ID" => "ASC"
                                            ]
                                ]
        );

        $err = $db->error();
        if($err[2])
        {
            $codigo_error = "BDC-060403|" . $err[1];
            $mensaje_error = $err[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        if(!$usuarios)
        {
            $data = [];
            $total_usuarios = 0;
            return true;
        }

        $total_usuarios = count($usuarios);
        $ids_usuarios = array_values(array_unique(array_map(function($u)
        {
            return (int)$u["ID_USUARIO"];
        }, $usuarios)));

        $roles_rows = $db->select("TBL_SUPERADMIN_USUARIOS_ROLES(UR)",
                                [
                                    "[><]TBL_SUPERADMIN_ROLES(R)" => ["UR.ID_ROL" => "ID"]
                                ],
                                [
                                    "UR.ID_USUARIO",
                                    "UR.ID_ROL",
                                    "R.NOMBRE(ROL_NOMBRE)"
                                ],
                                [
                                    "AND" => [
                                                "UR.ID_INSTANCIA" => $INSTANCIA,
                                                "UR.ID_USUARIO" => $ids_usuarios,
                                                "UR.ARCHIVADO" => 0,
                                                "R.ARCHIVADO" => 0
                                            ]
                                ]
        );

        $err = $db->error();
        if($err[2])
        {
            $codigo_error = "BDC-060404|" . $err[1];
            $mensaje_error = $err[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        $rol_por_usuario = [];
        foreach($roles_rows ?: [] as $row)
        {
            $rol_por_usuario[(int)$row["ID_USUARIO"]] = [
                                                            "ID_ROL" => (int)$row["ID_ROL"],
                                                            "ROL_NOMBRE" => (string)$row["ROL_NOMBRE"]
                                                        ];
        }

        $resultado = [];
        foreach($usuarios as $u)
        {
            $uid = (int)$u["ID_USUARIO"];
            $rol = $rol_por_usuario[$uid] ?? null;

            $resultado[] = [
                            "ID_USUARIO" => $uid,
                            "NOMBRE" => (string)$u["NOMBRE"],
                            "USUARIO" => (string)$u["USUARIO"],
                            "EMAIL" => (string)$u["EMAIL"],
                            "ACTIVO" => (int)$u["ACTIVO"],
                            "ID_ROL" => $rol ? $rol["ID_ROL"] : null,
                            "ROL_NOMBRE" => $rol ? $rol["ROL_NOMBRE"] : null,
                            "NOTAS"      => isset($u["NOTAS"]) ? (string)$u["NOTAS"] : "",
                            "TELEFONO"   => isset($u["TELEFONO"]) ? (string)$u["TELEFONO"] : ""
                        ];
        }

        $data = $resultado;
        return true;
    }, true);

    // respuesta
    if(!$mensaje_error)
    {
        echo json_encode([
                            "response" => "success",
                            "title" => "Usuarios por instancia",
                            "message" => "Lista obtenida correctamente.",
                            "data" => $data,
                            "total_usuarios" => $total_usuarios
                        ]);
    }
    else
    {
        echo json_encode([
                            "response" => "error",
                            "title" => "No se pudo obtener la lista de usuarios",
                            "message" => "CÓDIGO: <b>{$codigo_error}</b><br>MENSAJE: <b>{$mensaje_error}</b><br><strong>Contacte a soporte</strong>"
                        ]);
    }
}, $entidad . "_get_usuarios_by_instancias_conrol");

// ================ PUT ARCHIVAR/ACTIVAR USUARIO DE UNA INSTANCIA =================
$router->map('PUT', "$entidad/usuarios/archivar-activar/", function (){
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = '';
    $mensaje_error = '';
    $tipo_error = '';
    $error_info = null;
    $respuesta = false;

    $id_usuario = isset($_REQUEST['id']) ? (int) $_REQUEST['id'] : 0;

    $activo_param = null;
    if(isset($_REQUEST['activo']))
    {
        $v = $_REQUEST['activo'];
        if($v === '1' || $v === 1)
        {
            $activo_param = 1;
        }
        elseif($v === '0' || $v === 0)
        {
            $activo_param = 0;
        }
    }

    $respuesta = $database->action(function($database) use (&$codigo_error, &$mensaje_error, &$tipo_error, &$error_info, $INSTANCIA, $id_usuario, $activo_param)
    {
        if(!$INSTANCIA)
        {
            $codigo_error = 'NDC-020001';
            $mensaje_error = 'Instancia no resuelta desde el token/sesión.';
            $tipo_error = 'PARAMETROS/SESION';
            return false;
        }

        if($id_usuario <= 0)
        {
            $codigo_error = 'NDC-020002';
            $mensaje_error = 'Parámetro id es requerido en la URL (?id=).';
            $tipo_error = 'PARAMETROS';
            return false;
        }

        // validar pertenencia en tabla de vinculo instancia-usuario
        $pertenece = $database->get('TBL_SUPERADMIN_INSTANCIA_USUARIO',
                                    [
                                        'ID_INSTANCIA',
                                        'ID_USUARIO'
                                    ],
                                    [
                                        'ID_INSTANCIA' => $INSTANCIA,
                                        'ID_USUARIO' => $id_usuario,
                                        'LIMIT' => 1
                                    ]
        );

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = 'BDC-020101';
            $mensaje_error = $error_info[2];
            $tipo_error = 'CONSULTA SQL';
            return false;
        }

        if(!$pertenece)
        {
            $codigo_error = 'NDC-020003';
            $mensaje_error = 'El usuario no pertenece a la instancia.';
            $tipo_error = 'NEGOCIO';
            return false;
        }

        // obtener estado actual del usuario
        $usuario = $database->get('TBL_SUPERADMIN_USUARIOS',
                                [
                                    'ID',
                                    'ACTIVO'
                                ],
                                [
                                    'ID' => $id_usuario,
                                    'LIMIT' => 1
                                ]
        );

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = 'BDC-020102';
            $mensaje_error = $error_info[2];
            $tipo_error = 'CONSULTA SQL';
            return false;
        }

        if(!$usuario || (int)$usuario['ID'] <= 0)
        {
            $codigo_error = 'NDC-020004';
            $mensaje_error = 'Usuario no encontrado.';
            $tipo_error = 'NEGOCIO';
            return false;
        }

        $activo_actual = (int)$usuario['ACTIVO'];
        $nuevo_activo = is_null($activo_param) ? ( ($activo_actual === 1) ? 0 : 1 ) : (int)$activo_param;

        if($nuevo_activo === $activo_actual)
        {
            return true;
        }

        $database->update('TBL_SUPERADMIN_USUARIOS',
                        [
                            'ACTIVO' => $nuevo_activo
                        ],
                        [
                            'ID' => $id_usuario,
                            'LIMIT' => 1
                        ]
        );

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = 'BDC-020103';
            $mensaje_error = $error_info[2];
            $tipo_error = 'CONSULTA SQL';
            return false;
        }

        return true;
    }, true);

    // respuesta
    if(!$mensaje_error)
    {
        $estado_txt = 'actualizado';
        if(!is_null($activo_param))
        {
            $estado_txt = ($activo_param === 1) ? 'activado' : 'desactivado';
        }
        echo json_encode([
                            'response' => 'success',
                            'title' => 'Usuario actualizado',
                            'message' => "El estado de actividad del usuario fue {$estado_txt} correctamente.",
                        ]);
    }
    else
    {
        echo json_encode([
                            'response' => 'error',
                            'title' => 'No se pudo actualizar el estado',
                            'message' => 'CÓDIGO: <b>' . $codigo_error . '</b><br>DETALLE: <b>' . $mensaje_error . '</b>'
                        ]);
    }
}, $entidad . '_usuarios_archivar_put');

// ================ GET ROLES DE UNA INSTANCIA =================
$router->map('GET', "private/administrador/roles/listar/", function (){
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = '';
    $mensaje_error = '';
    $tipo_error = '';

    $roles = [];
    $total_roles = 0;

    $incluir_archivados = ((int)($_REQUEST['incluir_archivados'] ?? 0) === 1);
    $busqueda = isset($_REQUEST['busqueda']) ? trim((string)$_REQUEST['busqueda']) : '';

    // validacion de parametros
    if($INSTANCIA <= 0)
    {
        $response = [
                        "response" => "error",
                        "title" => "Sesión inválida",
                        "message" => "NDC-000102: Instancia no resuelta en sesión."
                    ];
        echo json_encode($response);
        return;
    }

    // transaccion
    $database->action(function($database) use (&$tipo_error, &$codigo_error, &$INSTANCIA, &$mensaje_error, $incluir_archivados, $busqueda, &$roles, &$total_roles)
    {
        $where = [
                    "ID_INSTANCIA" => $INSTANCIA
                ];

        if(!$incluir_archivados)
        {
            $where["ARCHIVADO"] = 0;
        }

        if($busqueda !== '')
        {
            $like = "%" . $busqueda . "%";
            $where["NOMBRE[~]"] = $like;
        }

        // totales
        $total_roles = (int)$database->count("TBL_SUPERADMIN_ROLES", $where);

        $roles = $database->select("TBL_SUPERADMIN_ROLES",
                                [
                                    "ID",
                                    "ID_INSTANCIA",
                                    "NOMBRE"
                                ],
                                array_merge($where, ["ORDER" => ["NOMBRE" => "ASC"]])
        );

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BDC-000001 | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        return true;
    }, true);

    // respuesta
    if(!$mensaje_error)
    {
        $response = [
                        "response" => "success",
                        "title" => "Roles",
                        "message" => "Lista de roles obtenida",
                        "data" => $roles,
                        "total_roles" => $total_roles
                    ];
    }
    else
    {
        $response = [
                        "response" => "error",
                        "title" => "No se pudo obtener la información",
                        "message" => "No se pudo obtener la información.<br>CODIGO: <b>" . $codigo_error . "</b><br>Mensaje: <b>" . $mensaje_error . "</b><br><strong>Contacte a su administrador o soporte y envíe una captura del error</strong>"
                    ];
    }

    echo json_encode($response);
}, "administrador_roles_listar");

// ================ GET ROLES CON MÓDULOS Y VISTAS CHECKED POR INSTANCIA =================
$router->map('GET', "$entidad/roles/vistas/checked/byinstancia/all/", function () {
	global $database, $INSTANCIA, $USUARIO;

	$codigo_error = null;
	$mensaje_error = null;
	$tipo_error = null;
	$id_error = null;
	$data = [];

	if ($INSTANCIA <= 0) {
		$response = [
			"response" => "error",
			"title"    => "Parámetros inválidos",
			"message"  => "NDC-000401: Debe proporcionar 'instancia' válida"
		];
		print_r(json_encode($response));
		return;
	}

	$incluir_archivadas = (int)($_GET['incluir_archivadas'] ?? 0) === 1;
	$busqueda = isset($_GET['busqueda']) ? trim((string)$_GET['busqueda']) : null;

	$respuesta = $database->action(function ($database) use (&$codigo_error, &$mensaje_error, &$tipo_error, &$data, $INSTANCIA, $incluir_archivadas, $busqueda) {

		// 1) ROLES de la instancia (solo NO archivados)
		$roles = $database->select(
			"TBL_SUPERADMIN_ROLES",
			["ID","ID_INSTANCIA","NOMBRE","DESCRIPCION","ARCHIVADO"],
			["ID_INSTANCIA" => $INSTANCIA, "ARCHIVADO" => 0]
		);
		$error_info = $database->error();
		if (!empty($error_info[2])) { $codigo_error = "BDC-000101 | ".$error_info[1]; $mensaje_error = $error_info[2]; $tipo_error = "CONSULTA SQL"; return false; }

		if (!$roles) { $data = []; return true; }
		$role_ids = array_map(static function($r){ return (int)$r["ID"]; }, $roles);

		// 2) MÓDULOS habilitados en la instancia
		$modulos = $database->select(
			"TBL_SUPERADMIN_INSTANCIA_MODULO",
			["[>]TBL_SUPERADMIN_MODULOS" => ["ID_MODULO" => "ID"]],
			[
				"TBL_SUPERADMIN_MODULOS.ID(ID_MODULO)",
				"TBL_SUPERADMIN_MODULOS.NOMBRE(NOMBRE_MODULO)",
				"TBL_SUPERADMIN_MODULOS.ETIQUETA(ETIQUETA_MODULO)",
				"TBL_SUPERADMIN_MODULOS.DESCRIPCION(DESCRIPCION_MODULO)",
				"TBL_SUPERADMIN_MODULOS.ICONO",
				"TBL_SUPERADMIN_MODULOS.ICONO_V2"
			],
			["TBL_SUPERADMIN_INSTANCIA_MODULO.ID_INSTANCIA" => $INSTANCIA]
		);
		$error_info = $database->error();
		if (!empty($error_info[2])) { $codigo_error = "BDC-000102 | ".$error_info[1]; $mensaje_error = $error_info[2]; $tipo_error = "CONSULTA SQL"; return false; }

		if (!$modulos) {
			$data = array_map(function($r){
				return [
					"ROL" => [
						"ID" => (int)$r["ID"],
						"ID_INSTANCIA" => (int)$r["ID_INSTANCIA"],
						"NOMBRE" => $r["NOMBRE"],
						"DESCRIPCION" => $r["DESCRIPCION"],
						"ARCHIVADO" => (int)$r["ARCHIVADO"]
					],
					"MODULOS" => []
				];
			}, $roles);
			return true;
		}

		$ids_modulos = array_column($modulos, "ID_MODULO");

		// 3) VISTAS (filtrando archivadas solo si incluir_archivadas=0)
		$vista_where = ["ID_MODULO" => $ids_modulos];
		if (!$incluir_archivadas) { $vista_where["ARCHIVADO"] = 0; }
		if ($busqueda !== null && $busqueda !== "") {
			$like = "%".$busqueda."%";
			$vista_where["AND"] = ["OR" => ["NOMBRE[~]" => $like, "SCRIPT[~]" => $like]];
		}
		$vistas = $database->select(
			"TBL_SUPERADMIN_VISTAS",
			["ID","ID_MODULO","NOMBRE","SCRIPT","ORDEN","TIPO","NIVEL","LEFTNAV_ON","ID_TOP_GROUP","ARCHIVADO"],
			array_merge($vista_where, ["ORDER" => ["ARCHIVADO"=>"ASC","NIVEL"=>"ASC","ORDEN"=>"ASC"]])
		);
		$error_info = $database->error();
		if (!empty($error_info[2])) { $codigo_error = "BDC-000103 | ".$error_info[1]; $mensaje_error = $error_info[2]; $tipo_error = "CONSULTA SQL"; return false; }

		if (!$vistas) {
			$data = array_map(function($r){
				return [
					"ROL" => [
						"ID" => (int)$r["ID"],
						"ID_INSTANCIA" => (int)$r["ID_INSTANCIA"],
						"NOMBRE" => $r["NOMBRE"],
						"DESCRIPCION" => $r["DESCRIPCION"],
						"ARCHIVADO" => (int)$r["ARCHIVADO"]
					],
					"MODULOS" => []
				];
			}, $roles);
			return true;
		}

		// 4) PERMISOS de TODOS los roles (solo no archivados)
		$permisos = $database->select(
			"TBL_SUPERADMIN_ROLES_PERMISOS",
			["ID_ROL","ID_VISTA"],
			["ID_ROL" => $role_ids, "ARCHIVADO" => 0]
		);
		$error_info = $database->error();
		if (!empty($error_info[2])) { $codigo_error = "BDC-000104 | ".$error_info[1]; $mensaje_error = $error_info[2]; $tipo_error = "CONSULTA SQL"; return false; }

		$checked_by_role = [];
		foreach ($role_ids as $rid) { $checked_by_role[$rid] = []; }
		foreach ($permisos as $p) { $checked_by_role[(int)$p["ID_ROL"]][(int)$p["ID_VISTA"]] = true; }

		// Índices de vistas por módulo
		$vistas_by_mod = [];
		foreach ($vistas as $v) { $vistas_by_mod[$v["ID_MODULO"]][] = $v; }

		// Catálogo base de módulos
		$catalog_modulos = [];
		foreach ($modulos as $m) {
			$catalog_modulos[$m["ID_MODULO"]] = [
				"ID_MODULO"          => (int)$m["ID_MODULO"],
				"NOMBRE_MODULO"      => $m["NOMBRE_MODULO"],
				"ETIQUETA_MODULO"    => $m["ETIQUETA_MODULO"],
				"DESCRIPCION_MODULO" => $m["DESCRIPCION_MODULO"],
				"ICONO"              => $m["ICONO"],
				"ICONO_V2"           => $m["ICONO_V2"],
				"VISTAS"             => []
			];
		}

		// Armar salida por rol
		$result = [];
		foreach ($roles as $r) {
			$rid = (int)$r["ID"];

			// Si no tiene permisos, salida vacía de módulos
			if (empty($checked_by_role[$rid])) {
				$result[] = [
					"ROL" => [
						"ID" => $rid,
						"ID_INSTANCIA" => (int)$r["ID_INSTANCIA"],
						"NOMBRE" => $r["NOMBRE"],
						"DESCRIPCION" => $r["DESCRIPCION"],
						"ARCHIVADO" => (int)$r["ARCHIVADO"]
					],
					"MODULOS" => []
				];
				continue;
			}

			$mods_out = [];
			foreach ($catalog_modulos as $id_mod => $mod_base) {
				$vistas_mod = $vistas_by_mod[$id_mod] ?? [];
				$vistas_checked = [];
				foreach ($vistas_mod as $v) {
					$vid = (int)$v["ID"];
					if (isset($checked_by_role[$rid][$vid])) {
						$vistas_checked[] = [
							"ID" => $vid,
							"NOMBRE" => $v["NOMBRE"],
							"SCRIPT" => $v["SCRIPT"],
							"ORDEN" => (int)$v["ORDEN"],
							"TIPO" => $v["TIPO"],
							"NIVEL" => (int)$v["NIVEL"],
							"LEFTNAV_ON" => (int)$v["LEFTNAV_ON"],
							"ID_TOP_GROUP" => $v["ID_TOP_GROUP"],
							"ARCHIVADO" => (int)$v["ARCHIVADO"]
						];
					}
				}
				if (!empty($vistas_checked)) {
					$mod = $mod_base;
					$mod["VISTAS"] = $vistas_checked;
					$mods_out[] = $mod;
				}
			}
			usort($mods_out, function($a,$b){ return strcasecmp($a["NOMBRE_MODULO"], $b["NOMBRE_MODULO"]); });

			$result[] = [
				"ROL" => [
					"ID" => $rid,
					"ID_INSTANCIA" => (int)$r["ID_INSTANCIA"],
					"NOMBRE" => $r["NOMBRE"],
					"DESCRIPCION" => $r["DESCRIPCION"],
					"ARCHIVADO" => (int)$r["ARCHIVADO"]
				],
				"MODULOS" => $mods_out
			];
		}

		$data = $result;
		return true;
	}, true);

	// -------------------- Respuesta --------------------
	if ($respuesta && !$mensaje_error) {
		$response = [
			"response" => "success",
			"title"    => "Roles y vistas permitidas por instancia",
			"message"  => "Datos obtenidos correctamente",
			"data"     => $data
		];
		print_r(json_encode($response));
		return;
	}

	if ($respuesta_log_errores) {
		$response = [
			"response" => "error",
			"title"    => "No se pudo obtener la información",
			"message"  => "No se pudo obtener la información.<br><br><b>Contacte a su administrador o soporte y facilite el <u>número de seguimiento:</u> <span class='font-size-h4 text-dark'>".$id_error."</span></b>"
		];
	} else {
		$response = [
			"response" => "error",
			"title"    => "No se pudo obtener la información",
			"message"  => "No se pudo obtener la información.<br>CODIGO: <b>".$codigo_error."</b><br>Mensaje: <b>".$mensaje_error."</b><br><strong>Contacte a su administrador o soporte y envíe una captura del error</strong>"
		];
	}

	print_r(json_encode($response));
}, $entidad."_roles_vistas_checked_byinstancia_all");

// ================ ASIGNAR ROL A USUARIO EN INSTANCIA (Y SINCRONIZAR PERMISOS) =================
$router->map('POST', "$entidad/usuarios_roles/asignar/", function () {
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = null;
    $mensaje_error = null;
    $tipo_error = null;
    $data = [];

    $raw_body = file_get_contents('php://input');
    $json = json_decode($raw_body, true);
    if (!is_array($json)) { $json = []; }

    $id_usuario = isset($json['id_usuario']) ? (int)$json['id_usuario'] : 0;
    $id_rol = isset($json['id_rol'])     ? (int)$json['id_rol']     : 0;
    $ID_INSTANCIA = $INSTANCIA;
    if ($INSTANCIA <= 0)
    {
        $response = [
            "response" => "error",
            "title" => "Parámetros inválidos",
            "message" => "NDC-020101: id_instancia no resuelto por token/sesión"
        ];
        echo json_encode($response);
        return;
    }

    if ($id_usuario <= 0)
    {
        $response = [
            "response" => "error",
            "title" => "Parámetros inválidos",
            "message" => "NDC-020102: id_usuario requerido"
        ];
        echo json_encode($response);
        return;
    }

    if ($id_rol <= 0)
    {
        $response = [
            "response" => "error",
            "title" => "Parámetros inválidos",
            "message"  => "NDC-020103: id_rol requerido"
        ];
        echo json_encode($response);
        return;
    }


    $database->action(function ($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $id_usuario, $id_rol, &$data) {
        // 0) Instancia existe
        $inst = $database->get("TBL_SUPERADMIN_INSTANCIAS", "ID", ["ID" => $INSTANCIA]);
        if (!$inst)
        {
            $codigo_error = "NDC-020201";
            $mensaje_error = "La instancia no existe";
            $tipo_error = "VALIDACIÓN";
            return false;
        }

        // 1) Usuario pertenece a la instancia
        $tabla_usada = null;
        $tablas_memb = ["TBL_SUPERADMIN_INSTANCIAS_USUARIOS", "TBL_SUPERADMIN_INSTANCIA_USUARIO"];
        $pertenece = false;

        foreach ($tablas_memb as $t)
        {
            $pertenece = $database->has($t, [
                                                "AND" => [
                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                    "ID_USUARIO" => $id_usuario
                                                ]
                                            ]
            );
            $error_info = $database->error();

            if ($error_info[2])
            {
                if ((int)$error_info[1] === 1146) { continue; }

                $codigo_error = "BDC-020210 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            $tabla_usada = $t;
            break;
        }

        if (!$tabla_usada)
        {
            $codigo_error = "NDC-020207";
            $mensaje_error = "No se encontró tabla de membresía de instancia de usuario (probadas: " . implode(", ", $tablas_memb) . ").";
            $tipo_error = "CONFIGURACIÓN";
            return false;
        }

        if (!$pertenece)
        {
            $codigo_error = "NDC-020206";
            $mensaje_error = "El usuario no pertenece a la instancia (ID_INSTANCIA={$INSTANCIA}, ID_USUARIO={$id_usuario}) [tabla: {$tabla_usada}].";
            $tipo_error = "VALIDACIÓN";
            return false;
        }

        // 2) Usuario & Rol válidos
        $usr = $database->get("TBL_SUPERADMIN_USUARIOS", "ID", ["ID" => $id_usuario]);
        if (!$usr)
        {
            $codigo_error = "NDC-020202";
            $mensaje_error = "El usuario no existe";
            $tipo_error = "VALIDACIÓN";
            return false;
        }

        $rol = $database->get("TBL_SUPERADMIN_ROLES", ["ID", "ID_INSTANCIA"], ["ID" => $id_rol]);
        if (!$rol)
        {
            $codigo_error = "NDC-020203";
            $mensaje_error = "El rol no existe";
            $tipo_error = "VALIDACIÓN";
            return false;
        }

        if ($rol["ID_INSTANCIA"] !== $INSTANCIA)
        {
            $codigo_error = "NDC-020204";
            $mensaje_error = "El rol no pertenece a la instancia";
            $tipo_error = "VALIDACIÓN";
            return false;
        }

        // 3) Asignación de rol
        $modo = "insert";
        $fila = $database->get(
            "TBL_SUPERADMIN_USUARIOS_ROLES",
            ["ID_ROL", "ID_USUARIO", "ID_INSTANCIA", "ARCHIVADO"],
            [
                "AND" => ["ID_INSTANCIA" => $INSTANCIA, "ID_USUARIO" => $id_usuario],
                "LIMIT" => 1
            ]
        );
        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = "BDC-020301 | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        if ($fila)
        {
            $set = [
                "ID_ROL" => $id_rol,
                "ARCHIVADO" => 0
            ];

            if ((int)$fila["ID_ROL"] === $id_rol)
            {
                if ((int)$fila["ARCHIVADO"] === 1)
                {
                    $database->update("TBL_SUPERADMIN_USUARIOS_ROLES", $set, [
                                                                                "AND" => ["ID_INSTANCIA" => $INSTANCIA, "ID_USUARIO" => $id_usuario]
                                                                            ]
                    );
                    $error_info = $database->error();
                    if ($error_info[2])
                    {
                        $codigo_error = "BDC-020302 | " . $error_info[1];
                        $mensaje_error = $error_info[2];
                        $tipo_error = "CONSULTA SQL";
                        return false;
                    }
                    $modo = "reactivado";
                }
                else
                {
                    $modo = "noop";
                }
            }
            else
            {
                $database->update("TBL_SUPERADMIN_USUARIOS_ROLES", $set, [
                                                                            "AND" => ["ID_INSTANCIA" => $INSTANCIA, "ID_USUARIO" => $id_usuario]
                                                                        ]
                );
                $error_info = $database->error();
                if ($error_info[2])
                {
                    $codigo_error = "BDC-020302 | " . $error_info[1];
                    $mensaje_error = $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                }
                $modo = "update";
            }
        }
        else
        {
            $database->insert("TBL_SUPERADMIN_USUARIOS_ROLES", [
                                                                    "ID_USUARIO" => $id_usuario,
                                                                    "ID_ROL" => $id_rol,
                                                                    "ID_INSTANCIA" => $INSTANCIA,
                                                                    "ARCHIVADO" => 0
                                                                ]
            );
            $error_info = $database->error();
            if ($error_info[2])
            {
                $codigo_error = "BDC-020303 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }
            $modo = "insert";
        }

        // 4) Plantilla de vistas del rol
        $vistas_ids = $database->select("TBL_SUPERADMIN_ROLES_PERMISOS", "ID_VISTA", [
            "AND" => ["ID_ROL" => $id_rol, "ARCHIVADO" => 0]
        ]) ?: [];
        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = "BDC-020401 | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }
        $vistas_ids = array_values(array_unique(array_map('intval', $vistas_ids)));

        // 5) Mapear vistas->módulos
        $mods_por_vista = [];
        if ($vistas_ids)
        {
            $rows_vm = $database->select("TBL_SUPERADMIN_VISTAS", ["ID", "ID_MODULO"], ["ID" => $vistas_ids]) ?: [];
            $error_info = $database->error();
            if ($error_info[2])
            {
                $codigo_error = "BDC-020402 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            foreach ($rows_vm as $r)
            {
                $mods_por_vista[(int)$r["ID"]] = (int)$r["ID_MODULO"];
            }
        }

        $modulos_ids = [];
        foreach ($vistas_ids as $vv)
        {
            if (isset($mods_por_vista[$vv])) $modulos_ids[$mods_por_vista[$vv]] = true;
        }
        $modulos_ids = array_keys($modulos_ids);

        // 6) Archivar TODOS los permisos previos del usuario (sin excepciones)
        $database->update("TBL_SUPERADMIN_INSTANCIA_USUARIO_VISTA",
            [
                "ARCHIVADO" => 1
            ],
            [
                "AND" => ["ID_INSTANCIA" => $INSTANCIA, "ID_USUARIO" => $id_usuario]
            ]
        );
        $error_info = $database->error();
        if ($error_info[2])
        {
            $codigo_error = "BDC-020403 | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        $database->update("TBL_SUPERADMIN_INSTANCIA_USUARIO_MODULO",
            [
                "ACTIVO" => 0
            ],
            [
                "AND" => ["ID_INSTANCIA" => $INSTANCIA, "ID_USUARIO" => $id_usuario]
            ]
        );
        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BDC-020404 | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        // 7) Activar SOLO los permisos del rol asignado
        $ins_v = 0;
        $upd_v = 0;
        $ins_m = 0;
        $upd_m = 0;

        if ($vistas_ids && count($vistas_ids) > 0)
        {
            foreach ($vistas_ids as $vv)
            {
                $existe_vista = $database->has("TBL_SUPERADMIN_INSTANCIA_USUARIO_VISTA", [
                    "AND" => [
                        "ID_INSTANCIA" => $INSTANCIA,
                        "ID_USUARIO" => $id_usuario,
                        "ID_VISTA" => $vv
                    ]
                ]);
                $error_info = $database->error();
                if ($error_info[2])
                {
                    $codigo_error = "BDC-020405 | " . $error_info[1];
                    $mensaje_error = $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                }

                if ($existe_vista)
                {
                    $database->update("TBL_SUPERADMIN_INSTANCIA_USUARIO_VISTA",
                        [
                            "ARCHIVADO" => 0
                        ],
                        [
                            "AND" => [
                                "ID_INSTANCIA" => $INSTANCIA,
                                "ID_USUARIO" => $id_usuario,
                                "ID_VISTA" => $vv
                            ]
                        ]
                    );
                    $error_info = $database->error();
                    if ($error_info[2])
                    {
                        $codigo_error = "BDC-020405 | " . $error_info[1];
                        $mensaje_error = $error_info[2];
                        $tipo_error = "CONSULTA SQL";
                        return false;
                    }
                    $upd_v++;
                }
                else
                {
                    $database->insert("TBL_SUPERADMIN_INSTANCIA_USUARIO_VISTA", [
                        "ID_INSTANCIA" => $INSTANCIA,
                        "ID_USUARIO" => $id_usuario,
                        "ID_VISTA" => $vv,
                        "ARCHIVADO" => 0
                    ]);
                    $error_info = $database->error();
                    if ($error_info[2])
                    {
                        $codigo_error = "BDC-020405 | " . $error_info[1];
                        $mensaje_error = $error_info[2];
                        $tipo_error = "CONSULTA SQL";
                        return false;
                    }
                    $ins_v++;
                }
            }
        }

        if ($modulos_ids && count($modulos_ids) > 0)
        {
            foreach ($modulos_ids as $mm)
            {
                $existe_modulo = $database->has("TBL_SUPERADMIN_INSTANCIA_USUARIO_MODULO", [
                    "AND" => [
                        "ID_INSTANCIA" => $INSTANCIA,
                        "ID_USUARIO" => $id_usuario,
                        "ID_MODULO" => $mm
                    ]
                ]);
                $error_info = $database->error();
                if ($error_info[2])
                {
                    $codigo_error = "BDC-020406 | " . $error_info[1];
                    $mensaje_error = $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                }

                if ($existe_modulo)
                {
                    $database->update("TBL_SUPERADMIN_INSTANCIA_USUARIO_MODULO",
                        [
                            "ACTIVO" => 1
                        ],
                        [
                            "AND" => [
                                "ID_INSTANCIA" => $INSTANCIA,
                                "ID_USUARIO" => $id_usuario,
                                "ID_MODULO" => $mm
                            ]
                        ]
                    );
                    $error_info = $database->error();
                    if ($error_info[2])
                    {
                        $codigo_error = "BDC-020406 | " . $error_info[1];
                        $mensaje_error = $error_info[2];
                        $tipo_error = "CONSULTA SQL";
                        return false;
                    }
                    $upd_m++;
                }
                else
                {
                    $database->insert("TBL_SUPERADMIN_INSTANCIA_USUARIO_MODULO", [
                        "ID_INSTANCIA" => $INSTANCIA,
                        "ID_USUARIO" => $id_usuario,
                        "ID_MODULO" => $mm,
                        "ACTIVO" => 1
                    ]);
                    $error_info = $database->error();
                    if ($error_info[2])
                    {
                        $codigo_error = "BDC-020406 | " . $error_info[1];
                        $mensaje_error = $error_info[2];
                        $tipo_error = "CONSULTA SQL";
                        return false;
                    }
                    $ins_m++;
                }
            }
        }

        $data = [
                    "modo" => $modo,
                    "id_usuario" => $id_usuario,
                    "id_rol" => $id_rol,
                    "id_instancia" => $INSTANCIA,
                    "membresia_tabla_usada" => $tabla_usada,
                    "permisos" => [
                                                    "vistas_insertadas" => (int)$ins_v,
                                                    "vistas_actualizadas" => (int)$upd_v,
                                                    "modulos_insertados" => (int)$ins_m,
                                                    "modulos_actualizados" => (int)$upd_m,
                                                    "vistas_aplicadas" => (int)($ins_v + $upd_v),
                                                    "modulos_aplicados" => (int)($ins_m + $upd_m)
                                                ]
                ];
        return true;
    }, true);

    if (!$mensaje_error)
    {
        $modo = $data["modo"] ?? "insert";

        if ($modo === "noop")
        {
            $response = [
                            "response" => "success",
                            "title" => "Sin cambios",
                            "message"  => "El usuario ya tenía ese rol; se re-aplicaron los permisos del rol.",
                            "data" => $data
                        ];
        }
        elseif ($modo === "update")
        {
            $response = [
                            "response" => "success",
                            "title" => "Rol actualizado",
                            "message" => "Se actualizó el rol del usuario y se aplicaron los permisos.",
                            "data" => $data
                        ];
        }
        else
        {
            $response = [
                            "response" => "success",
                            "title" => "Asignación realizada",
                            "message" => "Rol asignado al usuario y permisos aplicados.",
                            "data" => $data
                        ];
        }
    }
    else
    {
        $response = [
                        "response" => "error",
                        "title" => "No se pudo completar la asignación",
                        "message" => "No se pudo completar la asignación.<br>CODIGO: <b>" . ($codigo_error ?? "SOP-020499") . "</b><br>Mensaje: <b>" . ($mensaje_error ?? "Error no especificado") . "</b><br><strong>Contacte a su administrador o soporte y envíe una captura del error</strong>"
                    ];
    }

    echo json_encode($response);
}, $entidad . "_usuarios_roles_asignar");

// ================ CAMBIAR PASSWORD DE USUARIO (SINCRONIZADO EN INSTANCIA) =================
$router->map('PUT', "$entidad/usuarios/cambiar_password/", function () {
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error     = null;
    $mensaje_error    = null;
    $tipo_error       = null;
    $error_info       = null;
    $filas_afectadas  = 0;
    $id_usuario       = null;

    $raw = file_get_contents('php://input');
    $json = json_decode($raw, true);
    if (!is_array($json)) { $json = []; }

    $id_usuario     = isset($json['id_usuario'])     ? $json['id_usuario'] : null;
    $nueva_password = isset($json['nueva_password']) ? $json['nueva_password'] : null;

    if (!$id_usuario && isset($json['id'])) { $id_usuario = $json['id']; }
    if (!$nueva_password && isset($json['NUEVA_PASSWORD'])) { $nueva_password = (string)$json['NUEVA_PASSWORD']; }
    if (!$nueva_password && isset($json['password'])) { $nueva_password = (string)$json['password']; }

    $respuesta = $database->action(function($database) use (&$codigo_error, &$mensaje_error, &$tipo_error, &$error_info, &$filas_afectadas, &$id_usuario, $INSTANCIA, $USUARIO, $nueva_password) {

        // -------- Validaciones iniciales
        if (!$id_usuario || $id_usuario <= 0) {
            $codigo_error  = 'NDC-0001';
            $mensaje_error = 'ID de usuario requerido.';
            $tipo_error    = 'validacion';
            return false;
        }

        if (!is_string($nueva_password) || mb_strlen($nueva_password) < 6) {
            $codigo_error  = 'NDC-0002';
            $mensaje_error = 'La nueva contraseña es requerida y debe tener al menos 6 caracteres.';
            $tipo_error    = 'validacion';
            return false;
        }

        $tiene_relacion = $database->has('TBL_SUPERADMIN_INSTANCIA_USUARIO', [
            'AND' => [
                'ID_INSTANCIA' => $INSTANCIA,
                'ID_USUARIO'   => $id_usuario
            ]
        ]);

        $error_info = $database->error();
        if (!empty($error_info[2])) {
            $codigo_error  = 'BDC-0001';
            $mensaje_error = 'Error al validar la relación instancia-usuario.';
            $tipo_error    = 'bd';
            return false;
        }

        if (!$tiene_relacion) {
            $codigo_error  = 'NDC-0003';
            $mensaje_error = 'El usuario no pertenece a la instancia actual.';
            $tipo_error    = 'validacion';
            return false;
        }

        $usuario_row = $database->get('TBL_SUPERADMIN_USUARIOS',
            ['ID',],
            ['ID' => $id_usuario]
        );
        $error_info = $database->error();
        if (!empty($error_info[2])) {
            $codigo_error  = 'BDC-0002';
            $mensaje_error = 'Error al consultar el usuario.';
            $tipo_error    = 'bd';
            return false;
        }

        if (!$usuario_row) {
            $codigo_error  = 'NDC-0004';
            $mensaje_error = 'El usuario no existe.';
            $tipo_error    = 'validacion';
            return false;
        }

        $password_hash = password_hash($nueva_password, PASSWORD_DEFAULT);
        if ($password_hash === false) {
            $codigo_error  = 'SOP-0001';
            $mensaje_error = 'No fue posible procesar la nueva contraseña.';
            $tipo_error    = 'operativo';
            return false;
        }

        $upd = $database->update('TBL_SUPERADMIN_USUARIOS',
            [
                'PASSWORD'               => $password_hash,
                'USUARIO_ACTUALIZACION'  => $USUARIO,
            ],
            [
                'ID'    => $id_usuario,
                'LIMIT' => 1
            ]
        );

        $error_info = $database->error();
        if (!empty($error_info[2])) {
            $codigo_error  = 'BDC-0003';
            $mensaje_error = 'Error al actualizar la contraseña.';
            $tipo_error    = 'bd';
            return false;
        }

        $filas_afectadas = method_exists($upd, 'rowCount') ? (int)$upd->rowCount() : 0;
        if ($filas_afectadas <= 0) {
            $codigo_error  = 'NDC-0006';
            $mensaje_error = 'No se realizaron cambios en la contraseña.';
            $tipo_error    = 'validacion';
            return false;
        }

        return true;
    }, true);

    if ($respuesta === true && !$mensaje_error) {
        echo json_encode([
            'response' => 'success',
            'title'    => 'Contraseña actualizada',
            'message'  => 'La contraseña del usuario se actualizó correctamente.',
            'data'     => [
                'id_usuario'      => $id_usuario,
                'filas_afectadas' => $filas_afectadas
            ]
        ]);
        return;
    }

    echo json_encode([
        'response' => 'error',
        'title'    => 'No se pudo actualizar la contraseña',
        'message'  => $mensaje_error ?: 'Ocurrió un problema al actualizar la contraseña.',
        'data'     => [
            'codigo_error' => $codigo_error ?: 'SOP-9999',
            'tipo_error'   => $tipo_error   ?: 'operativo'
        ]
    ]);
}, $entidad . "_usuarios_cambiar_password");

// ================ GET VISTA DE INICIO DE UN USUARIO =================
$router->map('GET', "$entidad/usuarios/vista-inicio/", function(){
	global $database, $INSTANCIA, $USUARIO;

	$codigo_error = null;
	$mensaje_error = null;
	$tipo_error = null;

	$id_usuario = $_REQUEST["id_usuario"];

	$respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, $id_usuario, &$vista)
	{
		if(!$id_usuario)
		{
			$codigo_error = "ERR-000000000 | Falta parámetro id_usuario";
			$mensaje_error = "El endpoint requiere el parámetro id_usuario";
			$tipo_error = "VALIDACIÓN DE PARÁMETROS";
			return false;
		}

		$vista = $database->get("TBL_SUPERADMIN_USUARIO_VISTA_INICIO",
								[
									"[>]TBL_SUPERADMIN_VISTAS" => ["ID_VISTA" => "ID"],
									"[>]TBL_SUPERADMIN_MODULOS" => ["TBL_SUPERADMIN_VISTAS.ID_MODULO" => "ID"]
								],
								[
									"TBL_SUPERADMIN_VISTAS.ID",
									"TBL_SUPERADMIN_VISTAS.NOMBRE",
									"TBL_SUPERADMIN_VISTAS.SCRIPT(RUTA)",
									"TBL_SUPERADMIN_MODULOS.NOMBRE(MODULO)"
								],
								[
									"AND" => [
										"TBL_SUPERADMIN_USUARIO_VISTA_INICIO.ID_INSTANCIA" => $INSTANCIA,
										"TBL_SUPERADMIN_USUARIO_VISTA_INICIO.ID_USUARIO" => $id_usuario,
										"TBL_SUPERADMIN_USUARIO_VISTA_INICIO.ARCHIVADO" => 0,
										"TBL_SUPERADMIN_VISTAS.ARCHIVADO" => 0
									]
								]
		);

		$error_info = $database->error();
		if($error_info[2])
		{
			$codigo_error = "BD-000000000 | ".$error_info[1];
			$mensaje_error = $error_info[2];
			$tipo_error = "CONSULTA SQL";
			return false;
		}

		return true;
	}, true);

	if(!$mensaje_error)
	{
		$response = [
						"response" => "success",
						"title" => "¡Datos obtenidos correctamente!",
						"message" => "Se ha obtenido la vista de inicio",
						"vista" => $vista
					];
	}
	else
	{
		$respuesta_log_errores = $database->action(function($database)use(&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO)
		{
			$database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
								[
									"ID_INSTANCIA" => $INSTANCIA,
									"TIPO" => $tipo_error,
									"CODIGO" => $codigo_error,
									"DESCRIPCION" => $mensaje_error,
									"RUTA_SERVICIO" => "GET::/usuarios/vista-inicio/",
									"UBICACION_ARCHIVO" => "administrador.php",
									"USUARIO_INCIDENCIA" => $USUARIO
								]
			);

			$error_info = $database->error();
			if ($error_info[2])
			{
				$codigo_error = $error_info[1];
				$mensaje_error = $error_info[2];
				return false;
			}

			$id_error = $database->id();
			return true;
		},true);

		if($respuesta_log_errores)
		{
			$response = [
							"response" => "error",
							"title" =>  "No se pudo obtener la información",
							"message" => "No se pudo obtener la información <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
						];
		}
		else
		{
			$response = [
							"response" => "error",
							"title" => "No se pudo obtener la información",
							"message" => "No se pudo obtener la información. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
						];
		}
	}

	print_r(json_encode($response));
}, $entidad."_get_usuario_vista_inicio");

// ================ GUARDAR VISTA DE INICIO DE UN USUARIO =================
$router->map('POST', "$entidad/usuarios/vista-inicio/guardar/", function(){
	global $database, $INSTANCIA, $USUARIO;

	$codigo_error = null;
	$mensaje_error = null;
	$tipo_error = null;

	$json_objeto = file_get_contents("php://input");
	$vista_inicio = json_decode($json_objeto, true);

	$respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$vista_inicio, &$other_returns)
	{
		$id_usuario = $vista_inicio["id_usuario"];
		$id_vista = $vista_inicio["id_vista"];

		if(!$id_usuario)
		{
			$codigo_error = "ERR-000000000 | Falta id_usuario";
			$mensaje_error = "Se requiere el campo id_usuario";
			$tipo_error = "VALIDACIÓN DE PARÁMETROS";
			return false;
		}

		$existe_activo = $database->get("TBL_SUPERADMIN_USUARIO_VISTA_INICIO",
									"ID",
									[
										"ID_INSTANCIA" => $INSTANCIA,
										"ID_USUARIO" => $id_usuario,
										"ARCHIVADO" => 0
									]
		);

		$existe_archivado = $database->get("TBL_SUPERADMIN_USUARIO_VISTA_INICIO",
									"ID",
									[
										"ID_INSTANCIA" => $INSTANCIA,
										"ID_USUARIO" => $id_usuario,
										"ARCHIVADO" => 1
									]
		);

		if(!$id_vista || $id_vista === "" || $id_vista === "null")
		{
			if($existe_activo)
			{
				$data_update = $database->update("TBL_SUPERADMIN_USUARIO_VISTA_INICIO",
													[
														"ARCHIVADO" => 1
													],
													[
														"ID" => $existe_activo
													]
				);

				$error_info = $database->error();
				if($error_info[2])
				{
					$codigo_error = "BD-000000000 | ". $error_info[1];
					$mensaje_error = $error_info[2];
					$tipo_error = "CONSULTA SQL";
					$other_returns["query"] = $database->last();
					return false;
				}

				$other_returns["count"] = $data_update->rowCount();
				$other_returns["accion"] = "removido";
			}
			else
			{
				$other_returns["count"] = 0;
				$other_returns["accion"] = "sin_cambios";
			}

			$other_returns["id_usuario"] = $id_usuario;
			$other_returns["id_vista"] = null;

			return true;
		}

		if($existe_activo)
		{
			$data_update = $database->update("TBL_SUPERADMIN_USUARIO_VISTA_INICIO",
												[
													"ID_VISTA" => $id_vista
												],
												[
													"ID" => $existe_activo
												]
			);

			$error_info = $database->error();
			if($error_info[2])
			{
				$codigo_error = "BD-000000000 | ". $error_info[1];
				$mensaje_error = $error_info[2];
				$tipo_error = "CONSULTA SQL";
				$other_returns["query"] = $database->last();
				return false;
			}

			$other_returns["count"] = $data_update->rowCount();
			$other_returns["accion"] = "actualizado";
		}
		else if($existe_archivado)
		{
			$data_update = $database->update("TBL_SUPERADMIN_USUARIO_VISTA_INICIO",
												[
													"ID_VISTA" => $id_vista,
													"ARCHIVADO" => 0
												],
												[
													"ID" => $existe_archivado
												]
			);

			$error_info = $database->error();
			if($error_info[2])
			{
				$codigo_error = "BD-000000000 | ". $error_info[1];
				$mensaje_error = $error_info[2];
				$tipo_error = "CONSULTA SQL";
				$other_returns["query"] = $database->last();
				return false;
			}

			$other_returns["count"] = $data_update->rowCount();
			$other_returns["accion"] = "reactivado";
		}
		else
		{
			$data_insert = $database->insert("TBL_SUPERADMIN_USUARIO_VISTA_INICIO",
												[
													"ID_INSTANCIA" => $INSTANCIA,
													"ID_USUARIO" => $id_usuario,
													"ID_VISTA" => $id_vista,
													"ARCHIVADO" => 0
												]
			);

			$error_info = $database->error();
			if($error_info[2])
			{
				$codigo_error = "BD-000000000 | " . $error_info[1];
				$mensaje_error = $error_info[2];
				$tipo_error = "CONSULTA SQL";
				$other_returns["query"] = $database->last();
				return false;
			}

			$other_returns["count"] = $data_insert->rowCount();
			$other_returns["accion"] = "creado";
		}

		$other_returns["id_usuario"] = $id_usuario;
		$other_returns["id_vista"] = $id_vista;

		return true;
	}, true);

	if(!$mensaje_error)
	{
		$response = [
						"response" => "success",
						"title" => "¡Vista de inicio guardada correctamente!",
						"message" => "Se ha " . $other_returns["accion"] . " la vista de inicio del usuario",
						"data" => $other_returns
					];
	}
	else
	{
		$respuesta_log_errores = $database->action(function($database)use(&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO)
		{
			$database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
								[
									"ID_INSTANCIA" => $INSTANCIA,
									"TIPO" => $tipo_error,
									"CODIGO" => $codigo_error,
									"DESCRIPCION" => $mensaje_error,
									"RUTA_SERVICIO" => "POST::/usuarios/vista-inicio/guardar/",
									"UBICACION_ARCHIVO" => "administrador.php",
									"USUARIO_INCIDENCIA" => $USUARIO
								]
			);

			$error_info = $database->error();
			if ($error_info[2])
			{
				$codigo_error = $error_info[1];
				$mensaje_error = $error_info[2];
				return false;
			}

			$id_error = $database->id();
			return true;
		},true);

		if($respuesta_log_errores)
		{
			$response = [
							"response" => "error",
							"title" =>  "No se pudo guardar la información",
							"message" => "No se pudo guardar la información <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
						];
		}
		else
		{
			$response = [
							"response" => "error",
							"title" => "No se pudo guardar la información",
							"message" => "No se pudo guardar la información. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
						];
		}
	}

	print_r(json_encode($response));
}, $entidad."_post_usuario_vista_inicio_guardar");

// ================ GET VISTAS DISPONIBLES PARA UN USUARIO EN UNA INSTANCIA =================
$router->map('GET', "$entidad/usuarios/vistas-disponibles/", function(){
	global $database, $INSTANCIA, $USUARIO;

	$codigo_error = null;
	$mensaje_error = null;
	$tipo_error = null;

	$id_usuario = $_REQUEST["id_usuario"];

	$respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, $id_usuario, &$vistas)
	{
		if(!$id_usuario)
		{
			$codigo_error = "ERR-000000000 | Falta parámetro id_usuario";
			$mensaje_error = "El endpoint requiere el parámetro id_usuario";
			$tipo_error = "VALIDACIÓN DE PARÁMETROS";
			return false;
		}

		$vistas = $database->select("TBL_SUPERADMIN_INSTANCIA_USUARIO_VISTA",
									[
										"[>]TBL_SUPERADMIN_VISTAS" => ["ID_VISTA" => "ID"],
										"[>]TBL_SUPERADMIN_MODULOS" => ["TBL_SUPERADMIN_VISTAS.ID_MODULO" => "ID"]
									],
									[
										"TBL_SUPERADMIN_VISTAS.ID",
										"TBL_SUPERADMIN_VISTAS.NOMBRE",
										"TBL_SUPERADMIN_VISTAS.SCRIPT(RUTA)",
										"TBL_SUPERADMIN_MODULOS.NOMBRE(MODULO)"
									],
									[
										"AND" => [
											"TBL_SUPERADMIN_INSTANCIA_USUARIO_VISTA.ID_INSTANCIA" => $INSTANCIA,
											"TBL_SUPERADMIN_INSTANCIA_USUARIO_VISTA.ID_USUARIO" => $id_usuario,
											"TBL_SUPERADMIN_VISTAS.ARCHIVADO" => 0
										],
										"ORDER" => [
											"TBL_SUPERADMIN_MODULOS.NOMBRE" => "ASC",
											"TBL_SUPERADMIN_VISTAS.NOMBRE" => "ASC"
										]
									]
		);

		$error_info = $database->error();
		if($error_info[2])
		{
			$codigo_error = "BD-000000000 | ".$error_info[1];
			$mensaje_error = $error_info[2];
			$tipo_error = "CONSULTA SQL";
			return false;
		}

		return true;
	}, true);

	if(!$mensaje_error)
	{
		$response = [
						"response" => "success",
						"title" => "¡Datos obtenidos correctamente!",
						"message" => "Se han obtenido las vistas disponibles",
						"total" => count($vistas),
						"data" => $vistas
					];
	}
	else
	{
		$respuesta_log_errores = $database->action(function($database)use(&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO)
		{
			$database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
								[
									"ID_INSTANCIA" => $INSTANCIA,
									"TIPO" => $tipo_error,
									"CODIGO" => $codigo_error,
									"DESCRIPCION" => $mensaje_error,
									"RUTA_SERVICIO" => "GET::/usuarios/vistas-disponibles/",
									"UBICACION_ARCHIVO" => "administrador.php",
									"USUARIO_INCIDENCIA" => $USUARIO
								]
			);

			$error_info = $database->error();
			if ($error_info[2])
			{
				$codigo_error = $error_info[1];
				$mensaje_error = $error_info[2];
				return false;
			}

			$id_error = $database->id();
			return true;
		},true);

		if($respuesta_log_errores)
		{
			$response = [
							"response" => "error",
							"title" =>  "No se pudo obtener la información",
							"message" => "No se pudo obtener la información <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
						];
		}
		else
		{
			$response = [
							"response" => "error",
							"title" => "No se pudo obtener la información",
							"message" => "No se pudo obtener la información. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
						];
		}
	}

	print_r(json_encode($response));
}, $entidad."_get_usuario_vistas_disponibles");

// ================ GET VISTA DE INICIO DE LA INSTANCIA =================
$router->map('GET', "$entidad/instancia/vista-inicio/", function(){
	global $database, $INSTANCIA, $USUARIO;

	$codigo_error = null;
	$mensaje_error = null;
	$tipo_error = null;

	$respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$vista)
	{
		$vista = $database->get("TBL_SUPERADMIN_INSTANCIA_VISTA_INICIO",
								[
									"[>]TBL_SUPERADMIN_VISTAS" => ["ID_VISTA" => "ID"],
									"[>]TBL_SUPERADMIN_MODULOS" => ["TBL_SUPERADMIN_VISTAS.ID_MODULO" => "ID"]
								],
								[
									"TBL_SUPERADMIN_VISTAS.ID",
									"TBL_SUPERADMIN_VISTAS.NOMBRE",
									"TBL_SUPERADMIN_VISTAS.SCRIPT(RUTA)",
									"TBL_SUPERADMIN_MODULOS.NOMBRE(MODULO)"
								],
								[
									"AND" => [
										"TBL_SUPERADMIN_INSTANCIA_VISTA_INICIO.ID_INSTANCIA" => $INSTANCIA,
										"TBL_SUPERADMIN_INSTANCIA_VISTA_INICIO.ARCHIVADO" => 0,
										"TBL_SUPERADMIN_VISTAS.ARCHIVADO" => 0
									]
								]
		);

		$error_info = $database->error();
		if($error_info[2])
		{
			$codigo_error = "BD-000000000 | ".$error_info[1];
			$mensaje_error = $error_info[2];
			$tipo_error = "CONSULTA SQL";
			return false;
		}

		return true;
	}, true);

	if(!$mensaje_error)
	{
		$response = [
						"response" => "success",
						"title" => "¡Datos obtenidos correctamente!",
						"message" => "Se ha obtenido la vista de inicio",
						"vista" => $vista
					];
	}
	else
	{
		$respuesta_log_errores = $database->action(function($database)use(&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO)
		{
			$database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
								[
									"ID_INSTANCIA" => $INSTANCIA,
									"TIPO" => $tipo_error,
									"CODIGO" => $codigo_error,
									"DESCRIPCION" => $mensaje_error,
									"RUTA_SERVICIO" => "GET::/instancia/vista-inicio/",
									"UBICACION_ARCHIVO" => "administrador.php",
									"USUARIO_INCIDENCIA" => $USUARIO
								]
			);

			$error_info = $database->error();
			if ($error_info[2])
			{
				$codigo_error = $error_info[1];
				$mensaje_error = $error_info[2];
				return false;
			}

			$id_error = $database->id();
			return true;
		},true);

		if($respuesta_log_errores)
		{
			$response = [
							"response" => "error",
							"title" =>  "No se pudo obtener la información",
							"message" => "No se pudo obtener la información <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
						];
		}
		else
		{
			$response = [
							"response" => "error",
							"title" => "No se pudo obtener la información",
							"message" => "No se pudo obtener la información. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
						];
		}
	}

	print_r(json_encode($response));
}, $entidad."_get_instancia_vista_inicio");

// ================ GUARDAR VISTA DE INICIO DE LA INSTANCIA =================
$router->map('POST', "$entidad/instancia/vista-inicio/guardar/", function(){
	global $database, $INSTANCIA, $USUARIO;

	$codigo_error = null;
	$mensaje_error = null;
	$tipo_error = null;

	$json_objeto = file_get_contents("php://input");
	$vista_inicio = json_decode($json_objeto, true);

	$respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$vista_inicio, &$other_returns)
	{
		$id_vista = $vista_inicio["id_vista"];

		$existe_activo = $database->get("TBL_SUPERADMIN_INSTANCIA_VISTA_INICIO",
									"ID",
									[
										"ID_INSTANCIA" => $INSTANCIA,
										"ARCHIVADO" => 0
									]
		);

		$existe_archivado = $database->get("TBL_SUPERADMIN_INSTANCIA_VISTA_INICIO",
									"ID",
									[
										"ID_INSTANCIA" => $INSTANCIA,
										"ARCHIVADO" => 1
									]
		);

		if(!$id_vista || $id_vista === "" || $id_vista === "null")
		{
			if($existe_activo)
			{
				$data_update = $database->update("TBL_SUPERADMIN_INSTANCIA_VISTA_INICIO",
													[
														"ARCHIVADO" => 1,
														"USUARIO_ACTUALIZACION" => $USUARIO
													],
													[
														"ID" => $existe_activo
													]
				);

				$error_info = $database->error();
				if($error_info[2])
				{
					$codigo_error = "BD-000000000 | ". $error_info[1];
					$mensaje_error = $error_info[2];
					$tipo_error = "CONSULTA SQL";
					$other_returns["query"] = $database->last();
					return false;
				}

				$other_returns["count"] = $data_update->rowCount();
				$other_returns["accion"] = "removido";
			}
			else
			{
				$other_returns["count"] = 0;
				$other_returns["accion"] = "sin_cambios";
			}

			$other_returns["id_instancia"] = $INSTANCIA;
			$other_returns["id_vista"] = null;

			return true;
		}

		if($existe_activo)
		{
			$data_update = $database->update("TBL_SUPERADMIN_INSTANCIA_VISTA_INICIO",
												[
													"ID_VISTA" => $id_vista,
													"ARCHIVADO" => 0,
													"USUARIO_ACTUALIZACION" => $USUARIO
												],
												[
													"ID" => $existe_activo
												]
			);

			$error_info = $database->error();
			if($error_info[2])
			{
				$codigo_error = "BD-000000000 | ". $error_info[1];
				$mensaje_error = $error_info[2];
				$tipo_error = "CONSULTA SQL";
				$other_returns["query"] = $database->last();
				return false;
			}

			$other_returns["count"] = $data_update->rowCount();
			$other_returns["accion"] = "actualizado";
		}
		else if($existe_archivado)
		{
			$data_update = $database->update("TBL_SUPERADMIN_INSTANCIA_VISTA_INICIO",
												[
													"ID_VISTA" => $id_vista,
													"ARCHIVADO" => 0,
													"USUARIO_ACTUALIZACION" => $USUARIO
												],
												[
													"ID" => $existe_archivado
												]
			);

			$error_info = $database->error();
			if($error_info[2])
			{
				$codigo_error = "BD-000000000 | ". $error_info[1];
				$mensaje_error = $error_info[2];
				$tipo_error = "CONSULTA SQL";
				$other_returns["query"] = $database->last();
				return false;
			}

			$other_returns["count"] = $data_update->rowCount();
			$other_returns["accion"] = "reactivado";
		}
		else
		{
			$data_insert = $database->insert("TBL_SUPERADMIN_INSTANCIA_VISTA_INICIO",
												[
													"ID_INSTANCIA" => $INSTANCIA,
													"ID_VISTA" => $id_vista,
													"ARCHIVADO" => 0,
													"USUARIO_CREACION" => $USUARIO
												]
			);

			$error_info = $database->error();
			if($error_info[2])
			{
				$codigo_error = "BD-000000000 | " . $error_info[1];
				$mensaje_error = $error_info[2];
				$tipo_error = "CONSULTA SQL";
				$other_returns["query"] = $database->last();
				return false;
			}

			$other_returns["count"] = $data_insert->rowCount();
			$other_returns["accion"] = "creado";
		}

		$other_returns["id_instancia"] = $INSTANCIA;
		$other_returns["id_vista"] = $id_vista;

		return true;
	}, true);

	if(!$mensaje_error)
	{
		$response = [
						"response" => "success",
						"title" => "¡Vista de inicio guardada correctamente!",
						"message" => "Se ha " . $other_returns["accion"] . " la vista de inicio de la instancia",
						"data" => $other_returns
					];
	}
	else
	{
		$respuesta_log_errores = $database->action(function($database)use(&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO)
		{
			$database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
								[
									"ID_INSTANCIA" => $INSTANCIA,
									"TIPO" => $tipo_error,
									"CODIGO" => $codigo_error,
									"DESCRIPCION" => $mensaje_error,
									"RUTA_SERVICIO" => "POST::/instancia/vista-inicio/guardar/",
									"UBICACION_ARCHIVO" => "administrador.php",
									"USUARIO_INCIDENCIA" => $USUARIO
								]
			);

			$error_info = $database->error();
			if ($error_info[2])
			{
				$codigo_error = $error_info[1];
				$mensaje_error = $error_info[2];
				return false;
			}

			$id_error = $database->id();
			return true;
		},true);

		if($respuesta_log_errores)
		{
			$response = [
							"response" => "error",
							"title" =>  "No se pudo guardar la información",
							"message" => "No se pudo guardar la información <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
						];
		}
		else
		{
			$response = [
							"response" => "error",
							"title" => "No se pudo guardar la información",
							"message" => "No se pudo guardar la información. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
						];
		}
	}

	print_r(json_encode($response));
}, $entidad."_post_instancia_vista_inicio_guardar");

// ================ GET TODAS LAS VISTAS DE LA INSTANCIA =================
$router->map('GET', "$entidad/instancia/vistas-todas/", function(){
	global $database, $INSTANCIA, $USUARIO;

	$codigo_error = null;
	$mensaje_error = null;
	$tipo_error = null;

	$respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$vistas)
	{
		$vistas = $database->select("TBL_SUPERADMIN_VISTAS",
									[
										"[>]TBL_SUPERADMIN_MODULOS" => ["ID_MODULO" => "ID"],
										"[>]TBL_SUPERADMIN_INSTANCIA_MODULO" => ["ID_MODULO" => "ID_MODULO"]
									],
									[
										"TBL_SUPERADMIN_VISTAS.ID",
										"TBL_SUPERADMIN_VISTAS.NOMBRE",
										"TBL_SUPERADMIN_VISTAS.SCRIPT(RUTA)",
										"TBL_SUPERADMIN_MODULOS.NOMBRE(MODULO)"
									],
									[
										"AND" => [
											"TBL_SUPERADMIN_INSTANCIA_MODULO.ID_INSTANCIA" => $INSTANCIA,
											"TBL_SUPERADMIN_INSTANCIA_MODULO.ARCHIVADO" => 0,
											"TBL_SUPERADMIN_VISTAS.ARCHIVADO" => 0
										],
										"ORDER" => [
											"TBL_SUPERADMIN_MODULOS.NOMBRE" => "ASC",
											"TBL_SUPERADMIN_VISTAS.NOMBRE" => "ASC"
										]
									]
		);

		$error_info = $database->error();
		if($error_info[2])
		{
			$codigo_error = "BD-000000000 | ".$error_info[1];
			$mensaje_error = $error_info[2];
			$tipo_error = "CONSULTA SQL";
			return false;
		}

		return true;
	}, true);

	if(!$mensaje_error)
	{
		$response = [
						"response" => "success",
						"title" => "¡Datos obtenidos correctamente!",
						"message" => "Se han obtenido todas las vistas de la instancia",
						"total" => count($vistas),
						"data" => $vistas
					];
	}
	else
	{
		$respuesta_log_errores = $database->action(function($database)use(&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $INSTANCIA, $USUARIO)
		{
			$database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
								[
									"ID_INSTANCIA" => $INSTANCIA,
									"TIPO" => $tipo_error,
									"CODIGO" => $codigo_error,
									"DESCRIPCION" => $mensaje_error,
									"RUTA_SERVICIO" => "GET::/instancia/vistas-todas/",
									"UBICACION_ARCHIVO" => "administrador.php",
									"USUARIO_INCIDENCIA" => $USUARIO
								]
			);

			$error_info = $database->error();
			if ($error_info[2])
			{
				$codigo_error = $error_info[1];
				$mensaje_error = $error_info[2];
				return false;
			}

			$id_error = $database->id();
			return true;
		},true);

		if($respuesta_log_errores)
		{
			$response = [
							"response" => "error",
							"title" =>  "No se pudo obtener la información",
							"message" => "No se pudo obtener la información <br><br> <b> Contacte a su administrador o soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
						];
		}
		else
		{
			$response = [
							"response" => "error",
							"title" => "No se pudo obtener la información",
							"message" => "No se pudo obtener la información. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador o soporte y envie una captura del error </strong>"
						];
		}
	}

	print_r(json_encode($response));
}, $entidad."_get_instancia_vistas_todas");
?>