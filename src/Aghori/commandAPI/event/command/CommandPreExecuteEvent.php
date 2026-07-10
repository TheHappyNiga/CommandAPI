<?php

namespace Aghori\commandAPI\event\command;

use Aghori\commandAPI\command\Command;
use Aghori\commandAPI\event\command\CommandEvent;

use pocketmine\command\CommandSender;
use pocketmine\event\Cancellable;

class CommandPreExecuteEvent extends CommandEvent implements Cancellable {
    public static $handlerList = null;

	protected CommandSender $sender;
	protected array $arguments = [];
	
	public function __construct(Command $command, CommandSender $sender, array $arguments) {
		parent::__construct($command);
		$this->sender = $sender;
		$this->arguments = $arguments;
	}
	
	public function setSender(CommandSender $sender) : void {
		$this->sender = $sender;
	}
	
	public function getSender() : CommandSender {
		return $this->sender;
	}
	
	public function setArguments(array $arguments) : void {
		$this->arguments = $arguments;
	}
	
	public function getArguments() : array {
		return $this->arguments;
	}
}

?>