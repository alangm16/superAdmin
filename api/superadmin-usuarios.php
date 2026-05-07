<?php

// =============== RUTA DE SERVICIOS ==================

$entidad = "private/usuarios";

// ================ INSERT ================= 
	$insert = new InsertDBOperation("TBL_SUPERADMIN_USUARIOS", ["NOMBRE", "USUARIO", "EMAIL"]);
	$insert->duplicate_constraint = ["USUARIO", "EMAIL"];
	$insert->not_empty_constraint = ["NOMBRE", "USUARIO", "EMAIL"];
	$insert->add_external_value("USUARIO_CREACION", $USUARIO);
	$router->map( 'POST', "$entidad/", function(){
		global $insert, $database;
		$response = $insert->execute();
		$response["id"] = $database->id();
		print_r(json_encode($response));
	}, $entidad."_insert");


// ================ UPDATE ================= 
	$update = new UpdateDBOperation("TBL_SUPERADMIN_USUARIOS", ["NOMBRE", "USUARIO", "EMAIL"], "ID");
	$update->not_empty_constraint = ["NOMBRE", "USUARIO", "EMAIL"];
	$router->map( 'PUT', "$entidad/", function(){
		global $update;
		$response = $update->execute();
		print_r(json_encode($response));
	}, $entidad."_update");


// ================ GET ALL ================= 
	$getall = new GetDBOperation("TBL_SUPERADMIN_USUARIOS");
	$getall->columns = ["ID", "NOMBRE", "USUARIO", "EMAIL"];
	$getall->join = ["[><]TBL_SUPERADMIN_INSTANCIA_USUARIO" => ["ID" => "ID_USUARIO"]];
	$getall->where = ["ID_USUARIO"=>$id, "ID_INSTANCIA"=>$INSTANCIA];
	$router->map( 'GET', "$entidad/", function(){
		global $getall;
		$response = $getall->execute();
		print_r(json_encode($response));
	}, $entidad."_get_all");


// ================ GET BY ID ================= 
	$getbyid = new GetByDBOperation("TBL_SUPERADMIN_USUARIOS");
	$getbyid->columns = ["ID", "NOMBRE", "USUARIO", "EMAIL"];
	$getbyid->join = ["[><]TBL_SUPERADMIN_INSTANCIA_USUARIO" => ["ID" => "ID_USUARIO"]];
	$getbyid->where = ["ID_USUARIO"=>$id, "ID_INSTANCIA"=>$INSTANCIA];
	$router->map( 'GET', "$entidad/[i:id]/", function( $id ){
		global $getbyid;
		$response = $getbyid->execute();
		print_r(json_encode($response));
	}, $entidad."_get_by_id");


// ================ GET BY EMAIL ================= 
	$getbyid = new GetByDBOperation("TBL_SUPERADMIN_INSTANCIA_USUARIO");
	$getbyid->columns = [
					"TBL_SUPERADMIN_INSTANCIA_USUARIO.ID_USUARIO",
					"TBL_SUPERADMIN_USUARIOS.NOMBRE(NOMBRE_USUARIO)",
					"TBL_SUPERADMIN_USUARIOS.USUARIO",
					"TBL_SUPERADMIN_USUARIOS.EMAIL",
					"TBL_SUPERADMIN_INSTANCIA_USUARIO.ID_INSTANCIA",
					"TBL_SUPERADMIN_INSTANCIAS.NOMBRE(NOMBRE_INSTANCIA)",
					"TBL_SUPERADMIN_INSTANCIAS.TITULO(TITULO_INSTANCIA)",
					"TBL_SUPERADMIN_INSTANCIAS.HASH",
					"TBL_SUPERADMIN_INSTANCIAS.CSS",
					"TBL_SUPERADMIN_INSTANCIAS.TIPO",
					"TBL_SUPERADMIN_INSTANCIAS.ACTIVO(INSTANCIA_ACTIVO)",
					"TBL_SUPERADMIN_USUARIOS.ACTIVO(USUARIO_ACTIVO)"
				];
	$getbyid->join = [
					"[><]TBL_SUPERADMIN_USUARIOS" => ["ID_USUARIO" => "ID"],
					"[><]TBL_SUPERADMIN_INSTANCIAS" => ["ID_INSTANCIA" => "ID"]
				];
	$getbyid->where = ["EMAIL"=>$_REQUEST["email"],"ID_INSTANCIA"=>$INSTANCIA];
	$router->map( 'GET', "$entidad/getbyemail/", function(){
		global $getbyid;

		$response = $getbyid->execute();
		print_r(json_encode($response));
	}, $entidad."_get_by_email");


