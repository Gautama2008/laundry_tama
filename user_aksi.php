<?php 
session_start();
if(!isset($_SESSION['role'])){
    header("Location: index.php?pesan=belum_login");
    exit();
}
if($_SESSION['role'] != 'admin'){
    header("Location: dashboard.php");
    exit();
}
include 'koneksi.php';

$aksi = $_GET['aksi'];

if($aksi == 'tambah'){
    $nama = $_POST['nama'];
    $username = $_POST['username'];
    $password = md5($_POST['password']);
    $role = $_POST['role'];
    $id_outlet = $_POST['id_outlet'];

    mysqli_query($conn, "INSERT INTO tb_user (nama, username, password, id_outlet, role) VALUES ('$nama', '$username', '$password', '$id_outlet', '$role')");
    header("location:user.php");
}
elseif($aksi == 'hapus'){
    $id = $_GET['id'];
    mysqli_query($conn, "DELETE FROM tb_user WHERE id='$id'");
    header("location:user.php");
}
elseif($aksi == 'edit'){
    $id = $_POST['id'];
    $nama = $_POST['nama'];
    $username = $_POST['username'];
    $role = $_POST['role'];
    $id_outlet = $_POST['id_outlet'];
    
    if($_POST['password'] == ""){
        mysqli_query($conn, "UPDATE tb_user SET nama='$nama', username='$username', role='$role', id_outlet='$id_outlet' WHERE id='$id'");
    }else{
        $password = md5($_POST['password']);
        mysqli_query($conn, "UPDATE tb_user SET nama='$nama', username='$username', password='$password', role='$role', id_outlet='$id_outlet' WHERE id='$id'");
    }
    header("location:user.php");
}
?>
