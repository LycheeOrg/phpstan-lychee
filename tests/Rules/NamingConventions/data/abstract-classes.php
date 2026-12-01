<?php

declare(strict_types=1);

namespace Lycheeorg\PHPStan\Tests\Rules\NamingConventions\data;

abstract class AbstractRepository
{
}

abstract class BaseController
{
}

abstract class Repository
{
}

class ConcreteRepository extends Repository
{
}

interface RepositoryInterface
{
}

trait RepositoryTrait
{
}

function anonymous(): object
{
	return new class extends AbstractRepository {
	};
}
