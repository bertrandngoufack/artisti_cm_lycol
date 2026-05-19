<?php

use Config\SchoolConfig;

if (!function_exists('school_settings_map')) {
    function school_settings_map(): array
    {
        static $settings = null;

        if ($settings !== null) {
            return $settings;
        }

        $settings = [];

        try {
            $db = \Config\Database::connect();
            if ($db->tableExists('settings')) {
                $rows = $db->table('settings')
                    ->select('setting_key, setting_value')
                    ->get()
                    ->getResultArray();

                foreach ($rows as $row) {
                    $key = (string) ($row['setting_key'] ?? '');
                    if ($key !== '') {
                        $settings[$key] = (string) ($row['setting_value'] ?? '');
                    }
                }
            }
        } catch (\Throwable $exception) {
            // Fallback silencieux vers la config statique.
            $settings = [];
        }

        return $settings;
    }
}

if (!function_exists('school_setting')) {
    function school_setting(string $key, ?string $default = null): ?string
    {
        $settings = school_settings_map();
        if (array_key_exists($key, $settings) && $settings[$key] !== '') {
            return $settings[$key];
        }

        return $default;
    }
}

if (!function_exists('school_asset_url')) {
    function school_asset_url(?string $path): string
    {
        $asset = trim((string) $path);
        if ($asset === '') {
            return '';
        }

        if (str_starts_with($asset, 'http://') || str_starts_with($asset, 'https://') || str_starts_with($asset, 'file://')) {
            return $asset;
        }

        return base_url(ltrim($asset, '/'));
    }
}

if (!function_exists('school_asset_local_file')) {
    function school_asset_local_file(?string $path): string
    {
        $asset = trim((string) $path);
        if ($asset === '') {
            return '';
        }

        // Si URL locale, extraire le path.
        if (str_starts_with($asset, 'http://') || str_starts_with($asset, 'https://')) {
            $parsedPath = parse_url($asset, PHP_URL_PATH);
            $asset = $parsedPath !== false ? (string) $parsedPath : '';
        }

        $absolute = FCPATH . ltrim($asset, '/');
        if (is_file($absolute)) {
            return 'file://' . $absolute;
        }

        return '';
    }
}

if (!function_exists('school_info')) {
    function school_info(?string $key = null)
    {
        $config = new SchoolConfig();
        $info = $config->getSchoolInfo();

        $settings = school_settings_map();
        $info['name'] = $settings['school_name'] ?? $settings['app_name'] ?? $info['name'];
        $info['address'] = $settings['school_address'] ?? $info['address'];
        $info['phone'] = $settings['school_phone'] ?? $info['phone'];
        $info['email'] = $settings['school_email'] ?? $info['email'];
        $info['website'] = $settings['school_website'] ?? $info['website'];
        $info['logo'] = school_logo('main');
        $info['logo_alt'] = school_logo('alt');
        $info['stamp'] = school_logo('stamp');

        return $key ? ($info[$key] ?? null) : $info;
    }
}

if (!function_exists('school_logo')) {
    function school_logo(?string $type = 'main'): string
    {
        $config = new SchoolConfig();

        $map = [
            'main' => school_setting('bulletin_logo', school_setting('app_logo', $config->schoolLogo)),
            'alt' => school_setting('school_logo_alt', $config->schoolLogoAlt),
            'stamp' => school_setting('bulletin_stamp', $config->schoolStamp),
            'header' => school_setting('bulletin_header_background', $config->headerBackgroundImage),
            'principal' => school_setting('bulletin_principal_signature', $config->principalSignature),
            'censor' => school_setting('bulletin_censor_signature', $config->censorSignature),
        ];

        $selected = $map[$type ?? 'main'] ?? $map['main'];

        return school_asset_url($selected);
    }
}

if (!function_exists('school_logo_local')) {
    function school_logo_local(?string $type = 'main'): string
    {
        $map = [
            'main' => school_setting('bulletin_logo', school_setting('app_logo', 'uploads/school/logo.png')),
            'alt' => school_setting('school_logo_alt', 'uploads/school/logo-white.png'),
            'stamp' => school_setting('bulletin_stamp', 'uploads/school/stamp.png'),
            'header' => school_setting('bulletin_header_background', 'uploads/school/header-bg.jpg'),
            'principal' => school_setting('bulletin_principal_signature', 'uploads/school/signatures/principal.png'),
            'censor' => school_setting('bulletin_censor_signature', 'uploads/school/signatures/censor.png'),
        ];

        return school_asset_local_file($map[$type ?? 'main'] ?? $map['main']);
    }
}

if (!function_exists('school_color')) {
    function school_color(string $colorType = 'primary'): string
    {
        $config = new SchoolConfig();
        $colors = $config->getColorPalette();

        $settingsColors = [
            'primary' => school_setting('primary_color', $colors['primary']),
            'secondary' => school_setting('secondary_color', $colors['secondary']),
            'accent' => school_setting('accent_color', $colors['accent']),
            'background' => school_setting('background_color', $colors['background']),
            'text' => school_setting('text_color', $colors['text']),
            'border' => school_setting('border_color', $colors['border']),
        ];

        return $settingsColors[$colorType] ?? $settingsColors['primary'];
    }
}

