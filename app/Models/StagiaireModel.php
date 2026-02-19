<?php

namespace App\Models;

use CodeIgniter\Model;

class StagiaireModel extends Model
{
    protected $table      = 'stagiaires';
    protected $primaryKey = 'id';

    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;

    protected $allowedFields = [
        'nom',
        'profil',
        'assigne_a',
        'niveau',
        'technologies_principales',
        'formation',
        'experience_pro',
        'projets_notables',
        'email',
        'telephone',
        'autre',
        'cv_filename',
        'cv_path',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules = [
        'nom'     => 'required|min_length[2]|max_length[255]',
        'profil'  => 'required|max_length[255]',
        'assigne_a' => 'required|max_length[255]',
        'niveau'  => 'required|in_list[Avancé,Intermédiaire,Débutant]',
        'email'   => 'required|valid_email|max_length[255]|is_unique[stagiaires.email,id,{id}]',
        'telephone' => 'permit_empty|max_length[50]',
    ];

    protected $validationMessages = [
        'nom' => [
            'required'   => 'Le nom est obligatoire.',
            'min_length' => 'Le nom doit contenir au moins 2 caractères.',
        ],
        'profil' => [
            'required' => 'Le profil est obligatoire.',
        ],
        'assigne_a' => [
            'required' => 'Le superviseur est obligatoire.',
        ],
        'niveau' => [
            'required' => 'Le niveau est obligatoire.',
            'in_list'  => 'Le niveau doit être Avancé, Intermédiaire ou Débutant.',
        ],
        'email' => [
            'required'    => 'L\'email est obligatoire.',
            'valid_email' => 'L\'email n\'est pas valide.',
            'is_unique'   => 'Cet email est déjà utilisé.',
        ],
    ];

    protected $skipValidation = false;

    /**
     * Get statistics for dashboard
     */
    public function getStats(): array
    {
        $total = $this->countAll();

        // By profile
        $byProfil = $this->select('profil, COUNT(*) as count')
            ->groupBy('profil')
            ->orderBy('count', 'DESC')
            ->findAll();

        // By niveau
        $byNiveau = $this->select('niveau, COUNT(*) as count')
            ->groupBy('niveau')
            ->findAll();

        // By supervisor
        $bySupervisor = $this->select('assigne_a, COUNT(*) as count')
            ->groupBy('assigne_a')
            ->orderBy('count', 'DESC')
            ->findAll();

        return [
            'total'        => $total,
            'by_profil'    => $byProfil,
            'by_niveau'    => $byNiveau,
            'by_supervisor' => $bySupervisor,
        ];
    }

    /**
     * Search and filter stagiaires
     */
    public function search(string $keyword = '', string $niveau = '', string $profil = '', string $assigne_a = '')
    {
        $builder = $this->builder();

        if ($keyword !== '') {
            $builder->groupStart()
                ->like('nom', $keyword)
                ->orLike('profil', $keyword)
                ->orLike('technologies_principales', $keyword)
                ->orLike('email', $keyword)
                ->groupEnd();
        }

        if ($niveau !== '') {
            $builder->where('niveau', $niveau);
        }

        if ($profil !== '') {
            $builder->like('profil', $profil);
        }

        if ($assigne_a !== '') {
            $builder->where('assigne_a', $assigne_a);
        }

        return $builder;
    }

    /**
     * Get distinct profils for filters
     */
    public function getProfils(): array
    {
        return $this->select('profil')
            ->distinct()
            ->orderBy('profil')
            ->findAll();
    }

    /**
     * Get distinct supervisors for filters
     */
    public function getSupervisors(): array
    {
        return $this->select('assigne_a')
            ->distinct()
            ->orderBy('assigne_a')
            ->findAll();
    }
}
