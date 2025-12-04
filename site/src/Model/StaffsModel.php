<?php
namespace Joomla\Component\Staffprofile\Site\Model;

defined('_JEXEC') or die;

use Joomla\CMS\MVC\Model\ListModel;

class StaffsModel extends ListModel
{
    protected function getListQuery()
    {
        $db = $this->getDatabase();
        $query = $db->getQuery(true)
            ->select('*')
            ->from($db->quoteName('#__staff_profiles'))
            ->where($db->quoteName('state') . ' = 1')
            ->order($db->quoteName('name') . ' ASC');

        return $query;
    }
}
