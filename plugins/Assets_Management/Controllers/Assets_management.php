<?php

namespace Assets_Management\Controllers;

class Assets_management extends \App\Controllers\Security_Controller {

    protected $Assets_model;
    protected $Asset_groups_model;
    protected $Asset_units_model;
    protected $Asset_locations_model;
    protected $Asset_actions_model;

    function __construct() {
        parent::__construct();
        $this->access_only_admin_or_settings_admin();
        assets_management_ensure_schema();
        $this->Assets_model = new \Assets_Management\Models\Assets_model();
        $this->Asset_groups_model = new \Assets_Management\Models\Asset_groups_model();
        $this->Asset_units_model = new \Assets_Management\Models\Asset_units_model();
        $this->Asset_locations_model = new \Assets_Management\Models\Asset_locations_model();
        $this->Asset_actions_model = new \Assets_Management\Models\Asset_actions_model();
    }

    private function _locations_dropdown($include_blank = true) {
        $locations = $this->Asset_locations_model->get_details()->getResult();
        $locations_dropdown = $include_blank ? array("" => "-") : array();

        if ($locations) {
            foreach ($locations as $location) {
                $locations_dropdown[$location->id] = $location->title;
            }
        }

        return $locations_dropdown;
    }

    private function _staff_dropdown($include_blank = true) {
        $dropdown = $this->Users_model->get_dropdown_list(array("first_name", "last_name"), "id", array("deleted" => 0, "user_type" => "staff", "status" => "active"));
        if ($include_blank) {
            return array("" => "- " . app_lang("user") . " -") + $dropdown;
        }
        return $dropdown;
    }

    /* load assets view */

    function index() {
        return $this->template->rander("Assets_Management\Views\assets\index");
    }

    /* load asset add/edit modal */

    function modal_form() {
        $this->validate_submitted_data(array(
            "id" => "numeric"
        ));

        $view_data['model_info'] = $this->Assets_model->get_one($this->request->getPost('id'));
        $view_data['units_dropdown'] = $this->Asset_units_model->get_dropdown_list(array("title"));
        $view_data['groups_dropdown'] = $this->Asset_groups_model->get_dropdown_list(array("title"));
        $view_data['locations_dropdown'] = $this->_locations_dropdown();
        $Employees_model = new \Assets_Management\Models\Employees_model();
        $view_data['employees_dropdown'] = $Employees_model->get_dropdown();
        $view_data['departments_dropdown'] = $Employees_model->get_departments_dropdown();

        return $this->template->view('Assets_Management\Views\assets\modal_form', $view_data);
    }

    /* insert or update an asset */

