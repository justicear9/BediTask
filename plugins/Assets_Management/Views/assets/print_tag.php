<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo app_lang("assets_print_tag"); ?></title>
    <style>
        :root {
            --ink: #0b1f2a;
            --accent: #0f6b5c;
            --muted: #5b6b73;
            --rule: #c9d4db;
            --paper: #ffffff;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            background: #e8eef1;
            color: var(--ink);
            font-family: "Avenir Next", "Segoe UI", "Helvetica Neue", Helvetica, Arial, sans-serif;
        }

        .toolbar {
            position: sticky;
            top: 0;
            z-index: 5;
            display: flex;
            gap: 10px;
            align-items: center;
            justify-content: space-between;
            padding: 14px 18px;
            background: rgba(11, 31, 42, 0.94);
            color: #fff;
        }

        .toolbar h1 { margin: 0; font-size: 15px; font-weight: 600; }
        .toolbar .meta { opacity: 0.75; font-size: 12px; }
        .toolbar .actions { display: flex; gap: 8px; }

        .btn {
            appearance: none;
            border: 0;
            border-radius: 8px;
            padding: 9px 14px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
        }
        .btn-print { background: #1ec9a7; color: #06241f; }
        .btn-close { background: rgba(255,255,255,0.12); color: #fff; }

        .sheet {
            padding: 28px 18px 60px;
            display: flex;
            flex-wrap: wrap;
            gap: 18px;
            justify-content: center;
        }

        /* 2.25in × 1.25in sticker */
        .tag {
            width: 2.25in;
            height: 1.25in;
            background: var(--paper);
            border: 1px solid var(--rule);
            border-radius: 0.06in;
            box-shadow: 0 10px 28px rgba(11, 31, 42, 0.12);
            overflow: hidden;
            position: relative;
            page-break-inside: avoid;
            break-inside: avoid;
        }

        .accent-bar {
            position: absolute;
            left: 0; top: 0; bottom: 0;
            width: 0.04in;
            background: linear-gradient(180deg, var(--accent), #083f38);
        }

        .tag-inner {
            height: 100%;
            padding: 0.06in 0.09in 0.05in 0.11in;
            display: flex;
            flex-direction: column;
            gap: 0.02in;
        }

        .brand {
            font-size: 6.5pt;
            font-weight: 800;
            letter-spacing: 0.01em;
            color: var(--accent);
            line-height: 1;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            flex: 0 0 auto;
        }

        .asset-code {
            font-family: "SF Mono", "Menlo", "Consolas", monospace;
            font-size: 9.5pt;
            font-weight: 800;
            letter-spacing: 0.02em;
            color: var(--ink);
            line-height: 1;
            flex: 0 0 auto;
        }

        /* Barcode is the hero */
        .barcode {
            flex: 1 1 auto;
            line-height: 0;
            overflow: hidden;
            display: flex;
            align-items: center;
            min-height: 0.42in;
            margin: 0.02in 0;
        }

        .barcode .barcode-img,
        .barcode svg {
            width: 100%;
            height: 100%;
            max-height: 0.52in;
            display: block;
        }

        .tag-foot {
            flex: 0 0 auto;
            display: flex;
            align-items: baseline;
            justify-content: space-between;
            gap: 0.08in;
            min-width: 0;
            font-size: 6.5pt;
            line-height: 1.1;
            white-space: nowrap;
        }

        .tag-foot .loc {
            color: var(--ink);
            font-weight: 700;
            overflow: hidden;
            text-overflow: ellipsis;
            min-width: 0;
        }

        .tag-foot .status {
            color: var(--muted);
            flex: 0 0 auto;
        }

        @media print {
            @page {
                size: 2.25in 1.25in;
                margin: 0;
            }
            body { background: #fff; }
            .toolbar { display: none !important; }
            .sheet { padding: 0; gap: 0; display: block; }
            .tag {
                width: 2.25in;
                height: 1.25in;
                border: 0;
                border-radius: 0;
                box-shadow: none;
                page-break-after: always;
                break-after: page;
            }
            .tag:last-child {
                page-break-after: auto;
                break-after: auto;
            }
        }
    </style>
</head>
<body>
    <div class="toolbar no-print">
        <div>
            <h1><?php echo app_lang("assets_print_tag"); ?></h1>
            <div class="meta"><?php echo app_lang("assets_tag_ready"); ?> · 2.25″ × 1.25″</div>
        </div>
        <div class="actions">
            <button type="button" class="btn btn-print" onclick="window.print()"><?php echo app_lang("assets_print_now"); ?></button>
            <button type="button" class="btn btn-close" onclick="window.close()"><?php echo app_lang("assets_close_preview"); ?></button>
        </div>
    </div>

    <div class="sheet">
        <?php
        $copies = isset($copies) ? intval($copies) : 1;
        if ($copies < 1) {
            $copies = 1;
        }

        foreach ($assets as $asset) {
            $barcode_html = assets_management_barcode_img($asset->asset_code, 2, 56);
            $location = !empty($asset->asset_location_name)
                ? $asset->asset_location_name
                : app_lang("assets_no_location");
            $status_label = (!empty($asset->employee_name) || !empty($asset->assigned_to_name) || !empty($asset->department))
                ? app_lang("assets_assigned_status")
                : app_lang("assets_unassigned");

            for ($i = 0; $i < $copies; $i++) {
                ?>
                <div class="tag">
                    <div class="accent-bar"></div>
                    <div class="tag-inner">
                        <div class="brand">Bedita Pharmaceuticals</div>
                        <div class="asset-code"><?php echo esc($asset->asset_code); ?></div>
                        <div class="barcode"><?php echo $barcode_html; ?></div>
                        <div class="tag-foot">
                            <span class="loc"><?php echo esc($location); ?></span>
                            <span class="status"><?php echo esc($status_label); ?></span>
                        </div>
                    </div>
                </div>
                <?php
            }
        }
        ?>
    </div>

    <?php if (!empty($auto_print)) { ?>
        <script>window.addEventListener("load", function () { setTimeout(function(){ window.print(); }, 250); });</script>
    <?php } ?>
</body>
</html>
