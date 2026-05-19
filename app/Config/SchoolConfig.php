<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

/**
 * School Configuration
 * Configuration des paramètres de l'établissement scolaire
 * Utilisée pour les bulletins, en-têtes, pieds de page, logos, etc.
 */
class SchoolConfig extends BaseConfig
{
    /**
     * Informations de l'établissement scolaire
     */
    public string $schoolName = 'LyCol - Lycée Moderne';
    public string $schoolAcronym = 'LYCOL';
    public string $schoolMotto = 'Excellence, Rigueur, Intégrité';
    
    /**
     * Adresse et contacts
     */
    public string $schoolAddress = 'Douala, Cameroun';
    public string $schoolPhone = '+237 6XX XXX XXX';
    public string $schoolEmail = 'contact@lycol.cm';
    public string $schoolWebsite = 'www.lycol.cm';
    
    /**
     * Logos et images (chemins relatifs au répertoire public/)
     */
    public string $schoolLogo = 'uploads/school/logo.png';              // Logo principal de l'école
    public string $schoolLogoAlt = 'uploads/school/logo-white.png';    // Logo version blanc
    public string $schoolStamp = 'uploads/school/stamp.png';            // Tampon officiel
    public string $headerBackgroundImage = 'uploads/school/header-bg.jpg'; // Image d'en-tête
    
    /**
     * Identité visuelle pour les bulletins
     */
    public string $principalName = 'Proviseur/Chef d\'établissement';
    public string $principalSignature = 'uploads/school/signatures/principal.png';
    public string $censorName = 'Censor';
    public string $censorSignature = 'uploads/school/signatures/censor.png';
    
    /**
     * Couleurs et styling (pour exports PDF/Excel)
     */
    public string $primaryColor = '#1d3557';      // LyCol Primary (Navy)
    public string $secondaryColor = '#2a6f97';   // LyCol Secondary (Blue)
    public string $accentColor = '#52b788';      // LyCol Accent (Green)
    public string $backgroundColor = '#f8f9fa';  // Fond des documents
    public string $textColor = '#333333';        // Couleur du texte principal
    public string $borderColor = '#e0e0e0';      // Couleur des bordures
    
    /**
     * Paramètres des bulletins
     */
    public string $reportCardTitle = 'BULLETIN SCOLAIRE';
    public string $reportCardFooter = 'Confidentiel - Document à conserver';
    public bool $showSchoolStamp = true;         // Afficher le tampon
    public bool $showSignatures = true;          // Afficher les signatures
    public bool $showQRCode = true;              // Afficher QR code (validation)
    public float $passMark = 10.0;              // Seuil de réussite
    public float $excellenceMark = 18.0;        // Seuil d'excellence
    
    /**
     * Paramètres d'impression
     */
    public bool $printInColor = true;
    public bool $printHeaderFooter = true;
    public string $paperSize = 'A4';
    public string $paperOrientation = 'portrait';
    
    /**
     * Nomenclature académique Camerounaise
     */
    public array $trimesters = [
        'T1' => 'Premier Trimestre (Septembre - Novembre)',
        'T2' => 'Deuxième Trimestre (Décembre - Février)',
        'T3' => 'Troisième Trimestre (Mars - Mai)',
    ];
    
    public array $academicLevels = [
        1  => 'Classe 1 (CP)',
        2  => 'Classe 2 (CE1)',
        3  => 'Classe 3 (CE2)',
        4  => 'Classe 4 (CM1)',
        5  => 'Classe 5 (CM2)',
        6  => 'Sixième',
        7  => 'Cinquième',
        8  => 'Quatrième',
        9  => 'Troisième',
        10 => 'Seconde C',
        11 => 'Première C',
        12 => 'Terminale C',
        13 => 'Seconde A4',
        14 => 'Première A4',
        15 => 'Terminale A4',
    ];
    
    /**
     * Références légales Camerounaises
     */
    public array $legalReferences = [
        'framework' => 'Loi N°98/004 du 14 avril 1998 d\'orientation de l\'éducation au Cameroun',
        'minesec'   => 'Ministère de l\'Éducation Nationale (MINESEC)',
        'minedub'   => 'Ministère de l\'Éducation de Base (MINEDUB)',
        'regulation' => 'Arrêté d\'organisation pédagogique des cycles d\'enseignement',
    ];
    
    /**
     * Retourner le chemin complet d'un logo/image
     */
    public function getLogoPath(string $logoType = 'main'): string
    {
        return match($logoType) {
            'main'       => base_url($this->schoolLogo),
            'alt'        => base_url($this->schoolLogoAlt),
            'stamp'      => base_url($this->schoolStamp),
            'header'     => base_url($this->headerBackgroundImage),
            'principal'  => base_url($this->principalSignature),
            'censor'     => base_url($this->censorSignature),
            default      => base_url($this->schoolLogo),
        };
    }
    
    /**
     * Retourner les informations complètes de l'établissement
     */
    public function getSchoolInfo(): array
    {
        return [
            'name'       => $this->schoolName,
            'acronym'    => $this->schoolAcronym,
            'motto'      => $this->schoolMotto,
            'address'    => $this->schoolAddress,
            'phone'      => $this->schoolPhone,
            'email'      => $this->schoolEmail,
            'website'    => $this->schoolWebsite,
            'logo'       => $this->getLogoPath('main'),
            'logo_alt'   => $this->getLogoPath('alt'),
            'stamp'      => $this->getLogoPath('stamp'),
        ];
    }
    
    /**
     * Retourner les couleurs pour CSS/HTML
     */
    public function getColorPalette(): array
    {
        return [
            'primary'       => $this->primaryColor,
            'secondary'     => $this->secondaryColor,
            'accent'        => $this->accentColor,
            'background'    => $this->backgroundColor,
            'text'          => $this->textColor,
            'border'        => $this->borderColor,
        ];
    }
    
    /**
     * Retourner les paramètres de bulletin
     */
    public function getReportCardSettings(): array
    {
        return [
            'title'              => $this->reportCardTitle,
            'footer'             => $this->reportCardFooter,
            'show_stamp'         => $this->showSchoolStamp,
            'show_signatures'    => $this->showSignatures,
            'show_qrcode'        => $this->showQRCode,
            'pass_mark'          => $this->passMark,
            'excellence_mark'    => $this->excellenceMark,
        ];
    }
}
