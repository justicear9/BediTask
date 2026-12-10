<div id="page-content" class="page-wrapper clearfix">

    <ul class="nav nav-tabs bg-white title" role="tablist">
        <li class="title-tab"><h4 class="pl15 pt10 pr15"><?php echo app_lang('assets'); ?></h4></li>

        <div class="tab-title clearfix no-border">
            <div class="title-button-group">
                <?php
                echo anchor(get_uri("employees"), "<i data-feather='users' class='icon-16'></i> " . app_lang('assets_employees'), array("class" => "btn btn-default", "title" => app_lang('assets_employees')));
                echo modal_anchor(get_uri("employees/modal_form"), "<i data-feather='user-plus' class='icon-16'></i> " . app_lang('assets_add_employee'), array("class" => "btn btn-default", "title" => app_lang('assets_add_employee')));
                ?>
                <button type="button" id="print-selected-tags" class="btn btn-default">
                    <i data-feather="tag" class="icon-16"></i> <?php echo app_lang('assets_print_tags'); ?>
                </button>
                <?php
                echo modal_anchor(get_uri("assets_management/modal_form"), "<i data-feather='plus-circle' class='icon-16'></i> " . app_lang('assets_add_asset'), array("class" => "btn btn-default", "title" => app_lang('assets_add_asset')));
                ?>
            </div>
        </div>

    </ul>

    <div class="card no-border-top-radius">
        <div class="table-responsive pb50">
            <table id="asset-table" class="display" cellspacing="0" width="100%">            
            </table>
        </div>
    </div>

</div>

<script type="text/javascript">
    "use strict";

    $(document).ready(function () {
        $("#asset-table").appTable({
            source: '<?php echo_uri("assets_management/list_data") ?>',
            order: [[1, "desc"]],
            filterDropdown: [
                {
                    name: "assignment_status",
                    class: "w200",
                    options: <?php
                    echo json_encode(array(
                        array("id" => "", "text" => "- " . app_lang("assets_assignment") . " -"),
                        array("id" => "assigned", "text" => app_lang("assets_assigned_status")),
                        array("id" => "unassigned", "text" => app_lang("assets_unassigned"))
                    ));
                    ?>
                }
            ],
            columns: [
                {title: '<i data-feather="check-square" class="icon-16"></i>', "class": "text-center w10p", orderable: false, searchable: false},
                {title: '<?php echo app_lang("asset_id") ?>', "class": "w10p all"},
                {title: '<?php echo app_lang("asset_code") ?>', "class": "w10p all"},
                {title: '<?php echo app_lang("asset_name") ?>', order_by: "asset_name"},
                {title: '<?php echo app_lang("asset_location") ?>', "class": "w15p"},
                {title: '<?php echo app_lang("assets_employee") ?>', "class": "w15p"},
                {title: '<?php echo app_lang("assets_group") ?>', "class": "w10p"},
                {title: '<?php echo app_lang("assets_date_of_purchase") ?>', "class": "w10p"},
                {title: '<?php echo app_lang("assets_quantity_allocated") ?>', "class": "w10p"},
                {title: '<?php echo app_lang("assets_inventory") ?>', "class": "w10p"},
                {title: '<?php echo app_lang("assets_original_price") ?>', "class": "w10p"},
                {title: '<i data-feather="menu" class="icon-16"></i>', "class": "text-center option w100", orderable: false}
            ],
            printColumns: [1, 2, 3, 4, 5, 6, 7, 8, 9, 10],
            xlsColumns: [1, 2, 3, 4, 5, 6, 7, 8, 9, 10],
            onInitComplete: function () {
                if (typeof feather !== "undefined") {
                    feather.replace();
                }
            },
            onDrawCallback: function () {
                if (typeof feather !== "undefined") {
                    feather.replace();
                }
            }
        });

        $("#print-selected-tags").on("click", function () {
            var ids = [];
            $(".asset-print-check:checked").each(function () {
                ids.push($(this).val());
            });

            if (!ids.length) {
                appAlert.error("<?php echo app_lang('assets_select_assets_to_print'); ?>");
                return;
            }

            window.open("<?php echo get_uri('assets_management/print_tags'); ?>?ids=" + ids.join(",") + "&autoprint=1", "_blank");
        });
    });
</script>
