axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        suscripcion_a_editar: {},
        instancia: {nombre: ""},
        id_instancia: "",
        opcion_guardado: "",
        modulos: [],
        table:"",
        logos: [],
    },
    mounted:function() {
        $("#kt_body").addClass("kt-primary--minimize aside-minimize");
        if(id_instancia) {
            this.id_instancia = id_instancia;
            let th = this;
            this.obtener_instancia();
            this.obtener_suscripciones(id_instancia);
            $("#datatable-suscripciones").on("click", ".editar-suscripcion", function() {
                let self_input = $(this);
                let suscripcion = $(this)[0];
                let id = $(suscripcion).attr("id");
                th.show_modal_nueva_suscripcion("editar",id);
            });     
        }
        this.get_logos()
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
        obtener_suscripciones: function() {
            let th = this;
            axios
                .get(GLOBAL_APISERVER + '/private/superadmin/stripe/precios/?id_instancia='+this.id_instancia)
                .then(response => {
                    let modulos = response.data.data;
                    // console.log(modulos)
                    th.moduls = modulos;
                    
                    this.table = $('#datatable-suscripciones').DataTable({
                        responsive: true,
                        data: modulos,
                        columns: [
                            {data: 'PRICING_ID_STRIPE'},
                            {data: 'NOMBRE_PRODUCTO'},
                            {data: 'PRECIO'},
                            {data: 'CATEGORIA'},
                            {data: 'DESCRIPCION'},
                            {data: 'LOGO'},
                          /*   {data: 'PRECIO'}, */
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
                    $('#datatable-suscripciones').on( 'draw.dt', function () {
                        $('[data-toggle="tooltip"]').tooltip();
                    });
                })
                .catch(function (error) {
                    console.log(error);
                })
            $('[data-toggle="tooltip"]').tooltip();
        },
        obtener_una_suscripcion: function(_id) {
            axios
            .get(
                GLOBAL_APISERVER + '/private/superadmin/stripe/precio/?id='+_id
                )
            .then(response => {
                console.log(response)
                let {ID,NOMBRE_PRODUCTO, PRECIO} = response.data.data; 
                this.suscripcion_a_editar = {ID,NOMBRE_PRODUCTO, PRECIO,CATEGORIA,DESCRIPCION,LOGO};
                console.log(response)
            })

            .catch(function (error) {
                console.log(error);
            });
        },
        show_modal_nueva_suscripcion:function(_op, _id){
            if (_op == "insertar") {
                this.suscripcion_a_editar = {};
                $("#modal-nueva-suscripcion-label").html("Agregar suscripcion");
                this.suscripcion_a_editar.ID_INSTANCIA = this.id_instancia;
            }
            else if (_op == "editar") {
                $("#modal-nueva-suscripcion-label").html("Editar suscripcion");
                this.obtener_una_suscripcion(_id);
            }
            this.opcion_guardado = _op;
            $("#modal-nueva-suscripcion").modal("show");
        },
        guardar_suscripcion: function() {
            if (this.opcion_guardado == "insertar") {
                this.insertar_suscripcion();
            }
            else if (this.opcion_guardado == "editar") {
                this.editar_suscripcion();
            }
        },
        insertar_suscripcion: function(opcion) {
            if(!this.suscripcion_a_editar.NOMBRE_PRODUCTO) return toastr.error("El nombre del producto esta vacío");
            if(!this.suscripcion_a_editar.PRECIO) return toastr.error("El precio esta vacío");
            axios.post(GLOBAL_APISERVER + '/private/superadmin/stripe/precios/', this.suscripcion_a_editar
                ).then(function(response) {
                    console.log(response);
                    if (response.data.response == "success") {
                        Swal.fire("¡Excelente!", "Suscripcion insertada", "success");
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
        editar_suscripcion: function(opcion) {
            if(!this.suscripcion_a_editar.NOMBRE_PRODUCTO) return toastr.error("El nombre del producto esta vacío");
            if(!this.suscripcion_a_editar.PRECIO) return toastr.error("El precio esta vacío");
            axios.put(GLOBAL_APISERVER + '/private/superadmin/stripe/precios/', this.suscripcion_a_editar
                ).then(function(response) {
                    console.log(response);
                    if(response.data.response === "error") return toastr.error(response.data.message);
                    Swal.fire({
                     title: "¡Excelente!",
                     text: "Suscripcion actualizada!",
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
        get_logos:function() {
                axios
                    .get(
                        GLOBAL_APISERVER + '/private/superadmin/logos/'
                        )
                    .then(response => {
                        const info = response.data.data;
                        this.logos = info;
                        console.log(this.logos)
                        
                    })
        
                    .catch(function (error) {
                        console.log(error);
                    });
        }
    },
});