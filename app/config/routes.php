<?php

use app\controllers\AuthController;
use app\controllers\BienController;
use app\controllers\AgentController;
use app\controllers\AdminController;
use app\controllers\ClientController;
use app\middlewares\SecurityHeadersMiddleware;
use app\middlewares\AuthMiddleware;
use app\middlewares\RoleMiddleware;
use app\middlewares\CsrfMiddleware;
use flight\Engine;
use flight\net\Router;

/**
 * @var Router $router
 * @var Engine $app
 */

// This wraps all routes in the group with the SecurityHeadersMiddleware
$router->group('', function (Router $router) use ($app) {

	$router->get('/', [BienController::class, 'index']);
	$router->get('/biens', [BienController::class, 'index']);
	$router->get('/biens/@id:[0-9]+', [BienController::class, 'show']);
	$router->get('/register', [AuthController::class, 'registerForm']);
	$router->post('/register', [AuthController::class, 'register'])->addMiddleware(CsrfMiddleware::class);
	$router->get('/login', [AuthController::class, 'loginForm']);
	$router->post('/login', [AuthController::class, 'login'])->addMiddleware(CsrfMiddleware::class);
	$router->post('/logout', [AuthController::class, 'logout'])->addMiddleware([AuthMiddleware::class, CsrfMiddleware::class]);
	$router->get('/users/@id:[0-9]+', [AuthController::class, 'publicProfile']);
	$router->get('/profil', [AuthController::class, 'profile'])->addMiddleware(AuthMiddleware::class);
	$router->get('/profil/modifier', [AuthController::class, 'profileForm'])->addMiddleware(AuthMiddleware::class);
	$router->post('/profil/modifier', [AuthController::class, 'updateProfile'])->addMiddleware([AuthMiddleware::class, CsrfMiddleware::class]);
	$router->post('/profil/preferences', [AuthController::class, 'updatePreferences'])->addMiddleware([AuthMiddleware::class, CsrfMiddleware::class]);

	// Email
	$router->get('/verify-email', [AuthController::class, 'verifyEmail']);
	$router->get('/verification-email', [AuthController::class, 'verificationMailbox'])->addMiddleware(AuthMiddleware::class);
	$router->post('/resend-verification', [AuthController::class, 'resendVerification'])->addMiddleware([AuthMiddleware::class, CsrfMiddleware::class]);
	$router->post('/profile/change-email', [AuthController::class, 'requestEmailChange'])->addMiddleware([AuthMiddleware::class, CsrfMiddleware::class]);

	$router->get('/reinit-password', [AuthController::class, 'reinitPasswordForm']);
	$router->post('/reinit-password', [AuthController::class, 'reinitPassword'])->addMiddleware(CsrfMiddleware::class);
	$router->get('/reinit-password-link', [AuthController::class, 'reinitPasswordLinkForm']);
	$router->post('/reinit-password-link', [AuthController::class, 'reinitPasswordLink']);

	$router->group('/admin', function (Router $router) {
		$router->get('/journal', [AdminController::class, 'journal']);
		$router->post('/users/@id:[0-9]+/role', [AdminController::class, 'changeRole']);
		$router->get('', [AgentController::class, 'dashboard']);
		$router->get('/biens', [AgentController::class, 'biens']);
		$router->post('/biens/@id:[0-9]+/delete', [AdminController::class, 'deleteBien']);
		$router->get('/visites', [AgentController::class, 'visites']);
		$router->get('/visites/@id:[0-9]+', [AgentController::class, 'visiteDetails']);
		$router->get('/contrats', [AgentController::class, 'contrats']);
		$router->get('/loyers', [AgentController::class, 'loyers']);
		$router->get('/users', [AdminController::class, 'listUsers']);
		$router->get('/users/nouveau', [AdminController::class, 'userForm']);
		$router->post('/users', [AdminController::class, 'createUser']);
		$router->post('/users/@id:[0-9]+/activer', [AdminController::class, 'enableUser']);
		$router->post('/users/@id:[0-9]+/desactiver', [AdminController::class, 'disableUser']);
		$router->get('/corbeille', [AdminController::class, 'corbeille']);
		$router->post('/corbeille/@type:[a-z]+/@id:[0-9]+/restore', [AdminController::class, 'restore']);
		$router->post('/corbeille/@type:[a-z]+/@id:[0-9]+/force-delete', [AdminController::class, 'forceDelete']);
	}, [AuthMiddleware::class, new RoleMiddleware(['ADMIN']), CsrfMiddleware::class]);

	$router->group('/agent', function (Router $router) {
		$router->get('', [AgentController::class, 'dashboard']);
		$router->get('/biens', [AgentController::class, 'biens']);
		$router->get('/visites', [AgentController::class, 'visites']);
		$router->get('/visites/@id:[0-9]+', [AgentController::class, 'visiteDetails']);
		$router->get('/contrats', [AgentController::class, 'contrats']);
		$router->get('/loyers', [AgentController::class, 'loyers']);
		$router->get('/incidents', [AgentController::class, 'incidents']);
		$router->get('/biens/nouveau', [AgentController::class, 'bienForm']);
		$router->post('/biens', [AgentController::class, 'createBien']);
		$router->get('/biens/@id:[0-9]+/modifier', [AgentController::class, 'bienEditForm']);
		$router->post('/biens/@id:[0-9]+', [AgentController::class, 'updateBien']);
		$router->get('/biens/@id:[0-9]+/supprimer', [AgentController::class, 'deleteForm']);
		$router->post('/biens/@id:[0-9]+/supprimer', [AgentController::class, 'deleteBien']);
		$router->post('/visites/@id:[0-9]+/confirmer', [AgentController::class, 'confirmVisite']);
		$router->post('/visites/@id:[0-9]+/refuser', [AgentController::class, 'refuserVisite']);
		$router->get('/visites/@id:[0-9]+/contrat', [AgentController::class, 'contratForm']);
		$router->post('/visites/@id:[0-9]+/contrat', [AgentController::class, 'createContrat']);
		$router->post('/incidents/@id:[0-9]+/resoudre', [AgentController::class, 'resolveIncident']);
	}, [AuthMiddleware::class, new RoleMiddleware(['ADMIN', 'AGENT']), CsrfMiddleware::class]);

	$router->group('/client', function (Router $router) {
		$router->get('', [ClientController::class, 'dashboard']);
		$router->get('/logement', [ClientController::class, 'logement']);
		$router->get('/visites', [ClientController::class, 'visites']);
		$router->get('/visites/@id:[0-9]+', [ClientController::class, 'visiteDetails']);
		$router->get('/loyers', [ClientController::class, 'loyers']);
		$router->get('/incidents', [ClientController::class, 'incidents']);
		$router->post('/biens/@id:[0-9]+/visites', [ClientController::class, 'requestVisite']);
		$router->post('/loyers/@id:[0-9]+/payer', [ClientController::class, 'payLoyer']);
		$router->post('/incidents', [ClientController::class, 'createIncident']);
	}, [AuthMiddleware::class, new RoleMiddleware(['CLIENT']), CsrfMiddleware::class]);

}, [SecurityHeadersMiddleware::class, \app\middlewares\RequestOnceMiddleware::class]);
