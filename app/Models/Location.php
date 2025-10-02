<?php
namespace App\Models;

use App\Core\Model;

class Location extends Model
{
    protected $table = 'locations';
    protected $primaryKey = 'id';

    public function getCities()
    {
        return $this->where("type = 'city'", [], 'sort_order ASC');
    }

    public function getDistricts($cityId)
    {
        return $this->where("type = 'district' AND parent_id = ?", [$cityId]);
    }

    public function getNeighborhoods($districtId)
    {
        return $this->where("type = 'neighborhood' AND parent_id = ?", [$districtId]);
    }
}
