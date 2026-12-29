<?php

if (!function_exists("assets_management_ensure_schema")) {

    /**
     * Ensure optional columns/tables exist for assignment/tag/employee features.
     */
    function assets_management_ensure_schema() {
        // Skip after successful migrate — avoids mysqli "commands out of sync" on every request
        if (get_setting("assets_management_schema_v10") === "1") {
            return;
        }

        if (get_setting("assets_management_schema_v9") === "1") {
            try {
                assets_management_seed_extra_locations();
                $Settings_model = model("App\\Models\\Settings_model");
                $Settings_model->save_setting("assets_management_schema_v10", "1");
            } catch (\Throwable $e) {
                log_message("error", "assets_management_ensure_schema v10: " . $e->getMessage());
            }
            return;
        }

        // v8 already applied — add department assignment column
        if (get_setting("assets_management_schema_v8") === "1") {
            try {
                $db = db_connect("default");
                $assets_table = $db->prefixTable("assets");
                $dept_cols = $db->query("SHOW COLUMNS FROM `$assets_table` LIKE 'department'")->getResult();
                if (!$dept_cols) {
                    $db->query("ALTER TABLE `$assets_table` ADD `department` VARCHAR(150) NULL AFTER `employee_id`");
                }
                $Settings_model = model("App\\Models\\Settings_model");
                $Settings_model->save_setting("assets_management_schema_v9", "1");
            } catch (\Throwable $e) {
                log_message("error", "assets_management_ensure_schema v9: " . $e->getMessage());
            }
            return;
        }

        // v7 already applied — only run the v8 menu patch
        if (get_setting("assets_management_schema_v7") === "1") {
            try {
                assets_management_ensure_support_inbox_menu();
                $Settings_model = model("App\\Models\\Settings_model");
                $Settings_model->save_setting("assets_management_schema_v8", "1");
                // continue into v9 on next request
            } catch (\Throwable $e) {
                log_message("error", "assets_management_ensure_schema v8: " . $e->getMessage());
            }
            return;
        }

        try {
            $db = db_connect("default");
            $prefix = $db->getPrefix();
            $assets_table = $db->prefixTable("assets");
            $locations_table = $db->prefixTable("asset_locations");
            $tasks_table = $db->prefixTable("tasks");
            $Settings_model = model("App\\Models\\Settings_model");

            $assigned_cols = $db->query("SHOW COLUMNS FROM `$assets_table` LIKE 'assigned_to'")->getResult();
            if (!$assigned_cols) {
                $db->query("ALTER TABLE `$assets_table` ADD `assigned_to` INT(11) NOT NULL DEFAULT 0 AFTER `location_id`");
            }

            $employee_cols = $db->query("SHOW COLUMNS FROM `$assets_table` LIKE 'employee_id'")->getResult();
            if (!$employee_cols) {
                $db->query("ALTER TABLE `$assets_table` ADD `employee_id` INT(11) NOT NULL DEFAULT 0 AFTER `assigned_to`");
            }

            $short_cols = $db->query("SHOW COLUMNS FROM `$locations_table` LIKE 'short_code'")->getResult();
            if (!$short_cols) {
                $db->query("ALTER TABLE `$locations_table` ADD `short_code` VARCHAR(3) NULL AFTER `title`");
            }

            // Optional purchase/finance fields — allow blank values on save
            $purchase_col = $db->query("SHOW COLUMNS FROM `$assets_table` LIKE 'purchase_date'")->getRow();
            if ($purchase_col && strtoupper($purchase_col->Null) === "NO") {
                $db->query("ALTER TABLE `$assets_table` MODIFY `purchase_date` DATE NULL DEFAULT NULL");
            }
            $warranty_col = $db->query("SHOW COLUMNS FROM `$assets_table` LIKE 'warranty_period'")->getRow();
            if ($warranty_col && strtoupper($warranty_col->Null) === "NO") {
                $db->query("ALTER TABLE `$assets_table` MODIFY `warranty_period` INT(11) NULL DEFAULT 0");
            }
            $unit_price_col = $db->query("SHOW COLUMNS FROM `$assets_table` LIKE 'unit_price'")->getRow();
            if ($unit_price_col && strtoupper($unit_price_col->Null) === "NO") {
                $db->query("ALTER TABLE `$assets_table` MODIFY `unit_price` DOUBLE NULL DEFAULT 0");
            }
            $depreciation_col = $db->query("SHOW COLUMNS FROM `$assets_table` LIKE 'depreciation'")->getRow();
            if ($depreciation_col && strtoupper($depreciation_col->Null) === "NO") {
                $db->query("ALTER TABLE `$assets_table` MODIFY `depreciation` INT(11) NULL DEFAULT 0");
            }

            // Seed known location short codes (BPL-XXX-###)
            $seed_map = array(
                "Asylum Down" => "ASD",
                "Okaishie" => "OKA",
                "Ashiaman" => "ASH",
                "Kasoa" => "KAS",
                "Dzorwulu" => "DZO",
                "Shiashe" => "SHI",
                "Powerland" => "POW",
                "Westlands" => "WES",
                "Kumasi" => "KUM",
                "Tamale" => "TAM",
                "Sunyani" => "SUN",
                "Takoradi" => "TAK",
                "Head Office" => "HOF",
            );
            foreach ($seed_map as $title => $code) {
                $safe_title = $db->escapeString($title);
                $safe_code = $db->escapeString($code);
                $db->query("UPDATE `$locations_table`
                    SET short_code='$safe_code'
                    WHERE deleted=0 AND title='$safe_title' AND (short_code IS NULL OR short_code='')");
            }

            $employees_table = $prefix . "employees";
            $employees_exists = $db->query("SHOW TABLES LIKE " . $db->escape($employees_table))->getResult();
            if (!$employees_exists) {
                $db->query("CREATE TABLE `$employees_table` (
                    `id` INT(11) NOT NULL AUTO_INCREMENT,
                    `employee_code` VARCHAR(50) NULL,
                    `first_name` VARCHAR(100) NOT NULL,
                    `last_name` VARCHAR(100) NOT NULL,
                    `email` VARCHAR(150) NULL,
                    `phone` VARCHAR(50) NULL,
                    `job_title` VARCHAR(150) NULL,
                    `department` VARCHAR(150) NULL,
                    `location_id` INT(11) NOT NULL DEFAULT 0,
                    `linked_user_id` INT(11) NOT NULL DEFAULT 0,
                    `notes` MEDIUMTEXT NULL,
                    `status` VARCHAR(20) NOT NULL DEFAULT 'active',
                    `added_by` INT(11) NOT NULL DEFAULT 0,
                    `created_at` DATETIME NULL,
                    `deleted` TINYINT(1) NOT NULL DEFAULT 0,
                    PRIMARY KEY (`id`)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci");
            }

            $work_table = $prefix . "employee_work";
            $work_exists = $db->query("SHOW TABLES LIKE " . $db->escape($work_table))->getResult();
            if (!$work_exists) {
                $db->query("CREATE TABLE `$work_table` (
                    `id` INT(11) NOT NULL AUTO_INCREMENT,
                    `employee_id` INT(11) NOT NULL,
                    `work_type` VARCHAR(20) NOT NULL DEFAULT 'request',
                    `title` VARCHAR(255) NOT NULL,
                    `description` MEDIUMTEXT NULL,
                    `status` VARCHAR(30) NOT NULL DEFAULT 'open',
                    `related_task_id` INT(11) NOT NULL DEFAULT 0,
                    `related_ticket_id` INT(11) NOT NULL DEFAULT 0,
                    `handled_by` INT(11) NOT NULL DEFAULT 0,
                    `work_date` DATETIME NULL,
                    `added_by` INT(11) NOT NULL DEFAULT 0,
                    `created_at` DATETIME NULL,
                    `deleted` TINYINT(1) NOT NULL DEFAULT 0,
                    PRIMARY KEY (`id`),
                    KEY `employee_id` (`employee_id`)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci");
            }

            // Link tasks ↔ employees/assets
            $task_employee_cols = $db->query("SHOW COLUMNS FROM `$tasks_table` LIKE 'employee_id'")->getResult();
            if (!$task_employee_cols) {
                $db->query("ALTER TABLE `$tasks_table` ADD `employee_id` INT(11) NOT NULL DEFAULT 0");
            }
            $task_asset_cols = $db->query("SHOW COLUMNS FROM `$tasks_table` LIKE 'asset_id'")->getResult();
            if (!$task_asset_cols) {
                $db->query("ALTER TABLE `$tasks_table` ADD `asset_id` INT(11) NOT NULL DEFAULT 0");
            }

            $work_table_name = $prefix . "employee_work";
            $work_asset_cols = $db->query("SHOW COLUMNS FROM `$work_table_name` LIKE 'asset_id'")->getResult();
            if (!$work_asset_cols) {
                $db->query("ALTER TABLE `$work_table_name` ADD `asset_id` INT(11) NOT NULL DEFAULT 0 AFTER `employee_id`");
            }
            $work_location_cols = $db->query("SHOW COLUMNS FROM `$work_table_name` LIKE 'location_id'")->getResult();
            if (!$work_location_cols) {
                $db->query("ALTER TABLE `$work_table_name` ADD `location_id` INT(11) NOT NULL DEFAULT 0 AFTER `asset_id`");
            }
            $work_public_cols = $db->query("SHOW COLUMNS FROM `$work_table_name` LIKE 'public_name'")->getResult();
            if (!$work_public_cols) {
                $db->query("ALTER TABLE `$work_table_name` ADD `public_name` VARCHAR(150) NULL AFTER `location_id`");
                $db->query("ALTER TABLE `$work_table_name` ADD `public_email` VARCHAR(150) NULL AFTER `public_name`");
                $db->query("ALTER TABLE `$work_table_name` ADD `public_phone` VARCHAR(50) NULL AFTER `public_email`");
            }

            if (get_setting("assets_public_support_form_enabled") === null || get_setting("assets_public_support_form_enabled") === "") {
                $Settings_model->save_setting("assets_public_support_form_enabled", "1");
            }

            // Support request extras: severity, files, rating, SMS flags
            $support_cols = array(
                "severity" => "VARCHAR(20) NOT NULL DEFAULT 'medium'",
                "files" => "TEXT NULL",
                "rating" => "TINYINT(1) NOT NULL DEFAULT 0",
                "rating_comment" => "TEXT NULL",
                "rating_token" => "VARCHAR(64) NULL",
                "rated_at" => "DATETIME NULL",
                "sms_received_sent" => "TINYINT(1) NOT NULL DEFAULT 0",
                "sms_closed_sent" => "TINYINT(1) NOT NULL DEFAULT 0"
            );
            foreach ($support_cols as $col => $definition) {
                $exists = $db->query("SHOW COLUMNS FROM `$work_table_name` LIKE " . $db->escape($col))->getResult();
                if (!$exists) {
                    $db->query("ALTER TABLE `$work_table_name` ADD `$col` $definition");
                }
            }

            $dept_cols = $db->query("SHOW COLUMNS FROM `$assets_table` LIKE 'department'")->getResult();
            if (!$dept_cols) {
                $db->query("ALTER TABLE `$assets_table` ADD `department` VARCHAR(150) NULL AFTER `employee_id`");
            }

            assets_management_ensure_support_inbox_menu();

            assets_management_seed_extra_locations();

            $Settings_model->save_setting("assets_management_schema_v10", "1");
            $Settings_model->save_setting("assets_management_schema_v9", "1");
            $Settings_model->save_setting("assets_management_schema_v8", "1");
            $Settings_model->save_setting("assets_management_schema_v7", "1");
            $Settings_model->save_setting("assets_management_schema_v6", "1");
            $Settings_model->save_setting("assets_management_schema_v5", "1");
            $Settings_model->save_setting("assets_management_schema_v4", "1");
            $Settings_model->save_setting("assets_management_schema_v3", "1");
            $Settings_model->save_setting("assets_management_schema_v2", "1");
        } catch (\Throwable $e) {
            log_message("error", "assets_management_ensure_schema: " . $e->getMessage());
        }
    }
}

if (!function_exists("assets_management_seed_extra_locations")) {
    function assets_management_seed_extra_locations() {
        $db = db_connect("default");
        $locations_table = $db->prefixTable("asset_locations");
        $branches = array(
            "Kokomlemle" => "KOK",
            "Kaneshie" => "KAN",
            "Comm 18" => "C18",
            "Newtown" => "NEW",
        );

        foreach ($branches as $title => $code) {
            $exists = $db->query(
                "SELECT id FROM `$locations_table` WHERE deleted=0 AND LOWER(TRIM(title))=? LIMIT 1",
                array(strtolower($title))
            )->getRow();
            if (!$exists) {
                $db->table("asset_locations")->insert(array(
                    "title" => $title,
                    "short_code" => $code,
                    "deleted" => 0
                ));
            }
        }
    }
}

if (!function_exists("assets_management_assignee_label")) {
    /**
     * HTML label for who/what an asset is assigned to (employee, user, or department).
     */
    function assets_management_assignee_label($data, $linked = true) {
        if (!empty($data->employee_name)) {
            if ($linked && !empty($data->employee_id)) {
                return anchor(get_uri("employees/view/" . $data->employee_id), $data->employee_name);
            }
            return $data->employee_name;
        }
        if (!empty($data->department)) {
            $icon = "<i data-feather='briefcase' class='icon-14'></i> ";
            return $icon . htmlspecialchars($data->department);
        }
        if (!empty($data->assigned_to_name)) {
            if ($linked && !empty($data->assigned_to) && function_exists("get_team_member_profile_link")) {
                return get_team_member_profile_link($data->assigned_to, $data->assigned_to_name);
            }
            return $data->assigned_to_name;
        }
        return "<span class='text-off'>" . app_lang("assets_unassigned") . "</span>";
    }
}

if (!function_exists("assets_management_ensure_support_inbox_menu")) {
    /**
     * Custom left menus freeze plugin items out — inject Support inbox so admins can open it.
     */
    function assets_management_ensure_support_inbox_menu() {
        $db = db_connect("default");
        $settings_table = $db->prefixTable("settings");
        $Settings_model = model("App\\Models\\Settings_model");

        $rows = $db->query("SELECT setting_name, setting_value FROM `$settings_table`
            WHERE deleted=0 AND (setting_name='default_left_menu' OR setting_name LIKE 'user\\_%\\_left_menu')")->getResult();

        foreach ($rows as $row) {
            $menu = @unserialize($row->setting_value);
            if (!is_array($menu) || !count($menu)) {
                continue;
            }

            $names = array();
            foreach ($menu as $item) {
                if (is_array($item) && isset($item["name"])) {
                    $names[] = $item["name"];
                }
            }

            if (in_array("assets_support_inbox", $names)) {
                continue;
            }

            $updated = array();
            $inserted_top = false;
            $inserted_sub = false;

            foreach ($menu as $item) {
                $updated[] = $item;
                $name = is_array($item) ? get_array_value($item, "name") : "";

                // Top-level entry right after Tasks
                if (!$inserted_top && $name === "tasks") {
                    $updated[] = array("name" => "assets_support_inbox");
                    $inserted_top = true;
                }

                // Also under Assets submenu
                if (!$inserted_sub && ($name === "assets_employees" || $name === "assets_management")) {
                    $updated[] = array("name" => "assets_support_inbox", "is_sub_menu" => "1");
                    $inserted_sub = true;
                }
            }

            if (!$inserted_top) {
                array_unshift($updated, array("name" => "assets_support_inbox"));
            }

            $Settings_model->save_setting($row->setting_name, serialize($updated));
        }
    }
}

if (!function_exists("assets_support_title_from_issue")) {
    function assets_support_title_from_issue($issue) {
        $issue = trim(preg_replace('/\s+/', ' ', strip_tags((string) $issue)));
        if ($issue === "") {
            return "Support request";
        }
        if (function_exists("mb_substr")) {
            $title = mb_substr($issue, 0, 80);
            if (mb_strlen($issue) > 80) {
                $title .= "…";
            }
        } else {
            $title = substr($issue, 0, 80);
            if (strlen($issue) > 80) {
                $title .= "…";
            }
        }
        return $title;
    }
}

if (!function_exists("assets_support_severity_priority_id")) {
    function assets_support_severity_priority_id($severity) {
        $map = array(
            "low" => "Minor",
            "medium" => "Major",
            "high" => "Critical",
            "urgent" => "Blocker"
        );
        $want = get_array_value($map, $severity) ?: "Major";
        $Task_priority_model = model("App\\Models\\Task_priority_model");
        foreach ($Task_priority_model->get_details()->getResult() as $row) {
            if (stripos(trim($row->title), $want) === 0) {
                return intval($row->id);
            }
        }
        return 0;
    }
}

if (!function_exists("assets_support_normalize_phone")) {
    function assets_support_normalize_phone($phone) {
        $phone = preg_replace('/[^\d+]/', '', (string) $phone);
        if ($phone === "") {
            return "";
        }
        // Ghana local 0XXXXXXXXX → 233XXXXXXXXX
        if (preg_match('/^0(\d{9})$/', $phone, $m)) {
            return "233" . $m[1];
        }
        if (strpos($phone, "+") === 0) {
            return substr($phone, 1);
        }
        return $phone;
    }
}

if (!function_exists("assets_support_send_sms")) {
    /**
     * Send SMS via configured provider (default: SMSONLINEGH).
     * Returns true on success, false if skipped/failed.
     */
    function assets_support_send_sms($phone, $message) {
        $phone = assets_support_normalize_phone($phone);
        $message = trim((string) $message);
        if (!$phone || !$message) {
            return false;
        }

        $provider = get_setting("assets_sms_provider") ?: "smsonlinegh";
        $api_key = get_setting("assets_sms_api_key");
        $sender = get_setting("assets_sms_sender_id") ?: "BeditaIT";

        if (!$api_key) {
            log_message("error", "assets_support_send_sms: SMS API key not configured");
            return false;
        }

        try {
            // SMSONLINEGH — https://api.smsonlinegh.com/v5/message/sms/send
            if ($provider === "smsonlinegh" || $provider === "") {
                $payload = json_encode(array(
                    "text" => $message,
                    "type" => 0,
                    "sender" => $sender,
                    "destinations" => array($phone)
                ));
                $context = stream_context_create(array(
                    "http" => array(
                        "method" => "POST",
                        "header" => "Content-Type: application/json\r\nAccept: application/json\r\nAuthorization: key $api_key\r\n",
                        "content" => $payload,
                        "timeout" => 20,
                        "ignore_errors" => true
                    )
                ));
                $response = @file_get_contents("https://api.smsonlinegh.com/v5/message/sms/send", false, $context);
                if ($response === false) {
                    log_message("error", "assets_support_send_sms: SMSONLINEGH empty response");
                    return false;
                }
                $json = json_decode($response, true);
                // handshake.id 0 / label HSHK_OK means accepted
                if (isset($json["handshake"]["id"]) && intval($json["handshake"]["id"]) === 0) {
                    return true;
                }
                if (!empty($json["handshake"]["label"]) && strtoupper((string) $json["handshake"]["label"]) === "HSHK_OK") {
                    return true;
                }
                log_message("error", "assets_support_send_sms: SMSONLINEGH " . $response);
                return false;
            }

            if ($provider === "hubtel") {
                $client_id = get_setting("assets_sms_client_id");
                $client_secret = $api_key;
                if (!$client_id) {
                    return false;
                }
                $url = "https://smsc.hubtel.com/v1/messages/send?" . http_build_query(array(
                    "From" => $sender,
                    "To" => $phone,
                    "Content" => $message,
                    "ClientId" => $client_id,
                    "ClientSecret" => $client_secret
                ));
                $response = @file_get_contents($url);
                return $response !== false;
            }

            if ($provider === "twilio") {
                $sid = get_setting("assets_sms_account_sid");
                $from = get_setting("assets_sms_from_number");
                if (!$sid || !$from) {
                    return false;
                }
                $auth = base64_encode($sid . ":" . $api_key);
                $context = stream_context_create(array(
                    "http" => array(
                        "method" => "POST",
                        "header" => "Authorization: Basic $auth\r\nContent-Type: application/x-www-form-urlencoded\r\n",
                        "content" => http_build_query(array(
                            "To" => "+" . ltrim($phone, "+"),
                            "From" => $from,
                            "Body" => $message
                        )),
                        "timeout" => 20
                    )
                ));
                $response = @file_get_contents("https://api.twilio.com/2010-04-01/Accounts/$sid/Messages.json", false, $context);
                return $response !== false;
            }

            if ($provider === "arkesel") {
                $payload = json_encode(array(
                    "sender" => $sender,
                    "message" => $message,
                    "recipients" => array($phone)
                ));
                $context = stream_context_create(array(
                    "http" => array(
                        "method" => "POST",
                        "header" => "Content-Type: application/json\r\napi-key: $api_key\r\n",
                        "content" => $payload,
                        "timeout" => 20
                    )
                ));
                $response = @file_get_contents("https://sms.arkesel.com/api/v2/sms/send", false, $context);
                if ($response === false) {
                    return false;
                }
                $json = json_decode($response, true);
                return !empty($json["status"]) && strtolower((string) $json["status"]) === "success";
            }

            log_message("error", "assets_support_send_sms: unknown provider $provider");
            return false;
        } catch (\Throwable $e) {
            log_message("error", "assets_support_send_sms: " . $e->getMessage());
            return false;
        }
    }
}

if (!function_exists("assets_support_send_mail_fallback")) {
    /**
     * Direct PHP mail() fallback when SMTP auth fails on the host.
     */
    function assets_support_send_mail_fallback($to, $subject, $html_body) {
        $from = get_setting("email_sent_from_address") ?: "support@beditapharma.com";
        $from_name = get_setting("email_sent_from_name") ?: "Bedita IT Department";
        $headers = "From: " . $from_name . " <" . $from . ">\r\n"
            . "Reply-To: " . $from . "\r\n"
            . "MIME-Version: 1.0\r\n"
            . "Content-Type: text/html; charset=UTF-8\r\n"
            . "X-Mailer: BediTask\r\n";
        return @mail($to, $subject, $html_body, $headers);
    }
}

if (!function_exists("assets_support_notify_admins_email")) {
    /**
     * Email + in-app notification to every active admin.
     * (Keeps old function name for callers.)
     */
    function assets_support_notify_admins_email($work, $task_id = 0) {
        $Users_model = model("App\\Models\\Users_model");
        $admins = $Users_model->get_all_where(array(
            "deleted" => 0,
            "user_type" => "staff",
            "is_admin" => 1,
            "status" => "active"
        ))->getResult();

        if (!$admins) {
            log_message("error", "assets_support_notify_admins_email: no active admins found");
            return;
        }

        $location_title = "";
        if (!empty($work->location_id)) {
            try {
                $Asset_locations_model = new \Assets_Management\Models\Asset_locations_model();
                $location = $Asset_locations_model->get_one($work->location_id);
                if ($location && !empty($location->title)) {
                    $location_title = $location->title;
                }
            } catch (\Throwable $e) {
                // ignore
            }
        }

        $ref = $task_id ? $task_id : (isset($work->id) ? $work->id : "");
        $subject = "New support request" . ($ref ? " #$ref" : "") . ": " . $work->title;
        $inbox_url = get_uri("support_inbox");
        $task_url = $task_id ? get_uri("tasks/view/" . $task_id) : $inbox_url;
        $body = "<div style='font-family:Arial,sans-serif;font-size:14px;color:#1a1c1e;line-height:1.5;'>"
            . "<p>A new support request was submitted.</p>"
            . "<p><strong>" . htmlspecialchars($work->title) . "</strong></p>"
            . "<p>" . nl2br(htmlspecialchars((string) $work->description)) . "</p>"
            . "<table cellpadding='4' cellspacing='0' style='border-collapse:collapse;'>"
            . "<tr><td><strong>From</strong></td><td>" . htmlspecialchars($work->public_name) . "</td></tr>"
            . "<tr><td><strong>Phone</strong></td><td>" . htmlspecialchars((string) $work->public_phone) . "</td></tr>"
            . ($location_title ? "<tr><td><strong>Location</strong></td><td>" . htmlspecialchars($location_title) . "</td></tr>" : "")
            . "<tr><td><strong>Severity</strong></td><td>" . htmlspecialchars(ucfirst((string) $work->severity)) . "</td></tr>"
            . ($ref ? "<tr><td><strong>Ref</strong></td><td>#" . htmlspecialchars((string) $ref) . "</td></tr>" : "")
            . "</table>"
            . "<p style='margin-top:18px;'>"
            . "<a href=\"" . $task_url . "\" style='display:inline-block;padding:10px 14px;background:#9b1c1c;color:#fff;text-decoration:none;border-radius:8px;'>Open task</a> "
            . "&nbsp; <a href=\"" . $inbox_url . "\">Support inbox</a>"
            . "</p></div>";

        $admin_ids = array();
        foreach ($admins as $admin) {
            $admin_ids[] = intval($admin->id);
            if (!$admin->email) {
                continue;
            }
            $sent = false;
            $protocol = get_setting("email_protocol");
            // Prefer PHP mail when SMTP is misconfigured — avoids multi-second AUTH failures per admin
            if ($protocol === "mail" || $protocol === "" || $protocol === "sendmail") {
                $sent = assets_support_send_mail_fallback($admin->email, $subject, $body);
            } else {
                try {
                    $sent = send_app_mail($admin->email, $subject, $body);
                } catch (\Throwable $e) {
                    log_message("error", "assets_support_notify_admins_email mail to {$admin->email}: " . $e->getMessage());
                }
                if (!$sent) {
                    $sent = assets_support_send_mail_fallback($admin->email, $subject, $body);
                }
            }
            if (!$sent) {
                log_message("error", "assets_support_notify_admins_email: failed sending to " . $admin->email);
            }
        }

        // Direct in-app bell notification (avoids curl notification_processor timeout)
        try {
            $Notifications_model = model("App\\Models\\Notifications_model");
            $notify_data = array(
                "user_id" => 0,
                "description" => "From " . $work->public_name . " · " . ucfirst((string) $work->severity),
                "created_at" => get_current_utc_time(),
                "notify_to" => implode(",", $admin_ids),
                "read_by" => "",
                "event" => "assets_support_request_created",
                "project_id" => 0,
                "task_id" => $task_id ? intval($task_id) : 0,
                "project_comment_id" => 0,
                "ticket_id" => 0,
                "ticket_comment_id" => 0,
                "project_file_id" => 0,
                "leave_id" => 0,
                "post_id" => 0,
                "to_user_id" => 0,
                "activity_log_id" => 0,
                "client_id" => 0,
                "invoice_payment_id" => 0,
                "invoice_id" => 0,
                "estimate_request_id" => 0,
                "estimate_id" => 0,
                "contract_id" => 0,
                "proposal_id" => 0,
                "order_id" => 0,
                "actual_message_id" => 0,
                "parent_message_id" => 0,
                "event_id" => 0,
                "reminder_id" => 0,
                "announcement_id" => 0,
                "lead_id" => 0,
                "estimate_comment_id" => 0,
                "subscription_id" => 0,
                "expense_id" => 0,
                "proposal_comment_id" => 0,
                "reminder_log_id" => 0,
                "deleted" => 0
            );
            $Notifications_model->ci_save($notify_data);
        } catch (\Throwable $e) {
            log_message("error", "assets_support_notify_admins_email in-app: " . $e->getMessage());
        }
    }
}

if (!function_exists("assets_support_on_task_closed")) {
    function assets_support_on_task_closed($task_id) {
        $task_id = intval($task_id);
        if (!$task_id || !function_exists("assets_management_plugin_active") || !assets_management_plugin_active()) {
            return;
        }

        $Employee_work_model = new \Assets_Management\Models\Employee_work_model();
        $work = $Employee_work_model->get_details(array("related_task_id" => $task_id, "public_only" => true))->getRow();
        if (!$work || !$work->id || intval($work->sms_closed_sent)) {
            // also try without public_only in case filter is strict
            if (!$work || !$work->id) {
                $work = $Employee_work_model->get_one_where(array("related_task_id" => $task_id, "deleted" => 0));
            }
        }
        if (!$work || !$work->id || intval($work->sms_closed_sent)) {
            return;
        }
        if (empty($work->public_phone) && empty($work->public_name)) {
            return;
        }

        if (!$work->rating_token) {
            $work->rating_token = substr(bin2hex(random_bytes(8)), 0, 10);
            $token_data = array("rating_token" => $work->rating_token);
            $Employee_work_model->ci_save($token_data, $work->id);
        }

        $rate_url = get_uri("r/" . $work->rating_token);
        $name = $work->public_name ? explode(" ", trim($work->public_name))[0] : "there";
        $ref = $task_id ? $task_id : $work->id;
        $msg = "Hi $name, your support request (Ref #$ref) has been addressed. Please rate your experience: $rate_url";

        if ($work->public_phone && assets_support_send_sms($work->public_phone, $msg)) {
            $closed_data = array(
                "sms_closed_sent" => 1,
                "status" => "done"
            );
            $Employee_work_model->ci_save($closed_data, $work->id);
        } else {
            $status_data = array("status" => "done");
            $Employee_work_model->ci_save($status_data, $work->id);
        }
    }
}

if (!function_exists("assets_management_plugin_active")) {
    function assets_management_plugin_active() {
        static $active = null;
        if ($active !== null) {
            return $active;
        }
        $active = false;
        $path = APPPATH . "Config/activated_plugins.json";
        if (is_file($path)) {
            $plugins = @json_decode(file_get_contents($path));
            $active = is_array($plugins) && in_array("Assets_Management", $plugins);
        }
        return $active;
    }
}

if (!function_exists("assets_management_location_short_code")) {

    function assets_management_location_short_code($location_id = 0) {
        $location_id = intval($location_id);
        if (!$location_id) {
            return "GEN";
        }

        $db = db_connect("default");
        $locations_table = $db->prefixTable("asset_locations");
        $row = $db->query("SELECT title, short_code FROM `$locations_table` WHERE id=$location_id AND deleted=0")->getRow();
        if (!$row) {
            return "GEN";
        }

        if (!empty($row->short_code)) {
            return strtoupper(substr(preg_replace('/[^A-Za-z0-9]/', '', $row->short_code), 0, 3));
        }

        // Fallback: first 3 letters of title words
        $words = preg_split('/\s+/', trim($row->title));
        $code = "";
        foreach ($words as $word) {
            $letter = preg_replace('/[^A-Za-z]/', '', $word);
            if ($letter !== "") {
                $code .= strtoupper($letter[0]);
            }
            if (strlen($code) >= 3) {
                break;
            }
        }
        if (strlen($code) < 3) {
            $clean = strtoupper(preg_replace('/[^A-Za-z]/', '', $row->title));
            $code = substr($clean . "XXX", 0, 3);
        }
        return substr($code, 0, 3);
    }
}

if (!function_exists("assets_management_generate_asset_code")) {

    /**
     * Build next code: BPL-{LOC}-{###}
     */
    function assets_management_generate_asset_code($location_id = 0, $exclude_asset_id = 0) {
        $db = db_connect("default");
        $assets_table = $db->prefixTable("assets");
        $short = assets_management_location_short_code($location_id);
        $prefix = "BPL-" . $short . "-";
        $safe_prefix = $db->escapeString($prefix);

        $where_exclude = "";
        if ($exclude_asset_id) {
            $where_exclude = " AND id!=" . intval($exclude_asset_id);
        }

        $sql = "SELECT asset_code FROM `$assets_table`
            WHERE deleted=0 AND asset_code LIKE '$safe_prefix%' $where_exclude
            ORDER BY asset_code DESC";
        $rows = $db->query($sql)->getResult();

        $max = 0;
        foreach ($rows as $row) {
            if (preg_match('/^BPL-[A-Z0-9]{3}-(\d+)$/i', $row->asset_code, $m)) {
                $num = intval($m[1]);
                if ($num > $max) {
                    $max = $num;
                }
            }
        }

        return $prefix . str_pad((string) ($max + 1), 3, "0", STR_PAD_LEFT);
    }
}

if (!function_exists("assets_management_barcode_img")) {

    /**
     * Print-safe Code128 barcode as inline SVG (no XML prolog, no GD required).
     * Scales cleanly to any container width for sticker printing.
     */
    function assets_management_barcode_img($code, $bar_width = 2, $height = 40) {
        $code = trim((string) $code);
        if ($code === "") {
            return "";
        }

        $height = max(16, intval($height));
        $bar_width = max(1, intval($bar_width));

        require_once(APPPATH . "ThirdParty/tcpdf/tcpdf_barcodes_1d.php");

        try {
            $barcode = new \TCPDFBarcode($code, "C128");
            $arr = $barcode->getBarcodeArray();
            if (empty($arr) || empty($arr["bcode"]) || empty($arr["maxw"])) {
                return "";
            }

            $max_w = floatval($arr["maxw"]);
            $safe_code = htmlspecialchars($code, ENT_QUOTES, "UTF-8");
            $svg = '<svg class="barcode-img" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="'
                . $safe_code . '" viewBox="0 0 ' . $max_w . ' ' . $height
                . '" width="100%" height="' . $height
                . '" preserveAspectRatio="none" focusable="false">';

            $x = 0.0;
            foreach ($arr["bcode"] as $bar) {
                $w = floatval($bar["w"]);
                if (!empty($bar["t"])) {
                    $svg .= '<rect x="' . $x . '" y="0" width="' . $w . '" height="' . $height . '" fill="#0b1f2a"/>';
                }
                $x += $w;
            }

            $svg .= "</svg>";
            return $svg;
        } catch (\Throwable $e) {
            return "";
        }
    }
}

if (!function_exists("assets_management_barcode_svg")) {

    function assets_management_barcode_svg($code, $bar_width = 1.1, $height = 26, $color = "#0b1f2a") {
        return assets_management_barcode_img($code, max(1, intval(round($bar_width))), $height);
    }
}

if (!function_exists("assets_management_company_label")) {

    function assets_management_company_label() {
        try {
            $Company_model = model("App\\Models\\Company_model");
            $company = $Company_model->get_details(array("is_default" => true))->getRow();
            if ($company && !empty($company->name)) {
                // Prefer short brand on tiny stickers
                if (stripos($company->name, "Bedita") !== false) {
                    return "BEDITA";
                }
                return $company->name;
            }
        } catch (\Throwable $e) {
            // fall through
        }

        return "BEDITA";
    }
}

if (!function_exists("assets_management_company_logo_url")) {

    function assets_management_company_logo_url() {
        try {
            $Company_model = model("App\\Models\\Company_model");
            $company = $Company_model->get_one_where(array("is_default" => true, "deleted" => 0));
            $only_file_path = get_setting("only_file_path");

            if ($company && !empty($company->logo)) {
                $file = @unserialize($company->logo);
                if (is_array($file)) {
                    $file = get_array_value($file, 0);
                    if ($file) {
                        return get_source_url_of_file($file, get_setting("system_file_path"), "thumbnail", $only_file_path, $only_file_path);
                    }
                }
            }

            if (function_exists("get_logo_url")) {
                $url = get_logo_url();
                if ($url) {
                    return $url;
                }
            }
        } catch (\Throwable $e) {
            // fall through
        }

        return "";
    }
}
