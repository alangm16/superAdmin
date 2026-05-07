<?= $_REQUEST['id'] ? '<script>var id_website = '.$_REQUEST['id'].'</script>' : '<script>var id_website = null </script>'?>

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
					Configura las secciones dinámicas de un website
				</h5>
				<!--end::Title-->
				<!--begin::Separator-->
				<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>
				<!--end::Separator-->
				<!--begin::Search Form-->
				<div class="d-flex align-items-center" id="kt_subheader_search">
					<!-- <span v-if="!vistaNuevo" class="text-dark-50 font-weight-bold" id="kt_subheader_total">{{nombre}}</span> -->
				</div>
				<!--end::Search Form-->
			</div>
			<!--end::Details-->
			<!--begin::Toolbar-->
			<div class="d-flex align-items-center">
				<button type="button" class="btn btn-success btn-sm"  v-on:click="show_modal_seccion('insertar',0);">
					<i class="ki ki-plus icon-sm"></i> Nuevo
				</button>
				<!--begin::Dropdown-->
				<!-- <div v-if="vistaNuevo" class="dropdown dropdown-inline ml-2">
					<button type="button" class="btn btn-success font-weight-bold btn-sm" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
						<i class="fas fa-save"></i>
					</button>
					<div class="dropdown-menu dropdown-menu-sm">
						<ul class="navi">
							<li class="navi-item">
								<a href="#" @click="guardar_curso(2)" class="navi-link">
									<span class="navi-icon">
										<i class="flaticon2-medical-records"></i>
									</span>
									<span class="navi-text">Guardar y agregar nuevo</span>
								</a>
							</li>
							<li class="navi-item">
								<a href="#" @click="guardar_curso(3)" class="navi-link">
									<span class="navi-icon">
										<i class="flaticon2-hourglass-1"></i>
									</span>
									<span class="navi-text">Guardar y salir</span>
								</a>
							</li>
						</ul>
					</div>
				</div> -->
				<!--end::Dropdown-->
				<!--begin::Dropdown-->
				<!-- <div v-else class="dropdown dropdown-inline ml-2">
					<button type="button" class="btn btn-success font-weight-bold btn-sm" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
						<i class="fas fa-save"></i>
					</button>
					<div class="dropdown-menu dropdown-menu-sm">
						<ul class="navi">
							<li class="navi-item">
								<a href="#" @click="editar_curso(1)" class="navi-link">
									<span class="navi-icon">
										<i class="flaticon2-writing"></i>
									</span>
									<span class="navi-text">Actualizar y seguir</span>
								</a>
							</li>
							<li class="navi-item">
								<a href="#" @click="editar_curso(2)" class="navi-link">
									<span class="navi-icon">
										<i class="flaticon2-medical-records"></i>
									</span>
									<span class="navi-text">Actualizar y agregar nuevo</span>
								</a>
							</li>
							<li class="navi-item">
								<a href="#" @click="editar_curso(3)" class="navi-link">
									<span class="navi-icon">
										<i class="flaticon2-hourglass-1"></i>
									</span>
									<span class="navi-text">Actualizar y salir</span>
								</a>
							</li>
						</ul>
					</div>
				</div> -->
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
						<ul class="nav nav-tabs nav-bold nav-tabs-line nav-tabs-line-3x" id="myTab">
							<!--begin::Item-->
							<li class="nav-item mr-3" v-for="(seccion, key, i) in secciones">
								<a class="nav-link" :class="{ 'active': i === 0 }" data-toggle="tab"   :href="'#tab_' + key">
									<span class="nav-text font-size-lg">{{key}}</span>
								</a>
							</li>

							<!--end::Item-->
						</ul>
					</div>
					<!--end::Toolbar-->
				</div>
				<!--end::Card header-->
				<!--begin::Card body-->
				<div class="card-body">
					<form class="form" id="kt_form">
						<div class="tab-content">
							<!--begin::Tab-->
							<div class="tab-pane fade show px-7" :class="{ 'active': i === 0 }" :id="'tab_' + key" role="tabpanel" v-for="(seccion, key, i) in secciones">
								<!--begin::Row-->
								<div class="accordion accordion-toggle-arrow" :id='"accordion_"+key'>
								    <div class="card" v-for="(agrupacion, index) in seccion">
								        <div class="card-header">
								            <div class="card-title" data-toggle="collapse" :data-target='"#collapse_" + index' >
								                {{ index }} - {{ agrupacion[0].TITULO_AGRUPACION }}
								            </div>
								        </div>
								        <div :id='"collapse_" + index'  class="collapse" :data-parent='"#accordion_" + key'>
								            <div class="card-body">
								                <div class="d-flex py-5" v-for="(registro, i) in agrupacion" style="border-bottom: 1px solid #ececec; margin: 10px;">
													<!--begin::Info-->
													<div class="d-flex flex-column flex-row-fluid">
														<!--begin::Info-->
														<div class="d-flex align-items-center flex-wrap">
															<a href="#" class="text-dark-75 text-hover-primary mb-1 font-size-lg font-weight-bolder pr-6">{{ registro.NOMBRE }}</a>
															<span class="text-muted font-weight-normal flex-grow-1 font-size-sm">
																{{ registro.KEY }} ({{ registro.TIPO }})
															</span>
															<span class="text-muted font-weight-normal font-size-sm">
																<a  class="btn btn-icon btn-light btn-hover-primary btn-sm mx-1" data-toggle="tooltip" data-placement="top" data-original-title="Editar" v-on:click="show_modal_seccion('editar', registro.ID);">
																	<i class="flaticon2-pen text-primary"></i>
																</a>
															</span>
															<span class="text-muted font-weight-normal font-size-sm">
																<a  class="btn btn-icon btn-light btn-hover-primary btn-sm mx-1" data-toggle="tooltip" data-placement="top" data-original-title="Copiar" v-on:click="show_modal_seccion('copiar', registro.ID);">
																	<i class="flaticon2-copy text-primary"></i>
																</a>
															</span>
															<span class="text-muted font-weight-normal font-size-sm">
																<a  class="btn btn-icon btn-light btn-hover-primary btn-sm mx-1" data-toggle="tooltip" data-placement="top" data-original-title="Mover arriba" v-on:click="mover_seccion('arriba', registro.ID);">
																	<i class="flaticon2-up text-default"></i>
																</a>
															</span>
															<span class="text-muted font-weight-normal font-size-sm">
																<a  class="btn btn-icon btn-light btn-hover-primary btn-sm mx-1" data-toggle="tooltip" data-placement="top" data-original-title="Mover abajo" v-on:click="mover_seccion('abajo', registro.ID);">
																	<i class="flaticon2-down text-default"></i>
																</a>
															</span>
														</div>
														<span v-if="registro.TIPO=='imagen'" class="text-dark-75 font-size-sm font-weight-normal pt-1">
															<code>&lt;?php echo  $global_public_repo . '/' . $SECCIONES["{{key}}"]["{{registro.KEY}}"][$INDEX]; ?&gt;</code>
														</span>
														<span v-else-if="registro.TIPO=='link'" class="text-dark-75 font-size-sm font-weight-normal pt-1">
															<code>&lt;?php echo json_decode($SECCIONES["{{key}}"]["{{registro.KEY}}"][0], true)["link"]; ?&gt;</code>
															<br>
															<code>&lt;?php echo json_decode($SECCIONES["{{key}}"]["{{registro.KEY}}"][0], true)["texto"]; ?&gt;</code>
														</span>
														<span v-else class="text-dark-75 font-size-sm font-weight-normal pt-1">
															<code>&lt;?php echo $SECCIONES["{{key}}"]["{{registro.KEY}}"][$INDEX]; ?&gt;</code>
														</span>
														<!--end::Info-->
													</div>
													<!--end::Info-->
												</div>
												<div class="d-flex py-5" style="float: right;">
													<button type="button" class="btn btn-success btn-sm" v-on:click="show_modal_seccion('insertar',0, key, index, agrupacion[0].TITULO_AGRUPACION);">
														<i class="ki ki-plus icon-sm"></i> Nuevo
													</button>
												</div>
								            </div>
								        </div>
								    </div>
								</div>
								<!--end::Row-->
							</div>
							<!--end::Tab-->
						</div>
					</form>
				</div>
				<!--begin::Card body-->
			</div>
			<!--end::Card-->
		</div>
		<!--end::Container-->
	</div>

	<div class="modal fade" id="modal-seccion" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal-seccion-label" aria-hidden="true">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="modal-seccion-label">Agregar / Editar sección de website</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<i aria-hidden="true" class="ki ki-close"></i>
					</button>
				</div>
				<div class="modal-body">
					<div class="form-group row">
						<label class="col-3 col-form-label">Página: </label>
						<div class="col-9">
							<div class="input-group">
								<input v-model="seccion.PAGINA" class="form-control" type="text">
							</div>							
						</div>
					</div>
					<div class="form-group row">
						<label class="col-3 col-form-label">Título de agrupador: </label>
						<div class="col-9">
							<div class="input-group">
								<input v-model="seccion.TITULO_AGRUPACION"  class="form-control" type="text">
							</div>							
						</div>
					</div>
					<div class="form-group row">
						<label class="col-3 col-form-label">Agrupador: </label>
						<div class="col-9">
							<div class="input-group">
								<input v-model="seccion.AGRUPACION" class="form-control" type="text">
							</div>							
						</div>
					</div>
					<div class="form-group row">
						<label class="col-3 col-form-label">Nombre de sección: </label>
						<div class="col-9">
							<div class="input-group">
								<input v-model="seccion.NOMBRE" class="form-control" type="text">
							</div>							
						</div>
					</div>
					<div class="form-group row">
						<label class="col-3 col-form-label">Key: </label>
						<div class="col-9">
							<div class="input-group">
								<input v-model="seccion.KEY" class="form-control" type="text">
							</div>							
						</div>
					</div>
					<div class="form-group row">
						<label class="col-3 col-form-label">Tipo: </label>
						<div class="col-9">
							<div class="input-group">
								<select v-model="seccion.ID_TIPO" class="form-control">
								 	<option selected disabled>-- selecciona una opcion --</option>
									<option v-for="tipo in catalogo_tipos" v-bind:value="tipo.ID">{{tipo.TIPO}}</option>
								</select>
							</div>							
						</div>
					</div>
					
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-primary" v-on:click="guardar_seccion()">
						Guardar
					</button>
				</div>
			</div>
		</div>
	</div>

</div>


