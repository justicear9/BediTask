<div id="page-content" class="page-wrapper clearfix">
    <div class="row">
        <div class="col-sm-3 col-lg-2">
            <?php
            $tab_view['active_tab'] = "assets_management";
            echo view("settings/tabs", $tab_view);
            ?>
        </div>

        <div class="col-sm-9 col-lg-10">
            <div class="card mb15">
                <div class="card-header">
                    <h4><?php echo app_lang("assets_public_support_link"); ?></h4>
                </div>
                <div class="card-body">
                    <p class="text-off"><?php echo app_lang("assets_support_request_intro"); ?></p>
                    <div class="input-group" style="max-width: 640px;">
                        <input type="text" class="form-control" readonly id="assets-public-support-url"
                               value="<?php echo get_uri("support_requests"); ?>" />
                        <a class="btn btn-default" href="<?php echo get_uri("support_requests"); ?>" target="_blank">
                            <i data-feather="external-link" class="icon-16"></i>
                        </a>
                        <a class="btn btn-default" href="<?php echo get_uri("support_inbox"); ?>">
                            <?php echo app_lang("assets_support_inbox"); ?>
                        </a>
                    </div>
                </div>
            </div>

            <div class="card mb15">
                <div class="card-header">
                    <h4><?php echo app_lang("assets_sms_settings"); ?></h4>
                </div>
                <div class="card-body">
                    <p class="text-off mb15"><?php echo app_lang("assets_sms_help"); ?></p>
                    <?php echo form_open(get_uri("assets_settings/save_sms_settings"), array("id" => "assets-sms-form", "class" => "general-form", "role" => "form")); ?>
                    <div class="form-group">
                        <div class="row">
                            <label class="col-md-3"><?php echo app_lang("assets_sms_provider"); ?></label>
                            <div class="col-md-6">
                                <?php
                                echo form_dropdown("assets_sms_provider", array(
                                    "smsonlinegh" => "SMSONLINEGH",
                                    "arkesel" => "Arkesel",
                                    "hubtel" => "Hubtel",
                                    "twilio" => "Twilio"
                                ), get_setting("assets_sms_provider") ?: "smsonlinegh", "class='select2 form-control'");
                                ?>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="row">
                            <label class="col-md-3"><?php echo app_lang("assets_sms_api_key"); ?></label>
                            <div class="col-md-6">
                                <?php
                                echo form_input(array(
                                    "name" => "assets_sms_api_key",
                                    "value" => get_setting("assets_sms_api_key"),
                                    "class" => "form-control",
                                    "placeholder" => "API key"
                                ));
                                ?>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="row">
                            <label class="col-md-3"><?php echo app_lang("assets_sms_sender_id"); ?></label>
                            <div class="col-md-6">
                                <?php
                                echo form_input(array(
                                    "name" => "assets_sms_sender_id",
                                    "value" => get_setting("assets_sms_sender_id") ?: "BeditaIT",
                                    "class" => "form-control",
                                    "placeholder" => "BeditaIT"
                                ));
                                ?>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="row">
                            <label class="col-md-3">Hubtel Client ID / Twilio SID</label>
                            <div class="col-md-6">
                                <?php
                                echo form_input(array(
                                    "name" => "assets_sms_client_id",
                                    "value" => get_setting("assets_sms_client_id") ?: get_setting("assets_sms_account_sid"),
                                    "class" => "form-control",
                                    "placeholder" => "Optional — Hubtel ClientId or Twilio Account SID"
                                ));
                                ?>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="row">
                            <label class="col-md-3">Twilio from number</label>
                            <div class="col-md-6">
                                <?php
                                echo form_input(array(
                                    "name" => "assets_sms_from_number",
                                    "value" => get_setting("assets_sms_from_number"),
                                    "class" => "form-control",
                                    "placeholder" => "+233…"
                                ));
                                ?>
                            </div>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary"><span data-feather="check-circle" class="icon-16"></span> <?php echo app_lang("save"); ?></button>
                    <?php echo form_close(); ?>
                </div>
            </div>
            <script>
                $(document).ready(function () {
                    $("#assets-sms-form").appForm({
                        isModal: false,
                        onSuccess: function (result) {
                            appAlert.success(result.message, {duration: 3000});
                        }
                    });
                    $("#assets-sms-form .select2").select2();
                });
            </script>

            <div class="card">

                <ul data-bs-toggle="ajax-tab" class="nav nav-tabs bg-white title" role="tablist">
                    <li><a role="presentation" data-bs-toggle="tab" href="javascript:;" data-bs-target="#asset-groups-tab"> <?php echo app_lang('asset_groups'); ?></a></li>
                    <li><a role="presentation" data-bs-toggle="tab" href="<?php echo_uri("assets_settings/asset_units"); ?>" data-bs-target="#asset-units-tab"><?php echo app_lang('asset_units'); ?></a></li>
                    <li><a role="presentation" data-bs-toggle="tab" href="<?php echo_uri("assets_settings/asset_locations"); ?>" data-bs-target="#asset-locations-tab"><?php echo app_lang('asset_locations'); ?></a></li>

                    <div class="tab-title clearfix no-border">
                        <div class="title-button-group">
                            <?php echo modal_anchor(get_uri("assets_settings/asset_group_modal_form"), "<i data-feather='plus-circle' class='icon-16'></i> " . app_lang('assets_add_asset_group'), array("class" => "btn btn-default", "title" => app_lang('assets_add_asset_group'), "id" => "asset-group-button")); ?>
                        </div>
                    </div>
                </ul>

                <div class="tab-content">
                    <div role="tabpanel" class="tab-pane fade" id="asset-groups-tab">
                        <div class="table-responsive">
                            <table id="asset-groups-table" class="display no-thead b-t b-b-only no-hover" cellspacing="0" width="100%">         
                            </table>
                        </div>
                    </div>
                    <div role="tabpanel" class="tab-pane fade" id="asset-units-tab"></div>
                    <div role="tabpanel" class="tab-pane fade" id="asset-locations-tab"></div>
                </div>

            </div>
        </div>
    </div>
