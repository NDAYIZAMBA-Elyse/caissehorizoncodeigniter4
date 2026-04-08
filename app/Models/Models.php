<?php

namespace App\Models;

use CodeIgniter\Model;
use CodeIgniter\Database\Exceptions\DatabaseException;

class Models extends Model
{

    public function suspendreEtudiant($id)
{
    // Mettre à jour le statut de l'étudiant
    return $this->update($id, ['statut' => 1]); // Changez 'statut' selon votre champ de statut
}
    protected $DBGroup = 'default';

    // CREATE
    public function create(string $table, array $data)
    {
        $builder = $this->db->table($table);
        $insert = $builder->insert($data);

        if ($insert) {
            return $this->db->insertID(); // retourne l'ID inséré
        } else {
            log_message('error', 'Insertion échouée : ' . $this->db->getLastQuery());
            return false;
        }
    }

    // UPDATE
    public function updateData(string $table, array $criteres, array $data)
    {
        return $this->db->table($table)->where($criteres)->update($data);
    }

    public function deleteData(string $table, array $criteres)
{
    // Soft delete : met à jour le champ "deleted"
    return $this->db->table($table)->where($criteres)->update(['deleted' => 1]);
}

    public function getList(string $table, array $criteres = [])
{
    $criteres['deleted'] = 0;
    return $this->db->table($table)->where($criteres)->get()->getResultArray();
}


    // GET ONE
    public function getOne(string $table, array $criteres)
    {
        return $this->db->table($table)->where($criteres)->get()->getRowArray();
    }

    // DELETE BY RAW QUERY
    public function requeteDelete(string $sql)
    {
        return $this->db->query($sql);
    }

    // EXECUTE RAW QUERY MULTI RESULT
    public function getRequete(string $sql)
    {
        $query = $this->db->query($sql);
        return $query ? $query->getResultArray() : [];
    }

  
public function getRequeteOne(string $sql, array $params = [])
{
    $query = $this->db->query($sql, $params);
    if (!$query) {
        log_message('error', 'Échec de la requête : ' . $this->db->getLastQuery());
    }
    return $query ? $query->getRowArray() : [];
}
    // DUPLICATE DATABASE
   
public function exists($table, $where)
{
    return $this->db->table($table)
        ->where($where)
        ->countAllResults() > 0;
}

    public function datatable(string $sql)
    {
        $query = $this->db->query($sql);
        return $query->getResult();
    }

    public function allData(string $sql)
    {
        return $this->db->query($sql)->getNumRows();
    }

    public function filtrer(string $sql)
    {
        return $this->db->query($sql)->getNumRows();
    }
}
