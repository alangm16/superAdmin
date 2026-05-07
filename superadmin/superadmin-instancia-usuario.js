axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        id_instancia: null,
        permisos_modulos_vistas: [],
        usuarios_de_instancia: [],
        usuarios: [],
        op_nuevo_usuario: 'registrados',
        op_usuario: {selected: ''}, // agregar usuario de los que ya existen
        usuario_a_agregar: {}, // agregar nuevo usuario
        table: "",
        instancia: {nombre: ""},
        usuario_selected: {},
        aux_listener_permisos_modulos_vistas: 0,
    },
    mounted:function() {
        $("#kt_body").addClass("kt-primary--minimize aside-minimize");
        let th = this;
        if(id_instancia) {
            this.id_instancia = id_instancia;
            this.obtener_instancia();
            this.obtener_instancia_usuarios();
            this.obtener_usuarios_not_in_instancia();
            $("#datatable-usuarios-instancia").on("click", ".editar-permisos", function() {
                let self_input = $(this);
                let lote = $(this)[0];
                let id = $(lote).attr("key");
                th.show_modal_usuario_permisos(id);
            });
            $("#datatable-usuarios-instancia").on("click", ".reestablecer-pass", function() {
                let id = $(this).attr("key");
                var email = th.usuarios_de_instancia.find(function(elem){
                    if(elem.ID_USUARIO == id) return elem.EMAIL;
                });
                th.reestablecer_password(email.EMAIL);
            });
            console.log(this.instancia);
        }
    },
    methods: {
        obtener_usuario_by_email: function() {
            this.usuario_a_agregar.ID = null;
            
            axios
                .get( GLOBAL_APISERVER + "/private/superadmin/usuario_by_email/?email="+this.usuario_a_agregar.EMAIL)
                .then(response => {
                   
                    if(response.data.response === "success") {
                        let usuario = response.data.data;
                        this.usuario_a_agregar.NOMBRE = usuario.NOMBRE;
                        this.usuario_a_agregar.USUARIO = usuario.USUARIO;
                        this.usuario_a_agregar.NOTAS = usuario.NOTAS;
                        this.usuario_a_agregar.ID = usuario.ID;
                        app.$set(this.usuario_a_agregar,0,this.usuario_a_agregar);
                    }
                })
                .catch(error => {
                    console.log(error);
                })
        },
        reestablecer_password: function (_email) {
            axios
                .get( GLOBAL_APISERVER + "/public/usuarios/recuperapass/?email="+_email+"&tipo="+this.instancia.TIPO )
                .then(response => {
                    console.log("ok");
                    if(response.data.response === "success"){
                        Swal.fire("Excelente!","Se a enviado correo para reestablecer contraseña a " + _email, "success");
                    }
                })
                .catch(error => {
                    console.log(error);
                });
        },
        obtener_instancia: function () {
            axios
                .get( GLOBAL_APISERVER + "/private/superadmin/instancia/?id=" + this.id_instancia )
                .then(response => {
                    if(response.data.response === "error") return;
                    this.instancia = response.data.data;;
                })
                .catch(error => {
                    console.log(error);
                });
        },
        obtener_instancia_usuarios: function() {
            let th = this;
            axios
                .get( GLOBAL_APISERVER + "/private/superadmin/usuarios/byinstancia/array/?instancia=" + this.id_instancia)
                .then(response => {

                    let instancia_modulos = response.data.data;
                    th.usuarios_de_instancia =  instancia_modulos;
                    let _tabla = this.table = $('#datatable-usuarios-instancia').DataTable({
                        pageLength: 100,
                        dom: 'lrtip',
                        lengthChange: false, // Desactiva el combo para mostrar registros                        
                        responsive: true,
                        searching: true, // Oculta el cuadro de búsqueda por defecto
                        search: {
                            search: $('#customSearch').val() // Usa el valor del campo de búsqueda externo
                        },
                        data: instancia_modulos,
                        columns: [
                            {data: 'NOMBRE'},
                            {data: 'USUARIO'},
                            {data: 'EMAIL'},
                            {data: 'ACTIVO'},
                            {data: 'ID_USUARIO'},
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
                                    return `<a  class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2 editar-permisos" key="${data}" data-toggle="tooltip" data-placement="top" data-original-title="Editar instancia">
                                                <i class="fas fa-user-shield"></i>
                                            </a>
                                            <a  class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2 reestablecer-pass" key="${data}" data-toggle="tooltip" data-placement="top" data-original-title="Reestablecer contraseña">
                                                <i class="far fa-envelope"></i>
                                            </a>
                                            `;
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
                .catch(error => {
                    console.log(error);
                })
        },
        obtener_usuarios_not_in_instancia: function() {
            let th = this;
            axios
                .get( GLOBAL_APISERVER + "/private/superadmin/usuarios/notin/instancia/array/?instancia=" + this.id_instancia )
                .then(response => {
                    if(response.data.response === "error") return;
                    this.usuarios = response.data.data;
                    this.$nextTick(() => {
                        $('#select_usuarios').select2({
                            placeholder: "Elige un usuario"
                        });
                        $('#select_usuarios').on("change", function (e) { 
                            th.op_usuario.selected = $(this).val();
                        });
                    })
                })
                .catch(error => {
                    console.log(error);
                })
        },
        guardar_usuario: function() {
            if(this.op_nuevo_usuario === "registrados") {
                if(!this.op_usuario.selected) return toastr.error("Elige un usuario");
                let post_data = {   
                    ID_INSTANCIA: this.id_instancia,
                    ID_USUARIO: this.op_usuario.selected
                }
                this.guardar_usuario_instancia(post_data);
            }
            else if(this.op_nuevo_usuario === "nuevo") {
               
                if(this.usuario_a_agregar.ID != null && this.usuario_a_agregar.ID != "null" ){
                    let post_data = {
                        ID_INSTANCIA: this.id_instancia,
                        ID_USUARIO: this.usuario_a_agregar.ID
                    }
                   console.log("instancia");
                    this.guardar_usuario_instancia(post_data);
                }else{
                    console.log("guardar");
                    this.guardar_usuario_nuevo();
                    
                }
            
            }
        },
        guardar_usuario_instancia: function(post_data) {
            let ID = post_data.ID_USUARIO;
            axios
                .post( GLOBAL_APISERVER + "/private/superadmin/intancia-usuario/", post_data)
                .then(response => {
                    console.log(response);
                    if(response.data.response === "error") return toastr.error(response.data.message);
                    Swal.fire("Excelente!","Usuario agregado a la instancia " + this.instancia.TITULO, "success");
                    this.show_modal_usuario_permisos(ID);
                    $("#modal-nuevo-usuario").modal("hide");
                    this.obtener_usuarios_not_in_instancia();
                    this.limpiar_modal_nuevo_usuario();
                    this.actualizar_tabla();
                })
                .catch(error => {
                    console.log(error);
                })
        },
        guardar_usuario_nuevo: function() {
            if(!this.usuario_a_agregar.NOMBRE) return toastr.error("Escribe un nombre");
            if(!this.usuario_a_agregar.USUARIO) return toastr.error("Escribe un nombre de usuario");
            if(!this.usuario_a_agregar.EMAIL) return toastr.error("Escribe un email");
            let post_data = {
                NOMBRE: this.usuario_a_agregar.NOMBRE,
                USUARIO: this.usuario_a_agregar.USUARIO,
                EMAIL: this.usuario_a_agregar.EMAIL
            }
            console.log(post_data);
            axios
                .post( GLOBAL_APISERVER + "/private/usuarios/", post_data)
                .then(response => {
                    if(response.data.response === "error") return toastr.error(response.data.message);
                    let id = response.data.id;
                    let post_data = {
                        ID_INSTANCIA: this.id_instancia,
                        ID_USUARIO: id
                    }
                    this.guardar_usuario_instancia(post_data);
                })
                .catch(error => {
                    console.log(error);
                })
        },
        show_modal_usuario_permisos: function(id_usuario) {
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Procesando...'
            });
            $("#modal-usuario-permisos").modal("show");
            this.obtener_usuario(id_usuario);
            this.obtener_modulos_vistas_byinstancia_usuario(id_usuario);
            KTApp.unblockPage();
        },
        actualizar_tabla: function() {
            this.table.destroy();
            this.obtener_instancia_usuarios();
        },
        obtener_usuario: function(id_usuario) {
            axios
                .get( GLOBAL_APISERVER + "/private/superadmin/usuario/?id="+id_usuario)
                .then(response => {
                    if(response.data.response === "error") return;
                    let { ID, NOMBRE } = response.data.data;
                    this.usuario_selected.id = ID;
                    this.usuario_selected.nombre = NOMBRE;
                })
                .catch(error => {
                    console.log(error);
                });
        },
        obtener_modulos_vistas_byinstancia_usuario: function(id_usuario) {
            let th = this;
            axios
                .get( GLOBAL_APISERVER + "/private/superadmin/modulosvistas/checked/byinstanciausuario/?instancia=" 
                    + this.id_instancia + "&usuario=" + id_usuario)
                .then(response => {
                    if(response.data.response === "error") return;
                    this.permisos_modulos_vistas = response.data.data;
                    //console.log(this.permisos_modulos_vistas);
                    this.$nextTick(() => {
                        if(!th.aux_listener_permisos_modulos_vistas) {
                            console.log("render");
                            th.listener_switch_modulos();
                            th.listener_switch_vistas();
                        }
                        th.aux_listener_permisos_modulos_vistas = 1;
                    })
                })
                .catch(error => {
                    console.log(error)
                })
        },
        listener_switch_modulos: function () {
            let th = this;
            $( ".switch-modulo" ).change(function() {
                var obj_modulo_instancia = {
                    ID_INSTANCIA:th.id_instancia,
                    ID_MODULO:$(this).attr("modulo"),
                    ID_USUARIO: th.usuario_selected.id
                }
                // let re = th.permisos_vistas.findIndex((permiso) => permiso.ID_MODULO == obj_modulo_instancia.ID_MODULO);
                // console.log(re);
                // console.log(th.permisos_vistas);
                // th.permisos_vistas[re].checked = !th.permisos_vistas[re].checked;
                // console.log(th.permisos_vistas);
                console.log(obj_modulo_instancia);
                if ($(this).is(':checked')) { // Método POST
                    axios
                        .post( GLOBAL_APISERVER + "/private/superadmin/intancia-usuario-modulo/", obj_modulo_instancia )
                        .then(response => {
                            if (response.data.response == "success") {
                                toastr.success( response.data.message, 'CORRECTO');
                                th.obtener_modulos_vistas_byinstancia_usuario(th.usuario_selected.id);
                            } else if (response.data.response == "warning") {
                                return toastr.success( response.data.message, 'ADVERTENCIA');
                            } else if (response.data.response == "error") {
                                return toastr.error( response.data.message, 'ERROR');
                            }
                        })
                        .catch(error => {
                            console.log(error);
                        })
                } else { // Método DELETE
                    axios
                        .delete( GLOBAL_APISERVER + "/private/superadmin/intancia-usuario-modulo/", {data: obj_modulo_instancia } )
                        .then(response => {
                            if (response.data.response == "success") {
                                toastr.success( response.data.message, 'CORRECTO');
                                th.obtener_modulos_vistas_byinstancia_usuario(th.usuario_selected.id);
                            } else if (response.data.response == "warning") {
                                return toastr.success( response.data.message, 'ADVERTENCIA');
                            } else if (response.data.response == "error") {
                                return toastr.error( response.data.message, 'ERROR');
                            }
                        })
                        .catch(error => {
                            console.log(error);
                        })
                }  
            });
        },
        limpiar_modal_nuevo_usuario: function() {
            this.usuario_a_agregar ={};
            this.usuario_a_agregar.NOMBRE = "";
            this.usuario_a_agregar.USUARIO = "";
            this.usuario_a_agregar.EMAIL = "";
            this.usuario_a_agregar.NOTAS = "";
        },
        listener_switch_vistas: function () {
            let th = this;
            $( ".switch-vista" ).change(function() {
                var obj_modulo_instancia = {
                    ID_INSTANCIA:th.id_instancia,
                    ID_USUARIO: th.usuario_selected.id,
                    ID_VISTA:$(this).attr("vista"),
                }
                console.log(obj_modulo_instancia);
                if ($(this).is(':checked')) { // Método POST
                    axios
                        .post( GLOBAL_APISERVER + "/private/superadmin/intancia-usuario-vista/", obj_modulo_instancia )
                        .then(response => {
                            if (response.data.response == "success") {
                                toastr.success( response.data.message, 'CORRECTO');
                                //location.reload();
                            } else if (response.data.response == "warning") {
                                return toastr.success( response.data.message, 'ADVERTENCIA');
                            } else if (response.data.response == "error") {
                                return toastr.error( response.data.message, 'ERROR');
                            }
                        })
                        .catch(error => {
                            console.log(error);
                        })
                } else { // Método DELETE
                    axios
                        .delete( GLOBAL_APISERVER + "/private/superadmin/intancia-usuario-vista/", {data: obj_modulo_instancia } )
                        .then(response => {
                            if (response.data.response == "success") {
                                toastr.success( response.data.message, 'CORRECTO');
                                //location.reload();
                            } else if (response.data.response == "warning") {
                                return toastr.success( response.data.message, 'ADVERTENCIA');
                            } else if (response.data.response == "error") {
                                return toastr.error( response.data.message, 'ERROR');
                            }
                        })
                        .catch(error => {
                            console.log(error);
                        })
                }  
            });
        },
    },
});