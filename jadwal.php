<?php
$dataFile = "dataMahasiswa.json";
if (!file_exists($dataFile)) {
  file_put_contents($dataFile, json_encode(["jadwal" => [], "tugas" => []]));
}
$data = json_decode(file_get_contents($dataFile), true);

if (!is_array($data)) {
  $data = ["jadwal" => [], "tugas" => []];
}

if (!isset($data["jadwal"])) $data["jadwal"] = [];
if (!isset($data["tugas"])) $data["tugas"] = [];

function hitungSKS($jadwal) {
  $total = 0;
  foreach ($jadwal as $j) {
    $total += $j["sks"];
  }
  return $total;
}

function urutkanTugas(&$tugas){
  usort($tugas, function($a, $b){
    return strtotime($a["deadline"]) - strtotime($b["deadline"]);
  });
}
urutkanTugas($data["tugas"]);

$hariIni = strftime("%A");
$hariIniID = [
  "Monday"=>"Senin","Tuesday"=>"Selasa","Wednesday"=>"Rabu",
  "Thursday"=>"Kamis","Friday"=>"Jumat","Saturday"=>"Sabtu","Sunday"=>"Minggu"
][$hariIni];
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Jadwal Kuliah</title>
  <link rel="stylesheet" href="styless.css">
</head>
<body>
  <h1>Jadwal Kuliah dan Tugas</h1>

  <div class="card-jadwal">
  <h3>Tambah Jadwal Kuliah</h3>
  <form action="function.php" method="post">
    <input type="hidden" name="aksi" value="tambahJadwal">
    <input type="text" name="matkul" placeholder="Mata Kuliah" required><br>
    <input type="text" name="hari" placeholder= "Hari" required><br>
    <input type="time" name="jam" required><br>
    <input type="text" name="ruangan" placeholder="Ruangan"><br>
    <input type="text" name="dosen" placeholder="Nama dosen"><br>
    <input type="number" name="sks" placeholder="Jumlah sks" required><br>
    <button type="submit">Tambah Jadwal Kuliah</button>
  </form>
  </div>  

  <div class="card-tugas">
  <h3>Tambah Tugas</h3>
  <form action="function.php" method="post">
    <input type="hidden" name="aksi" value="tambahTugas">
    <input type="text" name="nama" placeholder="Judul Tugas" required><br>
    <input type="date" name="deadline" required><br>
    <button type="submit">Tambah Tugas</button>
  </form>
  </div>

  <div class="dashboard">
  <h3 style="text-align: center">Jadwal Hari ini (<?= $hariIniID ?>)</h3>
    <h4>Jadwal =</h4>
    <ul>
      <?php foreach ($data["jadwal"] as $j): ?>
        <?php if (strtolower($j["hari"])== strtolower($hariIniID)): ?>
          <li><?= $j["matkul"]?> - <?= $j["jam"] ?> @<?= $j["ruangan"] ?></li> 
        <?php endif; ?>
      <?php endforeach; ?>
    </ul>

  <h3>Tugas Belum Selesai =</h3>
  <ul>
    <?php foreach ($data["tugas"] as $i => $t): ?>
      <?php if (!$t["selesai"]): ?>
        <?php
        $diff = (strtotime($t["deadline"]) - time())/(60*60*24);
        $alert = ($diff <= 2) ? "<span class='alert'>(Deadline segera!)</span>"  : "";
        ?>
        <li>
          <?= $t["nama"] ?> - <?= $t["deadline"] ?> <?= $alert ?>
          [<a href="function.php?aksi=toggle&id=<?= $i ?>">Selesai</a>]
        </li>
        <?php endif; ?>
      <?php endforeach; ?>
  </ul>

  <b>Total sks =</b> <?= hitungSKS($data["jadwal"]); ?>
  </div>

  <div class="semua-jadwal">
    <h3>Daftar Semua Jadwal</h3>
    <ul>
      <?php foreach ($data["jadwal"] as $j): ?>
        <li><?= $j["matkul"] ?> - <?= $j["hari"] ?> <?= $j["jam"] ?> (<?= $j["sks"] ?> SKS ) <?= $j["dosen"] ?></li>
        <?php endforeach; ?>
    </ul>
  </div>

  <div class="semua-tugas">
    <h3>Daftar Semua Tugas</h3>
    <ul>
      <?php foreach ($data["tugas"] as $i => $t): ?>
        <li class="<?= $t["selesai"] ? "done" : "" ?>">
          <?= $t["nama"] ?> - <?= $t["deadline"] ?>
          [<a href="function.php?aksi=toggle&id=<?= $i ?>">Selesai</a>]
        </li>
        <?php endforeach; ?>
    </ul>
  </div>

</body>
</html>