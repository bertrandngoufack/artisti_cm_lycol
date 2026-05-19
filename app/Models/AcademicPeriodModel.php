<?php

namespace App\Models;

use CodeIgniter\Model;

class AcademicPeriodModel extends Model
{
    protected $table = 'academic_periods';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;

    protected $allowedFields = [
        'name', 'period_type', 'start_date', 'end_date', 'academic_year', 
        'is_active', 'description', 'created_at', 'updated_at'
    ];

    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    protected $validationRules = [
        'name' => 'required|min_length[2]|max_length[100]',
        'period_type' => 'required|in_list[1ER_TRIMESTRE,2EME_TRIMESTRE,3EME_TRIMESTRE]',
        'start_date' => 'required|valid_date',
        'end_date' => 'required|valid_date',
        'academic_year' => 'required|min_length[4]|max_length[9]',
        'is_active' => 'permit_empty|in_list[0,1]'
    ];

    protected $skipValidation = false;
    protected $cleanValidationRules = true;
    protected $lastDomainError = null;

    /**
     * Récupérer toutes les périodes académiques actives
     */
    public function getActivePeriods($academicYear = null)
    {
        if (!$academicYear) {
            $academicYear = $this->getCurrentAcademicYear();
        }

        return $this->where('academic_year', $academicYear)
                   ->where('is_active', 1)
                   ->orderBy('start_date', 'ASC')
                   ->findAll();
    }

    /**
     * Récupérer la période académique actuelle
     */
    public function getCurrentPeriod($academicYear = null)
    {
        if (!$academicYear) {
            $academicYear = $this->getCurrentAcademicYear();
        }

        $currentDate = date('Y-m-d');
        
        return $this->where('academic_year', $academicYear)
                   ->where('is_active', 1)
                   ->where('start_date <=', $currentDate)
                   ->where('end_date >=', $currentDate)
                   ->first();
    }

    /**
     * Récupérer une période par type et année
     */
    public function getPeriodByType($periodType, $academicYear = null)
    {
        if (!$academicYear) {
            $academicYear = $this->getCurrentAcademicYear();
        }

        return $this->where('period_type', $periodType)
                   ->where('academic_year', $academicYear)
                   ->where('is_active', 1)
                   ->first();
    }

    /**
     * Créer les périodes par défaut pour une nouvelle année académique
     */
    public function createDefaultPeriods($academicYear)
    {
        if (!$this->isValidAcademicYear($academicYear)) {
            $this->lastDomainError = 'Format d\'année académique invalide. Utilisez AAAA-AAAA avec année de fin = année de début + 1.';
            return false;
        }

        if ($this->academicYearExists($academicYear)) {
            $this->lastDomainError = 'Cette année académique existe déjà.';
            return false;
        }

        // Extraire l'année de début et de fin
        $years = explode('-', $academicYear);
        $startYear = $years[0];
        $endYear = $years[1];
        
        $defaultPeriods = [
            [
                'name' => '1er Trimestre',
                'period_type' => '1ER_TRIMESTRE',
                'start_date' => $startYear . '-09-01',
                'end_date' => $startYear . '-12-20',
                'academic_year' => $academicYear,
                'is_active' => 1,
                'description' => 'Premier trimestre de l\'année académique ' . $academicYear
            ],
            [
                'name' => '2ème Trimestre',
                'period_type' => '2EME_TRIMESTRE',
                'start_date' => $endYear . '-01-06',
                'end_date' => $endYear . '-03-28',
                'academic_year' => $academicYear,
                'is_active' => 1,
                'description' => 'Deuxième trimestre de l\'année académique ' . $academicYear
            ],
            [
                'name' => '3ème Trimestre',
                'period_type' => '3EME_TRIMESTRE',
                'start_date' => $endYear . '-04-07',
                'end_date' => $endYear . '-06-30',
                'academic_year' => $academicYear,
                'is_active' => 1,
                'description' => 'Troisième trimestre de l\'année académique ' . $academicYear
            ]
        ];

        $this->db->transBegin();
        foreach ($defaultPeriods as $period) {
            if (!$this->insert($period)) {
                $this->db->transRollback();
                $this->lastDomainError = 'Impossible de créer les périodes par défaut pour cette année académique.';
                return false;
            }
        }

        $this->db->transCommit();
        return true;
    }

    public function isValidAcademicYear($academicYear)
    {
        if (!is_string($academicYear) || !preg_match('/^(\d{4})-(\d{4})$/', $academicYear, $m)) {
            return false;
        }

        $start = (int) $m[1];
        $end = (int) $m[2];
        return $end === ($start + 1);
    }

    public function isDateRangeInsideAcademicYear($startDate, $endDate, $academicYear)
    {
        if (!$this->isValidAcademicYear($academicYear)) {
            return false;
        }

        [$startYear, $endYear] = explode('-', $academicYear);
        $yearStart = $startYear . '-09-01';
        $yearEnd = $endYear . '-08-31';

        return $startDate >= $yearStart && $endDate <= $yearEnd;
    }

    public function hasOverlappingPeriods($academicYear, $startDate, $endDate, $excludeId = null)
    {
        $builder = $this->where('academic_year', $academicYear)
            ->where('is_active', 1)
            ->where('start_date <=', $endDate)
            ->where('end_date >=', $startDate);

        if ($excludeId !== null) {
            $builder->where('id !=', (int) $excludeId);
        }

        return $builder->countAllResults() > 0;
    }

