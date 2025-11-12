<!DOCTYPE html>
<html lang="en">

<head>
    <!-- for font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&display=swap" rel="stylesheet">
    <link rel="shortcut icon" href="logo.png" type="image/x-icon">
    <!-- end -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Make & up</title>
    <link rel="stylesheet" href="index.css">
</head>

<body>
    <?php include_once("./nav.php")?>
    <div class="hero-image">
        <img src="images/M&up_hero.png" alt="">
    </div>

    <div class="banners" id="discount">
        <div class="mySlides">
            <a href=""><img src="images/discount1.png" style="width:100%"></a>
        </div>
        <div class="mySlides">
            <a href=""><img src="images/discount2.png" style="width:100%; max-height:430px "></a>
        </div>
        <div class="button_flex">
            <button id="slidebtnl" onclick="plusSlides(-1)">❮</button>
            <button id="slidebtnr" onclick="plusSlides(1)">❯</button>
        </div>

        <div class="heading">
            <h2>New at make & up</h2>
        </div>
    </div>
    <div id="new-prod">
        <div id="newat-c1">
            <a href=""><img src="images/lip/matte_lipstick.jpg"></a>
            <h2>Matte lipstick</h2>
            <h4>₹299</h4>
            <p>Rich matte finish, long-lasting.</p>
            <input type="button" value="Add to cart">
        </div>
        <div id="newat-c1">
            <a href=""><img src="images/foundation/liquid_foundation.jpg"></a>
            <h2>liquid foundation</h2>
            <h4>₹499</h4>
            <p>Full coverage, natural look.</p>
            <input type="button" value="Add to cart">
        </div>
        <div id="newat-c1">
            <a href=""><img src="images/lip/creamy_lipstick.jpg" ></a>
            <h2>Creamy lipstick</h2>
            <h4>₹249</h4>
            <p>Smooth and moisturizing texture.</p>
            <input type="button" value="Add to cart">
        </div>
    </div>

    <section id="signup">
        <img src="images/wmremove-transformed.png" alt="err">
        <div class="left-text">
            <p>Sequre your spot and join our community</p>
            <a href="login_register.php"><input type="button" value="Sign-up"></a>
        </div>
    </section>

    <footer class="footer">
        <div class="footer-container">
            <div class="footer-column">
                <h4>ACCOUNT</h4>
                <ul>
                    <li><a href="#">My Account</a></li>
                    <li><a href="#">Check Order</a></li>
                </ul>
            </div>

            <div class="footer-column">
                <h4>ABOUT</h4>
                <ul>
                    <li><a href="#">About</a></li>
                    <li><a href="#">Affiliate Program</a></li>
                    <li><a href="#">Ambassador program</a></li>
                    <li><a href="#">Third Party Ethical Standards</a></li>
                    <li><a href="#">Accessibility Statement</a></li>
                </ul>
            </div>

            <div class="footer-column">
                <h4>CUSTOMER SERVICE</h4>
                <ul>
                    <li><a href="#">Contact Us</a></li>
                    <li><a href="#">Shipping & Returns</a></li>
                    <li><a href="#">Popular FAQs</a></li>
                    <li><a href="#">Find My Order</a></li>
                </ul>
            </div>

            <div class="footer-column">
                <h4>LEGAL</h4>
                <ul>
                    <li><a href="#">Terms and Conditions of Sale</a></li>
                    <li><a href="#">Privacy Policy</a></li>
                    <li><a href="#">Cookie Policy</a></li>
                    <li><a href="#">Terms of Use</a></li>
                </ul>
            </div>

            <div class="footer-social">
                <i class="fa-brands fa-square-instagram"></i>
                <i class="fa-brands fa-linkedin"></i>
                <i class="fa-brands fa-youtube"></i>
            </div>
        </div>

        <div class="footer-bottom">
            <p>© 2025 Make and Up, All Rights Reserved.</p>
            <div class="footer-links">
                <a href="#">Terms & Conditions</a>
                <a href="#">Privacy Policy</a>
            </div>
        </div>
    </footer>

    <script>
        let slideIndex = 1;
        let slideTimer;

        showSlides(slideIndex);
        startAutoSlide();

        function plusSlides(n) {
            showSlides(slideIndex += n);
            resetAutoSlide(); // reset when user clicks
        }

        function showSlides(n) {
            let slides = document.getElementsByClassName("mySlides");

            if (n > slides.length) { slideIndex = 1 }
            if (n < 1) { slideIndex = slides.length }

            // remove active from all
            for (let i = 0; i < slides.length; i++) {
                slides[i].classList.remove("active");
            }

            // add active to current slide
            slides[slideIndex - 1].classList.add("active");
        }

        function startAutoSlide() {
            slideTimer = setInterval(() => {
                plusSlides(1);
            }, 2000);
        }

        function resetAutoSlide() {
            clearInterval(slideTimer);
            startAutoSlide();
        }

    </script>
</body>

</html>