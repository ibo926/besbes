<?php
namespace App\Models;

use App\Core\Model;

class Property extends Model
{
    protected $table = 'properties';
    protected $primaryKey = 'id';

    public function getActive($limit = null)
    {
        $sql = "SELECT * FROM {$this->table} WHERE status = 'active' ORDER BY created_at DESC";
        if ($limit) {
            $sql .= " LIMIT " . (int)$limit;
        }
        return $this->db->fetchAll($sql);
    }

    public function getFeatured($limit = 10)
    {
        $sql = "SELECT * FROM {$this->table} WHERE status = 'active' AND is_featured = 1 ORDER BY views DESC LIMIT ?";
        return $this->db->fetchAll($sql, [$limit]);
    }

    public function search($filters = [])
    {
        $conditions = ["status = 'active'"];
        $params = [];

        if (!empty($filters['type'])) {
            $conditions[] = "type = ?";
            $params[] = $filters['type'];
        }

        if (!empty($filters['purpose'])) {
            $conditions[] = "purpose = ?";
            $params[] = $filters['purpose'];
        }

        if (!empty($filters['city_id'])) {
            $conditions[] = "city_id = ?";
            $params[] = $filters['city_id'];
        }

        if (!empty($filters['district_id'])) {
            $conditions[] = "district_id = ?";
            $params[] = $filters['district_id'];
        }

        if (!empty($filters['min_price'])) {
            $conditions[] = "price >= ?";
            $params[] = $filters['min_price'];
        }

        if (!empty($filters['max_price'])) {
            $conditions[] = "price <= ?";
            $params[] = $filters['max_price'];
        }

        if (!empty($filters['rooms'])) {
            $conditions[] = "rooms = ?";
            $params[] = $filters['rooms'];
        }

        if (!empty($filters['min_area'])) {
            $conditions[] = "area_size >= ?";
            $params[] = $filters['min_area'];
        }

        if (!empty($filters['max_area'])) {
            $conditions[] = "area_size <= ?";
            $params[] = $filters['max_area'];
        }

        $where = implode(' AND ', $conditions);

        $orderBy = 'created_at DESC';
        if (!empty($filters['sort'])) {
            switch ($filters['sort']) {
                case 'price_asc':
                    $orderBy = 'price ASC';
                    break;
                case 'price_desc':
                    $orderBy = 'price DESC';
                    break;
                case 'area_asc':
                    $orderBy = 'area_size ASC';
                    break;
                case 'area_desc':
                    $orderBy = 'area_size DESC';
                    break;
            }
        }

        $page = $filters['page'] ?? 1;
        $perPage = $filters['per_page'] ?? 20;
        $offset = ($page - 1) * $perPage;

        $sql = "SELECT * FROM {$this->table} WHERE {$where} ORDER BY {$orderBy} LIMIT ? OFFSET ?";
        $params[] = $perPage;
        $params[] = $offset;

        return $this->db->fetchAll($sql, $params);
    }

    public function countSearch($filters = [])
    {
        $conditions = ["status = 'active'"];
        $params = [];

        if (!empty($filters['type'])) {
            $conditions[] = "type = ?";
            $params[] = $filters['type'];
        }

        if (!empty($filters['purpose'])) {
            $conditions[] = "purpose = ?";
            $params[] = $filters['purpose'];
        }

        if (!empty($filters['city_id'])) {
            $conditions[] = "city_id = ?";
            $params[] = $filters['city_id'];
        }

        if (!empty($filters['district_id'])) {
            $conditions[] = "district_id = ?";
            $params[] = $filters['district_id'];
        }

        if (!empty($filters['min_price'])) {
            $conditions[] = "price >= ?";
            $params[] = $filters['min_price'];
        }

        if (!empty($filters['max_price'])) {
            $conditions[] = "price <= ?";
            $params[] = $filters['max_price'];
        }

        $where = implode(' AND ', $conditions);
        return $this->count($where, $params);
    }

    public function findBySlug($slug)
    {
        return $this->whereOne('slug = ?', [$slug]);
    }

    public function incrementViews($id)
    {
        $sql = "UPDATE {$this->table} SET views = views + 1 WHERE id = ?";
        return $this->db->execute($sql, [$id]);
    }

    public function getMedia($propertyId)
    {
        $sql = "SELECT * FROM property_media WHERE property_id = ? ORDER BY is_primary DESC, sort_order ASC";
        return $this->db->fetchAll($sql, [$propertyId]);
    }

    public function getFeatures($propertyId)
    {
        $sql = "SELECT pf.* FROM property_features pf
                INNER JOIN property_feature_map pfm ON pf.id = pfm.feature_id
                WHERE pfm.property_id = ?
                ORDER BY pf.sort_order ASC";
        return $this->db->fetchAll($sql, [$propertyId]);
    }
}
