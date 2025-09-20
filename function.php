<?php
$dataFile = "dataMahasiswa.json";
$data = json_decode(file_get_contents($dataFile), true);

$aksi = $_REQUEST["aksi"] ?? "";

if ($aksi == "tambahJadwal") {
  $data["jadwal"][] = [
    "matkul" => $_POST["matkul"],
    "hari" => $_POST["hari"],
    "jam" => $_POST["jam"],
    "ruangan" => $_POST["ruangan"],
    "dosen" => $_POST["dosen"],
    "sks" => (int)$_POST["sks"]
  ];
}
elseif ($aksi == "tambahTugas") {
  $data["tugas"][] = [
    "nama" => $_POST["nama"],
    "deadline" => $_POST["deadline"],
    "selesai" => false
  ];
}
elseif ($aksi == "toggle") {
  $id = (int)$_GET["id"];
  $data["tugas"][$id]["selesai"] = !$data["tugas"][$id]["selesai"];
}

file_put_contents($dataFile, json_encode($data, JSON_PRETTY_PRINT));
header("Location: jadwal.php");

?>