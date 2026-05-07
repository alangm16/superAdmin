<!--begin::Page Vendors Styles(used by this page)-->
<link href="assets/plugins/custom/datatables/datatables.bundle.css" rel="stylesheet" type="text/css" />
<div class="d-flex flex-column flex-column-fluid" v-cloak id="vue-content">
	<div class="subheader py-2 py-lg-4 subheader-solid">
		<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
			<!--begin::Info-->
			<div class="d-flex align-items-center flex-wrap mr-2">
				<h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">Vistas del módulo</h5>
				<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>
				<span id="kt_subheader_total" class="text-dark-50 font-weight-bold">Nombre del módulo: &nbsp;</span> <strong>{{nombre_modulo}}</strong>
				<div class="subheader-separator subheader-separator-ver mt-2 mb-2 ml-5 mr-5 bg-gray-200"></div>
				<span id="kt_subheader_total" class="text-dark-50 font-weight-bold">Id del módulo: &nbsp;</span> <strong>{{id_modulo}}</strong>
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
			<!--end::Info-->
			<!--begin::Toolbar-->
			<div class="d-flex align-items-center">
				<!--begin::Actions-->
				<a href="#" id="export_excel" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Descargar a excel">
					<i class="fas fa-download"></i>
				</a>
				<a @click="show_modal_nueva_vista('insertar')" class="btn btn-primary btn-hover-primary btn-sm mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Nueva vista">
					Nueva vista
				</a>
				<!--end::Actions-->
			</div>
			<!--end::Toolbar-->
		</div>
	</div>
	<!--begin::Entry-->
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
								<a class="nav-link" :href="'./?view=superadmin-modulo&id_modulo=' + id_modulo">
									<span class="nav-icon">
										<i class="far fa-id-card"></i>
									</span>
									<span class="nav-text font-size-lg">Datos Generales</span>
								</a>
							</li>
							<!--end::Item-->
							<!--begin::Item-->
							<li class="nav-item mr-3">
								<a class="nav-link active" data-toggle="tab" href="#tabla_vistas">
									<span class="nav-icon">
										<i class="far fa-eye"></i>
									</span>
									<span class="nav-text font-size-lg">Vistas</span>
								</a>
							</li>
							<!--end::Item-->
							<!--begin::Item-->
							<li class="nav-item mr-3">
								<a class="nav-link" :href="'./?view=superadmin-modulo-instancias&id_modulo=' + id_modulo">
									<span class="nav-icon">
										<i class="far fa-user"></i>
									</span>
									<span class="nav-text font-size-lg">Instancias</span>
								</a>
							</li>
							<!--end::Item-->
						</ul>
						<!-- <div id="searchContainer">
							<input type="search" id="customSearch" placeholder="Buscar aquí">
						</div> -->
					</div>
					<!--end::Toolbar-->
				</div>
				<!--end::Card header-->
				<form class="form" id="kt_form">
					<div class="tab-content">
						<!--begin::Tab-->
						<div class="tab-pane show active px-7" id="curso_datos_generales" role="tabpanel">
							<!--begin::Row-->
							<div class="card-body">
								<!--begin: Datatable-->
								<table class="table table-separate table-hover table-head-custom table-checkable" id="datatable-vistas">
									<thead>
										<tr>
											<th>ID</th>
											<th>Nombre</th>
											<th>Script</th>
											<th>Orden</th>
											<th>Tipo</th>
											<th>Agrupador</th>
											<th>Nivel</th>
											<th>Left Nav</th>
											<th>Archivado</th>
											<th>Ajustes</th>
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
			<!--end::Container-->
		</div>
		<!--end::Entry-->
	</div>
	<!-- Modal-->
	<div class="modal fade" id="modal-nueva-vista" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal-nuevo-vista-label" aria-hidden="true">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="modal-nueva-vista-label">Agregar / Editar vista</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<i aria-hidden="true" class="ki ki-close"></i>
					</button>
				</div>
				<div class="modal-body">
					<div class="form-group row">
						<label class="col-3 col-form-label">Nombre: </label>
						<div class="col-9">
							<div class="input-group">
								<input v-model="vista_a_editar.NOMBRE" class="form-control" type="text">
							</div>							
						</div>
					</div>
					<div class="form-group row">
						<label class="col-3 col-form-label">Script: </label>
						<div class="col-9">
							<div class="input-group">
								<input v-model="vista_a_editar.SCRIPT" class="form-control" type="text">
							</div>							
						</div>
					</div>
					<div class="form-group row">
						<label class="col-3 col-form-label">Orden: </label>
						<div class="col-9">
							<div class="input-group">
								<input v-model="vista_a_editar.ORDEN" class="form-control" type="text">
							</div>							
						</div>
					</div>
					<div class="form-group row">
						<label class="col-3 col-form-label">Tipo: </label>
						<div class="col-9">
							<div class="input-group">
								<select class="form-control" v-model="vista_a_editar.TIPO">
									<option value="S">Vista única</option>
									<option value="A">Vista agrupada</option>
								</select>
							</div>							
						</div>
					</div>
					<div class="form-group row">
						<label class="col-3 col-form-label">Agrupador: </label>
						<div class="col-9">
							<div class="input-group">
								<input v-model="vista_a_editar.ID_TOP_GROUP" class="form-control" type="text">
							</div>							
						</div>
					</div>
					<div class="form-group row">
						<label class="col-3 col-form-label">Nivel: </label>
						<div class="col-9">
							<div class="input-group">
								<select class="form-control" v-model="vista_a_editar.NIVEL">
									<option value="1">Se muestra en topnav</option>
									<option value="2">No se muestra en topnav</option>
								</select>
							</div>							
						</div>
					</div>
					<div class="form-group row">
						<label class="col-3 col-form-label">Leftnav on: </label>
						<div class="col-9">
							<div class="input-group">
								<select class="form-control" v-model="vista_a_editar.LEFTNAV_ON">
									<option value="0">No sale en leftnav</option>
									<option value="1">Si sale en leftnav</option>
								</select>
							</div>							
						</div>
					</div>
					<div class="form-group row">
						<label class="col-3 col-form-label">Archivado: </label>
						<div class="col-9">
							<div class="input-group">
								<select class="form-control" v-model="vista_a_editar.ARCHIVADO">
									<option value="0">Visible</option>
									<option value="1">Archivado</option>
								</select>
							</div>							
						</div>
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-primary" v-on:click="guardar_vista()">
						Guardar
					</button>
				</div>
			</div>
		</div>
	</div>
</div>
<?= $_REQUEST['id_modulo'] ? '<script>var id_modulo = '.$_REQUEST['id_modulo'].'</script>' : '<script>var id_modulo = null </script>'?> 