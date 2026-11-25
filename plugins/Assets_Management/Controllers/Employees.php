<?php

namespace Assets_Management\Controllers;

class Employees extends \App\Controllers\Security_Controller {

    protected $Employees_model;
    protected $Employee_work_model;
    protected $Assets_model;
    protected $Asset_locations_model;

    function __construct() {
        parent::__construct();
        $this->access_only_admin_or_settings_admin();
        assets_management_ensure_schema();
        $this->Employees_model = new \Assets_Management\Models\Employees_model();
        $this->Employee_work_model = new \Assets_Management\Models\Employee_work_model();
        $this->Assets_model = new \Assets_Management\Models\Assets_model();
        $this->Asset_locations_model = new \Assets_Management\Models\Asset_locations_model();
    }

    function index() {
        return $this->template->rander('Assets_Management\Views\employees\index');
    }

    function modal_form() {
        $this->validate_submitted_data(array(
            "id" => "numeric"
        ));

        $view_data["model_info"] = $this->Employees_model->get_one($this->request->getPost("id"));
        $view_data["locations_dropdown"] = array("" => "-") + $this->Asset_locations_model->get_dropdown_list(array("title"));
        $view_data["user_dropdown"] = array("" => "-") + $this->Users_model->get_dropdown_list(array("first_name", "last_name"), "id", array("deleted" => 0, "user_type" => "staff", "status" => "active"));

        return $this->template->view('Assets_Management\Views\employees\modal_form', $view_data);
    }

    function save() {
        $id = $this->request->getPost("id");

        $this->validate_submitted_data(array(
            "id" => "numeric",
            "first_name" => "required",
            "last_name" => "required"
        ));

        $employee_code = $this->request->getPost("employee_code");
        if ($employee_code && $this->Employees_model->is_employee_code_exists($employee_code, $id)) {
            echo json_encode(array("success" => false, "message" => app_lang("assets_duplicate_employee_code")));
            return;
        }

        $data = array(
            "employee_code" => $employee_code ? $employee_code : "",
            "first_name" => $this->request->getPost("first_name"),
            "last_name" => $this->request->getPost("last_name"),
            "email" => $this->request->getPost("email"),
            "phone" => $this->request->getPost("phone"),
            "job_title" => $this->request->getPost("job_title"),
            "department" => $this->request->getPost("department"),
            "location_id" => $this->request->getPost("location_id") ? $this->request->getPost("location_id") : 0,
            "linked_user_id" => $this->request->getPost("linked_user_id") ? $this->request->getPost("linked_user_id") : 0,
            "notes" => $this->request->getPost("notes"),
            "status" => $this->request->getPost("status") ? $this->request->getPost("status") : "active"
        );

        if (!$id) {
            $data["added_by"] = $this->login_user->id;
            $data["created_at"] = get_current_utc_time();
        }

        $save_id = $this->Employees_model->ci_save($data, $id);
        if ($save_id) {
            echo json_encode(array("success" => true, "data" => $this->_row_data($save_id), "id" => $save_id, "message" => app_lang("record_saved")));
        } else {
            echo json_encode(array("success" => false, "message" => app_lang("error_occurred")));
        }
    }

    function delete() {
        $this->validate_submitted_data(array(
            "id" => "required|numeric"
        ));

        $id = $this->request->getPost("id");
        if ($this->Employees_model->delete($id)) {
            echo json_encode(array("success" => true, "message" => app_lang("record_deleted")));
        } else {
            echo json_encode(array("success" => false, "message" => app_lang("record_cannot_be_deleted")));
        }
    }

    function list_data() {
        $list_data = $this->Employees_model->get_details()->getResult();
        $result = array();
        foreach ($list_data as $data) {
            $result[] = $this->_make_row($data);
        }
        echo json_encode(array("data" => $result));
    }

    private function _row_data($id) {
        $data = $this->Employees_model->get_details(array("id" => $id))->getRow();
        return $this->_make_row($data);
    }

