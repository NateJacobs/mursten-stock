<?php

namespace NateJacobs\MurstenStock\Exceptions;

use Psr\Http\Message\ResponseInterface;

class BricklinkException extends \RuntimeException
{
	protected ResponseInterface $response;

	public function __construct($message, ResponseInterface $response)
	{
		$this->response = $response;

		parent::__construct($message, $response->getStatusCode(), null);
	}

	public function getResponse()
	{
		return $this->response;
	}
}
