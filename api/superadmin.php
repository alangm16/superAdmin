<?php

// =============== RUTA DE SERVICIOS ==================

$entidad = "private/superadmin";



// ================ GET ALL CLIENTES ================= 
	$getall_clientes = new GetDBOperation("TBL_SUPERADMIN_CLIENTES");
	$getall_clientes->columns = ["ID", "NOMBRE"];
	$router->map( 'GET', "$entidad/clientes/", function(){
		global $getall_clientes;
		$response = $getall_clientes->execute();
		print_r(json_encode($response));
	}, $entidad."_get_all_clientes");

// ================ GET SINGLE CLIENTES ================= 
	$get_single_clientes = new GetByDBOperation("TBL_SUPERADMIN_CLIENTES");
	$get_single_clientes->columns = ["NOMBRE"];
	$get_single_clientes->where = ["ID" => $_REQUEST["id_cliente"]];
	$router->map( 'GET', "$entidad/cliente/", function(){
		global $get_single_clientes;
		$response = $get_single_clientes->execute();
		print_r(json_encode($response));
	}, $entidad."_get_single_clientes");

// =============== INSERT CLIENTE ==================
	
	$superadmin_insert_cliente = new InsertDBOperation("TBL_SUPERADMIN_CLIENTES",["NOMBRE"]);
	$superadmin_insert_cliente->add_external_value("USUARIO_CREACION", $USUARIO);
	
	$router->map("POST","$entidad/cliente/",function() { 

		global $superadmin_insert_cliente, $database;

		$json =	file_get_contents("php://input"); 
		$cliente =	json_decode($json); 

		if($database->has("TBL_SUPERADMIN_CLIENTES",["NOMBRE"=>$cliente->NOMBRE])){
			$response = ["response"=>"error", "message"=>"Existe un cliente con el mismo nombre"];
			print_r(json_encode($response));
			die();
		}

		$response = $superadmin_insert_cliente->execute();
		print_r(json_encode($response));

	}, $entidad."_superadmin_insert_cliente");


// =============== INSERT MODULO ==================
	
	$superadmin_insert_modulo = new InsertDBOperation("TBL_SUPERADMIN_MODULOS",["NOMBRE","KEY","ICONO_V2","ETIQUETA","DESCRIPCION","ORDEN"]);
	$superadmin_insert_modulo->add_external_value("USUARIO_CREACION", $USUARIO);
	
	$router->map("POST","$entidad/modulo/",function() { 

		global $superadmin_insert_modulo, $database;

		$json =	file_get_contents("php://input"); 
		$modulo =	json_decode($json); 

		$response = $superadmin_insert_modulo->execute();
		print_r(json_encode($response));

	}, $entidad."_superadmin_insert_modulo");

// =============== INSERT MODULO Y ASIGNAR A INSTANCIA ==================
	
	$router->map("POST","$entidad/modulo/asignar_instancia/",function() { 

		global $database, $INSTANCIA, $USUARIO;

		$json =	file_get_contents("php://input"); 
		$modulo =	json_decode($json); 

		// Obtener el id_instancia de los datos o usar el global
		$id_instancia = $modulo->id_instancia ?? $INSTANCIA;

		// Insertar el módulo
		$data_insert = $database->insert("TBL_SUPERADMIN_MODULOS", [
			"NOMBRE" => $modulo->NOMBRE,
			"KEY" => $modulo->KEY,
			"ICONO_V2" => $modulo->ICONO_V2 ?? null,
			"ETIQUETA" => $modulo->ETIQUETA ?? null,
			"DESCRIPCION" => $modulo->DESCRIPCION ?? null,
			"ORDEN" => $modulo->ORDEN ?? null,
			"USUARIO_CREACION" => $USUARIO
		]);

		if ($database->error()[2]) {
			$response = [
				"response" => "error", 
				"message" => "MySQL Error: " . $database->error()[2],
				"query" => $database->last(),
			];
			print_r(json_encode($response));
			die();
		}

		$id_modulo = $database->id();
		
		// Crear la relación instancia-módulo
		$database->insert("TBL_SUPERADMIN_INSTANCIA_MODULO", [
			"ID_INSTANCIA" => $id_instancia,
			"ID_MODULO" => $id_modulo,
			"USUARIO_CREACION" => $USUARIO
		]);

		if ($database->error()[2]) {
			$response = [
				"response" => "error", 
				"message" => "Error al asignar módulo a la instancia: " . $database->error()[2],
				"query" => $database->last(),
			];
			print_r(json_encode($response));
			die();
		}

		$response = [
			"response" => "success", 
			"message" => "Módulo creado y asignado a la instancia correctamente",
			"id" => $id_modulo
		];
		
		print_r(json_encode($response));

	}, $entidad."_superadmin_insert_modulo_asignar_instancia");

// =============== UPDATE MODULO Y ASIGNAR A INSTANCIA ==================
	
	$router->map("PUT","$entidad/modulo/asignar_instancia/",function() { 

		global $database, $INSTANCIA, $USUARIO;

		$json =	file_get_contents("php://input"); 
		$modulo =	json_decode($json); 

		// Obtener el id_instancia de los datos o usar el global
		$id_instancia = $modulo->id_instancia ?? $INSTANCIA;

		// Validar que el módulo existe
		if(!$database->has("TBL_SUPERADMIN_MODULOS",["ID"=>$modulo->ID])){
			$response = ["response"=>"error", "message"=>"El módulo especificado no existe"];
			print_r(json_encode($response));
			die();
		}



		// Validar que el módulo está asignado a la instancia actual
		if(!$database->has("TBL_SUPERADMIN_INSTANCIA_MODULO",["ID_INSTANCIA"=>$id_instancia,"ID_MODULO"=>$modulo->ID])){
			$response = ["response"=>"error", "message"=>"El módulo no está asignado a esta instancia"];
			print_r(json_encode($response));
			die();
		}

		// Actualizar el módulo
		$data_update = $database->update("TBL_SUPERADMIN_MODULOS", [
			"NOMBRE" => $modulo->NOMBRE,
			"KEY" => $modulo->KEY,
			"ICONO_V2" => $modulo->ICONO_V2 ?? null,
			"ETIQUETA" => $modulo->ETIQUETA ?? null,
			"DESCRIPCION" => $modulo->DESCRIPCION ?? null,
			"ORDEN" => $modulo->ORDEN ?? null,
			"USUARIO_ACTUALIZACION" => $USUARIO
		], ["ID" => $modulo->ID]);

		if ($database->error()[2]) {
			$response = [
				"response" => "error", 
				"message" => "MySQL Error: " . $database->error()[2],
				"query" => $database->last(),
			];
			print_r(json_encode($response));
			die();
		}

		$response = [
			"response" => "success", 
			"message" => "Módulo actualizado correctamente",
			"id" => $modulo->ID
		];
		
		print_r(json_encode($response));

	}, $entidad."_superadmin_update_modulo_asignar_instancia");

// ================ BUSCAR MODULOS DISPONIBLES =================
	$router->map( 'GET', "$entidad/modulos/disponibles/", function(){
		global $database, $INSTANCIA;

		$busqueda = $_REQUEST["busqueda"] ?? '';
		$id_instancia = $_REQUEST["id_instancia"] ?? $INSTANCIA;
		
		$response = array("response"=>"success"); 
		
		if (strlen($busqueda) < 2) {
			$response["data"] = [];
			print_r(json_encode($response));
			return;
		}
		
		// Obtener módulos que coincidan con la búsqueda
		$modulos = $database->select(
			"TBL_SUPERADMIN_MODULOS",
			["ID", "NOMBRE", "KEY", "DESCRIPCION", "ETIQUETA", "ICONO_V2", "ORDEN", "USUARIO_CREACION", "FECHA_CREACION"],
			[
				"OR" => [
					"NOMBRE[~]" => $busqueda,
					"KEY[~]" => $busqueda,
					"DESCRIPCION[~]" => $busqueda,
					"ETIQUETA[~]" => $busqueda,
					"USUARIO_CREACION[~]" => $busqueda
				],
				"ORDER" => ["NOMBRE" => "ASC"]
			]
		);
		
		// Filtrar módulos que ya están conectados a esta instancia
		$modulos_disponibles = [];
		foreach ($modulos as $modulo) {
			$ya_conectado = $database->has("TBL_SUPERADMIN_INSTANCIA_MODULO", [
				"ID_INSTANCIA" => $id_instancia,
				"ID_MODULO" => $modulo["ID"]
			]);
			
			if (!$ya_conectado) {
				$modulos_disponibles[] = $modulo;
			}
		}
		
		$response["data"] = $modulos_disponibles;
		print_r(json_encode($response));
		
	}, $entidad."_buscar_modulos_disponibles");

// ================ CONECTAR MODULO A INSTANCIA =================
	$router->map( 'POST', "$entidad/instancia/conectar_modulo/", function(){
		global $database, $USUARIO;

		$json = file_get_contents("php://input"); 
		$data = json_decode($json, true);
		
		$id_instancia = $data["ID_INSTANCIA"] ?? null;
		$id_modulo = $data["ID_MODULO"] ?? null;
		
		$response = array("response"=>"error", "message"=>"Datos incompletos");
		
		if (!$id_instancia || !$id_modulo) {
			print_r(json_encode($response));
			return;
		}
		
		// Verificar que el módulo existe
		if (!$database->has("TBL_SUPERADMIN_MODULOS", ["ID" => $id_modulo])) {
			$response["message"] = "El módulo especificado no existe";
			print_r(json_encode($response));
			return;
		}
		
		// Verificar que la instancia existe
		if (!$database->has("TBL_SUPERADMIN_INSTANCIAS", ["ID" => $id_instancia])) {
			$response["message"] = "La instancia especificada no existe";
			print_r(json_encode($response));
			return;
		}
		
		// Verificar que no esté ya conectado
		if ($database->has("TBL_SUPERADMIN_INSTANCIA_MODULO", [
			"ID_INSTANCIA" => $id_instancia,
			"ID_MODULO" => $id_modulo
		])) {
			$response["message"] = "El módulo ya está conectado a esta instancia";
			print_r(json_encode($response));
			return;
		}
		
		// Conectar el módulo a la instancia
		$database->insert("TBL_SUPERADMIN_INSTANCIA_MODULO", [
			"ID_INSTANCIA" => $id_instancia,
			"ID_MODULO" => $id_modulo,
			"USUARIO_CREACION" => $USUARIO
		]);
		
		if ($database->error()[2]) {
			$response["message"] = "Error al conectar el módulo: " . $database->error()[2];
			print_r(json_encode($response));
			return;
		}
		
		$response = [
			"response" => "success", 
			"message" => "Módulo conectado exitosamente a la instancia"
		];
		
		print_r(json_encode($response));
		
	}, $entidad."_conectar_modulo_instancia");

// =============== UPDATE CLIENTE ==================

	$superadmin_update_cliente = new UpdateDBOperation("TBL_SUPERADMIN_CLIENTES",["NOMBRE"],"ID");
	$superadmin_update_cliente->add_external_value("USUARIO_ACTUALIZACION", $USUARIO);

	$router->map("PUT","$entidad/cliente/", function() {
		
		global $superadmin_update_cliente, $database, $INSTANCIA;

		$json =	file_get_contents("php://input"); 
		$cliente =	json_decode($json);

		if($database->has("TBL_SUPERADMIN_CLIENTES",["NOMBRE"=>$cliente->NOMBRE,"ID[!]"=>$cliente->ID])){
			$response = ["response"=>"error", "message"=>"Existe un cliente con el mismo nombre"];
			print_r(json_encode($response));
			die();
		}

		$response = $superadmin_update_cliente->execute();
		print_r(json_encode($response));

	}, $entidad."_superadmin_update_cliente");


// =============== UPDATE MODULO ==================

	$superadmin_update_modulo = new UpdateDBOperation("TBL_SUPERADMIN_MODULOS",["NOMBRE","KEY","ICONO_V2","ETIQUETA","DESCRIPCION","ORDEN"],"ID");
	$superadmin_update_modulo->add_external_value("USUARIO_ACTUALIZACION", $USUARIO);

	$router->map("PUT","$entidad/modulo/", function() {
		
		global $superadmin_update_modulo, $database, $INSTANCIA;

		$json =	file_get_contents("php://input"); 
		$modulo =	json_decode($json);

		$response = $superadmin_update_modulo->execute();
		print_r(json_encode($response));

	}, $entidad."_superadmin_update_modulo");


// ================ GET INSTANCIAS-SINGLE-CLIENTE ================= 

	$getall_instancias_cliente = new GetDBOperation("TBL_SUPERADMIN_INSTANCIAS");
	$getall_instancias_cliente->columns = ["TBL_SUPERADMIN_INSTANCIAS.ID", 
							"ID_CLIENTE", "TBL_SUPERADMIN_INSTANCIAS.NOMBRE", "HASH", "TITULO", "TIPO", "TBL_SUPERADMIN_INSTANCIAS.ACTIVO"];
	$getall_instancias_cliente->join = ["[><]TBL_SUPERADMIN_CLIENTES" => ["ID_CLIENTE" => "ID"]];
	$getall_instancias_cliente->where = ["ID_CLIENTE" => $_REQUEST["id_cliente"]];
	$router->map( 'GET', "$entidad/instancias/cliente/", function(){
		global $getall_instancias_cliente;
		$response = $getall_instancias_cliente->execute();
		print_r(json_encode($response));
	}, $entidad."_getall_instancias_cliente");

// ================ GET VISTAS-SINGLE-MODULO================= 

	$getall_vistas_modulo = new GetDBOperation("TBL_SUPERADMIN_VISTAS");
	$getall_vistas_modulo->columns = ["TBL_SUPERADMIN_VISTAS.ID","ID_MODULO", "TBL_SUPERADMIN_VISTAS.NOMBRE", "SCRIPT", "TBL_SUPERADMIN_VISTAS.ORDEN", "TBL_SUPERADMIN_VISTAS.TIPO", "ID_TOP_GROUP", "TBL_SUPERADMIN_VISTAS.ARCHIVADO", "TBL_SUPERADMIN_VISTAS.NIVEL", "TBL_SUPERADMIN_VISTAS.LEFTNAV_ON"];
	$getall_vistas_modulo->join = ["[><]TBL_SUPERADMIN_MODULOS" => ["ID_MODULO" => "ID"]];
	$getall_vistas_modulo->where = ["ID_MODULO" => $_REQUEST["id_modulo"], "ORDER" => [
		"TBL_SUPERADMIN_VISTAS.ARCHIVADO" => "ASC",
		"TBL_SUPERADMIN_VISTAS.NIVEL" => "ASC",
		"TBL_SUPERADMIN_VISTAS.ORDEN" => "ASC",
		"TBL_SUPERADMIN_VISTAS.TIPO" => "ASC"]];
	$router->map( 'GET', "$entidad/vistas/modulo/", function(){
		global $getall_vistas_modulo;
		$response = $getall_vistas_modulo->execute();
		print_r(json_encode($response));
	}, $entidad."_getall_vistas_modulo");

// =============== INSERT INSTANCIA ==================
	
	$superadmin_insert_instancia = new InsertDBOperation("TBL_SUPERADMIN_INSTANCIAS",["ID_CLIENTE","NOMBRE","HASH","TITULO","TIPO"]);
	$superadmin_insert_instancia->add_external_value("USUARIO_CREACION", $USUARIO);
	
	$router->map("POST","$entidad/instancia/",function() { 

		global $superadmin_insert_instancia, $database, $USUARIO;

		$json =	file_get_contents("php://input"); 
		$instancia =	json_decode($json); 
		// Generar HASH único si no viene
		if (empty($instancia->HASH)) {
			$instancia->HASH = md5(uniqid($instancia->NOMBRE . rand(), true));
		}
		// Validar duplicados
		if($database->has("TBL_SUPERADMIN_INSTANCIAS",["ID_CLIENTE" => $instancia->ID_CLIENTE,"OR" => ["NOMBRE"=>$instancia->NOMBRE, "HASH" => $instancia->HASH]])){
			$response = ["response"=>"error", "message"=>"Existe una instancia con el mismo nombre o hash"];
			print_r(json_encode($response));
			die();
		}

		// Insert directo
		$database->insert("TBL_SUPERADMIN_INSTANCIAS", [
			"ID_CLIENTE" => $instancia->ID_CLIENTE,
			"NOMBRE" => $instancia->NOMBRE,
			"HASH" => $instancia->HASH,
			"TITULO" => $instancia->TITULO,
			"TIPO" => $instancia->TIPO,
			"USUARIO_CREACION" => $USUARIO
		]);
		$id_insertado = $database->id();
		if (!$id_insertado) {
			$error = $database->error();
			$response = [
				"response" => "error",
				"message" => "No se insertó el registro en la base de datos",
				"db_error" => $error
			];
			print_r(json_encode($response));
			die();
		}

		$response = [
			"response" => "success",
			"id" => $id_insertado,
			"HASH" => $instancia->HASH
		];

		// Branding (igual que antes)
		if ($instancia->TIPO == "clever"){
			$branding = [
				"ID_INSTANCIA"=> $id_insertado,
				"IMAGEN"=>"202209072320344011df50bb93ee4c88fa393b4bae50df.svg",
				"ICONO"=>"20220907232127916ad02bd0cb3cb816e8f003a6d1efcd.svg",
				"COLOR"=>"#0048bc",
			];
		}
		else if ($instancia->TIPO == "kubotix"){
			$branding = [
				"ID_INSTANCIA"=> $id_insertado,
				"IMAGEN"=>"20230610111823937f6b45403021bc3f8ba000e0bb49f2.png",
				"ICONO"=>"2023061011232776ba582640a54ce671ced12e5920a0d3.png",
				"COLOR"=>"#591bb1",
			];
		}
		$database->insert("TBL_SUPERADMIN_INSTANCIAS_IMAGENES", $branding);

		print_r(json_encode($response));

	}, $entidad."_superadmin_insert_instancia");

// =============== INSERT VISTA ==================
	
	$superadmin_insert_vista = new InsertDBOperation("TBL_SUPERADMIN_VISTAS",["ID_MODULO","NOMBRE","SCRIPT","ORDEN","TIPO","NIVEL","LEFTNAV_ON","ID_TOP_GROUP"]);
	$superadmin_insert_vista->add_external_value("USUARIO_CREACION", $USUARIO);
	
	$router->map("POST","$entidad/vista/",function() { 

		global $superadmin_insert_vista, $database, $USUARIO;

		$json =	file_get_contents("php://input"); 
		$vista =	json_decode($json); 

		// Debug: Log de los datos recibidos
		error_log("Datos de vista recibidos: " . print_r($vista, true));
		error_log("ID_MODULO recibido: " . ($vista->ID_MODULO ?? 'NULL'));
		error_log("Tipo de ID_MODULO: " . gettype($vista->ID_MODULO));

		// Validar que el ID_MODULO esté presente
		if (!isset($vista->ID_MODULO) || empty($vista->ID_MODULO)) {
			$response = ["response"=>"error", "message"=>"El ID del módulo es obligatorio"];
			print_r(json_encode($response));
			die();
		}

		// Validar que el módulo existe
		if (!$database->has("TBL_SUPERADMIN_MODULOS", ["ID" => $vista->ID_MODULO])) {
			$response = ["response"=>"error", "message"=>"El módulo especificado no existe"];
			print_r(json_encode($response));
			die();
		}

		// Validaciones específicas para agrupadores
		if ($vista->TIPO === 'A') {
			// Las vistas agrupadoras deben aparecer en TopNav (NIVEL = 1) y no en LeftNav (LEFTNAV_ON = 0)
			$vista->NIVEL = 1;
			$vista->LEFTNAV_ON = 0;
			
			// Los agrupadores no tienen ID_TOP_GROUP (son padres)
			$vista->ID_TOP_GROUP = null;
			
			// Para agrupadores, usar un valor único para SCRIPT en lugar de null
			$vista->SCRIPT = "agrupador_" . time() . "_" . rand(1000, 9999);
		} else {
			// Para vistas simples, validar ID_TOP_GROUP
			if (isset($vista->ID_TOP_GROUP) && !empty($vista->ID_TOP_GROUP) && $vista->ID_TOP_GROUP != 0) {
				// Verificar que el ID_TOP_GROUP existe y es un agrupador válido
				$agrupador = $database->get("TBL_SUPERADMIN_VISTAS", [
					"ID", "NOMBRE", "TIPO", "ID_MODULO"
				], [
					"ID" => $vista->ID_TOP_GROUP,
					"TIPO" => "A", // Debe ser un agrupador
					"ID_MODULO" => $vista->ID_MODULO // Debe pertenecer al mismo módulo
				]);
				
				if (!$agrupador) {
					$response = ["response"=>"error", "message"=>"El agrupador especificado no existe o no es válido para este módulo"];
					print_r(json_encode($response));
					die();
				}
			} else {
				// Si ID_TOP_GROUP es 0, string vacío, o no está definido, convertirlo a NULL
				$vista->ID_TOP_GROUP = null;
			}
		}
		// Para vistas simples, el ID_TOP_GROUP puede ser el ID de un agrupador padre o null

		// Validar que no exista una vista con el mismo SCRIPT (solo para vistas con SCRIPT no vacío)
		if ($vista->SCRIPT && !empty($vista->SCRIPT)) {
			if($database->has("TBL_SUPERADMIN_VISTAS",["SCRIPT" => $vista->SCRIPT])){
				$response = ["response"=>"error", "message"=>"Existe una vista con el mismo SCRIPT"];
				print_r(json_encode($response));
				die();
			}
		}

		// Preparar datos para inserción
		$datos_insercion = [
			"ID_MODULO" => $vista->ID_MODULO,
			"NOMBRE" => $vista->NOMBRE,
			"ORDEN" => $vista->ORDEN,
			"TIPO" => $vista->TIPO,
			"NIVEL" => $vista->NIVEL,
			"LEFTNAV_ON" => $vista->LEFTNAV_ON,
			"ID_TOP_GROUP" => $vista->ID_TOP_GROUP,
			"USUARIO_CREACION" => $USUARIO
		];
		
		// Solo agregar SCRIPT si no está vacío
		if ($vista->SCRIPT && !empty($vista->SCRIPT)) {
			$datos_insercion["SCRIPT"] = $vista->SCRIPT;
		}
		
		// Inserción directa para debug
		$data_insert = $database->insert("TBL_SUPERADMIN_VISTAS", $datos_insercion);

		if ($database->error()[2]) {
			$response = [
				"response" => "error", 
				"message" => "MySQL Error: " . $database->error()[2],
				"query" => $database->last(),
			];
			error_log("Error en inserción directa: " . $database->error()[2]);
		} else {
			$id_insertado = $database->id();
			$response = [
				"response" => "success", 
				"message" => "Vista creada correctamente",
				"id" => $id_insertado,
				"data" => $vista
			];
			error_log("Vista insertada correctamente con ID: " . $id_insertado);
		}
		
		print_r(json_encode($response));
		}, $entidad."_superadmin_insert_vista");


// =============== UPDATE INSTANCIA ==================

	$superadmin_update_instancia = new UpdateDBOperation("TBL_SUPERADMIN_INSTANCIAS",["ID_CLIENTE","NOMBRE","HASH","TITULO","TIPO"],"ID");
	$superadmin_update_instancia->add_external_value("USUARIO_ACTUALIZACION", $USUARIO);

	$router->map("PUT","$entidad/instancia/", function() {
		
		global $superadmin_update_instancia, $database, $INSTANCIA;

		$json =	file_get_contents("php://input"); 
		$instancia = json_decode($json); 

		if($database->has("TBL_SUPERADMIN_INSTANCIAS",["ID[!]"=>$instancia->ID,"OR" => ["NOMBRE"=>$instancia->NOMBRE, "HASH" => $instancia->HASH]])){
			$response = ["response"=>"error", "message"=>"Existe una instancia con el mismo nombre o hash"];
			print_r(json_encode($response));
			die();
		}

		$response = $superadmin_update_instancia->execute();
		print_r(json_encode($response));

	}, $entidad."_superadmin_update_instancia");


// =============== TOGGLE ACTIVAR/DESACTIVAR INSTANCIA ==================
	$router->map("PUT","$entidad/instancia/toggle_activo/", function() {
		global $database, $USUARIO;
		
		$json = file_get_contents("php://input"); 
		$data = json_decode($json);
		
		if (!isset($data->ID)) {
			$response = ["response" => "error", "message" => "Se requiere el ID de la instancia"];
			print_r(json_encode($response));
			die();
		}
		
		// Verificar que la instancia existe
		$instancia = $database->get("TBL_SUPERADMIN_INSTANCIAS", ["ID", "ACTIVO", "NOMBRE"], ["ID" => $data->ID]);
		
		if (!$instancia) {
			$response = ["response" => "error", "message" => "La instancia no existe"];
			print_r(json_encode($response));
			die();
		}
		
		// Cambiar el estado activo
		$nuevo_estado = $instancia["ACTIVO"] == 1 ? 0 : 1;
		$accion = $nuevo_estado == 1 ? "activada" : "desactivada";
		
		$resultado = $database->update("TBL_SUPERADMIN_INSTANCIAS", 
			[
				"ACTIVO" => $nuevo_estado,
				"USUARIO_ACTUALIZACION" => $USUARIO,
				"FECHA_ACTUALIZACION" => Medoo\Medoo::raw("NOW()")
			], 
			["ID" => $data->ID]
		);
		
		if ($database->error()[2]) {
			$response = ["response" => "error", "message" => "Error al actualizar la instancia: " . $database->error()[2]];
			print_r(json_encode($response));
			die();
		}
		
		$response = [
			"response" => "success", 
			"message" => "Instancia " . $instancia["NOMBRE"] . " " . $accion . " correctamente",
			"nuevo_estado" => $nuevo_estado,
			"accion" => $accion
		];
		
		print_r(json_encode($response));
		
	}, $entidad."_toggle_instancia_activo");


// =============== UPDATE VISTAS ==================

	$superadmin_update_vista = new UpdateDBOperation("TBL_SUPERADMIN_VISTAS",["ID_MODULO","NOMBRE","SCRIPT","ORDEN","TIPO","NIVEL","LEFTNAV_ON","ID_TOP_GROUP","ARCHIVADO"],"ID");
	$superadmin_update_vista->add_external_value("USUARIO_ACTUALIZACION", $USUARIO);
	$router->map("PUT","$entidad/vista/", function() {
		global $superadmin_update_vista, $database, $VISTA, $USUARIO;
		
		$json =	file_get_contents("php://input"); 
		$vista = json_decode($json); 
		
		// Debug: Log de los datos recibidos
		error_log("Datos de vista para actualizar: " . print_r($vista, true));
		error_log("ID_TOP_GROUP recibido: " . ($vista->ID_TOP_GROUP ?? 'NULL'));
		
		// Validar que la vista existe
		if (!$database->has("TBL_SUPERADMIN_VISTAS", ["ID" => $vista->ID])) {
			$response = ["response"=>"error", "message"=>"La vista especificada no existe"];
			print_r(json_encode($response));
			die();
		}
		
		// Obtener información de la vista actual para validaciones
		$vista_actual = $database->get("TBL_SUPERADMIN_VISTAS", [
			"ID_MODULO", "TIPO", "ID_TOP_GROUP"
		], ["ID" => $vista->ID]);
		
		// Validaciones específicas para agrupadores
		if ($vista->TIPO === 'A') {
			// Las vistas agrupadoras deben aparecer en TopNav (NIVEL = 1) y no en LeftNav (LEFTNAV_ON = 0)
			$vista->NIVEL = 1;
			$vista->LEFTNAV_ON = 0;
			
			// Los agrupadores no tienen ID_TOP_GROUP (son padres)
			$vista->ID_TOP_GROUP = null;
			
			// Para agrupadores, si SCRIPT está vacío, generar uno único
			if (empty($vista->SCRIPT)) {
				$vista->SCRIPT = "agrupador_" . time() . "_" . rand(1000, 9999);
			}
		} else {
			// Para vistas simples, validar ID_TOP_GROUP
			if (isset($vista->ID_TOP_GROUP) && !empty($vista->ID_TOP_GROUP) && $vista->ID_TOP_GROUP != 0) {
				// Verificar que el ID_TOP_GROUP existe y es un agrupador válido
				$agrupador = $database->get("TBL_SUPERADMIN_VISTAS", [
					"ID", "NOMBRE", "TIPO", "ID_MODULO"
				], [
					"ID" => $vista->ID_TOP_GROUP,
					"TIPO" => "A", // Debe ser un agrupador
					"ID_MODULO" => $vista_actual["ID_MODULO"] // Debe pertenecer al mismo módulo
				]);
				
				if (!$agrupador) {
					$response = ["response"=>"error", "message"=>"El agrupador especificado no existe o no es válido para este módulo"];
					print_r(json_encode($response));
					die();
				}
			} else {
				// Si ID_TOP_GROUP es 0, string vacío, o no está definido, convertirlo a NULL
				$vista->ID_TOP_GROUP = null;
			}
		}
		
		// Validar que no exista una vista con el mismo SCRIPT (solo para vistas simples y agrupadores con SCRIPT)
		if ($vista->SCRIPT && !empty($vista->SCRIPT)) {
			if($database->has("TBL_SUPERADMIN_VISTAS",["SCRIPT" => $vista->SCRIPT, "ID[!]" => $vista->ID])){
				$response = ["response"=>"error", "message"=>"Existe otra vista con el mismo SCRIPT"];
				print_r(json_encode($response));
				die();
			}
		}
		
		$response = $superadmin_update_vista->execute();
		print_r(json_encode($response));
	}, $entidad."_superadmin_update_vista");

// ================ GET ALL INSTANCIAS ================= 

	$getall_instancias = new GetDBOperation("TBL_SUPERADMIN_INSTANCIAS");
	$getall_instancias->columns = ["TBL_SUPERADMIN_INSTANCIAS.ID", 
							"ID_CLIENTE", "TBL_SUPERADMIN_INSTANCIAS.NOMBRE", "HASH", "TITULO", "TIPO", "TBL_SUPERADMIN_INSTANCIAS.ACTIVO", "TBL_SUPERADMIN_CLIENTES.NOMBRE(NOMBRE_CLIENTE)"];
	$getall_instancias->join = ["[><]TBL_SUPERADMIN_CLIENTES" => ["ID_CLIENTE" => "ID"]];
	$router->map( 'GET', "$entidad/instancias/", function(){
		global $getall_instancias;
		$response = $getall_instancias->execute();
		print_r(json_encode($response));
	}, $entidad."_get_all_instancias");

