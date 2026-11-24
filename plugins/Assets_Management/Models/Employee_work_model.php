<?php

namespace Assets_Management\Models;

class Employee_work_model extends \App\Models\Crud_model {

    protected $table = null;

    function __construct() {
        $this->table = 'employee_work';
        parent::__construct($this->table);
    }

    function get_details($options = array()) {
        $work_table = $this->db->prefixTable('employee_work');
        $employees_table = $this->db->prefixTable('employees');
        $users_table = $this->db->prefixTable('users');
        $tasks_table = $this->db->prefixTable('tasks');
        $tickets_table = $this->db->prefixTable('tickets');
        $locations_table = $this->db->prefixTable('asset_locations');
        $assets_table = $this->db->prefixTable('assets');

        $where = "";
        $id = get_array_value($options, "id");
        if ($id) {
            $where .= " AND $work_table.id=" . intval($id);
        }

        $employee_id = get_array_value($options, "employee_id");
        if ($employee_id) {
            $where .= " AND $work_table.employee_id=" . intval($employee_id);
        }

        $work_type = get_array_value($options, "work_type");
        if ($work_type) {
            $where .= " AND $work_table.work_type='" . $this->db->escapeString($work_type) . "'";
        }

        $status = get_array_value($options, "status");
        if ($status) {
            $where .= " AND $work_table.status='" . $this->db->escapeString($status) . "'";
        }

        $public_only = get_array_value($options, "public_only");
        if ($public_only) {
            $where .= " AND ($work_table.public_name IS NOT NULL AND $work_table.public_name != '')";
        }

        $related_task_id = get_array_value($options, "related_task_id");
        if ($related_task_id) {
            $where .= " AND $work_table.related_task_id=" . intval($related_task_id);
        }

        $rating_token = get_array_value($options, "rating_token");
        if ($rating_token) {
            $where .= " AND $work_table.rating_token='" . $this->db->escapeString($rating_token) . "'";
        }

        $sql = "SELECT $work_table.*,
            CONCAT($employees_table.first_name, ' ', $employees_table.last_name) AS employee_name,
            CONCAT($users_table.first_name, ' ', $users_table.last_name) AS handled_by_name,
            $tasks_table.title AS task_title,
            $tasks_table.status_id AS task_status_id,
            $tickets_table.title AS ticket_title,
            $tickets_table.status AS ticket_status,
            $locations_table.title AS location_name,
            CONCAT($assets_table.asset_code, ' — ', $assets_table.asset_name) AS asset_label
        FROM $work_table
        LEFT JOIN $employees_table ON $employees_table.id = $work_table.employee_id
        LEFT JOIN $users_table ON $users_table.id = $work_table.handled_by AND $users_table.deleted=0
        LEFT JOIN $tasks_table ON $tasks_table.id = $work_table.related_task_id AND $tasks_table.deleted=0
        LEFT JOIN $tickets_table ON $tickets_table.id = $work_table.related_ticket_id AND $tickets_table.deleted=0
        LEFT JOIN $locations_table ON $locations_table.id = $work_table.location_id
        LEFT JOIN $assets_table ON $assets_table.id = $work_table.asset_id AND $assets_table.deleted=0
        WHERE $work_table.deleted=0 $where
        ORDER BY $work_table.work_date DESC, $work_table.id DESC";

        return $this->db->query($sql);
    }
}
