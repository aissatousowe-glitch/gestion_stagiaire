<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class StagiaireSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'nom'                      => 'Amadou Diallo',
                'profil'                   => 'Full-Stack Avancé',
                'assigne_a'                => 'Jean Dupont',
                'niveau'                   => 'Avancé',
                'technologies_principales' => 'Node.js, React, Docker, PostgreSQL',
                'formation'                => 'Master 2 Informatique - Université Cheikh Anta Diop',
                'experience_pro'           => 'Stage chez Orange Sénégal (6 mois), Développeur freelance (1 an)',
                'projets_notables'         => 'Application e-commerce (React/Node.js), API REST microservices',
                'email'                    => 'amadou.diallo@example.com',
                'telephone'                => '+221 77 123 45 67',
                'autre'                    => 'Disponible pour CDI après le stage',
                'cv_filename'              => null,
                'cv_path'                  => null,
                'created_at'               => date('Y-m-d H:i:s'),
                'updated_at'               => date('Y-m-d H:i:s'),
            ],
            [
                'nom'                      => 'Fatou Ndiaye',
                'profil'                   => 'Full-Stack / Data Science',
                'assigne_a'                => 'Marie Martin',
                'niveau'                   => 'Intermédiaire',
                'technologies_principales' => 'Python, Django, TensorFlow, MySQL',
                'formation'                => 'Licence 3 Data Science - École Polytechnique',
                'experience_pro'           => 'Stage analyse données chez Expresso (3 mois)',
                'projets_notables'         => 'Modèle prédiction churn clients, Dashboard analytics',
                'email'                    => 'fatou.ndiaye@example.com',
                'telephone'                => '+221 76 987 65 43',
                'autre'                    => null,
                'cv_filename'              => null,
                'cv_path'                  => null,
                'created_at'               => date('Y-m-d H:i:s'),
                'updated_at'               => date('Y-m-d H:i:s'),
            ],
            [
                'nom'                      => 'Ibrahima Sow',
                'profil'                   => 'Développeur Mobile',
                'assigne_a'                => 'Jean Dupont',
                'niveau'                   => 'Intermédiaire',
                'technologies_principales' => 'Flutter, Dart, Firebase, Android',
                'formation'                => 'Licence 3 Génie Logiciel - ISM',
                'experience_pro'           => 'Développeur mobile freelance (6 mois)',
                'projets_notables'         => 'Application mobile livraison (Flutter), App santé',
                'email'                    => 'ibrahima.sow@example.com',
                'telephone'                => '+221 70 456 78 90',
                'autre'                    => null,
                'cv_filename'              => null,
                'cv_path'                  => null,
                'created_at'               => date('Y-m-d H:i:s'),
                'updated_at'               => date('Y-m-d H:i:s'),
            ],
            [
                'nom'                      => 'Aissatou Balde',
                'profil'                   => 'Développeur Web Back-End',
                'assigne_a'                => 'Pierre Lefebvre',
                'niveau'                   => 'Débutant',
                'technologies_principales' => 'PHP, Laravel, MySQL, REST API',
                'formation'                => 'BTS Informatique - Lycée Technique',
                'experience_pro'           => 'Pas d\'expérience professionnelle',
                'projets_notables'         => 'Site e-commerce Laravel (projet académique)',
                'email'                    => 'aissatou.balde@example.com',
                'telephone'                => '+221 78 234 56 78',
                'autre'                    => 'Très motivée, apprend vite',
                'cv_filename'              => null,
                'cv_path'                  => null,
                'created_at'               => date('Y-m-d H:i:s'),
                'updated_at'               => date('Y-m-d H:i:s'),
            ],
            [
                'nom'                      => 'Moussa Camara',
                'profil'                   => 'Full-Stack Avancé',
                'assigne_a'                => 'Marie Martin',
                'niveau'                   => 'Avancé',
                'technologies_principales' => 'Spring Boot, Angular, Java, Docker, Kubernetes',
                'formation'                => 'Master 2 Ingénierie Logiciel - ESP',
                'experience_pro'           => 'Développeur Java chez SFD Sénégal (1 an)',
                'projets_notables'         => 'Système gestion bancaire microservices, API Spring Boot',
                'email'                    => 'moussa.camara@example.com',
                'telephone'                => '+221 77 345 67 89',
                'autre'                    => 'Expert CI/CD et DevOps',
                'cv_filename'              => null,
                'cv_path'                  => null,
                'created_at'               => date('Y-m-d H:i:s'),
                'updated_at'               => date('Y-m-d H:i:s'),
            ],
        ];

        $this->db->table('stagiaires')->insertBatch($data);
    }
}
