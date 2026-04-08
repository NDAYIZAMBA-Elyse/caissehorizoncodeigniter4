<?php

namespace App\Modules\administration\Controllers;

use App\Models\Models;
use App\Controllers\BaseController;
use CodeIgniter\Controller;
use FPDF;
ini_set('max_execution_time', '0');
ini_set('memory_limit','-1');
date_default_timezone_set("africa/Bujumbura");
class Membres extends BaseController
{
    protected $globalModel;
    protected $request;
    protected $validation;
    protected $session;
    protected $db;

    public function __construct()
    {
        $this->globalModel = new Models();
        $this->request = \Config\Services::request();
        $this->validation = \Config\Services::validation();
        $this->db=\Config\Database::connect();
         $this->session = session();
    }

     public function index()
    {

        if (!$this->session->get('isLoggedIn')) {
            return redirect()->to(base_url('/'));
        }

        $data['roles'] = $this->globalModel->getRequete("SELECT * FROM roles WHERE STATUT_ROLE=1");
        $data['membre'] = $this->globalModel->getRequete("SELECT * FROM membres WHERE STATUT_MEMBRES=1 ORDER BY NOM_MEMBRES DESC");

        return view('App\Modules\administration\Views\Membres_view',$data);
    }

    public function liste()
    {
        $draw   = $this->request->getPost('draw');
        $start  = $this->request->getPost('start');
        $length = $this->request->getPost('length');
        $search = $this->request->getPost('search')['value'] ?? '';
        $id_user= $this->session->get('user_id');

        $baseQuery = "SELECT ID_MEMBRES,NOM_MEMBRES,PRENOM_MEMBRES,USERNAME,EMAIL_MEMBRES,TELEPHONE,
            r.DESCRIPTION_ROLE,PHOTO_PATH,DATE_ADHESION,STATUT_MEMBRES,GENRE_MEMBRES
            FROM membres u JOIN roles r ON r.ID_ROLES= u.ROLE_ID
            WHERE STATUT_ROLE=1";

        $where = '';

        if (!empty($search)) {
            $escaped = $this->globalModel->db->escapeLikeString($search);
            $where .= " AND (NOM_MEMBRES LIKE '%$escaped%' 
                        OR PRENOM_MEMBRES LIKE '%$escaped%' 
                        OR EMAIL_MEMBRES LIKE '%$escaped%' 
                        OR TELEPHONE LIKE '%$escaped%' 
                        OR USERNAME LIKE '%$escaped%')";
        }

        $orderBy = " ORDER BY NOM_MEMBRES ASC";
        $limit   = " LIMIT $start, $length";

        $queryData   = $baseQuery . $where . $orderBy . $limit;
        $queryFilter = $baseQuery . $where;

        $results = $this->globalModel->datatable($queryData);

        $data = [];
        foreach ($results as $index => $row) {
            $photo = (!empty($row->PHOTO_PATH) && file_exists(FCPATH . $row->PHOTO_PATH))
                ? $row->PHOTO_PATH : "assets/images/faces/user.png";

            $btnClass = $row->STATUT_MEMBRES == 1 ? 'btn-danger' : 'btn-success';
            $btnTitle = $row->STATUT_MEMBRES == 1 ? 'Arrêter' : 'Réactiver';
            $btnIcon  = $row->STATUT_MEMBRES == 1 ? 'mdi mdi-account-off' : 'mdi mdi-account-check';
            $StatutName = $row->STATUT_MEMBRES == 1 
                ? '<span class="badge bg-success">Activé</span>'
                : '<span class="badge bg-danger">Arrêté</span>';

            $actions ="";
            if($row->ID_MEMBRES != $id_user){
                $actions = '<div class="text-nowrap">
                    <a class="btn btn-sm btn-info" title="Modifier" onclick="edit_membres(' . $row->ID_MEMBRES . ')"><i class="mdi mdi-pencil"></i></a>
                    <a class="btn btn-sm '.$btnClass.'" title="'.$btnTitle.'" onclick="changerStatut(' . $row->ID_MEMBRES .','. $row->STATUT_MEMBRES. ')">
                        <i class="'.$btnIcon.'"></i></a>
                </div>';
            }

            $profile = "";
            if($row->ID_MEMBRES == $id_user){
                $profile ='<span class="badge bg-info">Vous</span>';
            }

            $data[] = [
                $index + 1,
                '<div style="display:flex; align-items:center; gap:8px;">
                    <img src="' . $photo . '" alt="photo" style="width:50px;height:50px;border-radius:50%;object-fit:cover;"/>
                    <span><strong>' . $row->NOM_MEMBRES. '&nbsp;' . $row->PRENOM_MEMBRES. '</strong></span> '.$profile.'</div>',
                $row->USERNAME,
                $row->EMAIL_MEMBRES,
                $row->TELEPHONE,
                $row->DESCRIPTION_ROLE, // ⚡ tu peux remplacer par un libellé si tu as une table roles
                $StatutName,
                $actions,
            ];
        }

