<?php 
include('config.php'); 

// Consulta a la base de datos para obtener las plataformas activas
try {
    $stmt = $pdo->query("SELECT * FROM plataformas WHERE activo = 1 ORDER BY orden ASC");
    $plataformas = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Error al conectar con la base de datos: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    
    <title><?php echo $page_title; ?></title>
    
    <meta name="description" content="Guía actualizada 2026: Los mejores enlaces de referidos, bonos y faucets cripto verificados para ganar Bitcoin y otras monedas gratis.">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="<?php echo $site_url; ?>"> <meta property="og:title" content="<?php echo $page_title; ?>">
    <meta property="og:description" content="Maximiza tus ganancias con nuestra selección de plataformas cripto verificadas.">
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?php echo $site_url; ?>">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="estilos.css">

    <script async src="https://www.googletagmanager.com/gtag/js?id=<?php echo $analytics_id; ?>"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());
      gtag('config', '<?php echo $analytics_id; ?>');
    </script>

    <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=<?php echo $adsense_client_id; ?>" crossorigin="anonymous"></script>

    <script type="application/ld+json">
    {
    "@context": "https://schema.org",
    "@type": "CollectionPage",
    "name": "<?php echo $page_title; ?>",
    "description": "Lista curada de los mejores bonos y grifos cripto en 2026.",
    "mainEntity": {
        "@type": "ItemList",
        "itemListElement": [
        <?php foreach ($plataformas as $index => $p): ?>
        {
            "@type": "ListItem",
            "position": <?php echo $index + 1; ?>,
            "name": "<?php echo $p['nombre']; ?>",
            "url": "<?php echo $p['link']; ?>"
        }<?php echo ($index < count($plataformas) - 1) ? ',' : ''; ?>
        <?php endforeach; ?>
        ]
    }
    }
    </script>
</head>
<body class="bg-light">

    <nav class="navbar navbar-dark bg-dark shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="/"><?php echo $site_name; ?></a>
        </div>
    </nav>

    <header class="main-hero py-5 text-center">
        <div class="container py-4">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <h1 class="display-4 fw-bold text-white mb-3"><?php echo $header_title; ?></h1>
                    <p class="lead text-white-50 mb-0"><?php echo $header_subtitle; ?></p>
                </div>
            </div>
        </div>
    </header>

    <main class="container my-5">
        
        <div class="ads-container text-center py-3 bg-white rounded shadow-sm mb-5" style="min-height: 120px;">
            <small class="text-uppercase text-muted d-block mb-2" style="font-size: 10px;">Publicidad</small>
            <ins class="adsbygoogle"
                 style="display:block"
                 data-ad-client="<?php echo $adsense_client_id; ?>"
                 data-ad-slot="1234567890" 
                 data-ad-format="auto"
                 data-full-width-responsive="true"></ins>
            <script>(adsbygoogle = window.adsbygoogle || []).push({});</script>
        </div>

        <section class="row g-4 justify-content-center" aria-label="Listado de Referidos">
            <?php foreach ($plataformas as $p): ?>
            <article class="col-12 col-md-6 col-lg-4">
                <div class="card h-100 border-0 shadow-sm card-crypto">
                    <div class="card-accent" style="background-color: <?php echo $p['color']; ?>;"></div>
                    
                    <?php if(!empty($p['simbolo'])): ?>
                        <div class="crypto-badge shadow-sm"><?php echo htmlspecialchars($p['simbolo']); ?></div>
                    <?php endif; ?>

                    <div class="card-body p-4 d-flex flex-column">
                        <div class="d-flex align-items-center mb-3">
                            <div class="icon-box me-3" style="background-color: <?php echo $p['color']; ?>20; color: <?php echo $p['color']; ?>;">
                                <i class="bi bi-currency-bitcoin"></i>
                            </div>
                            <h2 class="h5 fw-bold mb-0 text-dark"><?php echo htmlspecialchars($p['nombre']); ?></h2>
                        </div>

                        <p class="card-description text-muted mb-4">
                            <?php echo htmlspecialchars($p['descripcion']); ?>
                        </p>

                        <div class="mt-auto">
                            <a href="<?php echo htmlspecialchars($p['link']); ?>" 
                               target="_blank" 
                               rel="nofollow noopener" 
                               class="btn btn-premium w-100 d-flex justify-content-between align-items-center shadow-sm"
                               style="--brand-color: <?php echo $p['color']; ?>;">
                                <span><?php echo htmlspecialchars($p['texto_boton']); ?></span>
                                <i class="bi bi-arrow-right-short fs-4"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </article>
            <?php endforeach; ?>
        </section>

        <div class="text-center mt-5 py-4">
            <ins class="adsbygoogle"
                 style="display:block"
                 data-ad-client="<?php echo $adsense_client_id; ?>"
                 data-ad-slot="0987654321"
                 data-ad-format="auto"
                 data-full-width-responsive="true"></ins>
            <script>(adsbygoogle = window.adsbygoogle || []).push({});</script>
        </div>

    </main>

    <footer class="bg-dark text-white py-5 mt-5">
        <div class="container text-center">
            <p class="small mb-0 opacity-75"><?php echo $footer_text; ?></p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.querySelectorAll('.btn-premium').forEach(button => {
            button.addEventListener('click', function() {
                gtag('event', 'click_afiliado', {
                    'platform_name': this.closest('.card-body').querySelector('h2').innerText
                });
            });
        });
    </script>
</body>
</html>