<?php
// Dataset training (disederhanakan contoh)
$data = [
    ['lantai8' => 'ya', 'wc' => 'tidak', 'listrik' => 'tidak', 'pendapatan' => '<600rb', 'status' => 'layak'],
    ['lantai8' => 'tidak', 'wc' => 'ada', 'listrik' => 'ya', 'pendapatan' => '>2jt', 'status' => 'tidak'],
    ['lantai8' => 'ya', 'wc' => 'tidak', 'listrik' => 'tidak', 'pendapatan' => '<600rb', 'status' => 'layak'],
    ['lantai8' => 'tidak', 'wc' => 'ada', 'listrik' => 'ya', 'pendapatan' => '1-2jt', 'status' => 'tidak'],
    ['lantai8' => 'ya', 'wc' => 'tidak', 'listrik' => 'tidak', 'pendapatan' => '<600rb', 'status' => 'layak'],
];

// Hitung prior probability
$count = array_count_values(array_column($data, 'status'));
$total = count($data);
$prior = [];
foreach ($count as $status => $c) {
    $prior[$status] = $c / $total;
}

// Fungsi likelihood
function likelihood($data, $atribut, $nilai, $status) {
    $subset = array_filter($data, fn($d) => $d['status'] === $status);
    $count = count($subset);
    if ($count == 0) return 0;
    $match = count(array_filter($subset, fn($d) => $d[$atribut] === $nilai));
    return $match / $count;
}

// Data uji sesuai 14 kriteria (disederhanakan 4 kriteria)
$uji = ['lantai8' => 'ya', 'wc' => 'tidak', 'listrik' => 'tidak', 'pendapatan' => '<600rb'];

// Hitung posterior
$hasil = [];
foreach ($prior as $status => $p) {
    $prob = $p;
    foreach ($uji as $atribut => $nilai) {
        $prob *= likelihood($data, $atribut, $nilai, $status);
    }
    $hasil[$status] = $prob;
}

// Tentukan hasil klasifikasi
$klasifikasi = array_keys($hasil, max($hasil))[0];
echo "Hasil klasifikasi: " . strtoupper($klasifikasi);
?>