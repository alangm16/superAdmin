<?= $_REQUEST['id_instancia'] ? '<script>var id_instancia = '.$_REQUEST['id_instancia'].'</script>' : '<script>var id_instancia = null </script>'?> 
<link href="assets/plugins/custom/datatables/datatables.bundle.css" rel="stylesheet" type="text/css" />
<div class="d-flex flex-column flex-column-fluid" v-cloak id="vue-content">
	<div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
		<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
			<!--begin::Info-->
			<div class="d-flex align-items-center flex-wrap mr-2">
				<a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
					<i class="far fa-caret-square-left"></i>
				</a>
				<h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">Suscripciones</h5>
				<!--begin::Separator-->
				<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>
				<!--end::Separator-->
				<!--begin::Search Form-->
				<div class="d-flex align-items-center" id="kt_subheader_search">
					<span class="text-dark-50 font-weight-bold" id="kt_subheader_total">Instancia: {{instancia.nombre}}</span>
				</div>
				<!--end::Search Form-->
			</div>
			<!--end::Info-->
			<!--begin::Toolbar-->
			<div class="d-flex align-items-center">
				<!--begin::Actions-->
				<a href="#" id="export_excel" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Descargar a excel">
					<i class="fas fa-download"></i>
				</a>

				<a @click="show_modal_nueva_suscripcion('insertar')" class="btn btn-success btn-hover-success btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Nueva suscripcion">
					<i class="far fa-plus-square"></i>
				</a>
				<!--end::Actions-->
			</div>
			<!--end::Toolbar-->
		</div>
	</div>
<!--begin::Entry-->
	<div class="d-flex flex-column-fluid">
		<!--begin::Container-->
		<div class="container-fluid" v-cloak> 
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
							<!--end::Item-->
							<!--begin::Item-->
							<li class="nav-item mr-3">
								<a class="nav-link" href="./?view=superadmin-instancia-usuario&menu=superadmin-instancias&id_instancia=<?php echo $_REQUEST['id_instancia']; ?>">
									<span class="nav-icon">
										<i class="fas fa-users"></i>
									</span>
									<span class="nav-text font-size-lg">Usuarios</span>
								</a>
							</li>
							<!--end::Item-->
							<!--begin::Item-->
							<li class="nav-item mr-3">
								<a class="nav-link" href="./?view=superadmin-instancia-notificaciones&menu=superadmin-instancias&id_instancia=<?php echo $_REQUEST['id_instancia']; ?>">
									<span class="nav-icon">
										<i class="flaticon2-bell-5"></i>
									</span>
									<span class="nav-text font-size-lg">Notificaciones</span>
								</a>
							</li>
							<!--end::Item-->
							<!--begin::Item-->
							<li class="nav-item mr-3">
								<a class="nav-link active" data-toggle="tab" href="#suscripciones">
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
				<div class="tab-content">
					<!--begin::Tab-->
					<div class="tab-pane show active px-7" id="suscripciones" role="tabpanel">
						<div class="card-body">
							<!--begin: Datatable-->
							<table class="table table-separate table-hover table-head-custom table-checkable" id="datatable-suscripciones">
								<thead>
									<tr>
										<th>ID</th>
										<th>Nombre</th>
										<th>Precio</th>
										<th>Categoria</th>
										<th>Descripción</th>									
										<th>Logo</th>
										<!-- <th></th> -->
									</tr>
								</thead>
							</table>
							<!--end: Datatable-->
						</div>
					</div>
					<!--end::Tab-->			
				</div>
				<!--end::Card-->
			</div>
			<!--end::Container-->
		</div>
		<!--end::Entry-->
	</div>
	<div class="modal fade" id="modal-nueva-suscripcion" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal-nuevo-vista-label" aria-hidden="true">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="modal-nueva-suscripcion-label">Agregar / Editar suscripcion</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<i aria-hidden="true" class="ki ki-close"></i>
					</button>
				</div>
				<div class="modal-body">
				<div class="form-group row">
						<label class="col-3 col-form-label">ID STRIPE: </label>
						<div class="col-9">
							<div class="input-group">
								<input v-model="suscripcion_a_editar.PRICING_ID_STRIPE" class="form-control" type="text">
							</div>							
						</div>
				</div>
					<div class="form-group row">
						<label class="col-3 col-form-label">Nombre del Producto: </label>
						<div class="col-9">
							<div class="input-group">
								<input v-model="suscripcion_a_editar.NOMBRE_PRODUCTO" class="form-control" type="text">
							</div>							
						</div>
					</div>
					<div class="form-group row">
						<label class="col-3 col-form-label">Precio: </label>
						<div class="col-9">
							<div class="input-group">
								<input v-model="suscripcion_a_editar.PRECIO" class="form-control" type="text">
							</div>							
						</div>
					</div>
					<div class="form-group row">
						<label class="col-3 col-form-label">Categoría: </label>
						<div class="col-9">
							<div class="input-group">
								<input v-model="suscripcion_a_editar.CATEGORIA" class="form-control" type="text">
							</div>							
						</div>
					</div>
					<div class="form-group row">
						<label class="col-3 col-form-label">Descripción: </label>
						<div class="col-9">
							<div class="input-group">
								<input v-model="suscripcion_a_editar.DESCRIPCION" class="form-control" type="text">
							</div>							
						</div>
					</div>
					<div class="form-group row">
						<label class="col-3 col-form-label">Logo: </label>
						<div class="col-9">
							<select class="form-control" v-model="suscripcion_a_editar.LOGO">
									<option>---Seleccione su icono---</option>
									<option v-for="logo in logos" :value="logo.CODIGO_LOGO" >{{logo.NOMBRE_LOGO}}</option>
							</select>					
						</div>
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-primary" v-on:click="guardar_suscripcion()">
						Guardar
					</button>
				</div>
			</div>
		</div>
	</div>
</div>