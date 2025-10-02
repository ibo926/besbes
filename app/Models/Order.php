<?php
namespace App\Models;

use App\Core\Model;

class Order extends Model
{
    protected $table = 'orders';
    protected $primaryKey = 'id';

    public function getByUser($userId)
    {
        return $this->where('user_id = ?', [$userId], 'created_at DESC');
    }

    public function getPending()
    {
        return $this->where("status IN ('pending', 'pending_approval')", [], 'created_at DESC');
    }
}