// ================ GET ALL INSTANCIAS CON FILTROS ================= 

	$router->map( 'GET', "$entidad/instancias/filtradas/", function(){
		global $database;
		
		$estado = $_REQUEST["estado"] ?? "activo"; // activo, inactivo, todos
		$busqueda = $_REQUEST["busqueda"] ?? "";
		
		$where = [];
		
		// Filtro por estado
		if ($estado !== "todos") {
			$where["TBL_SUPERADMIN_INSTANCIAS.ACTIVO"] = ($estado === "activo") ? 1 : 0;
		}
		
		// Filtro de búsqueda
		if (!empty($busqueda)) {
			$where["OR"] = [
				"TBL_SUPERADMIN_INSTANCIAS.ID[~]" => $busqueda,
				"TBL_SUPERADMIN_INSTANCIAS.NOMBRE[~]" => $busqueda,
				"TBL_SUPERADMIN_INSTANCIAS.TITULO[~]" => $busqueda
			];
		}
		
		// Ordenamiento por fecha de creación (más reciente primero)
		$where["ORDER"] = ["TBL_SUPERADMIN_INSTANCIAS.FECHA_CREACION" => "DESC"];
		
		$data = $database->select(
			"TBL_SUPERADMIN_INSTANCIAS",
			[
				"[><]TBL_SUPERADMIN_CLIENTES" => ["ID_CLIENTE" => "ID"]
			],
			[
				"TBL_SUPERADMIN_INSTANCIAS.ID",
				"ID_CLIENTE", 
				"TBL_SUPERADMIN_INSTANCIAS.NOMBRE", 
				"HASH", 
				"TITULO", 
				"TIPO", 
				"TBL_SUPERADMIN_INSTANCIAS.ACTIVO", 
				"TBL_SUPERADMIN_CLIENTES.NOMBRE(NOMBRE_CLIENTE)",
				"TBL_SUPERADMIN_INSTANCIAS.FECHA_CREACION",
				"ULTIMO_LOGIN" => Medoo\Medoo::raw("(
					SELECT MAX(FECHA_CREACION) 
					FROM TBL_SUPERADMIN_SESIONES 
					WHERE ID_INSTANCIA = TBL_SUPERADMIN_INSTANCIAS.ID
				)")
			],
			$where
		);
		
		$response = [
			"response" => "success",
			"data" => $data,
			"total" => count($data)
		];
		
		print_r(json_encode($response));
	}, $entidad."_get_instancias_filtradas");


// ================ GET SINGLE INSTANCIAS ================= 

	$get_single_instancia = new GetByDBOperation("TBL_SUPERADMIN_INSTANCIAS");
	$get_single_instancia->columns = ["TBL_SUPERADMIN_INSTANCIAS.ID", 
							"ID_CLIENTE", "TBL_SUPERADMIN_INSTANCIAS.NOMBRE", "HASH", "TITULO", "TIPO", 
							"TBL_SUPERADMIN_INSTANCIAS.FECHA_CREACION", "TBL_SUPERADMIN_INSTANCIAS.FECHA_ACTUALIZACION",
							"TBL_SUPERADMIN_CLIENTES.NOMBRE(NOMBRE_CLIENTE)"];
	$get_single_instancia->join = ["[><]TBL_SUPERADMIN_CLIENTES" => ["ID_CLIENTE" => "ID"]];
	$get_single_instancia->where = ["TBL_SUPERADMIN_INSTANCIAS.ID" => $_REQUEST["id"]];
	$router->map( 'GET', "$entidad/instancia/", function(){
		global $get_single_instancia;
		$response = $get_single_instancia->execute();
		print_r(json_encode($response));
	}, $entidad."_get_single_instancia");

// ================ GET ESTADISTICAS DE INSTANCIA ================= 
	$router->map( 'GET', "$entidad/instancia/estadisticas/", function(){
		global $database;
		
		$id_instancia = $_REQUEST["id"];
		$response = ["response" => "success"];
		
		// 1. Número de usuarios activos en la instancia
		$usuarios_activos = $database->count("TBL_SUPERADMIN_INSTANCIA_USUARIO", [
			"ID_INSTANCIA" => $id_instancia
		]);
		
		// 2. Número de módulos asignados a la instancia
		$modulos_asignados = $database->count("TBL_SUPERADMIN_INSTANCIA_MODULO", [
			"ID_INSTANCIA" => $id_instancia
		]);
		
		// 3. Número total de sesiones históricas de la instancia
		$sesiones_historicas = $database->count("TBL_SUPERADMIN_SESIONES", [
			"ID_INSTANCIA" => $id_instancia
		]);
		
		// 4. Últimas 50 sesiones de la instancia
		$ultimas_sesiones = $database->select("TBL_SUPERADMIN_SESIONES", [
			"[><]TBL_SUPERADMIN_USUARIOS" => ["ID_USUARIO" => "ID"]
		], [
			"TBL_SUPERADMIN_SESIONES.ID",
			"TBL_SUPERADMIN_SESIONES.HASH",
			"TBL_SUPERADMIN_SESIONES.ACTIVA",
			"TBL_SUPERADMIN_SESIONES.HEARTBEAT",
			"TBL_SUPERADMIN_SESIONES.FECHA_CREACION",
			"TBL_SUPERADMIN_USUARIOS.NOMBRE(USUARIO_NOMBRE)",
			"TBL_SUPERADMIN_USUARIOS.USUARIO(USUARIO_LOGIN)"
		], [
			"TBL_SUPERADMIN_SESIONES.ID_INSTANCIA" => $id_instancia,
			"ORDER" => ["TBL_SUPERADMIN_SESIONES.FECHA_CREACION" => "DESC"],
			"LIMIT" => 50
		]);
		
		$response["data"] = [
			"usuarios_activos" => $usuarios_activos,
			"modulos_asignados" => $modulos_asignados,
			"sesiones_historicas" => $sesiones_historicas,
			"ultimas_sesiones" => $ultimas_sesiones
		];
		
		print_r(json_encode($response));
	}, $entidad."_get_instancia_estadisticas");

// ================ GET SESIONES CON FILTROS ================= 
$router->map('GET', "$entidad/instancia/sesiones_filtradas/", function(){
    global $database;
    
    $id_instancia = $_REQUEST["id"];
    $busqueda = $_REQUEST["busqueda"] ?? '';
    $fecha_inicio = $_REQUEST["fecha_inicio"] ?? '';
    $fecha_fin = $_REQUEST["fecha_fin"] ?? '';
    $limite = $_REQUEST["limite"] ?? 50;
    
    $response = ["response" => "success"];
    
    // Construir condiciones de búsqueda
    $where_conditions = [
        "TBL_SUPERADMIN_SESIONES.ID_INSTANCIA" => $id_instancia
    ];
    
    // Agregar filtro de búsqueda por nombre o usuario
    if (!empty($busqueda)) {
        $where_conditions["OR"] = [
            "TBL_SUPERADMIN_USUARIOS.NOMBRE[~]" => $busqueda,
            "TBL_SUPERADMIN_USUARIOS.USUARIO[~]" => $busqueda
        ];
    }
    
    // Agregar filtros de fecha
    if (!empty($fecha_inicio)) {
        $where_conditions["TBL_SUPERADMIN_SESIONES.FECHA_CREACION[>=]"] = $fecha_inicio . " 00:00:00";
    }
    
    if (!empty($fecha_fin)) {
        $where_conditions["TBL_SUPERADMIN_SESIONES.FECHA_CREACION[<=]"] = $fecha_fin . " 23:59:59";
    }
    
    // Obtener sesiones con filtros
    $sesiones = $database->select("TBL_SUPERADMIN_SESIONES", [
        "[><]TBL_SUPERADMIN_USUARIOS" => ["ID_USUARIO" => "ID"]
    ], [
        "TBL_SUPERADMIN_SESIONES.ID",
        "TBL_SUPERADMIN_SESIONES.HASH",
        "TBL_SUPERADMIN_SESIONES.ACTIVA",
        "TBL_SUPERADMIN_SESIONES.HEARTBEAT",
        "TBL_SUPERADMIN_SESIONES.FECHA_CREACION",
        "TBL_SUPERADMIN_USUARIOS.NOMBRE(USUARIO_NOMBRE)",
        "TBL_SUPERADMIN_USUARIOS.USUARIO(USUARIO_LOGIN)"
    ], [
        "AND" => $where_conditions,
        "ORDER" => ["TBL_SUPERADMIN_SESIONES.FECHA_CREACION" => "DESC"],
        "LIMIT" => $limite
    ]);
    
    // Contar total de resultados
    $total_resultados = $database->count("TBL_SUPERADMIN_SESIONES", [
        "[><]TBL_SUPERADMIN_USUARIOS" => ["ID_USUARIO" => "ID"]
    ], [
        "AND" => $where_conditions
    ]);
    
    $response["data"] = $sesiones;
    $response["total_resultados"] = $total_resultados;
    $response["filtros_aplicados"] = [
        "busqueda" => $busqueda,
        "fecha_inicio" => $fecha_inicio,
        "fecha_fin" => $fecha_fin
    ];
    
    print_r(json_encode($response));
}, $entidad."_get_instancia_sesiones_filtradas");

// ================ GET SESIONES DE USUARIO ESPECÍFICO ================= 
$router->map('GET', "$entidad/instancia/sesiones_usuario/", function(){
    global $database;
    
    $id_instancia = $_REQUEST["id_instancia"];
    $id_usuario = $_REQUEST["id_usuario"];
    
    $response = ["response" => "success"];
    
    // Obtener las últimas 50 sesiones del usuario en la instancia específica
    $sesiones = $database->select("TBL_SUPERADMIN_SESIONES", [
        "[><]TBL_SUPERADMIN_USUARIOS" => ["ID_USUARIO" => "ID"]
    ], [
        "TBL_SUPERADMIN_SESIONES.ID",
        "TBL_SUPERADMIN_SESIONES.HASH",
        "TBL_SUPERADMIN_SESIONES.ACTIVA",
        "TBL_SUPERADMIN_SESIONES.HEARTBEAT",
        "TBL_SUPERADMIN_SESIONES.FECHA_CREACION",
        "TBL_SUPERADMIN_USUARIOS.NOMBRE(USUARIO_NOMBRE)",
        "TBL_SUPERADMIN_USUARIOS.USUARIO(USUARIO_LOGIN)"
    ], [
        "AND" => [
            "TBL_SUPERADMIN_SESIONES.ID_INSTANCIA" => $id_instancia,
            "TBL_SUPERADMIN_SESIONES.ID_USUARIO" => $id_usuario
        ],
        "ORDER" => ["TBL_SUPERADMIN_SESIONES.FECHA_CREACION" => "DESC"],
        "LIMIT" => 50
    ]);
    
    $response["data"] = $sesiones;
    $response["total_sesiones"] = count($sesiones);
    
    print_r(json_encode($response));
}, $entidad."_get_instancia_sesiones_usuario");

// ================ GET SINGLE VISTAS ================= 

	$get_single_vista = new GetByDBOperation("TBL_SUPERADMIN_VISTAS");
	$get_single_vista->columns = ["TBL_SUPERADMIN_VISTAS.ID","ID_MODULO", "TBL_SUPERADMIN_VISTAS.NOMBRE", "SCRIPT", "TBL_SUPERADMIN_VISTAS.ORDEN", "TBL_SUPERADMIN_VISTAS.TIPO", "ID_TOP_GROUP", "TBL_SUPERADMIN_VISTAS.ARCHIVADO", "TBL_SUPERADMIN_VISTAS.NIVEL", "TBL_SUPERADMIN_VISTAS.LEFTNAV_ON"];;
	$get_single_vista->join = ["[><]TBL_SUPERADMIN_MODULOS" => ["ID_MODULO" => "ID"]];
	$get_single_vista->where = ["TBL_SUPERADMIN_VISTAS.ID" => $_REQUEST["id"]];
	$router->map( 'GET', "$entidad/vista/", function(){
		global $get_single_vista;
		$response = $get_single_vista->execute();
		print_r(json_encode($response));
	}, $entidad."_get_single_vista");


// ================ GET SINGLE USUARIO ================= 

	$get_single_usuario = new GetByDBOperation("TBL_SUPERADMIN_USUARIOS");
	$get_single_usuario->columns = ["ID", "NOMBRE", "USUARIO", "EMAIL"];
	$get_single_usuario->where = ["TBL_SUPERADMIN_USUARIOS.ID" => $_REQUEST["id"]];
	$router->map( 'GET', "$entidad/usuario/", function(){
		global $get_single_usuario;
		$response = $get_single_usuario->execute();
		print_r(json_encode($response));
	}, $entidad."_get_single_usuario");


// ================ GET MODULOS DE INSTANCIA ================= 

	$get_modulos_by_instancia = new GetDBOperation("TBL_SUPERADMIN_INSTANCIA_MODULO");
	$get_modulos_by_instancia->columns = ["ID_MODULO", "TBL_SUPERADMIN_MODULOS.NOMBRE", "TBL_SUPERADMIN_MODULOS.DESCRIPCION"];
	$get_modulos_by_instancia->join = ["[><]TBL_SUPERADMIN_MODULOS" => ["ID_MODULO" => "ID"]];
	$get_modulos_by_instancia->where = ["ID_INSTANCIA" => $_REQUEST["instancia"]];
	$router->map( 'GET', "$entidad/modulos/byinstancia/", function(){
		global $get_modulos_by_instancia;
		$response = $get_modulos_by_instancia->execute();
		print_r(json_encode($response));
	}, $entidad."_get_modulos_by_instancia");


// ================ GET VISTAS DE MODULO ================= 

	$get_vistas_by_modulo = new GetDBOperation("TBL_SUPERADMIN_VISTAS");
	$get_vistas_by_modulo->columns = ["ID", "NOMBRE", "SCRIPT"];
	$get_vistas_by_modulo->where = ["ID_MODULO" => $_REQUEST["modulo"]];
	$router->map( 'GET', "$entidad/vistas/bymodulo/", function(){
		global $get_vistas_by_modulo;
		$response = $get_vistas_by_modulo->execute();
		print_r(json_encode($response));
	}, $entidad."_get_vistas_by_modulo");


// ================ GET MODULOS DE INSTANCIA ARRAY ================= 

	$get_modulos_by_instancia_array = new GetDBOperation("TBL_SUPERADMIN_INSTANCIA_MODULO");
	$get_modulos_by_instancia_array->columns = "ID_MODULO";
	$get_modulos_by_instancia_array->where = ["ID_INSTANCIA" => $_REQUEST["instancia"]];
	$router->map( 'GET', "$entidad/modulos/byinstancia/array/", function(){
		global $get_modulos_by_instancia_array;
		$response = $get_modulos_by_instancia_array->execute();
		print_r(json_encode($response));
	}, $entidad."_get_modulos_by_instancia_array");


// ================ GET MODULOS DE USUARIO E INSTANCIA ================= 

	$get_modulos_by_usuario_and_instancia = new GetDBOperation("TBL_SUPERADMIN_INSTANCIA_USUARIO_MODULO");
	$get_modulos_by_usuario_and_instancia->columns = "ID_MODULO";
	$get_modulos_by_usuario_and_instancia->where = ["AND" => ["ID_USUARIO" => $_REQUEST["usuario"], "ID_INSTANCIA" => $_REQUEST["instancia"]]];
	$router->map( 'GET', "$entidad/modulos/byusuarioandinstancia/array/", function(){
		global $get_modulos_by_usuario_and_instancia;
		$response = $get_modulos_by_usuario_and_instancia->execute();
		print_r(json_encode($response));
	}, $entidad."_get_modulos_by_usuario_and_instancia");

// ================ GET MODULOS DE UNA INSTANCIA CON SUS VISTAS VERIFICANDO A QUE MODULOS Y VISTAS YA TIENE PERMISO UN USUARIO ================= 

	$router->map( 'GET', "$entidad/modulosvistas/checked/byinstanciausuario/", function(){
		global $database, $INSTANCIA;
		$response = ["response" => "success", "message" => "Datos Obtenidos"];

		$modulos_instancia = $database->select("TBL_SUPERADMIN_INSTANCIA_MODULO", ["[><]TBL_SUPERADMIN_MODULOS" => ["ID_MODULO" => "ID"]], ["ID_MODULO", "NOMBRE(NOMBRE_MODULO)","ETIQUETA(ETIQUETA_MODULO)", "DESCRIPCION(DESCRIPCION_MODULO)", "ICONO", "ICONO_V2"], ["ID_INSTANCIA" => $_REQUEST["instancia"]]);
		
		foreach ($modulos_instancia as $key => $modulo) {
			$vistas_modulo = $database->select("TBL_SUPERADMIN_VISTAS",[
				"ID",
				"NOMBRE",
				"SCRIPT",
				"ORDEN",
				"TIPO",
				"NIVEL",
				"LEFTNAV_ON",
				"ID_TOP_GROUP",
				"ARCHIVADO"
			],["ID_MODULO"=>$modulo["ID_MODULO"], "ORDER" => ["ARCHIVADO" => "ASC", "NIVEL" => "ASC", "ORDEN" => "ASC"]]);
			if($database->has("TBL_SUPERADMIN_INSTANCIA_USUARIO_MODULO", [
				"AND" => [
					"ID_INSTANCIA" => $_REQUEST["instancia"],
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
						"ID_INSTANCIA" => $_REQUEST["instancia"],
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
	}, $entidad."_get_modulos_vistas_checked_by_instancia_usuario");

// ================ GET MODULOS DE UNA INSTANCIA CON SUS VISTAS ================= 

	$router->map( 'GET', "$entidad/instancia/modulos/", function(){
		global $database;
		$response = ["response" => "success", "message" => "Módulos y vistas obtenidos"];

		$id_instancia = $_REQUEST["id"];
		
		// Obtener módulos asignados a la instancia con información completa
		$modulos_instancia = $database->select("TBL_SUPERADMIN_INSTANCIA_MODULO", 
			["[><]TBL_SUPERADMIN_MODULOS" => ["ID_MODULO" => "ID"]], 
			[
				"TBL_SUPERADMIN_MODULOS.ID",
				"TBL_SUPERADMIN_MODULOS.NOMBRE",
				"TBL_SUPERADMIN_MODULOS.KEY",
				"TBL_SUPERADMIN_MODULOS.ICONO",
				"TBL_SUPERADMIN_MODULOS.ICONO_V2",
				"TBL_SUPERADMIN_MODULOS.ETIQUETA",
				"TBL_SUPERADMIN_MODULOS.DESCRIPCION",
				"TBL_SUPERADMIN_MODULOS.ORDEN"
			], 
			["ID_INSTANCIA" => $id_instancia, "ORDER" => "TBL_SUPERADMIN_MODULOS.ORDEN"]
		);
		
		// Para cada módulo, obtener sus vistas con información completa de navegación (incluyendo archivadas)
		foreach ($modulos_instancia as $key => $modulo) {
			$vistas_modulo = $database->select("TBL_SUPERADMIN_VISTAS",
				[
					"ID", 
					"NOMBRE", 
					"SCRIPT", 
					"ORDEN", 
					"TIPO", 
					"NIVEL",
					"LEFTNAV_ON",
					"ID_TOP_GROUP",
					"ARCHIVADO"
				], 
				["ID_MODULO" => $modulo["ID"], "ORDER" => ["ARCHIVADO" => "ASC", "NIVEL" => "ASC", "ORDEN" => "ASC"]]
			);
			
			$modulos_instancia[$key]["vistas"] = $vistas_modulo;
			
			// Debug: Log para verificar las vistas de cada módulo
			error_log("Módulo ID: " . $modulo["ID"] . " - NOMBRE: " . $modulo["NOMBRE"] . " - Vistas encontradas: " . count($vistas_modulo));
		}
		
		$response["data"] = $modulos_instancia;
		print_r(json_encode($response));
	}, $entidad."_get_instancia_modulos");

// ================ GET VISTAS DE USUARIO E INSTANCIA ================= 

	$get_vistas_by_usuario_and_instancia = new GetDBOperation("TBL_SUPERADMIN_INSTANCIA_USUARIO_VISTA");
	$get_vistas_by_usuario_and_instancia->columns = "ID_VISTA";
	$get_vistas_by_usuario_and_instancia->where = ["AND" => ["ID_USUARIO" => $_REQUEST["usuario"], "ID_INSTANCIA" => $_REQUEST["instancia"]]];
	$router->map( 'GET', "$entidad/vistas/byusuarioandinstancia/array/", function(){
		global $get_vistas_by_usuario_and_instancia;
		$response = $get_vistas_by_usuario_and_instancia->execute();
		print_r(json_encode($response));
	}, $entidad."_get_vistas_by_usuario_and_instancia");


// ================ GET INSTANCIAS DE USUARIO ================= 

	$get_instancias_by_usuario = new GetDBOperation("TBL_SUPERADMIN_INSTANCIA_USUARIO");
	$get_instancias_by_usuario->columns = "ID_INSTANCIA";
	$get_instancias_by_usuario->where = ["ID_USUARIO" => $_REQUEST["usuario"]];
	$router->map( 'GET', "$entidad/instancias/byusuario/array/", function(){
		global $get_instancias_by_usuario;
		$response = $get_instancias_by_usuario->execute();
		print_r(json_encode($response));
	}, $entidad."_get_instancias_by_usuario");

// ================ GET USUARIOS DE UNA INSTANCIA ================= 

	$get_usuarios_by_instancias = new GetDBOperation("TBL_SUPERADMIN_INSTANCIA_USUARIO");
	$get_usuarios_by_instancias->columns = ["ID_USUARIO","NOMBRE","USUARIO","EMAIL","ACTIVO"];
	$get_usuarios_by_instancias->join = ["[><]TBL_SUPERADMIN_USUARIOS" => ["ID_USUARIO" => "ID"]];
	$get_usuarios_by_instancias->where = ["ID_INSTANCIA" => $_REQUEST["instancia"]];
	$router->map( 'GET', "$entidad/usuarios/byinstancia/array/", function(){
		global $get_usuarios_by_instancias;
		error_log("DEBUG: Obteniendo usuarios para instancia: " . $_REQUEST["instancia"]);
		$response = $get_usuarios_by_instancias->execute();
		error_log("DEBUG: Respuesta de usuarios por instancia: " . json_encode($response));
		print_r(json_encode($response));
	}, $entidad."_get_usuarios_by_instancias");

// ================ GET USUARIOS QUE NO ESTAN REGISTRADOS EN UNA INSTANCIA ================= 
	$router->map( 'GET', "$entidad/usuarios/notin/instancia/array/", function(){
		
		global $database, $INSTANCIA;

		$id_producto = 	$_REQUEST["producto"];  
		$response 	 = 	array("response"=>"success","message"=>"Datos obtenidos"); 

		$data = $database->query( "SELECT ID, NOMBRE, EMAIL FROM TBL_SUPERADMIN_USUARIOS WHERE ID NOT IN ( SELECT ID_USUARIO FROM TBL_SUPERADMIN_INSTANCIA_USUARIO INNER JOIN TBL_SUPERADMIN_USUARIOS ON TBL_SUPERADMIN_INSTANCIA_USUARIO.ID_USUARIO = TBL_SUPERADMIN_USUARIOS.ID WHERE ID_INSTANCIA = ".$_REQUEST["instancia"].")")->fetchAll();
		if ( $database->error()[1] > 0) {
			$response = ["response"=>"error", "message"=>$database->error()[2]];
			print_r(json_encode($response));
			die();
		}
		$response["data"] = $data;
		print_r(json_encode($response));
	}, $entidad."_get_usuarios_not_in_instancias");

// ================ GET ALL USUARIOS ================= 
	$getall_usuarios = new GetDBOperation("TBL_SUPERADMIN_USUARIOS");
	$getall_usuarios->columns = ["ID", "NOMBRE", "USUARIO", "EMAIL"];
	$router->map( 'GET', "$entidad/usuarios/", function(){
		global $getall_usuarios;
		$response = $getall_usuarios->execute();
		print_r(json_encode($response));
	}, $entidad."_get_all_usuarios");


// ================ GET ALL MODULOS ================= 
	$getall_modulos = new GetDBOperation("TBL_SUPERADMIN_MODULOS");
	$getall_modulos->columns = ["ID", "NOMBRE", "ICONO", "DESCRIPCION", "ETIQUETA", "ORDEN","ICONO_V2"];
	$router->map( 'GET', "$entidad/modulos/", function(){
		global $getall_modulos;
		$response = $getall_modulos->execute();
		print_r(json_encode($response));
	}, $entidad."_get_all_modulos");


// ================ GET SINGLE MODULOS ================= 
	$get_single_modulos = new GetByDBOperation("TBL_SUPERADMIN_MODULOS");
	$get_single_modulos->columns = ["NOMBRE","KEY","NOMBRE","ICONO", "ETIQUETA", "ICONO_V2","DESCRIPCION","ORDEN"];
	$get_single_modulos->where = ["ID" => $_REQUEST["id_modulo"]];
	$router->map( 'GET', "$entidad/modulo/", function(){
		global $get_single_modulos;
		$response = $get_single_modulos->execute();
		print_r(json_encode($response));
	}, $entidad."_get_single_modulos");

// ================ GET ALL VISTAS ================= 
	$getall_vistas = new GetDBOperation("TBL_SUPERADMIN_VISTAS");
	$getall_vistas->columns = ["TBL_SUPERADMIN_VISTAS.ID", "TBL_SUPERADMIN_VISTAS.NOMBRE", "SCRIPT", "TBL_SUPERADMIN_MODULOS.NOMBRE(NOMBRE_MODULO)"];
	$getall_vistas->join = ["[><]TBL_SUPERADMIN_MODULOS" => ["ID_MODULO" => "ID"]];
	$router->map( 'GET', "$entidad/vistas/", function(){
		global $getall_vistas;
		$response = $getall_vistas->execute();
		print_r(json_encode($response));
	}, $entidad."_get_all_vistas");


	/*
	* endpoint: POST /intancia-modulo/
	* input:   objeto JSON con ID_INSTANCIA, ID_MODULO
	* output:  objeto JSON con el resultado de la operación
	*/

	$router->map('POST', "$entidad/intancia-modulo/", function() use ($entidad) {
		global $database, $USUARIO;

		$columnas_permitidas = ["ID_INSTANCIA", "ID_MODULO"];

		$codigo_error = null;
		$mensaje_error = null;
		$tipo_error = null;
		$other_returns = [];
		$id_instancia_log = 0;

		$json_objeto = file_get_contents("php://input");
		$input_data = json_decode($json_objeto, true);
		if (!is_array($input_data)) { $input_data = []; }

		$respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $USUARIO, &$input_data, &$columnas_permitidas, &$other_returns, &$id_instancia_log)
		{
			// 1. Validación de campos permitidos
			$keys = array_keys($input_data);
			if(array_diff($keys, $columnas_permitidas))
			{
				$codigo_error = "VAL-001 | Campos no permitidos";
				$mensaje_error = "El payload contiene campos no válidos.";
				$tipo_error = "VALIDACIÓN DE PARÁMETROS";
				return false;
			}

			$id_instancia = isset($input_data["ID_INSTANCIA"]) ? (int)$input_data["ID_INSTANCIA"] : 0;
			$id_modulo    = isset($input_data["ID_MODULO"]) ? (int)$input_data["ID_MODULO"] : 0;

			$id_instancia_log = $id_instancia;

			if($id_instancia <= 0 || $id_modulo <= 0) {
				$codigo_error = "VAL-002 | Datos incompletos";
				$mensaje_error = "ID_INSTANCIA e ID_MODULO son requeridos.";
				$tipo_error = "VALIDACIÓN DE DATOS";
				return false;
			}

			// 2. Verificar existencia
			$existe = $database->get("TBL_SUPERADMIN_INSTANCIA_MODULO",
				["ID_INSTANCIA"],
				[
					"ID_INSTANCIA" => $id_instancia,
					"ID_MODULO"    => $id_modulo
				]
			);

			if($database->error()[2]) {
				$codigo_error = "BD-READ | " . $database->error()[1];
				$mensaje_error = $database->error()[2];
				$tipo_error = "CONSULTA SQL LECTURA";
				return false;
			}

			if ($existe) {
				// ====== CASO A: REACTIVAR (UPDATE) ======
				$data_action = $database->update("TBL_SUPERADMIN_INSTANCIA_MODULO",
					[
						"ARCHIVADO" => 0,
						"USUARIO_ACTUALIZACION" => $USUARIO
					],
					[
						"ID_INSTANCIA" => $id_instancia,
						"ID_MODULO"    => $id_modulo
					]
				);
				$other_returns["action_type"] = "UPDATE";
				$other_returns["message_detail"] = "Relación reactivada correctamente.";

			} else {
				// ====== CASO B: INSERTAR (INSERT) ======
				$data_action = $database->insert("TBL_SUPERADMIN_INSTANCIA_MODULO",
					[
						"ID_INSTANCIA" => $id_instancia,
						"ID_MODULO"    => $id_modulo,
						"ARCHIVADO"    => 0,
						"USUARIO_CREACION" => $USUARIO
					]
				);
				$other_returns["action_type"] = "INSERT";
				$other_returns["message_detail"] = "Relación creada correctamente.";
			}

			// 3. Verificación de errores en escritura
			if($database->error()[2])
			{
				$codigo_error = "BD-WRITE | " . $database->error()[1];
				$mensaje_error = $database->error()[2];
				$tipo_error = "CONSULTA SQL ESCRITURA";
				$other_returns["query"] = $database->last();
				return false;
			}

			$other_returns["count"] = $data_action->rowCount();
			$other_returns["data_processed"] = $input_data;

			return true;
		}, true);

		// Respuesta al cliente
		if(!$mensaje_error)
		{
			$response = [
							"response" => "success",
							"title" => "¡Operación Exitosa!",
							"message" => $other_returns["message_detail"],
							"data" => $other_returns
						];
		}
		else
		{
			// Log de errores
			$respuesta_log_errores = $database->action(function($database) use (&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $id_instancia_log, $USUARIO, $entidad)
			{
				$database->insert("TBL_NODUM_SOPORTE_LOG_ERRORES",
									[
										"ID_INSTANCIA" => $id_instancia_log,
										"TIPO" => $tipo_error,
										"CODIGO" => $codigo_error,
										"DESCRIPCION" => $mensaje_error,
										"RUTA_SERVICIO" => "POST::$entidad/intancia-modulo/",
										"UBICACION_ARCHIVO" => "instancia_modulo.php",
										"USUARIO_INCIDENCIA" => $USUARIO
									]
				);

				if ($database->error()[2])
				{
					$codigo_error = $database->error()[1];
					$mensaje_error = "Fallo crítico al registrar error.";
					return false;
				}

				$id_error = $database->id();
				return true;
			}, true);

			if($respuesta_log_errores)
			{
				$response = [
								"response" => "error",
								"title" =>  "No se pudo procesar la solicitud",
								"message" => "Ocurrió un error. <br><br> <b> Contacte a soporte. Ticket: <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
							];
			}
			else
			{
				$response = [
								"response" => "error",
								"title" => "Error Crítico del Sistema",
								"message" => "No se pudo guardar la información. CODIGO: <b>".$codigo_error."</b>"
							];
			}
		}

		print_r(json_encode($response));
	}, $entidad."_insert_instancia_modulo");

	// ================ DELETE INSTANCIA-MODULO (No se usa) ================= 
	$router->map( 'DELETE', "$entidad/instancia-modulo/", function(){

		global $database, $TOKEN, $INSTANCIA, $SESION_HASH, $SESION_ID, $USUARIO;

		$json 		= 	file_get_contents("php://input"); 
		$objeto 	= 	json_decode($json); 
		$response 	= 	array("response"=>"success"); 

		// Validar que se reciban los datos necesarios
		if (!isset($objeto->ID_INSTANCIA) || !isset($objeto->ID_MODULO)) {
			$response = ["response"=>"error", "message"=>"Faltan datos requeridos: ID_INSTANCIA o ID_MODULO"];
			print_r(json_encode($response));
			die();
		}

		// Verificar que la relación existe antes de eliminarla
		if (!$database->has("TBL_SUPERADMIN_INSTANCIA_MODULO", [
			"ID_INSTANCIA" => $objeto->ID_INSTANCIA,
			"ID_MODULO" => $objeto->ID_MODULO
		])) {
			$response = ["response"=>"error", "message"=>"La relación instancia-módulo no existe"];
			print_r(json_encode($response));
			die();
		}

		$data = $database->delete(
			"TBL_SUPERADMIN_INSTANCIA_MODULO", // FROM
			["AND" => ["ID_INSTANCIA"=>$objeto->ID_INSTANCIA,"ID_MODULO"=>$objeto->ID_MODULO]] //WHERE
		);

		// Verificar si la operación fue exitosa
		if ($database->error()[2]) {
			$response = ["response"=>"error", "message"=>"Error al eliminar la relación: " . $database->error()[2]];
			print_r(json_encode($response));
			die();
		}

		$response["message"] = "Módulo desvinculado exitosamente";
		$response["data"] = $objeto;
		print_r(json_encode($response));

	}, $entidad."_delete_instancia_modulo");

	/*
	* endpoint: POST /intancia-usuario-vista/
	* input:   objeto JSON con ID_INSTANCIA, ID_USUARIO, ID_VISTA
	* output:  objeto JSON con el resultado de la operación
	*/

	$router->map('POST', "$entidad/intancia-usuario-vista/", function() use ($entidad) {
		global $database, $USUARIO;

		$columnas_permitidas = ["ID_INSTANCIA", "ID_USUARIO", "ID_VISTA"];

		$codigo_error = null;
		$mensaje_error = null;
		$tipo_error = null;
		$other_returns = [];
		$id_instancia_log = 0; 

		$json_objeto = file_get_contents("php://input");
		$input_data = json_decode($json_objeto, true);
		if (!is_array($input_data)) { $input_data = []; }

		$respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $USUARIO, &$input_data, &$columnas_permitidas, &$other_returns, &$id_instancia_log)
		{
			// 1. Validación de campos permitidos 
			$keys = array_keys($input_data);
			if(array_diff($keys, $columnas_permitidas))
			{
				$codigo_error = "VAL-001 | Campos no permitidos";
				$mensaje_error = "El payload contiene campos que no están permitidos para esta operación.";
				$tipo_error = "VALIDACIÓN DE PARÁMETROS";
				$other_returns["diff"] = array_diff($keys, $columnas_permitidas);
				return false;
			}

			// 2. Validación de datos requeridos y tipos 
			$id_instancia = isset($input_data["ID_INSTANCIA"]) ? (int)$input_data["ID_INSTANCIA"] : 0;
			$id_usuario   = isset($input_data["ID_USUARIO"]) ? (int)$input_data["ID_USUARIO"] : 0;
			$id_vista     = isset($input_data["ID_VISTA"]) ? (int)$input_data["ID_VISTA"] : 0;

			$id_instancia_log = $id_instancia; 

			if($id_instancia <= 0 || $id_usuario <= 0 || $id_vista <= 0) {
				$codigo_error = "VAL-002 | Datos incompletos";
				$mensaje_error = "ID_INSTANCIA, ID_USUARIO e ID_VISTA son obligatorios y deben ser mayores a 0.";
				$tipo_error = "VALIDACIÓN DE DATOS";
				return false;
			}

			// 3. Verificar existencia
			$existe = $database->get("TBL_SUPERADMIN_INSTANCIA_USUARIO_VISTA",
				["ID_INSTANCIA", "ID_USUARIO", "ID_VISTA"],
				[
					"ID_INSTANCIA" => $id_instancia,
					"ID_USUARIO"   => $id_usuario,
					"ID_VISTA"     => $id_vista
				]
			);

			$error_info = $database->error();
			if($error_info[2]) {
				$codigo_error = "BD-READ | " . $error_info[1];
				$mensaje_error = $error_info[2];
				$tipo_error = "CONSULTA SQL LECTURA";
				return false;
			}

			if ($existe) {
				// ====== CASO A: REACTIVAR LA VISTA (UPDATE) ======
				$data_action = $database->update("TBL_SUPERADMIN_INSTANCIA_USUARIO_VISTA",
					[
						"ARCHIVADO" => 0,
						"USUARIO_ACTUALIZACION" => $USUARIO
					],
					[
						"ID_INSTANCIA" => $id_instancia,
						"ID_USUARIO"   => $id_usuario,
						"ID_VISTA"     => $id_vista
					]
				);
				$other_returns["action_type"] = "UPDATE";
				$other_returns["message_detail"] = "El permiso existía previamente y ha sido reactivado.";

			} else {
				// ====== CASO B: INSERTAR LA VISTA (INSERT) ======
				$data_to_insert = [
					"ID_INSTANCIA" => $id_instancia,
					"ID_USUARIO"   => $id_usuario,
					"ID_VISTA"     => $id_vista,
					"ARCHIVADO"    => 0,
					"USUARIO_CREACION" => $USUARIO
				];

				$data_action = $database->insert("TBL_SUPERADMIN_INSTANCIA_USUARIO_VISTA", $data_to_insert);
				$other_returns["action_type"] = "INSERT";
				$other_returns["message_detail"] = "Se ha asignado el permiso de vista correctamente.";
			}

			// 4. Verificación de errores en la escritura (Insert o Update)
			$error_info = $database->error();
			if($error_info[2])
			{
				$codigo_error = "BD-WRITE | " . $error_info[1];
				$mensaje_error = $error_info[2];
				$tipo_error = "CONSULTA SQL ESCRITURA";
				$other_returns["query"] = $database->last();
				return false;
			}

			$other_returns["count"] = $data_action->rowCount();
			$other_returns["data_processed"] = $input_data;

			return true;
		}, true);

		// ================= RESPUESTA AL CLIENTE =================
		if(!$mensaje_error)
		{
			$titulo_accion = ($other_returns["action_type"] === "INSERT") ? "Asignado" : "Reactivado";
			
			$response = [
							"response" => "success",
							"title" => "¡Permiso $titulo_accion!",
							"message" => $other_returns["message_detail"],
							"data" => $other_returns
						];
		}
		else
		{
			// ================= LOG DE ERRORES =================
			$respuesta_log_errores = $database->action(function($database) use (&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $id_instancia_log, $USUARIO, $entidad)
			{
				$database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
									[
										"ID_INSTANCIA" => $id_instancia_log, // Usamos el ID del payload
										"TIPO" => $tipo_error,
										"CODIGO" => $codigo_error,
										"DESCRIPCION" => $mensaje_error,
										"RUTA_SERVICIO" => "POST::$entidad/intancia-usuario-vista/",
										"UBICACION_ARCHIVO" => "instancia_usuario_vista.php", // Ajusta el nombre real del archivo
										"USUARIO_INCIDENCIA" => $USUARIO
									]
				);

				$error_info = $database->error();
				if ($error_info[2])
				{
					$codigo_error = $error_info[1];
					$mensaje_error = "Fallo crítico al registrar error: " . $error_info[2];
					return false;
				}

				$id_error = $database->id();
				return true;
			}, true);

			if($respuesta_log_errores)
			{
				$response = [
								"response" => "error",
								"title" =>  "No se pudo procesar la solicitud",
								"message" => "Ocurrió un error al procesar los permisos. <br><br> <b> Contacte a soporte y facilite el <u>número de seguimiento: </u> <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
							];
			}
			else
			{
				$response = [
								"response" => "error",
								"title" => "Error Crítico del Sistema",
								"message" => "No se pudo guardar la información ni registrar el error. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador inmediatamente enviando una captura. </strong>"
							];
			}
		}

		print_r(json_encode($response));
	}, $entidad."_insert_instancia_usuario_vista");

	/*
	* endpoint: POST /intancia-usuario-vista-quitar/
	* input:   objeto JSON con ID_INSTANCIA, ID_USUARIO, ID_VISTA
	* output:  objeto JSON con el resultado de la operación
	*/

	$router->map('POST', "$entidad/intancia-usuario-vista-quitar/", function() use ($entidad) {
		global $database, $USUARIO;

		$columnas_permitidas = ["ID_INSTANCIA", "ID_USUARIO", "ID_VISTA"];

		$codigo_error = null;
		$mensaje_error = null;
		$tipo_error = null;
		$other_returns = [];
		$id_instancia_log = 0;

		$json_objeto = file_get_contents("php://input");
		$input_data = json_decode($json_objeto, true);
		if (!is_array($input_data)) { $input_data = []; }

		$respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $USUARIO, &$input_data, &$columnas_permitidas, &$other_returns, &$id_instancia_log)
		{
			// 1. Validación de campos y datos requeridos
			$keys = array_keys($input_data);
			if(array_diff($keys, $columnas_permitidas))
			{
				$codigo_error = "VAL-001 | Campos no permitidos";
				$mensaje_error = "El payload contiene campos no válidos.";
				$tipo_error = "VALIDACIÓN DE PARÁMETROS";
				return false;
			}

			$id_instancia = isset($input_data["ID_INSTANCIA"]) ? (int)$input_data["ID_INSTANCIA"] : 0;
			$id_usuario   = isset($input_data["ID_USUARIO"]) ? (int)$input_data["ID_USUARIO"] : 0;
			$id_vista     = isset($input_data["ID_VISTA"]) ? (int)$input_data["ID_VISTA"] : 0;

			$id_instancia_log = $id_instancia;

			if($id_instancia <= 0 || $id_usuario <= 0 || $id_vista <= 0) {
				$codigo_error = "VAL-002 | Datos incompletos";
				$mensaje_error = "ID_INSTANCIA, ID_USUARIO e ID_VISTA son requeridos.";
				$tipo_error = "VALIDACIÓN DE DATOS";
				return false;
			}

			// 2. Verificar existencia
			$existe = $database->get("TBL_SUPERADMIN_INSTANCIA_USUARIO_VISTA",
				["ID_INSTANCIA"],
				[
					"ID_INSTANCIA" => $id_instancia,
					"ID_USUARIO"   => $id_usuario,
					"ID_VISTA"     => $id_vista
				]
			);

			if($database->error()[2]) {
				$codigo_error = "BD-READ | " . $database->error()[1];
				$mensaje_error = $database->error()[2];
				$tipo_error = "CONSULTA SQL LECTURA";
				return false;
			}

			if (!$existe) {
				$codigo_error = "LOG-001 | No encontrado";
				$mensaje_error = "El permiso de vista no existe para este usuario en esta instancia.";
				$tipo_error = "LÓGICA DE NEGOCIO";
				return false;
			}

			// 3. Desactivar la vista (Update)
			$data_action = $database->update("TBL_SUPERADMIN_INSTANCIA_USUARIO_VISTA",
				[
					"ARCHIVADO" => 1,
					"USUARIO_ACTUALIZACION" => $USUARIO
				],
				[
					"ID_INSTANCIA" => $id_instancia,
					"ID_USUARIO"   => $id_usuario,
					"ID_VISTA"     => $id_vista
				]
			);

			if($database->error()[2])
			{
				$codigo_error = "BD-WRITE | " . $database->error()[1];
				$mensaje_error = $database->error()[2];
				$tipo_error = "CONSULTA SQL ESCRITURA";
				$other_returns["query"] = $database->last();
				return false;
			}

			$other_returns["count"] = $data_action->rowCount();
			$other_returns["data_processed"] = $input_data;

			return true;
		}, true);

		// Respueta al cliente
		if(!$mensaje_error)
		{
			$response = [
							"response" => "success",
							"title" => "¡Permiso desactivado!",
							"message" => "Permiso de vista desactivado correctamente.",
							"data" => $other_returns
						];
		}
		else
		{
			// Log de errores
			$respuesta_log_errores = $database->action(function($database) use (&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $id_instancia_log, $USUARIO, $entidad)
			{
				$database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
									[
										"ID_INSTANCIA" => $id_instancia_log,
										"TIPO" => $tipo_error,
										"CODIGO" => $codigo_error,
										"DESCRIPCION" => $mensaje_error,
										"RUTA_SERVICIO" => "POST::$entidad/intancia-usuario-vista-quitar/",
										"UBICACION_ARCHIVO" => "instancia_usuario_vista_quitar.php",
										"USUARIO_INCIDENCIA" => $USUARIO
									]
				);

				if ($database->error()[2])
				{
					$codigo_error = $database->error()[1];
					$mensaje_error = "Fallo crítico al registrar error.";
					return false;
				}

				$id_error = $database->id();
				return true;
			}, true);

			if($respuesta_log_errores)
			{
				$response = [
								"response" => "error",
								"title" =>  "No se pudo procesar la solicitud",
								"message" => "Ocurrió un error. <br><br> <b> Contacte a soporte. Ticket: <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
							];
			}
			else
			{
				$response = [
								"response" => "error",
								"title" => "Error Crítico del Sistema",
								"message" => "No se pudo guardar la información. CODIGO: <b>".$codigo_error."</b>"
							];
			}
		}

		print_r(json_encode($response));
	}, $entidad."_quitar_instancia_usuario_vista");

