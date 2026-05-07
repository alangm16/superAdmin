<?= $_REQUEST['id_instancia'] ? '<script>var id_instancia = '.$_REQUEST['id_instancia'].'</script>' : '<script>var id_instancia = null </script>'?>

<?php
// Función para verificar si existen los archivos de código fuente de una vista
function verificar_archivos_vista($script) {
    // Extraer el módulo del script (primer segmento antes del guión)
    $partes = explode('-', $script);
    $modulo = $partes[0];
    
    // Construir las rutas de los archivos
    $ruta_php = 'modules/' . $modulo . '/' . $script . '.php';
    $ruta_js = 'modules/' . $modulo . '/' . $script . '.js';
    
    // Verificar si los archivos existen
    $archivo_php_existe = file_exists($ruta_php);
    $archivo_js_existe = file_exists($ruta_js);
    
    return [
        'archivo_php_existe' => $archivo_php_existe,
        'archivo_js_existe' => $archivo_js_existe,
        'ambos_existen' => $archivo_php_existe && $archivo_js_existe
    ];
}
?>

<style>
.form-group .switch {
	transform: scale(1);
	display: flex;
	align-items: center;
}

.form-group .switch input[type="checkbox"] {
	cursor: pointer;
}

.form-group .font-weight-bold.text-dark {
	font-size: 0.95rem;
	margin-top: 2px;
}

.form-group small.form-text.text-muted {
	font-size: 0.9rem;
	margin-top: 14px;
	margin-left: 2px;
	color: #6c757d;
}
.cursor-pointer {
    cursor: pointer;
}

.cursor-pointer:hover {
    background-color: #f8f9fa;
}



.list-group-item-action:hover {
    background-color: #f8f9fa;
    border-color: #dee2e6;
}

.list-group-item-action:active {
    background-color: #e9ecef;
}

.symbol-label img {
    object-fit: cover;
    border-radius: 4px;
}

.card-stretch {
    height: 100%;
}

.border-bottom:last-child {
    border-bottom: none !important;
}

.modal-lg {
    max-width: 800px;
}

.list-group-item {
    border-left: none;
    border-right: none;
    border-radius: 0;
}

.list-group-item:first-child {
    border-top: none;
}

.list-group-item:last-child {
    border-bottom: none;
}

.card.card-custom > .card-body {
    padding: 0rem 0.25rem;
}

.dropdown-item.disabled {
    color: #6c757d !important;
    background-color: transparent !important;
    pointer-events: none;
}

.dropdown-item.disabled:hover {
    background-color: transparent !important;
}

.dropdown-item:not(.disabled):hover {
    background-color: #f8f9fa !important;
}

/* Estilos para la sección de agrupadores */
.border-left-primary {
	border-left: 4px solid #007bff !important;
}

.card.border-left-primary {
	transition: all 0.3s ease;
}

.card.border-left-primary:hover {
	box-shadow: 0 4px 8px rgba(0,123,255,0.1);
	transform: translateY(-2px);
}

.card.border-left-primary .card-header {
	border-bottom: 1px solid #e9ecef;
}

.card.border-left-primary .card-body {
	padding: 1rem;
}

.card.border-left-primary ul li {
	padding: 0.25rem 0;
	border-bottom: 1px solid #f8f9fa;
}

.card.border-left-primary ul li:last-child {
	border-bottom: none;
}

.card.border-left-primary ul li a {
	text-decoration: none;
	font-weight: 500;
}

.card.border-left-primary ul li a:hover {
	text-decoration: underline;
}

/* Estilos para indicadores de agrupadores en la tabla */
.vista-agrupada-indicator {
	background-color: #e3f2fd;
	border: 1px solid #bbdefb;
	border-radius: 4px;
	padding: 2px 6px;
	font-size: 0.75rem;
	color: #1976d2;
}

.agrupador-indicator {
	background-color: #e8f5e8;
	border: 1px solid #c8e6c9;
	border-radius: 4px;
	padding: 2px 6px;
	font-size: 0.75rem;
	color: #388e3c;
}
</style>

<!-- INICIA: Subheader de la vista -->
<div id="vue-app-subheader" class="subheader py-2 py-lg-4 subheader-solid" v-cloak>
	<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
		<div class="d-flex align-items-center flex-wrap mr-2">
			<h6 class="text-dark font-weight-bold mt-2 mb-2 mr-5">Detalles de la instancia</h6>
			<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-2 bg-gray-200"></div>
			<div class="d-flex align-items-center">
				<span class="text-dark-50 font-weight-bold ml-5">{{instancia.TITULO || 'Instancia Demo'}}</span>
				<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-2 ml-5 bg-gray-200"></div>
				<span class="text-dark-50 font-weight-bold ml-5">ID: {{instancia.ID || '123'}}</span>
				<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-2 ml-5 bg-gray-200"></div>
				<span class="text-dark-50 font-weight-bold ml-5">HASH: {{instancia.HASH || 'abc123def456'}}</span>
			</div>
		</div>
		<div class="d-flex align-items-center">
			<!-- <a class="btn btn-primary font-weight-bold btn-sm px-4 font-size-base ml-2" contenteditable="false" style="cursor: pointer;"> 
                Entrada de existencias 
            </a> -->
		</div>
	</div>
</div>
<!-- FIN: Subheader de la vista -->

