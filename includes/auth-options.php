<?php
$auth_options_next = (string) ($next ?? '');
$auth_options_current = (string) ($auth_mode ?? 'client-access');
$auth_options = [
    'client-access' => [
        'label' => 'Client access',
        'url' => page_url('login', $auth_options_next !== '' ? ['next' => $auth_options_next] : []),
    ],
    'staff-access' => [
        'label' => 'Staff access',
        'url' => page_url('login', ['access' => 'staff']),
    ],
    'client-register' => [
        'label' => 'Client registration',
        'url' => page_url('register', $auth_options_next !== '' ? ['next' => $auth_options_next] : []),
    ],
    'staff-register' => [
        'label' => 'Staff registration',
        'url' => page_url('login', ['access' => 'staff', 'mode' => 'register']),
    ],
];
?>
<nav class="au-auth-options" aria-label="Account access and registration">
  <?php foreach ($auth_options as $auth_option_key => $auth_option): ?>
    <?php $auth_option_active = $auth_option_key === $auth_options_current; ?>
    <a class="au-auth-option<?= $auth_option_active ? ' is-active' : '' ?>" href="<?= e($auth_option['url']) ?>"<?= $auth_option_active ? ' aria-current="page"' : '' ?>><?= e($auth_option['label']) ?></a>
  <?php endforeach; ?>
</nav>
