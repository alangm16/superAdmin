axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        vistaNuevaInstancia: true,
        curso: {nombre: ""},
        instancia_a_editar: {},
        opcion_guardado: "",
        table:"",
        id_cliente: null,
        nombre_cliente: null
    },
    mounted:function(){
        $("#kt_body").addClass("kt-primary--minimize aside-minimize");

        // Valida si hay un Id
        if(id_cliente) {
            let th = this;
            this.id_cliente = id_cliente;
            this.obtener_instancias();
            this.obtener_cliente();
            $("#datatable-instancias").on("click", ".editar-instancia", function() {
                let self_input = $(this);
                let lote = $(this)[0];
                let id = $(lote).attr("key");
                th.show_modal_nueva_instancia("editar",id);
            });
        }

    },
    methods: {
        obtener_instancias:function() {
            let th = this;
            axios
                .get(GLOBAL_APISERVER + '/private/superadmin/instancias/cliente/?id_cliente=' + this.id_cliente)
                .then(response => { 
                    let instancias = response.data.data;
                    let _tabla = this.table = $('#datatable-instancias').DataTable({
                        pageLength: 100,
                        dom: 'lrtip',
                        lengthChange: false, // Desactiva el combo para mostrar registros                        
                        responsive: true,
                        searching: true, // Oculta el cuadro de búsqueda por defecto
                        search: {
                            search: $('#customSearch').val() // Usa el valor del campo de búsqueda externo
                        },
                        data: instancias,
                        columns: [
                            {data: 'ID'},
                            {data: 'NOMBRE'},
                            {data: 'HASH'},
                            {data: 'TITULO'},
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
                                    return `<a class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2 editar-instancia" key="${data}" data-toggle="tooltip" data-placement="top" data-original-title="Editar instancia">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="./?view=superadmin-instancia-modulo&menu=superadmin-instancias&id_instancia=${data}" data-toggle="tooltip" data-placement="top" data-original-title="Modulos" class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2">
                                                <i class="fab fa-buffer"></i>
                                            </a>
                                            <a href="./?view=superadmin-instancia-usuario&menu=superadmin-instancias&id_instancia=${data}" data-toggle="tooltip" data-placement="top" data-original-title="Usuarios" class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2">
                                                <i class="fas fa-users"></i>
                                            </a>
                                            `;
                                    // return `./?view=superadmin-cliente&menu=superadmin-cliente&id_cliente=${data}
                                    // <form method='POST' action="./?view=webinars-curso&menu=webinars-curso">
                                    //     <input name="id_curso" value="${data}" hidden>
                                    //     <button type="submit" attr-id="${data}" class="btn btn-sm btn-clean btn-ico boton_editar_curso" title="Editar">\
                                    //        <i class="la la-edit" ></i>
                                    //     </button>
                                    // </form>
                                    // `;
                                },
                            },
                            {
                                targets: -2,
                                orderable: false,
                                render: function(data, type, full, meta) { 
                                    let status = `<strong>
                                                <span class="label label-lg label-light-success label-inline">activo</span>
                                            </strong>
                                            `;
                                    if (data == 0){
                                        status = `<strong>
                                                <span class="label label-lg label-light-danger label-inline">inactivo</span>
                                            </strong>
                                            `;
                                        }
                                    return status;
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
        obtener_cliente: function() {
            let th = this;
            axios
            .get(
                GLOBAL_APISERVER + '/private/superadmin/cliente/?id_cliente=' + this.id_cliente)
            .then(response => {
                let { response: res } = response.data;
                if(res === "error") return toastr.error("Algo salio mal");
                let cliente = response.data.data;
                this.nombre_cliente = cliente.NOMBRE;
            })
            .catch(function (error) {
                console.log(error);
            });
        },
        obtener_una_instancia: function(_id) {
            axios
            .get(
                GLOBAL_APISERVER + '/private/superadmin/instancia/?id='+_id
                )
            .then(response => {
                let { ID, NOMBRE, HASH, TITULO, TIPO } = response.data.data;
                this.instancia_a_editar = { ID, NOMBRE, HASH, TITULO, TIPO };
                console.log(this.instancia_a_editar);
            })
            .catch(function (error) {
                console.log(error);
            });
        },
        show_modal_nueva_instancia:function(_op, _id){
            if (_op == "insertar") {
                this.instancia_a_editar = {};
                $("#modal-nueva-instancia-label").html("Agregar instancia");
                this.instancia_a_editar.ID_CLIENTE = this.id_cliente;
                $("#selectTipo").prop("disabled", false);
            }
            else if (_op == "editar") {
                $("#modal-nueva-instancia-label").html("Editar instancia");
                this.obtener_una_instancia(_id);
                this.instancia_a_editar.ID = this._id;
                $("#selectTipo").prop("disabled", true);
            }
            this.opcion_guardado = _op;
            $("#modal-nueva-instancia").modal("show");
        },
        guardar_instancia: function() {
            if (this.opcion_guardado == "insertar") {
                this.insertar_instancia();
            }
            else if (this.opcion_guardado == "editar") {
                this.editar_instancia();
            }
        },
        insertar_instancia:async function(opcion) {
             
            if(!this.instancia_a_editar.NOMBRE) return toastr.error("El nombre está vacío");
            this.instancia_a_editar.HASH= await this.stringToHash(this.instancia_a_editar.TITULO);
            //if(!this.instancia_a_editar.HASH) return toastr.error("El hash está vacío");
            await axios.post(GLOBAL_APISERVER + '/private/superadmin/instancia/', this.instancia_a_editar
                ).then(function(response) {
                    if (response.data.response == "success") {
                        Swal.fire("¡Excelente!", "Instancia editada", "success");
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
        editar_instancia: async function(opcion) {
            if(!this.instancia_a_editar.NOMBRE) return toastr.error("El nombre está vacío");
            if(!this.instancia_a_editar.HASH) return toastr.error("El hash está vacío");
            await axios.put(GLOBAL_APISERVER + '/private/superadmin/instancia/', this.instancia_a_editar
                ).then(function(response) {
                    if(response.data.response === "success"){
                       Swal.fire({
                           title: "¡Excelente!",
                           text: "Instancia actualizada",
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
            this.obtener_instancias();
        },
        stringToHash: async function (string){
          let encodeString,hashString,hashArray,hashHexadec;
           encodeString = new TextEncoder().encode(string);                           
           hashString = await crypto.subtle.digest('SHA-1', encodeString);         
           hashArray = Array.from(new Uint8Array(hashString));                     
           hashHexadec = hashArray.map(b => b.toString(16).padStart(2, '0')).join(''); 
          return hashHexadec;
            }
    },
});
