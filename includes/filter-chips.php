<?php
/**
 * Reusable row of filter chips (links). Set these before including:
 *   $chipOptions   array of id => label, e.g. [1 => 'Valorant', 2 => 'Dota 2']
 *   $chipSelected  currently selected id, or null for "all"
 *   $chipUrl       callable(?int $id): string, the link for a chip (null = "all")
 *   $chipAllLabel  (optional) label of the "all" chip, default "All"
 *   $chipLabel     (optional) aria-label of the chip row
 */
$chipAllLabel = $chipAllLabel ?? 'All';
$chipLabel = $chipLabel ?? 'Filter';
?>
        <nav class="chips" aria-label="<?= htmlspecialchars($chipLabel) ?>">
          <?php foreach ([null, ...array_keys($chipOptions)] as $chipId): $isOn = $chipSelected === $chipId; ?>
          <a class="chip<?= $isOn ? ' on' : '' ?>" href="<?= htmlspecialchars($chipUrl($chipId)) ?>"<?= $isOn ? ' aria-current="true"' : '' ?>><?= htmlspecialchars($chipId === null ? $chipAllLabel : $chipOptions[$chipId]) ?></a>
          <?php endforeach; ?>
        </nav>
<?php unset($chipOptions, $chipSelected, $chipUrl, $chipAllLabel, $chipLabel, $chipId, $isOn); ?>
