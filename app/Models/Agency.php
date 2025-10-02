<?php
namespace App\Models;

use App\Core\Model;

class Agency extends Model
{
    protected $table = 'agencies';
    protected $primaryKey = 'id';

    public function getActive()
    {
        return $this->where("status = 'active'");
    }

    public function getFeatured($limit = 6)
    {
        $sql = "SELECT * FROM {$this->table} WHERE status = 'active' AND is_featured = 1 ORDER BY views DESC LIMIT ?";
        return $this->db->fetchAll($sql, [$limit]);
    }

    public function findBySlug($slug)
    {
        return $this->whereOne('slug = ?', [$slug]);
    }

    public function getProperties($agencyId)
    {
        $sql = "SELECT * FROM properties WHERE agency_id = ? AND status = 'active' ORDER BY created_at DESC";
        return $this->db->fetchAll($sql, [$agencyId]);
    }

    public function getAgents($agencyId)
    {
        $sql = "SELECT * FROM users WHERE agency_id = ? AND role = 'agent' AND status = 'active'";
        return $this->db->fetchAll($sql, [$agencyId]);
    }
}
