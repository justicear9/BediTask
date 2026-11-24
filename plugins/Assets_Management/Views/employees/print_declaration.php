<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo app_lang("assets_declaration_form"); ?></title>
    <style>
        :root {
            --ink: #111;
            --muted: #444;
            --line: #222;
            --accent: #0f6b5c;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            background: #e8eef1;
            color: var(--ink);
            font-family: "Times New Roman", Times, Georgia, serif;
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
            font-family: "Avenir Next", "Segoe UI", Helvetica, Arial, sans-serif;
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
            font-family: inherit;
        }
        .btn-print { background: #1ec9a7; color: #06241f; }
        .btn-close { background: rgba(255,255,255,0.12); color: #fff; }

        .sheet {
            padding: 24px 16px 48px;
            display: flex;
            justify-content: center;
        }

        .page {
            width: 210mm;
            min-height: 297mm;
            background: #fff;
            padding: 18mm 18mm 16mm;
            box-shadow: 0 12px 36px rgba(11, 31, 42, 0.14);
            position: relative;
        }

        .brand {
            text-align: center;
            margin-bottom: 10px;
        }

        .brand-mark {
            display: inline-block;
            font-family: "Avenir Next", "Segoe UI", Helvetica, Arial, sans-serif;
            font-size: 22pt;
            font-weight: 800;
            color: var(--accent);
            letter-spacing: 0.04em;
            line-height: 1;
        }

        .brand-name {
            margin-top: 2px;
            font-family: "Avenir Next", "Segoe UI", Helvetica, Arial, sans-serif;
            font-size: 11pt;
            font-weight: 700;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: var(--accent);
        }

        .title {
            text-align: center;
            font-size: 22pt;
            font-weight: 700;
            margin: 14px 0 18px;
            letter-spacing: 0.01em;
        }

        .intro {
            font-size: 12pt;
            line-height: 1.55;
            margin-bottom: 16px;
        }

        .fill {
            display: inline-block;
            min-width: 2.4in;
            border-bottom: 1px solid var(--line);
            padding: 0 4px 1px;
            font-weight: 700;
            text-transform: uppercase;
        }

        .fill.short { min-width: 2.1in; }

        .section-title {
            text-align: center;
            font-size: 13pt;
            font-weight: 700;
            margin: 8px 0 10px;
        }

        table.assets {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 18px;
            font-size: 11.5pt;
        }

        table.assets th,
        table.assets td {
            border: 1px solid var(--line);
            padding: 7px 8px;
            vertical-align: middle;
        }

        table.assets th {
            text-align: center;
            font-weight: 700;
            background: #f7f7f7;
        }

        table.assets td.num {
            width: 0.55in;
            text-align: center;
        }

        table.assets td.tag {
            width: 1.7in;
            font-family: "SF Mono", Menlo, Consolas, monospace;
            font-size: 10.5pt;
            font-weight: 700;
        }

        .undertaking-title {
            text-align: center;
            font-size: 12.5pt;
            font-weight: 700;
            margin: 4px 0 10px;
        }

        .undertaking {
            font-size: 10.5pt;
            line-height: 1.45;
            margin: 0 0 18px;
            padding-left: 1.15em;
        }

        .undertaking li {
            margin-bottom: 7px;
        }

        .sign-block {
            margin-top: 10px;
            font-size: 12pt;
            line-height: 1.9;
        }

        .sign-row {
            display: flex;
            gap: 18px;
            align-items: baseline;
            margin-bottom: 6px;
        }

        .sign-label {
            width: 0.95in;
            flex: 0 0 auto;
        }

        .sign-line {
            flex: 1 1 auto;
            border-bottom: 1px solid var(--line);
            min-height: 1.15em;
            font-weight: 700;
            text-transform: uppercase;
            padding: 0 4px;
        }

        .sign-line.date {
            max-width: 1.6in;
            flex: 0 0 1.6in;
            text-transform: none;
            font-weight: 600;
        }

        .company-footer {
            position: absolute;
            left: 18mm;
            right: 18mm;
            bottom: 10mm;
            font-family: "Avenir Next", "Segoe UI", Helvetica, Arial, sans-serif;
            font-size: 6.5pt;
            color: var(--muted);
            text-align: center;
            line-height: 1.35;
            border-top: 1px solid #ccc;
            padding-top: 6px;
        }

        @media print {
            @page {
                size: A4;
                margin: 12mm;
            }
            body { background: #fff; }
            .toolbar { display: none !important; }
            .sheet { padding: 0; }
            .page {
                width: auto;
                min-height: auto;
                padding: 0;
                box-shadow: none;
            }
            .company-footer {
                position: fixed;
                left: 12mm;
                right: 12mm;
                bottom: 8mm;
            }
        }
    </style>
</head>
<body>
    <div class="toolbar no-print">
        <div>
            <h1><?php echo app_lang("assets_declaration_form"); ?></h1>
            <div class="meta"><?php echo esc(trim($employee->first_name . " " . $employee->last_name)); ?></div>
        </div>
        <div class="actions">
            <button type="button" class="btn btn-print" onclick="window.print()"><?php echo app_lang("assets_print_now"); ?></button>
            <button type="button" class="btn btn-close" onclick="window.close()"><?php echo app_lang("assets_close_preview"); ?></button>
        </div>
    </div>

    <?php
    $full_name = trim($employee->first_name . " " . $employee->last_name);
    $job_title = !empty($employee->job_title) ? $employee->job_title : "________________";
    $rows = max(5, count($assets));
    $today = format_to_date(get_current_utc_time());
    $it_email = "support@beditapharma.com";
    ?>

    <div class="sheet">
        <div class="page">
            <div class="brand">
                <div class="brand-mark">BP</div>
                <div class="brand-name">Bedita Pharmaceuticals</div>
            </div>

            <div class="title">Asset declaration Form</div>

            <p class="intro">
                I <span class="fill"><?php echo esc($full_name); ?></span>
                working at Bedita Pharmaceuticals as
                <span class="fill short"><?php echo esc($job_title); ?></span>
                has been allotted the following asset(s) to enhance the performance of my duties.
            </p>

            <div class="section-title">List of Assets Allotted</div>

            <table class="assets">
                <thead>
                    <tr>
                        <th>Number</th>
                        <th>Asset</th>
                        <th>Asset Tag</th>
                    </tr>
                </thead>
                <tbody>
                    <?php for ($i = 0; $i < $rows; $i++) {
                        $asset = isset($assets[$i]) ? $assets[$i] : null;
                        ?>
                        <tr>
                            <td class="num"><?php echo $i + 1; ?></td>
                            <td><?php echo $asset ? esc($asset->asset_name) : "&nbsp;"; ?></td>
                            <td class="tag"><?php echo $asset ? esc($asset->asset_code) : "&nbsp;"; ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>

            <div class="undertaking-title">UNDERTAKING</div>
            <ol class="undertaking">
                <li>That the asset(s) will be used for official purposes only and remain the property of Bedita Pharmaceuticals.</li>
                <li>That I am accountable for any theft, damage, or loss of the asset(s) and may be liable to pay for replacement or have the cost deducted from my salary.</li>
                <li>That necessary checks have been performed on the asset(s) and any malfunction will be reported within 24 hours to <?php echo esc($it_email); ?>.</li>
                <li>That I will not take the asset(s) to any outside vendor for repair without written permission from Bedita Pharmaceuticals.</li>
                <li>That upon leaving the company, I will return the equipment to the Bedita Head Office at my own expense.</li>
                <li>That I will not take the asset(s) outside company confines without permission.</li>
            </ol>

            <div class="sign-block">
                <div class="sign-row">
                    <div class="sign-label">Name:</div>
                    <div class="sign-line"><?php echo esc($full_name); ?></div>
                </div>
                <div class="sign-row">
                    <div class="sign-label">Signature:</div>
                    <div class="sign-line">&nbsp;</div>
                </div>
                <div class="sign-row">
                    <div class="sign-label">Date:</div>
                    <div class="sign-line date"><?php echo esc($today); ?></div>
                </div>
            </div>

            <div class="company-footer">
                Bedita Pharmaceuticals · Wholesale &amp; Retail · info@beditapharma.com · www.beditapharma.com
            </div>
        </div>
    </div>

    <?php if (!empty($auto_print)) { ?>
        <script>window.addEventListener("load", function () { setTimeout(function () { window.print(); }, 250); });</script>
    <?php } ?>
</body>
</html>
