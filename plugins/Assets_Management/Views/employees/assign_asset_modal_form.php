<?php echo form_open(get_uri("employees/save_assign_asset"), array("id" => "employee-assign-asset-form", "class" => "general-form", "role" => "form")); ?>
<div class="modal-body clearfix">
    <div class="container-fluid">
        <input type="hidden" name="employee_id" value="<?php echo $employee_info->id; ?>" />

        <div class="mb15 p15" style="background:#f4f8f9;border-radius:10px;border:1px solid #d7e0e6;">
            <?php echo app_lang("assets_assign_asset_to"); ?>
            <strong><?php echo trim($employee_info->first_name . " " . $employee_info->last_name); ?></strong>
            <?php if ($employee_info->location_name) { ?>
                <div class="text-off mt5"><i data-feather="map-pin" class="icon-14"></i> <?php echo $employee_info->location_name; ?></div>
            <?php } ?>
        </div>

        <div class="form-group">
            <div class="row">
                <label for="asset_id" class="col-md-3"><?php echo app_lang('asset'); ?></label>
                <div class="col-md-9">
                    <?php
                    echo form_dropdown("asset_id", $assets_dropdown, "", "class='select2 form-control' id='asset_id' data-rule-required='true' data-msg-required='" . app_lang('field_required') . "'");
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
        $("#employee-assign-asset-form").appForm({
            onSuccess: function () {
                location.reload();
            }
        });
        $("#employee-assign-asset-form .select2").select2();
        if (typeof feather !== "undefined") {
            feather.replace();
        }
    });
</script>
