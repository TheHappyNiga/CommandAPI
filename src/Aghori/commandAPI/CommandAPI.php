<?php

namespace Aghori\commandAPI;

use Aghori\commandAPI\{CommandListener, CommandManager};
use Aghori\commandAPI\command\{Command, Parameter};

use pocketmine\command\Command as CoreCommand;
use pocketmine\plugin\PluginBase;

class CommandAPI extends PluginBase {
	
	private static ?CommandManager $commandManager = null;

	public function onLoad() : void {
		$this->getLogger()->info($this->getName() . ' by ' . $this->getDescription()->getAuthors()[0] . ' ' . $this->getDescription()->getVersion());
		$this->getLogger()->info('Website : ' . $this->getDescription()->getWebsite());
	}
	
	public function onEnable() : void {
		self::$commandManager = new CommandManager($this);
		$this->getServer()->getPluginManager()->registerEvents(new CommandListener($this), $this);
		$this->getLogger()->info($this->getName() . ' has been enabled.');
	}
	
	public function onDisable() : void {
		$this->getLogger()->info($this->getName() . ' has been disabled.');
	}
	
	public static function getCommandManager() : ?CommandManager {
		return self::$commandManager;
	}
	
	public static function register(Command $command) : bool {
		return self::$commandManager->register($command);
	}
	
	public static function unregister(Command $command) : void {
		self::$commandManager->unregister($command);
	}
	
	public static function getCmd(string $cmdKey) : ?Command {
		return self::$commandManager->getCommand($cmdKey);
	}
	
	public static function restoreCoreCommand(CoreCommand $coreCommand, Parameter ...$parameters) : bool {
		return self::$commandManager->restoreCoreCommand($coreCommand, ...$parameters);
	}
}

?>