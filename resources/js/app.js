import "./bootstrap";
import router from "./router/router";
import { createPinia } from 'pinia'
import vSelect from 'vue-select'
import { createApp } from "vue";
import App from "./App.vue";
import gsap from "gsap";
import Permissions from './mixins/Permissions.vue';
import { MorphSVGPlugin } from "gsap/MorphSVGPlugin";
import { ScrollTrigger } from "gsap/ScrollTrigger";
import { ScrollToPlugin } from "gsap/ScrollToPlugin";
window.ScrollTrigger = ScrollTrigger;
window.MorphSVGPlugin = MorphSVGPlugin;
window.gsap = gsap;
gsap.registerPlugin(ScrollTrigger, ScrollToPlugin, MorphSVGPlugin);
const pinia = createPinia();
createApp(App).mixin(Permissions).component("v-select", vSelect).use(pinia).use(router).mount("#app");

