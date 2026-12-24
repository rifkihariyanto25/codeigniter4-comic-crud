<?= $this->extend('layout/template');?>
   
<?= $this->section('content');?>


<div class ="container">
    <div class="row">
        <div class="col">

<h1 class="mt-4">Tentang DIkomik aja</h1>
<p>DIkomik aja adalah aplikasi web untuk mengelola data komik. Aplikasi ini dibuat sebagai latihan pola MVC dan operasi CRUD dengan CodeIgniter 4.</p>

<h2 class="h4 mt-4">Yang bisa dilakukan</h2>
<ul>
    <li><a href="/komik">Komik</a>: melihat daftar dan detail komik, menambah, mengubah, dan menghapus data.</li>
    <li>Sampul komik: mengunggah gambar JPG atau PNG berukuran maksimal 1 MB.</li>
    <li><a href="/orang">Orang</a>: mencari berdasarkan nama atau alamat, dengan daftar yang dibagi per halaman.</li>
</ul>

<h2 class="h4 mt-4">Teknologi</h2>
<p>CodeIgniter 4, PHP, MySQL, dan Bootstrap 5.</p>

        </div>
    </div>
</div>

<?= $this->endSection();?>