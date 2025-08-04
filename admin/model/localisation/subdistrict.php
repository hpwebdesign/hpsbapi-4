<?php
namespace Opencart\Admin\Model\Extension\Hpsb\Localisation;
class Subdistrict extends \Opencart\System\Engine\Model {
	public function getSubdistrict($subdistrict_id) {
		$query = $this->db->query("SELECT c.country_id, z.zone_id, s.*, s.city_id AS 'zone_id' FROM hp_subdistrict s INNER JOIN " . DB_PREFIX ."zone z ON s.city_id=z.zone_id INNER JOIN " . DB_PREFIX ."country c ON z.country_id=c.country_id WHERE sub_district_id = '" . (int)$subdistrict_id . "' AND s.status = '1'");

		return $query->row;
	}	

	public function addSubdistrict($data)
	{
		$sql = "INSERT INTO hp_subdistrict SET name='" . $data['name'] . "', city_id=" .(int)$data['zone_id']. ", status=" .(int)$data['status'];
		$query = $this->db->query($sql);

		$this->cache->delete('subdistrict');
	}

	public function editSubdistrict($subdistrict_id,$data)
	{
		$sql = "UPDATE hp_subdistrict SET name='" . $data['name'] . "', city_id=" .(int)$data['zone_id'] . ", status=" .(int)$data['status'] . " WHERE sub_district_id=".$subdistrict_id;
		$query = $this->db->query($sql);

		$this->cache->delete('subdistrict');
	}

	public function deleteSubdistrict($subdistrict_id)
	{
		$sql = "DELETE FROM hp_subdistrict WHERE sub_district_id=" . (int)$subdistrict_id;
		$this->db->query($sql);
	}

	public function getSubdistricts($data = [])
	{
		$sql = "SELECT s.sub_district_id,s.name AS 'name',z.name AS 'zone', c.name AS 'country' FROM hp_subdistrict s INNER JOIN " . DB_PREFIX ."zone z ON s.city_id=z.zone_id INNER JOIN " . DB_PREFIX ."country c ON z.country_id=c.country_id";
		
		$sort_data = array(
			's.name',
			'c.name',
			'z.name',
		);
		
		$wheres = [];
        
        if (isset($data['filter_name']) && $data['filter_name']) {
            $wheres[] = "s.name LIKE '%" . $data['filter_name'] . "%'";
        }
        if (isset($data['filter_city']) && $data['filter_city']) {
            $wheres[] = "z.name LIKE '%" . $data['filter_city'] . "%'";
        }
        if (isset($data['filter_city_id']) && $data['filter_city_id'] > 0) {
            $wheres[] = "z.zone_id ='" . $data['filter_city_id'] . "'";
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

	public function getTotalSubdistricts()
	{
		$sql = "SELECT COUNT(*) as 'total' FROM hp_subdistrict";
		$query = $this->db->query($sql);

		return $query->row['total'];		
	}
	public function getZones($data = array()) {
		$sql = "SELECT *, z.name, c.name AS country FROM " . DB_PREFIX . "zone z LEFT JOIN " . DB_PREFIX . "country c ON (z.country_id = c.country_id)";

		$sort_data = array(
			'c.name',
			'z.name',
			'z.code'
		);
		$wheres = [];
        
        if (isset($data['filter_name']) && $data['filter_name']) {
            $wheres[] = "z.name LIKE '%" . $data['filter_name'] . "%'";
        }
        
        if ($wheres) {
            $sql .= " WHERE " . implode(" AND ", $wheres);
        }
		if (isset($data['sort']) && in_array($data['sort'], $sort_data)) {
			$sql .= " ORDER BY " . $data['sort'];
		} else {
			$sql .= " ORDER BY c.name";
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
     // for local version
	public function getSubdistrictsByZoneId($zone_id) {
		$subdistrict_data = $this->cache->get('subdistrict.' . (int)$zone_id);

		if (!$subdistrict_data) {
			$query = $this->db->query("SELECT * FROM hp_subdistrict WHERE city_id = '" . (int)$zone_id . "' AND status = '1' ORDER BY name ASC");

			$subdistrict_data = $query->rows;

			$this->cache->set('subdistrict.' . (int)$zone_id, $subdistrict_data);
		}

		return $subdistrict_data;
	}	
	
	public function getVillage($village_id) {
		$query = $this->db->query("SELECT * FROM hp_village WHERE village_id = '" . (int)$village_id . "'");

		return $query->row;
	}
	public function getSubdistrictVillage($subdistrict_id)
	{
		$sql = "SELECT * FROM hp_village WHERE sub_district_id=" . (int)$subdistrict_id;
		$query = $this->db->query($sql);

		return $query->rows;
	}
	public function getArea($village_id)
	{
		$sql = "SELECT * FROM hp_area WHERE village_id=" . (int)$village_id;
		$query = $this->db->query($sql);

		return $query->rows;
	}
	public function getAreaName($area_id)
	{
		$sql = "SELECT * FROM hp_area WHERE area_id=" . (int)$area_id;
		$query = $this->db->query($sql);
		if ($query->num_rows){
			$name = $query->row['name']; 
		} else {
			$name = '';
		}
		return $name;
	}
	public function getVillageName($village_id)
	{
		$sql = "SELECT * FROM hp_village WHERE village_id=" . (int)$village_id;
		$query = $this->db->query($sql);
		if ($query->num_rows){
			$name = $query->row['name']; 
		} else {
			$name = '';
		}
		return $name;
	}
}