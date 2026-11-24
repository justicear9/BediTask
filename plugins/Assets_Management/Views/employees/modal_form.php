<?php echo form_open(get_uri("employees/save"), array("id" => "employee-form", "class" => "general-form", "role" => "form")); ?>
<div class="modal-body clearfix">
    <div class="container-fluid">
        <input type="hidden" name="id" value="<?php echo $model_info->id; ?>" />

        <div class="form-group">
            <div class="row">
                <label for="employee_code" class="col-md-3"><?php echo app_lang('assets_employee_code'); ?></label>
                <div class="col-md-9">
                    <?php
                    echo form_input(array(
                        "id" => "employee_code",
                        "name" => "employee_code",
                        "value" => $model_info->employee_code,
                        "class" => "form-control",
                        "placeholder" => app_lang('assets_employee_code')
                    ));
                    ?>
                </div>
            </div>
        </div>

        <div class="form-group">
            <div class="row">
                <label for="first_name" class="col-md-3"><?php echo app_lang('first_name'); ?></label>
                <div class="col-md-9">
                    <?php
                    echo form_input(array(
                        "id" => "first_name",
                        "name" => "first_name",
                        "value" => $model_info->first_name,
                        "class" => "form-control",
                        "placeholder" => app_lang('first_name'),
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
                <label for="last_name" class="col-md-3"><?php echo app_lang('last_name'); ?></label>
                <div class="col-md-9">
                    <?php
                    echo form_input(array(
                        "id" => "last_name",
                        "name" => "last_name",
                        "value" => $model_info->last_name,
                        "class" => "form-control",
                        "placeholder" => app_lang('last_name'),
                        "data-rule-required" => true,
                        "data-msg-required" => app_lang("field_required")
                    ));
                    ?>
                </div>
            </div>
        </div>

        <div class="form-group">
            <div class="row">
                <label for="job_title" class="col-md-3"><?php echo app_lang('job_title'); ?></label>
                <div class="col-md-9">
                    <?php
                    echo form_input(array(
                        "id" => "job_title",
                        "name" => "job_title",
                        "value" => $model_info->job_title,
                        "class" => "form-control",
                        "placeholder" => app_lang('job_title')
                    ));
                    ?>
                </div>
            </div>
        </div>

        <div class="form-group">
            <div class="row">
                <label for="department" class="col-md-3"><?php echo app_lang('assets_department'); ?></label>
                <div class="col-md-9">
                    <?php
                    echo form_input(array(
                        "id" => "department",
                        "name" => "department",
                        "value" => $model_info->department,
                        "class" => "form-control",
                        "placeholder" => app_lang('assets_department')
                    ));
                    ?>
                </div>
            </div>
        </div>

        <div class="form-group">
            <div class="row">
                <label for="location_id" class="col-md-3"><?php echo app_lang('asset_location'); ?></label>
                <div class="col-md-9">
                    <?php echo form_dropdown("location_id", $locations_dropdown, $model_info->location_id, "class='select2 form-control' id='location_id'"); ?>
                </div>
            </div>
        </div>

        <div class="form-group">
            <div class="row">
                <label for="email" class="col-md-3"><?php echo app_lang('email'); ?></label>
                <div class="col-md-9">
                    <?php
                    echo form_input(array(
                        "id" => "email",
                        "name" => "email",
                        "value" => $model_info->email,
                        "class" => "form-control",
                        "placeholder" => app_lang('email')
                    ));
                    ?>
                </div>
            </div>
        </div>

        <div class="form-group">
            <div class="row">
                <label for="phone" class="col-md-3"><?php echo app_lang('phone'); ?></label>
                <div class="col-md-9">
                    <?php
                    echo form_input(array(
                        "id" => "phone",
                        "name" => "phone",
                        "value" => $model_info->phone,
                        "class" => "form-control",
                        "placeholder" => app_lang('phone')
                    ));
                    ?>
                </div>
            </div>
        </div>

        <div class="form-group">
            <div class="row">
                <label for="linked_user_id" class="col-md-3"><?php echo app_lang('assets_linked_staff_user'); ?></label>
                <div class="col-md-9">
                    <?php echo form_dropdown("linked_user_id", $user_dropdown, $model_info->linked_user_id, "class='select2 form-control' id='linked_user_id'"); ?>
                    <small class="text-off"><?php echo app_lang('assets_linked_staff_user_help'); ?></small>
                </div>
            </div>
        </div>

        <div class="form-group">
            <div class="row">
                <label for="status" class="col-md-3"><?php echo app_lang('status'); ?></label>
                <div class="col-md-9">
                    <?php
                    echo form_dropdown("status", array(
                        "active" => app_lang("active"),
                        "inactive" => app_lang("inactive")
                    ), $model_info->status ? $model_info->status : "active", "class='select2 form-control'");
                    ?>
                </div>
            </div>
        </div>

        <div class="form-group">
            <div class="row">
                <label for="notes" class="col-md-3"><?php echo app_lang('notes'); ?></label>
                <div class="col-md-9">
                    <?php
                    echo form_textarea(array(
                        "id" => "notes",
                        "name" => "notes",
                        "value" => $model_info->notes,
                        "class" => "form-control",
                        "placeholder" => app_lang('notes')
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
        $("#employee-form").appForm({
            onSuccess: function (result) {
                $("#employees-table").appTable({newData: result.data, dataId: result.id});
            }
        });
        $("#employee-form .select2").select2();
    });
</script>
