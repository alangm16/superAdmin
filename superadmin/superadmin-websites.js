axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        vistaNuevaVista: true,
        curso: {nombre: ""},
        vista_a_editar: {},
        instancias: [],
        opcion_guardado: "",
        table:"",
        instancia: null
        
    },
    mounted:function(){
            $("#kt_body").addClass("kt-primary--minimize aside-minimize");
       
            let th = this;
            this.obtener_instancias();
            this.obtener_vistas();

            
            $("#datatable-websites").on("click", ".editar-vista", function() {
                
                let self_input = $(this);
                let lote = $(this)[0];
                let id = $(lote).attr("key");
                console.log(id);
                th.show_modal_nueva_vista("editar",id);
                
            });
        

    },
    methods: {
        obtener_vistas:function() {
            let th = this;
            axios
            .get(GLOBAL_APISERVER + '/private/website/all_sitios/')
                .then(response => { 
                    console.log(response);
            this.websites = response.data.data;
            
            let _tabla = this.table = $('#datatable-websites').DataTable({
                pageLength: 100,
                dom: 'lrtip',
                lengthChange: false, // Desactiva el combo para mostrar registros                        
                responsive: true,
                searching: true, // Oculta el cuadro de búsqueda por defecto
                search: {
                    search: $('#customSearch').val() // Usa el valor del campo de búsqueda externo
                },
                data: this.websites,
                columns: [
                    {data: 'ID'}, 
                    {data: 'DOMINIO'},
                    {data: 'NOMBRE_SITIO'},
                    {data: 'NOMBRE_INSTANCIA'},
                    {data: 'ID'},
                ],
                buttons: [
                    'print',
                    'copyHtml5',
                    'excelHtml5',
                    'csvHtml5',
                    'pdfHtml5',
                ],
                // order: [[ 2, "DESC" ]],
                language: {

                    processing:     "Procesando...",
                    search:         "Buscar",
                    lengthMenu:     "Mostar _MENU_ registros",
                    info:           "Mostrando _TOTAL_ registros de página _PAGE_ de _PAGES_, de _MAX_ registros en total  ",
                    infoEmpty:      "No se encontraron ventas",
                    infoFiltered:   "(Se encontraron _TOTAL_ registros en este periodo)",
                    infoPostFix:    "",
                    loadingRecords: "Cargando Registros",
                    zeroRecords:    "No se encontraron registros",
                    emptyTable:     "No hay datos disponibles",
                    aria: {
                        sortAscending:  ": orden ascendente",
                        sortDescending: ": orden descendente"
                    }
                },
                columnDefs: [
                    {
                        targets: 4,
                        orderable: false,
                        render: function(data, type, full, meta) {
                            return `<a  class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2 editar-vista" key="${data}" data-toggle="tooltip" data-placement="top" data-original-title="Editar website">
                            <i class="fas fa-edit"></i>
                        </a>
                                    <a href="./?view=superadmin-website-secciones&menu=superadmin-website-secciones&id=${data}" class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Secciones de website">
                                        <i class="fas icon flaticon2-layers"></i>
                                    </a>`;
                        },
                    },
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
        obtener_instancias: function(){
            axios
            .get(
                GLOBAL_APISERVER + '/private/website/all_instancias/'
                )
                
            .then(response => {



               this.instancias = response.data.data;
               /* console.log(this.instancias); */

              
            })

            .catch(function (error) {
                console.log(error);
            });


        },
        
        obtener_una_vista: function(_id) {
            axios
            .get(
                GLOBAL_APISERVER + '/private/website/sigle_sitios/?id='+_id
                )
                
            .then(response => {
                console.log(response);
                let {ID,DOMINIO,NOMBRE, EMAILS,ID_INSTANCIA,LINK_HOME} = response.data.data; 
                this.vista_a_editar = {ID,DOMINIO,NOMBRE,EMAILS,ID_INSTANCIA,LINK_HOME};
            })

            .catch(function (error) {
                console.log(error);
            });
        },
        show_modal_nueva_vista:function(_op, _id){
            
            if (_op == "insertar") {
                this.vista_a_editar = {};
                $("#modal-nueva-vista-label").html("Agregar website");
                this.vista_a_editar.ID_INSTANCIA = "";
            }
            else if (_op == "editar") {
                $("#modal-nueva-vista-label").html("Editar website");
                this.obtener_una_vista(_id);
                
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
            await axios.post(GLOBAL_APISERVER + '/private/website/insert_web/',this.vista_a_editar
                ).then(function(response) {
                    if (response.data.response == "success") {
                        Swal.fire("¡Excelente!", "Website insertado", "success");
                        location.reload();
                    }
                    else{
                        toastr.error(response.data.message);
                        console.log(response);
                    }
                })
                .catch(function(error){
                    console.log(error);
                });
        },
        editar_vista: async function(opcion) {
            if(!this.vista_a_editar.NOMBRE) return toastr.error("El nombre estan vacío");
            await axios.put(GLOBAL_APISERVER + '/private/website/update_web/', this.vista_a_editar
                ).then(function(response) {
                    if(response.data.response === "success"){
                       Swal.fire({
                           title: "¡Excelente!",
                           text: "Website actualizado",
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
