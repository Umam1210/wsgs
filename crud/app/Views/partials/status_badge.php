<?php
$statusMap = [
    'pending'    => ['label' => 'Pending',    'class' => 'badge-warning'],
    'processing' => ['label' => 'Diproses',   'class' => 'badge-info'],
    'completed'  => ['label' => 'Selesai',    'class' => 'badge-success'],
    'cancelled'  => ['label' => 'Dibatalkan', 'class' => 'badge-danger'],
];
$info = $statusMap[$status ?? 'pending'] ?? ['label' => ucfirst($status), 'class' => 'badge-secondary'];
?>
<span class="badge <?= $info['class'] ?>"><?= $info['label'] ?></span>
