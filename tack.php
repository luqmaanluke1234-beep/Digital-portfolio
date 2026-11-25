<?php
$name = $_POST["name"] ?? "";
$email = $_POST["email"] ?? "";
$subject = $_POST["subject"] ?? "";
$contact_method = $_POST["contact_method"] ?? "";
$message = $_POST["message"] ?? "";
?>

<!DOCTYPE html>
<html lang="sv">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Bekräftelse på kontaktformuläret">
    <title>Tack - Digital Portfolio</title>
    <link rel="stylesheet" href="css/style.css">
    <script src="js/script.js" defer></script>
</head>

<body>

    <header class="header">
        <nav class="navigation" aria-label="Huvudmeny">
            <ul class="navigation__list">
                <li><a href="index.html">Startsida</a></li>
                <li><a href="om-mig.html">Om mig</a></li>
                <li><a href="kompetenser.html">Kompetenser</a></li>
                <li><a href="projekt.html">Projekt</a></li>
                <li><a href="utbildning.html">Utbildning</a></li>
                <li><a href="kontakt.html">Kontakt</a></li>
            </ul>
        </nav>
    </header>

    <main class="main">
        <section class="confirmation">

            <h1 class="confirmation__title">Tack!</h1>

            <p class="confirmation__text">
                Hej <?php echo htmlspecialchars($name); ?>!
                Tack för ditt meddelande.
            </p>

            <h2>Dina uppgifter</h2>

            <p>
                Namn: <?php echo htmlspecialchars($name); ?>
            </p>

            <p>
                E-post: <?php echo htmlspecialchars($email); ?>
            </p>

            <p>
                Ämne: <?php echo htmlspecialchars($subject); ?>
            </p>

            <p>
                Kontaktmetod: <?php echo htmlspecialchars($contact_method); ?>
            </p>

            <p>
                Meddelande: <?php echo htmlspecialchars($message); ?>
            </p>

            <a class="confirmation__link" href="index.html">
                Tillbaka till startsidan
            </a>

        </section>
    </main>

    <footer class="footer">
        <p class="footer__text">
            &copy; 2026 Digital Portfolio
        </p>
    </footer>

</body>
</html>