// ================ DELETE INSTANCIA-USUARIO-VISTA ================= 
	$router->map( 'DELETE', "$entidad/intancia-usuario-vista/", function(){
		global $database, $TOKEN, $INSTANCIA, $SESION_HASH, $SESION_ID, $USUARIO;
		$json = file_get_contents("php://input");
		$objeto = json_decode($json, true);
		if(!is_array($objeto))
		{
			$objeto_obj = json_decode($json);
			$objeto = [
				"ID_INSTANCIA" => isset($objeto_obj->ID_INSTANCIA) ? $objeto_obj->ID_INSTANCIA : null,
				"ID_USUARIO" => isset($objeto_obj->ID_USUARIO) ? $objeto_obj->ID_USUARIO : null,
				"ID_VISTA" => isset($objeto_obj->ID_VISTA) ? $objeto_obj->ID_VISTA : null
			];
		}
		$response = ["response" => "success"];
		$data = $database->update(
			"TBL_SUPERADMIN_INSTANCIA_USUARIO_VISTA",
			[
				"ARCHIVADO" => 1,
				"USUARIO_ACTUALIZACION" => $USUARIO
			],
			["AND" => [
				"ID_INSTANCIA" => isset($objeto["ID_INSTANCIA"]) ? $objeto["ID_INSTANCIA"] : null,
				"ID_USUARIO" => isset($objeto["ID_USUARIO"]) ? $objeto["ID_USUARIO"] : null,
				"ID_VISTA" => isset($objeto["ID_VISTA"]) ? $objeto["ID_VISTA"] : null
			]]
		);
		if($database->error()[1] > 0)
		{
			$response = ["response" => "error", "message" => $database->error()[2]];
			print_r(json_encode($response));
			return;
		}
		$response["data"] = $database->last();
		print_r(json_encode($response));
	}, $entidad."_delete_instancia_usuario_vista");

	/*
	* endpoint: POST /intancia-usuario-modulo/
	* input:   objeto JSON con ID_INSTANCIA, ID_USUARIO, ID_MODULO
	* output:  objeto JSON con el resultado de la operación
	*/

	$router->map('POST', "$entidad/intancia-usuario-modulo/", function() use ($entidad) {
		global $database, $USUARIO;

		$columnas_permitidas = ["ID_INSTANCIA", "ID_USUARIO", "ID_MODULO"];

		$codigo_error = null;
		$mensaje_error = null;
		$tipo_error = null;
		$other_returns = [];
		$id_instancia_log = 0;

		$json_objeto = file_get_contents("php://input");
		$input_data = json_decode($json_objeto, true);
		if (!is_array($input_data)) { $input_data = []; }

		$respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $USUARIO, &$input_data, &$columnas_permitidas, &$other_returns, &$id_instancia_log)
		{
			// 1. Validación de campos y datos requeridos
			$keys = array_keys($input_data);
			if(array_diff($keys, $columnas_permitidas))
			{
				$codigo_error = "VAL-001 | Campos no permitidos";
				$mensaje_error = "El payload contiene campos no válidos.";
				$tipo_error = "VALIDACIÓN DE PARÁMETROS";
				return false;
			}

			$id_instancia = isset($input_data["ID_INSTANCIA"]) ? (int)$input_data["ID_INSTANCIA"] : 0;
			$id_usuario   = isset($input_data["ID_USUARIO"]) ? (int)$input_data["ID_USUARIO"] : 0;
			$id_modulo    = isset($input_data["ID_MODULO"]) ? (int)$input_data["ID_MODULO"] : 0;

			$id_instancia_log = $id_instancia;

			if($id_instancia <= 0 || $id_usuario <= 0 || $id_modulo <= 0) {
				$codigo_error = "VAL-002 | Datos incompletos";
				$mensaje_error = "ID_INSTANCIA, ID_USUARIO e ID_MODULO son requeridos.";
				$tipo_error = "VALIDACIÓN DE DATOS";
				return false;
			}

			// 2. Procesar Módulo (Verificar existencia y Actuar)
			$existe_modulo = $database->get("TBL_SUPERADMIN_INSTANCIA_USUARIO_MODULO",
				["ID_INSTANCIA"],
				[
					"ID_INSTANCIA" => $id_instancia,
					"ID_USUARIO"   => $id_usuario,
					"ID_MODULO"    => $id_modulo
				]
			);

			if($database->error()[2]) {
				$codigo_error = "BD-READ-MOD | " . $database->error()[1];
				$mensaje_error = $database->error()[2];
				$tipo_error = "CONSULTA SQL LECTURA MÓDULO";
				return false;
			}

			if ($existe_modulo) {
				// Reactivar Módulo
				$database->update("TBL_SUPERADMIN_INSTANCIA_USUARIO_MODULO",
					[
						"ACTIVO" => 1,
						"ARCHIVADO" => 0,
						"USUARIO_ACTUALIZACION" => $USUARIO
					],
					[
						"ID_INSTANCIA" => $id_instancia,
						"ID_USUARIO"   => $id_usuario,
						"ID_MODULO"    => $id_modulo
					]
				);
			} else {
				// Insertar Módulo
				$database->insert("TBL_SUPERADMIN_INSTANCIA_USUARIO_MODULO",
					[
						"ID_INSTANCIA" => $id_instancia,
						"ID_USUARIO"   => $id_usuario,
						"ID_MODULO"    => $id_modulo,
						"ACTIVO" => 1,
						"ARCHIVADO" => 0,
						"USUARIO_CREACION" => $USUARIO
					]
				);
			}

			if($database->error()[2])
			{
				$codigo_error = "BD-WRITE-MOD | " . $database->error()[1];
				$mensaje_error = $database->error()[2];
				$tipo_error = "CONSULTA SQL ESCRITURA MÓDULO";
				return false;
			}

			// 3. Procesar Vistas del Módulo (Cascada)
			$vistas = $database->select("TBL_SUPERADMIN_VISTAS", ["ID"], [
				"ID_MODULO" => $id_modulo
			]);

			if ($vistas) {
				foreach ($vistas as $vista) {
					$id_vista = $vista["ID"];

					// Verificar existencia vista
					$existe_vista = $database->get("TBL_SUPERADMIN_INSTANCIA_USUARIO_VISTA",
						["ID_INSTANCIA"],
						[
							"ID_INSTANCIA" => $id_instancia,
							"ID_USUARIO"   => $id_usuario,
							"ID_VISTA"     => $id_vista
						]
					);

					if ($existe_vista) {
						// Reactivar Vista
						$database->update("TBL_SUPERADMIN_INSTANCIA_USUARIO_VISTA",
							[
								"ARCHIVADO" => 0,
								"USUARIO_ACTUALIZACION" => $USUARIO
							],
							[
								"ID_INSTANCIA" => $id_instancia,
								"ID_USUARIO"   => $id_usuario,
								"ID_VISTA"     => $id_vista
							]
						);
					} else {
						// Insertar Vista
						$database->insert("TBL_SUPERADMIN_INSTANCIA_USUARIO_VISTA",
							[
								"ID_INSTANCIA" => $id_instancia,
								"ID_USUARIO"   => $id_usuario,
								"ID_VISTA"     => $id_vista,
								"ARCHIVADO"    => 0,
								"USUARIO_CREACION" => $USUARIO
							]
						);
					}

					// Verificar error en cada iteración de vista
					if($database->error()[2])
					{
						$codigo_error = "BD-WRITE-VIEW | " . $database->error()[1];
						$mensaje_error = "Error procesando vista ID $id_vista: " . $database->error()[2];
						$tipo_error = "CONSULTA SQL VISTAS";
						return false;
					}
				}
			}

			$other_returns["data_processed"] = $input_data;
			$other_returns["views_count"] = count($vistas);

			return true;
		}, true);

		// Respuesta al cliente
		if(!$mensaje_error)
		{
			$response = [
							"response" => "success",
							"title" => "¡Operación Exitosa!",
							"message" => "Módulo y sus permisos de vista asignados correctamente.",
							"data" => $other_returns
						];
		}
		else
		{
			// Log de errores
			$respuesta_log_errores = $database->action(function($database) use (&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $id_instancia_log, $USUARIO, $entidad)
			{
				// CAMBIO: Tabla KUBOTIX
				$database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
									[
										"ID_INSTANCIA" => $id_instancia_log,
										"TIPO" => $tipo_error,
										"CODIGO" => $codigo_error,
										"DESCRIPCION" => $mensaje_error,
										"RUTA_SERVICIO" => "POST::$entidad/intancia-usuario-modulo/",
										"UBICACION_ARCHIVO" => "instancia_usuario_modulo.php",
										"USUARIO_INCIDENCIA" => $USUARIO
									]
				);

				if ($database->error()[2])
				{
					$codigo_error = $database->error()[1];
					$mensaje_error = "Fallo crítico al registrar error.";
					return false;
				}

				$id_error = $database->id();
				return true;
			}, true);

			if($respuesta_log_errores)
			{
				$response = [
								"response" => "error",
								"title" =>  "No se pudo procesar la solicitud",
								"message" => "Ocurrió un error. <br><br> <b> Contacte a soporte. Ticket: <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
							];
			}
			else
			{
				$response = [
								"response" => "error",
								"title" => "Error Crítico del Sistema",
								"message" => "No se pudo guardar la información. CODIGO: <b>".$codigo_error."</b>"
							];
			}
		}

		print_r(json_encode($response));
	}, $entidad."_insert_instancia_usuario_modulo");

	/*
	* endpoint: POST /intancia-usuario-modulo-quitar/
	* input:   objeto JSON con ID_INSTANCIA, ID_USUARIO, ID_MODULO
	* output:  objeto JSON con el resultado de la operación
	*/

	$router->map('POST', "$entidad/intancia-usuario-modulo-quitar/", function() use ($entidad) {
		global $database, $USUARIO;

		$columnas_permitidas = ["ID_INSTANCIA", "ID_USUARIO", "ID_MODULO"];

		$codigo_error = null;
		$mensaje_error = null;
		$tipo_error = null;
		$other_returns = [];
		$id_instancia_log = 0;

		$json_objeto = file_get_contents("php://input");
		$input_data = json_decode($json_objeto, true);
		if (!is_array($input_data)) { $input_data = []; }

		$respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $USUARIO, &$input_data, &$columnas_permitidas, &$other_returns, &$id_instancia_log)
		{
			// 1. Validación de campos y datos requeridos
			$keys = array_keys($input_data);
			if(array_diff($keys, $columnas_permitidas))
			{
				$codigo_error = "VAL-001 | Campos no permitidos";
				$mensaje_error = "El payload contiene campos no válidos.";
				$tipo_error = "VALIDACIÓN DE PARÁMETROS";
				return false;
			}

			$id_instancia = isset($input_data["ID_INSTANCIA"]) ? (int)$input_data["ID_INSTANCIA"] : 0;
			$id_usuario   = isset($input_data["ID_USUARIO"]) ? (int)$input_data["ID_USUARIO"] : 0;
			$id_modulo    = isset($input_data["ID_MODULO"]) ? (int)$input_data["ID_MODULO"] : 0;

			$id_instancia_log = $id_instancia;

			if($id_instancia <= 0 || $id_usuario <= 0 || $id_modulo <= 0) {
				$codigo_error = "VAL-002 | Datos incompletos";
				$mensaje_error = "ID_INSTANCIA, ID_USUARIO e ID_MODULO son requeridos.";
				$tipo_error = "VALIDACIÓN DE DATOS";
				return false;
			}

			// 2. Verificar existencia del Módulo
			$existe_modulo = $database->get("TBL_SUPERADMIN_INSTANCIA_USUARIO_MODULO",
				["ID_INSTANCIA"],
				[
					"ID_INSTANCIA" => $id_instancia,
					"ID_USUARIO"   => $id_usuario,
					"ID_MODULO"    => $id_modulo
				]
			);

			if($database->error()[2]) {
				$codigo_error = "BD-READ-MOD | " . $database->error()[1];
				$mensaje_error = $database->error()[2];
				$tipo_error = "CONSULTA SQL LECTURA MÓDULO";
				return false;
			}

			if (!$existe_modulo) {
				$codigo_error = "LOG-001 | No encontrado";
				$mensaje_error = "El módulo no existe o no está asignado a este usuario.";
				$tipo_error = "LÓGICA DE NEGOCIO";
				return false;
			}

			// 3. Desactivar Módulo
			$database->update("TBL_SUPERADMIN_INSTANCIA_USUARIO_MODULO",
				[
					"ACTIVO" => 0,
					"ARCHIVADO" => 1,
					"USUARIO_ACTUALIZACION" => $USUARIO
				],
				[
					"ID_INSTANCIA" => $id_instancia,
					"ID_USUARIO"   => $id_usuario,
					"ID_MODULO"    => $id_modulo
				]
			);

			if($database->error()[2])
			{
				$codigo_error = "BD-WRITE-MOD | " . $database->error()[1];
				$mensaje_error = $database->error()[2];
				$tipo_error = "CONSULTA SQL ESCRITURA MÓDULO";
				return false;
			}

			// 4. Archivar Vistas del Módulo (Cascada)
			$vistas = $database->select("TBL_SUPERADMIN_VISTAS", ["ID"], [
				"ID_MODULO" => $id_modulo
			]);

			$vistas_archivadas = 0;

			if ($vistas) {
				foreach ($vistas as $vista) {
					$id_vista = $vista["ID"];

					// Verificar si el usuario tiene esta vista asignada
					$existe_vista = $database->get("TBL_SUPERADMIN_INSTANCIA_USUARIO_VISTA",
						["ID_INSTANCIA"],
						[
							"ID_INSTANCIA" => $id_instancia,
							"ID_USUARIO"   => $id_usuario,
							"ID_VISTA"     => $id_vista
						]
					);

					if ($existe_vista) {
						// Si existe, archivar
						$database->update("TBL_SUPERADMIN_INSTANCIA_USUARIO_VISTA",
							[
								"ARCHIVADO" => 1,
								"USUARIO_ACTUALIZACION" => $USUARIO
							],
							[
								"ID_INSTANCIA" => $id_instancia,
								"ID_USUARIO"   => $id_usuario,
								"ID_VISTA"     => $id_vista
							]
						);
						$vistas_archivadas++;
					}
					
					// Nota: Si no existe, no se hace nada (según lógica original)

					if($database->error()[2])
					{
						$codigo_error = "BD-WRITE-VIEW | " . $database->error()[1];
						$mensaje_error = "Error archivando vista ID $id_vista: " . $database->error()[2];
						$tipo_error = "CONSULTA SQL VISTAS";
						return false;
					}
				}
			}

			$other_returns["data_processed"] = $input_data;
			$other_returns["views_archived_count"] = $vistas_archivadas;

			return true;
		}, true);

		// Respuesta al cliente
		if(!$mensaje_error)
		{
			$response = [
							"response" => "success",
							"title" => "¡Desactivación Exitosa!",
							"message" => "Módulo desactivado y permisos de vista archivados correctamente.",
							"data" => $other_returns
						];
		}
		else
		{
			// Log de errores
			$respuesta_log_errores = $database->action(function($database) use (&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $id_instancia_log, $USUARIO, $entidad)
			{
				$database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
									[
										"ID_INSTANCIA" => $id_instancia_log,
										"TIPO" => $tipo_error,
										"CODIGO" => $codigo_error,
										"DESCRIPCION" => $mensaje_error,
										"RUTA_SERVICIO" => "POST::$entidad/intancia-usuario-modulo-quitar/",
										"UBICACION_ARCHIVO" => "instancia_usuario_modulo_quitar.php",
										"USUARIO_INCIDENCIA" => $USUARIO
									]
				);

				if ($database->error()[2])
				{
					$codigo_error = $database->error()[1];
					$mensaje_error = "Fallo crítico al registrar error.";
					return false;
				}

				$id_error = $database->id();
				return true;
			}, true);

			if($respuesta_log_errores)
			{
				$response = [
								"response" => "error",
								"title" =>  "No se pudo procesar la solicitud",
								"message" => "Ocurrió un error. <br><br> <b> Contacte a soporte. Ticket: <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
							];
			}
			else
			{
				$response = [
								"response" => "error",
								"title" => "Error Crítico del Sistema",
								"message" => "No se pudo guardar la información. CODIGO: <b>".$codigo_error."</b>"
							];
			}
		}

		print_r(json_encode($response));
	}, $entidad."_quitar_instancia_usuario_modulo");

