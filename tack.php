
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

    <header class="site-banner">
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

    <main class="page-layout">
        <section class="confirmation-card">

            <h1 class="confirmation-card__title">Tack!</h1>

            <p class="confirmation-card__description">
                Hej <?php echo htmlspecialchars($name); ?>!
                Tack för ditt meddelande.
            </p>

            <h2 class="confirmation-card__subtitle">
                Dina uppgifter
            </h2>

            <p class="confirmation-card__detail">
                Namn: <?php echo htmlspecialchars($name); ?>
            </p>

            <p class="confirmation-card__detail">
                E-post: <?php echo htmlspecialchars($email); ?>
            </p>

            <p class="confirmation-card__detail">
                Ämne: <?php echo htmlspecialchars($subject); ?>
            </p>

            <p class="confirmation-card__detail">
                Kontaktmetod: <?php echo htmlspecialchars($contact_method); ?>
            </p>

            <p class="confirmation-card__detail">
                Meddelande: <?php echo htmlspecialchars($message); ?>
            </p>

            <a class="confirmation-card__return-link" href="index.html">
                Tillbaka till startsidan
            </a>

        </section>
    </main>

    <footer class="site-footer">
        <p class="site-footer__copyright">
            &copy; 2026 Digital Portfolio
        </p>
    </footer>

</body>
</html>
