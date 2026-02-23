<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
    .newsletter-form input[type="email"] {
        height: 40px;
        font-size: 16px;
        padding: 5px 10px;
    }

    .newsletter-form button {
        height: 40px;
        font-size: 16px;
        padding: 5px 15px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    </style>
</head>

<body>
    <!-- footer.php -->
    <footer class="bg-dark text-white mt-5 p-3 text-center">
        <h5>Subscribe to Our Newsletter</h5>
        <p>Stay updated with our latest news and offers.</p>
        <form id="subscribeForm" class="d-flex justify-content-center newsletter-form">
            <input type="email" name="email" id="email" class="form-control w-25 me-2" placeholder="Enter your email" required >
            <div id="msg"></div>
            <button type="submit" name="subscribe" class="btn btn-primary">Subscribe</button>
        </form>
        <p class="mt-3">© 2025 Stationery Shop. All Rights Reserved.</p>
    </footer>
    <div id="msg"></div>

    <script>
    document.getElementById("subscribeForm").addEventListener("submit", function(e) {
        e.preventDefault();

        let formData = new FormData(this);

        fetch("u_subscribe.php", {
                method: "POST",
                body: formData
            })
            .then(response => response.text())
            .then(data => {
                document.getElementById("msg").innerHTML = data;
                document.getElementById("email").value = ""; // clear input
            });
    });
    </script>
</body>

</html>