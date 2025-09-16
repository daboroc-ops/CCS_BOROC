<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <header>
        <h1>College of Computer Studies</h1>
        <nav>
            <Table>
                <tr>
                    <td><a href="/home">Home</a></td>
                    <td><a href="/about">About</a></td>
                    <td><a href="/contact">Contact</a></td>
                </tr>
            </Table>
        </nav>
    </header>
    <div class="container" style="display: flex; gap: 2rem;">
        <main style="flex: 2;">
            <section>
                <h2>Our Mission</h2>
                <p>We aim to provide the best services to our customers and ensure their satisfaction.</p>
            </section>
            <section>
                <h2>Our Team</h2>
                <p>Our team consists of dedicated professionals who are passionate about their work.</p>
            </section>
        </main>
        <aside class="image-container" style="flex: 1; display: flex; align-items: flex-start; justify-content: flex-end;">
            <img src="{{ asset('images/about.jpg') }}" alt="About Us" style="max-width: 100%; border-radius: 8px;">
        </aside>
    </div>
    <footer>
        <p>&copy; 2025  CCSDept . All rights reserved.</p>
    </footer>
    <script src="js/main.js"></script>
</body>
</html>