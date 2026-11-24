<div id="page-content" class="clearfix">
    <div style="max-width: 1100px; margin: auto;">
        <div class="page-title clearfix mt15">
            <h1><?php echo trim($employee_info->first_name . " " . $employee_info->last_name); ?></h1>
            <div class="title-button-group">
                <?php
                echo anchor(get_uri("employees/print_declaration/" . $employee_info->id), "<i data-feather='file-text' class='icon-16'></i> " . app_lang('assets_declaration_form'), array("class" => "btn btn-default", "title" => app_lang('assets_declaration_form'), "target" => "_blank"));
                echo modal_anchor(get_uri("employees/assign_asset_modal_form"), "<i data-feather='package' class='icon-16'></i> " . app_lang('assets_assign_asset'), array("class" => "btn btn-default", "title" => app_lang('assets_assign_asset'), "data-post-employee_id" => $employee_info->id));
                echo modal_anchor(get_uri("employees/work_modal_form"), "<i data-feather='plus-circle' class='icon-16'></i> " . app_lang('assets_add_request_or_work'), array("class" => "btn btn-default", "title" => app_lang('assets_add_request_or_work'), "data-post-employee_id" => $employee_info->id));
                echo modal_anchor(get_uri("employees/modal_form"), "<i data-feather='edit' class='icon-16'></i> " . app_lang('assets_edit_employee'), array("class" => "btn btn-default", "title" => app_lang('assets_edit_employee'), "data-post-id" => $employee_info->id));
                ?>
            </div>
        </div>

        <div class="row mb15">
            <div class="col-md-4">
                <div class="card p15" style="border-radius:12px;border:1px solid #d7e0e6;background:linear-gradient(160deg,#0b1f2a 0%,#0f6b5c 100%);color:#fff;min-height:180px;">
                    <div style="opacity:0.7;font-size:11px;letter-spacing:0.08em;text-transform:uppercase;font-weight:700;"><?php echo app_lang("assets_employee"); ?></div>
                    <div style="font-size:22px;font-weight:700;margin-top:6px;"><?php echo trim($employee_info->first_name . " " . $employee_info->last_name); ?></div>
                    <div style="opacity:0.9;margin-top:4px;"><?php echo $employee_info->job_title ? $employee_info->job_title : "-"; ?></div>
                    <div class="mt15" style="font-size:13px;opacity:0.9;">
                        <div><i data-feather="briefcase" class="icon-14"></i> <?php echo $employee_info->department ? $employee_info->department : app_lang("assets_no_department"); ?></div>
                        <div class="mt5"><i data-feather="map-pin" class="icon-14"></i> <?php echo $employee_info->location_name ? $employee_info->location_name : app_lang("assets_no_location"); ?></div>
                        <?php if ($employee_info->employee_code) { ?>
                            <div class="mt5" style="font-family:monospace;"><?php echo $employee_info->employee_code; ?></div>
                        <?php } ?>
                    </div>
                </div>
            </div>
            <div class="col-md-8">
                <div class="row">
                    <div class="col-md-4">
                        <div class="card p15 text-center" style="border-radius:12px;border:1px solid #d7e0e6;">
                            <div class="text-off text-uppercase" style="font-size:11px;letter-spacing:0.06em;"><?php echo app_lang("assets"); ?></div>
                            <div style="font-size:28px;font-weight:700;color:#0b1f2a;"><?php echo count($assets); ?></div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card p15 text-center" style="border-radius:12px;border:1px solid #d7e0e6;">
                            <div class="text-off text-uppercase" style="font-size:11px;letter-spacing:0.06em;"><?php echo app_lang("assets_requests_work"); ?></div>
                            <div style="font-size:28px;font-weight:700;color:#0b1f2a;"><?php echo count($work_items); ?></div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card p15 text-center" style="border-radius:12px;border:1px solid #d7e0e6;">
                            <div class="text-off text-uppercase" style="font-size:11px;letter-spacing:0.06em;"><?php echo app_lang("email"); ?> / <?php echo app_lang("phone"); ?></div>
                            <div style="font-size:13px;font-weight:600;color:#0b1f2a;margin-top:8px;">
                                <?php echo $employee_info->email ? $employee_info->email : "-"; ?><br>
                                <?php echo $employee_info->phone ? $employee_info->phone : "-"; ?>
                            </div>
                        </div>
                    </div>
                </div>
                <?php if ($employee_info->notes) { ?>
                    <div class="card p15 mt15" style="border-radius:12px;border:1px solid #d7e0e6;">
                        <div class="text-off mb5"><?php echo app_lang("notes"); ?></div>
                        <?php echo nl2br($employee_info->notes); ?>
                    </div>
                <?php } ?>
            </div>
        </div>

        <div class="card no-border clearfix mb15">
            <ul data-bs-toggle="ajax-tab" class="nav nav-tabs bg-white title" role="tablist">
                <li><a role="presentation" data-bs-toggle="tab" href="javascript:;" data-bs-target="#employee-assets" class="active"><?php echo app_lang("assets"); ?></a></li>
                <li><a role="presentation" data-bs-toggle="tab" href="javascript:;" data-bs-target="#employee-work"><?php echo app_lang("assets_requests_work"); ?></a></li>
                <?php if (!empty($linked_tasks)) { ?>
                    <li><a role="presentation" data-bs-toggle="tab" href="javascript:;" data-bs-target="#employee-linked-tasks"><?php echo app_lang("tasks"); ?></a></li>
                <?php } ?>
            </ul>

            <div class="tab-content">
                <div role="tabpanel" class="tab-pane fade active show" id="employee-assets">
                    <div class="p15">
                        <?php if ($assets) { ?>
                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th><?php echo app_lang("asset_code"); ?></th>
                                            <th><?php echo app_lang("asset_name"); ?></th>
                                            <th><?php echo app_lang("asset_location"); ?></th>
                                            <th></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($assets as $asset) { ?>
                                            <tr>
                                                <td><?php echo anchor(get_uri("assets_management/view/" . $asset->id), $asset->asset_code); ?></td>
                                                <td><?php echo $asset->asset_name; ?></td>
                                                <td><?php echo $asset->asset_location_name ? $asset->asset_location_name : "-"; ?></td>
                                                <td class="text-end">
                                                    <?php echo anchor(get_uri("assets_management/print_tag/" . $asset->id), "<i data-feather='tag' class='icon-16'></i>", array("target" => "_blank", "title" => app_lang("assets_print_tag"))); ?>
                                                </td>
                                            </tr>
                                        <?php } ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php } else { ?>
                            <div class="text-center p20 text-off"><?php echo app_lang("assets_no_assets_assigned"); ?></div>
                        <?php } ?>
                    </div>
                </div>

                <div role="tabpanel" class="tab-pane fade" id="employee-work">
                    <div class="p15">
                        <?php if ($work_items) { ?>
                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th><?php echo app_lang("title"); ?></th>
                                            <th><?php echo app_lang("type"); ?></th>
                                            <th><?php echo app_lang("status"); ?></th>
                                            <th><?php echo app_lang("assets_handled_by"); ?></th>
                                            <th><?php echo app_lang("date"); ?></th>
                                            <th></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($work_items as $work) { ?>
                                            <tr>
                                                <td>
                                                    <strong><?php echo $work->title; ?></strong>
                                                    <?php if ($work->related_task_id) { ?>
                                                        <div><?php echo anchor(get_uri("tasks/view/" . $work->related_task_id), app_lang("task") . " #" . $work->related_task_id); ?></div>
                                                    <?php } ?>
                                                    <?php if ($work->related_ticket_id) { ?>
                                                        <div><?php echo anchor(get_uri("tickets/view/" . $work->related_ticket_id), app_lang("ticket") . " #" . $work->related_ticket_id); ?></div>
                                                    <?php } ?>
                                                    <?php if ($work->description) { ?>
                                                        <div class="text-off"><?php echo esc(mb_substr(strip_tags($work->description), 0, 120)); ?><?php echo mb_strlen(strip_tags($work->description)) > 120 ? "…" : ""; ?></div>
                                                    <?php } ?>
                                                </td>
                                                <td><?php echo app_lang("assets_work_" . $work->work_type); ?></td>
                                                <td>
                                                    <?php
                                                    $status_colors = array(
                                                        "open" => "#c97800",
                                                        "in_progress" => "#0f6b5c",
                                                        "done" => "#2e7d32"
                                                    );
                                                    $color = get_array_value($status_colors, $work->status);
                                                    if (!$color) {
                                                        $color = "#5b6b73";
                                                    }
                                                    ?>
                                                    <span class="badge" style="background:<?php echo $color; ?>22;color:<?php echo $color; ?>;"><?php echo app_lang("assets_work_status_" . $work->status); ?></span>
                                                </td>
                                                <td><?php echo $work->handled_by_name ? $work->handled_by_name : "-"; ?></td>
                                                <td><?php echo $work->work_date ? format_to_date($work->work_date, false) : "-"; ?></td>
                                                <td class="text-end">
                                                    <?php
                                                    echo modal_anchor(get_uri("employees/work_modal_form"), "<i data-feather='edit' class='icon-16'></i>", array("title" => app_lang("edit"), "data-post-id" => $work->id, "data-post-employee_id" => $employee_info->id));
                                                    echo js_anchor("<i data-feather='x' class='icon-16'></i>", array("title" => app_lang("delete"), "class" => "delete", "data-id" => $work->id, "data-action-url" => get_uri("employees/delete_work"), "data-action" => "delete-confirmation", "data-reload-on-success" => "1"));
                                                    ?>
                                                </td>
                                            </tr>
                                        <?php } ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php } else { ?>
                            <div class="text-center p20 text-off"><?php echo app_lang("assets_no_work_yet"); ?></div>
                        <?php } ?>
                    </div>
                </div>

                <?php if (!empty($linked_tasks)) { ?>
                    <div role="tabpanel" class="tab-pane fade" id="employee-linked-tasks">
                        <div class="p15">
                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th><?php echo app_lang("task"); ?></th>
                                            <th><?php echo app_lang("status"); ?></th>
                                            <th><?php echo app_lang("deadline"); ?></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($linked_tasks as $task) { ?>
                                            <tr>
                                                <td><?php echo anchor(get_uri("tasks/view/" . $task->id), $task->title); ?></td>
                                                <td>
                                                    <span style="color:<?php echo $task->status_color; ?>;">
                                                        <?php echo $task->status_key_name ? app_lang($task->status_key_name) : $task->status_title; ?>
                                                    </span>
                                                </td>
                                                <td><?php echo $task->deadline ? format_to_date($task->deadline, false) : "-"; ?></td>
                                            </tr>
                                        <?php } ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                <?php } ?>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function () {
        if (typeof feather !== "undefined") {
            feather.replace();
        }
    });
</script>
