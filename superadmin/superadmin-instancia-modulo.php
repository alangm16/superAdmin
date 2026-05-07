<?php

$id = $_REQUEST["id_instancia"];

$opts = [
    "http" => [
        "method" => "GET",
        "header" => 
            "token: ".$_SESSION["token"]." \r\n" .
            "sesion: ".$_SESSION["sesion"]."\r\n"
    ]
];
$context = stream_context_create($opts);

$reponse = file_get_contents(GLOBAL_APISERVER.'/private/superadmin/instancia/?id='.$id, false, $context);
$INSTANCIA = json_decode($reponse)->data;

$reponse2 = file_get_contents(GLOBAL_APISERVER.'/private/superadmin/modulos/', false, $context);
$MODULOS = json_decode($reponse2)->data;

$reponse3 = file_get_contents(GLOBAL_APISERVER.'/private/superadmin/modulos/byinstancia/array/?instancia='.$id, false, $context);
$MODULOS_DE_INSTANCIA = json_decode($reponse3)->data;

?>
<?= $_REQUEST['id_instancia'] ? '<script>var id_instancia = '.$_REQUEST['id_instancia'].'</script>' : '<script>var id_instancia = null </script>'?>
<div class="d-flex flex-column flex-column-fluid" id="vue-content" v-cloak>
	<div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
		<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
			<!--begin::Details-->
			<div class="d-flex align-items-center flex-wrap mr-2">
				<!--begin::Title-->
				<h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">
					Módulos
				</h5>
				<!--end::Title-->
				<!--begin::Separator-->
				<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>
				<!--end::Separator-->
				<!--begin::Search Form-->
				<div class="d-flex align-items-center" id="kt_subheader_search">
					<span class="text-dark-50 font-weight-bold" id="kt_subheader_total">Instancia: {{instancia.nombre}}</span>
				</div>
				<!--end::Search Form-->
			</div>
			<!--end::Details-->
			<!--begin::Toolbar-->
			<div class="d-flex align-items-center">
				<!--begin::Dropdown-->
				<div class="dropdown dropdown-inline ml-2">
					<!-- <button type="button" class="btn btn-success font-weight-bold btn-sm" data-toggle="tooltip" data-placement="top" data-original-title="Agregar tema" v-on:click="show_modal_nuevo_tema('insertar');">
						<i class="far fa-plus-square"></i>
					</button> -->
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
								<a class="nav-link active">
									<span class="nav-icon">
										<i class="fab fa-buffer"></i>
									</span>
									<span class="nav-text font-size-lg">Modulos</span>
								</a>
							</li>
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
				<div class="card-body">
					<form class="form" id="kt_form">
						<div class="tab-content">
							<!--begin::Tab-->
							<div class="tab-pane show active px-7" role="tabpanel">
								<!--begin::Row-->
								<div class="container">
									<div class="row row-cols-3"> 
									<?php 
                                      // var_dump($MODULOS); 

                                      for ($i=0; $i < count($MODULOS) ; $i++) { 
                                        $checked = "";
                                        if (in_array($MODULOS[$i]->ID, $MODULOS_DE_INSTANCIA)){
                                          $checked = "checked";
                                        }
                                        echo '<div class="custom-control custom-switch" style="margin-bottom: 10px;">';
                                        echo '  <input type="checkbox" class="custom-control-input switch-modulo" data-size="sm" instancia="'.$INSTANCIA->ID.'" modulo="'.$MODULOS[$i]->ID.'" id="switch-'.$MODULOS[$i]->ID.'" '.$checked.'>';
                                        echo '  <label class="custom-control-label" for="switch-'.$MODULOS[$i]->ID.'"> ('.$MODULOS[$i]->ID.'): '.$MODULOS[$i]->NOMBRE.': '.$MODULOS[$i]->ETIQUETA.'<br>'.$MODULOS[$i]->DESCRIPCION.'</label>';
                                        echo '</div>';
                                      }
                                    ?>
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
</div>
