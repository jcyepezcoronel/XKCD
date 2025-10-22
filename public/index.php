<?php

use App\FavoriteRepository;
use App\Logger;
use App\XkcdService;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Slim\Factory\AppFactory;

require __DIR__ . '/../vendor/autoload.php';

$logger = new Logger(__DIR__ . '/../logs/app.log');
$xkcdService = new XkcdService($logger);
$favorites = new FavoriteRepository(__DIR__ . '/../data/favorites.db', $logger);

$app = AppFactory::create();
$app->addRoutingMiddleware();
$errorMiddleware = $app->addErrorMiddleware(true, true, true);
$errorMiddleware->setDefaultErrorHandler(function (Request $request, Throwable $exception, bool $displayErrorDetails) use ($app, $logger) {
    $logger->error('Unhandled error', ['message' => $exception->getMessage()]);
    $response = $app->getResponseFactory()->createResponse();
    $response->getBody()->write('Algo salió mal. Intenta de nuevo más tarde.');
    return $response->withStatus(500);
});

$app->get('/', function (Request $request, Response $response) use ($xkcdService) {
    $params = $request->getQueryParams();
    $error = null;

    try {
        $latest = $xkcdService->getComic();
    } catch (\Exception $e) {
        $latest = null;
        $error = $e->getMessage();
    }

    $comic = null;
    if ($latest !== null) {
        $targetId = null;
        if (!empty($params['random'])) {
            $targetId = random_int(1, (int) $latest['num']);
        } elseif (!empty($params['id'])) {
            $targetId = (int) $params['id'];
        }

        if ($targetId === null) {
            $comic = $latest;
        } else {
            if ($targetId < 1 || $targetId > (int) $latest['num']) {
                $error = 'El número solicitado está fuera de rango.';
            } else {
                try {
                    $comic = $xkcdService->getComic($targetId);
                } catch (\Exception $e) {
                    $error = $e->getMessage();
                }
            }
        }
    }


    ob_start();
    $latestNum = $latest['num'] ?? 0;
    
    include __DIR__ . '/../templates/home.php';
    $body = ob_get_clean();

    $response->getBody()->write($body);
    return $response;
});

$app->get('/api/favorites', function (Request $request, Response $response) use ($favorites) {
    $data = $favorites->getFavorites();
    $payload = json_encode(['items' => $data], JSON_PRETTY_PRINT);
    $response->getBody()->write($payload ?: '[]');
    return $response->withHeader('Content-Type', 'application/json');
});

$app->run();
