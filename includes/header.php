<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport"
content="width=device-width, initial-scale=1.0">
<title>CloudAttend</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"
rel="stylesheet">
<style>
body{
    background:#f8fafc;
}
.page-content{
padding-top:125px;
padding-left:20px;
padding-right:20px;
}
.sidebar{
width:260px;
background:#fff;
padding-top:20px;
position:fixed;

top:0;
left:0;

height:100vh;

overflow-y:auto;

border-radius:0 35px 35px 0;

box-shadow:
0 10px 35px rgba(15,23,42,.08);

z-index:1000;
}
.sidebar-logo{
padding:25px;
font-size:28px;
font-weight:700;
color:#2563eb;
border-bottom:1px solid #eef2f7;
}
.sidebar-logo i{
margin-right:10px;
}
.menu-title{
padding:20px 30px 15px;

font-size:13px;
font-weight:700;

color:#94a3b8;

letter-spacing:1.5px;
}
.sidebar-link{
display:flex;
align-items:center;
gap:14px;

margin:10px 15px;

padding:16px 20px;

border-radius:18px;

font-size:16px;
font-weight:600;

color:#475569 !important;

transition:all .3s ease;
}

.sidebar-link.active{
background:#3366ea;

color:white !important;

box-shadow:
0 8px 20px rgba(51,102,234,.25);
}

.sidebar-link.active{
background:#2563eb;
color:white !important;
}

.sidebar-link i{
width:20px;
}

.topbar{
position:fixed;

top:15px;
left:280px;
right:20px;

height:93px;

background:rgba(255,255,255,0.92);

backdrop-filter:blur(18px);
-webkit-backdrop-filter:blur(18px);

border:1px solid rgba(255,255,255,0.7);

border-radius:24px;

box-shadow:
0 10px 30px rgba(15,23,42,0.08),
0 4px 12px rgba(15,23,42,0.04),
0 0 0 1px rgba(255,255,255,0.6) inset;

padding:0 35px;

display:flex;
align-items:center;
justify-content:space-between;

z-index:999;
transition:all .3s ease;
}

.navbar-brand-custom{
display:flex;
align-items:center;
gap:14px;

font-size:24px;
font-weight:800;

color:#2563eb;

padding:10px 18px;

border-radius:16px;

transition:.3s;
}

.navbar-brand-custom:hover{
background:rgba(37,99,235,0.05);
}

.navbar-brand-custom{
display:flex;
align-items:center;
gap:14px;

font-size:24px;
font-weight:800;

color:#2563eb;
}

.navbar-brand-custom i{
font-size:34px;
}

.admin-dropdown{
background:rgba(248,250,252,0.85);

border:1px solid rgba(226,232,240,0.8);

padding:14px 22px;

border-radius:16px;

font-weight:600;

color:#334155;

transition:.3s;
}

.main-content{
    margin-left:240px;   /* sidebar width */
    padding-top:120px;   /* navbar height */
    min-height:100vh;
}

.admin-dropdown:hover{
background:white;

box-shadow:
0 8px 20px rgba(15,23,42,0.08);
}

.admin-dropdown:hover{
background:#eef5fd;
}

.logout-item{
color:#ef4444;
font-weight:600;
}

.logout-item:hover{
background:#fef2f2;
color:#dc2626;
}
.page-title{
font-size:52px;
font-weight:800;
color:#0f172a;
margin-bottom:5px;
}

.page-subtitle{
font-size:16px;
color:#64748b;
}

.dashboard-card{
background:#ffffff;
border:none;
border-radius:24px;
box-shadow:
0 10px 30px rgba(15,23,42,.06);
transition:.3s;
overflow:hidden;
}

.dashboard-card:hover{
transform:translateY(-4px);
box-shadow:
0 20px 40px rgba(15,23,42,.08);
}

.modern-input{
height:64px;
border-radius:14px;
border:1px solid #e2e8f0;
background:#f8fafc;
}

