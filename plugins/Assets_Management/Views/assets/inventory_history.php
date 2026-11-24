<div class="p15">
    <div class="mb15 d-flex flex-wrap gap-2">
        <?php
        echo modal_anchor(get_uri("assets_management/action_modal_form"), "<i data-feather='tool' class='icon-16'></i> " . app_lang('assets_log_repair'), array("class" => "btn btn-default btn-sm", "title" => app_lang('assets_log_repair'), "data-post-asset_id" => $asset_id, "data-post-action_type" => "repair"));
        echo modal_anchor(get_uri("assets_management/action_modal_form"), "<i data-feather='settings' class='icon-16'></i> " . app_lang('assets_log_maintenance'), array("class" => "btn btn-default btn-sm", "title" => app_lang('assets_log_maintenance'), "data-post-asset_id" => $asset_id, "data-post-action_type" => "maintenance"));
        ?>
    </div>
    <div class="table-responsive">
        <table id="inventory-history-table" class="display" cellspacing="0" width="100%"></table>
    </div>
</div>

<script type="text/javascript">
    "use strict";

    $(document).ready(function () {
        $("#inventory-history-table").appTable({
            source: '<?php echo_uri("assets_management/inventory_history_list_data/" . $asset_id) ?>',
            order: [[0, "desc"]],
            columns: [
                {title: "<?php echo app_lang("date") ?>", "class": "w15p"},
                {title: "<?php echo app_lang("assets_action_type") ?>", "class": "w15p"},
                {title: "<?php echo app_lang("description") ?>"},
                {title: "<?php echo app_lang("assets_cost"); ?>", "class": "w10p"},
                {title: "<?php echo app_lang("assets_logged_by"); ?>", "class": "w15p"},
                {title: "<?php echo app_lang("assets_action_code") ?>", "class": "w10p"}
            ],
            printColumns: [0, 1, 2, 3, 4, 5],
            xlsColumns: [0, 1, 2, 3, 4, 5]
        });
    });
</script>
