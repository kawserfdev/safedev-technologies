<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Invoice - {{ $order->order_number }}</title>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>

    <style>
        :root {
            --primary-dark: #1e1e1e;
            --primary-blue: #fec418;
            --primary-ink: #946600;
            --soft-blue: #fef9e7;
            --line: #ebe7dc;
            --muted: #5c5952;
            --success: #1a8a4c;
            --danger: #c0392b;
        }

        * { box-sizing: border-box; }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0; padding: 20px;
            background-color: #eef1f6;
            display: flex; justify-content: center;
            color: #24324a;
        }

        @page { size: A4; margin: 0; }

        @media print {
            .no-print { display: none !important; }
            body { background-color: #fff !important; padding: 0 !important; }
            .invoice-container {
                box-shadow: none !important; border: none !important;
                width: 210mm !important; height: 297mm !important;
                margin: 0 !important; padding: 0 !important;
            }
            .header, .footer, thead tr, .total-row td, .status-pill { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        }

        .invoice-container {
            width: 210mm;
            min-height: 297mm;
            background-color: #fff;
            box-shadow: 0 20px 50px rgba(30, 30, 30, 0.12);
            position: relative;
            display: flex;
            flex-direction: column;
            margin: 0 auto;
        }

        .header {
            background-color: var(--primary-dark);
            color: white;
            padding: 50px 50px 56px 50px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 6px solid var(--primary-blue);
        }

        .header h1 { font-size: 32px; margin: 0; text-transform: uppercase; }
        .header h2 { font-size: 55px; margin: 0; font-weight: 800; letter-spacing: 2px; color: #fff; }
        .header h2 span { display: block; width: 70px; height: 4px; margin: 10px 0 0 auto; background: var(--primary-blue); border-radius: 4px; }
        .header p { margin: 5px 0; color: rgba(255, 255, 255, 0.85); font-size: 14px; }

        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            padding: 40px 50px;
            gap: 50px;
        }

        .info-box h3 { color: var(--primary-ink); border-bottom: 2px solid var(--line); padding-bottom: 8px; font-size: 14px; letter-spacing: 1.5px; margin: 0 0 12px; text-transform: uppercase; }
        .info-box p { font-size: 15px; color: #3d4a5c; line-height: 1.6; margin: 5px 0; }
        .info-box strong { color: var(--primary-dark); }
        .status-pill { display: inline-block; padding: 2px 10px; border-radius: 20px; font-size: 12px; font-weight: 700; letter-spacing: .5px; }
        .status-pill.paid { background: #e6f7ee; color: var(--success); }
        .status-pill.due { background: #fde8e8; color: var(--danger); }

        .table-container { padding: 10px 50px; flex-grow: 1; }
        table { width: 100%; border-collapse: collapse; }
        thead tr { background-color: var(--primary-dark); color: white; }
        th { padding: 15px; text-align: left; font-size: 13px; letter-spacing: 1px; text-transform: uppercase; }
        td { padding: 15px; border-bottom: 1px solid var(--line); vertical-align: top; font-size: 15px; }

        .description-text { white-space: pre-line; color: #24324a; line-height: 1.6; }

        .calculation-area { display: flex; justify-content: flex-end; padding: 20px 50px; }
        .calc-table { width: 320px; }
        .calc-table tr td { padding: 10px 14px; border: none; font-size: 15px; }
        .bg-gray { background-color: #f5f7fb; font-weight: 600; color: var(--muted); width: 60%; }
        .bg-light { background-color: #fbfcfe; text-align: right; font-weight: 700; color: var(--primary-dark); }
        .total-row td { background-color: var(--primary-blue) !important; color: var(--primary-dark) !important; font-weight: bold; font-size: 18px; }

        .signature-wrapper { padding: 40px 50px; display: flex; justify-content: flex-end; }
        .signature-box { text-align: center; width: 220px; position: relative; color: var(--muted); font-size: 14px; }
        .sig-line { border-top: 2px solid var(--primary-dark); margin-bottom: 8px; }

        .sig-image {
            max-width: 150px;
            max-height: 60px;
            position: absolute;
            bottom: 30px; /* sits just above the signature line */
            left: 50%;
            transform: translateX(-50%);
            display: block;
        }

        .footer {
            background-color: var(--primary-dark); color: rgba(255, 255, 255, 0.88); padding: 36px 50px;
            margin-top: auto;
            border-top: 6px solid var(--primary-blue);
        }
        .footer p { margin: 6px 0; font-size: 14px; }
        .footer strong { color: #fff; }

        .action-btns { position: fixed; bottom: 30px; right: 30px; z-index: 1000; display: flex; flex-direction: column; gap: 10px; }
        .btn-action { background: var(--primary-dark); color: white; border: 2px solid var(--primary-dark); padding: 14px 28px; border-radius: 50px; font-weight: 600; cursor: pointer; box-shadow: 0 10px 24px rgba(30, 30, 30, 0.25); font-size: 14px; text-align: center; transition: 0.25s; }
        .btn-download { background: var(--primary-blue); border-color: var(--primary-blue); color: var(--primary-dark); }
        .btn-action:hover { transform: translateY(-2px); background: var(--primary-blue); border-color: var(--primary-blue); color: var(--primary-dark); }
        .btn-download:hover { background: var(--primary-dark); border-color: var(--primary-dark); color: #fff; }

        @media screen and (max-width: 860px) {
            body { display: block; padding: 12px; overflow-x: auto; }
            .invoice-container { margin: 0; }
            .action-btns { bottom: 16px; right: 16px; flex-direction: row; }
            .btn-action { padding: 11px 18px; font-size: 13px; }
        }
    </style>
</head>
<body>

<div class="action-btns no-print">
    <button class="btn-action" onclick="window.print()">Print Invoice</button>
    <button class="btn-action btn-download" onclick="downloadInvoicePDF()">Download PDF</button>
</div>

<div id="invoice-page" class="invoice-container">
    <div class="header">
        <div class="header-left">
            @if($gs->logo)
                <img src="{{ url('assets/images/logo/memo.png') }}" crossorigin="anonymous" alt="{{ $gs->title }}" style="max-width: 250px; max-height: 100px; margin-bottom: 10px; display: block;">
            @else
                <h1>{{ $gs->title }}</h1>
            @endif
            <p>{{ $gs->header_address }}</p>
            <div style="margin-top: 15px;">
                <p>Invoice: <strong>#{{ $order->order_number }}</strong></p>
                <p>Date: {{ $order->created_at->format('d/m/Y') }}</p>
            </div>
        </div>
        <div class="header-right">
            <h2>INVOICE<span></span></h2>
        </div>
    </div>

    <div class="info-grid">
        <div class="info-box">
            <h3>Payment Status</h3>
            <p><strong>Method:</strong> {{ $order->payment_method }}</p>
            <p><strong>Status:</strong>
                <span class="status-pill {{ $order->due_amount > 0 ? 'due' : 'paid' }}">
                    {{ $order->due_amount > 0 ? 'PARTIAL/DUE' : 'FULLY PAID' }}
                </span>
            </p>
            <p><strong>Transaction ID:</strong> #{{ strtoupper(substr($order->hash_token, 0, 8)) }}</p>
        </div>
        <div class="info-box">
            <h3>Billed To</h3>
            <p><strong>{{ $order->customer->name }}</strong></p>
            <p>Phone: {{ $order->customer->phone }}</p>
            <p>{{ $order->customer->address ?? 'Customer Address' }}</p>
        </div>
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th width="60" style="text-align: center;">SL.</th>
                    <th style="text-align: left;">Product Details (Qty x Price)</th>
                    <th width="160" style="text-align: right;">Total</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td style="text-align: center; border-right: 1px solid var(--line); font-weight: bold;">01.</td>
                    <td>
                        <div class="description-text">{{ $order->description }}</div>
                    </td>
                    <td style="text-align: right; font-weight: bold; font-size: 18px; color: var(--primary-dark);">
                        ৳ {{ number_format($order->total_amount, 2) }}
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="calculation-area">
        <table class="calc-table">
            <tr><td class="bg-gray">Subtotal:</td><td class="bg-light">৳ {{ number_format($order->total_amount, 2) }}</td></tr>
            <tr><td class="bg-gray">Amount Paid:</td><td class="bg-light" style="color: var(--success);">৳ {{ number_format($order->paid_amount, 2) }}</td></tr>
            @if($order->due_amount > 0)
                <tr><td class="bg-gray" style="color: var(--danger);">Balance Due:</td><td class="bg-light" style="color: var(--danger);">৳ {{ number_format($order->due_amount, 2) }}</td></tr>
            @endif
            <tr class="total-row"><td>Grand Total:</td><td style="text-align: right;">৳ {{ number_format($order->total_amount, 2) }}</td></tr>
        </table>
    </div>

    <div class="signature-wrapper">
        <div class="signature-box">
            <img src="{{ url('assets/images/logo/signature.png') }}" class="sig-image" crossorigin="anonymous" alt="Signature">

            <div class="sig-line"></div>
            <span>Authorized Signature</span>
        </div>
    </div>

    <div class="footer">
        <p><strong>Email:</strong> {{ $gs->email ?: 'hello@safedevtech.com' }} | <strong>Company:</strong> {{ $gs->title ?: 'SafeDev Technologies' }}</p>
        <p><strong>Address:</strong> {{ $gs->address ?: 'Dhaka, Bangladesh' }}</p>
        <p><strong>Mobile:</strong> {{ $gs->phone ?: '+8809697775391' }}</p>

        @if($order->support_note)
            <div style="margin-top: 15px;">
                <p style="font-weight: bold;">Note: {{ $order->support_note }}</p>
            </div>
        @endif
    </div>
</div>

<script>
    function downloadInvoicePDF() {
        const element = document.getElementById('invoice-page');

        const options = {
            margin: 0,
            filename: 'Invoice-{{ $order->order_number }}.pdf',
            image: { type: 'jpeg', quality: 0.98 },
            html2canvas: {
                scale: 3,
                useCORS: true,
                letterRendering: true,
                allowTaint: false
            },
            jsPDF: { unit: 'mm', format: 'a4', orientation: 'portrait' }
        };

        // Short delay so the logo and signature images finish loading before capture
        setTimeout(() => {
            html2pdf().set(options).from(element).save();
        }, 500);
    }
</script>

</body>
</html>
