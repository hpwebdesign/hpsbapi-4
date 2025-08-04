<?php
namespace Opencart\Admin\Model\Extension\Hpsb\Localisation;
class Village extends \Opencart\System\Engine\Model {

    public function getVillage($village_id)
    {
        $sql = "SELECT v.*,s.name AS 'subdistrict', z.zone_id,z.name AS 'city',c.country_id, c.name AS 'province' FROM hp_village v INNER JOIN hp_subdistrict s ON v.sub_district_id=s.sub_district_id INNER JOIN " . DB_PREFIX . "zone z ON s.city_id=z.zone_id INNER JOIN " . DB_PREFIX . "country c ON z.country_id=c.country_id WHERE village_id=" . (int)$village_id;
        $query = $this->db->query($sql);

        return $query->row;
    }

    public function addVillage($data)
    {
        $sql = "INSERT INTO `hp_village` (`sub_district_id`, `name`) VALUES ('". (int)$data['sub_district_id'] ."', '" . $data['name'] . "');";
        $this->db->query($sql);
    }

    public function editVillage($village_id,$data)
    {
        $sql = "UPDATE `hp_village` SET `name` = '" . $data['name'] . "', `sub_district_id`='" . $data['sub_district_id'] . "' WHERE `village_id` =" . (int)$village_id;
        $this->db->query($sql);
    }

    public function deleteVillage($village_id)
    {
        $sql = "DELETE FROM hp_village WHERE village_id=" . (int)$village_id;
		$this->db->query($sql);
    }

    public function getVillages($data)
    {
        $sql = "SELECT v.*,s.name AS 'subdistrict' FROM hp_village v INNER JOIN hp_subdistrict s ON v.sub_district_id=s.sub_district_id";

        $sort_data = array(
			's.name',
			'v.name',
        );

        $wheres = [];
        
        if (isset($data['filter_name']) && $data['filter_name']) {
            $wheres[] = "v.name LIKE '%" . $data['filter_name'] . "%'";
        }

        if (isset($data['filter_subdistrict']) && $data['filter_subdistrict']) {
            $wheres[] = "s.name LIKE '%" . $data['filter_subdistrict'] . "%'";
        }
        
        if ($wheres) {
            $sql .= " WHERE " . implode(" AND ", $wheres);
        }

		if (isset($data['sort']) && in_array($data['sort'], $sort_data)) {
			$sql .= " ORDER BY " . $data['sort'];
		} else {
			$sql .= " ORDER BY s.name";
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

			$sql .= " LIMIT " . (int)$data['start'] . "," . (int)$data['limit'];
		}

		$query = $this->db->query($sql);

		return $query->rows;
    }

    public function getVillagesTotal($data)
    {
        $sql = "SELECT COUNT(*) AS 'total' FROM hp_village v INNER JOIN hp_subdistrict s ON v.sub_district_id=s.sub_district_id";
        
        $wheres = [];
        
        if (isset($data['filter_name']) && $data['filter_name']) {
            $wheres[] = "v.name LIKE '%" . $data['filter_name'] . "%'";
        }

        if (isset($data['filter_subdistrict']) && $data['filter_subdistrict']) {
            $wheres[] = "s.name LIKE '%" . $data['filter_subdistrict'] . "%'";
        }
        
        if ($wheres) {
            $sql .= " WHERE " . implode(" AND ", $wheres);
        }

        $query = $this->db->query($sql);

        return $query->row['total'];
    }
}