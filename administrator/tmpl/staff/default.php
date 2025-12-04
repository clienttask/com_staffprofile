<?php
defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;

$item = $this->item;
?>
<div class="container">
  <h2><?php echo Text::_('COM_STAFFPROFILE_ADMIN_STAFF_TITLE'); ?></h2>
  <?php if (!$item): ?>
    <p><?php echo Text::_('COM_STAFFPROFILE_NOT_FOUND'); ?></p>
  <?php else: ?>
    <div class="card">
      <div class="card-body">
        <h3><?php echo htmlspecialchars($item->name); ?></h3>
        <p><?php echo htmlspecialchars($item->position); ?></p>
        <p><?php echo htmlspecialchars($item->department); ?></p>
      </div>
    </div>
  <?php endif; ?>
</div>
