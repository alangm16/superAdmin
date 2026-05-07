axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        clientes: [],
        table:"",
    },
    mounted:function(){
        $("#kt_body").addClass("kt-primary--minimize aside-minimize");
        this.busca_clientes();        
    },
    methods: {
        busca_clientes:async function() {
            let th = this;
            await axios
                .get(GLOBAL_APISERVER + '/private/superadmin/clientes/')
                .then(response => { 
                    let clientes = response.data.data;
                    th.clientes = clientes;
                    
                    let _tabla = this.table = $('#datatable-clientes').DataTable({
                        pageLength: 100,
                        dom: 'lrtip',
                        lengthChange: false, // Desactiva el combo para mostrar registros                        
                        responsive: true,
                        searching: true, // Oculta el cuadro de búsqueda por defecto
                        search: {
                            search: $('#customSearch').val() // Usa el valor del campo de búsqueda externo
                        },
                        data: clientes,
                        columns: [
                            {data: 'ID'},
                            {data: 'NOMBRE'},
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
                                    return `<a href="./?view=superadmin-cliente&menu=superadmin-cliente&id_cliente=${data}" data-toggle="tooltip" data-placement="top" data-original-title="Editar cliente" class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="./?view=superadmin-cliente-instancia&menu=superadmin-cliente-instancia&id_cliente=${data}" data-toggle="tooltip" data-placement="top" data-original-title="Ver instancia" class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            `;
                                    // return `
                                    // <form method='POST' action="./?view=webinars-curso&menu=webinars-curso">
                                    //     <input name="id_curso" value="${data}" hidden>
                                    //     <button type="submit" attr-id="${data}" class="btn btn-sm btn-clean btn-ico boton_editar_curso" title="Editar">\
                                    //        <i class="la la-edit" ></i>
                                    //     </button>
                                    // </form>
                                    // `;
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
            this.busca_clientes();
        },
    },
});