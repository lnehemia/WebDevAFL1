<?php 
include_once("../db.php");
include_once("../model/model_guru.php");

function insertGuru($conn, $data) {
    $guru = new model_guru();
    $guru->nama = $data['nama'];
    $guru->nuptk = $data['nuptk'];
    $guru->alamat = $data['alamat'];
    $guru->telepon = $data['telepon'];
    $guru->email = $data['email'];

    $sql = "INSERT INTO guru (nama, nuptk, alamat, telepon, email) 
            VALUES ('$guru->nama','$guru->nuptk','$guru->alamat','$guru->telepon','$guru->email')";
    return $conn->query($sql);
}

function updateGuru($conn, $data) {
    $guru = getGuruById($conn, $data['id']);
    $guru['nama']    = $data['nama'];
    $guru['nuptk']   = $data['nuptk'];
    $guru['alamat']  = $data['alamat'];
    $guru['telepon'] = $data['telepon'];
    $guru['email']   = $data['email'];

    $sql = "UPDATE guru SET 
                nama='{$guru['nama']}', 
                nuptk='{$guru['nuptk']}', 
                alamat='{$guru['alamat']}', 
                telepon='{$guru['telepon']}', 
                email='{$guru['email']}'
            WHERE id={$guru['id']}";
    return $conn->query($sql);
}

function deleteGuru($conn, $id){
    return $conn->query("DELETE FROM guru WHERE id=$id");
}

function getAllGuru($conn) {
    return $conn->query("SELECT * FROM guru");
}

function getGuruById($conn, $id) {
    $result = $conn->query("SELECT * FROM guru WHERE id=$id");
    return $result->fetch_assoc();
}

if (isset($_POST['tambah_guru'])) {
    insertGuru($conn, $_POST);
    header("Location: ../view/view_guru.php");
    exit();
}

if (isset($_POST['update_guru'])) {
    updateGuru($conn, $_POST);
    header("Location: ../view/view_guru.php");
    exit();
}

if (isset($_GET['hapus'])) {
    deleteGuru($conn, $_GET['hapus']);
    header("Location: ../view/view_guru.php");
    exit();
}
?>