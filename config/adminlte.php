<?php

return [

    'title' => 'SIKOST',
    'title_prefix' => '',
    'title_postfix' => ' | SIKOST',

    'use_ico_only' => false,
    'use_full_favicon' => false,

    'google_fonts' => [
        'allowed' => true,
    ],

    // ── Logo sidebar ──
    'logo' => '
        <span style="
            display:inline-flex; align-items:center; gap:8px;
            font-family: Inter, sans-serif;
        ">
            <span style="
                width:30px; height:30px; border-radius:8px;
                background:linear-gradient(135deg,#6366f1,#8b5cf6);
                display:inline-flex; align-items:center; justify-content:center;
                font-size:14px; font-weight:800; color:#fff; flex-shrink:0;
            ">S</span>
            <span style="font-size:17px; font-weight:800; color:#6366f1; letter-spacing:-0.4px;">SI</span><span style="font-size:17px; font-weight:800; color:#ec4899; letter-spacing:-0.4px;">KOST</span>
        </span>
    ',
    'logo_img'       => false,
    'logo_img_class' => '',
    'logo_img_xl'    => false,
    'logo_img_xl_class' => '',
    'logo_img_alt'   => '',

    'auth_logo' => [
        'enabled' => false,
    ],

    // ── Preloader — tanpa logo AdminLTE ──
    'preloader' => [
        'enabled' => true,
        'mode'    => 'fullscreen',
        'img'     => [
            'path'   => '',
            'alt'    => '',
            'effect' => '',
            'width'  => 0,
            'height' => 0,
        ],
    ],

    'usermenu_enabled'     => true,
    'usermenu_header'      => true,
    'usermenu_header_class'=> 'bg-gradient-light',
    'usermenu_image'       => true,
    'usermenu_desc'        => true,
    'usermenu_profile_url' => false,

    // ── Layout ──
    'layout_topnav'    => null,
    'layout_boxed'     => null,
    'layout_fixed_sidebar' => true,
    'layout_fixed_navbar'  => true,
    'layout_fixed_footer'  => true,
    'layout_dark_mode' => false,

    'classes_auth_card'   => 'card-outline border-0 shadow-lg',
    'classes_auth_header' => 'bg-gradient-primary text-white border-0',
    'classes_auth_body'   => 'bg-light border-0',
    'classes_auth_footer' => 'bg-light border-0',
    'classes_auth_icon'   => 'text-primary',
    'classes_auth_btn'    => 'btn-gradient-primary btn-block rounded-lg font-weight-600',

    'classes_body'             => 'bg-light sidebar-mini layout-fixed',
    'classes_brand'            => 'bg-white border-bottom border-light',
    'classes_brand_text'       => 'font-weight-bold text-dark',
    'classes_content_wrapper'  => 'bg-light',
    'classes_content_header'   => 'bg-transparent border-bottom border-light mb-4',
    'classes_content'          => 'container-fluid',
    'classes_sidebar'          => 'sidebar-light-gradient elevation-0 border-right border-light',
    'classes_sidebar_nav'      => 'nav-pills nav-sidebar nav-flat nav-child-indent',
    'classes_topnav'           => 'navbar-white navbar-light bg-white border-bottom border-light shadow-sm',
    'classes_topnav_nav'       => 'navbar-expand-lg',
    'classes_topnav_container' => 'container-fluid',

    'sidebar_mini'                          => 'lg',
    'sidebar_collapse'                      => false,
    'sidebar_collapse_auto_size'            => false,
    'sidebar_collapse_remember'             => true,
    'sidebar_collapse_remember_no_transition' => true,
    'sidebar_scrollbar_theme'               => 'os-theme-light',
    'sidebar_scrollbar_auto_hide'           => 'l',
    'sidebar_nav_accordion'                 => true,
    'sidebar_nav_animation_speed'           => 300,

    'right_sidebar'                    => false,
    'right_sidebar_icon'               => 'fas fa-cogs',
    'right_sidebar_theme'              => 'light',
    'right_sidebar_slide'              => true,
    'right_sidebar_push'               => true,
    'right_sidebar_scrollbar_theme'    => 'os-theme-light',
    'right_sidebar_scrollbar_auto_hide'=> 'l',

    'use_route_url'       => false,
    'dashboard_url'       => 'home',
    'logout_url'          => 'logout',
    'login_url'           => 'login',
    'register_url'        => 'register',
    'password_reset_url'  => 'password/reset',
    'password_email_url'  => 'password/email',
    'profile_url'         => false,
    'disable_darkmode_routes' => true,

    'laravel_asset_bundling' => false,
    'laravel_css_path'       => 'css/app.css',
    'laravel_js_path'        => 'js/app.js',

    // ── Menu ──
    'menu' => [
        [
            'text'      => 'Dashboard',
            'url'       => '/dashboard',
            'icon'      => 'fas fa-chart-line',
            'icon_color'=> 'blue',
        ],
        [
            'text'      => 'Data Kos',
            'url'       => '/kos',
            'icon'      => 'fas fa-home',
            'icon_color'=> 'indigo',
        ],
        [
            'text'      => 'Kriteria & Bobot',
            'url'       => '/kriteria',
            'icon'      => 'fas fa-balance-scale',
            'icon_color'=> 'green',
        ],
        [
            'text'      => 'Analisis WASPAS',
            'url'       => '/analysis',
            'icon'      => 'fas fa-brain',
            'icon_color'=> 'purple',
        ],
        [
            'text'      => 'Perbandingan',
            'url'       => '/comparison',
            'icon'      => 'fas fa-exchange-alt',
            'icon_color'=> 'orange',
        ],
        [
            'text'      => 'Laporan',
            'url'       => '/reports',
            'icon'      => 'fas fa-file-alt',
            'icon_color'=> 'red',
        ],
    ],

    'filters' => [
        JeroenNoten\LaravelAdminLte\Menu\Filters\GateFilter::class,
        JeroenNoten\LaravelAdminLte\Menu\Filters\HrefFilter::class,
        JeroenNoten\LaravelAdminLte\Menu\Filters\SearchFilter::class,
        JeroenNoten\LaravelAdminLte\Menu\Filters\ActiveFilter::class,
        JeroenNoten\LaravelAdminLte\Menu\Filters\ClassesFilter::class,
        JeroenNoten\LaravelAdminLte\Menu\Filters\LangFilter::class,
        JeroenNoten\LaravelAdminLte\Menu\Filters\DataFilter::class,
    ],

    'plugins' => [
        'Datatables' => [
            'active' => true,
            'files'  => [
                ['type' => 'js',  'asset' => false, 'location' => '//cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js'],
                ['type' => 'js',  'asset' => false, 'location' => '//cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js'],
                ['type' => 'css', 'asset' => false, 'location' => '//cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css'],
            ],
        ],
        'Select2' => [
            'active' => true,
            'files'  => [
                ['type' => 'js',  'asset' => false, 'location' => '//cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js'],
                ['type' => 'css', 'asset' => false, 'location' => '//cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css'],
            ],
        ],
        'Sweetalert2' => [
            'active' => true,
            'files'  => [
                ['type' => 'js',  'asset' => false, 'location' => '//cdn.jsdelivr.net/npm/sweetalert2@11'],
                ['type' => 'css', 'asset' => false, 'location' => '//cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css'],
            ],
        ],
        'Pace' => [
            'active' => true,
            'files'  => [
                ['type' => 'css', 'asset' => false, 'location' => '//cdnjs.cloudflare.com/ajax/libs/pace/1.2.4/themes/blue/pace-theme-minimal.min.css'],
                ['type' => 'js',  'asset' => false, 'location' => '//cdnjs.cloudflare.com/ajax/libs/pace/1.2.4/pace.min.js'],
            ],
        ],
    ],

    'livewire' => false,
];