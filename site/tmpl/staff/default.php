<?php
defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;

$item = $this->item;
?>
<link rel="stylesheet" href="media/com_staffprofile/css/staffprofile.css">
<div class="staff-detail container">
  <?php if (!$item): ?>
    <p><?php echo Text::_('COM_STAFFPROFILE_NOT_FOUND'); ?></p>
  <?php else: ?>
    <div class="row">
      <div class="col-md-4">
        <?php if (!empty($item->photo)): ?>
          <img class="img-fluid rounded" src="<?php echo htmlspecialchars($item->photo); ?>" alt="<?php echo htmlspecialchars($item->name); ?>">
        <?php endif; ?>
      </div>
      <div class="col-md-8">
        <h2><?php echo htmlspecialchars($item->name); ?></h2>
        <p class="text-muted"><?php echo htmlspecialchars($item->position); ?></p>
        <?php if (!empty($item->department)): ?>
          <p><?php echo Text::_('COM_STAFFPROFILE_FIELD_DEPARTMENT'); ?>: <?php echo htmlspecialchars($item->department); ?></p>
        <?php endif; ?>
        <?php if (!empty($item->email)): ?>
          <p><?php echo Text::_('COM_STAFFPROFILE_FIELD_EMAIL'); ?>: <a href="mailto:<?php echo htmlspecialchars($item->email); ?>"><?php echo htmlspecialchars($item->email); ?></a></p>
        <?php endif; ?>
        <?php if (!empty($item->bio)): ?>
          <div class="mt-3"><?php echo nl2br(htmlspecialchars($item->bio)); ?></div>
        <?php endif; ?>
      </div>
    </div>
  <?php endif; ?>
</div>