<div id="vue-app-superadmin-instancia-perfil" class="d-flex flex-column-fluid py-0 mt-2" v-cloak>
	<!--begin::Container-->
	<div class="container-fluid">
		<!--begin::Profile 2-->
		<div class="d-flex flex-row">
			<!--begin::Aside-->
			<div id="vue-left-column" class="card card-custom card-body offcanvas-mobile w-300px w-xl-350px flex-row-auto" style="height: 100%; position: sticky; top: 120px;" v-cloak>
				<div class="flex-grow-1">
					<h4 class="text-dark text-center mt-3">{{instancia.TITULO || 'Instancia Demo'}}</h4>
					<h6 class="text-muted text-center mt-3">ID: {{instancia.ID || '123'}}</h6>
					<div class="card-toolbar d-flex justify-content-center mt-3">
						<button class="btn btn-light-primary font-weight-bold btn-sm px-4 font-size-base ml-2">Editar</button>
					</div>
					<div class="separator separator-solid mt-5"></div>
					<p>
						<div class="font-size-lg text-dark"> Nombre </div>
						<div class="font-size-h6 text-dark-50">{{instancia.NOMBRE || 'Demo Instancia'}}</div>
					</p>
					<p>
						<div class="font-size-lg text-dark"> Cliente </div>
						<div class="font-size-h6 text-dark-50">{{instancia.NOMBRE_CLIENTE || 'Cliente Demo'}}</div>
					</p>
					<p>
						<div class="font-size-lg text-dark"> Tipo </div>
						<div class="font-size-h6 text-dark-50">{{instancia.TIPO || 'clever'}}</div>
					</p>
					<p>
						<div class="font-size-lg text-dark"> Hash </div>
						<div class="font-size-h6 text-dark-50">{{instancia.HASH || 'abc123def456'}}</div>
					</p>
					<p>
						<div class="font-size-lg text-dark"> Estado </div>
						<div class="font-size-h6 text-dark-50">
							<span v-if="(instancia.ACTIVO == 1) || !instancia.ACTIVO" class="label label-inline label-light-success font-weight-bold">Activo</span>
							<span v-else class="label label-inline label-light-danger font-weight-bold">Inactivo</span>
						</div>
					</p>
					<p>
						<div class="font-size-lg text-dark">Vista de inicio</div>
						<div class="mt-2">
							<select class="form-control form-control-solid" v-model="vista_inicio_instancia" @change="guardar_vista_inicio_instancia">
								<option value="">Sin vista de inicio</option>
								<option v-for="v in vistas_instancia" :key="v.ID" :value="v.ID">
									{{ v.MODULO }} — {{ v.NOMBRE }}
								</option>
							</select>
							<small class="text-muted font-size-sm mt-1 d-block">Página principal al acceder a la instancia</small>
						</div>
					</p>
					<div class="separator separator-solid mt-5"></div>
				</div>
				<div class="mt-2">
					<div class="text-gray font-size-sm font-weight-light mb-0">
						<p class="mb-0">Fecha de creación: {{instancia.FECHA_CREACION || 'No disponible'}}</p>
						<p class="mb-0">Última actualización: {{instancia.FECHA_ACTUALIZACION || 'No disponible'}}</p>
					</div>
				</div>
			</div>
			<!--end::Aside-->
			<!--begin::Content-->
			<div class="flex-row-fluid ml-lg-8" v-cloak>
				
				<!-- TARJETA PRINCIPAL: Navegación con tabs -->
				<div class="card card-custom gutter-b" v-cloak>
					<!--begin::Header-->
					<div class="card-header card-header-tabs-line">
						<div class="card-toolbar">
							<ul class="nav nav-tabs nav-tabs-space-md nav-tabs-line nav-bold nav-tabs-line-3x" role="tablist">
								<li class="nav-item mr-3">
									<a class="nav-link" data-toggle="tab" href="#view_tab_estadisticas" contenteditable="false" style="cursor: pointer;">
										<span class="nav-text">Estadísticas</span>
									</a>
								</li>
								<li class="nav-item mr-3">
									<a class="nav-link" data-toggle="tab" href="#view_tab_modulos" contenteditable="false" style="cursor: pointer;">
										<span class="nav-text">Módulos</span>
									</a>
								</li>
								<li class="nav-item mr-3">
									<a class="nav-link" data-toggle="tab" href="#view_tab_usuarios" contenteditable="false" style="cursor: pointer;">
										<span class="nav-text">Usuarios</span>
									</a>
								</li>
								<li class="nav-item mr-3">
									<a class="nav-link" data-toggle="tab" href="#view_tab_roles" contenteditable="false" style="cursor: pointer;">
										<span class="nav-text">Roles</span>
									</a>
								</li>
							</ul>
						</div>
						<div class="card-toolbar">
							<div class="dropdown dropdown-inline">
								<button @click="toggleHeader" type="button" class="btn btn-light-primary btn-sm" aria-haspopup="true" aria-expanded="false">
									<i class="icon icon-sm fas fa-filter"></i> {{ headerVisible ? 'Ocultar filtros' : 'Mostrar filtros' }}
								</button>                                
							</div>
						</div>
					</div>
					<!--end::Header-->
					<!--begin::Body-->
					<div class="card-body">
						<div class="tab-content">
							<!--begin::Tab Estadísticas-->
							<div id="view_tab_estadisticas" role="tabpanel" class="tab-pane">
								<!--begin::Card Header Estadísticas-->
								<div class="card-header" v-show="headerVisible">
									<div class="d-flex justify-content-between align-items-center">
										<h3 class="card-label mb-0">Estadísticas de la Instancia</h3>
									</div>
								</div>
								<!--end::Card Header Estadísticas-->
								<div class="card-body">
									<div class="container-fluid my-auto">
									<!--begin::Row-->
									<div class="row">
										<div class="col-lg-4">
											<div class="card card-custom card-stretch gutter-b" v-cloak>
												<div class="card-body">
													<div class="d-flex align-items-center">
														<div class="symbol symbol-50 symbol-light-primary mr-3">
															<span class="symbol-label">
																<i class="fas fa-cubes text-primary"></i>
															</span>
														</div>
														<div class="d-flex flex-column">
															<h4 class="text-dark font-weight-bold mb-0">{{estadisticas.usuarios_activos || 0}}</h4>
															<span class="text-muted font-size-sm">Usuarios activos</span>
														</div>
													</div>
												</div>
											</div>
										</div>
										<div class="col-lg-4">
											<div class="card card-custom card-stretch gutter-b" v-cloak>
												<div class="card-body">
													<div class="d-flex align-items-center">
														<div class="symbol symbol-50 symbol-light-primary mr-3">
															<span class="symbol-label">
																<i class="fas fa-cubes text-primary"></i>
															</span>
														</div>
														<div class="d-flex flex-column">
															<h4 class="text-dark font-weight-bold mb-0">{{estadisticas.modulos_asignados || 0}}</h4>
															<span class="text-muted font-size-sm">Módulos asignados</span>
														</div>
													</div>
												</div>
											</div>
										</div>
										<div class="col-lg-4">
											<div class="card card-custom card-stretch gutter-b">
												<div class="card-body">
													<div class="d-flex align-items-center">
														<div class="symbol symbol-50 symbol-light-primary mr-3">
															<span class="symbol-label">
																<i class="fas fa-cubes text-primary"></i>
															</span>
														</div>
														<div class="d-flex flex-column">
															<h4 class="text-dark font-weight-bold mb-0">{{estadisticas.sesiones_historicas || 0}}</h4>
															<span class="text-muted font-size-sm">Sesiones históricas</span>
														</div>
													</div>
												</div>
											</div>
										</div>
									</div>
									<!--end::Row-->
									
									<!--begin::Sesiones Recientes-->
									<div class="card card-custom gutter-b">
										<div class="card-header">
											<div class="card-title">
												<h3 class="card-label">Sesiones Recientes</h3>
											</div>
											<div class="card-toolbar">
												<div class="d-flex align-items-center">
													<div class="input-group input-group-sm" style="width: 200px;">
														<input v-model="filtros_sesiones.busqueda" @keyup.enter="cargar_sesiones_filtradas" type="text" placeholder="Buscar por nombre o usuario" class="form-control">
														<div class="input-group-append">
															<span class="input-group-text">
																<i class="la la-search"></i>
															</span>
														</div>
													</div>
													<div class="input-group input-group-sm ml-2" style="width: 150px;">
														<input v-model="filtros_sesiones.fecha_inicio" type="date" class="form-control" placeholder="Fecha inicio">
													</div>
													<div class="input-group input-group-sm ml-2" style="width: 150px;">
														<input v-model="filtros_sesiones.fecha_fin" type="date" class="form-control" placeholder="Fecha fin">
													</div>
													<button @click="cargar_sesiones_filtradas" class="btn btn-primary btn-sm font-weight-bold ml-2">
														Buscar
													</button>
													<button @click="limpiar_filtros_sesiones" class="btn btn-light-primary btn-sm ml-2">
														Limpiar
													</button>
												</div>
											</div>
										</div>
										<div class="card-body">
											<!-- Contador de resultados -->
											<div class="d-flex justify-content-between align-items-center mb-3">
												<span class="text-muted font-size-sm">
													{{ total_sesiones }} resultado{{ total_sesiones !== 1 ? 's' : '' }} encontrado{{ total_sesiones !== 1 ? 's' : '' }}
												</span>
												<button @click="cargar_sesiones_filtradas" class="btn btn-sm btn-light-primary" title="Actualizar">
													<i class="fas fa-sync-alt"></i>
												</button>
											</div>
											
											<div v-if="sesiones_filtradas && sesiones_filtradas.length > 0">
												<div class="table-responsive">
													<table class="table table-separate table-head-custom table-checkable">
														<thead>
															<tr>
																<th>Usuario</th>
																<th>Login</th>
																<th>Estado</th>
																<th>Última Actividad</th>
																<th>Fecha Creación</th>
															</tr>
														</thead>
														<tbody>
															<tr v-for="sesion in sesiones_filtradas" :key="sesion.ID">
																<td>{{ sesion.USUARIO_NOMBRE }}</td>
																<td>{{ sesion.USUARIO_LOGIN }}</td>
																<td>
																	<span v-if="sesion.ACTIVA" class="label label-success label-inline">Activa</span>
																	<span v-else class="label label-danger label-inline">Inactiva</span>
																</td>
																<td>{{ sesion.HEARTBEAT ? formatearFecha(sesion.HEARTBEAT) : 'N/A' }}</td>
																<td>{{ sesion.FECHA_CREACION ? formatearFecha(sesion.FECHA_CREACION) : 'N/A' }}</td>
															</tr>
														</tbody>
													</table>
												</div>
											</div>
											<div v-else class="text-center py-5">
												<span class="text-muted">No hay sesiones registradas.</span>
											</div>
										</div>
									</div>
									<!--end::Sesiones Recientes-->
									</div>
								</div>
							</div>
							<!--end::Tab Estadísticas-->
							
							<!--begin::Tab Módulos-->
							<div id="view_tab_modulos" role="tabpanel" class="tab-pane">
								<!--begin::Card Header Módulos-->
								<div class="card-header" v-show="headerVisible">
									<div class="d-flex justify-content-between align-items-center">
										<h3 class="card-label mb-0">Gestión de Módulos</h3>
										<div class="d-flex align-items-center">
											<button @click="abrir_modal_agregar_modulo" class="btn btn-light-primary btn-sm ml-2">
												Nuevo módulo
											</button>
											<button @click="abrir_modal_conectar_modulo" class="btn btn-primary btn-sm ml-2">
												Conectar módulo
											</button>
										</div>
									</div>

								</div>
								<!--end::Card Header Módulos-->
								<div class="card-body">
									<div class="container-fluid my-auto">
									<!--begin::Lista de módulos asignados-->
									<div class="accordion" id="accordionModulos">
										<div class="card mb-2" v-for="(modulo, idx) in vistas_organizadas_por_jerarquia" :key="modulo.ID">
											<div class="card-header p-0" :id="'headingModulo'+modulo.ID" style="background-color: white; padding: 5px 10px !important;">
												<h2 class="mb-0 d-flex align-items-center">
													<button class="btn btn-link btn-block text-left d-flex align-items-center collapsed" type="button" data-toggle="collapse" :data-target="'#collapseModulo'+modulo.ID" aria-expanded="false" :aria-controls="'collapseModulo'+modulo.ID">
														<div class="d-flex align-items-center w-100">
															<!-- Columna 1: Icono -->
															<div class="d-flex align-items-center" style="width: 50px;">
																<span v-if="modulo.ICONO_V2" v-html="modulo.ICONO_V2"></span>
																<span v-else-if="modulo.ICONO" :class="modulo.ICONO + ' text-primary'"></span>
															</div>
															
															<!-- Columna 2: Nombre y Orden -->
															<div class="d-flex flex-column" style="width: 200px;">
																<span class="font-weight-bold">{{modulo.NOMBRE}}</span>
																<small class="text-muted">ID: {{modulo.ID}}</small>
																<small class="text-muted">Orden: {{modulo.ORDEN || 0}}</small>
															</div>
															
															<!-- Columna 3: Descripción y KEY -->
															<div class="d-flex flex-column" style="width: 250px;">
																<span class="font-weight-bold">{{modulo.DESCRIPCION}}</span>
																<small class="text-muted">Carpeta: {{modulo.KEY}}</small>
															</div>
															
															<!-- Columna 4: Proyecto -->
															<div class="d-flex align-items-center" style="width: 120px;">
																<span class="badge badge-light">{{modulo.ETIQUETA}}</span>
															</div>
															
															<!-- Columna 5: Acciones (se mantiene fuera del botón) -->
														</div>
													</button>
													<div class="d-flex align-items-center" style="width: 100px;">
														<div class="btn-group dropdown">
															<button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-light-primary dropdown-toggle">
																Opciones
															</button>
															<div aria-labelledby="dropdownMenuButton" class="dropdown-menu dropdown-menu-right" style="">
																<a class="dropdown-item" @click="seleccionar_modulo(modulo)">
																	Editar
																</a>
																<div class="dropdown-divider"></div>
																<a class="dropdown-item" @click="quitar_modulo(modulo)">
																	Quitar
																</a>
															</div>
														</div>
													</div>
												</h2>
											</div>
											<div :id="'collapseModulo'+modulo.ID" class="collapse" :aria-labelledby="'headingModulo'+modulo.ID" data-parent="#accordionModulos">
												<div class="card-body" style="padding-left: 70px; border-top: 1px solid #ebedf3;">
													<div class="d-flex justify-content-between align-items-center mb-2">
														<h6 class="font-weight-bold mb-0">Vistas del módulo</h6>
														<div class="d-flex align-items-center">
															<button @click="abrir_modal_nueva_vista(modulo)" class="btn btn-primary btn-xs mr-2">
																<i class="fas fa-plus"></i>
																Nueva vista
															</button>
															<button @click="toggle_vistas_archivadas" 
																	:class="mostrar_vistas_archivadas ? 'btn btn-light-primary btn-xs' : 'btn btn-light-primary btn-xs'"
																	:title="mostrar_vistas_archivadas ? 'Ocultar vistas archivadas' : 'Mostrar vistas archivadas'">
																<i :class="mostrar_vistas_archivadas ? 'fas fa-eye-slash' : 'fas fa-eye'"></i>
																<span class="ml-1">{{ mostrar_vistas_archivadas ? 'Ocultar' : 'Mostrar' }} archivadas</span>
															</button>
														</div>
													</div>
																		<div v-if="modulo.vistas_organizadas && modulo.vistas_organizadas.length > 0">
						<ul class="list-group">
							<!-- Iterar sobre las vistas organizadas -->
							<template v-for="vista in modulo.vistas_organizadas">
								<!-- Agrupador -->
								<li v-if="vista.es_agrupador" class="list-group-item" :key="'agrupador-' + vista.ID">
									<div class="d-flex align-items-center w-100">
										<!-- Columna 1: Icono -->
										<div class="d-flex align-items-center" style="width: 40px;">
											<i class="fas fa-folder text-primary" 
											   data-toggle="tooltip" 
											   data-html="true"
											   data-placement="top" 
											   :title="'<strong>Agrupador</strong><br>' + 
											   'LeftNav: ' + (vista.LEFTNAV_ON == 1 ? 'Sí' : 'No') + '<br>' + 
											   'TopNav: ' + (vista.NIVEL == 1 ? 'Sí' : 'No') + '<br>' + 
											   'Nivel: ' + vista.NIVEL + '<br>' + 
											   'Vistas hijas: ' + vista.vistas_hijas.length"
											   style="cursor: help;"></i>
										</div>
										
										<!-- Columna 2: Nivel y Orden -->
										<div class="d-flex align-items-center" style="width: 80px;">
											<div class="d-flex flex-column align-items-center">
												<span v-if="!vista.es_huerfano && vista.NIVEL == 1" class="badge badge-primary">N1</span>
												<span v-else-if="!vista.es_huerfano && vista.NIVEL == 2" class="badge badge-secondary">N2</span>
												<span v-else class="text-muted">-</span>
												<small v-if="vista.ORDEN !== undefined" class="text-muted mt-1" style="font-size: 0.7rem;">{{vista.ORDEN}}</small>
											</div>
										</div>
										
										<!-- Columna 3: Nombre y Script -->
										<div class="d-flex flex-column" style="width: 300px;">
											<span class="text-primary font-weight-bold">
												{{vista.NOMBRE || vista.SCRIPT}}
											</span>
											<small v-if="vista.ID" class="text-muted">ID: {{vista.ID}}</small>
											<small class="text-muted">{{vista.SCRIPT || 'Sin script'}}</small>
											<small class="text-primary">
												<i class="fas fa-folder"></i> Agrupador ({{vista.vistas_hijas.length}} vistas)
											</small>
										</div>
										
										<!-- Columna 4: Estado -->
										<div class="d-flex align-items-center" style="width: 250px;">
											<span v-if="vista.es_huerfano" class="label label-warning label-inline">
												&#9888; ¡No existe en base de datos!
											</span>
											<span v-else-if="vista.ARCHIVADO == 1" class="label label-secondary label-inline">
												📦 Archivada
											</span>
											<span v-else-if="vista.archivo_php_existe && vista.archivo_js_existe" class="label label-success label-inline">
												✓ Existe
											</span>
											<span v-else class="label label-danger label-inline">
												✗ No existe
											</span>
											<span class="label label-primary label-inline ml-2">
												📁 Agrupador
											</span>
										</div>
										
										<!-- Columna 5: Acciones -->
										<div class="d-flex align-items-center" style="width: 140px;">
											<div class="btn-group dropdown">
												<button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-xs btn-light-primary dropdown-toggle">
													Opciones
												</button>
												<div aria-labelledby="dropdownMenuButton" class="dropdown-menu dropdown-menu-right">
													<a class="dropdown-item" @click="vista.ID ? editar_vista(vista) : crear_vista_huerfana(vista)" :style="{ 'cursor': 'pointer', 'opacity': '1' }">
														{{ vista.ID ? 'Editar' : 'Crear registro' }}
													</a>
													<div class="dropdown-divider"></div>
													<a v-if="vista.ID && vista.ARCHIVADO == 0" class="dropdown-item" @click="archivar_vista(vista)" :style="{ 'cursor': 'pointer', 'opacity': '1' }">
														Archivar
													</a>
													<a v-if="vista.ID && vista.ARCHIVADO == 1" class="dropdown-item" @click="desarchivar_vista(vista)" :style="{ 'cursor': 'pointer', 'opacity': '1' }">
														Desarchivar
													</a>
													<span v-if="!vista.ID" class="dropdown-item disabled" style="cursor: not-allowed; opacity: 0.5;">
														Archivar
														<span class="text-muted ml-1">(No disponible)</span>
													</span>
												</div>
											</div>
										</div>
									</div>
									
									<!-- Vistas hijas del agrupador -->
									<div v-if="vista.vistas_hijas && vista.vistas_hijas.length > 0" class="mt-2 ml-4">
										<div class="border-left pl-3">
											<div v-for="vista_hija in vista.vistas_hijas" :key="'hija-' + vista_hija.ID" class="d-flex align-items-center py-2">
												<!-- Columna 1: Icono -->
												<div class="d-flex align-items-center" style="width: 40px;">
													<i class="fas fa-file text-secondary" 
													   data-toggle="tooltip" 
													   data-html="true"
													   data-placement="top" 
													   :title="'<strong>Vista Simple</strong><br>' + 
													   'LeftNav: ' + (vista_hija.LEFTNAV_ON == 1 ? 'Sí' : 'No') + '<br>' + 
													   'TopNav: ' + (vista_hija.NIVEL == 1 ? 'Sí' : 'No') + '<br>' + 
													   'Nivel: ' + vista_hija.NIVEL + '<br>' + 
													   'Agrupador: ' + vista_hija.ID_TOP_GROUP"
													   style="cursor: help;"></i>
												</div>
												
												<!-- Columna 2: Nivel y Orden -->
												<div class="d-flex align-items-center" style="width: 80px;">
													<div class="d-flex flex-column align-items-center">
														<span v-if="!vista_hija.es_huerfano && vista_hija.NIVEL == 1" class="badge badge-primary">N1</span>
														<span v-else-if="!vista_hija.es_huerfano && vista_hija.NIVEL == 2" class="badge badge-secondary">N2</span>
														<span v-else class="text-muted">-</span>
														<small v-if="vista_hija.ORDEN !== undefined" class="text-muted mt-1" style="font-size: 0.7rem;">{{vista_hija.ORDEN}}</small>
													</div>
												</div>
												
												<!-- Columna 3: Nombre y Script -->
												<div class="d-flex flex-column" style="width: 300px;">
													<a :href="'./?view=' + vista_hija.SCRIPT" target="_blank" class="text-secondary font-weight-bold" style="text-decoration: none;">
														{{vista_hija.NOMBRE || vista_hija.SCRIPT}}
													</a>
													<small v-if="vista_hija.ID" class="text-muted">ID: {{vista_hija.ID}}</small>
													<small class="text-muted">{{vista_hija.SCRIPT}}</small>
													<small class="text-info">
														<i class="fas fa-link"></i> Agrupada en: {{vista_hija.ID_TOP_GROUP}}
													</small>
												</div>
												
												<!-- Columna 4: Estado -->
												<div class="d-flex align-items-center" style="width: 250px;">
													<span v-if="vista_hija.es_huerfano" class="label label-warning label-inline">
														&#9888; ¡No existe en base de datos!
													</span>
													<span v-else-if="vista_hija.ARCHIVADO == 1" class="label label-secondary label-inline">
														📦 Archivada
													</span>
													<span v-else-if="vista_hija.archivo_php_existe && vista_hija.archivo_js_existe" class="label label-success label-inline">
														✓ Existe
													</span>
													<span v-else class="label label-danger label-inline">
														✗ No existe
													</span>
												</div>
												
												<!-- Columna 5: Acciones -->
												<div class="d-flex align-items-center" style="width: 140px;">
													<div class="btn-group dropdown">
														<button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-xs btn-light-primary dropdown-toggle">
															Opciones
														</button>
														<div aria-labelledby="dropdownMenuButton" class="dropdown-menu dropdown-menu-right">
															<a class="dropdown-item" @click="vista_hija.ID ? editar_vista(vista_hija) : crear_vista_huerfana(vista_hija)" :style="{ 'cursor': 'pointer', 'opacity': '1' }">
																{{ vista_hija.ID ? 'Editar' : 'Crear registro' }}
															</a>
															<div class="dropdown-divider"></div>
															<a v-if="vista_hija.ID && vista_hija.TIPO === 'S'" class="dropdown-item" @click="cambiar_padre_agrupador(vista_hija)" :style="{ 'cursor': 'pointer', 'opacity': '1' }">
																Cambiar agrupador
															</a>
															<div class="dropdown-divider"></div>
															<a v-if="vista_hija.ID && vista_hija.ARCHIVADO == 0" class="dropdown-item text-danger" @click="confirmar_archivar_vista(vista_hija)" :style="{ 'cursor': 'pointer', 'opacity': '1' }">
																Archivar
															</a>
															<a v-if="vista_hija.ID && vista_hija.ARCHIVADO == 1" class="dropdown-item" @click="desarchivar_vista(vista_hija)" :style="{ 'cursor': 'pointer', 'opacity': '1' }">
																Desarchivar
															</a>
															<span v-if="!vista_hija.ID" class="dropdown-item disabled" style="cursor: not-allowed; opacity: 0.5;">
																<i class="fas fa-archive text-muted mr-3"></i> Archivar
																<span class="text-muted ml-1">(No disponible)</span>
															</span>
														</div>
													</div>
												</div>
											</div>
										</div>
									</div>
								</li>
								
								<!-- Vista simple independiente -->
								<li v-else class="list-group-item" :key="'simple-' + (vista.ID ? vista.ID : vista.SCRIPT)">
									<div class="d-flex align-items-center w-100">
										<!-- Columna 1: Icono -->
										<div class="d-flex align-items-center" style="width: 40px;">
											<i class="fas fa-file text-secondary" 
											   data-toggle="tooltip" 
											   data-html="true"
											   data-placement="top" 
											   :title="'<strong>Vista Simple</strong><br>' + 
											   'LeftNav: ' + (vista.LEFTNAV_ON == 1 ? 'Sí' : 'No') + '<br>' + 
											   'TopNav: ' + (vista.NIVEL == 1 ? 'Sí' : 'No') + '<br>' + 
											   'Nivel: ' + vista.NIVEL + '<br>' + 
											   'Tipo: Simple'"
											   style="cursor: help;"></i>
										</div>
										
										<!-- Columna 2: Nivel y Orden -->
										<div class="d-flex align-items-center" style="width: 80px;">
											<div class="d-flex flex-column align-items-center">
												<span v-if="!vista.es_huerfano && vista.NIVEL == 1" class="badge badge-primary">N1</span>
												<span v-else-if="!vista.es_huerfano && vista.NIVEL == 2" class="badge badge-secondary">N2</span>
												<span v-else class="text-muted">-</span>
												<small v-if="vista.ORDEN !== undefined" class="text-muted mt-1" style="font-size: 0.7rem;">{{vista.ORDEN}}</small>
											</div>
										</div>
										
										<!-- Columna 3: Nombre y Script -->
										<div class="d-flex flex-column" style="width: 300px;">
											<a :href="'./?view=' + vista.SCRIPT" target="_blank" class="text-secondary font-weight-bold" style="text-decoration: none;">
												{{vista.NOMBRE || vista.SCRIPT}}
											</a>
											<small v-if="vista.ID" class="text-muted">ID: {{vista.ID}}</small>
											<small class="text-muted">{{vista.SCRIPT}}</small>
										</div>
										
										<!-- Columna 4: Estado -->
										<div class="d-flex align-items-center" style="width: 250px;">
											<span v-if="vista.es_huerfano" class="label label-warning label-inline">
												&#9888; ¡No existe en base de datos!
											</span>
											<span v-else-if="vista.ARCHIVADO == 1" class="label label-secondary label-inline">
												📦 Archivada
											</span>
											<span v-else-if="vista.archivo_php_existe && vista.archivo_js_existe" class="label label-success label-inline">
												✓ Existe
											</span>
											<span v-else class="label label-danger label-inline">
												✗ No existe
											</span>
										</div>
										
										<!-- Columna 5: Acciones -->
										<div class="d-flex align-items-center" style="width: 140px;">
											<div class="btn-group dropdown">
												<button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-xs btn-light-primary dropdown-toggle">
													Opciones
												</button>
												<div aria-labelledby="dropdownMenuButton" class="dropdown-menu dropdown-menu-right">
													<a class="dropdown-item" @click="vista.ID ? editar_vista(vista) : crear_vista_huerfana(vista)" :style="{ 'cursor': 'pointer', 'opacity': '1' }">
														{{ vista.ID ? 'Editar' : 'Crear registro' }}
													</a>
													<div class="dropdown-divider"></div>
													<a v-if="vista.ID && vista.TIPO === 'S'" class="dropdown-item" @click="cambiar_padre_agrupador(vista)" :style="{ 'cursor': 'pointer', 'opacity': '1' }">
														Cambiar agrupador
													</a>
													<div class="dropdown-divider"></div>
													<a v-if="vista.ID && vista.ARCHIVADO == 0" class="dropdown-item text-danger" @click="confirmar_archivar_vista(vista)" :style="{ 'cursor': 'pointer', 'opacity': '1' }">
														Archivar
													</a>
													<a v-if="vista.ID && vista.ARCHIVADO == 1" class="dropdown-item" @click="desarchivar_vista(vista)" :style="{ 'cursor': 'pointer', 'opacity': '1' }">
														Desarchivar
													</a>
													<span v-if="!vista.ID" class="dropdown-item disabled" style="cursor: not-allowed; opacity: 0.5;">
														Archivar
														<span class="text-muted ml-1">(No disponible)</span>
													</span>
												</div>
											</div>
										</div>
									</div>
								</li>
							</template>
						</ul>
					</div>
													<div v-else class="text-center py-3">
														<span class="text-muted">No hay vistas asignadas a este módulo.</span>
													</div>
												</div>
											</div>
										</div>
									</div>
									<!--end::Lista de módulos asignados-->
									
									
									</div>
								</div>
							</div>
							<!--end::Tab Módulos-->
							
							<!--begin::Tab Usuarios-->
							<div id="view_tab_usuarios" role="tabpanel" class="tab-pane">
								<!--begin::Card Header Usuarios-->
								<div class="card-header" v-show="headerVisible">
									<div class="d-flex justify-content-between align-items-center">
										<h3 class="card-label mb-0">Gestión de Usuarios <span v-if="usuarios_asignados.length > 0" class="text-muted ml-2">({{usuarios_asignados.length}} usuarios activos)</span></h3>
										<div class="d-flex align-items-center">
											<button @click="abrir_modal_agregar_usuario" class="btn btn-light-primary btn-sm mr-2">
												Nuevo usuario
											</button>
											<button @click="abrir_modal_conectar_usuario" class="btn btn-primary btn-sm">
												Conectar usuario
											</button>
										</div>
									</div>
								</div>
								<!--end::Card Header Usuarios-->
								<div class="card-body">
									<div class="container-fluid my-auto">
									
									<!--begin::Lista de usuarios asignados-->
									<div class="card card-custom gutter-b">
										<div class="card-body">
											<!-- Loading state -->
											<div v-if="usuarios_asignados.length === 0 && !instancia.ID" class="text-center py-5">
												<div class="spinner-border text-primary" role="status">
													<span class="sr-only">Cargando...</span>
												</div>
												<p class="mt-3 text-muted">Cargando usuarios...</p>
											</div>
											
											<!-- Empty state -->
											<div v-else-if="usuarios_asignados.length === 0" class="text-center py-5">
												<i class="fas fa-users fa-3x text-primary mb-3"></i>
												<h5 class="text-muted">No hay usuarios asignados</h5>
												<p class="text-muted">Agrega usuarios para gestionar esta instancia</p>
												<button @click="abrir_modal_agregar_usuario" class="btn btn-primary btn-sm">
													<i class="fas fa-plus"></i>
													Agregar usuario
												</button>
											</div>
											
											<!-- Users table -->
											<div v-else>
												<div class="table">
													<table class="table table-separate table-head-custom table-checkable">
														<thead>
															<tr>
																<th>Nombre</th>
																<th>Email</th>
																<th>Usuario</th>
																<th>Estado</th>
																<th>Acciones</th>
															</tr>
														</thead>
														<tbody>
															<tr v-for="usuario in usuarios_asignados" :key="usuario.ID_USUARIO">
																<td>
																	<div>
																		<strong>{{ usuario.NOMBRE }}</strong>
																		<small class="text-muted d-block">ID: {{ usuario.ID_USUARIO }}</small>
																	</div>
																</td>
																<td>{{ usuario.EMAIL }}</td>
																<td><code>{{ usuario.USUARIO }}</code></td>
																<td>
																	<span v-if="usuario.ACTIVO == 1" class="label label-inline label-light-success font-weight-bold">Activo</span>
																	<span v-else class="label label-inline label-light-danger font-weight-bold">Inactivo</span>
																</td>
																<td>
																	<div class="d-flex align-items-center">
																		<div class="btn-group dropdown">
																			<button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-light-primary dropdown-toggle">
																				Opciones
																			</button>
																			<div aria-labelledby="dropdownMenuButton" class="dropdown-menu dropdown-menu-right">
																				<a class="dropdown-item" @click="seleccionar_usuario(usuario)">
																					Editar
																				</a>
																				<div class="dropdown-divider"></div>
																				<a class="dropdown-item" @click="ver_sesiones_usuario(usuario)">
																					Sesiones
																				</a>
																				<div class="dropdown-divider"></div>
																				<a class="dropdown-item" @click="cambiar_password_usuario(usuario)">
																					Contraseña
																				</a>
																				<div class="dropdown-divider"></div>
																				<a class="dropdown-item" @click="gestionar_permisos_usuario(usuario)">
																					Permisos
																				</a>
																				<div class="dropdown-divider"></div>
																				<a class="dropdown-item" @click="configurar_vista_inicio_usuario(usuario)">
																					Vista de inicio
																				</a>
																				<div class="dropdown-divider"></div>
																				<a class="dropdown-item text-danger" @click="archivar_usuario(usuario)">
																					Archivar
																				</a>
																			</div>
																		</div>
																	</div>
																</td>
															</tr>
														</tbody>
													</table>
												</div>
											</div>
										</div>
									</div>
									<!--end::Lista de usuarios asignados-->
									
									<!--begin::Lista de usuarios inactivos-->
									<div v-if="usuarios_inactivos.length > 0" class="card card-custom gutter-b mt-5">
										<div class="card-header">
											<h6 class="card-label mb-0">
												<i class="fas fa-user-slash text-muted mr-2"></i>
												Usuarios inactivos <span class="text-muted ml-2">({{usuarios_inactivos.length}} usuarios)</span>
											</h6>
										</div>
										<div class="card-body">
											<div class="table">
												<table class="table table-separate table-head-custom table-checkable">
													<thead>
														<tr>
															<th>Nombre</th>
															<th>Email</th>
															<th>Usuario</th>
															<th>Estado</th>
															<th>Acciones</th>
														</tr>
													</thead>
													<tbody>
														<tr v-for="usuario in usuarios_inactivos" :key="usuario.ID_USUARIO" class="table-secondary">
															<td>
																<div>
																	<span class="text-muted">{{usuario.NOMBRE}}</span>
																</div>
															</td>
															<td>
																<div>
																	<span class="text-muted">{{usuario.EMAIL}}</span>
																	<br>
																	<small class="text-muted font-family-monospace">{{usuario.USUARIO}}</small>
																</div>
															</td>
															<td>
																<span class="text-muted">{{usuario.USUARIO}}</span>
															</td>
															<td>
																<span class="label label-secondary label-inline">Inactivo</span>
															</td>
															<td>
																<div class="d-flex align-items-center">
																	<div class="btn-group dropdown">
																		<button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-light-primary dropdown-toggle">
																			Opciones
																		</button>
																		<div aria-labelledby="dropdownMenuButton" class="dropdown-menu dropdown-menu-right">
																			<a class="dropdown-item" @click="seleccionar_usuario(usuario)">
																				Editar
																			</a>
																			<div class="dropdown-divider"></div>
																			<a class="dropdown-item" @click="cambiar_password_usuario(usuario)">
																				Contraseña
																			</a>
																			<div class="dropdown-divider"></div>
																			<a class="dropdown-item" @click="gestionar_permisos_usuario(usuario)">
																				Permisos
																			</a>
																			<div class="dropdown-divider"></div>
																			<a class="dropdown-item" @click="configurar_vista_inicio_usuario(usuario)">
																				Vista de inicio
																			</a>
																			<div class="dropdown-divider"></div>
																			<a class="dropdown-item text-success" @click="reactivar_usuario(usuario)">
																				Reactivar
																			</a>
																		</div>
																	</div>
																</div>
															</td>
														</tr>
													</tbody>
												</table>
											</div>
										</div>
									</div>
									<!--end::Lista de usuarios inactivos-->
									</div>
								</div>
							</div>
							<!--end::Tab Usuarios-->

							<!--begin::Tab Roles-->
							<div id="view_tab_roles" role="tabpanel" class="tab-pane">
								<!-- Header -->
								<div class="card-header" v-show="headerVisible">
									<div class="d-flex justify-content-between align-items-center">
										<h3 class="card-label mb-0">
											Gestión de roles
											<span v-if="total_roles > 0" class="text-muted ml-2">({{ roles_activos.length }} en total)</span>
										</h3>
									<div class="d-flex align-items-center">
										<button @click="abrir_modal_agregar_rol" class="btn btn-primary mr-2">
										Nuevo rol
										</button>
									</div>
									</div>
								</div>

								<div class="card-body">
									<div class="container-fluid my-auto">
										<!-- Loading -->
										<div v-if="cargando_roles" class="text-center py-5">
											<div class="spinner-border text-primary" role="status">
												<span class="sr-only">Cargando...</span>
											</div>
											<p class="mt-3 text-muted">Cargando roles...</p>
										</div>

										<!-- Empty (sin roles activos) -->
										<div v-else-if="!cargando_roles && roles_activos.length === 0" class="text-center py-5">
											<i class="fas fa-user-shield fa-3x text-primary mb-3"></i>
											<h5 class="text-muted">No hay roles activos en esta instancia</h5>
											<p class="text-muted">Crea un rol para comenzar</p>
											<button @click="abrir_modal_agregar_rol" class="btn btn-primary btn-sm">
												<i class="fas fa-plus"></i> Agregar rol
											</button>
										</div>

										<!-- Tabla de roles activos -->
										<div v-else class="card card-custom gutter-b">
											<div class="card-body">
												<div class="table">
													<table class="table table-separate table-head-custom table-checkable">
														<thead>
															<tr>
																<th>Nombre</th>
																<th>Descripción</th>
																<th>Estado</th>
																<th>Creación</th>
																<th>Actualización</th>
																<th>Acciones</th>
															</tr>
														</thead>
														<tbody>
															<tr v-for="rol in roles_activos" :key="rol.ID">
																<td>
																	<strong>{{ rol.NOMBRE }}</strong>
																	<small class="text-muted d-block">ID: {{ rol.ID }}</small>
																</td>
																<td>{{ rol.DESCRIPCION || '-' }}</td>
																<td>
																	<span class="label label-inline label-light-success font-weight-bold">Activo</span>
																</td>
																<td>
																	<small class="text-muted">{{ rol.FECHA_CREACION || '-' }}</small>
																</td>
																<td>
																	<small class="text-muted">{{ rol.FECHA_ACTUALIZACION || '-' }}</small>
																</td>
																<td>
																<div class="btn-group dropdown">
																	<button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-light-primary dropdown-toggle">
																	Opciones
																	</button>
																	<div class="dropdown-menu dropdown-menu-right">
																		<a class="dropdown-item" @click="editar_rol(rol)">Editar</a>
																		<div class="dropdown-divider"></div>
																		<a class="dropdown-item text-danger" @click="archivar_rol(rol)">Archivar</a>
																	</div>
																</div>
																</td>
															</tr>
														</tbody>
													</table>
												</div>

													<!-- Footer pequeño con total -->
													<div class="d-flex justify-content-end">
														<small class="text-muted">Total activos: {{ total_roles_activos }}</small>
													</div>
											</div>
										</div>

											<!--begin::Lista de roles inactivos-->
										<div v-if="roles_inactivos && roles_inactivos.length > 0" class="card card-custom gutter-b mt-5">
											<div class="card-header">
												<h6 class="card-label mb-0">
												<i class="fas fa-user-shield text-muted mr-2"></i>
												Roles inactivos
												<span class="text-muted ml-2">({{ roles_inactivos.length }} roles)</span>
												</h6>
											</div>
											<div class="card-body">
												<div class="table">
													<table class="table table-separate table-head-custom table-checkable">
														<thead>
															<tr>
																<th>Nombre</th>
																<th>Descripción</th>
																<th>Estado</th>
																<th>Actualización</th>
																<th>Acciones</th>
															</tr>
														</thead>
														<tbody>
															<tr v-for="rol in roles_inactivos" :key="rol.ID" class="table-secondary">
																<td>
																	<span class="text-muted">{{ rol.NOMBRE }}</span>
																	<small class="text-muted d-block">ID: {{ rol.ID }}</small>
																</td>
																<td><span class="text-muted">{{ rol.DESCRIPCION || '-' }}</span></td>
																<td><span class="label label-secondary label-inline">Archivado</span></td>
																<td><small class="text-muted">{{ rol.FECHA_ACTUALIZACION || '-' }}</small></td>
																<td>
																	<div class="btn-group dropdown">
																		<button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-light-primary dropdown-toggle">
																		Opciones
																		</button>
																		<div class="dropdown-menu dropdown-menu-right">
																			<a class="dropdown-item text-success" @click="restaurar_rol(rol)">Restaurar</a>
																		</div>
																	</div>
																</td>
															</tr>
														</tbody>
													</table>
												</div>
											</div>
										</div>
											<!--end::Lista de roles inactivos-->
										</div>
								</div>
								
							</div>
							<!--end::Tab Roless-->
						</div>
					</div>
					<!--end::Body-->
				</div>
			</div>
		</div>
	</div>
	
	<!--begin::Modal Agregar/Editar Módulo-->
