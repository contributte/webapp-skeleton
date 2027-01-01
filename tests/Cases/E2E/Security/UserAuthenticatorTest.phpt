<?php declare(strict_types = 1);

namespace Tests\Cases\E2E\Security;

use App\Domain\User\User;
use App\Model\Database\EntityManagerDecorator;
use App\Model\Database\QueryManager;
use App\Model\Exception\Runtime\AuthenticationException;
use App\Model\Security\Authenticator\UserAuthenticator;
use App\Model\Security\Passwords;
use Contributte\Tester\Toolkit;
use Doctrine\DBAL\DriverManager;
use Doctrine\ORM\EntityManager;
use Doctrine\ORM\ORMSetup;
use Doctrine\ORM\Tools\SchemaTool;
use Nette\Security\Authenticator;
use Tester\Assert;
use Tests\Toolkit\Tests;

require_once __DIR__ . '/../../../bootstrap.php';

$config = ORMSetup::createAttributeMetadataConfiguration([Tests::APP_PATH . '/Domain'], true);
$config->enableNativeLazyObjects(true);

$em = new EntityManager(DriverManager::getConnection(['driver' => 'pdo_sqlite', 'memory' => true], $config), $config);
(new SchemaTool($em))->createSchema($em->getMetadataFactory()->getAllMetadata());

$passwords = new Passwords();
$user = new User('John', 'Doe', 'john@example.org', 'john', $passwords->hash('secret'));
$user->activate();
$blocked = new User('Jane', 'Doe', 'jane@example.org', 'jane', $passwords->hash('secret'));
$blocked->block();

$em->persist($user);
$em->persist($blocked);
$em->flush();

$authenticator = new UserAuthenticator(new QueryManager($em), new EntityManagerDecorator($em), $passwords);

// Valid credentials
Toolkit::test(function () use ($authenticator, $user): void {
	$identity = $authenticator->authenticate('john@example.org', 'secret');

	Assert::same($user->getId(), $identity->getId());
	Assert::same([User::ROLE_USER], $identity->getRoles());
	Assert::notNull($user->getLastLoggedAt());
});

// Unknown user
Toolkit::test(function () use ($authenticator): void {
	Assert::exception(
		fn () => $authenticator->authenticate('nobody@example.org', 'secret'),
		AuthenticationException::class,
		null,
		Authenticator::IdentityNotFound
	);
});

// Wrong password, blocked user
Toolkit::test(function () use ($authenticator): void {
	foreach ([['john@example.org', 'wrong'], ['jane@example.org', 'secret']] as [$email, $password]) {
		Assert::exception(
			fn () => $authenticator->authenticate($email, $password),
			AuthenticationException::class,
			null,
			Authenticator::InvalidCredential
		);
	}
});
