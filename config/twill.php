<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Twill Admin Panel Configuration — Piphan Rose Educational Center
    |--------------------------------------------------------------------------
    */

    'app_url'          => env('ADMIN_APP_URL', 'http://localhost/admin'),
    'admin_app_path'   => env('ADMIN_APP_PATH', 'admin'),
    'auth_login_redirect_path' => '/admin',

    /*
    |--------------------------------------------------------------------------
    | Navigation — mapped to the 4 school management hubs
    |--------------------------------------------------------------------------
    */
    'nav' => [

        // ── CONTENT HUB ─────────────────────────────────────────────────────
        'content' => [
            'title'    => 'Content Hub',
            'module'   => true,
            'icon'     => 'content_editor',
            'children' => [
                'homepage_settings' => [
                    'title'     => 'Homepage',
                    'route'     => 'admin.homepage-settings.edit',
                    'icon'      => 'home',
                    'singleton' => true,
                ],
                'pages' => [
                    'title'  => 'Pages',
                    'route'  => 'admin.pages.index',
                    'icon'   => 'page',
                ],
                'news' => [
                    'title'  => 'News & Blog',
                    'route'  => 'admin.news.index',
                    'icon'   => 'news',
                ],
                'events' => [
                    'title'  => 'Events',
                    'route'  => 'admin.events.index',
                    'icon'   => 'calendar',
                ],
                'notices' => [
                    'title'  => 'School Notices',
                    'route'  => 'admin.notices.index',
                    'icon'   => 'alert',
                ],
            ],
        ],

        // ── ACADEMIC HUB ────────────────────────────────────────────────────
        'academic' => [
            'title'    => 'Academic Hub',
            'module'   => true,
            'icon'     => 'education',
            'children' => [
                'programmes' => [
                    'title'  => 'Programmes',
                    'route'  => 'admin.programmes.index',
                    'icon'   => 'book',
                ],
                'departments' => [
                    'title'  => 'Departments',
                    'route'  => 'admin.departments.index',
                    'icon'   => 'settings',
                ],
                'staff_members' => [
                    'title'  => 'Staff & Teachers',
                    'route'  => 'admin.staff-members.index',
                    'icon'   => 'user',
                ],
                'testimonials' => [
                    'title'  => 'Testimonials',
                    'route'  => 'admin.testimonials.index',
                    'icon'   => 'quote',
                ],
            ],
        ],

        // ── ADMISSIONS HUB ──────────────────────────────────────────────────
        'admissions' => [
            'title'    => 'Admissions Hub',
            'module'   => true,
            'icon'     => 'user_add',
            'children' => [
                'admissions_settings' => [
                    'title'     => 'Admissions Info',
                    'route'     => 'admin.admissions-settings.edit',
                    'icon'      => 'settings',
                    'singleton' => true,
                ],
                'enquiries' => [
                    'title'  => 'Enquiries',
                    'route'  => 'admin.enquiries.index',
                    'icon'   => 'email',
                ],
            ],
        ],

        // ── MEDIA & GALLERY ─────────────────────────────────────────────────
        'media' => [
            'title'    => 'Media Hub',
            'module'   => true,
            'icon'     => 'image',
            'children' => [
                'gallery_items' => [
                    'title'  => 'Gallery',
                    'route'  => 'admin.gallery-items.index',
                    'icon'   => 'image',
                ],
                'media_library' => [
                    'title'  => 'Media Library',
                    'route'  => 'admin.media-library.index',
                    'icon'   => 'folder',
                ],
            ],
        ],

        // ── SETTINGS ────────────────────────────────────────────────────────
        'settings' => [
            'title'    => 'Site Settings',
            'module'   => true,
            'icon'     => 'settings',
            'children' => [
                'site_settings' => [
                    'title'     => 'General Settings',
                    'route'     => 'admin.site-settings.edit',
                    'singleton' => true,
                ],
            ],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Media Library
    |--------------------------------------------------------------------------
    */
    'media_library' => [
        'allowed_extensions' => ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg', 'pdf'],
        'image_max_filesize' => '10',
    ],

    'file_library' => [
        'allowed_extensions' => ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx', 'zip'],
        'file_max_filesize'  => '50',
    ],

    /*
    |--------------------------------------------------------------------------
    | Block Editor — available content blocks for the page builder
    |--------------------------------------------------------------------------
    */
    'block_editor' => [
        'blocks' => [
            'text'      => ['title' => 'Rich Text',      'icon' => 'text',        'component' => 'a17-block-wysiwyg'],
            'image'     => ['title' => 'Image',           'icon' => 'image',       'component' => 'a17-block-image'],
            'quote'     => ['title' => 'Pull Quote',      'icon' => 'quote',       'component' => 'a17-block-quote'],
            'columns'   => ['title' => 'Two Columns',     'icon' => 'columns',     'component' => 'a17-block-columns'],
            'accordion' => ['title' => 'Accordion / FAQ', 'icon' => 'list',        'component' => 'a17-block-accordion'],
            'video'     => ['title' => 'Video Embed',     'icon' => 'video',       'component' => 'a17-block-video'],
            'cta'       => ['title' => 'Call to Action',  'icon' => 'button',      'component' => 'a17-block-cta'],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Buckled modules (singletons live in settings table)
    |--------------------------------------------------------------------------
    */
    'settings' => [
        'sections' => [
            'site'       => ['title' => 'General', 'fields' => ['site_name', 'tagline', 'phone', 'email', 'address', 'facebook', 'twitter', 'instagram', 'youtube']],
            'homepage'   => ['title' => 'Homepage', 'fields' => ['hero_headline', 'hero_subheadline', 'hero_cta_label', 'hero_cta_url', 'stats_students', 'stats_teachers', 'stats_pass_rate', 'stats_years']],
            'admissions' => ['title' => 'Admissions', 'fields' => ['admissions_open', 'admissions_headline', 'admissions_body', 'application_deadline', 'fees_doc_url']],
        ],
    ],

];
