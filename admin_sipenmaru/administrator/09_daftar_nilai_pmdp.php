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
        $totalPrak = 0;
        $countPeng = 0;
        $countPrak = 0;

        foreach ($mataPelajaran as $mata) {
            $nilaiPeng = $nilai['peng_' . $mata];
            $nilaiPrak = $nilai['prak_' . $mata];
            $totalPeng += $nilaiPeng;
            $totalPrak += $nilaiPrak;

            if (!empty($nilaiPeng)) {
                $countPeng++;
            }
            if (!empty($nilaiPrak)) {
                $countPrak++;
            }
        }

        $rataPeng = number_format($totalPeng / $countPeng, 1, '.', '');
        $rataPrak = number_format($totalPrak / $countPrak, 1, '.', '');
        $countRataPeng = !empty($rataPeng) ? 1 : 0;
        $countRataPrak = !empty($rataPrak) ? 1 : 0;

        return number_format(
            ($rataPeng + $rataPrak) / ($countRataPeng + $countRataPrak),
            1,
            '.',
            ''
        );
    }

    function hitungNilaiBobotPrestasi($kon, $username)
    {
        $tingkatPrestasi = array(
            1 => 100,
            2 => 80,
            3 => 60,
            4 => 40,
            5 => 20,
            6 => 10,
            7 => 0
        );
        $skorJuaraKelas = array(
            'Juara Umum' => 40,
            'Juara 1' => 30,
            'Juara 2' => 20,
            'Juara 3' => 10
        );
        $skorBahasaTahfiz = array(
            'Inggris' => 0,
            'Jerman' => 0,
            'Jepang' => 0,
            'Tahfiz' => 0
        );
        $nilaiAkademik = 0;
        $nilaiNonAkademik = 0;

        $query = mysqli_query(
            $kon,
            "SELECT jenis_prestasi, tingkat, ket, bahasa, juz FROM tb_prestasi WHERE username='$username'"
        );

        while ($prestasi = mysqli_fetch_assoc($query)) {
            $jenis = $prestasi['jenis_prestasi'];

            if ($jenis === 'Prestasi Akademik' || $jenis === 'Prestasi Non Akademik') {
                $tingkat = (int) $prestasi['tingkat'];
                $skor = isset($tingkatPrestasi[$tingkat]) ? $tingkatPrestasi[$tingkat] : 0;

                if ($jenis === 'Prestasi Akademik') {
                    $nilaiAkademik = max($nilaiAkademik, $skor);
                } else {
                    $nilaiNonAkademik = max($nilaiNonAkademik, $skor);
                }
            } elseif ($jenis === 'Prestasi Akademik (Juara Kelas)') {
                $skor = isset($skorJuaraKelas[$prestasi['ket']]) ? $skorJuaraKelas[$prestasi['ket']] : 0;
                $nilaiAkademik = max($nilaiAkademik, $skor);
            } elseif ($jenis === 'Kemampuan Berbahasa Asing') {
                $bahasa = $prestasi['bahasa'];
                $level = strtoupper(trim($prestasi['ket']));
                $skor = 0;

                if ($bahasa === 'Inggris') {
                    $toefl = (int) $level;
                    if ($toefl >= 400 && $toefl <= 450) {
                        $skor = 20;
                    } elseif ($toefl >= 451 && $toefl <= 500) {
                        $skor = 30;
                    } elseif ($toefl > 500) {
                        $skor = 50;
                    }
                } elseif ($bahasa === 'Jerman') {
                    if ($level === 'A1' || $level === 'A2') {
                        $skor = 20;
                    } elseif ($level === 'B1' || $level === 'B2') {
                        $skor = 30;
                    } elseif ($level === 'C1' || $level === 'C2') {
                        $skor = 50;
                    }
                } elseif ($bahasa === 'Jepang') {
                    if ($level === 'N5' || $level === 'N4') {
                        $skor = 20;
                    } elseif ($level === 'N3' || $level === 'N2') {
                        $skor = 30;
                    } elseif ($level === 'N1') {
                        $skor = 50;
                    }
                }

                if (isset($skorBahasaTahfiz[$bahasa])) {
                    $skorBahasaTahfiz[$bahasa] = max($skorBahasaTahfiz[$bahasa], $skor);
                }
            } elseif ($jenis === 'Tahfiz') {
                $juz = trim($prestasi['juz']);
                if ($juz === '1-3 Juz') {
                    $skorBahasaTahfiz['Tahfiz'] = max($skorBahasaTahfiz['Tahfiz'], 20);
                } elseif ($juz === '5 Juz') {
                    $skorBahasaTahfiz['Tahfiz'] = max($skorBahasaTahfiz['Tahfiz'], 30);
                } elseif ($juz === '>5 Juz') {
                    $skorBahasaTahfiz['Tahfiz'] = max($skorBahasaTahfiz['Tahfiz'], 50);
                }
            }
        }

        $totalBahasaTahfiz = min(100, array_sum($skorBahasaTahfiz));

        return array(
            'akademik' => $nilaiAkademik * 10 / 100,
            'non_akademik' => $nilaiNonAkademik * 25 / 100,
            'bahasa_tahfiz' => $totalBahasaTahfiz * 10 / 100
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
                        <th>Rerata</th>
                        <th bgcolor="orange">Bobot Rapor 15%</th>
                        <th bgcolor="orange">Bobot Matematika 10%</th>
                        <th bgcolor="orange">Bobot B.Indonesia 10%</th>
                        <th bgcolor="orange">Bobot B.Inggris 10%</th>
                        <th bgcolor="orange">Bobot Akreditasi 10%</th>
                        <th bgcolor="orange">Bobot Prestasi Akademik 10%</th>
                        <th bgcolor="orange">Bobot Prestasi Non Akademik 25%</th>
                        <th bgcolor="orange">Bobot Bahasa Asing &amp; Tahfiz 10%</th>
                        <th bgcolor="green">Total Nilai</th>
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
                    $rerata = $jumlah/5;

                    //bobot nilai rata2 : 15%
                    $reratabobot=15/100 *$rerata;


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
                                        $ratamatika=($satu['peng_matematika']+$dua['peng_matematika']+$tiga['peng_matematika']+$empat['peng_matematika']+$lima['peng_matematika'])/5*10/100;
                    $rataindo=($satu['peng_bahasa_indonesia']+$dua['peng_bahasa_indonesia']+$tiga['peng_bahasa_indonesia']+$empat['peng_bahasa_indonesia']+$lima['peng_bahasa_indonesia'])/5*10/100;
                    $rataing=($satu['peng_bahasa_inggris']+$dua['peng_bahasa_inggris']+$tiga['peng_bahasa_inggris']+$empat['peng_bahasa_inggris']+$lima['peng_bahasa_inggris'])/5*10/100;


                    //akreditasi bobot 10%
                    if($a['akreditasi']=='A'){
                        $nakr=100*10/100;
                    }
                    elseif($a['akreditasi']=='B'){
                        $nakr=50*10/100;
                    }
                    elseif($a['akreditasi']=='C'){
                        $nakr=25*10/100;
                    }
                    else
                    {
                        $nakr=0;
                    }

                    //prestasi
                    $nilaiPrestasi = hitungNilaiBobotPrestasi($kon, $a['username']);
                    $nprestasiAkademik = $nilaiPrestasi['akademik'];
                    $nprestasiNonAkademik = $nilaiPrestasi['non_akademik'];
                    $nbahasaTahfiz = $nilaiPrestasi['bahasa_tahfiz'];
                    $totalnilai=$reratabobot+$ratamatika+$rataindo+$rataing+$nakr+$nprestasiAkademik+$nprestasiNonAkademik+$nbahasaTahfiz;

            echo "<td>$ratamatika</td>";
            echo "<td>$rataindo</td>";
            echo "<td>$rataing</td>";
            echo "<td>$nakr</td>";
            echo "<td>$nprestasiAkademik</td>";
            echo "<td>$nprestasiNonAkademik</td>";
            echo "<td>$nbahasaTahfiz</td>";
            echo "<td>$totalnilai</td>";
                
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
                    $rerata = $jumlah/5;
                    $reratabobot=15/100 *$rerata;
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
                    $ratamatika=($satu['peng_matematika']+$dua['peng_matematika']+$tiga['peng_matematika']+$empat['peng_matematika']+$lima['peng_matematika'])/5*10/100;
                    $rataindo=($satu['peng_bahasa_indonesia']+$dua['peng_bahasa_indonesia']+$tiga['peng_bahasa_indonesia']+$empat['peng_bahasa_indonesia']+$lima['peng_bahasa_indonesia'])/5*10/100;
                    $rataing=($satu['peng_bahasa_inggris']+$dua['peng_bahasa_inggris']+$tiga['peng_bahasa_inggris']+$empat['peng_bahasa_inggris']+$lima['peng_bahasa_inggris'])/5*10/100;


                    //akreditasi bobot 10%
                    if($a['akreditasi']=='A'){
                        $nakr=100*10/100;
                    }
                    elseif($a['akreditasi']=='B'){
                        $nakr=50*10/100;
                    }
                    elseif($a['akreditasi']=='C'){
                        $nakr=25*10/100;
                    }
                    else
                    {
                        $nakr=0;
                    }

                    //prestasi
                    $nilaiPrestasi = hitungNilaiBobotPrestasi($kon, $a['username']);
                    $nprestasiAkademik = $nilaiPrestasi['akademik'];
                    $nprestasiNonAkademik = $nilaiPrestasi['non_akademik'];
                    $nbahasaTahfiz = $nilaiPrestasi['bahasa_tahfiz'];
                    $totalnilai=$reratabobot+$ratamatika+$rataindo+$rataing+$nakr+$nprestasiAkademik+$nprestasiNonAkademik+$nbahasaTahfiz;

            echo "<td>$ratamatika</td>";
            echo "<td>$rataindo</td>";
            echo "<td>$rataing</td>";
            echo "<td>$nakr</td>";
            echo "<td>$nprestasiAkademik</td>";
            echo "<td>$nprestasiNonAkademik</td>";
            echo "<td>$nbahasaTahfiz</td>";
            echo "<td>$totalnilai</td>";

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
                    $rerata = $jumlah/5;
                    $reratabobot=15/100 *$rerata;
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

                    $ratamatika=($satu['peng_matematika']+$dua['peng_matematika']+$tiga['peng_matematika']+$empat['peng_matematika']+$lima['peng_matematika'])/5*10/100;
                    $rataindo=($satu['peng_bahasa_indonesia']+$dua['peng_bahasa_indonesia']+$tiga['peng_bahasa_indonesia']+$empat['peng_bahasa_indonesia']+$lima['peng_bahasa_indonesia'])/5*10/100;
                    $rataing=($satu['peng_bahasa_inggris']+$dua['peng_bahasa_inggris']+$tiga['peng_bahasa_inggris']+$empat['peng_bahasa_inggris']+$lima['peng_bahasa_inggris'])/5*10/100;


                    //akreditasi bobot 10%
                    if($a['akreditasi']=='A'){
                        $nakr=100*10/100;
                    }
                    elseif($a['akreditasi']=='B'){
                        $nakr=50*10/100;
                    }
                    elseif($a['akreditasi']=='C'){
                        $nakr=25*10/100;
                    }
                    else
                    {
                        $nakr=0;
                    }

                    //prestasi
                    $nilaiPrestasi = hitungNilaiBobotPrestasi($kon, $a['username']);
                    $nprestasiAkademik = $nilaiPrestasi['akademik'];
                    $nprestasiNonAkademik = $nilaiPrestasi['non_akademik'];
                    $nbahasaTahfiz = $nilaiPrestasi['bahasa_tahfiz'];
                    $totalnilai=$reratabobot+$ratamatika+$rataindo+$rataing+$nakr+$nprestasiAkademik+$nprestasiNonAkademik+$nbahasaTahfiz;

            echo "<td>$ratamatika</td>";
            echo "<td>$rataindo</td>";
            echo "<td>$rataing</td>";
            echo "<td>$nakr</td>";
            echo "<td>$nprestasiAkademik</td>";
            echo "<td>$nprestasiNonAkademik</td>";
            echo "<td>$nbahasaTahfiz</td>";
            echo "<td>$totalnilai</td>";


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