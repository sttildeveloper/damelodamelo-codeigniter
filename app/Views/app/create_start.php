<?= $this->extend("layouts/nav") ?>
<?= $this->section("css") ?>
<link rel="stylesheet" href="<?= base_url()."css/app/create_start.css?v=3" ?>">
<?= $this->endSection() ?>

<?= $this->section("body") ?>

<div class="container-main">
    <?php if (session()->getFlashdata('success')): ?>
        <div class="notification is-link">
            <button class="delete"></button>
            <?= session()->getFlashdata('success') ?>
        </div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
        <div class="notification is-warning">
            <button class="delete"></button>
            <?= session()->getFlashdata('error') ?>
        </div>
    <?php endif; ?>
    <div class="container-message">
        <div class="ctn-text">
            <h1>Publica Tu Propiedad en Minutos</h1>
            <h2>Completa los detalles para que tu propiedad destaque y llegue a los interesados.</h2>
        </div>
        <div class="options-container">
            <a href="<?= site_url("post/create_form/1"); ?>" class="ctn-img card">
                <div class="container-main-img">
                    <svg viewBox="0 0 40 40" aria-hidden="true" focusable="false"><path d="M3 19 20 5l17 14M7 16v19h26V16M16 35V24h8v11"/></svg>
                </div>
                <footer class="card-footer">
                    <span class="card-footer-item">Casa o chalet</span>
                </footer>
            </a>
            <a href="<?= site_url("post/create_form/15"); ?>" class="ctn-img card">
                <div class="container-main-img">
                    <svg viewBox="0 0 40 40" aria-hidden="true" focusable="false"><path d="M2 19 17 7l13 11M6 16v19h22V16M14 35V24h7v11M23 12V6h4v9M34 35V23M34 24c-7 0-5-7 0-12 5 5 7 12 0 12Z"/></svg>
                </div>
                <footer class="card-footer">
                    <span class="card-footer-item">Casa rústica</span>
                </footer>
            </a>
            <a href="<?= site_url("post/create_form/13"); ?>" class="ctn-img card">
                <div class="container-main-img">
                    <svg viewBox="0 0 40 40" aria-hidden="true" focusable="false"><path d="M5 35h30M9 35V5h22v30M15 11h3m5 0h3m-11 6h3m5 0h3m-11 6h3m5 0h3M17 35v-6h6v6"/></svg>
                </div>
                <footer class="card-footer">
                    <span class="card-footer-item">Piso</span>
                </footer>
            </a>
            <a href="<?= site_url("post/create_form/4"); ?>" class="ctn-img card">
                <div class="container-main-img">
                    <svg viewBox="0 0 40 40" aria-hidden="true" focusable="false"><path d="M5 15 8 6h24l3 9M5 15h30v3a4 4 0 0 1-7 2 4 4 0 0 1-8 0 4 4 0 0 1-8 0 4 4 0 0 1-7-2v-3ZM8 22v13h24V22M12 35v-9h7v9m5-9h5v5h-5z"/></svg>
                </div>
                <footer class="card-footer">
                    <span class="card-footer-item">Local o nave</span>
                </footer>
            </a>
            <a href="<?= site_url("post/create_form/14"); ?>" class="ctn-img card">
                <div class="container-main-img">
                    <svg viewBox="0 0 40 40" aria-hidden="true" focusable="false"><path d="M3 35h34M5 35V15L20 6l15 9v20M10 35V20h20v15M10 25h20m-20 5h20"/></svg>
                </div>
                <footer class="card-footer">
                    <span class="card-footer-item">Garaje</span>
                </footer>
            </a>
            <a href="<?= site_url("post/create_form/9"); ?>" class="ctn-img card">
                <div class="container-main-img">
                    <svg viewBox="0 0 40 40" aria-hidden="true" focusable="false"><path d="m3 27 17-9 17 9-17 9L3 27ZM20 5v25m0-25 9 4-9 4"/></svg>
                </div>
                <footer class="card-footer">
                    <span class="card-footer-item">Terreno</span>
                </footer>
            </a>
            
            <!-- <a href="<?= site_url("post/create_form/service"); ?>" class="ctn-img card">
                <div class="container-main-img">
                    <img src="<?= base_url()."img/servicio-de-servicio-de-casa.jpg" ?>" alt="">
                </div>
                <footer class="card-footer">
                    <span class="card-footer-item">Servicios</span>
                </footer>
            </a> -->
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section("js") ?>
<?= $this->endSection() ?>
