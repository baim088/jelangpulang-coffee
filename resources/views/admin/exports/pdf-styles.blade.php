@php
    $fontUri = fn (string $file): string => 'file://' . str_replace('\\', '/', storage_path('fonts/' . $file));
@endphp
<style>
    @font-face {
        font-family: 'Inter';
        font-style: normal;
        font-weight: 400;
        src: url("{{ $fontUri('Inter-Regular.ttf') }}") format('truetype');
    }
    @font-face {
        font-family: 'Inter';
        font-style: normal;
        font-weight: 500;
        src: url("{{ $fontUri('Inter-Medium.ttf') }}") format('truetype');
    }
    @font-face {
        font-family: 'Inter';
        font-style: normal;
        font-weight: 600;
        src: url("{{ $fontUri('Inter-SemiBold.ttf') }}") format('truetype');
    }
    @font-face {
        font-family: 'Inter';
        font-style: normal;
        font-weight: 700;
        src: url("{{ $fontUri('Inter-Bold.ttf') }}") format('truetype');
    }
    @font-face {
        font-family: 'Poppins';
        font-style: normal;
        font-weight: 400;
        src: url("{{ $fontUri('Poppins-Regular.ttf') }}") format('truetype');
    }
    @font-face {
        font-family: 'Poppins';
        font-style: normal;
        font-weight: 600;
        src: url("{{ $fontUri('Poppins-SemiBold.ttf') }}") format('truetype');
    }
    @font-face {
        font-family: 'Poppins';
        font-style: normal;
        font-weight: 700;
        src: url("{{ $fontUri('Poppins-Bold.ttf') }}") format('truetype');
    }

    @page {
        margin: 15mm 13mm 17mm 13mm;
    }

    body {
        font-family: 'Inter', sans-serif;
        font-size: 9.5pt;
        line-height: 1.45;
        color: #29231F;
        margin: 0;
        padding: 0;
    }

    h1, h2, h3, .font-heading {
        font-family: 'Poppins', sans-serif;
        color: #30231D;
        margin: 0;
    }

    .doc-header {
        border-bottom: 2px solid #4A382D;
        padding-bottom: 10px;
        margin-bottom: 14px;
    }

    .doc-header-title {
        font-size: 15pt;
        font-weight: 700;
        letter-spacing: -0.2px;
    }

    .doc-store-name {
        font-family: 'Poppins', sans-serif;
        font-size: 10pt;
        font-weight: 600;
        color: #4A382D;
        margin-bottom: 2px;
    }

    .doc-meta {
        font-size: 8.5pt;
        color: #6B6055;
        margin-top: 4px;
    }

    .section-title {
        font-size: 10.5pt;
        font-weight: 700;
        margin: 14px 0 6px 0;
        color: #30231D;
        border-left: 3px solid #4A382D;
        padding-left: 7px;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 10px;
    }

    th, td {
        border: 1px solid #D9C6AD;
        padding: 5px 7px;
        vertical-align: top;
        font-size: 8.5pt;
    }

    th {
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        background-color: #4A382D;
        color: #FFFDF9;
        text-align: left;
    }

    tr:nth-child(even) td {
        background-color: #FFFDF9;
    }

    .summary-label {
        font-weight: 600;
        color: #30231D;
        width: 55%;
    }

    .total-row td {
        background-color: #F5F0E5 !important;
        font-weight: 700;
        color: #30231D;
    }

    .text-right { text-align: right; }
    .text-center { text-align: center; }
    .muted { color: #6B6055; font-size: 8pt; }
    .avoid-break { page-break-inside: avoid; }

    .doc-footer {
        margin-top: 18px;
        padding-top: 8px;
        border-top: 1px solid #D9C6AD;
        font-size: 8pt;
        color: #6B6055;
    }
</style>
