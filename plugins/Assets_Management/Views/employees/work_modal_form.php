<?php echo form_open(get_uri("employees/save_work"), array("id" => "employee-work-form", "class" => "general-form", "role" => "form")); ?>
<div class="modal-body clearfix">
    <div class="container-fluid">
        <input type="hidden" name="id" value="<?php echo $model_info->id; ?>" />
        <input type="hidden" name="employee_id" value="<?php echo $employee_info->id; ?>" />

        <div class="mb10 text-off">
            <?php echo app_lang("assets_employee"); ?>:
            <strong><?php echo trim($employee_info->first_name . " " . $employee_info->last_name); ?></strong>
        </div>

        <div class="form-group">
            <div class="row">
                <label for="title" class="col-md-3"><?php echo app_lang('title'); ?></label>
                <div class="col-md-9">
                    <?php
                    echo form_input(array(
                        "id" => "title",
                        "name" => "title",
                        "value" => $model_info->title,
                        "class" => "form-control",
                        "placeholder" => app_lang('title'),
                        "autofocus" => true,
                        "data-rule-required" => true,
                        "data-msg-required" => app_lang("field_required")
                    ));
                    ?>
                </div>
            </div>
        </div>

        <div class="form-group">
            <div class="row">
                <label for="work_type" class="col-md-3"><?php echo app_lang('type'); ?></label>
                <div class="col-md-9">
                    <?php
                    echo form_dropdown("work_type", array(
                        "request" => app_lang("assets_work_request"),
                        "task" => app_lang("assets_work_task"),
                        "ticket" => app_lang("assets_work_ticket")
                    ), $model_info->work_type ? $model_info->work_type : "request", "class='select2 form-control' id='work_type'");
                    ?>
                </div>
            </div>
        </div>

        <div class="form-group">
            <div class="row">
                <label for="status" class="col-md-3"><?php echo app_lang('status'); ?></label>
                <div class="col-md-9">
                    <?php
                    echo form_dropdown("status", array(
                        "open" => app_lang("assets_work_status_open"),
                        "in_progress" => app_lang("assets_work_status_in_progress"),
                        "done" => app_lang("assets_work_status_done")
                    ), $model_info->status ? $model_info->status : "open", "class='select2 form-control'");
                    ?>
                </div>
            </div>
        </div>

        <div class="form-group">
            <div class="row">
                <label for="handled_by" class="col-md-3"><?php echo app_lang('assets_handled_by'); ?></label>
                <div class="col-md-9">
                    <?php echo form_dropdown("handled_by", $user_dropdown, $model_info->handled_by ? $model_info->handled_by : $login_user->id, "class='select2 form-control'"); ?>
                </div>
            </div>
        </div>

        <div class="form-group">
            <div class="row">
                <label for="work_date" class="col-md-3"><?php echo app_lang('date'); ?></label>
                <div class="col-md-9">
                    <?php
                    echo form_input(array(
                        "id" => "work_date",
                        "name" => "work_date",
                        "value" => $model_info->work_date ? $model_info->work_date : get_my_local_time("Y-m-d"),
                        "class" => "form-control",
                        "placeholder" => app_lang('date')
                    ));
                    ?>
                </div>
            </div>
        </div>

        <div class="form-group">
            <div class="row">
                <label for="related_task_id" class="col-md-3"><?php echo app_lang('task'); ?></label>
                <div class="col-md-9">
                    <?php echo form_dropdown("related_task_id", $tasks_dropdown, $model_info->related_task_id, "class='select2 form-control'"); ?>
                    <small class="text-off"><?php echo app_lang('assets_link_existing_task_help'); ?></small>
                </div>
            </div>
        </div>

        <div class="form-group">
            <div class="row">
                <label for="related_ticket_id" class="col-md-3"><?php echo app_lang('ticket'); ?></label>
                <div class="col-md-9">
                    <?php echo form_dropdown("related_ticket_id", $tickets_dropdown, $model_info->related_ticket_id, "class='select2 form-control'"); ?>
                </div>
            </div>
        </div>

        <div class="form-group">
            <div class="row">
                <label for="description" class="col-md-3"><?php echo app_lang('description'); ?></label>
                <div class="col-md-9">
                    <?php
                    echo form_textarea(array(
                        "id" => "description",
                        "name" => "description",
                        "value" => $model_info->description,
                        "class" => "form-control",
                        "placeholder" => app_lang('description')
                    ));
                    ?>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal-footer">
    <button type="button" class="btn btn-default" data-bs-dismiss="modal"><span data-feather="x" class="icon-16"></span> <?php echo app_lang('close'); ?></button>
    <button type="submit" class="btn btn-primary"><span data-feather="check-circle" class="icon-16"></span> <?php echo app_lang('save'); ?></button>
</div>
<?php echo form_close(); ?>

<script type="text/javascript">
    "use strict";
    $(document).ready(function () {
        $("#employee-work-form").appForm({
            onSuccess: function () {
                location.reload();
            }
        });
        $("#employee-work-form .select2").select2();
        setDatePicker("#work_date");
    });
</script>
