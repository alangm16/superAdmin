<!-- INICIA: Subheader de la vista -->
<div id="vue-app-subheader" class="subheader py-2 py-lg-4 subheader-solid" v-cloak>
	<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
		<div class="d-flex align-items-center flex-wrap mr-2">
			<h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">Dashboard</h5>
			<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-2 bg-gray-200"></div>
			<div class="d-flex align-items-center">
				<div class="ml-5" style="width: 245px;">
					<div class="input-group input-group-sm">
						<select v-model="filtro_periodo" @change="cargar_datos()" class="form-control">
							<option value="7">Últimos 7 días</option>
							<option value="30">Últimos 30 días</option>
							<option value="90">Últimos 90 días</option>
						</select>
					</div>
				</div>
				<a @click="cargar_datos()" class="btn btn-primary btn-sm font-weight-bold ml-3" data-toggle="tooltip" data-placement="top" data-original-title="Actualizar datos del dashboard"> 
                    <i class="fas fa-sync-alt mr-2"></i>Actualizar 
                </a>
			</div>
			<span class="text-dark-50 font-weight-bold ml-5">
                {{estadisticas.total_instancias}} instancias activas
            </span>
		</div>
		<div class="d-flex align-items-center">
			<a @click="exportar_datos()" class="btn btn-light-primary btn-sm font-weight-bold px-4" data-toggle="tooltip" data-placement="top" data-original-title="Exportar datos del dashboard"> 
                <i class="fas fa-download mr-2"></i>Exportar 
            </a>
		</div>
	</div>
</div>
<!-- FIN: Subheader de la vista -->

