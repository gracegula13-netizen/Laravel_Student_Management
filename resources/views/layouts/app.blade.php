<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Management System </title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<style>
    body {
    background: linear-gradient(135deg, #d7ecd7, #a5d6a7);
    min-height: 100vh;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}


.main-container {
    max-width: 1100px;
    margin: 40px auto;
    background: #eef7f0; 
    border-radius: 20px;
    box-shadow: 0 12px 35px rgba(0, 80, 0, 0.25);
    padding: 35px;
    border: 1px solid #c8e6c9;
}


.theme-header {
    background: linear-gradient(90deg, #1b5e20, #2e7d32);
    color: white;
    padding: 25px;
    border-radius: 18px;
    text-align: center;
    margin-bottom: 30px;
    box-shadow: 0 6px 15px rgba(46, 125, 50, 0.25);
}


.card {
    background: #ffffff; /* keeps form bright */
    border-radius: 18px;
    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.1);
}


.card-header {
    background: #43a047;
    color: white;
    font-weight: 600;
    border-radius: 18px 18px 0 0 !important;
}


.btn-clover {
    background: linear-gradient(90deg, #2e7d32, #43a047);
    color: white;
    border: none;
    border-radius: 10px;
    padding: 10px 18px;
    font-weight: 600;
    box-shadow: 0 4px 10px rgba(46, 125, 50, 0.3);
}

.btn-clover:hover {
    background: linear-gradient(90deg, #1b5e20, #2e7d32);
}

.btn-outline-clover {
    border: 2px solid #2e7d32;
    color: #2e7d32;
    border-radius: 10px;
    font-weight: 600;
}

.btn-outline-clover:hover {
    background: #2e7d32;
    color: white;
}


.table {
    background: #ffffff;
    border-radius: 12px;
    overflow: hidden;
}

.table thead {
    background-color: #2e7d32;
    color: white;
}


.form-control {
    background: #ffffff;
    border-radius: 10px;
    border: 1px solid #a5d6a7;
    padding: 10px 12px;
}

.form-control:focus {
    border-color: #2e7d32;
    box-shadow: 0 0 0 0.2rem rgba(46, 125, 50, 0.25);
}


label {
    font-weight: 600;
    color: #1b5e20;
}


.alert-success {
    border-radius: 12px;
}


.page-title {
    color: #1b5e20;
    font-weight: 700;
}


.clover-badge {
    display: inline-block;
    background: #dcedc8;
    color: #2e7d32;
    padding: 6px 12px;
    border-radius: 999px;
    font-size: 13px;
    font-weight: 600;
}

.btn-sm i {
    font-size: 14px;
    vertical-align: middle;
}
</style>
</head>
<body>
    <div class="container">
        <div class="main-container">
            <div class="theme-header">
                <h1>🍀 Student Management System</h1>
                <p>Laravel CRUD Application</p>
            </div>

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

               @yield('content')
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>