// ================ PERMISOS ================= 
	$router->map( 'GET', "$entidad/permisos/", function(){
		global $database, $TOKEN, $INSTANCIA, $SESION_HASH, $SESION_ID;


		$response = array("response"=>"success"); 
		$data = array();

		$data = $database->select(
			"VI_SUPERADMIN_PERMISOS", // FROM
			[
				"[><]TBL_SUPERADMIN_VISTAS" => ["VISTA_ID" => "ID"]
			],
			"*", // SELECT
			["LEFTNAV_SHOW" => 1, "AND" => ["SESION"=>$SESION_HASH,"TOKEN"=>$TOKEN, "VISTA_ORDEN[!]" => "NULL", "TBL_SUPERADMIN_VISTAS.ARCHIVADO" => 0],
			 "ORDER" => ["MODULO_ORDEN" => "ASC", "VISTA_ORDEN" => "ASC"]] //WHERE
		);

		// print_r($data);

		$mapeo = array();
		$response["data"] = array();
		for ($i=0; $i < count($data); $i++) { 
			if (!in_array($data[$i]["MODULO_ID"], $mapeo)) {
				$objeto = array(
					"MODULO_ID" => $data[$i]["MODULO_ID"],
					"MODULO_NOMBRE" => $data[$i]["MODULO_NOMBRE"],
					"MODULO_KEY" => $data[$i]["MODULO_KEY"],
					"MODULO_ICONO" => $data[$i]["MODULO_ICONO"],
					"MODULO_ICONO_V2" => $data[$i]["MODULO_ICONO_V2"],
					"MODULO_DESCRIPCION" => $data[$i]["MODULO_DESCRIPCION"],
					"MODULO_ACTIVO" => $data[$i]["MODULO_ACTIVO"],
					"MODULO_ORDEN" => $data[$i]["MODULO_ORDEN"],
					"MODULO_VISTAS" => array(array(
							"VISTA_ID" => $data[$i]["VISTA_ID"],
							"VISTA_NOMBRE" => $data[$i]["VISTA_NOMBRE"],
							"VISTA_SCRIPT" => $data[$i]["VISTA_SCRIPT"],
							"VISTA_ORDEN" => $data[$i]["VISTA_ORDEN"]
						)
					)
				);
				array_push($response["data"], $objeto); 
				array_push($mapeo, $data[$i]["MODULO_ID"]);
			}
			else if(in_array($data[$i]["MODULO_ID"], $mapeo)){
				$index = array_search($data[$i]["MODULO_ID"], $mapeo);
				$vista = array(
							"VISTA_ID" => $data[$i]["VISTA_ID"],
							"VISTA_NOMBRE" => $data[$i]["VISTA_NOMBRE"],
							"VISTA_SCRIPT" => $data[$i]["VISTA_SCRIPT"],
							"VISTA_ORDEN" => $data[$i]["VISTA_ORDEN"]
						);
				array_push($response["data"][$index]["MODULO_VISTAS"], $vista);
			}
		}
		
		print_r(json_encode($response));

	}, $entidad."_permisos");

/** endpoint: GET private/usuarios/verificar_archivos_vista/
 * Verifica si existen los archivos PHP y JS para una vista específica
 * params:  script (nombre del script de la vista)
 * output:  objeto JSON con el estado de existencia de los archivos
 */
    $router->map('GET', "$entidad/verificar_archivos_vista/", function(){
        global $database, $INSTANCIA, $USUARIO;

        $script = $_REQUEST["script"]; // @param

        if (!$script) {
            $response = [
                "response" => "error", 
                "message" => "El parámetro 'script' es requerido"
            ];
            print_r(json_encode($response));
            die();
        }

        // Extraer el módulo del script (primer segmento antes del guión)
        $partes = explode('-', $script);
        $modulo = $partes[0];
        
        // Construir las rutas de los archivos
        $ruta_php = '../admin-v2/modules/' . $modulo . '/' . $script . '.php';
        $ruta_js = '../admin-v2/modules/' . $modulo . '/' . $script . '.js';
        
        // Construir rutas absolutas correctas
        $ruta_base = dirname(dirname(getcwd())); // Subir dos niveles desde api/private
        $ruta_php_absoluta = $ruta_base . '/admin-v2/modules/' . $modulo . '/' . $script . '.php';
        $ruta_js_absoluta = $ruta_base . '/admin-v2/modules/' . $modulo . '/' . $script . '.js';
        
        // Verificar si los archivos existen
        $archivo_php_existe = file_exists($ruta_php);
        $archivo_js_existe = file_exists($ruta_js);
        $archivo_php_existe_abs = file_exists($ruta_php_absoluta);
        $archivo_js_existe_abs = file_exists($ruta_js_absoluta);
        $ambos_existen = ($archivo_php_existe || $archivo_php_existe_abs) && ($archivo_js_existe || $archivo_js_existe_abs);

        $response = [
            "response" => "success", 
            "data" => [
                "script" => $script,
                "modulo" => $modulo,
                "archivo_php_existe" => $archivo_php_existe || $archivo_php_existe_abs,
                "archivo_js_existe" => $archivo_js_existe || $archivo_js_existe_abs,
                "ambos_existen" => ($archivo_php_existe || $archivo_php_existe_abs) && ($archivo_js_existe || $archivo_js_existe_abs),
                "ruta_php" => 'modules/' . $modulo . '/' . $script . '.php',
                "ruta_js" => 'modules/' . $modulo . '/' . $script . '.js'
            ]
        ];

        print_r(json_encode($response)); // @output
        
    }, $entidad."_verificar_archivos_vista");