<!-- INICIA: Cuerpo de la vista -->
<div id="vue-app" class="content d-flex flex-column flex-column-fluid" style="padding: 0px; position: relative; top: 5px;">
	<div class="d-flex flex-column-fluid">
		<div id="clevercloud-loading">
			<img src="assets/images/clevercloud-loader.gif">
		</div>
		<div class="container-fluid" v-cloak>
			
			<!-- INICIA: Cards de estadísticas generales -->
			<div class="row mb-1">
				<div class="col-lg-2 col-md-4 col-sm-6 mb-1">
					<div class="card card-custom">
						<div class="card-body">
							<div class="d-flex align-items-center">
								<div class="flex-grow-1">
									<h3 class="text-primary font-weight-bold mb-0">{{estadisticas.total_instancias}}</h3>
									<p class="text-muted mb-0">Instancias</p>
								</div>
								<div class="ml-3">
									<i class="fas fa-server text-primary fa-2x"></i>
								</div>
							</div>
						</div>
					</div>
				</div>
				
				<div class="col-lg-2 col-md-4 col-sm-6 mb-1">
					<div class="card card-custom">
						<div class="card-body">
							<div class="d-flex align-items-center">
								<div class="flex-grow-1">
									<h3 class="text-primary font-weight-bold mb-0">{{estadisticas.total_usuarios}}</h3>
									<p class="text-muted mb-0">Usuarios</p>
								</div>
								<div class="ml-3">
									<i class="fas fa-users text-primary fa-2x"></i>
								</div>
							</div>
						</div>
					</div>
				</div>
				
				<div class="col-lg-2 col-md-4 col-sm-6 mb-1">
					<div class="card card-custom">
						<div class="card-body">
							<div class="d-flex align-items-center">
								<div class="flex-grow-1">
									<h3 class="text-primary font-weight-bold mb-0">{{estadisticas.total_sesiones}}</h3>
									<p class="text-muted mb-0">Total sesiones</p>
								</div>
								<div class="ml-3">
									<i class="fas fa-sign-in-alt text-primary fa-2x"></i>
								</div>
							</div>
						</div>
					</div>
				</div>
				
				<div class="col-lg-2 col-md-4 col-sm-6 mb-1">
					<div class="card card-custom">
						<div class="card-body">
							<div class="d-flex align-items-center">
								<div class="flex-grow-1">
									<h3 class="text-primary font-weight-bold mb-0">{{estadisticas.total_modulos}}</h3>
									<p class="text-muted mb-0">Módulos activos</p>
								</div>
								<div class="ml-3">
									<i class="fas fa-cubes text-primary fa-2x"></i>
								</div>
							</div>
						</div>
					</div>
				</div>
				
				<div class="col-lg-2 col-md-4 col-sm-6 mb-1">
					<div class="card card-custom">
						<div class="card-body">
							<div class="d-flex align-items-center">
								<div class="flex-grow-1">
									<h3 class="text-primary font-weight-bold mb-0">{{estadisticas.total_vistas}}</h3>
									<p class="text-muted mb-0">Vistas activas</p>
								</div>
								<div class="ml-3">
									<i class="fas fa-eye text-primary fa-2x"></i>
								</div>
							</div>
						</div>
					</div>
				</div>
				
				<div class="col-lg-2 col-md-4 col-sm-6 mb-1">
					<div class="card card-custom">
						<div class="card-body">
							<div class="d-flex align-items-center">
								<div class="flex-grow-1">
									<h3 class="text-primary font-weight-bold mb-0">{{estadisticas.total_visitas}}</h3>
									<p class="text-muted mb-0">Total visitas</p>
								</div>
								<div class="ml-3">
									<i class="fas fa-chart-line text-primary fa-2x"></i>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<!-- FIN: Cards de estadísticas generales -->
			
			<!-- INICIA: Gráfica de sesiones y vistas -->
			<div class="row mb-5">
				<div class="col-12">
					<div class="card card-custom">
						<div class="card-header flex-wrap border-0 pt-6">
							<div class="card-title">
								<h3 class="card-label">Sesiones iniciadas y vistas en los últimos {{filtro_periodo}} días</h3>
							</div>
						</div>
						<div class="card-body">
							<div id="chart-sesiones-30-dias" style="min-height: 400px; height: 400px;"></div>
						</div>
					</div>
				</div>
			</div>
			<!-- FIN: Gráfica de sesiones y vistas -->
			
			<!-- INICIA: Gráficas principales -->
			<!-- INICIA: Top 20 instancias con más sesiones -->
			<div class="row mb-5">
				<div class="col-lg-6">
					<div class="card card-custom">
						<div class="card-header flex-wrap border-0 pt-6">
							<div class="card-title">
								<h3 class="card-label">Top 20 instancias con más sesiones (últimos {{filtro_periodo}} días)</h3>
							</div>
						</div>
						<div class="card-body">
							<div class="table-responsive">
								<table class="table table-separate table-head-custom table-checkable">
									<thead>
										<tr>
											<th>#</th>
											<th>Instancia</th>
											<th>Estado</th>
											<th>Sesiones</th>
											<th>Acciones</th>
										</tr>
									</thead>
									<tbody>
										<template v-for="(instancia, index) in top_instancias_sesiones">
											<tr>
												<td>
													<span class="font-weight-bold text-primary">{{index + 1}}</span>
												</td>
												<td>
													<div class="d-flex align-items-center">
														<div class="flex-grow-1">
															<div class="text-dark-75 font-weight-bolder font-size-lg mb-0">
																<a :href="'./?new_token=' + instancia.HASH" 
																   target="_blank"
																   class="text-hover-primary cursor-pointer"
																   style="text-decoration: none; transition: color 0.3s ease;">
																	{{instancia.TITULO}}
																</a>
															</div>
															<div class="text-muted font-size-sm">{{instancia.NOMBRE}}</div>
														</div>
													</div>
												</td>
												<td>
													<span v-if="instancia.ACTIVO == 1" class="label label-lg label-light-success label-inline">
														Activa
													</span>
													<span v-else class="label label-lg label-light-danger label-inline">
														Inactiva
													</span>
												</td>
												<td>
													<span class="label label-lg label-light-primary label-inline">{{instancia.total_sesiones}}</span>
												</td>
												<td>
													<a :href="'./?view=superadmin-instancia-perfil&id_instancia=' + instancia.ID + '&tab=estadisticas'" 
													   class="btn btn-sm btn-light-primary"
													   target="_blank"
													   data-toggle="tooltip" 
													   data-placement="top" 
													   title="Ver estadísticas de la instancia">
														<i class="fas fa-chart-bar"></i>
													</a>
												</td>
											</tr>
										</template>
									</tbody>
								</table>
							</div>
						</div>
					</div>
				</div>
				
				<!-- Top 20 usuarios con más sesiones -->
				<div class="col-lg-6">
					<div class="card card-custom">
						<div class="card-header flex-wrap border-0 pt-6">
							<div class="card-title">
								<h3 class="card-label">Top 20 usuarios con más sesiones (últimos {{filtro_periodo}} días)</h3>
							</div>
						</div>
						<div class="card-body">
							<div class="table-responsive">
								<table class="table table-separate table-head-custom table-checkable">
									<thead>
										<tr>
											<th>#</th>
											<th>Usuario</th>
											<th>Sesiones</th>
											<th>Última actividad</th>
										</tr>
									</thead>
									<tbody>
										<template v-for="(usuario, index) in top_usuarios">
											<tr>
												<td>
													<span class="font-weight-bold text-primary">{{index + 1}}</span>
												</td>
												<td>
													<div class="d-flex align-items-center">
														<div class="flex-grow-1">
															<div class="text-dark-75 font-weight-bolder font-size-lg mb-0">{{usuario.NOMBRE}}</div>
															<div class="text-muted font-size-sm">{{usuario.EMAIL}}</div>
														</div>
														<div class="ml-2">
															<span class="badge badge-primary" 
																  data-toggle="tooltip" 
																  data-placement="top" 
																  :title="usuario.instancias">
																<i class="fas fa-building"></i>
															</span>
														</div>
													</div>
												</td>
												<td>
													<span class="label label-lg label-light-primary label-inline">{{usuario.total_sesiones}}</span>
												</td>
												<td>
													<span class="text-muted font-size-sm">{{formatear_fecha(usuario.ultima_actividad)}}</span>
												</td>
											</tr>
										</template>
									</tbody>
								</table>
							</div>
						</div>
					</div>
				</div>
			</div>
			<!-- FIN: Top 20 instancias y usuarios -->
			
			<!-- INICIA: Top 20 módulos y vistas -->
			<div class="row mb-5">
				<!-- Top 20 módulos con más visitas -->
				<div class="col-lg-6">
					<div class="card card-custom">
						<div class="card-header flex-wrap border-0 pt-6">
							<div class="card-title">
								<h3 class="card-label">Top 20 módulos con más visitas (últimos {{filtro_periodo}} días)</h3>
							</div>
						</div>
						<div class="card-body">
							<div class="table-responsive">
								<table class="table table-separate table-head-custom table-checkable">
									<thead>
										<tr>
											<th>#</th>
											<th>Módulo</th>
											<th>Instancias</th>
											<th>%</th>
										</tr>
									</thead>
									<tbody>
										<template v-for="(modulo, index) in top_modulos">
											<tr>
												<td>
													<span class="font-weight-bold text-primary">{{index + 1}}</span>
												</td>
												<td>
													<div class="d-flex align-items-center">
														<div class="flex-grow-1">
															<div class="text-dark-75 font-weight-bolder font-size-lg mb-0">{{modulo.NOMBRE}}</div>
															<div class="text-muted font-size-sm">{{modulo.DESCRIPCION}}</div>
														</div>
													</div>
												</td>
												<td>
													<span class="label label-lg label-light-primary label-inline">{{modulo.total_instancias}}</span>
												</td>
												<td>
													<div class="d-flex align-items-center">
														<div class="progress progress-xs w-100 mr-2">
															<div class="progress-bar bg-primary" :style="{width: calcular_porcentaje_modulos(modulo.total_instancias) + '%'}"></div>
														</div>
														<span class="text-muted font-size-sm">{{calcular_porcentaje_modulos(modulo.total_instancias)}}%</span>
													</div>
												</td>
											</tr>
										</template>
									</tbody>
								</table>
							</div>
						</div>
					</div>
				</div>
				
				<!-- Top 20 vistas con más visitas -->
				<div class="col-lg-6">
					<div class="card card-custom">
						<div class="card-header flex-wrap border-0 pt-6">
							<div class="card-title">
								<h3 class="card-label">Top 20 vistas con más visitas (últimos {{filtro_periodo}} días)</h3>
							</div>
						</div>
						<div class="card-body">
							<div class="table-responsive">
								<table class="table table-separate table-head-custom table-checkable">
									<thead>
										<tr>
											<th>#</th>
											<th>Vista</th>
											<th>Módulo</th>
											<th>Visitas</th>
											<th>%</th>
										</tr>
									</thead>
									<tbody>
										<template v-for="(vista, index) in top_vistas">
											<tr>
												<td>
													<span class="font-weight-bold text-primary">{{index + 1}}</span>
												</td>
												<td>
													<div class="d-flex align-items-center">
														<div class="flex-grow-1">
															<div class="text-dark-75 font-weight-bolder font-size-lg mb-0">{{vista.NOMBRE}}</div>
															<div class="text-muted font-size-sm">{{vista.SCRIPT}}</div>
														</div>
													</div>
												</td>
												<td>
													<span class="label label-lg label-light-primary label-inline">{{vista.modulo_nombre}}</span>
												</td>
												<td>
													<span class="label label-lg label-light-primary label-inline">{{vista.total_visitas}}</span>
												</td>
												<td>
													<div class="d-flex align-items-center">
														<div class="progress progress-xs w-100 mr-2">
															<div class="progress-bar bg-primary" :style="{width: calcular_porcentaje(vista.total_visitas) + '%'}"></div>
														</div>
														<span class="text-muted font-size-sm">{{calcular_porcentaje(vista.total_visitas)}}%</span>
													</div>
												</td>
											</tr>
										</template>
									</tbody>
								</table>
							</div>
						</div>
					</div>
				</div>
			</div>
			<!-- FIN: Top 20 módulos y vistas -->
			
		</div>
	</div>
</div>
<!-- FIN: Cuerpo de la vista --> 