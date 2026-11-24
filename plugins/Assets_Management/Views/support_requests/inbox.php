<div id="page-content" class="page-wrapper clearfix">
    <div class="card">
        <div class="page-title clearfix">
            <h1><?php echo app_lang("assets_support_inbox"); ?></h1>
            <div class="title-button-group">
                <a href="<?php echo $public_form_url; ?>" target="_blank" class="btn btn-default">
                    <i data-feather="external-link" class="icon-16"></i> <?php echo app_lang("assets_public_support_link"); ?>
                </a>
                <button type="button" class="btn btn-default" id="copy-support-link"
                        data-url="<?php echo $public_form_url; ?>">
                    <i data-feather="copy" class="icon-16"></i> <?php echo app_lang("copy"); ?>
                </button>
            </div>
        </div>

        <?php if (!empty($rating_count)) { ?>
            <div class="p15 b-b" style="background:#fbfaf8;">
                <div class="d-flex align-items-center flex-wrap" style="gap:18px;">
                    <div>
                        <div class="text-off text-uppercase" style="font-size:11px;letter-spacing:.06em;"><?php echo app_lang("assets_rating"); ?></div>
                        <div style="font-size:28px;font-weight:700;line-height:1.1;"><?php echo $rating_avg; ?><span style="font-size:14px;font-weight:500;color:#5c656d;"> / 5</span></div>
                    </div>
                    <div class="text-off"><?php echo $rating_count; ?> <?php echo $rating_count == 1 ? "rating" : "ratings"; ?> received — shown in the <strong>Rating</strong> column below.</div>
                </div>
            </div>
        <?php } ?>

        <div class="table-responsive">
            <table id="support-inbox-table" class="display" cellspacing="0" width="100%"></table>
        </div>
    </div>
</div>

<script type="text/javascript">
    $(document).ready(function () {
        $("#support-inbox-table").appTable({
            source: '<?php echo_uri("support_inbox/list_data"); ?>',
            order: [[0, "desc"]],
            columns: [
                {title: "Ref", "class": "w60"},
                {title: "<?php echo app_lang("title"); ?>"},
                {title: "<?php echo app_lang("assets_requester"); ?>"},
                {title: "<?php echo app_lang("location"); ?>"},
                {title: "<?php echo app_lang("assets_asset_tag_id"); ?>"},
                {title: "<?php echo app_lang("assets_severity"); ?>", "class": "w90"},
                {title: "<?php echo app_lang("status"); ?>", "class": "w90"},
                {title: "<?php echo app_lang("assets_rating"); ?>", "class": "w120"},
                {title: "<?php echo app_lang("file"); ?>", "class": "w120"},
                {title: "<?php echo app_lang("date"); ?>"},
                {title: "<?php echo app_lang("task"); ?>", "class": "w80"}
            ],
            onInitComplete: function () {
                feather.replace();
            },
            onDrawCallback: function () {
                feather.replace();
            }
        });

        $("#copy-support-link").on("click", function () {
            var url = $(this).data("url");
            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(url).then(function () {
                    appAlert.success("<?php echo app_lang('assets_link_copied'); ?>", {duration: 3000});
                });
            } else {
                window.prompt("<?php echo app_lang('assets_public_support_link'); ?>", url);
            }
        });
    });
</script>