.modern-input:focus{
box-shadow:none;
border-color:#2563eb;
background:white;
}

.modern-btn{
height:50px;
padding:0 24px;
border:none;
border-radius:14px;
font-weight:600;
background:#2563eb;
color:white;
display:flex;
align-items:center;
justify-content:center;
}

.modern-table thead th{
background:#f8fafc;
border:none;
padding:18px;
font-weight:700;
}

.modern-table tbody td{
padding:18px;
vertical-align:middle;
border-color:#eef2f7;
}

.modern-table tbody tr:hover{
background:#f8fafc;
}

.status-active{
background:#dcfce7;
color:#15803d;
padding:6px 12px;
border-radius:999px;
font-size:13px;
font-weight:700;
}

.status-inactive{
background:#fee2e2;
color:#dc2626;
padding:6px 12px;
border-radius:999px;
font-size:13px;
font-weight:700;
}

.action-btn{
border-radius:10px;
font-weight:600;
margin:2px;
}
.action-btn{
border:none;
border-radius:10px;
padding:8px 14px;
font-size:13px;
font-weight:600;
margin:2px;
}

.view-btn{
background:#eef5fd;
color:#2563eb;
}

.edit-btn{
background:#f8fafc;
color:#475569;
}

.status-btn{
background:#e2e8f0;
color:#334155;
}

.delete-btn{
background:#fee2e2;
color:#dc2626;
}

.view-btn:hover,
.edit-btn:hover,
.status-btn:hover,
.delete-btn:hover{
transform:translateY(-2px);
}
.modern-table td{
    vertical-align:middle;
    word-break:break-word;
    max-width:250px;
}
.modern-table{
    table-layout:fixed;
}
.back-btn{
background:#eef5fd;
color:#2563eb;

padding:12px 28px;

border-radius:14px;

font-weight:600;

border:none;
text-decoration:none;

display:inline-flex;
align-items:center;
justify-content:center;
}

.back-btn:hover{
background:#2563eb;
color:white;
}
.save-btn{
background:#2563eb;
border:none;

padding:12px 28px;
border-radius:14px;

font-weight:600;
color:white;

transition:.3s;
}

.save-btn:hover{
background:#1d4ed8;
transform:translateY(-2px);
}

.cancel-btn{
background:#eef5fd;
color:#2563eb;

padding:12px 28px;
border-radius:14px;

font-weight:600;
border:none;
}

.cancel-btn:hover{
background:#dbeafe;
color:#1d4ed8;
}
.form-control,
.form-select{
height:54px;

border-radius:14px;

border:1px solid #dbe4f0;

background:#f8fafc;
}

.form-control:focus,
.form-select:focus{
border-color:#2563eb;

box-shadow:
0 0 0 4px rgba(37,99,235,.12);
}
.default-avatar{
width:140px;
height:140px;

border-radius:50%;

display:flex;
align-items:center;
justify-content:center;

font-size:52px;
font-weight:700;

color:white;

background:linear-gradient(
135deg,
#2563eb,
#3b82f6
);

border:5px solid white;

box-shadow:
0 10px 25px rgba(15,23,42,.12);
}
.delete-btn{
background:#fef2f2;
color:#ef4444 !important;
border:none;

border-radius:12px;
padding:10px 18px;

font-weight:600;

transition:.3s;
}

.delete-btn:hover{
background:#ef4444;
color:white !important;
}
.action-btn{
display:inline-flex;
align-items:center;
justify-content:center;

min-width:90px;
margin:2px;

border-radius:12px;
font-weight:600;
}
.search-btn{
background:#2563eb;
color:#fff;

border:none;

width:120px;
height:54px;

border-radius:0 18px 18px 0;

font-weight:600;
font-size:18px;

transition:.3s;
}

.search-btn:hover{
background:#1d4ed8;
color:#fff;
}
.main-content{
margin-left:260px;
padding:120px 30px 30px;
}

