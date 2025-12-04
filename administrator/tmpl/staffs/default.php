<?php
defined('_JEXEC') or die;

use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;

?>
<div class="container">
  <h2><?php echo Text::_('COM_STAFFPROFILE_ADMIN_STAFFS_TITLE'); ?></h2>

  <?php if (empty($this->items)) : ?>
    <p><?php echo Text::_('COM_STAFFPROFILE_NO_ITEMS'); ?></p>
  <?php else : ?>
    <table class="table table-striped">
      <thead>
        <tr>
          <th><?php echo Text::_('COM_STAFFPROFILE_FIELD_NAME'); ?></th>
          <th><?php echo Text::_('COM_STAFFPROFILE_FIELD_POSITION'); ?></th>
          <th><?php echo Text::_('COM_STAFFPROFILE_FIELD_DEPARTMENT'); ?></th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($this->items as $item): ?>
          <tr>
            <td><?php echo htmlspecialchars($item->name); ?></td>
            <td><?php echo htmlspecialchars($item->position); ?></td>
            <td><?php echo htmlspecialchars($item->department); ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>
</div>
