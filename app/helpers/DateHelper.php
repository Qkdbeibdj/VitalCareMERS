<?php
// =============================================================
//  app/helpers/DateHelper.php
//  Date / time formatting helpers
// =============================================================

function fmtDate(?string $date, string $format = 'M d, Y'): string
{
    if (!$date) return '—';
    return date($format, strtotime($date));
}

function fmtDateTime(?string $date): string
{
    return fmtDate($date, 'M d, Y g:i A');
}
