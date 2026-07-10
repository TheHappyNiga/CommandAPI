<?php

namespace Aghori\commandAPI\event\command;

use Aghori\commandAPI\command\Command;

use pocketmine\event\Event;

abstract class CommandEvent extends Event {
	
	protected Command $command;
	
	public function __construct(Command $command) {
		$this->command = $command;
	}
	
	public function setCommand(Command $command) : void {
		$this->command = command;
	}
	
	public function getCommand() : Command {
		return $this->command;
	}
}

?>