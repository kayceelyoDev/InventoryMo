<?php 
include __DIR__ . '/../components/header.php';

    session_start();
    if(!isset($_SESSION['user'])){
        header('location: /inventory/views/auth/login.php');
        exit;
    }
?>
    <div class="">
        <?php include './components/sidenav.php' ?>
        <div class="d-flex flex-column" style="width:100vw">
            <?php include './components/topbar.php'; ?>
            <?php include './components/product.php' ?>
        </div>
    </div>

<?php
include __DIR__ . '/../components/footer.php'

    ?>