    function save() {
        $id = $this->request->getPost('id');

        $this->validate_submitted_data(array(
            "id" => "numeric",
            "asset_name" => "required",
            "location_id" => "required|numeric"
        ));

        $now = get_current_utc_time();

        $location_id = $this->request->getPost('location_id');
        $asset_code = trim((string) $this->request->getPost('asset_code'));

        // New assets always get BPL-{LOC}-{###}.
        // Edits keep code unless blank or location changed (then re-issue for new branch).
        if (!$id) {
            $asset_code = assets_management_generate_asset_code($location_id, 0);
        } else {
            $existing = $this->Assets_model->get_one($id);
            $location_changed = $existing && intval($existing->location_id) !== intval($location_id);
            if ($asset_code === "" || $location_changed) {
                $asset_code = assets_management_generate_asset_code($location_id, intval($id));
            }
        }

        if ($this->Assets_model->is_asset_code_exists($asset_code, $id)) {
            $asset_code = assets_management_generate_asset_code($location_id, $id ? intval($id) : 0);
            if ($this->Assets_model->is_asset_code_exists($asset_code, $id)) {
                echo json_encode(array("success" => false, 'message' => app_lang('assets_duplicate_asset_code')));
                exit();
            }
        }

        $quantity = $this->request->getPost('quantity');
        $unit_price = $this->request->getPost('unit_price');
        $unit_price = ($unit_price === "" || $unit_price === null) ? 0 : $unit_price;
        $purchase_date = trim((string) $this->request->getPost('purchase_date'));
        // Column may be NOT NULL on older installs — empty becomes 0000-00-00 fallback after schema allow-null
        $purchase_date = $purchase_date !== "" ? $purchase_date : null;
        $warranty_period = $this->request->getPost('warranty_period');
        $warranty_period = ($warranty_period === "" || $warranty_period === null) ? 0 : $warranty_period;
        $depreciation = $this->request->getPost('depreciation');
        $depreciation = ($depreciation === "" || $depreciation === null) ? 0 : $depreciation;
        $group_id = $this->request->getPost('group_id');
        $employee_id = $this->request->getPost('employee_id');
        $department = trim((string) $this->request->getPost('department'));
        $assign_type = $this->request->getPost('assign_type') ?: ($employee_id ? "employee" : ($department ? "department" : "employee"));
        $series = $this->request->getPost('series');
        $description = $this->request->getPost('description');

        $assigned_to = 0;
        if ($assign_type === "department") {
            $employee_id = 0;
        } else {
            $department = "";
            if ($employee_id) {
                $Employees_model = new \Assets_Management\Models\Employees_model();
                $employee = $Employees_model->get_one($employee_id);
                if ($employee && $employee->linked_user_id) {
                    $assigned_to = $employee->linked_user_id;
                }
                if ($employee && !$location_id && $employee->location_id) {
                    $location_id = $employee->location_id;
                }
            }
        }

        $target_path = get_setting("timeline_file_path");
        $files_data = move_files_from_temp_dir_to_permanent_dir($target_path, "assets_management");
        $new_files = unserialize($files_data);

        $data = array(
            "asset_code" => $asset_code,
            "asset_name" => $this->request->getPost('asset_name'),
            "quantity" => $quantity,
            "unit_id" => $this->request->getPost('unit_id'),
            "group_id" => $group_id ? $group_id : 0,
            "location_id" => $location_id ? $location_id : 0,
            "assigned_to" => $assigned_to,
            "employee_id" => $employee_id ? $employee_id : 0,
            "department" => $department,
            "series" => $series ? $series : '',
            "purchase_date" => $purchase_date,
            "warranty_period" => $warranty_period,
            "unit_price" => $unit_price,
            "depreciation" => $depreciation,
            "supplier_name" => $this->request->getPost('supplier_name'),
            "supplier_phone" => $this->request->getPost('supplier_phone'),
            "supplier_address" => $this->request->getPost('supplier_address'),
            "description" => $description
        );

        if ($id) {
            $asset_info = $this->Assets_model->get_one($id);
            $timeline_file_path = get_setting("timeline_file_path");

            $new_files = update_saved_files($timeline_file_path, $asset_info->files, $new_files);
        }

        $data["files"] = serialize($new_files);

        if (!$id) {
            $data["added_by"] = $this->login_user->id;
            $data["created_date"] = $now;
        }

        $save_id = $this->Assets_model->ci_save($data, $id);
        if ($save_id) {

            //save a copy of newly added asset data for inventory history
            if (!$id) {
                $action_data = array(
                    "action_code" => $asset_code,
                    "asset_id" => $save_id,
                    "quantity" => $quantity,
                    "cost" => $quantity * $unit_price,
                    "action_type" => "new",
                    "opening_stock" => 0,
                    "closing_stock" => $quantity,
                    "description" => $description,
                    "added_by" => $this->login_user->id,
                    "action_time" => $now
                );

                $this->Asset_actions_model->ci_save($action_data);
            }
            echo json_encode(array("success" => true, "data" => $this->_row_data($save_id), 'id' => $save_id, 'message' => app_lang('record_saved')));
        } else {
            echo json_encode(array("success" => false, 'message' => app_lang('error_occurred')));
        }
    }

    /* delete an asset */

    function delete() {
        $this->validate_submitted_data(array(
            "id" => "required|numeric"
        ));

        $id = $this->request->getPost('id');

        $model_info = $this->Assets_model->get_one($id);

        if ($model_info->added_by != $this->login_user->id) {
            app_redirect("forbidden");
        }

        if ($this->Assets_model->delete($id)) {
            echo json_encode(array("success" => true, 'message' => app_lang('record_deleted')));
        } else {
            echo json_encode(array("success" => false, 'message' => app_lang('record_cannot_be_deleted')));
        }
    }

    /* list of assets, prepared for datatable  */

    function list_data() {
        $options = array(
            "assignment_status" => $this->request->getPost("assignment_status")
        );
        $list_data = $this->Assets_model->get_details($options)->getResult();
        $result = array();
        foreach ($list_data as $data) {
            $result[] = $this->_make_row($data);
        }
        echo json_encode(array("data" => $result));
    }

