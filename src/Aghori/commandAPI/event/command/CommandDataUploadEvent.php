<?php

namespace Aghori\commandAPI\event\command;

use Aghori\commandAPI\command\Command;
use Aghori\commandAPI\event\command\CommandEvent;

use pocketmine\event\Cancellable;

class CommandDataUploadEvent extends CommandEvent implements Cancellable {
	public static $handlerList = null;
	
	protected array $commandData = [];
	
	public function __construct(Command $command, array $commandData) {
		parent::__construct($command);
	    $this->commandData = $commandData;
	}
	
	public function setCommandData(array $commandData) : void {
		$this->commandData = $commandData;
	}
	
	public function getCommandData() : array {
		return $this->commandData;
	}
}

?>