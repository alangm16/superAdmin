axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
	el: '#vue-content',
    data: {
    	vistaNuevoCliente: true,
    	id_cliente: null,
        nombre: null
    },
    mounted: function() {
        // Valida si hay un Id
        $("#kt_body").addClass("kt-primary--minimize aside-minimize");
        if(id_cliente) {
        	this.id_cliente = id_cliente;
            this.vistaNuevoCliente = false;
        	this.obtener_cliente();
        }
    },
    methods: {
        obtener_cliente: function() {
        	let th = this;
        	axios
        	.get(
        		GLOBAL_APISERVER + '/private/superadmin/cliente/?id_cliente=' + this.id_cliente)
        	.then(response => {
                let { response: res } = response.data;
                if(res === "error") return "Algo salio mal";
        		let cliente = response.data.data;
        		this.nombre = cliente.NOMBRE;
        	})
        	.catch(function (error) {
        		console.log(error);
        	});
        },
        guardar_cliente: function(opcion) {
            if(!this.nombre) return toastr.error("Agrega el campo nombre");
            let th = this;
            let post_data = {
            	NOMBRE: this.nombre
            }
            axios.post(GLOBAL_APISERVER + '/private/superadmin/cliente/', post_data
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
        editar_cliente: function(opcion) {
            if(!this.nombre) return toastr.error("Agrega el campo nombre");
            let th = this;
    		let put_data = {
                ID: this.id_cliente,
    			NOMBRE: this.nombre
            }
            axios.put(GLOBAL_APISERVER + '/private/superadmin/cliente/', put_data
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
            if(opcion === 1) { return this.obtener_cliente(); }
    		
    		//Guardar/Actualizar y Agregar Nuevo
            if(opcion === 2) { return location.href ="./?view=superadmin-cliente&menu=superadmin-cliente"; }
    	
    		//Guardar/Actualizar y Salir
            if(opcion === 3) { location.href ="./?view=superadmin-clientes&menu=superadmin-clientes"; }
    	},
    }
});