<?php
defined('_JEXEC') or die;

use Joomla\CMS\Component\Router\RouterView;
use Joomla\CMS\Component\Router\Rules\MenuRules;
use Joomla\CMS\Component\Router\Rules\StandardRules;

class StaffprofileRouter extends RouterView
{
    public function __construct($app = null, $menu = null)
    {
        parent::__construct($app, $menu);

        $this->registerView('staffs');
        $this->registerView('staff', 'id');

        $this->attachRule(new MenuRules($this));
        $this->attachRule(new StandardRules($this));
    }
}
