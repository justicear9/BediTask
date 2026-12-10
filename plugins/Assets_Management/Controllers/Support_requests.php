<?php

namespace Assets_Management\Controllers;

use App\Libraries\ReCAPTCHA;

/**
 * Public support request form (no login), rating page.
 */
class Support_requests extends \App\Controllers\App_Controller {

    protected $Employee_work_model;
    protected $Asset_locations_model;
    protected $Assets_model;
    protected $Employees_model;

    function __construct() {
        parent::__construct();
        assets_management_ensure_schema();
        $this->Employee_work_model = new \Assets_Management\Models\Employee_work_model();
        $this->Asset_locations_model = new \Assets_Management\Models\Asset_locations_model();
        $this->Assets_model = new \Assets_Management\Models\Assets_model();
        $this->Employees_model = new \Assets_Management\Models\Employees_model();
    }

    function index() {
        if (get_setting("assets_public_support_form_enabled") === "0") {
            show_404();
        }

        $view_data["topbar"] = false;
        $view_data["left_menu"] = false;
        $view_data["locations_dropdown"] = array("" => "") + $this->Asset_locations_model->get_dropdown_list(array("title"));
        $view_data["form_token"] = bin2hex(random_bytes(16));
        $view_data["form_loaded_at"] = time();
        $view_data["logo_url"] = base_url("assets/images/bedita-pharma-logo.png");
        $view_data["company_name"] = get_setting("app_title") ?: "Bedita Pharmaceuticals";

        $session = \Config\Services::session();
        $session->set("support_form_token", $view_data["form_token"]);
        $session->set("support_form_loaded_at", $view_data["form_loaded_at"]);

        return $this->template->rander("Assets_Management\\Views\\support_requests\\index", $view_data);
    }

