    <style>
        :root { --page:#F9FAFB; --card:#FFF; --ink:#1F2937; --ink-2:#6B7280; --line:#E5E7EB; --field:#D1D5DB; --gold:#DCAF16; --gold-hover:#BE8810; --ok:#067647; --ok-bg:#ECFDF3; --warn:#93370D; --warn-bg:#FFFAEB; --err:#B42318; }
        * { box-sizing: border-box; }
        body { margin:0; background:var(--page); color:var(--ink); font:400 15px/1.5 system-ui,-apple-system,"Segoe UI",Roboto,sans-serif; }
        a { color:var(--ink); }
        header { background:var(--card); border-bottom:1px solid var(--line); }
        header > div { max-width:960px; margin:0 auto; padding:14px 20px; display:flex; flex-wrap:wrap; gap:12px; align-items:center; justify-content:space-between; }
        header strong { font-size:1rem; }
        nav { display:flex; gap:16px; align-items:center; }
        main { max-width:960px; margin:0 auto; padding:28px 20px 56px; }
        main.narrow { max-width:520px; }
        h1 { font-size:1.4rem; margin:0 0 16px; }
        .card { background:var(--card); border:1px solid var(--line); border-radius:12px; padding:20px; margin-bottom:16px; }
        label { display:block; font-weight:600; font-size:.875rem; margin:14px 0 4px; }
        input:not([type=checkbox]), select, textarea { width:100%; min-height:44px; padding:8px 12px; border:1px solid var(--field); border-radius:8px; font:inherit; background:#fff; color:inherit; }
        textarea { min-height:88px; }
        .check { display:flex; gap:8px; align-items:center; font-weight:400; margin:8px 0; }
        fieldset { border:0; padding:0; margin:14px 0 0; }
        legend { font-weight:600; font-size:.875rem; padding:0; }
        .two { display:grid; grid-template-columns:1fr 1fr; gap:0 16px; }
        @media (max-width:600px) { .two { grid-template-columns:1fr; } }
        button { min-height:44px; padding:8px 20px; border-radius:8px; border:1px solid var(--field); background:#fff; font:600 .9rem/1 inherit; cursor:pointer; }
        button.solid { background:var(--gold); border-color:var(--gold); color:#111; }
        button.solid:hover { background:var(--gold-hover); }
        button.link { border:0; background:none; min-height:0; padding:0; text-decoration:underline; font-weight:400; }
        .actions { margin-top:20px; }
        .flash { background:var(--ok-bg); color:var(--ok); border-radius:8px; padding:12px 16px; margin-bottom:16px; }
        .notice { background:var(--warn-bg); color:var(--warn); border-radius:8px; padding:12px 16px; margin-bottom:16px; }
        .err { color:var(--err); font-size:.85rem; margin:4px 0 0; }
        .muted { color:var(--ink-2); font-size:.9rem; }
        .badge { display:inline-block; padding:2px 10px; border-radius:999px; font-size:.8rem; font-weight:600; background:var(--warn-bg); color:var(--warn); }
        .badge.approved { background:var(--ok-bg); color:var(--ok); }
        .badge.suspended { background:#FEF3F2; color:var(--err); }
        dl { display:grid; grid-template-columns:minmax(120px,200px) 1fr; gap:8px 16px; margin:0; }
        dt { color:var(--ink-2); }
        dd { margin:0; overflow-wrap:anywhere; white-space:pre-line; }
        .hp { position:absolute; left:-9999px; }
    </style>