<div class="modal fade" id="modal_editar_modulo" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal_editar_modulo_label" aria-hidden="true" v-cloak>
	<div class="modal-dialog modal-dialog-centered modal-lg" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="modal_editar_modulo_label">
					{{ modulo_seleccionado && modulo_seleccionado.ID ? 'Editar módulo' : 'Agregar módulo' }}
				</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close" @click="limpiar_formulario_modulo">
					<i aria-hidden="true" class="ki ki-close"></i>
				</button>
			</div>
			<div class="modal-body">
				<div class="form-group">
					<label>Nombre</label>
					<input v-model="modulo_seleccionado.NOMBRE" type="text" class="form-control" placeholder="Nombre del módulo">
				</div>
				<div class="form-group">
					<label>Descripción</label>
					<input v-model="modulo_seleccionado.DESCRIPCION" type="text" class="form-control" placeholder="Descripción del módulo">
				</div>
				<div class="form-group">
					<label>Proyecto</label>
					<input v-model="modulo_seleccionado.ETIQUETA" type="text" class="form-control" placeholder="Proyecto">
				</div>
				<div class="form-group">
					<label>Carpeta</label>
					<input v-model="modulo_seleccionado.KEY" type="text" class="form-control" placeholder="Carpeta">
				</div>
				<div class="form-group">
					<label>Orden</label>
					<input v-model="modulo_seleccionado.ORDEN" type="number" class="form-control" placeholder="Orden">
				</div>
				<div class="form-group">
					<label>Icono SVG</label>
					<textarea v-model="modulo_seleccionado.ICONO_V2" class="form-control" rows="4" placeholder="Pega aquí el código SVG del icono..."></textarea>
					<div class="mt-2">
						<a href="https://dev.clevertechnology.com.mx/dev/polo/clevercloud/admin-v2/0-original/features/icons/svg.html" target="_blank" class="btn btn-light-primary btn-sm">
							<i class="fas fa-external-link-alt"></i> Ver iconos SVG disponibles
						</a>
					</div>
					<small class="form-text text-muted">
						Copia el código SVG de la página de iconos y pégalo aquí. 
						<strong>Nota:</strong> El sistema automáticamente agregará las clases CSS requeridas (svg-icon svg-icon-primary svg-icon-3x mr-5) si no las tiene.
					</small>
				</div>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal" @click="limpiar_formulario_modulo">Cancelar</button>
				<button @click="guardar_modulo" type="button" class="btn btn-primary font-weight-bold">{{ modulo_seleccionado && modulo_seleccionado.ID ? 'Guardar cambios' : 'Agregar módulo' }}</button>
			</div>
		</div>
	</div>
