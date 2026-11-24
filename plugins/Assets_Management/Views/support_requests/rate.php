<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600&family=Instrument+Serif&display=swap" rel="stylesheet">
<style>
    :root {
        --ink: #1a1c1e;
        --muted: #5c656d;
        --brand: #9b1c1c;
        --card: #fff;
        --shadow: 0 18px 50px rgba(26, 28, 30, 0.08);
        --ring: rgba(155, 28, 28, 0.35);
    }
    #page-content.page-wrapper {
        padding: 0 !important;
        min-height: 100vh;
        background:
            radial-gradient(900px 500px at 10% -10%, rgba(155, 28, 28, 0.08), transparent 55%),
            linear-gradient(180deg, #fbfaf8 0%, #f7f5f2 100%) !important;
        font-family: "DM Sans", system-ui, sans-serif;
        color: var(--ink);
    }
    #content { margin-top: 0 !important; }
    .rate-shell { max-width: 560px; margin: 0 auto; padding: 40px 18px 72px; }
    .rate-card {
        background: var(--card);
        border-radius: 18px;
        box-shadow: var(--shadow);
        padding: 36px 28px 32px;
        text-align: center;
        animation: rise 0.5s ease both;
    }
    .rate-logo { height: 56px; width: auto; max-width: 260px; margin-bottom: 18px; object-fit: contain; }
    .rate-card h1 {
        font-family: "Instrument Serif", Georgia, serif;
        font-weight: 400;
        font-size: 1.9rem;
        margin: 0 0 8px;
    }
    .rate-card > p { color: var(--muted); margin: 0 0 26px; line-height: 1.5; }
    .rating-row {
        display: inline-flex;
        align-items: flex-end;
        justify-content: center;
        gap: 10px;
        margin-bottom: 22px;
        flex-wrap: wrap;
    }
    .rating-option {
        appearance: none;
        border: 0;
        background: transparent;
        padding: 6px 4px;
        cursor: pointer;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 8px;
        border-radius: 14px;
        outline: none;
        transition: transform 0.2s ease;
    }
    .rating-option:focus-visible {
        box-shadow: 0 0 0 3px var(--ring);
    }
    .rating-option img {
        width: 56px;
        height: 56px;
        object-fit: contain;
        filter: grayscale(1);
        opacity: 0.4;
        transform: scale(0.9);
        transition: filter 0.3s ease, opacity 0.3s ease, transform 0.3s ease, drop-shadow 0.3s ease;
        user-select: none;
        -webkit-user-drag: none;
    }
    .rating-option span {
        font-size: 11px;
        color: rgba(92, 101, 109, 0.7);
        transition: color 0.3s ease, font-weight 0.3s ease;
    }
    .rating-option.is-active img,
    .rating-option:hover img {
        opacity: 1;
        transform: scale(1.08);
        filter: drop-shadow(0 8px 14px rgba(26, 28, 30, 0.18));
    }
    .rating-option.is-active span,
    .rating-option:hover span {
        color: var(--ink);
        font-weight: 600;
    }
    .rating-option.is-selected img {
        animation: floaty 2.6s ease-in-out infinite;
    }
    @keyframes floaty {
        0%, 100% { transform: scale(1.05) translateY(0); }
        50% { transform: scale(1.08) translateY(-5px); }
    }
    .rate-card textarea {
        width: 100%;
        min-height: 100px;
        border-radius: 12px;
        border: 1px solid #e4e7ea;
        padding: 12px 14px;
        font-size: 15px;
        margin-bottom: 16px;
        font-family: inherit;
    }
    .rate-card textarea:focus {
        outline: none;
        border-color: rgba(155, 28, 28, 0.4);
        box-shadow: 0 0 0 4px rgba(155, 28, 28, 0.1);
    }
    .rate-card .submit-btn {
        appearance: none;
        border: 0;
        background: linear-gradient(180deg, #b42323, var(--brand));
        color: #fff;
        font-weight: 600;
        padding: 12px 22px;
        border-radius: 999px;
        cursor: pointer;
        box-shadow: 0 10px 24px rgba(155, 28, 28, 0.25);
    }
    .done-msg { color: var(--muted); font-size: 1.05rem; line-height: 1.5; }
    @keyframes rise {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    @media (max-width: 480px) {
        .rate-shell { padding: 20px 12px 48px; }
        .rate-card { padding: 28px 16px 24px; border-radius: 16px; }
        .rating-option img { width: 48px; height: 48px; }
        .rating-row { gap: 4px; width: 100%; justify-content: space-between; }
        .rating-option { flex: 1; min-width: 0; padding: 4px 2px; }
        .rating-option span { font-size: 10px; }
        .rate-card .submit-btn { width: 100%; padding: 14px 18px; }
    }
</style>

<?php
$fluent_base = "https://cdn.jsdelivr.net/gh/microsoft/fluentui-emoji@main/assets";
$ratings = array(
    array("folder" => "Crying face", "file" => "crying_face_3d.png", "label" => "Terrible", "value" => 1),
    array("folder" => "Disappointed face", "file" => "disappointed_face_3d.png", "label" => "Bad", "value" => 2),
    array("folder" => "Neutral face", "file" => "neutral_face_3d.png", "label" => "Okay", "value" => 3),
    array("folder" => "Smiling face", "file" => "smiling_face_3d.png", "label" => "Good", "value" => 4),
    array("folder" => "Grinning face with smiling eyes", "file" => "grinning_face_with_smiling_eyes_3d.png", "label" => "Awesome", "value" => 5),
);
?>

<div id="page-content" class="page-wrapper clearfix">
    <div class="rate-shell">
        <div class="rate-card" id="rate-card">
            <?php if (!empty($logo_url)) { ?>
                <img class="rate-logo" src="<?php echo $logo_url; ?>" alt="Bedita">
            <?php } ?>

            <?php if (!empty($already_rated)) { ?>
                <h1><?php echo app_lang("assets_rating_already_submitted"); ?></h1>
                <p class="done-msg"><?php echo app_lang("assets_rating_thanks"); ?></p>
            <?php } else { ?>
                <h1><?php echo app_lang("assets_rate_support_title"); ?></h1>
                <p><?php echo app_lang("assets_rate_support_intro"); ?></p>

                <?php echo form_open(get_uri("support_requests/save_rating"), array("id" => "support-rating-form", "class" => "general-form", "role" => "form")); ?>
                <input type="hidden" name="token" id="rating-token" value="<?php echo $work->rating_token; ?>" />
                <input type="hidden" name="rating" id="rating-value" value="" data-rule-required="true" data-msg-required="<?php echo app_lang('field_required'); ?>" />

                <div class="rating-row" role="radiogroup" aria-label="Rating">
                    <?php foreach ($ratings as $item) {
                        $src = $fluent_base . "/" . rawurlencode($item["folder"]) . "/3D/" . $item["file"];
                        ?>
                        <button type="button" class="rating-option" role="radio" aria-checked="false"
                                data-value="<?php echo $item["value"]; ?>"
                                aria-label="<?php echo $item["label"]; ?>, <?php echo $item["value"]; ?> out of 5">
                            <img src="<?php echo $src; ?>" alt="<?php echo $item["label"]; ?>" loading="lazy" />
                            <span><?php echo $item["label"]; ?></span>
                        </button>
                    <?php } ?>
                </div>

                <textarea name="rating_comment" placeholder="<?php echo app_lang('assets_rating_comment_placeholder'); ?>"></textarea>
                <button type="submit" class="submit-btn"><?php echo app_lang("assets_submit_rating"); ?></button>
                <?php echo form_close(); ?>
            <?php } ?>
        </div>
    </div>
</div>

<script>
    $(document).ready(function () {
        var $options = $(".rating-option");
        $options.on("click", function () {
            var value = $(this).data("value");
            $("#rating-value").val(value);
            $options.removeClass("is-active is-selected").attr("aria-checked", "false");
            $(this).addClass("is-active is-selected").attr("aria-checked", "true");
        });
        $options.on("mouseenter focus", function () {
            $options.removeClass("is-active");
            $(this).addClass("is-active");
            $(".rating-option.is-selected").addClass("is-active");
        });
        $(".rating-row").on("mouseleave", function () {
            $options.removeClass("is-active");
            $(".rating-option.is-selected").addClass("is-active");
        });

        $("#support-rating-form").appForm({
            isModal: false,
            onSuccess: function (result) {
                $("#rate-card").html(
                    "<h1>" + result.message + "</h1><p class='done-msg'><?php echo app_lang('assets_rating_thanks'); ?></p>"
                );
            }
        });
    });
</script>
