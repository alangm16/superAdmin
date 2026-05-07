axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests 
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        vistas_seleccionadas:[],
    },
    mounted: function(){
        // minimiza la barra izquierda
        $("#kt_body").addClass("kt-primary--minimize aside-minimize"); 
    },
    methods: {
        show_vistas(_modulo){
            console.log(all_modules_and_views[_modulo]);
            this.vistas_seleccionadas = all_modules_and_views[_modulo];
        }
    },
});