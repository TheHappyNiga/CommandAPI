<?php

namespace Aghori\commandAPI\command;

class Argument {
	
	private string $value;
	private string|array $source;
	
	public function __construct(string $value, string|array $source) {
		$this->value = $value;
		$this->source = $source;
	}
	
	public function getValue() : string {
		return $this->value;
	}
	
	public function getSource() : string|array { 
		return $this->source;
	}
	
	public function __invoke() : string {
		return $this->value;
	}
	
	public function __toString() : string {
		return strtolower($this->value);
	}
}

?>