<?php

namespace Assets_Management\Models;

class Assets_model extends \App\Models\Crud_model {

    protected $table = null;

    function __construct() {
        $this->table = 'assets';
        parent::__construct($this->table);
    }

    function get_details($options = array()) {
        $assets_table = $this->db->prefixTable('assets');
        $asset_groups_table = $this->db->prefixTable('asset_groups');
        $asset_units_table = $this->db->prefixTable('asset_units');
        $asset_location_table = $this->db->prefixTable('asset_locations');
        $users_table = $this->db->prefixTable('users');
        $employees_table = $this->db->prefixTable('employees');

        $where = "";
        $id = get_array_value($options, "id");
        if ($id) {
            $where .= " AND $assets_table.id=$id";
        }

        $ids = get_array_value($options, "ids");
        if ($ids && is_array($ids) && count($ids)) {
            $ids = array_filter(array_map("intval", $ids));
            if ($ids) {
                $where .= " AND $assets_table.id IN (" . implode(",", $ids) . ")";
            }
        }

        $location_id = get_array_value($options, "location_id");
        if ($location_id) {
            $where .= " AND $assets_table.location_id=" . intval($location_id);
        }

        $assigned_to = get_array_value($options, "assigned_to");
        if ($assigned_to) {
            $where .= " AND $assets_table.assigned_to=" . intval($assigned_to);
        }

        $employee_id = get_array_value($options, "employee_id");
        if ($employee_id) {
            $where .= " AND $assets_table.employee_id=" . intval($employee_id);
        }

        $assignment_status = get_array_value($options, "assignment_status");
        if ($assignment_status === "assigned") {
            $where .= " AND (
                $assets_table.employee_id > 0
                OR $assets_table.assigned_to > 0
                OR ($assets_table.department IS NOT NULL AND TRIM($assets_table.department) != '')
            )";
        } else if ($assignment_status === "unassigned") {
            $where .= " AND $assets_table.employee_id = 0
                AND $assets_table.assigned_to = 0
                AND ($assets_table.department IS NULL OR TRIM($assets_table.department) = '')";
        }

        $sql = "SELECT $assets_table.*,
            $asset_groups_table.title AS asset_group_name,
            $asset_units_table.title AS asset_unit_name,
            $asset_location_table.title AS asset_location_name,
            CONCAT($users_table.first_name, ' ', $users_table.last_name) AS assigned_to_name,
            $users_table.image AS assigned_to_avatar,
            CONCAT($employees_table.first_name, ' ', $employees_table.last_name) AS employee_name,
            $employees_table.job_title AS employee_job_title
        FROM $assets_table
        LEFT JOIN $asset_groups_table ON $assets_table.group_id = $asset_groups_table.id
        LEFT JOIN $asset_units_table ON $assets_table.unit_id = $asset_units_table.id
        LEFT JOIN $asset_location_table ON $assets_table.location_id = $asset_location_table.id
        LEFT JOIN $users_table ON $users_table.id = $assets_table.assigned_to AND $users_table.deleted=0
        LEFT JOIN $employees_table ON $employees_table.id = $assets_table.employee_id AND $employees_table.deleted=0
        WHERE $assets_table.deleted=0 $where
        ORDER BY $assets_table.id DESC";
        return $this->db->query($sql);
    }

    function is_asset_code_exists($asset_code, $id = 0) {
        $assets_table = $this->db->prefixTable('assets');
        $id = $id ? $this->db->escapeString($id) : $id;

        $sql = "SELECT $assets_table.* FROM $assets_table   
        WHERE $assets_table.deleted=0 AND $assets_table.asset_code='$asset_code'";

        $result = $this->db->query($sql);

        if ($result->resultID->num_rows && $result->getRow()->id != $id) {
            return $result->getRow();
        } else {
            return false;
        }
    }

}
