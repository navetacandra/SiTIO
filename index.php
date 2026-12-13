<?php

define("SITIO_ENTRY", true);
define("BASE_URL", "/SiTIO");

require_once __DIR__ . "/database.php";
require_once __DIR__ . "/pages/_helpers.php";

$method = $_SERVER["REQUEST_METHOD"];
$page = trim((string) ($_GET["page"] ?? ""), "/");
$route = "/" . $page;
unset($_GET["page"]); // remove unused

$programType = null;

if (str_starts_with($route, "/inbound-programs")) {
    $programType = "inbound";
} elseif (str_starts_with($route, "/outbound-programs")) {
    $programType = "outbound";
}

$registerRole = match ($route) {
    "/register/mahasiswa" => "mahasiswa",
    "/register/dosen" => "dosen",
    "/register/struktural" => "struktural",
    default => null,
};

$routes = [
    "/" => [
        "GET" => BASE_URL . "/pages/landing/landing_get.php",
    ],
    "/landing" => [
        "GET" => BASE_URL . "/pages/landing/landing_get.php",
    ],
    "/login" => [
        "GET" => BASE_URL . "/pages/user/login_get.php",
        "POST" => BASE_URL . "/pages/user/login_post.php",
    ],
    "/register" => [
        "GET" => BASE_URL . "/pages/user/register_get.php",
        "POST" => BASE_URL . "/pages/user/register_post.php",
    ],
    "/register/mahasiswa" => [
        "GET" => BASE_URL . "/pages/user/register_get.php",
        "POST" => BASE_URL . "/pages/user/register_post.php",
    ],
    "/register/dosen" => [
        "GET" => BASE_URL . "/pages/user/register_get.php",
        "POST" => BASE_URL . "/pages/user/register_post.php",
    ],
    "/register/struktural" => [
        "GET" => BASE_URL . "/pages/user/register_get.php",
        "POST" => BASE_URL . "/pages/user/register_post.php",
    ],
    "/dashboard" => [
        "GET" => BASE_URL . "/pages/dashboard/dashboard_get.php",
    ],
    "/profile" => [
        "GET" => BASE_URL . "/pages/profile/profile_get.php",
        "POST" => BASE_URL . "/pages/profile/profile_post.php",
    ],
    "/logout" => [
        "POST" => BASE_URL . "/pages/user/logout_post.php",
    ],
    "/files" => [
        "GET" => BASE_URL . "/pages/file/serve_get.php",
    ],
    "/departments" => [
        "GET" => BASE_URL . "/pages/department/dashboard_get.php",
    ],
    "/departments/create" => [
        "GET" => BASE_URL . "/pages/department/create_get.php",
        "POST" => BASE_URL . "/pages/department/create_post.php",
    ],
    "/departments/edit" => [
        "GET" => BASE_URL . "/pages/department/edit_get.php",
        "POST" => BASE_URL . "/pages/department/edit_post.php",
    ],
    "/departments/delete" => [
        "POST" => BASE_URL . "/pages/department/delete_post.php",
    ],
    "/study-programs" => [
        "GET" => BASE_URL . "/pages/studyprogram/dashboard_get.php",
    ],
    "/study-programs/create" => [
        "GET" => BASE_URL . "/pages/studyprogram/create_get.php",
        "POST" => BASE_URL . "/pages/studyprogram/create_post.php",
    ],
    "/study-programs/edit" => [
        "GET" => BASE_URL . "/pages/studyprogram/edit_get.php",
        "POST" => BASE_URL . "/pages/studyprogram/edit_post.php",
    ],
    "/study-programs/delete" => [
        "POST" => BASE_URL . "/pages/studyprogram/delete_post.php",
    ],
    "/faq" => [
        "GET" => BASE_URL . "/pages/faq/dashboard_get.php",
    ],
    "/faq/create" => [
        "GET" => BASE_URL . "/pages/faq/create_get.php",
        "POST" => BASE_URL . "/pages/faq/create_post.php",
    ],
    "/faq/edit" => [
        "GET" => BASE_URL . "/pages/faq/edit_get.php",
        "POST" => BASE_URL . "/pages/faq/edit_post.php",
    ],
    "/faq/delete" => [
        "POST" => BASE_URL . "/pages/faq/delete_post.php",
    ],
    "/faqs" => [
        "GET" => BASE_URL . "/pages/faq/dashboard_get.php",
    ],
    "/faqs/create" => [
        "GET" => BASE_URL . "/pages/faq/create_get.php",
        "POST" => BASE_URL . "/pages/faq/create_post.php",
    ],
    "/faqs/edit" => [
        "GET" => BASE_URL . "/pages/faq/edit_get.php",
        "POST" => BASE_URL . "/pages/faq/edit_post.php",
    ],
    "/faqs/delete" => [
        "POST" => BASE_URL . "/pages/faq/delete_post.php",
    ],
    "/inbound-programs" => [
        "GET" => BASE_URL . "/pages/program/dashboard_get.php",
    ],
    "/inbound-programs/create" => [
        "GET" => BASE_URL . "/pages/program/create_get.php",
        "POST" => BASE_URL . "/pages/program/create_post.php",
    ],
    "/inbound-programs/edit" => [
        "GET" => BASE_URL . "/pages/program/edit_get.php",
        "POST" => BASE_URL . "/pages/program/edit_post.php",
    ],
    "/inbound-programs/delete" => [
        "POST" => BASE_URL . "/pages/program/delete_post.php",
    ],
    "/outbound-programs" => [
        "GET" => BASE_URL . "/pages/program/dashboard_get.php",
    ],
    "/outbound-programs/create" => [
        "GET" => BASE_URL . "/pages/program/create_get.php",
        "POST" => BASE_URL . "/pages/program/create_post.php",
    ],
    "/outbound-programs/edit" => [
        "GET" => BASE_URL . "/pages/program/edit_get.php",
        "POST" => BASE_URL . "/pages/program/edit_post.php",
    ],
    "/outbound-programs/delete" => [
        "POST" => BASE_URL . "/pages/program/delete_post.php",
    ],
    "/pdln" => [
        "GET" => BASE_URL . "/pages/pdln/dashboard_get.php",
    ],
    "/pdln/create" => [
        "GET" => BASE_URL . "/pages/pdln/create_get.php",
        "POST" => BASE_URL . "/pages/pdln/create_post.php",
    ],
    "/pdln/edit" => [
        "GET" => BASE_URL . "/pages/pdln/edit_get.php",
        "POST" => BASE_URL . "/pages/pdln/edit_post.php",
    ],
    "/pdln/details" => [
        "GET" => BASE_URL . "/pages/pdln/details_get.php",
    ],
    "/pdln/delete" => [
        "POST" => BASE_URL . "/pages/pdln/delete_post.php",
    ],
    "/pdln/status" => [
        "POST" => BASE_URL . "/pages/pdln/status_post.php",
    ],
    "/pdln/report" => [
        "POST" => BASE_URL . "/pages/pdln/report_post.php",
    ],
    "/pdln/user-search" => [
        "GET" => BASE_URL . "/pages/pdln/user_search_get.php",
    ],
    "/pdln/invite" => [
        "GET" => BASE_URL . "/pages/pdln/invite_get.php",
        "POST" => BASE_URL . "/pages/pdln/invite_post.php",
    ],
    "/pdln/generate-doc" => [
        "GET" => BASE_URL . "/pages/pdln/generate_doc_post.php",
        "POST" => BASE_URL . "/pages/pdln/generate_doc_post.php",
    ],
    "/inbound" => [
        "GET" => BASE_URL . "/pages/inbound/dashboard_get.php",
    ],
    "/inbound/create" => [
        "GET" => BASE_URL . "/pages/inbound/create_get.php",
        "POST" => BASE_URL . "/pages/inbound/create_post.php",
    ],
    "/inbound/details" => [
        "GET" => BASE_URL . "/pages/inbound/details_get.php",
    ],
    "/inbound/status" => [
        "POST" => BASE_URL . "/pages/inbound/status_post.php",
    ],
    "/inbound/generate-doc" => [
        "GET" => BASE_URL . "/pages/inbound/generate_doc_post.php",
        "POST" => BASE_URL . "/pages/inbound/generate_doc_post.php",
    ],
    "/outbound" => [
        "GET" => BASE_URL . "/pages/outbound/dashboard_get.php",
    ],
    "/outbound/create" => [
        "GET" => BASE_URL . "/pages/outbound/create_get.php",
        "POST" => BASE_URL . "/pages/outbound/create_post.php",
    ],
    "/outbound/details" => [
        "GET" => BASE_URL . "/pages/outbound/details_get.php",
    ],
    "/outbound/status" => [
        "POST" => BASE_URL . "/pages/outbound/status_post.php",
    ],
    "/outbound/generate-doc" => [
        "GET" => BASE_URL . "/pages/outbound/generate_doc_post.php",
        "POST" => BASE_URL . "/pages/outbound/generate_doc_post.php",
    ],
    "/paspor-dinas" => [
        "GET" => BASE_URL . "/pages/paspor_dinas/dashboard_get.php",
    ],
    "/paspor-dinas/create" => [
        "GET" => BASE_URL . "/pages/paspor_dinas/create_get.php",
        "POST" => BASE_URL . "/pages/paspor_dinas/create_post.php",
    ],
    "/paspor-dinas/details" => [
        "GET" => BASE_URL . "/pages/paspor_dinas/details_get.php",
    ],
    "/paspor-dinas/status" => [
        "POST" => BASE_URL . "/pages/paspor_dinas/status_post.php",
    ],
    "/document-types" => [
        "GET" => BASE_URL . "/pages/documenttype/dashboard_get.php",
    ],
    "/document-types/create" => [
        "GET" => BASE_URL . "/pages/documenttype/create_get.php",
        "POST" => BASE_URL . "/pages/documenttype/create_post.php",
    ],
    "/document-types/edit" => [
        "GET" => BASE_URL . "/pages/documenttype/edit_get.php",
        "POST" => BASE_URL . "/pages/documenttype/edit_post.php",
    ],
    "/document-types/delete" => [
        "POST" => BASE_URL . "/pages/documenttype/delete_post.php",
    ],
    "/tickets" => [
        "GET" => BASE_URL . "/pages/ticket/dashboard_get.php",
    ],
    "/tickets/create" => [
        "GET" => BASE_URL . "/pages/ticket/create_get.php",
        "POST" => BASE_URL . "/pages/ticket/create_post.php",
    ],
    "/tickets/edit" => [
        "POST" => BASE_URL . "/pages/ticket/edit_post.php",
    ],
    "/tickets/details" => [
        "GET" => BASE_URL . "/pages/ticket/details_get.php",
    ],
    "/users" => [
        "GET" => BASE_URL . "/pages/user/dashboard_get.php",
    ],
    "/users/create" => [
        "GET" => BASE_URL . "/pages/user/create_get.php",
        "POST" => BASE_URL . "/pages/user/create_post.php",
    ],
    "/users/details" => [
        "GET" => BASE_URL . "/pages/user/details_get.php",
    ],
    "/users/legal" => [
        "POST" => BASE_URL . "/pages/user/legal_post.php",
    ],
    "/users/edit" => [
        "GET" => BASE_URL . "/pages/user/edit_get.php",
        "POST" => BASE_URL . "/pages/user/edit_post.php",
    ],
    "/users/delete" => [
        "POST" => BASE_URL . "/pages/user/delete_post.php",
    ],
];

