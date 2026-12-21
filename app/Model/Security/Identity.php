<?php declare(strict_types = 1);

namespace App\Model\Security;

use Nette\Security\SimpleIdentity as NetteIdentity;

class Identity extends NetteIdentity
{

	public function getFullname(): string
	{
		/** @phpstan-ignore method.deprecatedClass */
		$data = $this->getData();
		$name = is_string($data['name'] ?? null) ? $data['name'] : '';
		$surname = is_string($data['surname'] ?? null) ? $data['surname'] : '';

		return sprintf('%s %s', $name, $surname);
	}

}
