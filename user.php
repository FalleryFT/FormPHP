<?php
class User {
    public $nama;
    public $nama_belakang;
    public $phone;
    public $alamat;

    public function __construct($nama, $nama_belakang, $phone, $alamat) {
        $this->nama = $nama;
        $this->nama_belakang = $nama_belakang;
        $this->phone = $phone;
        $this->alamat = $alamat;
    }

    public function tampilData() {
        return "
        <div style='margin-top:20px;'>
            <p>Hi, my name is {$this->nama} {$this->nama_belakang}</p>
            <p>Phone Number : {$this->phone}</p>
            <p>Address : {$this->alamat}</p>
            <a href='index.php'>Reset</a>
        </div>
        ";
    }
}
?>