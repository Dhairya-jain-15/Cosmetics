<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <!-- for font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&display=swap" rel="stylesheet">
    <link rel="shortcut icon" href="logo.png" type="image/x-icon">
    <!-- end -->
</head>
<style>
    .nav {
     display: flex;
     justify-content: space-between;
     background-color: rgb(123 94 33);
     min-height: 96px;
     position: sticky;
     top: 0;
     z-index: 100;
 }

 .nav a {
     color: rgb(255, 254, 252);
     text-decoration: none;
 }

 .nav h2 {
     align-content: center;
 }

 .left {
     display: flex;
     margin-left: 20px;
     gap: 20px;
     list-style: none;
     align-items: center;
 }

 .nav .left li {
     padding: 2px;
 }

 .nav .left li:hover {
     padding-bottom: 2px;
     border-bottom: #ffffff 2px solid;
 }

 .right {
     gap: 20px;
     margin-right: 20px;
     display: flex;
     list-style: none;
     align-items: center;
 }

 .nav .right li {
     padding: 2px;
 }

 .nav .right li:hover {
     padding-bottom: 2px;
     border-bottom: #ffffff 2px solid;
 }

</style>
<body>
    <div class="nav">
        <div class="left">
            <li><a href="index.php.#discount">SALE</a></li>
            <li><a href="categories.php">CATEGORIES</a></li>
            <li><a href="about_us.php">ABOUT</a></li>
        </div>
        <h2><a href="index.php">MAKE & UP</a></h2>
        <div class="right">
            <li><a href="login_register.php">LOGIN</a></li>
            <li><a href="">SEARCH</a></li>
            <li><a href="">CART</a></li>
        </div>
    </div>
</body>
</html>