</div>
<!--end::Modal Agregar/Editar Módulo-->

<!--begin::Modal Conectar Módulo Existente-->
<div class="modal fade" id="modal_conectar_modulo" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal_conectar_modulo_label" aria-hidden="true" v-cloak>
	<div class="modal-dialog modal-dialog-centered modal-lg" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="modal_conectar_modulo_label">
					<i class="fas fa-link text-primary mr-2"></i>
					Conectar módulo existente
				</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close" @click="limpiar_busqueda_modulos">
					<i aria-hidden="true" class="ki ki-close"></i>
				</button>
			</div>
			<div class="modal-body">
				<!-- Buscador -->
				<div class="form-group">
					<label>Buscar módulos disponibles</label>
					<div class="input-group">
						<input v-model="busqueda_modulo" @input="buscar_modulos" type="text" class="form-control" placeholder="Busca por nombre, carpeta, descripción, proyecto o usuario...">
						<div class="input-group-append">
							<span class="input-group-text">
								<i class="la la-search"></i>
							</span>
						</div>
					</div>
					<small class="form-text text-muted">Busca módulos que no estén conectados a esta instancia</small>
				</div>

				<!-- Lista de módulos encontrados -->
				<div v-if="modulos_disponibles.length > 0" class="mt-4">
					<h6 class="font-weight-bold mb-3">Módulos disponibles ({{modulos_disponibles.length}})</h6>
					<div class="table">
						<table class="table table-hover">
							<thead>
								<tr>
									<th>Nombre</th>
									<th>Carpeta</th>
									<th>Descripción</th>
									<th>Proyecto</th>
									<th>Orden</th>
									<th>Acciones</th>
								</tr>
							</thead>
							<tbody>
								<tr v-for="modulo in modulos_disponibles" :key="modulo.ID">
									<td>
										<div class="d-flex align-items-center">
											<div v-if="modulo.ICONO_V2" v-html="modulo.ICONO_V2" class="mr-3"></div>
											<div>
												<strong>{{modulo.NOMBRE}}</strong>
												<small v-if="modulo.ETIQUETA" class="text-muted d-block">{{modulo.ETIQUETA}}</small>
											</div>
										</div>
									</td>
									<td><code>{{modulo.KEY}}</code></td>
									<td>{{modulo.DESCRIPCION || 'Sin descripción'}}</td>
									<td>{{modulo.ETIQUETA || '-'}}</td>
									<td>{{modulo.ORDEN || '-'}}</td>
									<td>
										<button @click="conectar_modulo(modulo)" class="btn btn-light-primary btn-sm">
											Conectar
										</button>
									</td>
								</tr>
							</tbody>
						</table>
					</div>
				</div>

				<!-- Mensaje cuando no hay resultados -->
				<div v-else-if="busqueda_modulo && !buscando_modulos" class="alert alert-primary mt-4">
					<i class="fas fa-info-circle"></i>
					No se encontraron módulos disponibles con ese criterio de búsqueda.
				</div>

				<!-- Mensaje inicial -->
				<div v-else-if="!busqueda_modulo" class="alert alert-primary mt-4">
					<i class="fas fa-search"></i>
					Escribe en el buscador para encontrar módulos disponibles.
				</div>

				<!-- Loading -->
				<div v-if="buscando_modulos" class="text-center mt-4">
					<div class="spinner-border text-primary" role="status">
						<span class="sr-only">Buscando...</span>
					</div>
					<p class="mt-2">Buscando módulos...</p>
				</div>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal" @click="limpiar_busqueda_modulos">Cancelar</button>
			</div>
		</div>
	</div>