.page-header{
margin-bottom:30px;
}

.page-title{
font-size:4rem;
font-weight:800;
color:#0f172a;
margin-bottom:8px;
}

.page-subtitle{
font-size:1.2rem;
color:#64748b;
}

.attendance-card{
background:white;
border-radius:28px;
padding:28px;
box-shadow:0 10px 35px rgba(15,23,42,.06);
}

.card-header-custom{
margin-bottom:25px;
}

.card-header-custom h3{
font-weight:700;
font-size:2rem;
color:#0f172a;
}

.search-wrapper{
display:flex;
margin-bottom:25px;
}

.search-input{
flex:1;
height:62px;
border:1px solid #dbe3ef;
border-radius:20px 0 0 20px;
padding:0 20px;
font-size:16px;
background:#f8fafc;
}

.attendance-search-btn{
width:140px;
border:none;
background:#2563eb;
color:white;
font-weight:700;
border-radius:0 20px 20px 0;
}

.modern-table{
width:100%;
border-collapse:separate;
border-spacing:0;
}

.modern-table thead th{
background:#f8fafc;
padding:18px;
font-size:15px;
font-weight:700;
border:none;
}

.modern-table tbody td{
padding:22px 18px;
border-bottom:1px solid #eef2f7;
vertical-align:middle;
}

.modern-table tbody tr:hover{
background:#fafcff;
}

.status-badge{
padding:10px 18px;
border-radius:999px;
font-size:14px;
font-weight:700;
display:inline-block;
}

.status-badge.active{
background:#dcfce7;
color:#15803d;
}

.status-badge.inactive{
background:#fee2e2;
color:#dc2626;
}

.leave-card{
background:#fff;
border-radius:28px;
padding:30px;
box-shadow:0 10px 35px rgba(15,23,42,.06);
}

.leave-search-btn{
width:140px;
border:none;
background:#2563eb;
color:#fff;
font-weight:700;
border-radius:0 20px 20px 0;
}

.status-badge{
padding:10px 18px;
border-radius:999px;
font-size:14px;
font-weight:700;
display:inline-block;
}

.status-badge.approved{
background:#dcfce7;
color:#15803d;
}

.status-badge.rejected{
background:#fee2e2;
color:#dc2626;
}

.status-badge.pending{
background:#fef3c7;
color:#d97706;
}

.action-btn{
padding:10px 18px;
border-radius:14px;
font-weight:600;
text-decoration:none;
display:inline-block;
margin-right:8px;
}

.approve-btn{
background:#dcfce7;
color:#15803d;
}

.reject-btn{
background:#fee2e2;
color:#dc2626;
}

.approve-btn:hover{
background:#bbf7d0;
}

.reject-btn:hover{
background:#fecaca;
}

.modern-table td{
vertical-align:middle;
word-break:break-word;
max-width:220px;
}
.qr-main-card{
background:white;
border-radius:30px;
padding:40px;
box-shadow:0 12px 40px rgba(15,23,42,.06);
}

.qr-header{
display:flex;
align-items:center;
gap:20px;
margin-bottom:30px;
}

.qr-icon{
width:70px;
height:70px;
border-radius:20px;
background:#eff6ff;
display:flex;
align-items:center;
justify-content:center;
font-size:30px;
color:#2563eb;
}

.qr-header h3{
font-size:2rem;
font-weight:700;
margin:0;
}

.qr-header p{
margin-top:8px;
color:#64748b;
}

.generate-qr-btn{
background:#2563eb;
color:white;
border:none;
padding:16px 34px;
border-radius:16px;
font-weight:700;
font-size:16px;
transition:.3s;
}

.generate-qr-btn:hover{
transform:translateY(-2px);
box-shadow:0 10px 25px rgba(37,99,235,.25);
}

.qr-display-card{
margin-top:40px;
background:#f8fafc;
border-radius:24px;
padding:35px;
text-align:center;
}

