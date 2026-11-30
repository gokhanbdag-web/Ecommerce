<?php
declare(strict_types=1);
/** @var callable $escape */
/** @var callable $translate */
?><!doctype html><html lang="<?= $escape(substr($values['site_language'] ?? 'en_US',0,2)) ?>"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= $escape($translate('Settings')) ?> | Ecommerce</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"></head>
<body class="bg-light">
<?php if ($path !== 'login'): ?>
<header class="navbar navbar-dark bg-dark px-3">
<button class="navbar-toggler d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#admin-sidebar" aria-controls="admin-sidebar" aria-label="<?= $escape($translate('Overview')) ?>"><span class="navbar-toggler-icon"></span></button>
<a class="navbar-brand" href="/admin/dashboard">Ecommerce</a>
<a class="btn btn-outline-light btn-sm" href="/"><?= $escape($translate('View Site')) ?></a>
</header>
<div class="container-fluid"><div class="row">
<aside class="offcanvas-lg offcanvas-start col-lg-3 col-xl-2 bg-white border-end" tabindex="-1" id="admin-sidebar" aria-labelledby="admin-sidebar-title">
<div class="offcanvas-header">
<h2 class="offcanvas-title h5" id="admin-sidebar-title"><?= $escape($translate('Overview')) ?></h2>
<button type="button" class="btn-close" data-bs-dismiss="offcanvas" data-bs-target="#admin-sidebar" aria-label="<?= $escape($translate('Overview')) ?>"></button>
</div>
<div class="offcanvas-body d-block p-3">
<nav aria-label="<?= $escape($translate('Overview')) ?>">
<a class="nav-link py-2 <?= $path === 'dashboard' ? 'text-primary fw-bold' : '' ?>" href="/admin/dashboard"><?= $escape($translate('Dashboard')) ?></a>
<div class="accordion accordion-flush" id="admin-navigation">
<?php foreach (['Content'=>['Pages','Blog'],'Commerce'=>['Products','Orders','Warehouses'],'Appearance'=>['Theme Settings'],'Users'=>['User Management'],'Integrations'=>['Marketplace Integrations']] as $group => $items): ?>
<details class="accordion-item py-2"><summary class="fw-semibold"><?= $escape($translate($group)) ?></summary>
<?php foreach ($items as $item): ?><div class="small text-secondary py-1 ps-2"><?= $escape($translate($item)) ?> <span class="badge text-bg-light"><?= $escape($translate('Planned')) ?></span></div><?php endforeach; ?>
</details>
<?php endforeach; ?>
<details <?= $path === 'settings' ? 'open' : '' ?> class="accordion-item py-2"><summary class="fw-semibold"><?= $escape($translate('Settings')) ?></summary>
<a class="nav-link active text-primary py-2" <?= $path === 'settings' ? 'aria-current="page"' : '' ?> href="/admin/settings"><?= $escape($translate('General Settings')) ?></a>
</details></div></nav>
<form method="post" action="/admin/logout" class="mt-3"><input type="hidden" name="csrf" value="<?= $escape($csrf) ?>"><button class="btn btn-outline-secondary btn-sm"><?= $escape($translate('Log Out')) ?></button></form>
</div></aside>
<main class="col-lg-9 col-xl-10 p-3 p-md-4">
<div class="card shadow-sm"><div class="card-body">
<?php else: ?>
<main class="container py-5"><div class="card shadow-sm mx-auto col-md-6 col-lg-4"><div class="card-body">
<?php endif; ?>
<h1><?= $escape($translate($path === 'login' ? 'Log In' : ($path === 'dashboard' ? 'Dashboard' : 'General Settings'))) ?></h1>
<?php if ($error !== ''): ?><div class="alert alert-danger"><?= $escape($translate($error)) ?></div><?php endif; ?>
<?php if ($path === 'login'): ?>
<form method="post"><input type="hidden" name="csrf" value="<?= $escape($csrf) ?>">
<label class="form-label"><?= $escape($translate('Email')) ?><input class="form-control" type="email" name="email" required></label>
<label class="form-label d-block"><?= $escape($translate('Password')) ?><input class="form-control" type="password" name="password" required></label>
<button class="btn btn-primary"><?= $escape($translate('Log In')) ?></button></form>
<?php elseif ($path === 'dashboard'): ?>
<p><?= $escape($translate('Welcome to the administration panel.')) ?></p>
<a class="btn btn-primary" href="/admin/settings"><?= $escape($translate('General Settings')) ?></a>
<?php else: ?>
<form method="post"><input type="hidden" name="csrf" value="<?= $escape($csrf) ?>">
<?php foreach (['site_title'=>'Site Title','site_description'=>'Tagline','site_email'=>'Administration Email','site_timezone'=>'Timezone'] as $key=>$label): ?>
<div class="mb-3"><label class="form-label"><?= $escape($translate($label)) ?><input class="form-control" name="<?= $escape($key) ?>" value="<?= $escape((string) ($values[$key] ?? '')) ?>"></label></div>
<?php endforeach; ?>
<div class="mb-3"><label class="form-label"><?= $escape($translate('Site Language')) ?><select class="form-select" name="site_language">
<?php foreach (['en_US'=>'English (United States)','tr_TR'=>'Turkish (Türkiye)'] as $locale=>$label): ?>
<option value="<?= $locale ?>" <?= ($values['site_language'] ?? 'en_US') === $locale ? 'selected' : '' ?>><?= $escape($translate($label)) ?></option>
<?php endforeach; ?></select></label></div>
<button class="btn btn-primary"><?= $escape($translate('Save Changes')) ?></button></form>

<?php endif; ?></div></div></main><?php if ($path !== 'login'): ?></div></div><?php endif; ?><?php if ($path !== 'login'): ?><script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script><?php endif; ?></body></html>