</div>
<!--end::Modal Conectar Módulo Existente-->

<!--begin::Modal Nuevo Usuario-->
<div class="modal fade" id="modal_agregar_usuario" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal_agregar_usuario_label" aria-hidden="true" v-cloak>
	<div class="modal-dialog modal-dialog-centered modal-lg" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="modal_agregar_usuario_label">
					<i class="fas fa-user-plus text-success mr-2"></i>
					Nuevo usuario
				</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close" @click="limpiar_formulario_usuario">
					<i aria-hidden="true" class="ki ki-close"></i>
				</button>
			</div>
			<div class="modal-body">
				<div class="row">
					<div class="col-md-6">
						<div class="form-group">
							<label>Nombre completo <span class="text-danger">*</span></label>
							<input v-model="nuevo_usuario.NOMBRE" type="text" class="form-control" placeholder="Nombre completo del usuario" required>
							<small class="form-text text-muted">Nombre completo del usuario</small>
						</div>
					</div>
					<div class="col-md-6">
						<div class="form-group">
							<label>Email <span class="text-danger">*</span></label>
							<input v-model="nuevo_usuario.EMAIL" type="email" class="form-control" placeholder="correo@ejemplo.com" required>
							<small class="form-text text-muted">Email único del usuario</small>
						</div>
					</div>
				</div>
				
				<div class="row">
					<div class="col-md-6">
						<div class="form-group">
							<label>Usuario <span class="text-danger">*</span></label>
							<input v-model="nuevo_usuario.USUARIO" type="text" class="form-control" placeholder="nombre_usuario" required>
							<small class="form-text text-muted">Nombre de usuario único para login</small>
						</div>
					</div>
					<div class="col-md-6">
						<div class="form-group">
							<label>Contraseña <span class="text-danger">*</span></label>
							<div class="input-group">
								<input v-model="nuevo_usuario.PASSWORD" :type="mostrar_password ? 'text' : 'password'" class="form-control" placeholder="Contraseña" required>
								<div class="input-group-append">
									<button @click="mostrar_password = !mostrar_password" type="button" class="btn btn-outline-secondary">
										<i :class="mostrar_password ? 'fas fa-eye-slash' : 'fas fa-eye'"></i>
									</button>
								</div>
							</div>
							<small class="form-text text-muted">Mínimo 6 caracteres</small>
						</div>
					</div>
				</div>
				

				
				<div class="alert alert-primary">
					<i class="fas fa-info-circle"></i>
					<strong>Nota:</strong> El usuario será creado y automáticamente conectado a esta instancia.
				</div>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal" @click="limpiar_formulario_usuario">
					<i class="fas fa-times mr-1"></i> Cancelar
				</button>
				<button @click="crear_usuario" type="button" class="btn btn-primary font-weight-bold" :disabled="!validar_formulario_usuario()" :title="validar_formulario_usuario() ? 'Crear usuario' : 'Completa los campos requeridos'">
					<i class="fas fa-user-plus mr-1"></i> Crear usuario
				</button>
			</div>
		</div>
	</div>
</div>
<!--end::Modal Nuevo Usuario-->

<!--begin::Modal Conectar Usuario Existente-->
<div class="modal fade" id="modal_conectar_usuario" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal_conectar_usuario_label" aria-hidden="true" v-cloak>
	<div class="modal-dialog modal-dialog-centered modal-lg" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="modal_conectar_usuario_label">
					<i class="fas fa-link text-primary mr-2"></i>
					Conectar usuario existente
				</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close" @click="limpiar_busqueda_usuarios">
					<i aria-hidden="true" class="ki ki-close"></i>
				</button>
			</div>
			<div class="modal-body">
				<!-- Buscador -->
				<div class="form-group">
					<label>Buscar usuarios disponibles</label>
					<div class="input-group">
						<input v-model="busqueda_usuario" @input="buscar_usuarios" type="text" class="form-control" placeholder="Busca por nombre, email o usuario...">
						<div class="input-group-append">
							<span class="input-group-text">
								<i class="la la-search"></i>
							</span>
						</div>
					</div>
					<small class="form-text text-muted">Busca usuarios que no estén conectados a esta instancia</small>

				</div>

				<!-- Lista de usuarios encontrados -->
				<div v-if="usuarios_disponibles.length > 0" class="mt-4">
					<h6 class="font-weight-bold mb-3">Usuarios disponibles ({{usuarios_disponibles.length}})</h6>
					<div class="table">
						<table class="table table-hover">
							<thead>
								<tr>
									<th>Nombre</th>
									<th>Email</th>									
									<th>Estado</th>
									<th>Acciones</th>
								</tr>
							</thead>
							<tbody>
								<tr v-for="usuario in usuarios_disponibles" :key="usuario.ID">
									<td>
										<div class="d-flex align-items-center">
											<div>
												<strong>{{usuario.NOMBRE}}</strong>
												<small class="text-muted d-block">ID: {{usuario.ID}}</small>
											</div>
										</div>
									</td>
									<td>
										<div class="d-flex flex-column">
											<span>{{usuario.EMAIL}}</span>
											<small class="text-muted"><code>{{usuario.USUARIO}}</code></small>
										</div>
									</td>
									<td>
										<span v-if="usuario.ACTIVO == 1" class="label label-inline label-light-success font-weight-bold">Activo</span>
										<span v-else class="label label-inline label-light-danger font-weight-bold">Inactivo</span>
									</td>
									<td>
										<button @click="conectar_usuario(usuario)" class="btn btn-light-primary btn-sm">
											Conectar
										</button>
									</td>
								</tr>
							</tbody>
						</table>
					</div>
				</div>

				<!-- Mensaje cuando no hay resultados -->
				<div v-else-if="busqueda_usuario && !buscando_usuarios" class="alert alert-primary mt-4">
					<i class="fas fa-info-circle"></i>
					No se encontraron usuarios disponibles con ese criterio de búsqueda.
				</div>

				<!-- Mensaje inicial -->
				<div v-else-if="!busqueda_usuario" class="alert alert-primary mt-4">
					<i class="fas fa-search"></i>
					Escribe en el buscador para encontrar usuarios disponibles.
				</div>

				<!-- Loading -->
				<div v-if="buscando_usuarios" class="text-center mt-4">
					<div class="spinner-border text-primary" role="status">
						<span class="sr-only">Buscando...</span>
					</div>
					<p class="mt-2">Buscando usuarios...</p>
				</div>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal" @click="limpiar_busqueda_usuarios">Cancelar</button>
			</div>
		</div>
	</div>
</div>
<!--end::Modal Conectar Usuario Existente-->

<!--begin::Modal Editar Vista-->
<div class="modal fade" id="modal_editar_vista" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal_editar_vista_label" aria-hidden="true" v-cloak>
	<div class="modal-dialog modal-dialog-centered modal-lg" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="modal_editar_vista_label">
					<i class="fas fa-edit text-primary mr-2"></i>
					Editar configuración de vista
				</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close" @click="limpiar_formulario_vista">
					<i aria-hidden="true" class="ki ki-close"></i>
				</button>
			</div>
			<div class="modal-body">
				<div class="row">
					<div class="col-md-3">
						<div class="form-group">
							<label>Nombre de la vista <span class="text-danger">*</span></label>
							<input v-model="vista_seleccionada.NOMBRE" type="text" class="form-control" placeholder="Nombre de la vista" required>
							<small class="form-text text-muted">Nombre que se mostrará en los menús</small>
						</div>
					</div>
					<div class="col-md-6">
						<div class="form-group">
							<label>Script</label>
							<input v-model="vista_seleccionada.SCRIPT" type="text" class="form-control" placeholder="Script de la vista">
							<small class="form-text text-muted">Identificador único de la vista (editable)</small>
						</div>
					</div>
					<div class="col-md-3">
						<div class="form-group">
							<label>Orden</label>
							<input v-model="vista_seleccionada.ORDEN" type="number" class="form-control" placeholder="0" min="0">
							<small class="form-text text-muted">Orden de aparición en los menús</small>
						</div>
					</div>
				</div>
				
				<div class="row">
					<div class="col-md-4">
						<div class="form-group">
							<label>Tipo</label>
							<select v-model="vista_seleccionada.TIPO" class="form-control">
								<option value="S">Simple</option>
								<option value="A">Agrupador</option>
							</select>
							<small class="form-text text-muted">Simple: vista normal | Agrupador: agrupa otras vistas</small>
						</div>
					</div>
					<div class="col-md-4">
						<div class="form-group">
							<label>Nivel</label>
							<select v-model="vista_seleccionada.NIVEL" class="form-control" :disabled="vista_seleccionada.TIPO === 'A'">
								<option value="1">Se muestra en topnav</option>
								<option value="2">No se muestra en topnav</option>
							</select>
							<small class="form-text text-muted">
								<span v-if="vista_seleccionada.TIPO === 'A'">Los agrupadores aparecen automáticamente en TopNav</span>
								<span v-else>Controla si aparece en el menú superior</span>
							</small>
						</div>
					</div>
					<div class="col-md-4">
						<div class="form-group">
							<label>LeftNav</label>
							<select v-model="vista_seleccionada.LEFTNAV_ON" class="form-control" :disabled="vista_seleccionada.TIPO === 'A'">
								<option value="0">No sale en leftnav</option>
								<option value="1">Si sale en leftnav</option>
							</select>
							<small class="form-text text-muted">
								<span v-if="vista_seleccionada.TIPO === 'A'">Los agrupadores no aparecen en LeftNav</span>
								<span v-else>Controla si aparece en el menú lateral</span>
							</small>
						</div>
					</div>
				</div>
				

				

			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal" @click="limpiar_formulario_vista">
					<i class="fas fa-times mr-1"></i> Cancelar
				</button>
				<button @click="guardar_vista" type="button" class="btn btn-primary font-weight-bold" :disabled="!validar_formulario_vista()" :title="validar_formulario_vista() ? 'Guardar cambios' : 'Completa los campos requeridos'">
					<i class="fas fa-save mr-1"></i> Guardar cambios
				</button>
			</div>
		</div>
	</div>
</div>
<!--end::Modal Editar Vista-->

