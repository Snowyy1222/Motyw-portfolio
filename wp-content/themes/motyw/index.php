<?php get_header(); ?>

<main>
        <section id="hero">
            <h1>Sebastian Nowak</h1>
            <p>Początkujący Front-end developer</p>
<img src="<?php echo get_template_directory_uri(); ?>/ikony/awatar.png" alt="zdjecie" class="zdjecie">
        </section>
        <section id="omnie">
            <h2>O mnie - informacje</h2>
            <p>Jestem uczniem klasy 4 technikum o profilu technik programista, uczę się tworzyć strony internetowe w
                <br>
                HTML, CSS i JavaScript. Staram się pisać czytelne oraz poprawne kody.</p>
            <p>Lubię uczyć się nowych rzeczy związanym z programowaniem i poprawiać moje umiejętności</p>
            <p>tworze proste strony internetowe, żeby zdobywać doświadczenie i być lepszym w tym co robie.</p>
        </section>
        <section id="zainteresowania">
            <h2>Zainteresowania</h2>
            <p>Poza programowaniem interesuje się również aktywnym trybem życia. <br> Regularnie chodzę na siłownie.
            </p>
            <p> Lubie długie spacery oraz dbanie o zdrowe odżywianie.</p>
        </section>
        <section id="kontakt">
            <form>
                <h2>Kontakt</h2>
                <label for="imie">imię </label>
                <input id="imie" type="text">
                <label for="email">email </label>
                <input id="email" type="email">
                <label for="wiadomosc">wiadomość </label>
                <input id="wiadomosc" type="text">
                <button type="submit">Wyślij</button>
            </form>
        </section>
    </main>

<?php get_footer(); ?>