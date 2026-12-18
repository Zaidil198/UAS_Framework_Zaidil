<style>
    * { box-sizing: border-box; }
    body {
        font-family: Arial, sans-serif;
        background: #f4f6f8;
        color: #222;
        margin: 0;
        padding: 20px;
        line-height: 1.5;
    }
    .container {
        max-width: 1000px;
        margin: 0 auto;
    }
    h1 { margin-top: 0; font-size: 24px; }
    h2 { margin-top: 0; font-size: 19px; color: #1d4ed8; }
    h3 { margin-top: 0; font-size: 16px; }

    /* Layout 2 kolom + sidebar sticky di desktop */
    .layout {
        display: flex;
        gap: 20px;
        align-items: flex-start;
    }
    .main-card {
        flex: 2;
        background: #fff;
        border: 1px solid #ddd;
        border-radius: 8px;
        padding: 20px;
    }
    aside.sidebar {
        flex: 1;
        position: sticky;
        top: 20px;
        background: #fff;
        border: 1px solid #ddd;
        border-radius: 8px;
        padding: 16px;
    }
    aside.sidebar ul { padding-left: 18px; margin: 10px 0; }
    aside.sidebar li { margin-bottom: 6px; font-size: 14px; }

    /* Stepper / Progress bar */
    .stepper {
        display: flex;
        gap: 8px;
        margin: 12px 0 18px;
        padding: 0;
        list-style: none;
    }
    .stepper li {
        flex: 1;
        text-align: center;
        padding: 8px 10px;
        background: #e5e7eb;
        border-radius: 6px;
        font-size: 13px;
        font-weight: bold;
        color: #555;
    }
    .stepper li.done { background: #dcfce7; color: #166534; }
    .stepper li.active { background: #1d4ed8; color: #fff; }

    /* Alert & Error */
    .alert {
        padding: 10px 14px;
        border-radius: 6px;
        margin-bottom: 14px;
        font-size: 14px;
    }
    .alert-success { background: #dcfce7; border: 1px solid #86efac; color: #166534; }
    .alert-error { background: #fee2e2; border: 1px solid #fca5a5; color: #991b1b; }
    .alert ul { margin: 0; padding-left: 18px; }
    small.error { color: #dc2626; display: block; margin-top: 4px; font-size: 12px; }

    /* Form */
    form p { margin: 0 0 14px; }
    input[type="text"],
    input[type="email"],
    input[type="tel"],
    input[type="password"],
    input[type="date"],
    input[type="file"],
    select,
    textarea {
        width: 100%;
        padding: 8px 10px;
        margin-top: 4px;
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        font-size: 14px;
        background: #fff;
    }
    .is-invalid { border-color: #dc2626 !important; }
    label { margin-right: 12px; font-size: 14px; cursor: pointer; }
    #foto-preview {
        margin-top: 8px;
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        padding: 2px;
    }

    /* Tombol */
    button, .btn {
        display: inline-block;
        padding: 9px 16px;
        background: #1d4ed8;
        color: #fff;
        border: none;
        border-radius: 6px;
        font-size: 14px;
        text-decoration: none;
        cursor: pointer;
    }
    button:hover, .btn:hover { background: #1e40af; }
    .btn-secondary { background: #64748b; }
    .btn-secondary:hover { background: #475569; }
    a { color: #1d4ed8; }

    /* Tabel (halaman sukses & cek status) */
    table {
        width: 100%;
        border-collapse: collapse;
        margin: 12px 0;
        background: #fff;
    }
    th, td {
        border: 1px solid #cbd5e1;
        padding: 9px 12px;
        text-align: left;
        font-size: 14px;
    }
    th { background: #f1f5f9; width: 35%; }

    /* Responsif HP */
    @media (max-width: 768px) {
        .layout { flex-direction: column; }
        aside.sidebar { position: static; width: 100%; }
    }

    /* Mode cetak kartu */
    @media print {
        body { background: #fff; padding: 0; }
        .no-print { display: none !important; }
    }
</style>