.qr-display-card h3{
margin-bottom:25px;
font-weight:700;
}

.qr-wrapper img{
background:white;
padding:20px;
border-radius:20px;
box-shadow:0 8px 30px rgba(15,23,42,.08);
}

.qr-timer{
margin-top:20px;
display:inline-block;
padding:12px 24px;
border-radius:999px;
background:#dcfce7;
color:#15803d;
font-size:20px;
font-weight:700;
}
.page-header{
margin-bottom:30px;
}

.page-title{
font-size:4rem;
font-weight:800;
color:#0f172a;
margin-bottom:10px;
}

.page-subtitle{
font-size:1.2rem;
color:#64748b;
}

.report-card{
background:#fff;
border-radius:28px;
padding:35px;
height:100%;
box-shadow:0 12px 40px rgba(15,23,42,.06);
transition:.3s;
}

.report-card:hover{
transform:translateY(-5px);
box-shadow:0 20px 45px rgba(15,23,42,.1);
}

.report-icon{
width:70px;
height:70px;
background:#eff6ff;
border-radius:20px;
display:flex;
align-items:center;
justify-content:center;
font-size:28px;
color:#2563eb;
margin-bottom:20px;
}

.report-card h3{
font-size:1.5rem;
font-weight:700;
margin-bottom:15px;
color:#0f172a;
}

.report-card p{
color:#64748b;
margin-bottom:25px;
line-height:1.6;
}

.report-btn{
display:inline-flex;
align-items:center;
justify-content:center;
padding:14px 28px;
background:#2563eb;
color:white !important;
text-decoration:none;
border-radius:14px;
font-weight:600;
transition:.3s;
}

.report-btn:hover{
background:#1d4ed8;
transform:translateY(-2px);
color:white !important;
}
/* Reports Page */

.dashboard-content{
    padding:10px 20px 40px;
}

.page-header{
    margin-bottom:35px;
}

.page-title{
    font-size:4rem;
    font-weight:800;
    color:#0f172a;
    margin-bottom:10px;
    line-height:1.1;
}

.page-subtitle{
    font-size:1.2rem;
    color:#64748b;
}

.report-card{
    background:#ffffff;
    border-radius:28px;
    padding:35px;
    height:100%;
    box-shadow:0 12px 40px rgba(15,23,42,.06);
    transition:.3s;
}

.report-card:hover{
    transform:translateY(-5px);
    box-shadow:0 20px 45px rgba(15,23,42,.10);
}

.report-icon{
    width:70px;
    height:70px;
    background:#eff6ff;
    border-radius:20px;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:28px;
    color:#2563eb;
    margin-bottom:20px;
}

.report-card h3{
    font-size:1.5rem;
    font-weight:700;
    color:#0f172a;
    margin-bottom:12px;
}

.report-card p{
    color:#64748b;
    line-height:1.6;
    margin-bottom:25px;
}

.report-btn{
    display:inline-flex;
    align-items:center;
    justify-content:center;
    min-width:160px;
    height:52px;
    background:#2563eb;
    color:#fff !important;
    border-radius:14px;
    text-decoration:none;
    font-weight:600;
    transition:.3s;
}

.report-btn:hover{
    background:#1d4ed8;
    color:#fff !important;
    transform:translateY(-2px);
}

.report-summary-card{
    background:#fff;
    border-radius:24px;
    padding:30px;
    display:flex;
    gap:60px;
    box-shadow:0 10px 30px rgba(15,23,42,.06);
}

.summary-item h3{
    font-size:28px;
    font-weight:700;
    color:#0f172a;
    margin:0;
}

.summary-item span{
    color:#64748b;
    font-size:14px;
}

.report-card{
    background:#fff;
    border-radius:24px;
    padding:30px;
    box-shadow:0 10px 30px rgba(15,23,42,.06);
}

.card-header-custom{
    margin-bottom:20px;
}

