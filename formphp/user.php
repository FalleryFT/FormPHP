<?php
class User {
    public $nama;
    public $nohp;
    public $alamat;

    public function __construct($nama, $nohp, $alamat) {
        $this->nama = $nama;
        $this->nohp = $nohp;
        $this->alamat = $alamat;
    }

    public function tampilkan() {
        return "Hi, my name is $this->nama <br>
                Phone Number: $this->nohp <br>
                Address: $this->alamat";
    }
}
?>