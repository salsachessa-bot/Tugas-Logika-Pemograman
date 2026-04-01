<?php
echo "1. Satu kondisi positif<br>";
$Kondisi_tanaman = "layu";
if ($Kondisi_tanaman == "layu") {
    echo $Kondisi_tanaman." = Tanaman akan disiram air<br>";
}
echo "2. Satu kondisi negatif<br>";
$Kondisi_tanah = "kering";
if ($Kondisi_tanah!="lembab") {
    echo $Kondisi_tanah." = Tanaman perlu disiram<br>";
}
echo "3. Dua kondisi<br>";
$Kondisi_tanaman = "subur";
if ($Kondisi_tanaman == "kering") {
    echo $Kondisi_tanaman." = Tanaman akan disiram<br>";
} else {
    echo $Kondisi_tanaman." = tanaman akan dibiarkan seperti biasa<br>";
}
echo "4. Lebih dari 2 kondisi<br>";
$Kondisi_tanaman = "mulai layu";
if ($Kondisi_tanaman == "sangat kering") {
    echo $Kondisi_tanaman." = Tanaman harus disiram banyak air<br>";
} elseif ($Kondisi_tanaman == "kering") {
    echo $Kondisi_tanaman." = Tanaman disiram secukupnya<br>";
} elseif ($Kondisi_tanaman == "mulai layu") {
    echo $Kondisi_tanaman." = Tanaman dipindahkan ke tempat teduh dan disiram<br>";
} elseif ($Kondisi_tanaman == "Terkena hama") {
    echo $Kondisi_tanaman." = Tanaman diberi pestisida<br>";
} elseif ($Kondisi_tanaman == "tumbuh subur") {
    echo $Kondisi_tanaman." = Tanaman diberi pupuk tambahan<br>";
} else {
    echo $Kondisi_tanaman." = Tanaman perlu diperiksa terlebih dahulu<br>";
}
echo "5. Pengkondisian bersarang<br>";
$jenis_tanaman = "tanaman sayur";
$kondisi_tanah = "kering";
if ($jenis_tanaman == "hias") {
    if ($Kondisi_tanah == "kering") {
        echo "$jenis_tanaman & $kondisi_tanah = Tanaman disiram air<br>";
    } elseif ($kegiatan == "lembab") {
        echo "$jenis_tanaman & $Kondisi_tanah tanaman tidak perlu disiram<br>";
    } elseif ($kegiatan == "tanah terlalu basah") {
        echo "$jenis_tanaman & $kondis_tanah penyiraman dihentikan sementara<br>";
    }
} elseif ($jenis_tanaman == "tanaman sayur") {
        if ($kondisi_tanah == "kering") {
        echo "$jenis_tanaman & $kondisi_tanah = tanaman disiram dan diberi pupuk<br>";
    } elseif ($kondisi_tanah== "lembab") {
        echo "$jenis_tanaman & $kondisi_tanah = Tanaman cukup dirawat<br>";
    } elseif ($kondisi_tanah == "terlalu basah") {
        echo "$jenis_tanaman & $kondis_tanah = Tanah perlu dikeringkan";
    }
} else {
    echo "$jenis_tanaman & $jenis_tanah jenis tanaman tidak dikenali tidak dikenali<br>";
}
echo "6. Menggunakan syarat DAN<br>";
$kondisi_cuaca = "cerah";
$kegiatan_berkebun = "menyiram tanaman";
if ($kondisi_cuaca == "cerah" && $kegiatan_berkebun == "menyiram tanaman") {
    echo "$kondisi_cuaca & $kegiatan_berkebun = Tanaman disiram dipagi hari<br>";
}
elseif ($kondisi_cuaca == "panas" && $kegiatan_berkebun == "menanam") {
    echo "$kondisi_cuaca & $kegiatan_berkebun = menanam dilakukan di tempat teduh<br>";
}
elseif ($kondisi_cuaca == "hujan" && $kegiatan_berkebun == "menyiram tanaman") {
    echo "$kondisi_cuaca & $kegiatan_berkebun = tanaman tidak perlu disiram<br>";
} else {
    echo "$kondisi_cuaca & $kegiatan_berkebun = kegiatan berkebun disesuaikan dengan kondisi yang ada<br>";
}
echo "7. Menggunakan syarat ATAU<br>";
$tempat = "kamar";
if ($tempat == "kebun" || $tempat == "halaman rumah") {
    echo "tanaman dapat disiram dan dirawat<br>";
}
elseif ($tempat == "didalam rumah" || $tempat == "ruang tamu") {
    echo "tanaman cukup diletakkan di tempat yang terkena cahaya<br>";
}
else {
    echo $tempat." = perawatan disesuaikan<br>";
}

?>