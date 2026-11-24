<div id="page-content" class="page-wrapper clearfix">

    <ul class="nav nav-tabs bg-white title" role="tablist">
        <li class="title-tab"><h4 class="pl15 pt10 pr15"><?php echo app_lang('assets_employees'); ?></h4></li>

        <div class="tab-title clearfix no-border">
            <div class="title-button-group">
                <?php
                echo modal_anchor(get_uri("employees/modal_form"), "<i data-feather='user-plus' class='icon-16'></i> " . app_lang('assets_add_employee'), array("class" => "btn btn-default", "title" => app_lang('assets_add_employee')));
                ?>
            </div>
        </div>
    </ul>

    <div class="card no-border-top-radius">
        <div class="table-responsive pb50">
            <table id="employees-table" class="display" cellspacing="0" width="100%"></table>
        </div>
    </div>
</div>

<script type="text/javascript">
    "use strict";

    $(document).ready(function () {
        $("#employees-table").appTable({
            source: '<?php echo_uri("employees/list_data") ?>',
            order: [[1, "asc"]],
            columns: [
                {title: '<?php echo app_lang("assets_employee_code") ?>', "class": "w10p"},
                {title: '<?php echo app_lang("name") ?>', "class": "all"},
                {title: '<?php echo app_lang("job_title") ?>', "class": "w15p"},
                {title: '<?php echo app_lang("assets_department") ?>', "class": "w15p"},
                {title: '<?php echo app_lang("asset_location") ?>', "class": "w15p"},
                {title: '<?php echo app_lang("assets") ?>', "class": "w10p text-center"},
                {title: '<?php echo app_lang("assets_open_work") ?>', "class": "w10p text-center"},
                {title: '<?php echo app_lang("status") ?>', "class": "w10p"},
                {title: '<i data-feather="menu" class="icon-16"></i>', "class": "text-center option w100"}
            ],
            printColumns: [0, 1, 2, 3, 4, 5, 6, 7],
            xlsColumns: [0, 1, 2, 3, 4, 5, 6, 7]
        });
    });
</script>
