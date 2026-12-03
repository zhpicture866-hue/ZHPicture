<style>
    /* ===== Form template CRM ===== */
.crm .crm-form { display: flex; flex-direction: column; gap: 18px; margin-top: 12px; }

.crm .crm-form .cf-grid {
    display: grid;
    grid-template-columns: minmax(200px, 1fr) minmax(220px, 2fr) 140px;
    gap: 16px;
}

.crm .crm-form .cf-field { display: flex; flex-direction: column; gap: 6px; min-width: 0; }

.crm .crm-form label {
    display: block;
    margin: 0;
    font-size: 14px;
    font-weight: 600;
    color: #2b2f36;
}
.crm .crm-form label small { font-weight: 400; color: #6b7280; }

.crm .crm-form input[type="text"],
.crm .crm-form input[type="number"],
.crm .crm-form select,
.crm .crm-form textarea {
    width: 100%;
    box-sizing: border-box;
    height: 46px;
    padding: 0 14px;
    font: inherit;
    font-size: 15px;
    color: #1f2328;
    background-color: #fff;
    border: 1px solid #d5d9e0;
    border-radius: 10px;
    outline: none;
    transition: border-color .15s, box-shadow .15s;
}

.crm .crm-form textarea {
    height: auto;
    min-height: 160px;
    padding: 12px 14px;
    line-height: 1.55;
    resize: vertical;
}

.crm .crm-form select {
    -webkit-appearance: none;
    appearance: none;
    cursor: pointer;
    padding-right: 42px;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%236b7280' stroke-width='2.5' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M6 9l6 6 6-6'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 14px center;
}
.crm .crm-form select:invalid { color: #8a919c; }   /* placeholder "Pilih kategori" */
.crm .crm-form select option { color: #1f2328; }

.crm .crm-form input::placeholder,
.crm .crm-form textarea::placeholder { color: #9aa1ad; font-style: italic; }

.crm .crm-form input:focus,
.crm .crm-form select:focus,
.crm .crm-form textarea:focus {
    border-color: #0d6efd;
    box-shadow: 0 0 0 3px rgba(13, 110, 253, .15);
}

.crm .crm-form .cf-vars {
    display: flex; flex-wrap: wrap; align-items: center; gap: 6px;
    font-size: 13px; color: #6b7280;
}
.crm .crm-form .cf-vars code {
    padding: 2px 8px; font-size: 12px; color: #374151;
    background: #f1f3f6; border-radius: 6px; cursor: pointer;
}

.crm .crm-form .cf-actions { display: flex; align-items: center; gap: 14px; }
.crm .crm-form .cf-actions .btn { min-height: 46px; padding: 0 28px; border-radius: 10px; font-weight: 600; cursor: pointer; }
.crm .crm-form .cf-cancel { color: #6b7280; text-decoration: none; }
.crm .crm-form .cf-cancel:hover { color: #1f2328; text-decoration: underline; }

/* ===== Tablet ===== */
@media (max-width: 991px) {
    .crm .crm-form .cf-grid { grid-template-columns: 1fr 1fr; }
    .crm .crm-form .cf-grid .cf-field:nth-child(2) { grid-column: 2; }
    .crm .crm-form .cf-grid .cf-field:nth-child(3) { grid-column: 1 / -1; }
}

/* ===== HP ===== */
@media (max-width: 575px) {
    .crm .crm-form .cf-grid { grid-template-columns: 1fr; }
    .crm .crm-form .cf-grid .cf-field:nth-child(n) { grid-column: auto; }
    .crm .crm-form input,
    .crm .crm-form select,
    .crm .crm-form textarea { font-size: 16px; }          /* cegah auto-zoom di iOS */
    .crm .crm-form .cf-actions .btn { flex: 1; }
}

/* ===== Daftar script (grup per level) ===== */
.lv-group { margin-bottom: 10px; border: 1px solid #e3e6eb; border-radius: 10px; overflow: hidden; }
.lv-group > summary {
    display: flex; align-items: center; gap: 8px;
    padding: 12px 16px; font-weight: 600; cursor: pointer;
    background: #f6f7f9; list-style: none;
}
.lv-group > summary::-webkit-details-marker { display: none; }
.lv-group > summary::before { content: '▸'; font-size: 12px; transition: transform .15s; }
.lv-group[open] > summary::before { transform: rotate(90deg); }
.lv-count { margin-left: auto; padding: 1px 10px; font-size: 12px; color: #fff; background: #900; border-radius: 999px; }
.lv-group .scroll { overflow-x: auto; -webkit-overflow-scrolling: touch; }
.lv-group .scroll table { min-width: 560px; width: 100%; }
    .crm-page{padding:130px 20px 0}
    .crm form{display:block}
    .crm label{display:block;width:100%}
    .crm{background:#fff;border:1px solid #e6e8ec;border-radius:14px;padding:20px;margin-bottom:20px}
    .crm h3{margin:0 0 16px}
    .crm input[type=text],.crm input[type=number],.crm textarea{width:100%;box-sizing:border-box;border:1px solid #d5d9e0;border-radius:8px;padding:9px;margin:4px 0 12px;font:inherit}
    .crm table{width:100%;border-collapse:collapse}
    .crm th,.crm td{border-bottom:1px solid #eceef2;padding:9px;text-align:left;vertical-align:top}
    .crm .scroll{overflow-x:auto}
    .crm .btn{display:inline-block;border:0;border-radius:8px;padding:7px 12px;background:#0a6fd1;color:#fff;cursor:pointer;text-decoration:none;white-space:nowrap}
    .crm .wa{background:#1f9d4c}
    .crm .del{background:#d63a3a}
    .crm .msg{width:360px;max-height:80px;overflow-y:auto;white-space:pre-line}
    .crm select.mode{min-width:180px}
    .crm .ok{color:#1f9d4c}.crm .err{color:#d63a3a}
    .crm tr.head th{background:#990000;color:#fff}
    .crm .link{border:0;background:none;padding:0;margin-left:10px;cursor:pointer}
    .crm .tabs{display:flex;flex-wrap:wrap;gap:6px;margin-bottom:14px}
    .crm .tabs a{padding:7px 14px;border-radius:8px;background:#f1f3f6;color:#444;text-decoration:none}
    .crm .tabs a.on{background:#111827;color:#fff}
    .lv-group { margin-bottom: 10px; border: 1px solid #ddd; border-radius: 8px; overflow: hidden; }
.lv-group > summary { cursor: pointer; padding: 10px 14px; font-weight: 600; background: #f5f5f5; list-style: none; }
.lv-group > summary::before { content: '▸ '; }
.lv-group[open] > summary::before { content: '▾ '; }
.lv-count { background: #900; color: #fff; border-radius: 10px; padding: 1px 8px; font-size: 12px; margin-left: 6px; }
</style>