    /* return a row of asset list table */

    private function _row_data($id) {
        $options = array("id" => $id);
        $data = $this->Assets_model->get_details($options)->getRow();
        return $this->_make_row($data);
    }

    /* prepare a row of asset list table */

    private function _make_row($data) {
        $title = anchor(get_uri("assets_management/view/" . $data->id), $data->asset_name);
        $original_price = $data->quantity * $data->unit_price;

        $location_label = $data->asset_location_name
            ? "<span class='badge bg-off-white' style='color:#0b1f2a;border:1px solid #d7e0e6;'><i data-feather='map-pin' class='icon-14'></i> " . $data->asset_location_name . "</span>"
            : "<span class='text-off'>" . app_lang('assets_no_location') . "</span>";

        $assignee_label = assets_management_assignee_label($data);

        $action = anchor(get_uri("assets_management/print_tag/" . $data->id), "<i data-feather='tag' class='icon-16'></i>", array("class" => "edit", "title" => app_lang('assets_print_tag'), "target" => "_blank"))
                . modal_anchor(get_uri("assets_management/assign_modal_form"), "<i data-feather='user-check' class='icon-16'></i>", array("class" => "edit", "title" => app_lang('assets_assign'), "data-post-asset_id" => $data->id))
                . modal_anchor(get_uri("assets_management/modal_form"), "<i data-feather='edit' class='icon-16'></i>", array("class" => "edit", "title" => app_lang('assets_edit_asset'), "data-post-id" => $data->id))
                . js_anchor("<i data-feather='x' class='icon-16'></i>", array('title' => app_lang('assets_delete_asset'), "class" => "delete", "data-id" => $data->id, "data-action-url" => get_uri("assets_management/delete"), "data-action" => "delete-confirmation"));

        $checkbox = "<input type='checkbox' class='form-check-input asset-print-check' value='" . $data->id . "' />";

        return array(
            $checkbox,
            anchor(get_uri("assets_management/view/" . $data->id), $data->id),
            anchor(get_uri("assets_management/view/" . $data->id), $data->asset_code),
            $title,
            $location_label,
            $assignee_label,
            $data->asset_group_name,
            format_to_date($data->purchase_date, false),
            $data->total_allocation ? $data->total_allocation : 0,
            $data->quantity - $data->total_allocation,
            to_currency($original_price),
            $action
        );
    }

    /* upload a post file */

    function upload_file() {
        upload_file_to_temp();
    }

    /* check valid file for asset */

    function validate_assets_file() {
        $file_name = $this->request->getPost("file_name");
        if (!is_valid_file_to_upload($file_name)) {
            echo json_encode(array("success" => false, 'message' => app_lang('invalid_file_type')));
            exit();
        }

        if (is_image_file($file_name)) {
            echo json_encode(array("success" => true));
        } else {
            echo json_encode(array("success" => false, 'message' => app_lang('please_upload_valid_image_files')));
        }
    }

    function file_preview($id = "", $key = "") {
        if ($id) {
            validate_numeric_value($id);
            $asset_info = $this->Assets_model->get_one($id);
            $files = unserialize($asset_info->files);
            $file = get_array_value($files, $key);

            $file_name = get_array_value($file, "file_name");
            $file_id = get_array_value($file, "file_id");
            $service_type = get_array_value($file, "service_type");

            $view_data["file_url"] = get_source_url_of_file($file, get_setting("timeline_file_path"));
            $view_data["is_image_file"] = is_image_file($file_name);
            $view_data["is_iframe_preview_available"] = is_iframe_preview_available($file_name);
            $view_data["is_google_preview_available"] = is_google_preview_available($file_name);
            $view_data["is_viewable_video_file"] = is_viewable_video_file($file_name);
            $view_data["is_google_drive_file"] = ($file_id && $service_type == "google") ? true : false;
            $view_data["is_iframe_preview_available"] = is_iframe_preview_available($file_name);

            return $this->template->view("Assets_Management\Views\assets\\file_preview", $view_data);
        } else {
            show_404();
        }
    }

    /* load asset details view */

