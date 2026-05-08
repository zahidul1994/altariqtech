<?php

namespace App\Service;

class PermissionService
{
     public static  function menuPermissionNames()
     {
          return  [
         [
    "path" => "#",
    "name" => "Dashboard",
    "meta" => "dashboards",
    "icon" => "ni ni-tv-2",
    "color" => "text-danger",
    "children" => [
        [
            "name" => "Dashboard",
            "meta" => "dashboard",
            "icon" => "fas fa-tachometer-alt",
            "color" => "text-info",
            "permissions" => [
                "dashboards",
                "dashboard",
                "dashboard-list",
            ]
        ],
    ],
],
[
    "path" => "#",
    "name" => "Orders",
    "meta" => "order",
    "icon" => "fas fa-shopping-cart",
    "color" => "text-info",
    "children" => [
       [
           "name" => " Order",
           "meta" => "order",
           "icon" => "fas fa-shopping-cart",
           "color" => "text-info",
           "permissions" => [
               "order-list",
               "order-create",
               "order-edit",
               "order-delete",
           ]
       ],
       
       ],   
        
   
],
[
    "path" => "#",
    "name" => "Services",
    "meta" => "service",
    "icon" => "fas fa-cogs",
    "color" => "text-primary",
    "children" => [
       [
           "name" => "Service List",
           "meta" => "service",
           "icon" => "fas fa-cogs",
           "color" => "text-info",
           "permissions" => [
               "service-list",
               "service-create",
               "service-edit",
               "service-delete",
           ]
       ]
    ],
],
[
    "path" => "#",
    "name" => "Review",
    "meta" => "review",
    "icon" => "fas fa-thumbs-up",
    "color" => "text-info",
    "children" => [
       [
           "name" => "Review List",
           "meta" => "review",
           "icon" => "fas fa-thumbs-up",
           "color" => "text-info",
           "permissions" => [
               "review-list",
               "review-create",
               "review-edit",
               "review-delete",
           ]
       ]
    ],
],

[
    "path" => "#",
    "name" => "User Role",
    "meta" => "roles",
    "icon" => "fas fa-users-cog",
    "color" => "text-info",
    "children" => [
        [
            "name" => "Role",
            "meta" => "role",
            "icon" => "fas fa-user-shield",
            "color" => "text-info",
            "permissions" => [
                "role-list",
                "role-create",
                "role-edit",
                "role-delete",
            ]
        ],
        [
            "name" => "User",
            "meta" => "user",
            "icon" => "fas fa-user",
            "color" => "text-info",
            "permissions" => [
                "user-list",
                "user-create",
                "user-edit",
                "user-delete",
            ]
        ],
    ],
],



[
    "path" => "#",
    "name" => "Articles",
    "meta" => "articles",
    "icon" => "fas fa-newspaper",
    "color" => "text-info",
    "children" => [
       [
           "name" => "Blog ",
           "meta" => "blog",
           "icon" => "fas fa-newspaper",
           "color" => "text-info",
           "permissions" => [
               "blog-list",
               "blog-create",
               "blog-edit",
               "blog-delete",
           ]
       ],
       
       [
           "name" => "Category",
           "meta" => "category",
           "icon" => "fas fa-tags",
           "color" => "text-info",
           "permissions" => [
               "category-list",
               "category-create",
               "category-edit",
               "category-delete",
           ]
       ],
      
        
    ],
],
[
    "path" => "#",
    "name" => "Slider",
    "meta" => "slider-management",
    "icon" => "fas fa-images",
    "color" => "text-info",
    "children" => [
       [
           "name" => "Slider Management",
           "meta" => "slider-management",
           "icon" => "fas fa-images",
           "color" => "text-info",
           "permissions" => [
               "slider-management-list",
               "slider-management-create",
               "slider-management-edit",
               "slider-management-delete",
           ]
       ]
    ],
],


[
    "path" => "#",
    "name" => "Page",
    "meta" => "page",
    "icon" => "fas fa-address-book",
    "color" => "text-primary",
    "children" => [
       [
           "name" => "Page List",
           "meta" => "page",
           "icon" => "fas fa-address-book",
           "color" => "text-info",
           "permissions" => [
               "page-list",
               "page-create",
               "page-edit",
               "page-delete",
           ]
       ]
    ],
],
[
    "path" => "#",
    "name" => "Gallery",
    "meta" => "gallery",
    "icon" => "fas fa-images",
    "color" => "text-primary",
    "children" => [
       [
           "name" => "Gallery List",
           "meta" => "gallery",
           "icon" => "fas fa-images",
           "color" => "text-info",
           "permissions" => [
               "gallery-list",
               "gallery-create",
               "gallery-edit",
               "gallery-delete",
           ]
       ]
    ],
],


[
    "path" => "#",
    "name" => "Reports",
    "meta" => "reports",
    "icon" => "fas fa-chart-bar",
    "color" => "text-info",
    "children" => [
       [
           "name" => "Order Report",
           "meta" => "order-report",
           "icon" => "fas fa-cube",
           "color" => "text-info",
           "permissions" => [
               "reports",
               "order-report-list",
              ]
       ],
       
      
        
    ],
],


[
    "path" => "#",
    "name" => "Contact",
    "meta" => "contact",
    "icon" => "fas fa-address-book",
    "color" => "text-primary",
    "children" => [
       [
           "name" => "Contact List",
           "meta" => "contact",
           "icon" => "fas fa-address-book",
           "color" => "text-info",
           "permissions" => [
               "contact-list",
               "contact-create",
               "contact-edit",
               "contact-delete",
           ]
       ]
    ],
],
[
    "path" => "#",
    "name" => "Setup",
    "meta" => "setups",
    "icon" => "fas fa-cog",
    "color" => "text-info",
    "children" => [
       [
           "name" => "Setting",
           "meta" => "setting",
           "icon" => "fas fa-cogs",
           "color" => "text-info",
           "permissions" => [
               "setting-list",
               "setting-create",
              
           ]
       ],
      
       [
           "name" => "Command",
           "meta" => "command",
           "icon" => "fas fa-terminal",
           "color" => "text-info",
           "permissions" => [
               "command-list",
               "command-create",
              
           ]
       ],
      
       [
           "name" => "Database",
           "meta" => "database",
           "icon" => "fas fa-download",
           "color" => "text-info",
           "permissions" => [
               "database-list",
               "database-create",
               "database-edit",
               "database-delete",
              
           ]
       ],
      
        
    ],
],
];

     }
}
