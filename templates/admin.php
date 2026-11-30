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
<a class="navbar-brand" href="/admin/settings">Ecommerce</a>
<a class="btn btn-outline-light btn-sm" href="/"><?= $escape($translate('View Site')) ?></a>
</header>
<div class="container-fluid"><div class="row">
<aside class="col-lg-3 col-xl-2 bg-white border-end p-3">
<details open class="mb-3"><summary class="fw-semibold"><?= $escape($translate('Settings')) ?></summary>
<a class="nav-link active text-primary py-2" aria-current="page" href="/admin/settings"><?= $escape($translate('General Settings')) ?></a>
</details>
<form method="post" action="/admin/logout"><input type="hidden" name="csrf" value="<?= $escape($csrf) ?>"><button class="btn btn-outline-secondary btn-sm"><?= $escape($translate('Log Out')) ?></button></form>
</aside>
<main class="col-lg-9 col-xl-10 p-3 p-md-4">
<div class="card shadow-sm"><div class="card-body">
<?php else: ?>
<main class="container py-5"><div class="card shadow-sm mx-auto col-md-6 col-lg-4"><div class="card-body">
<?php endif; ?>
<h1><?= $escape($translate($path === 'login' ? 'Log In' : 'General Settings')) ?></h1>
<?php if ($error !== ''): ?><div class="alert alert-danger"><?= $escape($error) ?></div><?php endif; ?>
<?php if ($path === 'login'): ?>
<form method="post"><input type="hidden" name="csrf" value="<?= $escape($csrf) ?>">
<label class="form-label"><?= $escape($translate('Email')) ?><input class="form-control" type="email" name="email" required></label>
<label class="form-label d-block"><?= $escape($translate('Password')) ?><input class="form-control" type="password" name="password" required></label>
<button class="btn btn-primary"><?= $escape($translate('Log In')) ?></button></form>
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

<?php endif; ?></div></div></main><?php if ($path !== 'login'): ?></div></div><?php endif; ?></body></html>