// ================ DELETE INSTANCIA-USUARIO-MODULO ================= 
	$router->map( 'DELETE', "$entidad/intancia-usuario-modulo/", function(){
		global $database, $TOKEN, $INSTANCIA, $SESION_HASH, $SESION_ID, $USUARIO;
		$json = file_get_contents("php://input");
		$objeto = json_decode($json, true);
		if(!is_array($objeto))
		{
			$objeto_obj = json_decode($json);
			$objeto = [
				"ID_INSTANCIA" => isset($objeto_obj->ID_INSTANCIA) ? $objeto_obj->ID_INSTANCIA : null,
				"ID_USUARIO" => isset($objeto_obj->ID_USUARIO) ? $objeto_obj->ID_USUARIO : null,
				"ID_MODULO" => isset($objeto_obj->ID_MODULO) ? $objeto_obj->ID_MODULO : null
			];
		}
		$response = ["response" => "success"];
		$data = $database->update(
			"TBL_SUPERADMIN_INSTANCIA_USUARIO_MODULO",
			[
				"ACTIVO" => 0,
				"USUARIO_ACTUALIZACION" => $USUARIO
			],
			["AND" => [
				"ID_INSTANCIA" => isset($objeto["ID_INSTANCIA"]) ? $objeto["ID_INSTANCIA"] : null,
				"ID_USUARIO" => isset($objeto["ID_USUARIO"]) ? $objeto["ID_USUARIO"] : null,
				"ID_MODULO" => isset($objeto["ID_MODULO"]) ? $objeto["ID_MODULO"] : null
			]]
		);
		if($database->error()[1] > 0)
		{
			$response = ["response" => "error", "message" => $database->error()[2]];
			print_r(json_encode($response));
			return;
		}
		$response["operation"] = "UPDATE";
		$response["data"] = $objeto;
		print_r(json_encode($response));
	}, $entidad."_delete_instancia_usuario_modulo");


// ================ INSERT INSTANCIA-USUARIO ================= 
	$insert_instancia_usuario = new InsertDBOperation("TBL_SUPERADMIN_INSTANCIA_USUARIO", 
															["ID_INSTANCIA", "ID_USUARIO"]);
	$router->map( 'POST', "$entidad/intancia-usuario/", function(){
		global $insert_instancia_usuario;
		$response = $insert_instancia_usuario->execute();
		print_r(json_encode($response));
	}, $entidad."_insert_instancia_usuario");


// ================ DELETE INSTANCIA-USUARIO ================= 
	$router->map( 'DELETE', "$entidad/intancia-usuario/", function(){

		global $database, $TOKEN, $INSTANCIA, $SESION_HASH, $SESION_ID;

		$json 		= 	file_get_contents("php://input"); 
		$objeto 	= 	json_decode($json); 
		$response 	= 	array("response"=>"success"); 

		$data = $database->delete(
			"TBL_SUPERADMIN_INSTANCIA_USUARIO", // FROM
			["AND" => ["ID_INSTANCIA"=>$objeto->ID_INSTANCIA,
						"ID_USUARIO"=>$objeto->ID_USUARIO,
						]
					] //WHERE
		);

		$response["operation"] = "DELETE";
		$response["data"] = $objeto;
		$response["message"] = $data;
		print_r(json_encode($response));

	}, $entidad."_delete_instancia_usuario");

// ================ GET ALL NOTIFICACIONES BY ID INSTANCIA ================= 
	$get_all_notificaciones = new GetDBOperation("TBL_SUPERADMIN_NOTIFICACIONES");
	$get_all_notificaciones->columns = ["ID", "TBL_SUPERADMIN_NOTIFICACIONES.TITULO", "DESCRIPCION", "TIPO", "ACTIVO"];	
	$get_all_notificaciones->where = ["ID_INSTANCIA" => $_REQUEST["id_instancia"]];
	$router->map( 'GET', "$entidad/notificaciones/", function(){
		global $get_all_notificaciones;
		$response = $get_all_notificaciones->execute();
		print_r(json_encode($response));
	}, $entidad."_get_all_notificaciones");

// ================ GET NOTIFICACIONES BY TOKEN INSTANCIA ================= 
	$get_notificaciones_by_instancia = new GetByDBOperation("TBL_SUPERADMIN_NOTIFICACIONES");
	$get_notificaciones_by_instancia->join = ["[><]TBL_SUPERADMIN_INSTANCIAS" => ["ID_INSTANCIA" => "ID"]];	
	$get_notificaciones_by_instancia->columns = ["TBL_SUPERADMIN_NOTIFICACIONES.ID(ID_NOTIFICACION)", "TBL_SUPERADMIN_NOTIFICACIONES.TITULO", "DESCRIPCION", "TBL_SUPERADMIN_NOTIFICACIONES.ACTIVO", "TBL_SUPERADMIN_NOTIFICACIONES.TIPO", "NOMBRE(INSTANCIA)","ID_INSTANCIA"];	
	$router->map( 'GET', "$entidad/notificaciones/bytokeninstancia/", function(){
		global $get_notificaciones_by_instancia, $database;
		$where = ["HASH" => $_REQUEST["hash_instancia"], "TBL_SUPERADMIN_NOTIFICACIONES.ACTIVO" => 1];
		
		$response = ["response" => "success", "message" => "Datos obtenidos", "data"=>[]];
		
		//sweetalert
		$tipo = ["TBL_SUPERADMIN_NOTIFICACIONES.TIPO" => "sweetalert"];
		$get_notificaciones_by_instancia->where = array_merge($where, $tipo);
		$sweetalert = $get_notificaciones_by_instancia->execute();
		$response["data"]["sweetalert"] = $sweetalert;
		$instancia=$sweetalert['data']['ID_INSTANCIA'];
		
		//alert_fijo
		$tipo = ["TBL_SUPERADMIN_NOTIFICACIONES.TIPO" => "alert-fijo"];
		$get_notificaciones_by_instancia->where = array_merge($where, $tipo);
		$alert_fijo = $get_notificaciones_by_instancia->execute();
		$response["data"]["alert_fijo"] = $alert_fijo;


		//sweetalertred
		$tipo = ["TBL_SUPERADMIN_NOTIFICACIONES.TIPO" => "sweetalertred"];
		$get_notificaciones_by_instancia->where = array_merge($where, $tipo);
		$alert_fijo = $get_notificaciones_by_instancia->execute();
		$response["data"]["sweetalertred"] = $alert_fijo;
		

		//campana
		$get_notificaciones_by_instancia = new GetDBOperation("TBL_SUPERADMIN_NOTIFICACIONES");
		$get_notificaciones_by_instancia->join = ["[><]TBL_SUPERADMIN_INSTANCIAS" => ["ID_INSTANCIA" => "ID"]];	
		$get_notificaciones_by_instancia->columns = ["TBL_SUPERADMIN_NOTIFICACIONES.ID(ID_NOTIFICACION)", "TBL_SUPERADMIN_NOTIFICACIONES.TITULO", "DESCRIPCION", "TBL_SUPERADMIN_NOTIFICACIONES.ACTIVO", "NOMBRE(INSTANCIA)", "VISTO"];	
		$tipo = ["TBL_SUPERADMIN_NOTIFICACIONES.TIPO" => "campana", "ORDER"=>["VISTO"=>"ASC","TBL_SUPERADMIN_NOTIFICACIONES.FECHA_ACTUALIZACION"=>"DESC"]];
		$get_notificaciones_by_instancia->where = array_merge($where, $tipo);
		$campana = $get_notificaciones_by_instancia->execute();
		$response["data"]["campana"] = $campana;

		print_r(json_encode($response));

	}, $entidad."_get_notificaciones_by_instancia");

// ================ GET SINGLE NOTIFICACION ================= 
	$get_single_notificacion = new GetByDBOperation("TBL_SUPERADMIN_NOTIFICACIONES");
	$get_single_notificacion->join = ["[><]TBL_SUPERADMIN_INSTANCIAS" => ["ID_INSTANCIA" => "ID"]];	
	$get_single_notificacion->columns = ["TBL_SUPERADMIN_NOTIFICACIONES.ID", "TBL_SUPERADMIN_NOTIFICACIONES.TITULO", "DESCRIPCION", "TIPO", "TBL_SUPERADMIN_NOTIFICACIONES.ACTIVO", "NOMBRE(INSTANCIA)"];	
	$get_single_notificacion->where = ["TBL_SUPERADMIN_NOTIFICACIONES.ID" => $_REQUEST["id"]];
	$router->map( 'GET', "$entidad/notificacion/", function(){
		global $get_single_notificacion;
		$response = $get_single_notificacion->execute();
		print_r(json_encode($response));
	}, $entidad."_get_single_notificacion");

// =============== INSERT NOTIFICACION ==================
	
	$superadmin_insert_notificacion = new InsertDBOperation("TBL_SUPERADMIN_NOTIFICACIONES",["ID_INSTANCIA","TITULO","DESCRIPCION","ACTIVO", "TIPO"]);
	$superadmin_insert_notificacion->add_external_value("USUARIO_CREACION", $USUARIO);
	$router->map("POST","$entidad/notificacion/",function() { 
		global $superadmin_insert_notificacion, $database;
		$response = $superadmin_insert_notificacion->execute();
		print_r(json_encode($response));
	}, $entidad."_superadmin_insert_notificacion");

// =============== UPDATE NOTIFICACION ==================

	$superadmin_update_notificacion = new UpdateDBOperation("TBL_SUPERADMIN_NOTIFICACIONES",["TITULO","DESCRIPCION","ACTIVO"],"ID");
	$superadmin_update_notificacion->add_external_value("USUARIO_ACTUALIZACION", $USUARIO);
	$router->map("PUT","$entidad/notificacion/", function() {
		global $superadmin_update_notificacion, $database, $INSTANCIA;
		$response = $superadmin_update_notificacion->execute();
		print_r(json_encode($response));
	}, $entidad."_superadmin_update_notificacion");


// ================ GET INSTANCIA CONFIGS ===================
	$router->map('GET', "$entidad/instancia_config/", function() {
		GLOBAL $database, $INSTANCIA;
		$configs = $database->select(
			'TBL_SUPERADMIN_INSTANCIA_CONFIG',
			['ID', 'ID_INSTANCIA', 'ID_MODULO', 'KEY', 'VALUE', 'DESCRIPCION'],
			['ID_INSTANCIA' => $INSTANCIA]
		);
		echo json_encode($configs);
	}, $entidad."_superadmin_get_instanica_config");


// ================ EMAIL NOTIFICACIÓN DE VENCIMIENTO ================= 
	$router->map( 'GET', "$entidad/email_notificacion_vecimiento/", function(){
		global $database, $mailjet, $mailjet_resources;

		$debug_mode = $_REQUEST["debug"];
		if ($debug_mode == "true") {
			$bcc = [
					'Bcc' => [
		            	[
		            		'Email' => "hipolito.ruiz@clevertechnology.com.mx",
		            		'Name' => "Hipólito Ruiz"
		            	],
		            	[
		            		'Email' => "daniel.corona@clevertechnology.com.mx",
		            		'Name' => "Daniel Corona"
		            	],
		          	]
		          ];
		}
		$response = array("response"=>"success"); 

		$users = [
			[
				"EMAIL"=>"direccion@ardenes.mx",
				"NOMBRE"=>"Ardenes",
				"DOMINIO"=>"ardenes.mx",
				"COSTO"=>"$4,176mxn",
				"EXPIRA"=>"13 de septiembre de 2021",
				"CONCEPTO"=>"Clever App Sitio Web - $4,176"
			],
			[
				"EMAIL"=>"adriana.reyes@lillasfarvel.com",
				"NOMBRE"=>"Lillas Farvel",
				"DOMINIO"=>"lillasfarvel.com",
				"COSTO"=>"$8,361mxn",
				"EXPIRA"=>"18 de agosto de 2021",
				"CONCEPTO"=>"Clever App Tienda Línea - $6,969 <br> 2 direcciones de correo electrónico - $1,392"
			],
			// [
			// 	"EMAIL"=>"info@comptelg.com",
			// 	"NOMBRE"=>"Comptelg",
			// 	"DOMINIO"=>"comptelg.com",
			// 	"COSTO"=>"$3,600mxn",
			// 	"EXPIRA"=>"18 de agosto de 2021"
			// ],
		];



		// for ($i=0; $i < 1; $i++) { 
		for ($i=0; $i < count($users); $i++) { 
			$body = [
			    'Messages' => [
			      [
			        'From' => [
			          'Email' => "noreplay@clevercloudapp.com",
			          'Name' => "Clever Cloud®️"
			        ],
			        'To' => [
			          [
			          	// 'Email' => "polo.ruiz.theone@gmail.com",
		            	// 	'Name' => "Polo"
			            'Email' => $users[$i]["EMAIL"],
			            'Name' => $users[$i]["NOMBRE"]
			          ]
			        ],
			        'Variables' => $users[$i],		        
			        'TemplateID' => 4527511, // ID template
			        'TemplateLanguage' => true,
			        'Subject' => "Atención - tu panel de Clever Cloud®️ está a punto de expirar"
			      ]
			    ]
			  ];

			if ($debug_mode == "true") {
				$body[Messages][0] = array_merge($body[Messages][0], $bcc);
			}

			var_dump($body[Messages][0]["To"][0]["Email"]); // Descomentar para ver lista de correos
			// var_dump($body[Messages][0]["Bcc"][0]["Email"]); // Descomentar para ver lista de correos
			
			$email_result = $mailjet->post($mailjet_resources::$Email, ['body' => $body]);
			

			if ($email_result->getData()["Messages"][0]["Status"] == "success" ) {
				$messageid = $email_result->getData()["Messages"][0]["To"][0]["MessageID"];

			}
			else{
				print_r(json_encode($email_result->getData()));
			}

		}

		$response = array("message"=>"Se enviaron " . count($users) . " mensajes"); 
		print_r(json_encode($response));
		
		

	}, $entidad."_email_notificacion_vecimiento");


	