    function view($asset_id = 0) {
        validate_numeric_value($asset_id);

        if ($asset_id) {
            $asset_info = $this->Assets_model->get_details(array("id" => $asset_id))->getRow();

            if ($asset_info) {
                $view_data['asset_info'] = $asset_info;
                $view_data["asset_id"] = $asset_id;
                $view_data["active_assignees"] = $this->Asset_actions_model->get_active_assignees($asset_id);
                $view_data["barcode_svg"] = assets_management_barcode_svg($asset_info->asset_code, 1.05, 24);

                //depreciation value (skip calc when purchase date / values are blank)
                $date = get_today_date();
                $purchase_ts = $asset_info->purchase_date ? strtotime($asset_info->purchase_date) : false;
                if ($purchase_ts && $asset_info->depreciation && $asset_info->unit_price) {
                    $month = (strtotime($date) - $purchase_ts) / (60 * 60 * 24 * 30.42);
                    $depreciation_per_month = ($asset_info->unit_price * $asset_info->quantity) / $asset_info->depreciation;
                    $depreciation_value = $month * $depreciation_per_month;
                    $view_data["depreciation_value"] = to_currency($depreciation_value);
                    $view_data["residual_value"] = to_currency($asset_info->unit_price * $asset_info->quantity - $depreciation_value);
                } else {
                    $view_data["depreciation_value"] = to_currency(0);
                    $view_data["residual_value"] = to_currency($asset_info->unit_price * $asset_info->quantity);
                }

                return $this->template->rander("Assets_Management\Views\assets\\view", $view_data);
            } else {
                show_404();
            }
        }
    }

    /* quick assign modal — location + person */

    function assign_modal_form() {
        $this->validate_submitted_data(array(
            "asset_id" => "required|numeric"
        ));

        $asset_id = $this->request->getPost("asset_id");
        $asset_info = $this->Assets_model->get_details(array("id" => $asset_id))->getRow();
        if (!$asset_info) {
            show_404();
        }

        $Employees_model = new \Assets_Management\Models\Employees_model();

        $view_data["asset_info"] = $asset_info;
        $view_data["locations_dropdown"] = $this->_locations_dropdown();
        $view_data["employees_dropdown"] = $Employees_model->get_dropdown();
        $view_data["departments_dropdown"] = $Employees_model->get_departments_dropdown();
        $view_data["assign_type"] = !empty($asset_info->department) && empty($asset_info->employee_id) ? "department" : "employee";

        return $this->template->view("Assets_Management\Views\assets\assign_modal_form", $view_data);
    }

    function save_assign() {
        $this->validate_submitted_data(array(
            "asset_id" => "required|numeric"
        ));

        $asset_id = $this->request->getPost("asset_id");
        $location_id = $this->request->getPost("location_id");
        $employee_id = $this->request->getPost("employee_id");
        $department = trim((string) $this->request->getPost("department"));
        $assign_type = $this->request->getPost("assign_type") ?: "employee";
        $notes = $this->request->getPost("description");
        $log_allocation = $this->request->getPost("log_allocation");
        $quantity = intval($this->request->getPost("quantity"));

        $asset_info = $this->Assets_model->get_one($asset_id);
        if (!$asset_info || $asset_info->deleted) {
            echo json_encode(array("success" => false, "message" => app_lang("error_occurred")));
            return;
        }

        $assigned_to = 0;
        $Employees_model = new \Assets_Management\Models\Employees_model();
        $assignee_label = "";

        if ($assign_type === "department") {
            $employee_id = 0;
            if (!$department) {
                echo json_encode(array("success" => false, "message" => app_lang("field_required")));
                return;
            }
            $assignee_label = $department;
        } else {
            $department = "";
            if ($employee_id) {
                $employee = $Employees_model->get_one($employee_id);
                if ($employee) {
                    if (!$location_id && $employee->location_id) {
                        $location_id = $employee->location_id;
                    }
                    if ($employee->linked_user_id) {
                        $assigned_to = $employee->linked_user_id;
                    }
                    $assignee_label = trim($employee->first_name . " " . $employee->last_name);
                }
            }
        }

        $data = array(
            "location_id" => $location_id ? $location_id : 0,
            "assigned_to" => $assigned_to,
            "employee_id" => $employee_id ? $employee_id : 0,
            "department" => $department
        );

        $save_id = $this->Assets_model->ci_save($data, $asset_id);

        if ($save_id && $log_allocation && $quantity > 0 && ($employee_id || $department)) {
            $available = $asset_info->quantity - $asset_info->total_allocation;
            if ($quantity > $available) {
                $quantity = max(0, $available);
            }

            if ($quantity > 0) {
                $now = get_current_utc_time();
                $location_title = "";
                if ($location_id) {
                    $location = $this->Asset_locations_model->get_one($location_id);
                    $location_title = $location ? $location->title : "";
                }

                $action_data = array(
                    "action_code" => "ASN-" . $asset_info->asset_code . "-" . time(),
                    "asset_id" => $asset_id,
                    "quantity" => $quantity,
                    "cost" => 0,
                    "action_type" => "allocation",
                    "action_location" => $location_title,
                    "receiver_id" => $assigned_to,
                    "provider_id" => $this->login_user->id,
                    "opening_stock" => $asset_info->quantity - $asset_info->total_allocation,
                    "closing_stock" => ($asset_info->quantity - $asset_info->total_allocation) - $quantity,
                    "description" => ($notes ? $notes : app_lang("assets_assign")) . ($assignee_label ? " [" . $assignee_label . "]" : ""),
                    "added_by" => $this->login_user->id,
                    "action_time" => $now
                );

                $this->Asset_actions_model->ci_save($action_data);
                $allocation_data = array(
                    "total_allocation" => $asset_info->total_allocation + $quantity
                );
                $this->Assets_model->ci_save($allocation_data, $asset_id);
            }
        }

        if ($save_id) {
            echo json_encode(array(
                "success" => true,
                "data" => $this->_row_data($asset_id),
                "id" => $asset_id,
                "message" => app_lang("assets_assignment_updated")
            ));
        } else {
            echo json_encode(array("success" => false, "message" => app_lang("error_occurred")));
        }
    }

