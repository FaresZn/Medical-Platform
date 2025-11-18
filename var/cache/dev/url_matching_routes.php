<?php

/**
 * This file has been auto-generated
 * by the Symfony Routing Component.
 */

return [
    false, // $matchHost
    [ // $staticRoutes
        '/admin/appointments' => [[['_route' => 'admin_appointments', '_controller' => 'App\\Controller\\Admin\\AdminAppointmentController::index'], null, null, null, true, false, null]],
        '/admin/doctors' => [[['_route' => 'admin_doctors', '_controller' => 'App\\Controller\\Admin\\AdminDoctorController::index'], null, null, null, true, false, null]],
        '/admin/doctors/new' => [[['_route' => 'admin_doctors_new', '_controller' => 'App\\Controller\\Admin\\AdminDoctorController::new'], null, null, null, false, false, null]],
        '/admin/patients' => [[['_route' => 'admin_patients', '_controller' => 'App\\Controller\\Admin\\AdminPatientController::index'], null, null, null, true, false, null]],
        '/admin' => [[['_route' => 'app_admin', '_controller' => 'App\\Controller\\AdminController::index'], null, null, null, false, false, null]],
        '/admin/dashboard' => [[['_route' => 'admin_dashboard', '_controller' => 'App\\Controller\\AdminDashboardController::index'], null, null, null, false, false, null]],
        '/appointment/request' => [[['_route' => 'appointment_request', '_controller' => 'App\\Controller\\AppointmentController::request'], null, null, null, false, false, null]],
        '/appointment/success' => [[['_route' => 'appointment_request_success', '_controller' => 'App\\Controller\\AppointmentController::success'], null, null, null, false, false, null]],
        '/doctor' => [[['_route' => 'app_doctor', '_controller' => 'App\\Controller\\DoctorController::index'], null, null, null, false, false, null]],
        '/doctor/dashboard' => [[['_route' => 'doctor_dashboard', '_controller' => 'App\\Controller\\DoctorDashboardController::index'], null, null, null, false, false, null]],
        '/' => [[['_route' => 'app_home', '_controller' => 'App\\Controller\\HomeController::index'], null, null, null, false, false, null]],
        '/login' => [[['_route' => 'app_login', '_controller' => 'App\\Controller\\SecurityController::login'], null, null, null, false, false, null]],
        '/logout' => [[['_route' => 'app_logout', '_controller' => 'App\\Controller\\SecurityController::logout'], null, null, null, false, false, null]],
    ],
    [ // $regexpList
        0 => '{^(?'
                .'|/_error/(\\d+)(?:\\.([^/]++))?(*:35)'
                .'|/admin/(?'
                    .'|appointments/(?'
                        .'|assign/([^/]++)(*:83)'
                        .'|confirm/([^/]++)(*:106)'
                    .')'
                    .'|doctors/(?'
                        .'|edit/([^/]++)(*:139)'
                        .'|delete/([^/]++)(*:162)'
                    .')'
                .')'
            .')/?$}sDu',
    ],
    [ // $dynamicRoutes
        35 => [[['_route' => '_preview_error', '_controller' => 'error_controller::preview', '_format' => 'html'], ['code', '_format'], null, null, false, true, null]],
        83 => [[['_route' => 'admin_appointments_assign', '_controller' => 'App\\Controller\\Admin\\AdminAppointmentController::assign'], ['id'], ['POST' => 0], null, false, true, null]],
        106 => [[['_route' => 'admin_appointments_confirm', '_controller' => 'App\\Controller\\Admin\\AdminAppointmentController::confirmAppointment'], ['id'], ['POST' => 0], null, false, true, null]],
        139 => [[['_route' => 'admin_doctors_edit', '_controller' => 'App\\Controller\\Admin\\AdminDoctorController::edit'], ['id'], null, null, false, true, null]],
        162 => [
            [['_route' => 'admin_doctors_delete', '_controller' => 'App\\Controller\\Admin\\AdminDoctorController::delete'], ['id'], null, null, false, true, null],
            [null, null, null, null, false, false, 0],
        ],
    ],
    null, // $checkCondition
];
