<!DOCTYPE html>
<html lang="no">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SERTÕNI — Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;600&family=Cormorant+Garamond:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Cormorant Garamond', serif; background: #0d0d0d; color: #e0d8c8; min-height: 100vh; }

        /* ── LOGIN ── */
        #loginScreen {
            display: flex; align-items: center; justify-content: center;
            min-height: 100vh; padding: 20px;
        }
        .login-box {
            background: #141414; border: 1px solid #b8975a;
            padding: 50px 40px; width: 100%; max-width: 380px; text-align: center;
        }
        .login-logo { font-family: 'Cinzel', serif; font-size: 26px; color: #b8975a; letter-spacing: 4px; margin-bottom: 6px; }
        .login-sub { font-size: 12px; color: #666; letter-spacing: 3px; text-transform: uppercase; margin-bottom: 36px; }
        .login-input {
            width: 100%; background: #1c1c1c; border: 1px solid #2a2a2a; color: #e0d8c8;
            padding: 13px 16px; font-size: 16px; font-family: inherit; margin-bottom: 14px;
            outline: none; transition: border-color .2s;
        }
        .login-input:focus { border-color: #b8975a; }
        .login-btn {
            width: 100%; background: #b8975a; color: #000; border: none;
            padding: 14px; font-family: 'Cinzel', serif; font-size: 13px;
            letter-spacing: 3px; cursor: pointer; font-weight: 600; transition: background .2s;
        }
        .login-btn:hover { background: #d4af7a; }
        .login-error { color: #e74c3c; font-size: 14px; margin-top: 12px; display: none; }

        /* ── ADMIN ── */
        #adminPanel { display: none; }
        .top-bar {
            background: #141414; border-bottom: 1px solid #b8975a;
            padding: 14px 28px; display: flex; align-items: center;
            justify-content: space-between; position: sticky; top: 0; z-index: 10;
        }
        .top-bar h1 { font-family: 'Cinzel', serif; font-size: 17px; color: #b8975a; letter-spacing: 3px; }
        .top-bar span { font-size: 12px; color: #666; letter-spacing: 1px; }
        .logout-btn {
            background: none; border: 1px solid #333; color: #777;
            padding: 8px 18px; font-family: inherit; font-size: 13px;
            cursor: pointer; letter-spacing: 1px; transition: all .2s;
        }
        .logout-btn:hover { border-color: #b8975a; color: #b8975a; }

        .content { max-width: 860px; margin: 36px auto; padding: 0 20px; }
        .section-label {
            font-family: 'Cinzel', serif; font-size: 11px; letter-spacing: 4px;
            color: #b8975a; text-transform: uppercase; margin-bottom: 20px;
            padding-bottom: 10px; border-bottom: 1px solid #1e1e1e;
        }

        /* ── PRODUCT CARD ── */
        .product-card {
            background: #141414; border: 1px solid #1e1e1e;
            padding: 26px; margin-bottom: 18px;
        }
        .card-header { display: flex; gap: 18px; align-items: flex-start; margin-bottom: 22px; }
        .card-img { width: 72px; height: 72px; object-fit: cover; border: 1px solid #1e1e1e; flex-shrink: 0; }
        .card-title { font-family: 'Cinzel', serif; font-size: 15px; margin-bottom: 4px; }
        .card-id { font-size: 11px; color: #444; letter-spacing: 1px; margin-bottom: 10px; }
        .badge {
            display: inline-block; padding: 3px 10px; font-size: 11px;
            letter-spacing: 2px; text-transform: uppercase; font-weight: 600;
        }
        .badge-ok  { background: #1a3a2a; color: #2ecc71; border: 1px solid #27ae60; }
        .badge-out { background: #3a1a1a; color: #e74c3c; border: 1px solid #c0392b; }

        /* Toggle row */
        .toggle-row {
            display: flex; align-items: center; gap: 14px;
            background: #1a1a1a; border: 1px solid #222; padding: 14px 16px; margin-bottom: 14px;
        }
        .toggle-row .info { flex: 1; }
        .toggle-row .info strong { font-size: 15px; display: block; margin-bottom: 2px; }
        .toggle-row .info small { font-size: 12px; color: #555; }
        .switch { position: relative; width: 50px; height: 26px; flex-shrink: 0; }
        .switch input { display: none; }
        .slider {
            position: absolute; inset: 0; background: #1e1e1e;
            border: 1px solid #333; cursor: pointer; transition: .3s;
        }
        .slider::before {
            content: ''; position: absolute; width: 18px; height: 18px;
            left: 3px; top: 3px; background: #555; transition: .3s;
        }
        .switch input:checked + .slider { background: #7a1a1a; border-color: #c0392b; }
        .switch input:checked + .slider::before { transform: translateX(24px); background: #fff; }

        /* Fields */
        .fields { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 14px; }
        @media(max-width:560px){ .fields { grid-template-columns: 1fr; } }
        .field { display: flex; flex-direction: column; gap: 5px; }
        .field label { font-size: 10px; letter-spacing: 2px; text-transform: uppercase; color: #555; }
        .field input {
            background: #1a1a1a; border: 1px solid #222; color: #e0d8c8;
            padding: 10px 13px; font-family: inherit; font-size: 16px;
            outline: none; transition: border-color .2s;
        }
        .field input:focus { border-color: #b8975a; }

        /* Størrelser */
        .size-label { font-size: 10px; letter-spacing: 2px; text-transform: uppercase; color: #555; margin-bottom: 8px; }
        .sizes { display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 14px; }
        .size-tag {
            padding: 7px 16px; font-size: 13px; letter-spacing: 1px;
            border: 1px solid #2a2a2a; cursor: pointer; background: #1a1a1a;
            color: #555; transition: all .2s; user-select: none;
        }
        .size-tag.on { border-color: #b8975a; color: #b8975a; background: #1e1a12; }

        /* Delete */
        .delete-btn {
            background: none; border: 1px solid #2a1a1a; color: #5a2a2a;
            padding: 7px 16px; font-family: inherit; font-size: 12px;
            letter-spacing: 1px; cursor: pointer; transition: all .2s; margin-top: 6px;
        }
        .delete-btn:hover { border-color: #c0392b; color: #e74c3c; }

        /* ── ADD PRODUCT ── */
        .add-box {
            background: #141414; border: 1px dashed #2a2a2a;
            padding: 24px; margin-top: 30px;
        }
        .add-btn {
            background: none; border: 1px solid #b8975a; color: #b8975a;
            padding: 11px 28px; font-family: 'Cinzel', serif; font-size: 12px;
            letter-spacing: 2px; cursor: pointer; transition: all .2s; margin-top: 14px;
        }
        .add-btn:hover { background: #b8975a; color: #000; }

        /* ── SAVE ── */
        .save-wrap { text-align: center; margin-top: 36px; padding-top: 30px; border-top: 1px solid #1e1e1e; }
        .save-btn {
            background: #b8975a; color: #000; border: none;
            padding: 16px 64px; font-family: 'Cinzel', serif; font-size: 13px;
            letter-spacing: 3px; cursor: pointer; font-weight: 700; transition: background .2s;
        }
        .save-btn:hover { background: #d4af7a; }
        .save-btn:disabled { background: #333; color: #666; cursor: not-allowed; }
        .save-msg { margin-top: 12px; font-size: 14px; letter-spacing: 1px; min-height: 20px; }
        .save-msg.ok  { color: #2ecc71; }
        .save-msg.err { color: #e74c3c; }

        .loader { text-align: center; padding: 60px; color: #444; letter-spacing: 3px; font-size: 13px; }

        /* ── TABS ── */
        .tab-nav { display: flex; gap: 6px; margin-top: 8px; }
        .tab-btn {
            background: none; border: 1px solid #333; color: #666;
            padding: 6px 18px; font-family: 'Cinzel', serif; font-size: 11px;
            letter-spacing: 2px; cursor: pointer; transition: all .2s;
        }
        .tab-btn.active { border-color: #b8975a; color: #b8975a; }
        .tab-btn:hover { border-color: #b8975a; color: #b8975a; }

        /* ── RABATT CARD ── */
        .rabatt-card {
            background: #141414; border: 1px solid #1e1e1e;
            padding: 22px; margin-bottom: 14px;
        }
        .rabatt-top { display: flex; align-items: center; justify-content: space-between; margin-bottom: 16px; flex-wrap: wrap; gap: 10px; }
        .rabatt-kode { font-family: 'Cinzel', serif; font-size: 18px; color: #b8975a; letter-spacing: 3px; }
        .rabatt-info { display: flex; gap: 10px; flex-wrap: wrap; }
        .rabatt-badge {
            font-size: 11px; letter-spacing: 1px; padding: 3px 10px;
            border: 1px solid #333; color: #888; text-transform: uppercase;
        }
        .rabatt-badge.gyldig { border-color: #27ae60; color: #2ecc71; }
        .rabatt-badge.utgatt { border-color: #c0392b; color: #e74c3c; }
        .produkt-tag {
            padding: 5px 12px; font-size: 12px; border: 1px solid #2a2a2a;
            cursor: pointer; background: #1a1a1a; color: #555; transition: all .2s;
            letter-spacing: 1px;
        }
        .produkt-tag.valgt { border-color: #b8975a; color: #b8975a; background: #1e1a12; }
        select { border-radius: 0 !important; }
    </style>
</head>
<body>

<!-- LOGIN -->
<div id="loginScreen">
    <div class="login-box">
        <div class="login-logo">SERTÕNI</div>
        <div class="login-sub">Admin Panel</div>
        <input id="pwInput" type="password" class="login-input" placeholder="Passord"
               onkeydown="if(event.key==='Enter') doLogin()">
        <button class="login-btn" onclick="doLogin()">LOGG INN</button>
        <div class="login-error" id="loginErr">Feil passord – prøv igjen.</div>
    </div>
</div>

<!-- ADMIN -->
<div id="adminPanel">
    <div class="top-bar">
        <div>
            <h1>SERTÕNI ADMIN</h1>
            <div class="tab-nav">
                <button class="tab-btn active" onclick="byttFane('produkter')">Produkter</button>
                <button class="tab-btn" onclick="byttFane('rabatt')">Rabattkoder</button>
            </div>
        </div>
        <button class="logout-btn" onclick="doLogout()">Logg ut</button>
    </div>

    <!-- PRODUKTER FANE -->
    <div class="content" id="fane-produkter">
        <div class="section-label">Produkter</div>
        <div id="productList"><div class="loader">Laster...</div></div>

        <!-- LEGG TIL PRODUKT -->
        <div class="add-box">
            <div class="section-label" style="margin-bottom:16px">Legg til nytt produkt</div>
            <div class="fields">
                <div class="field">
                    <label>Produktnavn</label>
                    <input id="newName" placeholder="f.eks. Black Hoodie">
                </div>
                <div class="field">
                    <label>Pris (KR)</label>
                    <input id="newPrice" type="number" placeholder="799">
                </div>
            </div>
            <button class="add-btn" onclick="addProduct()">+ LEGG TIL PRODUKT</button>
        </div>

        <!-- LAGRE PRODUKTER -->
        <div class="save-wrap">
            <button class="save-btn" id="saveBtn" onclick="saveAll()">LAGRE ALLE ENDRINGER</button>
            <div class="save-msg" id="saveMsg"></div>
        </div>
    </div>

    <!-- RABATTKODER FANE -->
    <div class="content" id="fane-rabatt" style="display:none">
        <div class="section-label">Rabattkoder</div>
        <div id="rabattListe"><div class="loader">Laster...</div></div>

        <!-- LEGG TIL KODE -->
        <div class="add-box" style="margin-top:30px">
            <div class="section-label" style="margin-bottom:16px">Legg til ny rabattkode</div>
            <div class="fields">
                <div class="field">
                    <label>Kode (f.eks. SERTONI20)</label>
                    <input id="newKode" placeholder="SERTONI20" style="text-transform:uppercase">
                </div>
                <div class="field">
                    <label>Type rabatt</label>
                    <select id="newType" style="background:#1a1a1a;border:1px solid #222;color:#e0d8c8;padding:10px 13px;font-family:inherit;font-size:15px;outline:none;width:100%">
                        <option value="prosent">Prosent (f.eks. 20%)</option>
                        <option value="fast">Fast beløp (f.eks. 100 KR)</option>
                    </select>
                </div>
                <div class="field">
                    <label>Rabattverdi</label>
                    <input id="newVerdi" type="number" placeholder="20">
                </div>
                <div class="field">
                    <label>Min. handlekurv (KR, 0 = ingen)</label>
                    <input id="newMinKurv" type="number" placeholder="0" value="0">
                </div>
                <div class="field">
                    <label>Maks antall bruk (0 = ubegrenset)</label>
                    <input id="newMaksbruk" type="number" placeholder="0" value="0">
                </div>
                <div class="field">
                    <label>Utløpsdato (blank = ingen)</label>
                    <input id="newUtlop" type="date">
                </div>
            </div>
            <div class="field" style="margin-top:14px">
                <label>Kun gyldig for disse produktene (blank = alle produkter)</label>
                <div id="produktVelger" style="display:flex;gap:8px;flex-wrap:wrap;margin-top:8px"></div>
            </div>
            <button class="add-btn" onclick="leggTilKode()" style="margin-top:16px">+ LEGG TIL KODE</button>
        </div>

        <!-- LAGRE RABATTKODER -->
        <div class="save-wrap">
            <button class="save-btn" onclick="lagreRabatt()">LAGRE RABATTKODER</button>
            <div class="save-msg" id="saveMsgRabatt"></div>
        </div>
    </div>
</div>

<script>
const ALL_SIZES = ['XS','S','M','L','XL','XXL'];
let products = [];

/* ── INIT ── */
window.onload = async () => {
    const r = await api('check');
    if (r.loggedIn) showAdmin();
};

/* ── AUTH ── */
async function doLogin() {
    const fd = new FormData();
    fd.append('action','login');
    fd.append('password', document.getElementById('pwInput').value);
    const r = await fetch('save_products.php', { method:'POST', body: fd }).then(x=>x.json());
    if (r.success) { showAdmin(); }
    else {
        document.getElementById('loginErr').style.display = 'block';
        document.getElementById('pwInput').value = '';
    }
}

async function doLogout() {
    await api('logout');
    document.getElementById('adminPanel').style.display = 'none';
    document.getElementById('loginScreen').style.display = 'flex';
    document.getElementById('pwInput').value = '';
}

function showAdmin() {
    document.getElementById('loginScreen').style.display = 'none';
    document.getElementById('adminPanel').style.display = 'block';
    loadProducts();
}

/* ── DATA ── */
async function api(action) {
    return fetch('save_products.php?action=' + action).then(x=>x.json());
}

async function loadProducts() {
    const data = await api('get');
    products = data.products || [];
    render();
}

async function saveAll() {
    const btn = document.getElementById('saveBtn');
    const msg = document.getElementById('saveMsg');
    btn.disabled = true;
    msg.className = 'save-msg';
    msg.textContent = 'Lagrer...';

    const r = await fetch('save_products.php?action=save', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ products })
    }).then(x=>x.json());

    btn.disabled = false;
    if (r.success) {
        msg.className = 'save-msg ok';
        msg.textContent = '✓ Endringer lagret! Nettsiden er oppdatert.';
    } else {
        msg.className = 'save-msg err';
        msg.textContent = '✗ Noe gikk galt. Prøv igjen.';
    }
    setTimeout(() => { msg.textContent = ''; }, 4000);
}

/* ── MUTATIONS ── */
function toggleUtsolgt(id, val) {
    const p = products.find(x=>x.id===id);
    if (p) { p.utsolgt = val; render(); }
}

function updateName(id, val) {
    const p = products.find(x=>x.id===id);
    if (p) p.name = val;
}

function updatePrice(id, val) {
    const p = products.find(x=>x.id===id);
    if (p) p.price = parseInt(val) || 0;
}

function updateField(id, field, val) {
    const p = products.find(x=>x.id===id);
    if (p) p[field] = val;
}

function oppdaterBildePreview(id, filnavn) {
    const img = document.getElementById('preview-' + id);
    if (img) {
        img.style.opacity = '1';
        img.src = filnavn;
        img.onerror = () => img.style.opacity = '0.2';
    }
}

function toggleSize(id, size) {
    const p = products.find(x=>x.id===id);
    if (!p) return;
    if (p.størrelser.includes(size)) {
        p.størrelser = p.størrelser.filter(s=>s!==size);
    } else {
        p.størrelser = ALL_SIZES.filter(s => p.størrelser.includes(s) || s===size);
    }
    render();
}

function deleteProduct(id) {
    if (!confirm('Er du sikker på at du vil slette dette produktet?')) return;
    products = products.filter(x=>x.id!==id);
    render();
}

function addProduct() {
    const name  = document.getElementById('newName').value.trim();
    const price = parseInt(document.getElementById('newPrice').value) || 0;
    if (!name) { alert('Skriv inn et produktnavn!'); return; }
    const newId = products.length ? Math.max(...products.map(p=>p.id)) + 1 : 1;
    products.push({
        id: newId, name, price, utsolgt: false,
        størrelser: ['S','M','L'], beskrivelse: '', materiale: '', bilde: 'bildet.jpg'
    });
    document.getElementById('newName').value = '';
    document.getElementById('newPrice').value = '';
    render();
    document.getElementById('saveMsg').textContent = '';
}

/* ── RENDER ── */
function render() {
    const list = document.getElementById('productList');
    if (!products.length) {
        list.innerHTML = '<div class="loader">Ingen produkter enda.</div>';
        return;
    }

    list.innerHTML = products.map(p => `
        <div class="product-card">
            <div class="card-header">
                <img src="${p.bilde}" class="card-img" onerror="this.style.display='none'">
                <div>
                    <div class="card-title">${p.name}</div>
                    <div class="card-id">Produkt-ID: ${p.id}</div>
                    <span class="badge ${p.utsolgt ? 'badge-out' : 'badge-ok'}">
                        ${p.utsolgt ? '🔴 Utsolgt' : '🟢 Tilgjengelig'}
                    </span>
                </div>
            </div>

            <div class="toggle-row">
                <div class="info">
                    <strong>Merk som utsolgt</strong>
                    <small>Produktet vises som utilgjengelig på nettsiden</small>
                </div>
                <label class="switch">
                    <input type="checkbox" ${p.utsolgt ? 'checked' : ''}
                           onchange="toggleUtsolgt(${p.id}, this.checked)">
                    <span class="slider"></span>
                </label>
            </div>

            <div class="fields">
                <div class="field">
                    <label>Produktnavn</label>
                    <input value="${p.name}" oninput="updateName(${p.id}, this.value)">
                </div>
                <div class="field">
                    <label>Pris (KR)</label>
                    <input type="number" value="${p.price}" oninput="updatePrice(${p.id}, this.value)">
                </div>
            </div>

            <div class="field" style="margin-bottom:14px">
                <label>Produktbeskrivelse</label>
                <textarea rows="3" style="background:#1a1a1a;border:1px solid #222;color:#e0d8c8;padding:10px 13px;font-family:inherit;font-size:15px;outline:none;width:100%;resize:vertical;transition:border-color .2s" onfocus="this.style.borderColor='#b8975a'" onblur="this.style.borderColor='#222'" oninput="updateField(${p.id}, 'beskrivelse', this.value)">${p.beskrivelse || ''}</textarea>
            </div>

            <div class="field" style="margin-bottom:14px">
                <label>Materiale</label>
                <input value="${p.materiale || ''}" placeholder="f.eks. 100% bomull" oninput="updateField(${p.id}, 'materiale', this.value)">
            </div>

            <div class="field" style="margin-bottom:14px">
                <label>Bilde (filnavn) — last opp bildet til cPanel først!</label>
                <div style="display:flex;gap:10px;align-items:center">
                    <input value="${p.bilde || 'bildet.jpg'}" placeholder="f.eks. polo_navy.jpg" oninput="updateField(${p.id}, 'bilde', this.value);oppdaterBildePreview(${p.id}, this.value)" style="flex:1">
                    <img id="preview-${p.id}" src="${p.bilde || 'bildet.jpg'}" style="width:60px;height:60px;object-fit:cover;border:1px solid #333;flex-shrink:0" onerror="this.style.opacity='0.2'">
                </div>
                <small style="color:#555;font-size:11px;letter-spacing:1px;">Eksempel: polo_navy.jpg &nbsp;|&nbsp; hoodie_black.jpg</small>
            </div>

            <div class="size-label">Tilgjengelige størrelser — klikk for å slå av/på</div>
            <div class="sizes">
                ${ALL_SIZES.map(s => `
                    <div class="size-tag ${p.størrelser.includes(s) ? 'on' : ''}"
                         onclick="toggleSize(${p.id}, '${s}')">
                        ${s}
                    </div>
                `).join('')}
            </div>

            <button class="delete-btn" onclick="deleteProduct(${p.id})">🗑 Slett produkt</button>
        </div>
    `).join('');
}

/* ── FANER ── */
function byttFane(fane) {
    document.getElementById('fane-produkter').style.display = fane === 'produkter' ? 'block' : 'none';
    document.getElementById('fane-rabatt').style.display = fane === 'rabatt' ? 'block' : 'none';
    document.querySelectorAll('.tab-btn').forEach((btn, i) => {
        btn.classList.toggle('active', (i === 0 && fane === 'produkter') || (i === 1 && fane === 'rabatt'));
    });
    if (fane === 'rabatt') {
        visRabattListe();
        byggProduktVelger();
    }
}

/* ── RABATTKODER ── */
let rabattKoder = [];

async function lastRabatt() {
    try {
        const res = await fetch('save_products.php?action=getRabatt');
        const data = await res.json();
        rabattKoder = data.koder || [];
    } catch(e) { rabattKoder = []; }
}

async function lagreRabatt() {
    const btn = document.querySelector('#fane-rabatt .save-btn');
    const msg = document.getElementById('saveMsgRabatt');
    btn.disabled = true;
    msg.className = 'save-msg';
    msg.textContent = 'Lagrer...';

    const r = await fetch('save_products.php?action=saveRabatt', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ koder: rabattKoder })
    }).then(x => x.json());

    btn.disabled = false;
    if (r.success) {
        msg.className = 'save-msg ok';
        msg.textContent = '✓ Rabattkoder lagret!';
    } else {
        msg.className = 'save-msg err';
        msg.textContent = '✗ Noe gikk galt.';
    }
    setTimeout(() => msg.textContent = '', 4000);
}

function visRabattListe() {
    const liste = document.getElementById('rabattListe');
    if (!rabattKoder.length) {
        liste.innerHTML = '<div class="loader">Ingen rabattkoder enda.</div>';
        return;
    }

    liste.innerHTML = rabattKoder.map((k, i) => {
        const utgatt = k.utlop && new Date(k.utlop) < new Date();
        const bruktOpp = k.maksbruk > 0 && k.antallBrukt >= k.maksbruk;
        const gyldig = !utgatt && !bruktOpp;

        return `
        <div class="rabatt-card">
            <div class="rabatt-top">
                <div class="rabatt-kode">${k.kode}</div>
                <div class="rabatt-info">
                    <span class="rabatt-badge">${k.type === 'prosent' ? k.verdi + '%' : k.verdi + ' KR'} rabatt</span>
                    ${k.minKurv > 0 ? `<span class="rabatt-badge">Min. ${k.minKurv} KR</span>` : ''}
                    ${k.maksbruk > 0 ? `<span class="rabatt-badge">${k.antallBrukt || 0}/${k.maksbruk} brukt</span>` : '<span class="rabatt-badge">Ubegrenset</span>'}
                    ${k.utlop ? `<span class="rabatt-badge">Utløper: ${k.utlop}</span>` : ''}
                    <span class="rabatt-badge ${gyldig ? 'gyldig' : 'utgatt'}">${gyldig ? '🟢 Aktiv' : '🔴 Inaktiv'}</span>
                </div>
            </div>
            <div class="fields">
                <div class="field">
                    <label>Kode</label>
                    <input value="${k.kode}" oninput="oppdaterKode(${i}, 'kode', this.value.toUpperCase());this.value=this.value.toUpperCase()">
                </div>
                <div class="field">
                    <label>Type</label>
                    <select onchange="oppdaterKode(${i}, 'type', this.value)" style="background:#1a1a1a;border:1px solid #222;color:#e0d8c8;padding:10px 13px;font-family:inherit;font-size:15px;outline:none;width:100%">
                        <option value="prosent" ${k.type==='prosent'?'selected':''}>Prosent (%)</option>
                        <option value="fast" ${k.type==='fast'?'selected':''}>Fast beløp (KR)</option>
                    </select>
                </div>
                <div class="field">
                    <label>Verdi</label>
                    <input type="number" value="${k.verdi}" oninput="oppdaterKode(${i}, 'verdi', parseInt(this.value)||0)">
                </div>
                <div class="field">
                    <label>Min. handlekurv (KR)</label>
                    <input type="number" value="${k.minKurv || 0}" oninput="oppdaterKode(${i}, 'minKurv', parseInt(this.value)||0)">
                </div>
                <div class="field">
                    <label>Maks bruk (0 = ubegrenset)</label>
                    <input type="number" value="${k.maksbruk || 0}" oninput="oppdaterKode(${i}, 'maksbruk', parseInt(this.value)||0)">
                </div>
                <div class="field">
                    <label>Utløpsdato</label>
                    <input type="date" value="${k.utlop || ''}" oninput="oppdaterKode(${i}, 'utlop', this.value)">
                </div>
            </div>
            <div style="margin-top:14px">
                <div class="field-label" style="font-size:10px;letter-spacing:2px;text-transform:uppercase;color:#555;margin-bottom:8px">
                    Gyldig for produkter (blank = alle)
                </div>
                <div style="display:flex;gap:8px;flex-wrap:wrap">
                    ${products.map(p => `
                        <div class="produkt-tag ${(k.produkter||[]).includes(p.id) ? 'valgt' : ''}"
                             onclick="toggleProduktPaKode(${i}, ${p.id})">
                            ${p.name}
                        </div>
                    `).join('')}
                </div>
                <small style="color:#555;font-size:11px;margin-top:6px;display:block">Ingen valgt = gyldig for alle produkter</small>
            </div>
            <button class="delete-btn" onclick="slettKode(${i})" style="margin-top:14px">🗑 Slett kode</button>
        </div>`;
    }).join('');
}

function byggProduktVelger() {
    const div = document.getElementById('produktVelger');
    if (!div) return;
    div.innerHTML = products.map(p => `
        <div class="produkt-tag" onclick="this.classList.toggle('valgt')" data-id="${p.id}">${p.name}</div>
    `).join('');
}

function oppdaterKode(index, felt, verdi) {
    rabattKoder[index][felt] = verdi;
    visRabattListe();
}

function toggleProduktPaKode(kodeIndex, produktId) {
    const k = rabattKoder[kodeIndex];
    if (!k.produkter) k.produkter = [];
    if (k.produkter.includes(produktId)) {
        k.produkter = k.produkter.filter(id => id !== produktId);
    } else {
        k.produkter.push(produktId);
    }
    visRabattListe();
}

function slettKode(index) {
    if (!confirm('Slette denne rabattkoden?')) return;
    rabattKoder.splice(index, 1);
    visRabattListe();
}

function leggTilKode() {
    const kode = document.getElementById('newKode').value.trim().toUpperCase();
    const type = document.getElementById('newType').value;
    const verdi = parseInt(document.getElementById('newVerdi').value) || 0;
    const minKurv = parseInt(document.getElementById('newMinKurv').value) || 0;
    const maksbruk = parseInt(document.getElementById('newMaksbruk').value) || 0;
    const utlop = document.getElementById('newUtlop').value;
    const valgteProdukter = [...document.querySelectorAll('#produktVelger .produkt-tag.valgt')].map(el => parseInt(el.dataset.id));

    if (!kode) { alert('Skriv inn en kode!'); return; }
    if (!verdi) { alert('Skriv inn rabattverdi!'); return; }
    if (rabattKoder.find(k => k.kode === kode)) { alert('Denne koden finnes allerede!'); return; }

    rabattKoder.push({ kode, type, verdi, minKurv, maksbruk, utlop, produkter: valgteProdukter, antallBrukt: 0 });

    // Reset form
    document.getElementById('newKode').value = '';
    document.getElementById('newVerdi').value = '';
    document.getElementById('newMinKurv').value = '0';
    document.getElementById('newMaksbruk').value = '0';
    document.getElementById('newUtlop').value = '';
    document.querySelectorAll('#produktVelger .produkt-tag').forEach(el => el.classList.remove('valgt'));

    visRabattListe();
}

// Load discount codes on startup too
const origShowAdmin = showAdmin;
showAdmin = async function() {
    document.getElementById('loginScreen').style.display = 'none';
    document.getElementById('adminPanel').style.display = 'block';
    await loadProducts();
    await lastRabatt();
};
</script>
</body>
</html>