    /* printable asset tag(s) — sticker size 2.25in x 1.25in */

    function print_tag($asset_id = 0) {
        validate_numeric_value($asset_id);
        $copies = intval($this->request->getGet("copies"));
        if ($copies < 1) {
            $copies = 1;
        }
        if ($copies > 50) {
            $copies = 50;
        }

        $asset_info = $this->Assets_model->get_details(array("id" => $asset_id))->getRow();
        if (!$asset_info) {
            show_404();
        }

        $view_data["assets"] = array($asset_info);
        $view_data["copies"] = $copies;
        $view_data["company_name"] = assets_management_company_label();
        $view_data["logo_url"] = assets_management_company_logo_url();
        $view_data["auto_print"] = $this->request->getGet("autoprint") === "1";

        echo $this->template->view("Assets_Management\Views\assets\\print_tag", $view_data);
    }

    function suggest_asset_code() {
        $location_id = intval($this->request->getPost("location_id"));
        $exclude_id = intval($this->request->getPost("asset_id"));
        $code = assets_management_generate_asset_code($location_id, $exclude_id);
        echo json_encode(array("success" => true, "asset_code" => $code));
    }

    function print_tags() {
        $ids = $this->request->getGet("ids");
        if (!$ids) {
            $ids = $this->request->getPost("ids");
        }

        if (is_string($ids)) {
            $ids = explode(",", $ids);
        }

        if (!$ids || !is_array($ids) || !count($ids)) {
            echo app_lang("assets_select_assets_to_print");
            return;
        }

        $assets = $this->Assets_model->get_details(array("ids" => $ids))->getResult();
        if (!$assets) {
            show_404();
        }

        $view_data["assets"] = $assets;
        $view_data["copies"] = 1;
        $view_data["company_name"] = assets_management_company_label();
        $view_data["logo_url"] = assets_management_company_logo_url();
        $view_data["auto_print"] = $this->request->getGet("autoprint") === "1";

        echo $this->template->view("Assets_Management\Views\assets\\print_tag", $view_data);
    }

    /* load add modal for asset actions */

