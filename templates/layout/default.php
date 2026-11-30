<?php
/**
 * @var \App\View\AppView $this
 */
use Cake\Core\Configure;

$this->assign('title', 'Sky Edge Travel & Visa Services');
$gaMeasurementId = (string)Configure::read('GoogleAnalytics.measurementId');
?>
<!DOCTYPE html>
<html lang="en">
<head>
<?php if ($gaMeasurementId !== '') : ?>
    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=<?= h(rawurlencode($gaMeasurementId)) ?>"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        gtag('config', <?= json_encode($gaMeasurementId) ?>);
    </script>
<?php endif; ?>
    <?= $this->Html->charset() ?>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Professional travel, visa, immigration, passport and holiday package services.">
    <title><?= $this->fetch('title') ?></title>
    <?= $this->Html->meta('icon', $this->Url->image('SkyEdge-Logo.png')) ?>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500;600;700;800&family=Open+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <?= $this->Html->css(['custom']) ?>

    <?= $this->fetch('meta') ?>
    <?= $this->fetch('css') ?>
</head>
<body>
    <?= $this->Flash->render() ?>
    <?= $this->fetch('content') ?>

    <script src="https://code.jquery.com/jquery-3.12.4.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <?= $this->Html->script('custom') ?>
    <?= $this->fetch('script') ?>
</body>
</html>
