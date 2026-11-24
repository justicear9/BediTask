<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700&family=Instrument+Serif:ital@0;1&display=swap" rel="stylesheet">
<style>
    :root {
        --ink: #1a1c1e;
        --muted: #5c656d;
        --line: #e4e7ea;
        --paper: #f7f5f2;
        --card: #ffffff;
        --brand: #9b1c1c;
        --brand-deep: #6f1010;
        --brand-soft: #f8ecec;
        --ok: #0f6b5c;
        --shadow: 0 18px 50px rgba(26, 28, 30, 0.08);
        --radius: 18px;
        --safe-b: env(safe-area-inset-bottom, 0px);
    }
    #page-content.page-wrapper {
        padding: 0 !important;
        background:
            radial-gradient(900px 480px at 10% -10%, rgba(155, 28, 28, 0.10), transparent 55%),
            radial-gradient(700px 400px at 100% 0%, rgba(15, 107, 92, 0.08), transparent 50%),
            linear-gradient(180deg, #fbfaf8 0%, var(--paper) 100%) !important;
        min-height: 100vh;
        font-family: "DM Sans", system-ui, sans-serif;
        color: var(--ink);
        -webkit-font-smoothing: antialiased;
    }
    #content { margin-top: 0 !important; }
    .sr-shell {
        max-width: 720px;
        margin: 0 auto;
        padding: 28px 16px calc(40px + var(--safe-b));
    }
    .sr-brand {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 20px;
        animation: rise 0.6s ease both;
    }
    .sr-brand img { height: 52px; width: auto; max-width: 240px; object-fit: contain; }
    .sr-brand-text {
        font-size: 12px;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        color: var(--muted);
        font-weight: 600;
    }
    .sr-card {
        background: var(--card);
        border: 1px solid rgba(26, 28, 30, 0.06);
        border-radius: var(--radius);
        box-shadow: var(--shadow);
        overflow: hidden;
        animation: rise 0.7s ease 0.05s both;
    }
    .sr-hero {
        padding: 28px 28px 18px;
        border-bottom: 1px solid var(--line);
        background: linear-gradient(135deg, rgba(155, 28, 28, 0.06), transparent 45%), linear-gradient(180deg, #fff, #fcfbfa);
    }
    .sr-hero h1 {
        margin: 0 0 8px;
        font-family: "Instrument Serif", Georgia, serif;
        font-weight: 400;
        font-size: clamp(1.7rem, 6vw, 2.45rem);
        line-height: 1.15;
        letter-spacing: -0.02em;
    }
    .sr-hero p {
        margin: 0;
        color: var(--muted);
        font-size: 0.98rem;
        line-height: 1.55;
        max-width: 40ch;
    }
    .sr-body { padding: 8px 28px 28px; }
    .sr-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 0 14px; }
    .sr-form .form-group { margin: 14px 0; }
    .sr-form .form-group.full { grid-column: 1 / -1; }
    .sr-form label {
        display: block;
        font-size: 13px;
        font-weight: 600;
        color: var(--ink);
        margin-bottom: 7px;
    }
    .sr-form label .opt { font-weight: 500; color: var(--muted); }
    .sr-form .form-control {
        width: 100%;
        border: 1px solid var(--line);
        border-radius: 12px;
        min-height: 48px;
        height: 48px;
        padding: 12px 14px;
        font-size: 16px; /* prevents iOS zoom */
        font-family: inherit;
        background: #fff;
        color: var(--ink);
        box-shadow: none;
        appearance: none;
        -webkit-appearance: none;
    }
    .sr-form textarea.form-control {
        min-height: 120px;
        height: auto;
        resize: vertical;
        line-height: 1.5;
        padding-right: 14px;
    }
    .sr-form .form-control:focus {
        outline: none;
        border-color: rgba(155, 28, 28, 0.45);
        box-shadow: 0 0 0 4px rgba(155, 28, 28, 0.10);
    }
    /* Searchable location — same look as other inputs */
    .sr-loc {
        position: relative;
    }
    .sr-loc .form-control {
        padding-right: 40px;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%235c656d' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 14px center;
        background-size: 16px;
    }
    .sr-loc-menu {
        display: none;
        position: absolute;
        left: 0;
        right: 0;
        top: calc(100% + 4px);
        z-index: 40;
        max-height: 240px;
        overflow-y: auto;
        background: #fff;
        border: 1px solid var(--line);
        border-radius: 12px;
        box-shadow: var(--shadow);
        padding: 6px 0;
    }
    .sr-loc-menu.open { display: block; }
    .sr-loc-item {
        display: block;
        width: 100%;
        border: 0;
        background: transparent;
        text-align: left;
        padding: 11px 14px;
        font-size: 15px;
        font-family: inherit;
        color: var(--ink);
        cursor: pointer;
    }
    .sr-loc-item:hover,
    .sr-loc-item.active {
        background: var(--brand-soft);
        color: var(--brand-deep);
    }
    .sr-loc-empty {
        padding: 12px 14px;
        color: var(--muted);
        font-size: 14px;
    }
    .severity { display: grid; grid-template-columns: repeat(4, 1fr); gap: 8px; }
    .severity input { position: absolute; opacity: 0; pointer-events: none; }
    .severity label {
        margin: 0;
        border: 1px solid var(--line);
        border-radius: 12px;
        padding: 12px 6px;
        text-align: center;
        cursor: pointer;
        font-size: 13px;
        font-weight: 600;
        background: #fff;
        -webkit-tap-highlight-color: transparent;
        min-height: 64px;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }
    .severity label span {
        display: block;
        font-size: 11px;
        font-weight: 500;
        color: var(--muted);
        margin-top: 2px;
    }
    .severity input:checked + label {
        border-color: var(--brand);
        background: var(--brand-soft);
        color: var(--brand-deep);
        box-shadow: inset 0 0 0 1px rgba(155, 28, 28, 0.15);
    }
    .upload-panel {
        border: 1px dashed #c9ced3;
        border-radius: 14px;
        padding: 14px;
        background: #fbfcfd;
    }
    .upload-panel .hint { color: var(--muted); font-size: 13px; margin: 8px 0 0; }
    .sr-actions {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        margin-top: 18px;
        padding-top: 4px;
        flex-wrap: wrap;
    }
    .btn-submit {
        appearance: none;
        border: 0;
        background: linear-gradient(180deg, #b42323, var(--brand));
        color: #fff;
        font-weight: 600;
        font-size: 16px;
        padding: 14px 24px;
        border-radius: 999px;
        cursor: pointer;
        box-shadow: 0 10px 24px rgba(155, 28, 28, 0.28);
        -webkit-tap-highlight-color: transparent;
    }
    .privacy { font-size: 12px; color: var(--muted); max-width: 28ch; line-height: 1.4; }
    .hp-field { position: absolute; left: -10000px; width: 1px; height: 1px; overflow: hidden; }
    .sr-success { text-align: center; padding: 48px 24px; animation: rise 0.5s ease both; }
    .sr-success h2 {
        font-family: "Instrument Serif", Georgia, serif;
        font-weight: 400;
        font-size: clamp(1.5rem, 5vw, 2rem);
        margin: 12px 0 8px;
    }
    .sr-success p { color: var(--muted); margin: 0 auto; max-width: 36ch; line-height: 1.55; }
    .check {
        width: 56px;
        height: 56px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: rgba(15, 107, 92, 0.12);
        color: var(--ok);
        font-size: 28px;
    }
    @keyframes rise {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    /* Mobile */
    @media (max-width: 640px) {
        .sr-shell { padding: 16px 12px calc(28px + var(--safe-b)); }
        .sr-brand { margin-bottom: 14px; }
        .sr-brand img { height: 36px; }
        .sr-card { border-radius: 16px; }
        .sr-hero { padding: 22px 18px 14px; }
        .sr-body { padding: 4px 18px 20px; }
        .sr-grid { grid-template-columns: 1fr; gap: 0; }
        .sr-form .form-group { margin: 12px 0; }
        .severity { grid-template-columns: 1fr 1fr; gap: 8px; }
        .severity label { min-height: 58px; font-size: 12px; padding: 10px 6px; }
        .sr-actions {
            flex-direction: column-reverse;
            align-items: stretch;
            gap: 10px;
            position: sticky;
            bottom: 0;
            background: linear-gradient(180deg, rgba(255,255,255,0), #fff 28%);
            padding: 18px 0 calc(8px + var(--safe-b));
            margin-top: 8px;
        }
        .privacy { max-width: none; text-align: center; }
        .btn-submit { width: 100%; padding: 15px 18px; }
        .upload-panel .btn, .upload-panel button { width: 100%; justify-content: center; }
        .g-recaptcha { transform-origin: left top; }
    }
</style>

<div id="page-content" class="page-wrapper clearfix">
    <div class="sr-shell">
        <div class="sr-brand">
            <?php if (!empty($logo_url)) { ?>
                <img src="<?php echo $logo_url; ?>" alt="Bedita Pharmaceuticals">
            <?php } ?>
            <div class="sr-brand-text">IT Support</div>
        </div>

        <div id="support-request-form-container" class="sr-card">
            <?php echo form_open(get_uri("support_requests/save"), array("id" => "support-request-form", "class" => "general-form sr-form", "role" => "form")); ?>
            <div id="support-dropzone" class="post-dropzone">
                <div class="sr-hero">
                    <h1><?php echo app_lang("assets_support_hero_title"); ?></h1>
                    <p><?php echo app_lang("assets_support_request_intro"); ?></p>
                </div>

                <div class="sr-body">
                    <input type="hidden" name="form_token" value="<?php echo $form_token; ?>" />
                    <input type="hidden" name="form_loaded_at" value="<?php echo $form_loaded_at; ?>" />

                    <div class="hp-field" aria-hidden="true">
                        <label for="company_website">Website</label>
                        <input type="text" name="company_website" id="company_website" value="" tabindex="-1" autocomplete="off" />
                    </div>

                    <div class="sr-grid">
                        <div class="form-group">
                            <label for="public_name"><?php echo app_lang("your_name"); ?></label>
                            <?php
                            echo form_input(array(
                                "id" => "public_name",
                                "name" => "public_name",
                                "class" => "form-control",
                                "placeholder" => "Full name",
                                "autofocus" => true,
                                "autocomplete" => "name",
                                "data-rule-required" => true,
                                "data-msg-required" => app_lang("field_required"),
                            ));
                            ?>
                        </div>
                        <div class="form-group">
                            <label for="public_phone"><?php echo app_lang("phone"); ?></label>
                            <?php
                            echo form_input(array(
                                "id" => "public_phone",
                                "name" => "public_phone",
                                "class" => "form-control",
                                "placeholder" => "0XX XXX XXXX",
                                "type" => "tel",
                                "inputmode" => "tel",
                                "autocomplete" => "tel",
                                "data-rule-required" => true,
                                "data-msg-required" => app_lang("field_required"),
                            ));
                            ?>
                        </div>
                        <div class="form-group">
                            <label for="location_search"><?php echo app_lang("location"); ?></label>
                            <div class="sr-loc">
                                <input type="hidden" name="location_id" id="support_location_id" value=""
                                       data-rule-required="true" data-msg-required="<?php echo app_lang('field_required'); ?>" />
                                <input type="text" id="location_search" class="form-control"
                                       placeholder="<?php echo app_lang('assets_select_location'); ?>"
                                       autocomplete="off" inputmode="search" />
                                <div class="sr-loc-menu" id="location_menu" role="listbox"></div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="asset_tag"><?php echo app_lang("assets_asset_tag_id"); ?> <span class="opt">(optional)</span></label>
                            <?php
                            echo form_input(array(
                                "id" => "asset_tag",
                                "name" => "asset_tag",
                                "class" => "form-control",
                                "placeholder" => "e.g. BPL-ASH-001",
                                "autocomplete" => "off",
                            ));
                            ?>
                            <input type="hidden" name="asset_id" id="support_asset_id" value="" />
                        </div>
                        <div class="form-group full">
                            <label><?php echo app_lang("assets_severity"); ?></label>
                            <div class="severity">
                                <input type="radio" name="severity" id="sev_low" value="low">
                                <label for="sev_low">Low<span>Can wait</span></label>
                                <input type="radio" name="severity" id="sev_medium" value="medium" checked>
                                <label for="sev_medium">Medium<span>Normal</span></label>
                                <input type="radio" name="severity" id="sev_high" value="high">
                                <label for="sev_high">High<span>Blocking work</span></label>
                                <input type="radio" name="severity" id="sev_urgent" value="urgent">
                                <label for="sev_urgent">Urgent<span>Critical now</span></label>
                            </div>
                        </div>
                        <div class="form-group full">
                            <label for="issue"><?php echo app_lang("assets_describe_issue"); ?></label>
                            <?php
                            echo form_textarea(array(
                                "id" => "issue",
                                "name" => "issue",
                                "class" => "form-control",
                                "placeholder" => app_lang("assets_describe_issue_placeholder"),
                                "rows" => 4,
                                "data-rule-required" => true,
                                "data-msg-required" => app_lang("field_required"),
                            ));
                            ?>
                        </div>
                        <div class="form-group full">
                            <label><?php echo app_lang("assets_attach_media"); ?> <span class="opt">(optional)</span></label>
                            <div class="upload-panel">
                                <?php echo view("includes/dropzone_preview"); ?>
                                <?php echo view("includes/upload_button", array(
                                    "upload_button_text" => app_lang("assets_upload_photo_or_video"),
                                    "hide_recording" => true
                                )); ?>
                                <p class="hint"><?php echo app_lang("assets_attach_media_help"); ?></p>
                            </div>
                        </div>
                    </div>

                    <div><?php echo view("signin/re_captcha"); ?></div>

                    <div class="sr-actions">
                        <div class="privacy"><?php echo app_lang("assets_support_privacy_note"); ?></div>
                        <button type="submit" class="btn-submit"><?php echo app_lang("assets_send_request"); ?></button>
                    </div>
                </div>
            </div>
            <?php echo form_close(); ?>
        </div>
    </div>
</div>

<script type="text/javascript">
    $(document).ready(function () {
        var locations = <?php
            $loc_js = array();
            foreach ($locations_dropdown as $id => $title) {
                if ($id === "" || $id === null) {
                    continue;
                }
                $loc_js[] = array("id" => (string) $id, "text" => $title);
            }
            echo json_encode($loc_js);
        ?>;

        var $search = $("#location_search");
        var $hidden = $("#support_location_id");
        var $menu = $("#location_menu");
        var activeIndex = -1;

        function renderMenu(query) {
            var q = (query || "").toLowerCase().trim();
            var matches = locations.filter(function (item) {
                return !q || item.text.toLowerCase().indexOf(q) !== -1;
            });

            if (!matches.length) {
                $menu.html("<div class='sr-loc-empty'>No locations found</div>").addClass("open");
                activeIndex = -1;
                return;
            }

            var html = matches.map(function (item, idx) {
                return "<button type='button' class='sr-loc-item' role='option' data-id='" + item.id + "' data-text='" +
                    $("<div>").text(item.text).html() + "' data-index='" + idx + "'>" +
                    $("<div>").text(item.text).html() + "</button>";
            }).join("");
            $menu.html(html).addClass("open");
            activeIndex = -1;
        }

        function pickLocation(id, text) {
            $hidden.val(id).trigger("change");
            $search.val(text);
            $menu.removeClass("open").empty();
            activeIndex = -1;
        }

        function clearIfNotMatched() {
            var typed = $search.val().trim().toLowerCase();
            if (!typed) {
                $hidden.val("");
                return;
            }
            var exact = locations.find(function (item) {
                return item.text.toLowerCase() === typed;
            });
            if (exact) {
                pickLocation(exact.id, exact.text);
            } else if (!$hidden.val()) {
                $search.val("");
            } else {
                // restore selected label if user typed garbage then blurred
                var selected = locations.find(function (item) {
                    return item.id === String($hidden.val());
                });
                if (selected) {
                    $search.val(selected.text);
                }
            }
        }

        $search.on("focus click", function () {
            renderMenu($search.val());
        });

        $search.on("input", function () {
            $hidden.val("");
            renderMenu($search.val());
        });

        $menu.on("mousedown", ".sr-loc-item", function (e) {
            e.preventDefault();
            pickLocation($(this).data("id"), $(this).data("text"));
        });

        $search.on("keydown", function (e) {
            var $items = $menu.find(".sr-loc-item");
            if (!$menu.hasClass("open") && (e.key === "ArrowDown" || e.key === "Enter")) {
                renderMenu($search.val());
                return;
            }
            if (e.key === "ArrowDown") {
                e.preventDefault();
                activeIndex = Math.min(activeIndex + 1, $items.length - 1);
            } else if (e.key === "ArrowUp") {
                e.preventDefault();
                activeIndex = Math.max(activeIndex - 1, 0);
            } else if (e.key === "Enter") {
                if (activeIndex >= 0 && $items.eq(activeIndex).length) {
                    e.preventDefault();
                    $items.eq(activeIndex).trigger("mousedown");
                }
            } else if (e.key === "Escape") {
                $menu.removeClass("open");
            }
            $items.removeClass("active");
            if (activeIndex >= 0) {
                $items.eq(activeIndex).addClass("active");
            }
        });

        $search.on("blur", function () {
            setTimeout(function () {
                $menu.removeClass("open");
                clearIfNotMatched();
            }, 120);
        });

        $(document).on("click", function (e) {
            if (!$(e.target).closest(".sr-loc").length) {
                $menu.removeClass("open");
            }
        });

        $("#support-request-form").appForm({
            isModal: false,
            onSuccess: function (result) {
                $("#support-request-form-container").html(
                    "<div class='sr-success'>" +
                    "<div class='check'>✓</div>" +
                    "<h2>" + result.message + "</h2>" +
                    "<p><?php echo app_lang('assets_support_request_thanks'); ?></p>" +
                    "</div>"
                );
                window.scrollTo({ top: 0, behavior: "smooth" });
            }
        });
    });
</script>
