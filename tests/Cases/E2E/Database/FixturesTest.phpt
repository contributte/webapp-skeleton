<?php declare(strict_types = 1);

namespace Tests\Cases\E2E\Database;

use App\Bootstrap;
use Contributte\Tester\Toolkit;
use Database\Fixtures\UserFixture;
use Nettrine\Fixtures\Loader\FixturesLoader;
use Tester\Assert;

require_once __DIR__ . '/../../../bootstrap.php';

// Fixtures are loaded by nettrine/fixtures
Toolkit::test(function (): void {
	$loader = Bootstrap::boot()->createContainer()->getByType(FixturesLoader::class);
	$loader->load();

	Assert::type(UserFixture::class, $loader->getFixture(UserFixture::class));
});
