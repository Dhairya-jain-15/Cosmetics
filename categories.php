<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Categories</title>
    <!-- for font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&display=swap" rel="stylesheet">
    <link rel="shortcut icon" href="logo.png" type="image/x-icon">
    <!-- end -->
    <style>
        html{
            background-color:bisque;
        }
        body {
            margin: 0px;
            padding: 0;
            box-sizing: border-box;
            background-color: white;
        }
        #main {
            background-color: bisque;
             display: flex;
            flex-direction: row;
            width: 100%;
        }

        .currentprodpart  {
            font-family: "Bebas Neue", sans-serif;
            font-size: 40px;
            margin-top: 0px;
            margin-bottom: 0px;
            padding: 15px 0px 10px 10px;
            font-weight: 100;
            background-color: bisque;
        }
        .currentprodpart a{
            text-decoration: none;
            color:black;
        }
        .left-sidebar {
            list-style: none;
            width: 126%;
            border-radius: 25px;
            display: flex;
            flex-direction: column;
            gap: 0.5px;
        }

        .left-sidebar ul {
            padding-left: 5%;
        }

        .left-sidebar li {
            list-style: none;
            padding: 14px 20px 7px 20px;
            background-color: white;
            margin: 2px 0px 5px 5px;
            border-radius: 10px;
            font-family: "Bebas Neue", sans-serif;
            position: relative;
        }

        .left-sidebar li a {
            text-decoration: none;
            color: black;
            display: flex;
            align-items: center;
            justify-content: space-between;
            max-height: 20px;
            font-size: 20px;
        }

        .left-sidebar li:hover {
            background-color: rgb(123 94 33);
            cursor: pointer;
        }

        .dropdown-content {
            display: none;
            flex-direction: column;
            margin-top: 5px;
            margin-left: 10px;
            padding-left: 10px;
            border-left: 2px solid #ccc;
        }

        .dropdown.active .dropdown-content {
            display: flex;
            width: 95%;
        }

        #content {
            background-color: bisque;
            display: flex;
            flex-wrap: wrap;
            height: fit-content;
            gap: 20px;
            padding-bottom: 100px;
            font-family: "Bebas Neue", sans-serif;
            padding: 21px 0px 43px 68px;
        }

        #content .newat-c1 {
            padding-bottom: 25px;
            background-color: white;
        }

        .newat-c1 h2 {
            margin-left: 10px;
            font-size: 30px;
            margin-bottom: 7px;
        }

        .newat-c1 h4 {
            margin-left: 10px;
            font-size: 25px;
            margin-top: 0px;
            margin-bottom: 10px;
        }

        .newat-c1 p {
            margin-left: 10px;
            font-size: 15px;
            margin-top: 0px;
            word-wrap: normal;
        }

        .newat-c1 img {
            max-width: 400px;
            aspect-ratio: 3/2;
            object-fit: contain;
        }

        .newat-c1 input {
            margin-left: 10px;
            padding: 10px;
            border: 1px solid;
            width: 94%;
            font-family: "Bebas Neue", sans-serif;
            font-size: 17px;
        }

        .newat-c1 input:hover {
            border: 1px solid black;
            background-color: bisque;
            cursor: pointer;
            transition: ease-in-out 0.5s;
        }
    </style>
</head>