    function action_modal_form() {
        $this->validate_submitted_data(array(
            "id" => "numeric"
        ));

        $id = $this->request->getPost("id");
        $asset_id = $this->request->getPost("asset_id");
        $view_data["asset_id"] = $asset_id;
        $view_data["action_type"] = $this->request->getPost("action_type");

        $view_data['user_dropdown'] = $this->_staff_dropdown();
        $view_data['locations_dropdown'] = $this->_locations_dropdown();
        $Employees_model = new \Assets_Management\Models\Employees_model();
        $view_data['employees_dropdown'] = $Employees_model->get_dropdown();
        $Asset_action_last_id = $this->Asset_actions_model->get_asset_action_last_id(array("asset_id" => $asset_id));

        $view_data['model_info'] = $this->Asset_actions_model->get_one($id);
        $view_data['asset_info'] = $this->Assets_model->get_details(array("id" => $asset_id))->getRow();
        $last_action = $Asset_action_last_id ? $this->Asset_actions_model->get_one($Asset_action_last_id) : null;
        if (!$last_action || empty($last_action->id)) {
            $asset_row = $view_data['asset_info'];
            $last_action = (object) array(
                "closing_stock" => $asset_row && isset($asset_row->quantity) ? $asset_row->quantity : 0
            );
        }
        $view_data['last_asset_action_info'] = $last_action;
        $view_data['broken_asset_amonut'] = $this->Asset_actions_model->get_broken_asset_amonut(array("asset_id" => $asset_id));

        return $this->template->view('Assets_Management\Views\assets\actions\modal_form', $view_data);
    }

    /* insert an action */

    function save_action() {
        $id = $this->request->getPost('id');

        //check duplicate asset code, if found then show an error message
        if ($this->Asset_actions_model->is_action_code_exists($this->request->getPost('action_code'), $id)) {
            echo json_encode(array("success" => false, 'message' => app_lang('assets_duplicate_action_code')));
            exit();
        }

        $action_type = $this->request->getPost('action_type');
        $is_service_log = ($action_type == "repair" || $action_type == "maintenance");

        $validation = array(
            "asset_id" => "required|numeric",
            "action_type" => "required",
            "action_code" => "required"
        );
        if (!$is_service_log) {
            $validation["quantity"] = "required";
        }
        $this->validate_submitted_data($validation);

        $asset_id = $this->request->getPost('asset_id');
        $receiver_id = $this->request->getPost('receiver_id');
        $employee_id = $this->request->getPost('employee_id');
        $provider_id = $this->request->getPost('provider_id');
        $quantity = $this->request->getPost('quantity');
        if ($is_service_log || $quantity === "" || $quantity === null) {
            $quantity = 1;
        }
        $cost = $this->request->getPost('cost');
        $cost = ($cost === "" || $cost === null) ? 0 : $cost;
        $opening_stock = $this->request->getPost('opening_stock');
        $now = get_current_utc_time();

        $asset_info = $this->Assets_model->get_one($asset_id);
        if ($opening_stock === "" || $opening_stock === null) {
            $opening_stock = $asset_info->quantity ? $asset_info->quantity : 0;
        }

        // Allocation/revoke receivers are employees; map to linked user when available
        $employee_name = "";
        if (($action_type == "allocation" || $action_type == "revoke") && $employee_id) {
            $Employees_model = new \Assets_Management\Models\Employees_model();
            $employee = $Employees_model->get_one($employee_id);
            if ($employee) {
                $employee_name = trim($employee->first_name . " " . $employee->last_name);
                if ($employee->linked_user_id) {
                    $receiver_id = $employee->linked_user_id;
                }
            }
        }

        $closing_stock = $opening_stock;
        if ($action_type == "allocation" || $action_type == "report_lost" || $action_type == "liquidation") {
            $closing_stock = $opening_stock - $quantity;
        } else if ($action_type == "revoke") {
            $closing_stock = $opening_stock + $quantity;
        } else if ($action_type == "additional") {
            $closing_stock = $opening_stock + $quantity;
            $cost = $quantity * $asset_info->unit_price;
        } else if ($action_type == "broken" || $action_type == "warranty" || $is_service_log) {
            $closing_stock = $opening_stock;
        }

        $action_location = $this->request->getPost('action_location');
        $location_id = $this->request->getPost('location_id');

        // Prefer structured location; keep readable title on the action row
        if ($location_id) {
            $location = $this->Asset_locations_model->get_one($location_id);
            if ($location && $location->title) {
                $action_location = $location->title;
            }
        } else if (!$action_location) {
            // legacy field name from older form
            $action_location = $this->request->getPost('handover_location');
        }

        $description = $this->request->getPost('description');
        if ($employee_name) {
            $description = trim(($description ? $description . "\n" : "") . "Employee: " . $employee_name);
        }

        $vendor_name = trim((string) $this->request->getPost('vendor_name'));
        if ($is_service_log && $vendor_name !== "") {
            $description = trim(($description ? $description . "\n" : "") . "Vendor/technician: " . $vendor_name);
        }

        $service_date = $this->request->getPost('service_date');
        $action_time = $now;
        if ($is_service_log && $service_date) {
            $action_time = $service_date . " " . date("H:i:s");
        }

        $data = array(
            "action_code" => $this->request->getPost('action_code'),
            "asset_id" => $asset_id,
            "action_type" => $action_type,
            "quantity" => $quantity,
            "cost" => $cost,
            "action_location" => $action_location,
            "receiver_id" => $receiver_id ? $receiver_id : 0,
            "provider_id" => $provider_id ? $provider_id : 0,
            "opening_stock" => $opening_stock,
            "closing_stock" => $closing_stock,
            "description" => $description
        );

        if (!$id) {
            $data["added_by"] = $this->login_user->id;
            $data["action_time"] = $action_time;
        }

        $save_id = $this->Asset_actions_model->ci_save($data, $id);
        if ($save_id) {
            $allocation_data = array();

            if ($action_type == "allocation") {
                $allocation_data["total_allocation"] = $asset_info->total_allocation + $quantity;
                if ($employee_id) {
                    $allocation_data["employee_id"] = $employee_id;
                }
                if ($receiver_id) {
                    $allocation_data["assigned_to"] = $receiver_id;
                }
                if ($location_id) {
                    $allocation_data["location_id"] = $location_id;
                }
            } else if ($action_type == "revoke") {
                $allocation_data["total_allocation"] = $asset_info->total_allocation - $quantity;
                // clear primary employee assignee if revoking from them
                if ($employee_id && isset($asset_info->employee_id) && intval($asset_info->employee_id) === intval($employee_id)) {
                    $allocation_data["employee_id"] = 0;
                    $allocation_data["assigned_to"] = 0;
                }
            } else if ($action_type == "additional") {
                $allocation_data["quantity"] = $asset_info->quantity + $quantity;
            } else if ($action_type == "report_lost" || $action_type == "liquidation") {
                $allocation_data["quantity"] = $asset_info->quantity - $quantity;
            }

            if ($allocation_data) {
                $this->Assets_model->ci_save($allocation_data, $asset_id);
            }

            echo json_encode(array("success" => true, "data" => $this->_inventory_history_row_data($save_id), 'id' => $save_id, 'message' => app_lang('record_saved')));
        } else {
            echo json_encode(array("success" => false, 'message' => app_lang('error_occurred')));
        }
    }

