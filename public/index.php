<?php
require_once __DIR__ . '/../dao/NoticiesDao.php';
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Slim\Factory\AppFactory;


require __DIR__ . '/../vendor/autoload.php';

$app = AppFactory::create();

$dbPath = __DIR__ . '/../db/db.sqlite';
$db = new SQLite3($dbPath);
$dao = new NoticiesDao($db);

$app->get('/', function (Request $request, Response $response) use ($dao) {
    $musics = $dao->getAllMusics();
    $musicList = '';
    foreach ($musics as $m) {
        $music = "<li>
            <a class='music-card' href='/music/{$m['id']}'>
                <strong>{$m['nombre']}</strong>
                <p>{$m['biografia']}</p>
            </a>
        </li>";
        $musicList .= $music;
    }
    $htmlContent = '<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="/css/styles.css">
</head>
<body>
    <div class="container">
        <h1 class="main-title">Music Directory</h1>
        <ul class="music-list">
            ' . $musicList . '
        </ul>
    </div>
</body>
</html>';
    $response->getBody()->write($htmlContent);
    return $response->withHeader('Content-Type', 'text/html');
});

$app->get('/music/{id:[0-9]+}', function (Request $request, Response $response, array $args) use ($dao) {
    $musics = $dao->getMusic((int) $args['id']);
    $m = $musics[0];
    $data = [
        'nom' => $m['nombre'],
        'bio' => $m['biografia'],
        'img' => $m['imagen_url'],
        'web' => $m['web_oficial'],
        'yt' => $m['youtube_embed_url']
    ];
    $htmlContent = '<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perfil de ' . $m['nombre'] . '</title>
    <link rel="stylesheet" href="/css/styles.css">
</head>
<body>
    <div class="container">
        <a href="/" class="btn-back">← Tornar al llistat</a>
        
        <article class="detail-view">
            <img class="detail-img" src="' . $m['imagen_url'] . '" alt="' . $m['nombre'] . '">
            
            <div class="detail-content">
                <h1 class="main-title">' . $m['nombre'] . '</h1>
                <p class="bio">' . $m['biografia'] . '</p>
                
                <a href="' . $m['web_oficial'] . '" class="btn-web" target="_blank">Web Oficial</a>
                
                <div class="video-wrapper">
                    <iframe src="' . $m['youtube_embed_url'] . '" allowfullscreen></iframe>
                </div>
            </div>
        </article>
    </div>
</body>
</html>';
    $response->getBody()->write($htmlContent);
    return $response->withHeader('Content-Type', 'text/html');
});

$app->run();