    private function _make_row($data) {
        $name = anchor(get_uri("employees/view/" . $data->id), trim($data->first_name . " " . $data->last_name), array("class" => "strong"));
        $status = $data->status === "active"
            ? "<span class='badge' style='background:#e8f5f2;color:#0f6b5c;'>" . app_lang("active") . "</span>"
            : "<span class='badge bg-secondary'>" . app_lang("inactive") . "</span>";

        $action = anchor(get_uri("employees/view/" . $data->id), "<i data-feather='eye' class='icon-16'></i>", array("class" => "edit", "title" => app_lang("view")))
            . modal_anchor(get_uri("employees/modal_form"), "<i data-feather='edit' class='icon-16'></i>", array("class" => "edit", "title" => app_lang("assets_edit_employee"), "data-post-id" => $data->id))
            . js_anchor("<i data-feather='x' class='icon-16'></i>", array("title" => app_lang("assets_delete_employee"), "class" => "delete", "data-id" => $data->id, "data-action-url" => get_uri("employees/delete"), "data-action" => "delete-confirmation"));

        return array(
            $data->employee_code ? $data->employee_code : "-",
            $name,
            $data->job_title ? $data->job_title : "-",
            $data->department ? $data->department : "-",
            $data->location_name ? $data->location_name : "-",
            intval($data->assets_count),
            intval($data->open_work_count) . " / " . intval($data->work_count),
            $status,
            $action
        );
    }

    function view($employee_id = 0) {
        validate_numeric_value($employee_id);
        $employee_info = $this->Employees_model->get_details(array("id" => $employee_id))->getRow();
        if (!$employee_info) {
            show_404();
        }

        $view_data["employee_info"] = $employee_info;
        $view_data["assets"] = $this->Assets_model->get_details(array("employee_id" => $employee_id))->getResult();
        $view_data["work_items"] = $this->Employee_work_model->get_details(array("employee_id" => $employee_id))->getResult();

        // Tasks assigned to linked CRM user (IT member), if any
        $view_data["linked_tasks"] = array();
        if ($employee_info->linked_user_id) {
            $Tasks_model = model("App\\Models\\Tasks_model");
            $view_data["linked_tasks"] = $Tasks_model->get_details(array(
                "assigned_to" => $employee_info->linked_user_id,
                "limit" => 50
            ))->getResult();
        }

        return $this->template->rander('Assets_Management\Views\employees\view', $view_data);
    }

    /* printable Asset Declaration Form for an employee */

    function print_declaration($employee_id = 0) {
        validate_numeric_value($employee_id);
        $employee = $this->Employees_model->get_details(array("id" => $employee_id))->getRow();
        if (!$employee) {
            show_404();
        }

        $assets = $this->Assets_model->get_details(array("employee_id" => $employee_id))->getResult();

        // Optional subset: ?ids=1,2,3
        $ids = $this->request->getGet("ids");
        if ($ids) {
            if (is_string($ids)) {
                $ids = explode(",", $ids);
            }
            $ids = array_filter(array_map("intval", (array) $ids));
            if ($ids) {
                $filtered = array();
                foreach ($assets as $asset) {
                    if (in_array(intval($asset->id), $ids, true)) {
                        $filtered[] = $asset;
                    }
                }
                $assets = $filtered;
            }
        }

        $view_data["employee"] = $employee;
        $view_data["assets"] = $assets;
        $view_data["auto_print"] = $this->request->getGet("autoprint") === "1";

        echo $this->template->view('Assets_Management\Views\employees\print_declaration', $view_data);
    }

    function work_modal_form() {
        $this->validate_submitted_data(array(
            "employee_id" => "required|numeric",
            "id" => "numeric"
        ));

        $employee_id = $this->request->getPost("employee_id");
        $id = $this->request->getPost("id");

        $view_data["employee_info"] = $this->Employees_model->get_details(array("id" => $employee_id))->getRow();
        $view_data["model_info"] = $this->Employee_work_model->get_one($id);
        $view_data["user_dropdown"] = array("" => "-") + $this->Users_model->get_dropdown_list(array("first_name", "last_name"), "id", array("deleted" => 0, "user_type" => "staff", "status" => "active"));

        // recent tasks for linking
        $Tasks_model = model("App\\Models\\Tasks_model");
        $tasks = $Tasks_model->get_details(array("limit" => 100))->getResult();
        $tasks_dropdown = array("" => "-");
        foreach ($tasks as $task) {
            $tasks_dropdown[$task->id] = "#" . $task->id . " " . $task->title;
        }
        $view_data["tasks_dropdown"] = $tasks_dropdown;

        $Tickets_model = model("App\\Models\\Tickets_model");
        $tickets = $Tickets_model->get_details(array("limit" => 100))->getResult();
        $tickets_dropdown = array("" => "-");
        foreach ($tickets as $ticket) {
            $tickets_dropdown[$ticket->id] = "#" . $ticket->id . " " . $ticket->title;
        }
        $view_data["tickets_dropdown"] = $tickets_dropdown;

        return $this->template->view('Assets_Management\Views\employees\work_modal_form', $view_data);
    }

