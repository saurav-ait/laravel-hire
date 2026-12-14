<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>Dashboard – HireAisa Workforce</title>

<link rel="preconnect" href="https://fonts.googleapis.com" />
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
<link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&family=Open+Sans:wght@400;600&display=swap" rel="stylesheet" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
<link rel="stylesheet" href="{{ asset('css/dashboard.css') }}" />
</head>
<body class="db-body">

@yield('dashboard-content')


<script>
(function () {
  'use strict';

  /* ── Mobile sidebar ── */
  var sidebar = document.getElementById('dbSidebar');
  var scrim   = document.getElementById('dbScrim');
  var menuBtn = document.getElementById('dbMenuBtn');

  function setSidebar(open) {
    if (!sidebar || !scrim || !menuBtn) return;
    sidebar.classList.toggle('is-open', open);
    scrim.classList.toggle('is-visible', open);
    menuBtn.setAttribute('aria-expanded', open);
  }

  if (sidebar && scrim && menuBtn) {
    menuBtn.addEventListener('click', function () {
      setSidebar(!sidebar.classList.contains('is-open'));
    });
    scrim.addEventListener('click', function () { setSidebar(false); });
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') setSidebar(false);
    });
  }

  /* ── Live search filter for the candidates table ── */
  var search = document.getElementById('dbSearch');
  var rows   = document.querySelectorAll('#dbTable tbody tr');
  var empty  = document.getElementById('dbEmpty');

  if (search && empty) {
    search.addEventListener('input', function () {
      var q = search.value.trim().toLowerCase();
      var shown = 0;
      rows.forEach(function (row) {
        var match = row.textContent.toLowerCase().indexOf(q) !== -1;
        row.style.display = match ? '' : 'none';
        if (match) shown++;
      });
      empty.classList.toggle('is-visible', shown === 0);
    });
  }
})();
</script>

</body>
</html>