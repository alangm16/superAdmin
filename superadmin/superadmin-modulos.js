axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        modulos: [],
        table:"",
    },
    mounted:function(){
        $("#kt_body").addClass("kt-primary--minimize aside-minimize");
        this.busca_modulos();        
    },
    methods: {
        busca_modulos:async function() {
            let th = this;
            await axios
                .get(GLOBAL_APISERVER + '/private/superadmin/modulos/')
                .then(response => { 
                    let modulos = response.data.data;
                    th.modulos = modulos;
                    
                    let _tabla = this.table = $('#datatable-modulos').DataTable({
                        pageLength: 100,
                        dom: 'lrtip',
                        lengthChange: false, // Desactiva el combo para mostrar registros                        
                        responsive: true,
                        searching: true, // Oculta el cuadro de búsqueda por defecto
                        search: {
                            search: $('#customSearch').val() // Usa el valor del campo de búsqueda externo
                        },
                        data: modulos,
                        columns: [
                            {data: 'ID'}, 
                            {data: 'NOMBRE'},
                              {data: 'ICONO_V2'},
                              {data: 'ETIQUETA'},
                               {data: 'DESCRIPCION'},
                                {data: 'ORDEN'},
                            {data: 'ID'},
                        ],
                        buttons: [
                            'print',
                            'copyHtml5',
                            'excelHtml5',
                            'csvHtml5',
                            'pdfHtml5',
                        ],
                        order: [],
                        language: {

                            processing:     "Procesando...",
                            search:         "Buscar",
                            lengthMenu:     "Mostar _MENU_ registros",
                            info:           "Mostrando _TOTAL_ registros de página _PAGE_ de _PAGES_, de _MAX_ registros en total  ",
                            infoEmpty:      "No se encontraron registros",
                            infoFiltered:   "(Se encontraron _TOTAL_ registros en este periodo)",
                            infoPostFix:    "",
                            loadingRecords: "Cargando Registros",
                            zeroRecords:    "No se encontraron registros",
                            emptyTable:     "No hay datos disponibles",
                            aria: {
                                sortAscending:  ": Activar para ordenar la columna en orden ascendente",
                                sortDescending: ": Activar para ordenar la columna en orden descendente"
                            }
                        },
                        columnDefs: [
                            {
                                targets: -1,
                                orderable: false,
                                render: function(data, type, full, meta) { 
                                    return `<a href="./?view=superadmin-modulo&menu=superadmin-modulo&id_modulo=${data}" data-toggle="tooltip" data-placement="top" data-original-title="Editar Módulo"  class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                           <a href="./?view=superadmin-modulo-vista&menu=superadmin-modulo-vista&id_modulo=${data}" data-toggle="tooltip" data-placement="top" data-original-title="Ver vista" class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            `;
                                   
                                },
                            }
                        ],
                    });

                    $('#customSearch').on('keyup', function() {
                        _tabla.search(this.value).draw();
                    });

 
                    $('#export_print').on('click', function(e) {
                        e.preventDefault();
                        th.table.button(0).trigger();
                    });

                    $('#export_copy').on('click', function(e) {
                        e.preventDefault();
                        th.table.button(1).trigger();
                    });

                    $('#export_excel').on('click', function(e) {
                        e.preventDefault();
                        th.table.button(2).trigger();
                    });

                    $('#export_csv').on('click', function(e) {
                        e.preventDefault();
                        this.table.button(3).trigger();
                    });

                    $('#export_pdf').on('click', function(e) {
                        e.preventDefault();
                        th.table.button(4).trigger();
                    });
                    
                })
                .catch(function (error) {
                    console.log(error);
                })
            $('[data-toggle="tooltip"]').tooltip();
        },
        actualiza_tabla:function() {
            this.table.destroy();
            this.busca_modulos();
        },
    },
});