<body>
    <?php include_once("./nav.php")?>
    <div class="currentprodpart" id="breadcrumb">
    <a href="#">Category ❯</a>  <span id="current-section"></span>
    </div>

    <section id="main">
        <section id="sidebar">
            <div class="left-sidebar">
                <ul>
                    <li class="dropdown">
                        <a href="#Lips" id="dropdown-toggle" class="breadcrumb-link" data-level="1">LIPS <p>❯</p></a> 
                        <ul class="dropdown-content">
                            <li><a class="breadcrumb-link" data-level="2" href="#Lipsticks">Lipsticks</a></li>
                            <li><a class="breadcrumb-link" data-level="2" href="#Lip Gloss">Lip Gloss</a></li>
                            <li><a class="breadcrumb-link" data-level="2" href="#Lip Liner">Lip Liner</a></li>
                            <li><a class="breadcrumb-link" data-level="2" href="#Lip Balms">Lip Balms</a></li>
                            <li><a class="breadcrumb-link" data-level="2" href="#Liquid lipstick">Liquid lipstick</a></li>
                        </ul>
                    </li>
                    <li class="dropdown">
                        <a href="#Face" id="dropdown-toggle"class="breadcrumb-link" data-level="1">FACE <p>❯</p> </a>
                        <ul class="dropdown-content">
                            <li><a class="breadcrumb-link" data-level="2" href="#Foundation">Foundation</a></li>
                            <li><a class="breadcrumb-link" data-level="2" href="#Primer">Primer</a></li>
                            <li><a class="breadcrumb-link" data-level="2" href="#Blush">Blush</a></li>
                            <li><a class="breadcrumb-link" data-level="2" href="#Highlighter">Highlighter</a></li>
                            <li><a class="breadcrumb-link" data-level="2" href="#Consealer">Consealer</a></li>
                            <li><a class="breadcrumb-link" data-level="2" href="#Compact">Compact</a></li>
                            <li><a class="breadcrumb-link" data-level="2" href="#Setting Sprays">Setting Sprays</a></li>
                            <li><a class="breadcrumb-link" data-level="2" href="#Face Pallets">Face Pallets</a></li>
                        </ul>
                    </li>
                    <li class="dropdown">
                        <a href="#Eyes" id="dropdown-toggle" class="breadcrumb-link" data-level="1">EYES <p>❯</p></a>
                        <ul class="dropdown-content">
                            <li><a class="breadcrumb-link" data-level="2" href="#Eye Shadows">Eye Shadows</a></li>
                            <li><a class="breadcrumb-link" data-level="2" href="#Eye primers">Eye primers</a></li>
                            <li><a class="breadcrumb-link" data-level="2" href="#Mascaras">Mascaras</a></li>
                            <li><a class="breadcrumb-link" data-level="2" href="#Eye Liner">Eye Liner</a></li>
                            <li><a class="breadcrumb-link" data-level="2" href="#Eye Brows & lashes">Eye Brows & lashes</a></li>
                        </ul>
                    </li>
                    <li class="dropdown"><a href="#Tools" class="breadcrumb-link" id="dropdown-toggle" data-level="1" style="gap: 45px;">TOOLS
                            <p>❯</p>
                        </a>
                        <ul class="dropdown-content">
                            <li><a class="breadcrumb-link" data-level="2" href="#Lip Brush">Lip Brush</a></li>
                            <li><a class="breadcrumb-link" data-level="2" href="#Face Brush">Face Brush</a></li>
                            <li><a class="breadcrumb-link" data-level="2" href="#Eye Brush">Eye Brush</a></li>
                            <li><a class="breadcrumb-link" data-level="2" href="#Bags">Bags</a></li>
                        </ul>
                    </li>
                    <li class="dropdown"><a href="#Body" class="breadcrumb-link" id="dropdown-toggle" data-level="1" >BODY <p>❯</p></a>
                        <ul class="dropdown-content">
                            <li><a class="breadcrumb-link" data-level="2" href="#Body makeup">Body makeup</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </section>
        <section id="content">
            <div class="newat-c1">
            <a href=""><img src="images/lip/matte_lipstick.jpg"></a>
            <h2>Matte lipstick</h2>
            <h4>₹299</h4>
            <p>Rich matte finish, long-lasting.</p>
            <input type="button" value="Add to cart">
        </div>
        <div class="newat-c1">
            <a href=""><img src="images/foundation/liquid_foundation.jpg"></a>
            <h2>liquid foundation</h2>
            <h4>₹499</h4>
            <p>Full coverage, natural look.</p>
            <input type="button" value="Add to cart">
        </div>
        <div class="newat-c1">
            <a href=""><img src="images/lip/creamy_lipstick.jpg" ></a>
            <h2>Creamy lipstick</h2>
            <h4>₹249</h4>
            <p>Smooth and moisturizing texture.</p>
            <input type="button" value="Add to cart">
        </div>
            <div class="newat-c1">
                <a href=""><img src="images/test1.jpeg" style="width:100%"></a>
                <h2>Product name</h2>
                <h4>₹188</h4>
                <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. A, sed.</p>
                <input type="button" value="Add to cart">
            </div>
            <div class="newat-c1">
                <a href=""><img src="images/test2.jpeg" style="width:100%"></a>
                <h2>Product name</h2>
                <h4>₹188</h4>
                <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. A, sed.</p>
                <input type="button" value="Add to cart">
            </div>
            <div class="newat-c1">
                <a href=""><img src="images/test1.jpeg" style="width:100%"></a>
                <h2>Product name</h2>
                <h4>₹188</h4>
                <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. A, sed.</p>
                <input type="button" value="Add to cart">
            </div>
        </section>
    </section>

    <script>
document.querySelectorAll("#dropdown-toggle").forEach(toggle => {
    toggle.addEventListener("click", function (e) {
        e.preventDefault();
        this.parentElement.classList.toggle("active");
    });
});

document.querySelectorAll(".dropdown-content li a").forEach(link => {
    link.addEventListener("click", function (e) {
        e.preventDefault();
        const category = this.textContent.trim();
        const content = document.getElementById("content");

        // Fetch products from PHP
        fetch(`fetch_products.php?category=${encodeURIComponent(category)}`)
        .then(res => res.json())
        .then(data => {
            content.innerHTML = ""; // Clear old cards
            if (data.length === 0) {
                content.innerHTML = `<p style='padding:20px;'>No products found for ${category}</p>`;
                return;
            }
            data.forEach(p => {
                const card = document.createElement("div");
                card.className = "newat-c1";
                card.innerHTML = `
                    <img src="${p.prod_img}" alt="${p.prod_name}" style="width:100%">
                    <h2>${p.prod_name}</h2>
                    <h4>₹${p.prod_price}</h4>
                    <p>${p.prod_desc}</p>
                    <input type="button" value="Add to cart"> `;
                content.appendChild(card);
            });
        })
        .catch(err => {
            console.error(err);
            content.innerHTML = `<p style='padding:20px;color:red;'>Error loading products</p>`;
        });
    });
});

const links = document.querySelectorAll('.breadcrumb-link');
const display = document.getElementById('current-section');

let trail = {}; // store levels

links.forEach(link => {
    link.addEventListener('click', function (e) {
           e.preventDefault();   
        const level = parseInt(this.dataset.level);
        const text = this.textContent.trim();

        // Update/add this level
        trail[level] = text;

        // Remove lower levels when a higher level is clicked
        Object.keys(trail).forEach(lvl => {
            // Remove any item that is deeper OR same level except current one
if (parseInt(lvl) >= level && parseInt(lvl) !== level) delete trail[lvl];
// Always overwrite same level
trail[level] = text;

        });
        // Build breadcrumb string
        const finalPath = Object.keys(trail)
            .sort((a, b) => a - b)
            .map(lvl => trail[lvl])
            .join(' ❯ ');

        display.textContent = finalPath;
    });
});


</script>
</body>
</html>

