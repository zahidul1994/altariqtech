import { createRouter, createWebHistory } from "vue-router";
import backendRoutes from './backend';

const routes = [
    ...backendRoutes,
   
];

export default createRouter({
    history: createWebHistory(),
    routes,
});