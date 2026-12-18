<?php

function tahunAjaranTagihan(DateTimeImmutable $tanggal): string
{
    $tahun = (int) $tanggal->format('Y');
    $bulan = (int) $tanggal->format('n');
    $tahunMulai = $bulan >= 7 ? $tahun : $tahun - 1;

    return $tahunMulai . '/' . ($tahunMulai + 1);
}

function buatTagihanBulanan(mysqli $koneksi, DateTimeImmutable $tanggal, ?int $idSiswa = null): array
{
    $bulan = (int) $tanggal->format('n');
    $tahun = (int) $tanggal->format('Y');
    $tahunAjaran = tahunAjaranTagihan($tanggal);
    $jatuhTempo = $tanggal->setDate($tahun, $bulan, 10)->format('Y-m-d');
    $filterSiswa = $idSiswa === null ? '' : ' AND s.id_siswa = ?';
    $parameterTarif = [$tahunAjaran];

    if ($idSiswa !== null) {
        $parameterTarif[] = $idSiswa;
    }

    $tarifKurang = mysqli_execute_query(
        $koneksi,
        "SELECT DISTINCT s.tingkatan
         FROM t_siswa AS s
         LEFT JOIN t_tarif_spp AS t
           ON t.tingkatan = s.tingkatan
          AND t.tahun_ajaran = ?
         WHERE t.id_tarif IS NULL{$filterSiswa}",
        $parameterTarif
    );
    $tingkatanTanpaTarif = [];
    while ($baris = mysqli_fetch_assoc($tarifKurang)) {
        $tingkatanTanpaTarif[] = $baris['tingkatan'];
    }

    if ($tingkatanTanpaTarif) {
        throw new RuntimeException(
            'Tarif tahun ajaran ' . $tahunAjaran . ' belum tersedia untuk tingkatan: '
            . implode(', ', $tingkatanTanpaTarif) . '.'
        );
    }

    $parameterTagihan = [$bulan, $tahun, $jatuhTempo, $tahunAjaran];
    if ($idSiswa !== null) {
        $parameterTagihan[] = $idSiswa;
    }

    mysqli_execute_query(
        $koneksi,
        "INSERT INTO t_tagihan
            (id_siswa, id_tarif, bulan, tahun, jatuh_tempo, status, nominal)
         SELECT s.id_siswa, t.id_tarif, ?, ?, ?, 'Belum dibayar', t.nominal
         FROM t_siswa AS s
         INNER JOIN t_tarif_spp AS t
           ON t.tingkatan = s.tingkatan
          AND t.tahun_ajaran = ?
         WHERE 1 = 1{$filterSiswa}
         ON DUPLICATE KEY UPDATE id_tagihan = id_tagihan",
        $parameterTagihan
    );

    return [
        'bulan' => $bulan,
        'tahun' => $tahun,
        'tahun_ajaran' => $tahunAjaran,
        'jatuh_tempo' => $jatuhTempo,
        'tagihan_baru' => max(0, mysqli_affected_rows($koneksi)),
    ];
}
