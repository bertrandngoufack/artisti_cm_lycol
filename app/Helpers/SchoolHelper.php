<?php

namespace App\Helpers;

use Config\SchoolConfig;

/**
 * School Helper
 * Fonctions utilitaires pour accéder à la configuration de l'établissement
 */

if (!function_exists('school_info')) {
    /**
     * Retourner les informations de l'établissement
     */
    function school_info(?string $key = null)
    {
        $config = new SchoolConfig();
        $info = $config->getSchoolInfo();
        
        return $key ? ($info[$key] ?? null) : $info;
    }
}

if (!function_exists('school_logo')) {
    /**
     * Retourner l'URL du logo de l'école
     */
    function school_logo(?string $type = 'main'): string
    {
        $config = new SchoolConfig();
        return $config->getLogoPath($type);
    }
}

if (!function_exists('school_color')) {
    /**
     * Retourner une couleur de la palette LyCol
     */
    function school_color(string $colorType = 'primary'): string
    {
        $config = new SchoolConfig();
        $colors = $config->getColorPalette();
        
        return $colors[$colorType] ?? $colors['primary'];
    }
}

if (!function_exists('school_colors')) {
    /**
     * Retourner la palette complète de couleurs
     */
    function school_colors(): array
    {
        $config = new SchoolConfig();
        return $config->getColorPalette();
    }
}

if (!function_exists('school_report_settings')) {
    /**
     * Retourner les paramètres des bulletins
     */
    function school_report_settings(): array
    {
        $config = new SchoolConfig();
        return $config->getReportCardSettings();
    }
}

if (!function_exists('school_name')) {
    /**
     * Retourner le nom de l'établissement
     */
    function school_name(): string
    {
        $config = new SchoolConfig();
        return $config->schoolName;
    }
}

if (!function_exists('school_pass_mark')) {
    /**
     * Retourner le seuil de réussite configuré
     */
    function school_pass_mark(): float
    {
        $config = new SchoolConfig();
        return $config->passMark;
    }
}

if (!function_exists('school_trimester_label')) {
    /**
     * Retourner l'étiquette d'un trimestre
     */
    function school_trimester_label(string $termCode): string
    {
        $config = new SchoolConfig();
        return $config->trimesters[$termCode] ?? $termCode;
    }
}

if (!function_exists('school_academic_level')) {
    /**
     * Retourner l'étiquette d'un niveau académique
     */
    function school_academic_level(int $levelCode): string
    {
        $config = new SchoolConfig();
        return $config->academicLevels[$levelCode] ?? "Niveau $levelCode";
    }
}

if (!function_exists('school_legal_reference')) {
    /**
     * Retourner une référence légale
     */
    function school_legal_reference(string $refType = 'framework'): string
    {
        $config = new SchoolConfig();
        return $config->legalReferences[$refType] ?? '';
    }
}

if (!function_exists('format_as_currency')) {
    /**
     * Formater un nombre en devise (CFA Francs Camerounais)
     */
    function format_as_currency(float $amount): string
    {
        return number_format($amount, 0, ',', ' ') . ' FCFA';
    }
}

if (!function_exists('grade_status')) {
    /**
     * Retourner le statut et les couleurs pour une note
     */
    function grade_status(float $marks, ?float $total = null): array
    {
        $config = new SchoolConfig();
        $passMark = $config->passMark;
        $excellenceMark = $config->excellenceMark;
        
        if ($marks >= $excellenceMark) {
            return [
                'label'    => 'Excellent',
                'class'    => 'status-excellent',
                'color'    => '#1c7b49',
                'bg'       => '#e8f9ef',
                'icon'     => 'fa-star',
            ];
        } elseif ($marks >= $passMark) {
            return [
                'label'    => 'Admis',
                'class'    => 'status-pass',
                'color'    => '#1c7b49',
                'bg'       => '#e8f9ef',
                'icon'     => 'fa-check-circle',
            ];
        } else {
            return [
                'label'    => 'Non Admis',
                'class'    => 'status-fail',
                'color'    => '#a73221',
                'bg'       => '#ffeceb',
                'icon'     => 'fa-times-circle',
            ];
        }
    }
}

if (!function_exists('percentage')) {
    /**
     * Calculer et formater un pourcentage
     */
    function percentage(float $value, float $total): string
    {
        if ($total <= 0) {
            return '0%';
        }
        return round(($value / $total) * 100, 1) . '%';
    }
}

if (!function_exists('average_color')) {
    /**
     * Retourner une couleur basée sur la moyenne
     */
    function average_color(float $average): string
    {
        if ($average >= 18) {
            return '#1c7b49'; // Excellent - Green
        } elseif ($average >= 10) {
            return '#0f5a77'; // Pass - Blue
        } else {
            return '#a73221'; // Fail - Red
        }
    }
}