// ================ GET NOTIFICACIONES ===================
	$router->map('GET', "$entidad/notificaciones_agotar/", function() {
		GLOBAL $database;
		$data = $database ->query("SELECT TBL_SUPERADMIN_MODULOS.ID AS ID, 
											TBL_SUPERADMIN_INSTANCIA_MODULO.ID_INSTANCIA AS INSTANCIA, 
											TBL_SUPERADMIN_INSTANCIAS.NOMBRE AS NOMBRE  
									FROM TBL_SUPERADMIN_MODULOS, TBL_SUPERADMIN_INSTANCIA_MODULO, TBL_SUPERADMIN_INSTANCIAS 
									WHERE TBL_SUPERADMIN_MODULOS.ID = TBL_SUPERADMIN_INSTANCIA_MODULO.ID_MODULO
		 								AND TBL_SUPERADMIN_MODULOS.KEY = 'inventario' 
		 								AND TBL_SUPERADMIN_INSTANCIAS.ID = TBL_SUPERADMIN_INSTANCIA_MODULO.ID_INSTANCIA")->fetchAll();

		foreach ($data as $key => $value) {
			$instancia = $value['INSTANCIA'];
			/* echo $instancia."\n"; */
			$notificacion = $database ->query("SELECT ID FROM TBL_SUPERADMIN_NOTIFICACIONES WHERE ID_INSTANCIA = $instancia AND MOTIVO = 'inventario_agotar'")->fetchAll();
			if(count($notificacion) == 0){
				 $database->insert("TBL_SUPERADMIN_NOTIFICACIONES", [
					"TITULO" => "Productos por agotarse",
					"DESCRIPCION" => "¿Quieres revisarlos?",
					"TIPO" => "sweetalert",
					"MOTIVO" => "inventario_agotar",
					"ID_INSTANCIA" => $instancia
				]);
				/* echo $database->last(); */
				$account_id = $database->id();
				/* echo $account_id."\n";  */
			}else{
				$account_id= $notificacion[0]["ID"];
			}		
			$inventario =$database->query("SELECT * FROM TBL_INVENTARIO_EXISTENCIAS,TBL_INVENTARIO_PRODUCTOS WHERE CANTIDAD <= LIMITE AND TBL_INVENTARIO_PRODUCTOS.ID =ID_PRODUCTO AND ACTIVO = 1 AND CONTABLE = 'T' AND TBL_INVENTARIO_EXISTENCIAS.ID_INSTANCIA = $instancia")->fetchALL(); 
			if(count($inventario)>0){
				$database->update("TBL_SUPERADMIN_NOTIFICACIONES",
					[
						"ACTIVO"=>1
					],
					[
						"ID"=> $account_id,
						"ID_INSTANCIA"=>$instancia
					]);
				echo "ACTIVO \n";
			} else{
				$database->update("TBL_SUPERADMIN_NOTIFICACIONES",
				[
					"ACTIVO"=>0
				],
				[
					"ID"=> $account_id,
					"ID_INSTANCIA"=>$instancia	
				]);
				echo "INACTIVO \n";
			} 
		} 
		
		//echo json_encode($response);
	}, $entidad."_superadmin_get_notificaciones_agotar");

	
// ================ GET INSTANCIA ================= 
    $get_single_instancias = new GetByDBOperation("TBL_SUPERADMIN_INSTANCIAS");
    $get_single_instancias->columns = ["TITULO"];
    $get_single_instancias->where = ["ID" =>$INSTANCIA];
    $router->map( 'GET', "$entidad/instancia/", function(){
        global $get_single_instancias;
        $response = $get_single_instancias->execute();
        print_r(json_encode($response));
    }, $entidad."_get_single_instancias");
	

// ================ GET SINGLE USUARIO SIN ID ================= 

	$get_single_usuario_no_id = new GetByDBOperation("TBL_SUPERADMIN_USUARIOS");
	$get_single_usuario_no_id->columns = ["ID", "NOMBRE", "USUARIO", "EMAIL","IMAGEN","TELEFONO"];
	$get_single_usuario_no_id->where = ["TBL_SUPERADMIN_USUARIOS.ID" => $USUARIO];
	$router->map( 'GET', "$entidad/usuario_profile/", function(){
		global $get_single_usuario_no_id;
		$response = $get_single_usuario_no_id->execute();
		print_r(json_encode($response));
	}, $entidad."_get_single_usuario_no_id");

// ================ GET INSTANCIAS  ================= 
	$getall_instanciascliente = new GetDBOperation("TBL_SUPERADMIN_INSTANCIAS");
	$getall_instanciascliente->columns = ["TITULO"];
	$getall_instanciascliente->join = ["[><]TBL_SUPERADMIN_INSTANCIA_USUARIO" => ["ID" => "ID_INSTANCIA"]];
	$getall_instanciascliente->where = ["TBL_SUPERADMIN_INSTANCIA_USUARIO.ID_USUARIO" => $USUARIO];
	$router->map( 'GET', "$entidad/instancias_cliente/", function(){
		global $getall_instanciascliente , $database;
		$response = $getall_instanciascliente->execute();
		print_r(json_encode($response));
	}, $entidad."_getall_instanciascliente");

// ====================== UPDATE USUARIO ================
	$superadmin_update_usuario = new UpdateDBOperation("TBL_SUPERADMIN_USUARIOS",["NOMBRE","TELEFONO","EMAIL","IMAGEN"],"ID");
	$superadmin_update_usuario->add_external_value("USUARIO_ACTUALIZACION", $USUARIO);

	$router->map("PUT","$entidad/usuario/", function() {
		
		global $superadmin_update_usuario, $database, $INSTANCIA;

		$json =	file_get_contents("php://input"); 
		$modulo =	json_decode($json);


		$response = $superadmin_update_usuario->execute();
		print_r(json_encode($response));

	}, $entidad."_superadmin_update_usuario");

//====================== CAMBIAR CONTRASEÑA PANEL ===========
	$router->map( 'GET', "$entidad/password/", function() {
		global $database, $INSTANCIA, $USUARIO;
		
		 $json 	= 	file_get_contents("php://input");
		$data   =	json_decode($json);
		$actual = $_REQUEST["actual"];
		$password = $_REQUEST["nueva"];

		$usuario = $database->get(
			"TBL_SUPERADMIN_USUARIOS", // FROM 
			//INNER JOIN
			[
				
				"TBL_SUPERADMIN_USUARIOS.NOMBRE(NOMBRE_USUARIO)",
				"TBL_SUPERADMIN_USUARIOS.PASSWORD",
				"TBL_SUPERADMIN_USUARIOS.USUARIO",
				"TBL_SUPERADMIN_USUARIOS.EMAIL",
				
					
			], // SELECT
			["ID"=>$USUARIO] //WHERE
		); 
		
		$verify = password_verify($actual, $usuario["PASSWORD"]);

		
		if ( ! $verify ) {
			$response["response"]	=	"warning";
			$response["message"]	=	"Contraseña inválida, vuleva a escribir su contraseña";
		}else{
			$password = password_hash($password, PASSWORD_DEFAULT);
			$data = $database->update(
				"TBL_SUPERADMIN_USUARIOS", 
				[
					"PASSWORD" => $password,
					"TOKEN" => NULL,
				], 
				["ID"=> $USUARIO] 
			);
			
			$response["response"]	=	"success";
			$response["message"]	=	"Contraseña cambiada";
		}

		
		echo (json_encode($response));
	});

	// ================ GET SINGLE USUARIO-BY-EMAIL ================= 

	$get_superadmin_usuario_by_email = new GetByDBOperation("TBL_SUPERADMIN_USUARIOS");
	$get_superadmin_usuario_by_email->columns = ["ID", "NOMBRE", "USUARIO", "EMAIL", "NOTAS"];
	$get_superadmin_usuario_by_email->where = ["TBL_SUPERADMIN_USUARIOS.EMAIL" => $_REQUEST["email"]];
	$router->map( 'GET', "$entidad/usuario_by_email/", function(){
		global $get_superadmin_usuario_by_email;
		$response = $get_superadmin_usuario_by_email->execute();
		print_r(json_encode($response));
	}, $entidad."_get_superadmin_usuario_by_email");

// ================ GET CLIENTE ================= 
	$router->map( 'GET', "$entidad/stripe/cliente/", function(){
		global  $INSTANCIA,$database,$stripe,$USUARIO;
		$response = ["response" => "error", "message" => "No se encuentran datos con estos parámetros", "errors" => "No hay datos para esta combinación de parámetros"];
		$usuario = $database->get("TBL_SUPERADMIN_INSTANCIAS",["CUSTOMER_STRIPE_ID(id)","TITULO"],["TBL_SUPERADMIN_INSTANCIAS.ID"=>$INSTANCIA]); 
		$mail= $database->get("TBL_SUPERADMIN_USUARIOS",["EMAIL"],["ID"=>$USUARIO]);
		if(is_null($usuario["id"])){
				$response = ["response" => "success", "message" => "Cliente registrado", "data" => []];	
				$estado=$stripe->customers->create([
					'name' =>  $usuario['TITULO'],
					"email" => $mail['EMAIL'],
					"metadata" => ["instancia_id" => $INSTANCIA],
					'description' => $usuario['TITULO'],
					"preferred_locales" => [
						"es-419"],
				  ]); 
				$id_cliente = $estado->id;
				$database -> update("TBL_SUPERADMIN_INSTANCIAS", ["CUSTOMER_STRIPE_ID"=>  $id_cliente],["ID" => $INSTANCIA]);
				$response["data"]= $id_cliente;
			}
			else{
				$response = ["response" => "success", "message" => "Datos obtenidos", "data" => []];	
					$response["data"]=$usuario["id"];
			} 
		print_r(json_encode($response));
	}, $entidad."_stripe_get_cliente");

// ================ GET PRECIOS STRIPE ================= 
	$router->map( 'GET', "$entidad/stripe/precios/", function(){
		global $stripe ,$database,$INSTANCIA;
		$id_instnacia = $_REQUEST["id_instancia"];
		if(is_null($id_instnacia)){
			$id_instnacia = $INSTANCIA;
		}
		$response = ["response" => "error", "message" => "No se encuentran datos con estos parámetros", "errors" => "No hay datos para esta combinación de parámetros"];
		$data= $database->select("TBL_SUPERADMIN_INSTANCIA_PRICING_STRIPE",// FROM 
			//INNER JOIN
			[	
				"ID",
				"PRICING_ID_STRIPE",
				"NOMBRE_PRODUCTO",
				"PRECIO",
				"CATEGORIA",
				"DESCRIPCION",
				"LOGO",
			], // SELECT
			["ID_INSTANCIA"=>$id_instnacia] //WHERE
		); 
		$response = ["response" => "success", "message" => "Datos obtenidos", "data" => []];
		$response["suma"]= $database->sum("TBL_SUPERADMIN_INSTANCIA_PRICING_STRIPE", "PRECIO", ["ID_INSTANCIA"=>$id_instnacia]);

		 $response["data"] = $data;
	 	print_r(json_encode($response));  
	}, $entidad."_stripe_get_precios");

	// ================ GET SINGLE PRECIO STRIPE ================= 
	$get_single_precios_stripe = new GetByDBOperation("TBL_SUPERADMIN_INSTANCIA_PRICING_STRIPE");
	$get_single_precios_stripe->join = ["[><]TBL_SUPERADMIN_INSTANCIAS" => ["ID_INSTANCIA" => "ID"]];	
	$get_single_precios_stripe->columns = ["TBL_SUPERADMIN_INSTANCIA_PRICING_STRIPE.ID", "TBL_SUPERADMIN_INSTANCIA_PRICING_STRIPE.PRICING_ID_STRIPE", "TBL_SUPERADMIN_INSTANCIA_PRICING_STRIPE.NOMBRE_PRODUCTO", "TBL_SUPERADMIN_INSTANCIA_PRICING_STRIPE.PRECIO"];	
	$get_single_precios_stripe->where = ["TBL_SUPERADMIN_INSTANCIA_PRICING_STRIPE.ID" => $_REQUEST["id"]];
	$router->map( 'GET', "$entidad/stripe/precio/", function(){
		global $get_single_precios_stripe;
		$response = $get_single_precios_stripe->execute();
		print_r(json_encode($response));
	}, $entidad."_get_single_precios_stripe");

// ================ UPDATE PRECIOS STRIPE =================
	$superadmin_update_precios_stripe = new UpdateDBOperation("TBL_SUPERADMIN_INSTANCIA_PRICING_STRIPE",["NOMBRE_PRODUCTO","PRECIO"],"ID");
	$router->map("PUT","$entidad/stripe/precios/", function() {
		global $superadmin_update_precios_stripe, $database, $INSTANCIA;
		$response = $superadmin_update_precios_stripe->execute();
		$response["last"] = $database -> last();
		print_r(json_encode($response));
	}, $entidad."_superadmin_update_precios_stripe");

// ================ INSERT PRECIOS STRIPE =================
	$superadmin_insert_precios_stripe = new InsertDBOperation("TBL_SUPERADMIN_INSTANCIA_PRICING_STRIPE",["NOMBRE_PRODUCTO","PRECIO","PRICING_ID_STRIPE","ID_INSTANCIA", "LOGO"]);
	$router->map("POST","$entidad/stripe/precios/",function() { 
		global $superadmin_insert_precios_stripe, $database;
		$response = $superadmin_insert_precios_stripe->execute();
		print_r(json_encode($response));
	}, $entidad."_superadmin_insert_precios_stripe");

// ================ GET SUSCIPCION ================= 
$router->map( 'GET', "$entidad/stripe/suscripciones/", function(){
	global $stripe, $INSTANCIA,$database,$USUARIO;
	$response = ["response" => "error", "message" => "No se encuentran datos con estos parámetros", "errors" => "No hay datos para esta combinación de parámetros"];
	$customer=$_REQUEST["customer"];
	$precios = array();
	$suscripcion = $database->get("TBL_SUPERADMIN_SUSCRIPCIONES_INSTANCIA",["ID","ID_SUSCRIPCION_STRIPE"], ["ID_INSTANCIA"=>$INSTANCIA,"STATUS[!]" => ['cancelada','expiro']]); 
	//var_dump($database->last());
	 if($suscripcion["ID"] != NULL){
		$suscripcion=$stripe->subscriptions->retrieve($suscripcion["ID_SUSCRIPCION_STRIPE"],[]);
		$pago=$stripe->invoices->retrieve($suscripcion["latest_invoice"],[]);
		$intencion=$stripe->paymentIntents->retrieve($pago["payment_intent"],[]);
		$response =["response" => "success", "message" => "Datos obtenidos"];
		$response["data"] = ['clientSecret' => $intencion["client_secret"],];		
	}else{
		$data= $database->select("TBL_SUPERADMIN_INSTANCIA_PRICING_STRIPE",["PRICING_ID_STRIPE"],["ID_INSTANCIA"=>$INSTANCIA]); 
		foreach ($data as $key => $value) {
			$precio['price'] = $value["PRICING_ID_STRIPE"] ;
			array_push($precios,$precio);
		}
		   $subscription = $stripe->subscriptions->create([
			'customer' => $customer,
			'items' => [	
				[$precios]
			],
			'metadata' => ['instancia_id'=>$INSTANCIA],
			'payment_behavior' => 'default_incomplete',
			'expand' => ['latest_invoice.payment_intent'],
		]); 
		$database->insert("TBL_SUPERADMIN_SUSCRIPCIONES_INSTANCIA", [
			"ID_INSTANCIA" => $INSTANCIA,
			"PERIODICIDAD" => "Mensual",
			"ID_SUSCRIPCION_STRIPE"=>  $subscription->id,
			"USUARIO_CREACION"=> $USUARIO,
			"STATUS"=>"creada"
		]);
		$database->update(
			"TBL_SUPERADMIN_INSTANCIA_CONTROL_PAGOS", 
			[
				"ID_SUSCRIPCION" =>  $subscription->id, 
			], 
			["ID_INSTANCIA"=> $INSTANCIA,]
		); 
		$response =["response" => "success", "message" => "Datos obtenidos", "data" => []];
		$response["data"] = [
			'subscriptionId' => $subscription->id,
			'clientSecret' => $subscription->latest_invoice->payment_intent->client_secret
		];
	}   
	 print_r(json_encode($response));    
}, $entidad."_stripe_get_suscripciones");

// ================ GET SUSCIPCION-ACTIVA ================= 
$router->map( 'GET', "$entidad/stripe/suscripcion_activa/", function(){
	global $stripe, $INSTANCIA,$database;
	$response = ["response" => "error", "message" => "No se encuentran datos con estos parámetros", "errors" => "No hay datos para esta combinación de parámetros"];
	$subscription=$stripe->subscriptions->all(['status' => 'active']);
	foreach ($subscription as $key => $suscripcion) {	
		if($suscripcion["metadata"]["instancia_id"] == $INSTANCIA) {
			$response = ["response" => "success", "message" => "Datos obtenidos", "data" => []];
			$pago=$stripe->invoices->retrieve($suscripcion["latest_invoice"],[]);
			$intencion=$stripe->paymentIntents->retrieve(
				$pago["payment_intent"],
				[]
			  );
			$response["data"] =$intencion;
			break;
		}
	}
	 print_r(json_encode($response));    
}, $entidad."_stripe_get_suscripcion_activa");

// ================ GET CONTROL-PAGOS-SUSCRIPCION  ================= 
	$getall_control_pagos= new GetDBOperation("TBL_SUPERADMIN_INSTANCIA_CONTROL_PAGOS");
	$getall_control_pagos->columns = ["STATUS","FECHA","ID_SUSCRIPCION"];
	$getall_control_pagos->where = ["ID_INSTANCIA" => $INSTANCIA];
	$router->map( 'GET', "$entidad/stripe/contol_pagos/", function(){
		global $getall_control_pagos , $database;
		$response = $getall_control_pagos->execute();
		print_r(json_encode($response));
	}, $entidad."_getall_control_pagos");
// ================ GET NOTIFICACION CADUCIDAD  ================= 
	$router->map( 'GET', "$entidad/stripe/notificacion_caducidad/", function(){
		global  $database;
		$database->update("TBL_SUPERADMIN_NOTIFICACIONES", ["ACTIVO" => 0], 
			["TITULO" =>  "¡Tu método de pago esta por expirar!"]
		  );
		 $data= $database->select("TBL_SUPERADMIN_METODOS_PAGO",["ID_INSTANCIA","EXPIRACION"],
		 	[
				"EXPIRACION[<>]" =>  [date("Y-m-d"), date("Y-m-d",  mktime(0, 0, 0, date("m"), date("d")+15,   date("Y")))]
			] 
		);
		foreach ($data as $key => $value) {
			$noti= $database->select("TBL_SUPERADMIN_NOTIFICACIONES",// FROM 
			//INNER JOIN
			[	
				"ID_INSTANCIA",
			],[
				"TITULO" =>  "¡Tu método de pago esta por expirar!",
				"ID_INSTANCIA"=>$value["ID_INSTANCIA"]
			] 
		);
		if(count($noti) == 0){
			$database->insert("TBL_SUPERADMIN_NOTIFICACIONES", [
				"ID_INSTANCIA" => $value["ID_INSTANCIA"],
				"TIPO" => "alert-fijo",
				"TITULO"=>  "¡Tu método de pago esta por expirar!",
				"DESCRIPCION"=> "Renueva tu método de pago antes de que expire tu suscripción"
				
			  ]);
			}else{
				$database->update(
					"TBL_SUPERADMIN_NOTIFICACIONES", 
					[
					  "ACTIVO" => 1, 	  
					], 
					["ID_INSTANCIA"=> $value["ID_INSTANCIA"],
					"TITULO"=>  "¡Tu método de pago esta por expirar!"
					]
				  );
			}
		} 
		$response["data"]=$data;
		print_r(json_encode($response)); 
	}, $entidad."_get_notifiaciones_caducidad");

// ================ GET NOTIFICACION EXPIRA ================= 
	$router->map( 'GET', "$entidad/stripe/notificacion_expiracion/", function(){
		global  $database, $mailjet, $mailjet_resources;
		/* $get_sitio_mail = new GetByDBOperation("TBL_WEBSITE_SITIOS");
		$get_sitio_mail->columns = ["ID", "NOMBRE", "DOMINIO", "EMAILS"];
		$get_sitio_mail->where = ["ID_INSTANCIA" => $INSTANCIA];
		$response = $get_sitio_mail->execute(); */ // Cambiar esto Para hacer dinamico el correo va dentro de forech
		$database->update(
			"TBL_SUPERADMIN_NOTIFICACIONES", 
			[
			  "ACTIVO" => 0, 			  
			], 
			["TITULO" =>  "¡Tu suscripción expiro!"]
		  );
		$data= $database->select("TBL_SUPERADMIN_INSTANCIA_CONTROL_PAGOS",// FROM 
			//INNER JOIN
			[	
				"ID_INSTANCIA",
				"FECHA"
			],[
				"STATUS" => ["pendiente","rechazado"],
				"FECHA[<]" =>  date("Y-m-d"),
				"FECHA[<>]" =>  [date("Y-m-d",  mktime(0, 0, 0, date("m"), date("d")-15,   date("Y"))),date("Y-m-d")]
			] // SELECT
		);
		 foreach ($data as $key => $value) {	
			$noti= $database->select("TBL_SUPERADMIN_NOTIFICACIONES",// FROM 
				[	
					"ID_INSTANCIA",
				],[
					"TITULO" =>  "¡Tu suscripción expiro!",
					"ID_INSTANCIA" => $value["ID_INSTANCIA"]
				] // SELECT
			);
			$database->update(
				"TBL_SUPERADMIN_SUSCRIPCIONES_INSTANCIA", 
				[
				  "STATUS" => "vencida", 			  
				], 
				["ID_INTANCIA" =>  $value["ID_INSTANCIA"]]
			  );
			$additional_variables = ["name"=>"Jared", "user"=>"Jared", "pass"=>"holamundo"];
		$body = [
		    'Messages' => [
		      [
		        'From' => [
		          'Email' => "noreplay@clevertechnology.com.mx",
		          'Name' => "Clever Technology"
		        ],
		        'To' => [
		          [
		            'Email' => 'edwinjared71@gmail.com',
		            'Name' => 'Jared'
		          ]
		        ],
		        'TemplateID' => 4527497, // Id de template de bienvenida
		        'TemplateLanguage' => true,
		        'Subject' => "Tu suscripción expiro",
		        'Variables' => $additional_variables
		      ]
		    ]
		  ];
		$email_result = $mailjet->post($mailjet_resources::$Email, ['body' => $body]);
		 print_r(json_encode($email_result->getData()));
		
		if ($email_result->getData()["Messages"][0]["Status"] == "success" ) {
			$messageid = $email_result->getData()["Messages"][0]["To"][0]["MessageID"];
		}
		$response = array("message"=>"Se envió mensaje");
		if(count($noti) == 0){
			$database->insert("TBL_SUPERADMIN_NOTIFICACIONES", [
				"ID_INSTANCIA" => $value["ID_INSTANCIA"],
				"TIPO" => "sweetalert",
				"TITULO"=>  "¡Tu suscripción expiro!",
				"DESCRIPCION"=> "Renueva tu método de pago "
				]);
			}else{
				$database->update(
					"TBL_SUPERADMIN_NOTIFICACIONES", 
					[
					  "ACTIVO" => 1, 
					], 
					["ID_INSTANCIA"=> $value["ID_INSTANCIA"],
					"TITULO"=>  "¡Tu suscripción expiro!"
					]
				  );
			}
		} 
		$response["data"]=$data;
		print_r(json_encode($response)); 
	}, $entidad."_get_notificacion_expiracion");
//================== CIERRE PLATAFORMA =========
$router->map( 'GET', "$entidad/stripe/cierre_plataforma/", function(){
	global  $database;
	$data= $database->select("TBL_SUPERADMIN_INSTANCIA_CONTROL_PAGOS",// FROM 
		//INNER JOIN
		[	
			"ID_INSTANCIA",
			"FECHA"
		],[
			"STATUS" => ["pendiente","rechazado"],
			"FECHA[<=]" =>  date("Y-m-d",  mktime(0, 0, 0, date("m"), date("d")-15,   date("Y"))),
			
		] // SELECT
	);
	
	 foreach ($data as $key => $value) {	
		$noti= $database->select("TBL_SUPERADMIN_NOTIFICACIONES",// FROM 
			[	
				"ID_INSTANCIA",
			],[
				"TITULO" =>  "¡Tu suscripción a sido cancelada!",
				"ID_INSTANCIA" => $value["ID_INSTANCIA"]
			] // SELECT
		);
		if(count($noti) == 0){
			$database->insert("TBL_SUPERADMIN_NOTIFICACIONES", [
				"ID_INSTANCIA" => $value["ID_INSTANCIA"],
				"TIPO" => "sweetalertred",
				"TITULO"=>  "¡Tu suscripción a sido cancelada!",
				"DESCRIPCION"=> "Si desea reactivar su suscripción pongase en contacto con Clever"
				]);
			}else{
				$database->update(
					"TBL_SUPERADMIN_NOTIFICACIONES", 
					[
					"ACTIVO" => 1, 
					], 
					["ID_INSTANCIA"=> $value["ID_INSTANCIA"],
					"TITULO"=>  "¡Tu suscripción a sido cancelada!"
					]
				);
				$database->update(
					"TBL_SUPERADMIN_NOTIFICACIONES", 
					[
					"ACTIVO" => 1, 
					], 
					["ID_INSTANCIA"=> $value["ID_INSTANCIA"],
					"TITULO"=>  "¡Tu suscripción a sido cancelada!"
					]
				);
		}
	}  
	$response["data"]=$data;
	print_r(json_encode($response)); 
}, $entidad."_get_cierre_plataforma");

// ================ GET TIMEOUT SESSION =================

	$router->map( 'GET', "$entidad/timeout_session/", function(){
		global  $database;

		$timeout = $database->select("TBL_SUPERADMIN_INSTANCIAS", ["TIMEOUT_SESSION"], ["ID" => $_GET["id"]]);

		echo json_encode($timeout);
	}, $entidad."_get_timeout_session");

// ====== GET VISTA Y MODULO DE VENTANA ACTUAL =========
	$router->map('GET', "$entidad/modulo_vista_actual/", function(){
		global $database;
		$data = $database->select("TBL_SUPERADMIN_VISTAS",["[><]TBL_SUPERADMIN_MODULOS" => ["ID_MODULO" => "ID"]],["TBL_SUPERADMIN_VISTAS.ID","TBL_SUPERADMIN_VISTAS.ID_TOP_GROUP","ID_MODULO","TBL_SUPERADMIN_VISTAS.NOMBRE(VISTA)","TBL_SUPERADMIN_MODULOS.NOMBRE(MODULO)"],["TBL_SUPERADMIN_VISTAS.SCRIPT" => $_REQUEST["view"]]);
		$response = ["response" => "success", "data" => $data];
		//$response["last"] = $database->last();
		print_r(json_encode($response));
	}, $entidad."_modulo_vista_actual_");

// ========= GET IMAGEN E ICONO DE INSTANCIA PARA LEFTNAV ============
	$router->map('GET', "$entidad/get_imagen/icono/instancia/", function(){
		global $database;
		$response["response"] = "success";
		$imagen = $database->select("TBL_SUPERADMIN_INSTANCIAS_IMAGENES",["ID","ID_INSTANCIA","IMAGEN","ICONO","COLOR"],["ID_INSTANCIA" => $_REQUEST["instancia"]]);
		if ( $database->error()[1] > 0) {
			$response = ["response"=>"error", "message"=>$database->error()[2]];
			print_r(json_encode($response));
			die();
		}
		$response["data"] = $imagen;
		print_r(json_encode($response));
	}, $entidad."_get_imagen_icono_instancia_");

	
// ========= GET LOGOS============
	$router->map('GET', "$entidad/logos/", function(){
		global $database;
		$response["response"] = "success";
		$response = ["response" => "error", "message" => "No hay vectores", "errors" => "No hay vectores con estos parametros"];
		$data= $database->select("TBL_SUPERADMIN_LOGOS_VECTORES",
			[	
				"ID",
				"NOMBRE_LOGO",
				"CODIGO_LOGO",
			]
		); 
		$response = ["response" => "success", "message" => "Datos obtenidos", "data" => []];
		 $response["data"] = $data;
	 	print_r(json_encode($response));  
	}, $entidad."_get_logos_vectores_");


// ========= INSERT VISTA en una SESION ============
	$router->map('POST', "$entidad/insert_sesion_vista/", function(){
		global $database, $SESION_HASH;

		$params = file_get_contents('php://input');
    	$vista = json_decode($params, true)["VISTA"];
		
		$database->insert("TBL_SUPERADMIN_SESION_VISTAS", 
                [ // INSERT
                    "HASH_SESION" => $SESION_HASH,
                    "VISTA_SCRIPT" => $vista,
                ]);

		$response = ["response" => "success", "message" => "Registro insertado"];
		print_r(json_encode($response));  

	}, $entidad."_insert_sesion_vista");

// ========= INSERT VISTA en una SESION ============
$router->map('GET', "$entidad/get_all_tutoriales_from_vista/", function(){
	global $database, $SESION_HASH;

	$vista = $_REQUEST["vista"];
	
	$data = $database->select("TBL_SUPERADMIN_VISTAS", 
			// JOINS
			[	
				"[><]TBL_SUPERADMIN_VISTA_TUTORIAL" => ["ID" => "ID_VISTA"]
			], 
			// COLUMNS
			[
				"TBL_SUPERADMIN_VISTA_TUTORIAL.TITULO", "TBL_SUPERADMIN_VISTA_TUTORIAL.TIPO",
				"TBL_SUPERADMIN_VISTA_TUTORIAL.VALUE", "TBL_SUPERADMIN_VISTA_TUTORIAL.ID_VISTA"
			] ,
			[ // WHERE
				"TBL_SUPERADMIN_VISTAS.SCRIPT" => $vista,
				"TBL_SUPERADMIN_VISTA_TUTORIAL.ARCHIVADO" => 0
			]
		);

	// $response = ["response" => "success", "data" => $data, "sql" => $database->last()];
	$response = ["response" => "success", "data" => $data];
	print_r(json_encode($response));  

}, $entidad."_get_all_tutoriales_from_vista");

// ========= BUSCAR USUARIOS DISPONIBLES ============
$router->map('GET', "$entidad/usuarios/disponibles/", function(){
	global $database;

	$busqueda = $_REQUEST["busqueda"] ?? '';
	$id_instancia = $_REQUEST["id_instancia"] ?? null;
	
	error_log("DEBUG: Buscando usuarios disponibles para instancia: $id_instancia, búsqueda: $busqueda");
	
	if (!$id_instancia) {
		$response = ["response" => "error", "message" => "ID de instancia requerido"];
		print_r(json_encode($response));
		die();
	}
	
	if (strlen($busqueda) < 3) {
		$response = ["response" => "error", "message" => "La búsqueda debe tener al menos 3 caracteres"];
		print_r(json_encode($response));
		die();
	}

	// Obtener usuarios ya conectados a esta instancia
	$usuarios_conectados = $database->select("TBL_SUPERADMIN_INSTANCIA_USUARIO", "ID_USUARIO", ["ID_INSTANCIA" => $id_instancia]);
	
	// Buscar usuarios que NO estén conectados a esta instancia
	$where = [
		"OR" => [
			"NOMBRE[~]" => $busqueda,
			"EMAIL[~]" => $busqueda,
			"USUARIO[~]" => $busqueda
		],
		"ORDER" => ["NOMBRE" => "ASC"],
		"LIMIT" => 50
	];
	
	// Si hay usuarios conectados, excluirlos de la búsqueda
	if (!empty($usuarios_conectados)) {
		$where["AND"] = [
			"ID[!]" => $usuarios_conectados
		];
	}

	$data = $database->select("TBL_SUPERADMIN_USUARIOS", [
		"ID",
		"NOMBRE",
		"EMAIL",
		"USUARIO",
		"ACTIVO",
		"FECHA_CREACION"
	], $where);

	if ($database->error()[2]) {
		$response = ["response" => "error", "message" => "MySQL Error: " . $database->error()[2]];
		print_r(json_encode($response));
		die();
	}

	error_log("DEBUG: Usuarios disponibles encontrados: " . count($data));
	$response = ["response" => "success", "data" => $data];
	print_r(json_encode($response));

}, $entidad."_buscar_usuarios_disponibles");



// ========= CONECTAR USUARIO A INSTANCIA ============
$router->map('POST', "$entidad/instancia/conectar_usuario/", function(){
	global $database, $USUARIO;

	$json = file_get_contents("php://input");
	$data = json_decode($json, true);
	
	$id_usuario = $data["id_usuario"] ?? null;
	$id_instancia = $data["id_instancia"] ?? null;
	
	error_log("DEBUG: Variable \$USUARIO = $USUARIO");
	error_log("DEBUG: ID de instancia desde frontend: $id_instancia");
	error_log("DEBUG: Conectando usuario ID: $id_usuario a instancia ID: $id_instancia");
	
	if (!$id_usuario) {
		$response = ["response" => "error", "message" => "ID de usuario requerido"];
		print_r(json_encode($response));
		die();
	}

	if (!$id_instancia) {
		$response = ["response" => "error", "message" => "ID de instancia requerido"];
		print_r(json_encode($response));
		die();
	}

	// Verificar que el usuario existe
	$usuario_existe = $database->has("TBL_SUPERADMIN_USUARIOS", [
		"ID" => $id_usuario
	]);
	
	error_log("DEBUG: Usuario existe: " . ($usuario_existe ? "SÍ" : "NO"));
	
	if (!$usuario_existe) {
		$response = ["response" => "error", "message" => "El usuario no existe"];
		print_r(json_encode($response));
		die();
	}

	// Verificar que la instancia existe
	$instancia_existe = $database->has("TBL_SUPERADMIN_INSTANCIAS", [
		"ID" => $id_instancia
	]);
	
	error_log("DEBUG: Instancia existe: " . ($instancia_existe ? "SÍ" : "NO"));
	
	if (!$instancia_existe) {
		$response = ["response" => "error", "message" => "La instancia no existe"];
		print_r(json_encode($response));
		die();
	}

	// Verificar que no esté ya conectado
	$ya_conectado = $database->has("TBL_SUPERADMIN_INSTANCIA_USUARIO", [
		"ID_INSTANCIA" => $id_instancia,
		"ID_USUARIO" => $id_usuario
	]);
	
	error_log("DEBUG: Ya conectado: " . ($ya_conectado ? "SÍ" : "NO"));
	
	if ($ya_conectado) {
		$response = ["response" => "error", "message" => "El usuario ya está conectado a esta instancia"];
		print_r(json_encode($response));
		die();
	}

	// Conectar usuario a la instancia
	$data_insert = $database->insert("TBL_SUPERADMIN_INSTANCIA_USUARIO", [
		"ID_INSTANCIA" => $id_instancia,
		"ID_USUARIO" => $id_usuario,
		"USUARIO_CREACION" => $USUARIO
	]);

	error_log("DEBUG: Resultado del INSERT: " . json_encode($data_insert));
	error_log("DEBUG: Última query: " . $database->last());

	if ($database->error()[2]) {
		error_log("DEBUG: Error MySQL: " . $database->error()[2]);
		$response = ["response" => "error", "message" => "MySQL Error: " . $database->error()[2]];
		print_r(json_encode($response));
		die();
	}

	error_log("DEBUG: Usuario conectado exitosamente");
	$response = ["response" => "success", "message" => "Usuario conectado exitosamente"];
	print_r(json_encode($response));

}, $entidad."_conectar_usuario_instancia");

// ========= CREAR USUARIO ============
$router->map('POST', "$entidad/usuarios/crear/", function(){
	global $database, $USUARIO;

	$json = file_get_contents("php://input");
	$usuario_data = json_decode($json, true);
	
	error_log("DEBUG: Variable \$USUARIO = $USUARIO");
	error_log("DEBUG: Datos del usuario: " . json_encode($usuario_data));
	
	if (!$usuario_data) {
		$response = ["response" => "error", "message" => "Datos de usuario requeridos"];
		print_r(json_encode($response));
		die();
	}

	// Validar campos requeridos
	$campos_requeridos = ["NOMBRE", "EMAIL", "USUARIO", "PASSWORD"];
	foreach ($campos_requeridos as $campo) {
		if (empty($usuario_data[$campo])) {
			$response = ["response" => "error", "message" => "Campo $campo es requerido"];
			print_r(json_encode($response));
			die();
		}
	}

	// Verificar que el email no exista
	$email_existe = $database->has("TBL_SUPERADMIN_USUARIOS", [
		"EMAIL" => $usuario_data["EMAIL"]
	]);
	
	error_log("DEBUG: Email existe: " . ($email_existe ? "SÍ" : "NO"));
	
	if ($email_existe) {
		$response = ["response" => "error", "message" => "Ya existe un usuario con ese email"];
		print_r(json_encode($response));
		die();
	}

	// Verificar que el usuario no exista
	$usuario_existe = $database->has("TBL_SUPERADMIN_USUARIOS", [
		"USUARIO" => $usuario_data["USUARIO"]
	]);
	
	error_log("DEBUG: Usuario existe: " . ($usuario_existe ? "SÍ" : "NO"));
	
	if ($usuario_existe) {
		$response = ["response" => "error", "message" => "Ya existe un usuario con ese nombre de usuario"];
		print_r(json_encode($response));
		die();
	}

	// Generar hash de la contraseña
	$password_hash = password_hash($usuario_data["PASSWORD"], PASSWORD_DEFAULT);

	// Crear el usuario con los campos correctos según la estructura de la tabla
	$data_insert_usuario = $database->insert("TBL_SUPERADMIN_USUARIOS", [
		"NOMBRE" => $usuario_data["NOMBRE"],
		"EMAIL" => $usuario_data["EMAIL"],
		"USUARIO" => $usuario_data["USUARIO"],
		"PASSWORD" => $password_hash,
		"ACTIVO" => 1, // Usuario activo por defecto
		"USUARIO_CREACION" => $USUARIO
	]);

	error_log("DEBUG: Resultado del INSERT usuario: " . json_encode($data_insert_usuario));
	error_log("DEBUG: Última query usuario: " . $database->last());

	if ($database->error()[2]) {
		error_log("DEBUG: Error MySQL al crear usuario: " . $database->error()[2]);
		$response = ["response" => "error", "message" => "MySQL Error al crear usuario: " . $database->error()[2]];
		print_r(json_encode($response));
		die();
	}

	$id_usuario_creado = $database->id();
	error_log("DEBUG: ID de usuario creado: $id_usuario_creado");

	$response = [
		"response" => "success", 
		"message" => "Usuario creado exitosamente",
		"data" => [
			"id_usuario" => $id_usuario_creado
		]
	];
	print_r(json_encode($response));

}, $entidad."_crear_usuario");

// ========= ACTUALIZAR USUARIO ============
$router->map('POST', "$entidad/usuarios/actualizar/", function(){
	global $database, $USUARIO;

	$json = file_get_contents("php://input");
	$usuario_data = json_decode($json, true);
	
	error_log("DEBUG: Variable \$USUARIO = $USUARIO");
	error_log("DEBUG: Datos del usuario a actualizar: " . json_encode($usuario_data));
	
	if (!$usuario_data) {
		$response = ["response" => "error", "message" => "Datos de usuario requeridos"];
		print_r(json_encode($response));
		die();
	}

	$id_usuario = $usuario_data["id"] ?? null;
	if (!$id_usuario) {
		$response = ["response" => "error", "message" => "ID de usuario requerido"];
		print_r(json_encode($response));
		die();
	}

	// Validar campos requeridos
	$campos_requeridos = ["NOMBRE", "EMAIL", "USUARIO"];
	foreach ($campos_requeridos as $campo) {
		if (empty($usuario_data[$campo])) {
			$response = ["response" => "error", "message" => "Campo $campo es requerido"];
			print_r(json_encode($response));
			die();
		}
	}

	// Verificar que el usuario existe
	$usuario_existe = $database->has("TBL_SUPERADMIN_USUARIOS", [
		"ID" => $id_usuario
	]);
	
	error_log("DEBUG: Usuario existe: " . ($usuario_existe ? "SÍ" : "NO"));
	
	if (!$usuario_existe) {
		$response = ["response" => "error", "message" => "El usuario no existe"];
		print_r(json_encode($response));
		die();
	}

	// Verificar que el email no exista en otro usuario
	$email_existe = $database->has("TBL_SUPERADMIN_USUARIOS", [
		"EMAIL" => $usuario_data["EMAIL"],
		"ID[!]" => $id_usuario
	]);
	
	error_log("DEBUG: Email existe en otro usuario: " . ($email_existe ? "SÍ" : "NO"));
	
	if ($email_existe) {
		$response = ["response" => "error", "message" => "Ya existe otro usuario con ese email"];
		print_r(json_encode($response));
		die();
	}

	// Verificar que el usuario no exista en otro registro
	$usuario_login_existe = $database->has("TBL_SUPERADMIN_USUARIOS", [
		"USUARIO" => $usuario_data["USUARIO"],
		"ID[!]" => $id_usuario
	]);
	
	error_log("DEBUG: Usuario login existe en otro registro: " . ($usuario_login_existe ? "SÍ" : "NO"));
	
	if ($usuario_login_existe) {
		$response = ["response" => "error", "message" => "Ya existe otro usuario con ese nombre de usuario"];
		print_r(json_encode($response));
		die();
	}

	// Preparar datos para actualizar
	$datos_actualizar = [
		"NOMBRE" => $usuario_data["NOMBRE"],
		"EMAIL" => $usuario_data["EMAIL"],
		"USUARIO" => $usuario_data["USUARIO"],
		"TELEFONO" => $usuario_data["TELEFONO"] ?? null,
		"NOTAS" => $usuario_data["NOTAS"] ?? null,
		"USUARIO_ACTUALIZACION" => $USUARIO
	];

	// Actualizar el usuario
	$data_update = $database->update("TBL_SUPERADMIN_USUARIOS", $datos_actualizar, [
		"ID" => $id_usuario
	]);

	error_log("DEBUG: Resultado del UPDATE: " . json_encode($data_update));
	error_log("DEBUG: Última query: " . $database->last());

	if ($database->error()[2]) {
		error_log("DEBUG: Error MySQL al actualizar usuario: " . $database->error()[2]);
		$response = ["response" => "error", "message" => "MySQL Error al actualizar usuario: " . $database->error()[2]];
		print_r(json_encode($response));
		die();
	}

	error_log("DEBUG: Usuario actualizado exitosamente");
	$response = [
		"response" => "success", 
		"message" => "Usuario actualizado exitosamente",
		"data" => [
			"id_usuario" => $id_usuario,
			"filas_afectadas" => $data_update->rowCount()
		]
	];
	print_r(json_encode($response));

}, $entidad."_actualizar_usuario");

// ========= CAMBIAR CONTRASEÑA DE USUARIO ============
$router->map('POST', "$entidad/usuarios/cambiar_password/", function(){
	global $database, $USUARIO;

	$json = file_get_contents("php://input");
	$usuario_data = json_decode($json, true);
	
	error_log("DEBUG: Variable \$USUARIO = $USUARIO");
	error_log("DEBUG: Cambiando contraseña para usuario: " . json_encode($usuario_data));
	
	if (!$usuario_data) {
		$response = ["response" => "error", "message" => "Datos requeridos"];
		print_r(json_encode($response));
		die();
	}

	$id_usuario = $usuario_data["id"] ?? null;
	$nueva_password = $usuario_data["NUEVA_PASSWORD"] ?? null;
	
	if (!$id_usuario) {
		$response = ["response" => "error", "message" => "ID de usuario requerido"];
		print_r(json_encode($response));
		die();
	}

	if (!$nueva_password || strlen($nueva_password) < 6) {
		$response = ["response" => "error", "message" => "Nueva contraseña requerida (mínimo 6 caracteres)"];
		print_r(json_encode($response));
		die();
	}

	// Verificar que el usuario existe
	$usuario_existe = $database->has("TBL_SUPERADMIN_USUARIOS", [
		"ID" => $id_usuario
	]);
	
	error_log("DEBUG: Usuario existe: " . ($usuario_existe ? "SÍ" : "NO"));
	
	if (!$usuario_existe) {
		$response = ["response" => "error", "message" => "El usuario no existe"];
		print_r(json_encode($response));
		die();
	}

	// Generar hash de la nueva contraseña
	$password_hash = password_hash($nueva_password, PASSWORD_DEFAULT);

	// Actualizar la contraseña
	$data_update = $database->update("TBL_SUPERADMIN_USUARIOS", [
		"PASSWORD" => $password_hash,
		"USUARIO_ACTUALIZACION" => $USUARIO
	], [
		"ID" => $id_usuario
	]);

	error_log("DEBUG: Resultado del UPDATE contraseña: " . json_encode($data_update));
	error_log("DEBUG: Última query: " . $database->last());

	if ($database->error()[2]) {
		error_log("DEBUG: Error MySQL al cambiar contraseña: " . $database->error()[2]);
		$response = ["response" => "error", "message" => "MySQL Error al cambiar contraseña: " . $database->error()[2]];
		print_r(json_encode($response));
		die();
	}

	error_log("DEBUG: Contraseña cambiada exitosamente");
	$response = [
		"response" => "success", 
		"message" => "Contraseña cambiada exitosamente",
		"data" => [
			"id_usuario" => $id_usuario,
			"filas_afectadas" => $data_update->rowCount()
		]
	];
	print_r(json_encode($response));

}, $entidad."_cambiar_password_usuario");

// ========= ARCHIVAR USUARIO (CAMBIAR A INACTIVO) ============
$router->map('POST', "$entidad/usuarios/archivar/", function(){
	global $database, $USUARIO;

	$json = file_get_contents("php://input");
	$usuario_data = json_decode($json, true);
	
	error_log("DEBUG: Variable \$USUARIO = $USUARIO");
	error_log("DEBUG: Archivando usuario: " . json_encode($usuario_data));
	
	if (!$usuario_data) {
		$response = ["response" => "error", "message" => "Datos requeridos"];
		print_r(json_encode($response));
		die();
	}

	$id_usuario = $usuario_data["id"] ?? null;
	
	if (!$id_usuario) {
		$response = ["response" => "error", "message" => "ID de usuario requerido"];
		print_r(json_encode($response));
		die();
	}

	// Verificar que el usuario existe
	$usuario_existe = $database->has("TBL_SUPERADMIN_USUARIOS", [
		"ID" => $id_usuario
	]);
	
	error_log("DEBUG: Usuario existe: " . ($usuario_existe ? "SÍ" : "NO"));
	
	if (!$usuario_existe) {
		$response = ["response" => "error", "message" => "El usuario no existe"];
		print_r(json_encode($response));
		die();
	}

	// Cambiar estado a inactivo (archivar)
	$data_update = $database->update("TBL_SUPERADMIN_USUARIOS", [
		"ACTIVO" => 0,
		"USUARIO_ACTUALIZACION" => $USUARIO
	], [
		"ID" => $id_usuario
	]);

	error_log("DEBUG: Resultado del UPDATE archivar: " . json_encode($data_update));
	error_log("DEBUG: Última query: " . $database->last());

	if ($database->error()[2]) {
		error_log("DEBUG: Error MySQL al archivar usuario: " . $database->error()[2]);
		$response = ["response" => "error", "message" => "MySQL Error al archivar usuario: " . $database->error()[2]];
		print_r(json_encode($response));
		die();
	}

	error_log("DEBUG: Usuario archivado exitosamente");
	$response = [
		"response" => "success", 
		"message" => "Usuario archivado exitosamente",
		"data" => [
			"id_usuario" => $id_usuario,
			"filas_afectadas" => $data_update->rowCount()
		]
	];
	print_r(json_encode($response));

}, $entidad."_archivar_usuario");

// ========= REACTIVAR USUARIO (CAMBIAR A ACTIVO) ============
$router->map('POST', "$entidad/usuarios/reactivar/", function(){
	global $database, $USUARIO;

	$json = file_get_contents("php://input");
	$usuario_data = json_decode($json, true);
	
	error_log("DEBUG: Variable \$USUARIO = $USUARIO");
	error_log("DEBUG: Reactivando usuario: " . json_encode($usuario_data));
	
	if (!$usuario_data) {
		$response = ["response" => "error", "message" => "Datos requeridos"];
		print_r(json_encode($response));
		die();
	}

	$id_usuario = $usuario_data["id"] ?? null;
	
	if (!$id_usuario) {
		$response = ["response" => "error", "message" => "ID de usuario requerido"];
		print_r(json_encode($response));
		die();
	}

	// Verificar que el usuario existe
	$usuario_existe = $database->has("TBL_SUPERADMIN_USUARIOS", [
		"ID" => $id_usuario
	]);
	
	error_log("DEBUG: Usuario existe: " . ($usuario_existe ? "SÍ" : "NO"));
	
	if (!$usuario_existe) {
		$response = ["response" => "error", "message" => "El usuario no existe"];
		print_r(json_encode($response));
		die();
	}

	// Cambiar estado a activo (reactivar)
	$data_update = $database->update("TBL_SUPERADMIN_USUARIOS", [
		"ACTIVO" => 1,
		"USUARIO_ACTUALIZACION" => $USUARIO
	], [
		"ID" => $id_usuario
	]);

	error_log("DEBUG: Resultado del UPDATE reactivar: " . json_encode($data_update));
	error_log("DEBUG: Última query: " . $database->last());

	if ($database->error()[2]) {
		error_log("DEBUG: Error MySQL al reactivar usuario: " . $database->error()[2]);
		$response = ["response" => "error", "message" => "MySQL Error al reactivar usuario: " . $database->error()[2]];
		print_r(json_encode($response));
		die();
	}

	error_log("DEBUG: Usuario reactivado exitosamente");
	$response = [
		"response" => "success", 
		"message" => "Usuario reactivado exitosamente",
		"data" => [
			"id_usuario" => $id_usuario,
			"filas_afectadas" => $data_update->rowCount()
		]
	];
	print_r(json_encode($response));

}, $entidad."_reactivar_usuario");

	/*
	* endpoint: GET /usuarios/permisos/
	* input:   parámetros GET: id_usuario, id_instancia
	* output:  objeto JSON con la estructura de menús y vistas permitidas
	*/

	$router->map('GET', "$entidad/usuarios/permisos/", function() use ($entidad) {
		global $database, $USUARIO;

		$codigo_error = null;
		$mensaje_error = null;
		$tipo_error = null;
		$objeto = []; 
		$id_instancia_log = 0;

		// Recogemos parámetros GET
		$id_usuario   = isset($_GET["id_usuario"]) ? (int)$_GET["id_usuario"] : 0;
		$id_instancia = isset($_GET["id_instancia"]) ? (int)$_GET["id_instancia"] : 0;
		
		$id_instancia_log = $id_instancia;

		$respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $id_usuario, $id_instancia, &$objeto)
		{
			// 1. Validación de Datos
			if ($id_usuario <= 0 || $id_instancia <= 0) {
				$codigo_error = "VAL-002 | Datos incompletos";
				$mensaje_error = "ID_USUARIO e ID_INSTANCIA son requeridos.";
				$tipo_error = "VALIDACIÓN DE DATOS";
				return false;
			}

			// 2. Obtener módulos activos
			$modulos_usuario = $database->select("TBL_SUPERADMIN_INSTANCIA_USUARIO_MODULO", [
				"[>]TBL_SUPERADMIN_MODULOS" => ["ID_MODULO" => "ID"]
			], [
				"TBL_SUPERADMIN_MODULOS.ID",
				"TBL_SUPERADMIN_MODULOS.NOMBRE",
				"TBL_SUPERADMIN_MODULOS.DESCRIPCION",
				"TBL_SUPERADMIN_MODULOS.ICONO_V2"
			], [
				"TBL_SUPERADMIN_INSTANCIA_USUARIO_MODULO.ID_USUARIO" => $id_usuario,
				"TBL_SUPERADMIN_INSTANCIA_USUARIO_MODULO.ID_INSTANCIA" => $id_instancia,
				"TBL_SUPERADMIN_INSTANCIA_USUARIO_MODULO.ACTIVO" => 1,
				"TBL_SUPERADMIN_INSTANCIA_USUARIO_MODULO.ARCHIVADO" => 0
			]);

			$error_info = $database->error();
			if($error_info[2]) {
				$codigo_error = "BD-READ-MOD | " . $error_info[1];
				$mensaje_error = $error_info[2];
				$tipo_error = "CONSULTA SQL MÓDULOS";
				return false;
			}

			$modulos_finales = [];

			// 3. Iterar módulos y obtener vistas
			foreach ($modulos_usuario as $modulo) {
				
				$vistas_usuario = $database->select("TBL_SUPERADMIN_INSTANCIA_USUARIO_VISTA", [
					"[>]TBL_SUPERADMIN_VISTAS" => ["ID_VISTA" => "ID"]
				], [
					"TBL_SUPERADMIN_VISTAS.ID",
					"TBL_SUPERADMIN_VISTAS.NOMBRE", 
					"TBL_SUPERADMIN_VISTAS.SCRIPT",
					"TBL_SUPERADMIN_VISTAS.TIPO",
					"TBL_SUPERADMIN_VISTAS.ORDEN",
					"TBL_SUPERADMIN_VISTAS.LEFTNAV_ON"  // Línea para aparecer en la navegación lateral
				], [
					"TBL_SUPERADMIN_INSTANCIA_USUARIO_VISTA.ID_USUARIO" => $id_usuario,
					"TBL_SUPERADMIN_INSTANCIA_USUARIO_VISTA.ID_INSTANCIA" => $id_instancia,
					"TBL_SUPERADMIN_INSTANCIA_USUARIO_VISTA.ARCHIVADO" => 0,
					"TBL_SUPERADMIN_VISTAS.ARCHIVADO" => 0,
					"TBL_SUPERADMIN_VISTAS.ID_MODULO" => $modulo["ID"],
					"ORDER" => ["TBL_SUPERADMIN_VISTAS.ORDEN" => "ASC"]
				]);

				$error_info_vistas = $database->error();
				if($error_info_vistas[2]) {
					$codigo_error = "BD-READ-VIEW | " . $error_info_vistas[1];
					$mensaje_error = "Error cargando vistas del módulo " . $modulo['NOMBRE'] . ": " . $error_info_vistas[2];
					$tipo_error = "CONSULTA SQL VISTAS";
					return false;
			}

				// Formatear vistas
				$vistas_formateadas = array_map(function($vista) {
					return [
						"VISTA_ID" => $vista["ID"],
						"VISTA_NOMBRE" => $vista["NOMBRE"],
						"VISTA_SCRIPT" => $vista["SCRIPT"],
						"VISTA_TIPO" => $vista["TIPO"],
						"VISTA_ORDEN" => $vista["ORDEN"],
						"VISTA_LEFTNAV_ON" => $vista["LEFTNAV_ON"]  // Linea para aparecer en la navegación lateral
					];
				}, $vistas_usuario);

				// Construir estructura final del módulo
				$modulos_finales[] = [
					"MODULO_ID" => $modulo["ID"],
					"MODULO_NOMBRE" => $modulo["NOMBRE"],
					"MODULO_DESCRIPCION" => $modulo["DESCRIPCION"],
					"MODULO_ICONO_V2" => $modulo["ICONO_V2"],
					"MODULO_VISTAS" => $vistas_formateadas
				];
			}

			$objeto = $modulos_finales; 
			return true;

		}, true);

		if(!$mensaje_error)
		{
			$response = [
							"response" => "success",
							"title" => "¡Datos obtenidos correctamente!",
							"message" => "Se han obtenido los permisos correctamente",
							"data" => $objeto
						];
		}
		else
		{
			// Log de errores
			$respuesta_log_errores = $database->action(function($database) use (&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $id_instancia_log, $USUARIO, $entidad)
			{
				$database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
									[
										"ID_INSTANCIA" => $id_instancia_log,
										"TIPO" => $tipo_error,
										"CODIGO" => $codigo_error,
										"DESCRIPCION" => $mensaje_error,
										"RUTA_SERVICIO" => "GET::$entidad/usuarios/permisos/",
										"UBICACION_ARCHIVO" => "usuarios_permisos.php",
										"USUARIO_INCIDENCIA" => $USUARIO ?? 0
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
			}, true);

			if($respuesta_log_errores)
			{
				$response = [
								"response" => "error",
								"title" =>  "No se pudo obtener la información",
								"message" => "No se pudo obtener la información <br><br> <b> Contacte a soporte. Ticket: <span class='font-size-h4 text-dark'>". $id_error . "</span></b>"
							];
			}
			else
			{
				$response = [
								"response" => "error",
								"title" => "No se pudo obtener la información",
								"message" => "No se pudo obtener la información. <br> CODIGO: <b>".$codigo_error."</b> <br>Mensaje: <b>".$mensaje_error."</b><br><strong> Contacte a su administrador. </strong>"
							];
			}
		}

		print_r(json_encode($response));

	}, $entidad."_cargar_permisos_usuario");