.card-header-custom h3{
    font-size:32px;
    font-weight:700;
    color:#0f172a;
}

.modern-table thead{
    background:#f8fafc;
}

.modern-table th{
    border:none;
    font-weight:700;
    color:#0f172a;
    padding:18px;
}

.modern-table td{
    padding:18px;
    border-top:1px solid #edf2f7;
}

.status-badge{
    padding:10px 18px;
    border-radius:999px;
    font-weight:600;
}

.status-badge.success{
    background:#dcfce7;
    color:#15803d;
}

.status-badge.danger{
    background:#fee2e2;
    color:#dc2626;
}

.back-btn{
    display:inline-flex;
    align-items:center;
    gap:10px;
    background:#2563eb;
    color:#fff;
    text-decoration:none;
    padding:14px 22px;
    border-radius:14px;
    font-weight:600;
}

.back-btn:hover{
    color:#fff;
    transform:translateY(-2px);
}
/* DAILY REPORT PAGE */

.daily-page-header{
    margin-bottom:30px;
}

.daily-page-title{
    font-size:56px;
    font-weight:800;
    color:#0f172a;
}

.daily-page-subtitle{
    font-size:20px;
    color:#64748b;
}

.daily-summary-card{
    background:#fff;
    border-radius:24px;
    padding:30px;
    display:flex;
    gap:60px;
    box-shadow:0 10px 30px rgba(15,23,42,.06);
}

.daily-summary-item h3{
    font-size:28px;
    font-weight:700;
    margin:0;
}

.daily-summary-item span{
    color:#64748b;
}

.daily-report-card{
    background:#fff;
    border-radius:24px;
    padding:30px;
    box-shadow:0 10px 30px rgba(15,23,42,.06);
}

.daily-card-header h3{
    font-size:32px;
    font-weight:700;
    color:#0f172a;
    margin-bottom:20px;
}

.daily-table thead{
    background:#f8fafc;
}

.daily-table th{
    padding:18px;
    border:none;
}

.daily-table td{
    padding:18px;
}

.daily-status-badge{
    padding:10px 18px;
    border-radius:999px;
    font-weight:600;
}

.daily-success{
    background:#dcfce7;
    color:#15803d;
}

.daily-danger{
    background:#fee2e2;
    color:#dc2626;
}

.daily-back-btn{
    display:inline-flex;
    align-items:center;
    gap:10px;
    background:#2563eb;
    color:#fff;
    text-decoration:none;
    padding:14px 24px;
    border-radius:14px;
    font-weight:600;
}

.daily-back-btn:hover{
    color:#fff;
}
.daily-content-wrapper{
    padding-top:100px;
}
/* DAILY REPORT LAYOUT */

.daily-main-content{
    margin-left:240px;
    width:calc(100% - 240px);
}

.daily-page-content{
    padding-top:110px;
    padding-left:30px;
    padding-right:30px;
    padding-bottom:30px;
}
.daily-page-header{
    margin-bottom:30px;
}

.daily-page-title{
    font-size:62px;
    font-weight:800;
    color:#0f172a;
    line-height:1.1;
    margin-bottom:10px;
}

.daily-page-subtitle{
    font-size:18px;
    color:#64748b;
}
/* ==========================================
   MONTHLY REPORT PAGE
========================================== */

.monthly-main-content{
    display:flex;
}

.monthly-content-wrapper{
    margin-left:240px;
    width:calc(100% - 240px);
}

.monthly-page-content{
    padding:120px 30px 40px;
}

.monthly-page-header{
    margin-bottom:30px;
}

.monthly-page-title{
    font-size:64px;
    font-weight:800;
    color:#0f172a;
    margin-bottom:10px;
}

.monthly-page-subtitle{
    font-size:18px;
    color:#64748b;
}

.monthly-filter-card{
    background:#ffffff;
    padding:25px;
    border-radius:28px;
    margin-bottom:25px;
    box-shadow:0 10px 30px rgba(15,23,42,.05);
}

