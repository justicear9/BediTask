<?php

namespace Assets_Management\Models;

class Employees_model extends \App\Models\Crud_model {

    protected $table = null;

    function __construct() {
        $this->table = 'employees';
        parent::__construct($this->table);
    }

    function get_details($options = array()) {
        $employees_table = $this->db->prefixTable('employees');
        $locations_table = $this->db->prefixTable('asset_locations');
        $users_table = $this->db->prefixTable('users');
        $assets_table = $this->db->prefixTable('assets');
        $work_table = $this->db->prefixTable('employee_work');

        $where = "";
        $id = get_array_value($options, "id");
        if ($id) {
            $where .= " AND $employees_table.id=" . intval($id);
        }

        $status = get_array_value($options, "status");
        if ($status) {
            $where .= " AND $employees_table.status='" . $this->db->escapeString($status) . "'";
        }

        $location_id = get_array_value($options, "location_id");
        if ($location_id) {
            $where .= " AND $employees_table.location_id=" . intval($location_id);
        }

        $sql = "SELECT $employees_table.*,
            $locations_table.title AS location_name,
            CONCAT($users_table.first_name, ' ', $users_table.last_name) AS linked_user_name,
            (SELECT COUNT(*) FROM $assets_table WHERE $assets_table.deleted=0 AND $assets_table.employee_id=$employees_table.id) AS assets_count,
            (SELECT COUNT(*) FROM $work_table WHERE $work_table.deleted=0 AND $work_table.employee_id=$employees_table.id) AS work_count,
            (SELECT COUNT(*) FROM $work_table WHERE $work_table.deleted=0 AND $work_table.employee_id=$employees_table.id AND $work_table.status!='done') AS open_work_count
        FROM $employees_table
        LEFT JOIN $locations_table ON $locations_table.id = $employees_table.location_id
        LEFT JOIN $users_table ON $users_table.id = $employees_table.linked_user_id AND $users_table.deleted=0
        WHERE $employees_table.deleted=0 $where
        ORDER BY $employees_table.first_name ASC, $employees_table.last_name ASC";

        return $this->db->query($sql);
    }

    function get_dropdown() {
        $list = array("" => "-");
        $rows = $this->get_details(array("status" => "active"))->getResult();
        foreach ($rows as $row) {
            $label = trim($row->first_name . " " . $row->last_name);
            if ($row->employee_code) {
                $label = $row->employee_code . " — " . $label;
            }
            if ($row->job_title) {
                $label .= " (" . $row->job_title . ")";
            }
            $list[$row->id] = $label;
        }
        return $list;
    }

    /**
     * Distinct department names from the employee register (for asset assignment).
     */
    function get_departments_dropdown() {
        $list = array("" => "-");
        $employees_table = $this->db->prefixTable("employees");
        $sql = "SELECT DISTINCT department FROM $employees_table
            WHERE deleted=0 AND department IS NOT NULL AND TRIM(department) != ''
            ORDER BY department ASC";
        $rows = $this->db->query($sql)->getResult();
        foreach ($rows as $row) {
            $name = trim($row->department);
            if ($name !== "") {
                $list[$name] = $name;
            }
        }
        return $list;
    }

    function is_employee_code_exists($employee_code, $id = 0) {
        if (!$employee_code) {
            return false;
        }

        $employees_table = $this->db->prefixTable('employees');
        $id = intval($id);
        $employee_code = $this->db->escapeString($employee_code);

        $sql = "SELECT $employees_table.* FROM $employees_table
            WHERE $employees_table.deleted=0 AND $employees_table.employee_code='$employee_code'";
        $result = $this->db->query($sql);

        if ($result->resultID->num_rows && $result->getRow()->id != $id) {
            return $result->getRow();
        }
        return false;
    }
}
