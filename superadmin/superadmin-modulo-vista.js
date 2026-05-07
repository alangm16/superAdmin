axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        vistaNuevaVista: true,
        curso: {nombre: ""},
        vista_a_editar: {},
        opcion_guardado: "",
        table:"",
        id_modulo: null,
        nombre_modulo: null
    },
    mounted:function(){
        // Valida si hay un Id
       ;
        $("#kt_body").addClass("kt-primary--minimize aside-minimize");
        if(id_modulo) {
            let th = this;
            this.id_modulo = id_modulo;
            this.obtener_vistas();
            this.obtener_modulo();
            $("#datatable-vistas").on("click", ".editar-vista", function() {
                let self_input = $(this);
                let lote = $(this)[0];
                let id = $(lote).attr("key");
                th.show_modal_nueva_vista("editar",id);
            });
        }

    },
    methods: {
        obtener_vistas:function() {
            let th = this;
            axios
                .get(GLOBAL_APISERVER + '/private/superadmin/vistas/modulo/?id_modulo=' + this.id_modulo)
                .then(response => { 
                    let vistas = response.data.data;
                    let _tabla = this.table = $('#datatable-vistas').DataTable({
                        pageLength: 100,
                        dom: 'lrtip',
                        lengthChange: false, // Desactiva el combo para mostrar registros                        
                        responsive: true,
                        searching: true, // Oculta el cuadro de búsqueda por defecto
                        search: {
                            search: $('#customSearch').val() // Usa el valor del campo de búsqueda externo
                        },
                        data: vistas,                        
                        columns: [
                            {data: 'ID'},
                            {data: 'NOMBRE'},
                            {data: 'SCRIPT'},
                            {data: 'ORDEN'},
                            {data: 'TIPO'},
                            {data: 'ID_TOP_GROUP'},
                            {data: 'NIVEL'},
                            {data: 'LEFTNAV_ON'},
                            {data: 'ARCHIVADO'},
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
                                    return `<a  class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2 editar-vista" key="${data}" data-toggle="tooltip" data-placement="top" data-original-title="Editar vista">
                                                <i class="fas fa-edit"></i>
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
        },
        obtener_modulo: function() {
            let th = this;
            axios
            .get(
                GLOBAL_APISERVER + '/private/superadmin/modulo/?id_modulo=' + this.id_modulo)
            .then(response => {
                let { response: res } = response.data;
                if(res === "error") return toastr.error("Algo salio mal");
                let modulo = response.data.data;
                this.nombre_modulo = modulo.NOMBRE;
            })
            .catch(function (error) {
                console.log(error);
            });
        },
        obtener_una_vista: function(_id) {
            axios
            .get(
                GLOBAL_APISERVER + '/private/superadmin/vista/?id='+_id
                )
            .then(response => {
                this.vista_a_editar = response.data.data; 
            })

            .catch(function (error) {
                console.log(error);
            });
        },
        show_modal_nueva_vista:function(_op, _id){
            if (_op == "insertar") {
                this.vista_a_editar = {};
                $("#modal-nueva-vista-label").html("Agregar vista");
                this.vista_a_editar.ID_MODULO = this.id_modulo;
            }
            else if (_op == "editar") {
                $("#modal-nueva-vista-label").html("Editar vista");
                this.obtener_una_vista(_id);
                this.vista_a_editar.ID = this._id;
            }
            this.opcion_guardado = _op;
            $("#modal-nueva-vista").modal("show");
        },
        guardar_vista: function() {
            if (this.opcion_guardado == "insertar") {
                this.insertar_vista();
            }
            else if (this.opcion_guardado == "editar") {
                this.editar_vista();
            }
        },
        insertar_vista:async function(opcion) {
            if(!this.vista_a_editar.NOMBRE) return toastr.error("El nombre estan vacío");
            await axios.post(GLOBAL_APISERVER + '/private/superadmin/vista/', this.vista_a_editar
                ).then(function(response) {
                    if (response.data.response == "success") {
                        Swal.fire("¡Excelente!", "Vista insertada", "success");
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
        editar_vista: async function(opcion) {
            if(!this.vista_a_editar.NOMBRE) return toastr.error("El nombre estan vacío");
            await axios.put(GLOBAL_APISERVER + '/private/superadmin/vista/', this.vista_a_editar
                ).then(function(response) {
                    if(response.data.response === "success"){
                       Swal.fire({
                           title: "¡Excelente!",
                           text: "Vista actualizada",
                           icon: "success",
                           comfirmButtonText: "Ok"
                       }).then(result => {
                           if (result.isConfirmed) {
                               location.reload();
                           }else{
                               location.reload();
                           }
                       })
                   }
                   else {
                    toastr.error(response.data.message);
                }
            })
                .catch(function(error){
                    console.log(error);
                });
        },
        actualiza_tabla:function() {
            this.table.destroy();
            this.obtener_vistas();
        },
    },
});
