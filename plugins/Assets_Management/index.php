<?php

//Prevent direct access
defined('PLUGINPATH') or exit('No direct script access allowed');

/*
  Plugin Name: Assets Management
  Description: Manage Assets inside RISE CRM.
  Version: 1.2.0
  Requires at least: 3.3
  Author: SketchCode
  Author URL: https://codecanyon.net/user/sketchcode
 */

use App\Controllers\Security_Controller;

require_once __DIR__ . "/Helpers/assets_tag_helper.php";

app_hooks()->add_filter('app_filter_staff_left_menu', function ($sidebar_menu) {
    $instance = new Security_Controller(false);
    $login_user = isset($instance->login_user) ? $instance->login_user : null;
    $can_manage = $login_user && (
        !empty($login_user->is_admin)
        || get_array_value($login_user->permissions, "can_manage_all_kinds_of_settings")
    );

    if ($can_manage) {
        // Front-and-center support inbox
        $sidebar_menu["support_inbox"] = array(
            "name" => "assets_support_inbox",
            "url" => "support_inbox",
            "class" => "message-circle",
            "position" => 3
        );

        $assets_submenu = array(
            "assets_register" => array("name" => "assets", "url" => "assets_management", "class" => "database"),
            "employees" => array("name" => "assets_employees", "url" => "employees", "class" => "users"),
            "support_inbox" => array("name" => "assets_support_inbox", "url" => "support_inbox", "class" => "message-circle"),
            "assets_settings" => array("name" => "assets_settings", "url" => "assets_settings", "class" => "settings")
        );

        $sidebar_menu["assets"] = array(
            "name" => "assets_management",
            "url" => "assets_management",
            "class" => "database",
            "position" => 6,
            "submenu" => $assets_submenu
        );

        // Keep custom left menus in sync (inject if missing)
        if (function_exists("assets_management_ensure_support_inbox_menu") && get_setting("assets_management_schema_v8") !== "1") {
            assets_management_ensure_schema();
        }
    }
    return $sidebar_menu;
});

// In-app notification: click opens task (or inbox)
app_hooks()->add_filter('app_filter_notification_config', function ($events) {
    $events["assets_support_request_created"] = array(
        "notify_to" => array(),
        "info" => function ($options) {
            if (!empty($options->task_id)) {
                return array(
                    "url" => get_uri("tasks/view/" . $options->task_id),
                    "ajax_modal_url" => get_uri("tasks/view/"),
                    "large_modal" => "1",
                    "id" => $options->task_id
                );
            }
            return array("url" => get_uri("support_inbox"));
        }
    );
    return $events;
});

app_hooks()->add_filter('app_filter_notification_description', function ($descriptions, $notification) {
    if (isset($notification->event) && $notification->event === "assets_support_request_created" && !empty($notification->description)) {
        $descriptions[] = "<div>" . htmlspecialchars($notification->description) . "</div>";
    }
    return $descriptions;
});

app_hooks()->add_filter('app_filter_action_links_of_Assets_Management', function ($action_links_array) {
    $action_links_array = array(
        anchor(get_uri("assets_management"), app_lang("assets")),
        anchor(get_uri("employees"), app_lang("assets_employees")),
        anchor(get_uri("support_inbox"), app_lang("assets_support_inbox")),
        anchor(get_uri("assets_settings"), app_lang("settings"))
    );

    return $action_links_array;
});

app_hooks()->add_filter('app_filter_admin_settings_menu', function ($settings_menu) {
    $settings_menu["plugins"][] = array("name" => "assets_management", "url" => "assets_settings");
    return $settings_menu;
});

//installation: install dependencies
register_installation_hook("Assets_Management", function ($item_purchase_code) {
    include PLUGINPATH . "Assets_Management/install/do_install.php";
});

//uninstallation: remove data from database
register_uninstallation_hook("Assets_Management", function () {
    $dbprefix = get_db_prefix();
    $db = db_connect('default');

    $sql_query = "DROP TABLE `" . $dbprefix . "asset_groups`;";
    $db->query($sql_query);

    $sql_query = "DROP TABLE `" . $dbprefix . "asset_units`;";
    $db->query($sql_query);

    $sql_query = "DROP TABLE `" . $dbprefix . "asset_locations`;";
    $db->query($sql_query);

    $sql_query = "DROP TABLE `" . $dbprefix . "assets`;";
    $db->query($sql_query);

    $sql_query = "DROP TABLE `" . $dbprefix . "asset_actions`;";
    $db->query($sql_query);

    $sql_query = "DROP TABLE IF EXISTS `" . $dbprefix . "employee_work`;";
    $db->query($sql_query);

    $sql_query = "DROP TABLE IF EXISTS `" . $dbprefix . "employees`;";
    $db->query($sql_query);
});

//update plugin
use Assets_Management\Controllers\Assets_Updates;

register_update_hook("Assets_Management", function () {
    $update = new Assets_Updates();
    return $update->index();
});
