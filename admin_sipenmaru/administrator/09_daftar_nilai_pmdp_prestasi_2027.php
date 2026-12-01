<?php 
    include"01_nav.php";
    error_reporting(0);

    function hitungRataSemester($nilai)
    {
        $mataPelajaran = array(
            'agama',
            'kewarganegaraan',
            'bahasa_indonesia',
            'bahasa_inggris',
            'matematika',
            'fisika',
            'biologi',
            'kimia',
            'sejarah',
            'geografi',
            'ekonomi',
            'sosiologi',
            'senibudaya',
            'pend_jasmani',
            'teknologi_informasi',
            'keterampilan',
            'mulok'
        );
        $totalPeng = 0;
        $countPeng = 0;

        foreach ($mataPelajaran as $mata) {
            $nilaiPeng = $nilai['peng_' . $mata];
            $totalPeng += $nilaiPeng;

            if (!empty($nilaiPeng)) {
                $countPeng++;
            }
        }

        $rataPeng = number_format($totalPeng / $countPeng, 1, '.', '');
        return $rataPeng;
    }

    function hitungRataNilai($nilai)
    {
        $jumlah = 0;
        $jumlahNilai = 0;

        foreach ($nilai as $angka) {
            if ($angka !== null && $angka !== '' && is_numeric($angka)) {
                $jumlah += $angka;
                $jumlahNilai++;
            }
        }

        return $jumlahNilai > 0 ? $jumlah / $jumlahNilai : 0;
    }

    function hitungSkorPrestasiExcel($kon, $username)
    {
        $skorAkademik = array(
            'Juara Umum' => 40,
            'Juara 1' => 30,
            'Juara 2' => 20,
            'Juara 3' => 10
        );
        $skorNonAkademik = array(
            1 => 35,
            2 => 20,
            3 => 17.5,
            4 => 12.5,
            5 => 10,
            7 => 5
        );
        $nilaiAkademik = 0;
        $nilaiNonAkademik = 0;
        $nilaiBahasaTahfiz = 0;

        $query = mysqli_query(
            $kon,
            "SELECT jenis_prestasi, tingkat, ket, bahasa, juz FROM tb_prestasi WHERE username='$username'"
        );

        while ($prestasi = mysqli_fetch_assoc($query)) {
            $jenis = $prestasi['jenis_prestasi'];

            if ($jenis === 'Prestasi Akademik (Juara Kelas)') {
                $nilaiAkademik += isset($skorAkademik[$prestasi['ket']]) ? $skorAkademik[$prestasi['ket']] : 0;
            } elseif ($jenis === 'Prestasi Non Akademik') {
                $tingkat = (int) $prestasi['tingkat'];
                $nilaiNonAkademik += isset($skorNonAkademik[$tingkat]) ? $skorNonAkademik[$tingkat] : 0;
            } elseif ($jenis === 'Kemampuan Berbahasa Asing') {
                $bahasa = $prestasi['bahasa'];
                $level = strtoupper(trim((string) $prestasi['ket']));

                if ($bahasa === 'Inggris') {
                    $toefl = (int) $level;
                    if ($toefl > 500) {
                        $nilaiBahasaTahfiz += 50;
                    } elseif ($toefl >= 451) {
                        $nilaiBahasaTahfiz += 30;
                    } elseif ($toefl >= 400) {
                        $nilaiBahasaTahfiz += 20;
                    }
                } elseif ($bahasa === 'Jerman') {
                    if ($level === 'C1' || $level === 'C2') {
                        $nilaiBahasaTahfiz += 50;
                    } elseif ($level === 'B1' || $level === 'B2') {
                        $nilaiBahasaTahfiz += 30;
                    } elseif ($level === 'A1' || $level === 'A2') {
                        $nilaiBahasaTahfiz += 20;
                    }
                } elseif ($bahasa === 'Jepang') {
                    if ($level === 'N1') {
                        $nilaiBahasaTahfiz += 50;
                    } elseif ($level === 'N3' || $level === 'N2') {
                        $nilaiBahasaTahfiz += 30;
                    } elseif ($level === 'N5' || $level === 'N4') {
                        $nilaiBahasaTahfiz += 20;
                    }
                }
            } elseif ($jenis === 'Tahfiz') {
                $juz = trim((string) $prestasi['juz']);
                if ($juz === '>5 Juz') {
                    $nilaiBahasaTahfiz += 50;
                } elseif ($juz === '5 Juz') {
                    $nilaiBahasaTahfiz += 30;
                } elseif ($juz === '1-3 Juz') {
                    $nilaiBahasaTahfiz += 20;
                }
            }
        }

        return array(
            'akademik' => $nilaiAkademik,
            'non_akademik' => $nilaiNonAkademik,
            'bahasa_tahfiz' => $nilaiBahasaTahfiz
        );
    }
