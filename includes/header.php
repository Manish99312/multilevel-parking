<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Parking System</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

<style>

body{
    margin:0;
    background:#f4f6f9;
}

/* Sidebar */

.sidebar{

 width: 260px;
            height: 100vh;
            position: fixed;
            background: #0d6efd;
            color: white;

            overflow-y: auto;
            overflow-x: hidden;
}

.sidebar h3{

    color:white;
    text-align:center;
    padding:20px;
    border-bottom:1px solid rgba(255,255,255,.2);

}

.sidebar a{

    display:block;
    color:white;
    text-decoration:none;
    padding:15px 20px;
    transition:.3s;

}

.sidebar a:hover{

    background:white;
    color:#0d6efd;

}

/* Content */

.content{

    margin-left:260px;
    padding:25px;

}

.card{

    border:none;
    border-radius:15px;
    box-shadow:0 2px 10px rgba(0,0,0,.1);

}

.table th{

    background:#0d6efd;
    color:white;

}

</style>

</head>

<body>