// ========= GUARDAR PERMISOS DE USUARIO ============
$router->map('POST', "$entidad/usuarios/guardar_permisos/", function(){
	global $database, $USUARIO;

	$json = file_get_contents("php://input");
	$data = json_decode($json, true);
	
	error_log("DEBUG: Variable \$USUARIO = $USUARIO");
	error_log("DEBUG: Guardando permisos: " . json_encode($data));
	
	if (!$data) {
		$response = ["response" => "error", "message" => "Datos requeridos"];
		print_r(json_encode($response));
		die();
	}

	$id_usuario = $data["id_usuario"] ?? null;
	$id_instancia = $data["id_instancia"] ?? null;
	$permisos = $data["permisos"] ?? [];
	
	if (!$id_usuario) {
		$response = ["response" => "error", "message" => "ID de usuario requerido"];
		print_r(json_encode($response));
		die();
	}

	if (!$id_instancia) {
		$response = ["response" => "error", "message" => "ID de instancia requerido"];
		print_r(json_encode($response));
		die();
	}

	// Eliminar permisos existentes del usuario en esta instancia
	$database->delete("TBL_SUPERADMIN_PERMISOS", [
		"ID_USUARIO" => $id_usuario,
		"ID_INSTANCIA" => $id_instancia
	]);

	// Insertar nuevos permisos
	$permisos_insertados = 0;
	foreach ($permisos as $modulo_permisos) {
		foreach ($modulo_permisos["vistas"] as $vista_permiso) {
			if ($vista_permiso["tiene_permiso"]) {
				$database->insert("TBL_SUPERADMIN_PERMISOS", [
					"ID_USUARIO" => $id_usuario,
					"ID_INSTANCIA" => $id_instancia,
					"ID_VISTA" => $vista_permiso["id_vista"],
					"PERMITIDO" => 1,
					"USUARIO_CREACION" => $USUARIO
				]);
				$permisos_insertados++;
			}
		}
	}

	error_log("DEBUG: Permisos insertados: $permisos_insertados");
	$response = [
		"response" => "success", 
		"message" => "Permisos guardados exitosamente",
		"data" => [
			"permisos_insertados" => $permisos_insertados
		]
	];
	print_r(json_encode($response));

}, $entidad."_guardar_permisos_usuario");

// ========= DASHBOARD - SESIONES POR PERIODO ============
$router->map('GET', "$entidad/dashboard/sesiones_30_dias/", function(){
	global $database;
	
	// Obtener período del parámetro (por defecto 30 días)
	$periodo = isset($_REQUEST['periodo']) ? (int)$_REQUEST['periodo'] : 30;
	$fecha_desde = date('Y-m-d', strtotime("-{$periodo} days"));
	$query = "SELECT COUNT(*) as total_sesiones, DATE(FECHA_CREACION) as fecha 
			  FROM TBL_SUPERADMIN_SESIONES 
			  WHERE FECHA_CREACION >= :fecha_desde 
			  GROUP BY DATE(FECHA_CREACION) 
			  ORDER BY fecha ASC";
	
	$data = $database->query($query, [":fecha_desde" => $fecha_desde])->fetchAll();
	
	// Crear array completo de 30 días con 0 para días sin datos
	$datos_completos = [];
	$fecha_actual = new DateTime($fecha_desde);
	$fecha_fin = new DateTime();
	
	// Crear array de fechas con datos
	$datos_por_fecha = [];
	foreach ($data as $row) {
		$datos_por_fecha[$row['fecha']] = (int)$row['total_sesiones'];
	}
	
	// Llenar array completo
	while ($fecha_actual <= $fecha_fin) {
		$fecha_str = $fecha_actual->format('Y-m-d');
		$datos_completos[] = [
			'fecha' => $fecha_str,
			'total_sesiones' => isset($datos_por_fecha[$fecha_str]) ? $datos_por_fecha[$fecha_str] : 0
		];
		$fecha_actual->add(new DateInterval('P1D'));
	}
	
	$response = ["response" => "success", "data" => $datos_completos];
	print_r(json_encode($response));
	
}, $entidad."_dashboard_sesiones_30_dias");

// ========= DASHBOARD - TOP INSTANCIAS POR SESIONES ============
$router->map('GET', "$entidad/dashboard/top_instancias_sesiones/", function(){
	global $database;
	
	$query = "SELECT i.ID, i.NOMBRE, i.TITULO, i.HASH, i.ACTIVO, COUNT(*) as total_sesiones 
			  FROM TBL_SUPERADMIN_INSTANCIAS i 
			  LEFT JOIN TBL_SUPERADMIN_SESIONES s ON i.ID = s.ID_INSTANCIA 
			  GROUP BY i.ID 
			  ORDER BY total_sesiones DESC 
			  LIMIT 20";
	
	$data = $database->query($query)->fetchAll();
	
	// Debug: verificar qué campos están llegando
	error_log("Top instancias data: " . json_encode($data));
	
	$response = ["response" => "success", "data" => $data];
	print_r(json_encode($response));
	
}, $entidad."_dashboard_top_instancias_sesiones");

// ========= DASHBOARD - SESIONES VISTAS POR PERIODO ============
$router->map('GET', "$entidad/dashboard/sesiones_vistas_30_dias/", function(){
	global $database;
	
	// Obtener período del parámetro (por defecto 30 días)
	$periodo = isset($_REQUEST['periodo']) ? (int)$_REQUEST['periodo'] : 30;
	$fecha_desde = date('Y-m-d', strtotime("-{$periodo} days"));
	$query = "SELECT COUNT(*) as total_vistas, DATE(FECHA_HORA) as fecha 
			  FROM TBL_SUPERADMIN_SESION_VISTAS 
			  WHERE FECHA_HORA >= :fecha_desde 
			  GROUP BY DATE(FECHA_HORA) 
			  ORDER BY fecha ASC";
	
	$data = $database->query($query, [":fecha_desde" => $fecha_desde])->fetchAll();
	
	// Crear array completo de 30 días con 0 para días sin datos
	$datos_completos = [];
	$fecha_actual = new DateTime($fecha_desde);
	$fecha_fin = new DateTime();
	
	// Crear array de fechas con datos
	$datos_por_fecha = [];
	foreach ($data as $row) {
		$datos_por_fecha[$row['fecha']] = (int)$row['total_vistas'];
	}
	
	// Llenar array completo
	while ($fecha_actual <= $fecha_fin) {
		$fecha_str = $fecha_actual->format('Y-m-d');
		$datos_completos[] = [
			'fecha' => $fecha_str,
			'total_vistas' => isset($datos_por_fecha[$fecha_str]) ? $datos_por_fecha[$fecha_str] : 0
		];
		$fecha_actual->add(new DateInterval('P1D'));
	}
	
	$response = ["response" => "success", "data" => $datos_completos];
	print_r(json_encode($response));
	
}, $entidad."_dashboard_sesiones_vistas_30_dias");

// ========= DASHBOARD - ESTADÍSTICAS GENERALES ============
$router->map('GET', "$entidad/dashboard/estadisticas_generales/", function(){
	global $database;
	
	// Total instancias activas (ACTIVO = 1)
	$total_instancias = $database->count("TBL_SUPERADMIN_INSTANCIAS", ["ACTIVO" => 1]);
	
	// Total usuarios activos (ACTIVO = 1)
	$total_usuarios = $database->count("TBL_SUPERADMIN_USUARIOS", ["ACTIVO" => 1]);
	
	// Total sesiones históricas
	$total_sesiones = $database->count("TBL_SUPERADMIN_SESIONES");
	
	// Total módulos (sin filtro ya que no tiene ARCHIVADO ni ACTIVO)
	$total_modulos = $database->count("TBL_SUPERADMIN_MODULOS");
	
	// Total vistas activas (ARCHIVADO = 0)
	$total_vistas = $database->count("TBL_SUPERADMIN_VISTAS", ["ARCHIVADO" => 0]);
	
	// Total visitas históricas (todas las vistas de sesiones)
	$total_visitas = $database->count("TBL_SUPERADMIN_SESION_VISTAS");
	
	$estadisticas = [
		"total_instancias" => $total_instancias,
		"total_usuarios" => $total_usuarios,
		"total_sesiones" => $total_sesiones,
		"total_modulos" => $total_modulos,
		"total_vistas" => $total_vistas,
		"total_visitas" => $total_visitas
	];
	
	$response = ["response" => "success", "data" => $estadisticas];
	print_r(json_encode($response));
	
}, $entidad."_dashboard_estadisticas_generales");

// ========= DASHBOARD - TOP USUARIOS ACTIVOS ============
$router->map('GET', "$entidad/dashboard/top_usuarios/", function(){
	global $database;
	
	// Obtener período del parámetro (por defecto 30 días)
	$periodo = isset($_REQUEST['periodo']) ? (int)$_REQUEST['periodo'] : 30;
	$fecha_desde = date('Y-m-d', strtotime("-{$periodo} days"));
	
	// Obtener top 5 usuarios con más sesiones en el período seleccionado
	$query = "SELECT u.NOMBRE, u.EMAIL, COUNT(*) as total_sesiones, MAX(s.HEARTBEAT) as ultima_actividad, 
			  GROUP_CONCAT(DISTINCT i.TITULO ORDER BY i.TITULO SEPARATOR ', ') as instancias
			  FROM TBL_SUPERADMIN_SESIONES s 
			  INNER JOIN TBL_SUPERADMIN_USUARIOS u ON s.ID_USUARIO = u.ID 
			  INNER JOIN TBL_SUPERADMIN_INSTANCIAS i ON s.ID_INSTANCIA = i.ID 
			  WHERE s.FECHA_CREACION >= :fecha_desde AND u.ACTIVO = 1 
			  GROUP BY s.ID_USUARIO 
			  ORDER BY total_sesiones DESC 
			  LIMIT 20";
	
	$data = $database->query($query, [":fecha_desde" => $fecha_desde])->fetchAll();
	
	$response = ["response" => "success", "data" => $data];
	print_r(json_encode($response));
	
}, $entidad."_dashboard_top_usuarios");

// ========= DASHBOARD - TOP MÓDULOS POR USO ============
$router->map('GET', "$entidad/dashboard/top_modulos/", function(){
	global $database;
	
	// Obtener período del parámetro (por defecto 30 días)
	$periodo = isset($_REQUEST['periodo']) ? (int)$_REQUEST['periodo'] : 30;
	$fecha_desde = date('Y-m-d', strtotime("-{$periodo} days"));
	
	// Obtener top módulos por número de instancias que los usan
	$query = "SELECT m.NOMBRE, m.DESCRIPCION, COUNT(DISTINCT im.ID_INSTANCIA) as total_instancias 
			  FROM TBL_SUPERADMIN_MODULOS m 
			  INNER JOIN TBL_SUPERADMIN_INSTANCIA_MODULO im ON m.ID = im.ID_MODULO 
			  INNER JOIN TBL_SUPERADMIN_INSTANCIAS i ON im.ID_INSTANCIA = i.ID 
			  WHERE i.ACTIVO = 1 
			  GROUP BY m.ID 
			  ORDER BY total_instancias DESC 
			  LIMIT 20";
	
	$data = $database->query($query)->fetchAll();
	
	$response = ["response" => "success", "data" => $data];
	print_r(json_encode($response));
	
}, $entidad."_dashboard_top_modulos");

// ========= DASHBOARD - TOP VISTAS MÁS VISITADAS ============
$router->map('GET', "$entidad/dashboard/top_vistas/", function(){
	global $database;
	
	// Obtener período del parámetro (por defecto 30 días)
	$periodo = isset($_REQUEST['periodo']) ? (int)$_REQUEST['periodo'] : 30;
	$fecha_desde = date('Y-m-d', strtotime("-{$periodo} days"));
	
	// Obtener top vistas más comunes por módulo
	$query = "SELECT v.NOMBRE, v.SCRIPT, m.NOMBRE as modulo_nombre, 
			  (SELECT COUNT(*) FROM TBL_SUPERADMIN_INSTANCIA_USUARIO_VISTA iuv WHERE iuv.ID_VISTA = v.ID) as total_visitas 
			  FROM TBL_SUPERADMIN_VISTAS v 
			  INNER JOIN TBL_SUPERADMIN_MODULOS m ON v.ID_MODULO = m.ID 
			  WHERE v.ARCHIVADO = 0 
			  ORDER BY total_visitas DESC 
			  LIMIT 20";
	
	$data = $database->query($query)->fetchAll();
	
	$response = ["response" => "success", "data" => $data];
	print_r(json_encode($response));
	
}, $entidad."_dashboard_top_vistas");

// ========= DASHBOARD - ACTIVIDAD RECIENTE ============
$router->map('GET', "$entidad/dashboard/actividad_reciente/", function(){
	global $database;
	
	// Obtener actividad reciente (últimas sesiones con información de usuario y vista)
	$query = "SELECT s.FECHA_CREACION as FECHA_HORA, u.NOMBRE as usuario_nombre, 
			  v.NOMBRE as vista_nombre, m.NOMBRE as modulo_nombre 
			  FROM TBL_SUPERADMIN_SESIONES s 
			  INNER JOIN TBL_SUPERADMIN_USUARIOS u ON s.ID_USUARIO = u.ID 
			  LEFT JOIN TBL_SUPERADMIN_SESION_VISTAS sv ON s.ID = sv.ID_SESION 
			  LEFT JOIN TBL_SUPERADMIN_VISTAS v ON sv.ID_VISTA = v.ID 
			  LEFT JOIN TBL_SUPERADMIN_MODULOS m ON v.ID_MODULO = m.ID 
			  WHERE s.FECHA_CREACION >= DATE_SUB(NOW(), INTERVAL 24 HOUR) 
			  ORDER BY s.FECHA_CREACION DESC 
			  LIMIT 10";
	
	$data = $database->query($query)->fetchAll();
	
	$response = ["response" => "success", "data" => $data];
	print_r(json_encode($response));
	
}, $entidad."_dashboard_actividad_reciente");

// ========= OBTENER AGRUPADORES DE UN MÓDULO ============
$router->map('GET', "$entidad/vista/agrupadores_modulo/", function(){
	global $database;
	
	$id_modulo = $_REQUEST["id_modulo"];
	
	if (!$id_modulo) {
		$response = ["response" => "error", "message" => "ID del módulo es requerido"];
		print_r(json_encode($response));
		die();
	}
	
	// Obtener todas las vistas del módulo que sean agrupadores (TIPO = 'A')
	$agrupadores = $database->select("TBL_SUPERADMIN_VISTAS", [
		"ID",
		"NOMBRE", 
		"SCRIPT",
		"ORDEN"
	], [
		"ID_MODULO" => $id_modulo,
		"TIPO" => "A",
		"ARCHIVADO" => 0
	]);
	
	$response = ["response" => "success", "data" => $agrupadores];
	print_r(json_encode($response));
	
}, $entidad."_vista_agrupadores_modulo");

// ========= CAMBIAR PADRE AGRUPADOR DE UNA VISTA ============
$router->map('PUT', "$entidad/vista/cambiar_padre_agrupador/", function(){
	global $database, $USUARIO;
	
	$json = file_get_contents("php://input");
	$datos = json_decode($json);
	
	// Validaciones
	if (!isset($datos->ID) || !$datos->ID) {
		$response = ["response" => "error", "message" => "ID de la vista es requerido"];
		print_r(json_encode($response));
		die();
	}
	
	// Verificar que la vista existe
	if (!$database->has("TBL_SUPERADMIN_VISTAS", ["ID" => $datos->ID])) {
		$response = ["response" => "error", "message" => "La vista especificada no existe"];
		print_r(json_encode($response));
		die();
	}
	
	// Obtener datos de la vista actual
	$vista_actual = $database->get("TBL_SUPERADMIN_VISTAS", [
		"ID",
		"ID_MODULO",
		"TIPO",
		"ID_TOP_GROUP"
	], ["ID" => $datos->ID]);
	
	// Verificar que es una vista simple
	if ($vista_actual["TIPO"] !== "S") {
		$response = ["response" => "error", "message" => "Solo se puede cambiar el padre agrupador de vistas simples"];
		print_r(json_encode($response));
		die();
	}
	
	// Si se especifica un nuevo agrupador, verificar que existe y es del mismo módulo
	if ($datos->ID_TOP_GROUP !== null) {
		$agrupador = $database->get("TBL_SUPERADMIN_VISTAS", [
			"ID",
			"ID_MODULO",
			"TIPO"
		], ["ID" => $datos->ID_TOP_GROUP]);
		
		if (!$agrupador) {
			$response = ["response" => "error", "message" => "El agrupador especificado no existe"];
			print_r(json_encode($response));
			die();
		}
		
		if ($agrupador["TIPO"] !== "A") {
			$response = ["response" => "error", "message" => "El ID especificado no corresponde a un agrupador"];
			print_r(json_encode($response));
			die();
		}
		
		if ($agrupador["ID_MODULO"] !== $vista_actual["ID_MODULO"]) {
			$response = ["response" => "error", "message" => "El agrupador debe pertenecer al mismo módulo que la vista"];
			print_r(json_encode($response));
			die();
		}
	}
	
	// Actualizar el ID_TOP_GROUP
	$data_update = $database->update("TBL_SUPERADMIN_VISTAS", [
		"ID_TOP_GROUP" => $datos->ID_TOP_GROUP,
		"USUARIO_ACTUALIZACION" => $USUARIO,
		"FECHA_ACTUALIZACION" => date('Y-m-d H:i:s')
	], ["ID" => $datos->ID]);
	
	// Verificar que se ejecutó el UPDATE
	if ($database->error()[2]) {
		$response = [
			"response" => "error", 
			"message" => "MySQL Error: " . $database->error()[2],
			"query" => $database->last(),
		];
		print_r(json_encode($response));
		die();
	}
	
	$response = [
		"response" => "success", 
		"message" => "Padre agrupador actualizado correctamente",
		"data" => [
			"ID" => $datos->ID,
			"ID_TOP_GROUP" => $datos->ID_TOP_GROUP
		]
	];
	print_r(json_encode($response));
	
}, $entidad."_vista_cambiar_padre_agrupador");

// ========= ROLES ==============================================

