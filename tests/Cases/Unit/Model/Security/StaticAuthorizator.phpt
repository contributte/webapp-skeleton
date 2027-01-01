<?php declare(strict_types = 1);

use App\Domain\User\User;
use App\Model\Security\Authorizator\StaticAuthorizator;
use Tester\Assert;

require_once __DIR__ . '/../../../../bootstrap.php';

test('Only admin can access administration', function (): void {
	$authorizator = new StaticAuthorizator();

	Assert::true($authorizator->isAllowed(User::ROLE_ADMIN, 'Admin:Home'));
	Assert::false($authorizator->isAllowed(User::ROLE_USER, 'Admin:Home'));
});
