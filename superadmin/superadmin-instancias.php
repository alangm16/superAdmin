<!--begin::Page Vendors Styles(used by this page)-->
<link href="assets/plugins/custom/datatables/datatables.bundle.css" rel="stylesheet" type="text/css" />
<div id="vue-app" v-cloak>
<div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
	<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
		<!--begin::Info-->
		<div class="d-flex align-items-center flex-wrap mr-2">
			<h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">Instancias</h5>
			<div class="subheader-separator subheader-separator-ver mt-2 mb-2 ml-5 mr-5 bg-gray-200"></div>
			
			<!-- Buscador -->
			<div class="ml-5" style="width: 245px;">
				<div class="input-group input-group-sm">
					<input v-model="busqueda" @keyup.enter="aplicar_filtros()" type="search" class="form-control" placeholder="Buscar por ID, nombre o título">
					<div class="input-group-append">
						<button @click="aplicar_filtros()" class="btn btn-primary btn-sm" type="button">
							<i class="la la-search"></i>
						</button>
						<button @click="limpiar_busqueda()" class="btn btn-light btn-sm" type="button" title="Limpiar búsqueda">
							<i class="la la-times"></i>
						</button>
					</div>
				</div>
			</div>
			<!-- Filtro por estado -->
			<div class="ml-5" style="width: 180px;">
				<select v-model="filtro_estado" @change="aplicar_filtros()" class="form-control form-control-sm">
					<option value="activo">Activas</option>
					<option value="inactivo">Inactivas</option>
					<option value="todos">Todas</option>
				</select>
			</div>
			
			<!-- Contador de resultados -->
			<span class="text-dark-50 font-weight-bold ml-5">
				{{total_resultados}} resultado{{total_resultados !== 1 ? 's' : ''}}
			</span>
		</div>
		<!--end::Info-->
		<!--begin::Toolbar-->
		<div class="d-flex align-items-center">
			<!--begin::Actions-->
			<a href="#" id="export_excel" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Descargar a excel">
				<i class="fas fa-download"></i>
			</a>
			<a href="#" @click.prevent="abrir_modal_nueva_instancia" class="btn btn-light-primary btn-sm font-weight-bold ml-2">
				Nueva instancia
			</a>
			<!--end::Actions-->
		</div>
		<!--end::Toolbar-->
	</div>
</div>
<div class="d-flex flex-column flex-column-fluid" id="vue-content">
	<!--begin::Entry-->
	<div class="d-flex flex-column-fluid">
		<!--begin::Container-->
		<div class="container-fluid"> 
			<!--begin::Card-->
			<div class="card card-custom">
				<div class="card-header flex-wrap border-0 pt-6 pb-0">
					<div class="card-body">
						<!-- Indicador de carga -->
						<div v-if="cargando" class="text-center py-5">
							<div class="spinner-border text-primary" role="status">
								<span class="sr-only">Cargando...</span>
							</div>
							<p class="mt-3 text-muted">Cargando instancias...</p>
						</div>
						
						<!--begin: Datatable-->
						<table v-show="!cargando" class="table table-separate table-head-custom table-checkable" id="datatable-instancias">
							<thead>
								<tr>
									<th>ID</th>
									<th>Instancia</th>
									<th>Nombre</th>
									<th>Cliente</th>
									<th>Tipo</th>
									<th>Estado</th>
									<th>Login</th>
									<th>Acciones</th>
								</tr>
							</thead>
						</table>
						<!--end: Datatable-->
					</div>			
				</div>
				<!--end::Card-->
			</div>
			<!--end::Container-->
		</div>
		<!--end::Entry-->
	</div>
</div>
<!-- Modal Nueva Instancia -->
<div class="modal fade" id="modal-nueva-instancia" tabindex="-1" role="dialog" aria-labelledby="modalNuevaInstanciaLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalNuevaInstanciaLabel">Crear nueva instancia</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <form @submit.prevent="guardar_nueva_instancia">
          <div class="form-group">
            <label>Cliente</label>
            <div class="input-group">
              <select v-model="nueva_instancia.id_cliente" class="form-control" required>
                <option v-for="c in clientes" :value="c.ID">{{c.NOMBRE}}</option>
              </select>
              <div class="input-group-append">
                <button class="btn btn-light-primary" type="button" @click="mostrar_crear_cliente = !mostrar_crear_cliente">Nuevo</button>
              </div>
            </div>
          </div>
          <div v-if="mostrar_crear_cliente" class="border p-2 mb-2">
            <div class="form-group mb-1">
              <label>Nombre del nuevo cliente</label>
              <input v-model="nuevo_cliente.nombre" type="text" class="form-control form-control-sm" required>
            </div>
            <button type="button" class="btn btn-primary btn-sm" @click="crear_cliente" :disabled="nuevo_cliente.nombre.trim() === '' || creando_cliente">
              <span v-if="creando_cliente" class="spinner-border spinner-border-sm"></span>
              Guardar cliente
            </button>
          </div>
          <div class="form-group">
            <label>Título <span class="text-danger">*</span></label>
            <input v-model="nueva_instancia.titulo" @input="titulo_editado = true" type="text" class="form-control" required>
            <small class="form-text text-muted">Ejemplo sugerido: {{cliente_sugerido_titulo}} Cloud</small>
          </div>
          <div class="form-group">
            <label>Nombre de la instancia <span class="text-danger">*</span></label>
            <input v-model="nueva_instancia.nombre" @input="nombre_editado = true" type="text" class="form-control" required pattern="[a-zA-Z0-9\-]+" title="Solo se permiten letras, números y guiones. No se permiten espacios.">
            <small class="form-text text-muted">Se genera automáticamente desde el título. Solo se permiten letras, números y guiones.</small>
          </div>
          <div class="form-group">
            <label>Tipo</label>
            <select v-model="nueva_instancia.tipo" class="form-control" required>
              <option value="clever">Clever</option>
              <option value="kubotix">Kubotix</option>
            </select>
          </div>
          <div class="form-group" v-if="nueva_instancia.hash">
            <label>HASH generado</label>
            <input type="text" class="form-control" :value="nueva_instancia.hash" disabled>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-light" data-dismiss="modal">Cancelar</button>
            <button type="submit" class="btn btn-primary font-weight-bold" :disabled="guardando_instancia" style="min-width: 120px;">
              <span v-if="guardando_instancia" class="spinner-border spinner-border-sm"></span>
              Guardar instancia
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
</div>