// ========= LISTAR ROLES =======================================
$router->map('GET', "private/superadmin/roles/listar/", function (){
    global $database, $INSTANCIA, $USUARIO;

    $roles = [];
    $total_roles = 0;

    $codigo_error = '';
    $mensaje_error = '';
    $tipo_error = '';

    $id_instancia = isset($_REQUEST['instancia']) ? (int) $_REQUEST['instancia'] : 0;
    $incluir_archivados = ((int) ($_REQUEST['incluir_archivados'] ?? 0) === 1);
    $busqueda = isset($_REQUEST['busqueda']) ? trim((string) $_REQUEST['busqueda']) : '';

    if($id_instancia <= 0)
    {
        $response = [
                        "response" => "error",
                        "title" => "Parámetros inválidos",
                        "message" => "NDC-000101: Instancia no proporcionada (param: instancia)"
                    ];
        echo json_encode($response);
        return;
    }

    $database->action(function ($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $id_instancia, $incluir_archivados, $busqueda, &$roles, &$total_roles)
    {
        $where = [
                    "ID_INSTANCIA" => $id_instancia
                ];

        if(!$incluir_archivados)
        {
            $where["ARCHIVADO"] = 0;
        }

        if($busqueda !== '')
        {
            $like = "%" . $busqueda . "%";
            $where["AND"] = [
                                "OR" => [
                                            "NOMBRE[~]" => $like,
                                            "DESCRIPCION[~]" => $like
                                        ]
                            ];
        }

        $total_roles = (int) $database->count("TBL_SUPERADMIN_ROLES", $where);

        $roles = $database->select("TBL_SUPERADMIN_ROLES",
                                    [
                                        "ID",
                                        "ID_INSTANCIA",
                                        "NOMBRE",
                                        "DESCRIPCION",
                                        "FECHA_CREACION",
                                        "FECHA_ACTUALIZACION",
                                        "ARCHIVADO"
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
}, "superadmin_roles_listar");

// ========= CREAR ROL ==========================================
$router->map('POST', "$entidad/roles/crear/", function (){
    global $database, $INSTANCIA, $USUARIO;

    $codigo_error = '';
    $mensaje_error = '';
    $tipo_error = '';

    $data = [];

    $columnas_permitidas = ["ID_INSTANCIA", "NOMBRE", "DESCRIPCION", "ARCHIVADO"];

    $raw_body = file_get_contents('php://input');
    $insert_objeto = json_decode($raw_body, true);
    if(!is_array($insert_objeto))
    {
        $insert_objeto = [];
    }

    $payload = [];
    foreach($insert_objeto as $k => $v)
    {
        $payload[strtoupper($k)] = $v;
    }

    $id_inst_q = isset($_REQUEST['instancia']) ? (int) $_REQUEST['instancia'] : 0;
    $id_inst_body = isset($payload['ID_INSTANCIA']) ? (int) $payload['ID_INSTANCIA'] : 0;

    if($id_inst_q > 0 && $id_inst_body > 0 && $id_inst_q !== $id_inst_body)
    {
        $response = [
                        "response" => "error",
                        "title" => "Instancia inconsistente",
                        "message" => "NDC-000106: La instancia de query no coincide con la del payload"
                    ];
        echo json_encode($response);
        return;
    }

    $id_instancia = $id_inst_body ?: $id_inst_q;

    if($id_instancia <= 0)
    {
        $response = [
                        "response" => "error",
                        "title" => "Parámetros inválidos",
                        "message" => "NDC-000101: Instancia no resuelta (envía ID_INSTANCIA en el body o ?instancia=)"
                    ];
        echo json_encode($response);
        return;
    }

    $database->action(function ($database) use (&$codigo_error, &$mensaje_error, &$tipo_error, $columnas_permitidas, $id_instancia, $payload, &$data)
    {
        // validar campos permitidos
        $diff = array_diff(array_keys($payload), $columnas_permitidas);
        if(!empty($diff))
        {
            $codigo_error = "NDC-000201";
            $mensaje_error = "Campo(s) no permitidos en el payload";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            $data["diff"] = array_values($diff);
            return false;
        }

        // extraer y validar valores
        $nombre = isset($payload["NOMBRE"]) ? trim((string) $payload["NOMBRE"]) : "";
        $descripcion = array_key_exists("DESCRIPCION", $payload)
            ? ($payload["DESCRIPCION"] === null ? null : trim((string) $payload["DESCRIPCION"]))
            : null;
        $archivado = ((int) ($payload["ARCHIVADO"] ?? 0) === 1) ? 1 : 0;

        if($nombre === "")
        {
            $codigo_error = "NDC-000202";
            $mensaje_error = "El campo NOMBRE es requerido";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        if(mb_strlen($nombre) > 120)
        {
            $codigo_error = "NDC-000203";
            $mensaje_error = "El campo NOMBRE excede 120 caracteres";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        if($descripcion !== null && mb_strlen($descripcion) > 100)
        {
            $codigo_error = "NDC-000204";
            $mensaje_error = "El campo DESCRIPCION excede 100 caracteres";
            $tipo_error = "VALIDACIÓN DE PARÁMETROS";
            return false;
        }

        $dup_id = $database->get("TBL_SUPERADMIN_ROLES",
                                "ID",
                                [
                                    "AND" => [
                                                "ID_INSTANCIA" => $id_instancia,
                                                "NOMBRE" => $nombre
                                            ],
                                    "LIMIT" => 1
                                ]
        );

        if($dup_id)
        {
            $codigo_error = "NDC-000205";
            $mensaje_error = "Ya existe un rol con ese NOMBRE en la instancia";
            $tipo_error = "VALIDACIÓN DE NEGOCIO";
            return false;
        }

        $ins = $database->insert("TBL_SUPERADMIN_ROLES",
                                [
                                    "ID_INSTANCIA" => $id_instancia,
                                    "NOMBRE" => $nombre,
                                    "DESCRIPCION" => $descripcion,
                                    "ARCHIVADO" => $archivado
                                ]
        );

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BDC-000011 | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        $id_nuevo = (int) $database->id();
        $data["id"] = $id_nuevo;
        $data["count"] = ($ins && method_exists($ins, 'rowCount')) ? (int) $ins->rowCount() : 1;
        $data["inserted"] = $database->get("TBL_SUPERADMIN_ROLES",
                                            [
                                                "ID",
                                                "ID_INSTANCIA",
                                                "NOMBRE",
                                                "DESCRIPCION",
                                                "FECHA_CREACION",
                                                "FECHA_ACTUALIZACION",
                                                "ARCHIVADO"
                                            ],
                                            [
                                                "ID" => $id_nuevo
                                            ]
        );

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BDC-000012 | " . $error_info[1];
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
                        "title" => "¡Rol creado!",
                        "message" => "El rol se creó correctamente.",
                        "data" => $data
                    ];
    }
    else
    {
        $response = [
                        "response" => "error",
                        "title" => "No se pudo guardar la información",
                        "message" => "CODIGO: <b>" . $codigo_error . "</b><br>Mensaje: <b>" . $mensaje_error . "</b><br><strong>Contacte a su administrador o soporte</strong>"
                    ];
    }

    echo json_encode($response);
}, $entidad . "_roles_insert_objeto");

// ========= OBTENER VISTAS CHECKED DE UN ROL ===================
$router->map('GET', "$entidad/roles/vistas/checked/byinstanciarol/", function (){
	global $database, $INSTANCIA, $USUARIO;

	$codigo_error = null;
	$mensaje_error = null;
	$tipo_error = null;
	$data = [];

	$id_instancia = isset($_GET['instancia']) ? (int)$_GET['instancia'] : 0;
	if($id_instancia <= 0)
	{
		if(is_object($INSTANCIA) && isset($INSTANCIA->ID))
		{
			$id_instancia = (int)$INSTANCIA->ID;
		}
		elseif(is_array($INSTANCIA) && isset($INSTANCIA['ID']))
		{
			$id_instancia = (int)$INSTANCIA['ID'];
		}
		elseif(is_numeric($INSTANCIA))
		{
			$id_instancia = (int)$INSTANCIA;
		}
	}

	$id_rol = isset($_GET['id_rol']) ? (int)$_GET['id_rol'] : 0;
	$incluir_archivadas	= (int)($_GET['incluir_archivadas'] ?? 0) === 1;
	$busqueda = isset($_GET['busqueda']) ? trim((string)$_GET['busqueda']) : null;

	if($id_instancia <= 0)
	{
		$response = [
						"response" => "error",
						"title" => "Parámetros inválidos",
						"message" => "NDC-000301: Debe proporcionar 'instancia' válida"
					];
		print_r(json_encode($response));
		return;
	}

	$respuesta = $database->action(function ($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $id_instancia, $id_rol, $incluir_archivadas, $busqueda, &$data)
	{

		// ---------- ROL ----------
		$ROL = [
					"ID" => null,
					"ID_INSTANCIA" => $id_instancia,
					"NOMBRE" => "",
					"DESCRIPCION" => "",
					"ARCHIVADO" => 0
				];

		if($id_rol > 0)
		{
			$rol = $database->get("TBL_SUPERADMIN_ROLES", 
									[
										"ID",
										"ID_INSTANCIA",
										"NOMBRE",
										"DESCRIPCION",
										"ARCHIVADO"
									],
									[
										"ID" => $id_rol
									]
			);
			$error_info = $database->error();
			if(!empty($error_info[2]))
			{
				$codigo_error = "BDC-000021 | ".$error_info[1];
				$mensaje_error = $error_info[2];
				$tipo_error = "CONSULTA SQL";
				return false;
			}

			if(!$rol)
			{
				$codigo_error = "NDC-000302"; $mensaje_error = "El rol indicado no existe";
				$tipo_error = "VALIDACIÓN DE PARÁMETROS";
				return false;
			}
			if((int)$rol["ID_INSTANCIA"] !== $id_instancia)
			{
				$codigo_error = "NDC-000303";
				$mensaje_error = "El rol no pertenece a la instancia especificada";
				$tipo_error = "VALIDACIÓN DE PARÁMETROS";
				return false;
			}

			$ROL = [
						"ID" => (int)$rol["ID"],
						"ID_INSTANCIA" => (int)$rol["ID_INSTANCIA"],
						"NOMBRE" => $rol["NOMBRE"],
						"DESCRIPCION" => $rol["DESCRIPCION"],
						"ARCHIVADO" => (int)$rol["ARCHIVADO"]
					];
		}

		// ---------- MÓDULOS ----------
		$modulos = $database->select("TBL_SUPERADMIN_INSTANCIA_MODULO",
										[
											"[>]TBL_SUPERADMIN_MODULOS" => ["ID_MODULO" => "ID"]
										],
										[
											"TBL_SUPERADMIN_MODULOS.ID(ID_MODULO)",
											"TBL_SUPERADMIN_MODULOS.NOMBRE(NOMBRE_MODULO)",
											"TBL_SUPERADMIN_MODULOS.ETIQUETA(ETIQUETA_MODULO)",
											"TBL_SUPERADMIN_MODULOS.DESCRIPCION(DESCRIPCION_MODULO)",
											"TBL_SUPERADMIN_MODULOS.ICONO",
											"TBL_SUPERADMIN_MODULOS.ICONO_V2"
										],
										[
											"TBL_SUPERADMIN_INSTANCIA_MODULO.ID_INSTANCIA" => $id_instancia
										]
		);
		$error_info = $database->error();
		if (!empty($error_info[2]))
		{
			$codigo_error = "BDC-000022 | ".$error_info[1];
			$mensaje_error = $error_info[2];
			$tipo_error = "CONSULTA SQL"; return false;
		}

		$ids_modulos = array_column($modulos, "ID_MODULO");
		if (empty($ids_modulos))
		{
			$data = [
						"ROL" => $ROL,
						"MODULOS" => []
					];
			return true;
		}

		// ----------  VISTAS ----------
		$vista_where = ["ID_MODULO" => $ids_modulos];
		if(!$incluir_archivadas)
		{
			$vista_where["ARCHIVADO"] = 0;
		}
		if($busqueda !== null && $busqueda !== "")
		{
			$like = "%".$busqueda."%";
			$vista_where["AND"] = ["OR" =>["NOMBRE[~]" => $like, "SCRIPT[~]" => $like]];
		}

		$vistas = $database->select("TBL_SUPERADMIN_VISTAS",
										[
											"ID",
											"ID_MODULO",
											"NOMBRE",
											"SCRIPT",
											"ORDEN",
											"TIPO",
											"NIVEL",
											"LEFTNAV_ON",
											"ID_TOP_GROUP",
											"ARCHIVADO"
										],
			array_merge($vista_where, ["ORDER" => ["ARCHIVADO" => "ASC", "NIVEL" => "ASC", "ORDEN" => "ASC"]])
		);
		$error_info = $database->error();
		if(!empty($error_info[2])) {
			$codigo_error = "BDC-000023 | ".$error_info[1];
			$mensaje_error = $error_info[2];
			$tipo_error = "CONSULTA SQL"; return false;
		}

		// ----------  CHECKED ----------
		$checked = [];
		if($id_rol > 0)
		{
			$ids_vistas_checked = $database->select("TBL_SUPERADMIN_ROLES_PERMISOS",
														"ID_VISTA", [
																		"ID_ROL" => $id_rol,
																		"ARCHIVADO" => 0
																	]
			);
			$error_info = $database->error();
			if (!empty($error_info[2]))
			{
				$codigo_error = "BDC-000024 | ".$error_info[1];
				$mensaje_error = $error_info[2];
				$tipo_error = "CONSULTA SQL";
				return false;
			}
			$checked = array_flip($ids_vistas_checked ?: []);
		}

		// ----------  AGRUPAR POR MODULO ----------
		$por_modulo = [];
		foreach ($modulos as $m)
		{
			$por_modulo[$m["ID_MODULO"]] = [
												"ID_MODULO" => (int)$m["ID_MODULO"],
												"NOMBRE_MODULO" => $m["NOMBRE_MODULO"],
												"ETIQUETA_MODULO" => $m["ETIQUETA_MODULO"],
												"DESCRIPCION_MODULO" => $m["DESCRIPCION_MODULO"],
												"ICONO" => $m["ICONO"],
												"ICONO_V2" => $m["ICONO_V2"],
												"CHECKED" => false,
												"VISTAS" => []
											];
		}

		foreach ($vistas as $v)
		{
			$is_checked = isset($checked[$v["ID"]]);
			$por_modulo[$v["ID_MODULO"]]["VISTAS"][] = [
															"ID" => (int)$v["ID"],
															"NOMBRE" => $v["NOMBRE"],
															"SCRIPT" => $v["SCRIPT"],
															"ORDEN" => (int)$v["ORDEN"],
															"TIPO" => $v["TIPO"],
															"NIVEL" => (int)$v["NIVEL"],
															"LEFTNAV_ON" => (int)$v["LEFTNAV_ON"],
															"ID_TOP_GROUP" => $v["ID_TOP_GROUP"],
															"ARCHIVADO" => (int)$v["ARCHIVADO"],
															"CHECKED" => $is_checked
														];
			if ($is_checked)
			{
				$por_modulo[$v["ID_MODULO"]]["CHECKED"] = true;
			}
		}

		$MODULOS = array_values($por_modulo);
		usort($MODULOS, function ($a, $b) {return strcasecmp($a["NOMBRE_MODULO"], $b["NOMBRE_MODULO"]); });

		// ---------- RESPUESTA FINAL ----------
		$data = [
					"ROL"     => $ROL,
					"MODULOS" => $MODULOS
				];
		return true;
	}, true);

	// -------------------- Respuesta --------------------
	if ($respuesta && !$mensaje_error) {
		$response = [
						"response" => "success",
						"title"    => "Módulos, vistas y rol",
						"message"  => "Datos obtenidos correctamente",
						"data"     => $data
					];
		print_r(json_encode($response));
		return;
	}

	$respuesta_log_errores = $database->action(function ($database) use (&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $id_instancia, $USUARIO)
	{
		$database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
							[
								"ID_INSTANCIA" => $id_instancia,
								"TIPO" => $tipo_error,
								"CODIGO" => $codigo_error,
								"DESCRIPCION" => $mensaje_error,
								"RUTA_SERVICIO" => "GET::/private/superadmin/roles/vistas/checked/byinstanciarol/",
								"UBICACION_ARCHIVO" => "superadmin_roles.php",
								"USUARIO_INCIDENCIA"=> (is_object($USUARIO)?($USUARIO->ID??null):(is_array($USUARIO)?($USUARIO['ID']??null):$USUARIO))
							]
		);

		$error_info = $database->error();
		if (!empty($error_info[2]))
		{
			$codigo_error = "SOP-000002 | ".$error_info[1];
			$mensaje_error = $error_info[2];
			return false;
		}

		$id_error = $database->id();
		return true;
	}, true);

	if ($respuesta_log_errores) {
		$response = [
						"response" => "error",
						"title"    => "No se pudo obtener la información",
						"message"  => "No se pudo obtener la información.<br><br><b>Contacte a su administrador o soporte y facilite el <u>número de seguimiento:</u> <span class='font-size-h4 text-dark'>".$id_error."</span></b>"
					];
	}
	else
	{
		$response = [
						"response" => "error",
						"title"    => "No se pudo obtener la información",
						"message"  => "No se pudo obtener la información.<br>CODIGO: <b>".$codigo_error."</b><br>Mensaje: <b>".$mensaje_error."</b><br><strong>Contacte a su administrador o soporte y envíe una captura del error</strong>"
					];
	}

	print_r(json_encode($response));
}, $entidad."_roles_vistas_checked_byinstanciarol");

// ========= GUARDAR ROL Y SINCRONIZAR USUARIOS ===================
$router->map('POST', "$entidad/roles/guardar_y_sincronizar/", function (){
    global $database;

    $codigo_error = '';
    $mensaje_error = '';
    $tipo_error = '';

    $resumen = [];

    $payload_raw = file_get_contents('php://input');
    $payload = json_decode($payload_raw, true);
    if(!is_array($payload))
    {
        $payload = [];
    }

    $id_inst_q = isset($_REQUEST['instancia']) ? (int) $_REQUEST['instancia'] : 0;
    $id_inst_body = (int) ($payload['id_instancia'] ?? 0);

    if($id_inst_q > 0 && $id_inst_body > 0 && $id_inst_q !== $id_inst_body)
    {
        echo json_encode([
                            "response" => "error",
                            "title" => "Instancia inconsistente",
                            "message" => "NDC-050001: La instancia de query no coincide con la del payload"
                        ]);
        return;
    }

    $id_instancia = $id_inst_body ?: $id_inst_q;
    if($id_instancia <= 0)
    {
        echo json_encode([
                            "response" => "error",
                            "title" => "Parámetros inválidos",
                            "message" => "NDC-050002: Instancia no resuelta (envía id_instancia en body o ?instancia=)"
                        ]);
        return;
    }

    $id_rol = (int) ($payload['id_rol'] ?? 0);
    $vistas_payload = is_array($payload['vistas'] ?? null) ? $payload['vistas'] : [];
    if($id_rol <= 0)
    {
        echo json_encode([
                            "response" => "error",
                            "title" => "Parámetros inválidos",
                            "message" => "NDC-050003: Se requiere id_rol"
                        ]);
        return;
    }

    // nombre/descripcion
    $nombre_in_raw = $payload['nombre'] ?? ($payload['NOMBRE'] ?? null);
    $descripcion_in_raw = $payload['descripcion'] ?? ($payload['DESCRIPCION'] ?? null);

    $has_nombre_key = array_key_exists('nombre', $payload) || array_key_exists('NOMBRE', $payload);
    $has_desc_key = array_key_exists('descripcion', $payload) || array_key_exists('DESCRIPCION', $payload);

    $nombre_in = is_null($nombre_in_raw) ? null : (string)$nombre_in_raw;
    $descripcion_in = is_null($descripcion_in_raw) ? null : (string)$descripcion_in_raw;

    $vistas = array_values(
        array_unique(
            array_filter(array_map('intval', $vistas_payload), function ($v) { return $v > 0; })
        )
    );

    $archivar_previos = true;
    $aplicar_v = true;
    $aplicar_m = true;

    // transaccion
    $ok = $database->action(function ($database) use ($id_instancia, $id_rol, $vistas, $archivar_previos, $aplicar_v, $aplicar_m, &$resumen, &$codigo_error, &$mensaje_error, &$tipo_error, $has_nombre_key, $has_desc_key, $nombre_in, $descripcion_in)
    {
        // validar rol
        $rol = $database->get("TBL_SUPERADMIN_ROLES",
                            [
                                "ID",
                                "ID_INSTANCIA",
                                "ARCHIVADO"
                            ],
                            [
                                "ID" => $id_rol
                            ]
        );

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BDC-050101 | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        if(!$rol)
        {
            $codigo_error = "NDC-050101";
            $mensaje_error = "Rol no existe";
            $tipo_error = "VALIDACIÓN";
            return false;
        }

        if((int)$rol["ID_INSTANCIA"] !== $id_instancia)
        {
            $codigo_error = "NDC-050102";
            $mensaje_error = "Rol no pertenece a la instancia";
            $tipo_error = "VALIDACIÓN";
            return false;
        }

        if((int)$rol["ARCHIVADO"] === 1)
        {
            $codigo_error = "NDC-050103";
            $mensaje_error = "Rol archivado";
            $tipo_error = "VALIDACIÓN";
            return false;
        }

        // actualizar NOMBRE / DESCRIPCION si vienen
        $campos_update = [];
        if($has_nombre_key)
        {
            $nombre_trim = is_string($nombre_in) ? trim($nombre_in) : '';
            if($nombre_trim !== '')
            {
                $campos_update['NOMBRE'] = $nombre_trim;
            }
        }

        if($has_desc_key)
        {
            $campos_update['DESCRIPCION'] = is_string($descripcion_in) ? trim($descripcion_in) : '';
        }

        $rol_afectado = 0;
        if(!empty($campos_update))
        {
            $database->update("TBL_SUPERADMIN_ROLES",
                            $campos_update,
                            [
                                "AND" => [
                                            "ID" => $id_rol,
                                            "ID_INSTANCIA" => $id_instancia,
                                            "ARCHIVADO" => 0
                                        ]
                            ]
            );

            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = "BDC-050120 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }
            $rol_afectado = (int)$database->rowCount();
        }

        // validar vistas
        $vistas_validas = $vistas ? $database->select("TBL_SUPERADMIN_VISTAS", "ID", ["ID" => $vistas]) : [];
        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BDC-050102 | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        $vistas_validas = array_map('intval', $vistas_validas ?: []);

        // paso 1
        $archivados_previos = 0;
        $reactivados = 0;
        $insertados = 0;

        if($archivar_previos)
        {
            $database->update("TBL_SUPERADMIN_ROLES_PERMISOS",
                            [
                                "ARCHIVADO" => 1
                            ],
                            [
                                "AND" => [
                                            "ID_ROL" => $id_rol,
                                            "ARCHIVADO" => 0
                                        ]
                            ]
            );

            $archivados_previos = (int)$database->rowCount();
            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = "BDC-050103 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }
        }

        // re-activar existentes / insertar nuevos sobre set deseado
        $existentes = [];
        if($vistas_validas)
        {
            $rows = $database->select("TBL_SUPERADMIN_ROLES_PERMISOS",
                                    [
                                        "ID",
                                        "ID_VISTA",
                                        "ARCHIVADO"
                                    ],
                                    [
                                        "AND" => [
                                                    "ID_ROL" => $id_rol,
                                                    "ID_VISTA" => $vistas_validas
                                                ]
                                    ]
            );

            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = "BDC-050104 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            foreach(($rows ?: []) as $r)
            {
                $existentes[(int)$r["ID_VISTA"]] = [
                                                        "id" => (int)$r["ID"],
                                                        "archivado" => (int)$r["ARCHIVADO"]
                                                    ];
            }
        }

        $to_update_ids = [];
        $to_insert_vals = [];
        foreach($vistas_validas as $v)
        {
            if(isset($existentes[$v]))
            {
                $to_update_ids[] = $existentes[$v]["id"];
            }
            else
            {
                $to_insert_vals[] = [
                                        "ID_ROL" => $id_rol,
                                        "ID_VISTA" => $v,
                                        "ARCHIVADO" => 0
                                    ];
            }
        }

        if($to_update_ids)
        {
            $database->update("TBL_SUPERADMIN_ROLES_PERMISOS",
                            [
                                "ARCHIVADO" => 0
                            ],
                            [
                                "ID" => $to_update_ids
                            ]
            );

            $reactivados = (int)$database->rowCount();
            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = "BDC-050105 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }
        }

        if($to_insert_vals)
        {
            foreach(array_chunk($to_insert_vals, 800) as $chunk)
            {
                $database->insert("TBL_SUPERADMIN_ROLES_PERMISOS", $chunk);
                $error_info = $database->error();
                if($error_info[2])
                {
                    $codigo_error = "BDC-050106 | " . $error_info[1];
                    $mensaje_error = $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                }
                $insertados += (int)$database->rowCount();
            }
        }

        // paso 2
        $usuarios = $database->select("TBL_SUPERADMIN_USUARIOS_ROLES",
                                    "ID_USUARIO",
                                    [
                                        "AND" => [
                                                    "ID_INSTANCIA" => $id_instancia,
                                                    "ID_ROL" => $id_rol,
                                                    "ARCHIVADO" => 0
                                                ]
                                    ]
        ) ?: [];

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BDC-050107 | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        $usuarios = array_values(array_unique(array_map('intval', $usuarios)));

        // paso 3
        $roles_por_usuario = [];
        if($usuarios)
        {
            $roles_por_usuario = $database->select("TBL_SUPERADMIN_USUARIOS_ROLES",
                                                [
                                                    "ID_USUARIO",
                                                    "ID_ROL"
                                                ],
                                                [
                                                    "AND" => [
                                                                "ID_INSTANCIA" => $id_instancia,
                                                                "ID_USUARIO" => $usuarios,
                                                                "ARCHIVADO" => 0
                                                            ]
                                                ]
            ) ?: [];

            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = "BDC-050108 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }
        }

        $roles_map = [];
        foreach($roles_por_usuario as $r)
        {
            $u = (int)$r["ID_USUARIO"];
            $rr = (int)$r["ID_ROL"];
            if(!isset($roles_map[$u]))
            {
                $roles_map[$u] = [];
            }
            $roles_map[$u][$rr] = true;
        }

        $todos_roles = [];
        foreach($roles_map as $u => $set)
        {
            $todos_roles = array_merge($todos_roles, array_keys($set));
        }
        $todos_roles = array_values(array_unique($todos_roles));

        $vistas_por_rol = [];
        if($todos_roles)
        {
            $rows = $database->select("TBL_SUPERADMIN_ROLES_PERMISOS",
                                    [
                                        "ID_ROL",
                                        "ID_VISTA"
                                    ],
                                    [
                                        "AND" => [
                                                    "ID_ROL" => $todos_roles,
                                                    "ARCHIVADO" => 0
                                                ]
                                    ]
            ) ?: [];

            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = "BDC-050109 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            foreach($rows as $r)
            {
                $vistas_por_rol[(int)$r["ID_ROL"]][(int)$r["ID_VISTA"]] = true;
            }
        }

        $vistas_all = [];
        foreach($vistas_por_rol as $rr => $set)
        {
            $vistas_all = array_merge($vistas_all, array_keys($set));
        }
        $vistas_all = array_values(array_unique($vistas_all));

        $modulo_por_vista = [];
        if($vistas_all)
        {
            $rows = $database->select("TBL_SUPERADMIN_VISTAS",
                                    [
                                        "ID",
                                        "ID_MODULO"
                                    ],
                                    [
                                        "ID" => $vistas_all
                                    ]
            ) ?: [];

            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = "BDC-050110 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            foreach($rows as $r)
            {
                $modulo_por_vista[(int)$r["ID"]] = (int)$r["ID_MODULO"];
            }
        }

        // paso 4
        $insert_batch = function ($table, $rows) use ($database, &$codigo_error, &$mensaje_error, &$tipo_error)
        {
            foreach(array_chunk($rows, 800) as $chunk)
            {
                if($chunk)
                {
                    $database->insert($table, $chunk);
                }
                $error_info = $database->error();
                if($error_info[2])
                {
                    $codigo_error = "BDC-050199 | " . $error_info[1];
                    $mensaje_error = $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                }
            }
            return true;
        };

        $total_vistas_ins = 0;
        $total_modulos_ins = 0;

        foreach($usuarios as $u)
        {
            // limpiar previos
            $database->delete("TBL_SUPERADMIN_INSTANCIA_USUARIO_VISTA",
                            [
                                "AND" => [
                                            "ID_INSTANCIA" => $id_instancia,
                                            "ID_USUARIO" => $u
                                        ]
                            ]
            );

            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = "BDC-050111 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            $database->delete("TBL_SUPERADMIN_INSTANCIA_USUARIO_MODULO",
                            [
                                "AND" => [
                                            "ID_INSTANCIA" => $id_instancia,
                                            "ID_USUARIO" => $u
                                        ]
                            ]
            );

            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = "BDC-050112 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            // union de vistas de todos los roles activos del usuario
            $union_v = [];
            if(!empty($roles_map[$u]))
            {
                foreach(array_keys($roles_map[$u]) as $rr)
                {
                    if(!empty($vistas_por_rol[$rr]))
                    {
                        foreach($vistas_por_rol[$rr] as $vv => $_)
                        {
                            $union_v[$vv] = true;
                        }
                    }
                }
            }
            $union_v_ids = array_keys($union_v);

            if($aplicar_v && $union_v_ids)
            {
                $batch = [];
                foreach($union_v_ids as $vv)
                {
                    $batch[] = [
                                "ID_INSTANCIA" => $id_instancia,
                                "ID_USUARIO" => $u,
                                "ID_VISTA" => $vv
                            ];
                }
                if(!$insert_batch("TBL_SUPERADMIN_INSTANCIA_USUARIO_VISTA", $batch))
                {
                    return false;
                }
                $total_vistas_ins += count($batch);
            }

            if($aplicar_m && $union_v_ids && $modulo_por_vista)
            {
                $mods_union = [];
                foreach($union_v_ids as $vv)
                {
                    if(isset($modulo_por_vista[$vv]))
                    {
                        $mods_union[$modulo_por_vista[$vv]] = true;
                    }
                }
                if($mods_union)
                {
                    $batch = [];
                    foreach(array_keys($mods_union) as $mm)
                    {
                        $batch[] = [
                                    "ID_INSTANCIA" => $id_instancia,
                                    "ID_USUARIO" => $u,
                                    "ID_MODULO" => $mm
                                ];
                    }
                    if(!$insert_batch("TBL_SUPERADMIN_INSTANCIA_USUARIO_MODULO", $batch))
                    {
                        return false;
                    }
                    $total_modulos_ins += count($batch);
                }
            }
        }

        $resumen = [
                    "instancia" => $id_instancia,
                    "id_rol" => $id_rol,
                    "rol_actualizado" => [
                                            "campos" => array_keys($campos_update),
                                            "afectados" => $rol_afectado,
                                            "valores_nuevos" => [
                                                                    "NOMBRE" => $campos_update['NOMBRE'] ?? null,
                                                                    "DESCRIPCION" => $campos_update['DESCRIPCION'] ?? null,
                                                                ]
                                        ],
                    "plantilla" => [
                                    "vistas_payload" => count($vistas),
                                    "vistas_validas" => count($vistas_validas),
                                    "archivar_previos" => (int) $archivar_previos,
                                    "archivados_previos" => $archivados_previos,
                                    "reactivados" => $reactivados,
                                    "insertados" => $insertados
                                ],
                    "sincronizacion" => [
                                        "usuarios_afectados" => count($usuarios),
                                        "vistas_insertadas" => $total_vistas_ins,
                                        "modulos_insertados" => $total_modulos_ins,
                                        "aplicar" => [
                                                        "vistas" => (bool) $aplicar_v,
                                                        "modulos" => (bool) $aplicar_m
                                                    ]
                                    ]
                ];

        return true;
    }, true);

    // respuesta
    if($ok && !$mensaje_error)
    {
        echo json_encode([
                            "response" => "success",
                            "title" => "Actualización completada",
                            "message" => "Rol actualizado (si se envió nombre/descr.) y permisos sincronizados.",
                            "data" => $resumen
                        ]);
        return;
    }

    echo json_encode([
                        "response" => "error",
                        "title" => "Actualización fallida",
                        "message" => "Código: <b>" . ($codigo_error ?? "SOP-050199") . "</b><br>Mensaje: <b>" . ($mensaje_error ?? "Error no especificado") . "</b>"
                    ]);
}, $entidad . "_roles_guardar_y_sincronizar");

// ========= ARCHIVAR ROL Y REMOVER SUS PERMISOS DE LOS USUARIOS ==
$router->map('PUT', "$entidad/roles/archivar/", function (){
    global $database;

    $codigo_error = '';
    $mensaje_error = '';
    $tipo_error = '';

    // resumen para el front
    $resumen = [
                "usuarios_afectados" => 0,
                "permisos_vista_eliminados" => 0,
                "permisos_modulo_eliminados" => 0,
                "asignaciones_archivadas" => 0,
                "rol_archivado" => 0,
                "plantilla_permisos_archivada" => 0
            ];

    $raw = file_get_contents('php://input');
    $body = json_decode($raw, true);
    if(!is_array($body))
    {
        $body = [];
    }

    $id_inst_q = isset($_REQUEST['instancia']) ? (int)$_REQUEST['instancia'] : 0;
    $id_inst_body = (int)($body['id_instancia'] ?? 0);

    if($id_inst_q > 0 && $id_inst_body > 0 && $id_inst_q !== $id_inst_body)
    {
        echo json_encode([
                            "response" => "error",
                            "title" => "Instancia inconsistente",
                            "message" => "NDC-060001: La instancia de query no coincide con la del payload."
                        ]);
        return;
    }

    $id_instancia = $id_inst_body ?: $id_inst_q;
    if($id_instancia <= 0)
    {
        echo json_encode([
                            "response" => "error",
                            "title" => "Parámetros inválidos",
                            "message" => "NDC-060002: Instancia no resuelta (envía id_instancia en body o ?instancia=)."
                        ]);
        return;
    }

    $id_rol = (int)($body['id_rol'] ?? ($_REQUEST['id_rol'] ?? 0));
    if($id_rol <= 0)
    {
        echo json_encode([
                            "response" => "error",
                            "title" => "Parámetros inválidos",
                            "message" => "NDC-060003: Se requiere id_rol."
                        ]);
        return;
    }

    $respuesta = $database->action(function($database) use ($id_instancia, $id_rol, &$resumen, &$codigo_error, &$mensaje_error, &$tipo_error)
    {
        // validar rol
        $rol = $database->get("TBL_SUPERADMIN_ROLES",
                            [
                                "ID",
                                "ID_INSTANCIA",
                                "ARCHIVADO"
                            ],
                            [
                                "ID" => $id_rol
                            ]
        );

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BDC-060101 | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        if(!$rol)
        {
            $codigo_error = "NDC-060101";
            $mensaje_error = "Rol no existe.";
            $tipo_error = "VALIDACIÓN";
            return false;
        }

        if((int)$rol['ID_INSTANCIA'] !== $id_instancia)
        {
            $codigo_error = "NDC-060102";
            $mensaje_error = "El rol no pertenece a la instancia.";
            $tipo_error = "VALIDACIÓN";
            return false;
        }

        if((int)$rol['ARCHIVADO'] === 1)
        {
            $codigo_error = "NDC-060103";
            $mensaje_error = "El rol ya está archivado.";
            $tipo_error = "VALIDACIÓN";
            return false;
        }

        // usuarios con ese rol (activos) en la instancia
        $usuarios = $database->select("TBL_SUPERADMIN_USUARIOS_ROLES",
                                    "ID_USUARIO",
                                    [
                                        "AND" => [
                                                    "ID_INSTANCIA" => $id_instancia,
                                                    "ID_ROL" => $id_rol,
                                                    "ARCHIVADO" => 0
                                                ]
                                    ]
        ) ?: [];

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BDC-060102 | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        $usuarios = array_values(array_unique(array_map('intval', $usuarios)));
        $resumen["usuarios_afectados"] = count($usuarios);

        // archivar ROL
        // (revisar porque no deja hacerlo con meedo)
        /*
        $database->update("TBL_SUPERADMIN_ROLES",
                        [
                            "ARCHIVADO" => 1,
                        ],
                        [
                            "AND" => [
                                        "ID" => $id_rol,
                                        "ID_INSTANCIA" => $id_instancia,
                                        "ARCHIVADO" => 0
                                    ]
                        ]
        );

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BDC-060103 | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        $resumen["rol_archivado"] = (int)$database->rowCount();

        if($resumen["rol_archivado"] === 0)
        {
            $codigo_error = "NDC-060104";
            $mensaje_error = "No fue posible archivar el rol (posible concurrencia).";
            $tipo_error = "VALIDACIÓN";
            return false;
        }
        */

        $update_sql = "UPDATE TBL_SUPERADMIN_ROLES 
                       SET ARCHIVADO = 1, FECHA_ACTUALIZACION = NOW() 
                       WHERE ID = $id_rol AND ID_INSTANCIA = $id_instancia";

        $database->query($update_sql);

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BDC-060103 | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        $resumen['rol_archivado'] = (int)$database->pdo->query("SELECT ROW_COUNT()")->fetchColumn();

        $database->update("TBL_SUPERADMIN_USUARIOS_ROLES",
                        [
                            "ARCHIVADO" => 1
                        ],
                        [
                            "AND" => [
                                        "ID_INSTANCIA" => $id_instancia,
                                        "ID_ROL" => $id_rol,
                                        "ARCHIVADO" => 0
                                    ]
                        ]
        );

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BDC-060104 | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        $resumen["asignaciones_archivadas"] = (int)$database->rowCount();

        $database->update("TBL_SUPERADMIN_ROLES_PERMISOS",
                        [
                            "ARCHIVADO" => 1
                        ],
                        [
                            "ID_ROL" => $id_rol
                        ]
        );

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BDC-060105 | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        $resumen["plantilla_permisos_archivada"] = (int)$database->rowCount();

        if($usuarios)
        {
            // vistas
            $database->delete("TBL_SUPERADMIN_INSTANCIA_USUARIO_VISTA",
                            [
                                "AND" => [
                                            "ID_INSTANCIA" => $id_instancia,
                                            "ID_USUARIO" => $usuarios
                                        ]
                            ]
            );

            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = "BDC-060106 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            $resumen["permisos_vista_eliminados"] = (int)$database->rowCount();

            // modulos
            $database->delete("TBL_SUPERADMIN_INSTANCIA_USUARIO_MODULO",
                            [
                                "AND" => [
                                            "ID_INSTANCIA" => $id_instancia,
                                            "ID_USUARIO" => $usuarios
                                        ]
                            ]
            );

            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = "BDC-060107 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            $resumen["permisos_modulo_eliminados"] = (int)$database->rowCount();
        }

        return true;
    }, true);

    // respuesta
    if($respuesta && !$mensaje_error)
    {
        echo json_encode([
                            "response" => "success",
                            "title" => "Rol archivado correctamente",
                            "message" => "El rol fue archivado y se eliminaron los permisos de sus usuarios en la instancia.",
                            "data" => $resumen
                        ]);
        return;
    }

    echo json_encode([
                        "response" => "error",
                        "title" => "No se pudo archivar el rol",
                        "message" => "Código: <b>" . ($codigo_error ?: "SOP-060199") . "</b><br>Mensaje: <b>" . ($mensaje_error ?: "Error no especificado") . "</b>"
                    ]);
}, $entidad . "_roles_archivar");

// ========= REACTIVAR ROL Y SU PLANTILLA DE PERMISOS ============
$router->map('PUT', "$entidad/roles/reactivar/", function (){
    global $database;

    $codigo_error = '';
    $mensaje_error = '';
    $tipo_error = '';

    $resumen = [
                "usuarios_afectados" => 0,
                "asignaciones_reactivadas" => 0,
                "plantilla_permisos_activada" => 0,
                "permisos_vista_insertados" => 0,
                "permisos_modulo_insertados" => 0,
                "rol_reactivado" => 0,
            ];

    $raw = file_get_contents('php://input');
    $body = json_decode($raw, true);
    if(!is_array($body))
    {
        $body = [];
    }

    $id_inst_q = isset($_REQUEST['instancia']) ? (int)$_REQUEST['instancia'] : 0;
    $id_inst_body = (int)($body['id_instancia'] ?? 0);

    if($id_inst_q > 0 && $id_inst_body > 0 && $id_inst_q !== $id_inst_body)
    {
        echo json_encode([
                            "response" => "error",
                            "title" => "Instancia inconsistente",
                            "message" => "NDC-061001: La instancia de query no coincide con la del payload."
                        ]);
        return;
    }

    $id_instancia = $id_inst_body ?: $id_inst_q;
    if($id_instancia <= 0)
    {
        echo json_encode([
                            "response" => "error",
                            "title" => "Parámetros inválidos",
                            "message" => "NDC-061002: Instancia no resuelta (envía id_instancia en body o ?instancia=)."
                        ]);
        return;
    }

    $id_rol = (int)($body['id_rol'] ?? ($_REQUEST['id_rol'] ?? 0));
    if($id_rol <= 0)
    {
        echo json_encode([
                            "response" => "error",
                            "title" => "Parámetros inválidos",
                            "message" => "NDC-061003: Se requiere id_rol."
                        ]);
        return;
    }

    // transaccion
    $respuesta = $database->action(function($database) use ($id_instancia, $id_rol, &$resumen, &$codigo_error, &$mensaje_error, &$tipo_error)
    {
        // validar ROL
        $rol = $database->get("TBL_SUPERADMIN_ROLES",
                            [
                                "ID",
                                "ID_INSTANCIA",
                                "ARCHIVADO"
                            ],
                            [
                                "ID" => $id_rol
                            ]
        );

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BDC-061101 | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        if(!$rol)
        {
            $codigo_error = "NDC-061101";
            $mensaje_error = "Rol no existe.";
            $tipo_error = "VALIDACIÓN";
            return false;
        }

        if((int)$rol['ID_INSTANCIA'] !== $id_instancia)
        {
            $codigo_error = "NDC-061102";
            $mensaje_error = "El rol no pertenece a la instancia.";
            $tipo_error = "VALIDACIÓN";
            return false;
        }

        if((int)$rol['ARCHIVADO'] === 0)
        {
            $codigo_error = "NDC-061103";
            $mensaje_error = "El rol ya está activo.";
            $tipo_error = "VALIDACIÓN";
            return false;
        }

        // reactivar ROL (SQL directo, por el tema de no se puede usar meedo en esta parte)
        $sql = "UPDATE TBL_SUPERADMIN_ROLES
                SET ARCHIVADO = 0, FECHA_ACTUALIZACION = NOW()
                WHERE ID = {$id_rol} AND ID_INSTANCIA = {$id_instancia}";
        $database->query($sql);
        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BDC-061102 | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        $rol_ok = $database->get("TBL_SUPERADMIN_ROLES",
                                [
                                    "ARCHIVADO"
                                ],
                                [
                                    "ID" => $id_rol,
                                    "ID_INSTANCIA" => $id_instancia
                                ]
        );

        if(!$rol_ok || (int)$rol_ok["ARCHIVADO"] !== 0)
        {
            $codigo_error = "NDC-061104";
            $mensaje_error = "No fue posible reactivar el rol (posible concurrencia).";
            $tipo_error = "VALIDACIÓN";
            return false;
        }

        $resumen["rol_reactivado"] = 1;

        // reactivar plantilla de permisos del rol
        $database->update("TBL_SUPERADMIN_ROLES_PERMISOS",
                        [
                            "ARCHIVADO" => 0
                        ],
                        [
                            "ID_ROL" => $id_rol
                        ]
        );

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BDC-061103 | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        $resumen["plantilla_permisos_activada"] = (int)$database->rowCount();

        // reactivar asignaciones usuario-rol
        $database->update("TBL_SUPERADMIN_USUARIOS_ROLES",
                        [
                            "ARCHIVADO" => 0
                        ],
                        [
                            "AND" => [
                                        "ID_INSTANCIA" => $id_instancia,
                                        "ID_ROL" => $id_rol,
                                        "ARCHIVADO" => 1
                                    ]
                        ]
        );

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BDC-061104 | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        $resumen["asignaciones_reactivadas"] = (int)$database->rowCount();

        // usuarios afectados (con este rol ACTIVO ahora)
        $usuarios = $database->select("TBL_SUPERADMIN_USUARIOS_ROLES",
                                    "ID_USUARIO",
                                    [
                                        "AND" => [
                                                    "ID_INSTANCIA" => $id_instancia,
                                                    "ID_ROL" => $id_rol,
                                                    "ARCHIVADO" => 0
                                                ]
                                    ]
        ) ?: [];

        $error_info = $database->error();
        if($error_info[2])
        {
            $codigo_error = "BDC-061105 | " . $error_info[1];
            $mensaje_error = $error_info[2];
            $tipo_error = "CONSULTA SQL";
            return false;
        }

        $usuarios = array_values(array_unique(array_map('intval', $usuarios)));
        $resumen["usuarios_afectados"] = count($usuarios);

        // precarga: todos los ROLES ACTIVOS de esos usuarios en la instancia
        $roles_por_usuario = [];
        if($usuarios)
        {
            $roles_por_usuario = $database->select("TBL_SUPERADMIN_USUARIOS_ROLES",
                                                [
                                                    "ID_USUARIO",
                                                    "ID_ROL"
                                                ],
                                                [
                                                    "AND" => [
                                                                "ID_INSTANCIA" => $id_instancia,
                                                                "ID_USUARIO" => $usuarios,
                                                                "ARCHIVADO" => 0
                                                            ]
                                                ]
            ) ?: [];

            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = "BDC-061106 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }
        }

        $roles_map = [];
        foreach($roles_por_usuario as $r)
        {
            $u = (int)$r["ID_USUARIO"];
            $rr = (int)$r["ID_ROL"];
            if(!isset($roles_map[$u]))
            {
                $roles_map[$u] = [];
            }
            $roles_map[$u][$rr] = true;
        }

        $todos_roles = [];
        foreach($roles_map as $u => $set)
        {
            $todos_roles = array_merge($todos_roles, array_keys($set));
        }
        $todos_roles = array_values(array_unique($todos_roles));

        // vistas activas por rol
        $vistas_por_rol = [];
        if($todos_roles)
        {
            $rows = $database->select("TBL_SUPERADMIN_ROLES_PERMISOS",
                                    [
                                        "ID_ROL",
                                        "ID_VISTA"
                                    ],
                                    [
                                        "AND" => [
                                                    "ID_ROL" => $todos_roles,
                                                    "ARCHIVADO" => 0
                                                ]
                                    ]
            ) ?: [];

            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = "BDC-061107 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            foreach($rows as $r)
            {
                $vistas_por_rol[(int)$r["ID_ROL"]][(int)$r["ID_VISTA"]] = true;
            }
        }

        // mapeo modulo por vista
        $vistas_all = [];
        foreach($vistas_por_rol as $rr => $set)
        {
            $vistas_all = array_merge($vistas_all, array_keys($set));
        }
        $vistas_all = array_values(array_unique($vistas_all));

        $modulo_por_vista = [];
        if($vistas_all)
        {
            $rows = $database->select("TBL_SUPERADMIN_VISTAS",
                                    [
                                        "ID",
                                        "ID_MODULO"
                                    ],
                                    [
                                        "ID" => $vistas_all
                                    ]
            ) ?: [];

            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = "BDC-061108 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            foreach($rows as $r)
            {
                $modulo_por_vista[(int)$r["ID"]] = (int)$r["ID_MODULO"];
            }
        }

        // helper batch insert
        $insert_batch = function ($table, $rows) use ($database, &$codigo_error, &$mensaje_error, &$tipo_error)
        {
            foreach(array_chunk($rows, 800) as $chunk)
            {
                if($chunk)
                {
                    $database->insert($table, $chunk);
                }
                $error_info = $database->error();
                if($error_info[2])
                {
                    $codigo_error = "BDC-061199 | " . $error_info[1];
                    $mensaje_error = $error_info[2];
                    $tipo_error = "CONSULTA SQL";
                    return false;
                }
            }
            return true;
        };

        // re-construir permisos por usuario (union de TODOS sus roles activos)
        foreach($usuarios as $u)
        {
            // borrar permisos actuales
            $database->delete("TBL_SUPERADMIN_INSTANCIA_USUARIO_VISTA",
                            [
                                "AND" => [
                                            "ID_INSTANCIA" => $id_instancia,
                                            "ID_USUARIO" => $u
                                        ]
                            ]
            );

            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = "BDC-061109 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            $database->delete("TBL_SUPERADMIN_INSTANCIA_USUARIO_MODULO",
                            [
                                "AND" => [
                                            "ID_INSTANCIA" => $id_instancia,
                                            "ID_USUARIO" => $u
                                        ]
                            ]
            );

            $error_info = $database->error();
            if($error_info[2])
            {
                $codigo_error = "BDC-061110 | " . $error_info[1];
                $mensaje_error = $error_info[2];
                $tipo_error = "CONSULTA SQL";
                return false;
            }

            // union de vistas
            $union_v = [];
            if(!empty($roles_map[$u]))
            {
                foreach(array_keys($roles_map[$u]) as $rr)
                {
                    if(!empty($vistas_por_rol[$rr]))
                    {
                        foreach($vistas_por_rol[$rr] as $vv => $_)
                        {
                            $union_v[$vv] = true;
                        }
                    }
                }
            }
            $union_v_ids = array_keys($union_v);

            // insertar vistas
            if($union_v_ids)
            {
                $batch = [];
                foreach($union_v_ids as $vv)
                {
                    $batch[] = [
                                "ID_INSTANCIA" => $id_instancia,
                                "ID_USUARIO" => $u,
                                "ID_VISTA" => $vv
                            ];
                }
                if(!$insert_batch("TBL_SUPERADMIN_INSTANCIA_USUARIO_VISTA", $batch))
                {
                    return false;
                }
                $resumen["permisos_vista_insertados"] += count($batch);
            }

            // insertar modulos (derivados de vistas)
            if($union_v_ids && $modulo_por_vista)
            {
                $mods_union = [];
                foreach($union_v_ids as $vv)
                {
                    if(isset($modulo_por_vista[$vv]))
                    {
                        $mods_union[$modulo_por_vista[$vv]] = true;
                    }
                }
                if($mods_union)
                {
                    $batch = [];
                    foreach(array_keys($mods_union) as $mm)
                    {
                        $batch[] = [
                                    "ID_INSTANCIA" => $id_instancia,
                                    "ID_USUARIO" => $u,
                                    "ID_MODULO" => $mm
                                ];
                    }
                    if(!$insert_batch("TBL_SUPERADMIN_INSTANCIA_USUARIO_MODULO", $batch))
                    {
                        return false;
                    }
                    $resumen["permisos_modulo_insertados"] += count($batch);
                }
            }
        }

        return true;
    }, true);

    // respuesta
    if($respuesta && !$mensaje_error)
    {
        echo json_encode([
                            "response" => "success",
                            "title" => "Rol reactivado correctamente",
                            "message" => "El rol fue reactivado y se restauraron los permisos de los usuarios en la instancia.",
                            "data" => $resumen
                        ]);
        return;
    }

    echo json_encode([
                        "response" => "error",
                        "title" => "No se pudo reactivar el rol",
                        "message" => "Código: <b>" . ($codigo_error ?: "SOP-061199") . "</b><br>Mensaje: <b>" . ($mensaje_error ?: "Error no especificado") . "</b>"
                    ]);
}, $entidad . "_roles_reactivar");

// vistas de una instancia
$router->map('GET', "$entidad/instancia/vistas/", function(){
	global $database, $INSTANCIA, $USUARIO;

	$codigo_error = null;
	$mensaje_error = null;
	$tipo_error = null;

	$respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$vistas)
	{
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
											"TBL_SUPERADMIN_INSTANCIA_USUARIO_VISTA.ID_USUARIO" => $USUARIO,
											"TBL_SUPERADMIN_INSTANCIA_USUARIO_VISTA.ARCHIVADO" => 0,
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
						"message" => "Se han obtenido las vistas correctamente",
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
									"RUTA_SERVICIO" => "GET::/instancia/vistas/",
									"UBICACION_ARCHIVO" => "superadmin.php",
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
}, $entidad."_get_instancia_vistas");

$router->map('GET', "$entidad/instancia/vistas/by-id/", function(){
	global $database, $USUARIO, $INSTANCIA;

	$codigo_error = null;
	$mensaje_error = null;
	$tipo_error = null;

	$id_instancia = $_REQUEST["id_instancia"];

	$respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $USUARIO, $id_instancia, &$vistas)
	{
		if(!$id_instancia)
		{
			$codigo_error = "ERR-000000000 | Falta parámetro id_instancia";
			$mensaje_error = "El endpoint requiere el parámetro id_instancia";
			$tipo_error = "VALIDACIÓN DE PARÁMETROS";
			return false;
		}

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
											"TBL_SUPERADMIN_INSTANCIA_MODULO.ID_INSTANCIA" => $id_instancia,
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
						"message" => "Se han obtenido las vistas correctamente",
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
									"RUTA_SERVICIO" => "GET::/instancia/vistas/by-id/",
									"UBICACION_ARCHIVO" => "superadmin.php",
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
}, $entidad."_get_instancia_vistas_by_id");


$router->map('POST', "$entidad/usuario/vista-inicio/", function(){
	global $database, $INSTANCIA, $USUARIO;

	$codigo_error = null;
	$mensaje_error = null;
	$tipo_error = null;

	$json_objeto = file_get_contents("php://input");
	$vista_inicio = json_decode($json_objeto, true);

	$respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $INSTANCIA, $USUARIO, &$vista_inicio, &$other_returns)
	{
		$id_usuario = $vista_inicio["id_usuario"];
		$id_vista = isset($vista_inicio["id_vista"]) ? $vista_inicio["id_vista"] : null;

		if(!$id_usuario)
		{
			$codigo_error = "ERR-000000000 | Faltan datos requeridos";
			$mensaje_error = "Se requiere el campo id_usuario";
			$tipo_error = "VALIDACIÓN DE PARÁMETROS";
			return false;
		}

		$existe_activo = $database->get("TBL_SUPERADMIN_USUARIO_VISTA_INICIO",
									"ID",
									[
										"AND" => [
											"ID_INSTANCIA" => $INSTANCIA,
											"ID_USUARIO" => $id_usuario,
											"ARCHIVADO" => 0
										]
									]
		);

		$existe_archivado = $database->get("TBL_SUPERADMIN_USUARIO_VISTA_INICIO",
									"ID",
									[
										"AND" => [
											"ID_INSTANCIA" => $INSTANCIA,
											"ID_USUARIO" => $id_usuario,
											"ARCHIVADO" => 1
										]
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
														"ID" => $existe_activo,
														"ID_INSTANCIA" => $INSTANCIA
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

			return true;
		}

		if($existe_activo)
		{
			$data_update = $database->update("TBL_SUPERADMIN_USUARIO_VISTA_INICIO",
												[
													"ID_VISTA" => $id_vista,
													"ARCHIVADO" => 0
												],
												[
													"ID" => $existe_activo,
													"ID_INSTANCIA" => $INSTANCIA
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
													"ID" => $existe_archivado,
													"ID_INSTANCIA" => $INSTANCIA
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

		return true;
	}, true);

	if(!$mensaje_error)
	{
		$response = [
						"response" => "success",
						"title" => "¡Vista de inicio guardada correctamente!",
						"message" => "Se ha " . $other_returns["accion"] . " la vista de inicio",
						"data" => $other_returns
					];
	}
	else
	{
		$respuesta_log_errores = $database->action(function($database)use(&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $USUARIO, $INSTANCIA)
		{
			$database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
								[
									"ID_INSTANCIA" => $INSTANCIA,
									"TIPO" => $tipo_error,
									"CODIGO" => $codigo_error,
									"DESCRIPCION" => $mensaje_error,
									"RUTA_SERVICIO" => "POST::/usuario/vista-inicio/",
									"UBICACION_ARCHIVO" => "superadmin.php",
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
}, $entidad."_post_usuario_vista_inicio");

$router->map('POST', "$entidad/instancia/vista-inicio/guardar/", function(){
	global $database, $USUARIO, $INSTANCIA;

	$codigo_error = null;
	$mensaje_error = null;
	$tipo_error = null;

	$json_objeto = file_get_contents("php://input");
	$vista_inicio = json_decode($json_objeto, true);

	$respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $USUARIO, &$vista_inicio, &$other_returns, $INSTANCIA)
	{
		$id_instancia = $vista_inicio["id_instancia"];
		$id_vista = $vista_inicio["id_vista"];

		if(!$id_instancia)
		{
			$codigo_error = "ERR-000000000 | Falta id_instancia";
			$mensaje_error = "Se requiere el campo id_instancia";
			$tipo_error = "VALIDACIÓN DE PARÁMETROS";
			return false;
		}

		$existe_activo = $database->get("TBL_SUPERADMIN_INSTANCIA_VISTA_INICIO",
									"ID",
									[
										"ID_INSTANCIA" => $id_instancia,
										"ARCHIVADO" => 0
									]
		);

		$existe_archivado = $database->get("TBL_SUPERADMIN_INSTANCIA_VISTA_INICIO",
									"ID",
									[
										"ID_INSTANCIA" => $id_instancia,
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
														"ID" => $existe_activo,
														"ID_INSTANCIA" => $INSTANCIA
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

			$other_returns["id_instancia"] = $id_instancia;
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
													"ID" => $existe_activo,
													"ID_INSTANCIA" => $id_instancia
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
													"ID" => $existe_archivado,
													"ID_INSTANCIA" => $id_instancia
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
													"ID_INSTANCIA" => $id_instancia,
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

		$other_returns["id_instancia"] = $id_instancia;
		$other_returns["id_vista"] = $id_vista;

		return true;
	}, true);

	if(!$mensaje_error)
	{
		$response = [
						"response" => "success",
						"title" => "¡Vista de inicio guardada correctamente!",
						"message" => "Se ha " . $other_returns["accion"] . " la vista de inicio",
						"data" => $other_returns
					];
	}
	else
	{
		$respuesta_log_errores = $database->action(function($database)use(&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $USUARIO, $INSTANCIA)
		{
			$database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
								[
									"ID_INSTANCIA" => $INSTANCIA,
									"TIPO" => $tipo_error,
									"CODIGO" => $codigo_error,
									"DESCRIPCION" => $mensaje_error,
									"RUTA_SERVICIO" => "POST::/instancia/vista-inicio/guardar/",
									"UBICACION_ARCHIVO" => "superadmin.php",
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


$router->map('GET', "$entidad/usuario/vista-inicio/", function(){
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
										"ID_INSTANCIA" => $INSTANCIA,
										"ID_USUARIO" => $id_usuario,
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
									"RUTA_SERVICIO" => "GET::/usuario/vista-inicio/",
									"UBICACION_ARCHIVO" => "superadmin.php",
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

$router->map('GET', "$entidad/instancia/vista-inicio/", function(){
	global $database, $USUARIO, $INSTANCIA;

	$codigo_error = null;
	$mensaje_error = null;
	$tipo_error = null;

	$id_instancia = $_REQUEST["id_instancia"];

	$respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $USUARIO, $id_instancia, &$vista)
	{
		if(!$id_instancia)
		{
			$codigo_error = "ERR-000000000 | Falta parámetro id_instancia";
			$mensaje_error = "El endpoint requiere el parámetro id_instancia";
			$tipo_error = "VALIDACIÓN DE PARÁMETROS";
			return false;
		}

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
										"TBL_SUPERADMIN_INSTANCIA_VISTA_INICIO.ID_INSTANCIA" => $id_instancia,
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
		$respuesta_log_errores = $database->action(function($database)use(&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $USUARIO, $INSTANCIA)
		{
			$database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
								[
									"ID_INSTANCIA" => $INSTANCIA,
									"TIPO" => $tipo_error,
									"CODIGO" => $codigo_error,
									"DESCRIPCION" => $mensaje_error,
									"RUTA_SERVICIO" => "GET::/instancia/vista-inicio/",
									"UBICACION_ARCHIVO" => "superadmin.php",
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

$router->map('GET', "$entidad/usuario/vistas-disponibles/", function(){
	global $database, $USUARIO, $INSTANCIA;

	$codigo_error = null;
	$mensaje_error = null;
	$tipo_error = null;

	$id_usuario = $_REQUEST["id_usuario"];
	$id_instancia = $_REQUEST["id_instancia"] ?? $INSTANCIA;

	$respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $USUARIO, $id_usuario, $id_instancia, &$vistas)
	{
		if(!$id_usuario)
		{
			$codigo_error = "ERR-000000000 | Falta parámetro id_usuario";
			$mensaje_error = "El endpoint requiere el parámetro id_usuario";
			$tipo_error = "VALIDACIÓN DE PARÁMETROS";
			return false;
		}

		if(!$id_instancia)
		{
			$codigo_error = "ERR-000000000 | Falta parámetro id_instancia";
			$mensaje_error = "El endpoint requiere el parámetro id_instancia";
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
											"TBL_SUPERADMIN_INSTANCIA_USUARIO_VISTA.ID_INSTANCIA" => $id_instancia,
											"TBL_SUPERADMIN_INSTANCIA_USUARIO_VISTA.ID_USUARIO" => $id_usuario,
											"TBL_SUPERADMIN_INSTANCIA_USUARIO_VISTA.ARCHIVADO" => 0,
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
						"message" => "Se han obtenido las vistas correctamente",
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
									"RUTA_SERVICIO" => "GET::/usuario/vistas-disponibles/",
									"UBICACION_ARCHIVO" => "superadmin.php",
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

$router->map('GET', "$entidad/usuario/tiene-acceso/", function(){
	global $database, $USUARIO, $INSTANCIA;

	$codigo_error = null;
	$mensaje_error = null;
	$tipo_error = null;

	$id_usuario = $_REQUEST["id_usuario"];
	$id_vista = $_REQUEST["id_vista"];

	$respuesta = $database->action(function($database) use (&$tipo_error, &$codigo_error, &$mensaje_error, $USUARIO, $id_usuario, $id_vista, &$tiene_acceso, $INSTANCIA)
	{
		if(!$id_usuario || !$id_vista)
		{
			$codigo_error = "ERR-000000000 | Faltan parámetros requeridos";
			$mensaje_error = "Se requieren los parámetros id_usuario e id_vista";
			$tipo_error = "VALIDACIÓN DE PARÁMETROS";
			return false;
		}

		$tiene_acceso = $database->has("TBL_SUPERADMIN_INSTANCIA_USUARIO_VISTA",
										[
											"AND" => [
												"ID_USUARIO" => $id_usuario,
												"ID_VISTA" => $id_vista,
												"ARCHIVADO" => 0,
												"ID_INSTANCIA" => $INSTANCIA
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
						"message" => "Se ha verificado el acceso del usuario",
						"tiene_acceso" => $tiene_acceso
					];
	}
	else
	{
		$respuesta_log_errores = $database->action(function($database)use(&$id_error, &$codigo_error, &$mensaje_error, $tipo_error, $USUARIO, $INSTANCIA)
		{
			$database->insert("TBL_KUBOTIX_SOPORTE_LOG_ERRORES",
								[
									"ID_INSTANCIA" => $INSTANCIA,
									"TIPO" => $tipo_error,
									"CODIGO" => $codigo_error,
									"DESCRIPCION" => $mensaje_error,
									"RUTA_SERVICIO" => "GET::/usuario/tiene-acceso/",
									"UBICACION_ARCHIVO" => "superadmin.php",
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
}, $entidad."_get_usuario_tiene_acceso");
?>