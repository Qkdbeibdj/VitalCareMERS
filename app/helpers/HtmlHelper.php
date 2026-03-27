<?php
// =============================================================
//  app/helpers/HtmlHelper.php
//  Functions that produce HTML snippets (badges, escaping)
// =============================================================

/** Safe HTML output */
function e(mixed $v): string
{
    return htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
}

/** Bootstrap badge for test result */
function resultBadge(?string $result): string
{
    $color = match ($result) {
        'Passed'     => 'success',
        'Failed'     => 'danger',
        'Pending'    => 'warning',
        'Incomplete' => 'secondary',
        default      => 'secondary',
    };
    return '<span class="badge bg-' . $color . '">' . e($result ?? 'Not Taken') . '</span>';
}

/** Bootstrap badge for certificate status */
function certBadge(?string $status): string
{
    $color = match ($status) {
        'Pending'  => 'warning',
        'Approved' => 'success',
        'Released' => 'primary',
        'Rejected' => 'danger',
        default    => 'secondary',
    };
    return '<span class="badge bg-' . $color . '">' . e($status ?? '—') . '</span>';
}

/** Hidden CSRF input */
function csrfInput(): string
{
    return '<input type="hidden" name="_token" value="' . Auth::token() . '">';
}
