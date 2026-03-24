<?php
class User {
    private $nama;
    private $nohp;
    private $alamat;

    public function __construct($nama, $nohp, $alamat) {
        $this->nama = htmlspecialchars($nama);
        $this->nohp = htmlspecialchars($nohp);
        $this->alamat = htmlspecialchars($alamat);
    }

    // Getter (optional, biar lebih proper OOP)
    public function getNama() {
        return $this->nama;
    }

    public function getNohp() {
        return $this->nohp;
    }

    public function getAlamat() {
        return $this->alamat;
    }

    // Output dengan tampilan Tailwind
    public function tampilkan() {
        return "
        <div class='max-w-md mx-auto mt-10 bg-white shadow-lg rounded-2xl p-6'>
            <h2 class='text-xl font-bold text-gray-800 mb-4'>Data User</h2>
            
            <p class='text-gray-600'><span class='font-semibold'>Nama:</span> {$this->nama}</p>
            <p class='text-gray-600'><span class='font-semibold'>No HP:</span> {$this->nohp}</p>
            <p class='text-gray-600'><span class='font-semibold'>Alamat:</span> {$this->alamat}</p>

            <a href='index.php' 
               class='block mt-4 text-center bg-blue-500 text-white py-2 rounded-lg hover:bg-blue-600'>
               Kembali
            </a>
        </div>
        ";
    }
}
?>