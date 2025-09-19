<nav id="topnav">
    <ul>

        <li class="<?= url_path_matches("/") ? "selected" : "" ?>"><a href="/">Home</a></li>
        <li class="<?= url_path_matches("/comingsoon") ? "selected" : "" ?>"><a href="/comingsoon">Coming Soon</a></li>
        <li class="<?= url_path_matches("/highscores") ? "selected" : "" ?>"><a href="/highscores">High Scores</a></li>
    </ul>
</nav>