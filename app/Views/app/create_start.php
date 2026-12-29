<?= $this->extend("layouts/nav") ?>
<?= $this->section("css") ?>
<link rel="stylesheet" href="<?= base_url()."css/app/create_start.css?v=5" ?>">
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
        <div class="property-selection-layout">
        <div class="options-container">
            <a href="<?= site_url("post/create_form/1"); ?>" class="ctn-img card">
                <div class="container-main-img">
                    <img src="<?= base_url("img/icons/property-types/casa-chalet.webp") ?>" alt="" width="384" height="384">
                </div>
                <footer class="card-footer">
                    <span class="card-footer-item">Casa o chalet</span>
                </footer>
            </a>
            <a href="<?= site_url("post/create_form/15"); ?>" class="ctn-img card">
                <div class="container-main-img">
                    <img src="<?= base_url("img/icons/property-types/casa-rustica.webp") ?>" alt="" width="384" height="384">
                </div>
                <footer class="card-footer">
                    <span class="card-footer-item">Casa rústica</span>
                </footer>
            </a>
            <a href="<?= site_url("post/create_form/13"); ?>" class="ctn-img card">
                <div class="container-main-img">
                    <img src="<?= base_url("img/icons/property-types/piso.webp") ?>" alt="" width="384" height="384">
                </div>
                <footer class="card-footer">
                    <span class="card-footer-item">Piso</span>
                </footer>
            </a>
            <a href="<?= site_url("post/create_form/4"); ?>" class="ctn-img card">
                <div class="container-main-img">
                    <img src="<?= base_url("img/icons/property-types/local-nave.webp") ?>" alt="" width="384" height="384">
                </div>
                <footer class="card-footer">
                    <span class="card-footer-item">Local o nave</span>
                </footer>
            </a>
            <a href="<?= site_url("post/create_form/14"); ?>" class="ctn-img card">
                <div class="container-main-img">
                    <img src="<?= base_url("img/icons/property-types/garaje.webp") ?>" alt="" width="384" height="384">
                </div>
                <footer class="card-footer">
                    <span class="card-footer-item">Garaje</span>
                </footer>
            </a>
            <a href="<?= site_url("post/create_form/9"); ?>" class="ctn-img card">
                <div class="container-main-img">
                    <img src="<?= base_url("img/icons/property-types/terreno.webp") ?>" alt="" width="384" height="384">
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
        <aside class="selection-help" aria-labelledby="selection-help-title">
            <h2 id="selection-help-title">Ten a mano</h2>
            <p>Para publicar cualquier tipo de propiedad necesitarás:</p>
            <ul>
                <li>Localidad y nombre de la vía</li>
                <li>Operación: alquiler o venta</li>
                <li>Título y descripción del anuncio</li>
                <li>Imagen de portada e imágenes adicionales</li>
            </ul>
            <p>Según el inmueble y la operación, el formulario puede solicitar otros datos.</p>
        </aside>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section("js") ?>
<?= $this->endSection() ?>
