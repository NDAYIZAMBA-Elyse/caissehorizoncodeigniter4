<?php

namespace App\Modules\administration\Controllers;

use App\Models\Models;
use App\Controllers\BaseController;
use CodeIgniter\Controller;
use FPDF;
ini_set('max_execution_time', '0');
ini_set('memory_limit','-1');
date_default_timezone_set("africa/Bujumbura");

class Utilisateurs extends BaseController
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
        $coop_id = $this->session->get('coop_id');

        $data['roles'] = $this->globalModel->getRequete("SELECT * FROM roles WHERE STATUT_ROLE=1 AND ID_ROLES != 1");
        $data['membre'] = $this->globalModel->getRequete("SELECT * FROM membres WHERE STATUT_MEMBRES=1 AND COOPERATIVE_ID= '".$coop_id."' ORDER BY NOM_MEMBRES ASC");
        
        return view('App\Modules\administration\Views\Utilisateurs_view',$data);
    }

    public function liste()
    {
        $draw   = $this->request->getPost('draw');
        $start  = $this->request->getPost('start');
        $length = $this->request->getPost('length');
        $search = $this->request->getPost('search')['value'] ?? '';
        $id_user= $this->session->get('user_id');
        $coop_id = $this->session->get('coop_id');

        $baseQuery = "SELECT ID_MEMBRES,NOM_MEMBRES,PRENOM_MEMBRES,USERNAME,EMAIL_MEMBRES,TELEPHONE,
            r.DESCRIPTION_ROLE,PHOTO_PATH,DATE_ADHESION,STATUT_MEMBRES,GENRE_MEMBRES, COOPERATIVE_ID
            FROM membres u JOIN roles r ON r.ID_ROLES= u.ROLE_ID
            WHERE STATUT_ROLE=1 AND COOPERATIVE_ID= '".$coop_id."'";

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
        $rep_doc = FCPATH . 'uploads/membres/';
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

        return 'uploads/membres/' . $newName;
    }

    public function add()
    {
        if (!$this->session->get('isLoggedIn')) {
            return redirect()->to('');
        }

        $id_user = $this->session->get('user_id');
        $coop_id = $this->session->get('coop_id');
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
            ],
            'type_identite' => [
                'label' => 'Type identité',
                'rules' => 'required',
                'errors' => ['required' => 'Ce champ est obligatoire.']
            ],
            'numero_identite' => [
                'label' => 'Numéro identité',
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
            'USERNAME'        => $donne['email'],
            'PASSWORD'        => password_hash('0000', PASSWORD_DEFAULT), // sécurisé
            'EMAIL_MEMBRES'   => $donne['email'],
            'TELEPHONE'       => $donne['telephone'],
            'ROLE_ID'         => $donne['roles'],
            'TYPE_IDENTITE_ID'   => $donne['type_identite'],
            'NUMERO_IDENTITE'    => $donne['numero_identite'],
            'DATE_NAISSANCE'     => $donne['date_naissance'],
            'LIEU_NAISSANCE'     => $donne['lieu_naissance'],
            'ADRESSE_MEMBRE'     => $donne['adresse'],
            'COOPERATIVE_ID'     => $coop_id,
            'PHOTO_PATH'        =>  $path_photo,
            'DATE_ADHESION'     => $todays,
            'DATE_MODIFICATION'   => $todays,
            'REFERENCE_MEMBRE'  => $donne['reference'],
            'MODIFIE_PAR'  => $id_user,
            'FAIT_PAR'          => $id_user,
            'STATUT_MEMBRES'    => 1
        ];

        $insertedId = $this->globalModel->create('membres', $dataMembre);

        return $this->response->setJSON([
            'status'  => 'success',
            'message' => 'L\'opération effectuée avec succès.'
        ]);
    }

    public function getOne($id)
    {
        $row = $this->globalModel->getOne('membres', ['ID_MEMBRES' => $id]);
        return $this->response->setJSON($row);
    }

    public function update()
    {
        $id_user = $this->session->get('user_id');
        $id_user = $this->session->get('user_id');
        $coop_id = $this->session->get('coop_id');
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
            ],
            'type_identite' => [
                'label' => 'Type identité',
                'rules' => 'required',
                'errors' => ['required' => 'Ce champ est obligatoire.']
            ],
            'numero_identite' => [
                'label' => 'Numéro identité',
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

        // 🔍 Vérification email, téléphone et numéro identité
            $existingEmail = $this->globalModel->getRequeteOne(
                "SELECT ID_MEMBRES FROM membres 
                WHERE EMAIL_MEMBRES = ? AND ID_MEMBRES != ?",
                [$donne['email'], $donne['id_users']]
            );

            $existingTel = $this->globalModel->getRequeteOne(
                "SELECT ID_MEMBRES FROM membres 
                WHERE TELEPHONE = ? AND ID_MEMBRES != ?",
                [$donne['telephone'], $donne['id_users']]
            );

            $existingIdentite = $this->globalModel->getRequeteOne(
                "SELECT ID_MEMBRES FROM membres 
                WHERE NUMERO_IDENTITE = ? AND ID_MEMBRES != ?",
                [$donne['numero_identite'], $donne['id_users']]
            );

            $errors = [];

            if (!empty($existingEmail)) {
                $errors['email'] = "Cet email existe déjà pour un autre membre.";
            }
            if (!empty($existingTel)) {
                $errors['telephone'] = "Ce numéro de téléphone existe déjà pour un autre membre.";
            }
            if (!empty($existingIdentite)) {
                $errors['numero_identite'] = "Ce numéro d'identité existe déjà pour un autre membre.";
            }

            if (!empty($errors)) {
                return $this->response->setJSON([
                    'status' => 'error',
                    'errors' => $errors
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
            'USERNAME'        => $donne['email'],
            'EMAIL_MEMBRES'   => $donne['email'],
            'TELEPHONE'       => $donne['telephone'],
            'ROLE_ID'         => $donne['roles'],
            'TYPE_IDENTITE_ID'   => $donne['type_identite'],
            'NUMERO_IDENTITE'    => $donne['numero_identite'],
            'DATE_NAISSANCE'     => $donne['date_naissance'],
            'LIEU_NAISSANCE'     => $donne['lieu_naissance'],
            'ADRESSE_MEMBRE'     => $donne['adresse'],
            'COOPERATIVE_ID'     => $coop_id,
            'PHOTO_PATH'    => $path_photo,
            'DATE_MODIFICATION'   => $todays,
            'REFERENCE_MEMBRE'   => $donne['reference'],
            'FAIT_PAR'   => $id_user
        ];

        $this->globalModel->updateData('membres', ['ID_MEMBRES' => $donne['id_users']], $dataMembre);

        return $this->response->setJSON([
            'status'  => 'success',
            'message' => 'L\'utilisateur modifié avec succès.'
        ]);
    }

    public function changerStatut()
    {
        $post = $this->request->getPost();

        // Validation des données
        if (!isset($post['user_id']) || !isset($post['statut'])) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Les données requises sont manquantes.'
            ]);
        }

        $user_id = (int) $post['user_id'];
        $statut = (int) $post['statut'];
        $statut =  $statut == 1 ? 0 : 1;
        $updated = $this->globalModel->updateData('membres', ['ID_MEMBRES' => $user_id], ['STATUT_MEMBRES' =>  $statut]);

        if ($updated) {
            return $this->response->setJSON([
                'status' => true,
                'message' => 'L\'opération effectué avec succès.'
            ]);
        } else {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Échec d\'opération.'
            ]);
        }
    }

}