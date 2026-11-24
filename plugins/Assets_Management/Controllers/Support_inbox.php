<?php

namespace Assets_Management\Controllers;

/**
 * Staff inbox for public support requests.
 */
class Support_inbox extends \App\Controllers\Security_Controller {

    protected $Employee_work_model;

    function __construct() {
        parent::__construct();
        $this->access_only_admin_or_settings_admin();
        assets_management_ensure_schema();
        $this->Employee_work_model = new \Assets_Management\Models\Employee_work_model();
    }

    function index() {
        $view_data["public_form_url"] = get_uri("support_requests");
        $rated = $this->Employee_work_model->get_details(array("public_only" => true))->getResult();
        $sum = 0;
        $count = 0;
        foreach ($rated as $row) {
            if (intval($row->rating) > 0) {
                $sum += intval($row->rating);
                $count++;
            }
        }
        $view_data["rating_count"] = $count;
        $view_data["rating_avg"] = $count ? round($sum / $count, 1) : 0;
        return $this->template->rander("Assets_Management\\Views\\support_requests\\inbox", $view_data);
    }

    function list_data() {
        $list = $this->Employee_work_model->get_details(array("public_only" => true))->getResult();
        $result = array();
        foreach ($list as $row) {
            $result[] = $this->_make_row($row);
        }
        echo json_encode(array("data" => $result));
    }

    private function _fluent_rating_html($rating, $comment = "") {
        $rating = intval($rating);
        if ($rating < 1) {
            return "<span class='text-off'>—</span>";
        }

        $fluent_base = "https://cdn.jsdelivr.net/gh/microsoft/fluentui-emoji@main/assets";
        $map = array(
            1 => array("Crying face", "crying_face_3d.png", "Terrible"),
            2 => array("Disappointed face", "disappointed_face_3d.png", "Bad"),
            3 => array("Neutral face", "neutral_face_3d.png", "Okay"),
            4 => array("Smiling face", "smiling_face_3d.png", "Good"),
            5 => array("Grinning face with smiling eyes", "grinning_face_with_smiling_eyes_3d.png", "Awesome"),
        );
        $item = get_array_value($map, $rating);
        if (!$item) {
            return $rating . "/5";
        }
        $src = $fluent_base . "/" . rawurlencode($item[0]) . "/3D/" . $item[1];
        $html = "<div class='d-flex align-items-center'>"
            . "<img src='" . $src . "' alt='" . $item[2] . "' style='width:28px;height:28px;object-fit:contain;margin-right:6px;' />"
            . "<span class='strong'>" . $item[2] . "</span>"
            . "</div>";
        if ($comment) {
            if (strlen($comment) > 80) {
                $comment = substr($comment, 0, 77) . "…";
            }
            $html .= "<div class='text-off mt5'>" . htmlspecialchars($comment) . "</div>";
        }
        return $html;
    }

    private function _files_html($serialized) {
        if (!$serialized) {
            return "<span class='text-off'>—</span>";
        }
        $files = @unserialize($serialized);
        if (!is_array($files) || !count($files)) {
            return "<span class='text-off'>—</span>";
        }
        $path = get_setting("timeline_file_path");
        $links = array();
        foreach ($files as $file) {
            $name = get_array_value($file, "file_name");
            if (!$name) {
                continue;
            }
            $url = get_source_url_of_file($file, $path);
            $label = $name;
            if (strpos($label, "support_") === 0) {
                $label = preg_replace('/^support_[a-z0-9]+-/', '', $label);
            }
            if (strlen($label) > 28) {
                $label = substr($label, 0, 25) . "…";
            }
            $links[] = anchor($url, "<i data-feather='paperclip' class='icon-14'></i> " . htmlspecialchars($label), array("target" => "_blank", "class" => "mr10"));
        }
        return $links ? implode("<br>", $links) : "<span class='text-off'>—</span>";
    }

    private function _make_row($data) {
        $title = $data->title;
        if ($data->related_task_id) {
            $title = anchor(get_uri("tasks/view/" . $data->related_task_id), $data->title, array("class" => "strong"));
        }

        $status_labels = array(
            "open" => app_lang("assets_work_status_open"),
            "in_progress" => app_lang("assets_work_status_in_progress"),
            "done" => app_lang("assets_work_status_done")
        );
        $status = get_array_value($status_labels, $data->status) ?: $data->status;

        $who = $data->public_name ? $data->public_name : ($data->employee_name ?: "-");
        if ($data->public_phone) {
            $who .= "<br><span class='text-off'>" . $data->public_phone . "</span>";
        }

        $severity = ucfirst($data->severity ?: "medium");
        $severity_colors = array(
            "Low" => "#aab7b7",
            "Medium" => "#e18a00",
            "High" => "#ad159e",
            "Urgent" => "#e74c3c"
        );
        $sev_color = get_array_value($severity_colors, $severity) ?: "#e18a00";
        $severity_badge = "<span class='badge' style='background:" . $sev_color . ";'>" . $severity . "</span>";

        return array(
            $data->related_task_id ? $data->related_task_id : $data->id,
            $title,
            $who,
            $data->location_name ? $data->location_name : "-",
            $data->asset_label ? $data->asset_label : "-",
            $severity_badge,
            $status,
            $this->_fluent_rating_html($data->rating, $data->rating_comment),
            $this->_files_html($data->files),
            $data->work_date ? format_to_datetime($data->work_date) : "-",
            $data->related_task_id
                ? anchor(get_uri("tasks/view/" . $data->related_task_id), "#" . $data->related_task_id)
                : "-"
        );
    }
}
