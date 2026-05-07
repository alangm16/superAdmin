<!--begin::Page Vendors Styles(used by this page)-->
<link href="assets/plugins/custom/datatables/datatables.bundle.css" rel="stylesheet" type="text/css" />
<div class="d-flex flex-column flex-column-fluid" v-cloak id="vue-content">
	<div class="subheader py-2 py-lg-4 subheader-solid">
		<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
			<!--begin::Info-->
			<div class="d-flex align-items-center flex-wrap mr-2">
				<h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">Instancias del cliente</h5>
				<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>
				<div id="kt_subheader_search" class="d-flex align-items-center">
					<span id="kt_subheader_total" class="text-dark-50 font-weight-bold">Cliente: {{nombre_cliente}}</span>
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
			<!--end::Info-->
			<!--begin::Toolbar-->
			<div class="d-flex align-items-center">
				<!--begin::Actions-->
				<a href="#" id="export_excel" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Descargar a excel">
					<i class="fas fa-download"></i>
				</a>
				<a @click="show_modal_nueva_instancia('insertar')" class="btn btn-primary btn-hover-primary btn-sm mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Nueva instancia">
					Nueva instancia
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
								<a class="nav-link" :href="'./?view=superadmin-cliente&menu=superadmin-cliente&id_cliente=' + id_cliente">
									<span class="nav-icon">
										<i class="far fa-id-card"></i>
									</span>
									<span class="nav-text font-size-lg">Datos Generales</span>
								</a>
							</li>
							<!--end::Item-->
							<!--begin::Item-->
							<li class="nav-item mr-3">
								<a class="nav-link active" data-toggle="tab" href="#tabla_instancias">
									<span class="nav-icon">
										<i class="far fa-list-alt"></i>
									</span>
									<span class="nav-text font-size-lg">Instancias</span>
								</a>
							</li>
							<!--end::Item-->
						</ul>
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
								<table class="table table-separate table-hover table-head-custom table-checkable" id="datatable-instancias">
									<thead>
										<tr>
											<th>ID</th>
											<th>Nombre</th>
											<th>HASH</th>
											<th>Titulo</th>
											<th>Tipo</th>
											<th>Estado</th>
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
	<div class="modal fade" id="modal-nueva-instancia" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal-nuevo-instancia-label" aria-hidden="true">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="modal-nueva-instancia-label">Agregar / Editar instancia</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<i aria-hidden="true" class="ki ki-close"></i>
					</button>
				</div>
				<div class="modal-body">
					<div class="form-group row">
						<label class="col-3 col-form-label">Nombre: </label>
						<div class="col-9">
							<div class="input-group">
								<input v-model="instancia_a_editar.NOMBRE" class="form-control" type="text" placeholder="Ingresa el nombre para el archivo">
							</div>							
						</div>
					</div>
					<div class="form-group row">
						<label class="col-3 col-form-label">Titulo: </label>
						<div class="col-9">
							<div class="input-group">
								<input v-model="instancia_a_editar.TITULO" class="form-control" type="text" placeholder="Ingresa el título para el dominio" >
							</div>							
						</div>
					</div>
					<div class="form-group row">
						<label class="col-3 col-form-label">Hash: </label>
						<div class="col-9">
							<div class="input-group">
								<input v-model="instancia_a_editar.HASH" disabled placeholder="Generado automáticamente" class="form-control" type="text">
							</div>							
						</div>
					</div>
					<div class="form-group row">
						<label class="col-3 col-form-label">Tipo: </label>
						<div class="col-9">
							<div class="input-group">
								<select id="selectTipo" v-model="instancia_a_editar.TIPO"  class="form-control">
									<option value="kubotix" selected="selected">Kubotix</option>
									<option value="clever">Clever</option>						
								</select>
							</div>							
						</div>
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-primary" v-on:click="guardar_instancia()">
						Guardar
					</button>
				</div>
			</div>
		</div>
	</div>
</div>
<?= $_REQUEST['id_cliente'] ? '<script>var id_cliente = '.$_REQUEST['id_cliente'].'</script>' : '<script>var id_cliente = null </script>'?> 