<?php

namespace App\Controllers;

use App\Models\StagiaireModel;
use CodeIgniter\Controller;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class StagiaireController extends BaseController
{
    protected StagiaireModel $model;
    protected string $uploadPath;

    public function __construct()
    {
        $this->model      = new StagiaireModel();
        $this->uploadPath = WRITEPATH . 'uploads/cv/';

        // Ensure upload directory exists
        if (! is_dir($this->uploadPath)) {
            mkdir($this->uploadPath, 0755, true);
        }
    }

    /**
     * Dashboard / home page
     */
    public function dashboard(): string
    {
        $stats = $this->model->getStats();
        $recent = $this->model->orderBy('created_at', 'DESC')->limit(5)->findAll();

        return view('dashboard/index', [
            'stats'  => $stats,
            'recent' => $recent,
        ]);
    }

    /**
     * Liste paginée des stagiaires avec recherche et filtres
     */
    public function index(): string
    {
        $keyword   = $this->request->getGet('q') ?? '';
        $niveau    = $this->request->getGet('niveau') ?? '';
        $profil    = $this->request->getGet('profil') ?? '';
        $assigne_a = $this->request->getGet('assigne_a') ?? '';
        $sort      = $this->request->getGet('sort') ?? 'created_at';
        $order     = $this->request->getGet('order') ?? 'DESC';

        $allowedSort = ['nom', 'profil', 'assigne_a', 'niveau', 'created_at'];
        if (! in_array($sort, $allowedSort)) {
            $sort = 'created_at';
        }
        $order = strtoupper($order) === 'ASC' ? 'ASC' : 'DESC';

        $builder = $this->model->search($keyword, $niveau, $profil, $assigne_a);
        $builder->orderBy($sort, $order);

        $perPage    = 10;
        $totalRows  = $builder->countAllResults(false);
        $page       = (int) ($this->request->getGet('page') ?? 1);
        $offset     = ($page - 1) * $perPage;

        $stagiaires = $builder->limit($perPage, $offset)->get()->getResultArray();

        $pager = \Config\Services::pager();

        return view('stagiaires/index', [
            'stagiaires' => $stagiaires,
            'total'      => $totalRows,
            'perPage'    => $perPage,
            'page'       => $page,
            'pages'      => (int) ceil($totalRows / $perPage),
            'keyword'    => $keyword,
            'niveau'     => $niveau,
            'profil'     => $profil,
            'assigne_a'  => $assigne_a,
            'sort'       => $sort,
            'order'      => $order,
            'profils'    => $this->model->getProfils(),
            'supervisors' => $this->model->getSupervisors(),
        ]);
    }

    /**
     * Formulaire d'ajout
     */
    public function create(): string
    {
        return view('stagiaires/create', [
            'validation' => \Config\Services::validation(),
        ]);
    }

    /**
     * Enregistrement d'un nouveau stagiaire
     */
    public function store()
    {
        $rules = [
            'nom'       => 'required|min_length[2]|max_length[255]',
            'profil'    => 'required|max_length[255]',
            'assigne_a' => 'required|max_length[255]',
            'niveau'    => 'required|in_list[Avancé,Intermédiaire,Débutant]',
            'email'     => 'required|valid_email|max_length[255]|is_unique[stagiaires.email]',
            'telephone' => 'permit_empty|max_length[50]',
        ];

        if (! $this->validate($rules)) {
            return view('stagiaires/create', [
                'validation' => $this->validator,
                'old'        => $this->request->getPost(),
            ]);
        }

        $cvData = $this->handleCvUpload();
        if ($cvData === false) {
            return view('stagiaires/create', [
                'validation' => $this->validator,
                'old'        => $this->request->getPost(),
                'cv_error'   => $this->cvError,
            ]);
        }

        $data = [
            'nom'                      => $this->request->getPost('nom'),
            'profil'                   => $this->request->getPost('profil'),
            'assigne_a'                => $this->request->getPost('assigne_a'),
            'niveau'                   => $this->request->getPost('niveau'),
            'technologies_principales' => $this->request->getPost('technologies_principales'),
            'formation'                => $this->request->getPost('formation'),
            'experience_pro'           => $this->request->getPost('experience_pro'),
            'projets_notables'         => $this->request->getPost('projets_notables'),
            'email'                    => $this->request->getPost('email'),
            'telephone'                => $this->request->getPost('telephone'),
            'autre'                    => $this->request->getPost('autre'),
            'cv_filename'              => $cvData['filename'] ?? null,
            'cv_path'                  => $cvData['path'] ?? null,
        ];

        $this->model->skipValidation(true)->insert($data);

        session()->setFlashdata('success', 'Stagiaire ajouté avec succès !');
        return redirect()->to('/stagiaires');
    }

    /**
     * Détails d'un stagiaire
     */
    public function show(int $id): string
    {
        $stagiaire = $this->model->find($id);
        if (! $stagiaire) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Stagiaire introuvable.');
        }

        return view('stagiaires/show', ['stagiaire' => $stagiaire]);
    }

    /**
     * Formulaire de modification
     */
    public function edit(int $id): string
    {
        $stagiaire = $this->model->find($id);
        if (! $stagiaire) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Stagiaire introuvable.');
        }

        return view('stagiaires/edit', [
            'stagiaire'  => $stagiaire,
            'validation' => \Config\Services::validation(),
        ]);
    }

    /**
     * Mise à jour d'un stagiaire
     */
    public function update(int $id)
    {
        $stagiaire = $this->model->find($id);
        if (! $stagiaire) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Stagiaire introuvable.');
        }

        $rules = [
            'nom'       => 'required|min_length[2]|max_length[255]',
            'profil'    => 'required|max_length[255]',
            'assigne_a' => 'required|max_length[255]',
            'niveau'    => 'required|in_list[Avancé,Intermédiaire,Débutant]',
            'email'     => "required|valid_email|max_length[255]|is_unique[stagiaires.email,id,{$id}]",
            'telephone' => 'permit_empty|max_length[50]',
        ];

        if (! $this->validate($rules)) {
            return view('stagiaires/edit', [
                'stagiaire'  => $stagiaire,
                'validation' => $this->validator,
            ]);
        }

        $cvData = $this->handleCvUpload();
        if ($cvData === false) {
            return view('stagiaires/edit', [
                'stagiaire'  => $stagiaire,
                'validation' => $this->validator,
                'cv_error'   => $this->cvError,
            ]);
        }

        $data = [
            'nom'                      => $this->request->getPost('nom'),
            'profil'                   => $this->request->getPost('profil'),
            'assigne_a'                => $this->request->getPost('assigne_a'),
            'niveau'                   => $this->request->getPost('niveau'),
            'technologies_principales' => $this->request->getPost('technologies_principales'),
            'formation'                => $this->request->getPost('formation'),
            'experience_pro'           => $this->request->getPost('experience_pro'),
            'projets_notables'         => $this->request->getPost('projets_notables'),
            'email'                    => $this->request->getPost('email'),
            'telephone'                => $this->request->getPost('telephone'),
            'autre'                    => $this->request->getPost('autre'),
        ];

        if ($cvData !== null) {
            // Delete old CV if exists
            if ($stagiaire['cv_path'] && file_exists($stagiaire['cv_path'])) {
                unlink($stagiaire['cv_path']);
            }
            $data['cv_filename'] = $cvData['filename'];
            $data['cv_path']     = $cvData['path'];
        }

        $this->model->skipValidation(true)->update($id, $data);

        session()->setFlashdata('success', 'Stagiaire mis à jour avec succès !');
        return redirect()->to('/stagiaires/' . $id);
    }

    /**
     * Suppression d'un stagiaire
     */
    public function delete(int $id)
    {
        $stagiaire = $this->model->find($id);
        if (! $stagiaire) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Stagiaire introuvable.');
        }

        // Delete CV file if exists
        if ($stagiaire['cv_path'] && file_exists($stagiaire['cv_path'])) {
            unlink($stagiaire['cv_path']);
        }

        $this->model->delete($id);

        session()->setFlashdata('success', 'Stagiaire supprimé avec succès !');
        return redirect()->to('/stagiaires');
    }

    /**
     * Téléchargement du CV
     */
    public function downloadCv(int $id)
    {
        $stagiaire = $this->model->find($id);
        if (! $stagiaire || ! $stagiaire['cv_path'] || ! file_exists($stagiaire['cv_path'])) {
            session()->setFlashdata('error', 'CV introuvable.');
            return redirect()->to('/stagiaires/' . $id);
        }

        return $this->response
            ->setHeader('Content-Type', 'application/pdf')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $stagiaire['cv_filename'] . '"')
            ->setBody(file_get_contents($stagiaire['cv_path']));
    }

    /**
     * Visualisation du CV en ligne
     */
    public function viewCv(int $id)
    {
        $stagiaire = $this->model->find($id);
        if (! $stagiaire || ! $stagiaire['cv_path'] || ! file_exists($stagiaire['cv_path'])) {
            session()->setFlashdata('error', 'CV introuvable.');
            return redirect()->to('/stagiaires/' . $id);
        }

        return $this->response
            ->setHeader('Content-Type', 'application/pdf')
            ->setHeader('Content-Disposition', 'inline; filename="' . $stagiaire['cv_filename'] . '"')
            ->setBody(file_get_contents($stagiaire['cv_path']));
    }

    /**
     * Export Excel
     */
    public function export()
    {
        $keyword   = $this->request->getGet('q') ?? '';
        $niveau    = $this->request->getGet('niveau') ?? '';
        $profil    = $this->request->getGet('profil') ?? '';
        $assigne_a = $this->request->getGet('assigne_a') ?? '';

        $builder    = $this->model->search($keyword, $niveau, $profil, $assigne_a);
        $stagiaires = $builder->get()->getResultArray();

        $format = $this->request->getGet('format') ?? 'excel';

        if ($format === 'csv') {
            return $this->exportCsv($stagiaires);
        }

        return $this->exportExcel($stagiaires);
    }

    // -------------------------------------------------------------------------
    // Private helpers
    // -------------------------------------------------------------------------

    private ?string $cvError = null;

    /**
     * Handle CV upload. Returns array with filename/path, null if no file, false on error.
     */
    private function handleCvUpload(): array|null|false
    {
        $file = $this->request->getFile('cv');

        if (! $file || ! $file->isValid() || $file->getError() === UPLOAD_ERR_NO_FILE) {
            return null; // No file uploaded – OK
        }

        if ($file->getError() !== UPLOAD_ERR_OK) {
            $this->cvError = 'Erreur lors du téléversement du CV.';
            return false;
        }

        // Validate MIME type
        $allowedMimes = ['application/pdf'];
        if (! in_array($file->getMimeType(), $allowedMimes)) {
            $this->cvError = 'Le CV doit être au format PDF uniquement.';
            return false;
        }

        // Validate size (max 5 MB)
        if ($file->getSize() > 5 * 1024 * 1024) {
            $this->cvError = 'Le CV ne doit pas dépasser 5 MB.';
            return false;
        }

        // Generate safe filename
        $newName = $file->getRandomName();
        $file->move($this->uploadPath, $newName);

        return [
            'filename' => $newName,
            'path'     => $this->uploadPath . $newName,
        ];
    }

    private function exportExcel(array $stagiaires)
    {
        $spreadsheet = new Spreadsheet();
        $sheet       = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Stagiaires');

        // Header row
        $headers = [
            'ID', 'Nom', 'Profil', 'Assigné à', 'Niveau',
            'Technologies', 'Formation', 'Expérience Pro',
            'Projets Notables', 'Email', 'Téléphone', 'Autre', 'Date ajout',
        ];

        foreach ($headers as $col => $header) {
            $sheet->setCellValueByColumnAndRow($col + 1, 1, $header);
        }

        // Style header
        $headerStyle = [
            'font'      => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill'      => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID, 'startColor' => ['rgb' => '2563EB']],
            'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER],
        ];
        $sheet->getStyle('A1:M1')->applyFromArray($headerStyle);

        // Data rows
        foreach ($stagiaires as $row => $stagiaire) {
            $rowData = [
                $stagiaire['id'],
                $stagiaire['nom'],
                $stagiaire['profil'],
                $stagiaire['assigne_a'],
                $stagiaire['niveau'],
                $stagiaire['technologies_principales'],
                $stagiaire['formation'],
                $stagiaire['experience_pro'],
                $stagiaire['projets_notables'],
                $stagiaire['email'],
                $stagiaire['telephone'],
                $stagiaire['autre'],
                $stagiaire['created_at'],
            ];

            foreach ($rowData as $col => $value) {
                $sheet->setCellValueByColumnAndRow($col + 1, $row + 2, $value);
            }
        }

        // Auto-size columns
        foreach (range('A', 'M') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        $writer = new Xlsx($spreadsheet);

        $filename = 'stagiaires_' . date('Ymd_His') . '.xlsx';
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');
        $writer->save('php://output');
        exit;
    }

    private function exportCsv(array $stagiaires)
    {
        $filename = 'stagiaires_' . date('Ymd_His') . '.csv';

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment;filename="' . $filename . '"');

        $output = fopen('php://output', 'w');
        fprintf($output, chr(0xEF) . chr(0xBB) . chr(0xBF)); // UTF-8 BOM

        fputcsv($output, [
            'ID', 'Nom', 'Profil', 'Assigné à', 'Niveau',
            'Technologies', 'Formation', 'Expérience Pro',
            'Projets Notables', 'Email', 'Téléphone', 'Autre', 'Date ajout',
        ], ';');

        foreach ($stagiaires as $stagiaire) {
            fputcsv($output, [
                $stagiaire['id'],
                $stagiaire['nom'],
                $stagiaire['profil'],
                $stagiaire['assigne_a'],
                $stagiaire['niveau'],
                $stagiaire['technologies_principales'],
                $stagiaire['formation'],
                $stagiaire['experience_pro'],
                $stagiaire['projets_notables'],
                $stagiaire['email'],
                $stagiaire['telephone'],
                $stagiaire['autre'],
                $stagiaire['created_at'],
            ], ';');
        }

        fclose($output);
        exit;
    }
}