$matchedRoute = $routes[$route] ?? null;

if ($matchedRoute === null) {
    abort_http(404);
}

if (!isset($matchedRoute[$method])) {
    abort_http(405);
}

$publicRoutes = [
    "/",
    "/landing",
    "/login",
    "/logout",
    "/register",
    "/register/mahasiswa",
    "/register/dosen",
    "/register/struktural",
    "/pdln/invite",
    "/dashboard",
    "/inbound",
    "/inbound/create",
    "/inbound/details",
    "/inbound/generate-doc",
    "/tickets",
    "/tickets/create",
    "/tickets/details",
    "/files",
];

if (!in_array($route, $publicRoutes, true)) {
    require_auth();

    $adminPrefixes = [
        "/departments",
        "/study-programs",
        "/inbound-programs",
        "/outbound-programs",
        "/faqs",
        "/faq",
        "/document-types",
        "/users",
    ];
    $adminRoutes = [
        "/pdln/delete",
        "/pdln/status",
        "/inbound/status",
        "/outbound/status",
        "/paspor-dinas/status",
        "/tickets/edit",
    ];

    $needsAdmin = in_array($route, $adminRoutes, true);

    foreach ($adminPrefixes as $prefix) {
        if ($route === $prefix || str_starts_with($route, $prefix . "/")) {
            $needsAdmin = true;
            break;
        }
    }

    if ($needsAdmin) {
        require_role(["admin"]);
    }
}

$target = $matchedRoute[$method];
if (str_starts_with($target, BASE_URL)) {
    $target = substr($target, strlen(BASE_URL));
}
require __DIR__ . "/" . ltrim($target, "/");