.monthly-filter-label{
    font-weight:600;
    margin-bottom:10px;
    color:#334155;
}

.monthly-month-input{
    width:100%;
    height:60px;
    border:1px solid #dbe3f0;
    border-radius:18px;
    padding:0 20px;
    font-size:16px;
}

.monthly-table-card{
    background:#ffffff;
    border-radius:28px;
    padding:30px;
    box-shadow:0 10px 30px rgba(15,23,42,.05);
}

.monthly-table-title{
    font-size:40px;
    font-weight:700;
    margin-bottom:25px;
    color:#0f172a;
}

.monthly-table{
    width:100%;
    border-collapse:collapse;
}

.monthly-table th{
    background:#f8fafc;
    padding:18px;
    font-weight:700;
}

.monthly-table td{
    padding:20px 18px;
    border-top:1px solid #edf2f7;
}

.monthly-table tr:hover{
    background:#f8fbff;
}

.monthly-back-btn{
    display:inline-flex;
    align-items:center;
    gap:10px;
    margin-top:25px;
    padding:14px 26px;
    background:#3366ea;
    color:#fff;
    text-decoration:none;
    border-radius:14px;
    font-weight:600;
}

.monthly-back-btn:hover{
    color:#fff;
    background:#2453d6;
}
/* REPORTS PAGE */

.reports-main-content{
    display:flex;
}

.reports-content-wrapper{
    margin-left:240px;
    width:calc(100% - 240px);
}

.reports-page-content{
    padding:120px 30px 40px;
}

.reports-page-header{
    margin-bottom:30px;
}

.reports-page-title{
    font-size:64px;
    font-weight:800;
    color:#0f172a;
    margin-bottom:10px;
}

.reports-page-subtitle{
    font-size:18px;
    color:#64748b;
}

.reports-filter-card,
.reports-results-card{
    background:#fff;
    border-radius:28px;
    padding:30px;
    box-shadow:0 10px 30px rgba(15,23,42,.05);
}

.reports-filter-card{
    margin-bottom:25px;
}

.reports-filter-row{
    display:flex;
    gap:20px;
    align-items:flex-end;
}

.reports-field{
    flex:1;
}

.reports-field label{
    font-weight:600;
    margin-bottom:8px;
    display:block;
}

.reports-input{
    width:100%;
    height:58px;
    border:1px solid #dbe3f0;
    border-radius:18px;
    padding:0 18px;
}

.reports-generate-btn{
    width:100%;
    height:58px;
    border:none;
    border-radius:18px;
    background:#3366ea;
    color:white;
    font-weight:600;
}

.reports-results-title{
    font-size:40px;
    font-weight:700;
    margin-bottom:25px;
}

.reports-table{
    width:100%;
    border-collapse:collapse;
}

.reports-table th{
    background:#f8fafc;
    padding:18px;
}

.reports-table td{
    padding:18px;
    border-top:1px solid #edf2f7;
}

.reports-summary-grid{
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:20px;
    margin-top:25px;
}

.reports-present-card,
.reports-absent-card,
.reports-percent-card{
    padding:20px;
    border-radius:18px;
    font-weight:600;
}

.reports-present-card{
    background:#dcfce7;
    color:#166534;
}

.reports-absent-card{
    background:#fee2e2;
    color:#991b1b;
}

.reports-percent-card{
    background:#dbeafe;
    color:#1e40af;
}

.reports-export-btn{
    display:inline-block;
    margin-top:25px;
    padding:14px 28px;
    border-radius:14px;
    background:#3366ea;
    color:#fff;
    text-decoration:none;
    font-weight:600;
}

.reports-summary-grid{
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:20px;
    margin-top:30px;
    margin-bottom:20px;
}

.reports-present-card,
.reports-absent-card,
.reports-percent-card{
    padding:24px;
    border-radius:20px;
}

