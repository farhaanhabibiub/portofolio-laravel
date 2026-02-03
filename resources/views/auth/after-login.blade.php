<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Masuk...</title>
</head>

<body>
    <script>
        // Reset data “default akun baru”
        // Cart
        localStorage.removeItem("cartItems");
        localStorage.removeItem("cartCount");

        // Wishlist (kalau kamu masih pakai localStorage juga)
        localStorage.removeItem("wishlistItems");
        localStorage.removeItem("wishlistCount");

        // Balik ke home
        window.location.href = "{{ route('home') }}";
    </script>
</body>

</html>