<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Explore Pola - Analisis Transaksi</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family:Arial,sans-serif; background:#f5f6fb; color:#1e293b; font-size:14px; }
        button,input,select,textarea { font:inherit; }
        .sidebar { width:220px; height:100vh; position:fixed; inset:0 auto 0 0; z-index:10; display:flex; flex-direction:column; overflow-y:auto; padding:25px 18px; background:#111827; color:#fff; }
        .brand { display:flex; align-items:center; gap:11px; padding:0 8px; margin-bottom:20px; font-size:19px; font-weight:bold; }
        .brand-text { display:flex; flex-direction:column; min-width:0; line-height:1.35; }
        .brand-store-name { margin-top:3px; color:#a5b4fc; font-size:11px; font-weight:400; line-height:1.4; overflow-wrap:anywhere; }
        .brand-icon { width:36px; height:36px; flex-shrink:0; display:flex; align-items:center; justify-content:center; border-radius:10px; background:linear-gradient(135deg,#6366f1,#8b5cf6); font-size:20px; }
        .menu-title { margin:18px 12px 12px; color:#9ca3af; font-size:11px; letter-spacing:1px; text-transform:uppercase; }
        .menu a { display:flex; align-items:center; gap:12px; padding:12px; margin-bottom:5px; border-radius:8px; color:#d1d5db; text-decoration:none; font-size:14px; transition:background .2s,color .2s; }
        .menu a i { width:22px; text-align:center; font-size:18px; }
        .menu a:hover { background:#273449; color:#fff; }
        .menu a.active { background:linear-gradient(110deg,#4f46e5,#6855ed); color:#fff; }
        .logout-form { margin-top:12px; padding-top:12px; border-top:1px solid #374151; flex-shrink:0; }
        .logout-button { width:100%; display:flex; align-items:center; gap:12px; padding:12px; border:0; border-radius:8px; background:transparent; color:#fca5a5; text-align:left; font-size:14px; cursor:pointer; }
        .logout-button:hover { background:#273449; }
        .logout-button i { width:22px; text-align:center; font-size:18px; }
        .main { min-height:100vh; margin-left:220px; min-width:0; }
        .header { display:flex; align-items:center; justify-content:space-between; gap:25px; padding:28px 35px; color:#fff; background:linear-gradient(115deg,#7654f6 0%,#535ce8 52%,#3189ed 100%); }
        .header h1 { margin-bottom:9px; font-size:27px; }
        .header-description { color:#e8eaff; font-size:14px; line-height:1.6; }
        .header-right { display:flex; align-items:center; justify-content:flex-end; gap:20px; min-width:0; }
        .user-profile { display:flex; align-items:center; gap:12px; min-width:0; }
        .user-avatar { width:44px; height:44px; flex-shrink:0; display:flex; align-items:center; justify-content:center; border-radius:50%; background:rgba(255,255,255,.2); font-size:21px; }
        .user-name { margin-bottom:5px; font-size:14px; font-weight:bold; overflow-wrap:anywhere; }
        .user-email { color:#e0e7ff; font-size:12px; overflow-wrap:anywhere; }
        .user-role { display:inline-flex; align-items:center; gap:7px; width:fit-content; margin-top:7px; padding:5px 11px; border:1px solid #ddd6fe; border-radius:7px; background:#fff; color:#4338ca; font-size:12px; font-weight:700; line-height:1.25; letter-spacing:.15px; box-shadow:0 2px 6px rgba(31,41,55,.12); }
        .user-role:before { content:""; width:7px; height:7px; flex:0 0 7px; border-radius:50%; background:#4f46e5; }
        .content { width:100%; max-width:1800px; margin:0 auto; padding:30px 35px; }
        .page-intro { margin-bottom:22px; }
        .page-intro h2 { margin-bottom:7px; font-size:22px; }
        .page-intro p { max-width:1000px; color:#64748b; font-size:13px; line-height:1.7; }
        .intro-meta { display:flex; flex-wrap:wrap; gap:9px; margin-top:13px; }
        .intro-meta span { display:inline-flex; align-items:center; gap:7px; padding:7px 10px; border:1px solid #e5e7f2; border-radius:20px; background:#fff; color:#64748b; font-size:11px; }
        .cards { display:grid; grid-template-columns:repeat(4,minmax(0,1fr)); gap:18px; margin-bottom:25px; }
        .stat-card { min-width:0; padding:22px; border:1px solid #e7e9f2; border-radius:16px; background:#fff; box-shadow:0 5px 22px rgba(35,40,90,.035); }
        .stat-top { display:flex; align-items:center; justify-content:space-between; gap:10px; margin-bottom:16px; }
        .stat-label { color:#64748b; font-size:13px; }
        .stat-icon { width:44px; height:44px; flex-shrink:0; display:grid; place-items:center; border-radius:12px; font-size:20px; }
        .icon-purple { background:#ede9fe; color:#7c3aed; } .icon-blue { background:#dbeafe; color:#2563eb; } .icon-green { background:#d1fae5; color:#059669; } .icon-orange { background:#ffedd5; color:#ea580c; }
        .stat-value { color:#1e293b; font-size:25px; font-weight:bold; overflow-wrap:anywhere; }
        .stat-note { margin-top:7px; color:#94a3b8; font-size:11px; line-height:1.5; }
        .panel { margin-bottom:22px; overflow:hidden; border:1px solid #e7e9f2; border-radius:16px; background:#fff; box-shadow:0 5px 22px rgba(35,40,90,.035); }
        .panel-header { display:flex; align-items:center; gap:12px; padding:22px 25px; border-bottom:1px solid #e7e9f2; }
        .panel-header-icon { width:40px; height:40px; flex-shrink:0; display:grid; place-items:center; border-radius:11px; background:#ede9fe; color:#625cf6; font-size:19px; }
        .panel-header h3 { margin-bottom:5px; font-size:17px; }
        .panel-header p { color:#64748b; font-size:12px; line-height:1.6; }
        .panel-body { padding:24px 25px; }
        .filter-grid { display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); gap:18px; }
        .field { min-width:0; }
        .field label { display:block; margin-bottom:8px; color:#334155; font-size:13px; font-weight:650; }
        .field input,.field select { width:100%; height:46px; padding:0 13px; border:1px solid #dfe4ef; border-radius:9px; outline:none; background:#fbfcff; color:#1e293b; }
        .field input:focus,.field select:focus,.search-input:focus,.ai-question:focus { border-color:#8170ed; box-shadow:0 0 0 3px #8170ed20; }
        .field small { display:block; margin-top:7px; color:#94a3b8; font-size:11px; line-height:1.5; }
        .filter-actions { display:flex; gap:10px; flex-wrap:wrap; margin-top:19px; }
        .btn { min-height:40px; display:inline-flex; align-items:center; justify-content:center; gap:8px; padding:0 15px; border:0; border-radius:8px; font-size:13px; font-weight:600; text-decoration:none; cursor:pointer; transition:background .2s,transform .2s; }
        .btn-primary { background:#5146e5; color:#fff; } .btn-primary:hover { background:#4338ca; transform:translateY(-1px); }
        .btn-secondary { background:#f1f5f9; color:#475569; } .btn-secondary:hover { background:#e2e8f0; }
        .notice { display:flex; gap:10px; margin-top:17px; padding:12px 14px; border-radius:9px; background:#eef4ff; color:#4057a4; font-size:12px; line-height:1.7; }
        .notice i { flex-shrink:0; font-size:17px; }
        .learning-grid { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:16px; }
        .learning-item { padding:18px; border:1px solid #e7e9f2; border-radius:13px; background:#fbfcff; }
        .learning-top { display:flex; align-items:center; gap:11px; margin-bottom:10px; }
        .learning-icon { width:38px; height:38px; flex-shrink:0; display:grid; place-items:center; border-radius:10px; font-size:17px; }
        .learning-icon.purple { background:#ede9fe; color:#7c3aed; } .learning-icon.blue { background:#dbeafe; color:#2563eb; }
        .learning-top h4 { margin-bottom:4px; color:#334155; font-size:13px; }
        .learning-top strong { color:#5146e5; font-size:12px; }
        .learning-item p { color:#64748b; font-size:12px; line-height:1.7; }
        .example-track { height:8px; margin-top:13px; overflow:hidden; border-radius:20px; background:#e9edf5; }
        .example-fill { height:100%; border-radius:20px; }
        .purple-fill { background:linear-gradient(90deg,#8a7cf6,#625cf6); } .blue-fill { background:linear-gradient(90deg,#6cb6f7,#3982e8); }
        .example-caption { display:flex; justify-content:space-between; gap:8px; margin-top:7px; color:#7a8495; font-size:10px; }
        .learning-footnote { display:flex; gap:8px; align-items:flex-start; margin-top:14px; color:#68758a; font-size:11px; line-height:1.6; }
        .learning-footnote i { color:#6a63d8; }
        .finding-card { padding:21px; border:1px solid #e7e9ff; border-radius:13px; background:linear-gradient(135deg,#fbfaff,#f5f7ff); }
        .finding-label { display:flex; align-items:center; gap:8px; margin-bottom:14px; color:#635bca; font-size:11px; font-weight:750; letter-spacing:.3px; }
        .finding-badge { margin-left:auto; padding:5px 9px; border-radius:20px; background:#eeecff; color:#655cf1; font-size:10px; }
        .finding-rule { display:flex; align-items:center; flex-wrap:wrap; gap:11px; margin-bottom:16px; font-size:17px; font-weight:750; }
        .finding-rule span { padding:9px 12px; border:1px solid #e2e5ff; border-radius:9px; background:#fff; }
        .finding-rule i { color:#625cf6; }
        .metric-row { display:flex; gap:10px; flex-wrap:wrap; margin-bottom:13px; }
        .metric-box { min-width:135px; padding:11px 13px; border:1px solid #edf0f7; border-radius:9px; background:#fff; }
        .metric-box small { display:block; margin-bottom:5px; color:#64748b; font-size:11px; }
        .metric-box strong { font-size:16px; }
        .finding-copy { color:#475569; font-size:13px; line-height:1.8; }
        .finding-strength { margin:15px 0; padding:13px 14px; border:1px solid #e8eaf5; border-radius:10px; background:#fff; }
        .strength-head { display:flex; justify-content:space-between; gap:10px; margin-bottom:8px; color:#475569; font-size:11px; }
        .strength-head strong { color:#5b55d8; font-size:13px; }
        .strength-track { height:8px; overflow:hidden; border-radius:20px; background:#edf0f7; }
        .strength-track span { display:block; height:100%; border-radius:20px; background:linear-gradient(90deg,#8b7cf6,#4f68e9); }
        .finding-strength small { display:block; margin-top:7px; color:#8791a2; font-size:10px; line-height:1.5; }
        .recommendation { display:flex; gap:10px; margin-top:13px; padding:13px 14px; border-radius:9px; background:#eefaf3; color:#17633c; font-size:12px; line-height:1.7; }
        .recommendation i { flex-shrink:0; font-size:17px; }
        .empty-state { padding:34px 18px; color:#64748b; text-align:center; font-size:12px; line-height:1.8; }
        .empty-state i { display:block; margin-bottom:10px; color:#a5b4fc; font-size:29px; }
        .graph-layout { display:grid; grid-template-columns:minmax(0,1fr) 260px; gap:18px; align-items:stretch; }
        .graph-wrap { min-width:0; padding:12px; border:1px solid #e5e7f2; border-radius:12px; background:linear-gradient(135deg,#fafaff,#f5f8ff); }
        #relationshipGraph { width:100%; min-height:360px; display:block; }
        .graph-edge { stroke:#a5a4ef; stroke-width:2.5; cursor:pointer; opacity:.72; transition:.2s; }
        .graph-edge:hover,.graph-edge.selected { stroke:#5b54d8; stroke-width:4; opacity:1; }
        .graph-node { cursor:pointer; }
        .graph-node circle { fill:#eeecff; stroke:#746bf2; stroke-width:2; transition:.2s; }
        .graph-node text { fill:#312e81; font-size:11px; font-weight:700; text-anchor:middle; pointer-events:none; }
        .graph-node.selected circle { fill:#625cf6; stroke:#4338ca; stroke-width:3; }
        .graph-node.selected text { fill:#fff; }
        .graph-node.dimmed,.graph-edge.dimmed { opacity:.13; }
        .graph-side { padding:17px; border:1px solid #e7e9f2; border-radius:12px; background:#fff; }
        .graph-side h4 { margin-bottom:8px; font-size:14px; }
        .graph-side p { color:#64748b; font-size:12px; line-height:1.7; }
        .graph-detail { margin-top:13px; padding:12px; border-radius:9px; background:#f5f6ff; color:#414b83; font-size:12px; line-height:1.75; white-space:pre-line; }
        .graph-legend { display:flex; gap:15px; flex-wrap:wrap; margin:10px 3px 0; color:#64748b; font-size:11px; }
        .graph-legend span { display:flex; align-items:center; gap:6px; }
        .legend-dot { width:9px; height:9px; border-radius:50%; background:#746bf2; }
        .legend-line { width:17px; height:2px; background:#a5a4ef; }
        .table-panel { margin-bottom:22px; overflow:hidden; border:1px solid #e7e9f2; border-radius:16px; background:#fff; box-shadow:0 5px 22px rgba(35,40,90,.035); }
        .table-toggle { width:100%; display:flex; align-items:center; justify-content:space-between; gap:15px; padding:22px 25px; border:0; background:#fff; color:#1e293b; text-align:left; cursor:pointer; }
        .table-toggle-main { display:flex; align-items:center; gap:12px; }
        .table-toggle h3 { margin-bottom:5px; font-size:17px; }
        .table-toggle p { color:#64748b; font-size:12px; line-height:1.6; }
        .toggle-icon { width:36px; height:36px; flex-shrink:0; display:grid; place-items:center; border-radius:10px; background:#ede9fe; color:#625cf6; font-size:18px; }
        .toggle-right { display:flex; align-items:center; gap:12px; color:#64748b; font-size:12px; }
        .toggle-right i { transition:transform .2s; }
        .table-panel[open] .toggle-right i { transform:rotate(180deg); }
        .table-content { padding:0 25px 23px; border-top:1px solid #e7e9f2; }
        .table-toolbar { display:flex; justify-content:space-between; align-items:center; gap:12px; flex-wrap:wrap; padding:18px 0 14px; }
        .search-input { width:min(100%,320px); height:40px; padding:0 12px; border:1px solid #dce2ec; border-radius:9px; outline:none; background:#fff; }
        .table-wrap { overflow-x:auto; }
        table { width:100%; min-width:740px; border-collapse:collapse; white-space:nowrap; }
        th { padding:13px 15px; background:#f8fafc; color:#64748b; font-size:11px; font-weight:750; text-transform:uppercase; letter-spacing:.35px; text-align:left; }
        th button { padding:0; border:0; background:none; color:inherit; font:inherit; text-align:left; cursor:pointer; }
        td { padding:14px 15px; border-top:1px solid #edf0f5; font-size:12px; }
        tbody tr:hover { background:#fafbff; }
        .product-name { color:#253047; font-weight:650; }
        .value-pill { display:inline-block; padding:5px 8px; border-radius:7px; background:#f1f5f9; color:#475569; font-size:11px; }
        .table-explainer { display:flex; gap:11px; margin-top:14px; padding:13px; border-radius:11px; background:#f5f6ff; color:#514c9c; }
        .table-explainer>i { font-size:17px; }
        .table-explainer strong { font-size:11px; }
        .table-explainer p { margin-top:4px; color:#667085; font-size:11px; line-height:1.65; }
        .ai-hub { margin:0 0 22px; overflow:hidden; border:1px solid #e4e6f2; border-radius:16px; background:#fff; box-shadow:0 5px 22px rgba(35,40,90,.035); }
        .ai-hub-hero { display:flex; align-items:center; justify-content:space-between; gap:22px; padding:25px 27px; color:#fff; background:radial-gradient(circle at 82% 18%,rgba(255,255,255,.2),transparent 25%),linear-gradient(115deg,#5146c9,#675ee8 55%,#3985dc); }
        .ai-hub-hero h3 { margin:0 0 7px; font-size:20px; }
        .ai-hub-hero p { max-width:690px; color:#eeedff; font-size:12px; line-height:1.75; }
        .ai-hub-orbit { width:60px; height:60px; flex:0 0 60px; display:grid; place-items:center; border:1px solid rgba(255,255,255,.35); border-radius:18px; background:rgba(255,255,255,.14); font-size:27px; }
        .ai-hub-body { padding:24px; }
        .ai-context { display:flex; gap:9px; align-items:center; flex-wrap:wrap; margin-bottom:21px; padding:11px 13px; border:1px solid #e8eaf4; border-radius:10px; background:#f8f9fd; color:#667085; font-size:11px; }
        .ai-context strong { color:#344054; }
        .ai-section { margin-bottom:25px; }
        .ai-section:last-child { margin-bottom:0; }
        .ai-section-head { display:flex; align-items:flex-start; justify-content:space-between; gap:15px; margin-bottom:13px; }
        .ai-section-head h4 { margin-bottom:5px; color:#273449; font-size:15px; }
        .ai-section-head p { color:#778196; font-size:11px; line-height:1.6; }
        .ai-eyebrow { display:block; margin-bottom:6px; color:#6b63d9; font-size:9px; font-weight:800; letter-spacing:1.1px; }
        .ai-featured { display:grid; grid-template-columns:minmax(0,1.3fr) minmax(210px,.7fr); gap:18px; padding:19px; border:1px solid #e7e5ff; border-radius:13px; background:linear-gradient(120deg,#fbfaff,#f4f6ff); }
        .ai-featured-tag { display:inline-flex; align-items:center; gap:6px; padding:5px 9px; border-radius:20px; background:#e8f8ef; color:#18804c; font-size:10px; font-weight:750; }
        .ai-featured-main h5 { margin:9px 0 7px; color:#30365b; font-size:15px; line-height:1.5; }
        .ai-featured-main p { color:#69758a; font-size:11px; line-height:1.7; }
        .ai-product-pair { display:flex; align-items:center; gap:9px; flex-wrap:wrap; margin-top:12px; }
        .ai-product-chip { padding:8px 11px; border:1px solid #e3e5fb; border-radius:9px; background:#fff; color:#45427d; font-size:11px; font-weight:700; }
        .ai-product-pair i { color:#746bf2; }
        .ai-featured-metrics { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:8px; align-content:start; }
        .ai-metric { padding:11px 8px; border:1px solid #e9eaf4; border-radius:9px; background:#fff; text-align:center; }
        .ai-metric strong { display:block; color:#5146c9; font-size:16px; }
        .ai-metric span { display:block; margin-top:4px; color:#8791a2; font-size:10px; }
        .ai-insight-actions { display:flex; gap:8px; flex-wrap:wrap; margin-top:14px; }
        .ai-link-btn { display:inline-flex; align-items:center; gap:7px; padding:8px 11px; border:1px solid #deddf7; border-radius:8px; background:#fff; color:#5c55c9; font-size:11px; font-weight:700; cursor:pointer; }
        .ai-link-btn:hover { background:#f0efff; }
        .ai-more-grid { display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); gap:10px; margin-top:12px; }
        .ai-mini-insight { padding:13px; border:1px solid #e8eaf2; border-radius:11px; background:#fff; }
        .ai-mini-insight strong { display:block; margin:7px 0 5px; color:#39445a; font-size:11px; line-height:1.5; }
        .ai-mini-insight p { color:#8791a2; font-size:10px; line-height:1.55; }
        .ai-explore-grid { display:grid; grid-template-columns:repeat(4,minmax(0,1fr)); gap:11px; }
        .ai-explore-card { min-height:130px; padding:14px; text-align:left; border:1px solid #e6e8f1; border-radius:12px; background:#fff; color:#344054; cursor:pointer; transition:.18s; }
        .ai-explore-card:hover { transform:translateY(-2px); border-color:#aaa5f4; box-shadow:0 7px 18px rgba(85,76,190,.08); }
        .ai-explore-card.active { border:1.5px solid #7168ed; background:linear-gradient(145deg,#f8f7ff,#f0f3ff); box-shadow:0 0 0 3px rgba(113,104,237,.08); }
        .ai-explore-icon { width:36px; height:36px; display:grid; place-items:center; margin-bottom:10px; border-radius:10px; background:#eeecff; color:#625cf6; font-size:17px; }
        .ai-explore-card strong { display:block; margin-bottom:5px; font-size:11px; }
        .ai-explore-card span:last-child { display:block; color:#7b8495; font-size:10px; line-height:1.55; }
        .ai-result { margin-top:17px; overflow:hidden; border:1px solid #dfe3f2; border-radius:13px; background:#fff; }
        .ai-result[hidden] { display:none; }
        .ai-result-head { display:flex; align-items:center; justify-content:space-between; gap:12px; padding:13px 16px; border-bottom:1px solid #e9ebf3; background:#f8f9ff; }
        .ai-result-title { display:flex; align-items:center; gap:8px; color:#5146c9; font-size:12px; font-weight:750; }
        .ai-result-body { padding:17px; }
        .ai-result-copy { color:#3e4a5e; font-size:12px; line-height:1.85; overflow-wrap:anywhere; }
        .ai-markdown-content > * + * { margin-top:9px; }
        .ai-markdown-content p { margin:0; white-space:normal; }
        .ai-markdown-content h3,.ai-markdown-content h4 { margin:13px 0 6px; color:#1e293b; font-size:13px; line-height:1.5; }
        .ai-markdown-content ul,.ai-markdown-content ol { margin:6px 0 8px 20px; padding:0; }
        .ai-markdown-content li { margin:4px 0; padding-left:2px; }
        .ai-markdown-content strong { color:#1e293b; font-weight:700; }
        .ai-markdown-content code { padding:2px 5px; border-radius:4px; background:#eef2ff; color:#4338ca; font-family:Consolas,monospace; }
        .ai-chat-message.ai.ai-markdown-content { white-space:normal; }
        .ai-chat-message.ai.ai-markdown-content h3,.ai-chat-message.ai.ai-markdown-content h4 { color:#1e293b; }
        .ai-chat-message.ai.ai-markdown-content ul,.ai-chat-message.ai.ai-markdown-content ol { margin-left:18px; }
        body.dark-mode .ai-markdown-content h3,body.dark-mode .ai-markdown-content h4,body.dark-mode .ai-markdown-content strong { color:#f1f5f9; }
        body.dark-mode .ai-markdown-content code { background:#312e81; color:#e0e7ff; }
        .ai-result-actions { display:flex; gap:8px; flex-wrap:wrap; margin-top:15px; padding-top:13px; border-top:1px solid #edf0f6; }
        .ai-result-actions[hidden] { display:none !important; }
        .ai-recommend-box { display:flex; gap:12px; align-items:flex-start; margin-top:13px; padding:13px; border:1px solid #dcefe5; border-radius:10px; background:#f2fbf6; color:#286247; }
        .ai-recommend-box i { font-size:18px; }
        .ai-recommend-box strong { display:block; margin-bottom:4px; font-size:11px; }
        .ai-recommend-box p { font-size:11px; line-height:1.65; }
        .ai-loading { display:flex; align-items:center; gap:9px; padding:13px; border-radius:9px; background:#f7f7ff; color:#655ed0; font-size:11px; }
        .ai-loading i { animation:aiSpin 1s linear infinite; }
        @keyframes aiSpin { to { transform:rotate(360deg); } }
        .ai-chat { overflow:hidden; border:1px solid #e5e7f1; border-radius:14px; background:#fff; }
        .ai-chat-head { display:flex; align-items:center; gap:11px; padding:14px 16px; border-bottom:1px solid #edf0f5; }
        .ai-chat-avatar { width:38px; height:38px; display:grid; place-items:center; border-radius:12px; background:#eeecff; color:#625cf6; font-size:18px; }
        .ai-chat-head strong { display:block; color:#344054; font-size:12px; }
        .ai-chat-head small { display:block; margin-top:4px; color:#8992a3; font-size:10px; }
        .ai-chat-suggestions { display:flex; flex-wrap:wrap; gap:8px; padding:12px 15px; border-bottom:1px solid #edf0f5; background:#fff; }
        .ai-chat-suggestions-label { width:100%; color:#8992a3; font-size:10px; font-weight:700; }
        .ai-chat-suggestion { padding:8px 11px; border:1px solid #e1e4f2; border-radius:999px; background:#f7f7ff; color:#554fc5; font-size:10px; line-height:1.35; cursor:pointer; transition:.2s; }
        .ai-chat-suggestion:hover { border-color:#aaa5f7; background:#eeecff; }
        .ai-chat-suggestion:disabled { opacity:.5; cursor:not-allowed; }
        .ai-chat-log { display:flex; flex-direction:column; gap:11px; max-height:340px; min-height:110px; overflow-y:auto; padding:15px; background:#fbfcff; }
        .ai-chat-message { max-width:88%; padding:10px 12px; border-radius:12px; font-size:11px; line-height:1.7; white-space:pre-wrap; overflow-wrap:anywhere; }
        .ai-chat-message.ai { align-self:flex-start; border:1px solid #e8eaf4; border-top-left-radius:4px; background:#fff; color:#475569; }
        .ai-chat-message.user { align-self:flex-end; border-top-right-radius:4px; background:#625cf6; color:#fff; }
        .ai-chat-compose { display:flex; gap:9px; padding:12px; border-top:1px solid #edf0f5; }
        .ai-chat-compose textarea { flex:1; min-width:0; min-height:43px; max-height:110px; padding:11px 12px; border:1px solid #dce2ec; border-radius:9px; outline:none; resize:vertical; font-size:11px; }
        .ai-chat-send { width:43px; height:43px; flex:0 0 43px; border:0; border-radius:9px; background:#625cf6; color:#fff; cursor:pointer; }
        .ai-chat-send:disabled,.ai-explore-card:disabled,.ai-link-btn:disabled { opacity:.55; cursor:not-allowed; }
        .ai-disclaimer { display:flex; gap:8px; margin-top:13px; color:#8992a3; font-size:10px; line-height:1.6; }
        .ai-disclaimer i { color:#7a72e8; }
        .error-list { padding:13px 16px; margin-bottom:18px; border:1px solid #fecaca; border-radius:9px; background:#fef2f2; color:#991b1b; font-size:12px; }
        .error-list ul { margin:7px 0 0 18px; }
        body.dark-mode { background:#0f172a; color:#e2e8f0; }
        body.dark-mode .content { color:#e2e8f0; }
        body.dark-mode .page-intro p,body.dark-mode .stat-label,body.dark-mode .stat-note,body.dark-mode .panel-header p,body.dark-mode .field small,body.dark-mode .learning-item p,body.dark-mode .learning-footnote,body.dark-mode .graph-side p,body.dark-mode .table-toggle p,body.dark-mode .ai-section-head p,body.dark-mode .ai-featured-main p,body.dark-mode .ai-mini-insight p,body.dark-mode .ai-explore-card span:last-child,body.dark-mode .ai-chat-head small,body.dark-mode .ai-disclaimer { color:#94a3b8; }
        body.dark-mode .page-intro h2,body.dark-mode .stat-value,body.dark-mode .panel-header h3,body.dark-mode .field label,body.dark-mode .learning-top h4,body.dark-mode .finding-rule,body.dark-mode .graph-side h4,body.dark-mode .table-toggle,body.dark-mode .ai-section-head h4,body.dark-mode .ai-featured-main h5,body.dark-mode .ai-mini-insight strong,body.dark-mode .ai-chat-head strong { color:#f1f5f9; }
        body.dark-mode .intro-meta span,body.dark-mode .stat-card,body.dark-mode .panel,body.dark-mode .learning-item,body.dark-mode .finding-strength,body.dark-mode .graph-side,body.dark-mode .table-panel,body.dark-mode .table-toggle,body.dark-mode .ai-hub,body.dark-mode .ai-chat,body.dark-mode .ai-result,body.dark-mode .ai-mini-insight,body.dark-mode .ai-explore-card { background:#1e293b; border-color:#334155; box-shadow:0 5px 22px rgba(0,0,0,.18); }
        body.dark-mode .panel-header,body.dark-mode .table-content,body.dark-mode .table-toggle,body.dark-mode .ai-result-head,body.dark-mode .ai-chat-head,body.dark-mode .ai-chat-compose { border-color:#334155; }
        body.dark-mode .field input,body.dark-mode .field select,body.dark-mode .search-input,body.dark-mode .ai-chat-compose textarea { background:#0f172a; color:#e2e8f0; border-color:#475569; }
        body.dark-mode .btn-secondary,body.dark-mode .value-pill { background:#334155; color:#e2e8f0; }
        body.dark-mode .notice { background:#172554; color:#bfdbfe; }
        body.dark-mode .learning-icon.purple,body.dark-mode .learning-icon.blue,body.dark-mode .panel-header-icon,body.dark-mode .toggle-icon,body.dark-mode .ai-explore-icon { background:#312e55; color:#c4b5fd; }
        body.dark-mode .finding-card,body.dark-mode .graph-wrap,body.dark-mode .ai-featured { background:linear-gradient(135deg,#1e1b4b,#172554); border-color:#3730a3; }
        body.dark-mode .finding-rule span,body.dark-mode .metric-box,body.dark-mode .ai-metric,body.dark-mode .ai-product-chip,body.dark-mode .ai-link-btn,body.dark-mode .ai-result { background:#1e293b; border-color:#334155; color:#e2e8f0; }
        body.dark-mode .finding-copy,body.dark-mode .ai-result-copy { color:#cbd5e1; }
        body.dark-mode .recommendation,body.dark-mode .ai-recommend-box { background:#172554; border-color:#3730a3; color:#bfdbfe; }
        body.dark-mode .strength-track,body.dark-mode .example-track { background:#334155; }
        body.dark-mode th { background:#263449; color:#cbd5e1; }
        body.dark-mode td { color:#e2e8f0; border-color:#334155; }
        body.dark-mode tbody tr:hover { background:#273449; }
        body.dark-mode .table-explainer,body.dark-mode .graph-detail,body.dark-mode .ai-context { background:#312e81; color:#e0e7ff; border-color:#3730a3; }
        body.dark-mode .table-explainer p,body.dark-mode .ai-context strong { color:#c7c8e8; }
        body.dark-mode .ai-chat-log { background:#0f172a; }
        body.dark-mode .ai-chat-suggestions { background:#1e293b; border-color:#334155; }
        body.dark-mode .ai-chat-suggestion { background:#312e81; border-color:#4c468f; color:#e0e7ff; }
        body.dark-mode .ai-chat-suggestion:hover { background:#3730a3; }
        body.dark-mode .ai-chat-message.ai { background:#1e293b; border-color:#334155; color:#cbd5e1; }
        body.dark-mode .ai-result-head { background:#172554; }

        /* Penyempurnaan tata letak konten Explore; identitas global, sidebar, dan header tetap. */
        .learning-grid { gap:18px; }
        .learning-item { padding:20px; display:flex; flex-direction:column; min-height:100%; }
        .learning-item p { line-height:1.8; }
        .learning-item .example-track { margin-top:auto; width:100%; }
        .example-caption { align-items:flex-start; line-height:1.5; }
        .example-caption span { text-align:right; max-width:68%; }
        .learning-footnote { padding:11px 13px; border-radius:9px; background:#f8f9ff; }
        .graph-layout { grid-template-columns:minmax(0,1fr) minmax(270px,300px); gap:20px; }
        .graph-side { display:flex; flex-direction:column; min-width:0; padding:19px; }
        .graph-side h4 { line-height:1.45; }
        .graph-side p { line-height:1.8; }
        .graph-detail { margin-top:15px; padding:14px; line-height:1.85; overflow-wrap:anywhere; }
        .graph-legend { line-height:1.6; }
        .ai-hub-hero { padding:27px 30px; }
        .ai-hub-body { padding:27px 28px; }
        .ai-context { gap:8px 10px; padding:13px 15px; line-height:1.6; }
        .ai-section { padding:20px; margin-bottom:22px; border:1px solid #e9eaf3; border-radius:13px; background:#fff; }
        .ai-section-head { margin-bottom:16px; }
        .ai-section-head p { max-width:760px; line-height:1.7; }
        .ai-featured { gap:22px; align-items:center; }
        .ai-featured-main { min-width:0; }
        .ai-featured-metrics { min-width:0; }
        .ai-explore-grid { grid-template-columns:repeat(2,minmax(0,1fr)); gap:13px; }
        .ai-explore-card { min-height:118px; display:flex; flex-direction:column; align-items:flex-start; }
        .ai-explore-card span:last-child { line-height:1.65; }
        .ai-insight-actions { margin-top:16px; }
        .ai-result { margin-top:18px; }
        .ai-chat-suggestions { gap:9px; }
        .ai-chat-suggestion { max-width:100%; text-align:left; }
        .ai-chat-log { min-height:150px; }
        @media(max-width:1100px) {
            .graph-layout { grid-template-columns:1fr; }
            .graph-side { min-height:0; }
        }
        @media(max-width:750px) {
            .ai-hub-hero { padding:21px; }
            .ai-hub-body { padding:17px; }
            .ai-section { padding:15px; }
            .ai-explore-grid { grid-template-columns:1fr; }
            .graph-side { padding:15px; }
            .learning-item { padding:16px; }
        }

        /* Tata letak AI: ringkasan dan percakapan selebar kontainer,
           dua fitur eksplorasi dan rekomendasi tersusun sejajar. */
        .ai-hub-body {
            display:grid;
            grid-template-columns:minmax(0,1fr) minmax(0,1fr);
            align-items:stretch;
            gap:18px;
        }
        .ai-context { grid-column:1 / -1; margin:0; }
        .ai-section { min-width:0; height:100%; margin:0; display:flex; flex-direction:column; }
        .ai-section:nth-of-type(1),
        .ai-section:nth-of-type(4) { grid-column:1 / -1; }
        .ai-section-head { min-height:62px; }
        .ai-section-head > div { min-width:0; }
        .ai-featured { grid-template-columns:minmax(0,1.35fr) minmax(190px,.65fr); align-items:stretch; }
        .ai-featured-main { display:flex; flex-direction:column; align-items:flex-start; }
        .ai-featured-main > p { max-width:650px; }
        .ai-featured-metrics { grid-template-columns:repeat(2,minmax(0,1fr)); align-content:center; }
        .ai-explore-grid { grid-template-columns:repeat(2,minmax(0,1fr)); gap:12px; }
        .ai-explore-card { min-height:142px; height:100%; padding:16px; }
        .ai-explore-card strong { font-size:12px; line-height:1.45; }
        .ai-explore-card span:last-child { font-size:11px; line-height:1.65; }
        .ai-section:nth-of-type(3) .ai-recommend-box { flex:1; }
        .ai-section:nth-of-type(2) .ai-result { margin-top:16px; }
        .ai-section:nth-of-type(3) .ai-insight-actions { margin-top:16px; }
        .ai-chat { display:flex; flex-direction:column; }
        .ai-chat-suggestions { align-items:center; }
        .ai-chat-suggestions-label { flex:0 0 100%; margin-bottom:2px; }
        .ai-chat-log { min-height:170px; max-height:360px; overflow-y:auto; }
        .ai-chat-compose { display:flex; align-items:flex-end; gap:10px; }
        .ai-chat-compose textarea { min-width:0; flex:1; }
        .ai-disclaimer { margin-top:12px; line-height:1.65; }
        /* Jawaban dari semua tombol AI ditampilkan pada satu area yang konsisten. */
        .ai-section { height:auto; align-self:start; }
        .ai-section:nth-of-type(3) .ai-recommend-box { flex:initial; }
        .ai-result-shared { grid-column:1 / -1; width:100%; margin:0; align-self:start; }
        .ai-result-shared .ai-result-body { padding:20px; }
        .ai-result-shared .ai-result-copy { max-width:100%; }
        .ai-result-shared[hidden] { display:none; }

        @media(max-width:900px) {
            .ai-hub-body { grid-template-columns:1fr; }
            .ai-context,.ai-section:nth-of-type(1),.ai-section:nth-of-type(4) { grid-column:1; }
            .ai-section { height:auto; }
        }
        @media(max-width:560px) {
            .ai-hub-body { gap:13px; }
            .ai-context { align-items:flex-start; }
            .ai-featured { grid-template-columns:1fr; }
            .ai-explore-grid { grid-template-columns:1fr; }
            .ai-explore-card { min-height:0; }
            .ai-section-head { min-height:0; }
            .ai-chat-suggestions { align-items:stretch; }
            .ai-chat-suggestion { width:100%; }
        }

        @media(max-width:1100px) {
            .sidebar { width:200px; }
            .main { margin-left:200px; }
            .header { align-items:flex-start; flex-direction:column; }
            .header-right { width:100%; justify-content:flex-start; }
            .content,.header { padding:24px; }
            .cards { grid-template-columns:repeat(2,minmax(0,1fr)); }
            .graph-layout { grid-template-columns:1fr; }
        }
        @media(max-width:750px) {
            .sidebar { position:relative; width:100%; height:auto; }
            .main { margin-left:0; }
            .content,.header { padding:20px 16px; }
            .header-right,.user-profile { width:100%; }
            .header-right { align-items:flex-start; flex-direction:column; }
            .cards,.filter-grid,.learning-grid,.ai-explore-grid { grid-template-columns:1fr; }
            .panel-body,.ai-hub-body { padding:17px; }
            .panel-header,.table-toggle { padding:18px; }
            .table-content { padding:0 18px 18px; }
            .finding-rule { font-size:15px; }
            .ai-featured { grid-template-columns:1fr; }
            .ai-more-grid { grid-template-columns:1fr; }
            #relationshipGraph { min-height:290px; }
            .toggle-right span { display:none; }
        }


        /* =====================================================
           DARK MODE CONSISTENCY PATCH
           Hanya aktif saat body memiliki class dark-mode.
           Light Mode, struktur, fitur, dan logika tidak diubah.
        ===================================================== */
        body.dark-mode {
            background: #111827;
            color: #F3F4F6;
        }
        body.dark-mode .content { color: #F3F4F6; }

        /* Permukaan utama dan sekunder */
        body.dark-mode .stat-card,
        body.dark-mode .panel,
        body.dark-mode .table-panel,
        body.dark-mode .ai-hub,
        body.dark-mode .ai-chat,
        body.dark-mode .ai-result,
        body.dark-mode .graph-side,
        body.dark-mode .learning-item,
        body.dark-mode .ai-mini-insight,
        body.dark-mode .ai-explore-card,
        body.dark-mode .ai-section {
            background: #1F2937;
            border-color: #374151;
            color: #F3F4F6;
            box-shadow: 0 4px 16px rgba(0,0,0,.14);
        }
        body.dark-mode .panel-header,
        body.dark-mode .table-toggle,
        body.dark-mode .table-content,
        body.dark-mode .ai-chat-head,
        body.dark-mode .ai-chat-compose,
        body.dark-mode .ai-result-head {
            background: #1F2937;
            border-color: #374151;
            color: #F3F4F6;
        }
        body.dark-mode .ai-hub-body { background: #1F2937; }

        /* Tipografi */
        body.dark-mode .page-intro h2,
        body.dark-mode .stat-value,
        body.dark-mode .panel-header h3,
        body.dark-mode .field label,
        body.dark-mode .learning-top h4,
        body.dark-mode .finding-rule,
        body.dark-mode .graph-side h4,
        body.dark-mode .table-toggle h3,
        body.dark-mode .ai-section-head h4,
        body.dark-mode .ai-section h3,
        body.dark-mode .ai-section h4,
        body.dark-mode .ai-section h5,
        body.dark-mode .ai-featured-main h5,
        body.dark-mode .ai-mini-insight strong,
        body.dark-mode .ai-chat-head strong,
        body.dark-mode .ai-result-title {
            color: #F9FAFB;
        }
        body.dark-mode .page-intro p,
        body.dark-mode .stat-label,
        body.dark-mode .stat-note,
        body.dark-mode .panel-header p,
        body.dark-mode .field small,
        body.dark-mode .learning-item p,
        body.dark-mode .learning-footnote,
        body.dark-mode .graph-side p,
        body.dark-mode .table-toggle p,
        body.dark-mode .ai-section-head p,
        body.dark-mode .ai-section p,
        body.dark-mode .ai-featured-main p,
        body.dark-mode .ai-mini-insight p,
        body.dark-mode .ai-explore-card span:last-child,
        body.dark-mode .ai-chat-head small,
        body.dark-mode .ai-disclaimer,
        body.dark-mode .example-caption,
        body.dark-mode .graph-legend,
        body.dark-mode .table-footer {
            color: #AEBACA;
        }

        /* Form, input, dan tombol sekunder */
        body.dark-mode .field input,
        body.dark-mode .field select,
        body.dark-mode .search-input,
        body.dark-mode .ai-chat-compose textarea {
            background: #111827;
            color: #F3F4F6;
            border-color: #4B5563;
        }
        body.dark-mode .field input::placeholder,
        body.dark-mode .search-input::placeholder,
        body.dark-mode .ai-chat-compose textarea::placeholder {
            color: #9CA3AF;
        }
        body.dark-mode .btn-secondary,
        body.dark-mode .value-pill {
            background: #374151;
            color: #E5E7EB;
            border-color: #4B5563;
        }
        body.dark-mode .notice {
            background: #253449;
            border: 1px solid #3B506B;
            color: #D5E5FA;
        }

        /* Panduan Support dan Confidence */
        body.dark-mode .learning-footnote {
            background: #273449;
            border: 1px solid #374151;
            color: #CBD5E1;
        }
        body.dark-mode .learning-top h4 { color: #F3F4F6; }
        body.dark-mode .example-track,
        body.dark-mode .strength-track { background: #374151; }

        /* Temuan utama dan rekomendasi */
        body.dark-mode .finding-card,
        body.dark-mode .graph-wrap,
        body.dark-mode .ai-featured {
            background: linear-gradient(135deg, #202B43, #1D2940);
            border-color: #3D4B68;
        }
        body.dark-mode .finding-label,
        body.dark-mode .finding-badge,
        body.dark-mode .finding-rule i,
        body.dark-mode .strength-head strong {
            color: #B9AEFF;
        }
        body.dark-mode .finding-badge { background: #34345F; }
        body.dark-mode .finding-rule span,
        body.dark-mode .metric-box,
        body.dark-mode .finding-strength,
        body.dark-mode .ai-metric,
        body.dark-mode .ai-product-chip,
        body.dark-mode .ai-link-btn {
            background: #273449;
            border-color: #3B4A60;
            color: #F3F4F6;
        }
        body.dark-mode .finding-copy,
        body.dark-mode .ai-result-copy { color: #D1D5DB; }
        body.dark-mode .finding-strength small,
        body.dark-mode .metric-box small,
        body.dark-mode .ai-metric span { color: #AEBACA; }
        body.dark-mode .recommendation,
        body.dark-mode .ai-recommend-box {
            background: #203B35;
            border: 1px solid #315B4D;
            color: #C7F0DC;
        }

        /* Grafik hubungan produk */
        body.dark-mode .graph-wrap {
            background: #172033;
            border-color: #374151;
        }
        body.dark-mode .graph-node circle {
            fill: #F1EEFF;
            stroke: #8B7CF6;
            stroke-width: 2.5;
        }
        body.dark-mode .graph-node text {
            fill: #17152F;
            font-size: 14px;
            font-weight: 800;
            paint-order: stroke;
            stroke: #F1EEFF;
            stroke-width: .7px;
            stroke-linejoin: round;
        }
        body.dark-mode .graph-node.selected circle { fill: #6D5CE7; stroke: #B7ACFF; }
        body.dark-mode .graph-node.selected text { fill: #FFFFFF; }
        body.dark-mode .graph-edge { stroke: #9B91F5; }
        body.dark-mode .graph-edge:hover,
        body.dark-mode .graph-edge.selected { stroke: #C4B5FD; }
        body.dark-mode .graph-detail,
        body.dark-mode .table-explainer,
        body.dark-mode .ai-context {
            background: #273449;
            border: 1px solid #3B4A60;
            color: #DCE6F4;
        }
        body.dark-mode .graph-detail strong,
        body.dark-mode .table-explainer strong,
        body.dark-mode .ai-context strong { color: #F9FAFB; }
        body.dark-mode .table-explainer p { color: #B7C2D0; }

        /* Tabel */
        body.dark-mode th { background: #273449; color: #CBD5E1; }
        body.dark-mode td { color: #E5E7EB; border-color: #374151; }
        body.dark-mode tbody tr:hover { background: #273449; }
        body.dark-mode .table-explainer { background: #273449; }

        /* Seluruh area AI: cegah panel putih dan teks yang hilang */
        body.dark-mode .ai-section {
            background: #1F2937;
            border-color: #374151;
        }
        body.dark-mode .ai-section .ai-eyebrow { color: #A99BFF; }
        body.dark-mode .ai-featured-tag {
            background: #203B35;
            color: #BDEBD2;
        }
        body.dark-mode .ai-featured-main h5 { color: #F9FAFB; }
        body.dark-mode .ai-featured-main p { color: #C0CAD7; }
        body.dark-mode .ai-product-chip,
        body.dark-mode .ai-metric,
        body.dark-mode .ai-mini-insight,
        body.dark-mode .ai-explore-card {
            background: #273449;
            border-color: #3B4A60;
            color: #E5E7EB;
        }
        body.dark-mode .ai-mini-insight strong,
        body.dark-mode .ai-explore-card strong { color: #F3F4F6; }
        body.dark-mode .ai-explore-card.active {
            background: #302F59;
            border-color: #8B7CF6;
            box-shadow: 0 0 0 2px rgba(139,124,246,.16);
        }
        body.dark-mode .ai-explore-icon,
        body.dark-mode .ai-chat-avatar {
            background: #34345F;
            color: #C4B5FD;
        }
        body.dark-mode .ai-link-btn {
            background: #273449;
            border-color: #4B4A83;
            color: #C4B5FD;
        }
        body.dark-mode .ai-link-btn:hover { background: #34345F; }
        body.dark-mode .ai-result-head { background: #273449; }
        body.dark-mode .ai-result-actions { border-color: #374151; }
        body.dark-mode .ai-loading {
            background: #273449;
            color: #C4B5FD;
        }
        body.dark-mode .ai-markdown-content,
        body.dark-mode .ai-markdown-content p,
        body.dark-mode .ai-markdown-content li { color: #D1D5DB; }
        body.dark-mode .ai-markdown-content h3,
        body.dark-mode .ai-markdown-content h4,
        body.dark-mode .ai-markdown-content strong { color: #F9FAFB; }
        body.dark-mode .ai-markdown-content code { background: #34345F; color: #E5E1FF; }
        body.dark-mode .ai-chat-suggestions { background: #1F2937; border-color: #374151; }
        body.dark-mode .ai-chat-suggestions-label { color: #AEBACA; }
        body.dark-mode .ai-chat-suggestion { background: #303158; border-color: #4B4A83; color: #E5E1FF; }
        body.dark-mode .ai-chat-suggestion:hover { background: #3B3A70; }
        body.dark-mode .ai-chat-log { background: #111827; }
        body.dark-mode .ai-chat-message.ai { background: #273449; border-color: #3B4A60; color: #D1D5DB; }
        body.dark-mode .ai-chat-message.user { background: #5B4BC4; color: #FFFFFF; }
        body.dark-mode .ai-chat-compose { background: #1F2937; border-color: #374151; }

        /* Empty state dan pesan validasi */
        body.dark-mode .empty-state,
        body.dark-mode .result-placeholder { color: #AEBACA; }
        body.dark-mode .error-list { background: #3A2028; border-color: #71333D; color: #FECACA; }

        /* Interaksi fokus keyboard tetap terlihat */
        body.dark-mode button:focus-visible,
        body.dark-mode a:focus-visible,
        body.dark-mode input:focus-visible,
        body.dark-mode select:focus-visible,
        body.dark-mode textarea:focus-visible {
            outline: 2px solid #A99BFF;
            outline-offset: 2px;
        }

        /* =====================================================
           DARK MODE — PENINGKATAN KETERBACAAN / KONTRAS TEKS
           Aturan ini sengaja diletakkan paling akhir agar
           mengalahkan warna teks Light Mode yang tersisa.
           ===================================================== */
        body.dark-mode {
            color: #E5E7EB;
            color-scheme: dark;
        }

        /* Judul, angka penting, dan nama produk */
        body.dark-mode .page-intro h2,
        body.dark-mode .panel-header h3,
        body.dark-mode .learning-top h4,
        body.dark-mode .stat-value,
        body.dark-mode .finding-rule,
        body.dark-mode .finding-rule span,
        body.dark-mode .metric-box strong,
        body.dark-mode .strength-head strong,
        body.dark-mode .ai-result-title,
        body.dark-mode .ai-featured-main h5,
        body.dark-mode .ai-mini-insight strong,
        body.dark-mode .ai-explore-card strong,
        body.dark-mode .graph-detail strong,
        body.dark-mode .table-explainer strong {
            color: #F8FAFC !important;
        }

        /* Paragraf dan keterangan yang harus mudah dibaca */
        body.dark-mode .page-intro p,
        body.dark-mode .panel-header p,
        body.dark-mode .stat-label,
        body.dark-mode .stat-note,
        body.dark-mode .learning-item p,
        body.dark-mode .finding-copy,
        body.dark-mode .graph-side,
        body.dark-mode .graph-side p,
        body.dark-mode .graph-detail,
        body.dark-mode .table-explainer,
        body.dark-mode .table-explainer p,
        body.dark-mode .ai-result-copy,
        body.dark-mode .ai-featured-main p,
        body.dark-mode .ai-markdown-content,
        body.dark-mode .ai-markdown-content p,
        body.dark-mode .ai-markdown-content li,
        body.dark-mode .ai-disclaimer {
            color: #CBD5E1 !important;
        }

        /* Label, metadata, angka pendamping, dan teks sekunder */
        body.dark-mode .intro-meta span,
        body.dark-mode .field label,
        body.dark-mode .field small,
        body.dark-mode .example-caption,
        body.dark-mode .learning-footnote,
        body.dark-mode .finding-strength small,
        body.dark-mode .metric-box small,
        body.dark-mode .strength-head,
        body.dark-mode .ai-metric span,
        body.dark-mode .ai-chat-suggestions-label,
        body.dark-mode .table-toolbar,
        body.dark-mode .table-footer,
        body.dark-mode .graph-legend,
        body.dark-mode .empty-state,
        body.dark-mode .result-placeholder {
            color: #AEBACA !important;
        }

        /* Metadata berbentuk chip */
        body.dark-mode .intro-meta span {
            background: #273449 !important;
            border-color: #475569 !important;
        }

        /* Kartu statistik dan panel informasi */
        body.dark-mode .stat-card,
        body.dark-mode .panel,
        body.dark-mode .learning-item,
        body.dark-mode .metric-box,
        body.dark-mode .finding-strength,
        body.dark-mode .graph-detail,
        body.dark-mode .table-explainer {
            background-color: #1F2937;
            border-color: #3B4A60;
        }

        /* Form, pencarian, dropdown, dan placeholder */
        body.dark-mode .field input,
        body.dark-mode .field select,
        body.dark-mode .search-input,
        body.dark-mode .ai-question,
        body.dark-mode .ai-chat-compose textarea,
        body.dark-mode input,
        body.dark-mode select,
        body.dark-mode textarea {
            background-color: #111827;
            color: #F1F5F9;
            border-color: #475569;
        }
        body.dark-mode input::placeholder,
        body.dark-mode textarea::placeholder {
            color: #94A3B8 !important;
            opacity: 1;
        }
        body.dark-mode select option {
            background: #1F2937;
            color: #F1F5F9;
        }

        /* Tombol sekunder agar teksnya tidak redup */
        body.dark-mode .btn-secondary,
        body.dark-mode .table-toggle,
        body.dark-mode .table-toggle-main {
            background: #334155;
            color: #E2E8F0;
            border-color: #475569;
        }
        body.dark-mode .btn-secondary:hover,
        body.dark-mode .table-toggle:hover,
        body.dark-mode .table-toggle-main:hover {
            background: #475569;
            color: #FFFFFF;
        }

        /* Progress bar dan label confidence */
        body.dark-mode .strength-head,
        body.dark-mode .strength-head span,
        body.dark-mode .strength-head strong {
            color: #E2E8F0 !important;
        }
        body.dark-mode .example-track,
        body.dark-mode .strength-track {
            background: #475569;
        }

        /* Tabel: semua isi, termasuk teks kecil */
        body.dark-mode table,
        body.dark-mode .table-content {
            color: #E2E8F0;
        }
        body.dark-mode th {
            background: #273449 !important;
            color: #F1F5F9 !important;
            border-color: #475569 !important;
        }
        body.dark-mode td {
            color: #DCE5F0 !important;
            border-color: #374151 !important;
        }
        body.dark-mode tbody tr:hover {
            background: #273449 !important;
        }

        /* Grafik: label node tetap terbaca pada lingkaran terang */
        body.dark-mode .graph-node text {
            fill: #17152F !important;
            font-size: 14px !important;
            font-weight: 800 !important;
            paint-order: stroke;
            stroke: #F1EEFF;
            stroke-width: .7px;
            stroke-linejoin: round;
        }
        body.dark-mode .graph-node.selected text {
            fill: #FFFFFF !important;
        }
        body.dark-mode .graph-legend,
        body.dark-mode .graph-side strong {
            color: #E2E8F0 !important;
        }

        /* Kotak sorotan dan rekomendasi */
        body.dark-mode .recommendation,
        body.dark-mode .ai-recommend-box {
            color: #D1FAE5 !important;
        }
        body.dark-mode .notice {
            background: #1E3557;
            border: 1px solid #365783;
            color: #DBEAFE !important;
        }

        /* Ikon dekoratif tidak ikut dipaksa menjadi putih */
        body.dark-mode .stat-icon,
        body.dark-mode .learning-icon,
        body.dark-mode .panel-header-icon,
        body.dark-mode .ai-explore-icon,
        body.dark-mode .ai-chat-avatar {
            /* Pertahankan warna aksen masing-masing ikon. */
        }

    

        /* Grafik Dark Mode: ukuran node sedang dan label berkontras */
        body.dark-mode .graph-node text {
            fill: #1E174A !important;
            font-size: 11px !important;
            font-weight: 700 !important;
            stroke: none !important;
            paint-order: normal !important;
        }

        /* Label tetap terbaca saat node dipilih */
        body.dark-mode .graph-node.selected text {
            fill: #FFFFFF !important;
            font-size: 11px !important;
            font-weight: 700 !important;
            stroke: none !important;
        }


        /* =====================================================
           AI EXPLORE — ALUR HASIL PER FITUR
           Satu panel hasil dipindahkan tepat setelah fitur yang dijalankan.
           ===================================================== */
        .ai-hub-body {
            display:flex;
            flex-direction:column;
            align-items:stretch;
            gap:16px;
        }
        .ai-context { width:100%; margin:0 0 2px; }
        .ai-section { width:100%; min-width:0; height:auto; margin:0; }
        .ai-section-head { min-height:0; }
        .ai-explore-grid {
            display:grid;
            grid-template-columns:repeat(2,minmax(0,1fr));
            gap:13px;
        }
        .ai-explore-card {
            min-height:118px;
            height:100%;
            padding:17px;
            gap:2px;
        }
        .ai-result-shared {
            width:100%;
            margin:0;
            scroll-margin-top:22px;
            border-color:#d9def0;
            box-shadow:0 7px 22px rgba(45,55,110,.07);
        }
        .ai-result-shared .ai-result-head { padding:15px 18px; }
        .ai-result-shared .ai-result-body { padding:20px; }
        .ai-result-shared .ai-result-copy { max-width:100%; font-size:13px; line-height:1.9; }
        .ai-section:has(.ai-explore-card.active) { border-color:#c9c5fa; }
        body.dark-mode .ai-result-shared { border-color:#475569; }
        body.dark-mode .ai-result-shared .ai-result-head { background:#273449; }
        @media(max-width:560px) {
            .ai-hub-body { gap:13px; }
            .ai-explore-grid { grid-template-columns:1fr; }
            .ai-explore-card { min-height:0; }
            .ai-result-shared .ai-result-body { padding:16px; }
        }

        /* =====================================================
           TIPOGRAFI SERAGAM + KONTRAS DARK MODE
           Mengikuti keluarga font menu utama tanpa mengubah ikon.
        ===================================================== */
        body,
        body input,
        body select,
        body textarea,
        body button,
        body table,
        body th,
        body td {
            font-family: Arial, Helvetica, sans-serif !important;
        }
        body { -webkit-font-smoothing: antialiased; text-rendering: optimizeLegibility; }
        body.dark-mode { color:#F3F4F6; }
        body.dark-mode .content,
        body.dark-mode .content p,
        body.dark-mode .content li,
        body.dark-mode .content td,
        body.dark-mode .content label,
        body.dark-mode .content span:not(.fa):not(.fas):not(.far):not(.fab),
        body.dark-mode .content div { text-shadow:none; }
        body.dark-mode .page-intro p,
        body.dark-mode .stat-label,
        body.dark-mode .stat-note,
        body.dark-mode .panel-header p,
        body.dark-mode .field small,
        body.dark-mode .learning-item p,
        body.dark-mode .learning-footnote,
        body.dark-mode .graph-side p,
        body.dark-mode .table-toggle p,
        body.dark-mode .ai-section-head p,
        body.dark-mode .ai-section p,
        body.dark-mode .ai-featured-main p,
        body.dark-mode .ai-mini-insight p,
        body.dark-mode .ai-explore-card span:last-child,
        body.dark-mode .ai-chat-head small,
        body.dark-mode .ai-disclaimer,
        body.dark-mode .example-caption,
        body.dark-mode .graph-legend,
        body.dark-mode .table-footer,
        body.dark-mode .finding-strength small,
        body.dark-mode .metric-box small,
        body.dark-mode .ai-metric span,
        body.dark-mode .ai-chat-suggestions-label {
            color:#CBD5E1 !important;
        }
        body.dark-mode .finding-copy,
        body.dark-mode .ai-result-copy,
        body.dark-mode .ai-markdown-content,
        body.dark-mode .ai-chat-message.ai,
        body.dark-mode .table-explainer p,
        body.dark-mode .graph-detail {
            color:#E2E8F0 !important;
        }
        body.dark-mode .page-intro h2,
        body.dark-mode .stat-value,
        body.dark-mode .panel-header h3,
        body.dark-mode .field label,
        body.dark-mode .learning-top h4,
        body.dark-mode .finding-rule,
        body.dark-mode .graph-side h4,
        body.dark-mode .table-toggle h3,
        body.dark-mode .ai-section-head h4,
        body.dark-mode .ai-section h3,
        body.dark-mode .ai-section h4,
        body.dark-mode .ai-section h5,
        body.dark-mode .ai-featured-main h5,
        body.dark-mode .ai-mini-insight strong,
        body.dark-mode .ai-chat-head strong,
        body.dark-mode .ai-result-title,
        body.dark-mode .ai-markdown-content h3,
        body.dark-mode .ai-markdown-content h4,
        body.dark-mode .ai-markdown-content strong {
            color:#F8FAFC !important;
        }
        body.dark-mode input::placeholder,
        body.dark-mode textarea::placeholder { color:#94A3B8 !important; opacity:1; }

    
        /* =====================================================
           RESPONSIVE LAYOUT — EXPLORE POLA
           Desktop mempertahankan ukuran dan identitas tampilan.
           Tablet dan HP menyesuaikan konten agar tidak bertumpuk.
        ===================================================== */
        .sidebar-toggle {
            display:none;
            width:42px;
            height:42px;
            flex:0 0 42px;
            align-items:center;
            justify-content:center;
            border:1px solid rgba(255,255,255,.35);
            border-radius:10px;
            background:rgba(255,255,255,.16);
            color:#fff;
            font-size:23px;
            cursor:pointer;
        }
        .sidebar-overlay { display:none; }

        @media (max-width:1100px) {
            .content { padding:24px; }
            .cards { grid-template-columns:repeat(2,minmax(0,1fr)); }
            .filter-grid { grid-template-columns:repeat(2,minmax(0,1fr)); }
            .graph-layout { grid-template-columns:minmax(0,1fr); }
            .graph-side { min-width:0; }
            .ai-featured { grid-template-columns:minmax(0,1fr) minmax(170px,.7fr); }
            .ai-more-grid { grid-template-columns:repeat(2,minmax(0,1fr)); }
        }

        @media (max-width:750px) {
            html, body { max-width:100%; overflow-x:hidden; }
            body.sidebar-open { overflow:hidden; }
            .sidebar {
                position:fixed;
                inset:0 auto 0 0;
                z-index:1001;
                width:min(280px,85vw);
                height:100dvh;
                max-height:100dvh;
                padding:22px 16px;
                overflow-y:auto;
                overscroll-behavior:contain;
                transform:translateX(-105%);
                transition:transform .25s ease;
                box-shadow:12px 0 35px rgba(15,23,42,.22);
            }
            body.sidebar-open .sidebar { transform:translateX(0); }
            .sidebar-overlay {
                position:fixed;
                inset:0;
                z-index:1000;
                display:block;
                background:rgba(15,23,42,.48);
                opacity:0;
                visibility:hidden;
                transition:opacity .25s ease,visibility .25s ease;
            }
            body.sidebar-open .sidebar-overlay { opacity:1; visibility:visible; }
            .main { width:100%; min-width:0; margin-left:0; }
            .header {
                display:grid;
                grid-template-columns:42px minmax(0,1fr);
                align-items:start;
                gap:12px;
                padding:18px 16px;
            }
            .sidebar-toggle { display:inline-flex; }
            .header > div:first-of-type { min-width:0; }
            .header h1 { margin:1px 0 6px; font-size:22px; line-height:1.25; }
            .header-description { font-size:12px; line-height:1.55; }
            .header-right {
                grid-column:1 / -1;
                width:100%;
                min-width:0;
                justify-content:flex-start;
                align-items:flex-start;
                gap:10px;
                margin-top:2px;
            }
            .user-profile { width:100%; min-width:0; align-items:flex-start; gap:10px; }
            .user-avatar { width:38px; height:38px; font-size:18px; }
            .user-name { font-size:13px; line-height:1.4; }
            .user-email { font-size:11px; overflow-wrap:anywhere; }
            .user-role { margin-top:6px; font-size:11px; }
            .content { width:100%; padding:20px 14px 28px; }
            .page-intro { margin-bottom:18px; }
            .page-intro h2 { font-size:19px; line-height:1.35; }
            .page-intro p { font-size:12px; line-height:1.7; }
            .intro-meta { gap:7px; }
            .intro-meta span { max-width:100%; white-space:normal; line-height:1.4; }
            .cards { grid-template-columns:repeat(2,minmax(0,1fr)); gap:11px; margin-bottom:18px; }
            .stat-card { padding:15px; border-radius:12px; }
            .stat-top { align-items:flex-start; gap:7px; margin-bottom:10px; }
            .stat-label { font-size:11px; line-height:1.4; }
            .stat-icon { width:34px; height:34px; border-radius:9px; font-size:16px; }
            .stat-value { font-size:21px; }
            .stat-note { font-size:10px; }
            .panel,.table-panel,.ai-hub { margin-bottom:17px; border-radius:13px; }
            .panel-header { align-items:flex-start; padding:16px; gap:10px; }
            .panel-header-icon { width:35px; height:35px; font-size:16px; }
            .panel-header h3,.table-toggle h3 { font-size:15px; line-height:1.4; }
            .panel-header p,.table-toggle p { font-size:11px; }
            .panel-body { padding:16px; }
            .filter-grid { grid-template-columns:minmax(0,1fr); gap:14px; }
            .field input,.field select { height:44px; }
            .filter-actions { gap:8px; }
            .filter-actions .btn { flex:1 1 130px; }
            .notice { align-items:flex-start; font-size:11px; }
            .learning-grid { grid-template-columns:minmax(0,1fr); gap:12px; }
            .learning-item { padding:15px; }
            .finding-card { padding:15px; }
            .finding-rule { gap:8px; font-size:14px; }
            .finding-rule span { padding:8px 9px; }
            .metric-box { min-width:calc(50% - 6px); flex:1 1 125px; }
            .graph-layout { grid-template-columns:minmax(0,1fr); gap:12px; }
            .graph-wrap { padding:6px; }
            #relationshipGraph { width:100%; min-height:250px; height:auto; }
            .graph-side { padding:14px; }
            .table-toggle { align-items:flex-start; padding:15px; gap:9px; }
            .table-toggle-main { min-width:0; align-items:flex-start; gap:9px; }
            .toggle-icon { width:32px; height:32px; font-size:16px; }
            .toggle-right { flex:0 0 auto; gap:5px; }
            .table-content { padding:0 14px 16px; }
            .table-toolbar { align-items:stretch; }
            .search-input { width:100%; max-width:none; }
            .table-wrap { max-width:100%; -webkit-overflow-scrolling:touch; }
            table { min-width:740px; }
            .ai-hub-hero { align-items:flex-start; padding:18px; gap:12px; }
            .ai-hub-hero h3 { font-size:17px; line-height:1.35; }
            .ai-hub-hero p { font-size:11px; }
            .ai-hub-orbit { width:44px; height:44px; flex:0 0 44px; border-radius:13px; font-size:20px; }
            .ai-hub-body { display:flex; flex-direction:column; gap:13px; padding:14px; }
            .ai-section { min-width:0; padding:14px; }
            .ai-section-head { gap:9px; }
            .ai-section-head h4 { font-size:14px; line-height:1.4; }
            .ai-featured { grid-template-columns:minmax(0,1fr); gap:13px; padding:14px; }
            .ai-featured-metrics { grid-template-columns:repeat(2,minmax(0,1fr)); }
            .ai-more-grid { grid-template-columns:minmax(0,1fr); }
            .ai-explore-grid { grid-template-columns:repeat(2,minmax(0,1fr)); gap:9px; }
            .ai-explore-card { min-width:0; min-height:0; padding:12px; }
            .ai-chat-suggestions { align-items:stretch; }
            .ai-chat-suggestion { max-width:100%; }
            .ai-chat-compose { align-items:flex-end; gap:7px; padding:10px; }
            .ai-chat-compose textarea { font-size:12px; }
            .ai-result-shared .ai-result-head { align-items:flex-start; padding:12px; }
            .ai-result-shared .ai-result-body { padding:14px; }
        }

        @media (max-width:420px) {
            .content { padding-right:12px; padding-left:12px; }
            .cards { grid-template-columns:minmax(0,1fr); }
            .stat-card { padding:16px; }
            .ai-explore-grid { grid-template-columns:minmax(0,1fr); }
            .ai-explore-card { display:flex; flex-direction:row; align-items:center; gap:11px; text-align:left; }
            .ai-explore-icon { flex:0 0 36px; margin:0; }
            .ai-explore-card strong { margin:0 0 3px; }
            .ai-explore-card span:last-child { min-width:0; }
            .ai-section-head { flex-direction:column; }
            .metric-box { min-width:100%; }
            .finding-label { flex-wrap:wrap; }
            .finding-badge { margin-left:0; }
            .ai-chat-message { max-width:94%; }
        }

        @media (prefers-reduced-motion:reduce) {
            .sidebar,.sidebar-overlay { transition:none; }
        }

    </style>

<style id="mobile-header-standardization">
@media (max-width: 750px) {
  .header {
    box-sizing: border-box !important;
    display: flex !important;
    flex-direction: row !important;
    flex-wrap: nowrap !important;
    align-items: center !important;
    column-gap: 14px !important;
    min-height: 142px !important;
    padding: 16px 18px !important;
  }
  .header > .sidebar-toggle {
    position: static !important;
    inset: auto !important;
    order: 0 !important;
    display: inline-flex !important;
    flex: 0 0 36px !important;
    align-items: center !important;
    justify-content: center !important;
    width: 36px !important;
    height: 36px !important;
    margin: 0 !important;
    padding: 0 !important;
    font-size: 19px !important;
  }
  .header > div:not(.header-right) {
    order: 1 !important;
    flex: 1 1 0 !important;
    width: auto !important;
    max-width: none !important;
    min-width: 0 !important;
    margin: 0 !important;
  }
  .header > .header-right {
    order: 2 !important;
    display: flex !important;
    flex: 0 1 35% !important;
    width: 35% !important;
    min-width: 0 !important;
    max-width: 35% !important;
    margin: 0 !important;
    padding: 0 !important;
    border: 0 !important;
    justify-content: flex-end !important;
    align-self: center !important;
  }
  .header h1 {
    margin: 0 0 5px !important;
    font-family: inherit !important;
    font-size: 17px !important;
    font-weight: 700 !important;
    line-height: 1.2 !important;
    letter-spacing: -.2px !important;
    overflow-wrap: anywhere !important;
  }
  .header .header-description {
    margin: 0 !important;
    max-width: 100% !important;
    font-family: inherit !important;
    font-size: 10.5px !important;
    font-weight: 400 !important;
    line-height: 1.4 !important;
    overflow-wrap: anywhere !important;
  }
  .header .user-profile {
    display: flex !important;
    width: 100% !important;
    max-width: 100% !important;
    min-width: 0 !important;
    margin: 0 !important;
    align-items: center !important;
    justify-content: flex-end !important;
    gap: 0 !important;
  }
  .header .user-avatar { display: none !important; }
  .header .user-information,
  .header .user-profile > div:last-child {
    display: flex !important;
    flex-direction: column !important;
    align-items: flex-end !important;
    min-width: 0 !important;
    max-width: 100% !important;
    gap: 3px !important;
    text-align: right !important;
  }
  .header .user-name {
    max-width: 100% !important;
    margin: 0 !important;
    font-family: inherit !important;
    font-size: 10.5px !important;
    font-weight: 600 !important;
    line-height: 1.3 !important;
    white-space: nowrap !important;
    overflow: hidden !important;
    text-overflow: ellipsis !important;
  }
  .header .user-email {
    max-width: 100% !important;
    margin: 0 !important;
    font-family: inherit !important;
    font-size: 9px !important;
    line-height: 1.3 !important;
    white-space: nowrap !important;
    overflow: hidden !important;
    text-overflow: ellipsis !important;
  }
  .header .user-role {
    display: inline-flex !important;
    align-self: flex-end !important;
    flex: 0 0 auto !important;
    width: fit-content !important;
    max-width: max-content !important;
    margin: 3px 0 0 !important;
    padding: 2px 7px !important;
    border-radius: 999px !important;
    font-family: inherit !important;
    font-size: 9px !important;
    font-weight: 600 !important;
    line-height: 1.2 !important;
    white-space: nowrap !important;
  }
}
@media (max-width: 390px) {
  .header { column-gap: 10px !important; padding-left: 12px !important; padding-right: 12px !important; }
  .header > .sidebar-toggle { flex-basis: 34px !important; width: 34px !important; height: 34px !important; }
  .header > .header-right { flex-basis: 34% !important; width: 34% !important; max-width: 34% !important; }
  .header h1 { font-size: 15px !important; }
  .header .header-description { font-size: 9.5px !important; }
  .header .user-name { font-size: 9.5px !important; }
  .header .user-email { font-size: 8px !important; }
}
</style>

</head>
@php
    $appTheme = \Illuminate\Support\Facades\DB::table('user_settings')
        ->where('user_id', auth()->id())
        ->value('theme') ?? 'light';
@endphp
<body class="{{ $appTheme === 'dark' ? 'dark-mode' : '' }}">
<aside class="sidebar" id="appSidebar">
    <div class="brand">
        <div class="brand-icon">
            <i class="bi bi-bar-chart-line-fill"></i>
        </div>
        <div class="brand-text">
            <span>Analisis Transaksi</span>
            <span class="brand-store-name">
                {{ Auth::user()->store?->name ?? 'Belum terhubung ke toko' }}
            </span>
        </div>
    </div>

    <nav class="menu">
        <div class="menu-title">Menu Utama</div>

        <a href="{{ route('dashboard') }}"
           class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="bi bi-grid-1x2-fill"></i>
            <span>Dashboard</span>
        </a>

        <a href="{{ route('products.index') }}"
           class="{{ request()->routeIs('products.*') ? 'active' : '' }}">
            <i class="bi bi-box-seam"></i>
            <span>Produk</span>
        </a>

        <a href="{{ route('transactions.index') }}"
           class="{{ request()->routeIs('transactions.*') ? 'active' : '' }}">
            <i class="bi bi-receipt"></i>
            <span>Transaksi</span>
        </a>

        <a href="{{ route('explore.index') }}"
           class="{{ request()->routeIs('explore.*') ? 'active' : '' }}">
            <i class="bi bi-search"></i>
            <span>Explore Pola</span>
        </a>

        @if (Auth::user()->isAdmin())
            <a href="{{ route('employees.index') }}">
                <i class="bi bi-people"></i>
                <span>Manajemen Karyawan</span>
            </a>

            <a href="{{ route('activity-logs.index') }}"
               class="{{ request()->routeIs('activity-logs.*') ? 'active' : '' }}">
                <i class="bi bi-clock-history"></i>
                <span>Riwayat Aktivitas</span>
            </a>
        @endif

        <div class="menu-title">Pengaturan</div>

        <a href="{{ route('profile.edit') }}"
           class="{{ request()->routeIs('profile.*') ? 'active' : '' }}">
            <i class="bi bi-person-circle"></i>
            <span>Pengaturan Akun</span>
        </a>

        <a href="{{ route('settings.index') }}"
           class="{{ request()->routeIs('settings.*') ? 'active' : '' }}">
            <i class="bi bi-gear-fill"></i>
            <span>Pengaturan</span>
        </a>

    </nav>

    <form method="POST" action="{{ route('logout') }}" class="logout-form">
        @csrf
        <button type="submit" class="logout-button">
            <i class="bi bi-box-arrow-left"></i>
            <span>Keluar</span>
        </button>
    </form>
</aside>
<div class="sidebar-overlay" id="sidebarOverlay" aria-hidden="true"></div>
<main class="main">
    <header class="header">
        <button type="button" class="sidebar-toggle" id="sidebarToggle" aria-label="Buka menu navigasi" aria-controls="appSidebar" aria-expanded="false">
            <i class="bi bi-list"></i>
        </button>
        <div><h1>Explore Pola</h1><p class="header-description">Jelajahi hubungan antarproduk dan pahami kebiasaan pembelian pelanggan.</p></div>
        <div class="header-right"><div class="user-profile">
            <div class="user-avatar"><i class="bi bi-person-fill"></i></div>
            <div><div class="user-name">Halo, {{ Auth::user()->name }}!</div><div class="user-email">{{ Auth::user()->email }}</div><div class="user-role">{{ Auth::user()->isAdmin() ? 'Administrator' : 'User' }}</div></div>
        </div></div>
    </header>
    <section class="content">
        <div class="page-intro">
            <h2>Kenali pola belanja pelanggan</h2>
            <p>Lihat produk yang sering muncul dalam pesanan yang sama. Hasil analisis dapat membantu kamu memahami kebiasaan pembelian dan mempertimbangkan ide penjualan berdasarkan data toko.</p>
            <div class="intro-meta"><span><i class="bi bi-calendar3"></i> {{ \Carbon\Carbon::parse($dateFrom)->translatedFormat('d M Y') }} – {{ \Carbon\Carbon::parse($dateTo)->translatedFormat('d M Y') }}</span><span><i class="bi bi-shield-check"></i> Berdasarkan transaksi toko</span><span><i class="bi bi-sliders"></i> Support minimal 10% · Confidence minimal 60%</span></div>
        </div>

        @if ($errors->any())
            <div class="error-list"><strong>Periksa kembali data yang kamu masukkan:</strong><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
        @endif

        <div class="cards">
            <div class="stat-card"><div class="stat-top"><span class="stat-label">Jumlah Pesanan</span><span class="stat-icon icon-purple"><i class="bi bi-receipt"></i></span></div><div class="stat-value">{{ number_format($jumlahPembelian,0,',','.') }}</div><div class="stat-note">Jumlah pesanan dalam rentang tanggal yang dipilih</div></div>
            <div class="stat-card"><div class="stat-top"><span class="stat-label">Jenis Produk</span><span class="stat-icon icon-blue"><i class="bi bi-box-seam"></i></span></div><div class="stat-value">{{ number_format($totalProduk,0,',','.') }}</div><div class="stat-note">Produk berbeda pada periode terpilih</div></div>
            <div class="stat-card"><div class="stat-top"><span class="stat-label">Pola Ditemukan</span><span class="stat-icon icon-green"><i class="bi bi-diagram-3"></i></span></div><div class="stat-value">{{ number_format($jumlahPolaTampil,0,',','.') }}</div><div class="stat-note">Arah pola yang memenuhi kriteria</div></div>
            <div class="stat-card"><div class="stat-top"><span class="stat-label">Total Penjualan</span><span class="stat-icon icon-orange"><i class="bi bi-cash-stack"></i></span></div><div class="stat-value">Rp {{ number_format($totalPenjualan,0,',','.') }}</div><div class="stat-note">Nilai penjualan pada periode terpilih</div></div>
        </div>

        <section class="panel">
            <div class="panel-header"><div class="panel-header-icon"><i class="bi bi-funnel"></i></div><div><h3>Atur Periode Analisis</h3><p>Pilih rentang tanggal dan produk yang ingin kamu telusuri.</p></div></div>
            <form method="GET" action="{{ route('explore.index') }}">
                <div class="panel-body">
                    <div class="filter-grid">
                        <div class="field"><label for="date_from">Tanggal Mulai</label><input type="date" id="date_from" name="date_from" value="{{ $dateFrom }}" required></div>
                        <div class="field"><label for="date_to">Tanggal Selesai</label><input type="date" id="date_to" name="date_to" value="{{ $dateTo }}" min="{{ $dateFrom }}" required></div>
                       <div class="field"><label for="produk">Produk</label><select id="produk" name="produk"><option value="">Semua produk</option>@foreach ($daftarProduk as $idProduk => $namaProduk)<option value="{{ $idProduk }}" {{ (string) $produkTerpilihId === (string) $idProduk ? 'selected' : '' }}>{{ $namaProduk }}</option>@endforeach</select><small>Pilih produk untuk menampilkan pola yang melibatkan produk tersebut.</small></div>
                    </div>
                    <div class="filter-actions"><button type="submit" class="btn btn-primary"><i class="bi bi-search"></i>Terapkan Filter</button><a href="{{ route('explore.index') }}" class="btn btn-secondary"><i class="bi bi-arrow-counterclockwise"></i>Reset</a></div>
                    <div class="notice"><i class="bi bi-info-circle-fill"></i><div>Kriteria pola ditetapkan otomatis oleh sistem: Support minimal 10% dan Confidence minimal 60%. Filter produk hanya menyaring pola yang ditampilkan, bukan mengubah dasar perhitungannya.</div></div>
                </div>
            </form>
        </section>

        <section class="panel" aria-label="Panduan membaca pola">
            <div class="panel-header"><div class="panel-header-icon"><i class="bi bi-lightbulb"></i></div><div><h3>Cara Membaca Hasil Analisis</h3><p>Dua ukuran utama membantu menjelaskan frekuensi dan kecenderungan produk dibeli bersama.</p></div></div>
            <div class="panel-body">
                <div class="learning-grid">
                    <article class="learning-item"><div class="learning-top"><span class="learning-icon purple"><i class="bi bi-people-fill"></i></span><div><h4>Seberapa sering pasangan muncul?</h4><strong>Support</strong></div></div><p>Dari semua pesanan yang dianalisis, berapa persen pesanan yang berisi produk A dan produk B sekaligus. Contoh: 20 dari 100 pesanan berisi keduanya, jadi Support = 20%.</p><div class="example-track"><div class="example-fill purple-fill" style="width:20%"></div></div><div class="example-caption"><b>20%</b><span>20 dari 100 pesanan berisi A dan B</span></div></article>
                    <article class="learning-item"><div class="learning-top"><span class="learning-icon blue"><i class="bi bi-arrow-repeat"></i></span><div><h4>Seberapa sering produk ikut dibeli?</h4><strong>Confidence</strong></div></div><p>Lihat hanya pesanan yang berisi produk A. Dari kelompok itu, berapa persen yang juga berisi produk B? Contoh: dari 10 pesanan berisi A, ada 6 yang juga berisi B, jadi Confidence A → B = 60%.</p><div class="example-track"><div class="example-fill blue-fill" style="width:60%"></div></div><div class="example-caption"><b>60%</b><span>6 dari 10 pesanan berisi A juga berisi B</span></div></article>
                </div>
                <div class="learning-footnote"><i class="bi bi-info-circle-fill"></i><span>Contoh ini hanya ilustrasi, bukan hasil tokomu. Perhatikan penyebutnya: Support memakai semua pesanan, sedangkan Confidence hanya memakai pesanan yang berisi produk asal. Karena arah dibalik, nilai Confidence juga bisa berbeda.</span></div>
            </div>
        </section>

        <section class="panel">
            <div class="panel-header"><div class="panel-header-icon"><i class="bi bi-stars"></i></div><div><h3>Temuan Menarik</h3><p>Pola paling menonjol dari hasil analisis pada periode dan filter yang sedang dipilih.</p></div></div>
            <div class="panel-body">
                @if ($polaTerkuat)
                    <div class="finding-card">
                        <div class="finding-label"><i class="bi bi-stars"></i> SOROTAN DARI DATA TOKO <span class="finding-badge">Temuan utama</span></div>
                        <div class="finding-rule"><span>{{ $polaTerkuat['produk_asal'] }}</span><i class="bi bi-arrow-right"></i><span>{{ $polaTerkuat['produk_tujuan'] }}</span></div>
                        <div class="metric-row">
                            <div class="metric-box"><small>Support</small><strong>{{ number_format($polaTerkuat['support']*100,1,',','.') }}%</strong></div>
                            <div class="metric-box"><small>Confidence</small><strong>{{ number_format($polaTerkuat['confidence']*100,1,',','.') }}%</strong></div>
                            <div class="metric-box"><small>Pesanan bersama</small><strong>{{ number_format($polaTerkuat['jumlah'],0,',','.') }} pesanan</strong></div>
                        </div>
                        <p class="finding-copy">Dari {{ number_format($polaTerkuat['jumlah_asal'],0,',','.') }} pesanan yang berisi <strong>{{ $polaTerkuat['produk_asal'] }}</strong>, sebanyak {{ number_format($polaTerkuat['jumlah'],0,',','.') }} pesanan juga berisi <strong>{{ $polaTerkuat['produk_tujuan'] }}</strong>. Ini menunjukkan bahwa kedua produk cukup sering muncul bersama dalam data pada periode terpilih.</p>
                        <div class="finding-strength"><div class="strength-head"><span>Confidence pembelian {{ $polaTerkuat['produk_asal'] }} → {{ $polaTerkuat['produk_tujuan'] }}</span><strong>{{ number_format($polaTerkuat['confidence']*100,1,',','.') }}%</strong></div><div class="strength-track"><span style="width:{{ min(100,max(0,$polaTerkuat['confidence']*100)) }}%"></span></div><small>Semakin tinggi nilainya, semakin sering produk tujuan ikut muncul ketika produk asal dibeli.</small></div>
                        <div class="recommendation"><i class="bi bi-lightbulb-fill"></i><div><strong>Ide yang bisa diuji</strong><br>Coba letakkan kedua produk berdekatan atau tawarkan sebagai paket. Jalankan percobaan dalam periode terbatas, lalu bandingkan hasil penjualannya.</div></div>
                    </div>
                @else
                    <div class="empty-state"><i class="bi bi-search"></i><strong>Belum ada pola yang memenuhi kriteria sistem.</strong><br>Periksa rentang tanggal atau pilihan produk. Pola ditampilkan jika Support mencapai 10% dan Confidence mencapai 60%.</div>
                @endif
            </div>
        </section>

        <section class="panel">
            <div class="panel-header"><div class="panel-header-icon"><i class="bi bi-diagram-3"></i></div><div><h3>Peta Hubungan Produk</h3><p>Lingkaran mewakili produk, sedangkan garis menunjukkan pasangan yang memenuhi kriteria analisis. Pilih lingkaran atau garis untuk melihat detailnya.</p></div></div>
            <div class="panel-body">
                @if (!empty($hubunganProduk))
                    <div class="graph-layout">
                        <div>
                            <div class="graph-wrap"><svg id="relationshipGraph" viewBox="0 0 800 420" role="img" aria-label="Peta hubungan antarproduk"></svg></div>
                            <div class="graph-legend"><span><i class="legend-dot"></i> Produk</span><span><i class="legend-line"></i> Hubungan pembelian</span><span>Garis lebih tebal menunjukkan lebih banyak pesanan bersama.</span></div>
                        </div>
                        <aside class="graph-side"><h4 id="graphDetailTitle">Ringkasan peta produk</h4><p id="graphDetailText">Ada {{ number_format($jumlahPasanganUnik,0,',','.') }} pasangan produk yang memenuhi kriteria. Pilih lingkaran untuk melihat produk lain yang pernah muncul bersamanya. Pilih garis untuk melihat jumlah pesanan bersama dan persentasenya.</p><div class="graph-detail" id="graphMetric">Panduan membaca:
• Lingkaran mewakili satu produk.
• Garis menghubungkan dua produk yang muncul bersama sesuai kriteria.
• Support: dari semua pesanan, berapa persen berisi kedua produk.
• Confidence A → B: dari pesanan yang berisi A, berapa persen juga berisi B.

Pilih garis untuk melihat angka pasangan. Pilih lingkaran untuk melihat produk terkait.</div><button type="button" class="btn btn-secondary" id="clearGraphSelection" style="margin-top:12px;width:100%">Tampilkan semua</button></aside>
                    </div>
                @else
                    <div class="empty-state"><i class="bi bi-diagram-3"></i><strong>Belum ada hubungan produk untuk ditampilkan.</strong><br>Peta akan terisi ketika ada pasangan produk yang memenuhi kriteria analisis.</div>
                @endif
            </div>
        </section>

        <details class="table-panel" id="rulesPanel">
            <summary class="table-toggle"><span class="table-toggle-main"><span class="toggle-icon"><i class="bi bi-list-ul"></i></span><span><h3>Daftar Pola Pembelian</h3><p>Buka untuk melihat seluruh pola, mencari produk, dan mengurutkan hasil.</p></span></span><span class="toggle-right"><span>{{ number_format($jumlahPolaTampil,0,',','.') }} pola tersedia</span><i class="bi bi-chevron-down"></i></span></summary>
            <div class="table-content">
                @if (!empty($hasilPola))
                    <div class="table-toolbar"><input type="search" class="search-input" id="ruleSearch" placeholder="Cari nama produk..." aria-label="Cari pola pembelian"><span style="color:#64748b;font-size:11px" id="ruleCount">Menampilkan {{ count($hasilPola) }} pola</span></div>
                    <div class="table-wrap"><table id="rulesTable"><thead><tr><th><button type="button" data-sort="text">Produk asal ↕</button></th><th><button type="button" data-sort="text">Produk tujuan ↕</button></th><th><button type="button" data-sort="number">Support ↕</button></th><th><button type="button" data-sort="number">Confidence ↕</button></th><th><button type="button" data-sort="number">Pesanan bersama ↕</button></th></tr></thead><tbody>
                        @foreach ($hasilPola as $pola)
                            <tr><td class="product-name">{{ $pola['produk_asal'] }}</td><td>{{ $pola['produk_tujuan'] }}</td><td><span class="value-pill">{{ number_format($pola['support']*100,1,',','.') }}%</span></td><td><span class="value-pill">{{ number_format($pola['confidence']*100,1,',','.') }}%</span></td><td>{{ number_format($pola['jumlah'],0,',','.') }}</td></tr>
                        @endforeach
                    </tbody></table></div>
                    <div class="table-explainer"><i class="bi bi-info-circle-fill"></i><div><strong>Catatan membaca tabel</strong><p>Produk asal dan tujuan menunjukkan arah hubungan. Support dihitung dari seluruh pesanan yang dianalisis, sedangkan Confidence dihitung dari pesanan yang memuat produk asal.</p></div></div>
                @else
                    <div class="empty-state"><i class="bi bi-inbox"></i><strong>Belum ada pola untuk ditampilkan.</strong><br>Ubah rentang tanggal atau pilih semua produk untuk melihat hasil lainnya.</div>
                @endif
            </div>
        </details>

        <section class="ai-hub">
            <div class="ai-hub-hero"><div><h3>AI Insight Interaktif</h3><p>Gunakan hasil analisis transaksi untuk memahami peluang, menyusun ide penjualan, dan mendapatkan penjelasan dengan bahasa sederhana.</p></div><div class="ai-hub-orbit"><i class="bi bi-stars"></i></div></div>
            <div class="ai-hub-body">
                <div class="ai-context"><i class="bi bi-database-check"></i><span>Konteks aktif:</span><strong>{{ \Carbon\Carbon::parse($dateFrom)->translatedFormat('d M Y') }} – {{ \Carbon\Carbon::parse($dateTo)->translatedFormat('d M Y') }}</strong><span>·</span><strong>{{ $produkTerpilih !== '' ? $produkTerpilih : 'Semua produk' }}</strong><span>·</span><span>{{ number_format($jumlahPembelian,0,',','.') }} pesanan dianalisis</span></div>

                <section class="ai-section">
                    <div class="ai-section-head"><div><span class="ai-eyebrow">01 · RINGKASAN OTOMATIS</span><h4>Insight dari data toko</h4><p>Ringkasan awal diambil dari pola teratas yang benar-benar ditemukan.</p></div></div>
                    @if ($polaTerkuat)
                        <div class="ai-featured"><div class="ai-featured-main"><span class="ai-featured-tag"><i class="bi bi-check-circle-fill"></i> Berdasarkan data transaksi</span><h5>{{ $polaTerkuat['produk_asal'] }} sering diikuti pembelian {{ $polaTerkuat['produk_tujuan'] }}</h5><p>Pasangan ini muncul pada {{ number_format($polaTerkuat['jumlah'],0,',','.') }} pesanan. Dari pesanan yang berisi produk asal, {{ number_format($polaTerkuat['confidence']*100,1,',','.') }}% juga memuat produk tujuan.</p><div class="ai-product-pair"><span class="ai-product-chip">{{ $polaTerkuat['produk_asal'] }}</span><i class="bi bi-arrow-right"></i><span class="ai-product-chip">{{ $polaTerkuat['produk_tujuan'] }}</span></div></div><div class="ai-featured-metrics"><div class="ai-metric"><strong>{{ number_format($polaTerkuat['support']*100,1,',','.') }}%</strong><span>Support</span></div><div class="ai-metric"><strong>{{ number_format($polaTerkuat['confidence']*100,1,',','.') }}%</strong><span>Confidence</span></div><div class="ai-metric"><strong>{{ number_format($polaTerkuat['jumlah'],0,',','.') }}</strong><span>Pesanan bersama</span></div><div class="ai-metric"><strong>{{ number_format($jumlahPembelian,0,',','.') }}</strong><span>Total pesanan</span></div></div></div>
                    @else
                        <div class="empty-state"><i class="bi bi-lightbulb"></i><strong>Belum ada insight pola yang dapat diringkas.</strong><br>AI tetap bisa menjelaskan data yang tersedia, tetapi belum dapat menyimpulkan pasangan produk yang memenuhi kriteria.</div>
                    @endif
                    <div class="ai-insight-actions"><button type="button" class="btn btn-primary ai-run-prompt" data-question="Buat ringkasan singkat hasil analisis transaksi yang sedang aktif. Gunakan hanya data yang tersedia, jelaskan Support dan Confidence dengan bahasa sederhana. Jika tidak ada pola yang lolos kriteria, jelaskan keterbatasannya."><i class="bi bi-stars"></i> Buat ringkasan AI</button></div>
                </section>

                <section class="ai-section">
                    <div class="ai-section-head"><div><span class="ai-eyebrow">02 · EKSPLORASI AI</span><h4>Apa yang ingin kamu ketahui?</h4><p>Pilih topik untuk meminta AI membahas hasil analisis lebih dalam.</p></div></div>
                    <div class="ai-explore-grid">
                        <button type="button" class="ai-explore-card" data-topic="peluang" data-question="Cari peluang tersembunyi dari hasil analisis transaksi yang sedang aktif. Sebutkan pola pendukung beserta nilai Support, Confidence, dan jumlah pesanan. Jangan membuat angka. Jika tidak ada pola yang cukup kuat, katakan dengan jelas."><span class="ai-explore-icon"><i class="bi bi-gem"></i></span><strong>Peluang tersembunyi</strong><span>Temukan hubungan produk yang layak diperhatikan.</span></button>
                        <button type="button" class="ai-explore-card" data-topic="bundling" data-question="Berikan ide bundling berdasarkan pola pembelian yang benar-benar ditemukan. Sebutkan produk, data Support, Confidence, jumlah pesanan, dan cara uji sederhana. Jangan menjanjikan kenaikan penjualan atau membuat angka."><span class="ai-explore-icon"><i class="bi bi-box2-heart"></i></span><strong>Ide bundling</strong><span>Temukan produk yang berpeluang ditawarkan bersama.</span></button>
                        <button type="button" class="ai-explore-card" data-topic="pelanggan" data-question="Jelaskan kecenderungan pembelian yang terlihat dari hasil analisis transaksi. Gunakan bahasa sederhana dan dukung setiap kesimpulan dengan angka yang tersedia. Jangan menyimpulkan karakter pribadi pelanggan."><span class="ai-explore-icon"><i class="bi bi-people"></i></span><strong>Kebiasaan pelanggan</strong><span>Pahami kecenderungan pembelian dari data.</span></button>
                        <button type="button" class="ai-explore-card" data-topic="analisis" data-question="Bedah hasil analisis pembelian dengan bahasa yang mudah dipahami. Jelaskan arti Support dan Confidence, contoh pembacaannya, pola terkuat, serta batasan hasil analisis. Jangan mengarang angka."><span class="ai-explore-icon"><i class="bi bi-bar-chart-line"></i></span><strong>Bedah hasil analisis</strong><span>Pahami arti angka dan arah hubungan produk.</span></button>
                    </div>
                </section>

                <section class="ai-section">
                    <div class="ai-section-head"><div><span class="ai-eyebrow">03 · UBAH TEMUAN MENJADI AKSI</span><h4>Rekomendasi bisnis</h4><p>Minta AI menyusun langkah yang bisa dipertimbangkan berdasarkan pola pembelian tokomu.</p></div></div>
                    <div class="ai-recommend-box"><i class="bi bi-bullseye"></i><div><strong>Mulai dari data, lanjutkan dengan percobaan kecil.</strong><p>Rekomendasi akan mempertimbangkan pasangan produk, Support, Confidence, dan jumlah pesanan pendukung. Saran merupakan ide untuk diuji, bukan jaminan hasil penjualan.</p></div></div>
                    <div class="ai-insight-actions"><button type="button" class="btn btn-primary ai-run-prompt" data-question="Berdasarkan hasil analisis transaksi yang aktif, buat rekomendasi bisnis yang realistis untuk pemilik toko. Prioritaskan ide bundling, penempatan produk, atau promosi. Untuk setiap saran, jelaskan pola pendukung, nilai Support dan Confidence, langkah percobaan, serta cara mengevaluasinya. Jangan membuat angka atau menjanjikan hasil. Jika data tidak cukup, katakan dengan jelas."><i class="bi bi-stars"></i> Buat rekomendasi untuk toko</button></div>
                </section>

                <div class="ai-result ai-result-shared" id="aiExploreResult" hidden>
                    <div class="ai-result-head">
                        <div class="ai-result-title"><i class="bi bi-stars"></i><span id="aiResultTitle">Jawaban AI</span></div>
                        <button type="button" class="ai-link-btn" id="copyExploreResult"><i class="bi bi-copy"></i> Salin hasil</button>
                    </div>
                    <div class="ai-result-body">
                        <div class="ai-result-copy" id="aiExploreAnswer"></div>
                        <div class="ai-result-actions">
                            <button type="button" class="ai-link-btn ai-followup" data-followup="Jelaskan bukti angka yang mendukung temuan tersebut dengan contoh sederhana."><i class="bi bi-clipboard-data"></i> Lihat bukti data</button>
                            <button type="button" class="ai-link-btn ai-followup" data-followup="Berikan langkah praktis yang bisa saya coba berdasarkan temuan tersebut."><i class="bi bi-arrow-up-right-circle"></i> Apa yang bisa dilakukan?</button>
                        </div>
                    </div>
                </div>

                <section class="ai-section">
                    <div class="ai-section-head"><div><span class="ai-eyebrow">04 · TANYA LANGSUNG</span><h4>Ngobrol dengan Asisten AI</h4><p>Tanyakan hal lain tentang pola dan transaksi yang sedang dianalisis.</p></div></div>
                    <div class="ai-chat">
                        <div class="ai-chat-head"><div class="ai-chat-avatar"><i class="bi bi-chat-heart"></i></div><div><strong>Asisten Analisis</strong><small>Memahami periode, filter, dan hasil analisis yang sedang kamu gunakan</small></div></div>
                        <div class="ai-chat-suggestions" aria-label="Contoh pertanyaan yang sering diajukan">
                            <span class="ai-chat-suggestions-label">CONTOH PERTANYAAN</span>
                            <button type="button" class="ai-chat-suggestion" data-chat-question="Apa pola pembelian paling kuat dari hasil analisis ini?">Pola pembelian paling kuat</button>
                            <button type="button" class="ai-chat-suggestion" data-chat-question="Produk apa saja yang paling sering dibeli bersama? Jelaskan berdasarkan data yang tersedia.">Produk yang sering dibeli bersama</button>
                            <button type="button" class="ai-chat-suggestion" data-chat-question="Tolong jelaskan arti Support dan Confidence pada hasil analisis toko saya dengan bahasa sederhana.">Apa arti Support dan Confidence?</button>
                            <button type="button" class="ai-chat-suggestion" data-chat-question="Produk mana yang cocok dipertimbangkan untuk dibuat paket bundling? Sertakan pola dan angka pendukung dari data.">Ide paket bundling</button>
                            <button type="button" class="ai-chat-suggestion" data-chat-question="Apa yang bisa saya lakukan untuk meningkatkan penjualan berdasarkan pola pembelian yang ditemukan? Berikan saran yang realistis.">Cara meningkatkan penjualan</button>
                            <button type="button" class="ai-chat-suggestion" data-chat-question="Apakah data transaksi saat ini sudah cukup untuk menemukan pola pembelian? Jelaskan keterbatasannya.">Apakah data sudah cukup?</button>
                        </div>
                        <div class="ai-chat-log" id="aiChatLog" aria-live="polite"><div class="ai-chat-message ai">Halo! Pilih salah satu contoh pertanyaan di atas atau tulis pertanyaanmu sendiri. Saya akan menjawab berdasarkan data transaksi yang sedang dianalisis.</div></div>
                        <div class="ai-chat-compose"><textarea id="aiChatInput" rows="1" placeholder="Tulis pertanyaanmu di sini..."></textarea><button type="button" class="ai-chat-send" id="aiChatSend" aria-label="Kirim pertanyaan"><i class="bi bi-send-fill"></i></button></div>
                    </div>
                    <div class="ai-disclaimer"><i class="bi bi-info-circle"></i><span>Jawaban AI perlu ditinjau kembali. Kesimpulan dan rekomendasi dibatasi oleh data transaksi yang tersedia.</span></div>
                </section>
            </div>
        </section>
    </section>
</main>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const relationshipData = @json($hubunganProduk);
    const exploreResult = document.getElementById('aiExploreResult');
    const exploreAnswer = document.getElementById('aiExploreAnswer');
    const resultTitle = document.getElementById('aiResultTitle');
    const chatLog = document.getElementById('aiChatLog');
    const chatInput = document.getElementById('aiChatInput');
    const chatSend = document.getElementById('aiChatSend');
    const copyExploreButton = document.getElementById('copyExploreResult');
    let lastExploreAnswer = '';
    let conversationHistory = [];
    let activeRequest = false;
    const aiContext = {
        date_from: @json($dateFrom),
        date_to: @json($dateTo),
        min_support: @json($minSupport),
        min_confidence: @json($minConfidence),
        produk: @json($produkTerpilih)
    };

    async function requestAI(question, history = []) {
        const historyContext = history.length
            ? '\n\nRiwayat percakapan sebelumnya (gunakan sebagai konteks):\n' + history.map(item => (item.role === 'user' ? 'Pengguna: ' : 'Asisten: ') + item.content).join('\n')
            : '';
        const response = await fetch(@json(route('explore.ai')), {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': @json(csrf_token())
            },
            body: JSON.stringify({ pertanyaan: question + historyContext, mode: 'chat', ...aiContext })
        });
        let result;
        try { result = await response.json(); }
        catch (error) { throw new Error('Respons dari layanan AI tidak dapat dibaca.'); }
        if (!response.ok || !result.success) throw new Error(result.message || 'Asisten belum dapat menjawab. Silakan coba lagi.');
        return result.jawaban || 'Belum ada jawaban yang dapat ditampilkan.';
    }

    // Render Markdown sederhana dari AI sebagai elemen DOM yang aman.
    // Konten AI tidak dimasukkan melalui innerHTML sehingga tag/script dari respons tidak dieksekusi.
    function appendInlineMarkdown(parent, text) {
        const pattern = /(\*\*[^*]+\*\*|\*[^*]+\*|`[^`]+`)/g;
        let lastIndex = 0;
        let match;
        while ((match = pattern.exec(text)) !== null) {
            if (match.index > lastIndex) parent.appendChild(document.createTextNode(text.slice(lastIndex, match.index)));
            const token = match[0];
            let node;
            if (token.startsWith('**')) {
                node = document.createElement('strong');
                node.textContent = token.slice(2, -2);
            } else if (token.startsWith('`')) {
                node = document.createElement('code');
                node.textContent = token.slice(1, -1);
            } else {
                node = document.createElement('em');
                node.textContent = token.slice(1, -1);
            }
            parent.appendChild(node);
            lastIndex = pattern.lastIndex;
        }
        if (lastIndex < text.length) parent.appendChild(document.createTextNode(text.slice(lastIndex)));
    }

    function renderAIAnswer(element, answer) {
        element.replaceChildren();
        element.classList.add('ai-markdown-content');
        const lines = String(answer || '').replace(/\r\n?/g, '\n').split('\n');
        let paragraph = [];
        let list = null;
        let listType = null;

        const flushParagraph = () => {
            if (!paragraph.length) return;
            const p = document.createElement('p');
            appendInlineMarkdown(p, paragraph.join(' '));
            element.appendChild(p);
            paragraph = [];
        };
        const closeList = () => { list = null; listType = null; };

        for (const rawLine of lines) {
            const line = rawLine.trim();
            if (!line) { flushParagraph(); closeList(); continue; }

            const heading = line.match(/^#{1,4}\s+(.+)$/);
            if (heading) {
                flushParagraph(); closeList();
                const level = line.startsWith('### ') ? 'h4' : 'h3';
                const h = document.createElement(level);
                appendInlineMarkdown(h, heading[1]);
                element.appendChild(h);
                continue;
            }

            const bullet = line.match(/^[-*•]\s+(.+)$/);
            const numbered = line.match(/^\d+[.)]\s+(.+)$/);
            if (bullet || numbered) {
                flushParagraph();
                const nextType = bullet ? 'ul' : 'ol';
                if (!list || listType !== nextType) {
                    closeList();
                    list = document.createElement(nextType);
                    listType = nextType;
                    element.appendChild(list);
                }
                const li = document.createElement('li');
                appendInlineMarkdown(li, (bullet || numbered)[1]);
                list.appendChild(li);
                continue;
            }

            closeList();
            paragraph.push(line);
        }
        flushParagraph();
    }

    function placeExploreResult(sourceSection) {
        if (sourceSection && exploreResult.previousElementSibling !== sourceSection) {
            sourceSection.insertAdjacentElement('afterend', exploreResult);
        }
        exploreResult.hidden = false;
    }

    function showExploreLoading(title) {
        resultTitle.textContent = title;
        exploreAnswer.replaceChildren();
        const loading = document.createElement('div');
        loading.className = 'ai-loading';
        const icon = document.createElement('i');
        icon.className = 'bi bi-arrow-repeat';
        loading.append(icon, document.createTextNode(' Sedang membaca data dan menyiapkan penjelasan...'));
        exploreAnswer.appendChild(loading);
        exploreResult.hidden = false;
    }

    const exploreResultActions = exploreResult.querySelector('.ai-result-actions');
    let followupsEnabled = false;

    function setExploreFollowups(enabled) {
        followupsEnabled = Boolean(enabled);
        if (exploreResultActions) exploreResultActions.hidden = !followupsEnabled;
    }

    async function runExplore(question, title = 'Hasil eksplorasi', sourceSection = null, enableFollowups = false) {
        if (activeRequest) return;
        activeRequest = true;
        setExploreFollowups(enableFollowups);
        document.querySelectorAll('.ai-run-prompt,.ai-explore-card,.ai-followup').forEach(button => button.disabled = true);
        if (sourceSection) placeExploreResult(sourceSection);
        showExploreLoading(title);
        exploreResult.scrollIntoView({ behavior:'smooth', block:'nearest' });
        try {
            const answer = await requestAI(question);
            lastExploreAnswer = answer;
            renderAIAnswer(exploreAnswer, answer);
            exploreResult.scrollIntoView({ behavior:'smooth', block:'nearest' });
        } catch (error) {
            renderAIAnswer(exploreAnswer, error.message || 'Terjadi kesalahan saat meminta jawaban.');
            exploreResult.scrollIntoView({ behavior:'smooth', block:'nearest' });
        } finally {
            activeRequest = false;
            document.querySelectorAll('.ai-run-prompt,.ai-explore-card,.ai-followup').forEach(button => button.disabled = false);
        }
    }

    document.querySelectorAll('.ai-explore-card').forEach(button => button.addEventListener('click', () => {
        document.querySelectorAll('.ai-explore-card').forEach(card => card.classList.remove('active'));
        button.classList.add('active');
        const titles = { peluang:'Peluang tersembunyi', bundling:'Ide bundling', pelanggan:'Kebiasaan pelanggan', analisis:'Bedah hasil analisis' };
        const enableFollowups = ['peluang', 'bundling', 'pelanggan'].includes(button.dataset.topic);
        runExplore(button.dataset.question, titles[button.dataset.topic] || 'Hasil eksplorasi', button.closest('.ai-section'), enableFollowups);
    }));

    document.querySelectorAll('.ai-run-prompt').forEach(button => button.addEventListener('click', () => {
        const title = button.textContent.toLowerCase().includes('rekomendasi') ? 'Rekomendasi untuk tokomu' : 'Ringkasan hasil analisis';
        const enableFollowups = title === 'Ringkasan hasil analisis';
        runExplore(button.dataset.question, title, button.closest('.ai-section'), enableFollowups);
    }));

    document.querySelectorAll('.ai-followup').forEach(button => button.addEventListener('click', () => {
        const combined = 'Lanjutkan berdasarkan jawaban sebelumnya berikut ini:\n' + lastExploreAnswer + '\n\nPertanyaan lanjutan: ' + (button.dataset.followup || 'Jelaskan lebih lanjut.');
        runExplore(combined, 'Pendalaman hasil analisis', null, followupsEnabled);
    }));

    copyExploreButton?.addEventListener('click', async function () {
        try {
            await navigator.clipboard.writeText(lastExploreAnswer || exploreAnswer.textContent);
            this.innerHTML = '<i class="bi bi-check2"></i> Tersalin';
        } catch (error) {
            resultTitle.textContent = 'Salin tidak tersedia di browser ini';
        }
    });

    function addChatMessage(message, sender) {
        const bubble = document.createElement('div');
        bubble.className = 'ai-chat-message ' + sender;
        if (sender === 'ai') renderAIAnswer(bubble, message);
        else bubble.textContent = message;
        chatLog.appendChild(bubble);
        chatLog.scrollTop = chatLog.scrollHeight;
        return bubble;
    }

    async function sendChatMessage() {
        const question = chatInput.value.trim();
        if (!question || activeRequest) return;
        activeRequest = true;
        chatInput.value = '';
        addChatMessage(question, 'user');
        const loading = addChatMessage('Sedang membaca konteks analisis dan menyiapkan jawaban...', 'ai');
        chatSend.disabled = true;
        try {
            const answer = await requestAI(question, conversationHistory);
            renderAIAnswer(loading, answer);
            conversationHistory.push({ role:'user', content:question }, { role:'assistant', content:answer });
            if (conversationHistory.length > 12) conversationHistory = conversationHistory.slice(-12);
        } catch (error) {
            renderAIAnswer(loading, error.message || 'Terjadi kesalahan. Silakan coba lagi.');
        } finally {
            activeRequest = false;
            chatSend.disabled = false;
            chatInput.focus();
        }
    }

    document.querySelectorAll('.ai-chat-suggestion').forEach(button => {
        button.addEventListener('click', () => {
            if (activeRequest) return;
            chatInput.value = button.dataset.chatQuestion || '';
            sendChatMessage();
        });
    });

    chatSend?.addEventListener('click', sendChatMessage);
    chatInput?.addEventListener('keydown', event => {
        if (event.key === 'Enter' && !event.shiftKey) {
            event.preventDefault();
            sendChatMessage();
        }
    });

    // Tabel pola: pencarian dan pengurutan kolom.
    const rulesTable = document.getElementById('rulesTable');
    const ruleSearch = document.getElementById('ruleSearch');
    const ruleCount = document.getElementById('ruleCount');
    if (rulesTable) {
        const tbody = rulesTable.querySelector('tbody');
        const originalRows = [...tbody.querySelectorAll('tr')];
        let sortColumn = -1;
        let sortDirection = 1;
        function updateRuleRows() {
            const keyword = (ruleSearch?.value || '').trim().toLocaleLowerCase('id');
            let visibleRows = originalRows.filter(row => row.textContent.toLocaleLowerCase('id').includes(keyword));
            if (sortColumn >= 0) {
                visibleRows.sort((a,b) => {
                    const cellA = a.cells[sortColumn].textContent.trim();
                    const cellB = b.cells[sortColumn].textContent.trim();
                    const isNumber = sortColumn >= 2;
                    const valueA = isNumber ? parseFloat(cellA.replace(/[^0-9,.-]/g,'').replace(',','.')) || 0 : cellA.toLocaleLowerCase('id');
                    const valueB = isNumber ? parseFloat(cellB.replace(/[^0-9,.-]/g,'').replace(',','.')) || 0 : cellB.toLocaleLowerCase('id');
                    return (valueA > valueB ? 1 : valueA < valueB ? -1 : 0) * sortDirection;
                });
            }
            originalRows.forEach(row => row.hidden = !visibleRows.includes(row));
            visibleRows.forEach(row => tbody.appendChild(row));
            if (ruleCount) ruleCount.textContent = 'Menampilkan ' + visibleRows.length + ' dari ' + originalRows.length + ' pola';
        }
        ruleSearch?.addEventListener('input', updateRuleRows);
        rulesTable.querySelectorAll('th button[data-sort]').forEach((button,index) => button.addEventListener('click', () => {
            if (sortColumn === index) sortDirection *= -1;
            else { sortColumn = index; sortDirection = 1; }
            updateRuleRows();
        }));
    }

    // Peta hubungan: node dan garis dibentuk dari pasangan hasil analisis.
    const graph = document.getElementById('relationshipGraph');
    if (graph && relationshipData.length) {
        const ns = 'http://www.w3.org/2000/svg';
        const width = 800, height = 420, centerX = width / 2, centerY = height / 2;
        const nodeMap = new Map();
        relationshipData.forEach(pair => {
            nodeMap.set(String(pair.produk_a_id), { id:String(pair.produk_a_id), name:pair.produk_a });
            nodeMap.set(String(pair.produk_b_id), { id:String(pair.produk_b_id), name:pair.produk_b });
        });
        const nodes = [...nodeMap.values()];
        const radius = Math.min(150, 75 + nodes.length * 5);
        nodes.forEach((node,index) => {
            const angle = (Math.PI * 2 * index / nodes.length) - Math.PI / 2;
            node.x = centerX + Math.cos(angle) * radius;
            node.y = centerY + Math.sin(angle) * radius;
        });
        const edges = [];
        const nodeElements = new Map();
        function svgElement(tag, attributes = {}) {
            const element = document.createElementNS(ns, tag);
            Object.entries(attributes).forEach(([key,value]) => element.setAttribute(key,value));
            return element;
        }
        const detailTitle = document.getElementById('graphDetailTitle');
        const detailText = document.getElementById('graphDetailText');
        const detailMetric = document.getElementById('graphMetric');
        const percent = value => (Number(value || 0) * 100).toLocaleString('id-ID', { maximumFractionDigits: 1 }) + '%';
        const count = value => Number(value || 0).toLocaleString('id-ID');

        function showPair(pair) {
            detailTitle.textContent = pair.produk_a + ' dan ' + pair.produk_b;
            detailText.textContent = 'Kedua produk tercatat dibeli dalam pesanan yang sama sebanyak ' + count(pair.jumlah) + ' kali pada rentang tanggal yang sedang dipilih.';
            detailMetric.textContent =
                'RINGKASAN HUBUNGAN\n' +
                'Pesanan bersama: ' + count(pair.jumlah) + ' pesanan\n' +
                'Support: ' + percent(pair.support) + ' dari semua pesanan berisi kedua produk.\n\n' +
                'ARAH PEMBELIAN\n' +
                'Confidence A → B: dari pesanan yang berisi ' + pair.produk_a + ', sebanyak ' + percent(pair.confidence_ab) + ' juga berisi ' + pair.produk_b + '.\n' +
                'Confidence B → A: dari pesanan yang berisi ' + pair.produk_b + ', sebanyak ' + percent(pair.confidence_ba) + ' juga berisi ' + pair.produk_a + '.\n\n' +
                'Artinya: Confidence menunjukkan kecenderungan kedua produk muncul dalam pesanan yang sama, bukan jaminan bahwa pembelian satu produk menyebabkan pembelian produk lainnya.';
        }

        function selectNode(nodeId) {
            const connected = new Set([nodeId]);
            const relatedPairs = relationshipData.filter(pair => {
                const isRelated = String(pair.produk_a_id) === nodeId || String(pair.produk_b_id) === nodeId;
                if (isRelated) {
                    connected.add(String(pair.produk_a_id));
                    connected.add(String(pair.produk_b_id));
                }
                return isRelated;
            });
            nodeElements.forEach((element,id) => element.classList.toggle('dimmed', !connected.has(id)));
            edges.forEach(edge => edge.element.classList.toggle('dimmed', edge.a !== nodeId && edge.b !== nodeId));
            nodeElements.forEach((element,id) => element.classList.toggle('selected', id === nodeId));
            const node = nodeMap.get(nodeId);
            const linked = connected.size - 1;
            detailTitle.textContent = 'Produk: ' + node.name;
            detailText.textContent = linked
                ? node.name + ' memiliki hubungan dengan ' + linked + ' produk lain berdasarkan pesanan yang dianalisis. Berikut rincian setiap pasangan yang terhubung.'
                : 'Belum ada produk lain yang terhubung dengan produk ini pada hasil analisis.';
            if (!relatedPairs.length) {
                detailMetric.textContent = 'Tidak ada pasangan produk yang memenuhi kriteria untuk ditampilkan.';
                return;
            }
            const lines = relatedPairs.map(pair => {
                const nodeIsA = String(pair.produk_a_id) === nodeId;
                const otherName = nodeIsA ? pair.produk_b : pair.produk_a;
                const confidence = nodeIsA ? pair.confidence_ab : pair.confidence_ba;
                return '• ' + otherName + '\n  Muncul bersama: ' + count(pair.jumlah) + ' pesanan.\n  Support: ' + percent(pair.support) + ' dari semua pesanan memuat keduanya.\n  Confidence: dari pesanan yang memuat ' + node.name + ', ' + percent(confidence) + ' juga memuat ' + otherName + '.';
            });
            detailMetric.textContent = 'PRODUK YANG TERHUBUNG (' + linked + ')\n\n' + lines.join('\n\n') + '\n\nSupport dihitung dari seluruh pesanan pada periode terpilih. Confidence dibaca dari arah produk yang sedang dipilih.';
        }
        relationshipData.forEach(pair => {
            const a = nodeMap.get(String(pair.produk_a_id));
            const b = nodeMap.get(String(pair.produk_b_id));
            const edge = svgElement('line', { x1:a.x, y1:a.y, x2:b.x, y2:b.y, class:'graph-edge', 'stroke-width':Math.min(7,2 + pair.jumlah / Math.max(1, relationshipData.reduce((maximum, item) => Math.max(maximum, Number(item.jumlah) || 0), 0)) * 4) });
            edge.addEventListener('click', () => {
                graph.querySelectorAll('.selected,.dimmed').forEach(el => el.classList.remove('selected','dimmed'));
                edge.classList.add('selected');
                showPair(pair);
            });
            graph.appendChild(edge);
            edges.push({ element:edge, a:String(pair.produk_a_id), b:String(pair.produk_b_id) });
        });
        nodes.forEach(node => {
            const group = svgElement('g', {
                class:'graph-node', tabindex:'0', role:'button',
                'aria-label':'Produk ' + node.name
            });
            const nodeRadius = 38;
            group.appendChild(svgElement('circle', {
                cx:node.x, cy:node.y, r:nodeRadius
            }));

            // Bungkus nama produk menjadi beberapa baris agar tidak terpotong.
            const label = svgElement('text', {
                x:node.x, y:node.y, 'text-anchor':'middle',
                'dominant-baseline':'middle'
            });
            const words = String(node.name || '').trim().split(/\s+/);
            const lines = [];
            let currentLine = '';
            const maxChars = 12;
            words.forEach(word => {
                const candidate = currentLine ? currentLine + ' ' + word : word;
                if (candidate.length <= maxChars || !currentLine) {
                    currentLine = candidate;
                } else {
                    lines.push(currentLine);
                    currentLine = word;
                }
            });
            if (currentLine) lines.push(currentLine);

            // Maksimal tiga baris; baris terakhir dipendekkan bila nama terlalu panjang.
            const visibleLines = lines.slice(0, 3);
            if (lines.length > 3) {
                const last = visibleLines[2];
                visibleLines[2] = last.length > 9 ? last.slice(0, 8) + '…' : last + '…';
            }
            const lineHeight = 12;
            const firstDy = -((visibleLines.length - 1) * lineHeight) / 2;
            visibleLines.forEach((line, index) => {
                const tspan = svgElement('tspan', {
                    x:node.x,
                    dy:index === 0 ? firstDy : lineHeight
                });
                tspan.textContent = line;
                label.appendChild(tspan);
            });
            group.appendChild(label);

            // Nama lengkap tetap tersedia saat lingkaran diarahkan kursor.
            const title = svgElement('title');
            title.textContent = node.name;
            group.appendChild(title);

            group.addEventListener('click', () => selectNode(node.id));
            group.addEventListener('keydown', event => {
                if (event.key === 'Enter' || event.key === ' ') {
                    event.preventDefault();
                    selectNode(node.id);
                }
            });
            graph.appendChild(group);
            nodeElements.set(node.id,group);
        });
        document.getElementById('clearGraphSelection')?.addEventListener('click', () => {
            graph.querySelectorAll('.selected,.dimmed').forEach(el => el.classList.remove('selected','dimmed'));
            detailTitle.textContent = 'Ringkasan peta produk';
            detailText.textContent = 'Peta menampilkan ' + relationshipData.length + ' hubungan produk yang memenuhi kriteria analisis. Klik lingkaran untuk melihat daftar produk terkait, atau klik garis untuk membaca rincian pasangan.';
            detailMetric.textContent = 'Panduan membaca:\n• Lingkaran mewakili satu produk.\n• Garis menghubungkan dua produk yang muncul bersama.\n• Support: persentase dari semua pesanan yang berisi kedua produk.\n• Confidence A → B: persentase dari pesanan berisi A yang juga berisi B.\n\nPilih garis untuk melihat rincian pasangan.';
        });
    }
});
</script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const toggle = document.getElementById('sidebarToggle');
    const sidebar = document.getElementById('appSidebar');
    const overlay = document.getElementById('sidebarOverlay');

    if (!toggle || !sidebar || !overlay) return;

    function openSidebar() {
        document.body.classList.add('sidebar-open');
        toggle.setAttribute('aria-expanded', 'true');
        toggle.setAttribute('aria-label', 'Tutup menu navigasi');
        toggle.innerHTML = '<i class="bi bi-x-lg"></i>';
    }

    function closeSidebar() {
        document.body.classList.remove('sidebar-open');
        toggle.setAttribute('aria-expanded', 'false');
        toggle.setAttribute('aria-label', 'Buka menu navigasi');
        toggle.innerHTML = '<i class="bi bi-list"></i>';
    }

    toggle.addEventListener('click', function () {
        if (document.body.classList.contains('sidebar-open')) {
            closeSidebar();
        } else {
            openSidebar();
        }
    });

    overlay.addEventListener('click', closeSidebar);

    sidebar.querySelectorAll('a').forEach(function (link) {
        link.addEventListener('click', closeSidebar);
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') closeSidebar();
    });

    window.addEventListener('resize', function () {
        if (window.innerWidth > 750) closeSidebar();
    });
});
</script>

</body>
</html>