<!--begin::Modal Crear Vista Huérfana-->
<div class="modal fade" id="modal_crear_vista_huerfana" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal_crear_vista_huerfana_label" aria-hidden="true" v-cloak>
	<div class="modal-dialog modal-dialog-centered modal-lg" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="modal_crear_vista_huerfana_label">
					<i class="fas fa-plus-circle text-success mr-2"></i>
					Crear registro de vista
				</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close" @click="limpiar_formulario_vista_huerfana">
					<i aria-hidden="true" class="ki ki-close"></i>
				</button>
			</div>
			<div class="modal-body">
				<div class="row">
					<div class="col-md-3">
						<div class="form-group">
							<label>Nombre de la vista <span class="text-danger">*</span></label>
							<input v-model="vista_huerfana_seleccionada.NOMBRE" type="text" class="form-control" placeholder="Nombre de la vista" required>
							<small class="form-text text-muted">Nombre que se mostrará en los menús</small>
						</div>
					</div>
					<div class="col-md-6">
						<div class="form-group">
							<label>Script</label>
							<input v-model="vista_huerfana_seleccionada.SCRIPT" type="text" class="form-control" placeholder="Script de la vista">
							<small class="form-text text-muted">Identificador único de la vista (editable)</small>
						</div>
					</div>
					<div class="col-md-3">
						<div class="form-group">
							<label>Orden</label>
							<input v-model="vista_huerfana_seleccionada.ORDEN" type="number" class="form-control" placeholder="0" min="0">
							<small class="form-text text-muted">Orden de aparición en los menús</small>
						</div>
					</div>
				</div>
				
				<div class="row">
					<div class="col-md-4">
						<div class="form-group">
							<label>Tipo</label>
							<select v-model="vista_huerfana_seleccionada.TIPO" class="form-control">
								<option value="S">Simple</option>
								<option value="A">Agrupador</option>
							</select>
							<small class="form-text text-muted">Simple: vista normal | Agrupador: agrupa otras vistas</small>
						</div>
					</div>
					<div class="col-md-4">
						<div class="form-group">
							<label>Nivel</label>
							<select v-model="vista_huerfana_seleccionada.NIVEL" class="form-control" :disabled="vista_huerfana_seleccionada.TIPO === 'A'">
								<option value="1">Se muestra en topnav</option>
								<option value="2">No se muestra en topnav</option>
							</select>
							<small class="form-text text-muted">
								<span v-if="vista_huerfana_seleccionada.TIPO === 'A'">Los agrupadores aparecen automáticamente en TopNav</span>
								<span v-else>Controla si aparece en el menú superior</span>
							</small>
						</div>
					</div>
					<div class="col-md-4">
						<div class="form-group">
							<label>LeftNav</label>
							<select v-model="vista_huerfana_seleccionada.LEFTNAV_ON" class="form-control" :disabled="vista_huerfana_seleccionada.TIPO === 'A'">
								<option value="0">No sale en leftnav</option>
								<option value="1">Si sale en leftnav</option>
							</select>
							<small class="form-text text-muted">
								<span v-if="vista_huerfana_seleccionada.TIPO === 'A'">Los agrupadores no aparecen en LeftNav</span>
								<span v-else>Controla si aparece en el menú lateral</span>
							</small>
						</div>
					</div>
				</div>
				

				
				<div class="row" v-show="vista_huerfana_seleccionada.TIPO === 'A'">
					<div class="col-md-12">
						<div class="form-group">
							<label>ID del Grupo (ID_TOP_GROUP) <span class="text-danger">*</span></label>
							<input v-model="vista_huerfana_seleccionada.ID_TOP_GROUP" type="text" class="form-control" placeholder="ID del grupo para topnav">
							<small class="form-text text-muted">
								<strong>Obligatorio para vistas de tipo Agrupador.</strong> 
								Este ID se usará para agrupar otras vistas simples en el TopNav.
							</small>
						</div>
					</div>
				</div>
				
				<!-- Información adicional para agrupadores -->
				<div class="row" v-show="vista_huerfana_seleccionada.TIPO === 'A'">
					<div class="col-md-12">
						<div class="alert alert-info">
							<i class="fas fa-info-circle"></i>
							<strong>Vista Agrupadora:</strong> 
							<ul class="mb-0 mt-2">
								<li>Aparecerá automáticamente en TopNav (Nivel = 1)</li>
								<li>No aparecerá en LeftNav (LeftNav = 0)</li>
								<li>Otras vistas simples pueden ser asignadas a este agrupador usando el ID de grupo</li>
								<li>Las vistas agrupadas aparecerán como submenús en el TopNav</li>
							</ul>
						</div>
					</div>
				</div>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal" @click="limpiar_formulario_vista_huerfana">
					<i class="fas fa-times mr-1"></i> Cancelar
				</button>
				<button @click="guardar_vista_huerfana" type="button" class="btn btn-primary font-weight-bold" :disabled="!validar_formulario_vista_huerfana()" :title="validar_formulario_vista_huerfana() ? 'Crear registro' : 'Completa los campos requeridos'">
					<i class="fas fa-plus mr-1"></i> Crear registro
				</button>
			</div>
		</div>
	</div>
</div>
<!--end::Modal Crear Vista Huérfana-->

<!--begin::Modal Editar Usuario-->
<div class="modal fade" id="modal_editar_usuario" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal_editar_usuario_label" aria-hidden="true" v-cloak>
	<div class="modal-dialog modal-dialog-centered modal-lg" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="modal_editar_usuario_label">
					<i class="fas fa-user-edit text-primary mr-2"></i>
					Editar usuario
				</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close" @click="limpiar_formulario_editar_usuario">
					<i aria-hidden="true" class="ki ki-close"></i>
				</button>
			</div>
			<div class="modal-body">
				<div class="row">
					<div class="col-md-6">
						<div class="form-group">
							<label>Nombre completo <span class="text-danger">*</span></label>
							<input v-model="usuario_editar.NOMBRE" type="text" class="form-control" placeholder="Nombre completo del usuario" required>
							<small class="form-text text-muted">Nombre completo del usuario</small>
						</div>
					</div>
					<div class="col-md-6">
						<div class="form-group">
							<label>Email <span class="text-danger">*</span></label>
							<input v-model="usuario_editar.EMAIL" type="email" class="form-control" placeholder="correo@ejemplo.com" required>
							<small class="form-text text-muted">Email único del usuario</small>
						</div>
					</div>
				</div>
				
				<div class="row">
					<div class="col-md-6">
						<div class="form-group">
							<label>Usuario <span class="text-danger">*</span></label>
							<input v-model="usuario_editar.USUARIO" type="text" class="form-control" placeholder="nombre_usuario" required>
							<small class="form-text text-muted">Nombre de usuario único para login</small>
						</div>
					</div>
					<div class="col-md-6">
						<div class="form-group">
							<label>Teléfono</label>
							<input v-model="usuario_editar.TELEFONO" type="text" class="form-control" placeholder="Número de teléfono">
							<small class="form-text text-muted">Teléfono de contacto (opcional)</small>
						</div>
					</div>
				</div>
				

				
				<div class="form-group">
					<label>Notas</label>
					<textarea v-model="usuario_editar.NOTAS" class="form-control" rows="3" placeholder="Notas adicionales sobre el usuario"></textarea>
					<small class="form-text text-muted">Información adicional sobre el usuario (opcional)</small>
				</div>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal" @click="limpiar_formulario_editar_usuario">
					<i class="fas fa-times mr-1"></i> Cancelar
				</button>
				<button @click="guardar_cambios_usuario" type="button" class="btn btn-primary font-weight-bold" :disabled="!validar_formulario_editar_usuario()" :title="validar_formulario_editar_usuario() ? 'Guardar cambios' : 'Completa los campos requeridos'">
					<i class="fas fa-save mr-1"></i> Guardar cambios
				</button>
			</div>
		</div>
	</div>
</div>
<!--end::Modal Editar Usuario-->

<!--begin::Modal Cambiar Contraseña-->
<div class="modal fade" id="modal_cambiar_password" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal_cambiar_password_label" aria-hidden="true" v-cloak>
	<div class="modal-dialog modal-dialog-centered" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="modal_cambiar_password_label">
					<i class="fas fa-key text-primary mr-2"></i>
					Cambiar contraseña
				</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close" @click="limpiar_formulario_password">
					<i aria-hidden="true" class="ki ki-close"></i>
				</button>
			</div>
			<div class="modal-body">
				<div class="alert alert-primary">
					<i class="fas fa-info-circle"></i>
					<strong>Cambiando contraseña para:</strong> {{ usuario_password.NOMBRE }}
				</div>
				
				<div class="form-group">
					<label>Nueva contraseña <span class="text-danger">*</span></label>
					<div class="input-group">
						<input v-model="usuario_password.NUEVA_PASSWORD" :type="mostrar_password_cambiar ? 'text' : 'password'" class="form-control" placeholder="Nueva contraseña" required>
						<div class="input-group-append">
							<button @click="mostrar_password_cambiar = !mostrar_password_cambiar" type="button" class="btn btn-outline-secondary">
								<i :class="mostrar_password_cambiar ? 'fas fa-eye-slash' : 'fas fa-eye'"></i>
							</button>
						</div>
					</div>
					<small class="form-text text-muted">Mínimo 6 caracteres</small>
				</div>
				
				<div class="form-group">
					<label>Confirmar contraseña <span class="text-danger">*</span></label>
					<div class="input-group">
						<input v-model="usuario_password.CONFIRMAR_PASSWORD" :type="mostrar_password_cambiar ? 'text' : 'password'" class="form-control" placeholder="Confirmar nueva contraseña" required>
						<div class="input-group-append">
							<button @click="mostrar_password_cambiar = !mostrar_password_cambiar" type="button" class="btn btn-outline-secondary">
								<i :class="mostrar_password_cambiar ? 'fas fa-eye-slash' : 'fas fa-eye'"></i>
							</button>
						</div>
					</div>
					<small class="form-text text-muted">Repite la nueva contraseña</small>
				</div>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal" @click="limpiar_formulario_password">
					<i class="fas fa-times mr-1"></i> Cancelar
				</button>
				<button @click="guardar_nueva_password" type="button" class="btn btn-primary font-weight-bold" :disabled="!validar_formulario_password()" :title="validar_formulario_password() ? 'Cambiar contraseña' : 'Completa los campos requeridos'">
					<i class="fas fa-key mr-1"></i> Cambiar contraseña
				</button>
			</div>
		</div>
	</div>
</div>
<!--end::Modal Cambiar Contraseña-->

<!--begin::Modal Gestión de Permisos-->
<div class="modal fade" id="modal_permisos_usuario" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal_permisos_usuario_label" aria-hidden="true" v-cloak>
	<div class="modal-dialog modal-dialog-centered modal-lg" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="modal_permisos_usuario_label">
					<i class="fas fa-shield-alt text-primary mr-2"></i>
					Permisos de {{ usuario_permisos.NOMBRE }}
				</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close" @click="limpiar_formulario_permisos">
					<i aria-hidden="true" class="ki ki-close"></i>
				</button>
			</div>
			<div class="modal-body">
				<!-- Loading -->
				<div v-if="cargando_permisos" class="text-center py-5">
					<div class="spinner-border text-primary" role="status">
						<span class="sr-only">Cargando...</span>
					</div>
					<p class="mt-3">Cargando módulos y permisos...</p>
				</div>

				<!-- Lista de módulos y vistas -->
				<div v-else-if="usuario_permisos.modulos_permisos.length > 0" class="permisos-container">
					<div class="accordion" id="accordionPermisos">
						<div v-for="(modulo, idx) in usuario_permisos.modulos_permisos" :key="modulo.ID_MODULO" class="modulo-section mb-3">
							<!-- Header del módulo (clickeable para collapse) -->
							<div class="modulo-header d-flex align-items-center justify-content-between p-3 bg-light rounded" 
								 :id="'headingModuloPermisos'+modulo.ID_MODULO"
								 :data-toggle="modulo.collapse_disabled ? '' : 'collapse'"
								 :data-target="modulo.collapse_disabled ? '' : '#collapseModuloPermisos'+modulo.ID_MODULO" 
								 :aria-expanded="modulo.collapse_disabled ? 'false' : 'false'" 
								 :aria-controls="modulo.collapse_disabled ? '' : 'collapseModuloPermisos'+modulo.ID_MODULO"
								 :style="modulo.collapse_disabled ? 'cursor: not-allowed; opacity: 0.6;' : 'cursor: pointer;'"
								 @click="modulo.collapse_disabled ? null : toggle_collapse_modulo(modulo)">
								<div class="d-flex align-items-center">
									<!-- Ícono del módulo -->
									<div class="mr-3" style="width: 24px; height: 24px; display: flex; align-items: center; justify-content: center; position: relative; top: -13px;">
										<div v-if="modulo.ICONO_V2" v-html="modulo.ICONO_V2" class="modulo-icono-svg"></div>
										<div v-else-if="modulo.ICONO" :class="modulo.ICONO + ' text-primary'" style="font-size: 18px;"></div>
										<div v-else class="fas fa-cube text-primary" style="font-size: 18px;"></div>
									</div>
									<div>
										<h6 class="mb-0 font-weight-bold text-dark">{{ modulo.NOMBRE_MODULO }}</h6>
										<small class="text-muted">{{ modulo.DESCRIPCION_MODULO || modulo.ETIQUETA_MODULO }}</small>
										<div v-if="modulo.collapse_disabled" class="mt-1">
											<small class="text-warning">
												<i class="fas fa-lock mr-1"></i>
												Sin acceso al módulo
											</small>
										</div>
									</div>
								</div>
								<div class="d-flex align-items-center">
									<span class="switch switch-outline switch-icon switch-primary switch-sm mr-3" @click.stop>
										<label>
											<input type="checkbox" 
												   v-model="modulo.CHECKED" 
												   @change="toggle_permiso_modulo(modulo)">
											<span></span>
										</label>
									</span>
									<small class="text-muted mr-3">Todos</small>
									<i class="fas fa-chevron-down text-muted"></i>
								</div>
							</div>
							
							<!-- Vistas del módulo (collapse) -->
							<div :id="'collapseModuloPermisos'+modulo.ID_MODULO" 
								 class="collapse vistas-container p-3 border-top" 
								 :aria-labelledby="'headingModuloPermisos'+modulo.ID_MODULO" 
								 data-parent="#accordionPermisos">
								<div class="row">
									<!-- Iterar sobre las vistas organizadas -->
									<template v-for="vista in modulo.vistas_organizadas">
										<!-- Agrupador -->
										<div v-if="vista.es_agrupador" :key="'agrupador-permiso-' + vista.ID" class="col-12" style="padding: 8px;">
											<div class="vista-item d-flex align-items-center p-2 border rounded" style="background-color: #f8f9fa;">
												<span class="switch switch-outline switch-icon switch-primary switch-sm mr-3">
													<label>
														<input type="checkbox" 
															   v-model="vista.CHECKED" 
															   :data-vista-id="vista.ID"
															   @change="toggle_permiso_vista(vista, modulo)">
														<span></span>
													</label>
												</span>
												<div class="flex-grow-1">
													<div class="font-weight-bold text-primary">
														<i class="fas fa-folder mr-2"></i>{{ vista.NOMBRE }}
													</div>
													<small class="text-muted">{{ vista.SCRIPT || 'Sin script' }}</small>
													<small class="text-primary d-block">
														<i class="fas fa-folder"></i> Agrupador ({{ vista.vistas_hijas.length }} vistas)
													</small>
												</div>
											</div>
											
											<!-- Vistas hijas del agrupador -->
											<div v-if="vista.vistas_hijas && vista.vistas_hijas.length > 0" class="ml-4 mt-2">
												<div class="border-left pl-3">
													<div v-for="vista_hija in vista.vistas_hijas" :key="'hija-permiso-' + vista_hija.ID" class="vista-item d-flex align-items-center p-2 border rounded mb-2" style="background-color: white;">
														<span class="switch switch-outline switch-icon switch-primary switch-sm mr-3">
															<label>
																<input type="checkbox" 
																	   v-model="vista_hija.CHECKED" 
																	   :data-vista-id="vista_hija.ID"
																	   @change="toggle_permiso_vista(vista_hija, modulo)">
																<span></span>
															</label>
														</span>
														<div class="flex-grow-1">
															<div class="font-weight-bold text-secondary">
																<i class="fas fa-file mr-2"></i>{{ vista_hija.NOMBRE }}
															</div>
															<small class="text-muted">{{ vista_hija.SCRIPT }}</small>
															<small class="text-info d-block">
																<i class="fas fa-link"></i> Agrupada en: {{ vista_hija.ID_TOP_GROUP }}
															</small>
														</div>
													</div>
												</div>
											</div>
										</div>
										
										<!-- Vista simple independiente -->
										<div v-else :key="'simple-permiso-' + vista.ID" class="col-12" style="padding: 8px;">
											<div class="vista-item d-flex align-items-center p-2 border rounded" style="background-color: white;">
												<span class="switch switch-outline switch-icon switch-primary switch-sm mr-3">
													<label>
														<input type="checkbox" 
															   v-model="vista.CHECKED" 
															   :data-vista-id="vista.ID"
															   @change="toggle_permiso_vista(vista, modulo)">
														<span></span>
													</label>
												</span>
												<div class="flex-grow-1">
													<div class="font-weight-bold text-secondary">
														<i class="fas fa-file mr-2"></i>{{ vista.NOMBRE }}
													</div>
													<small class="text-muted">{{ vista.SCRIPT }}</small>
												</div>
											</div>
										</div>
									</template>
								</div>
							</div>
						</div>
					</div>
				</div>

				<!-- Mensaje cuando no hay módulos -->
				<div v-else class="text-center py-5">
					<i class="fas fa-exclamation-triangle text-warning fa-3x mb-3"></i>
					<h6 class="text-muted">No hay módulos asignados</h6>
					<p class="text-muted">Esta instancia no tiene módulos asignados.</p>
				</div>
			</div>

		</div>
	</div>
