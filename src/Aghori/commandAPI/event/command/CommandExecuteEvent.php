<?php

namespace Aghori\commandAPI\event\command;

use Aghori\commandAPI\command\Command;
use Aghori\commandAPI\event\command\CommandEvent;

use pocketmine\command\CommandSender;

class CommandExecuteEvent extends CommandEvent {
    public static $handlerList = null;

	protected CommandSender $sender;
	protected array $arguments = [];
	
	public function __construct(Command $command, CommandSender $sender, array $arguments) {
		parent::__construct($command);
		$this->sender = $sender;
		$this->arguments = $arguments;
	}

	public function getSender() : CommandSender {
		return $this->sender;
	}

	public function getArguments() : array {
		return $this->arguments;
	}
}

?>