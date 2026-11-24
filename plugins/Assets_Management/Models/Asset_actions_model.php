<?php

namespace Assets_Management\Models;

class Asset_actions_model extends \App\Models\Crud_model {

    protected $table = null;

    function __construct() {
        $this->table = 'asset_actions';
        parent::__construct($this->table);
    }

    function get_details($options = array()) {
        $asset_actions_table = $this->db->prefixTable('asset_actions');
        $assets_table = $this->db->prefixTable('assets');

        $where = "";
        $id = get_array_value($options, "id");
        if ($id) {
            $where = " AND $asset_actions_table.id=$id";
        }

        $asset_id = get_array_value($options, "asset_id");
        if ($asset_id) {
            $where = " AND $asset_actions_table.asset_id=$asset_id";
        }

        $users_table = $this->db->prefixTable('users');

        $sql = "SELECT $asset_actions_table.*,
            CONCAT($users_table.first_name, ' ', $users_table.last_name) AS logged_by_name
        FROM $asset_actions_table
        LEFT JOIN $assets_table ON $asset_actions_table.asset_id = $assets_table.id
        LEFT JOIN $users_table ON $users_table.id = $asset_actions_table.added_by
        WHERE $asset_actions_table.deleted=0 $where
        ORDER BY $asset_actions_table.action_time DESC, $asset_actions_table.id DESC";
        return $this->db->query($sql);
    }

    function get_asset_action_last_id($options = array()) {
        $asset_actions_table = $this->db->prefixTable('asset_actions');
        $assets_table = $this->db->prefixTable('assets');

        $where = "";
        $asset_id = get_array_value($options, "asset_id");
        if ($asset_id) {
            $where = " AND $asset_actions_table.asset_id=$asset_id";
        }

        $sql = "SELECT MAX($asset_actions_table.id) AS last_id
        FROM $asset_actions_table
        LEFT JOIN $assets_table ON $asset_actions_table.asset_id = $assets_table.id
        WHERE $asset_actions_table.deleted=0 $where";

        return $this->db->query($sql)->getRow()->last_id;
    }

    function get_allocation_value($options = array()) {
        $asset_actions_table = $this->db->prefixTable('asset_actions');

        $where = "";
        $user_id = get_array_value($options, "user_id");
        if ($user_id) {
            $where .= " AND $asset_actions_table.receiver_id=$user_id";
        }

        $asset_id = get_array_value($options, "asset_id");
        if ($asset_id) {
            $where .= " AND $asset_actions_table.asset_id=$asset_id";
        }

        $allocation_sql = "SELECT SUM($asset_actions_table.quantity) AS total
        FROM $asset_actions_table
        WHERE $asset_actions_table.deleted=0 AND $asset_actions_table.action_type='allocation' $where";
        $allocation_value = $this->db->query($allocation_sql)->getRow()->total;

        $revoke_sql = "SELECT SUM($asset_actions_table.quantity) AS total
        FROM $asset_actions_table
        WHERE $asset_actions_table.deleted=0 AND $asset_actions_table.action_type='revoke' $where";
        $revok_value = $this->db->query($revoke_sql)->getRow()->total;

        return $allocation_value - $revok_value;
    }

    function get_broken_asset_amonut($options = array()) {
        $asset_actions_table = $this->db->prefixTable('asset_actions');

        $where = "";

        $asset_id = get_array_value($options, "asset_id");
        if ($asset_id) {
            $where .= " AND $asset_actions_table.asset_id=$asset_id";
        }

        $broken_sql = "SELECT SUM($asset_actions_table.quantity) AS total
        FROM $asset_actions_table
        WHERE $asset_actions_table.deleted=0 AND $asset_actions_table.action_type='broken' $where";
        $broken_value = $this->db->query($broken_sql)->getRow()->total;

        $warranty_sql = "SELECT SUM($asset_actions_table.quantity) AS total
        FROM $asset_actions_table
        WHERE $asset_actions_table.deleted=0 AND $asset_actions_table.action_type='warranty' $where";
        $warranty_value = $this->db->query($warranty_sql)->getRow()->total;

        return $broken_value - $warranty_value;
    }

    function get_active_assignees($asset_id = 0) {
        $asset_actions_table = $this->db->prefixTable('asset_actions');
        $users_table = $this->db->prefixTable('users');
        $asset_id = intval($asset_id);

        $sql = "SELECT $users_table.id,
            CONCAT($users_table.first_name, ' ', $users_table.last_name) AS user_name,
            SUM(CASE WHEN $asset_actions_table.action_type='allocation' THEN $asset_actions_table.quantity ELSE 0 END) -
            SUM(CASE WHEN $asset_actions_table.action_type='revoke' THEN $asset_actions_table.quantity ELSE 0 END) AS qty
        FROM $asset_actions_table
        LEFT JOIN $users_table ON $users_table.id = $asset_actions_table.receiver_id
        WHERE $asset_actions_table.deleted=0
            AND $asset_actions_table.asset_id=$asset_id
            AND $asset_actions_table.action_type IN ('allocation','revoke')
            AND $asset_actions_table.receiver_id > 0
        GROUP BY $users_table.id, $users_table.first_name, $users_table.last_name
        HAVING qty > 0
        ORDER BY user_name ASC";

        return $this->db->query($sql)->getResult();
    }

    function is_action_code_exists($action_code, $id = 0) {
        $asset_actions_table = $this->db->prefixTable('asset_actions');
        $id = $id ? $this->db->escapeString($id) : $id;

        $sql = "SELECT $asset_actions_table.* FROM $asset_actions_table   
        WHERE $asset_actions_table.deleted=0 AND $asset_actions_table.action_code='$action_code'";

        $result = $this->db->query($sql);

        if ($result->resultID->num_rows && $result->getRow()->id != $id) {
            return $result->getRow();
        } else {
            return false;
        }
    }

}
