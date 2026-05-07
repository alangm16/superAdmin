<!--begin::Page Vendors Styles(used by this page)-->
<link href="assets/plugins/custom/datatables/datatables.bundle.css" rel="stylesheet" type="text/css" />
<div class="d-flex flex-column flex-column-fluid" v-cloak id="vue-content">
	<div class="subheader py-2 py-lg-4 subheader-solid">
		<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
			<!--begin::Info-->
			<div class="d-flex align-items-center flex-wrap mr-2">
				<a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
					<i class="far fa-caret-square-left"></i>
				</a>
				<h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">Websites</h5>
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
					Nuevo website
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
				
				<!--end::Card header-->
				<form class="form" id="kt_form">
					<div class="tab-content">
						<!--begin::Tab-->
						<div class="tab-pane show active px-7" id="curso_datos_generales" role="tabpanel">
							<!--begin::Row-->
							<div class="card-body">
								<!--begin: Datatable-->
								<table class="table table-separate table-hover table-head-custom table-checkable" id="datatable-websites">
									<thead>
										<tr>
											<th>ID</th>
											<th>DOMINIO</th>
											<th>SIIIO</th>
											<th>INSTANCIA</th>
											<th>AJUSTES</th>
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
						<label class="col-3 col-form-label">Sitio: </label>
						<div class="col-9">
							<div class="input-group">
								<input v-model="vista_a_editar.NOMBRE" class="form-control" type="text">
							</div>							
						</div>
					</div>
					<div class="form-group row">
						<label class="col-3 col-form-label">Instancia: </label>
						<div class="col-9">
						<select class="form-control custom-select" id="select_usuarios" v-model="vista_a_editar.ID_INSTANCIA" >
								<option value="" >Seleccione una instancia</option>
								<option v-for="ins in instancias" :value=ins.ID >{{ins.NOMBRE}}</option>
						</select>						
						</div>
					</div>
					<div class="form-group row">
						<label class="col-3 col-form-label">Dominio: </label>
						<div class="col-9">
							<div class="input-group">
								<input v-model="vista_a_editar.DOMINIO" class="form-control" type="text">
							</div>							
						</div>
					</div>
					
					<div class="form-group row">
						<label class="col-3 col-form-label">Email: </label>
						<div class="col-9">
							<div class="input-group">
								<input v-model="vista_a_editar.EMAILS" class="form-control" type="text">
							</div>							
						</div>
					</div>
					<div class="form-group row">
						<label class="col-3 col-form-label">Link home: </label>
						<div class="col-9">
							<div class="input-group">
								<input v-model="vista_a_editar.LINK_HOME" class="form-control" type="text">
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