</div>
</div>

<script type="text/javascript">
    "use strict";

    $(document).ready(function () {
        $("#asset-groups-table").appTable({
            source: '<?php echo_uri("assets_settings/asset_group_list_data") ?>',
            columns: [
                {title: '<?php echo app_lang("name"); ?>'},
                {title: '<i data-feather="menu" class="icon-16"></i>', "class": "text-center option w100"}
            ]
        });

        //change the add button attributes on changing tab panel
        var addButton = $("#asset-group-button");
        $(".nav-tabs li").on("click", function () {
            var activeField = $(this).find("a").attr("data-bs-target");

            if (activeField === "#asset-units-tab") {
                addButton.attr("title", "<?php echo app_lang("assets_add_asset_unit"); ?>");
                addButton.attr("data-title", "<?php echo app_lang("assets_add_asset_unit"); ?>");
                addButton.attr("data-action-url", "<?php echo get_uri("assets_settings/asset_unit_modal_form"); ?>");

                addButton.html("<?php echo "<i data-feather='plus-circle' class='icon-16'></i> " . app_lang('assets_add_asset_unit'); ?>");
                feather.replace();
            } else if (activeField === "#asset-locations-tab") {
                addButton.attr("title", "<?php echo app_lang("assets_add_asset_location"); ?>");
                addButton.attr("data-title", "<?php echo app_lang("assets_add_asset_location"); ?>");
                addButton.attr("data-action-url", "<?php echo get_uri("assets_settings/asset_location_modal_form"); ?>");

                addButton.html("<?php echo "<i data-feather='plus-circle' class='icon-16'></i> " . app_lang('assets_add_asset_location'); ?>");
                feather.replace();
            } else if (activeField === "#asset-groups-tab") {
                addButton.attr("title", "<?php echo app_lang("assets_add_asset_group"); ?>");
                addButton.attr("data-title", "<?php echo app_lang("assets_add_asset_group"); ?>");
                addButton.attr("data-action-url", "<?php echo get_uri("assets_settings/asset_group_modal_form"); ?>");

                addButton.html("<?php echo "<i data-feather='plus-circle' class='icon-16'></i> " . app_lang('assets_add_asset_group'); ?>");
                feather.replace();
            }
        });
    });
</script>