<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>EduReport - School Management System</title>
<style>
*{margin:0;padding:0;box-sizing:border-box}
body{font-family:Arial,sans-serif;color:#17243b;background:#f7f9fc}
nav{height:76px;background:white;display:flex;align-items:center;justify-content:space-between;padding:0 8%;box-shadow:0 2px 12px #0000000c}
.logo{font-size:25px;font-weight:800;color:#1746a2}
.logo span{color:#13a6a0}
nav a{color:#26364c;text-decoration:none;margin-left:24px;font-size:14px}
.btn{background:#1746a2;color:white!important;padding:13px 23px;border-radius:7px;display:inline-block}
.hero{padding:100px 8%;background:linear-gradient(120deg,#102f70,#1763b6);color:white;display:flex;align-items:center;justify-content:space-between;gap:40px;min-height:480px}
.hero-content{max-width:650px}
.tag{color:#72e2dc;font-weight:bold;font-size:13px;letter-spacing:2px}
h1{font-size:48px;line-height:1.2;margin:22px 0}
.hero p{font-size:17px;line-height:1.8;color:#dbe8ff;margin-bottom:30px}
.white-btn{background:white;color:#1746a2;padding:15px 25px;border-radius:7px;text-decoration:none;font-weight:bold}
.hero-card{background:white;color:#17243b;border-radius:15px;padding:28px;width:310px;box-shadow:0 20px 60px #0003}
.hero-card h3{margin-bottom:20px;color:#1746a2}
.stat{padding:15px 0;border-bottom:1px solid #e8edf4}
.stat strong{display:block;font-size:23px;color:#1746a2;margin-bottom:5px}
section{padding:75px 8%}
.heading{text-align:center;margin-bottom:40px}
.heading h2{font-size:32px;color:#173c78;margin-bottom:12px}
.heading p{color:#748096}
.features{display:grid;grid-template-columns:repeat(3,1fr);gap:22px}
.feature{background:white;padding:30px;border-radius:12px;box-shadow:0 5px 25px #142d5010}
.feature .icon{font-size:30px;margin-bottom:18px}
.feature h3{margin-bottom:12px;color:#1746a2}
.feature p{color:#738096;line-height:1.7;font-size:14px}
.portals{background:#edf3fc}
.portal-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:18px}
.portal{background:white;padding:25px;text-align:center;border-radius:12px}
.portal h3{color:#1746a2;margin:12px 0}
.portal p{font-size:13px;color:#758198;line-height:1.6}
footer{background:#10264d;color:#c9d6ec;padding:35px 8%;text-align:center}
@media(max-width:800px){.hero{flex-direction:column;align-items:flex-start;padding:65px 7%}h1{font-size:36px}.hero-card{width:100%}.features{grid-template-columns:1fr}.portal-grid{grid-template-columns:repeat(2,1fr)}nav{padding:0 5%}nav a:not(.btn){display:none}section{padding:55px 7%}}
</style>
</head>
<body>
<nav>
<div class="logo">Edu<span>Report</span></div>
<div>
<a href="#home">Dashboard</a>
<a href="#features">Features</a>
<a href="#portals">Portals</a>
<a class="btn" href="/login">Sign In</a>
        <a class="btn" href="/register" style="background:#fff;color:#4f46e5;border:2px solid #4f46e5;margin-left:10px;" style="color:#1e40af;font-weight:700;" style="color:#1e40af;font-weight:700;">Sign Up</a>
</div>
</nav>

<div class="hero" id="home">
<div class="hero-content">
<div class="tag">SMARTER SCHOOL MANAGEMENT</div>
<h1>Academic Excellence Starts With Better Management.</h1>
<p>A modern academic reporting platform connecting schools, teachers, students and parents through one secure digital system.</p>
<a href="/login" class="white-btn">Access Your Portal →</a>
</div>
<div class="hero-card">
<h3>Academic Overview</h3>
<div class="stat"><strong>Student Records</strong>Organised student information</div>
<div class="stat"><strong>Academic Results</strong>Marks and grading management</div>
<div class="stat"><strong>Digital Reports</strong>Professional downloadable reports</div>
</div>
</div>

<section id="features">
<div class="heading">
<h2>Everything Your School Needs</h2>
<p>Powerful tools designed for modern secondary schools.</p>
</div>
<div class="features">
<div class="feature"><div class="icon">🎓</div><h3>Student Management</h3><p>Register students, organise classes and maintain accurate academic records.</p></div>
<div class="feature"><div class="icon">📚</div><h3>Academic Management</h3><p>Manage subjects, assessments, marks and configurable grading systems.</p></div>
<div class="feature"><div class="icon">📊</div><h3>Performance Tracking</h3><p>Analyse student performance, aggregates, grades and class positions.</p></div>
<div class="feature"><div class="icon">📝</div><h3>Digital Report Cards</h3><p>Generate professional academic reports ready for printing and downloading.</p></div>
<div class="feature"><div class="icon">🔐</div><h3>Secure Access</h3><p>Role-based access for administrators, teachers, parents and students.</p></div>
<div class="feature"><div class="icon">✅</div><h3>Approval Workflow</h3><p>Teachers submit results for academic administrator and headteacher approval.</p></div>
</div>
</section>

<section class="portals" id="portals">
<div class="heading">
<h2>Access Your Portal</h2>
<p>One platform with dedicated access for every school user.</p>
</div>
<div class="portal-grid">
<div class="portal"><div class="icon">👨‍💼</div><h3>Administrator</h3><p>Manage school operations and users.</p></div>
<div class="portal"><div class="icon">👩‍🏫</div><h3>Teachers</h3><p>Enter marks and submit assessments.</p></div>
<div class="portal"><div class="icon">🎓</div><h3>Students</h3><p>Access academic performance.</p></div>
<div class="portal"><div class="icon">👨‍👩‍👧</div><h3>Parents</h3><p>View and download report cards.</p></div>
</div>
</section>

<footer>
<h3>EduReport</h3>
<p style="margin-top:12px">A smarter way to manage academic performance.</p>
<p style="margin-top:18px;font-size:12px">© 2026 EduReport. All rights reserved.</p>
</footer>

<script>
document.addEventListener('DOMContentLoaded', function(){
  const map = {'Administrator':'admin','Teachers':'teacher','Parents':'parent','Students':'parent'};
  document.querySelectorAll('div').forEach(function(el){
    const txt = el.innerText.trim();
    for (const [label, role] of Object.entries(map)) {
      if (txt.startsWith(label) && el.querySelector('h3, h2, div')) {
        // only the outer card, not inner text divs
        if (el.className.includes('shadow') || el.className.includes('rounded') || el.className.includes('bg-white')) {
          el.style.cursor = 'pointer';
          el.classList.add('portal-card-click');
          el.onclick = function(){ window.location.href = '/login?role=' + role; };
        }
      }
    }
  });
});
</script>

</body>
</html>
