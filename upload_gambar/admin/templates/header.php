<!DOCTYPE html>
<html>
<head>
<title>Admin Panel</title>
<style>
* { box-sizing: border-box; margin: 0; padding: 0; }
body { font-family: Arial; display: flex; min-height: 100vh; }
.sidebar { width: 220px; background: #2c3e50; color: white; min-height: 100vh; flex-shrink: 0; }
.sidebar h2 { text-align: center; padding: 20px 0; background: #1a252f; }
.sidebar a { display: block; padding: 12px 20px; color: white; text-decoration: none; }
.sidebar a:hover { background: #34495e; }
.sidebar a.active { background: #1abc9c; }
.sidebar hr { border-color: #34495e; margin: 10px 0; }
.main { flex: 1; display: flex; flex-direction: column; }
.content { flex: 1; padding: 25px; background: #f4f6f9; }
.footer { background: #eee; padding: 12px; text-align: center; font-size: 13px; }
h3 { margin-bottom: 10px; color: #2c3e50; }
table { width: 100%; border-collapse: collapse; background: white; }
th, td { padding: 10px; border: 1px solid #ddd; text-align: left; }
th { background: #2c3e50; color: white; }
tr:hover { background: #f0f0f0; }
.btn { padding: 6px 12px; border-radius: 4px; text-decoration: none; font-size: 13px; }
.btn-primary { background: #3498db; color: white; }
.btn-warning { background: #f39c12; color: white; }
.btn-danger { background: #e74c3c; color: white; }
.btn-success { background: #1abc9c; color: white; }
</style>
</head>
<body>