    /* load inventory history view */

    function inventory_history($asset_id) {
        $view_data["asset_id"] = $asset_id;

        return $this->template->view("Assets_Management\Views\assets\inventory_history", $view_data);
    }

    /* list of inventory history, prepared for datatable  */

    function inventory_history_list_data($asset_id) {
        $list_data = $this->Asset_actions_model->get_details(array("asset_id" => $asset_id))->getResult();
        $result = array();
        foreach ($list_data as $data) {
            $result[] = $this->_inventory_history_make_row($data);
        }
        echo json_encode(array("data" => $result));
    }

    /* return a row of inventory history list  table */

    private function _inventory_history_row_data($id) {
        $options = array("id" => $id);
        $data = $this->Asset_actions_model->get_details($options)->getRow();
        return $this->_inventory_history_make_row($data);
    }

    /* prepare a row of inventory history list table */

    private function _inventory_history_make_row($data) {
        $type_key = "assets_" . $data->action_type;
        $type_label = app_lang($type_key);
        if ($type_label === $type_key) {
            $type_label = ucfirst(str_replace("_", " ", $data->action_type));
        }

        $notes = $data->description ? strip_tags($data->description) : "-";
        if (strlen($notes) > 160) {
            $notes = substr($notes, 0, 157) . "...";
        }

        $logged_by = !empty($data->logged_by_name) ? $data->logged_by_name : "-";

        return array(
            format_to_datetime($data->action_time, false),
            $type_label,
            $notes,
            $data->cost ? to_currency($data->cost) : "-",
            $logged_by,
            $data->action_code
        );
    }

    /* get selected user allocation value */

    function get_selected_user_allocation_value() {
        $user_id = $this->request->getPost('user_id');
        $asset_id = $this->request->getPost('asset_id');

        $options = array(
            "user_id" => $user_id,
            "asset_id" => $asset_id
        );

        $value = $this->Asset_actions_model->get_allocation_value($options);

        echo json_encode(array("success" => true, "info" => $value ? $value : 0));
    }

}

/* End of file Assets.php */
/* Location: ./plugins/Assets_Management/Controllers/Assets.php */