<?php 
function redirectOrDisplay404() {
   if (strcasecmp($_SESSION['jabatan'], 'User') == 0) {
    header("HTTP/1.0 404 Not Found");
    header("Location: http://localhost/SIBAPER/instansi/index.php"); // Ganti dengan alamat yang sesuai
    exit();
    
}else if (strcasecmp($_SESSION['jabatan'], 'Admin') == 0) {
    header("HTTP/1.0 404 Not Found");
    header("Location: http://localhost/SIBAPER/bendahara/index.php"); // Ganti dengan alamat yang sesuai
    exit();
    
}else {
    header("HTTP/1.0 404 Not Found");
    header("Location: http://localhost/SIBAPER/index.php"); // Ganti dengan alamat yang sesuai
    exit();
    
}
}

if(isset($_GET['go_home']))
{
    redirectOrDisplay404();
}


?>


<!DOCTYPE html>
<html lang="en">


<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>404 Error Page</title>
    <link href="assets/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="d-flex align-items-center justify-content-center vh-100">
        <div class="text-center">
            <h1 class="display-1 fw-bold">404</h1>
            <p class="fs-3"> <span class="text-danger">Opps!</span> Page not found.</p>
            <p class="lead">
                The page you’re looking for doesn’t exist.
            </p>
            <a href="?go_home" class="btn btn-primary">Go Home</a>
        </div>
    </div>

    <script src="assets/plugins/datatables/dataTables.bootstrap.min.js"></script>
</body>

</html>

<?php 

?>