    function save() {
        if (get_setting("assets_public_support_form_enabled") === "0") {
            show_404();
        }

        $this->validate_submitted_data(array(
            "issue" => "required",
            "location_id" => "required|numeric",
            "public_name" => "required",
            "public_phone" => "required",
            "severity" => "required"
        ));

        if (!$this->_passes_antibot()) {
            echo json_encode(array("success" => false, "message" => app_lang("assets_support_spam_blocked")));
            return;
        }

        $ReCAPTCHA = new ReCAPTCHA();
        $ReCAPTCHA->validate_recaptcha();

        $location_id = intval($this->request->getPost("location_id"));
        $public_name = trim($this->request->getPost("public_name"));
        $public_email = "";
        $public_phone = trim($this->request->getPost("public_phone"));
        $issue = trim($this->request->getPost("issue"));
        $severity = strtolower(trim($this->request->getPost("severity")));
        $asset_tag = trim($this->request->getPost("asset_tag"));
        $asset_id = intval($this->request->getPost("asset_id"));

        $allowed_severity = array("low", "medium", "high", "urgent");
        if (!in_array($severity, $allowed_severity, true)) {
            $severity = "medium";
        }

        $location = $this->Asset_locations_model->get_one($location_id);
        if (!$location || !$location->id) {
            echo json_encode(array("success" => false, "message" => app_lang("assets_invalid_location")));
            return;
        }

        // Resolve asset by dropdown id or typed tag/code
        if (!$asset_id && $asset_tag) {
            $found = $this->Assets_model->get_one_where(array(
                "asset_code" => $asset_tag,
                "deleted" => 0
            ));
            if ($found && !empty($found->id)) {
                $asset_id = intval($found->id);
            }
        }
        if ($asset_id) {
            $asset = $this->Assets_model->get_one($asset_id);
            if (!$asset || !$asset->id || intval($asset->deleted)) {
                $asset_id = 0;
            }
        }

        // Match employee by phone when possible
        $employee_id = 0;
        $phone_digits = preg_replace('/\D+/', '', $public_phone);
        if ($phone_digits) {
            foreach ($this->Employees_model->get_details()->getResult() as $emp) {
                $emp_phone = preg_replace('/\D+/', '', (string) $emp->phone);
                if ($emp_phone && ($emp_phone === $phone_digits || substr($emp_phone, -9) === substr($phone_digits, -9))) {
                    $employee_id = intval($emp->id);
                    break;
                }
            }
        }

        $now = get_current_utc_time();
        $title = assets_support_title_from_issue($issue);
        $priority_id = assets_support_severity_priority_id($severity);

        $files = "";
        $target_path = get_setting("timeline_file_path");
        if (function_exists("move_files_from_temp_dir_to_permanent_dir")) {
            $files = move_files_from_temp_dir_to_permanent_dir($target_path, "support");
        }

        $meta = array();
        $meta[] = "From: " . $public_name;
        if ($public_phone) {
            $meta[] = "Phone: " . $public_phone;
        }
        $meta[] = "Location: " . $location->title;
        $meta[] = "Severity: " . ucfirst($severity);
        if ($asset_tag) {
            $meta[] = "Asset tag: " . $asset_tag;
        }
        $full_description = implode("\n", $meta) . "\n\n" . $issue;

        $Tasks_model = model("App\\Models\\Tasks_model");
        $Task_status_model = model("App\\Models\\Task_status_model");
        $first_status = $Task_status_model->get_details()->getRow();
        $default_status = $first_status && $first_status->id ? $first_status->id : 1;

        $task_data = array(
            "title" => $title,
            "description" => $full_description,
            "project_id" => 0,
            "milestone_id" => 0,
            "points" => 1,
            "status_id" => $default_status,
            "client_id" => 0,
            "lead_id" => 0,
            "priority_id" => $priority_id,
            "labels" => "",
            "start_date" => $now,
            "deadline" => null,
            "recurring" => 0,
            "repeat_every" => 0,
            "repeat_type" => null,
            "no_of_cycles" => 0,
            "created_date" => $now,
            "context" => "general",
            "sort" => 0,
            "created_by" => 0,
            "employee_id" => $employee_id,
            "asset_id" => $asset_id
        );
        $task_data = clean_data($task_data);
        // Empty string becomes 0000-00-00 and shows as a deadline — force real NULL
        $task_data["deadline"] = null;
        $task_id = $Tasks_model->ci_save($task_data);

        // Attach uploaded media to the task as a comment (same pattern as Tasks::save)
        if ($task_id && $files && $files !== "a:0:{}") {
            try {
                $Project_comments_model = model("App\\Models\\Project_comments_model");
                $comment_data = array(
                    "created_by" => 0,
                    "created_at" => $now,
                    "project_id" => 0,
                    "task_id" => $task_id,
                    "description" => "Photo / video from support request"
                );
                $comment_data = clean_data($comment_data);
                $comment_data["files"] = $files; // keep serialized file data intact
                $Project_comments_model->save_comment($comment_data);
            } catch (\Throwable $e) {
                log_message("error", "support_requests/save attach files: " . $e->getMessage());
            }
        }

        $rating_token = substr(bin2hex(random_bytes(8)), 0, 10); // short public rate code
        $work_data = array(
            "employee_id" => $employee_id,
            "asset_id" => $asset_id,
            "location_id" => $location_id,
            "public_name" => $public_name,
            "public_email" => $public_email,
            "public_phone" => $public_phone,
            "work_type" => "request",
            "title" => $title,
            "description" => $issue,
            "severity" => $severity,
            "files" => $files ? $files : null,
            "status" => "open",
            "related_task_id" => $task_id ? $task_id : 0,
            "related_ticket_id" => 0,
            "handled_by" => 0,
            "work_date" => $now,
            "added_by" => 0,
            "created_at" => $now,
            "rating_token" => $rating_token,
            "sms_received_sent" => 0,
            "sms_closed_sent" => 0
        );
        $work_data = clean_data($work_data);
        if ($files) {
            $work_data["files"] = $files;
        }
        $work_id = $this->Employee_work_model->ci_save($work_data);

        if ($work_id) {
            $session = \Config\Services::session();
            $session->remove("support_form_token");
            $session->remove("support_form_loaded_at");
            $this->_bump_rate_limit();

            // Respond first so the form never hangs on slow/failing mail/SMS
            echo json_encode(array(
                "success" => true,
                "message" => app_lang("assets_support_request_submitted")
            ));

            if (function_exists("fastcgi_finish_request")) {
                @fastcgi_finish_request();
            } else {
                ignore_user_abort(true);
                if (ob_get_level() > 0) {
                    @ob_end_flush();
                }
                @flush();
            }

            // Side effects after the browser already got success
            try {
                $work = $this->Employee_work_model->get_one($work_id);
                assets_support_notify_admins_email($work, $task_id);

                if ($public_phone) {
                    $first = explode(" ", $public_name)[0];
                    $ref = $task_id ? $task_id : $work_id;
                    $sms = "Hi $first, We've received your support request. A support specialist will reach out shortly to help. Ref #$ref";
                    if (assets_support_send_sms($public_phone, $sms)) {
                        $sms_flag = array("sms_received_sent" => 1);
                        $this->Employee_work_model->ci_save($sms_flag, $work_id);
                    }
                }
            } catch (\Throwable $e) {
                log_message("error", "support_requests/save notify: " . $e->getMessage());
            }
            return;
        }

        echo json_encode(array("success" => false, "message" => app_lang("error_occurred")));
    }

