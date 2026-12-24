<?php $halaman = strtolower(service('request')->uri->getSegment(1)); ?>
<nav class="navbar navbar-expand-lg navbar-light bg-light">
    <div class="container">
        <a class="navbar-brand" href="#">DIkomik aja</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAltMarkup" aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
            <div class="navbar-nav">

                <!-- untuk akses menggunakan xampp href="<?= base_url(''); ?>" -->

                <a class="nav-link <?= $halaman === '' ? 'active' : '' ?>" href="/">Home</a>
                <a class="nav-link <?= $halaman === 'komik' ? 'active' : '' ?>" href="/komik">Komik</a>
                <a class="nav-link <?= $halaman === 'orang' ? 'active' : '' ?>" href="/orang">Orang</a>
                <a class="nav-link <?= $halaman === 'pages' ? 'active' : '' ?>" href="/pages/about">About</a>
            </div>
        </div>
    </div>
</nav>