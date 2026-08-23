<?php

// Tableau de bord.

route(
    'GET',
    '/admin/dashboard',
    fn() => (new AdminController)->dashboard()
);

// Gestion des employés.

route(
    'GET',
    '/admin/employees',
    fn() => (new AdminController)->employees()
);

route(
    'GET',
    '/admin/employees/{id}/edit',
    fn($id) => (new AdminController)->editEmployee($id)
);

route(
    'POST',
    '/admin/employees/{id}/edit',
    fn($id) => (new AdminController)->updateEmployee($id)
);

route(
    'POST',
    '/admin/employees/{id}/delete',
    fn($id) => (new AdminController)->deleteEmployee($id)
);

// Gestion des partenaires.

route(
    'GET',
    '/admin/partners',
    fn() => (new AdminController)->partners()
);

route(
    'POST',
    '/admin/partners/{id}/approve',
    fn($id) => (new AdminController)->approvePartner($id)
);

route(
    'GET',
    '/admin/partners/{id}/edit',
    fn($id) => (new AdminController)->editPartner($id)
);

route(
    'POST',
    '/admin/partners/{id}/edit',
    fn($id) => (new AdminController)->updatePartner($id)
);

route(
    'POST',
    '/admin/partners/{id}/suspend',
    fn($id) => (new AdminController)->suspendPartner($id)
);

route(
    'POST',
    '/admin/partners/{id}/delete',
    fn($id) => (new AdminController)->deletePartner($id)
);

// Gestion des offres.

route(
    'GET',
    '/admin/offers',
    fn() => (new AdminController)->offers()
);

route(
    'POST',
    '/admin/offers/{id}/approve',
    fn($id) => (new AdminController)->approveOffer($id)
);

route(
    'POST',
    '/admin/offers/{id}/reject',
    fn($id) => (new AdminController)->rejectOffer($id)
);

route(
    'GET',
    '/admin/offers/{id}/edit',
    fn($id) => (new AdminController)->editOffer($id)
);

route(
    'POST',
    '/admin/offers/{id}/edit',
    fn($id) => (new AdminController)->updateOffer($id)
);

route(
    'POST',
    '/admin/offers/{id}/delete',
    fn($id) => (new AdminController)->deleteOffer($id)
);

// Gestion des demandes.

route(
    'GET',
    '/admin/applications',
    fn() => (new AdminController)->applications()
);

route(
    'POST',
    '/admin/applications/{id}/status',
    fn($id) => (new ApplicationController)->updateStatus($id)
);

route(
    'GET',
    '/admin/applications/{id}/edit',
    fn($id) => (new AdminController)->editApplication($id)
);

route(
    'POST',
    '/admin/applications/{id}/edit',
    fn($id) => (new AdminController)->updateApplication($id)
);

route(
    'POST',
    '/admin/applications/{id}/delete',
    fn($id) => (new AdminController)->deleteApplication($id)
);

// Gestion des catégories.

route(
    'GET',
    '/admin/categories',
    fn() => (new AdminController)->categories()
);

route(
    'POST',
    '/admin/categories',
    fn() => (new AdminController)->categories()
);