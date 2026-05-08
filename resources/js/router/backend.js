 export default [
    
    {
        path: "/portal/blog",
        component: () => import("../components/backends/blog/List.vue"),
    },
   
   {
        path: "/portal/blog/create",
        component: () => import("../components/backends/blog/Add.vue"),
    },
   {
        path: "/portal/duplicate-blog/:id",
        component: () => import("../components/backends/blog/Duplicate.vue"),
    },
   {
        path: "/portal/blog/:id/edit",
        component: () => import("../components/backends/blog/Edit.vue"),
    },
    {
        path: "/portal/gallery",
        component: () => import("../components/backends/gallery/List.vue"),
    },
   
   {
        path: "/portal/gallery/create",
        component: () => import("../components/backends/gallery/Add.vue"),
    },
   {
        path: "/portal/duplicate-gallery/:id",
        component: () => import("../components/backends/gallery/Duplicate.vue"),
    },
   {
        path: "/portal/gallery/:id/edit",
        component: () => import("../components/backends/gallery/Edit.vue"),
    },
    {
        path: "/portal/category",
        component: () => import("../components/backends/category/List.vue"),
    },
   
   {
        path: "/portal/category/create",
        component: () => import("../components/backends/category/Add.vue"),
    },
   {
        path: "/portal/duplicate-category/:id",
        component: () => import("../components/backends/category/Duplicate.vue"),
    },
   {
        path: "/portal/category/:id/edit",
        component: () => import("../components/backends/category/Edit.vue"),
    },
    {
        path: "/portal/page",
        component: () => import("../components/backends/page/List.vue"),
    },
   
   {
        path: "/portal/page/create",
        component: () => import("../components/backends/page/Add.vue"),
    },
   {
        path: "/portal/duplicate-page/:id",
        component: () => import("../components/backends/page/Duplicate.vue"),
    },
   {
        path: "/portal/page/:id/edit",
        component: () => import("../components/backends/page/Edit.vue"),
    },
   
    {
        path: "/portal/service",
        component: () => import("../components/backends/service/List.vue"),
    },
   
   {
        path: "/portal/service/create",
        component: () => import("../components/backends/service/Add.vue"),
    },
   {
        path: "/portal/duplicate-service/:id",
        component: () => import("../components/backends/service/Duplicate.vue"),
    },
   {
        path: "/portal/service/:id/edit",
        component: () => import("../components/backends/service/Edit.vue"),
    },

    {
        path: "/portal/order",
        component: () => import("../components/backends/order/List.vue"),
    },
    {
        path: "/portal/order/create",
        component: () => import("../components/backends/order/Add.vue"),
    },
    {
        path: "/portal/duplicate-order/:id",
        component: () => import("../components/backends/order/Duplicate.vue"),
    },
    {
        path: "/portal/order/:id/edit",
        component: () => import("../components/backends/order/Edit.vue"),
    },
{
  path: '/portal/order/:id', 
  component: () => import('@/components/backends/order/Show.vue'),
  meta: { requiresAuth: true }
},
{
    path: "/portal/order-review/:id",
    component: () => import("../components/backends/order/Review.vue"),
},
{
    path: "/portal/review",
    component: () => import("../components/backends/review/List.vue"),
}
];
  
