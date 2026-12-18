
<?php include "include/header.php"; ?>
<div class="custom-error">
<div class="container">
    <div class="row">
        <div class="col-md-12 col-12">
            <div class="text-center">
                <h1>Page Not Found</h1>
                <h2>404</h2>
            </div>
            <div class="msg">
                <p>Maybe this page moved? Got deleted? Is hiding out in quarantine? Never existed in the first place?</p>
            <p>Let's go <a href="<?php echo BASE_URL; ?>">Home</a> and try from there.</p></div>
        </div>
    </div>
</div>
</div>
<?php include "include/footer.php"; ?>
<style>
.custom-error {
    padding-top: 90px;
    padding-bottom: 100px;
    background-color: #95c2de;
}
.custom-error h1, h2 {
    color: #fff;
}
    .msg {
    text-align: center;
    font-size: 1.6rem;
  }
  .msg p {
      color: #fff;
  }

a {
  text-decoration: none;
  color: #000;
}

a:hover {
  text-decoration: unHerline;
}
</style>