    function assets_for_location() {
        $location_id = intval($this->request->getGet("location_id"));
        $list = array(array("id" => "", "text" => "— Optional —"));
        if ($location_id) {
            foreach ($this->Assets_model->get_details(array("location_id" => $location_id))->getResult() as $asset) {
                $list[] = array(
                    "id" => $asset->id,
                    "text" => $asset->asset_code . " — " . $asset->asset_name
                );
            }
        }
        echo json_encode($list);
    }

    function rate($token = "") {
        $token = preg_replace('/[^a-zA-Z0-9]/', '', (string) $token);
        if (!$token) {
            show_404();
        }

        $work = $this->Employee_work_model->get_details(array("rating_token" => $token))->getRow();
        if (!$work || !$work->id) {
            show_404();
        }

        $view_data["topbar"] = false;
        $view_data["left_menu"] = false;
        $view_data["work"] = $work;
        $view_data["logo_url"] = base_url("assets/images/bedita-pharma-logo.png");
        $view_data["already_rated"] = intval($work->rating) > 0;

        return $this->template->rander("Assets_Management\\Views\\support_requests\\rate", $view_data);
    }

    function save_rating() {
        $this->validate_submitted_data(array(
            "token" => "required",
            "rating" => "required|numeric"
        ));

        $token = preg_replace('/[^a-zA-Z0-9]/', '', (string) $this->request->getPost("token"));
        $rating = intval($this->request->getPost("rating"));
        $comment = trim($this->request->getPost("rating_comment"));

        if ($rating < 1 || $rating > 5) {
            echo json_encode(array("success" => false, "message" => app_lang("error_occurred")));
            return;
        }

        $work = $this->Employee_work_model->get_details(array("rating_token" => $token))->getRow();
        if (!$work || !$work->id) {
            echo json_encode(array("success" => false, "message" => app_lang("error_occurred")));
            return;
        }

        if (intval($work->rating) > 0) {
            echo json_encode(array("success" => true, "message" => app_lang("assets_rating_already_submitted")));
            return;
        }

        $rating_data = array(
            "rating" => $rating,
            "rating_comment" => $comment,
            "rated_at" => get_current_utc_time()
        );
        $save = $this->Employee_work_model->ci_save($rating_data, $work->id);

        if ($save) {
            echo json_encode(array("success" => true, "message" => app_lang("assets_rating_thanks")));
            return;
        }

        echo json_encode(array("success" => false, "message" => app_lang("error_occurred")));
    }

    private function _passes_antibot() {
        $honeypot = trim((string) $this->request->getPost("company_website"));
        if ($honeypot !== "") {
            return false;
        }

        $session = \Config\Services::session();
        $token = $this->request->getPost("form_token");
        $expected = $session->get("support_form_token");
        if (!$token || !$expected || !hash_equals((string) $expected, (string) $token)) {
            return false;
        }

        $loaded_at = intval($session->get("support_form_loaded_at"));
        if (!$loaded_at || (time() - $loaded_at) < 3) {
            return false;
        }

        if ($this->_is_rate_limited()) {
            return false;
        }

        return true;
    }

    private function _rate_limit_key() {
        $ip = $this->request->getIPAddress() ?: "unknown";
        return "support_req_rl_" . md5($ip);
    }

    private function _is_rate_limited() {
        $cache = \Config\Services::cache();
        return intval($cache->get($this->_rate_limit_key())) >= 8;
    }

    private function _bump_rate_limit() {
        $cache = \Config\Services::cache();
        $key = $this->_rate_limit_key();
        $cache->save($key, intval($cache->get($key)) + 1, 3600);
    }
}
