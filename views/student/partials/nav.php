<nav class="topnav">
  <a href="/student/home/"       class="<?= $activeNav === 'home'      ? 'active' : '' ?>">Dashboard</a>
  <a href="/student/lost-items/" class="<?= $activeNav === 'lost'      ? 'active' : '' ?>">Lost Item Report</a>
  <a href="/student/found-posts/" class="<?= $activeNav === 'found'     ? 'active' : '' ?>">Found Item Post</a>
  <a href="/student/claims/"     class="<?= $activeNav === 'claims'    ? 'active' : '' ?>">Search &amp; Claim</a>
  <a href="/student/matching/"   class="<?= $activeNav === 'matching'  ? 'active' : '' ?>">Matches</a>
  <a href="/student/profile/"    class="<?= $activeNav === 'profile'   ? 'active' : '' ?>">Profile</a>
</nav>
