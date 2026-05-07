<div class="d-flex flex-column-fluid" style="margin-top: -40px;" id="vue-content">
    <!--begin::Container-->
    <div class="container-fluid">
        <!--begin::Profile 2-->
        <div class="d-flex flex-row">
            <!--begin::Aside--> 
            <div class="flex-row-auto offcanvas-mobile w-300px w-xl-350px" id="kt_profile_aside">
                <!--begin::Card-->
                <div class="card card-custom" style="height: 680px; overflow: overlay;">
                    <!--begin::Body-->
                    <div class="card-body pt-10">
                        
                    <div class="btn-group-vertical" role="group" aria-label="Vertical button group" style="width: 100%;">
                        <?php 

                        function str_ends_with($val, $str) {
                            if(mb_substr($val, -mb_strlen($str), mb_strlen($str)) == $str) {
                                return true;
                            } else {
                                return false;
                            }
                        }

                        $dirPath = "./modules/";
                        $files = scandir($dirPath);
                        $all_modules_and_views = [];

                        foreach ($files as $folder) {
                            $folderPath = $dirPath . '/' . $folder;
                            if (!is_file($folderPath) && $folder != "." && $folder != "..") {
                                $files_inside = scandir($folderPath);
                                $all_modules_and_views[$folder] = [];
                                foreach ($files_inside as $view){
                                    $filesInsidePath = $folderPath . '/' . $view;
                                    if (is_file($filesInsidePath) && str_ends_with($view, '.php')) {
                                        array_push($all_modules_and_views[$folder], $view);
                                    }
                                }
                                echo '<button type="button" @click="show_vistas(\''.$folder.'\')" class="btn btn-outline-secondary" style="text-align: left;"> <i class="icon-lg fas fa-folder"></i> ' . $folder . '</button>';
                            }
                        }

                        ?>
                    </div>
                        
                    </div>
                    <!--end::Body-->
                </div>
                <!--end::Card-->
            </div>
            <!--end::Aside-->
            <!--begin::Content-->
            <div class="flex-row-fluid ml-lg-9">    
            	<div class="card card-custom gutter-b">
				    <!--begin::Header-->
				    <div class="card-header card-header-tabs-line">
				        <div class="card-toolbar">
				            <ul class="nav nav-tabs nav-tabs-space-lg nav-tabs-line nav-bold nav-tabs-line-3x" role="tablist">
				                <li class="nav-item">
				                    <a class="nav-link active" data-toggle="tab" href="#kt_apps_contacts_view_tab_1">
				                        <span class="nav-text">Estadísticas</span>
				                    </a>
				                </li>
				                <li class="nav-item mr-3">
				                    <a class="nav-link" data-toggle="tab" href="#kt_apps_contacts_view_tab_2">
				                        <span class="nav-text">Inventario</span>
				                    </a>
				                </li>
				                <li class="nav-item mr-3">
				                    <a class="nav-link" data-toggle="tab" href="#kt_apps_contacts_view_tab_3">
				                        <span class="nav-text">Ventas</span>
				                    </a>
				                </li>
				                <li class="nav-item mr-3">
				                    <a class="nav-link" data-toggle="tab" href="#kt_apps_contacts_view_tab_4">
				                        <span class="nav-text">Facturación</span>
				                    </a>
				                </li>
				            </ul>
				        </div>
				    </div>
				    <!--end::Header-->
				    <!--begin::Body-->
				    <div class="card-body px-0" >
				        <div class="tab-content pt-5">
				            <!--begin::Tab Content-->
				            <div class="tab-pane active" id="kt_apps_contacts_view_tab_1" role="tabpanel">
								
								{{vistas_seleccionadas}}

				            </div>
				            <!--end::Tab Content-->
				            <!--begin::Tab Content-->
				            <div class="tab-pane" id="kt_apps_contacts_view_tab_2" role="tabpanel">

                                <!-- ******************** -->
                                <!-- ******************** -->
                                <!-- ******************** -->
                                <!-- Diseña aquí tu vista -->
                                <!-- ******************** -->
                                <!-- ******************** -->
                                <!-- ******************** -->

				            </div>
				            <!--end::Tab Content-->
				            <!--begin::Tab Content-->
				            <div class="tab-pane" id="kt_apps_contacts_view_tab_3" role="tabpanel">
								
                                <!-- ******************** -->
                                <!-- ******************** -->
                                <!-- ******************** -->
                                <!-- Diseña aquí tu vista -->
                                <!-- ******************** -->
                                <!-- ******************** -->
                                <!-- ******************** -->

				            </div>
				            <!--end::Tab Content-->
				            <!--begin::Tab Content-->
				            <div class="tab-pane" id="kt_apps_contacts_view_tab_4" role="tabpanel">

                                <!-- ******************** -->
                                <!-- ******************** -->
                                <!-- ******************** -->
                                <!-- Diseña aquí tu vista -->
                                <!-- ******************** -->
                                <!-- ******************** -->
                                <!-- ******************** -->

				            </div>
				            <!--end::Tab Content-->
				        </div>
				    </div>
				    <!--end::Body-->
				</div>

            </div>
            <!--end::Content-->
        </div>
        <!--end::Profile 2-->
    </div>
    <!--end::Container-->
</div>
<script>
    <?php echo "var all_modules_and_views = JSON.parse('" . json_encode($all_modules_and_views) . "');" ; ?>
</script>