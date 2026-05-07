axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests
var app = new Vue({
    el: '#vue-content',
    data: {
        vistaNuevoModulo: true,
        id_modulo: null,
        nombre: null,
        key: null,
        icono_v2: null,
        etiqueta: null,
        descripcion: null,
        orden: null
    },
    mounted: function() {
        $("#kt_body").addClass("kt-primary--minimize aside-minimize");
        // Valida si hay un Id
        if(id_modulo) {
            this.id_modulo = id_modulo;
            this.vistaNuevoModulo = false;
            this.obtener_modulo();
        }
    },
    methods: {
        obtener_modulo: function() {
            let th = this;
            axios
            .get(
                GLOBAL_APISERVER + '/private/superadmin/modulo/?id_modulo=' + this.id_modulo)
            .then(response => {
                let { response: res } = response.data;
                if(res === "error") return "Algo salio mal";
                let modulo = response.data.data;
                this.nombre = modulo.NOMBRE;
                this.etiqueta = modulo.ETIQUETA;
                this.key = modulo.KEY;
                this.icono_v2 = modulo.ICONO_V2;
                this.descripcion    = modulo.DESCRIPCION;
                this.orden = modulo.ORDEN;
            })
            .catch(function (error) {
                console.log(error);
            });
        },
        guardar_modulo: function(opcion) {
            if(!this.nombre) return toastr.error("Agrega el campo nombre");
            let th = this;
            let post_data = {
                NOMBRE: this.nombre,
                KEY: this.key,
                ICONO_V2: this.icono_v2,
                ETIQUETA: this.etiqueta,
                DESCRIPCION: this.descripcion,
                ORDEN: this.orden
            }
            axios.post(GLOBAL_APISERVER + '/private/superadmin/modulo/', post_data
                ).then(function(response) {
                    if (response.data.response == "success") {
                        Swal.fire({
                            title: "¡Excelente!",
                            text: "Cliente Guardado",
                            icon: "success",
                            comfirmButtonText: "Ok"
                        }).then(result => {
                            if (result.isConfirmed) {
                                th.opciones(opcion);
                            }else{
                                th.opciones(opcion);
                            }
                        })
                    }
                    else{
                        toastr.error(response.data.message);
                    }
                })
                .catch(function(error){
                    console.log(error);
                });
        },
        editar_modulo: function(opcion) {
            if(!this.nombre) return toastr.error("Agrega el campo nombre");
            let th = this;
            let put_data = {
                ID: this.id_modulo,
                NOMBRE: this.nombre,
                KEY: this.key,
                ETIQUETA: this.etiqueta,
                ICONO_V2: this.icono_v2,
                DESCRIPCION: this.descripcion,
                ORDEN: this.orden

            }
            axios.put(GLOBAL_APISERVER + '/private/superadmin/modulo/', put_data
                ).then(function(response) {
                    if(response.data.response === "success"){
                        Swal.fire({
                            title: "¡Excelente!",
                            text: "Cliente Actualizado",
                            icon: "success",
                            comfirmButtonText: "Ok"
                        }).then(result => {
                            if (result.isConfirmed) {
                                th.opciones(opcion);
                            }else{
                                th.opciones(opcion);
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
        opciones(opcion){
            //Actualizar y Seguir
            if(opcion === 1) { return this.obtener_modulo(); }
            
            //Guardar/Actualizar y Agregar Nuevo
            if(opcion === 2) { return location.href ="./?view=superadmin-modulo&menu=superadmin-modulo"; }
        
            //Guardar/Actualizar y Salir
            if(opcion === 3) { location.href ="./?view=superadmin-modulos&menu=superadmin-modulos"; }
        },
    }
});