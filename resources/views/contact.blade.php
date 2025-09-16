<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container">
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
        <main>
            <section>
                <h2>Get in Touch</h2>
                <form action="#" method="post">
                    <label for="name">Name:</label>
                    <input type="text" id="name" name="name" required>
                    
                    <label for="email">Email:</label>
                    <input type="email" id="email" name="email" required>
                    
                    <label for="message">Message:</label>
                    <textarea id="message" name="message" required></textarea>
                    
                    <button type="submit">Send Message</button>
                </form>
            </section>
        </main>
        <footer>
            <p>&copy; 2025  CCSDept . All rights reserved.</p>
        </footer>
    </div>
    <script src="js/main.js"></script>
</body>
</html>