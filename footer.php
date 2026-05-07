/* ============================================================
   Sistem Informasi Pengarsipan Surat - Kantor Camat Simangumban
   style.css
   ============================================================ */

:root {
  --primary: #1a3a5c;
  --primary-light: #2e5d8a;
  --accent: #c8973a;
  --accent-light: #e8b45a;
  --bg: #f5f3ef;
  --bg-card: #ffffff;
  --text: #1c2b3a;
  --text-muted: #6b7f8e;
  --border: #dde4ec;
  --danger: #c0392b;
  --success: #1e7e5a;
  --warning: #e67e22;
  --sidebar-w: 265px;
}

* { box-sizing: border-box; margin: 0; padding: 0; }

body {
  font-family: 'DM Sans', sans-serif;
  background: var(--bg);
  color: var(--text);
  font-size: 14px;
  line-height: 1.5;
}

a { text-decoration: none; color: inherit; }

/* ---- LAYOUT ---- */
.wrapper { display: flex; min-height: 100vh; }

/* ---- SIDEBAR ---- */
.sidebar {
  width: var(--sidebar-w);
  background: var(--primary);
  min-height: 100vh;
  position: fixed; left: 0; top: 0; bottom: 0;
  display: flex; flex-direction: column;
  z-index: 100;
  box-shadow: 4px 0 20px rgba(0,0,0,0.15);
}

.sidebar-logo {
  padding: 24px 20px 18px;
  border-bottom: 1px solid rgba(255,255,255,0.1);
}
.sidebar-logo .emblem {
  width: 50px; height: 50px;
  background: var(--accent); border-radius: 50%;
  display: flex; align-items: center; justify-content: center;
  font-size: 22px; margin-bottom: 10px;
}
.sidebar-logo h1 {
  font-family: 'Playfair Display', serif;
  font-size: 12.5px; color: #fff; line-height: 1.45; font-weight: 600;
}
.sidebar-logo p { font-size: 10.5px; color: rgba(255,255,255,0.5); margin-top: 3px; text-transform: uppercase; letter-spacing: 0.4px; }