    function save_work() {
        $id = $this->request->getPost("id");

        $this->validate_submitted_data(array(
            "employee_id" => "required|numeric",
            "title" => "required"
        ));

        $related_task_id = $this->request->getPost("related_task_id");
        $related_ticket_id = $this->request->getPost("related_ticket_id");
        $work_type = $this->request->getPost("work_type");
        if (!$work_type) {
            if ($related_task_id) {
                $work_type = "task";
            } else if ($related_ticket_id) {
                $work_type = "ticket";
            } else {
                $work_type = "request";
            }
        }

        $data = array(
            "employee_id" => $this->request->getPost("employee_id"),
            "work_type" => $work_type,
            "title" => $this->request->getPost("title"),
            "description" => $this->request->getPost("description"),
            "status" => $this->request->getPost("status") ? $this->request->getPost("status") : "open",
            "related_task_id" => $related_task_id ? $related_task_id : 0,
            "related_ticket_id" => $related_ticket_id ? $related_ticket_id : 0,
            "handled_by" => $this->request->getPost("handled_by") ? $this->request->getPost("handled_by") : $this->login_user->id,
            "work_date" => $this->request->getPost("work_date") ? $this->request->getPost("work_date") : get_current_utc_time()
        );

        if (!$id) {
            $data["added_by"] = $this->login_user->id;
            $data["created_at"] = get_current_utc_time();
        }

        $save_id = $this->Employee_work_model->ci_save($data, $id);
        if ($save_id) {
            echo json_encode(array("success" => true, "id" => $save_id, "message" => app_lang("record_saved")));
        } else {
            echo json_encode(array("success" => false, "message" => app_lang("error_occurred")));
        }
    }

    function delete_work() {
        $this->validate_submitted_data(array(
            "id" => "required|numeric"
        ));

        if ($this->Employee_work_model->delete($this->request->getPost("id"))) {
            echo json_encode(array("success" => true, "message" => app_lang("record_deleted")));
        } else {
            echo json_encode(array("success" => false, "message" => app_lang("record_cannot_be_deleted")));
        }
    }

    function assign_asset_modal_form() {
        $this->validate_submitted_data(array(
            "employee_id" => "required|numeric"
        ));

        $employee_id = $this->request->getPost("employee_id");
        $view_data["employee_info"] = $this->Employees_model->get_details(array("id" => $employee_id))->getRow();

        $assets = $this->Assets_model->get_details()->getResult();
        $assets_dropdown = array("" => "-");
        foreach ($assets as $asset) {
            $label = $asset->asset_code . " — " . $asset->asset_name;
            if ($asset->employee_name) {
                $label .= " [" . $asset->employee_name . "]";
            }
            $assets_dropdown[$asset->id] = $label;
        }
        $view_data["assets_dropdown"] = $assets_dropdown;

        return $this->template->view('Assets_Management\Views\employees\assign_asset_modal_form', $view_data);
    }

    function save_assign_asset() {
        $this->validate_submitted_data(array(
            "employee_id" => "required|numeric",
            "asset_id" => "required|numeric"
        ));

        $employee_id = $this->request->getPost("employee_id");
        $asset_id = $this->request->getPost("asset_id");
        $employee = $this->Employees_model->get_one($employee_id);

        $data = array(
            "employee_id" => $employee_id,
            "department" => "" // person assignment clears department pool
        );

        if ($employee && $employee->location_id) {
            $data["location_id"] = $employee->location_id;
        }
        if ($employee && $employee->linked_user_id) {
            $data["assigned_to"] = $employee->linked_user_id;
        } else {
            $data["assigned_to"] = 0;
        }

        $save_id = $this->Assets_model->ci_save($data, $asset_id);
        if ($save_id) {
            echo json_encode(array("success" => true, "message" => app_lang("assets_assignment_updated")));
        } else {
            echo json_encode(array("success" => false, "message" => app_lang("error_occurred")));
        }
    }
}