.reports-present-card{
    background:#dcfce7;
}

.reports-absent-card{
    background:#fee2e2;
}

.reports-percent-card{
    background:#dbeafe;
}

.reports-stat-label{
    font-size:15px;
    color:#64748b;
    margin-bottom:10px;
}

.reports-stat-value{
    font-size:32px;
    font-weight:700;
    color:#0f172a;
}
.cloud-back-btn{
    display:flex;
    align-items:center;
    gap:10px;

    padding:12px 22px;

    background:rgba(255,255,255,.75);

    border:1px solid #dbe7f5;

    border-radius:16px;

    text-decoration:none;

    color:#0f172a;

    font-weight:600;

    transition:.3s;

    backdrop-filter:blur(10px);

    box-shadow:
    0 10px 25px rgba(37,99,235,.08);
}

.cloud-back-btn:hover{
    background:#2563eb;
    color:#fff;

    transform:translateY(-2px);

    box-shadow:
    0 15px 35px rgba(37,99,235,.20);
}

.cloud-back-btn i{
    font-size:14px;
}
.monthly-empty-card{
    background:#fff;
    border-radius:30px;
    padding:80px 40px;
    text-align:center;
    box-shadow:0 10px 40px rgba(0,0,0,.04);
}

.monthly-empty-card i{
    font-size:60px;
    color:#2563eb;
    margin-bottom:20px;
}

.monthly-empty-card h3{
    font-size:30px;
    font-weight:700;
    color:#0f172a;
    margin-bottom:10px;
}

.monthly-empty-card p{
    color:#64748b;
    font-size:16px;
}
.reports-select,
.reports-input{

    width:100%;
    height:58px;

    border:1px solid #dbe7f5;

    border-radius:18px;

    background:#ffffff;

    padding:0 20px;

    font-size:15px;

    color:#0f172a;

    transition:.3s;
}

.reports-select:hover,
.reports-input:hover{

    border-color:#2563eb;
}

.reports-select:focus,
.reports-input:focus{

    outline:none;

    border-color:#2563eb;

    box-shadow:
    0 0 0 4px rgba(37,99,235,.10);
}
.ts-wrapper {
    width: 100%;
    padding: 0 !important;
    border: none !important;
    background: transparent !important;
    box-shadow: none !important;
}

.ts-control {
    min-height: 58px;
    border: 1px solid #dbe7f5 !important;
    border-radius: 18px !important;
    background: #fff !important;
    padding: 16px 18px !important;
    box-shadow: none !important;
}

.ts-control:focus-within {
    border-color: #3b82f6 !important;
    box-shadow: 0 0 0 4px rgba(59,130,246,.12) !important;
}

.ts-dropdown{

    border:none !important;

    border-radius:18px !important;

    overflow:hidden;

    margin-top:8px;

    box-shadow:
    0 15px 40px rgba(15,23,42,.12) !important;
}

.ts-dropdown .option{

    padding:14px 18px !important;

    font-size:15px;
}

.ts-dropdown .active{

    background:#2563eb !important;

    color:white !important;
}
.pagination-wrapper{
    display:flex;
    justify-content:flex-end;
    align-items:center;
    gap:14px;
    margin-top:25px;
}

.pagination-btn{
    background:linear-gradient(
        135deg,
        #3b82f6,
        #2563eb
    );
    color:white;
    text-decoration:none;
    padding:10px 22px;
    border-radius:14px;
    font-weight:600;
    transition:.3s;
}

.pagination-btn:hover{
    transform:translateY(-2px);
    box-shadow:
    0 10px 25px
    rgba(37,99,235,.25);
}

.disabled-btn{
    pointer-events:none;
    opacity:.45;
}

.page-info{
    font-weight:600;
    color:#64748b;
    font-size:14px;
}
</style>
<link
href="https://cdn.jsdelivr.net/npm/tom-select/dist/css/tom-select.css"
rel="stylesheet">
</head>

<body>