.sidebar-user {
  padding: 14px 20px;
  display: flex; align-items: center; gap: 11px;
  border-bottom: 1px solid rgba(255,255,255,0.1);
  background: rgba(255,255,255,0.05);
}
.user-avatar {
  width: 36px; height: 36px; border-radius: 50%;
  background: var(--accent); display: flex; align-items: center; justify-content: center;
  font-weight: 700; color: white; font-size: 14px; flex-shrink: 0;
}
.user-info .name { color: #fff; font-size: 12.5px; font-weight: 500; }
.user-info .role { color: rgba(255,255,255,0.5); font-size: 11px; }

.sidebar-nav { flex: 1; padding: 12px 0; overflow-y: auto; }

.nav-label {
  font-size: 10px; text-transform: uppercase; letter-spacing: 1px;
  color: rgba(255,255,255,0.35); padding: 8px 20px 4px; font-weight: 600;
}
.nav-item {
  display: flex; align-items: center; gap: 11px;
  padding: 10px 20px; color: rgba(255,255,255,0.68);
  cursor: pointer; transition: all 0.2s; font-size: 13px;
  border-left: 3px solid transparent;
}
.nav-item:hover { background: rgba(255,255,255,0.07); color: #fff; }
.nav-item.active {
  background: rgba(200,151,58,0.15); color: var(--accent-light);
  border-left-color: var(--accent); font-weight: 500;
}
.nav-item .icon { font-size: 15px; width: 18px; text-align: center; flex-shrink: 0; }

.sidebar-bottom { padding: 14px; border-top: 1px solid rgba(255,255,255,0.1); }
.logout-btn {
  display: flex; align-items: center; gap: 10px;
  padding: 9px 14px; background: rgba(192,57,43,0.15);
  color: #ff8a7a; border-radius: 8px; cursor: pointer; font-size: 13px;
  transition: background 0.2s;
}
.logout-btn:hover { background: rgba(192,57,43,0.3); }

/* ---- MAIN ---- */
.main { margin-left: var(--sidebar-w); flex: 1; display: flex; flex-direction: column; }

.topbar {
  background: var(--bg-card); padding: 15px 28px;
  display: flex; align-items: center; justify-content: space-between;
  border-bottom: 1px solid var(--border);
  position: sticky; top: 0; z-index: 50;
  box-shadow: 0 1px 8px rgba(0,0,0,0.06);
}
.topbar-title { font-size: 15px; font-weight: 600; }
.topbar-date { font-size: 12px; color: var(--text-muted); }

.content { padding: 28px; flex: 1; }

/* ---- BREADCRUMB ---- */
.breadcrumb { font-size: 12px; color: var(--text-muted); margin-bottom: 18px; }
.breadcrumb span { color: var(--primary); font-weight: 500; }

/* ---- STATS GRID ---- */
.stats-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
  gap: 18px; margin-bottom: 28px;
}
.stat-card {
  background: var(--bg-card); border-radius: 14px; padding: 22px;
  display: flex; align-items: flex-start; gap: 14px;
  border: 1px solid var(--border); box-shadow: 0 2px 10px rgba(0,0,0,0.04);
  animation: fadeUp 0.4s ease both;
}
.stat-icon {
  width: 46px; height: 46px; border-radius: 12px;
  display: flex; align-items: center; justify-content: center;
  font-size: 20px; flex-shrink: 0;
}
.stat-card:nth-child(1) .stat-icon { background: rgba(26,58,92,0.1); }
.stat-card:nth-child(2) .stat-icon { background: rgba(200,151,58,0.12); }
.stat-card:nth-child(3) .stat-icon { background: rgba(30,126,90,0.1); }
.stat-card:nth-child(4) .stat-icon { background: rgba(192,57,43,0.08); }
.stat-num { font-size: 26px; font-weight: 700; color: var(--primary); line-height: 1; }
.stat-label { font-size: 12px; color: var(--text-muted); margin-top: 4px; }

/* ---- CARD ---- */
.card {
  background: var(--bg-card); border-radius: 14px;
  border: 1px solid var(--border); box-shadow: 0 2px 10px rgba(0,0,0,0.04);
  overflow: hidden; animation: fadeUp 0.4s ease both;
}
.card-header {
  padding: 18px 22px; border-bottom: 1px solid var(--border);
  display: flex; align-items: center; justify-content: space-between;
  flex-wrap: wrap; gap: 10px;
}
.card-header h2 {
  font-family: 'Playfair Display', serif; font-size: 16px; color: var(--primary);
}

/* ---- SEARCH & ACTIONS ---- */
.header-actions { display: flex; gap: 8px; align-items: center; flex-wrap: wrap; }
.search-box {
  display: flex; align-items: center;
  background: var(--bg); border: 1px solid var(--border);
  border-radius: 8px; padding: 0 10px; gap: 7px;
}
.search-box input {
  border: none; background: transparent; padding: 8px 0;
  font-size: 13px; outline: none; width: 210px;
  color: var(--text); font-family: 'DM Sans', sans-serif;
}

/* ---- BUTTONS ---- */
.btn {
  padding: 8px 16px; border-radius: 8px; border: none; cursor: pointer;
  font-size: 13px; font-weight: 500; display: inline-flex; align-items: center;
  gap: 5px; transition: all 0.2s; font-family: 'DM Sans', sans-serif;
  text-decoration: none;
}
.btn-primary { background: var(--primary); color: white; }
.btn-primary:hover { background: var(--primary-light); transform: translateY(-1px); }
.btn-accent { background: var(--accent); color: white; }
.btn-accent:hover { background: var(--accent-light); }
.btn-outline { background: transparent; border: 1px solid var(--border); color: var(--text); }
.btn-outline:hover { background: var(--bg); }
.btn-success { background: var(--success); color: white; }
.btn-success:hover { opacity: 0.88; }
.btn-danger { background: transparent; border: 1px solid #e57373; color: var(--danger); }
.btn-danger:hover { background: rgba(192,57,43,0.06); }
.btn-warning { background: var(--warning); color: white; }
.btn-warning:hover { opacity: 0.88; }
.btn-sm { padding: 5px 9px; font-size: 12px; border-radius: 6px; }

/* ---- TABLE ---- */
.table-responsive { overflow-x: auto; }
table { width: 100%; border-collapse: collapse; }
thead th {
  background: var(--bg); padding: 11px 14px;
  text-align: left; font-size: 11.5px; font-weight: 600;
  color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.5px;
  border-bottom: 1px solid var(--border); white-space: nowrap;
}
tbody td { padding: 12px 14px; font-size: 13.5px; border-bottom: 1px solid var(--border); vertical-align: middle; }
tbody tr:last-child td { border-bottom: none; }
tbody tr:hover { background: rgba(26,58,92,0.025); }
.action-btns { display: flex; gap: 5px; }

/* ---- BADGE ---- */
.badge {
  display: inline-flex; align-items: center;
  padding: 3px 9px; border-radius: 20px; font-size: 11.5px; font-weight: 500;
}
.badge-masuk { background: rgba(26,58,92,0.1); color: var(--primary); }
.badge-keluar { background: rgba(200,151,58,0.15); color: #7a5c1a; }

/* ---- FORM ---- */
.form-grid {
  display: grid; grid-template-columns: 1fr 1fr; gap: 16px; padding: 22px;
}
.form-group { display: flex; flex-direction: column; gap: 5px; }
.form-group.full { grid-column: 1 / -1; }
.form-group label { font-size: 12px; font-weight: 500; color: var(--text-muted); }
.form-group input,
.form-group select,
.form-group textarea {
  border: 1px solid var(--border); border-radius: 8px; padding: 9px 12px;
  font-size: 13.5px; outline: none; transition: border 0.2s;
  font-family: 'DM Sans', sans-serif; background: var(--bg); color: var(--text);
}
.form-group input:focus,
.form-group select:focus,
.form-group textarea:focus { border-color: var(--primary-light); background: #fff; }
.form-group textarea { resize: vertical; min-height: 80px; }
.form-footer {
  padding: 14px 22px; border-top: 1px solid var(--border);
  display: flex; gap: 8px; justify-content: flex-end; background: var(--bg);
}
.required { color: var(--danger); }

/* ---- ALERTS ---- */
.alert {
  padding: 10px 16px; border-radius: 8px; font-size: 13px;
  margin-bottom: 16px; display: flex; align-items: center; gap: 8px;
}
.alert-success { background: rgba(30,126,90,0.1); border: 1px solid rgba(30,126,90,0.3); color: var(--success); }
.alert-danger  { background: rgba(192,57,43,0.08); border: 1px solid rgba(192,57,43,0.25); color: var(--danger); }
.alert-warning { background: rgba(230,126,34,0.08); border: 1px solid rgba(230,126,34,0.25); color: var(--warning); }

/* ---- EMPTY STATE ---- */
.empty-state { text-align: center; padding: 40px; color: var(--text-muted); }
.empty-state .es-icon { font-size: 36px; margin-bottom: 10px; }
.empty-state p { font-size: 14px; }

/* ---- RECENT GRID ---- */
.recent-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
.section-title { font-family: 'Playfair Display', serif; font-size: 16px; color: var(--primary); margin-bottom: 12px; }

/* ---- PROFILE ---- */
.profile-card { max-width: 560px; }
.profile-avatar-section {
  display: flex; align-items: center; gap: 18px;
  padding: 24px 22px; border-bottom: 1px solid var(--border);
}
.profile-avatar-large {
  width: 68px; height: 68px; border-radius: 50%;
  background: var(--primary); display: flex; align-items: center; justify-content: center;
  font-size: 26px; font-weight: 700; color: white; flex-shrink: 0;
}
.profile-info h3 { font-size: 17px; font-weight: 600; }
.profile-info p { font-size: 13px; color: var(--text-muted); margin-top: 2px; }

/* ---- PAGINATION ---- */
.pagination { display: flex; gap: 6px; align-items: center; padding: 14px 22px; justify-content: flex-end; border-top: 1px solid var(--border); flex-wrap: wrap; }
.page-info { font-size: 12.5px; color: var(--text-muted); margin-right: 8px; }

/* ---- ANIMATIONS ---- */
@keyframes fadeUp {
  from { opacity: 0; transform: translateY(14px); }
  to   { opacity: 1; transform: translateY(0); }
}

/* ---- RESPONSIVE ---- */
@media (max-width: 900px) {
  .recent-grid { grid-template-columns: 1fr; }
  .form-grid { grid-template-columns: 1fr; }
  .form-group.full { grid-column: auto; }
  .sidebar { width: 60px; }
  .sidebar-logo h1, .sidebar-logo p, .nav-item span:not(.icon), .user-info, .sidebar-bottom .logout-btn span:last-child, .nav-label { display: none; }
  .main { margin-left: 60px; }
}
