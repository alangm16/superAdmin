axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        notificacion_a_editar: {},
        instancia: {nombre: ""},
        id_instancia: "",
        opcion_guardado: "",
        modulos: [],
        table:"",
    },
    mounted:function() {
        $("#kt_body").addClass("kt-primary--minimize aside-minimize");
        if(id_instancia) {
            this.id_instancia = id_instancia;
            let th = this;
            this.obtener_instancia();
            this.obtener_notificaciones(id_instancia);
            $("#datatable-notificaciones").on("click", ".editar-notificacion", function() {
                let self_input = $(this);
                let notificacion = $(this)[0];
                let id = $(notificacion).attr("id");
                th.show_modal_nueva_notificacion("editar",id);
            });     
        }
    },
    methods: {
        obtener_instancia: function () {
            axios
                .get( GLOBAL_APISERVER + "/private/superadmin/instancia/?id=" + this.id_instancia )
                .then(response => {
                    if(response.data.response === "error") return;
                    let { NOMBRE } = response.data.data;
                    this.instancia.nombre = NOMBRE;
                })
                .catch(error => {
                    console.log(error);
                });
        },
        obtener_notificaciones: function() {
            let th = this;
            axios
                .get(GLOBAL_APISERVER + '/private/superadmin/notificaciones/?id_instancia=' + this.id_instancia)
                .then(response => {
                    let modulos = response.data.data;
                    th.moduls = modulos;
                    
                    this.table = $('#datatable-notificaciones').DataTable({
                        responsive: true,
                        data: modulos,
                        columns: [
                            {data: 'TITULO'},
                            {data: 'DESCRIPCION'},
                            {data: 'TIPO'},
                            {data: 'ACTIVO'},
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
                                    return `<a href="#" id=${data} data-toggle="tooltip" data-placement="top" data-original-title="Editar Notificación"  class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2 editar-notificacion">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            `;
                                   
                                },
                            },
                            {
                                targets: -2,
                                orderable: false,
                                render: function(data, type, full, meta) { 
                                    let status = {
                                        "0": {'title': 'inactivo', 'class': ' label-light-danger'},
                                        "1": {'title': 'activo', 'class': ' label-light-success'},
                                    };
                                    if (typeof status[data] === 'undefined') {
                                        return data;
                                    }
                                    return '<span class="label label-lg font-weight-bold' + status[data].class + ' label-inline">' + status[data].title + '</span>';
                                    return data;
                                },
                            }
                        ],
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
                    $('[data-toggle="tooltip"]').tooltip();
                    $('#datatable-notificaciones').on( 'draw.dt', function () {
                        $('[data-toggle="tooltip"]').tooltip();
                    });
                })
                .catch(function (error) {
                    console.log(error);
                })
            $('[data-toggle="tooltip"]').tooltip();
        },
        obtener_una_notificacion: function(_id) {
            axios
            .get(
                GLOBAL_APISERVER + '/private/superadmin/notificacion/?id='+_id
                )
            .then(response => {
                let {ID, TITULO, DESCRIPCION, TIPO, ACTIVO} = response.data.data; 
                ACTIVO = parseInt(ACTIVO);
                this.notificacion_a_editar = {ID, TITULO, DESCRIPCION, TIPO, ACTIVO};
            })

            .catch(function (error) {
                console.log(error);
            });
        },
        show_modal_nueva_notificacion:function(_op, _id){
            if (_op == "insertar") {
                this.notificacion_a_editar = {};
                $("#modal-nueva-notificacion-label").html("Agregar notificación");
                this.notificacion_a_editar.ACTIVO = 1;
                this.notificacion_a_editar.ID_INSTANCIA = this.id_instancia;
            }
            else if (_op == "editar") {
                $("#modal-nueva-notificacion-label").html("Editar notificación");
                this.obtener_una_notificacion(_id);
            }
            this.opcion_guardado = _op;
            $("#modal-nueva-notificacion").modal("show");
        },
        guardar_notificacion: function() {
            if (this.opcion_guardado == "insertar") {
                this.insertar_notificacion();
            }
            else if (this.opcion_guardado == "editar") {
                this.editar_notificacion();
            }
        },
        insertar_notificacion: function(opcion) {
            if(!this.notificacion_a_editar.TITULO) return toastr.error("El título esta vacío");
            if(!this.notificacion_a_editar.DESCRIPCION) return toastr.error("La descripción esta vacía");
            if(!this.notificacion_a_editar.TIPO) return toastr.error("El tipo esta vacío");
            axios.post(GLOBAL_APISERVER + '/private/superadmin/notificacion/', this.notificacion_a_editar
                ).then(function(response) {
                    console.log(response);
                    if (response.data.response == "success") {
                        Swal.fire("¡Excelente!", "Notificación insertada", "success");
                        location.reload();
                    }
                    else{
                        toastr.error(response.data.message);
                    }
                })
                .catch(function(error){
                    console.log(error);
                });
        },
        editar_notificacion: function(opcion) {
            if(!this.notificacion_a_editar.TITULO) return toastr.error("El título esta vacío");
            if(!this.notificacion_a_editar.DESCRIPCION) return toastr.error("La descripción esta vacía");
            axios.put(GLOBAL_APISERVER + '/private/superadmin/notificacion/', this.notificacion_a_editar
                ).then(function(response) {
                    console.log(response);
                    if(response.data.response === "error") return toastr.error(response.data.message);
                    Swal.fire({
                     title: "¡Excelente!",
                     text: "Notificación actualizada!",
                     icon: "success",
                     comfirmButtonText: "Ok"
                    }).then(result => {
                     if (result.isConfirmed) {
                         location.reload();
                     }else{
                         location.reload();
                     }
                    });
                })
                .catch(function(error){
                    console.log(error);
                });
        },
        actualiza_tabla:function() {
            this.table.destroy();
            this.busca_modulos();
        },
    },
});