/** endpoint: GET private/usuarios/archivos_huerfanos/
 * Busca archivos de código fuente que existen en el filesystem pero no están registrados en la base de datos
 * params:  modulo (nombre de la carpeta del módulo)
 * output:  array JSON con los archivos huerfanos encontrados
 */
$router->map('GET', "$entidad/archivos_huerfanos/", function(){
    global $database;

    $modulo = $_REQUEST["modulo"]; // @param

    if (!$modulo) {
        $response = [
            "response" => "error", 
            "message" => "El parámetro 'modulo' es requerido"
        ];
        print_r(json_encode($response));
        die();
    }

    $response = [
        "response" => "success",
        "data" => []
    ];

    // Obtener todos los scripts registrados en la base de datos
    $scripts_bd = $database->select(
        "TBL_SUPERADMIN_VISTAS",
        "SCRIPT",
        ["ARCHIVADO" => 0]
    );
    $scripts_registrados = [];
    foreach ($scripts_bd as $script) {
        $scripts_registrados[] = is_array($script) ? $script['SCRIPT'] : $script;
    }

    // Construir ruta base para admin-v2/modules
    $ruta_base = dirname(dirname(getcwd())); // Subir dos niveles desde api/private
    $ruta_modulo = $ruta_base . '/admin-v2/modules/' . $modulo;

    $archivos_huerfanos = [];

    // Buscar archivos PHP y JS en la carpeta del módulo específico
    if (is_dir($ruta_modulo)) {
        $elementos = scandir($ruta_modulo);
        foreach ($elementos as $elemento) {
            if ($elemento === '.' || $elemento === '..') {
                continue;
            }
            $ruta_completa = $ruta_modulo . '/' . $elemento;
            if (is_file($ruta_completa)) {
                $extension = pathinfo($elemento, PATHINFO_EXTENSION);
                if ($extension === 'php' || $extension === 'js') {
                    $nombre_archivo = pathinfo($elemento, PATHINFO_FILENAME);
                    if (!in_array($nombre_archivo, $scripts_registrados)) {
                        // Verificar que existe el archivo complementario (PHP y JS)
                        $archivo_php = $ruta_modulo . '/' . $nombre_archivo . '.php';
                        $archivo_js = $ruta_modulo . '/' . $nombre_archivo . '.js';
                        $tiene_php = file_exists($archivo_php);
                        $tiene_js = file_exists($archivo_js);
                        if ($tiene_php && $tiene_js) {
                            $archivos_huerfanos[] = [
                                'script' => $nombre_archivo,
                                'modulo' => $modulo,
                                'ruta_php' => 'modules/' . $modulo . '/' . $nombre_archivo . '.php',
                                'ruta_js' => 'modules/' . $modulo . '/' . $nombre_archivo . '.js',
                                'archivo_php_existe' => true,
                                'archivo_js_existe' => true,
                                'ambos_existen' => true,
                                'es_huerfano' => true
                            ];
                        }
                    }
                }
            }
        }
    }

    // Eliminar duplicados basandose en el script
    $scripts_unicos = [];
    $archivos_finales = [];
    foreach ($archivos_huerfanos as $archivo) {
        if (!in_array($archivo['script'], $scripts_unicos)) {
            $scripts_unicos[] = $archivo['script'];
            $archivos_finales[] = $archivo;
        }
    }
    $response["data"] = $archivos_finales;
    $response["total"] = count($archivos_finales);

    print_r(json_encode($response)); // @output
}, $entidad."_archivos_huerfanos");

?>