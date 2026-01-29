<?php
session_start();
include("database.php");
?>
<html>
  <head>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/css/bootstrap.min.css">
  <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.14.7/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/js/bootstrap.min.js"></script>
<style>
  a:hover{text-decoration:none;}
</style>
  </head>
</html>
  
  <!-- ======= Header ======= -->
  <header id="header" class="header fixed-top" data-scrollto-offset="0">
    <div class="container-fluid d-flex align-items-center justify-content-between">

      <a href="../JournalMe" class="logo d-flex align-items-center scrollto me-auto me-lg-0">
        <!-- Uncomment the line below if you also wish to use an image logo -->
        <!-- <img src="assets/img/logo.png" alt=""> -->
        <h1><span style = 'color:#3769DA;'>J</span>ournal <span style = 'color:#3769DA;'>M</span>e</h1>
      </a>

      <nav id="navbar" class="navbar">
        <ul>

          <li class="dropdown"><a href="../Journalme"><span>Home</span></a>
          </li>

          <li><a class="nav-link scrollto" href="../Journalme#about">About</a></li>
          <li><a class="nav-link scrollto" href="../Journalme#journal">Journals</a></li>
          <li><a class="nav-link scrollto" href="../Journalme#services">Services</a></li>
          <li><a class="nav-link scrollto" href="../Journalme#contact">Contact</a></li>
        </ul>
        <i class="bi bi-list mobile-nav-toggle d-none"></i>
      </nav><!-- .navbar -->
      <?php
      if(isset($_SESSION['user'])){
        echo "<a class='btn-getstarted scrollto' style = 'background:#3769DA' href='user'><i class='fa fa-user mr-1' aria-hidden='true'></i> Account</a>";
      }
      else{
        echo "<a class='btn-getstarted scrollto' style = 'background:#3769DA' href='login'><i class='fa fa-sign-in mr-1' aria-hidden='true'></i> Login</a>";
      }
      ?>

    </div>
  </header><!-- End Header -->