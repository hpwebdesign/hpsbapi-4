<?php
namespace Opencart\Catalog\Model\Extension\Hpsb\Localisation;

class Subdistrict extends \Opencart\System\Engine\Model {
	public function getSubdistrict($subdistrict_id) {
		$query = $this->db->query("SELECT * FROM hp_subdistrict WHERE sub_district_id = '" . (int)$subdistrict_id . "' AND status = '1'");

		return $query->row;
	}
	public function getVillage($village_id) {
		$query = $this->db->query("SELECT * FROM hp_village WHERE village_id = '" . (int)$village_id . "' ORDER BY name ASC");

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
		$sql = "SELECT * FROM hp_area WHERE village_id='" . (int)$village_id."' ORDER BY name ASC";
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
}