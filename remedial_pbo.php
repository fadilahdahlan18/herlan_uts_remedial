<?php
class Tabungan {
    var $nama;
    var $nim;
    var $saldo;
    var $username;
    var $password;

    public function __construct($nama, $nim, $saldoAwal) { 
        $this->nama = $nama;
        $this->nim = $nim;
        $this->saldo = $saldoAwal; 
        $this->username = $nim;
        $this->password = $nim;
    }

    public function simpan($jumlah) {
        $this->saldo += $jumlah;
        $this->saldo -= $bunga = $jumlah * 0.05;
        echo "Saldo Anda Sekarang: Rp. " . number_format($this->saldo, 2,",", "."). "\n";
    }

    public function tarik($jumlah) {
        if ($this->saldo >= $jumlah) {
            $this->saldo -= $jumlah;
            echo "Saldo Anda Sekarang: Rp.". number_format($this->saldo, 2,",", "."). "\n";
        } else {
            echo "Saldo Anda tidak cukup untuk melakukan penarikan.\n";
        }
    } 

    public function lihatSaldo() {
        echo "Saldo Anda sekarang: Rp.". number_format($this->saldo, 2,",", "."). "\n";
    }

    public function login($username, $password) {
        if ($this->username == $username && $this->password == $password) { 
            return "Login Berhasil"; 
        }else{
            return false;
        }
    }

    public function ringkasan(){
        echo "Ringkasan Transaksi:\n";
        echo "Nama:" .$this->nama . "\n";
        echo "NIM:" .$this->nim . "\n"; 
        echo "Sisa Saldo: Rp.".number_format($this->saldo, 2,",", "."). "\n";
    }
    
}

$mahasiswa = [
    array("nama"=> "Mahasiswa 1", "nim"=>"11111", "saldo"=> 100000),
    array("nama"=> "Mahasiswa 2", "nim"=>"22222", "saldo"=> 50000),
    array("nama"=> "Mahasiswa 3", "nim"=>"33333", "saldo"=> 200000)
];

while (true) {
    echo "Masukan NIM: ";
    $nim = trim(fgets(STDIN));
    echo "Masukan password: ";
    $password = trim(fgets(STDIN));

    $found = false;
    foreach ($mahasiswa as $mhs){
        if ($mhs["nim"] == $nim){ 
            $tabungan = new Tabungan($mhs["nama"], $mhs["nim"], $mhs["saldo"]); 
            
            if ($tabungan->login($nim, $password)){
                $found = true;
                while (true) {
                    echo "Pilih Transaksi:\n";
                    echo "1. Simpan\n";
                    echo "2. Tarik\n";
                    echo "3. Lihat Saldo\n";
                    echo "4. Keluar\n";
                    
                    $transaksi = (int)trim(fgets(STDIN)); 

                    switch ($transaksi) {
                        case 1:
                            echo "Masukan jumlah Simpanan: Rp.";
                            $jumlah = (int)trim(fgets(STDIN));
                            $tabungan->simpan($jumlah);
                            break;
                        case 2 :
                            echo "Masukan Jumlah Penarikan: Rp. ";
                            $jumlah = (int)trim(fgets(STDIN));
                            $tabungan->tarik($jumlah);
                            break;
                        case 3:
                            $tabungan->lihatSaldo();
                            break;
                        case 4:
                            echo "Apakah Anda ingin keluar? (y/n)";
                            $konfirmasi = trim(fgets(STDIN));
                            
                            if ($konfirmasi == "y") {
                                $tabungan->ringkasan();
                                exit;
                            }else{
                                break;
                            } 
                        default:
                            echo "Transaksi Tidak Valid.\n";     
                    }
                }
            }else{
                echo "Maaf password salah, coba lagi? (y/n)";
                $konfirmasi = trim(fgets(STDIN));
                if ($konfirmasi == "y") {
                    break;
                }else{
                    exit;
                }
            }
        }
    }
    if (!$found) {
        echo "Maaf usename tidak ditemukan, coba lagi? (y/n)";
        $konfirmasi = trim(fgets(STDIN));
        if ($konfirmasi == "y") {
            continue;
        }else{
            exit;
        }
    }
}
?>