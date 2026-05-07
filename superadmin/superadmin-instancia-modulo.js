axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        id_instancia: null,
        instancia: {nombre: ""}
    },
    mounted:function() {
        $("#kt_body").addClass("kt-primary--minimize aside-minimize");
        if(id_instancia) {
            this.id_instancia = id_instancia;
            this.obtener_instancia();
            this.listener_switch_modulos();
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
        listener_switch_modulos: function () {
            $( ".switch-modulo" ).change(function() {
                // console.log("instancia: " + $(this).attr("instancia"));
                // console.log("modulo: " + $(this).attr("modulo"));
                // console.log($(this).is(':checked'));
            
                var obj_modulo_instancia = {
                    ID_INSTANCIA:$(this).attr("instancia"),
                    ID_MODULO:$(this).attr("modulo")
                }
                
                if ($(this).is(':checked')) { // Método POST
                    axios
                        .post( GLOBAL_APISERVER + "/private/superadmin/intancia-modulo/", obj_modulo_instancia )
                        .then(response => {
                            if (response.data.response == "success") {
                                toastr.success( response.data.message, 'CORRECTO');
                            } else if (response.data.response == "warning") {
                                toastr.success( response.data.message, 'ADVERTENCIA');
                            } else if (response.data.response == "error") {
                                toastr.error( response.data.message, 'ERROR');
                            }
                        })
                        .catch(error => {
                            console.log(error);
                        })
                } else { // Método DELETE
                    axios
                        .delete( GLOBAL_APISERVER + "/private/superadmin/intancia-modulo/", {data: obj_modulo_instancia } )
                        .then(response => {
                            if (response.data.response == "success") {
                                toastr.success( response.data.message, 'CORRECTO');
                            } else if (response.data.response == "warning") {
                                toastr.success( response.data.message, 'ADVERTENCIA');
                            } else if (response.data.response == "error") {
                                toastr.error( response.data.message, 'ERROR');
                            }
                        })
                        .catch(error => {
                            console.log(error);
                        })
                }                
            });
        }
    },
});