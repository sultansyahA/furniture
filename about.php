<?php require "header.php"; ?>
<style>
    .banner .img {
        width: 100%;
        height: 250px;
        background-image: url('assets/img/4.jpg');
        padding: 0px;
        margin: 0px;
    }

    .img .box {
        height: 250px;
        background-color: rgb(41, 41, 41, 0.7);
        display: flex;
        justify-content: center;
        align-items: center;
        flex-direction: column;
        color: white;
        padding-top: 70px;
    }

    .box a {
        color: #0066FF;
    }

    .box a:hover {
        text-decoration: none;
        color: rgb(6, 87, 209);
    }

    .row {
        margin-left: 0;
        margin-right: 0;
    }

    .row>[class^="col-sm-4"] {
        padding-left: 0;
        padding-right: 0;
    }

    .row>[class^="col-sm-8"] {
        padding-right: 100px;
    }
</style>

<div class="banner mb-3">
    <div class="container-fluid img">
        <div class="container-fluid box">
            <h3>Tentang Kami</h3>
            <p>Beranda > <a href="#">Tentang Kami</a></p>
        </div>
    </div>
</div>

<div class="container bg-white rounded pt-4 pb-4">
    <div class="row no-gutter">
        <div class="col-sm-8 text-justify">
            <h4>Tentang Kami Furni On</h4>
            <p>FurniOn adalah platform inspirasi dan solusi desain interior yang hadir untuk membantu Anda menciptakan
                hunian impian. Dengan fokus pada kreativitas, inovasi, dan kualitas, kami menghadirkan berbagai ide
                desain, furnitur, serta dekorasi yang mencerminkan keindahan dan kenyamanan, disesuaikan dengan
                kebutuhan dan gaya hidup modern.</p>
            <p>Kami percaya bahwa setiap rumah memiliki cerita, dan misi kami adalah membantu Anda mengekspresikan
                cerita tersebut melalui desain yang fungsional dan estetis. Melalui koleksi referensi terbaik, tips
                profesional, dan layanan terpercaya, FurniOn berkomitmen menjadi mitra Anda dalam menciptakan ruang yang
                tidak hanya indah tetapi juga bermakna.</p>
        </div>
        <div class="col-sm-4">
            <img src="assets/img/14.jpg" height="300px" width="100%">
        </div>
    </div>
</div>
<?php require "footer.php"; ?>