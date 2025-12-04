<?php
namespace Joomla\Component\Staffprofile\Site\Model;

defined('_JEXEC') or die;

use Joomla\CMS\MVC\Model\ItemModel;

class StaffModel extends ItemModel
{
    protected function populateState()
    {
        $app = $this->getApplication();
        $id = $app->input->getInt('id');
        $this->setState('staff.id', $id);
    }

    public function getItem($id = null)
    {
        $id = $id ?? (int) $this->getState('staff.id');

        $db = $this->getDatabase();
        $query = $db->getQuery(true)
            ->select('*')
            ->from($db->quoteName('#__staff_profiles'))
            ->where($db->quoteName('id') . ' = ' . (int) $id)
            ->where($db->quoteName('state') . ' = 1');

        $db->setQuery($query);
        return $db->loadObject();
    }
}
