<?php if($editFilter): ?>
<form method="POST" action="/admin/edit?<?php echo http_build_query(['editFilter' => 1])?>">

    <input type="hidden" name="slug" value="<?php echo e($slug);?>" />
    <input type="hidden" name="oldSubjectValue" value="<?php echo e($subject['value']); ?>" />
    <input type="hidden" name="subjectType" value="<?php echo e($subject['type']); ?>" />

    <label for="subjectValue">Edit <?php echo e(ucfirst($subject['type']));?></label>
    <input type="text" name="newSubjectValue" value="<?php echo e($subject['value']);?>">

    <input type="submit" value="Submit"/>
</form>
<?php else: ?>
<h3><?php echo e(ucfirst($subject['type']));?>: <?php echo e($subject['value']);?>&#9;
    <a href="/admin/<?php echo e($slug);?>?<?php echo http_build_query([$subject['type'] => $subject['value'], 'editFilter' => 1])?>">Edit</a>
</h3>
<?php endif; ?>
