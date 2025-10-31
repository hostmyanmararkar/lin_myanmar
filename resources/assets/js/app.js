/**
 * First we will load all of this project's JavaScript dependencies which
 * includes Vue and other libraries. It is a great starting point when
 * building robust, powerful web applications using Vue and Laravel.
 */

require('./bootstrap');
require('./custom');

window.Vue = require('vue');

import vSelect from 'vue-select'
import VueSelect from 'vue-select'
Vue.component('v-select', vSelect);
Vue.component('v-select', VueSelect.VueSelect);

// Vue Router
import VueRouter from 'vue-router'
Vue.use(VueRouter)

// CK Editor
import CKEditor from '@ckeditor/ckeditor5-vue';
Vue.use(CKEditor);

// V Form
import {
    Form,
    HasError,
    AlertError
} from "vform"
import objectToFormData from 'object-to-formdata'
window.Form = Form;
window.objectToFormData = objectToFormData;
Vue.component(HasError.name, HasError);
Vue.component(AlertError.name, AlertError);

// Sweet Alert 2
import Swal from 'sweetalert2'
window.Swal = Swal;

const routes = [{
        path: '/',
        component: require('./components/Dashboard.vue').default
    },
    {
        path: '/pages',
        component: require('./components/Pages.vue').default
    },
    {
        path: '/news',
        component: require('./components/News.vue').default
    },
    {
        path: '/categories',
        component: require('./components/Categories.vue').default
    },
    {
        path: '/properties/today',
        component: require('./components/properties/Today.vue').default
    },
    {
        path: '/slides',
        component: require('./components/Slides.vue').default
    },
]

const router = new VueRouter({
    // mode: 'history',
    routes // short for `routes: routes`
})

/**
 * Next, we will create a fresh Vue application instance and attach it to
 * the page. Then, you may begin adding components to this application
 * or customize the JavaScript scaffolding to fit your unique needs.
 */

// Vue.component('example-component', require('./components/ExampleComponent.vue'));

const app = new Vue({
    el: '#app',
    router
});

Vue.config.productionTip = false;
Vue.config.devtools = false;
Vue.config.debug = false;
Vue.config.silent = true;