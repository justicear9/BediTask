<?php echo form_open(get_uri("assets_management/save_assign"), array("id" => "asset-assign-form", "class" => "general-form", "role" => "form")); ?>
<div class="modal-body clearfix">
    <div class="container-fluid">
        <input type="hidden" name="asset_id" value="<?php echo $asset_info->id; ?>" />

        <div class="mb15 p15" style="background: linear-gradient(135deg, #0b1f2a 0%, #0f6b5c 100%); border-radius: 12px; color: #fff;">
            <div class="d-flex justify-content-between align-items-start gap-3">
                <div>
                    <div style="opacity:0.7;font-size:11px;letter-spacing:0.08em;text-transform:uppercase;font-weight:700;"><?php echo app_lang("assets_assignment"); ?></div>
                    <div style="font-size:18px;font-weight:700;line-height:1.25;margin-top:4px;"><?php echo $asset_info->asset_name; ?></div>
                    <div style="opacity:0.85;font-family:monospace;margin-top:4px;"><?php echo $asset_info->asset_code; ?></div>
                </div>
                <div class="text-end" style="opacity:0.9;font-size:12px;">
                    <div><?php echo app_lang("assets_current_location"); ?></div>
                    <strong><?php echo $asset_info->asset_location_name ? $asset_info->asset_location_name : app_lang("assets_no_location"); ?></strong>
                    <div class="mt5"><?php echo app_lang("assets_employee"); ?></div>
                    <strong><?php echo !empty($asset_info->employee_name) ? $asset_info->employee_name : ($asset_info->assigned_to_name ? $asset_info->assigned_to_name : app_lang("assets_unassigned")); ?></strong>
                </div>
            </div>
            <p class="mb0 mt10" style="opacity:0.8;font-size:12px;"><?php echo app_lang("assets_assign_help"); ?></p>
        </div>

        <div class="form-group">
            <div class="row">
                <label for="location_id" class="col-md-3"><?php echo app_lang("asset_location"); ?></label>
                <div class="col-md-9">
                    <?php
                    echo form_dropdown("location_id", $locations_dropdown, $asset_info->location_id, "class='select2 form-control' id='location_id'");
                    ?>
                </div>
            </div>
        </div>

        <div class="form-group">
            <div class="row">
                <label for="employee_id" class="col-md-3"><?php echo app_lang("assets_assigned_to"); ?></label>
                <div class="col-md-9">
                    <?php
                    echo form_dropdown("employee_id", $employees_dropdown, isset($asset_info->employee_id) ? $asset_info->employee_id : "", "class='select2 form-control' id='employee_id'");
                    ?>
                </div>
            </div>
        </div>

        <div class="form-group">
            <div class="row">
                <label for="description" class="col-md-3"><?php echo app_lang("assets_assignment_notes"); ?></label>
                <div class="col-md-9">
                    <?php
                    echo form_textarea(array(
                        "id" => "description",
                        "name" => "description",
                        "class" => "form-control",
                        "placeholder" => app_lang("assets_assignment_notes"),
                        "rows" => 3
                    ));
                    ?>
                </div>
            </div>
        </div>

        <?php
        $available = $asset_info->quantity - $asset_info->total_allocation;
        if ($available > 0) {
            ?>
            <div class="form-group">
                <div class="row">
                    <label class="col-md-3"></label>
                    <div class="col-md-9">
                        <div class="form-check mb10">
                            <input class="form-check-input" type="checkbox" value="1" id="log_allocation" name="log_allocation">
                            <label class="form-check-label" for="log_allocation">
                                <?php echo app_lang("assets_also_log_allocation"); ?>
                                <span class="text-off">(<?php echo $available; ?> <?php echo app_lang("assets_inventory"); ?>)</span>
                            </label>
                        </div>
                        <div id="assign-qty-wrap" class="hide">
                            <?php
                            echo form_input(array(
                                "id" => "quantity",
                                "name" => "quantity",
                                "value" => 1,
                                "class" => "form-control",
                                "type" => "number",
                                "min" => 1,
                                "max" => $available,
                                "placeholder" => app_lang("quantity")
                            ));
                            ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php } ?>
    </div>
</div>

<div class="modal-footer">
    <button type="button" class="btn btn-default" data-bs-dismiss="modal"><span data-feather="x" class="icon-16"></span> <?php echo app_lang("close"); ?></button>
    <button type="submit" class="btn btn-primary"><span data-feather="check-circle" class="icon-16"></span> <?php echo app_lang("save"); ?></button>
</div>
<?php echo form_close(); ?>

<script type="text/javascript">
    "use strict";

    $(document).ready(function () {
        $("#asset-assign-form").appForm({
            onSuccess: function (result) {
                if ($("#asset-table").length) {
                    $("#asset-table").appTable({newData: result.data, dataId: result.id});
                } else {
                    location.reload();
                }
            }
        });

        $("#asset-assign-form .select2").select2();

        $("#log_allocation").on("change", function () {
            if ($(this).is(":checked")) {
                $("#assign-qty-wrap").removeClass("hide");
            } else {
                $("#assign-qty-wrap").addClass("hide");
            }
        });
    });
</script>
