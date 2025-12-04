<?php
defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;

$items = $this->items;
?>
<link rel="stylesheet" href="media/com_staffprofile/css/staffprofile.css">
<div class="staff-list container">
  <h2><?php echo Text::_('COM_STAFFPROFILE_STAFFS_TITLE'); ?></h2>

  <?php if (empty($items)) : ?>
    <p><?php echo Text::_('COM_STAFFPROFILE_NO_ITEMS'); ?></p>
  <?php else : ?>
    <div class="row">
      <?php foreach ($items as $item): ?>
        <div class="col-md-4 mb-4">
          <div class="card h-100">
            <?php if (!empty($item->photo)): ?>
              <img class="card-img-top" src="<?php echo htmlspecialchars($item->photo); ?>" alt="<?php echo htmlspecialchars($item->name); ?>">
            <?php endif; ?>
            <div class="card-body">
              <h5 class="card-title"><?php echo htmlspecialchars($item->name); ?></h5>
              <p class="card-text"><?php echo htmlspecialchars($item->position); ?></p>
              <a class="btn btn-primary" href="<?php echo \Joomla\CMS\Routing\Route::_('index.php?option=com_staffprofile&view=staff&id=' . (int) $item->id); ?>">
                <?php echo Text::_('COM_STAFFPROFILE_VIEW_PROFILE'); ?>
              </a>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</div>
