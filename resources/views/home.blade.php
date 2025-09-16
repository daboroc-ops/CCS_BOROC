<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home - Mock Website</title>
    <link rel="stylesheet" href="{{ asset('styles.css') }}">
</head>
<body>  
   <header>
       <h1>College Of Computer Studies</h1>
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
            <p>This is the official website of College of Computer Studies department .</p>
</br>
</br>
        </section>
        <section>
            <h2>Our Services</h2>
            <p>We offer a variety of programs to help you achieve your goals.</p>
            <h1> -BSIT- | -BSCS- | -BLIS- | -BSIS- </h1>
           </Table>
        </section>
    </main>
    <aside class="image-container" style="flex: 1; display: flex; align-items: flex-start; justify-content: flex-end;">
        <img src="{{ asset('images/home.png') }}" alt="Home Image" style="width: 70%; border-radius: 35px;">
    </aside>
</div>
    <footer>
        <p>&copy; 2025  CCSDept . All rights reserved.</p>
    </footer>
   
    <script src="js/main.js"></script>
</body>
</html>