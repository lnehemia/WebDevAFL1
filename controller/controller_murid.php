<?php
include_once("../db.php");
include_once("../model/model_murid.php");

function insertMurid($conn, $data) {
    $murid = new model_murid();
    $murid->nama    = $data['nama'];
    $murid->nisn    = $data['nisn'];
    $murid->alamat  = $data['alamat'];
    $murid->telepon = $data['telepon'];
    $murid->email   = $data['email'];
    $murid->guru_id = isset($data['guru_id']) ? $data['guru_id'] : 'NULL';

    $sql = "INSERT INTO murid (nama, nisn, alamat, telepon, email, guru_id) 
            VALUES ('$murid->nama','$murid->nisn','$murid->alamat','$murid->telepon','$murid->email',".($murid->guru_id === 'NULL' ? "NULL" : $murid->guru_id).")";
    return $conn->query($sql);
}

function updateMurid($conn, $data) {
    $murid = getMuridById($conn, $data['id']);
    $murid['nama']    = $data['nama'];
    $murid['nisn']    = $data['nisn'];
    $murid['alamat']  = $data['alamat'];
    $murid['telepon'] = $data['telepon'];
    $murid['email']   = $data['email'];
    $murid['guru_id'] = isset($data['guru_id']) ? $data['guru_id'] : 'NULL';

    $sql = "UPDATE murid SET 
                nama='{$murid['nama']}',
                nisn='{$murid['nisn']}',
                alamat='{$murid['alamat']}',
                telepon='{$murid['telepon']}',
                email='{$murid['email']}',
                guru_id=".($murid['guru_id'] === 'NULL' ? "NULL" : $murid['guru_id'])."
            WHERE id={$murid['id']}";
    return $conn->query($sql);
}

function deleteMurid($conn, $id){
    return $conn->query("DELETE FROM murid WHERE id=$id");
}

function getAllMurid($conn) {
    return $conn->query("SELECT * FROM murid");
}

function getMuridById($conn, $id) {
    $result = $conn->query("SELECT * FROM murid WHERE id=$id");
    return $result->fetch_assoc();
}

// Fungsi Relasi Guru-Murid
function getAllRelasi($conn) {
    $sql = "SELECT m.id as murid_id, m.nama as murid_nama, g.id as guru_id, g.nama as guru_nama  
            FROM murid m  
            JOIN guru g ON m.guru_id = g.id";
    return $conn->query($sql);
}

function getAllGuru($conn) {
    return $conn->query("SELECT * FROM guru");
}

function getMuridNoGuru($conn) {
    return $conn->query("SELECT * FROM murid WHERE guru_id IS NULL");
}

function tambahRelasi($conn, $murid_id, $guru_id) {
    return $conn->query("UPDATE murid SET guru_id=$guru_id WHERE id=$murid_id AND guru_id IS NULL");
}

function updateRelasi($conn, $murid_id, $guru_id) {
    return $conn->query("UPDATE murid SET guru_id=$guru_id WHERE id=$murid_id AND guru_id IS NOT NULL");
}

function deleteRelasi($conn, $murid_id) {
    return $conn->query("UPDATE murid SET guru_id=NULL WHERE id=$murid_id");
}

// Handler CRUD Murid
if (isset($_POST['tambah_murid'])) {
    insertMurid($conn, $_POST);
    header("Location: ../view/view_murid.php");
    exit();
}

if (isset($_POST['update_murid'])) {
    updateMurid($conn, $_POST);
    header("Location: ../view/view_murid.php");
    exit();
}

if (isset($_GET['hapus'])) {
    deleteMurid($conn, $_GET['hapus']);
    header("Location: ../view/view_murid.php");
    exit();
}

// Handler Relasi Guru-Murid
if (isset($_POST['tambah_relasi'])) {
    tambahRelasi($conn, $_POST['murid_id'], $_POST['guru_id']);
    header("Location: ../view/view_relasi.php");
    exit();
}

if (isset($_POST['update_relasi'])) {
    updateRelasi($conn, $_POST['murid_id'], $_POST['guru_id']);
    header("Location: ../view/view_relasi.php");
    exit();
}

if (isset($_GET['hapus_relasi'])) {
    deleteRelasi($conn, $_GET['hapus_relasi']);
    header("Location: ../view/view_relasi.php");
    exit();
}
?>