<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Title
    |--------------------------------------------------------------------------
    */
    'title' => 'Perpustakaan Digital',
    'title_prefix' => '',
    'title_postfix' => ' | SMK Karmel',

    /*
    |--------------------------------------------------------------------------
    | Logo
    |--------------------------------------------------------------------------
    */
    'logo' => '<b>SMK</b>Karmel',
    'logo_img' => 'vendor/adminlte/dist/img/smkkarmel3.png',
    'logo_img_class' => 'brand-image img-circle elevation-3',
    'logo_img_xl' => null,
    'logo_img_xl_class' => 'brand-image-xs',
    'logo_img_alt' => 'Admin Logo',

    /*
    |--------------------------------------------------------------------------
    | Preloader Config
    |--------------------------------------------------------------------------
    */
    'preloader' => [
        'enabled' => true,
        'mode' => 'fullscreen',
        'img' => [
            'path' => 'vendor/adminlte/dist/img/smkkarmel2.png',
            'alt' => 'Preloader',
            'effect' => 'animation__shake',
            'width' => 60,
            'height' => 60,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | User Menu
    |--------------------------------------------------------------------------
    | Saya aktifkan ini supaya kamu bisa logout lewat pojok kanan atas.
    */
    'usermenu_enabled' => true,
    'usermenu_header' => true,
    'usermenu_header_class' => 'bg-primary',
    'usermenu_image' => false,
    'usermenu_desc' => false,
    'usermenu_profile_url' => false,

    /*
    |--------------------------------------------------------------------------
    | Layout and Sidebar
    |--------------------------------------------------------------------------
    */
    'layout_topnav' => null,
    'layout_boxed' => null,
    'layout_fixed_sidebar' => true,
    'layout_fixed_navbar' => true,
    'layout_fixed_footer' => null,
    'layout_dark_mode' => null,

    'classes_auth_card' => 'card-outline card-primary',
    'classes_auth_btn' => 'btn-flat btn-primary',
    'classes_sidebar' => 'sidebar-dark-primary elevation-4',
    'classes_topnav' => 'navbar-white navbar-light',
    'classes_topnav_nav' => 'navbar-expand',

    'sidebar_mini' => 'lg',
    'sidebar_collapse' => false,
    'sidebar_nav_accordion' => true,

    /*
    |--------------------------------------------------------------------------
    | URLs
    |--------------------------------------------------------------------------
    */
    'dashboard_url' => 'dashboard',
    'logout_url' => 'logout',
    'logout_method' => 'POST', 
    'login_url' => 'login',
    'register_url' => 'register',

    /*
    |--------------------------------------------------------------------------
    | Sidebar Menu
    |--------------------------------------------------------------------------
    */
    'menu' => [
        // Dashboard
        [
            'text' => 'Dashboard',
            'route' => 'dashboard',
            'icon' => 'fas fa-tachometer-alt',
        ],

        // Data Buku
        ['header' => 'DATA BUKU'],
        [
            'text' => 'Data Buku',
            'icon' => 'fas fa-book',
            'submenu' => [
                [
                    'text' => 'Daftar Buku',
                    'route' => 'buku.index',
                    'icon' => 'fas fa-list',
                ],
                [
                    'text' => 'Tambah Buku',
                    'route' => 'buku.create',
                    'icon' => 'fas fa-plus',
                ],
            ],
        ],

        // Data Anggota
        ['header' => 'DATA ANGGOTA'],
        [
            'text' => 'Data Anggota',
            'icon' => 'fas fa-users',
            'submenu' => [
                [
                    'text' => 'Daftar Anggota',
                    'route' => 'anggota.index',
                    'icon' => 'fas fa-list',
                ],
                [
                    'text' => 'Tambah Anggota',
                    'route' => 'anggota.create',
                    'icon' => 'fas fa-user-plus',
                ],
            ],
        ],

        // Data Peminjaman
        ['header' => 'DATA PEMINJAMAN'],
        [
            'text' => 'Data Peminjaman',
            'icon' => 'fas fa-book-reader',
            'submenu' => [
                [
                    'text' => 'Daftar Peminjaman',
                    'route' => 'peminjaman.index',
                    'icon' => 'fas fa-list',
                ],
                [
                    'text' => 'Tambah Peminjaman',
                    'route' => 'peminjaman.create',
                    'icon' => 'fas fa-plus',
                ],
            ],
        ],

        // Pengaturan Akun
        ['header' => 'PENGATURAN'],
        [
            'text' => 'Profil Saya',
            'route' => 'profile.edit',
            'icon' => 'fas fa-user-cog',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Filters & Plugins
    |--------------------------------------------------------------------------
    */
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
            'active' => false,
            'files' => [
                ['type' => 'js', 'asset' => false, 'location' => '//cdn.datatables.net/1.10.19/js/jquery.dataTables.min.js'],
                ['type' => 'js', 'asset' => false, 'location' => '//cdn.datatables.net/1.10.19/js/dataTables.bootstrap4.min.js'],
                ['type' => 'css', 'asset' => false, 'location' => '//cdn.datatables.net/1.10.19/css/dataTables.bootstrap4.min.css'],
            ],
        ],
    ],

    'livewire' => false,
];