</div>
<!--end::Modal Gestión de Permisos-->

<!--begin::Modal Nueva Vista-->
<div class="modal fade" id="modal_nueva_vista" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal_nueva_vista_label" aria-hidden="true" v-cloak>
	<div class="modal-dialog modal-dialog-centered modal-lg" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="modal_nueva_vista_label">
					<i class="fas fa-plus-circle text-primary mr-2"></i>
					Nueva vista en {{ modulo_nueva_vista.NOMBRE }}
				</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close" @click="limpiar_formulario_nueva_vista">
					<i aria-hidden="true" class="ki ki-close"></i>
				</button>
			</div>
			<div class="modal-body">
				<div class="row">
					<div class="col-md-6">
						<div class="form-group">
							<label>Nombre de la vista <span class="text-danger">*</span></label>
							<input v-model="nueva_vista.NOMBRE" type="text" class="form-control" placeholder="Nombre de la vista" required>
							<small class="form-text text-muted">Nombre que se mostrará en los menús</small>
						</div>
					</div>
					<div class="col-md-6">
						<div class="form-group">
							<label>Tipo</label>
							<select v-model="nueva_vista.TIPO" class="form-control">
								<option value="S">Simple</option>
								<option value="A">Agrupador</option>
							</select>
							<small class="form-text text-muted">Simple: vista normal | Agrupador: agrupa otras vistas</small>
						</div>
					</div>
				</div>
				
				<div class="row">
					<div class="col-md-12">
						<div class="form-group">
							<label>Script <span class="text-danger" v-show="nueva_vista.TIPO === 'S'">*</span></label>
							<input v-model="nueva_vista.SCRIPT" type="text" class="form-control" placeholder="nombre-modulo-vista" :required="nueva_vista.TIPO === 'S'" :disabled="nueva_vista.TIPO === 'A'">
							<small class="form-text text-muted">
								<span v-if="nueva_vista.TIPO === 'A'">Los agrupadores no requieren script</span>
								<span v-else>Identificador único de la vista (ej: {{ modulo_nueva_vista.KEY }}-mi-vista)</span>
							</small>
						</div>
					</div>
				</div>
				
				<div class="row">
					<div class="col-md-6">
						<div class="form-group">
							<label>Nivel</label>
							<select v-model="nueva_vista.NIVEL" class="form-control" :disabled="nueva_vista.TIPO === 'A'">
								<option value="1">Se muestra en topnav</option>
								<option value="2">No se muestra en topnav</option>
							</select>
							<small class="form-text text-muted">
								<span v-if="nueva_vista.TIPO === 'A'">Los agrupadores aparecen automáticamente en TopNav</span>
								<span v-else>Controla si aparece en el menú superior</span>
							</small>
						</div>
					</div>
					<div class="col-md-6">
						<div class="form-group">
							<label>LeftNav</label>
							<select v-model="nueva_vista.LEFTNAV_ON" class="form-control" :disabled="nueva_vista.TIPO === 'A'">
								<option value="0">No sale en leftnav</option>
								<option value="1">Si sale en leftnav</option>
							</select>
							<small class="form-text text-muted">
								<span v-if="nueva_vista.TIPO === 'A'">Los agrupadores no aparecen en LeftNav</span>
								<span v-else>Controla si aparece en el menú lateral</span>
							</small>
						</div>
					</div>
				</div>
				
				<div class="row">
					<div class="col-md-6">
						<div class="form-group">
							<label>Orden</label>
							<input v-model="nueva_vista.ORDEN" type="number" class="form-control" placeholder="0" min="0">
							<small class="form-text text-muted">Orden de aparición en los menús</small>
						</div>
					</div>
					<div class="col-md-6">
						<div class="form-group">
							<label v-if="nueva_vista.TIPO === 'A'">ID del Agrupador</label>
							<label v-else>Agrupador Padre (ID_TOP_GROUP)</label>
							<div v-if="nueva_vista.TIPO === 'A'" class="form-control-plaintext text-muted">
								No aplica (agrupador padre)
							</div>
							<select v-else v-model="nueva_vista.ID_TOP_GROUP" class="form-control">
								<option value="">Sin agrupador</option>
								<option v-for="agrupador in agrupadores_del_modulo" :key="agrupador.id" :value="agrupador.id">
									{{ agrupador.nombre }} ({{ agrupador.id }})
								</option>
							</select>
							<small class="form-text text-muted">
								<span v-if="nueva_vista.TIPO === 'A'">Los agrupadores no tienen ID_TOP_GROUP (son padres)</span>
								<span v-else>Selecciona un agrupador padre de este módulo para esta vista simple</span>
							</small>
						</div>
					</div>
				</div>
				

				
				<div class="alert alert-primary">
					<i class="fas fa-exclamation-triangle"></i>
					<strong>Nota:</strong> 
					<span v-if="nueva_vista.TIPO === 'A'">Los agrupadores no requieren archivos físicos, solo se registran en la base de datos.</span>
					<span v-else>Después de crear la vista, deberás crear los archivos físicos (PHP y JS) en el servidor.</span>
				</div>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal" @click="limpiar_formulario_nueva_vista">
					<i class="fas fa-times mr-1"></i> Cancelar
				</button>
				<button @click="crear_nueva_vista" type="button" class="btn btn-primary font-weight-bold" :disabled="!validar_formulario_nueva_vista()" :title="validar_formulario_nueva_vista() ? 'Crear vista' : 'Completa los campos requeridos'">
					<i class="fas fa-plus mr-1"></i> Crear vista
				</button>
			</div>
		</div>
	</div>
</div>
<!--end::Modal Nueva Vista-->

<!--begin::Modal Cambiar Padre Agrupador-->
<div class="modal fade" id="modal_cambiar_padre_agrupador" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal_cambiar_padre_agrupador_label" aria-hidden="true" v-cloak>
	<div class="modal-dialog modal-dialog-centered" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="modal_cambiar_padre_agrupador_label">
					Cambiar agrupador
				</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close" @click="limpiar_modal_padre_agrupador">
					<i aria-hidden="true" class="ki ki-close"></i>
				</button>
			</div>
			<div class="modal-body">
				<div class="form-group">
					<label>Vista a modificar</label>
					<input type="text" class="form-control" :value="vista_padre_agrupador.NOMBRE + ' - ' + vista_padre_agrupador.SCRIPT + ' - ID: ' + vista_padre_agrupador.ID" disabled>
					<small class="form-text text-muted">Vista simple que se va a reasignar</small>
				</div>
				
				<div class="form-group">
					<label>Nuevo Padre Agrupador <span class="text-danger">*</span></label>
					<select v-model="nuevo_padre_agrupador" class="form-control">
						<option :value="null">Sin agrupador (vista independiente)</option>
						<option v-for="agrupador in agrupadores_disponibles" :key="agrupador.ID" :value="agrupador.ID">
							{{agrupador.NOMBRE}} - {{agrupador.SCRIPT}} - ID: {{agrupador.ID}}
						</option>
					</select>
					<small class="form-text text-muted">Selecciona el nuevo agrupador padre o déjalo sin agrupador</small>
				</div>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal" @click="limpiar_modal_padre_agrupador">
					Cancelar
				</button>
				<button type="button" class="btn btn-primary font-weight-bold" @click="guardar_padre_agrupador">
					Guardar Cambio
				</button>
			</div>
		</div>
	</div>
</div>
<!--end::Modal Cambiar Padre Agrupador-->

<!--begin::Modal Sesiones Usuario-->
<div class="modal fade" id="modal_sesiones_usuario" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal_sesiones_usuario_label" aria-hidden="true" v-cloak>
	<div class="modal-dialog modal-lg">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="modal_sesiones_usuario_label">
					<i class="fas fa-sign-in-alt text-primary mr-2"></i>
					Sesiones de {{ usuario_sesiones.NOMBRE }}
				</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close" @click="limpiar_sesiones_usuario">
					<i aria-hidden="true" class="ki ki-close"></i>
				</button>
			</div>
			<div class="modal-body">
				<div v-if="sesiones_usuario && sesiones_usuario.length > 0">
					<div class="d-flex justify-content-between align-items-center mb-3">
						<span class="text-muted font-size-sm">
							{{ sesiones_usuario.length }} sesión{{ sesiones_usuario.length !== 1 ? 'es' : '' }} encontrada{{ sesiones_usuario.length !== 1 ? 's' : '' }}
						</span>
						<button @click="cargar_sesiones_usuario(usuario_sesiones.ID_USUARIO)" class="btn btn-sm btn-light-primary" title="Actualizar">
							<i class="fas fa-sync-alt"></i>
						</button>
					</div>
					<div class="table-responsive">
						<table class="table table-separate table-head-custom table-checkable">
							<thead>
								<tr>
									<th>Hash Sesión</th>
									<th>Estado</th>
									<th>Última Actividad</th>
									<th>Fecha Creación</th>
								</tr>
							</thead>
							<tbody>
								<tr v-for="sesion in sesiones_usuario" :key="sesion.ID">
									<td>
										<code class="font-size-sm">{{ sesion.HASH }}</code>
									</td>
									<td>
										<span v-if="sesion.ACTIVA" class="label label-success label-inline">Activa</span>
										<span v-else class="label label-danger label-inline">Inactiva</span>
									</td>
									<td>{{ sesion.HEARTBEAT ? formatearFecha(sesion.HEARTBEAT) : 'N/A' }}</td>
									<td>{{ sesion.FECHA_CREACION ? formatearFecha(sesion.FECHA_CREACION) : 'N/A' }}</td>
								</tr>
							</tbody>
						</table>
					</div>
				</div>
				<div v-else class="text-center py-5">
					<i class="fas fa-sign-in-alt fa-3x text-muted mb-3"></i>
					<h5 class="text-muted">No hay sesiones registradas</h5>
					<p class="text-muted">Este usuario no tiene sesiones en la instancia</p>
				</div>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal" @click="limpiar_sesiones_usuario">
					Cerrar
				</button>
			</div>
		</div>
	</div>
</div>
<!--end::Modal Sesiones Usuario-->

