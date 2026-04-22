import { createRouter, createWebHistory } from "vue-router";
import frontendRoutes from './frontend';
import backendRoutes from './backend';

const routes = [
    ...frontendRoutes,
    ...backendRoutes,
    {
        path: "/portal/role1",
        component: () => import("../components/ExampleComponent.vue"),
    },
];

export default createRouter({
    history: createWebHistory(),
    routes,
});