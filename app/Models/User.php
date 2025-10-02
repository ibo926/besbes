<?php
namespace App\Models;

use App\Core\Model;

class User extends Model
{
    protected $table = 'users';
    protected $primaryKey = 'id';

    public function findByEmail($email)
    {
        return $this->whereOne('email = ?', [$email]);
    }

    public function createUser($data)
    {
        return $this->create($data);
    }

    public function getAgencies()
    {
        return $this->where("role = 'agency' AND status = 'active'");
    }

    public function getAgents($agencyId = null)
    {
        if ($agencyId) {
            return $this->where("role = 'agent' AND agency_id = ? AND status = 'active'", [$agencyId]);
        }
        return $this->where("role = 'agent' AND status = 'active'");
    }
}