if (!function_exists('school_colors')) {
    function school_colors(): array
    {
        $config = new SchoolConfig();
        $colors = $config->getColorPalette();

        return [
            'primary' => school_setting('primary_color', $colors['primary']),
            'secondary' => school_setting('secondary_color', $colors['secondary']),
            'accent' => school_setting('accent_color', $colors['accent']),
            'background' => school_setting('background_color', $colors['background']),
            'text' => school_setting('text_color', $colors['text']),
            'border' => school_setting('border_color', $colors['border']),
        ];
    }
}

if (!function_exists('school_report_settings')) {
    function school_report_settings(): array
    {
        $config = new SchoolConfig();
        $defaults = $config->getReportCardSettings();

        return [
            'title' => school_setting('bulletin_title', $defaults['title']),
            'footer' => school_setting('bulletin_footer', $defaults['footer']),
            'show_stamp' => (bool) (school_setting('bulletin_show_stamp', $defaults['show_stamp'] ? '1' : '0') === '1'),
            'show_signatures' => (bool) (school_setting('bulletin_show_signatures', $defaults['show_signatures'] ? '1' : '0') === '1'),
            'show_qrcode' => (bool) (school_setting('bulletin_show_qrcode', $defaults['show_qrcode'] ? '1' : '0') === '1'),
            'pass_mark' => (float) school_setting('bulletin_pass_mark', (string) $defaults['pass_mark']),
            'excellence_mark' => (float) school_setting('bulletin_excellence_mark', (string) $defaults['excellence_mark']),
        ];
    }
}

if (!function_exists('school_name')) {
    function school_name(): string
    {
        $config = new SchoolConfig();

        return (string) school_setting('school_name', school_setting('app_name', $config->schoolName));
    }
}

if (!function_exists('school_pass_mark')) {
    function school_pass_mark(): float
    {
        $settings = school_report_settings();
        return (float) ($settings['pass_mark'] ?? 10.0);
    }
}

if (!function_exists('school_trimester_label')) {
    function school_trimester_label(string $termCode): string
    {
        $config = new SchoolConfig();

        return $config->trimesters[$termCode] ?? $termCode;
    }
}

if (!function_exists('school_academic_level')) {
    function school_academic_level(int $levelCode): string
    {
        $config = new SchoolConfig();

        return $config->academicLevels[$levelCode] ?? "Niveau {$levelCode}";
    }
}

if (!function_exists('school_legal_reference')) {
    function school_legal_reference(string $refType = 'framework'): string
    {
        $config = new SchoolConfig();
        $settingsMap = [
            'framework' => school_setting('bulletin_legal_framework', $config->legalReferences['framework'] ?? ''),
            'minesec' => school_setting('bulletin_legal_minesec', $config->legalReferences['minesec'] ?? ''),
            'minedub' => school_setting('bulletin_legal_minedub', $config->legalReferences['minedub'] ?? ''),
            'regulation' => school_setting('bulletin_legal_regulation', $config->legalReferences['regulation'] ?? ''),
        ];

        return (string) ($settingsMap[$refType] ?? '');
    }
}

if (!function_exists('school_staff_name')) {
    function school_staff_name(string $role): string
    {
        $config = new SchoolConfig();
        if ($role === 'principal') {
            return (string) school_setting('bulletin_principal_name', $config->principalName);
        }
        if ($role === 'censor') {
            return (string) school_setting('bulletin_censor_name', $config->censorName);
        }

        return '';
    }
}

if (!function_exists('format_as_currency')) {
    function format_as_currency(float $amount): string
    {
        return number_format($amount, 0, ',', ' ') . ' FCFA';
    }
}

if (!function_exists('grade_status')) {
    function grade_status(float $marks, ?float $total = null): array
    {
        $config = new SchoolConfig();
        $passMark = $config->passMark;
        $excellenceMark = $config->excellenceMark;

        if ($marks >= $excellenceMark) {
            return [
                'label' => 'Excellent',
                'class' => 'status-excellent',
                'color' => '#1c7b49',
                'bg' => '#e8f9ef',
                'icon' => 'fa-star',
            ];
        }

        if ($marks >= $passMark) {
            return [
                'label' => 'Admis',
                'class' => 'status-pass',
                'color' => '#1c7b49',
                'bg' => '#e8f9ef',
                'icon' => 'fa-check-circle',
            ];
        }

        return [
            'label' => 'Non Admis',
            'class' => 'status-fail',
            'color' => '#a73221',
            'bg' => '#ffeceb',
            'icon' => 'fa-times-circle',
        ];
    }
}

if (!function_exists('percentage')) {
    function percentage(float $value, float $total): string
    {
        if ($total <= 0) {
            return '0%';
        }

        return round(($value / $total) * 100, 1) . '%';
    }
}

if (!function_exists('average_color')) {
    function average_color(float $average): string
    {
        if ($average >= 18) {
            return '#1c7b49';
        }

        if ($average >= 10) {
            return '#0f5a77';
        }

        return '#a73221';
    }
}
