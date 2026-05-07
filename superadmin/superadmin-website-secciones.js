axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
	el: '#vue-content',
    data: {
        vistaNuevo: true,
        secciones: {},
        seccion: {
            ID_SITIO:id_website,
            PAGINA:"",
            NOMBRE:"",
            KEY:"",
            ID_TIPO:"",
            AGRUPACION:"",
            TITULO_AGRUPACION:"",
        },
        opcion_guardado:"",
        catalogo_tipos:[
            {ID:1, TIPO:"texto"}, {ID:2, TIPO:"html"}, {ID:3, TIPO:"imagen"}, {ID:4, TIPO:"link"}, {ID:5, TIPO:"video"}, {ID:6, TIPO:"blog"}, {ID:7, TIPO:"producto"}, {ID:9, TIPO:"crowfounding"}, {ID:12, TIPO:"color"},
        ],
        
    },
    mounted: function() { // init
        $("#kt_body").addClass("kt-primary--minimize aside-minimize");
        this.obtener_secciones();
    },
    methods: {
        obtener_secciones: function() {
        	let th = this;
        	axios
        	.get(
        		GLOBAL_APISERVER + '/private/website/secciones/?id_website='+id_website
        		)
        	.then(response => {
        		this.secciones= response.data.data;

                console.log(response.data.data);

                $(function () {
                    $('[data-toggle="tooltip"]').tooltip()
                });

        	})
        	.catch(function (error) {
        		console.log(error);
        	});
        },
        obtener_una_seccion: function(id_seccion) {
            let th = this;
            axios
            .get(
                GLOBAL_APISERVER + '/private/website/seccion/?id_seccion='+id_seccion
                )
            .then(response => {
                this.seccion = response.data.data;
            })
            .catch(function (error) {
                console.log(error);
            });
        },
        show_modal_seccion:function(_op, _id, _pagina, _agrupacion, _titulo_agrupacion){
            $("#modal-seccion").modal("dispose");
            if (_op == "insertar") {
                $("#modal-seccion-label").html("Agregar sección");
                this.seccion.PAGINA = _pagina;
                this.seccion.AGRUPACION = _agrupacion;
                this.seccion.TITULO_AGRUPACION = _titulo_agrupacion;
                console.log(_pagina);
                console.log(_agrupacion);
                console.log(_titulo_agrupacion);
            }
            else if (_op == "editar") {
                $("#modal-seccion-label").html("Editar sección");
                this.obtener_una_seccion(_id);
            }
            else if (_op == "copiar") {
                $("#modal-seccion-label").html("Copiar sección");
                this.obtener_una_seccion(_id);
            }
            this.opcion_guardado = _op;
            $("#modal-seccion").modal("show");
        },
        guardar_seccion: function(){
            if (this.opcion_guardado == "insertar") {
                this.insertar_seccion();
            }
            else if (this.opcion_guardado == "editar") {
                this.editar_seccion();
            }
            else if (this.opcion_guardado == "copiar") {
                this.insertar_seccion();
            }
        },
        insertar_seccion: function() {
            let th = this;
            this.seccion.VALOR = '';
            if (this.seccion.ID_TIPO == 4) {
                this.seccion.VALOR = '{"texto":"","link":"#"}';
            }
            axios.post(GLOBAL_APISERVER + '/private/website/seccion/', this.seccion
                ).then(function(response) {
                    console.log(response);
                    th.obtener_secciones();
                    if (response.data.response == "success") {
                        Swal.fire("¡Excelente!", "Sección agregada", "success").then((result) => {
                            if (result.isConfirmed) {
                                $("#modal-seccion").modal("hide");
                            }
                        });
                    }
                    else{
                        toastr.error(response.data.message);
                    }
                })
                .catch(function(error){
                    console.log(error);
                });
        }, 
        editar_seccion: function() {
            let th = this;
            this.seccion.VALOR = '';
            if (this.seccion.ID_TIPO == 4) {
                this.seccion.VALOR = '{"texto":"","link":"#"}';
            }
            axios.put(GLOBAL_APISERVER + '/private/website/seccion/', this.seccion
                ).then(function(response) {
                    console.log(response);
                    th.obtener_secciones();
                    if (response.data.response == "success") {
                        Swal.fire("¡Excelente!", "Sección actualizada", "success");
                        $("#modal-seccion").modal("hide");
                    }
                    else{
                        toastr.error(response.data.message);
                    }
                })
                .catch(function(error){
                    console.log(error);
                });
        }, 
        mover_seccion: function(_pos, _id) {
            axios.get(GLOBAL_APISERVER + '/private/website/seccion/mover/?pos='+_pos+'&seccion='+_id)
                .then(response => {
                    console.log(response);
                    this.obtener_secciones();
                    // if (response.data.response == "success") {
                    //     Swal.fire("¡Excelente!", "Sección actualizada", "success");
                    // }
                    // else{
                    //     toastr.error(response.data.message);
                    // }
                })
                .catch(function(error){
                    console.log(error);
                });
        },
    }
});