<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Laporan DOI - Gudang Jadi</title>
<style>
  :root{
    --bg:#F7F7F8;
    --surface:#FFFFFF;
    --border:#E4E5E8;
    --text:#1F2328;
    --text-soft:#5F6570;
    --text-mute:#95999F;
    --primary:#20324A;

    --critical:#C0392B;
    --low:#C77A1F;
    --healthy:#1E7F4B;
    --overstock:#2A5FAE;
    --excess:#6E4AAE;
    --nodemand:#7A7F87;

    --new:#0E6E82;
    --fast:#136F53;
    --medium:#5A5F66;
    --slow:#8A5A1F;
    --dead:#4A4D52;

    --radius:4px;
    --shadow:0 1px 2px rgba(15,23,42,0.05);
    --font:-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,Arial,sans-serif;
    --mono:ui-monospace,SFMono-Regular,Menlo,Consolas,monospace;
  }
  *{box-sizing:border-box;}
  html,body{margin:0;padding:0;}
  body{
    font-family:var(--font);
    background:var(--bg);
    color:var(--text);
    font-size:13.5px;
    line-height:1.5;
  }
  .wrap{max-width:1280px; margin:0 auto; padding:20px 24px 56px;}

  /* ---------- HEADER ---------- */
  .header{
    display:flex; justify-content:space-between; align-items:flex-end;
    padding-bottom:16px; margin-bottom:18px; border-bottom:1px solid var(--border); flex-wrap:wrap; gap:12px;
  }
  .header h1{font-size:19px; margin:0 0 3px; font-weight:700; letter-spacing:.01em; color:var(--primary);}
  .header .sub{font-size:12.5px; color:var(--text-soft); margin:0;}
  .header-meta{display:flex; gap:26px;}
  .header-meta div{text-align:right;}
  .header-meta .l{font-size:10.5px; color:var(--text-mute); text-transform:uppercase; letter-spacing:.04em; margin-bottom:2px;}
  .header-meta .v{font-size:13px; font-weight:600; color:var(--text);}

  /* ---------- CARD BASE ---------- */
  .panel{
    background:var(--surface); border:1px solid var(--border); border-radius:var(--radius);
    box-shadow:var(--shadow);
  }
  .block{margin-bottom:18px;}
  .block-title{
    font-size:11.5px; font-weight:700; text-transform:uppercase; letter-spacing:.05em;
    color:var(--text-soft); margin:0 0 8px;
  }

  /* ---------- FILTER ---------- */
  .filter-bar{
    display:flex; align-items:flex-end; gap:10px; flex-wrap:wrap; padding:12px 14px;
  }
  .f-field{display:flex; flex-direction:column; gap:4px;}
  .f-field label{font-size:10.5px; color:var(--text-mute); text-transform:uppercase; letter-spacing:.03em;}
  .f-field select, .f-field input{
    border:1px solid var(--border); border-radius:var(--radius); background:#fff;
    padding:6px 9px; font-size:12.5px; color:var(--text); height:32px; font-family:var(--font);
  }
  .f-field select:focus, .f-field input:focus{outline:none; border-color:var(--primary);}
  .f-btn{
    height:32px; padding:0 16px; border:none; border-radius:var(--radius);
    background:var(--primary); color:#fff; font-size:12.5px; font-weight:600; cursor:pointer;
  }
  .f-btn:hover{background:#152232;}

  /* ---------- SUMMARY 4 CARDS ---------- */
  .summary-grid{display:grid; grid-template-columns:repeat(4,1fr); gap:12px;}
  .sum-card{
    padding:14px 16px; border-left:3px solid var(--border);
  }
  .sum-card .l{font-size:11px; color:var(--text-mute); text-transform:uppercase; letter-spacing:.04em; margin-bottom:6px;}
  .sum-card .v{font-size:22px; font-weight:700; font-variant-numeric:tabular-nums; color:var(--text);}
  .sum-card .u{font-size:11.5px; color:var(--text-mute); margin-top:2px;}
  .sum-card.critical{border-left-color:var(--critical);}
  .sum-card.critical .v{color:var(--critical);}

  /* ---------- STATUS BARANG / DOI STRIP ---------- */
  .strip{
    display:flex; flex-wrap:wrap; padding:4px 0;
  }
  .strip .cell{
    flex:1 1 0; min-width:130px; padding:12px 16px; border-right:1px solid var(--border);
    display:flex; flex-direction:column; gap:3px;
  }
  .strip .cell:last-child{border-right:none;}
  .strip .cell .lbl{
    font-size:11px; font-weight:700; text-transform:uppercase; letter-spacing:.03em; color:var(--text-soft);
    display:flex; align-items:center; gap:6px;
  }
  .strip .cell .dot{width:7px; height:7px; border-radius:50%; flex:none;}
  .strip .cell .num{font-size:17px; font-weight:700; font-variant-numeric:tabular-nums;}
  .strip .cell.total{background:#FAFAFB;}
  .strip .cell.total .num{color:var(--primary);}

  /* ---------- TABLE ---------- */
  .table-panel{overflow:hidden;}
  .table-head-row{
    display:flex; justify-content:space-between; align-items:center; padding:12px 14px;
    border-bottom:1px solid var(--border);
  }
  .table-head-row h2{font-size:13.5px; margin:0; font-weight:700;}
  .table-head-row .cnt{font-size:11.5px; color:var(--text-mute);}
  .table-search{
    display:flex; align-items:center; gap:6px; border:1px solid var(--border); border-radius:var(--radius);
    padding:0 9px; height:30px; background:#fff; width:220px;
  }
  .table-search svg{flex:none; color:var(--text-mute);}
  .table-search input{border:none; outline:none; font-size:12.5px; width:100%; height:100%; font-family:var(--font); color:var(--text);}
  .table-scroll{overflow-x:auto; max-height:560px; overflow-y:auto;}
  table{width:100%; border-collapse:collapse; font-size:12.5px;}
  thead th{
    position:sticky; top:0; background:#FAFAFB; text-align:left; color:var(--text-soft);
    font-size:10.5px; text-transform:uppercase; letter-spacing:.03em; font-weight:700;
    padding:9px 12px; border-bottom:1px solid var(--border); white-space:nowrap;
  }
  tbody td{padding:8px 12px; border-bottom:1px solid var(--border); vertical-align:middle;}
  tbody tr{cursor:pointer;}
  tbody tr:hover{background:#FAFAFB;}
  .num{text-align:right; font-variant-numeric:tabular-nums; font-family:var(--mono);}
  .code{font-family:var(--mono); font-weight:600; color:var(--primary);}
  .pname{max-width:260px;}

  .pagination{
    display:flex; align-items:center; justify-content:space-between; gap:12px; flex-wrap:wrap;
    padding:10px 14px; border-top:1px solid var(--border);
  }
  .pagination .p-info{font-size:11.5px; color:var(--text-mute);}
  .pagination .p-nav{display:flex; align-items:center; gap:4px;}
  .p-btn{
    border:1px solid var(--border); background:#fff; border-radius:var(--radius);
    min-width:28px; height:28px; padding:0 8px; font-size:12px; color:var(--text-soft);
    cursor:pointer; font-family:var(--font); font-weight:600;
  }
  .p-btn:hover:not(:disabled){border-color:var(--primary); color:var(--primary);}
  .p-btn:disabled{opacity:.4; cursor:not-allowed;}
  .p-btn.active{background:var(--primary); border-color:var(--primary); color:#fff;}
  .p-ellipsis{padding:0 4px; color:var(--text-mute); font-size:12px;}

  .badge{
    display:inline-flex; align-items:center; gap:5px; padding:2px 8px; border-radius:20px;
    font-size:10.5px; font-weight:700; border:1px solid; white-space:nowrap;
  }
  .b-critical{color:var(--critical); border-color:var(--critical); background:#FBEEEC;}
  .b-low{color:var(--low); border-color:var(--low); background:#FCF1E6;}
  .b-healthy{color:var(--healthy); border-color:var(--healthy); background:#EAF5EE;}
  .b-overstock{color:var(--overstock); border-color:var(--overstock); background:#EAF0FA;}
  .b-excess{color:var(--excess); border-color:var(--excess); background:#F1ECFA;}
  .b-nodemand{color:var(--nodemand); border-color:var(--nodemand); background:#EFEFF0;}

  .b-new{color:var(--new); border-color:var(--new); background:#E9F4F6;}
  .b-fast{color:var(--fast); border-color:var(--fast); background:#E9F4EF;}
  .b-medium{color:var(--medium); border-color:var(--medium); background:#EFEFF0;}
  .b-slow{color:var(--slow); border-color:var(--slow); background:#F7EFE4;}
  .b-dead{color:var(--dead); border-color:var(--dead); background:#EFEFF0;}

  /* ---------- MODAL ---------- */
  .overlay{
    position:fixed; inset:0; background:rgba(15,23,42,.42); display:none; align-items:center; justify-content:center; z-index:50; padding:20px;
  }
  .overlay.show{display:flex;}
  .modal{
    background:#fff; border-radius:var(--radius); width:480px; max-width:100%;
    box-shadow:0 8px 28px rgba(15,23,42,.18); max-height:88vh; overflow-y:auto;
  }
  .modal-head{
    padding:16px 20px; border-bottom:1px solid var(--border);
    display:flex; justify-content:space-between; align-items:flex-start;
  }
  .modal-head .code{font-size:11.5px; color:var(--text-mute); margin-bottom:3px; display:block;}
  .modal-head h3{margin:0; font-size:15px; font-weight:700; max-width:400px;}
  .modal-close{
    border:none; background:none; font-size:16px; color:var(--text-mute); cursor:pointer; line-height:1;
    padding:2px;
  }
  .modal-close:hover{color:var(--text);}
  .modal-body{padding:16px 20px 20px;}
  .m-row{
    display:grid; grid-template-columns:repeat(2,1fr); gap:10px 16px; margin-bottom:14px;
  }
  .m-item .l{font-size:10.5px; color:var(--text-mute); text-transform:uppercase; letter-spacing:.03em; margin-bottom:3px;}
  .m-item .v{font-size:13.5px; font-weight:600;}
  .m-sep{border-top:1px solid var(--border); margin:14px 0;}
  .m-formula{
    background:#FAFAFB; border:1px solid var(--border); border-radius:var(--radius);
    padding:9px 11px; font-family:var(--mono); font-size:11.5px; color:var(--text-soft); margin-top:4px;
  }

  @media (max-width:900px){
    .summary-grid{grid-template-columns:repeat(2,1fr);}
    .strip{flex-direction:column;}
    .strip .cell{border-right:none; border-bottom:1px solid var(--border);}
  }
  @media (max-width:600px){
    .filter-bar{flex-direction:column; align-items:stretch;}
    .f-field, .f-btn{width:100%;}
  }
</style>
</head>
<body>

<div class="wrap">

  <!-- HEADER -->
  <div class="header">
    <div>
      <h1>LAPORAN DOI</h1>
      <p class="sub">Days of Inventory — Gudang Jadi</p>
    </div>
    <div class="header-meta">
      <div><div class="l">Periode</div><div class="v">Agustus 2026</div></div>
      <div><div class="l">Update</div><div class="v">14 Agustus 2026</div></div>
    </div>
  </div>

  <!-- FILTER -->
  <div class="block panel">
    <div class="filter-bar">
      <div class="f-field">
        <label>Tanggal Laporan</label>
        <input type="date" id="fTanggal" value="2026-08-14">
      </div>
      <div class="f-field">
        <label>Periode Demand</label>
        <select id="fPeriode">
          <option value="30" selected>30 Hari</option>
          <option value="7">7 Hari</option>
          <option value="60">60 Hari</option>
          <option value="90">90 Hari</option>
        </select>
      </div>
      <div class="f-field">
        <label>Gudang</label>
        <select id="fGudang">
          <option value="">Semua Gudang</option>
          <option value="GJ-PST">Gudang Jadi Pusat</option>
          <option value="GJ-CB1">Gudang Jadi Cabang 1</option>
        </select>
      </div>
      <div class="f-field">
        <label>Status Barang</label>
        <select id="fBarang">
          <option value="">Semua</option>
          <option value="NEW">New</option>
          <option value="FAST">Fast</option>
          <option value="MEDIUM">Medium</option>
          <option value="SLOW">Slow</option>
          <option value="DEAD">Dead Stock</option>
        </select>
      </div>
      <div class="f-field">
        <label>Status DOI</label>
        <select id="fStatus">
          <option value="">Semua</option>
          <option value="CRITICAL">Critical</option>
          <option value="LOW">Low</option>
          <option value="HEALTHY">Healthy</option>
          <option value="OVERSTOCK">Overstock</option>
          <option value="EXCESS">Excess</option>
          <option value="NODEMAND">No Demand</option>
        </select>
      </div>
      <button class="f-btn" onclick="applyFilters()">Tampilkan</button>
    </div>
  </div>

  <!-- SUMMARY -->
  <div class="block">
    <div class="summary-grid" id="summaryGrid"></div>
  </div>

  <!-- STATUS BARANG -->
  <div class="block">
    <div class="block-title">Status Barang</div>
    <div class="panel strip" id="barangStrip"></div>
  </div>

  <!-- STATUS DOI -->
  <div class="block">
    <div class="block-title">Kondisi DOI</div>
    <div class="panel strip" id="doiStrip"></div>
  </div>

  <!-- TABLE -->
  <div class="block panel table-panel">
    <div class="table-head-row">
      <h2>Detail Produk</h2>
      <div style="display:flex; align-items:center; gap:12px;">
        <span class="cnt" id="rowCount"></span>
        <div class="table-search">
          <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="M21 21l-4.35-4.35"/></svg>
          <input type="text" id="searchInput" placeholder="Cari kode / nama produk..." oninput="onSearch()">
        </div>
      </div>
    </div>
    <div class="table-scroll">
      <table>
        <thead>
          <tr>
            <th>No</th>
            <th>Kode Produk</th>
            <th>Nama Produk</th>
            <th>Status Barang</th>
            <th class="num">Saldo Akhir</th>
            <th class="num">Demand 30D</th>
            <th class="num">Avg/Hari</th>
            <th class="num">DOI</th>
            <th>Status DOI</th>
            <th class="num">GIT Penjualan</th>
          </tr>
        </thead>
        <tbody id="tbody"></tbody>
      </table>
    </div>
    <div class="pagination" id="pagination"></div>
  </div>

</div>

<!-- MODAL -->
<div class="overlay" id="overlay" onclick="if(event.target===this) closeModal()">
  <div class="modal">
    <div class="modal-head">
      <div>
        <span class="code" id="mCode">-</span>
        <h3 id="mName">-</h3>
      </div>
      <button class="modal-close" onclick="closeModal()">✕</button>
    </div>
    <div class="modal-body">
      <div class="m-row">
        <div class="m-item"><div class="l">Saldo Akhir</div><div class="v" id="mSaldo">-</div></div>
        <div class="m-item"><div class="l">Demand 30 Hari</div><div class="v" id="mDemand">-</div></div>
        <div class="m-item"><div class="l">Avg Demand / Hari</div><div class="v" id="mAvg">-</div></div>
        <div class="m-item"><div class="l">DOI</div><div class="v" id="mDoi">-</div></div>
        <div class="m-item"><div class="l">Status Barang</div><div class="v" id="mBarang">-</div></div>
        <div class="m-item"><div class="l">Status DOI</div><div class="v" id="mStatus">-</div></div>
      </div>
      <div class="m-formula" id="mFormula">DOI = Saldo Akhir × 30 / Demand 30 Hari</div>

      <div class="m-sep"></div>
      <div class="m-row">
        <div class="m-item"><div class="l">GIT Penjualan</div><div class="v" id="mGitJual">-</div></div>
        <div class="m-item"><div class="l">GIT Internal Cabang</div><div class="v" id="mGitCabang">-</div></div>
        <div class="m-item"><div class="l">GIT Internal Pusat</div><div class="v" id="mGitPusat">-</div></div>
      </div>
    </div>
  </div>
</div>

<script>
/* ===================== HELPERS ===================== */
function fmtInt(n){ return new Intl.NumberFormat('id-ID').format(Math.round(n)); }
function fmtDec(n,d){ return n.toLocaleString('id-ID',{minimumFractionDigits:d,maximumFractionDigits:d}); }

const DOI_META = {
  CRITICAL:  {label:'Critical',  cls:'b-critical',  color:'var(--critical)'},
  LOW:       {label:'Low',       cls:'b-low',       color:'var(--low)'},
  HEALTHY:   {label:'Healthy',   cls:'b-healthy',   color:'var(--healthy)'},
  OVERSTOCK: {label:'Overstock', cls:'b-overstock', color:'var(--overstock)'},
  EXCESS:    {label:'Excess',    cls:'b-excess',    color:'var(--excess)'},
  NODEMAND:  {label:'No Demand', cls:'b-nodemand',  color:'var(--nodemand)'}
};
const DOI_ORDER = ['CRITICAL','LOW','HEALTHY','OVERSTOCK','EXCESS','NODEMAND'];

const BARANG_META = {
  NEW:    {label:'New',        cls:'b-new',    color:'var(--new)'},
  FAST:   {label:'Fast',       cls:'b-fast',   color:'var(--fast)'},
  MEDIUM: {label:'Medium',     cls:'b-medium', color:'var(--medium)'},
  SLOW:   {label:'Slow',       cls:'b-slow',   color:'var(--slow)'},
  DEAD:   {label:'Dead Stock', cls:'b-dead',   color:'var(--dead)'}
};
const BARANG_ORDER = ['NEW','FAST','MEDIUM','SLOW','DEAD'];

function statusFromDoi(d30, doi){
  if(d30<=0) return 'NODEMAND';
  if(doi<=7) return 'CRITICAL';
  if(doi<=30) return 'LOW';
  if(doi<=90) return 'HEALTHY';
  if(doi<=180) return 'OVERSTOCK';
  return 'EXCESS';
}
function calcDoi(saldo,d30){
  if(d30<=0) return null;
  return saldo/(d30/30);
}

/* ===================== DUMMY DATA ===================== */
const RAW = [
  {kode:'BST0374', nama:'TAS RANSEL CROWN DIAMOND', saldo:3,    d30:15, git:0,  gitC:0, gitP:2, barang:'FAST'},
  {kode:'BST0411', nama:'TAS SELEMPANG AVERY MINI', saldo:42,   d30:38, git:5,  gitC:0, gitP:0, barang:'FAST'},
  {kode:'BST0522', nama:'HANDBAG OLIVIA QUILTED', saldo:18,   d30:16, git:0,  gitC:1, gitP:0, barang:'MEDIUM'},
  {kode:'DPT0091', nama:'DOMPET PRIA KULIT SINTETIS SLIM', saldo:210,  d30:90, git:12, gitC:3, gitP:0, barang:'MEDIUM'},
  {kode:'DPT0134', nama:'DOMPET WANITA ZIP AROUND FLORAL', saldo:305,  d30:60, git:0,  gitC:0, gitP:0, barang:'FAST'},
  {kode:'BST0288', nama:'TAS RANSEL LAPTOP URBAN TRAVEL', saldo:640,  d30:80, git:0,  gitC:0, gitP:0, barang:'SLOW'},
  {kode:'SPT0075', nama:'SNEAKERS CASUAL KNIT WOMEN', saldo:890,  d30:22, git:0,  gitC:0, gitP:8, barang:'SLOW'},
  {kode:'BST0199', nama:'HANDBAG CLARA STRUCTURED TOTE', saldo:1120, d30:24, git:0,  gitC:0, gitP:0, barang:'DEAD'},
  {kode:'DPT0212', nama:'DOMPET PRIA BIFOLD CLASSIC', saldo:1580, d30:20, git:0,  gitC:0, gitP:0, barang:'DEAD'},
  {kode:'BST0466', nama:'TAS SELEMPANG KIRA CROSSBODY', saldo:2040, d30:9,  git:0,  gitC:0, gitP:0, barang:'SLOW'},
  {kode:'SPT0132', nama:'SNEAKERS RUNNING LITE MEN', saldo:1750, d30:0,  git:0,  gitC:0, gitP:0, barang:'DEAD'},
  {kode:'DPT0058', nama:'DOMPET WANITA CARD HOLDER MINI', saldo:960,  d30:0,  git:0,  gitC:0, gitP:3, barang:'NEW'},
  {kode:'BST0353', nama:'TAS RANSEL KIDS PRINT DINO', saldo:1290, d30:3,  git:0,  gitC:0, gitP:0, barang:'DEAD'},
  {kode:'BST0601', nama:'HANDBAG NOVA EVENING CLUTCH', saldo:26,   d30:28, git:0,  gitC:2, gitP:0, barang:'MEDIUM'}
];
const PRODUCTS = RAW.map(p=>{
  const doi = calcDoi(p.saldo, p.d30);
  return { ...p, doi, avg:p.d30/30, status: statusFromDoi(p.d30, doi===null?0:doi) };
});

/* ===================== RENDER: SUMMARY ===================== */
function renderSummary(list){
  const totalItem = list.length;
  const totalStock = list.reduce((a,p)=>a+p.saldo,0);
  const withDemand = list.filter(p=>p.doi!==null);
  const avgDoi = withDemand.length ? withDemand.reduce((a,p)=>a+p.doi,0)/withDemand.length : 0;
  const critical = list.filter(p=>p.status==='CRITICAL').length;

  const cards = [
    {l:'Total Item', v:fmtInt(totalItem), u:'SKU'},
    {l:'Total Stock', v:fmtInt(totalStock), u:'pcs'},
    {l:'Average DOI', v:fmtDec(avgDoi,0)+' Hari', u:'seluruh item'},
    {l:'Item Critical', v:fmtInt(critical), u:'DOI ≤ 7 hari', critical:true}
  ];
  document.getElementById('summaryGrid').innerHTML = cards.map(c=>`
    <div class="panel sum-card ${c.critical?'critical':''}">
      <div class="l">${c.l}</div>
      <div class="v">${c.v}</div>
      <div class="u">${c.u}</div>
    </div>
  `).join('');
}

/* ===================== RENDER: STATUS BARANG STRIP ===================== */
function renderBarangStrip(list){
  const counts = {}; BARANG_ORDER.forEach(b=>counts[b]=0);
  list.forEach(p=>counts[p.barang]++);
  const cells = BARANG_ORDER.map(b=>`
    <div class="cell">
      <div class="lbl"><span class="dot" style="background:${BARANG_META[b].color}"></span>${BARANG_META[b].label}</div>
      <div class="num">${fmtInt(counts[b])} Item</div>
    </div>
  `).join('');
  const total = `<div class="cell total">
      <div class="lbl">Total</div>
      <div class="num">${fmtInt(list.length)} Item</div>
    </div>`;
  document.getElementById('barangStrip').innerHTML = cells + total;
}

/* ===================== RENDER: STATUS DOI STRIP ===================== */
function renderDoiStrip(list){
  const counts = {}; DOI_ORDER.forEach(s=>counts[s]=0);
  list.forEach(p=>counts[p.status]++);
  document.getElementById('doiStrip').innerHTML = DOI_ORDER.map(s=>`
    <div class="cell">
      <div class="lbl"><span class="dot" style="background:${DOI_META[s].color}"></span>${DOI_META[s].label}</div>
      <div class="num">${fmtInt(counts[s])}</div>
    </div>
  `).join('');
}

/* ===================== RENDER: TABLE + SEARCH + PAGINATION ===================== */
let currentList = PRODUCTS.slice();   // hasil filter (belum dipotong search/page)
let searchedList = PRODUCTS.slice();  // hasil filter + search
const PAGE_SIZE = 8;
let currentPage = 1;

function renderTable(){
  const total = searchedList.length;
  const totalPages = Math.max(1, Math.ceil(total / PAGE_SIZE));
  if(currentPage > totalPages) currentPage = totalPages;
  if(currentPage < 1) currentPage = 1;

  const start = (currentPage-1) * PAGE_SIZE;
  const pageItems = searchedList.slice(start, start + PAGE_SIZE);

  document.getElementById('rowCount').textContent = `${total} produk`;

  if(total===0){
    document.getElementById('tbody').innerHTML = `<tr><td colspan="10" style="text-align:center;color:var(--text-mute);padding:32px;">Tidak ada produk sesuai filter/pencarian.</td></tr>`;
    document.getElementById('pagination').innerHTML = '';
    return;
  }

  document.getElementById('tbody').innerHTML = pageItems.map((p,i)=>{
    const dm = DOI_META[p.status];
    const bm = BARANG_META[p.barang];
    const doiTxt = p.doi===null ? 'NO DEMAND' : fmtInt(p.doi)+' Hari';
    return `<tr onclick="openModal('${p.kode}')">
      <td class="num">${start+i+1}</td>
      <td class="code">${p.kode}</td>
      <td class="pname">${p.nama}</td>
      <td><span class="badge ${bm.cls}">${bm.label}</span></td>
      <td class="num">${fmtInt(p.saldo)}</td>
      <td class="num">${fmtInt(p.d30)}</td>
      <td class="num">${fmtDec(p.avg,2)}</td>
      <td class="num">${doiTxt}</td>
      <td><span class="badge ${dm.cls}">${dm.label}</span></td>
      <td class="num">${fmtInt(p.git)}</td>
    </tr>`;
  }).join('');

  renderPagination(totalPages, start, pageItems.length, total);
}

function renderPagination(totalPages, start, shown, total){
  if(totalPages<=1){
    document.getElementById('pagination').innerHTML = `
      <div class="p-info">Menampilkan ${total===0?0:start+1}–${start+shown} dari ${total} produk</div>
    `;
    return;
  }
  const pages = pageNumbersToShow(currentPage, totalPages);
  const btns = pages.map(p=>{
    if(p==='...') return `<span class="p-ellipsis">…</span>`;
    return `<button class="p-btn ${p===currentPage?'active':''}" onclick="goToPage(${p})">${p}</button>`;
  }).join('');

  document.getElementById('pagination').innerHTML = `
    <div class="p-info">Menampilkan ${start+1}–${start+shown} dari ${total} produk</div>
    <div class="p-nav">
      <button class="p-btn" onclick="goToPage(${currentPage-1})" ${currentPage===1?'disabled':''}>‹</button>
      ${btns}
      <button class="p-btn" onclick="goToPage(${currentPage+1})" ${currentPage===totalPages?'disabled':''}>›</button>
    </div>
  `;
}
function pageNumbersToShow(cur, total){
  const set = new Set([1, total, cur, cur-1, cur+1]);
  const arr = [...set].filter(n=>n>=1 && n<=total).sort((a,b)=>a-b);
  const out = [];
  arr.forEach((n,i)=>{
    if(i>0 && n - arr[i-1] > 1) out.push('...');
    out.push(n);
  });
  return out;
}
function goToPage(p){
  currentPage = p;
  renderTable();
}
function onSearch(){
  const q = document.getElementById('searchInput').value.trim().toLowerCase();
  searchedList = currentList.filter(p=>{
    if(!q) return true;
    return p.kode.toLowerCase().includes(q) || p.nama.toLowerCase().includes(q);
  });
  currentPage = 1;
  renderTable();
}

/* ===================== FILTER ===================== */
function applyFilters(){
  const barang = document.getElementById('fBarang').value;
  const status = document.getElementById('fStatus').value;
  currentList = PRODUCTS.filter(p=>{
    if(barang && p.barang!==barang) return false;
    if(status && p.status!==status) return false;
    return true;
  });
  renderSummary(currentList);
  renderBarangStrip(currentList);
  renderDoiStrip(currentList);
  currentPage = 1;
  onSearch();
}

/* ===================== MODAL ===================== */
function openModal(kode){
  const p = PRODUCTS.find(x=>x.kode===kode);
  if(!p) return;
  const dm = DOI_META[p.status];
  const bm = BARANG_META[p.barang];

  document.getElementById('mCode').textContent = p.kode;
  document.getElementById('mName').textContent = p.nama;
  document.getElementById('mSaldo').textContent = fmtInt(p.saldo)+' pcs';
  document.getElementById('mDemand').textContent = fmtInt(p.d30)+' pcs';
  document.getElementById('mAvg').textContent = fmtDec(p.avg,2)+' pcs/hari';
  document.getElementById('mDoi').textContent = p.doi===null ? 'NO DEMAND' : fmtInt(p.doi)+' Hari';
  document.getElementById('mBarang').innerHTML = `<span class="badge ${bm.cls}">${bm.label}</span>`;
  document.getElementById('mStatus').innerHTML = `<span class="badge ${dm.cls}">${dm.label}</span>`;
  document.getElementById('mGitJual').textContent = fmtInt(p.git);
  document.getElementById('mGitCabang').textContent = fmtInt(p.gitC);
  document.getElementById('mGitPusat').textContent = fmtInt(p.gitP);

  document.getElementById('mFormula').textContent =
    p.doi===null
      ? 'Demand 30 Hari = 0 → DOI ditampilkan sebagai NO DEMAND'
      : `DOI = ${fmtInt(p.saldo)} × 30 / ${fmtInt(p.d30)} = ${fmtInt(p.doi)} Hari`;

  document.getElementById('overlay').classList.add('show');
}
function closeModal(){
  document.getElementById('overlay').classList.remove('show');
}

/* ===================== INIT ===================== */
applyFilters();
</script>

</body>
</html>