<!--begin::Modal Configurar Vista de Inicio-->
<div class="modal fade" id="modal_vista_inicio_usuario" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal_vista_inicio_usuario_label" aria-hidden="true" v-cloak>
	<div class="modal-dialog modal-dialog-centered modal-lg" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="modal_vista_inicio_usuario_label">
					<i class="fas fa-home text-primary mr-2"></i>
					Configurar vista de inicio
				</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close" @click="limpiar_formulario_vista_inicio">
					<i aria-hidden="true" class="ki ki-close"></i>
				</button>
			</div>
			<div class="modal-body">
				<div class="alert alert-primary">
					<i class="fas fa-info-circle"></i>
					<strong>Usuario:</strong> {{ usuario_vista_inicio.NOMBRE }}
					<br>
					<small class="text-muted">Selecciona la vista que se mostrará cuando este usuario inicie sesión</small>
				</div>
				
				<div v-if="cargando_vistas_usuario" class="text-center py-5">
					<div class="spinner-border text-primary" role="status">
						<span class="sr-only">Cargando...</span>
					</div>
					<p class="mt-3 text-muted">Cargando vistas disponibles...</p>
				</div>
				
				<div v-else class="form-group">
					<label>Vista de inicio personalizada <span class="text-danger">*</span></label>
					<select class="form-control" v-model="usuario_vista_inicio.ID_VISTA_INICIO">
						<option :value="null">Sin vista personalizada</option>
						<option v-for="vista in vistas_disponibles_usuario" :key="vista.ID" :value="vista.ID">{{vista.MODULO}} — {{vista.NOMBRE}}</option>
					</select>
					<small class="form-text text-muted">
						Esta será la primera vista que verá el usuario al iniciar sesión. 
						<span v-if="vistas_disponibles_usuario.length === 0" class="text-warning">El usuario no tiene vistas con permisos asignados.</span>
					</small>
				</div>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal" @click="limpiar_formulario_vista_inicio">
					<i class="fas fa-times mr-1"></i> Cancelar
				</button>
				<button @click="guardar_vista_inicio_usuario" type="button" class="btn btn-primary font-weight-bold" :disabled="cargando_vistas_usuario">
					<i class="fas fa-save mr-1"></i> Guardar vista de inicio
				</button>
			</div>
		</div>
	</div>
</div>
<!--end::Modal Configurar Vista de Inicio-->

<!--begin::Modal Crear/Editar Rol-->
<div class="modal fade" id="modal_agregar_rol" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal_rol_label" aria-hidden="true">
	<div class="modal-dialog modal-dialog-centered modal-xl" role="document">
		<div class="modal-content">
			<!-- Header -->
			<div class="modal-header">
				<h5 class="modal-title" id="modal_rol_label">
					<i class="fas fa-user-shield text-primary mr-2"></i>
					{{ titulo_modal_rol }}
				</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<i aria-hidden="true" class="ki ki-close"></i>
				</button>
			</div>
			<!-- Body -->
			<div class="modal-body">
				<!-- Ocultos -->
				<input type="hidden" id="rol_id_instancia" value="">
				<input type="hidden" id="rol_id" value="">

				<div class="row">
					<!-- Columna IZQUIERDA: Datos del rol -->
					<div class="col-lg-5 mb-4">
						<div class="border rounded p-3 h-100">
							<h6 class="mb-3 d-flex align-items-center">
								<i class="fas fa-id-badge text-primary mr-2"></i> Datos del rol
							</h6>

							<div class="form-group mb-3">
								<label>Nombre del rol <span class="text-danger">*</span></label>
								<input type="text" class="form-control" placeholder="Ej. Supervisor de ventas" required v-model="rol_form.nombre" @input="onNombreInput" @blur="onNombreBlur">
								<small class="form-text text-muted">Único por instancia.</small>
							</div>

							<div class="form-group">
								<label>Descripción</label>
								<textarea class="form-control" rows="3" placeholder="Breve descripción del alcance del rol" v-model="rol_form.descripcion" @input="onDescInput" @blur="onDescBlur"></textarea>
							</div>

							<div class="form-group mb-0" v-if="!es_edicion">
								<label class="d-block font-weight-bold mb-2">Estado</label>
								<div class="d-flex align-items-center">
									<label class="switch switch-outline switch-icon switch-primary mb-0 mr-3 align-middle">
									<input type="checkbox" id="rol_activo" v-model="rol_form.activo">
									<span></span>
									</label>
									<span class="font-weight-bold text-dark">{{ rol_estado_texto }}</span>
								</div>
								<small class="form-text text-muted mt-1">Si está inactivo, no otorga permisos.</small>
							</div>
						</div>
					</div>

					<!-- Columna DERECHA: Módulos y vistas -->
					<div class="col-lg-7">
						<div class="border rounded p-3 h-100 d-flex flex-column">
						<div class="d-flex align-items-center mb-3">
							<i class="fas fa-shield-alt text-primary mr-2"></i>
							<h6 class="mb-0">Permisos del rol</h6>
						</div>

						<!-- Cargando -->
						<div v-if="cargando_vistas_rol" class="text-center py-5 border rounded">
							<div class="spinner-border text-primary" role="status"><span class="sr-only">Cargando...</span></div>
							<p class="mt-3 text-muted">Cargando permisos...</p>
						</div>

						<!-- Listado -->
						<div>
							<div v-for="modulo in vistas_filtradas" :key="modulo.ID_MODULO" class="mb-3">

								<!-- Encabezado del módulo -->
								<div class="d-flex align-items-center p-3 rounded" style="background:#f7f9fc;border:1px solid #eef2f7;">
									<!-- Icono -->
									<div class="mr-3 d-flex align-items-center mod-icon" v-if="modulo.ICONO_V2" v-html="modulo.ICONO_V2"></div>
									<div class="mr-3 d-flex align-items-center" v-else><i class="fas fa-cube fa-lg text-primary"></i></div>

									<!-- Título + descripción -->
									<div class="flex-grow-1">
									<div class="d-flex align-items-center">
										<strong class="mr-2">{{ modulo.NOMBRE_MODULO }}</strong>
										<span class="badge badge-light-primary" v-if="modulo.ETIQUETA_MODULO">{{ modulo.ETIQUETA_MODULO }}</span>
									</div>
									<small class="text-muted" v-if="modulo.DESCRIPCION_MODULO">{{ modulo.DESCRIPCION_MODULO }}</small>
									</div>

									<!-- Conteo y switch "Todas" -->
									<div class="d-flex align-items-center mr-3">
									<small class="text-muted mr-3">{{ contar_vistas_check(modulo) }}/{{ (modulo.VISTAS || []).length }}</small>
									<div class="custom-control custom-switch">
										<input type="checkbox" class="custom-control-input"
											:id="'modulo_'+modulo.ID_MODULO"
											v-model="modulo.CHECKED"
											@change="toggle_modulo(modulo)">
										<label class="custom-control-label" :for="'modulo_'+modulo.ID_MODULO">Todas</label>
									</div>
									</div>

									<!-- Chevron expandir/colapsar -->
									<button type="button" class="btn btn-sm btn-light"
											@click="modulo.EXPANDIDO = !modulo.EXPANDIDO"
											:aria-expanded="modulo.EXPANDIDO ? 'true' : 'false'">
									<i :class="['fas', modulo.EXPANDIDO ? 'fa-chevron-up' : 'fa-chevron-down']"></i>
									</button>
								</div>

								<!-- Vistas (colapsable) -->
								<div v-show="modulo.EXPANDIDO" class="px-4 pb-3 pt-2"
									style="border:1px solid #eef2f7;border-top:0;border-radius:0 0 .42rem .42rem;">
									<ul class="list-unstyled mb-0">
									<li v-for="vista in modulo.VISTAS" :key="vista.ID" class="py-2 d-flex align-items-center">
										<div class="custom-control custom-switch">
										<input type="checkbox" class="custom-control-input"
												:id="'vista_'+modulo.ID_MODULO+'_'+vista.ID"
												v-model="vista.CHECKED"
												@change="toggle_vista(modulo, vista)">
										<label class="custom-control-label" :for="'vista_'+modulo.ID_MODULO+'_'+vista.ID">{{ vista.NOMBRE }}</label>
										</div>
									</li>
									</ul>
								</div>

							</div>
						</div>

					</div>
				</div>
			</div>
		</div>

		<!-- Footer -->
		<div class="modal-footer flex-column flex-lg-row align-items-stretch align-items-lg-center">
			<div class="d-flex">
				<button type="button" class="btn btn-light-primary font-weight-bold mr-2" data-dismiss="modal">
					<i class="fas fa-times mr-1"></i> Cancelar
				</button>

				<button type="button" class="btn btn-primary font-weight-bold" :disabled="!puede_guardar_rol" @click="guardar_rol">
					<i :class="['fas', icono_boton_rol, 'mr-1']"></i> {{ texto_boton_rol }}
					<span v-if="guardando_rol" class="spinner-border spinner-border-sm ml-2" role="status" aria-hidden="true"></span>
				</button>
			</div>
		</div>
    </div>
</div>

</div>
<!--end::Modal Crear/Editar Rol-->


</div>
<!--end::Profile 2-->

<style>

.permisos-container .modulo-section {
    border: 1px solid #e4e6ea;
    border-radius: 8px;
    overflow: hidden;
}

.permisos-container .modulo-header {
    background-color: #f8f9fa;
    border-bottom: 1px solid #e4e6ea;
}

.permisos-container .vistas-container {
    background-color: white;
}

.permisos-container .vista-item {
    transition: all 0.2s ease;
    background-color: white;
}

.permisos-container .vista-item:hover {
    background-color: #f8f9fa;
    border-color: #007bff !important;
}

.checkbox input[type="checkbox"]:indeterminate + span::before {
    background-color: #007bff;
    border-color: #007bff;
}

.checkbox input[type="checkbox"]:indeterminate + span::after {
    content: '';
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    width: 8px;
    height: 2px;
    background-color: white;
}

.modal-lg {
    max-width: 800px;
}

/* Estilos para el accordion de permisos */
.permisos-container .modulo-header[aria-expanded="true"] .fas.fa-chevron-down {
    transform: rotate(180deg);
    transition: transform 0.3s ease;
}

.permisos-container .modulo-header .fas.fa-chevron-down {
    transition: transform 0.3s ease;
}

.permisos-container .modulo-header:hover {
    background-color: #e9ecef !important;
}

/* Estilos para switches de Bootstrap */
.switch {
    position: relative;
    display: inline-block;
    width: 50px;
    height: 24px;
}

/* Estilos para módulos deshabilitados */
.modulo-header[style*="cursor: not-allowed"] {
    background-color: #f8f9fa !important;
    border: 1px solid #dee2e6 !important;
}

.modulo-header[style*="cursor: not-allowed"]:hover {
    background-color: #f8f9fa !important;
}

.modulo-header[style*="cursor: not-allowed"] .text-dark {
    color: #6c757d !important;
}

.modulo-header[style*="cursor: not-allowed"] .text-muted {
    color: #adb5bd !important;
}

/* Estilos para íconos de módulos */
.modulo-header .fas.fa-cube {
    color: #007bff;
}

.modulo-header svg {
    width: 18px;
    height: 18px;
}

/* Estilos para collapse habilitado */
.modulo-header:not([style*="cursor: not-allowed"]):hover {
    background-color: #e9ecef !important;
    transition: background-color 0.2s ease;
}

/* Estilos para el chevron del collapse */
.modulo-header .fas.fa-chevron-down {
    transition: transform 0.3s ease;
}

.modulo-header[aria-expanded="true"] .fas.fa-chevron-down {
    transform: rotate(180deg);
}

/* Estilos para módulos deshabilitados */
.modulo-header.modulo-deshabilitado {
    background-color: #f8f9fa !important;
    border: 1px solid #dee2e6 !important;
}

.modulo-header.modulo-deshabilitado:hover {
    background-color: #f8f9fa !important;
}

.modulo-header.modulo-deshabilitado .text-dark {
    color: #6c757d !important;
}

.modulo-header.modulo-deshabilitado .text-muted {
    color: #adb5bd !important;
}

.modulo-header.modulo-deshabilitado .fas.fa-chevron-down {
    color: #adb5bd !important;
}

/* Estilos para íconos SVG de módulos */
.modulo-icono-svg {
    width: 18px;
    height: 18px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.modulo-icono-svg svg {
    width: 18px;
    height: 18px;
    fill: #007bff;
}

.modulo-icono-svg .svg-icon {
    width: 18px;
    height: 18px;
}

.modulo-icono-svg .svg-icon-primary {
    fill: #007bff;
}

/* Estilos para íconos en módulos deshabilitados */
.modulo-header.modulo-deshabilitado .modulo-icono-svg svg,
.modulo-header.modulo-deshabilitado .modulo-icono-svg .svg-icon,
.modulo-header.modulo-deshabilitado .modulo-icono-svg .svg-icon-primary {
    fill: #adb5bd !important;
}

.modulo-header.modulo-deshabilitado .fas.fa-cube {
    color: #adb5bd !important;
}




</style>
