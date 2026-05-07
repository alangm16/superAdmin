<?= $_REQUEST['id_instancia'] ? '<script>var id_instancia = '.$_REQUEST['id_instancia'].'</script>' : '<script>var id_instancia = null </script>'?>
<link href="assets/plugins/custom/datatables/datatables.bundle.css" rel="stylesheet" type="text/css" />
<div class="d-flex flex-column flex-column-fluid" id="vue-content" v-cloak>
	<div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
		<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
			<!--begin::Details-->
			<div class="d-flex align-items-center flex-wrap mr-2">
				<!--begin::Title-->
				<a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
					<i class="far fa-caret-square-left"></i>
				</a>
				<h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">
					Usuarios
				</h5>
				<!--end::Title-->
				<!--begin::Separator-->
				<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>
				<!--end::Separator-->
				<!--begin::Search Form-->
				<div class="d-flex align-items-center" id="kt_subheader_search">
					<span class="text-dark-50 font-weight-bold" id="kt_subheader_total">
						Instancia: {{instancia.TITULO}} 
					</span>
				</div>
				<div class="subheader-separator subheader-separator-ver mt-2 mb-2 ml-5 mr-5 bg-gray-200"></div>
				<!--end::Search Form-->
				<div class="d-flex align-items-center" id="kt_subheader_search">
					<span class="text-dark-50 font-weight-bold" id="kt_subheader_total">
						Tipo: {{instancia.TIPO}}
					</span>
				</div>
				<div class="subheader-separator subheader-separator-ver mt-2 mb-2 ml-5 mr-5 bg-gray-200"></div>
				<div class="ml-5" style="width: 245px;">
					<div class="input-group input-group-sm">
						<input type="search" class="form-control" id="customSearch" placeholder="Buscar aquí">
						<div class="input-group-append">
							<span class="input-group-text">
								<i class="la la-search"></i>
							</span>
						</div>
					</div>
				</div>
			</div>
			<!--end::Details-->
			<!--begin::Toolbar-->
			<div class="d-flex align-items-center">
				<!--begin::Dropdown-->
				<div class="dropdown dropdown-inline ml-2">
					<span data-toggle="modal" data-target="#modal-nuevo-usuario">
					<button type="button" class="btn btn-success font-weight-bold btn-sm" data-toggle="tooltip" data-placement="top" data-original-title="Agregar usuario" >
						<i class="far fa-plus-square"></i>
					</button>
					</span>
				</div>
				<!--end::Dropdown-->

			</div>
			<!--end::Toolbar-->

		</div>
	</div>
	<div class="d-flex flex-column-fluid">
		<!--begin::Container-->
		<div class="container-fluid">
			<!--begin::Card-->
			<div class="card card-custom">
				<!--begin::Card header-->
				<div class="card-header card-header-tabs-line nav-tabs-line-3x">
					<!--begin::Toolbar-->
					<div class="card-toolbar">
						<ul class="nav nav-tabs nav-bold nav-tabs-line nav-tabs-line-3x">
							<!--begin::Item-->
							<li class="nav-item mr-3">
								<a class="nav-link" href="./?view=superadmin-instancia-modulo&menu=superadmin-instancias&id_instancia=<?php echo $_REQUEST['id_instancia']; ?>">
									<span class="nav-icon">
										<i class="fab fa-buffer"></i>
									</span>
									<span class="nav-text font-size-lg">Modulos</span>
								</a>
							</li>
							<li class="nav-item mr-3">
								<a class="nav-link active">
									<span class="nav-icon">
										<i class="fas fa-users"></i>
									</span>
									<span class="nav-text font-size-lg">Usuarios</span>
								</a>
							</li>
							<!--end::Item-->
							<!--begin::Item-->
							<li class="nav-item mr-3">
								<a class="nav-link" class="nav-link" href="./?view=superadmin-instancia-notificaciones&menu=superadmin-instancias&id_instancia=<?php echo $_REQUEST['id_instancia']; ?>">
									<span class="nav-icon">
										<i class="flaticon2-bell-5"></i>
									</span>
									<span class="nav-text font-size-lg">Notificaciones</span>
								</a>
							</li>
							<!--end::Item-->
							<!--begin::Item-->
							<li class="nav-item mr-3">
								<a class="nav-link" href="./?view=superadmin-instancia-suscripciones&menu=superadmin-instancias&id_instancia=<?php echo $_REQUEST['id_instancia']; ?>">
									<span class="nav-icon">
										<i class="fas fa-calendar"></i>
									</span>
									<span class="nav-text font-size-lg">Suscripciones</span>
								</a>
							</li>
							<!--end::Item-->
						</ul>
					</div>
					<!--end::Toolbar-->
				</div>
				<!--end::Card header-->
				<!--begin::Card body-->
				<form class="form" id="kt_form">
					<div class="tab-content">
						<!--begin::Tab-->
						<div class="tab-pane show active px-7" role="tabpanel">
							<!--begin::Row-->
							<div class="card-body">
								<!--begin: Datatable-->
								<table class="table table-separate table-hover table-head-custom table-checkable" id="datatable-usuarios-instancia">
									<thead>
										<tr>
											<th>Nombre</th>
											<th>Usuario</th>
											<th>Email</th>
											<th>Estado</th>
											<th>Opciones</th>
										</tr>
									</thead>
								</table>
								<!--end: Datatable-->
							</div>		
							<!--end::Row-->
						</div>
						<!--end::Tab-->
					</div>
				</form>
			</div>
			<!--end::Card-->
		</div>
		<!--end::Container-->
	</div>
	<!-- Modal-->
	<div class="modal fade" id="modal-nuevo-usuario" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal-nuevo-usuario-label" aria-hidden="true">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="modal-nuevo-usuario-label">Agregar usuario</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<i aria-hidden="true" class="ki ki-close"></i>
					</button>
				</div>
				<div class="modal-body">
					<div class="form-group row align-items-center">
						<label class="col-3 col-form-label">Usuarios</label>
						<div class="col-9">
							<div class="radio-inline">
								<label class="radio">
									<input type="radio" value="registrados" v-model="op_nuevo_usuario"/>
									<span></span>
									Registrados
								</label>
								<label class="radio">
									<input type="radio" value="nuevo" v-model="op_nuevo_usuario"/>
									<span></span>
									Nuevo
								</label>
							</div>
						</div>
					</div>				
					<div v-if="op_nuevo_usuario === 'registrados'" class="form-group row">
						<label class="col-3 col-form-label">Registrados</label>
						<div class="col-9">
							<select class="form-control custom-select" id="select_usuarios" v-model="op_usuario" style="width:90%">
								<option v-for="usuario in usuarios" :value="usuario.ID">{{ usuario.ID + ". " + usuario.EMAIL}}</option>
							</select>
						</div>
					</div>
					<div  v-if="op_nuevo_usuario === 'nuevo'">
						<div class="form-group row">
							<label class="col-3 col-form-label">Nombre</label>
							<div class="col-9">
								<div class="input-group">
									<input v-model="usuario_a_agregar.NOMBRE" class="form-control" type="text">
								</div>		
							</div>
						</div>
						<div class="form-group row">
							<label class="col-3 col-form-label">Usuario</label>
							<div class="col-9">
								<div class="input-group">
									<input v-model="usuario_a_agregar.USUARIO" class="form-control" type="text">
								</div>		
							</div>
						</div>
						<div class="form-group row">
							<label class="col-3 col-form-label">Email</label>
							<div class="col-9">
								<div class="input-group">
									<input v-model="usuario_a_agregar.EMAIL" class="form-control"   @keyup="obtener_usuario_by_email" type="text">
								</div>		
							</div>
						</div>
						<div class="form-group row">
							<label class="col-3 col-form-label">Notas</label>
							<div class="col-9">
								<div class="input-group">
									<textarea v-model="usuario_a_agregar.NOTAS" class="form-control" type="text" rows="5"> </textarea>
								</div>		
							</div>
						</div>
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Cancelar</button>
					<button type="button" class="btn btn-primary" v-on:click="guardar_usuario()">
						Guardar
					</button>
				</div>
			</div>
		</div>
	</div>
	<div class="modal fade" id="modal-usuario-permisos" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal-usuario-permisos-label" aria-hidden="true">
		<div class="modal-dialog modal-dialog-centered modal-lg" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="modal-usuario-permisos-label">
						Permisos:
						<span class="text-muted">{{usuario_selected.nombre}}</span>
					</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<i aria-hidden="true" class="ki ki-close"></i>
					</button>
				</div>
				<div class="modal-body">
					<div class="container">
						<div v-for="permiso_m_v in permisos_modulos_vistas" class="row row-cols-1 mb-5">
							<div class="d-flex align-items-center mb-3"> 
								<h6 class="h6 mr-2 mb-0">{{permiso_m_v.NOMBRE_MODULO}}</h6> <small class="mr-3">{{permiso_m_v.ETIQUETA_MODULO}}</small>
								<span class="switch switch-outline switch-icon switch-primary switch-sm">
									<label>
										<input type="checkbox" class="switch-modulo" :checked="permiso_m_v.CHECKED" :modulo="permiso_m_v.ID_MODULO" name="select"/>
										<span></span>
									</label>
								</span>
							</div>
							<div :class="[ !permiso_m_v.CHECKED ? 'd-none':'' ]" class="container" style="margin-left: 30px;">
								<div class="row row-cols-3">
									<div v-for="vista in permiso_m_v.VISTAS" class="row align-items-center">
										<div class="col-3">
											<span class="switch switch-outline switch-icon switch-primary switch-sm">
												<label>
													<input type="checkbox" class="switch-vista" :checked="vista.CHECKED" :modulo="permiso_m_v.ID_MODULO" :vista="vista.ID" name="select"/>
													<span></span>
												</label>
											</span>
										</div>
										<label class="col-9 col-form-label">{{vista.NOMBRE}}</label>
									</div>
								</div>
							</div>
							<div class="separator separator-solid separator-border-3 mt-3"></div>
						</div>
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Cerrar</button>
				</div>
			</div>
		</div>
	</div>
</div>
