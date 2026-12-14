{{--
    Tema admin Bacirita Wedding — High-Contrast Monochrome.
    Disuntik lewat renderHook HEAD_END di AdminPanelProvider (tanpa build Vite/npm).
    Ink #000000 · Surface #FFFFFF · Mist #F5F5F5 · sudut tegas · border 1px.
--}}
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600&display=swap" rel="stylesheet">

<style>
    :root {
        --bw-ink: #000000;
        --bw-surface: #ffffff;
        --bw-mist: #f5f5f5;
        --bw-line: #000000;
        --bw-soft-line: #e5e5e5;
    }

    /* ---------- Dasar ---------- */
    .fi-body { background: var(--bw-mist) !important; color: var(--bw-ink); }

    /* Sudut tegas di seluruh panel, kecuali elemen yang memang bulat */
    .fi-body *, .fi-body *::before, .fi-body *::after { border-radius: 0 !important; }
    .fi-body .fi-avatar,
    .fi-body input[type="radio"],
    .fi-body [role="switch"],
    .fi-body [role="switch"] *,
    .fi-body .fi-loading-indicator { border-radius: 9999px !important; }

    /* ---------- Sidebar ---------- */
    .fi-sidebar { background: var(--bw-surface) !important; border-right: 1px solid var(--bw-line); }
    .fi-sidebar-header { background: var(--bw-surface) !important; border-bottom: 1px solid var(--bw-line); box-shadow: none !important; }
    .fi-sidebar-group-label {
        color: var(--bw-ink) !important;
        font-size: .68rem !important;
        font-weight: 700 !important;
        letter-spacing: .16em;
        text-transform: uppercase;
    }
    .fi-sidebar-item-button:hover { background: var(--bw-mist) !important; }
    .fi-sidebar-item-active .fi-sidebar-item-button,
    .fi-sidebar-item.fi-active .fi-sidebar-item-button { background: var(--bw-ink) !important; }
    .fi-sidebar-item-active .fi-sidebar-item-label,
    .fi-sidebar-item-active .fi-sidebar-item-icon,
    .fi-sidebar-item.fi-active .fi-sidebar-item-label,
    .fi-sidebar-item.fi-active .fi-sidebar-item-icon { color: #ffffff !important; }
    .fi-sidebar-item-active .fi-badge,
    .fi-sidebar-item.fi-active .fi-badge { background: #ffffff !important; color: var(--bw-ink) !important; }

    /* ---------- Topbar ---------- */
    .fi-topbar > nav { background: var(--bw-surface) !important; box-shadow: none !important; border-bottom: 1px solid var(--bw-line); }

    /* ---------- Kartu, section, tabel, widget ---------- */
    .fi-section,
    .fi-ta-ctn,
    .fi-wi-stats-overview-stat,
    .fi-fo-tabs,
    .fi-modal-window,
    .fi-dropdown-panel,
    .fi-simple-main {
        box-shadow: none !important;
        border: 1px solid var(--bw-line) !important;
        background: var(--bw-surface) !important;
    }
    .fi-section-header,
    .fi-ta-header { border-bottom: 1px solid var(--bw-line); }
    .fi-ta-header-cell { background: var(--bw-mist) !important; }
    .fi-ta-header-cell-label { color: var(--bw-ink) !important; font-size: .7rem; letter-spacing: .12em; text-transform: uppercase; font-weight: 700; }
    .fi-ta-row:hover { background: var(--bw-mist) !important; }

    /* ---------- Tipografi editorial ---------- */
    .fi-header-heading,
    .fi-simple-header-heading {
        font-family: 'Cormorant Garamond', Georgia, serif !important;
        font-weight: 600 !important;
        letter-spacing: .01em;
        font-size: 2.1rem !important;
    }
    .fi-section-header-heading,
    .fi-ta-header-heading {
        font-weight: 700 !important;
        letter-spacing: .14em;
        text-transform: uppercase;
        font-size: .78rem !important;
    }
    .fi-wi-stats-overview-stat-label { font-size: .7rem !important; font-weight: 700 !important; letter-spacing: .14em; text-transform: uppercase; color: #525252 !important; }
    .fi-wi-stats-overview-stat-value { font-family: 'Cormorant Garamond', Georgia, serif !important; font-weight: 600 !important; letter-spacing: .01em; }

    /* ---------- Tombol & input ---------- */
    .fi-btn { box-shadow: none !important; font-weight: 600; letter-spacing: .04em; }
    .fi-btn.fi-color-gray, .fi-btn.fi-btn-color-gray { border: 1px solid var(--bw-line) !important; background: var(--bw-surface) !important; }
    .fi-input-wrp { box-shadow: none !important; border: 1px solid #a3a3a3; }
    .fi-input-wrp:focus-within { border-color: var(--bw-ink); outline: 1px solid var(--bw-ink); }

    /* ---------- Badge kontras ---------- */
    .fi-badge { box-shadow: none !important; border: 1px solid currentColor; font-weight: 700 !important; letter-spacing: .04em; }
    .fi-badge.fi-color-primary { background: var(--bw-ink) !important; color: #ffffff !important; border-color: var(--bw-ink); }
    .fi-badge.fi-color-primary * { color: #ffffff !important; }
    .fi-badge.fi-color-info { background: #ffffff !important; color: var(--bw-ink) !important; border-color: var(--bw-ink); }
    .fi-badge.fi-color-gray { background: #e5e5e5 !important; color: #262626 !important; border-color: #a3a3a3; }

    /* ---------- Login ---------- */
    .fi-simple-layout { background: var(--bw-mist) !important; }
    .fi-logo { filter: grayscale(1) contrast(1.2); }
</style>
