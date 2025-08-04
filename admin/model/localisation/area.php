<?php
namespace Opencart\Admin\Model\Extension\Hpsb\Localisation;
class Area extends \Opencart\System\Engine\Model {

    public function getArea($area_id)
    {
        $sql = "SELECT a.*,s.sub_district_id,z.zone_id,v.village_id,c.country_id FROM hp_area a INNER JOIN hp_village v ON a.village_id=v.village_id INNER JOIN hp_subdistrict s ON v.sub_district_id=s.sub_district_id INNER JOIN " . DB_PREFIX ."zone z ON s.city_id=z.zone_id INNER JOIN " . DB_PREFIX ."country c ON z.country_id=c.country_id WHERE a.area_id=" . (int)$area_id;
        $query = $this->db->query($sql);

        return $query->row;
    }

    public function addArea($data)
    {
        $sql = "INSERT INTO `hp_area` (`village_id`, `name`) VALUES ('" . (int) $data['village_id'] . "', '" . $data['name'] . "');";
        $this->db->query($sql);
    }

    public function editArea($area_id, $data)
    {
        $sql = "UPDATE `hp_area` SET `name` = '" . $data['name'] . "', `village_id`='" . $data['village_id'] . "' WHERE `area_id` =" . (int) $area_id;
        $this->db->query($sql);
    }

    public function deleteArea($area_id)
    {
        $sql = "DELETE FROM hp_area WHERE area_id=" . (int) $area_id;
        $this->db->query($sql);
    }

    public function getAreas($data)
    {
        $sql = "SELECT a.*, v.name AS 'village' FROM hp_area a INNER JOIN hp_village v ON a.village_id=v.village_id";

        $sort_data = array(
            'a.name',
            'v.name',
        );

        $wheres = [];

        if (isset($data['filter_name']) && $data['filter_name']) {
            $wheres[] = "a.name LIKE '%" . $data['filter_name'] . "%'";
        }

        if (isset($data['filter_village']) && $data['filter_village']) {
            $wheres[] = "v.name LIKE '%" . $data['filter_village'] . "%'";
        }

        if ($wheres) {
            $sql .= " WHERE " . implode(" AND ", $wheres);
        }

        if (isset($data['sort']) && in_array($data['sort'], $sort_data)) {
            $sql .= " ORDER BY " . $data['sort'];
        } else {
            $sql .= " ORDER BY a.name";
        }

        if (isset($data['order']) && ($data['order'] == 'DESC')) {
            $sql .= " DESC";
        } else {
            $sql .= " ASC";
        }

        if (isset($data['start']) || isset($data['limit'])) {
            if ($data['start'] < 0) {
                $data['start'] = 0;
            }

            if ($data['limit'] < 1) {
                $data['limit'] = 20;
            }

            $sql .= " LIMIT " . (int) $data['start'] . "," . (int) $data['limit'];
        }

        $query = $this->db->query($sql);

        return $query->rows;
    }

    public function getAreasTotal($data)
    {
        $sql = "SELECT COUNT(*) AS 'total' FROM hp_area a INNER JOIN hp_village v ON a.village_id=v.village_id";

        $wheres = [];

        if (isset($data['filter_name']) && $data['filter_name']) {
            $wheres[] = "a.name LIKE '%" . $data['filter_name'] . "%'";
        }

        if (isset($data['filter_village']) && $data['filter_village']) {
            $wheres[] = "v.name LIKE '%" . $data['filter_village'] . "%'";
        }

        if ($wheres) {
            $sql .= " WHERE " . implode(" AND ", $wheres);
        }

        $query = $this->db->query($sql);

        return $query->row['total'];
    }
}
