<?php declare(strict_types = 1);

namespace App\Model\Database\Entity;

use DateTime;
use Doctrine\ORM\Mapping as ORM;

trait TCreatedAt
{

	#[ORM\Column(type: 'datetime')]
	protected DateTime $createdAt;

	public function getCreatedAt(): DateTime
	{
		return $this->createdAt;
	}

	/**
	 * @internal
	 */
	#[ORM\PrePersist]
	public function setCreatedAt(): void
	{
		$this->createdAt = new DateTime();
	}

}