?>

<aside class="right-side">
    <section class="content-header">
        <div class="container-fluid" style="margin:10px; overflow:auto;">
            <table style="width:100%;">
                <tr class="info">
                    <td align="left" colspan="6"><b>
                            <h4>Daftar Calon Mahasiswa Baru Jalur PMDP
                        </b></h4>
                    </td>

                </tr>
                <tr>
                    <td width="20%"><label>Pencarian Berdasarkan</label></td>
                    <form method="post" action="" enctype="multipart/form-data">
                        <td width="25%">
                            <select name="cariid" class="form-control">
                                <option value="username">ID </option>
                                <option value="nama_lengkap">Nama Lengkap</option>
                                <option value="status">Status</option>
                                <option value="pilihan_prodi">Prodi</option>
                                <option value="no_hp">No HP</option>
                            </select>
                        </td>
                        <td width="15%"></td>
                        <td>
                            <div class="form-group input-group" style="margin-top:15px;">
                                <span class="input-group-btn">
                                    <input type="text" name="cari" placeholder="Input ID/Scanner Barcode"
                                        class="form-control">
                                    <button class="btn btn-default" type="submit" name="submit"><i
                                            class="fa fa-search"></i></button>
                                </span>
                            </div>
                        </td>
                        <td width="5%">
                        </td>
                    </form>

                    <td>
                        <a href="09_daftar_nilai_pmdp.php" class="btn btn-primary">ALL</a>
                    </td>
                </tr>
                <tr>
                    <td><a class="btn btn-info"> Jumlah PMDP: <?php
                                                                    require_once("../config/koneksi.php");
                                                                    $query = mysqli_query ($kon,"SELECT * from tb_formulir3 where status='Sudah Membayar' ");
                                                                    $jumlah = mysqli_num_rows ($query); ?>
                            <?php echo $jumlah; ?> </a></td>
                </tr>
                <tr>
                    <td>&nbsp;</td>
                </tr>
                <tr>
                    <td>
                        <?php
                    if(isset($_POST['submit']))
                    {
                        $cariid = $_POST['cariid'];
                        $cari = $_POST['cari'];
                    ?>
                        <a class="btn btn-info"
                            href="09_cetak_excel_calon_mahasiswa_pmdp.php?cariid=<?php echo $cariid; ?>&cari=<?php echo $cari; ?>">Cetak
                            Excel</a>
                        <?php
                    }
                    elseif(!empty($_GET['username']))
                    {
                    ?>
                        <a class="btn btn-info"
                            href="09_cetak_excel_calon_mahasiswa_pmdp.php?username=<?php echo $_GET['username']; ?>">Cetak
                            Excel</a>
                        <?php
                    }
                    else
                    {
                    ?>
                        <a class="btn btn-info" href="09_cetak_excel_calon_mahasiswa_pmdp.php">Cetak Excel</a>
                        <?php
                    }
                    ?>
                    </td>
                </tr>
                <tr>
                    <td>&nbsp;</td>
                </tr>
            </table>
            <div class="table-responsive">
                <table style="width:100%;" class="table table-bordered table-responsive">
                    <tr class="info">
                        <th>No.</th>
                        <th>ID </th>
                        <th>Nama</th>
                        <th>Prodi</th>
                        <th>I</th>
                        <th>II</th>
                        <th>III</th>
                        <th>IV</th>
                        <th>V</th>
                        <th>Jumlah</th>
                        <th>Skor Rerata Pengetahuan</th>
                        <th bgcolor="orange">Bobot Rapor 15%</th>
                        <th>Rerata Matematika</th>
                        <th bgcolor="orange">Bobot Matematika 10%</th>
                        <th>Rerata B.Indonesia</th>
                        <th bgcolor="orange">Bobot B.Indonesia 10%</th>
                        <th>Rerata B.Inggris</th>
                        <th bgcolor="orange">Bobot B.Inggris 10%</th>
                        <th>Skor Akreditasi</th>
                        <th bgcolor="orange">Bobot Akreditasi 10%</th>
                        <th>Skor Prestasi Akademik (Juara Kelas)</th>
                        <th bgcolor="orange">Bobot Prestasi Akademik 10%</th>
                        <th>Skor Prestasi Non Akademik</th>
                        <th bgcolor="orange">Bobot Prestasi Non Akademik 25%</th>
                        <th>Skor Bahasa Asing &amp; Tahfiz</th>
                        <th bgcolor="orange">Bobot Bahasa Asing &amp; Tahfiz 10%</th>
                        <th bgcolor="green">Bobot Akhir</th>
                        <th bgcolor="green">Skor Akhir</th>
                    </tr>
                    <?php 
           
                if(isset($_POST['submit'])){
                    $cariid = $_POST['cariid'];
                    $cari = $_POST['cari'];
                    $query=mysqli_query($kon,"select * from tb_formulir3 where status='Sudah Membayar' and $cariid = '$cari' or $cariid = '0' "); 
                    $i = $posisi+1;      
                while($a=mysqli_fetch_array($query)){
                    $satu   = mysqli_fetch_array(mysqli_query($kon,"select * from tb_nilai where username='$a[username]' AND semester = '1'"));
                    $dua    = mysqli_fetch_array(mysqli_query($kon,"select * from tb_nilai where username='$a[username]' AND semester = '2'"));
                    $tiga   = mysqli_fetch_array(mysqli_query($kon,"select * from tb_nilai where username='$a[username]' AND semester = '3'"));
                    $empat  = mysqli_fetch_array(mysqli_query($kon,"select * from tb_nilai where username='$a[username]' AND semester = '4'"));
                    $lima   = mysqli_fetch_array(mysqli_query($kon,"select * from tb_nilai where username='$a[username]' AND semester = '5'"));
                    $enam   = mysqli_fetch_array(mysqli_query($kon,"select * from tb_nilai where username='$a[username]' AND semester = '6'"));
                    
                    $totalrata1 = hitungRataSemester($satu);
                    $totalrata2 = hitungRataSemester($dua);
                    $totalrata3 = hitungRataSemester($tiga);
                    $totalrata4 = hitungRataSemester($empat);
                    $totalrata5 = hitungRataSemester($lima);
                    $jumlah = $totalrata1 + $totalrata2 + $totalrata3 + $totalrata4 + $totalrata5;
                    $rerata = hitungRataNilai(array($totalrata1, $totalrata2, $totalrata3, $totalrata4, $totalrata5));

                    //bobot nilai rata2 : 15%
                    $reratabobot=15/100 * min(100, $rerata);


            echo"
                <tr>
                    <td>$i</td>
                    <td>$a[username]</td>
                    <td>$a[nama_lengkap]</td>
                    <td>$a[pilihan_prodi]</td>
                    <td>$totalrata1</td>
                    <td>$totalrata2</td>
                    <td>$totalrata3</td>
                    <td>$totalrata4</td>
                    <td>$totalrata5</td>
                    <td>$jumlah</td>
                    <td>$rerata</td>
                    <td>$reratabobot</td>";
                                        $nilaiMatematika = hitungRataNilai(array($satu['peng_matematika'], $dua['peng_matematika'], $tiga['peng_matematika'], $empat['peng_matematika'], $lima['peng_matematika']));
                                        $bobotMatematika = 10/100 * min(100, $nilaiMatematika);
                                        $nilaiIndonesia = hitungRataNilai(array($satu['peng_bahasa_indonesia'], $dua['peng_bahasa_indonesia'], $tiga['peng_bahasa_indonesia'], $empat['peng_bahasa_indonesia'], $lima['peng_bahasa_indonesia']));
                                        $bobotIndonesia = 10/100 * min(100, $nilaiIndonesia);
                                        $nilaiInggris = hitungRataNilai(array($satu['peng_bahasa_inggris'], $dua['peng_bahasa_inggris'], $tiga['peng_bahasa_inggris'], $empat['peng_bahasa_inggris'], $lima['peng_bahasa_inggris']));
                                        $bobotInggris = 10/100 * min(100, $nilaiInggris);
                                        if($a['akreditasi']=='A'){ $nilaiAkreditasi=100; }
                                        elseif($a['akreditasi']=='B'){ $nilaiAkreditasi=50; }
                                        elseif($a['akreditasi']=='C'){ $nilaiAkreditasi=25; }
                                        else { $nilaiAkreditasi=0; }
                                        $bobotAkreditasi = 10/100 * min(100, $nilaiAkreditasi);
                                        $skorPrestasi = hitungSkorPrestasiExcel($kon, $a['username']);
                                        $skorPrestasiAkademik = $skorPrestasi['akademik'];
                                        $bobotPrestasiAkademik = 10/100 * min(100, $skorPrestasiAkademik);
                                        $skorPrestasiNonAkademik = $skorPrestasi['non_akademik'];
                                        $bobotPrestasiNonAkademik = 25/100 * min(100, $skorPrestasiNonAkademik);
                                        $skorBahasaTahfiz = $skorPrestasi['bahasa_tahfiz'];
                                        $bobotBahasaTahfiz = 10/100 * min(100, $skorBahasaTahfiz);
                                        $totalnilai = $reratabobot + $bobotMatematika + $bobotIndonesia + $bobotInggris + $bobotAkreditasi + $bobotPrestasiAkademik + $bobotPrestasiNonAkademik + $bobotBahasaTahfiz;
                                        $skorAkhir = $rerata + $nilaiMatematika + $nilaiIndonesia + $nilaiInggris + $nilaiAkreditasi + $skorPrestasiAkademik + $skorPrestasiNonAkademik + $skorBahasaTahfiz;
                                        echo "<td>$nilaiMatematika</td>";
                                        echo "<td>$bobotMatematika</td>";
                                        echo "<td>$nilaiIndonesia</td>";
                                        echo "<td>$bobotIndonesia</td>";
                                        echo "<td>$nilaiInggris</td>";
                                        echo "<td>$bobotInggris</td>";
                                        echo "<td>$nilaiAkreditasi</td>";
                                        echo "<td>$bobotAkreditasi</td>";
                                        echo "<td>$skorPrestasiAkademik</td>";
                                        echo "<td>$bobotPrestasiAkademik</td>";
                                        echo "<td>$skorPrestasiNonAkademik</td>";
                                        echo "<td>$bobotPrestasiNonAkademik</td>";
                                        echo "<td>$skorBahasaTahfiz</td>";
                                        echo "<td>$bobotBahasaTahfiz</td>";
                                        echo "<td>$totalnilai</td>";
                                        echo "<td>$skorAkhir</td>";
                
            echo "</tr>";
                $i++;
            }
                }
                elseif(!empty($_GET['username'])){
                    $query=mysqli_query($kon,"select * from tb_formulir3  where status='Sudah Membayar' and username='$_GET[username]'"); 
                    $i = $posisi+1;      
                while($a=mysqli_fetch_array($query)){
                    $satu   = mysqli_fetch_array(mysqli_query($kon,"select * from tb_nilai where username='$a[username]' AND semester = '1'"));
                    $dua    = mysqli_fetch_array(mysqli_query($kon,"select * from tb_nilai where username='$a[username]' AND semester = '2'"));
                    $tiga   = mysqli_fetch_array(mysqli_query($kon,"select * from tb_nilai where username='$a[username]' AND semester = '3'"));
                    $empat  = mysqli_fetch_array(mysqli_query($kon,"select * from tb_nilai where username='$a[username]' AND semester = '4'"));
                    $lima   = mysqli_fetch_array(mysqli_query($kon,"select * from tb_nilai where username='$a[username]' AND semester = '5'"));
                    $enam   = mysqli_fetch_array(mysqli_query($kon,"select * from tb_nilai where username='$a[username]' AND semester = '6'"));
                    
                    $totalrata1 = hitungRataSemester($satu);
                    $totalrata2 = hitungRataSemester($dua);
                    $totalrata3 = hitungRataSemester($tiga);
                    $totalrata4 = hitungRataSemester($empat);
                    $totalrata5 = hitungRataSemester($lima);
                    $jumlah = $totalrata1 + $totalrata2 + $totalrata3 + $totalrata4 + $totalrata5;
                    $rerata = hitungRataNilai(array($totalrata1, $totalrata2, $totalrata3, $totalrata4, $totalrata5));
                    $reratabobot=15/100 * min(100, $rerata);
            echo"
                <tr>
                    <td>$i</td>
                    <td>$a[username]</td>
                    <td>$a[nama_lengkap]</td>
                    <td>$a[pilihan_prodi]</td>
                    <td>$totalrata1</td>
                    <td>$totalrata2</td>
                    <td>$totalrata3</td>
                    <td>$totalrata4</td>
                    <td>$totalrata5</td>
                    <td>$jumlah</td>
                    <td>$rerata</td>
                    <td>$reratabobot</td>";
                    $nilaiMatematika = hitungRataNilai(array($satu['peng_matematika'], $dua['peng_matematika'], $tiga['peng_matematika'], $empat['peng_matematika'], $lima['peng_matematika']));
                    $bobotMatematika = 10/100 * min(100, $nilaiMatematika);
                    $nilaiIndonesia = hitungRataNilai(array($satu['peng_bahasa_indonesia'], $dua['peng_bahasa_indonesia'], $tiga['peng_bahasa_indonesia'], $empat['peng_bahasa_indonesia'], $lima['peng_bahasa_indonesia']));
                    $bobotIndonesia = 10/100 * min(100, $nilaiIndonesia);
                    $nilaiInggris = hitungRataNilai(array($satu['peng_bahasa_inggris'], $dua['peng_bahasa_inggris'], $tiga['peng_bahasa_inggris'], $empat['peng_bahasa_inggris'], $lima['peng_bahasa_inggris']));
                    $bobotInggris = 10/100 * min(100, $nilaiInggris);
                    if($a['akreditasi']=='A'){ $nilaiAkreditasi=100; }
                    elseif($a['akreditasi']=='B'){ $nilaiAkreditasi=50; }
                    elseif($a['akreditasi']=='C'){ $nilaiAkreditasi=25; }
                    else { $nilaiAkreditasi=0; }
                    $bobotAkreditasi = 10/100 * min(100, $nilaiAkreditasi);
                    $skorPrestasi = hitungSkorPrestasiExcel($kon, $a['username']);
                    $skorPrestasiAkademik = $skorPrestasi['akademik'];
                    $bobotPrestasiAkademik = 10/100 * min(100, $skorPrestasiAkademik);
                    $skorPrestasiNonAkademik = $skorPrestasi['non_akademik'];
                    $bobotPrestasiNonAkademik = 25/100 * min(100, $skorPrestasiNonAkademik);
                    $skorBahasaTahfiz = $skorPrestasi['bahasa_tahfiz'];
                    $bobotBahasaTahfiz = 10/100 * min(100, $skorBahasaTahfiz);
                    $totalnilai = $reratabobot + $bobotMatematika + $bobotIndonesia + $bobotInggris + $bobotAkreditasi + $bobotPrestasiAkademik + $bobotPrestasiNonAkademik + $bobotBahasaTahfiz;
                    $skorAkhir = $rerata + $nilaiMatematika + $nilaiIndonesia + $nilaiInggris + $nilaiAkreditasi + $skorPrestasiAkademik + $skorPrestasiNonAkademik + $skorBahasaTahfiz;
                    echo "<td>$nilaiMatematika</td>";
                    echo "<td>$bobotMatematika</td>";
                    echo "<td>$nilaiIndonesia</td>";
                    echo "<td>$bobotIndonesia</td>";
                    echo "<td>$nilaiInggris</td>";
                    echo "<td>$bobotInggris</td>";
                    echo "<td>$nilaiAkreditasi</td>";
                    echo "<td>$bobotAkreditasi</td>";
                    echo "<td>$skorPrestasiAkademik</td>";
                    echo "<td>$bobotPrestasiAkademik</td>";
                    echo "<td>$skorPrestasiNonAkademik</td>";
                    echo "<td>$bobotPrestasiNonAkademik</td>";
                    echo "<td>$skorBahasaTahfiz</td>";
                    echo "<td>$bobotBahasaTahfiz</td>";
                    echo "<td>$totalnilai</td>";
                    echo "<td>$skorAkhir</td>";

                echo "</tr>";
                $i++;
                }
                }

                else{
                    $p      = new Paging;
                    $batas  = 10;
                    $posisi = $p->cariPosisi($batas);               
                    $query=mysqli_query($kon,"select * from tb_formulir3 where status='Sudah Membayar' order by username asc  LIMIT $posisi,$batas");
                
                    $i = $posisi+1;     
                while($a=mysqli_fetch_array($query)){
                    $satu   = mysqli_fetch_array(mysqli_query($kon,"select * from tb_nilai where username='$a[username]' AND semester = '1'"));
                    $dua    = mysqli_fetch_array(mysqli_query($kon,"select * from tb_nilai where username='$a[username]' AND semester = '2'"));
                    $tiga   = mysqli_fetch_array(mysqli_query($kon,"select * from tb_nilai where username='$a[username]' AND semester = '3'"));
                    $empat  = mysqli_fetch_array(mysqli_query($kon,"select * from tb_nilai where username='$a[username]' AND semester = '4'"));
                    $lima   = mysqli_fetch_array(mysqli_query($kon,"select * from tb_nilai where username='$a[username]' AND semester = '5'"));
                    $enam   = mysqli_fetch_array(mysqli_query($kon,"select * from tb_nilai where username='$a[username]' AND semester = '6'"));
                    
                    $totalrata1 = hitungRataSemester($satu);
                    $totalrata2 = hitungRataSemester($dua);
                    $totalrata3 = hitungRataSemester($tiga);
                    $totalrata4 = hitungRataSemester($empat);
                    $totalrata5 = hitungRataSemester($lima);
                    $jumlah = $totalrata1 + $totalrata2 + $totalrata3 + $totalrata4 + $totalrata5;
                    $rerata = hitungRataNilai(array($totalrata1, $totalrata2, $totalrata3, $totalrata4, $totalrata5));
                    $reratabobot=15/100 * min(100, $rerata);
            echo"
                <tr>
                    <td>$i</td>
                    <td>$a[username]</td>
                    <td>$a[nama_lengkap]</td>
                    <td>$a[pilihan_prodi]</td>
                    <td>$totalrata1</td>
                    <td>$totalrata2</td>
                    <td>$totalrata3</td>
                    <td>$totalrata4</td>
                    <td>$totalrata5</td>
                    <td>$jumlah</td>
                    <td>$rerata</td>
                    <td>$reratabobot</td>";

                    $nilaiMatematika = hitungRataNilai(array($satu['peng_matematika'], $dua['peng_matematika'], $tiga['peng_matematika'], $empat['peng_matematika'], $lima['peng_matematika']));
                    $bobotMatematika = 10/100 * min(100, $nilaiMatematika);
                    $nilaiIndonesia = hitungRataNilai(array($satu['peng_bahasa_indonesia'], $dua['peng_bahasa_indonesia'], $tiga['peng_bahasa_indonesia'], $empat['peng_bahasa_indonesia'], $lima['peng_bahasa_indonesia']));
                    $bobotIndonesia = 10/100 * min(100, $nilaiIndonesia);
                    $nilaiInggris = hitungRataNilai(array($satu['peng_bahasa_inggris'], $dua['peng_bahasa_inggris'], $tiga['peng_bahasa_inggris'], $empat['peng_bahasa_inggris'], $lima['peng_bahasa_inggris']));
                    $bobotInggris = 10/100 * min(100, $nilaiInggris);
                    if($a['akreditasi']=='A'){ $nilaiAkreditasi=100; }
                    elseif($a['akreditasi']=='B'){ $nilaiAkreditasi=50; }
                    elseif($a['akreditasi']=='C'){ $nilaiAkreditasi=25; }
                    else { $nilaiAkreditasi=0; }
                    $bobotAkreditasi = 10/100 * min(100, $nilaiAkreditasi);
                    $skorPrestasi = hitungSkorPrestasiExcel($kon, $a['username']);
                    $skorPrestasiAkademik = $skorPrestasi['akademik'];
                    $bobotPrestasiAkademik = 10/100 * min(100, $skorPrestasiAkademik);
                    $skorPrestasiNonAkademik = $skorPrestasi['non_akademik'];
                    $bobotPrestasiNonAkademik = 25/100 * min(100, $skorPrestasiNonAkademik);
                    $skorBahasaTahfiz = $skorPrestasi['bahasa_tahfiz'];
                    $bobotBahasaTahfiz = 10/100 * min(100, $skorBahasaTahfiz);
                    $totalnilai = $reratabobot + $bobotMatematika + $bobotIndonesia + $bobotInggris + $bobotAkreditasi + $bobotPrestasiAkademik + $bobotPrestasiNonAkademik + $bobotBahasaTahfiz;
                    $skorAkhir = $rerata + $nilaiMatematika + $nilaiIndonesia + $nilaiInggris + $nilaiAkreditasi + $skorPrestasiAkademik + $skorPrestasiNonAkademik + $skorBahasaTahfiz;
                    echo "<td>$nilaiMatematika</td>";
                    echo "<td>$bobotMatematika</td>";
                    echo "<td>$nilaiIndonesia</td>";
                    echo "<td>$bobotIndonesia</td>";
                    echo "<td>$nilaiInggris</td>";
                    echo "<td>$bobotInggris</td>";
                    echo "<td>$nilaiAkreditasi</td>";
                    echo "<td>$bobotAkreditasi</td>";
                    echo "<td>$skorPrestasiAkademik</td>";
                    echo "<td>$bobotPrestasiAkademik</td>";
                    echo "<td>$skorPrestasiNonAkademik</td>";
                    echo "<td>$bobotPrestasiNonAkademik</td>";
                    echo "<td>$skorBahasaTahfiz</td>";
                    echo "<td>$bobotBahasaTahfiz</td>";
                    echo "<td>$totalnilai</td>";
                    echo "<td>$skorAkhir</td>";


                    echo "</tr>";
                $i++;
            }
            

    $jmldata = mysqli_num_rows(mysqli_query($kon,"SELECT * FROM tb_formulir3 where status='Sudah Membayar' "));
      
    $jmlhalaman  = $p->jumlahHalaman($jmldata, $batas);
    $linkHalaman = $p->navHalaman($_GET['halaman'], $jmlhalaman);

echo "</table><div class=\"paginationw\">$linkHalaman</div>";
}
            ?>

            </div>
        </div>
        </div>