        return $this->response->setJSON([
            'draw' => intval($draw),
            'recordsTotal' => $this->globalModel->allData($baseQuery),
            'recordsFiltered' => $this->globalModel->filtrer($queryFilter),
            'data' => $data
        ]);
    }

    public function upload_document($file)
    {
        $rep_doc = FCPATH . 'uploards/';
        $valid_ext = ['png', 'jpeg', 'jpg', 'pdf'];

        if (!is_dir($rep_doc)) {
            mkdir($rep_doc, 0777, true);
        }

        $nom_champ = $file->getName();
        $extension = strtolower($file->getExtension());

        if (!in_array($extension, $valid_ext)) {
            return null; // ou gérer une erreur
        }

        $newName = $nom_champ;
        $file->move($rep_doc, $newName);

        return 'uploards/' . $newName;
    }

    public function add()
    {
        if (!$this->session->get('isLoggedIn')) {
            return redirect()->to('');
        }

        $id_user = $this->session->get('user_id');
        $todays  = date("Y-m-d H:i:s");

        $donne = $this->request->getPost();

        // ⚡ Validation (inchangée)
        $rules = [
            'nom' => [
                'label' => 'Nom',
                'rules' => 'required',
                'errors' => ['required' => 'Ce champ est obligatoire.']
            ],
            'prenom' => [
                'label' => 'Prenom',
                'rules' => 'required',
                'errors' => ['required' => 'Ce champ est obligatoire.']
            ],
            'email' => [
                'label' => 'Email',
                'rules' => 'required|valid_email',
                'errors' => [
                    'required'    => 'Ce champ est obligatoire.',
                    'valid_email' => 'Votre email n\'est pas valide.'
                ]
            ],
            'telephone' => [
                'label' => 'Telephone',
                'rules' => 'required',
                'errors' => ['required' => 'Ce champ est obligatoire.']
            ],
            'genre' => [
                'label' => 'Genre',
                'rules' => 'required',
                'errors' => ['required' => 'Ce champ est obligatoire.']
            ],
            'roles' => [
                'label' => 'ROLE',
                'rules' => 'required',
                'errors' => ['required' => 'Ce champ est obligatoire.']
            ]
        ];

        if (!$this->validate($rules)) {
            $errors = $this->validator->getErrors();
            return $this->response->setJSON([
                'status' => 'error',
                'errors' => $errors
            ]);
        }

        // 🔍 Vérification email/téléphone
        $existing = $this->globalModel->getOne('membres', [
            'EMAIL_MEMBRES' => $donne['email']
        ], 'OR', [
            'TELEPHONE' => $donne['telephone']
        ]);

        if (!empty($existing)) {
            return $this->response->setJSON([
                'status' => 'error',
                'errors' => [
                    'email'     => 'Cet email existe déjà.',
                    'telephone' => 'Ce numéro de téléphone existe déjà.'
                ]
            ]);
        }

        // 📷 Upload photo
        $photo = $this->request->getFile('photo');
        $path_photo = null;
        if ($photo && $photo->isValid() && !$photo->hasMoved()) {
            $path_photo = $this->upload_document($photo);
        }

        // Génération du USERNAME unique
        $nomPart    = strtoupper(substr($donne['nom'], 0, 2));
        $prenomPart = strtoupper(substr($donne['prenom'], 0, 2));
        $telephone  = preg_replace('/\D/', '', $donne['telephone']);
        $userName   = $nomPart . $prenomPart . $telephone;

        // ⚡ Préparation des données conformes à la table `users`
        $dataMembre = [
            'NOM_MEMBRES'     => $donne['nom'],
            'PRENOM_MEMBRES'  => $donne['prenom'],
            'GENRE_MEMBRES'   => $donne['genre'],
            'USERNAME'      => $userName,
            'PASSWORD'      => password_hash('0000', PASSWORD_DEFAULT), // sécurisé
            'EMAIL_MEMBRES'   => $donne['email'],
            'TELEPHONE'     => $donne['telephone'],
            'ROLE_ID'       => $donne['roles'],
            'PHOTO_PATH'    => $path_photo,
            'DATE_ADHESION'   => $todays,
            'REFERENCE_MEMBRE'   => $donne['reference'],
            'FAIT_PAR'   => $id_user,
            'STATUT_MEMBRES'  => 1
        ];

        $insertedId = $this->globalModel->create('membres', $dataMembre);

        return $this->response->setJSON([
            'status'  => 'success',
            'message' => 'L\'opération effectuée avec succès.'
        ]);
    }

}
?>