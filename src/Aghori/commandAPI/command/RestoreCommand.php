<?php

namespace Aghori\commandAPI\command;

use Aghori\commandAPI\command\{Command, Parameter};

use pocketmine\command\{CommandSender, Command as CoreCommand};

class RestoreCommand extends Command {
			
	private CoreCommand $coreCommand;
			
	public function __construct(CoreCommand $coreCommand, Parameter ...$parameters) {
		$this->coreCommand = $coreCommand;
		parent::__construct($coreCommand->getName(), ...$parameters);
	}
			
	protected function load() : void {
		$this->setDescription($this->coreCommand->getDescription());
		$this->setPermission($this->coreCommand->getPermission());
		$this->setAliases($this->coreCommand->getAliases());
	}
			
	public function execute(CommandSender $sender, array $arguments) : void {
		$this->coreCommand->execute($sender, $this->getName(), $arguments);
	}
	
	public function getCoreCommand() : CoreCommand {
		return $this->coreCommand;
	}
};

?>