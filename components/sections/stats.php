<?php
/** Stats row (e.g. "12 Specialised Services"). Data: $data['stats'] */
?>
                        <div class="about__stats">
<?php foreach ($data['stats'] as $stat): ?>
                            <div class="stat"><strong><?= e($stat['value']) ?></strong><span><?= e($stat['label']) ?></span></div>
<?php endforeach; ?>
                        </div>
