<?php
defined('_JEXEC') or die;

use Joomla\CMS\Factory;

class com_staffprofileInstallerScript
{
    public function install($parent)
    {
        $this->createTable();
    }

    public function update($parent)
    {
        $this->createTable();
    }

    private function createTable()
    {
        $db = Factory::getContainer()->get('DatabaseDriver');

        $query = <<<SQL
CREATE TABLE IF NOT EXISTS `#__staff_profiles` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(255) NOT NULL,
  `position` VARCHAR(255) DEFAULT NULL,
  `photo` VARCHAR(255) DEFAULT NULL,
  `email` VARCHAR(255) DEFAULT NULL,
  `bio` TEXT,
  `department` VARCHAR(255) DEFAULT NULL,
  `state` TINYINT(1) NOT NULL DEFAULT 1,
  `created` DATETIME DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
SQL;

        $db->setQuery($query)->execute();
    }
}
