<?php
namespace App\Models;

use App\Core\Model;

class Page extends Model
{
    protected $table = 'pages';
    protected $primaryKey = 'id';

    public function findBySlug($slug)
    {
        return $this->whereOne("slug = ? AND status = 'published'", [$slug]);
    }

    public function getPublished()
    {
        return $this->where("status = 'published'", [], 'sort_order ASC');
    }
}