    /**
     * Vérifier si une année académique existe déjà
     */
    public function academicYearExists($academicYear)
    {
        return $this->where('academic_year', $academicYear)->countAllResults() > 0;
    }

    /**
     * Récupérer toutes les années académiques disponibles
     */
    public function getAvailableAcademicYears()
    {
        return $this->select('DISTINCT(academic_year) as academic_year')
                   ->orderBy('academic_year', 'DESC')
                   ->findAll();
    }

    /**
     * Calculer la durée d'une période en jours
     */
    public function calculateDuration($startDate, $endDate)
    {
        $start = new \DateTime($startDate);
        $end = new \DateTime($endDate);
        $interval = $start->diff($end);
        
        $months = $interval->m;
        $days = $interval->d;
        
        if ($months > 0) {
            return $months . ' mois ' . $days . ' jours';
        } else {
            return $days . ' jours';
        }
    }

    /**
     * Déterminer le statut d'une période
     */
    public function getPeriodStatus($startDate, $endDate)
    {
        $currentDate = date('Y-m-d');
        
        if ($currentDate < $startDate) {
            return 'À venir';
        } elseif ($currentDate >= $startDate && $currentDate <= $endDate) {
            return 'En cours';
        } else {
            return 'Terminé';
        }
    }

    /**
     * Récupérer l'année académique actuelle
     */
    public function getCurrentAcademicYear()
    {
        $currentYear = date('Y');
        $currentMonth = date('n');
        
        // Si nous sommes entre septembre et décembre, c'est l'année en cours
        // Sinon, c'est l'année précédente
        if ($currentMonth >= 9) {
            return $currentYear . '-' . ($currentYear + 1);
        } else {
            return ($currentYear - 1) . '-' . $currentYear;
        }
    }

    /**
     * Récupérer les statistiques des périodes
     */
    public function getPeriodStats($academicYear = null)
    {
        if (!$academicYear) {
            $academicYear = $this->getCurrentAcademicYear();
        }

        $periods = $this->getActivePeriods($academicYear);
        $stats = [];

        foreach ($periods as $period) {
            $stats[$period['period_type']] = [
                'name' => $period['name'],
                'start_date' => $period['start_date'],
                'end_date' => $period['end_date'],
                'duration' => $this->calculateDuration($period['start_date'], $period['end_date']),
                'status' => $this->getPeriodStatus($period['start_date'], $period['end_date'])
            ];
        }

        return $stats;
    }

    /**
     * Mettre à jour une période académique
     */
    public function updatePeriod($periodId, $data)
    {
        $this->lastDomainError = null;

        // Vérifier que la période existe
        $period = $this->find($periodId);
        if (!$period) {
            $this->lastDomainError = 'Période académique introuvable.';
            return false;
        }

        // Vérifier que les dates sont cohérentes
        if (isset($data['start_date']) && isset($data['end_date'])) {
            if ($data['start_date'] >= $data['end_date']) {
                $this->lastDomainError = 'La date de début doit être antérieure à la date de fin.';
                return false;
            }

            if (!$this->isDateRangeInsideAcademicYear($data['start_date'], $data['end_date'], $period['academic_year'])) {
                $this->lastDomainError = 'Les dates doivent rester dans les bornes de l\'année académique sélectionnée.';
                return false;
            }

            if ($this->hasOverlappingPeriods($period['academic_year'], $data['start_date'], $data['end_date'], $periodId)) {
                $this->lastDomainError = 'Chevauchement détecté avec une autre période académique de la même année.';
                return false;
            }
        }

        return $this->update($periodId, $data);
    }

    public function getLastDomainError()
    {
        return $this->lastDomainError;
    }

    public function getYearCoherenceReport($academicYear)
    {
        $periods = $this->where('academic_year', $academicYear)
            ->where('is_active', 1)
            ->orderBy('start_date', 'ASC')
            ->findAll();

        $requiredTypes = ['1ER_TRIMESTRE', '2EME_TRIMESTRE', '3EME_TRIMESTRE'];
        $presentTypes = array_values(array_unique(array_map(static function ($row) {
            return (string) ($row['period_type'] ?? '');
        }, $periods)));
        $missingTypes = array_values(array_diff($requiredTypes, $presentTypes));

        $overlaps = 0;
        $gaps = 0;
        for ($i = 1, $len = count($periods); $i < $len; $i++) {
            $prevEnd = (string) $periods[$i - 1]['end_date'];
            $currStart = (string) $periods[$i]['start_date'];

            if ($currStart <= $prevEnd) {
                $overlaps++;
                continue;
            }

            $expectedStart = date('Y-m-d', strtotime($prevEnd . ' +1 day'));
            if ($currStart > $expectedStart) {
                $gaps++;
            }
        }

        return [
            'total_periods' => count($periods),
            'missing_types' => $missingTypes,
            'overlaps' => $overlaps,
            'gaps' => $gaps,
            'is_coherent' => count($missingTypes) === 0 && $overlaps === 0,
        ];
    }

    /**
     * Désactiver toutes les périodes d'une année académique
     */
    public function deactivateYear($academicYear)
    {
        return $this->where('academic_year', $academicYear)
                   ->set(['is_active' => 0])
                   ->update();
    }

    /**
     * Activer une année académique
     */
    public function activateYear($academicYear)
    {
        return $this->where('academic_year', $academicYear)
                   ->set(['is_active' => 1])
                   ->update();
    }
}
