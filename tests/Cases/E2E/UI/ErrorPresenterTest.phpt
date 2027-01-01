<?php declare(strict_types = 1);

namespace Tests\Cases\E2E\UI;

use App\Bootstrap;
use Contributte\Tester\Toolkit;
use Nette\Application\BadRequestException;
use Nette\Application\IPresenterFactory;
use Nette\Application\Request;
use Nette\Application\Responses\ForwardResponse;
use Nette\Application\Responses\TextResponse;
use Tester\Assert;

require_once __DIR__ . '/../../../bootstrap.php';

// Error page is rendered for guests
Toolkit::test(function (): void {
	$factory = Bootstrap::boot()->createContainer()->getByType(IPresenterFactory::class);
	$exception = new BadRequestException('Not found', 404);

	$response = $factory->createPresenter('Front:Error')
		->run(new Request('Front:Error', 'FORWARD', ['exception' => $exception]));
	Assert::type(ForwardResponse::class, $response);
	Assert::same('Front:Error4xx', $response->getRequest()->getPresenterName());

	$presenter = $factory->createPresenter('Front:Error4xx');
	$presenter->autoCanonicalize = false;
	$response = $presenter->run($response->getRequest());
	Assert::type(TextResponse::class, $response);
	Assert::contains('Page Not Found', (string) $response->getSource());
});
