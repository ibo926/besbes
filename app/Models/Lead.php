<?php
namespace App\Models;

use App\Core\Model;

class Lead extends Model
{
    protected $table = 'leads';
    protected $primaryKey = 'id';

    public function getByProperty($propertyId)
    {
        return $this->where('property_id = ?', [$propertyId]);
    }

    public function getByAgency($agencyId)
    {
        return $this->where('agency_id = ?', [$agencyId]);
    }

    public function getByUser($userId)
    {
        return $this->where('user_id = ?', [$userId]);
    }
}
