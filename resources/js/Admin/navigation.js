export default [
  {
    component: 'CNavItem',
    name: 'Dashboard',
    to: '/admin/dashboard',
    icon: 'cil-speedometer',
  },
  {
    component: 'CNavTitle',
    name: 'Catalog Management',
  },
  {
    component: 'CNavGroup',
    name: 'Products',
    to: '/admin/products',
    icon: 'cil-tags',
    permission: 'products.view',
    items: [
      {
        component: 'CNavItem',
        name: 'All Products',
        to: '/admin/products',
        permission: 'products.view',
      },
      {
        component: 'CNavItem',
        name: 'Add New',
        to: '/admin/products/create',
        permission: 'products.create',
      },
      {
        component: 'CNavItem',
        name: 'Categories',
        to: '/admin/categories',
        permission: 'categories.view',
      },
      {
        component: 'CNavItem',
        name: 'Brands',
        to: '/admin/brands',
        permission: 'brands.view',
      },
    ],
  },
  {
    component: 'CNavTitle',
    name: 'Sales Management',
  },
  {
    component: 'CNavItem',
    name: 'Orders',
    to: '/admin/orders',
    icon: 'cil-cart',
    permission: 'orders.view',
    badge: {
      color: 'danger',
      text: 'NEW',
    },
  },
  {
    component: 'CNavItem',
    name: 'Customers',
    to: '/admin/customers',
    icon: 'cil-people',
    permission: 'customers.view',
  },
  {
    component: 'CNavGroup',
    name: 'Promotions',
    to: '/admin/promotions',
    icon: 'cil-gift',
    permission: 'promotions.view',
    items: [
      {
        component: 'CNavItem',
        name: 'Coupons',
        to: '/admin/promotions/coupons',
      },
      {
        component: 'CNavItem',
        name: 'Flash Sales',
        to: '/admin/promotions/flash-sales',
      },
      {
        component: 'CNavItem',
        name: 'Loyalty Points',
        to: '/admin/promotions/loyalty',
      },
    ],
  },
  {
    component: 'CNavTitle',
    name: 'Operations',
  },
  {
    component: 'CNavGroup',
    name: 'Shipping',
    to: '/admin/shipping',
    icon: 'cil-truck',
    permission: 'shipping.view',
    items: [
      {
        component: 'CNavItem',
        name: 'Shipping Methods',
        to: '/admin/shipping/methods',
      },
      {
        component: 'CNavItem',
        name: 'Shipping Zones',
        to: '/admin/shipping/zones',
      },
    ],
  },
  {
    component: 'CNavItem',
    name: 'Payments',
    to: '/admin/payments',
    icon: 'cil-credit-card',
    permission: 'payments.view',
  },
  {
    component: 'CNavItem',
    name: 'Reviews',
    to: '/admin/reviews',
    icon: 'cil-star',
    permission: 'reviews.view',
  },
  {
    component: 'CNavTitle',
    name: 'Content Management',
  },
  {
    component: 'CNavGroup',
    name: 'CMS',
    to: '/admin/cms',
    icon: 'cil-file',
    permission: 'cms.view',
    items: [
      {
        component: 'CNavItem',
        name: 'Pages',
        to: '/admin/cms/pages',
      },
      {
        component: 'CNavItem',
        name: 'Blog Posts',
        to: '/admin/cms/posts',
      },
      {
        component: 'CNavItem',
        name: 'Banners',
        to: '/admin/cms/banners',
      },
    ],
  },
  {
    component: 'CNavTitle',
    name: 'Analytics',
  },
  {
    component: 'CNavGroup',
    name: 'Reports',
    to: '/admin/reports',
    icon: 'cil-chart',
    permission: 'reports.view_sales',
    items: [
      {
        component: 'CNavItem',
        name: 'Sales Reports',
        to: '/admin/reports/sales',
      },
      {
        component: 'CNavItem',
        name: 'Inventory Reports',
        to: '/admin/reports/inventory',
      },
      {
        component: 'CNavItem',
        name: 'Customer Reports',
        to: '/admin/reports/customers',
      },
    ],
  },
  {
    component: 'CNavTitle',
    name: 'System',
  },
  {
    component: 'CNavGroup',
    name: 'Settings',
    to: '/admin/settings',
    icon: 'cil-settings',
    permission: 'settings.view',
    items: [
      {
        component: 'CNavItem',
        name: 'General Settings',
        to: '/admin/settings/general',
      },
      {
        component: 'CNavItem',
        name: 'Admin Users',
        to: '/admin/settings/admins',
        permission: 'settings.manage_admins',
      },
      {
        component: 'CNavItem',
        name: 'Roles & Permissions',
        to: '/admin/settings/roles',
        permission: 'settings.manage_roles',
      },
      {
        component: 'CNavItem',
        name: 'Tax Settings',
        to: '/admin/settings/tax',
      },
    ],
  },
];
